<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../includes/db_connect.php';

// Захист: тільки адмін
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Логіка керування (скасування або схвалення)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action === 'cancel') {
        $pdo->prepare("UPDATE sessions SET status = 'cancelled' WHERE id = ?")->execute([$id]);
    } elseif ($action === 'approve') {
        $pdo->prepare("UPDATE sessions SET status = 'approved' WHERE id = ?")->execute([$id]);
    }
    header("Location: all_sessions.php"); // Оновлюємо сторінку після дії
    exit();
}

// Отримання списку сесій
$sessions = $pdo->query("SELECT s.*, u.full_name as client, p.full_name as psych
                         FROM sessions s
                         JOIN users u ON s.user_id = u.id
                         JOIN users p ON s.psychologist_id = p.id
                         ORDER BY s.session_time DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Керування сесіями</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; padding: 20px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; }
        .session-card { background: white; padding: 20px; border-radius: 20px; margin-bottom: 15px;
                        box-shadow: 0 5px 15px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; }
        .status-badge { padding: 5px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .btn-action { text-decoration: none; font-size: 1.2rem; margin-left: 10px; padding: 5px; }
    </style>
</head>
<body>

<div class="container">
    <a href="admin_dashboard.php" style="color:var(--accent); text-decoration:none;">← Назад</a>
    <h1> Керування сесіями</h1>

    <?php if(empty($sessions)): ?>
        <p style="text-align:center;">Записів поки немає.</p>
    <?php else: ?>
        <?php foreach ($sessions as $s): ?>
            <div class="session-card">
                <div>
                    <div style="font-weight:600;"><?= htmlspecialchars($s['client']) ?> ➔ <?= htmlspecialchars($s['psych']) ?></div>
                    <div style="color:#888; font-size:0.9rem;"><?= date('d.m.Y H:i', strtotime($s['session_time'])) ?></div>
                    <span class="status-badge status-<?= htmlspecialchars($s['status']) ?>"><?= htmlspecialchars($s['status']) ?></span>
                </div>

                <div>
                    <?php if ($s['status'] === 'pending'): ?>
                        <a href="?action=approve&id=<?= $s['id'] ?>" class="btn-action" style="color:#28a745;" title="Схвалити">✓</a>
                        <a href="?action=cancel&id=<?= $s['id'] ?>" class="btn-action" style="color:#dc3545;" title="Скасувати">✕</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>