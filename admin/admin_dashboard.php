<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Статистика
$pending = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'psychologist' AND is_verified = 0 AND diploma_path IS NOT NULL")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_sessions = $pdo->query("SELECT COUNT(*) FROM sessions")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ELIO Admin Dashboard</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; padding: 20px; color: #333; }
        .dashboard-container { max-width: 800px; margin: 0 auto; }
        .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 30px; box-shadow: 0 10px 20px rgba(0,0,0,0.03); text-align: center; }
        .stat-card h3 { color: #888; font-size: 0.9rem; margin-bottom: 10px; }
        .stat-card b { font-size: 1.8rem; color: var(--accent); }
        .menu-list { display: flex; flex-direction: column; gap: 15px; }
        .menu-item { background: white; padding: 20px; border-radius: 20px; text-decoration: none; color: #333; font-weight: 600; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
    </style>
</head>
<body>

<div class="dashboard-container">
    <h1>Панель адміністратора</h1>

    <div class="stats-row">
        <div class="stat-card"><h3>Користувачі</h3><b><?= $total_users ?></b></div>
        <div class="stat-card"><h3>Всього записів</h3><b><?= $total_sessions ?></b></div>
        <div class="stat-card"><h3>На верифікації</h3><b style="color:#d64e5f"><?= $pending ?></b></div>
    </div>

    <div class="menu-list">
        <a href="verify_psychologists.php" class="menu-item">Запити на верифікацію психологів <span>➔</span></a>
        <a href="manage_users.php" class="menu-item">Керування користувачами <span>➔</span></a>
        <a href="all_sessions.php" class="menu-item">Управління всіма сесіями <span>➔</span></a>
        <a href="../api/logout.php" class="menu-item" style="color:var(--accent)">Вийти з системи <span>✕</span></a>
    </div> </div> </body>
</html>