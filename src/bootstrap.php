<?php

declare(strict_types=1);

namespace App;

use PDO;

session_start();

// Simple service container
$container = [];

// CSRF token creation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

// Ensure storage directory and database file exist
$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0777, true);
}
$dbFile = $storageDir . '/database.sqlite';
$initialize = !file_exists($dbFile);

$pdo = new PDO('sqlite:' . $dbFile, options: [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

if ($initialize) {
    $pdo->exec('CREATE TABLE todos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        completed INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL
    )');
}

$container['pdo'] = $pdo;
$container['csrf'] = $_SESSION['csrf_token'];
