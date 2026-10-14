<?php
namespace App\Services;

use App\Core\Database;
use PDO;

/**
 * ForecastService Class
 * Artificial Intelligence (AI) predictive analytics for TUKU demand forecasting
 * and inventory restocking recommendations over a 7-day planning horizon.
 *
 * Algorithm: Time-Series Weighted Moving Average with Growth Trend Detection
 * and Mean Absolute Error (MAE) model accuracy tracking.
 */
class ForecastService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Generate 7-day demand forecasts for all active products
     */
    public function generateForecast(int $daysAhead = 7): array
    {
        // 1. Retrieve all active products
        $stmt = $this->db->query("
            SELECT p.id, p.code, p.name, p.stock, p.min_stock, p.price, p.cost_price, c.name AS category_name
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE p.is_active = 1
            ORDER BY p.id ASC
        ");
        $products = $stmt->fetchAll();

        $forecastResults = [];

        foreach ($products as $product) {
            $productId = (int) $product['id'];

            // 2. Fetch daily sales history (past 14 days)
            $history = $this->getProductDailySalesHistory($productId, 14);

            // 3. Compute forecast estimates and restocking recommendations
            $prediction = $this->calculateForecastForProduct($history, (int)$product['stock'], (int)$product['min_stock'], $daysAhead);

            $forecastResults[] = array_merge($product, $prediction);
        }

        // Sort descending by highest restocking urgency
        usort($forecastResults, function ($a, $b) {
            return $b['recommended_restock'] <=> $a['recommended_restock'];
        });

        return $forecastResults;
    }

    /**
     * Retrieve daily historical sales quantities from MySQL
     */
    public function getProductDailySalesHistory(int $productId, int $days = 14): array
    {
        $sql = "
            SELECT 
                DATE(o.created_at) AS sale_date,
                COALESCE(SUM(oi.quantity), 0) AS quantity
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            WHERE oi.product_id = :product_id
              AND o.status = 'completed'
              AND o.created_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
            GROUP BY DATE(o.created_at)
            ORDER BY sale_date ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll();
        $historyMap = [];
        foreach ($rows as $row) {
            $historyMap[$row['sale_date']] = (int) $row['quantity'];
        }

        // Fill gap dates with 0 sales for consistent time-series analysis
        $completeHistory = [];
        for ($i = $days; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $completeHistory[] = [
                'date' => $date,
                'quantity' => $historyMap[$date] ?? 0
            ];
        }

        return $completeHistory;
    }

    /**
     * Calculate WMA + Trend factor + Safety Stock buffer
     */
    public function calculateForecastForProduct(array $history, int $currentStock, int $minStock, int $daysAhead = 7): array
    {
        $quantities = array_column($history, 'quantity');
        $dataPoints = count($quantities);

        // If sales history is insufficient (< 3 sales recorded)
        $totalSold = array_sum($quantities);
        $isSimulatedBaseline = ($totalSold === 0);

        if ($isSimulatedBaseline) {
            // Baseline default for newly launched items or demo store
            $dailyAverage = 5.0; // Moderate retail baseline estimate
            $trendFactor = 1.0;
            $mae = 0.0;
            $confidence = 60.0;
            $assumption = "Insufficient historical transactions recorded. Using calibrated coffee retail baseline (5 cups/day).";
        } else {
            // Past 7 days slice for Weighted Moving Average
            $recent = array_slice($quantities, -7);
            $weights = [1, 1.2, 1.5, 2.0, 2.5, 3.0, 4.0]; // Recent days have exponentially higher weights
            $weightSum = 0;
            $weightedTotal = 0;

            for ($i = 0; $i < count($recent); $i++) {
                $w = $weights[$i] ?? 1.0;
                $weightedTotal += ($recent[$i] * $w);
                $weightSum += $w;
            }

            $dailyAverage = $weightSum > 0 ? ($weightedTotal / $weightSum) : 0;

            // Trend Factor calculation (recent 3 days vs prior 3 days)
            $firstHalf = array_slice($recent, 0, 3);
            $secondHalf = array_slice($recent, -3);
            $avgFirst = count($firstHalf) ? (array_sum($firstHalf) / count($firstHalf)) : 1;
            $avgSecond = count($secondHalf) ? (array_sum($secondHalf) / count($secondHalf)) : 1;

            $trendFactor = $avgFirst > 0 ? ($avgSecond / $avgFirst) : 1.0;
            $trendFactor = max(0.8, min(1.3, $trendFactor)); // Clamped between 80% - 130%

            // Calculate Mean Absolute Error (MAE)
            $errors = [];
            for ($i = 1; $i < count($recent); $i++) {
                $predictedStep = $recent[$i - 1]; // One-step ahead prediction
                $actualStep = $recent[$i];
                $errors[] = abs($actualStep - $predictedStep);
            }
            $mae = count($errors) ? round(array_sum($errors) / count($errors), 2) : 1.5;
            $confidence = max(70.0, min(95.0, 95.0 - ($mae * 5)));

            $assumption = sprintf(
                "Calculated via Weighted Moving Average (7-day window) with %.2fx trend factor and MAE of %.2f cups.",
                $trendFactor,
                $mae
            );
        }

        // Projected 7-day demand volume
        $estimatedDailyDemand = round($dailyAverage * $trendFactor, 1);
        $totalEstimatedDemand = (int) ceil($estimatedDailyDemand * $daysAhead);

        // Recommended Restock = (Forecast Demand + Safety Stock Buffer) - Current Stock
        $safetyStock = max($minStock, (int) ceil($estimatedDailyDemand * 1.5));
        $grossNeed = $totalEstimatedDemand + $safetyStock;
        $recommendedRestock = max(0, $grossNeed - $currentStock);

        // Urgency Status
        $stockStatus = 'OPTIMAL';
        if ($currentStock <= 0) {
            $stockStatus = 'OUT OF STOCK';
        } elseif ($currentStock <= $minStock) {
            $stockStatus = 'LOW STOCK';
        } elseif ($currentStock < $totalEstimatedDemand) {
            $stockStatus = 'RESTOCK NEEDED';
        }

        return [
            'daily_predicted'     => $estimatedDailyDemand,
            'total_predicted'     => $totalEstimatedDemand,
            'recommended_restock' => $recommendedRestock,
            'confidence_score'    => round($confidence, 1),
            'mae'                 => $mae,
            'status'              => $stockStatus,
            'assumption'          => $assumption,
            'is_simulated'        => $isSimulatedBaseline,
        ];
    }
}
