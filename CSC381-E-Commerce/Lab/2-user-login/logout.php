<?php
require __DIR__ . '/config/functions.php';
check_post();

$_SESSION = [];
session_regenerate_id(true);
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
flash('Logged out.');
redirect('login.php');
