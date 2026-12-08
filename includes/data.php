<?php
require_once __DIR__ . '/../config.php';
$events = $pdo->query('SELECT id, title, content, created_at, event_date FROM events ORDER BY id')->fetchAll();
