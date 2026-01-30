<?php
/**
 * app/pages/_placeholder.php
 * ---------------------------------------------------------
 * Template halaman placeholder (sementara).
 * Tujuan:
 * - Menghindari copy-paste layout berkali-kali
 * - Semua halaman modul bisa pakai file ini dulu
 *
 * Cara pakai:
 * - set $page_title
 * - set $heading
 * - set $description
 * - include file ini
 * ---------------------------------------------------------
 */

if (!isset($page_title)) {
    $page_title = 'Halaman';
}

if (!isset($heading)) {
    $heading = 'Halaman';
}

if (!isset($description)) {
    $description = 'Halaman ini masih placeholder.';
}

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">

            <?php
            /**
             * Flash message jika ada (opsional).
             */
            show_flash();
            ?>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= e($heading); ?></h3>
                </div>
                <div class="card-body">
                    <p><?= e($description); ?></p>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
