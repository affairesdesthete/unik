<?php
require 'includes/data.php';
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success'=>true,'count'=>count($events),'events'=>$events], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
