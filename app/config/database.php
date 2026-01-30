<?php
/**
 * app/config/database.php
 * ---------------------------------------------------------
 * File koneksi database (mysqli prosedural).
 * Variabel $conn harus tersedia secara global.
 * ---------------------------------------------------------
 */

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'akuntansi';

// Membuat koneksi mysqli
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Set charset (best practice)
mysqli_set_charset($conn, 'utf8mb4');
