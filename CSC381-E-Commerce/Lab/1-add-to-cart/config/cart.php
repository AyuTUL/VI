<?php
// Lab 1: guest cart. The session remembers only cart_id; items live in MySQL.
function current_cart_id(PDO $pdo, bool $create = false): ?int
{
    if (isset($_SESSION['cart_id'])) {
        $stmt = $pdo->prepare('SELECT cart_id FROM carts WHERE cart_id = ?');
        $stmt->execute([$_SESSION['cart_id']]);
        if ($stmt->fetch()) {
            return (int) $_SESSION['cart_id'];
        }
    }
    if (!$create) {
        return null;
    }
    $pdo->exec('INSERT INTO carts () VALUES ()');
    return $_SESSION['cart_id'] = (int) $pdo->lastInsertId();
}

function nav(): string
{
    return '<a href="index.php">Products</a> <a href="cart.php">Cart</a>';
}
