<?php
require 'config.php'; require 'includes/functions.php';

function bad(): void { http_response_code(400); exit('Неверные параметры запроса.'); }
function param(string $name, string $default): string {
    $value = $_GET[$name] ?? $default;
    if (!is_string($value)) bad();
    return trim($value);
}

$q = param('q', '');
$date = param('event_date', '');
$sort = param('sort', 'new');
$pageRaw = param('page', '1');

// Белый список: в SQL попадают только эти строки.
$orders = ['new'=>'created_at DESC, id DESC', 'old'=>'created_at ASC, id ASC', 'title'=>'title ASC, id ASC'];
if (mb_strlen($q) > 100 || !isset($orders[$sort])) bad();
if ($date !== '' && (!preg_match('/^(\d{4})-(\d{2})-(\d{2})\z/', $date, $m)
    || !checkdate((int)$m[2], (int)$m[3], (int)$m[1]))) bad();
$page = filter_var($pageRaw, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if ($page === false) bad();

$where = []; $params = [];
if ($q !== '') {
    $where[] = "title LIKE ? ESCAPE '!'";
    $params[] = '%' . strtr($q, ['!'=>'!!', '%'=>'!%', '_'=>'!_']) . '%';
}
if ($date !== '') { $where[] = 'event_date = ?'; $params[] = $date; }
$sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare('SELECT COUNT(*) FROM events' . $sqlWhere);
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$perPage = 6;
$pages = max(1, (int)ceil($total / $perPage));

function pageUrl(int $number): string {
    global $q, $date, $sort;
    return 'catalog.php?' . http_build_query(['q'=>$q, 'event_date'=>$date, 'sort'=>$sort, 'page'=>$number]);
}
if ($page > $pages) { header('Location: ' . pageUrl($pages), true, 302); exit; }

$stmt = $pdo->prepare("SELECT id, title, content, created_at, event_date FROM events$sqlWhere ORDER BY {$orders[$sort]} LIMIT ? OFFSET ?");
$position = 1;
foreach ($params as $value) $stmt->bindValue($position++, $value);
$stmt->bindValue($position++, $perPage, PDO::PARAM_INT);
$stmt->bindValue($position, ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$events = $stmt->fetchAll();

$pageTitle = 'Мероприятия'; require 'includes/header.php'; ?>
<h1>Мероприятия</h1><p class="meta">Контрольная дата: <?= CONTROL_DATE ?></p>
<form class="filters" method="get" action="catalog.php">
<label>Поиск по названию<input type="search" name="q" maxlength="100" value="<?= e($q) ?>"></label>
<label>Дата проведения<input type="date" name="event_date" value="<?= e($date) ?>"></label>
<label>Порядок<select name="sort">
<?php foreach (['new'=>'Сначала новые', 'old'=>'Сначала старые', 'title'=>'По названию'] as $key => $label): ?>
<option value="<?= $key ?>"<?= $key === $sort ? ' selected' : '' ?>><?= $label ?></option>
<?php endforeach; ?>
</select></label>
<button>Найти</button><a href="catalog.php">Сбросить</a>
</form>
<p role="status">Показано карточек: <span id="card-count">0</span> из <?= $total ?></p>
<p><button type="button" id="toggle-summary">Свернуть описания</button></p>
<?php if (!$events): ?><p>Ничего не найдено.</p><?php endif; ?>
<div class="grid"><?php foreach ($events as $ev) card($ev); ?></div>
<?php if ($total): ?>
<nav aria-label="Пагинация">
<?php for ($i = 1; $i <= $pages; $i++): ?>
<?php if ($i === $page): ?><span aria-current="page"><?= $i ?></span>
<?php else: ?><a href="<?= e(pageUrl($i)) ?>"><?= $i ?></a><?php endif; ?>
<?php endfor; ?>
</nav>
<?php endif; ?>
<script src="catalog.js"></script>
<?php require 'includes/footer.php';
