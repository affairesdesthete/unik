<?php
require 'includes/auth.php';
header('Cache-Control: no-store');
$user = currentUser($pdo);
if (!$user) go('login.php');
if ($user['role'] !== 'admin') { http_response_code(403); exit('Доступ только для администратора.'); }
require 'config.php'; require 'includes/functions.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function validId($raw) {
    return is_string($raw) ? filter_var($raw, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) : false;
}
function fail(int $code, string $message): void { http_response_code($code); exit($message); }
function findEvent(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT id, title, content, event_date FROM events WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
function done(string $what): void { header("Location: admin.php?done=$what", true, 303); exit; }

$values = ['title'=>'','content'=>'','event_date'=>''];
$errors = []; $editId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) fail(403, 'Неверный CSRF-токен.');
    $action = $_POST['action'] ?? null;
    if (!in_array($action, ['create','update','delete'], true)) fail(400, 'Неизвестное действие.');
    $id = null;
    if ($action !== 'create') {
        $id = validId($_POST['id'] ?? null);
        if ($id === false) fail(400, 'Неверный id.');
        if (!findEvent($pdo, $id)) fail(404, 'Запись не найдена (возможно, уже удалена).');
    }
    if ($action === 'delete') {
        if (($_POST['confirm'] ?? null) !== 'yes') fail(400, 'Подтвердите удаление.');
        $stmt = $pdo->prepare('DELETE FROM events WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->rowCount()) fail(404, 'Запись уже удалена.');
        done('deleted');
    }
    $editId = $id;
    foreach ($values as $key => $_) $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    $len = mb_strlen($values['title']);
    if ($len < 3 || $len > 120) $errors[] = 'Название: от 3 до 120 символов.';
    $len = mb_strlen($values['content']);
    if ($len < 20 || $len > 3000) $errors[] = 'Описание: от 20 до 3000 символов.';
    $d = $values['event_date'];
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})\z/', $d, $m) || !checkdate((int)$m[2], (int)$m[3], (int)$m[1])
        || $d < '2026-01-01' || $d > '2027-12-31') $errors[] = 'Дата: существующая, с 2026-01-01 по 2027-12-31.';
    if (!$errors) {
        $params = [$values['title'], $values['content'], $values['event_date']];
        if ($action === 'create') {
            $pdo->prepare('INSERT INTO events (title, content, event_date) VALUES (?, ?, ?)')->execute($params);
            done('created');
        }
        $params[] = $id;
        $pdo->prepare('UPDATE events SET title = ?, content = ?, event_date = ? WHERE id = ?')->execute($params);
        done('updated');
    }
} elseif (isset($_GET['edit'])) {
    $editId = validId($_GET['edit']);
    if ($editId === false) fail(400, 'Неверный id.');
    $values = findEvent($pdo, $editId) ?? fail(404, 'Запись не найдена.');
}

$messages = ['created'=>'Запись добавлена.','updated'=>'Изменения сохранены.','deleted'=>'Запись удалена.'];
$done = is_string($_GET['done'] ?? null) ? ($messages[$_GET['done']] ?? '') : '';
$events = $pdo->query('SELECT id, title FROM events ORDER BY id')->fetchAll();
$pageTitle = 'Управление'; require 'includes/header.php'; ?>
<h1><?= $editId ? 'Редактирование записи' : 'Управление записями' ?></h1>
<?php if ($done): ?><p role="status"><?= e($done) ?></p><?php endif; ?>
<?php if ($errors): ?><ul role="alert"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form class="form" method="post" action="admin.php">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<input type="hidden" name="action" value="<?= $editId ? 'update' : 'create' ?>">
<?php if ($editId): ?><input type="hidden" name="id" value="<?= (int)$editId ?>"><?php endif; ?>
<label>Название<input name="title" required minlength="3" maxlength="120" value="<?= e($values['title']) ?>"></label>
<label>Описание<textarea name="content" required minlength="20" maxlength="3000"><?= e($values['content']) ?></textarea></label>
<label>Дата проведения<input type="date" name="event_date" required min="2026-01-01" max="2027-12-31" value="<?= e($values['event_date']) ?>"></label>
<button><?= $editId ? 'Сохранить изменения' : 'Добавить запись' ?></button>
<?php if ($editId): ?><a href="admin.php">Отменить</a><?php endif; ?>
</form>
<h2>Записи</h2><div class="table-wrap"><table>
<thead><tr><th scope="col">ID</th><th scope="col">Название</th><th scope="col">Действия</th></tr></thead><tbody>
<?php foreach ($events as $ev): ?>
<tr><td><?= (int)$ev['id'] ?></td><td><?= e($ev['title']) ?></td><td>
<a href="admin.php?edit=<?= (int)$ev['id'] ?>">Редактировать</a>
<form method="post" action="admin.php">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$ev['id'] ?>">
<label><input type="checkbox" name="confirm" value="yes" required style="display:inline;width:auto"> Удалить «<?= e($ev['title']) ?>» без восстановления</label>
<button>Удалить</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php require 'includes/footer.php';
