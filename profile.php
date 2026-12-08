<?php
require 'includes/auth.php'; require 'includes/functions.php';
header('Cache-Control: no-store');
$user = currentUser($pdo);
if (!$user) go('login.php');
$pageTitle = 'Профиль'; require 'includes/header.php'; ?>
<h1>Личный профиль</h1>
<dl><dt>Имя</dt><dd><?= e($user['name']) ?></dd><dt>Email</dt><dd><?= e($user['email']) ?></dd><dt>Роль</dt><dd><?= e($user['role']) ?></dd></dl>
<form method="post" action="logout.php"><?= csrfField() ?><button>Выйти</button></form>
<?php require 'includes/footer.php';
