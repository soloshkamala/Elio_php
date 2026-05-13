<?php
// Перевіряємо, чи сесія вже запущена, щоб не було помилки зі скріншоту image_38f49d.png
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Отримання реальної аналітики
$stmt = $pdo->prepare("SELECT mood_score, log_date FROM daily_logs WHERE user_id = ? AND mood_score > 0 ORDER BY log_date DESC LIMIT 15");
$stmt->execute([$user_id]);
$raw_stats = $stmt->fetchAll();

$daily_avg = [];
foreach ($raw_stats as $s) {
    $date = date('d.m', strtotime($s['log_date']));
    $daily_avg[$date][] = $s['mood_score'];
}

$chart_labels = array_reverse(array_keys($daily_avg));
$chart_data = [];
foreach ($chart_labels as $label) {
    $chart_data[] = (array_sum($daily_avg[$label]) / count($daily_avg[$label])) * 20;
}

// 2. Перевірка ліміту тестів (3 на день)
$check_limit = $pdo->prepare("SELECT COUNT(*) FROM daily_logs WHERE user_id = ? AND DATE(log_date) = CURRENT_DATE AND mood_score > 0");
$check_limit->execute([$user_id]);
$tests_today = $check_limit->fetchColumn();

// 3. Питання для тесту
$q_stmt = $pdo->query("SELECT question_text, weight FROM panic_questions ORDER BY RAND() LIMIT 10");
$questions = $q_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ELIO - Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --white: #fff; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; margin: 0; display: flex; justify-content: center; overflow-x: hidden; }

        /* Виправлення адаптивності для телефону */
        .app-container { width: 100%; max-width: 500px; padding: 20px 16px 140px; box-sizing: border-box; }

        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .user-actions { display: flex; gap: 10px; }

        .btn-header { padding: 10px 18px; border-radius: 18px; text-decoration: none; font-size: 0.85rem; font-weight: 700; transition: 0.3s; }
        .btn-premium { background: var(--accent); color: #fff; box-shadow: 0 4px 12px rgba(255, 158, 170, 0.2); }
        .btn-logout { background: #fff; color: #888; border: 1px solid #eee; }

        .card { background: var(--white); border-radius: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 20px; overflow: hidden; }
        .hero { padding: 40px 20px; text-align: center; }

        .stats-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .stat-card { padding: 25px 15px; text-align: center; }
        .stat-card h1 { color: var(--accent); margin: 0; font-size: 2.5rem; }
        .stat-card span { color: #ccc; text-transform: uppercase; font-size: 0.65rem; font-weight: 800; letter-spacing: 1px; }

        .chart-card { padding: 25px; min-height: 300px; }

        /* Модалка */
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.1); backdrop-filter: blur(15px); align-items: center; justify-content: center; }
        .modal-box { background: #fff; padding: 35px; border-radius: 40px; width: 85%; max-width: 350px; text-align: center; box-shadow: 0 20px 60px rgba(255,158,170,0.15); position: relative; }
        .breathing-circle { width: 80px; height: 80px; border: 5px solid var(--accent); border-radius: 50%; margin: 20px auto; animation: breathe 4s infinite ease-in-out; }
        @keyframes breathe { 0%, 100% { transform: scale(0.8); opacity: 0.5; } 50% { transform: scale(1.2); opacity: 1; } }

        /* Нижня панель */
        .navbar-bottom { position: fixed; bottom: 35px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 650px; height: 85px; background: #fff; border-radius: 45px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05); z-index: 1000; }
        .nav-icon svg { width: 26px; height: 26px; fill: var(--accent); opacity: 0.5; }
        .nav-icon.active svg { opacity: 1; }
        .home-btn { width: 75px; height: 75px; background: var(--accent); border-radius: 25px; border: 8px solid var(--bg); display: flex; align-items: center; justify-content: center; margin-top: -75px; box-shadow: 0 10px 25px rgba(255, 158, 170, 0.3); }
        .nav-icon svg { width: 24px; height: 24px; fill: var(--accent); opacity: 0.4; }
        .nav-icon.active svg { opacity: 1; }
        .fab { width: 75px; height: 75px; background: var(--accent); border-radius: 25px; border: 8px solid var(--bg); display: flex; align-items: center; justify-content: center; margin-top: -75px; box-shadow: 0 10px 25px rgba(255, 158, 170, 0.3); }
    </style>
</head>
<body>

<div class="app-container">
    <header class="header-top">
        <div style="font-weight: 900; font-size: 1.5rem;">Elio</div>
        <div class="user-actions">
            <a href="premium_page.php" class="btn-header btn-premium">Premium Plan</a>
            <a href="api/logout.php" class="btn-header btn-logout">Вийти</a>
        </div>
    </header>

    <div class="card hero">
        <h2 style="margin:0; font-size: 1.8rem;">Твій <span style="color:var(--accent)">баланс</span> 🌿</h2>
        <p style="color:#aaa; margin-top:10px; font-size: 0.9rem;">Тестів сьогодні: <strong><?php echo $tests_today; ?> / 3</strong></p>
    </div>

    <div class="stats-row">
        <div class="card stat-card">
            <h1><?php echo count($daily_avg); ?></h1>
            <span>днів активності</span>
        </div>
        <div class="card stat-card">
            <h1><?php echo $chart_data ? round(array_sum($chart_data)/count($chart_data)) : 0; ?>%</h1>
            <span>спокою</span>
        </div>
    </div>

    <div class="card chart-card">
        <div style="margin-bottom:20px; font-weight:700; font-size:0.85rem; color:#888;">📈 ДИНАМІКА СТАНУ</div>
        <div style="height: 220px;"><canvas id="moodChart"></canvas></div>
    </div>
</div>

<div id="moodModal" class="modal">
    <div class="modal-box">
        <span style="position:absolute; top:20px; right:25px; color:#ddd; cursor:pointer;" onclick="toggleModal(false)">✕</span>
        <div id="test-intro">
            <h3>Почнемо тест? 🌿</h3>
            <p style="color:#888; margin-bottom: 25px; font-size: 0.9rem;">Це допоможе Еліо підібрати поради під твій стан.</p>
            <button onclick="startTest()" style="width:100%; background:var(--accent); color:#fff; border:none; padding:18px; border-radius:20px; cursor:pointer; font-weight:700;">Почати</button>
        </div>
        <div id="test-logic" style="display:none;">
            <h4 id="question-text" style="min-height:70px; margin:0;">...</h4>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:25px;">
                <button onclick="handleAnswer(true)" style="background:var(--accent); color:#fff; border:none; padding:15px; border-radius:15px; font-weight:600;">Так</button>
                <button onclick="handleAnswer(false)" style="background:#fff; border:1px solid #eee; padding:15px; border-radius:15px; color:#888;">Ні</button>
            </div>
        </div>
        <div id="test-result" style="display:none;"></div>
    </div>
</div>

<nav class="navbar-bottom">
    <a href="calendar.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg></a>
    <a href="tips.php" class="nav-icon "><svg viewBox="0 0 24 24"><path d="M9 21c0 .55.45 1 1 1h4c.55 0 1-.45 1-1v-1H9v1zm3-19C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7z"/></svg></a>
    <div class="fab" onclick="openDailyTest()"><svg viewBox="0 0 24 24" width="30" fill="white"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg></div>
    <a href="psychologists.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></a>
    <a href="settings.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58z"/></svg></a>
</nav>

<script>
    const panicQuestions = <?php echo json_encode($questions); ?>;
    let currentStep = 0, totalScore = 0;

    function toggleModal(show) {
        document.getElementById('moodModal').style.display = show ? 'flex' : 'none';
        if(!show) { currentStep = 0; totalScore = 0; }
    }

    function openDailyTest() {
        if (<?php echo $tests_today; ?> >= 3) {
            alert("Сьогодні вже 3 тести. Відпочинь 🌿");
            return;
        }
        toggleModal(true);
        document.getElementById('test-intro').style.display = 'block';
        document.getElementById('test-logic').style.display = 'none';
        document.getElementById('test-result').style.display = 'none';
    }

    function startTest() {
        document.getElementById('test-intro').style.display = 'none';
        document.getElementById('test-logic').style.display = 'block';
        showQuestion();
    }

    function showQuestion() {
        if (currentStep < 10) {
            document.getElementById('question-text').innerText = panicQuestions[currentStep].question_text;
        } else {
            saveAndShowResult();
        }
    }

    function handleAnswer(isYes) {
        if (isYes) totalScore += parseInt(panicQuestions[currentStep].weight);
        currentStep++;
        showQuestion();
    }

    function saveAndShowResult() {
        const formData = new FormData();
        formData.append('score', totalScore);

        fetch('api/save_test.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            document.getElementById('test-logic').style.display = 'none';
            const resDiv = document.getElementById('test-result');
            resDiv.style.display = 'block';

            let title = totalScore >= 15 ? "🚨 Потрібна увага" : "✨ Все добре";
            let advice = totalScore >= 15 ? "Спробуй дихальну вправу." : "Ти в балансі!";

            resDiv.innerHTML = `<h3>${title}</h3><p>${advice}</p>${totalScore >= 15 ? '<div class="breathing-circle"></div>' : ''}<button onclick="location.reload()" style="width:100%; background:var(--accent); color:#fff; border:none; padding:15px; border-radius:18px; cursor:pointer; font-weight:700;">Закрити</button>`;
        });
    }

    new Chart(document.getElementById('moodChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($chart_data); ?>,
                borderColor: '#FF9EAA', borderWidth: 4, tension: 0.4, fill: true,
                backgroundColor: 'rgba(255, 158, 170, 0.05)',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { min: 0, max: 100, ticks: { display: false }, grid: { color: '#fefefe' } }, x: { grid: { display: false } } }
        }
    });
</script>
</body>
</html>