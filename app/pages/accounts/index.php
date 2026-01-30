<?php
/**
 * app/pages/accounts/index.php
 * ---------------------------------------------------------
 * Halaman daftar akun (COA).
 * - Menampilkan list akun berdasarkan company_id (jika ada)
 * - Untuk tahap awal: read-only + tombol tambah akun
 * ---------------------------------------------------------
 */

$page_title = 'Akun (COA)';

// Ambil company_id user (boleh null untuk single company tahap awal)
$company_id = isset($_SESSION['user']['company_id']) ? $_SESSION['user']['company_id'] : null;

/**
 * Query daftar akun:
 * - Jika company_id null: ambil semua (mode belajar / single company)
 * - Jika company_id ada: filter company_id
 */
if ($company_id === null) {
    $sql = "SELECT id, code, name, type, parent_id, is_active
            FROM accounts
            ORDER BY code ASC";

    $result = mysqli_query($conn, $sql);
} else {
    $sql = "SELECT id, code, name, type, parent_id, is_active
            FROM accounts
            WHERE company_id = ?
            ORDER BY code ASC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $company_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
?>




<div class="content-wrapper">
    <section class="content pt-3">
        <div class="container-fluid">

            <?php
            // Tampilkan flash message jika ada
            show_flash();
            ?>

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h3 class="card-title">Daftar Akun (COA)</h3>

                    <!-- Tombol tambah akun -->
                    <a href="<?= base_url('index.php?page=accounts_create'); ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Akun
                    </a>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Akun</th>
                                <th>Tipe</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            /**
                             * ---------------------------------------------------------
                             * Render COA bertingkat (Parent -> Child)
                             * ---------------------------------------------------------
                             * Konsep:
                             * - parent_id = NULL   => akun HEADER
                             * - parent_id != NULL  => akun DETAIL (anak)
                             *
                             * Cara kerja:
                             * 1) Ambil semua baris dari $result ke array $accounts
                             * 2) Kelompokkan berdasarkan parent_id ke array $grouped
                             * 3) Render mulai dari parent_id = NULL, lalu rekursif ke anak-anaknya
                             * ---------------------------------------------------------
                             */

                            if ($result && mysqli_num_rows($result) > 0) {

                                // 1) Ambil semua data hasil query ke array
                                $accounts = [];
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $accounts[] = $row;
                                }

                                // 2) Kelompokkan akun berdasarkan parent_id
                                //    $grouped[NULL] = daftar akun header
                                //    $grouped[<id>] = daftar akun anak dari parent <id>
                                $grouped = [];
                                foreach ($accounts as $acc) {
                                    // Pastikan parent_id yang NULL tetap dianggap NULL (bukan string kosong)
                                    $pid = $acc['parent_id'] === null ? null : (int)$acc['parent_id'];
                                    $grouped[$pid][] = $acc;
                                }

                                /**
                                 * 3) Fungsi untuk render akun secara bertingkat (rekursif).
                                 *
                                 * @param mixed $parent_id  null untuk akun header
                                 * @param array $grouped    data yang sudah dikelompokkan
                                 * @param int   $level      tingkat kedalaman (0=header, 1=anak, dst)
                                 */
                                function render_accounts($parent_id, $grouped, $level = 0)
                                {
                                    if (!isset($grouped[$parent_id])) {
                                        return;
                                    }

                                    foreach ($grouped[$parent_id] as $acc) {
                                        // Buat indentasi (spasi) untuk anak
                                        $indent = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $level);

                                        echo '<tr>';
                                        echo '    <td>' . $indent . e($acc['code']) . '</td>';
                                        echo '    <td>' . e($acc['name']) . '</td>';
                                        echo '    <td>' . e($acc['type']) . '</td>';
                                        echo '    <td>';

                                        if ((int)$acc['is_active'] === 1) {
                                            echo '        <span class="badge badge-success">Aktif</span>';
                                        } else {
                                            echo '        <span class="badge badge-secondary">Nonaktif</span>';
                                        }

                                        echo '    </td>';
                                        echo '</tr>';

                                        // Render anak-anak akun ini (level + 1)
                                        render_accounts((int)$acc['id'], $grouped, $level + 1);
                                    }
                                }

                                // Render mulai dari akun header (parent_id = NULL)
                                render_accounts(null, $grouped, 0);

                            } else {
                                // Jika tidak ada data
                                echo '<tr>';
                                echo '    <td colspan="4" class="text-center text-muted p-3">';
                                echo '        Belum ada akun. Klik "Tambah Akun" untuk membuat akun pertama.';
                                echo '    </td>';
                                echo '</tr>';
                            }
                            ?>
                        </tbody>

                    </table>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
