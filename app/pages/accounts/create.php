<?php
/**
 * app/pages/accounts/create.php
 * ---------------------------------------------------------
 * Form tambah akun (COA).
 * - Validasi sederhana
 * - Simpan menggunakan prepared statement
 * ---------------------------------------------------------
 */

$page_title = 'Tambah Akun (COA)';

$company_id = isset($_SESSION['user']['company_id']) ? $_SESSION['user']['company_id'] : null;

// Variabel untuk menampung error
$errors = [];

// Data default untuk form (agar value tidak hilang saat error)
$form = [
    'code'      => '',
    'name'      => '',
    'type'      => 'asset',
    'parent_id' =>  '',
    'is_active' => '1',
];

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['code']      = isset($_POST['code']) ? trim($_POST['code']) : '';
    $form['name']      = isset($_POST['name']) ? trim($_POST['name']) : '';
    $form['type']      = isset($_POST['type']) ? trim($_POST['type']) : 'asset';
    $form['parent_id'] = isset($_POST['parent_id']) ? trim($_POST['parent_id']) : '';
    $is_postable_int = ($form['parent_id'] === '') ? 0 : 1;
    $form['is_active'] = isset($_POST['is_active']) ? trim($_POST['is_active']) : '1';

    // Validasi wajib
    if ($form['code'] === '') {
        $errors[] = 'Kode akun wajib diisi.';
    }

    if ($form['name'] === '') {
        $errors[] = 'Nama akun wajib diisi.';
    }

    // Validasi type harus salah satu dari enum yang kita pakai
    $allowed_types = ['asset', 'liability', 'equity', 'revenue', 'expense'];
    if (!in_array($form['type'], $allowed_types, true)) {
        $errors[] = 'Tipe akun tidak valid.';
    }

    // Jika tidak ada error, simpan ke DB
    if (count($errors) === 0) {
        $ok = false;

        $parent_id = $form['parent_id'] !== '' ? (int)$form['parent_id'] : null;
        $is_active_int = (int)$form['is_active'];

        if ($company_id === null) {
            $sql = "INSERT INTO accounts (company_id, code, name, type, parent_id, is_postable ,is_active)
                    VALUES (NULL, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'sssiii', $form['code'], $form['name'], $form['type'], $parent_id, $is_postable_int,$is_active_int);
            $ok = mysqli_stmt_execute($stmt);
        } else {
            $sql = "INSERT INTO accounts (company_id, code, name, type, parent_id, is_postable, is_active)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'isssiii', $company_id, $form['code'], $form['name'], $form['type'], $parent_id, $is_postable_int, $is_active_int);
            $ok = mysqli_stmt_execute($stmt);
        }

        if ($ok) {
            set_flash('success', 'Akun berhasil ditambahkan.');
            redirect(base_url('index.php?page=accounts'));
        } else {
            $errors[] = 'Gagal menyimpan akun: ' . mysqli_error($conn);
        }
    }
}

/**
 * Ambil daftar akun header (parent_id IS NULL).
 * Hanya akun aktif yang boleh jadi parent.
 */
$parent_accounts = [];

if ($company_id === null) {
    $sql_parent = "
        SELECT id, code, name
        FROM accounts
        WHERE parent_id IS NULL
          AND is_active = 1
        ORDER BY code ASC
    ";
    $result_parent = mysqli_query($conn, $sql_parent);
} else {
    $sql_parent = "
        SELECT id, code, name
        FROM accounts
        WHERE company_id = ?
          AND parent_id IS NULL
          AND is_active = 1
        ORDER BY code ASC
    ";
    $stmt_parent = mysqli_prepare($conn, $sql_parent);
    mysqli_stmt_bind_param($stmt_parent, 'i', $company_id);
    mysqli_stmt_execute($stmt_parent);
    $result_parent = mysqli_stmt_get_result($stmt_parent);
}

if ($result_parent) {
    while ($row = mysqli_fetch_assoc($result_parent)) {
        $parent_accounts[] = $row;
    }
}


require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tambah Akun</h3>
                </div>

                <div class="card-body">
                    <?php if (count($errors) > 0) : ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $err) : ?>
                                    <li><?= e($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('index.php?page=accounts_create'); ?>">
                        <div class="form-group">
                            <label>Kode Akun</label>
                            <input type="text" name="code" class="form-control" value="<?= e($form['code']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Nama Akun</label>
                            <input type="text" name="name" class="form-control" value="<?= e($form['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Tipe Akun</label>
                            <select name="type" class="form-control">
                                <option value="asset" <?= $form['type'] === 'asset' ? 'selected' : ''; ?>>Asset</option>
                                <option value="liability" <?= $form['type'] === 'liability' ? 'selected' : ''; ?>>Liability</option>
                                <option value="equity" <?= $form['type'] === 'equity' ? 'selected' : ''; ?>>Equity</option>
                                <option value="revenue" <?= $form['type'] === 'revenue' ? 'selected' : ''; ?>>Revenue</option>
                                <option value="expense" <?= $form['type'] === 'expense' ? 'selected' : ''; ?>>Expense</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Parent Akun (Opsional)</label>
                            <select name="parent_id" class="form-control">
                                <option value="">-- Akun Header --</option>

                                <?php foreach ($parent_accounts as $pa) : ?>
                                    <option value="<?= e($pa['id']); ?>"
                                        <?= $form['parent_id'] == $pa['id'] ? 'selected' : ''; ?>>
                                        <?= e($pa['code']); ?> - <?= e($pa['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <small class="text-muted">
                                Kosongkan jika akun ini adalah HEADER.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1" <?= $form['is_active'] === '1' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="0" <?= $form['is_active'] === '0' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('index.php?page=accounts'); ?>" class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </section>
</div>



<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
