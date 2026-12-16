<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$product = trim($_POST['product'] ?? '');
$price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6 ||
    !$phone || !$address || !$product || !$price || $price <= 0) {
    exit('Invalid or incomplete form data. <a href="javascript:history.back()">Go back</a>');
}

try {
    $pdo->beginTransaction();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name,email,password,phone,address) VALUES (?,?,?,?,?)');
    $stmt->execute([$name, $email, $hash, $phone, $address]);
    $userId = $pdo->lastInsertId();

    $stmt = $pdo->prepare('INSERT INTO orders (user_id,product_name,price) VALUES (?,?,?)');
    $stmt->execute([$userId, $product, $price]);
    $pdo->commit();
    header('Location: success.php'); exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log($e->getMessage());
    http_response_code(500);
    exit('Could not save the order. Check the database and try again.');
}
?>
