<?php
session_start();
require_once '../config/db.php';

$errors = [];

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

$_SESSION['old'] = ['login' => $login];

if (empty($login) || empty($password)) {
    $errors[] = "Введите данные для входа.";
}

// Ищем по username, email или телефону
$stmt = $pdo->prepare("
    SELECT * FROM users 
    WHERE username = ? 
       OR email = ? 
       OR phone = ?
");
$stmt->execute([$login, $login, $login]);

$user = $stmt->fetch();

if (!$user) {
    $errors[] = "Пользователь не найден.";
} else {
    if (!password_verify($password, $user['password'])) {
        $errors[] = "Неверный пароль.";
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: ../auth/login.php");
    exit;
}

// УСПЕШНЫЙ ВХОД
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['user_name'] = $user['username'];

unset($_SESSION['old']);

header("Location: ../index.php");
exit;