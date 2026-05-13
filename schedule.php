<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'psychologist') {
    header("Location: index.php");
    exit();
}

$psych_id = $_SESSION['user_id'];
$date = $_GET['date'] ?? date('Y-m-d');

$stmt = $pdo->prepare("SELECT s.*, u.full_name FROM sessions s JOIN users u ON s.user_id = u.id
                       WHERE s.psychologist_id = ? AND DATE(s.session_time) = ? AND s.status != 'cancelled'
                       ORDER BY s.session_time ASC");
$stmt->execute([$psych_id, $date]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Графік сесій - ELIO</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --white: #fff; --text: #2D3436; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; margin: 0; padding: 0; }
        .wrapper { width: 90%; max-width: 450px; margin: 0 auto; padding-top: 30px; padding-bottom: 120px; }

        .top-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-work-schedule { background: var(--accent); color: white; padding: 8px 15px; border-radius: 12px; text-decoration: none; font-size: 0.8rem; font-weight: 600; }

        .date-input { width: 100%; padding: 15px; border-radius: 20px; border: none; text-align: center; font-weight: bold; color: var(--accent); margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); background: var(--white); box-sizing: border-box; }

        .session-card { background: var(--white); padding: 20px; border-radius: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); margin-bottom: 20px; }

        /* Кнопки */
        .btn-container { display: flex; gap: 10px; margin-top: 20px; }
        .btn-action { flex: 1; padding: 10px; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; font-size: 0.8rem; }
        .btn-cancel { background: #FFDADA; color: #FF7675; }
        .btn-reschedule { background: #E1F0FF; color: #74B9FF; }
        .btn-chat { background: #F0F0F0; color: #2D3436; text-decoration: none; text-align: center; padding: 10px; border-radius: 12px; font-size: 0.8rem; font-weight: 600; flex: 1; }

        .reschedule-form { display: none; margin-top: 20px; padding-top: 15px; border-top: 1px solid #f0f0f0; }
        .form-group { margin-bottom: 15px; }
        .slot-select { width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #eee; box-sizing: border-box; }
        .btn-confirm { width: 100%; padding: 12px; background: var(--accent); color: white; border: none; border-radius: 12px; font-weight: bold; cursor: pointer; }

        /* Нижня навігація */
        .navbar { position: fixed; bottom: 25px; left: 50%; transform: translateX(-50%); width: 92%; max-width: 450px; height: 75px; background: white; border-radius: 35px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); z-index: 1000; }
        .nav-item { text-decoration: none; color: #ccc; font-size: 0.7rem; display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .nav-item.active { color: var(--accent); }
        .center-circle { width: 65px; height: 65px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 15px rgba(255,158,170,0.5); margin-top: -50px; border: 5px solid var(--bg); }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="top-row">
        <h1 style="font-size: 1.4rem; margin:0;">Графік сесій</h1>
        <a href="edit_schedule.php" class="btn-work-schedule">Графік роботи</a>
    </div>

    <input type="date" class="date-input" value="<?= $date ?>" onchange="window.location.href='?date='+this.value">

    <?php if(empty($sessions)): ?>
        <p style="text-align:center; color:#ccc;">На цей день записів немає.</p>
    <?php else: ?>
        <?php foreach($sessions as $session): ?>
            <div class="session-card">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <b style="font-size: 1.1rem;"><?= htmlspecialchars($session['full_name']) ?></b>
                    <span style="color:var(--accent); font-weight:700;"><?= date('H:i', strtotime($session['session_time'])) ?></span>
                </div>

                <div class="btn-container">
                    <form action="api/session_actions.php" method="POST" style="flex:1;">
                        <input type="hidden" name="session_id" value="<?= $session['id'] ?>">
                        <button name="action" value="cancel" class="btn-action btn-cancel">Скасувати</button>
                    </form>
                    <button class="btn-action btn-reschedule" onclick="document.getElementById('res-<?= $session['id'] ?>').style.display='block'">Перенести</button>
                    <a href="chat.php?user_id=<?= $session['user_id'] ?>" class="btn-chat">Чат</a>
                </div>

                <div id="res-<?= $session['id'] ?>" class="reschedule-form">
                    <form action="api/session_actions.php" method="POST">
                        <input type="hidden" name="session_id" value="<?= $session['id'] ?>">
                        <div class="form-group">
                            <label style="font-size:0.7rem; color:#888;">Дата:</label>
                            <input type="date" name="new_date" class="slot-select" min="<?= date('Y-m-d') ?>"
                                   onchange="fetchSlots('<?= $session['id'] ?>', this.value)" required>
                        </div>
                        <div class="form-group">
                            <label style="font-size:0.7rem; color:#888;">Час:</label>
                            <select name="new_time" id="select-<?= $session['id'] ?>" class="slot-select" required>
                                <option value="">Оберіть дату...</option>
                            </select>
                        </div>
                        <button name="action" value="reschedule" class="btn-confirm">Підтвердити</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<nav class="navbar">
    <a href="schedule.php" class="nav-item active">
        <svg width="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"/></svg>
        Графік
    </a>
    <div class="center-circle">
        <a href="psychologist_dashboard.php">
            <svg width="28" viewBox="0 0 24 24" fill="white"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        </a>
    </div>
        <a href="psychologist_settings.php" class="nav-item active">
        <svg width="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58z"/></svg>
        Профіль
    </a>
</nav>

<script>
function fetchSlots(id, date) {
    fetch(`api/get_available_slots.php?date=${date}`)
        .then(res => res.json())
        .then(slots => {
            const select = document.getElementById('select-' + id);
            select.innerHTML = '<option value="">Оберіть вільний час</option>';
            slots.forEach(slot => {
                let time = slot.split(' ')[1].substring(0, 5);
                select.innerHTML += `<option value="${slot}">${time}</option>`;
            });
        });
}
</script>
</body>
</html>