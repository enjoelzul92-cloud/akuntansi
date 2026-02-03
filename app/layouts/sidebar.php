<?php
/**
 * app/layouts/sidebar.php
 * ---------------------------------------------------------
 * Sidebar + Navbar AdminLTE.
 * Di sini kita taruh:
 * - top navbar
 * - sidebar menu
 *
 * Catatan:
 * - Link menu diarahkan ke routing sederhana: index.php?page=...
 * ---------------------------------------------------------
 */

?>

<!-- Navbar (Top Bar) -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <!-- Tombol toggle sidebar -->
        <li class="nav-item">
            <a href="#" class="nav-link" data-widget="pushmenu" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <!-- Contoh link -->
         <li class="nav-item" d-done d-sm-inline-block>
            <a href="<?=  base_url('index.php?page=dashboard'); ?>" class="nav-link">Dashboard</a>
         </li>
    </ul>

    <!-- Right navbar links -->
     <ul class="navbar-nav ml-auto">
        <!-- Logout -->
         <li class="nav-item">
            <a href="<?= base_url('index.php?page=logout'); ?>" class="nav-link" role="button">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
         </li>
     </ul>
</nav>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
 <aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
     <a href="<?= base_url('index.php?page=dashboard'); ?>" class="brand-link">
        <span class="brand-text font-weight-light">Akuntansi</span>
     </a>

     <!-- Sidebar -->
     <div class="sidebar">

         <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>
            <div class="info">
                <a href="#" class="d-block">
                    <?= e($_SESSION['user']['name']); ?>
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="<?= base_url('index.php?page=dashboard'); ?>" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <?php if (can('sales')) : ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-shopping-cart"></i>
                            <p>
                                Penjualan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=sales_overview'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Overview</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=sales_invoices'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Tagihan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=sales_deliveries'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pengiriman</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=sales_orders'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pemesanan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=sales_quotes'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Penawaran</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (can('purchases')) : ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-truck"></i>
                            <p>
                                Pembelian
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=purchase_overview'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Overview</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=purchase_bills'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Tagihan Pembelian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=purchase_deliveries'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pengiriman Pembelian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=purchase_orders'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pesanan Pembelian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=purchase_quotes'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Penawaran Pembelian</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (can('expenses')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=expenses'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-receipt"></i>
                            <p>Biaya</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (can('products')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=products'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Produk</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (can('production')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=production'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-industry"></i>
                            <p>Produksi</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (can('inventory')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=inventory'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-warehouse"></i>
                            <p>Inventory</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (can('cash_bank')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=cash_bank'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-wallet"></i>
                            <p>Kas &amp; Bank</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (can('accounts')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=accounts'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>Akun</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (can('fixed_assets')) : ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-building"></i>
                            <p>
                                Aset Tetap
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=fixed_assets_purchase'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pembelian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=fixed_assets_sales'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Penjualan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('index.php?page=fixed_assets_depr'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Depresiasi</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (can('contacts')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=contacts'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-address-book"></i>
                            <p>Kontak</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (can('reports')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=reports'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Laporan</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (can('settings')) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('index.php?page=settings'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-cogs"></i>
                            <p>Pengaturan</p>
                        </a>
                    </li>
                <?php endif; ?>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
 </aside>
