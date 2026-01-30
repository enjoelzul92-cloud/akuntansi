<?php
// Jika sudah login, langsung ke dashboard
if(is_logged_in()) {
    redirect(base_url('index.php?page=dashboard'));
}

// Proses submit
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    /**
     * Untuk tahap awal: login dummy (tanpa DB dulu)
     * Biar kamu paham alur login -> session -> proteksi halaman.
     * Nanti kita upgrade pakai tabel users + password hash.
     */

    if($email === 'admin@demo.com' && $password === 'admin123') {
        $_SESSION['user'] = [
            'id' => 1,
            'name' => 'Admin Demo',
            'email' => $email
        ];
        redirect(base_url('index.php?page=dashboard'));
    }
    $error = "Email atau password salah.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if(isset($error)) : ?>
        <p style="color:red;"> <?= e($error); ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <div>
            <label for="">Email</label><br>
            <input type="email" name="email" required>
        </div>

        <div style="margin-top: 10px;">
            <label for="">Password</label><br>
            <input type="password" name="password" required>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit">Masuk</button>
        </div>
    </form>
</body>
</html>