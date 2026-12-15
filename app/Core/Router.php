<?php
namespace App\Core;

/**
 * Simple HTTP Router supporting static routes, {param} placeholders, and API CORS preflight.
 */
class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array|callable $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = rtrim(parse_url($uri, PHP_URL_PATH) ?: '/', '/') ?: '/';
        $isApi = str_starts_with($path, '/api/');

        // Handle CORS preflight requests from mobile/web API clients
        if ($isApi && $method === 'OPTIONS') {
            Controller::sendApiCorsHeaders();
            http_response_code(204);
            return;
        }

        if ($isApi) {
            Controller::sendApiCorsHeaders();
        }

        if (!isset($this->routes[$method])) {
            $this->sendError(405, $isApi, 'Method Not Allowed');
            return;
        }

        // Exact match
        if (isset($this->routes[$method][$path])) {
            $this->invoke($this->routes[$method][$path]);
            return;
        }

        // Dynamic parameter match (e.g. /api/products/{id})
        foreach ($this->routes[$method] as $pattern => $handler) {
            if (!str_contains($pattern, '{')) {
                continue;
            }

            $regex = '#^' . preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $pattern) . '$#';
            if (preg_match($regex, $path, $matches)) {
                $params = array_values(array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
                $this->invoke($handler, $params);
                return;
            }
        }

        $this->sendError(404, $isApi, $isApi ? 'API endpoint not found' : 'Page Not Found');
    }

    private function invoke(array|callable $handler, array $params = []): void
    {
        if (is_callable($handler)) {
            $handler(...$params);
            return;
        }

        [$controllerClass, $action] = $handler;
        $controller = new $controllerClass();
        $controller->$action(...$params);
    }

    private function sendError(int $code, bool $isApi, string $message): void
    {
        http_response_code($code);
        if ($isApi) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
            }
            echo json_encode(['status' => 'error', 'message' => $message], JSON_UNESCAPED_UNICODE);
            return;
        }
        echo "<h1>{$code} {$message}</h1><p>The requested page was not found on TUKU POS.</p>";
    }
}
