<?php
namespace App\Services;

use App\Core\Database;
use PDO;
use Exception;

/**
 * InventoryService Class
 * Encapsulates core POS business logic, atomic checkout processing,
 * automatic stock deduction, and inventory adjustment with ACID database transactions.
 */
class InventoryService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Process checkout transaction atomically:
     * 1. Validate cart products and stock on the server
     * 2. Recalculate subtotal, discount, VAT (11%), and grand total
     * 3. Begin database transaction
     * 4. Save order and order items
     * 5. Atomically decrement inventory stock
     * 6. Record stock movement audit trail
     * 7. Commit or rollback on failure
     */
    public function processCheckout(array $payload, int $cashierUserId): array
    {
        $cartItems = $payload['items'] ?? [];
        if (empty($cartItems)) {
            throw new Exception("Shopping cart is empty.");
        }

        $orderType = in_array($payload['order_type'] ?? '', ['dine_in', 'takeaway']) ? $payload['order_type'] : 'dine_in';
        $paymentMethod = in_array($payload['payment_method'] ?? '', ['cash', 'qris']) ? $payload['payment_method'] : 'cash';
        $customerName = trim($payload['customer_name'] ?? 'Tetangga');
        if (empty($customerName)) {
            $customerName = 'Tetangga';
        }

        // Begin database transaction
        $this->db->beginTransaction();

        try {
            $subtotal = 0.00;
            $validatedItems = [];

            // 1. Validate each product and verify sufficient stock
            foreach ($cartItems as $item) {
                $productId = (int) ($item['id'] ?? 0);
                $qty = (int) ($item['quantity'] ?? 0);

                if ($qty <= 0) {
                    throw new Exception("Invalid quantity for product ID: $productId");
                }

                // Lock row with FOR UPDATE to prevent race conditions
                $stmt = $this->db->prepare("SELECT id, name, price, stock, is_active FROM products WHERE id = :id FOR UPDATE");
                $stmt->execute(['id' => $productId]);
                $product = $stmt->fetch();

                if (!$product || !$product['is_active']) {
                    throw new Exception("Product not found or currently inactive.");
                }

                if ($product['stock'] < $qty) {
                    throw new Exception("Insufficient stock for '{$product['name']}'. Available: {$product['stock']}, requested: {$qty}.");
                }

                $price = (float) $product['price'];
                $itemSubtotal = $price * $qty;
                $subtotal += $itemSubtotal;

                $validatedItems[] = [
                    'product_id'   => $product['id'],
                    'product_name' => $product['name'],
                    'price'        => $price,
                    'quantity'     => $qty,
                    'subtotal'     => $itemSubtotal,
                    'stock_before' => (int) $product['stock'],
                ];
            }

            // 2. Calculate VAT (11%) and discount (clamped so total is never negative)
            $discount = min($subtotal, max(0.00, (float) ($payload['discount'] ?? 0)));
            $taxRate = 0.11; // 11% standard VAT
            $tax = round(($subtotal - $discount) * $taxRate);
            $total = ($subtotal - $discount) + $tax;

            // 3. Validate cash tendered (for cash payments)
            $cashReceived = (float) ($payload['cash_received'] ?? $total);
            if ($paymentMethod === 'cash') {
                if ($cashReceived < $total) {
                    throw new Exception("Cash tendered (Rp " . number_format($cashReceived, 0, ',', '.') . ") is less than order total (Rp " . number_format($total, 0, ',', '.') . ").");
                }
                $changeAmount = $cashReceived - $total;
            } else {
                // QRIS exact payment simulation
                $cashReceived = $total;
                $changeAmount = 0.00;
            }

            // 4. Generate unique order number (Format: TK-YYYYMMDD-XXXX)
            $todayDate = date('Ymd');
            $countStmt = $this->db->query("SELECT COUNT(id) FROM orders WHERE DATE(created_at) = CURDATE()");
            $seq = ((int)$countStmt->fetchColumn()) + 1;
            $orderNumber = sprintf('TK-%s-%04d', $todayDate, $seq);

            // 5. Insert order header
            $orderStmt = $this->db->prepare("
                INSERT INTO orders (order_number, user_id, customer_name, order_type, payment_method, subtotal, discount, tax, total, cash_received, change_amount, status, notes)
                VALUES (:order_number, :user_id, :customer_name, :order_type, :payment_method, :subtotal, :discount, :tax, :total, :cash_received, :change_amount, 'completed', :notes)
            ");
            $orderStmt->execute([
                'order_number'  => $orderNumber,
                'user_id'       => $cashierUserId,
                'customer_name' => $customerName,
                'order_type'    => $orderType,
                'payment_method'=> $paymentMethod,
                'subtotal'      => $subtotal,
                'discount'      => $discount,
                'tax'           => $tax,
                'total'         => $total,
                'cash_received' => $cashReceived,
                'change_amount' => $changeAmount,
                'notes'         => $payload['notes'] ?? null,
            ]);
            $orderId = (int) $this->db->lastInsertId();

            // 6. Insert line items, decrement stock, and record movement audit
            $itemInsertStmt = $this->db->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal)
                VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :subtotal)
            ");
            $updateStockStmt = $this->db->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");
            $movementStmt = $this->db->prepare("
                INSERT INTO stock_movements (product_id, user_id, order_id, movement_type, quantity, stock_before, stock_after, notes)
                VALUES (:product_id, :user_id, :order_id, 'sale', :quantity, :stock_before, :stock_after, :notes)
            ");

            foreach ($validatedItems as $item) {
                // Insert item detail
                $itemInsertStmt->execute([
                    'order_id'     => $orderId,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'unit_price'   => $item['price'],
                    'quantity'     => $item['quantity'],
                    'subtotal'     => $item['subtotal'],
                ]);

                // Decrement stock in products table
                $updateStockStmt->execute([
                    'qty' => $item['quantity'],
                    'id'  => $item['product_id'],
                ]);

                // Record stock movement
                $stockAfter = $item['stock_before'] - $item['quantity'];
                $movementStmt->execute([
                    'product_id'   => $item['product_id'],
                    'user_id'      => $cashierUserId,
                    'order_id'     => $orderId,
                    'quantity'     => -$item['quantity'],
                    'stock_before' => $item['stock_before'],
                    'stock_after'  => $stockAfter,
                    'notes'        => "Sale order #" . $orderNumber,
                ]);
            }

            // Commit transaction if all steps succeeded
            $this->db->commit();

            return [
                'order_id'      => $orderId,
                'order_number'  => $orderNumber,
                'customer_name' => $customerName,
                'order_type'    => $orderType,
                'payment_method'=> $paymentMethod,
                'subtotal'      => $subtotal,
                'discount'      => $discount,
                'tax'           => $tax,
                'total'         => $total,
                'cash_received' => $cashReceived,
                'change_amount' => $changeAmount,
                'items'         => $validatedItems,
                'created_at'    => date('Y-m-d H:i:s'),
            ];

        } catch (Exception $e) {
            // Roll back completely on any error
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Manual inventory adjustment (Restock or stocktake adjustment)
     */
    public function adjustStock(int $productId, int $newStock, string $reason, int $userId): bool
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare("SELECT stock FROM products WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $productId]);
            $currentStock = (int) $stmt->fetchColumn();

            $diff = $newStock - $currentStock;
            if ($diff === 0) {
                $this->db->rollBack();
                return true;
            }

            $movementType = $diff > 0 ? 'restock' : 'adjustment';

            // Update stock quantity
            $upStmt = $this->db->prepare("UPDATE products SET stock = :stock WHERE id = :id");
            $upStmt->execute(['stock' => $newStock, 'id' => $productId]);

            // Record movement log
            $logStmt = $this->db->prepare("
                INSERT INTO stock_movements (product_id, user_id, movement_type, quantity, stock_before, stock_after, notes)
                VALUES (:product_id, :user_id, :movement_type, :quantity, :stock_before, :stock_after, :notes)
            ");
            $logStmt->execute([
                'product_id'   => $productId,
                'user_id'      => $userId,
                'movement_type'=> $movementType,
                'quantity'     => $diff,
                'stock_before' => $currentStock,
                'stock_after'  => $newStock,
                'notes'        => $reason,
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Retrieve audit trail of inventory stock movements
     */
    public function getMovements(int $productId = 0, int $limit = 50): array
    {
        $sql = "
            SELECT sm.*, p.name AS product_name, p.code AS product_code, u.name AS user_name
            FROM stock_movements sm
            JOIN products p ON sm.product_id = p.id
            LEFT JOIN users u ON sm.user_id = u.id
            WHERE 1=1
        ";
        $params = [];

        if ($productId > 0) {
            $sql .= " AND sm.product_id = :product_id";
            $params['product_id'] = $productId;
        }

        $sql .= " ORDER BY sm.created_at DESC LIMIT " . (int)$limit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
