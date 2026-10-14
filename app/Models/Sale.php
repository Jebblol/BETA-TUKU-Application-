<?php
namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Sale Model Class
 * Handles database operations for orders and order items:
 * sales history, receipt lookup, daily metrics, and trend charts.
 */
class Sale
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Retrieve order list with search, date, status, and payment method filters
     */
    public function getAll(array $filters = []): array
    {
        $sql = "
            SELECT o.*, u.name AS cashier_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (o.order_number LIKE :search1 OR o.customer_name LIKE :search2)";
            $params['search1'] = '%' . $filters['search'] . '%';
            $params['search2'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['date'])) {
            $sql .= " AND DATE(o.created_at) = :date";
            $params['date'] = $filters['date'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND o.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['payment_method'])) {
            $sql .= " AND o.payment_method = :payment_method";
            $params['payment_method'] = $filters['payment_method'];
        }

        $sql .= " ORDER BY o.created_at DESC";

        $limit = $filters['limit'] ?? 50;
        $sql .= " LIMIT " . (int)$limit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Retrieve order details and purchased items by order ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT o.*, u.name AS cashier_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch();

        if (!$order) {
            return null;
        }

        // Fetch line items
        $itemStmt = $this->db->prepare("
            SELECT oi.*, p.code AS product_code
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = :order_id
        ");
        $itemStmt->execute(['order_id' => $id]);
        $order['items'] = $itemStmt->fetchAll();

        return $order;
    }

    /**
     * Find an order by its unique order receipt number (e.g. TK-20261013-0042)
     */
    public function findByOrderNumber(string $orderNumber): ?array
    {
        $stmt = $this->db->prepare("SELECT id FROM orders WHERE order_number = :order_number LIMIT 1");
        $stmt->execute(['order_number' => $orderNumber]);
        $res = $stmt->fetch();

        return $res ? $this->findById((int)$res['id']) : null;
    }

    /**
     * Retrieve today's performance metrics (Revenue, Transactions, Items Sold)
     */
    public function getTodayMetrics(): array
    {
        $today = date('Y-m-d');

        // Total sales revenue and transaction count
        $stmt = $this->db->prepare("
            SELECT 
                COALESCE(SUM(total), 0) AS total_sales,
                COUNT(id) AS total_transactions
            FROM orders
            WHERE DATE(created_at) = :today AND status = 'completed'
        ");
        $stmt->execute(['today' => $today]);
        $summary = $stmt->fetch();

        // Total item volume sold today
        $itemStmt = $this->db->prepare("
            SELECT COALESCE(SUM(oi.quantity), 0) AS total_items_sold
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            WHERE DATE(o.created_at) = :today AND o.status = 'completed'
        ");
        $itemStmt->execute(['today' => $today]);
        $itemsSold = $itemStmt->fetchColumn();

        return [
            'total_sales'        => (float) $summary['total_sales'],
            'total_transactions' => (int) $summary['total_transactions'],
            'total_items_sold'   => (int) $itemsSold,
        ];
    }

    /**
     * Retrieve 7-day sales trend for Chart.js visualization
     */
    public function getWeeklySalesTrend(): array
    {
        $sql = "
            SELECT 
                DATE(created_at) AS sale_date,
                COALESCE(SUM(total), 0) AS daily_total,
                COUNT(id) AS order_count
            FROM orders
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
              AND status = 'completed'
            GROUP BY DATE(created_at)
            ORDER BY sale_date ASC
        ";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get top-selling beverages and food items
     */
    public function getTopProducts(int $limit = 5): array
    {
        $sql = "
            SELECT 
                oi.product_id,
                oi.product_name,
                SUM(oi.quantity) AS total_quantity,
                SUM(oi.subtotal) AS total_revenue
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            WHERE o.status = 'completed'
            GROUP BY oi.product_id, oi.product_name
            ORDER BY total_quantity DESC
            LIMIT " . (int)$limit;

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Mark an order as cancelled with recorded reason (auditable event)
     */
    public function cancelOrder(int $orderId, string $reason): bool
    {
        $stmt = $this->db->prepare("
            UPDATE orders SET status = 'cancelled', notes = CONCAT(COALESCE(notes, ''), ' [CANCELLED: ', :reason, ']')
            WHERE id = :id AND status = 'completed'
        ");
        return $stmt->execute(['id' => $orderId, 'reason' => $reason]);
    }
}
