<?php
// koneksi.php
$host = 'localhost';
$db   = 'db_tools';
$user = 'root';
$pass = 'blackfurry';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // penting: exception
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Jangan tampilkan detail sensitif di production
    die("Koneksi gagal: " . $e->getMessage());
}
