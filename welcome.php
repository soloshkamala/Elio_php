<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Вітаємо в ELIO</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Підключаємо маніфест для PWA -->
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#FF9EAA">
</head>
<body>

<div class="welcome-screen">
    <!-- Тимчасова заглушка для лого -->
<div class="welcome-logo">
    <!-- Замінюємо старий SVG на твого персонажа -->
    <img src="assets/img/ELIO_LOGO_WELCOME.png" alt="ELIO Character" style="width: 100%; border-radius: 30px;">
</div>

    <h1>ELIO</h1>
    <p>Твій персональний простір для спокою та ментального здоров'я.</p>

    <div class="btn-group">
        <a href="register.php" class="btn btn-primary">Почати</a>
        <a href="login.php" class="btn btn-outline">Вже маю акаунт</a>
    </div>
</div>

<script>
    // Реєстрація Service Worker для PWA
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js');
        });
    }
</script>

</body>
</html>