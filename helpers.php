<?php
error_reporting(E_ALL);

require_once __DIR__ . '/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect(string $location): never
{
    header("Location: {$location}");
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['username']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function post_value(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

function get_int_value(string $key, int $default = 0): int
{
    $value = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT);

    return ($value === false || $value === null) ? $default : $value;
}

function post_int_value(string $key, int $default = 0): int
{
    $value = filter_input(INPUT_POST, $key, FILTER_VALIDATE_INT);

    return ($value === false || $value === null) ? $default : $value;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function get_flash(string $type): ?string
{
    if (!isset($_SESSION['flash'][$type])) {
        return null;
    }

    $message = (string) $_SESSION['flash'][$type];
    unset($_SESSION['flash'][$type]);

    return $message;
}

function render_flash_messages(): void
{
    $success = get_flash('success');
    $error = get_flash('error');

    if ($success !== null) {
        echo '<div class="notice notice-success">' . e($success) . '</div>';
    }

    if ($error !== null) {
        echo '<div class="notice notice-error">' . e($error) . '</div>';
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    if (!is_string($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

function category_exists(mysqli $conn, int $categoryId): bool
{
    $stmt = mysqli_prepare($conn, 'SELECT id_kategori FROM kategori WHERE id_kategori = ? LIMIT 1');

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'i', $categoryId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $exists = mysqli_stmt_num_rows($stmt) > 0;
    mysqli_stmt_close($stmt);

    return $exists;
}

function current_page(): string
{
    return basename((string) ($_SERVER['PHP_SELF'] ?? ''));
}

function verona_asset(string $path): string
{
    return 'verona-react-10.0.0/public/' . ltrim($path, '/');
}

function is_current_page(string $path): bool
{
    return current_page() === basename($path);
}

function format_datetime(?string $value): string
{
    if ($value === null || trim($value) === '') {
        return '-';
    }

    $date = date_create($value);

    return $date ? date_format($date, 'd M Y, H:i') : $value;
}

function render_nav(): void
{
    ?>
    <header class="app-topbar">
        <a href="index.php" class="brand-mark">
            <img src="<?= e(verona_asset('layout/images/logo-dark.png')) ?>" alt="Verona" class="brand-logo">
            <span class="brand-copy">
                <span class="brand-eyebrow">CMS Berita</span>
                <span class="brand-title">Verona Edition</span>
            </span>
        </a>

        <nav class="topbar-nav">
            <a href="index.php" class="nav-link <?= is_current_page('index.php') ? 'is-active' : '' ?>">Dashboard</a>
            <a href="arsip_berita.php" class="nav-link <?= is_current_page('arsip_berita.php') || is_current_page('berita_lengkap.php') ? 'is-active' : '' ?>">Arsip</a>
            <?php if (is_logged_in()): ?>
                <a href="input_berita.php" class="nav-link <?= is_current_page('input_berita.php') || is_current_page('edit_berita.php') ? 'is-active' : '' ?>">Kelola Berita</a>
            <?php endif; ?>
        </nav>

        <div class="topbar-actions">
            <?php if (is_logged_in()): ?>
                <span class="user-badge"><?= e((string) $_SESSION['username']) ?></span>
                <a href="logout.php" class="btn btn-secondary topbar-button">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-secondary topbar-button">Login</a>
                <a href="register.php" class="btn btn-primary topbar-button">Register</a>
            <?php endif; ?>
        </div>
    </header>
    <?php
}
