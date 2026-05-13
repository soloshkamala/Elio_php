<?php
require_once '../includes/db_connect.php';
$psych_id = $_GET['psych_id'];
$date = $_GET['date'];
$day_of_week = date('N', strtotime($date));

// 1. Отримуємо робочі години
$stmt = $pdo->prepare("SELECT * FROM psychologist_work_hours WHERE psychologist_id = ? AND day_of_week = ?");
$stmt->execute([$psych_id, $day_of_week]);
$hours = $stmt->fetch();

if (!$hours) { echo json_encode([]); exit; }

// 2. Отримуємо вже заброньовані сесії
$stmt = $pdo->prepare("SELECT session_time FROM sessions WHERE psychologist_id = ? AND DATE(session_time) = ? AND status != 'cancelled'");
$stmt->execute([$psych_id, $date]);
$booked = array_column($stmt->fetchAll(), 'session_time');

// 3. Генеруємо слоти (45 хв сесія + 15 хв перерва = 60 хв крок)
$slots = [];
$current = strtotime($hours['start_time']);
$end = strtotime($hours['end_time']);

while ($current < $end) {
    $time_str = date('H:i:s', $current);
    $full_datetime = $date . ' ' . $time_str;
    
    if (!in_array($full_datetime, $booked)) {
        $slots[] = $time_str;
    }
    $current += 3600; // Додаємо 1 годину (60 хв)
}

echo json_encode($slots);