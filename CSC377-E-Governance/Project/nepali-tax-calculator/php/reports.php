<?php
require __DIR__ . '/db.php';
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Administrator sign in required.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not supported.']);
    exit;
}
try {
    $rows = database()->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS month,
        calculator, COUNT(*) AS total FROM calculations
        GROUP BY DATE_FORMAT(created_at, '%Y-%m'), calculator
        ORDER BY month DESC, calculator")->fetchAll();
    echo json_encode(['rows' => $rows], JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode(['error' => 'Database unavailable. Check MySQL and import database/schema.sql.']);
}
