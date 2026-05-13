<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Отримуємо дані користувача
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Статистика по днях (останні 7 днів)
$stats_stmt = $pdo->prepare("
    SELECT
        AVG(mood_score) as avg_mood,
        DATE(log_date) as date
    FROM daily_logs
    WHERE user_id = ?
    AND mood_score > 0
    GROUP BY DATE(log_date)
    ORDER BY DATE(log_date) DESC
    LIMIT 7
");
$stats_stmt->execute([$user_id]);
$stats_data = array_reverse($stats_stmt->fetchAll(PDO::FETCH_ASSOC));

$chart_labels = [];
$chart_values = [];

foreach ($stats_data as $data) {
    $chart_labels[] = date('d.m', strtotime($data['date']));
    $chart_values[] = round($data['avg_mood'] * 20);
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ELIO - Налаштування</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bg: #fdf8f7;
            --accent: #FF9EAA;
            --white: #fff;
            --text: #444;
        }

        body {
            background: var(--bg);
            font-family: -apple-system, sans-serif;
            margin: 0;
            color: var(--text);
        }

        .app-container {
            width: 90%;
            max-width: 500px;
            margin: 0 auto;
            padding: 20px 16px 140px;
        }

        .settings-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .back-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--accent);
            font-weight: 700;
        }

        .menu-item {
            background: var(--white);
            border-radius: 25px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            border: 1px solid transparent;
            text-decoration: none;
            color: inherit;
        }

        .menu-item:active {
            background: #f9f9f9;
        }

        .icon-box {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .item-info {
            flex: 1;
        }

        .item-title {
            font-weight: 700;
            font-size: 1rem;
        }

        .item-sub {
            font-size: 0.75rem;
            color: #aaa;
        }

        .settings-section {
            display: none;
        }

        .settings-section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 35px;
            background: #eee;
            margin: 0 auto 20px;
            display: block;
            object-fit: cover;
            border: 3px solid var(--accent);
        }

        .upload-label {
            display: block;
            text-align: center;
            margin-bottom: 20px;
            color: var(--accent);
            font-weight: 700;
            cursor: pointer;
        }

        .upload-input {
            display: none;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 0.7rem;
            font-weight: 800;
            color: #ccc;
            text-transform: uppercase;
            margin-left: 15px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px 20px;
            border-radius: 20px;
            border: 1px solid #eee;
            background: white;
            margin-top: 5px;
            box-sizing: border-box;
            font-family: inherit;
        }

        .plan-card {
            padding: 20px;
            border-radius: 25px;
            margin-bottom: 15px;
            border: 2px solid transparent;
        }

        .plan-free {
            background: #fff;
            border-color: #eee;
        }

        .plan-premium {
            background: #fff;
            border-color: var(--accent);
            position: relative;
        }

        .premium-badge {
            position: absolute;
            top: -10px;
            right: 20px;
            background: var(--accent);
            color: white;
            padding: 4px 12px;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 800;
        }

        .btn-action {
            width: 100%;
            padding: 18px;
            border-radius: 20px;
            border: none;
            background: var(--accent);
            color: white;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
        }

        .switch-row {
            background: white;
            border-radius: 25px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 52px;
            height: 28px;
        }

        .switch input {
            display: none;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #ddd;
            border-radius: 50px;
            transition: 0.3s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background: white;
            border-radius: 50%;
            transition: 0.3s;
        }

        input:checked + .slider {
            background: var(--accent);
        }

        input:checked + .slider:before {
            transform: translateX(24px);
        }

         .navbar-bottom { position: fixed; bottom: 35px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 650px; height: 85px; background: #fff; border-radius: 45px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05); z-index: 1000; }
        .nav-icon svg { width: 26px; height: 26px; fill: var(--accent); opacity: 0.5; }
        .nav-icon.active svg { opacity: 1; }
        .home-btn { width: 75px; height: 75px; background: var(--accent); border-radius: 25px; border: 8px solid var(--bg); display: flex; align-items: center; justify-content: center; margin-top: -75px; box-shadow: 0 10px 25px rgba(255, 158, 170, 0.3); }
    </style>
</head>

<body>

<div class="app-container">

    <div id="main-menu" class="settings-section active">

        <h1 style="font-size: 1.8rem; margin-bottom: 25px;">
            Налаштування
        </h1>

        <div class="menu-item" onclick="showSection('profile-section')">

            <div class="icon-box" style="background: #a29bfe;">
                <svg width="20" fill="white" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>

            <div class="item-info">
                <div class="item-title">Особисті дані</div>
                <div class="item-sub"><?= htmlspecialchars($user['full_name']) ?></div>
            </div>

            <span style="color:#ddd">❯</span>
        </div>

        <div class="menu-item" onclick="showSection('stats-section')">

            <div class="icon-box" style="background: #55efc4;">
                <svg width="20" fill="white" viewBox="0 0 24 24">
                    <path d="M5 19.29V5h2v14.29l2.5-2.5 1.42 1.42-4.92 4.92-4.92-4.92 1.42-1.42 2.5 2.5zM17 4.71V19h-2V4.71l-2.5 2.5-1.42-1.42 4.92-4.92 4.92 4.92-1.42 1.42-2.5-2.5z"/>
                </svg>
            </div>

            <div class="item-info">
                <div class="item-title">Графіки та звіти</div>
                <div class="item-sub">Твоя детальна статистика</div>
            </div>

            <span style="color:#ddd">❯</span>
        </div>

        <div class="menu-item" onclick="showSection('premium-section')">

            <div class="icon-box" style="background: #fab1a0;">
                <svg width="20" fill="white" viewBox="0 0 24 24">
                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                </svg>
            </div>

            <div class="item-info">
                <div class="item-title">Premium план</div>
                <div class="item-sub">Розширити можливості</div>
            </div>

            <span style="color:#ddd">❯</span>
        </div>
    </div>

    <div id="profile-section" class="settings-section">

        <div class="settings-header">
            <button class="back-btn" onclick="showSection('main-menu')">
                ❮ Назад
            </button>

            <h2 style="margin:0">Профіль</h2>

            <div style="width:40px"></div>
        </div>

        <form action="api/update_profile.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

            <img
                src="<?= $user['photo'] ?: 'default_avatar.png' ?>"
                class="profile-pic"
                id="previewImage"
            >

            <label class="upload-label">
                Завантажити фото
                <input
                    type="file"
                    name="photo"
                    class="upload-input"
                    accept="image/*"
                    onchange="previewPhoto(event)"
                >
            </label>

            <div class="form-group">
                <label>Повне ім'я</label>

                <input
                    type="text"
                    name="full_name"
                    id="full_name"
                    value="<?= htmlspecialchars($user['full_name']) ?>"
                    required
                    minlength="2"
                >
            </div>

            <div class="form-group">
                <label>Email</label>

                <input
                    type="email"
                    value="<?= htmlspecialchars($user['email']) ?>"
                    readonly
                    style="background:#f9f9f9"
                >
            </div>

            <div class="form-group">
                <label>Телефон</label>

                <input
                    type="text"
                    name="phone"
                    id="phone"
                    value="<?= htmlspecialchars($user['phone']) ?>"
                    placeholder="+380..."
                    pattern="^\+380\d{9}$"
                >
            </div>

            <?php if($user['role'] == 'psychologist'): ?>

                <div class="form-group">
                    <label>Спеціалізація</label>

                    <input
                        type="text"
                        name="specialization"
                        value="<?= htmlspecialchars($user['specialization']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label>Про себе</label>

                    <textarea
                        name="about"
                        rows="4"
                    ><?= htmlspecialchars($user['about']) ?></textarea>
                </div>

            <?php endif; ?>

            <div class="switch-row">
    <div>
        <div class="item-title">Сповіщення</div>
        <div class="item-sub">Щоденне нагадування про тест</div>
    </div>

    <label class="switch">
        <input type="checkbox" name="reminder" value="1" <?= ($user['daily_reminder'] == 1) ? 'checked' : '' ?>>
        <span class="slider"></span>
    </label>
</div>

            <button type="submit" class="btn-action">
                Зберегти зміни
            </button>

        </form>
    </div>

    <div id="stats-section" class="settings-section">

        <div class="settings-header">

            <button class="back-btn" onclick="showSection('main-menu')">
                ❮ Назад
            </button>

            <h2 style="margin:0">Статистика</h2>

            <div style="width:40px"></div>
        </div>

        <div style="background:white; border-radius:30px; padding:20px; margin-bottom:20px;">

            <p style="font-weight:700; color:#888; font-size:0.8rem; margin-bottom:20px;">
                ДИНАМІКА СПОКОЮ ПО ДНЯХ (%)
            </p>

            <canvas id="detailedChart" height="250"></canvas>
        </div>

        <a href="payment.php" class="menu-item">

            <div class="item-info">
                <div class="item-title">
                    Звіт за останній місяць
                </div>

                <div class="item-sub">
                    Доступно тільки в Premium
                </div>
            </div>

            <span style="color:#ddd">❯</span>
        </a>
    </div>

    <div id="premium-section" class="settings-section">

        <div class="settings-header">

            <button class="back-btn" onclick="showSection('main-menu')">
                ❮ Назад
            </button>

            <h2 style="margin:0">Premium</h2>

            <div style="width:40px"></div>
        </div>

        <div class="plan-card plan-free">

            <h3 style="margin:0">Базова версія</h3>

            <p style="font-size:1.5rem; font-weight:800; margin:10px 0;">
                Безкоштовно
            </p>

            <p style="font-size:0.8rem; color:#888;">
                ✔ Трекер настрою<br>
                ✔ Базові поради
            </p>
        </div>

        <div class="plan-card plan-premium">

            <div class="premium-badge">
                РЕКОМЕНДОВАНО
            </div>

            <h3 style="margin:0; color:var(--accent)">
                Premium версія
            </h3>

            <p style="font-size:1.5rem; font-weight:800; margin:10px 0;">
                199 грн
                <span style="font-size:0.9rem; font-weight:400">
                    / міс
                </span>
            </p>

            <p style="font-size:0.8rem; color:#555;">
                ⭐ Персональні поради та вправи<br>
                ⭐ Детальна аналітика за місяць<br>
                ⭐ Пріоритетний доступ до психологів
            </p>

            <button
                class="btn-action"
                onclick="window.location.href='payment.php'"
            >
                Активувати Premium
            </button>
        </div>
    </div>
</div>

<nav class="navbar-bottom">

    <a href="calendar.php" class="nav-icon">
        <svg viewBox="0 0 24 24">
            <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/>
        </svg>
    </a>

    <a href="tips.php" class="nav-icon">
        <svg viewBox="0 0 24 24">
            <path d="M9 21c0 .55.45 1 1 1h4c.55 0 1-.45 1-1v-1H9v1zm3-19C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7z"/>
        </svg>
    </a>

    <a href="user_dashboard.php" class="home-btn">
        <svg width="30" fill="white" viewBox="0 0 24 24">
            <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
        </svg>
    </a>

    <a href="psychologists.php" class="nav-icon">
        <svg viewBox="0 0 24 24">
            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
        </svg>
    </a>

    <a href="settings.php" class="nav-icon active">
        <svg viewBox="0 0 24 24">
            <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58z"/>
        </svg>
    </a>
</nav>

<script>

function showSection(sectionId) {

    document.querySelectorAll('.settings-section')
        .forEach(s => s.classList.remove('active'));

    document.getElementById(sectionId)
        .classList.add('active');

    if(sectionId === 'stats-section') {
        initStatsChart();
    }
}

function initStatsChart() {

    const ctx = document.getElementById('detailedChart').getContext('2d');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: <?php echo json_encode($chart_labels); ?>,

            datasets: [{
                label: 'Рівень спокою',

                data: <?php echo json_encode($chart_values); ?>,

                backgroundColor: '#FF9EAA',

                borderRadius: 10
            }]
        },

        options: {

            responsive: true,

            scales: {

                y: {

                    beginAtZero: true,

                    max: 100,

                    ticks: {
                        callback: value => value + '%'
                    }
                }
            }
        }
    });
}

function previewPhoto(event) {

    const reader = new FileReader();

    reader.onload = function() {
        document.getElementById('previewImage').src = reader.result;
    }

    reader.readAsDataURL(event.target.files[0]);
}

function validateForm() {

    const fullName = document.getElementById('full_name').value.trim();
    const phone = document.getElementById('phone').value.trim();

    if(fullName.length < 2) {
        alert("Ім'я повинно містити мінімум 2 символи");
        return false;
    }

    if(phone !== '' && !/^\+380\d{9}$/.test(phone)) {
        alert("Невірний формат телефону");
        return false;
    }

    return true;
}

</script>

</body>
</html>