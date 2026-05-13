<?php
require_once '../includes/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['role'] == 'psychologist') {
    $session_id = $_POST['session_id'];
    $action = $_POST['action'];

    if ($action == 'approve') {
        $stmt = $pdo->prepare("UPDATE sessions SET status = 'approved' WHERE id = ? AND psychologist_id = ?");
        $stmt->execute([$session_id, $_SESSION['user_id']]);
    }
    header("Location: ../schedule.php");
}

if ($action == 'cancel') {
    $stmt = $pdo->prepare("UPDATE sessions SET status = 'cancelled' WHERE id = ? AND psychologist_id = ?");
    $stmt->execute([$session_id, $_SESSION['user_id']]);
} elseif ($action == 'reschedule') {
    $new_time = $_POST['new_time']; // Приймаємо новий час з форми
    $stmt = $pdo->prepare("UPDATE sessions SET session_time = ? WHERE id = ? AND psychologist_id = ?");
    $stmt->execute([$new_time, $session_id, $_SESSION['user_id']]);
}?>