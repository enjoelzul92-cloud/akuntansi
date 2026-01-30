<?php
/**
 * app/layouts/header.php
 * ---------------------------------------------------------
 * Header template AdminLTE:
 * - HTML <head>
 * - load CSS AdminLTE
 * - buka tag <body> dan wrapper
 *
 * File ini akan di-include oleh halaman-halaman yang butuh layout AdminLTE.
 * ---------------------------------------------------------
 */

// Judul halaman (kalau belum diset dari halaman, pakai default)
if(!isset($page_title)) {
    $page_title = 'Akuntansi';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title); ?></title>

    <!--
    =====================================================
    ADMINLTE CSS
    =====================================================
    Pastikan folder adminlte ada di:
    public/assets/adminlte/
    -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css'); ?>">

    <!-- AdminLTE main CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/adminlte.min.css'); ?>">
    
</head>
<body class="hold-transition sidebar-mini">  
    <div class="wrapper">
    
</body>
</html>