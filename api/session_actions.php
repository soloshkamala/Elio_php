<?php
require_once '../includes/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id']) && $_SESSION['role'] === 'psychologist') {
    $session_id = $_POST['session_id'];
    $action = $_POST['action'];
    $psych_id = $_SESSION['user_id'];

    if ($action === 'cancel') {
        // Звільняємо слот та скасовуємо сесію
        $pdo->prepare("UPDATE available_slots SET is_booked = 0 WHERE slot_datetime = (SELECT session_time FROM sessions WHERE id = ?)")->execute([$session_id]);
        $pdo->prepare("UPDATE sessions SET status = 'cancelled' WHERE id = ? AND psychologist_id = ?")->execute([$session_id, $psych_id]);
    }
    elseif ($action === 'reschedule' && !empty($_POST['new_time'])) {
        $new_time = $_POST['new_time'];
        // 1. Звільняємо старий слот
        $pdo->prepare("UPDATE available_slots SET is_booked = 0 WHERE slot_datetime = (SELECT session_time FROM sessions WHERE id = ?)")->execute([$session_id]);
        // 2. Оновлюємо сесію
        $pdo->prepare("UPDATE sessions SET session_time = ? WHERE id = ?")->execute([$new_time, $session_id]);
        // 3. Займаємо новий слот
        $pdo->prepare("UPDATE available_slots SET is_booked = 1 WHERE slot_datetime = ? AND psychologist_id = ?")->execute([$new_time, $psych_id]);
    }

    header("Location: ../schedule.php?date=" . ($_POST['current_date'] ?? date('Y-m-d')));
    exit();
}