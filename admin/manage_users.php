<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Видалення користувача
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    header("Location: manage_users.php");
    exit();
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Керування користувачами</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; }
        body { background: var(--bg); font-family: sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        .user-card { background: white; padding: 15px 20px; border-radius: 20px; margin-bottom: 10px;
                     display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        .btn-del { color: #ff6b6b; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <a href="admin_dashboard.php" style="color:var(--accent);">← Назад</a>
    <h1> Користувачі</h1>
    <?php foreach ($users as $u): ?>
        <div class="user-card">
            <div>
                <strong><?= htmlspecialchars($u['full_name']) ?></strong><br>
                <small style="color:#888"><?= htmlspecialchars($u['email']) ?> | Роль: <?= $u['role'] ?></small>
            </div>
            <?php if($u['role'] !== 'admin'): ?>
                <a href="?delete=<?= $u['id'] ?>" class="btn-del" onclick="return confirm('Видалити користувача?')">✕</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>і