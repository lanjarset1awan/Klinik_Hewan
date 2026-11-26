<?php
// koneksi.php - Koneksi Database PDO & Auto-Load Classes OOP
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Muat seluruh definisi Class OOP sesuai Class Diagram
require_once __DIR__ . '/classes.php';

$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP tanpa password
$db   = 'klinik_hewan';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
