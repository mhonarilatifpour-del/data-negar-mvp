<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/session.php';

$pages = [
  'home' => ['title' => 'داده‌نگر | از داده تا تصمیم', 'file' => __DIR__ . '/pages/home.php'],
  'service' => ['title' => 'ارزیابی فایل‌ها و گزارش‌گیری | داده‌نگر', 'file' => __DIR__ . '/pages/service.php'],
  'product' => ['title' => 'بسته کنترل کیفیت فایل‌ها | داده‌نگر', 'file' => __DIR__ . '/pages/product.php'],
  'learn' => ['title' => 'آموزش‌های کاربردی | داده‌نگر', 'file' => __DIR__ . '/pages/learn.php'],
  'contact' => ['title' => 'درخواست همکاری | داده‌نگر', 'file' => __DIR__ . '/pages/contact.php'],
  'tool' => ['title' => 'بررسی سریع فایل CSV | داده‌نگر', 'file' => __DIR__ . '/pages/tool.php'],
];

$key = (string)($_GET['page'] ?? 'home');
if (!isset($pages[$key])) {
  http_response_code(404);
  $pageTitle = 'صفحه پیدا نشد | داده‌نگر';
  require __DIR__ . '/includes/header.php';
  require __DIR__ . '/pages/404.php';
  require __DIR__ . '/includes/footer.php';
  exit;
}

$pageTitle = $pages[$key]['title'];
require __DIR__ . '/includes/header.php';
require $pages[$key]['file'];
require __DIR__ . '/includes/footer.php';
