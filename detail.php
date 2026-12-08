<?php
require 'includes/auth.php'; require 'includes/functions.php';
$raw = $_GET['id'] ?? null;
$id = is_string($raw) ? filter_var($raw, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) : false;
$event = null;
if ($id !== false) {
    $stmt = $pdo->prepare('SELECT id, title, content, created_at, event_date FROM events WHERE id = ?');
    $stmt->execute([$id]);
    $event = $stmt->fetch() ?: null;
}
if ($id === false) http_response_code(400); elseif (!$event) http_response_code(404);
$pageTitle = $event['title'] ?? 'Ошибка'; require 'includes/header.php'; ?>
<p><a href="catalog.php">Вернуться в каталог</a></p>
<?php if ($event): card($event); ?>
<form method="post" action="saved.php"><?= csrfField() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= (int)$event['id'] ?>"><button>Добавить в избранное</button></form>
<?php else: ?><h1><?= $id === false ? 'Неверный id' : 'Запись не найдена' ?></h1><?php endif;
require 'includes/footer.php';
