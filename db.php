<?php
// db.php — include this in every PHP page

$host    = 'localhost';
$db      = 'mgebre2';            // your personal database name
$user    = 'mgebre2';            // your MySQL username
$pass    = 'mgebre2';   // your actual UNIX/MySQL password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('DB Connection failed: ' . $e->getMessage());
}
