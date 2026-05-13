<?php
session_start();

// Виправляємо шлях: піднімаємось на рівень вище, щоб знайти папку includes
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Перевіряємо, чи користувач авторизований
    if (!isset($_SESSION['user_id'])) {
        die("Помилка: Користувач не авторизований.");
    }

    $user_id = $_SESSION['user_id'];
    $psych_id = $_POST['psych_id'];
    $date = $_POST['session_date'];
    $time = $_POST['session_time'];

    // Об'єднуємо дату та час у формат DATETIME (YYYY-MM-DD HH:MM:SS)
    $session_datetime = $date . ' ' . $time . ':00';

    try {
        // Вставляємо запис у базу даних
        $stmt = $pdo->prepare("INSERT INTO sessions (user_id, psychologist_id, session_time, status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$user_id, $psych_id, $session_datetime]);

        // Після успішного запису перенаправляємо користувача
        header("Location: ../calendar.php?status=success");
        exit();
    } catch (PDOException $e) {
        die("Помилка запису: " . $e->getMessage());
    }
} else {
    // Якщо хтось спробує відкрити файл напряму через браузер
    header("Location: ../psychologists.php");
    exit();
}
?>