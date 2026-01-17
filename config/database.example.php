<?php
// config/database.example.php
// Copy file ini menjadi 'database.php' lalu isi kredensial kamu

$host = 'localhost'; // atau 127.0.0.1
$dbname = 'lomba';
$username = 'root';
$password = '';

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}
