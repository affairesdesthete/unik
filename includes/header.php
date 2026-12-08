<?php
$siteName = 'Студенческие конференции';
$pageTitle = $pageTitle ?? 'Главная';
$current = basename($_SERVER['SCRIPT_NAME']);
$menu = ['index.php'=>'Главная','catalog.php'=>'Мероприятия','contacts.php'=>'Контакты','saved.php'=>'Избранное','login.php'=>'Вход','profile.php'=>'Профиль','admin.php'=>'Управление'];
?><!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars("$pageTitle — $siteName") ?></title><link rel="stylesheet" href="styles.css"></head>
<body><a class="skip" href="#main">К содержимому</a>
<header><a class="brand" href="index.php"><?= htmlspecialchars($siteName) ?></a>
<nav aria-label="Основная навигация">
<?php foreach ($menu as $url => $text): ?>
<a href="<?= $url ?>"<?= $url === $current ? ' aria-current="page"' : '' ?>><?= $text ?></a>
<?php endforeach; ?>
</nav></header><main class="guide" id="main">
