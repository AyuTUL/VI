<?php
session_start();
require __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Administrator sign in required.']);
    exit;
}

try {
    $db = database();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $users = $db->query('SELECT id, name, email, role, created_at FROM users ORDER BY id')->fetchAll();
        echo json_encode(['users' => $users], JSON_THROW_ON_ERROR);
        exit;
    }
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid user action.']);
        exit;
    }
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$id || $id === (int)$_SESSION['user_id']) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid user action.']);
        exit;
    }
    $lookup = $db->prepare('SELECT role FROM users WHERE id = ?');
    $lookup->execute([$id]);
    $currentRole = $lookup->fetchColumn();
    if ($currentRole === false) {
        http_response_code(404);
        echo json_encode(['error' => 'User not found.']);
        exit;
    }
    $action = $data['action'] ?? '';
    $role = $data['role'] ?? '';
    if ($action === 'role' && !in_array($role, ['citizen', 'admin'], true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid role.']);
        exit;
    }
    if (
        $currentRole === 'admin' && (($action === 'delete') || ($action === 'role' && $role === 'citizen'))
        && (int)$db->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() < 2
    ) {
        http_response_code(409);
        echo json_encode(['error' => 'Keep at least one admin account.']);
        exit;
    }
    if ($action === 'role') {
        $update = $db->prepare('UPDATE users SET role = ? WHERE id = ?');
        $update->execute([$role, $id]);
    } elseif ($action === 'delete') {
        $delete = $db->prepare('DELETE FROM users WHERE id = ?');
        $delete->execute([$id]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Unsupported user action.']);
        exit;
    }
    echo json_encode(['ok' => true]);
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode(['error' => 'Database unavailable. Check MySQL and import database/schema.sql.']);
}
