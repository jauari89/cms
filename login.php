<?php
require_once __DIR__ . '/helpers.php';

if (is_logged_in()) {
    redirect('index.php');
}

$email = '';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(post_value('email'));
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Permintaan tidak valid. Silakan coba lagi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Alamat email tidak valid.';
    } elseif ($password === '') {
        $error = 'Password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id, username, password FROM users WHERE email = ? LIMIT 1');

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $userId, $username, $storedHash);
            $userFound = mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if ($userFound) {
                $isLegacyMd5 = preg_match('/^[a-f0-9]{32}$/i', (string) $storedHash) === 1;
                $isPasswordValid = password_verify($password, (string) $storedHash)
                    || ($isLegacyMd5 && hash_equals(strtolower((string) $storedHash), md5($password)));

                if ($isPasswordValid) {
                    if ($isLegacyMd5) {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $updateStmt = mysqli_prepare($conn, 'UPDATE users SET password = ? WHERE id = ?');

                        if ($updateStmt) {
                            mysqli_stmt_bind_param($updateStmt, 'si', $newHash, $userId);
                            mysqli_stmt_execute($updateStmt);
                            mysqli_stmt_close($updateStmt);
                        }
                    }

                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $userId;
                    $_SESSION['username'] = (string) $username;
                    set_flash('success', 'Login berhasil. Selamat datang, ' . (string) $username . '.');
                    redirect('index.php');
                }
            }
        }

        $error = 'Email atau password Anda salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Login Admin</title>
</head>

<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-showcase">
            <div class="auth-showcase-inner">
                <img src="<?= e(verona_asset('layout/images/logo-light.png')) ?>" alt="Verona" class="auth-logo">
                <span class="section-kicker section-kicker-light">Secure newsroom</span>
                <h1>Masuk ke panel editorial dengan nuansa Verona.</h1>
                <p>Kelola artikel, perbarui arsip berita, dan pantau aktivitas konten dari satu tempat yang lebih rapi.</p>

                <div class="auth-feature-list">
                    <div class="auth-feature">
                        <strong>Lebih aman</strong>
                        <span>Login, session, dan aksi sensitif sudah diperketat.</span>
                    </div>
                    <div class="auth-feature">
                        <strong>Lebih nyaman</strong>
                        <span>Tampilan auth sekarang mengikuti bahasa visual Verona.</span>
                    </div>
                </div>
            </div>

            <img src="<?= e(verona_asset('layout/images/landing/hero-dot-effect.svg')) ?>" alt="" class="auth-pattern">
        </section>

        <section class="auth-panel">
            <div class="surface-card auth-card">
                <?php render_flash_messages(); ?>
                <?php if ($error !== null): ?>
                    <div class="notice notice-error"><?= e($error) ?></div>
                <?php endif; ?>

                <div class="auth-card-header">
                    <span class="section-kicker">Welcome back</span>
                    <h2>Login Admin</h2>
                    <p>Masukkan email dan password Anda untuk masuk ke dashboard CMS.</p>
                </div>

                <form action="" method="POST" class="auth-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <label class="form-field form-field-full">
                        <span>Email</span>
                        <input type="email" placeholder="nama@email.com" name="email" value="<?= e($email) ?>" required>
                    </label>
                    <label class="form-field form-field-full">
                        <span>Password</span>
                        <input type="password" placeholder="Masukkan password" name="password" required>
                    </label>

                    <div class="form-actions">
                        <button name="submit" class="btn btn-primary auth-submit">Login</button>
                    </div>
                </form>

                <p class="auth-switch">Belum punya akun? <a href="register.php">Buat akun baru</a></p>
            </div>
        </section>
    </main>
</body>

</html>
