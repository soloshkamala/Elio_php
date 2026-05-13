<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'includes/db_connect.php';

// Перевірка доступу
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'psychologist') {
    header("Location: index.php");
    exit();
}

$psych_id = $_SESSION['user_id'];
$message = "";

// Логіка додавання нових слотів
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $date = $_POST['date'];
    $start = strtotime($_POST['start']);
    $end = strtotime($_POST['end']);

    if ($date < date('Y-m-d')) {
        $message = "Не можна ставити слоти на минулі дати!";
    } else {
        // Генеруємо слоти по 1 годині (45хв сесія + 15хв перерва)
        for ($i = $start; $i < $end; $i += 3600) {
            $slot_time = $date . ' ' . date('H:i:s', $i);
            $stmt = $pdo->prepare("INSERT IGNORE INTO available_slots (psychologist_id, slot_datetime) VALUES (?, ?)");
            $stmt->execute([$psych_id, $slot_time]);
        }
        $message = "Слоти успішно згенеровано!";
    }
}

// Отримання списку слотів для перегляду
$selected_view_date = $_GET['view_date'] ?? date('Y-m-d');
$stmt = $pdo->prepare("SELECT * FROM available_slots WHERE psychologist_id = ? AND DATE(slot_datetime) = ? ORDER BY slot_datetime ASC");
$stmt->execute([$psych_id, $selected_view_date]);
$existing_slots = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Налаштування графіку - ELIO</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --white: #fff; }
        body { font-family: -apple-system, sans-serif; background: var(--bg); padding: 20px; color: #2D3436; }
        .card { max-width: 450px; margin: 0 auto; background: var(--white); padding: 25px; border-radius: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .btn-back { display: inline-block; margin-bottom: 20px; color: var(--accent); text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        input { width: 100%; padding: 12px; margin: 8px 0; border-radius: 12px; border: 1px solid #eee; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: var(--accent); border: none; border-radius: 15px; color: white; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .slot-item { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f9f9f9; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="card">
    <a href="schedule.php" class="btn-back">← Назад до графіка</a>

    <h2 style="margin-top:0;">Додати доступність</h2>
    <?php if($message) echo "<p style='color:var(--accent); font-weight:bold; font-size:0.8rem;'>$message</p>"; ?>

    <form method="POST">
        <input type="hidden" name="action" value="add">
        <label>Дата:</label>
        <input type="date" name="date" min="<?= date('Y-m-d') ?>" required>
        <label>Початок роботи:</label>
        <input type="time" name="start" required>
        <label>Кінець роботи:</label>
        <input type="time" name="end" required>
        <button type="submit">Згенерувати слоти</button>
    </form>

    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

    <h3>Перегляд на:</h3>
    <input type="date" value="<?= $selected_view_date ?>" onchange="window.location.href='?view_date='+this.value">

    <div style="margin-top:15px;">
        <?php if(empty($existing_slots)): ?>
            <p style="color:#aaa; text-align:center;">Слотів на цю дату немає</p>
        <?php else: ?>
            <?php foreach($existing_slots as $slot): ?>
                <div class="slot-item">
                    <span><?= date('H:i', strtotime($slot['slot_datetime'])) ?></span>
                    <span style="color: <?= $slot['is_booked'] ? '#ff7675' : '#55efc4' ?>; font-weight:bold;">
                        <?= $slot['is_booked'] ? 'Зайнято' : 'Вільно' ?>
                    </span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>