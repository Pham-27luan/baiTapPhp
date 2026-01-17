<?php
$host = 'localhost';
$dbName = 'buoi2_php';
$username = 'root';
$password = '';

$dsn = "mysql:host={$host};dbname={$dbName};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    echo 'Hệ thống đang bảo trì, vui lòng quay lại sau';
    exit;
}
