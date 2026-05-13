<?php
require_once '../includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) exit('Unauthorized');

$user_id = $_SESSION['user_id'];
$score = $_POST['score'] ?? 0;

// Конвертуємо бали тесту (0-40) у шкалу 1-5 для графіка
$mood_score = 1;
if ($score < 7) $mood_score = 5;
elseif ($score < 15) $mood_score = 3;
else $mood_score = 1;

// Перевіряємо кількість тестів за сьогодні
$stmt = $pdo->prepare("SELECT COUNT(*) FROM daily_logs WHERE user_id = ? AND DATE(log_date) = CURRENT_DATE");
$stmt->execute([$user_id]);
$count = $stmt->fetchColumn();

if ($count >= 3) {
    echo json_encode(['status' => 'error', 'message' => 'Максимум 3 тести на день']);
    exit;
}

$insert = $pdo->prepare("INSERT INTO daily_logs (user_id, mood_score, log_date) VALUES (?, ?, NOW())");
if ($insert->execute([$user_id, $mood_score])) {
    echo json_encode(['status' => 'success']);
}