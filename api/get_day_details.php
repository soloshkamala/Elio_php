<?php
session_start();
require_once '../includes/db_connect.php';

$date = $_GET['date'] ?? '';
$user_id = $_SESSION['user_id'];

// 1. Отримуємо сесію ТІЛЬКИ з ім'ям психолога
$stmt = $pdo->prepare("SELECT s.session_time, u.full_name
                       FROM sessions s
                       JOIN users u ON s.psychologist_id = u.id
                       WHERE s.user_id = ? AND DATE(s.session_time) = ?");
$stmt->execute([$user_id, $date]);
$session = $stmt->fetch(PDO::FETCH_ASSOC);

// 2. Отримуємо тести (тільки якщо вони дійсно є)
$stmt_t = $pdo->prepare("SELECT mood_score, TIME(log_date) as test_time
                         FROM daily_logs
                         WHERE user_id = ? AND DATE(log_date) = ? AND mood_score > 0");
$stmt_t->execute([$user_id, $date]);
$tests = $stmt_t->fetchAll(PDO::FETCH_ASSOC);

// 3. Отримуємо нотатку
$stmt_n = $pdo->prepare("SELECT note FROM daily_logs
                         WHERE user_id = ? AND DATE(log_date) = ? AND note IS NOT NULL AND note != '' LIMIT 1");
$stmt_n->execute([$user_id, $date]);
$note = $stmt_n->fetchColumn();

header('Content-Type: application/json');
echo json_encode([
    'session' => $session ? ['time' => date('H:i', strtotime($session['session_time'])), 'psych' => $session['full_name']] : null,
    'tests' => $tests,
    'note' => $note
]);