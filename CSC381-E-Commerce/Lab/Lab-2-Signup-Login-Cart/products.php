<?php
session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Lab 2 - Select Products</title><link rel="stylesheet" href="style.css"></head>
<body><main class="container"><div class="top"><h1>E-Commerce Store: Select Products</h1><form action="logout.php" method="post"><button class="small">Log Out</button></form></div>
<h3 class="highlight">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h3>
<section class="products">
<article class="card"><img src="https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&w=700&q=80" alt="PlayStation 5"><h2>PlayStation 5</h2><p>Ultra-high speed SSD, ray tracing, immersive 4K gaming, and DualSense haptic feedback.</p><strong>Price: Rs. 75,000</strong>
<form action="order.php" method="post"><input type="hidden" name="product" value="PlayStation 5 Console"><input type="hidden" name="price" value="75000"><button>Add to Cart &amp; Order</button></form></article>
<article class="card"><img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=700&q=80" alt="Canon camera"><h2>Canon EOS Camera</h2><p>24.2 MP APS-C CMOS sensor, 4K UHD video recording, and high-speed autofocus.</p><strong>Price: Rs. 92,000</strong>
<form action="order.php" method="post"><input type="hidden" name="product" value="Canon EOS Camera"><input type="hidden" name="price" value="92000"><button>Add to Cart &amp; Order</button></form></article>
</section></main></body></html>
