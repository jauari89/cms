<?php
require_once __DIR__ . '/helpers.php';

if (is_logged_in()) {
    redirect('index.php');
}

$username = '';
$email = '';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = post_value('username');
    $email = strtolower(post_value('email'));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['cpassword'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Permintaan tidak valid. Silakan coba lagi.';
    } elseif (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Alamat email tidak valid.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Konfirmasi password tidak sesuai.';
    } else {
        $checkStmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? LIMIT 1');

        if ($checkStmt) {
            mysqli_stmt_bind_param($checkStmt, 's', $email);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);
            $emailExists = mysqli_stmt_num_rows($checkStmt) > 0;
            mysqli_stmt_close($checkStmt);

            if ($emailExists) {
                $error = 'Email sudah terdaftar.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $insertStmt = mysqli_prepare($conn, 'INSERT INTO users (username, email, password) VALUES (?, ?, ?)');

                if ($insertStmt) {
                    mysqli_stmt_bind_param($insertStmt, 'sss', $username, $email, $passwordHash);
                    $isInserted = mysqli_stmt_execute($insertStmt);
                    mysqli_stmt_close($insertStmt);

                    if ($isInserted) {
                        set_flash('success', 'Registrasi berhasil. Silakan login.');
                        redirect('login.php');
                    }
                }

                $error = 'Terjadi kesalahan saat menyimpan akun.';
            }
        } else {
            $error = 'Terjadi kesalahan saat memeriksa email.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Register Admin</title>
</head>

<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-showcase auth-showcase-register">
            <div class="auth-showcase-inner">
                <img src="<?= e(verona_asset('layout/images/logo-light.png')) ?>" alt="Verona" class="auth-logo">
                <span class="section-kicker section-kicker-light">Create account</span>
                <h1>Buat akun admin baru untuk newsroom ini.</h1>
                <p>Registrasi sekali, lalu kelola berita, update kategori, dan susun arsip dari dashboard yang sama.</p>

                <div class="auth-feature-list">
                    <div class="auth-feature">
                        <strong>Password modern</strong>
                        <span>Akun baru langsung memakai hash yang lebih aman.</span>
                    </div>
                    <div class="auth-feature">
                        <strong>Alur sederhana</strong>
                        <span>Masuk, tulis, edit, lalu publikasi dari CMS yang tetap ringan.</span>
                    </div>
                </div>
            </div>

            <img src="<?= e(verona_asset('layout/images/landing/line-effect.svg')) ?>" alt="" class="auth-pattern auth-pattern-alt">
        </section>

        <section class="auth-panel">
            <div class="surface-card auth-card">
                <?php render_flash_messages(); ?>
                <?php if ($error !== null): ?>
                    <div class="notice notice-error"><?= e($error) ?></div>
                <?php endif; ?>

                <div class="auth-card-header">
                    <span class="section-kicker">Start here</span>
                    <h2>Register Admin</h2>
                    <p>Lengkapi data di bawah ini untuk membuat akun admin baru.</p>
                </div>

                <form action="" method="POST" class="auth-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <label class="form-field form-field-full">
                        <span>Username</span>
                        <input type="text" placeholder="Nama pengguna" name="username" value="<?= e($username) ?>" required>
                    </label>

                    <label class="form-field form-field-full">
                        <span>Email</span>
                        <input type="email" placeholder="nama@email.com" name="email" value="<?= e($email) ?>" required>
                    </label>

                    <label class="form-field form-field-full">
                        <span>Password</span>
                        <input type="password" placeholder="Minimal 8 karakter" name="password" required>
                    </label>

                    <label class="form-field form-field-full">
                        <span>Konfirmasi Password</span>
                        <input type="password" placeholder="Ulangi password" name="cpassword" required>
                    </label>

                    <div class="form-actions">
                        <button name="submit" class="btn btn-primary auth-submit">Register</button>
                    </div>
                </form>

                <p class="auth-switch">Sudah punya akun? <a href="login.php">Login sekarang</a></p>
            </div>
        </section>
    </main>
</body>

</html>
