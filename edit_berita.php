<?php
require_once __DIR__ . '/helpers.php';

require_login();

$idBerita = get_int_value('id');

if ($idBerita <= 0) {
    set_flash('error', 'ID berita tidak valid.');
    redirect('arsip_berita.php');
}

$stmt = mysqli_prepare(
    $conn,
    'SELECT id_berita, id_kategori, judul, headline, isi, pengirim, tanggal FROM berita WHERE id_berita = ? LIMIT 1'
);

if (!$stmt) {
    set_flash('error', 'Data berita tidak dapat dimuat.');
    redirect('arsip_berita.php');
}

mysqli_stmt_bind_param($stmt, 'i', $idBerita);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $dbIdBerita, $dbKategori, $dbJudul, $dbHeadline, $dbIsi, $dbPengirim, $dbTanggal);
$beritaDitemukan = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$beritaDitemukan) {
    set_flash('error', 'Berita tidak ditemukan.');
    redirect('arsip_berita.php');
}

$errors = [];
$form = [
    'judul' => (string) $dbJudul,
    'kategori' => (int) $dbKategori,
    'headline' => (string) $dbHeadline,
    'isi' => (string) $dbIsi,
    'pengirim' => (string) $dbPengirim
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedId = post_int_value('hidberita');
    $form['judul'] = post_value('judul');
    $form['kategori'] = post_int_value('kategori');
    $form['headline'] = post_value('headline');
    $form['isi'] = post_value('isi');
    $form['pengirim'] = post_value('pengirim');

    if ($postedId !== $idBerita) {
        $errors[] = 'ID berita tidak cocok.';
    }

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Permintaan tidak valid. Silakan kirim ulang formulir.';
    }

    if ($form['judul'] === '') {
        $errors[] = 'Judul berita wajib diisi.';
    }

    if ($form['kategori'] <= 0 || !category_exists($conn, $form['kategori'])) {
        $errors[] = 'Silakan pilih kategori yang valid.';
    }

    if ($form['headline'] === '') {
        $errors[] = 'Headline berita wajib diisi.';
    }

    if ($form['isi'] === '') {
        $errors[] = 'Isi berita wajib diisi.';
    }

    if ($form['pengirim'] === '') {
        $errors[] = 'Nama pengirim wajib diisi.';
    }

    if ($errors === []) {
        $updateStmt = mysqli_prepare(
            $conn,
            'UPDATE berita SET id_kategori = ?, judul = ?, headline = ?, isi = ?, pengirim = ? WHERE id_berita = ?'
        );

        if ($updateStmt) {
            mysqli_stmt_bind_param(
                $updateStmt,
                'issssi',
                $form['kategori'],
                $form['judul'],
                $form['headline'],
                $form['isi'],
                $form['pengirim'],
                $idBerita
            );

            $isUpdated = mysqli_stmt_execute($updateStmt);
            mysqli_stmt_close($updateStmt);

            if ($isUpdated) {
                set_flash('success', 'Berita berhasil diperbarui.');
                redirect('arsip_berita.php');
            }
        }

        $errors[] = 'Berita gagal diperbarui.';
    }
}

$categories = mysqli_query($conn, 'SELECT id_kategori, nm_kategori FROM kategori ORDER BY nm_kategori');
?>
<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita</title>
    <link rel="stylesheet" href="style.css">
    </head>
    <body class="app-body">
        <?php render_nav(); ?>
        <main class="app-shell">
            <?php render_flash_messages(); ?>
            <?php foreach ($errors as $error): ?>
                <div class="notice notice-error"><?= e($error) ?></div>
            <?php endforeach; ?>

            <section class="page-intro">
                <div>
                    <span class="section-kicker">Update article</span>
                    <h1>Edit berita</h1>
                    <p>Perbarui isi artikel tanpa kehilangan struktur data yang sudah ada.</p>
                </div>
                <a href="arsip_berita.php" class="btn btn-secondary">Kembali ke Arsip</a>
            </section>

            <section class="surface-card form-panel">
                <div class="panel-header">
                    <div>
                        <span class="section-kicker">Editor</span>
                        <h2>Perbarui detail konten</h2>
                    </div>
                </div>

                <form action="" method="POST" name="input" class="editor-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="hidberita" value="<?= $idBerita ?>">

                    <div class="form-grid">
                        <label class="form-field form-field-full">
                            <span>Judul Berita</span>
                            <input type="text" name="judul" value="<?= e($form['judul']) ?>">
                        </label>

                        <label class="form-field">
                            <span>Kategori</span>
                            <select name="kategori">
                                <option value="0">- Pilih Kategori -</option>
                                <?php if ($categories): ?>
                                    <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                                        <option value="<?= (int) $category['id_kategori'] ?>" <?= $form['kategori'] === (int) $category['id_kategori'] ? 'selected' : '' ?>>
                                            <?= e($category['nm_kategori']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </label>

                        <label class="form-field">
                            <span>Pengirim</span>
                            <input type="text" name="pengirim" value="<?= e($form['pengirim']) ?>">
                        </label>

                        <label class="form-field form-field-full">
                            <span>Headline Berita</span>
                            <textarea name="headline" rows="4"><?= e($form['headline']) ?></textarea>
                        </label>

                        <label class="form-field form-field-full">
                            <span>Isi Berita</span>
                            <textarea name="isi" rows="10"><?= e($form['isi']) ?></textarea>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="Edit" class="btn btn-primary">Simpan Perubahan</button>
                        <button type="reset" name="reset" class="btn btn-secondary">Reset Form</button>
                    </div>
                </form>
            </section>
        </main>
  </body>
</html>
