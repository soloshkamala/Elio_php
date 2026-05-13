<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

function sendVerificationEmail($toEmail, $code) {
    $mail = new PHPMailer(true);

    try {
        // Налаштування сервера (на прикладі Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'твій_email@gmail.com'; // Твоя пошта
        $mail->Password   = 'твій_пароль_додатку'; // Спеціальний пароль додатку Google
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Отримувачі
        $mail->setFrom('elio-support@gmail.com', 'ELIO Support');
        $mail->addAddress($toEmail);

        // Зміст листа
        $mail->isHTML(true);
        $mail->Subject = "Код підтвердження ELIO";
        $mail->Body    = "
            <div style='font-family: sans-serif; text-align: center; padding: 20px;'>
                <h2>Твій код підтвердження в ELIO</h2>
                <h1 style='color: #FF9EAA; font-size: 40px; letter-spacing: 5px;'>$code</h1>
                <p>Введи цей код у додатку, щоб завершити реєстрацію.</p>
            </div>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}