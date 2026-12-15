<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
if (empty($_SESSION['dn_admin'])) { header('Location: login.php'); exit; }
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../config/database.php';
try { $items = db()->query('SELECT id,name,contact,topic,message,created_at FROM inquiries ORDER BY id DESC LIMIT 200')->fetchAll(); }
catch (Throwable $e) { http_response_code(503); exit('پایگاه داده در دسترس نیست.'); }
?><!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>درخواست‌ها</title><link rel="stylesheet" href="../assets/css/site.css"><body><main class="section"><div class="container"><h1>درخواست‌های مشتریان</h1><form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-ghost" type="submit">خروج از پنل</button></form><?php foreach ($items as $item): ?><article class="feature-card" style="margin:15px 0"><strong><?= e($item['name']) ?></strong> · <?= e($item['contact']) ?><p><?= e($item['topic']) ?> · <?= e($item['created_at']) ?></p><p><?= nl2br(e($item['message'])) ?></p></article><?php endforeach; ?><?php if (!$items): ?><p>هنوز درخواستی ثبت نشده است.</p><?php endif; ?></div></main></body></html>
