<?php
require __DIR__ . '/config/functions.php';
check_post();

$_SESSION = [];
session_regenerate_id(true);
flash('Logged out.');
redirect('login.php');
