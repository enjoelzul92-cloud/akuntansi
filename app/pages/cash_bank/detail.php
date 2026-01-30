<?php
/**
 * app/pages/cash_bank/detail.php
 * ---------------------------------------------------------
 * Detail akun Kas/Bank (mis. Kas, Bank BCA)
 * - Menerima account_id
 * - Validasi: akun harus termasuk group Kas & Bank (anak dari parent setting)
 * ---------------------------------------------------------
 */

$page_title = 'Detail Kas & Bank';

$company_id = isset($_SESSION['user']['company_id']) ? $_SESSION['user']['company_id'] : null;

$db = new Database($conn);
$settingRepo = new SettingRepository($db);

$cashBankParentId = (int)($settingRepo->get('cash_bank_parent_account_id', $company_id) ?? 0);
$account_id = isset($_GET['account_id']) ? (int)$_GET['account_id'] : 0;

if ($cashBankParentId <= 0 || $account_id <= 0) {
    http_response_code(400);
    echo "Parameter tidak valid.";
    exit;
}

/**
 * Ambil akun dan pastikan:
 * - akun adalah detail (is_postable=1)
 * - parent_id = cashBankParentId (agar tidak bisa akses akun lain via URL)
 */
if ($company_id === null) {
    $sql = "SELECT id, code, name, type, parent_id, is_postable, is_active
            FROM accounts
            WHERE id = ?
            LIMIT 1";
    $acc = $db->fetchOne($sql, 'i', [$account_id]);
} else {
    $sql = "SELECT id, code, name, type, parent_id, is_postable, is_active
            FROM accounts
            WHERE company_id = ?
              AND id = ?
            LIMIT 1";
    $acc = $db->fetchOne($sql, 'ii', [$company_id, $account_id]);
}

if (!$acc) {
    http_response_code(404);
    echo "Akun tidak ditemukan.";
    exit;
}

if ((int)$acc['parent_id'] !== $cashBankParentId || (int)$acc['is_postable'] !== 1) {
    http_response_code(403);
    set_flash('danger', 'Akun ini bukan bagian dari Kas & Bank.');
    redirect(base_url('index.php?page=forbidden'));
}

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">

            <?php show_flash(); ?>

            <!-- HEADER BESAR (mirip ss kedua) -->
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">
                            <?= e($acc['name']); ?>
                            <small class="text-muted ml-2"><?= e($acc['code']); ?></small>
                        </h3>
                    </div>

                    <div class="d-flex align-items-center">
                        <a href="<?= base_url('index.php?page=cash_bank'); ?>" class="btn btn-warning mr-2">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                        <!-- Dropdown Transaksi Baru (nanti kita aktifkan) -->
                        <div class="btn-group mr-2">
                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-plus"></i> Transaksi Baru
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item disabled" href="#">Kas Masuk</a>
                                <a class="dropdown-item disabled" href="#">Kas Keluar</a>
                                <a class="dropdown-item disabled" href="#">Transfer</a>
                            </div>
                        </div>

                        <button class="btn btn-outline-secondary mr-2" disabled>
                            <i class="fas fa-file-import"></i> Import
                        </button>

                        <button class="btn btn-outline-secondary" disabled>
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>
            </div>

            <!-- 4 KARTU RINGKASAN -->
            <div class="row">
                <div class="col-md-3">
                    <div class="small-box bg-white border">
                        <div class="inner">
                            <p class="text-uppercase text-muted mb-1">Saldo</p>
                            <h4 class="mb-0">0</h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-white border">
                        <div class="inner">
                            <p class="text-uppercase text-muted mb-1">Masuk</p>
                            <h4 class="mb-0">0</h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-white border">
                        <div class="inner">
                            <p class="text-uppercase text-muted mb-1">Keluar</p>
                            <h4 class="mb-0">0</h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-white border">
                        <div class="inner">
                            <p class="text-uppercase text-muted mb-1">Net</p>
                            <h4 class="mb-0">0</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL MUTASI (kosong dulu) -->
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <button class="btn btn-outline-secondary btn-sm mr-2" disabled>
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>

                        <div class="d-flex align-items-center">
                            <input type="text" class="form-control form-control-sm mr-2" style="width: 220px;" placeholder="Cari" disabled>
                            <input type="text" class="form-control form-control-sm" style="width: 220px;" placeholder="Rentang tanggal" disabled>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Deskripsi</th>
                                    <th>Referensi</th>
                                    <th>Tag</th>
                                    <th class="text-right">Terima</th>
                                    <th class="text-right">Kirim</th>
                                    <th class="text-right">Saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="7" class="text-center text-muted p-4">
                                        Belum ada transaksi. Nanti transaksi akan muncul di sini.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
