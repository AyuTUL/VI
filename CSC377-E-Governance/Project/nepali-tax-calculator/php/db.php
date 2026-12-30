<?php
// Local XAMPP defaults. Override with environment variables when needed.
function database(): PDO
{
    static $connection = null;
    if ($connection === null) {
        $host = getenv('TAX_DB_HOST') ?: '127.0.0.1';
        $port = getenv('TAX_DB_PORT') ?: '3306';
        $name = getenv('TAX_DB_NAME') ?: 'nepal_tax_calculator';
        $user = getenv('TAX_DB_USER') ?: 'root';
        $password = getenv('TAX_DB_PASSWORD');
        $connection = new PDO(
            "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
            $user,
            $password === false ? '' : $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
    return $connection;
}
