<?php session_start(); ?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Підтвердження - ELIO</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .code-input {
            letter-spacing: 15px;
            font-size: 2rem;
            text-align: center;
            font-weight: bold;
            color: #4A90E2;
            border: 2px solid #F0F0F0 !important;
        }
        .attempts-info {
            font-size: 0.85rem;
            margin-top: 15px;
            color: #D64E5F;
        }
    </style>
</head>
<body class="welcome-bg">
<div class="auth-container">
    <div class="login-card">
        <img src="assets/img/ELIO_LOGO_WELCOME.png" alt="ELIO" style="width: 80px; margin-bottom: 15px;">
        <h2>Введіть код</h2>
        <p style="color: #888; font-size: 0.9rem;">Ми відправили 6-значний код на вашу пошту.</p>

        <?php if(isset($_GET['error'])): ?>
            <p class="attempts-info">Невірний код! Залишилося спроб: <?php echo $_GET['remaining']; ?></p>
        <?php endif; ?>

        <form action="api/auth_handler.php" method="POST" style="margin-top: 20px;">
            <input type="hidden" name="action" value="verify_code">
            <div class="form-group">
                <input type="text" name="code" maxlength="6" class="code-input" required placeholder="000000">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; border: none;">Підтвердити</button>
        </form>

        <a href="api/auth_handler.php?action=resend" style="display:block; margin-top: 20px; color: #FF9EAA; text-decoration: none; font-size: 0.9rem;">Надіслати код ще раз</a>

        <!-- Тільки для розробки, щоб бачити код без пошти -->
    </div>
</div>
</body>
</html>