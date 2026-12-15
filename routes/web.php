<?php
// routes/web.php
// Application URL routing mapping paths to controllers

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

// 1. Auth & Language
$router->get('/',            [SaleController::class, 'pos']);
$router->get('/login',       [AuthController::class, 'showLogin']);
$router->post('/login',      [AuthController::class, 'processLogin']);
$router->get('/logout',      [AuthController::class, 'logout']);
$router->get('/lang/{code}', function (string $code): void {
    \App\Core\Lang::set($code);
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/pos'));
    exit;
});

// 2. Cashier POS & Orders (Cashier + Admin)
$router->get('/pos',                  [SaleController::class, 'pos']);
$router->post('/pos/checkout',        [SaleController::class, 'checkout']);
$router->get('/orders',               [SaleController::class, 'orders']);
$router->get('/receipt/{orderNumber}', [SaleController::class, 'receipt']);
$router->post('/orders/cancel',       [SaleController::class, 'cancel']);

// 3. Admin Panel (Hidden & restricted to Admin accounts)
$router->get('/dashboard',             [DashboardController::class, 'index']);
$router->get('/products',              [ProductController::class, 'index']);
$router->get('/products/create',       [ProductController::class, 'create']);
$router->post('/products/store',       [ProductController::class, 'store']);
$router->get('/products/edit/{id}',    [ProductController::class, 'edit']);
$router->post('/products/update/{id}', [ProductController::class, 'update']);
$router->get('/inventory',             [InventoryController::class, 'index']);
$router->post('/inventory/adjust',     [InventoryController::class, 'adjust']);
$router->get('/inventory/movements',   [InventoryController::class, 'movements']);
$router->get('/forecast',              [ForecastController::class, 'index']);
$router->get('/users',                 [UserController::class, 'index']);
$router->post('/users/store',          [UserController::class, 'store']);

// 4. Mobile JSON API
$router->post('/api/login',               [ApiController::class, 'login']);
$router->post('/api/logout',              [ApiController::class, 'logout']);
$router->get('/api/me',                   [ApiController::class, 'me']);
$router->get('/api/categories',           [ApiController::class, 'categories']);
$router->get('/api/products',             [ApiController::class, 'products']);
$router->get('/api/products/{id}',        [ApiController::class, 'productDetail']);
$router->get('/api/orders',               [ApiController::class, 'orders']);
$router->get('/api/orders/{orderNumber}', [ApiController::class, 'orderDetail']);
$router->post('/api/orders',              [ApiController::class, 'createOrder']);
$router->get('/api/dashboard',            [ApiController::class, 'dashboard']);
$router->get('/api/inventory/low-stock',  [ApiController::class, 'lowStock']);
$router->get('/api/forecast',             [ApiController::class, 'forecast']);
