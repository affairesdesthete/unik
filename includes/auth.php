<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax', 'use_strict_mode'=>true]);
}
require_once __DIR__ . '/../config.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

// Роль каждый раз читается из БД, поэтому отзыв прав действует сразу.
function currentUser(PDO $pdo): ?array {
    if (!isset($_SESSION['user_id'])) return null;
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}
function checkCsrf(): void {
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) { http_response_code(403); exit('Неверный CSRF-токен.'); }
}
function csrfField(): string { return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">'; }
function go(string $url): void { header("Location: $url", true, 303); exit; }
function post(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
