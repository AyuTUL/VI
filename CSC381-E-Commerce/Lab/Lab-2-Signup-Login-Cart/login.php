<?php session_start(); if (!empty($_SESSION['user_id'])) { header('Location: products.php'); exit; } ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Lab 2 - Login</title><link rel="stylesheet" href="style.css"></head>
<body><main class="form-card"><h1>E-Commerce: Log In</h1>
<?php if (isset($_GET['error'])): ?><p class="message"><?= htmlspecialchars($_GET['error']) ?></p><?php endif; ?>
<form action="authenticate.php" method="post">
<label>Email<input name="email" type="email" required></label>
<label>Password<input name="password" type="password" required></label>
<button type="submit">Log In</button></form><p><a href="index.php">Don't have an account? Sign up</a></p></main></body></html>
