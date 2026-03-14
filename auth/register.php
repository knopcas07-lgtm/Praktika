<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);
?>

<?php require_once '../includes/header.php'; ?>

<?php if (!empty($errors)): ?>
    <div class="error-box">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form action="../handlers/register_handler.php" method="POST" class="form">

    <h2>Регистрация</h2>

    <label>Имя</label>
    <input
        type="text"
        name="name"
        value="<?= htmlspecialchars($old['name'] ?? '') ?>"
        pattern="[A-Za-zА-Яа-яЁё\s\-]+"
        required
    >

    <label>Фамилия</label>
    <input
        type="text"
        name="last_name"
        value="<?= htmlspecialchars($old['last_name'] ?? '') ?>"
        pattern="[A-Za-zА-Яа-яЁё\s\-]+"
        required
    >

    <label>Имя пользователя</label>
    <input
        type="text"
        id="username"
        name="username"
        value="<?= htmlspecialchars($old['username'] ?? '') ?>"
        required
    >

    <div id="username-status"></div>

    <label>Телефон</label>
    <input
        type="text"
        id="phone"
        name="phone"
        value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
        inputmode="numeric"
    >

    <label>Email</label>
    <input
        type="email"
        name="email"
        value="<?= htmlspecialchars($old['email'] ?? '') ?>"
        required
    >

    <label>Пароль</label>
    <input
        type="password"
        id="password"
        name="password"
        required
    >

    <div id="password-strength"></div>

    <label>Подтверждение пароля</label>
    <input
        type="password"
        name="password_confirm"
        required
    >

    <button type="submit" class="btn">
        Зарегистрироваться
    </button>

</form>

<script>

const usernameInput = document.getElementById("username");
const usernameStatus = document.getElementById("username-status");

usernameInput.addEventListener("blur", function () {

    fetch("../auth/check_username.php?username=" + usernameInput.value)
        .then(res => res.text())
        .then(data => {

            if (data === "taken") {

                usernameStatus.textContent = "Username уже занят";
                usernameStatus.style.color = "red";

            } else {

                usernameStatus.textContent = "Username доступен";
                usernameStatus.style.color = "green";

            }

        });

});

const phoneInput = document.getElementById("phone");

phoneInput.addEventListener("input", function () {

    let numbers = this.value.replace(/\D/g, '');

    if (numbers.length > 11) {
        numbers = numbers.substring(0, 11);
    }

    let formatted = "";

    if (numbers.length > 0) formatted += "+" + numbers.substring(0, 1);
    if (numbers.length > 1) formatted += " (" + numbers.substring(1, 4);
    if (numbers.length >= 4) formatted += ")";
    if (numbers.length > 4) formatted += " " + numbers.substring(4, 7);
    if (numbers.length > 7) formatted += "-" + numbers.substring(7, 9);
    if (numbers.length > 9) formatted += "-" + numbers.substring(9, 11);

    this.value = formatted;

});

const passwordInput = document.getElementById("password");
const strength = document.getElementById("password-strength");

passwordInput.addEventListener("input", function () {

    let value = passwordInput.value;
    let score = 0;

    if (value.length >= 6) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    if (score <= 1) {

        strength.textContent = "Слабый пароль";
        strength.style.color = "red";

    } else if (score === 2) {

        strength.textContent = "Средний пароль";
        strength.style.color = "orange";

    } else {

        strength.textContent = "Сильный пароль";
        strength.style.color = "green";

    }

});

</script>

<?php require_once '../includes/footer.php'; ?>
