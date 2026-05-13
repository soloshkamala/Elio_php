<?php
session_start();
// Перевіряємо авторизацію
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
    <title>ELIO - Оплата Premium</title>
    <style>
        :root { --bg: #fdf8f7; --accent: #FF9EAA; --white: #fff; }
        body { background: var(--bg); font-family: -apple-system, sans-serif; margin: 0; color: #333; }
        .app-container { width: 100%; max-width: 500px; margin: 0 auto; padding: 40px 20px; }

        .payment-box { background: var(--white); padding: 30px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        .form-group label { font-size: 0.75rem; color: #888; font-weight: 700; margin-bottom: 5px; display: block; }
        .form-input { width: 100%; padding: 15px; border-radius: 15px; border: 1px solid #eee; box-sizing: border-box; font-size: 1rem; }

        .btn-pay { width: 100%; padding: 18px; border-radius: 20px; border: none; background: var(--accent); color: white; font-weight: 700; font-size: 1rem; cursor: pointer; margin-top: 10px; }
        .secure-info { text-align: center; font-size: 0.7rem; color: #aaa; margin-top: 20px; }
    </style>
</head>
<body>

<div class="app-container">
    <button onclick="history.back()" style="background:none; border:none; color:var(--accent); font-weight:700; margin-bottom: 20px;">❮ Назад</button>

    <div class="payment-box">
        <h2 style="margin-top:0;">Оформлення підписки</h2>
        <p style="color:var(--accent); font-weight:800; font-size: 1.2rem;">Сума до сплати: 199 грн</p>

        <form id="paymentForm" onsubmit="return handlePayment(event)">
            <div class="form-group">
                <label>Номер картки</label>
                <input type="text" class="form-input" placeholder="0000 0000 0000 0000" maxlength="19" required>
            </div>

            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Термін дії</label>
                    <input type="text" class="form-input" placeholder="MM/РР" maxlength="5" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>CVC</label>
                    <input type="password" class="form-input" placeholder="***" maxlength="3" required>
                </div>
            </div>

            <button type="submit" class="btn-pay">Оплатити зараз</button>
        </form>

        <div class="secure-info">
            🔒 Ваші дані захищені за стандартом PCI DSS
        </div>
    </div>
</div>

<script>
    function handlePayment(event) {
        event.preventDefault();
        // Тут має бути запит до API вашої платіжної системи (LiqPay, Mono, Stripe тощо)
        alert("Дякуємо! Оплата пройшла успішно. Premium активовано.");
        window.location.href = 'settings.php';
        return false;
    }
</script>

</body>
</html>