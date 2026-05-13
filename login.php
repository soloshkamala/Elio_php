<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Вхід в ELIO</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .auth-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-card {
            background: #FFFFFF;
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            border-radius: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group input {
            width: 100%;
            padding: 18px;
            border-radius: 18px;
            border: 1px solid #F0F0F0;
            background-color: #F9F9F9;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #FF9EAA;
            background-color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(255, 158, 170, 0.1);
        }

        .forgot-password {
            display: block;
            margin-top: -10px;
            margin-bottom: 25px;
            font-size: 0.85rem;
            color: #FF9EAA;
            text-decoration: none;
            text-align: right;
        }

        .register-link {
            margin-top: 25px;
            font-size: 0.9rem;
            color: #888;
        }

        .register-link a {
            color: #FF9EAA;
            text-decoration: none;
            font-weight: 600;
        }

        /* Повідомлення про помилки або успіх */
        .alert {
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .alert-success { background: #E8F5E9; color: #2E7D32; }
        .alert-error { background: #FFEBEE; color: #C62828; }
    </style>
</head>
<body class="welcome-bg">

<nav class="back-nav">
    <a href="welcome.php" class="btn-back">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Назад
    </a>
</nav>

<div class="auth-container">
    <div class="login-card">
        <img src="assets/img/ELIO_LOGO_WELCOME.png" alt="ELIO" style="width: 90px; margin-bottom: 15px;">
        <h2>З поверненням!</h2>
        <p style="color: #888; margin-bottom: 30px;">Раді знову тебе бачити</p>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'verify_email'): ?>
            <div class="alert alert-success">Реєстрація успішна! Перевірте пошту для підтвердження.</div>
        <?php endif; ?>

        <form action="api/auth_handler.php" method="POST">
            <input type="hidden" name="action" value="login">

            <div class="form-group">
                <input type="email" name="email" required placeholder="Електронна пошта">
            </div>

            <div class="form-group">
                <input type="password" name="password" required placeholder="Пароль">
            </div>

            <a href="forgot.php" class="forgot-password">Забули пароль?</a>

            <button type="submit" class="btn btn-primary" style="width: 100%; border: none; cursor: pointer;">
                Увійти
            </button>
        </form>

        <div class="register-link">
            Немає акаунту? <a href="register.php">Створити зараз</a>
        </div>
    </div>
</div>

</body>
</html>