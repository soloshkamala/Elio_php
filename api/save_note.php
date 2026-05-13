<?php
require_once '../includes/db_connect.php';
session_start();
date_default_timezone_set('Europe/Kyiv'); // Встанови свій часовий пояс

if (!isset($_SESSION['user_id'])) exit('Unauthorized');

$user_id = $_SESSION['user_id'];
$date = $_POST['date'];
$note = $_POST['note'];

// Шукаємо останній запис за цей день
$stmt = $pdo->prepare("SELECT id FROM daily_logs WHERE user_id = ? AND DATE(log_date) = ? ORDER BY log_date DESC LIMIT 1");
$stmt->execute([$user_id, $date]);
$existing = $stmt->fetch();

if ($existing) {
    // Оновлюємо нотатку в існуючому записі
    $update = $pdo->prepare("UPDATE daily_logs SET note = ? WHERE id = ?");
    $update->execute([$note, $existing['id']]);
} else {
    // Створюємо новий запис з mood_score = 0, щоб він НЕ вважався тестом
    $ins = $pdo->prepare("INSERT INTO daily_logs (user_id, mood_score, log_date, note) VALUES (?, 0, ?, ?)");
    $ins->execute([$user_id, $date . " " . date("H:i:s"), $note]);
}
echo "ok";