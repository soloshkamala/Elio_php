<?php
session_start();
require_once 'includes/db_connect.php';

// Перевірка авторизації
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

// Отримання даних тестів
$stmt = $pdo->prepare("SELECT DATE(log_date) as date, AVG(mood_score) as avg_mood
                       FROM daily_logs
                       WHERE user_id = ? AND MONTH(log_date) = ? AND YEAR(log_date) = ?
                       AND mood_score > 0
                       GROUP BY DATE(log_date)");
$stmt->execute([$user_id, $month, $year]);
$history = $stmt->fetchAll(PDO::FETCH_UNIQUE);

// ДОДАНО: Отримання даних сесій
$stmt_sess = $pdo->prepare("SELECT DATE(session_time) as date FROM sessions
                            WHERE user_id = ? AND MONTH(session_time) = ? AND YEAR(session_time) = ?");
$stmt_sess->execute([$user_id, $month, $year]);
$sessions_days = $stmt_sess->fetchAll(PDO::FETCH_COLUMN);

$days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
$first_day_idx = (date('w', strtotime("$year-$month-01")) + 6) % 7;
$month_names = [1=>'Січень','Лютий','Березень','Квітень','Травень','Червень','Липень','Серпень','Вересень','Жовтень','Листопад','Грудень'];
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ELIO - Календар</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --white: #fff; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; margin: 0; display: flex; justify-content: center; }
        .app-container { width: 100%; max-width: 500px; padding: 20px 16px 160px; box-sizing: border-box; }
        .calendar-card { background: var(--white); border-radius: 40px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .days-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; }
        .day-cell { aspect-ratio: 1; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-weight: 600; background: #fafafa; cursor: pointer; border: 2px solid transparent; position: relative; }
        .is-today { border-color: var(--accent) !important; color: var(--accent); }
        .is-locked { opacity: 0.5; }
        .mood-good { background: #eef9f2 !important; color: #4CAF50; }
        .mood-bad { background: #ffeef0 !important; color: var(--accent); }
        /* Стиль для підсвітки сесій */
        .has-session { border-color: var(--accent) !important; }

        .navbar-bottom { position: fixed; bottom: 35px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 650px; height: 85px; background: #fff; border-radius: 45px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05); z-index: 1000; }
        .nav-icon svg { width: 26px; height: 26px; fill: var(--accent); opacity: 0.5; }
        .nav-icon.active svg { opacity: 1; }
        .home-btn { width: 75px; height: 75px; background: var(--accent); border-radius: 25px; border: 8px solid var(--bg); display: flex; align-items: center; justify-content: center; margin-top: -75px; box-shadow: 0 10px 25px rgba(255, 158, 170, 0.3); }

        .modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.1); backdrop-filter: blur(15px); z-index: 2000; align-items: center; justify-content: center; }
        .modal-box { background: #fff; padding: 30px; border-radius: 40px; width: 85%; max-width: 380px; }
        textarea { width: 100%; height: 100px; border: 1px solid #eee; border-radius: 20px; padding: 15px; background: #fafafa; margin: 10px 0; resize: none; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="app-container">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
        <a href="?month=<?= $month-1 < 1 ? 12 : $month-1 ?>&year=<?= $month-1 < 1 ? $year-1 : $year ?>" style="text-decoration:none; color:var(--accent); font-size:1.5rem;">‹</a>
        <div style="font-size: 1.4rem; font-weight: 800;"><?= $month_names[$month] ?> <?= $year ?></div>
        <a href="?month=<?= $month+1 > 12 ? 1 : $month+1 ?>&year=<?= $month+1 > 12 ? $year+1 : $year ?>" style="text-decoration:none; color:var(--accent); font-size:1.5rem;">›</a>
    </div>

    <div class="calendar-card">
        <div class="days-grid" style="text-align:center; font-size:0.7rem; color:#ccc; font-weight:700; margin-bottom:10px;">
            <div>Пн</div><div>Вт</div><div>Ср</div><div>Чт</div><div>Пт</div><div>Сб</div><div>Нд</div>
        </div>
        <div class="days-grid">
            <?php
            $today_obj = new DateTime('today');
            for ($i = 0; $i < $first_day_idx; $i++) echo '<div></div>';
            for ($d = 1; $d <= $days_in_month; $d++) {
                $date_str = sprintf('%04d-%02d-%02d', $year, $month, $d);
                $curr_date = new DateTime($date_str);
                $diff = (int)$today_obj->diff($curr_date)->format("%r%a");
                $is_editable = ($diff <= 0 && $diff >= -3);
                $class = $is_editable ? '' : 'is-locked';
                if ($diff == 0) $class .= ' is-today';
                if (isset($history[$date_str])) $class .= ($history[$date_str]['avg_mood'] >= 3) ? ' mood-good' : ' mood-bad';
                if (in_array($date_str, $sessions_days)) $class .= ' has-session';
                echo "<div class='day-cell $class' onclick='openDay(\"$date_str\", ".($is_editable?'true':'false').")'>$d</div>";
            }
            ?>
        </div>
    </div>
</div>

<div id="dayModal" class="modal" onclick="closeModal()">
    <div class="modal-box" onclick="event.stopPropagation()">
        <h3 id="m-date" style="margin-top:0;">Дата</h3>
        <div id="m-content" style="max-height: 200px; overflow-y: auto;"></div>
        <div id="m-edit-zone" style="display:none;">
            <textarea id="m-note" placeholder="Нотатка..."></textarea>
            <button onclick="saveNote()" style="width:100%; background:var(--accent); color:white; border:none; padding:15px; border-radius:18px; cursor:pointer;">Зберегти</button>
        </div>
        <p onclick="closeModal()" style="text-align:center; margin-top:20px; color:#ccc; cursor:pointer;">Закрити</p>
    </div>
</div>

<nav class="navbar-bottom">
    <a href="calendar.php" class="nav-icon active"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg></a>
    <a href="tips.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 21c0 .55.45 1 1 1h4c.55 0 1-.45 1-1v-1H9v1zm3-19C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7z"/></svg></a>
    <a href="user_dashboard.php" class="home-btn"><svg viewBox="0 0 24 24" width="30" fill="white"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></a>
    <a href="psychologists.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></a>
    <a href="settings.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58z"/></svg></a>
</nav>

<script>
let currentOpenDate = "";
function openDay(date, isEditable) {
    currentOpenDate = date;
    document.getElementById('m-date').innerText = new Date(date).toLocaleDateString('uk-UA', {day:'numeric', month:'long'});
    document.getElementById('m-edit-zone').style.display = isEditable ? 'block' : 'none';
    fetch(`api/get_day_details.php?date=${date}`)
    .then(r => r.json())
    .then(data => {
        let html = "";
        // Відображення сесії
        if(data.session) {
            html += `<div style="padding:15px; background:#fff0f3; border-radius:20px; margin-bottom:10px;">
                        <b> Сесія:</b> ${data.session.time}<br>
                        <b> Психолог:</b> ${data.session.psych}
                     </div>`;
        }
        // Відображення тестів
        data.tests.forEach((log, i) => html += `<div style="padding:8px 0; border-bottom:1px solid #f9f9f9;"><b>Тест (${log.test_time}):</b> ${log.mood_score}/5</div>`);

        // Відображення нотатки
        if (data.note) html += `<div style="margin-top:15px; padding:10px; background:#fdf8f7; border-radius:10px;"><b>Нотатка:</b><br>${data.note}</div>`;

        document.getElementById('m-content').innerHTML = html || "<p style='color:#ccc;'>Немає записів на цей день.</p>";
        document.getElementById('m-note').value = data.note || "";
        document.getElementById('dayModal').style.display = 'flex';
    });
}
function saveNote() {
    fetch('api/save_note.php', { method: 'POST', body: new URLSearchParams({date: currentOpenDate, note: document.getElementById('m-note').value}) })
    .then(() => { alert("Збережено!"); location.reload(); });
}
function closeModal() { document.getElementById('dayModal').style.display = 'none'; }
</script>
</body>
</html>