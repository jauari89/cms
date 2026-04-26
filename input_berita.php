<?php
require_once __DIR__ . '/helpers.php';

require_login();

$errors = [];
$form = [
    'judul' => '',
    'kategori' => 0,
    'headline' => '',
    'isi' => '',
    'pengirim' => (string) $_SESSION['username']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['judul'] = post_value('judul');
    $form['kategori'] = post_int_value('kategori');
    $form['headline'] = post_value('headline');
    $form['isi'] = post_value('isi');
    $form['pengirim'] = post_value('pengirim');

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
        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO berita (id_kategori, judul, headline, isi, pengirim, tanggal) VALUES (?, ?, ?, ?, ?, NOW())'
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'issss',
                $form['kategori'],
                $form['judul'],
                $form['headline'],
                $form['isi'],
                $form['pengirim']
            );

            $isInserted = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($isInserted) {
                set_flash('success', 'Berita berhasil ditambahkan.');
                redirect('input_berita.php');
            }
        }

        $errors[] = 'Berita gagal ditambahkan.';
    }
}

$categories = mysqli_query($conn, 'SELECT id_kategori, nm_kategori FROM kategori ORDER BY nm_kategori');
?>
<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Berita</title>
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
                    <span class="section-kicker">Create article</span>
                    <h1>Input berita baru</h1>
                    <p>Tulis berita dengan form yang lebih nyaman dibaca dan tetap sederhana untuk kebutuhan CMS ini.</p>
                </div>
            </section>

            <section class="surface-card form-panel">
                <div class="panel-header">
                    <div>
                        <span class="section-kicker">Editor</span>
                        <h2>Detail konten</h2>
                    </div>
                </div>

                <form action="" method="POST" name="input" class="editor-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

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
                        <button type="submit" name="input" class="btn btn-primary">Simpan Berita</button>
                        <button type="reset" name="reset" class="btn btn-secondary">Reset Form</button>
                    </div>
                </form>
            </section>
        </main>
    </body>
</html>
