<?php
session_start();
require_once 'includes/db_connect.php';

// Перевірка верифікації
$stmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($user['is_verified'] != 1) {
    die("Ваш профіль очікує перевірки адміністратором. Ви не можете увійти в кабінет.");
}
?>
<?php
$psychologist_id = $_SESSION['user_id'];
$today_sessions = 0; // Встановлюємо значення за замовчуванням

try {
    // 1. Отримання списку клієнтів
    $stmt = $pdo->prepare("SELECT DISTINCT u.id, u.full_name, u.photo
                           FROM users u
                           JOIN messages m ON (m.sender_id = u.id OR m.receiver_id = u.id)
                           WHERE (m.sender_id = ? OR m.receiver_id = ?) AND u.id != ?");
    $stmt->execute([$psychologist_id, $psychologist_id, $psychologist_id]);
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Статистика - використовуємо DATE(), щоб ігнорувати час
    $stats_stmt = $pdo->prepare("SELECT COUNT(*) FROM sessions
                                 WHERE psychologist_id = ?
                                 AND status = 'completed'
                                 AND DATE(session_time) = CURDATE()");
    $stats_stmt->execute([$psychologist_id]);
    $today_sessions = $stats_stmt->fetchColumn(); // Результат буде числом або 0

} catch (PDOException $e) {
    $clients = [];
    $today_sessions = 0;
    error_log("Помилка БД: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ELIO - Панель спеціаліста</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --text: #2D3436; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; margin: 0; padding-bottom: 120px; }
        .wrapper { width: 92%; max-width: 450px; margin: 0 auto; padding-top: 30px; }

        .top-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-logout { background: #fee2e2; color: #ef4444; padding: 8px 15px; border-radius: 12px; text-decoration: none; font-size: 0.8rem; font-weight: 600; }

        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 24px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); text-align: center; }
        .stat-card span { display: block; font-size: 1.5rem; font-weight: 800; color: var(--accent); }
        .stat-card small { color: #aaa; font-size: 0.8rem; }

        .chat-list { display: flex; flex-direction: column; gap: 12px; }
        .chat-item { display: flex; align-items: center; background: white; padding: 15px; border-radius: 20px; text-decoration: none; color: var(--text); box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .avatar-img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; margin-right: 15px; }
        .avatar-stub { width: 50px; height: 50px; background: var(--accent); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 15px; }

/* Нижня навігація */
        .navbar { position: fixed; bottom: 25px; left: 50%; transform: translateX(-50%); width: 92%; max-width: 450px; height: 75px; background: white; border-radius: 35px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); z-index: 1000; }
        .nav-item { text-decoration: none; color: #ccc; font-size: 0.7rem; display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .nav-item.active { color: var(--accent); }
        .center-btn { width: 65px; height: 65px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 15px rgba(255,158,170,0.5); margin-top: -50px; border: 5px solid var(--bg); }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="top-row">
        <h1 style="font-size: 1.4rem; margin:0;">Вітаємо! </h1>
        <a href="api/logout.php" class="btn-logout">Вихід</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><span><?= $today_sessions ?></span><small>Сесій сьогодні</small></div>
        <div class="stat-card"><span><?= count($clients) ?></span><small>Клієнтів</small></div>
    </div>

    <h3 style="margin-bottom:15px;">Активні чати</h3>
    <div class="chat-list">
        <?php foreach ($clients as $client): ?>
            <a href="chat.php?user_id=<?= $client['id'] ?>" class="chat-item">
                <?php if (!empty($client['photo'])): ?>
                    <img src="<?= htmlspecialchars($client['photo']) ?>" class="avatar-img">
                <?php else: ?>
                    <div class="avatar-stub"><?= mb_substr($client['full_name'], 0, 1) ?></div>
                <?php endif; ?>
                <div>
                    <span style="font-weight:bold;"><?= htmlspecialchars($client['full_name']) ?></span>
                    <span style="display:block; font-size:0.8rem; color:#888;">Натисніть для чату</span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<nav class="navbar">
    <a href="schedule.php" class="nav-item">
        <svg width="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg>
        Графік
    </a>
    <div class="center-btn">
        <a href="psychologist_dashboard.php">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="white"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        </a>
    </div>
    <a href="psychologist_settings.php" class="nav-item active">
        <svg width="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58z"/></svg>
        Профіль
    </a>
</nav>

</body>
</html>