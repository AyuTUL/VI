<?php
require __DIR__ . '/config/functions.php';
$userId = require_login();
check_post();

if (!isset($_SESSION['order_token']) || !hash_equals($_SESSION['order_token'], post('order_token'))) {
    flash('This checkout form was already used or is out of date.');
    redirect('cart.php');
}

$name = post('name');
$email = post('email');
$phone = post('phone');
$address = post('address');
$billingAddress = post('billing_address');
$emailSignature = post('email_signature');

$error = '';
if ($name === '' || mb_strlen($name) > 100) {
    $error = 'Enter your full name.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $error = 'Enter a valid email address.';
} elseif (!preg_match('/^[0-9+ \-]{7,20}$/D', $phone)) {
    $error = 'Enter a valid phone number.';
} elseif (mb_strlen($address) < 5 || mb_strlen($address) > 255) {
    $error = 'Delivery address must be 5 to 255 characters.';
} elseif (mb_strlen($billingAddress) < 5 || mb_strlen($billingAddress) > 255) {
    $error = 'Billing address must be 5 to 255 characters.';
} elseif (mb_strlen($emailSignature) < 3 || mb_strlen($emailSignature) > 100) {
    $error = 'Email signature must be 3 to 100 characters.';
}
if ($error !== '') {
    flash($error);
    $_SESSION['old'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'billing_address' => $billingAddress,
        'email_signature' => $emailSignature,
    ];
    redirect('checkout.php');
}

try {
    $pdo->beginTransaction();

    // FOR UPDATE locks the cart: a second submit must wait, then finds it empty.
    $stmt = $pdo->prepare('SELECT cart_id FROM carts WHERE user_id = ? FOR UPDATE');
    $stmt->execute([$userId]);
    $cartId = $stmt->fetchColumn();

    // Prices come from the database, never from the browser.
    $stmt = $pdo->prepare(
        'SELECT ci.product_id, ci.quantity, p.price, p.price * ci.quantity AS subtotal
         FROM cart_items ci JOIN products p ON p.product_id = ci.product_id
         WHERE ci.cart_id = ? FOR UPDATE'
    );
    $stmt->execute([$cartId ?: 0]);
    $items = $stmt->fetchAll();

    if (!$items) {
        $pdo->rollBack();
        flash('Your cart is empty.');
        redirect('cart.php');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO orders (user_id, customer_name, email, phone, delivery_address, billing_address, email_signature, total_amount)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $name, $email, $phone, $address, $billingAddress, $emailSignature, cart_total($items)]);
    $orderId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
    foreach ($items as $item) {
        $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
    }

    $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?')->execute([$cartId]);
    $pdo->commit();
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();   // nothing saved, cart stays
    }
    error_log($ex->getMessage());
    flash('Order failed. Your cart was kept. Try again.');
    redirect('cart.php');
}

unset($_SESSION['order_token']);
redirect('order_confirmation.php?id=' . $orderId);
