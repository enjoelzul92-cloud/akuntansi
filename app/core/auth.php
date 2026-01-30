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

?>