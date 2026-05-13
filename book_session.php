<?php
session_start();
// Підключення бази даних з кореня
require_once 'includes/db_connect.php';

$psych_id = $_GET['psych_id'] ?? null;
if (!$psych_id) { header("Location: psychologists.php"); exit(); }

$stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
$stmt->execute([$psych_id]);
$psych = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Запис на прийом</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; }
        body { background: var(--bg); font-family: sans-serif; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); max-width: 450px; margin: 0 auto; }
        .back-btn { display: inline-block; margin-bottom: 15px; color: var(--accent); text-decoration: none; font-weight: bold; font-size: 0.9rem; }
        input, select { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #eee; border-radius: 15px; box-sizing: border-box; }
        .btn-confirm { width: 100%; padding: 15px; background: var(--accent); color: white; border: none; border-radius: 20px; font-weight: bold; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

<div class="card">
    <a href="psychologists.php" class="back-btn">← Назад до психологів</a>
    <h2 style="color:var(--accent); margin-top:0;">Запис до <?= htmlspecialchars($psych['full_name']) ?></h2>

    <form action="api/book_session.php" method="POST">
        <input type="hidden" name="psych_id" value="<?= $psych_id ?>">

        <label>Оберіть дату:</label>
        <input type="date" name="session_date" required min="<?= date('Y-m-d') ?>">

        <label>Оберіть час:</label>
        <select name="session_time" required>
            <option value="10:00">10:00</option>
            <option value="12:00">12:00</option>
            <option value="15:00">15:00</option>
            <option value="17:00">17:00</option>
        </select>

        <button type="submit" class="btn-confirm">Підтвердити запис</button>
    </form>
</div>

</body>
</html>