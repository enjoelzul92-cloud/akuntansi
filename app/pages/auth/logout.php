<?php
/**
 * app/pages/auth/logout.php
 * ---------------------------------------------------------
 * Halaman logout:
 * - hapus session user
 * - redirect ke login
 * ---------------------------------------------------------
 */

// Pastikan init.php sudah dipanggil dari index.php
// sehingga session sudah aktif

// Hapus data user dari session
unset($_SESSION['user']);

// (Opsional) Hancurkan seluruh session jika mau benar-benar bersih
// session_destroy();

// Beri pesan setelah logout (akan tampil 1x di halaman login)
set_flash('info', 'Anda sudah logout.');

// Redirect ke halaman login
redirect(base_url('index.php?page=login'));