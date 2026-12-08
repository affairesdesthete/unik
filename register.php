<?php
require 'includes/auth.php'; require 'includes/functions.php';
$name = ''; $email = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $name = trim(post('name')); $email = trim(post('email')); $password = post('password');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 80) $error = 'Имя: от 2 до 80 символов.';
    elseif (strlen($email) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Неверный email.';
    elseif (strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")) $error = 'Пароль: 12–72 байта.';
    elseif ($password !== post('confirmation')) $error = 'Пароли не совпадают.';
    else try {
        $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')")
            ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        go('login.php');
    } catch (PDOException $ex) {
        if (($ex->errorInfo[1] ?? 0) !== 1062) throw $ex;
        $error = 'Этот email уже зарегистрирован.';
    }
}
$pageTitle = 'Регистрация'; require 'includes/header.php'; ?>
<h1>Регистрация</h1><p role="alert"><?= e($error) ?></p>
<form class="form" method="post" action="register.php"><?= csrfField() ?>
<label>Имя<input name="name" required autocomplete="name" value="<?= e($name) ?>"></label>
<label>Email<input type="email" name="email" required autocomplete="email" value="<?= e($email) ?>"></label>
<label>Пароль (12–72 байта)<input type="password" name="password" required autocomplete="new-password"></label>
<label>Повтор пароля<input type="password" name="confirmation" required autocomplete="new-password"></label>
<button>Зарегистрироваться</button></form>
<?php require 'includes/footer.php';
