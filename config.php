<?php
session_start();

$host = 'localhost';
$db   = 'stok_takip';
$user = 'root';   
$pass = '';       

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('Veritabanı bağlantı hatası. config.php ayarlarını kontrol edin.');
}

// Giriş yapılmamışsa login sayfasına at
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}
