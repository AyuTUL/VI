<?php
session_start(); require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $password = $_POST['password'] ?? '';
if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    header('Location: index.php?error=' . urlencode('Enter a name, valid email and password of at least 6 characters.')); exit;
}
try {
    $stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
    $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$pdo->lastInsertId(); $_SESSION['user_name'] = $name;
    header('Location: products.php'); exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') { header('Location: index.php?error=' . urlencode('This email is already registered.')); exit; }
    error_log($e->getMessage()); exit('Registration failed. Check your database.');
}
?>
