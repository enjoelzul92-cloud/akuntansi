<?php
/**
 * app/pages/dashboard.php
 * ---------------------------------------------------------
 * Halaman Dashboard.
 * Sudah diproteksi login oleh index.php (require_login()).
 * ---------------------------------------------------------
 */

// Judul halaman untuk <title>
$page_title = 'Dashboard - Akuntansi';

// Include layout header & sidebar
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';

/**
 * Tampilkan flash message jika ada (misal setelah login/logout).
 * Pesan akan hilang otomatis setelah ditampilkan 1x.
 */
?>





<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

        <?php
        // Tampilkan pesan sukses/gagal (jika ada)
        show_flash();
        ?>

            <!-- Contoh card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Selamat Datang</h3>
                </div>
                <div class="card-body">
                    Halo, <b><?= e($_SESSION['user']['name']); ?></b> 👋<br>
                    Ini dashboard pertama dengan AdminLTE.
                </div>
            </div>

        </div>
    </section>

</div>
<!-- /.content-wrapper -->

<?php
// Include footer
require_once __DIR__ . '/../layouts/footer.php';


