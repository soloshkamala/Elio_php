<?php
require_once '../includes/db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) exit;

$psych_id = $_SESSION['user_id'];
$date = $_GET['date'] ?? date('Y-m-d');

// Вибираємо тільки ті слоти, де is_booked = 0
$stmt = $pdo->prepare("SELECT slot_datetime FROM available_slots
                       WHERE psychologist_id = ?
                       AND DATE(slot_datetime) = ?
                       AND is_booked = 0
                       ORDER BY slot_datetime ASC");
$stmt->execute([$psych_id, $date]);
$slots = $stmt->fetchAll(PDO::FETCH_COLUMN);

header('Content-Type: application/json');
echo json_encode($slots);