<?php
require_once __DIR__ . '/../includes/db_connect.php';
session_start();

if ($_SESSION['role'] !== 'admin') exit('Доступ заборонено');

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'cancel') {
        $pdo->prepare("UPDATE sessions SET status = 'cancelled' WHERE id = ?")->execute([$id]);
    } elseif ($action === 'approve') {
        $pdo->prepare("UPDATE sessions SET status = 'approved' WHERE id = ?")->execute([$id]);
    }
}

header("Location: all_sessions.php");
exit();
?>