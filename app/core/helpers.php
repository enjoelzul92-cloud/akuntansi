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

// ... isi helpers.php yang sudah ada di atas

/**
 * Menyimpan flash message ke session.
 * Flash message = pesan yang hanya tampil 1x setelah redirect.
 *
 * @param string $type    tipe pesan: success | danger | warning | info
 * @param string $message isi pesan yang ingin ditampilkan
 */
function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Mengambil flash message dari session.
 * Setelah diambil, flash dihapus agar tidak muncul lagi.
 *
 * @return array|null
 */
function get_flash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];

    // Hapus agar hanya tampil sekali
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Menampilkan flash message dalam bentuk HTML alert AdminLTE/Bootstrap.
 * Aman karena isi message di-escape.
 */
function show_flash()
{
    $flash = get_flash();

    if (!$flash) {
        return;
    }

    $type    = isset($flash['type']) ? $flash['type'] : 'info';
    $message = isset($flash['message']) ? $flash['message'] : '';

    echo '<div class="alert alert-' . e($type) . ' alert-dismissible">';
    echo '    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
    echo '    ' . e($message);
    echo '</div>';
}
?>