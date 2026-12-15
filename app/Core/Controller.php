<?php
namespace App\Core;

/**
 * Base Controller shared by all web and API controllers.
 */
abstract class Controller
{
    /**
     * Start PHP session with a cross-platform writable path.
     */
    public static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            return;
        }

        $savePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'tuku_sessions';
        if (!is_dir($savePath)) {
            @mkdir($savePath, 0777, true);
        }

        ini_set('session.save_path', $savePath);
        @session_start();
    }

    /**
     * Check whether the current session belongs to an administrator.
     */
    public static function isAdmin(): bool
    {
        return ($_SESSION['role'] ?? '') === 'admin';
    }

    /**
     * Send CORS headers for /api/* requests so mobile clients can connect.
     */
    public static function sendApiCorsHeaders(): void
    {
        if (headers_sent()) {
            return;
        }
        // shortcut: wildcard origin for local/mobile dev, lock to specific origin in production
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Accept, Authorization');
    }

    protected function render(string $viewPath, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $viewPath . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            die('View file not found: ' . htmlspecialchars($viewPath));
        }

        require $viewFile;
    }

    protected function json(array $data, int $statusCode = 200): void
    {
        if (str_starts_with($this->currentPath(), '/api/')) {
            self::sendApiCorsHeaders();
        }

        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function readJsonBody(): array
    {
        $decoded = json_decode(file_get_contents('php://input') ?: '', true);
        return is_array($decoded) ? $decoded : [];
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function isJsonRequest(): bool
    {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        return str_starts_with($this->currentPath(), '/api/') || str_contains($accept, 'application/json');
    }

    protected function requireAuth(): void
    {
        self::startSession();

        if (!empty($_SESSION['user_id'])) {
            return;
        }

        if ($this->isJsonRequest()) {
            $this->json(['status' => 'error', 'message' => 'Authentication required.'], 401);
        }

        $this->redirect('/login');
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();

        if (self::isAdmin()) {
            return;
        }

        if ($this->isJsonRequest()) {
            $this->json(['status' => 'error', 'message' => 'Admin access required.'], 403);
        }

        http_response_code(403);
        die('Access Denied: This section is restricted to TUKU Administrators.');
    }

    protected function getCsrfToken(): string
    {
        self::startSession();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    protected function validateCsrf(): bool
    {
        self::startSession();
        $token = $_POST['csrf_token'] ?? '';
        return $token !== '' && hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    private function currentPath(): string
    {
        return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    }
}
