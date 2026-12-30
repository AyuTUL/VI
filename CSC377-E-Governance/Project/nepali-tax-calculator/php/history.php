<?php
require __DIR__ . '/db.php';
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (($_SESSION['role'] ?? '') !== 'citizen') {
    http_response_code(403);
    echo json_encode(['error' => 'Citizen access required.']);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $rows = database()->query('SELECT id, calculator, fiscal_year, result_text, created_at FROM calculations ORDER BY id DESC LIMIT 100')->fetchAll();
        echo json_encode(['rows' => $rows], JSON_THROW_ON_ERROR);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (
            !is_array($data) || !in_array($data['calculator'] ?? '', ['income', 'vat', 'business'], true)
            || !is_string($data['fiscal_year'] ?? null) || !preg_match('/^\d{4}\/\d{2}$/', $data['fiscal_year'])
            || !is_string($data['result_text'] ?? null) || trim($data['result_text']) === ''
            || strlen($data['result_text']) > 20000
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid calculation record.']);
            exit;
        }
        $statement = database()->prepare('INSERT INTO calculations (calculator, fiscal_year, result_text) VALUES (?, ?, ?)');
        $statement->execute([$data['calculator'], $data['fiscal_year'], $data['result_text']]);
        echo json_encode(['id' => database()->lastInsertId()]);
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not supported.']);
    }
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode(['error' => 'Database unavailable. Check MySQL and import database/schema.sql.']);
}
