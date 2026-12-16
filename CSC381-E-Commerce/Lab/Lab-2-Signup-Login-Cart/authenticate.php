<?php
session_start(); require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }
$email = strtolower(trim($_POST['email'] ?? '')); $password = $_POST['password'] ?? '';
$stmt = $pdo->prepare('SELECT id,name,password FROM users WHERE email = ?');
$stmt->execute([$email]); $user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password'])) {
    header('Location: login.php?error=' . urlencode('Invalid email or password.')); exit;
}
session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id']; $_SESSION['user_name'] = $user['name'];
header('Location: products.php'); exit;
?>
