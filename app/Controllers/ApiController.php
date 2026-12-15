<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\ForecastService;
use App\Services\InventoryService;
use Exception;

/**
 * Mobile-ready REST JSON API controller.
 * Supports both Bearer tokens (for mobile apps) and browser sessions.
 */
class ApiController extends Controller
{
    /**
     * POST /api/login — Authenticate mobile user and issue a signed Bearer token.
     */
    public function login(): void
    {
        $body     = $this->readJsonBody();
        $username = trim($body['username'] ?? $_POST['username'] ?? '');
        $password = trim($body['password'] ?? $_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->json(['status' => 'error', 'message' => 'Username and password are required.'], 400);
        }

        $user = (new User())->authenticate($username, $password);
        if (!$user) {
            $this->json(['status' => 'error', 'message' => 'Invalid username or password.'], 401);
        }

        self::startSession();
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name']     = $user['name'];
        $_SESSION['role']     = $user['role'];

        $profile = [
            'id'       => (int) $user['id'],
            'username' => $user['username'],
            'name'     => $user['name'],
            'role'     => $user['role'],
        ];

        $this->json([
            'status' => 'success',
            'data'   => [
                'token'      => self::createToken($profile),
                'token_type' => 'Bearer',
                'user'       => $profile,
            ],
        ]);
    }

    /**
     * POST /api/logout — End active session.
     */
    public function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        session_destroy();

        $this->json(['status' => 'success', 'message' => 'Logged out.']);
    }

    /**
     * GET /api/me — Return currently authenticated user profile.
     */
    public function me(): void
    {
        $user = $this->requireApiUser();

        $this->json([
            'status' => 'success',
            'data'   => $user,
        ]);
    }

    /**
     * GET /api/categories — Public menu categories list.
     */
    public function categories(): void
    {
        $categories = (new Product())->getCategories();

        $this->json([
            'status' => 'success',
            'count'  => count($categories),
            'data'   => $categories,
        ]);
    }

    /**
     * GET /api/products — Public active menu catalog (?category=kopi&search=matcha).
     */
    public function products(): void
    {
        $category = $_GET['category'] ?? 'semua';
        $search   = trim($_GET['search'] ?? '');
        $products = (new Product())->getAll($category, $search, true);

        $this->json([
            'status' => 'success',
            'count'  => count($products),
            'data'   => $products,
        ]);
    }

    /**
     * GET /api/products/{id} — Single product detail.
     */
    public function productDetail(string $id): void
    {
        $product = (new Product())->findById((int) $id);
        if (!$product) {
            $this->json(['status' => 'error', 'message' => "Product with ID {$id} not found."], 404);
        }

        $this->json([
            'status' => 'success',
            'data'   => $product,
        ]);
    }

    /**
     * GET /api/orders — Order history (Authenticated staff).
     */
    public function orders(): void
    {
        $this->requireApiUser();

        $filters = [
            'search'         => trim($_GET['search'] ?? ''),
            'date'           => trim($_GET['date'] ?? ''),
            'status'         => trim($_GET['status'] ?? ''),
            'payment_method' => trim($_GET['payment_method'] ?? ''),
        ];
        $orders = (new Sale())->getAll($filters);

        $this->json([
            'status' => 'success',
            'count'  => count($orders),
            'data'   => $orders,
        ]);
    }

    /**
     * GET /api/orders/{orderNumber} — Single order & line items receipt (Authenticated staff).
     */
    public function orderDetail(string $orderNumber): void
    {
        $this->requireApiUser();

        $order = (new Sale())->findByOrderNumber($orderNumber);
        if (!$order) {
            $this->json(['status' => 'error', 'message' => "Order {$orderNumber} not found."], 404);
        }

        $this->json([
            'status' => 'success',
            'data'   => $order,
        ]);
    }

    /**
     * POST /api/orders — Submit a mobile checkout order (Authenticated staff).
     */
    public function createOrder(): void
    {
        $user    = $this->requireApiUser();
        $payload = $this->readJsonBody();

        if (empty($payload)) {
            $this->json(['status' => 'error', 'message' => 'Invalid JSON order payload.'], 400);
        }

        try {
            $result = (new InventoryService())->processCheckout($payload, (int) $user['id']);
            $this->json([
                'status'  => 'success',
                'message' => 'Order processed successfully.',
                'data'    => $result,
            ], 201);
        } catch (Exception $e) {
            $this->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * GET /api/dashboard — Sales summary metrics (Admin only).
     */
    public function dashboard(): void
    {
        $this->requireApiUser(true);

        $saleModel = new Sale();
        $lowStock  = (new Product())->getLowStockProducts();

        $this->json([
            'status' => 'success',
            'data'   => [
                'metrics'         => $saleModel->getTodayMetrics(),
                'low_stock_count' => count($lowStock),
                'top_products'    => $saleModel->getTopProducts(5),
            ],
        ]);
    }

    /**
     * GET /api/inventory/low-stock — Low stock alerts (Admin only).
     */
    public function lowStock(): void
    {
        $this->requireApiUser(true);

        $lowStock = (new Product())->getLowStockProducts();

        $this->json([
            'status' => 'success',
            'count'  => count($lowStock),
            'data'   => $lowStock,
        ]);
    }

    /**
     * GET /api/forecast — 7-day demand forecast & restock advice (Admin only).
     */
    public function forecast(): void
    {
        $this->requireApiUser(true);

        $forecast = (new ForecastService())->generateForecast(7);

        $this->json([
            'status' => 'success',
            'count'  => count($forecast),
            'data'   => $forecast,
        ]);
    }

    /**
     * Create a stateless HMAC-SHA256 Bearer token (no extra DB table required).
     */
    public static function createToken(array $user, int $ttlSeconds = 86400): string
    {
        $payload = [
            'id'       => (int) $user['id'],
            'username' => (string) $user['username'],
            'name'     => (string) $user['name'],
            'role'     => (string) $user['role'],
            'exp'      => time() + $ttlSeconds,
        ];

        $encoded   = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');
        $signature = hash_hmac('sha256', $encoded, self::tokenSecret());

        return $encoded . '.' . $signature;
    }

    /**
     * Verify a Bearer token and return its user payload, or null if invalid/expired.
     */
    public static function verifyToken(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 2) {
            return null;
        }

        [$encoded, $signature] = $parts;
        $expected = hash_hmac('sha256', $encoded, self::tokenSecret());
        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $decoded = base64_decode(strtr($encoded, '-_', '+/'), true);
        $data    = is_string($decoded) ? json_decode($decoded, true) : null;

        if (!is_array($data) || empty($data['id']) || ($data['exp'] ?? 0) <= time()) {
            return null;
        }

        return [
            'id'       => (int) $data['id'],
            'username' => (string) ($data['username'] ?? ''),
            'name'     => (string) ($data['name'] ?? ''),
            'role'     => (string) ($data['role'] ?? 'cashier'),
        ];
    }

    private function requireApiUser(bool $adminOnly = false): array
    {
        $user = $this->resolveApiUser();
        if (!$user) {
            $this->json(['status' => 'error', 'message' => 'Authentication required.'], 401);
        }

        if ($adminOnly && $user['role'] !== 'admin') {
            $this->json(['status' => 'error', 'message' => 'Admin access required.'], 403);
        }

        return $user;
    }

    private function resolveApiUser(): ?array
    {
        // 1. Check Authorization: Bearer <token>
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if ($authHeader === '' && function_exists('getallheaders')) {
            $headers    = getallheaders();
            $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }

        if (preg_match('/^Bearer\s+(.+)$/i', trim($authHeader), $matches)) {
            return self::verifyToken(trim($matches[1]));
        }

        // 2. Fallback to active PHP session (for web/cookie clients)
        self::startSession();
        if (!empty($_SESSION['user_id'])) {
            return [
                'id'       => (int) $_SESSION['user_id'],
                'username' => (string) ($_SESSION['username'] ?? ''),
                'name'     => (string) ($_SESSION['name'] ?? ''),
                'role'     => (string) ($_SESSION['role'] ?? 'cashier'),
            ];
        }

        return null;
    }

    private static function tokenSecret(): string
    {
        // shortcut: default dev secret when APP_KEY env is unset; set APP_KEY in production and use a revocation list if needed
        return getenv('APP_KEY') ?: 'tuku-pos-dev-secret-change-me';
    }
}
