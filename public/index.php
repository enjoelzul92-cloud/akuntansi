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
    'logout' => __DIR__ . '/../app/pages/auth/logout.php',

    // SALES
    'sales_overview'         => __DIR__ . '/../app/pages/sales/overview.php',
    'sales_invoices'         => __DIR__ . '/../app/pages/sales/invoices.php',
    'sales_deliveries'       => __DIR__ . '/../app/pages/sales/deliveries.php',
    'sales_orders'           => __DIR__ . '/../app/pages/sales/orders.php',
    'sales_quotes'           => __DIR__ . '/../app/pages/sales/quotes.php',

    // PURCHASES
    'purchase_overview'      => __DIR__ . '/../app/pages/purchases/overview.php',
    'purchase_bills'         => __DIR__ . '/../app/pages/purchases/bills.php',
    'purchase_deliveries'    => __DIR__ . '/../app/pages/purchases/deliveries.php',
    'purchase_orders'        => __DIR__ . '/../app/pages/purchases/orders.php',
    'purchase_quotes'        => __DIR__ . '/../app/pages/purchases/quotes.php',

    // OTHER MODULES
    'expenses'               => __DIR__ . '/../app/pages/expenses/index.php',
    'products'               => __DIR__ . '/../app/pages/products/index.php',
    'production'             => __DIR__ . '/../app/pages/production/index.php',
    'inventory'              => __DIR__ . '/../app/pages/inventory/index.php',
    'reports'                => __DIR__ . '/../app/pages/reports/index.php',
    'cash_bank'              => __DIR__ . '/../app/pages/cash_bank/index.php',
    'accounts'               => __DIR__ . '/../app/pages/accounts/index.php',
    'fixed_assets'           => __DIR__ . '/../app/pages/fixed_assets/index.php',
    'fixed_assets_purchase'  => __DIR__ . '/../app/pages/fixed_assets/purchase.php',
    'fixed_assets_sales'     => __DIR__ . '/../app/pages/fixed_assets/sales.php',
    'fixed_assets_depr'      => __DIR__ . '/../app/pages/fixed_assets/depreciation.php',
    'contacts'               => __DIR__ . '/../app/pages/contacts/index.php',
    'settings'               => __DIR__ . '/../app/pages/settings/index.php',
    'forbidden'              => __DIR__ . '/../app/pages/errors/403.php',
    'accounts_create'        => __DIR__ . '/../app/pages/accounts/create.php',
    'cash_bank_detail'       => __DIR__ . '/../app/pages/cash_bank/detail.php',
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

    $map = page_permission_map();
    $required = isset($map[$page]) ? $map[$page] : 'dashboard';

    require_permission($required);
}

// Load file halaman
require_once $routes[$page];
?>
