<?php
/**
 * app/layouts/auth_header.php
 * ---------------------------------------------------------
 * Layout header khusus halaman Auth (Login).
 * Tidak memakai sidebar/navbar seperti dashboard.
 *
 * Isi file ini:
 * - <head> + load CSS AdminLTE
 * - buka <body> dengan class login-page
 * ---------------------------------------------------------
 */

// Judul halaman (kalau belum diset dari halaman, pakai default)
if (!isset($page_title)) {
    $page_title = 'Login - Akuntansi';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title); ?></title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css'); ?>">

    <!-- AdminLTE main CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/adminlte.min.css'); ?>">
</head>

<!--
    login-page adalah class AdminLTE agar halaman login berada di tengah.
-->
<body class="hold-transition login-page">
