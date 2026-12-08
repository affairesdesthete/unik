<?php
require 'includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit; }
checkCsrf();
$_SESSION = [];
session_destroy();
go('login.php');
