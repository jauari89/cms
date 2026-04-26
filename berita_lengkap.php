<?php
require_once __DIR__ . '/helpers.php';

$idBerita = get_int_value('id');

if ($idBerita <= 0) {
    set_flash('error', 'ID berita tidak valid.');
    redirect('arsip_berita.php');
}

$stmt = mysqli_prepare(
    $conn,
    'SELECT A.id_berita, B.nm_kategori, A.judul, A.isi, A.pengirim, A.tanggal
     FROM berita A
     INNER JOIN kategori B ON A.id_kategori = B.id_kategori
     WHERE A.id_berita = ?
     LIMIT 1'
);

if (!$stmt) {
    set_flash('error', 'Berita tidak dapat dimuat.');
    redirect('arsip_berita.php');
}

mysqli_stmt_bind_param($stmt, 'i', $idBerita);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $dbIdBerita, $dbKategori, $dbJudul, $dbIsi, $dbPengirim, $dbTanggal);
$beritaDitemukan = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$beritaDitemukan) {
    set_flash('error', 'Berita tidak ditemukan.');
    redirect('arsip_berita.php');
}
?>
<!DOCTYPE html>
<html lang="id">
 <head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Berita Lengkap</title>
 <link rel="stylesheet" href="style.css">
 </head>
 <body class="app-body">
  <?php render_nav(); ?>
  <main class="app-shell article-shell">
      <?php render_flash_messages(); ?>

      <section class="page-intro">
          <div>
              <span class="section-kicker">Article detail</span>
              <h1><?= e($dbJudul) ?></h1>
              <p>Baca isi lengkap berita dengan layout baca yang lebih nyaman dan metadata yang lebih jelas.</p>
          </div>
          <a href="arsip_berita.php" class="btn btn-secondary">Kembali ke Arsip</a>
      </section>

      <section class="article-layout">
          <article class="surface-card article-card">
              <div class="news-card-top">
                  <span class="news-badge"><?= e($dbKategori) ?></span>
                  <span class="news-date"><?= e(format_datetime($dbTanggal)) ?></span>
              </div>
              <h2><?= e($dbJudul) ?></h2>
              <div class="article-body"><?= nl2br(e($dbIsi)) ?></div>
          </article>

          <aside class="surface-card article-sidebar">
              <div class="panel-header">
                  <div>
                      <span class="section-kicker">Publishing info</span>
                      <h2>Ringkasan</h2>
                  </div>
              </div>
              <dl class="meta-list">
                  <div>
                      <dt>Pengirim</dt>
                      <dd><?= e($dbPengirim) ?></dd>
                  </div>
                  <div>
                      <dt>Kategori</dt>
                      <dd><?= e($dbKategori) ?></dd>
                  </div>
                  <div>
                      <dt>Diterbitkan</dt>
                      <dd><?= e(format_datetime($dbTanggal)) ?></dd>
                  </div>
              </dl>

              <?php if (is_logged_in()): ?>
                  <div class="sidebar-actions">
                      <a href="edit_berita.php?id=<?= $idBerita ?>" class="btn btn-primary">Edit Berita</a>
                  </div>
              <?php endif; ?>
          </aside>
      </section>
  </main>
  </body>
</html>
