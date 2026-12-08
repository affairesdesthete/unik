<?php
require 'includes/data.php'; require 'includes/functions.php';
$latest = $events;
usort($latest, fn($a, $b) => [$b['created_at'], $b['id']] <=> [$a['created_at'], $a['id']]);
$s = stats($events);
require 'includes/header.php'; ?>
<section class="hero"><h1>После пар</h1><p>Конференции, на которых выступают студенты.</p><a class="button" href="catalog.php">Все мероприятия</a></section>
<p>Записей: <?= $s['count'] ?>. Средняя длина заголовка: <?= $s['average'] ?> символа.</p>
<h2>Последние добавленные</h2><div class="grid"><?php foreach (array_slice($latest, 0, 3) as $ev) card($ev); ?></div>
<?php require 'includes/footer.php';
