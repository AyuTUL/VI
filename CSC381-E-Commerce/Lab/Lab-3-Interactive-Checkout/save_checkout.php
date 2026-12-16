<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed.']); exit; }
$address = trim($_POST['address'] ?? '');
$email = trim($_POST['email'] ?? '');
$esewaId = trim($_POST['esewa_id'] ?? '');
$signature = trim($_POST['signature'] ?? '');

if (mb_strlen($address) < 5) { http_response_code(400); echo json_encode(['error'=>'Address must contain at least 5 characters.']); exit; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo json_encode(['error'=>'Enter a valid email address.']); exit; }
if (!preg_match('/^\d{10}$/', $esewaId)) { http_response_code(400); echo json_encode(['error'=>'eSewa ID must contain exactly 10 digits.']); exit; }
if (mb_strlen($signature) < 3 || mb_strlen($signature) > 100) { http_response_code(400); echo json_encode(['error'=>'Signature must contain 3 to 100 characters.']); exit; }

try {
    $stmt = $pdo->prepare('INSERT INTO checkouts (address,esewa_id,email,signature) VALUES (?,?,?,?)');
    $stmt->execute([$address,$esewaId,$email,$signature]);
    echo json_encode(['message'=>'Checkout details saved successfully.']);
} catch (Throwable $e) {
    error_log($e->getMessage()); http_response_code(500);
    echo json_encode(['error'=>'Could not save checkout details. Check the database connection.']);
}
?>
