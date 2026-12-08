<?php
require 'includes/auth.php'; require 'includes/functions.php';
$_SESSION['saved'] ??= [];
$find = $pdo->prepare('SELECT id, title, content, created_at, event_date FROM events WHERE id = ?');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $id = filter_var(post('id'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    $action = post('action');
    if ($id === false || !in_array($action, ['add','remove'], true)) { http_response_code(400); exit('Неверный запрос.'); }
    if ($action === 'add') {
        $find->execute([$id]);
        if (!$find->fetch()) { http_response_code(404); exit('Запись не найдена.'); }
        $_SESSION['saved'][$id] = true; // ключ массива не может повториться
    } else unset($_SESSION['saved'][$id]);
    go('saved.php');
}
$events = [];
foreach (array_keys($_SESSION['saved']) as $id) {
    $find->execute([$id]);
    if ($row = $find->fetch()) $events[] = $row; else unset($_SESSION['saved'][$id]);
}
$pageTitle = 'Избранное'; require 'includes/header.php'; ?>
<h1>Избранное</h1>
<?php if (!$events): ?><p>Пока здесь нет сохранённых записей.</p><a class="button" href="catalog.php">Выбрать мероприятия</a><?php endif; ?>
<?php foreach ($events as $ev): card($ev); ?>
<form method="post" action="saved.php"><?= csrfField() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= (int)$ev['id'] ?>"><button>Убрать из избранного</button></form>
<?php endforeach; require 'includes/footer.php';
