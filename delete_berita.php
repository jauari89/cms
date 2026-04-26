<?php
require_once __DIR__ . '/helpers.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('error', 'Metode permintaan tidak diizinkan.');
    redirect('arsip_berita.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Permintaan tidak valid. Silakan coba lagi.');
    redirect('arsip_berita.php');
}

$idBerita = post_int_value('id');

if ($idBerita <= 0) {
    set_flash('error', 'ID berita tidak valid.');
    redirect('arsip_berita.php');
}

$stmt = mysqli_prepare($conn, 'DELETE FROM berita WHERE id_berita = ?');

if (!$stmt) {
    set_flash('error', 'Berita gagal dihapus.');
    redirect('arsip_berita.php');
}

mysqli_stmt_bind_param($stmt, 'i', $idBerita);
mysqli_stmt_execute($stmt);
$rowsAffected = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($rowsAffected > 0) {
    set_flash('success', 'Berita berhasil dihapus.');
} else {
    set_flash('error', 'Berita tidak ditemukan atau sudah terhapus.');
}

redirect('arsip_berita.php');
