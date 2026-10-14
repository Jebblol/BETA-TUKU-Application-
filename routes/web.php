<?php
// routes/web.php
// Application URL Routing configuration mapping paths to controllers

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\SaleController;
use App\Controllers\DashboardController;
use App\Controllers\ProductController;
use App\Controllers\InventoryController;
use App\Controllers\ForecastController;
use App\Controllers\UserController;
use App\Controllers\ApiController;

/** @var Router $router */

// 1. Root, Authentication & Language Routes
$router->get('/',           [SaleController::class, 'pos']);
$router->get('/login',      [AuthController::class, 'showLogin']);
$router->post('/login',     [AuthController::class, 'processLogin']);
$router->get('/logout',     [AuthController::class, 'logout']);
$router->get('/lang/{code}', function(string $code) {
    \App\Core\Lang::set($code);
    $referer = $_SERVER['HTTP_REFERER'] ?? '/pos';
    header("Location: " . $referer);
    exit;
});

// 2. Point of Sale (POS) & Checkout
$router->get('/pos',        [SaleController::class, 'pos']);
$router->post('/pos/checkout', [SaleController::class, 'checkout']);

// 3. Sales Dashboard
$router->get('/dashboard',  [DashboardController::class, 'index']);

// 4. Orders & Receipts
$router->get('/orders',     [SaleController::class, 'orders']);
$router->get('/receipt/{orderNumber}', [SaleController::class, 'receipt']);
$router->post('/orders/cancel', [SaleController::class, 'cancel']);

// 5. Product Catalog Management (CRUD)
$router->get('/products',        [ProductController::class, 'index']);
$router->get('/products/create', [ProductController::class, 'create']);
$router->post('/products/store', [ProductController::class, 'store']);
$router->get('/products/edit/{id}', [ProductController::class, 'edit']);
$router->post('/products/update/{id}', [ProductController::class, 'update']);

// 6. Inventory & Stock Movement Audit Trail
$router->get('/inventory',           [InventoryController::class, 'index']);
$router->post('/inventory/adjust',   [InventoryController::class, 'adjust']);
$router->get('/inventory/movements', [InventoryController::class, 'movements']);

// 7. AI Sales Forecasting & Restocking Insights
$router->get('/forecast',   [ForecastController::class, 'index']);

// 8. User & Staff Management (Admin)
$router->get('/users',      [UserController::class, 'index']);
$router->post('/users/store', [UserController::class, 'store']);

// 9. Mobile REST API Endpoints
$router->get('/api/products',             [ApiController::class, 'products']);
$router->get('/api/products/{id}',        [ApiController::class, 'productDetail']);
$router->get('/api/orders',               [ApiController::class, 'orders']);
$router->get('/api/dashboard',            [ApiController::class, 'dashboard']);
$router->get('/api/inventory/low-stock',  [ApiController::class, 'lowStock']);
$router->get('/api/forecast',             [ApiController::class, 'forecast']);
