<?php
session_start(); require 'db.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: products.php'); exit; }
$product = trim($_POST['product'] ?? ''); $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
$allowed = ['PlayStation 5 Console' => 75000, 'Canon EOS Camera' => 92000];
if (!isset($allowed[$product]) || (float)$price !== (float)$allowed[$product]) { exit('Invalid product selection.'); }
$stmt = $pdo->prepare('INSERT INTO orders (user_id,product_name,price) VALUES (?,?,?)');
$stmt->execute([$_SESSION['user_id'], $product, $price]);
$_SESSION['last_order'] = $product;
header('Location: success.php'); exit;
?>
