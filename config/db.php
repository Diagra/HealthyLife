<?php
// config/db.php
session_start();

$host     = 'localhost';
$dbname   = 'vitaltrack';
$username = 'root';           // ← Change if needed
$password = '';               // ← Change if needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed. Please check your configuration.");
}
?>