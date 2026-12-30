<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
require __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request.']);
        exit;
    }
    if (($data['action'] ?? '') === 'logout') {
        $_SESSION = [];
        session_destroy();
        echo json_encode(['ok' => true]);
        exit;
    }
    $email = $data['email'] ?? '';
    $email = is_string($email) ? strtolower(trim($email)) : '';
    $password = $data['password'] ?? '';
    $role = $data['role'] ?? 'citizen';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !is_string($password) || strlen($password) < 8 || !in_array($role, ['citizen', 'admin'], true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Enter a valid email and password of at least 8 characters.']);
        exit;
    }
    if (($data['action'] ?? '') === 'register') {
        $name = $data['name'] ?? '';
        $name = is_string($name) ? trim($name) : '';
        if ($name === '' || strlen($name) > 120) {
            http_response_code(400);
            echo json_encode(['error' => 'Enter your name.']);
            exit;
        }
        $insert = database()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        try {
            $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        } catch (PDOException $error) {
            if ($error->getCode() === '23000') {
                http_response_code(409);
                echo json_encode(['error' => 'Email already registered. Sign in instead.']);
                exit;
            }
            throw $error;
        }
        $user = ['id' => database()->lastInsertId(), 'name' => $name, 'role' => $role];
    } elseif (($data['action'] ?? '') === 'login') {
        $query = database()->prepare('SELECT id, name, password_hash, role FROM users WHERE email = ?');
        $query->execute([$email]);
        $user = $query->fetch();
        if (!$user || $user['role'] !== $role || !password_verify($password, $user['password_hash'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Email, password, or account type did not match.']);
            exit;
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Unsupported action.']);
        exit;
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];
    echo json_encode(['ok' => true]);
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode(['error' => 'Database unavailable. Import database/schema.sql and check MySQL.']);
}
