<?php
$host = 'localhost';
$dbname = 'POLL';
$username = 'root';
$password = 'YOUR_DATABASE_PASSWORD';

$ADMIN_PASS = "admin123"; // 관리자 페이지 로그인 비밀번호

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
