<?php
// index.php — Front Controller (Router)

session_start();

define('APP_ROOT', __DIR__);

require_once APP_ROOT . '/config/database.php';
require_once APP_ROOT . '/app/controllers/Controller.php';

$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// Routing table
$routes = [
    'dashboard'    => ['controller' => 'DashboardController',    'file' => 'DashboardController.php'],
    'categories'   => ['controller' => 'CategoryController',     'file' => 'CategoryController.php'],
    'products'     => ['controller' => 'ProductController',      'file' => 'ProductController.php'],
    'suppliers'    => ['controller' => 'SupplierController',     'file' => 'SupplierController.php'],
    'transactions' => ['controller' => 'TransactionController',  'file' => 'TransactionController.php'],
];

if (!isset($routes[$page])) {
    http_response_code(404);
    die('<h1 style="font-family:sans-serif;color:#fff;background:#0b0f1a;min-height:100vh;display:flex;align-items:center;justify-content:center;margin:0;padding:40px;">404 — Halaman tidak ditemukan</h1>');
}

$route = $routes[$page];
require_once APP_ROOT . '/app/controllers/' . $route['file'];

$controller = new $route['controller']();

// Allowed actions per page
$allowedActions = [
    'dashboard'    => ['index'],
    'categories'   => ['index', 'create', 'edit', 'delete'],
    'products'     => ['index', 'create', 'edit', 'delete'],
    'suppliers'    => ['index', 'create', 'edit', 'delete'],
    'transactions' => ['index', 'create', 'detail', 'updateStatus'],
];

$allowed = $allowedActions[$page] ?? ['index'];
if (!in_array($action, $allowed)) {
    $action = 'index';
}

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    $controller->index();
}
