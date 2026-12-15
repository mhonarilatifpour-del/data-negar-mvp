<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/session.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
  http_response_code(400);
  exit('درخواست معتبر نیست. به صفحه قبل بازگردید.');
}
if (!empty($_POST['website'])) {
  header('Location: index.php?page=contact&sent=1');
  exit;
}

$name = trim((string)($_POST['name'] ?? ''));
$contact = trim((string)($_POST['contact'] ?? ''));
$topic = trim((string)($_POST['topic'] ?? 'سایر'));
$message = trim((string)($_POST['message'] ?? ''));
$allowedTopics = ['ارزیابی فایل‌ها و گزارش‌گیری', 'اتوماسیون و بهبود فرایند', 'محصولات و آموزش', 'سایر'];
if (!in_array($topic, $allowedTopics, true)) $topic = 'سایر';

if ($name === '' || mb_strlen($name) > 120 || $contact === '' || mb_strlen($contact) > 190 || mb_strlen($message) < 20 || mb_strlen($message) > 5000) {
  http_response_code(422);
  exit('لطفاً اطلاعات را بررسی و دوباره ارسال کنید.');
}

try {
  $stmt = db()->prepare('INSERT INTO inquiries (name, contact, topic, message, created_at) VALUES (?, ?, ?, ?, NOW())');
  $stmt->execute([$name, $contact, $topic, $message]);
} catch (Throwable $e) {
  error_log($e->getMessage());
  http_response_code(503);
  exit('ثبت درخواست موقتاً ممکن نیست. لطفاً بعداً تلاش کنید.');
}

$_SESSION['csrf'] = bin2hex(random_bytes(32));
?><!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>درخواست ثبت شد</title><link rel="stylesheet" href="assets/css/site.css"><body><main class="section"><div class="container narrow"><h1>درخواست شما ثبت شد.</h1><p>از اینکه مسئله‌تان را با داده‌نگر در میان گذاشتید سپاسگزاریم.</p><a class="btn btn-primary" href="index.php">بازگشت به سایت</a></div></main></body></html>
