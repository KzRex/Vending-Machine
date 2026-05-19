<?php
/**
 * Vending Machine Application Entry Point
 * 
 * This file serves as the main entry point for all requests.
 */

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Autoloader
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../src/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Get the relative class name
    $relativeClass = substr($class, $len);

    // Replace namespace separators with directory separators
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Start session
\App\Core\Auth::startSession();

// Create router
$router = new \App\Core\Router();

// Register web controllers
$router->registerController(\App\Controllers\AuthController::class);
$router->registerController(\App\Controllers\ProductsController::class);
$router->registerController(\App\Controllers\AdminController::class);

// Register API controllers
$router->registerController(\App\Api\ProductApiController::class);
$router->registerController(\App\Api\AuthApiController::class);

// Home route
$router->get('/', function () {
    \App\Core\Auth::requireAuth();
    header('Location: /products');
    exit;
});

// Dispatch the request
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
