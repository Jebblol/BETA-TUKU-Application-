<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Services\InventoryService;

/**
 * InventoryController Class
 * Manages inventory stock levels, low-stock threshold warnings,
 * manual restock and stocktake adjustments, and movement audit logs.
 */
class InventoryController extends Controller
{
    private Product $productModel;
    private InventoryService $inventoryService;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->inventoryService = new InventoryService();
    }

    /**
     * Inventory overview and low stock alerts
     */
    public function index(): void
    {
        $this->requireAdmin();

        $products = $this->productModel->getAll('semua', '', false);
        $lowStock = $this->productModel->getLowStockProducts();

        $this->render('inventory/index', [
            'title'     => 'Stock & Inventory Management — TUKU POS',
            'products'  => $products,
            'lowStock'  => $lowStock,
            'message'   => $_SESSION['flash_message'] ?? null,
            'csrf_token'=> $this->getCsrfToken(),
        ]);

        unset($_SESSION['flash_message']);
    }

    /**
     * Execute manual stock adjustment (Restock or stock adjustment)
     */
    public function adjust(): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $this->redirect('/inventory');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $newStock = (int) ($_POST['new_stock'] ?? 0);
        $reason = trim($_POST['reason'] ?? 'Regular stock adjustment');

        if ($productId > 0 && $newStock >= 0) {
            $this->inventoryService->adjustStock($productId, $newStock, $reason, (int)$_SESSION['user_id']);
            $_SESSION['flash_message'] = 'Stock adjusted successfully and logged into audit trail!';
        }

        $this->redirect('/inventory');
    }

    /**
     * Inventory movements audit trail history
     */
    public function movements(): void
    {
        $this->requireAdmin();

        $productId = (int) ($_GET['product_id'] ?? 0);
        $movements = $this->inventoryService->getMovements($productId, 100);
        $products = $this->productModel->getAll('semua', '', false);

        $this->render('inventory/movements', [
            'title'           => 'Stock Movement Audit Trail — TUKU POS',
            'movements'       => $movements,
            'products'        => $products,
            'selectedProduct' => $productId,
        ]);
    }
}
