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
                        <form action="update-cart.php" method="post" class="qty">
                            <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                            <button name="change" value="-1" aria-label="Decrease">−</button>
                            <span><?= (int) $item['quantity'] ?></span>
                            <button name="change" value="1" aria-label="Increase">+</button>
                        </form>
                    </td>
                    <td><?= money($item['subtotal']) ?></td>
                    <td>
                        <form action="remove-from-cart.php" method="post">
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
    <a class="button" href="checkout.php">Checkout</a>
<?php endif; ?>
<?php page_bottom(); ?>