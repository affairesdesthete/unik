<?php
require 'config.php'; require 'includes/functions.php';
$contacts = $pdo->query('SELECT name, email FROM contacts ORDER BY id')->fetchAll();
$pageTitle = 'Контакты'; require 'includes/header.php'; ?>
<h1>Контакты</h1><div class="grid">
<?php foreach ($contacts as $c): ?>
<section><h2><?= e($c['name']) ?></h2><p><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a></p></section>
<?php endforeach; ?>
</div>
<?php require 'includes/footer.php';
