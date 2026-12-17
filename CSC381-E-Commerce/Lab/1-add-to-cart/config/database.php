<?php
// Change these if your MySQL settings differ from XAMPP defaults.
const DB_HOST = 'localhost';
const DB_NAME = '1-add-to-cart';
const DB_USER = 'root';
const DB_PASS = '';

// Any uncaught error: log the detail, show the user a safe message.
set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Something went wrong. Check that MySQL is running and database/setup.sql is imported.';
    exit();
});

$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
    DB_USER,
    DB_PASS,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);
