<?php
/**
 * app/pages/errors/403.php
 * ---------------------------------------------------------
 * Halaman 403 (Forbidden) versi AdminLTE.
 * Ditampilkan ketika user tidak punya permission.
 *
 * Catatan:
 * - Halaman ini membutuhkan login (agar sidebar tetap konsisten),
 *   tapi jika user belum login, tetap bisa diarahkan ke login.
 * ---------------------------------------------------------
 */

$page_title = '403 - Akses Ditolak';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">

            <div class="error-page">
                <h2 class="headline text-danger">403</h2>

                <div class="error-content">
                    <h3><i class="fas fa-ban text-danger"></i> Akses ditolak.</h3>

                    <p>
                        Anda tidak memiliki izin untuk membuka halaman ini.
                        Silakan kembali ke dashboard atau hubungi admin/owner.
                    </p>

                    <a href="<?= base_url('index.php?page=dashboard'); ?>" class="btn btn-primary">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
