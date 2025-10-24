<?php

declare(strict_types=1);

// Basic front controller and router
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Controllers\TodoController;

$routes = [
    'GET' => [
        '/' => [TodoController::class, 'index'],
    ],
    'POST' => [
        '/todos' => [TodoController::class, 'store'],
        '/todos/toggle' => [TodoController::class, 'toggle'],
        '/todos/delete' => [TodoController::class, 'delete'],
    ],
];

$handler = $routes[$method][$uri] ?? null;
if ($handler === null) {
    http_response_code(404);
    echo 'Not Found';
    exit;
}

[$class, $action] = $handler;
$controller = new $class($container);

// CSRF very light protection for POSTs using session token
if ($method === 'POST') {
    $token = $_POST['_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        echo 'CSRF token mismatch';
        exit;
    }
}

$controller->$action();
