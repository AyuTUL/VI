<?php
require __DIR__ . '/config/functions.php';
require_login();
check_post();

$productId = (int) post('product_id');
$stmt = $pdo->prepare('SELECT product_id, name FROM products WHERE product_id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if ($product) {
    // UNIQUE (cart_id, product_id) makes a second add raise quantity, not add a row.
    $stmt = $pdo->prepare(
        'INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, 1)
         ON DUPLICATE KEY UPDATE quantity = LEAST(quantity + 1, ' . MAX_QTY . ')'
    );
    $stmt->execute([current_cart_id($pdo, true), $product['product_id']]);
    flash($product['name'] . ' added to your cart.');
} else {
    flash('Product not found.');
}
redirect('index.php');
