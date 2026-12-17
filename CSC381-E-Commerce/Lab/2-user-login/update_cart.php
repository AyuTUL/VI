<?php
require __DIR__ . '/config/functions.php';
require_login();
check_post();

$changeValue = post('change');
if ($changeValue !== '1' && $changeValue !== '-1') {
    flash('Invalid quantity change.');
    redirect('cart.php');
}
$change = (int) $changeValue;
$cartId = current_cart_id($pdo);

if ($cartId !== null) {
    // Quantity stays between 1 and MAX_QTY. Use Remove to delete.
    $stmt = $pdo->prepare(
        'UPDATE cart_items
         SET quantity = LEAST(GREATEST(CAST(quantity AS SIGNED) + ?, 1), ' . MAX_QTY . ')
         WHERE cart_id = ? AND product_id = ?'
    );
    $stmt->execute([$change, $cartId, (int) post('product_id')]);
}
redirect('cart.php');
