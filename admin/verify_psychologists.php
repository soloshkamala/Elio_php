<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../includes/db_connect.php';

// Захист: тільки адмін
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Обробка дій
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $pdo->prepare("UPDATE users SET is_verified = 1 WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: verify_psychologists.php");
    exit();
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    // Видаляємо психолога, якщо він не пройшов перевірку
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: verify_psychologists.php");
    exit();
}

$pending = $pdo->query("SELECT * FROM users WHERE role = 'psychologist' AND is_verified = 0 AND diploma_path IS NOT NULL")->fetchAll();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Верифікація психологів</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --danger: #ff6b6b; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; padding: 20px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; }
        .psych-card { background: white; padding: 20px; border-radius: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .btn { padding: 10px 15px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 0.85rem; display: inline-block; margin-left: 5px; }
        .btn-approve { background: var(--accent); color: white; }
        .btn-reject { background: var(--danger); color: white; }
        .btn-view { background: #f0f0f0; color: #333; }
    </style>
</head>
<body>

<div class="container">
    <a href="admin_dashboard.php" style="color:var(--accent); text-decoration:none;">← Назад</a>
    <h1>🛡 Верифікація психологів</h1>

    <?php if(empty($pending)): ?>
        <p style="text-align:center; color:#888; margin-top:50px;">Нових заявок немає.</p>
    <?php else: ?>
        <?php foreach ($pending as $p): ?>
            <div class="psych-card">
                <div>
                    <div style="font-weight:bold; font-size:1.1rem;"><?= htmlspecialchars($p['full_name']) ?></div>
                    <div style="font-size:0.8rem; color:#888;"><?= htmlspecialchars($p['email']) ?></div>
                </div>
                <div>
                    <a href="../assets/uploads/diplomas/<?= htmlspecialchars($p['diploma_path']) ?>" target="_blank" class="btn btn-view">Переглянути</a>
                    <a href="?approve=<?= $p['id'] ?>" class="btn btn-approve">Схвалити</a>
                    <a href="?reject=<?= $p['id'] ?>" class="btn btn-reject" onclick="return confirm('Видалити заявку?')">Відхилити</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>