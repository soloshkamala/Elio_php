<?php
session_start();
require_once 'includes/db_connect.php';

// Якщо користувач не увійшов
if (!isset($_SESSION['user_id'])) {
    header("Location: welcome.php");
    exit();
}

// Використовуємо ключ 'role', який ми бачимо у вашій діагностиці
$role = $_SESSION['role'] ?? 'user';

// Перенаправлення
if ($role === 'admin') {
    header("Location: admin/admin_dashboard.php");
    exit();
} elseif ($role === 'psychologist') {
    header("Location: psychologist_dashboard.php");
    exit();
} else {
    header("Location: user_dashboard.php");
    exit();
}
?>