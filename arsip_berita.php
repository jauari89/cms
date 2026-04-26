<?php
require_once __DIR__ . '/helpers.php';

$query = 'SELECT A.id_berita, B.nm_kategori, A.judul, A.pengirim, A.tanggal
          FROM berita A
          INNER JOIN kategori B ON A.id_kategori = B.id_kategori
          ORDER BY A.id_berita DESC';
$sql = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Berita</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function tanya() {
            if (confirm ("Apakah Anda yakin akan menghapus berita ini ?")) {
                 return true;
            } else {
                 return false;
             }
        }
    </script>
    </head>
    <body class="app-body">
        <?php render_nav(); ?>
        <main class="app-shell">
            <?php render_flash_messages(); ?>

            <section class="page-intro">
                <div>
                    <span class="section-kicker">Content library</span>
                    <h1>Arsip berita</h1>
                    <p>Lihat semua artikel dalam satu daftar yang lebih nyaman dibaca, dengan aksi edit dan hapus tetap dekat dengan tiap item.</p>
                </div>
                <?php if (is_logged_in()): ?>
                    <a href="input_berita.php" class="btn btn-primary">Tambah Berita</a>
                <?php endif; ?>
            </section>

            <section class="surface-card listing-panel">
                <div class="panel-header">
                    <div>
                        <span class="section-kicker">All entries</span>
                        <h2>Daftar berita</h2>
                    </div>
                </div>

                <div class="archive-list">
                    <?php if ($sql && mysqli_num_rows($sql) > 0): ?>
                        <?php while ($hasil = mysqli_fetch_assoc($sql)): ?>
                            <article class="archive-item">
                                <div class="archive-item-main">
                                    <div class="news-card-top">
                                        <span class="news-badge"><?= e($hasil['nm_kategori']) ?></span>
                                        <span class="news-date"><?= e(format_datetime($hasil['tanggal'])) ?></span>
                                    </div>
                                    <h3><a href="berita_lengkap.php?id=<?= (int) $hasil['id_berita'] ?>"><?= e($hasil['judul']) ?></a></h3>
                                    <p>Ditulis oleh <strong><?= e($hasil['pengirim']) ?></strong>.</p>
                                </div>

                                <div class="archive-item-actions">
                                    <a href="berita_lengkap.php?id=<?= (int) $hasil['id_berita'] ?>" class="btn btn-secondary">Detail</a>
                                    <?php if (is_logged_in()): ?>
                                        <a href="edit_berita.php?id=<?= (int) $hasil['id_berita'] ?>" class="btn btn-secondary">Edit</a>
                                        <form action="delete_berita.php" method="POST" class="inline-form" onsubmit="return tanya()">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $hasil['id_berita'] ?>">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3>Arsip masih kosong</h3>
                            <p>Belum ada artikel yang tersimpan pada database.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </body>
</html>
