<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Отримуємо дані
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];

    // Якщо чекбокс НЕ відмічений, $_POST['reminder'] не прийде, тому використовуємо isset
    $reminder = isset($_POST['reminder']) ? 1 : 0;

    // Оновлюємо дані в БД (додали daily_reminder)
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, daily_reminder = ? WHERE id = ?");
    $stmt->execute([$full_name, $phone, $reminder, $user_id]);

    // 2. Обробка фото
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = '../assets/uploads/avatars/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $file_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $file_name = 'avatar_' . $user_id . '_' . time() . '.' . $file_ext;
        $target_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_path)) {
            $db_path = 'assets/uploads/avatars/' . $file_name;
            $stmt_photo = $pdo->prepare("UPDATE users SET photo = ? WHERE id = ?");
            $stmt_photo->execute([$db_path, $user_id]);
        }
    }

    header("Location: ../settings.php?success=1");
    exit();
}
?>