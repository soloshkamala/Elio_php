<?php
session_start();
require_once '../includes/db_connect.php';
$stmt = $pdo->prepare("SELECT * FROM messages
                       WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
                       ORDER BY created_at ASC");
$stmt->execute([$_SESSION['user_id'], $_GET['user_id'], $_GET['user_id'], $_SESSION['user_id']]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));