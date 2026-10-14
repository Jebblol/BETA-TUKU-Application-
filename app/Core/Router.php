<?php
namespace App\Core;

/**
 * Router Class
 * Maps incoming HTTP requests (URI and Method) to the appropriate Controller and Action.
 * Supports static routes and dynamic parameter extraction (e.g. /api/products/{id}).
 */
class Router
{
    private array $routes = [];

    /**
     * Register a GET route
     */
    public function get(string $path, array|callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    /**
     * Register a POST route
     */
    public function post(string $path, array|callable $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    /**
     * Dispatch the current HTTP request
     */
    public function dispatch(string $uri, string $method): void
    {
        // Strip query string from URI (e.g. /pos?kategori=kopi -> /pos)
        $parsedUrl = parse_url($uri, PHP_URL_PATH);
        $path = rtrim($parsedUrl, '/') ?: '/';

        if (!isset($this->routes[$method])) {
            http_response_code(405);
            echo "405 Method Not Allowed";
            return;
        }

        // Check exact match route first
        if (isset($this->routes[$method][$path])) {
            $handler = $this->routes[$method][$path];
            if (is_callable($handler)) {
                $handler();
            } else {
                [$controllerClass, $action] = $handler;
                $controller = new $controllerClass();
                $controller->$action();
            }
            return;
        }

        // Check routes with dynamic route parameters {id}
        foreach ($this->routes[$method] as $routePattern => $handler) {
            $regex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $routePattern);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                if (is_callable($handler)) {
                    call_user_func_array($handler, $params);
                } else {
                    [$controllerClass, $action] = $handler;
                    $controller = new $controllerClass();
                    call_user_func_array([$controller, $action], $params);
                }
                return;
            }
        }

        // If no matching route found
        http_response_code(404);
        if (str_starts_with($path, '/api/')) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'API endpoint not found']);
        } else {
            echo "<h1>404 Page Not Found</h1><p>The requested page was not found on TUKU POS.</p>";
        }
    }
}
