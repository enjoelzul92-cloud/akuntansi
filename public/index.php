<?php
require_once __DIR__ . '/../app/core/init.php';

/**
 * Routing sederhana via query string:
 * index.php?page=dashboard
 * index.php?page=login
 */

// Ambil parameter page, default dashboard
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Whitelist halaman yang boleh diakses (biar aman)
$routes = [
    'dashboard' => __DIR__ . '/../app/pages/dashboard.php',
    'login' => __DIR__ . '/../app/pages/auth/login.php',
];

// Jika page tidak ada di whitelist, tampilkan 404 sederhana
if(!isset($routes[$page])) {
    http_response_code(404);
    echo "404 - Halaman tidak ditemukan";
    exit;
}

// Proteksi halaman tertentu (kecuali login)
if($page !== 'login') {
    require_login();
}

// Load file halaman
require_once $routes[$page];
?>