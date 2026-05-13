<?php
use PHPMailer\PHPMailer\PHPMailer;
require_once 'includes/db_connect.php';
require_once 'vendor/autoload.php'; // Шлях до вашого PHPMailer

$stmt = $pdo->query("SELECT email, full_name FROM users WHERE daily_reminder = 1");
$users = $stmt->fetchAll();

foreach ($users as $user) {
    $mail = new PHPMailer();
    // ... (тут ваші налаштування SMTP, які ви використовуєте в реєстрації)
    $mail->setFrom('your-email@gmail.com', 'ELIO');
    $mail->addAddress($user['email']);
    $mail->Subject = 'Час для ELIO';
    $mail->Body = "Привіт, {$user['full_name']}! Не забудь пройти сьогоднішній тест у додатку.";
    $mail->send();
}
?>