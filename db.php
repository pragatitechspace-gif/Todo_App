<?php
$host = 'sql100.byethost6.com';        // MySQL host
$db   = 'b6_39752647_to_do';           // Full DB name on ByetHost
$user = 'b6_39752647';                 // MySQL username
$pass = 'Poorvansh.007';               // MySQL password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed. Please check host, username, password, and DB name.");
}
