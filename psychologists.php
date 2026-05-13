<?php
session_start();
require_once 'includes/db_connect.php';

$stmt = $pdo->query("SELECT id, full_name, specialization, about, photo FROM users WHERE role = 'psychologist'");
$psychologists = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Підтримка ELIO</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; margin: 0; padding-bottom: 150px; }
        .app-container { width: 92%; max-width: 450px; margin: 0 auto; padding-top: 20px; }

        /* Картка */
        .psych-card { background: white; border-radius: 25px; padding: 15px; margin-bottom: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .psych-header { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .avatar { width: 60px; height: 60px; border-radius: 15px; object-fit: cover; }
        .actions { display: flex; gap: 10px; }
        .btn { flex: 1; padding: 10px; border-radius: 12px; border: none; font-size: 0.8rem; font-weight: bold; cursor: pointer; text-align: center; text-decoration: none; }
        .btn-detail { background: #fee2e2; color: var(--accent); }
        .btn-chat { background: #f0f0f0; color: #555; }

        /* Навігація */
        .navbar-bottom { position: fixed; bottom: 35px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 650px; height: 85px; background: #fff; border-radius: 45px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 10px 40px rgba(0,0,0,0.05); z-index: 1000; }
        .nav-icon svg { width: 26px; height: 26px; fill: var(--accent); opacity: 0.5; }
        .nav-icon.active svg { opacity: 1; }
        .home-btn { width: 75px; height: 75px; background: var(--accent); border-radius: 25px; border: 8px solid var(--bg); display: flex; align-items: center; justify-content: center; margin-top: -75px; box-shadow: 0 10px 25px rgba(255, 158, 170, 0.3); }


        /* Модалка */
        .modal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.2); backdrop-filter: blur(5px); justify-content: center; align-items: center; z-index: 2000; }
        .modal-content { background: white; padding: 25px; border-radius: 30px; width: 85%; max-width: 300px; text-align: center; }
    </style>
</head>
<body>

<div class="app-container">
    <h2 style="text-align: center; margin-bottom: 25px;">Підтримка 🌿</h2>
    <?php foreach ($psychologists as $p): ?>
        <div class="psych-card">
            <div class="psych-header">
                <img src="<?= htmlspecialchars($p['photo'] ?? 'assets/avatar.png') ?>" class="avatar">
                <div>
                    <div style="font-weight:bold;"><?= htmlspecialchars($p['full_name']) ?></div>
                    <div style="font-size: 0.8rem; color: var(--accent);"><?= htmlspecialchars($p['specialization']) ?></div>
                </div>
            </div>
            <div class="actions">
                <button class="btn btn-detail" onclick="openModal('<?= addslashes($p['full_name']) ?>', '<?= addslashes($p['about']) ?>', '<?= $p['id'] ?>')">Детальніше</button>
                <a href="chat.php?user_id=<?= $p['id'] ?>" class="btn btn-chat">Чат</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div id="modal" class="modal" onclick="this.style.display='none'">
    <div class="modal-content" onclick="event.stopPropagation()">
        <h3 id="modal-name"></h3>
        <p id="modal-about" style="font-size: 0.9rem; color: #666;"></p>
        <a id="book-link" href="#" class="btn btn-detail" style="display:block; margin-top:15px; padding:15px;">Записатися на прийом</a>
    </div>
</div>

<nav class="navbar-bottom">
    <a href="calendar.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg></a>
    <a href="tips.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M9 21c0 .55.45 1 1 1h4c.55 0 1-.45 1-1v-1H9v1zm3-19C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7z"/></svg></a>
    <a href="user_dashboard.php" class="home-btn"><svg viewBox="0 0 24 24" width="30" fill="white"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></a>
    <a href="psychologists.php" class="nav-icon active"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></a>
    <a href="settings.php" class="nav-icon"><svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58z"/></svg></a>
</nav>

<script>
function openModal(name, about, id) {
    document.getElementById('modal-name').innerText = name;
    document.getElementById('modal-about').innerText = about;
    document.getElementById('book-link').href = "book_session.php?psych_id=" + id;
    document.getElementById('modal').style.display = 'flex';
}
</script>
</body>
</html>