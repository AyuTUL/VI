<?php
require __DIR__ . '/config/functions.php';

$_SESSION = [];
flash('Logged out.');
redirect('login.php');
