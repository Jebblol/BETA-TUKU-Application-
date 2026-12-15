<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Services\ForecastService;

/**
 * DashboardController Class
 * Displays operational sales metrics, Chart.js trend visualization,
 * top-selling beverages, and AI-powered restocking demand insights.
 */
class DashboardController extends Controller
{
    private Sale $saleModel;
    private Product $productModel;
    private ForecastService $forecastService;

    public function __construct()
    {
        $this->saleModel = new Sale();
        $this->productModel = new Product();
        $this->forecastService = new ForecastService();
    }

    /**
     * Main Dashboard View
     */
    public function index(): void
    {
        $this->requireAdmin();

        // 1. Today's live sales metrics
        $metrics = $this->saleModel->getTodayMetrics();

        // 2. Low stock threshold alert items
        $lowStockProducts = $this->productModel->getLowStockProducts();

        // 3. Past 7 days sales trend for Chart.js
        $salesTrend = $this->saleModel->getWeeklySalesTrend();

        // 4. Top selling products
        $topProducts = $this->saleModel->getTopProducts(5);

        // 5. Recent 5 completed transactions
        $recentOrders = $this->saleModel->getAll(['limit' => 5]);

        // 6. AI predictive restocking insights
        $forecastData = $this->forecastService->generateForecast(7);
        $topRestockSuggestions = array_slice($forecastData, 0, 3);

        $this->render('dashboard/index', [
            'title'                 => 'Sales Dashboard — TUKU POS',
            'metrics'               => $metrics,
            'lowStockCount'         => count($lowStockProducts),
            'lowStockProducts'      => $lowStockProducts,
            'salesTrend'            => $salesTrend,
            'topProducts'           => $topProducts,
            'recentOrders'          => $recentOrders,
            'topRestockSuggestions' => $topRestockSuggestions,
            'user'                  => [
                'name' => $_SESSION['name'],
                'role' => $_SESSION['role'],
            ],
        ]);
    }
}
