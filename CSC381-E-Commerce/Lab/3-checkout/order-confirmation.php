<?php
require __DIR__ . '/config/functions.php';
$userId = require_login();

// user_id in WHERE: nobody can read another user's order by changing the id.
$stmt = $pdo->prepare(
    'SELECT order_id, customer_name, delivery_address, total_amount
     FROM orders WHERE order_id = ? AND user_id = ?'
);
$stmt->execute([(int) ($_GET['id'] ?? 0), $userId]);
$order = $stmt->fetch();
if (!$order) {
    http_response_code(404);
    exit('Order not found.');
}
$stmt = $pdo->prepare(
    'SELECT p.name, oi.quantity, oi.price FROM order_items oi
     JOIN products p ON p.product_id = oi.product_id WHERE oi.order_id = ?'
);
$stmt->execute([$order['order_id']]);

page_top('Order confirmed');
?>
<p>Order ID: <strong><?= (int) $order['order_id'] ?></strong>. Deliver to <?= e($order['customer_name']) ?>, <?= e($order['delivery_address']) ?>.</p>
<div class="scroll"><table>
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
    <?php foreach ($stmt as $item): ?>
    <tr>
        <td><?= e($item['name']) ?></td>
        <td><?= money($item['price']) ?></td>
        <td><?= (int) $item['quantity'] ?></td>
        <td><?= money($item['price'] * $item['quantity']) ?></td>
    </tr>
    <?php endforeach; ?>
    <tr><th colspan="3">Total</th><th><?= money($order['total_amount']) ?></th></tr>
</table></div>
<p><a href="index.php">Continue shopping</a></p>
<?php page_bottom(); ?>
