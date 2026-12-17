<?php
require __DIR__ . '/config/functions.php';

$items = cart_items($pdo, current_cart_id($pdo));
page_top('Your Cart');
?>
<?php if (!$items): ?>
    <p>Your cart is empty. <a href="index.php">Browse products</a></p>
<?php else: ?>
    <div class="scroll">
        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item['name']) ?></td>
                    <td><?= money($item['price']) ?></td>
                    <td>
                        <form action="update_cart.php" method="post" class="qty">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                            <button name="change" value="-1" aria-label="Decrease">−</button>
                            <span><?= (int) $item['quantity'] ?></span>
                            <button name="change" value="1" aria-label="Increase">+</button>
                        </form>
                    </td>
                    <td><?= money($item['subtotal']) ?></td>
                    <td>
                        <form action="remove_from_cart.php" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                            <button class="grey">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="3">Grand total</th>
                <th colspan="2"><?= money(cart_total($items)) ?></th>
            </tr>
        </table>
    </div>
    <form action="checkout.php" method="post">
        <?= csrf_field() ?>
        <button>Continue to Checkout</button>
    </form>
<?php endif; ?>
<?php page_bottom(); ?>
