<?php
$host = 'localhost';
$db   = 'elio_db';
$user = 'root';
$pass = ''; // У XAMPP пароль за замовчуванням порожній

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    // Встановлюємо режим помилок для відладки
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Помилка підключення до бази: " . $e->getMessage());
}
?>