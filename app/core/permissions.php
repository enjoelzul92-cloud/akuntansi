<?php
/**
 * app/core/permissions.php
 * ---------------------------------------------------------
 * Sistem izin sederhana berbasis ROLE.
 *
 * Prinsip:
 * - Owner: semua akses
 * - Admin: akses operasional + beberapa master
 * - Staff: transaksi harian saja
 *
 * Catatan:
 * - Permission di sini berupa "key" modul, contoh: sales, purchases, reports.
 * - Nanti setiap page akan dipetakan ke permission key.
 * ---------------------------------------------------------
 */

function all_permissions()
{
    /**
     * Semua permission yang tersedia di sistem.
     * Jika kamu tambah modul baru, tambahkan key di sini.
     */
    return [
        'sales',
        'purchases',
        'expenses',
        'products',
        'production',
        'inventory',
        'reports',
        'cash_bank',
        'accounts',
        'fixed_assets',
        'contacts',
        'settings',
        'dashboard',
    ];
}

function role_permissions()
{
    /**
     * Mapping role -> daftar permission.
     * Kamu bisa ubah daftar ini kapan saja sesuai kebijakan akses.
     */
    return [
        'owner' => all_permissions(),

        'admin' => [
            'dashboard',
            'sales',
            'purchases',
            'expenses',
            'products',
            'production',
            'inventory',
            'cash_bank',
            'reports',
            'accounts',
            'fixed_assets',
            'contacts',
            // admin tidak punya settings (contoh kebijakan awal)
        ],

        'staff' => [
            'dashboard',
            'sales',
            'purchases',
            'expenses',
            'cash_bank',
            'contacts',
            // staff tidak punya accounts, reports, settings, dll
        ],
    ];
}

/**
 * Mapping page (route) -> permission key yang dibutuhkan.
 * Jika page tidak ada di map, default nanti kita buat aman (dashboard).
 */
function page_permission_map()
{
    return [
        // umum
        'dashboard'              => 'dashboard',

        // sales
        'sales_overview'         => 'sales',
        'sales_invoices'         => 'sales',
        'sales_deliveries'       => 'sales',
        'sales_orders'           => 'sales',
        'sales_quotes'           => 'sales',

        // purchases
        'purchase_overview'      => 'purchases',
        'purchase_bills'         => 'purchases',
        'purchase_deliveries'    => 'purchases',
        'purchase_orders'        => 'purchases',
        'purchase_quotes'        => 'purchases',

        // lainnya
        'expenses'               => 'expenses',
        'products'               => 'products',
        'production'             => 'production',
        'inventory'              => 'inventory',
        'reports'                => 'reports',
        'cash_bank'              => 'cash_bank',
        'accounts'               => 'accounts',
        'fixed_assets'           => 'fixed_assets',
        'settings'               => 'settings',
        'contacts'               => 'contacts',
        'forbidden'              => 'dashboard',
        'accounts_create'        => 'accounts',
        'cash_bank_detail'       => 'cash_bank',
        'fixed_assets_purchase'  => 'fixed_assets',
        'fixed_assets_sales'     => 'fixed_assets',
        'fixed_assets_depr'      => 'fixed_assets',
    ];
}
