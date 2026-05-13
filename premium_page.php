<?php
session_start();
// Перевірка авторизації
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ELIO Premium</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; }
        body { background: var(--bg); font-family: sans-serif; margin: 0; padding-bottom: 50px; }
        .app-container { width: 90%; max-width: 500px; margin: 0 auto; padding-top: 20px; }

        .header { display: flex; align-items: center; margin-bottom: 20px; }
        .back-btn { background: none; border: none; color: var(--accent); font-weight: bold; cursor: pointer; }

        .plan-card { background: #fff; padding: 25px; border-radius: 25px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .price { font-size: 1.8rem; font-weight: 800; color: #333; margin: 10px 0; }

        .features { list-style: none; padding: 0; }
        .features li { margin-bottom: 10px; display: flex; align-items: center; font-size: 0.9rem; color: #555; }
        .features li::before { content: '⭐'; margin-right: 10px; }

        .btn-pay { width: 100%; padding: 18px; border-radius: 15px; border: none; background: var(--accent); color: white; font-weight: bold; font-size: 1rem; cursor: pointer; }
    </style>
</head>
<body>

<div class="app-container">
    <div class="header">
        <button class="back-btn" onclick="window.location.href='settings.php'">❮ Назад</button>
        <h2 style="margin: 0 auto;">Premium</h2>
    </div>

    <div class="plan-card">
        <h3 style="margin-top:0;">Elio Premium версія</h3>
        <div class="price">199 грн <small style="font-size: 0.9rem; font-weight: normal; color: #888;">/ місяць</small></div>

        <ul class="features">
            <li>Глибокий аналіз патернів мислення</li>
            <li>Персональні поради та екстрена допомога</li>
            <li>Детальна аналітика за місяць</li>
            <li>Пріоритетний доступ до психологів</li>
        </ul>

        <button class="btn-pay" onclick="window.location.href='payment.php'">Активувати Premium</button>
    </div>
</div>

</body>
</html>