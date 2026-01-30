<?php
/**
 * app/core/init.php
 * ---------------------------------------------------------
 * File bootstrap (pemanasan) aplikasi.
 * Semua halaman utama akan include file ini dulu.
 * Tujuannya agar environment konsisten:
 * - session aktif
 * - koneksi DB siap
 * - helper tersedia
 * ---------------------------------------------------------
 */

// 1) Session wajib untuk login & flash message
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2) Timezone Indonesia (sesuaikan kalau perlu)
date_default_timezone_set('Asia/Jakarta');

// 3) Include file konfigurasi & fungsi inti
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/permissions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../oop/Database.php';
require_once __DIR__ . '/../oop/Repositories/SettingRepository.php';
?>