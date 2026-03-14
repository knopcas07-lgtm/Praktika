<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WordFlow</title>

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="container header-container">

        <div class="logo">
            <a href="/index.php">WordFlow</a>
        </div>

        <nav class="nav" id="nav-menu">
            <ul>

                <li><a href="/index.php">Главная</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>

                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="/admin/index.php">Админ-панель</a></li>
                    <?php endif; ?>

                    <li><a href="/auth/logout.php" class="btn-outline">Выйти</a></li>

                <?php else: ?>

                    <li><a href="/auth/login.php">Войти</a></li>
                    <li><a href="/auth/register.php" class="btn">Регистрация</a></li>

                <?php endif; ?>

            </ul>
        </nav>

        <div class="burger" id="burger">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>
</header>

<main class="container main-content">