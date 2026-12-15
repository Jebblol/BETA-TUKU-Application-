<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Services\ForecastService;

/**
 * ForecastController Class
 * Manages the AI Sales Forecasting & Demand Planning user interface.
 * Shows 7-day projected demand, MAE accuracy metrics, confidence levels, and restock quantities.
 */
class ForecastController extends Controller
{
    private ForecastService $forecastService;

    public function __construct()
    {
        $this->forecastService = new ForecastService();
    }

    /**
     * AI Demand Forecast & Restock Insights view
     */
    public function index(): void
    {
        $this->requireAdmin();

        $forecastList = $this->forecastService->generateForecast(7);

        $this->render('forecast/index', [
            'title'        => 'AI Demand Forecasting & Restock — TUKU POS',
            'forecastList' => $forecastList,
        ]);
    }
}
