<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Services\ForecastService;

/**
 * ApiController Class
 * Provides mobile-ready RESTful JSON API endpoints for TUKU POS.
 * Supports filtering, search parameters, and structured JSON responses.
 */
class ApiController extends Controller
{
    private Product $productModel;
    private Sale $saleModel;
    private ForecastService $forecastService;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->saleModel = new Sale();
        $this->forecastService = new ForecastService();
    }

    /**
     * GET /api/products
     */
    public function products(): void
    {
        $category = $_GET['category'] ?? 'semua';
        $search = trim($_GET['search'] ?? '');

        $products = $this->productModel->getAll($category, $search, true);

        $this->json([
            'status' => 'success',
            'count'  => count($products),
            'data'   => $products,
        ]);
    }

    /**
     * GET /api/products/{id}
     */
    public function productDetail(string $id): void
    {
        $product = $this->productModel->findById((int)$id);

        if (!$product) {
            $this->json([
                'status'  => 'error',
                'message' => "Product with ID {$id} not found",
            ], 404);
        }

        $this->json([
            'status' => 'success',
            'data'   => $product,
        ]);
    }

    /**
     * GET /api/orders
     */
    public function orders(): void
    {
        $filters = [
            'search'         => trim($_GET['search'] ?? ''),
            'date'           => trim($_GET['date'] ?? ''),
            'status'         => trim($_GET['status'] ?? ''),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
        ];

        $orders = $this->saleModel->getAll($filters);

        $this->json([
            'status' => 'success',
            'count'  => count($orders),
            'data'   => $orders,
        ]);
    }

    /**
     * GET /api/dashboard
     */
    public function dashboard(): void
    {
        $metrics = $this->saleModel->getTodayMetrics();
        $lowStock = $this->productModel->getLowStockProducts();
        $topProducts = $this->saleModel->getTopProducts(5);

        $this->json([
            'status' => 'success',
            'data'   => [
                'metrics'            => $metrics,
                'low_stock_count'    => count($lowStock),
                'top_products'       => $topProducts,
            ]
        ]);
    }

    /**
     * GET /api/inventory/low-stock
     */
    public function lowStock(): void
    {
        $lowStock = $this->productModel->getLowStockProducts();

        $this->json([
            'status' => 'success',
            'count'  => count($lowStock),
            'data'   => $lowStock,
        ]);
    }

    /**
     * GET /api/forecast
     */
    public function forecast(): void
    {
        $forecast = $this->forecastService->generateForecast(7);

        $this->json([
            'status' => 'success',
            'count'  => count($forecast),
            'data'   => $forecast,
        ]);
    }
}
