<?php
session_start();
require_once '../includes/db_connect.php';
$stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
$stmt->execute([$_SESSION['user_id'], $_POST['receiver_id'], $_POST['message']]);