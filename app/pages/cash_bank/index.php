<?php
/**
 * app/pages/cash_bank/index.php
 * ---------------------------------------------------------
 * Kas & Bank:
 * Saat menu diklik, tampil otomatis akun detail yang berada
 * di bawah header "Kas & Bank" (ditentukan lewat settings).
 *
 * Settings:
 * - key: cash_bank_parent_account_id
 * ---------------------------------------------------------
 */

$page_title = 'Kas & Bank';

// Ambil company_id user (boleh null untuk mode global)
$company_id = isset($_SESSION['user']['company_id']) ? $_SESSION['user']['company_id'] : null;

// Buat instance OOP wrapper DB dari koneksi procedural $conn
$db = new Database($conn);

// Repo untuk settings
$settingRepo = new SettingRepository($db);

// 1) Ambil ID parent akun Kas & Bank dari settings
$parentIdValue = $settingRepo->get('cash_bank_parent_account_id', $company_id);

// Validasi: setting harus ada
$cashBankParentId = $parentIdValue !== null ? (int)$parentIdValue : 0;

// Jika setting belum diset / tidak valid, tampilkan pesan (bukan fatal error)
$accounts = [];

if ($cashBankParentId > 0) {
    /**
     * 2) Ambil akun DETAIL yang parent_id = cashBankParentId
     *    dan yang boleh posting (is_postable = 1) dan aktif.
     */
    if ($company_id === null) {
        $sql = "SELECT id, code, name, type, is_active
                FROM accounts
                WHERE parent_id = ?
                  AND is_postable = 1
                  AND is_active = 1
                ORDER BY code ASC";

        $accounts = $db->fetchAll($sql, 'i', [$cashBankParentId]);
    } else {
        $sql = "SELECT id, code, name, type, is_active
                FROM accounts
                WHERE company_id = ?
                  AND parent_id = ?
                  AND is_postable = 1
                  AND is_active = 1
                ORDER BY code ASC";

        $accounts = $db->fetchAll($sql, 'ii', [$company_id, $cashBankParentId]);
    }
}

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">

            <?php show_flash(); ?>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kas &amp; Bank</h3>
                </div>

                <div class="card-body">
                    <?php if ($cashBankParentId <= 0) : ?>
                        <div class="alert alert-warning">
                            Setting <b>cash_bank_parent_account_id</b> belum diset.
                            <br>
                            Silakan set di tabel <b>settings</b> agar Kas &amp; Bank bisa menampilkan akun detail.
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <div class="card-body">
                            <?php if ($cashBankParentId <= 0) : ?>
                                <div class="alert alert-warning">
                                    Setting <b>cash_bank_parent_account_id</b> belum diset.
                                </div>
                            <?php endif; ?>

                            <?php if (count($accounts) === 0) : ?>
                                <div class="alert alert-info mb-0">
                                    Belum ada akun detail di bawah header Kas &amp; Bank.
                                </div>
                            <?php else : ?>

                                <div class="row">
                                    <?php foreach ($accounts as $acc) : ?>
                                        <?php
                                        /**
                                         * Link ke halaman detail.
                                         * Kita kirim account_id lewat query string.
                                         */
                                        $detailUrl = base_url('index.php?page=cash_bank_detail&account_id=' . (int)$acc['id']);
                                        ?>

                                        <div class="col-md-6">
                                            <a href="<?= $detailUrl; ?>" class="text-dark" style="text-decoration:none;">
                                                <div class="card card-outline card-secondary">
                                                    <div class="card-body d-flex justify-content-between align-items-center">

                                                        <div>
                                                            <div class="font-weight-bold" style="font-size: 1.05rem;">
                                                                <?= e($acc['name']); ?>
                                                            </div>
                                                            <div class="text-muted" style="font-size: 0.9rem;">
                                                                <?= e($acc['code']); ?>
                                                            </div>
                                                        </div>

                                                        <!-- Tombol kecil (opsional) "Atur Akun" seperti contoh, nanti bisa diarahkan -->
                                                        <div>
                                                            <span class="btn btn-success btn-sm">
                                                                <i class="fas fa-cog"></i> Atur Akun
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                            <?php endif; ?>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
