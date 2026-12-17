<?php
require __DIR__ . '/config/functions.php';
require_login();
check_post();

$cartId = current_cart_id($pdo);
if ($cartId !== null) {
    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ? AND product_id = ?');
    $stmt->execute([$cartId, (int) post('product_id')]);
    flash('Item removed.');
}
redirect('cart.php');
