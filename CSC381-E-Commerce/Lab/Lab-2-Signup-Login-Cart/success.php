<?php session_start(); if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; } ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Order Placed</title><link rel="stylesheet" href="style.css"></head>
<body><main class="form-card center"><h1 class="success">✓ Order Placed &amp; Saved to MySQL!</h1><p><?= htmlspecialchars($_SESSION['last_order'] ?? 'Your order') ?> was ordered successfully.</p><a href="products.php">Back to Products</a></main></body></html>
