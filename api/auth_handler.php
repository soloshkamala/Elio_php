<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once '../includes/db_connect.php';
require_once '../includes/mail_sender.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $action === 'resend') {

    // --- 1. РЕЄСТРАЦІЯ ---
    if ($action === 'register') {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = isset($_POST['is_psychologist']) ? 'psychologist' : 'user';

        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            die("Цей email вже зареєстровано. <a href='../register.php'>Назад</a>");
        }

        $verification_code = substr(str_shuffle("0123456789"), 0, 6);
        $diploma_path = null;

        if ($role === 'psychologist' && isset($_FILES['diploma'])) {
            $upload_dir = "../assets/uploads/diplomas/";
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            $file_ext = pathinfo($_FILES["diploma"]["name"], PATHINFO_EXTENSION);
            $filename = "diploma_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $file_ext;

            if (move_uploaded_file($_FILES["diploma"]["tmp_name"], $upload_dir . $filename)) {
                $diploma_path = $filename;
            }
        }

        $_SESSION['registration_data'] = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'diploma_path' => $diploma_path, // Змінено на diploma_path
            'code' => $verification_code,
            'attempts' => 0
        ];

        $_SESSION['temp_email'] = $email;
        $_SESSION['debug_code'] = $verification_code;

        try { sendVerificationEmail($email, $verification_code); } catch (Exception $e) {}

        header("Location: ../verify.php");
        exit();
    }

    // --- 2. ВЕРИФІКАЦІЯ ТА ЗАПИС В БАЗУ ---
    elseif ($action === 'verify_code') {
        if (!isset($_SESSION['registration_data'])) {
            header("Location: ../register.php");
            exit();
        }

        $reg_data = &$_SESSION['registration_data'];
        $user_code = trim($_POST['code']);

        if ($reg_data['code'] === $user_code) {
            try {
                // is_verified = 1 для юзерів, 0 для психологів (очікують схвалення)
                $is_verified = ($reg_data['role'] === 'user') ? 1 : 0;

                $sql = "INSERT INTO users (full_name, email, password, role, diploma_path, is_verified)
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $reg_data['username'],
                    $reg_data['email'],
                    $reg_data['password'],
                    $reg_data['role'],
                    $reg_data['diploma_path'], // Змінено
                    $is_verified
                ]);

                unset($_SESSION['registration_data']);
                header("Location: ../login.php?msg=verified");
                exit();
            } catch (PDOException $e) {
                die("Помилка БД: " . $e->getMessage());
            }
        }
        header("Location: ../verify.php?error=wrong_code");
        exit();
    }

    // --- 3. ВХІД (LOGIN) ---
    elseif ($action === 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Перевірка верифікації для психолога
            if ($user['role'] === 'psychologist' && $user['is_verified'] == 0) {
                die("Ваш профіль очікує перевірки адміністратором.");
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role']; // Ключ, який ми перевіряємо в index.php

            header("Location: ../index.php");
            exit();
        }
        header("Location: ../login.php?error=invalid");
        exit();
    }
}
?>