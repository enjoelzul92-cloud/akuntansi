<?php
/**
 * app/core/helpers.php
 * ---------------------------------------------------------
 * Kumpulan fungsi kecil (helper) yang sering dipakai.
 * Prosedural: kita buat fungsi global agar mudah dipanggil.
 * ---------------------------------------------------------
 */

/**
 * Base URL sederhana.
 * Sesuaikan bila folder project kamu bukan di root domain.
 */
function base_url($path = '' ) {
    // // Contoh hasil: http://localhost/akuntansi/public/
    $base = 'http://localhost/akuntansi/public/';
    return $base . ltrim($path, '/');
}

/**
 * Redirect ke halaman lain lalu hentikan script.
 */
function redirect($to) {
    header('Location: ' . $to);
    exit;
}

/**
 * Escape output agar aman dari XSS saat ditampilkan ke HTML.
 */
function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

?>