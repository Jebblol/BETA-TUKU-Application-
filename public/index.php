<?php
// public/index.php
// Front Controller Entry Point for TUKU POS Web Application

// 1. Session start with safe writable path
if (session_status() === PHP_SESSION_NONE) {
    if (!is_dir('/tmp/php_sessions')) {
        @mkdir('/tmp/php_sessions', 0777, true);
    }
    ini_set('session.save_path', '/tmp/php_sessions');
    session_start();
}

// 2. Simple PSR-4 Autoloader (Native PHP, easy to understand without Composer)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// 3. Load Router & Register Routes
$router = new \App\Core\Router();
require __DIR__ . '/../routes/web.php';

// 4. Dispatch Current Request
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($requestUri, $requestMethod);
