<?php
/**
 * app/core/auth.php
 * ---------------------------------------------------------
 * Fungsi autentikasi sederhana untuk proteksi halaman.
 * Kita pakai $_SESSION sebagai penanda user login.
 * ---------------------------------------------------------
 */

/**
 * Cek apakah user sudah login.
 */
function is_logged_in() {
    return isset($_SESSION['user']);
}

/**
 * Memaksa halaman hanya bisa diakses jika login.
 */
function require_login() {
    if(!is_logged_in()) {
        redirect(base_url('index.php?page=login'));
    }
}

function current_role()
{
    if (!isset($_SESSION['user']['role'])) {
        return '';
    }

    return (string)$_SESSION['user']['role'];
}

function can($permission)
{
    if (!is_logged_in()) {
        return false;
    }

    $role = current_role();
    $map  = role_permissions();

    if (!isset($map[$role])) {
        return false;
    }

    return in_array($permission, $map[$role], true);
}

function require_permission($permission)
{
    /**
     * Jika user tidak punya akses:
     * - set HTTP status 403
     * - redirect ke halaman forbidden (lebih rapi)
     */
    if (!can($permission)) {
        http_response_code(403);

        // Optional: set flash agar ada info singkat
        set_flash('danger', 'Akses ditolak untuk halaman tersebut.');

        redirect(base_url('index.php?page=forbidden'));
    }
}
?>