<?php
declare(strict_types=1);

/**
 * Build a public, static-only preview from the PHP site.
 * This exports public pages and assets only; it never copies config, database,
 * includes, admin, contact-submit.php, tests, or paid product source files.
 */
$root = dirname(__DIR__);
$dist = $root . '/dist';

function removeTree(string $path): void {
    if (!is_dir($path)) return;
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($path);
}

removeTree($dist);
mkdir($dist, 0775, true);

$routes = [
    'home' => 'index.html',
    'service' => 'service.html',
    'tool' => 'tool.html',
    'product' => 'product.html',
    'learn' => 'learn.html',
    'contact' => 'contact.html',
];

foreach ($routes as $key => $filename) {
    $_GET = ['page' => $key];
    $_POST = [];
    ob_start();
    require $root . '/index.php';
    $html = (string) ob_get_clean();

    // The preview is static: never expose a non-working form or a CSRF token.
    if ($key === 'contact') {
        $replacement = '<div class="notice"><strong>نسخه نمایشی:</strong> ثبت درخواست در این پیش‌نمایش غیرفعال است؛ برای ثبت واقعی درخواست، نسخه PHP سایت باید روی هاست اجرا شود.</div>';
        $html = preg_replace('~<form class="request-form".*?</form>~s', $replacement, $html) ?? $html;
    }

    $html = str_replace('index.php?page=', '', $html);
    $html = str_replace('index.php', 'index.html', $html);
    foreach (['service', 'tool', 'product', 'learn', 'contact'] as $route) {
        $html = preg_replace('~href="' . preg_quote($route, '~') . '"~', 'href="' . $route . '.html"', $html) ?? $html;
    }
    file_put_contents($dist . '/' . $filename, $html);
}

// A static 404 page, generated from the same shared layout.
$_GET = ['page' => '__preview_404__'];
$pageTitle = 'صفحه پیدا نشد | داده‌نگر';
ob_start();
require $root . '/includes/header.php';
require $root . '/pages/404.php';
require $root . '/includes/footer.php';
$notFound = (string) ob_get_clean();
$notFound = str_replace('index.php', 'index.html', $notFound);
file_put_contents($dist . '/404.html', $notFound);

// Only public browser assets and explicitly free downloads are copied.
foreach (['assets', 'downloads'] as $folder) {
    if (!is_dir($root . '/' . $folder)) continue;
    $source = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root . '/' . $folder, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($source as $item) {
        $target = $dist . '/' . substr($item->getPathname(), strlen($root) + 1);
        if ($item->isDir()) {
            if (!is_dir($target)) mkdir($target, 0775, true);
        } else {
            if (!is_dir(dirname($target))) mkdir(dirname($target), 0775, true);
            copy($item->getPathname(), $target);
        }
    }
}

file_put_contents($dist . '/.nojekyll', '');
echo "Static preview built in dist/\n";
