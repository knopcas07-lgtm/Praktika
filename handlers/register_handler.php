<?php
session_start();
require_once '../config/db.php';

$errors = [];

$name = trim($_POST['name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

$_SESSION['old'] = $_POST;


/* ===== ВАЛИДАЦИЯ ===== */

if (
    empty($name) ||
    empty($last_name) ||
    empty($username) ||
    empty($email) ||
    empty($password) ||
    empty($password_confirm)
) {
    $errors[] = "Все обязательные поля должны быть заполнены.";
}


/* Проверка имени */

if (!preg_match("/^[A-Za-zА-Яа-яЁё\s\-]+$/u", $name)) {
    $errors[] = "Имя может содержать только буквы.";
}


/* Проверка фамилии */

if (!preg_match("/^[A-Za-zА-Яа-яЁё\s\-]+$/u", $last_name)) {
    $errors[] = "Фамилия может содержать только буквы.";
}


/* Проверка username */

if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $username)) {
    $errors[] = "Username должен содержать 3-20 символов.";
}


/* Проверка email */

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Некорректный формат email.";
}


/* Проверка телефона */

$phone = preg_replace('/[^0-9+]/', '', $phone);

if (!empty($phone) && !preg_match("/^\+?[0-9]{11}$/", $phone)) {
    $errors[] = "Телефон должен содержать 11 цифр.";
}


/* Проверка пароля */

if (strlen($password) < 6) {
    $errors[] = "Пароль должен быть не менее 6 символов.";
}

if ($password !== $password_confirm) {
    $errors[] = "Пароли не совпадают.";
}


/* Проверка username */

$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetch()) {
    $errors[] = "Имя пользователя уже занято.";
}


/* Проверка email */

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    $errors[] = "Пользователь с таким email уже существует.";
}


/* Если есть ошибки */

if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    header("Location: ../auth/register.php");
    exit;

}


/* ===== СОЗДАНИЕ ПОЛЬЗОВАТЕЛЯ ===== */

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO users (name, last_name, username, phone, email, password)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $name,
    $last_name,
    $username,
    $phone,
    $email,
    $hashedPassword
]);


/* ===== АВТОВХОД ===== */

$_SESSION['user_id'] = $pdo->lastInsertId();
$_SESSION['user_name'] = $username;
$_SESSION['role'] = 'user';

unset($_SESSION['old']);

header("Location: ../index.php");
exit;