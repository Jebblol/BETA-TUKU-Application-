<?php
namespace App\Core;

/**
 * Controller Class
 * Base parent class for all controllers in the TUKU POS application.
 * Demonstrates Object-Oriented Programming (OOP) inheritance and common utilities.
 */
abstract class Controller
{
    /**
     * Render a PHP view file and pass data array
     */
    protected function render(string $viewPath, array $data = []): void
    {
        // Extract array keys to local variables for views (e.g. ['title' => 'POS'] becomes $title)
        extract($data);

        $viewFile = __DIR__ . '/../Views/' . $viewPath . '.php';

        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            die("View file not found: " . htmlspecialchars($viewPath));
        }
    }

    /**
     * Return JSON response for REST API endpoints
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Redirect browser to a URL
     */
    protected function redirect(string $url): void
    {
        header("Location: " . $url);
        exit;
    }

    /**
     * Verify that the user is authenticated via $_SESSION
     */
    protected function requireAuth(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            if (!is_dir('/tmp/php_sessions')) {
                @mkdir('/tmp/php_sessions', 0777, true);
            }
            ini_set('session.save_path', '/tmp/php_sessions');
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    /**
     * Restrict route access to Administrator role only
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();

        if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            die("Access Denied: This section is restricted to TUKU Administrators.");
        }
    }

    /**
     * Get or initialize CSRF security token in $_SESSION
     */
    protected function getCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Validate CSRF token sent from $_POST
     */
    protected function validateCsrf(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $token = $_POST['csrf_token'] ?? '';
        return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }
}
