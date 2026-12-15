<?php
// public/index.php
// Front Controller Entry Point for TUKU POS

// 1. Simple PSR-4 Autoloader for App\* classes
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $file = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// 2. Start session once for the request
\App\Core\Controller::startSession();

// 3. Load routes and dispatch request
$router = new \App\Core\Router();
require __DIR__ . '/../routes/web.php';

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');
