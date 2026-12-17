<?php
require __DIR__ . '/database.php';

// Own session name per lab, so labs on the same localhost never share login or cart.
session_name(DB_NAME);
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

require __DIR__ . '/cart.php';

const MAX_QTY = 99;

// Escape text before printing it in HTML (stops XSS).
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Read a POST field as a trimmed string (arrays become empty).
function post(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function money($amount): string
{
    return 'Rs. ' . number_format((float) $amount, 2);
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// Every state-changing request must be a POST carrying our secret token.
function check_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('index.php');
    }
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], post('csrf'))) {
        http_response_code(403);
        exit('Form expired. Go back, reload the page and try again.');
    }
}

function cart_items(PDO $pdo, ?int $cartId): array
{
    if ($cartId === null) {
        return [];
    }
    $stmt = $pdo->prepare(
        'SELECT p.product_id, p.name, p.price, ci.quantity, p.price * ci.quantity AS subtotal
         FROM cart_items ci
         JOIN products p ON p.product_id = ci.product_id
         WHERE ci.cart_id = ?
         ORDER BY p.name'
    );
    $stmt->execute([$cartId]);
    return $stmt->fetchAll();
}

function cart_total(array $items): float
{
    return round(array_sum(array_column($items, 'subtotal')), 2);
}

function page_top(string $title): void
{
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($title) . '</title><link rel="stylesheet" href="css/style.css"></head><body>'
        . '<main class="container"><header><h1>' . e($title) . '</h1><nav>' . nav() . '</nav></header>';
    if ($message !== '') {
        echo '<p class="message" role="status">' . e($message) . '</p>';
    }
}

function page_bottom(): void
{
    echo '</main></body></html>';
}
