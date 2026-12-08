<?php
// Router helper agar project berjalan mulus menggunakan PHP Built-in Server di VS Code:
// Jalankan di terminal VS Code: php -S localhost:8000 router.php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$cleanUri = str_replace('/Lab10Web', '', $uri);

if ($cleanUri !== '/' && file_exists(__DIR__ . $cleanUri)) {
    return false;
}

$_SERVER['PATH_INFO'] = $cleanUri;
require_once __DIR__ . '/index.php';
