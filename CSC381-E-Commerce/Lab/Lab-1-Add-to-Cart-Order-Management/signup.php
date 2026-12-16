<?php
$product = trim($_GET['product'] ?? '');
$price = filter_var($_GET['price'] ?? null, FILTER_VALIDATE_FLOAT);
if ($product === '' || !$price || $price <= 0) {
    exit('Invalid product selection. <a href="index.php">Return to products</a>');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign Up to Place Order</title><link rel="stylesheet" href="style.css"></head>
<body><main class="form-card"><h1>Sign Up to Place Order</h1>
<p class="highlight"><?= htmlspecialchars($product) ?> (Rs. <?= number_format($price, 2) ?>)</p>
<form action="save_order.php" method="post">
<input type="hidden" name="product" value="<?= htmlspecialchars($product, ENT_QUOTES) ?>">
<input type="hidden" name="price" value="<?= htmlspecialchars((string)$price) ?>">
<label>Name<input name="name" maxlength="100" required></label>
<label>Email<input name="email" type="email" maxlength="100" required></label>
<label>Password<input name="password" type="password" minlength="6" required></label>
<label>Phone<input name="phone" type="tel" maxlength="20" required></label>
<label>Address<textarea name="address" rows="3" required></textarea></label>
<button type="submit">Place Order</button></form><p><a href="index.php">Back to Products</a></p></main></body></html>
