<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Services\InventoryService;
use Exception;

/**
 * SaleController Class
 * Manages POS cashier view, shopping cart interactions, atomic checkout submission,
 * printable receipt rendering, and order cancellations.
 */
class SaleController extends Controller
{
    private Product $productModel;
    private Sale $saleModel;
    private InventoryService $inventoryService;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->saleModel = new Sale();
        $this->inventoryService = new InventoryService();
    }

    /**
     * Main POS Screen View (Matches TUKU design layout)
     */
    public function pos(): void
    {
        $this->requireAuth();

        // Retrieve category filter & search keyword from $_GET
        $categorySlug = $_GET['kategori'] ?? 'semua';
        $search = trim($_GET['search'] ?? '');

        // Read preferred order type from $_COOKIE if present
        $preferredOrderType = $_COOKIE['tuku_order_type'] ?? 'dine_in';

        $categories = $this->productModel->getCategories();
        $products = $this->productModel->getAll($categorySlug, $search, true);

        $this->render('pos/index', [
            'title'              => 'Cashier POS — Toko Kopi TUKU',
            'categories'         => $categories,
            'products'           => $products,
            'currentCategory'    => $categorySlug,
            'currentSearch'      => $search,
            'preferredOrderType' => $preferredOrderType,
            'user'               => [
                'id'       => $_SESSION['user_id'],
                'name'     => $_SESSION['name'],
                'username' => $_SESSION['username'],
                'role'     => $_SESSION['role'],
            ],
            'csrf_token'         => $this->getCsrfToken(),
        ]);
    }

    /**
     * Execute Checkout (Receives JSON AJAX POST from Cashier)
     */
    public function checkout(): void
    {
        $this->requireAuth();

        // Read raw JSON input from fetch POST
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!$payload) {
            $this->json(['status' => 'error', 'message' => 'Invalid transaction payload format.'], 400);
        }

        try {
            $cashierId = (int) $_SESSION['user_id'];
            $result = $this->inventoryService->processCheckout($payload, $cashierId);

            // Store preferred order type into $_COOKIE
            if (!empty($payload['order_type'])) {
                setcookie('tuku_order_type', $payload['order_type'], time() + (86400 * 30), '/');
            }

            $this->json([
                'status'  => 'success',
                'message' => 'Order processed successfully!',
                'data'    => $result,
            ], 201);

        } catch (Exception $e) {
            $this->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Order Transaction History View
     */
    public function orders(): void
    {
        $this->requireAuth();

        $filters = [
            'search'         => trim($_GET['search'] ?? ''),
            'date'           => trim($_GET['date'] ?? ''),
            'status'         => trim($_GET['status'] ?? ''),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
        ];

        $orders = $this->saleModel->getAll($filters);

        $this->render('orders/index', [
            'title'      => 'Order History — TUKU POS',
            'orders'     => $orders,
            'filters'    => $filters,
            'csrf_token' => $this->getCsrfToken(),
        ]);
    }

    /**
     * Printable Thermal Receipt View
     */
    public function receipt(string $orderNumber): void
    {
        $this->requireAuth();

        $order = $this->saleModel->findByOrderNumber($orderNumber);
        if (!$order) {
            http_response_code(404);
            die("Order #{$orderNumber} not found.");
        }

        $this->render('orders/receipt', [
            'title' => 'Receipt #' . $order['order_number'] . ' — TUKU POS',
            'order' => $order,
        ]);
    }

    /**
     * Cancel an existing order (Admin only)
     */
    public function cancel(): void
    {
        $this->requireAdmin();

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $reason = trim($_POST['reason'] ?? 'Cancellation requested');

        if ($orderId <= 0) {
            $this->redirect('/orders');
        }

        $this->saleModel->cancelOrder($orderId, $reason);
        $this->redirect('/orders');
    }
}
