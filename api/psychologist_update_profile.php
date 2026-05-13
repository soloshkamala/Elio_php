<?php
session_start();
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Якщо чекбокс не передано, це означає, що він вимкнений (0)
    $notify = isset($_POST['notify_sessions']) ? 1 : 0;

    $full_name = $_POST['full_name'];
    $bio = $_POST['bio'];

    // Якщо завантажено нове фото
    if (!empty($_FILES['photo']['name'])) {
        $upload_dir = '../uploads/';
        // Перевіряємо, чи існує папка
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $file_name = time() . '_' . basename($_FILES['photo']['name']);
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $file_name)) {
            $photo_path = 'uploads/' . $file_name;

            $stmt = $pdo->prepare("UPDATE users SET full_name=?, bio=?, photo=?, notify_sessions=? WHERE id=?");
            $stmt->execute([$full_name, $bio, $photo_path, $notify, $user_id]);
        }
    } else {
        // Оновлення без фото
        $stmt = $pdo->prepare("UPDATE users SET full_name=?, bio=?, notify_sessions=? WHERE id=?");
        $stmt->execute([$full_name, $bio, $notify, $user_id]);
    }

    // Перекидаємо назад на сторінку налаштувань
    header("Location: ../psychologist_settings.php?status=success");
    exit();
}
?>