<?php
// Настройки XAMPP по умолчанию. Измените, если у вас другой пользователь или пароль.
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=variant_12;charset=utf8mb4', 'root', 'root', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit($e->getMessage());
}
