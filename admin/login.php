<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
require __DIR__ . '/../includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $expectedUser = getenv('DN_ADMIN_USER') ?: '';
  $expectedHash = getenv('DN_ADMIN_PASSWORD_HASH') ?: '';
  if (csrf_valid() && $expectedUser !== '' && $expectedHash !== '' && hash_equals($expectedUser, (string)($_POST['username'] ?? '')) && password_verify((string)($_POST['password'] ?? ''), $expectedHash)) {
    session_regenerate_id(true); $_SESSION['dn_admin'] = true; header('Location: inquiries.php'); exit;
  }
  $error = 'اطلاعات ورود صحیح نیست یا تنظیمات مدیر انجام نشده است.';
}
?><!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>ورود مدیر</title><link rel="stylesheet" href="../assets/css/site.css"><body><main class="section"><div class="container form-wrap"><form class="request-form" method="post"><h1>ورود مدیر</h1><?php if ($error): ?><p class="warning"><?= e($error) ?></p><?php endif; ?><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>نام کاربری<input name="username" required autocomplete="username"></label><label>رمز عبور<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-primary">ورود</button></form></div></main></body></html>
