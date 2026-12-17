<?php
require __DIR__ . '/config/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_post();

    if (post('payment_method') !== 'demo') {
        flash('Choose the demo payment option to continue.');
        redirect('checkout.php');
    }

    $cartId = current_cart_id($pdo);
    if ($cartId === null) {
        flash('Your cart is empty.');
        redirect('cart.php');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'SELECT p.name, p.price, ci.quantity, p.price * ci.quantity AS subtotal
             FROM cart_items ci
             JOIN products p ON p.product_id = ci.product_id
             WHERE ci.cart_id = ?
             FOR UPDATE'
        );
        $stmt->execute([$cartId]);
        $items = $stmt->fetchAll();

        if (!$items) {
            $pdo->rollBack();
            flash('Your cart is empty.');
            redirect('cart.php');
        }

        $total = cart_total($items);
        $stmt = $pdo->prepare(
            'INSERT INTO customer_orders (cart_id, total, payment_method, payment_status)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$cartId, $total, 'demo', 'simulated_paid']);
        $orderId = (int) $pdo->lastInsertId();

        $insertItem = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_name, unit_price, quantity)
             VALUES (?, ?, ?, ?)'
        );
        foreach ($items as $item) {
            $insertItem->execute([$orderId, $item['name'], $item['price'], $item['quantity']]);
        }

        $stmt = $pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?');
        $stmt->execute([$cartId]);
        $pdo->commit();

        $_SESSION['checkout_complete'] = ['order_id' => $orderId, 'total' => $total];
        redirect('checkout.php');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

$complete = $_SESSION['checkout_complete'] ?? null;
unset($_SESSION['checkout_complete']);
$items = $complete ? [] : cart_items($pdo, current_cart_id($pdo));
page_top('Checkout');
?>
<?php if ($complete): ?>
    <p class="message" role="status">
        Demo payment approved. Order #<?= (int) $complete['order_id'] ?> placed for
        <?= money($complete['total']) ?>. No real payment was taken.
    </p>
    <p><a href="index.php">Continue shopping</a></p>
<?php elseif (!$items): ?>
    <p>Your cart is empty. <a href="index.php">Browse products</a></p>
<?php else: ?>
    <h2>Order total: <?= money(cart_total($items)) ?></h2>
    <p>This demo gateway simulates an approved payment. It does not collect card details or charge money.</p>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="payment_method" value="demo">
        <button>Pay with Demo Gateway</button>
    </form>
<?php endif; ?>
<?php page_bottom(); ?>
