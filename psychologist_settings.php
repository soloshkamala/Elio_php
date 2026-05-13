<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'psychologist') {
    header("Location: index.php");
    exit();
}

$psych_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$psych_id]);
$psych = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Профіль - ELIO</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --text: #2D3436; --gray-text: #aaa; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; margin: 0; padding-bottom: 120px; color: var(--text); }

        .wrapper { width: 90%; max-width: 450px; margin: 0 auto; padding-top: 20px; }

        /* Верхня панель */
        .top-nav { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .back-link { color: var(--accent); text-decoration: none; font-weight: 600; font-size: 1.1rem; display: flex; align-items: center; }
        .page-title { font-size: 1.4rem; font-weight: bold; position: absolute; left: 50%; transform: translateX(-50%); }

        /* Аватар */
        .profile-photo-section { text-align: center; margin-bottom: 30px; margin-top: 10px; }
        .avatar-wrapper { width: 120px; height: 120px; margin: 0 auto 10px; border-radius: 50%; border: 4px solid var(--accent); overflow: hidden; background: white; }
        .avatar-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .upload-label { color: var(--accent); font-weight: bold; cursor: pointer; font-size: 0.95rem; }

        /* Поля вводу */
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 0.75rem; color: var(--gray-text); font-weight: 700; text-transform: uppercase; margin-bottom: 8px; padding-left: 5px; }
        .input-field { width: 100%; padding: 16px; background: white; border: none; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); font-size: 1rem; color: var(--text); box-sizing: border-box; outline: none; }

        /* Перемикач */
        .switch-container { background: white; padding: 16px; border-radius: 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .switch-info b { display: block; font-size: 1.1rem; }
        .switch-info small { color: var(--gray-text); font-size: 0.75rem; }

        .switch { position: relative; display: inline-block; width: 50px; height: 26px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #eee; transition: .4s; border-radius: 34px; }
        .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: var(--accent); }
        input:checked + .slider:before { transform: translateX(24px); }

        .btn-submit { width: 100%; padding: 18px; background: var(--accent); color: white; border: none; border-radius: 20px; font-weight: bold; font-size: 1rem; cursor: pointer; margin-top: 10px; box-shadow: 0 4px 15px rgba(255,158,170,0.3); }

        /* Нижня навігація */
        .navbar { position: fixed; bottom: 25px; left: 50%; transform: translateX(-50%); width: 92%; max-width: 450px; height: 75px; background: white; border-radius: 35px; display: flex; justify-content: space-around; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); z-index: 1000; }
        .nav-item { text-decoration: none; color: #ccc; font-size: 0.7rem; display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .nav-item.active { color: var(--accent); }
        .center-btn { width: 65px; height: 65px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 15px rgba(255,158,170,0.5); margin-top: -50px; border: 5px solid var(--bg); }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="top-nav">
        <a href="psychologist_dashboard.php" class="back-link">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 5px;"><path d="M15 18l-6-6 6-6"/></svg>
            Назад
        </a>
        <span class="page-title">Профіль</span>
        <div style="width: 50px;"></div> </div>

    <form action="api/psychologist_update_profile.php" method="POST" enctype="multipart/form-data">
        <div class="profile-photo-section">
            <div class="avatar-wrapper">
                <img id="avatar-preview" src="<?= !empty($psych['photo']) ? htmlspecialchars($psych['photo']) : 'assets/default-avatar.png' ?>" alt="Avatar">
            </div>
            <label class="upload-label">
                Завантажити фото
                <input type="file" name="photo" style="display:none;" accept="image/*" onchange="previewImage(this)">
            </label>
        </div>

        <div class="input-group">
            <label>Повне ім'я</label>
            <input type="text" name="full_name" class="input-field" value="<?= htmlspecialchars($psych['full_name']) ?>" placeholder="Введіть ім'я">
        </div>

        <div class="input-group">
            <label>Про себе / Спеціалізація</label>
            <textarea name="bio" class="input-field" rows="3" placeholder="Розкажіть про свій досвід..."><?= htmlspecialchars($psych['bio'] ?? '') ?></textarea>
        </div>

        <div class="switch-container">
            <div class="switch-info">
                <b>Сповіщення</b>
                <small>Щоденне нагадування про сесії</small>
            </div>
            <label class="switch">
                <input type="checkbox" name="notify_sessions" <?= ($psych['notify_sessions'] ?? 1) ? 'checked' : '' ?>>
                <span class="slider"></span>
            </label>
        </div>

        <button type="submit" class="btn-submit">Зберегти зміни</button>
    </form>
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

<script>
// Попередній перегляд фото після вибору
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

</body>
</html>