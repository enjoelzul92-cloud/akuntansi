<?php
/**
 * app/pages/auth/login.php
 * ---------------------------------------------------------
 * Halaman Login (versi UI AdminLTE).
 * Saat ini masih memakai login dummy:
 * - admin@demo.com / admin123
 *
 * Nanti di Step berikutnya kita ganti ke login database:
 * - tabel users
 * - password_hash dan password_verify
 * ---------------------------------------------------------
 */

// Jika user sudah login, tidak perlu lihat login lagi
if (is_logged_in()) {
    redirect(base_url('index.php?page=dashboard'));
}

// Variabel untuk menampung error agar bisa ditampilkan di UI
$error = '';

// Proses submit form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input dengan aman (cek apakah key ada)
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    /**
     * Validasi sederhana:
     * - email tidak boleh kosong
     * - password tidak boleh kosong
     */
    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        /**
         * 1) Cari user berdasarkan email (prepared statement)
         * 2) Cek is_active
         * 3) Verifikasi password memakai password_verify
         */
        $sql = "SELECT id, company_id, name, email, password_hash, role, is_active
                FROM users
                WHERE email = ?
                LIMIT 1";

        $user = db_fetch_one($conn, $sql, ['s'], [$email]);

        if (!$user) {
            $error = 'Email atau password salah.';
        } else {
            if ((int)$user['is_active'] !== 1) {
                $error = 'Akun Anda nonaktif. Hubungi admin.';
            } else {
                // Verifikasi password: membandingkan password input dengan hash di DB
                if (!password_verify($password, $user['password_hash'])) {
                    $error = 'Email atau password salah.';
                } else {
                    /**
                     * Login sukses:
                     * Simpan informasi yang diperlukan ke session.
                     * Jangan simpan password_hash di session.
                     */
                    $_SESSION['user'] = [
                        'id'         => (int)$user['id'],
                        'company_id' => $user['company_id'] !== null ? (int)$user['company_id'] : null,
                        'name'       => $user['name'],
                        'email'      => $user['email'],
                        'role'       => $user['role'],
                    ];

                    // Set flash message agar muncul di dashboard
                    set_flash('success', 'Login berhasil. Selamat datang, ' . $user['name'] . '!');
                    redirect(base_url('index.php?page=dashboard'));
                }
            }
        }
    }
}

// Set judul halaman untuk <title>
$page_title = 'Login - Akuntansi';

// Include layout auth
require_once __DIR__ . '/../../layouts/auth_header.php';
?>

<div class="login-box">
    <!-- Logo / Brand -->
    <div class="login-logo">
        <b>Akuntansi</b>App
    </div>

    <!-- Card -->
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Silakan login untuk masuk</p>

            <?php
                // Pesan dari halaman lain (contoh: "Anda sudah logout")
                show_flash();
            ?>

            <?php if ($error !== '') : ?>
                <!-- Alert error dari AdminLTE (Bootstrap) -->
                <div class="alert alert-danger">
                    <?= e($error); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('index.php?page=login'); ?>">
                <!-- Email -->
                <div class="input-group mb-3">
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email"
                           required
                           value="<?= isset($_POST['email']) ? e($_POST['email']) : ''; ?>">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="input-group mb-3">
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password"
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Login -->
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">
                            Masuk
                        </button>
                    </div>
                </div>
            </form>

            <!-- Catatan untuk mode belajar (opsional) -->
            <p class="mt-3 mb-0 text-muted" style="font-size: 12px;">
                Demo login: admin@demo.com / admin123
            </p>
        </div>
        <!-- /.login-card-body -->
    </div>
</div>

<?php
require_once __DIR__ . '/../../layouts/auth_footer.php';
