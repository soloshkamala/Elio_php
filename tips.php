<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// --- 1. Щоденні поради ---
$stmt_daily = $pdo->prepare("SELECT COUNT(*), AVG(mood_score) FROM daily_logs WHERE user_id = ? AND log_date LIKE ? AND mood_score > 0");
$stmt_daily->execute([$user_id, $today . '%']);
$daily_res = $stmt_daily->fetch(PDO::FETCH_NUM);
$daily_count = (int)$daily_res[0];
$daily_avg = (float)$daily_res[1];

$daily_tips = [];
if ($daily_count > 0) {
    // Рівні: 1 (тривога), 3 (середній), 5 (спокій)
    $level = ($daily_avg < 2.5) ? 1 : (($daily_avg < 4) ? 3 : 5);
    $limit = min($daily_count, 3);
    $stmt = $pdo->prepare("SELECT advice_text, description FROM advice WHERE mood_level = ? AND is_daily = 1 ORDER BY RAND() LIMIT $limit");
    $stmt->execute([$level]);
    $daily_tips = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// --- 2. Персональні поради ---
$stmt_days = $pdo->prepare("SELECT COUNT(DISTINCT DATE(log_date)) FROM daily_logs WHERE user_id = ? AND mood_score > 0");
$stmt_days->execute([$user_id]);
$distinct_days = (int)$stmt_days->fetchColumn();

$gen_tips = [];
if ($distinct_days >= 3) {
    $stmt_avg = $pdo->prepare("SELECT AVG(mood_score) FROM daily_logs WHERE user_id = ? AND mood_score > 0");
    $stmt_avg->execute([$user_id]);
    $all_avg = (float)$stmt_avg->fetchColumn();
    $level = ($all_avg < 2.5) ? 1 : (($all_avg < 4) ? 3 : 5);

    $stmt = $pdo->prepare("SELECT advice_text, description FROM advice WHERE mood_level = ? AND is_daily = 0 ORDER BY RAND() LIMIT 3");
    $stmt->execute([$level]);
    $gen_tips = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ELIO - Поради</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --white: #fff; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; margin: 0; }
        .app-container { width: 100%; max-width: 500px; margin: 0 auto; padding: 20px 16px 140px; box-sizing: border-box; }
        .tip-card { background: var(--white); border-radius: 30px; padding: 20px; margin-bottom: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.02); cursor: pointer; border: 1px solid #f0f0f0; }
        .tip-title { font-weight: 800; font-size: 0.9rem; color: var(--accent); margin-bottom: 5px; }
        .tip-text { color: #555; font-size: 0.85rem; line-height: 1.4; }
        .label { font-size: 0.7rem; font-weight: 800; color: #ccc; text-transform: uppercase; margin-bottom: 10px; display: block; }

        .modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.1); backdrop-filter: blur(15px); z-index: 2000; align-items: center; justify-content: center; }
        .modal-box { background: #fff; padding: 30px; border-radius: 40px; width: 85%; max-width: 350px; text-align: center; }

        .navbar-bottom { position: fixed; bottom: 35px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 650px; height: 85px; background: #fff; border-radius: 45px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05); z-index: 1000; }
        .nav-icon svg { width: 26px; height: 26px; fill: var(--accent); opacity: 0.5; }
        .nav-icon.active svg { opacity: 1; }
        .home-btn { width: 75px; height: 75px; background: var(--accent); border-radius: 25px; border: 8px solid var(--bg); display: flex; align-items: center; justify-content: center; margin-top: -75px; box-shadow: 0 10px 25px rgba(255, 158, 170, 0.3); }
    </style>
</head>
<body>

<div class="app-container">
    <h1 style="font-size: 1.6rem; margin-bottom: 25px;">Бібліотека спокою 🌿</h1>

    <div class="tip-section">
        <span class="label">Щоденні поради (Пройдено: <?= $daily_count ?>)</span>
        <?php if (!empty($daily_tips)): ?>
            <?php foreach ($daily_tips as $tip): ?>
                <div class="tip-card" onclick="openModal('<?= addslashes($tip['advice_text']) ?>', '<?= addslashes($tip['description']) ?>')">
                    <div class="tip-title">Порада для стану</div>
                    <p class="tip-text"><?= htmlspecialchars($tip['advice_text']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="tip-card"><p class="tip-text">Пройди сьогоднішні тести, щоб я підібрав поради.</p></div>
        <?php endif; ?>
    </div>

    <div class="tip-section">
        <span class="label">Персональні поради (Днів з тестами: <?= $distinct_days ?>)</span>
        <?php if (!empty($gen_tips)): ?>
            <?php foreach ($gen_tips as $tip): ?>
                <div class="tip-card" onclick="openModal('<?= addslashes($tip['advice_text']) ?>', '<?= addslashes($tip['description']) ?>')">
                    <div class="tip-title">Твій прогрес</div>
                    <p class="tip-text"><?= htmlspecialchars($tip['advice_text']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="tip-card"><p class="tip-text">Пройди тести протягом 3 різних днів для персоналізації.</p></div>
        <?php endif; ?>
    </div>
</div>

<div id="tipModal" class="modal" onclick="closeModal()">
    <div class="modal-box" onclick="event.stopPropagation()">
        <h3 id="modal-title" style="color:var(--accent);"></h3>
        <p id="modal-desc" style="color:#555; line-height:1.5; font-size:0.95rem;"></p>
        <button onclick="closeModal()" style="width:100%; background:#eee; border:none; padding:15px; border-radius:15px; cursor:pointer; margin-top:20px;">Закрити</button>
    </div>
</div>

<nav class="navbar-bottom">
    <a href="calendar.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg></a>
    <a href="tips.php" class="nav-icon active"><svg viewBox="0 0 24 24"><path d="M9 21c0 .55.45 1 1 1h4c.55 0 1-.45 1-1v-1H9v1zm3-19C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7z"/></svg></a>
    <a href="user_dashboard.php" class="home-btn"><svg width="30" fill="white" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></a>
    <a href="psychologists.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></a>
    <a href="settings.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58z"/></svg></a>
</nav>

<script>
function openModal(title, desc) {
    document.getElementById('modal-title').innerText = title;
    document.getElementById('modal-desc').innerText = desc;
    document.getElementById('tipModal').style.display = 'flex';
}
function closeModal() { document.getElementById('tipModal').style.display = 'none'; }
</script>
</body>
</html>