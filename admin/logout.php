<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
require __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
  http_response_code(400);
  exit('درخواست خروج معتبر نیست.');
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
  $p = session_get_cookie_params();
  setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();
header('Location: login.php');
exit;
