<?php
// Cart belongs to the logged-in user. The user id comes from the session, never from the browser.
function require_login(): int
{
    if (empty($_SESSION['user_id'])) {
        flash('Please log in first.');
        redirect('login.php');
    }
    return (int) $_SESSION['user_id'];
}

function current_cart_id(PDO $pdo, bool $create = false): ?int
{
    $userId = require_login();
    if ($create) {
        // UNIQUE user_id: does nothing if the user already has a cart.
        $pdo->prepare('INSERT IGNORE INTO carts (user_id) VALUES (?)')->execute([$userId]);
    }
    $stmt = $pdo->prepare('SELECT cart_id FROM carts WHERE user_id = ?');
    $stmt->execute([$userId]);
    $id = $stmt->fetchColumn();
    return $id === false ? null : (int) $id;
}

function nav(): string
{
    $html = '<a href="index.php">Products</a> ';
    if (empty($_SESSION['user_id'])) {
        return $html . '<a href="login.php">Log in</a> <a href="register.php">Register</a>';
    }
    return $html . '<a href="cart.php">Cart</a> <span>' . e($_SESSION['user_name']) . '</span>'
        . '<form action="logout.php" method="post">' . csrf_field() . '<button class="grey">Log out</button></form>';
}
