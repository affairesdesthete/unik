<?php
require 'includes/auth.php'; require 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([trim(post('email'))]);
    $user = $stmt->fetch();
    if ($user && password_verify(post('password'), $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        go('profile.php');
    }
    $error = 'Неверный email или пароль.';
}
$pageTitle = 'Вход'; require 'includes/header.php'; ?>
<h1>Вход</h1><p role="alert"><?= e($error) ?></p>
<form class="form" method="post" action="login.php"><?= csrfField() ?>
<label>Email<input type="email" name="email" required autocomplete="username"></label>
<label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
<button>Войти</button></form><p><a href="register.php">Создать учётную запись</a></p>
<?php require 'includes/footer.php';
