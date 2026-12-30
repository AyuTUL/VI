<?php
session_start();
require __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Sign in required.']);
    exit;
}

try {
    $db = database();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $query = $db->prepare('SELECT upper_income, rate FROM tax_slabs WHERE fiscal_year = ? ORDER BY band_order');
        $query->execute(['2083/84']);
        $brackets = array_map(static fn($row) => ['upper' => $row['upper_income'] === null ? null : (float)$row['upper_income'], 'rate' => (float)$row['rate']], $query->fetchAll());
        echo json_encode(['brackets' => $brackets], JSON_THROW_ON_ERROR);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Administrator sign in required.']);
        exit;
    }
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid tax slab data.']);
        exit;
    }
    $brackets = $data['brackets'] ?? null;
    if (!is_array($brackets) || count($brackets) < 2 || count($brackets) > 10) {
        http_response_code(400);
        echo json_encode(['error' => 'Enter 2 to 10 tax bands.']);
        exit;
    }
    $lastUpper = 0;
    $clean = [];
    foreach (array_values($brackets) as $index => $band) {
        if (!is_array($band)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid tax band.']);
            exit;
        }
        $final = $index === count($brackets) - 1;
        $upper = $band['upper'] ?? null;
        $percent = $band['rate'] ?? null;
        if (
            !is_numeric($percent) || (float)$percent < 0 || (float)$percent > 100
            || ($final ? $upper !== null : (!is_numeric($upper) || (float)$upper <= $lastUpper || (float)$upper > 9999999999999.99))
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Bands must rise in order; final band needs a blank upper limit and rates from 0 to 100%.']);
            exit;
        }
        if (!$final) $lastUpper = (float)$upper;
        $clean[] = [$index + 1, $final ? null : (float)$upper, (float)$percent / 100];
    }
    $db->beginTransaction();
    $remove = $db->prepare('DELETE FROM tax_slabs WHERE fiscal_year = ?');
    $remove->execute(['2083/84']);
    $insert = $db->prepare('INSERT INTO tax_slabs (fiscal_year, band_order, upper_income, rate) VALUES (?, ?, ?, ?)');
    foreach ($clean as [$order, $upper, $rate]) $insert->execute(['2083/84', $order, $upper, $rate]);
    $db->commit();
    echo json_encode(['ok' => true]);
} catch (Throwable $error) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    http_response_code(503);
    echo json_encode(['error' => 'Could not save tax slabs. Check MySQL and import database/schema.sql.']);
}
