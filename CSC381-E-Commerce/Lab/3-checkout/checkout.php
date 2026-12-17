<?php
require __DIR__ . '/config/functions.php';
$userId = require_login();

$items = cart_items($pdo, current_cart_id($pdo));
if (!$items) {
    flash('Your cart is empty.');
    redirect('cart.php');
}
$stmt = $pdo->prepare('SELECT full_name, email FROM users WHERE user_id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Values typed before a validation error, else account details.
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

// One-time token: one checkout page can place only one order.
$_SESSION['order_token'] = bin2hex(random_bytes(16));

page_top('Checkout');
?>
<div class="scroll"><table>
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
    <?php foreach ($items as $item): ?>
    <tr>
        <td><?= e($item['name']) ?></td>
        <td><?= money($item['price']) ?></td>
        <td><?= (int) $item['quantity'] ?></td>
        <td><?= money($item['subtotal']) ?></td>
    </tr>
    <?php endforeach; ?>
    <tr><th colspan="3">Total</th><th><?= money(cart_total($items)) ?></th></tr>
</table></div>
<form action="place_order.php" method="post" class="box" id="checkout-form">
    <?= csrf_field() ?>
    <input type="hidden" name="order_token" value="<?= $_SESSION['order_token'] ?>">
    <label>Full name<input name="name" maxlength="100" value="<?= e($old['name'] ?? $user['full_name']) ?>" required></label>
    <label>Email<input type="email" name="email" id="checkout-email" maxlength="150" value="<?= e($old['email'] ?? $user['email']) ?>" required>
        <small class="field-feedback" id="email-feedback" aria-live="polite"></small>
    </label>
    <label>Phone<input type="tel" name="phone" maxlength="20" pattern="[0-9+ \-]{7,20}" value="<?= e($old['phone'] ?? '') ?>" required></label>
    <label>Delivery address<textarea name="address" maxlength="255" rows="3" required><?= e($old['address'] ?? '') ?></textarea></label>
    <label>Billing address<textarea name="billing_address" id="billing-address" minlength="5" maxlength="255" rows="3" required><?= e($old['billing_address'] ?? '') ?></textarea>
        <small class="field-feedback" id="billing-feedback" aria-live="polite"></small>
    </label>
    <label>Credit card number
        <input type="text" id="card-number" inputmode="numeric" autocomplete="cc-number" maxlength="23" placeholder="13-19 digits" required>
        <small class="field-feedback" id="card-feedback" aria-live="polite"></small>
    </label>
    <label>Email signature<input type="text" name="email_signature" id="email-signature" minlength="3" maxlength="100" value="<?= e($old['email_signature'] ?? '') ?>" required>
        <small class="field-feedback" id="signature-feedback" aria-live="polite"></small>
    </label>
    <p class="message">Classroom checkout only: the card number is validated in your browser and is not sent or saved. No payment is processed.</p>
    <button>Place order</button>
</form>
<script src="js/checkout.js" defer></script>
<?php page_bottom(); ?>
