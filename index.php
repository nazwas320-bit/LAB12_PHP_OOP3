
<?php
session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$module = $_GET["module"] ?? "artikel";
$page = $_GET["page"] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",

    // Route khusus admin
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php"
];

$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus"
];

if (!isset($routes[$routeKey])) {
    http_response_code(404);
    $pageTitle = "Halaman tidak ditemukan";

} elseif ($routeKey === "admin/kelola") {
    // Hanya pengguna dengan role admin yang boleh masuk
    Auth::requireRole("admin");

} elseif (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Logout diproses sebelum template mengeluarkan HTML
if ($routeKey === "auth/logout" && isset($routes[$routeKey])) {
    require $routes[$routeKey];
    exit;
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
