<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Mendukung baik Apache PATH_INFO maupun PHP Built-in Server (VS Code)
$path = $_SERVER["PATH_INFO"] ?? parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$path = str_replace("/Lab10Web", "", $path);
$path = str_replace("/index.php", "", $path);
if ($path === "" || $path === "/") {
    $path = "/artikel/index";
}

$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));

$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist Routing
$routes = [
    "artikel/index"     => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"    => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"      => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"     => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"     => __DIR__ . "/module/auth/register.php",
    "auth/login"        => __DIR__ . "/module/auth/login.php",
    "auth/logout"       => __DIR__ . "/module/auth/logout.php",
    "dashboard/index"   => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil"  => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"      => __DIR__ . "/module/admin/kelola.php"
];

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "admin/kelola"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Route khusus role admin
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

// Khusus logout dieksekusi sebelum output HTML agar header redirect berjalan mulus
if ($routeKey === "auth/logout") {
    require $routes[$routeKey];
    exit;
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
