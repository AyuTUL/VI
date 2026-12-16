<?php session_start(); if (!empty($_SESSION['user_id'])) { header('Location: products.php'); exit; } ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Lab 2 - Sign Up</title><link rel="stylesheet" href="style.css"></head>
<body><main class="form-card"><h1>E-Commerce: Sign Up</h1>
<?php if (isset($_GET['error'])): ?><p class="message"><?= htmlspecialchars($_GET['error']) ?></p><?php endif; ?>
<form action="register.php" method="post">
<label>Name<input name="name" maxlength="100" required></label>
<label>Email<input name="email" type="email" maxlength="100" required></label>
<label>Password<input name="password" type="password" minlength="6" required></label>
<button type="submit">Sign Up</button></form><p><a href="login.php">Already registered? Log in here</a></p></main></body></html>
