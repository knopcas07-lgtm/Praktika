<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);
?>

<?php require_once '../includes/header.php'; ?>

<div class="auth-page">
    <form action="../handlers/login_handler.php" method="POST" class="form">

        <h2 style="text-align:center;margin-bottom:10px;">Вход</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <label>Username / Email / Телефон</label>
        <input type="text" name="login"
               value="<?= htmlspecialchars($old['login'] ?? '') ?>" required>

        <label>Пароль</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Войти</button>

    </form>
</div>

<?php require_once '../includes/footer.php'; ?>