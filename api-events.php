<?php
ini_set('display_errors', '0');
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require 'config.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function reply(int $code, array $data): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') {
        $events = $pdo->query('SELECT id, title, content, created_at, event_date FROM events ORDER BY id DESC')->fetchAll();
        reply(200, ['success'=>true, 'events'=>$events, 'csrf'=>$_SESSION['csrf']]);
    }
    if ($method !== 'POST' && $method !== 'DELETE') {
        header('Allow: GET, POST, DELETE');
        reply(405, ['success'=>false, 'error'=>'Метод не поддерживается.']);
    }
    require_once 'includes/auth.php';
    $user = currentUser($pdo);
    if (!$user) reply(401, ['success'=>false, 'error'=>'Войдите в систему.']);
    if ($user['role'] !== 'admin') reply(403, ['success'=>false, 'error'=>'Нужны права администратора.']);
    if (!hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
        reply(403, ['success'=>false, 'error'=>'Неверный CSRF-токен. Обновите страницу.']);
    }
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) reply(400, ['success'=>false, 'error'=>'Ожидается JSON.']);

    if ($method === 'DELETE') {
        $id = $input['id'] ?? null;
        if (!is_int($id) || $id < 1) reply(400, ['success'=>false, 'error'=>'Неверный id.']);
        $stmt = $pdo->prepare('DELETE FROM events WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->rowCount()) reply(404, ['success'=>false, 'error'=>'Запись не найдена.']);
        reply(200, ['success'=>true]);
    }

    $v = [];
    foreach (['title','content','event_date'] as $key) $v[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    $errors = [];
    $len = mb_strlen($v['title']);
    if ($len < 3 || $len > 120) $errors[] = 'Название: от 3 до 120 символов.';
    $len = mb_strlen($v['content']);
    if ($len < 20 || $len > 3000) $errors[] = 'Описание: от 20 до 3000 символов.';
    $d = $v['event_date'];
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})\z/', $d, $m) || !checkdate((int)$m[2], (int)$m[3], (int)$m[1])
        || $d < '2026-01-01' || $d > '2027-12-31') $errors[] = 'Дата: с 2026-01-01 по 2027-12-31.';
    if ($errors) reply(422, ['success'=>false, 'error'=>implode(' ', $errors)]);
    $pdo->prepare('INSERT INTO events (title, content, event_date) VALUES (?, ?, ?)')->execute(array_values($v));
    reply(201, ['success'=>true, 'id'=>(int)$pdo->lastInsertId()]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    reply(500, ['success'=>false, 'error'=>'Ошибка сервера.']);
}
