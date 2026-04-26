<?php
require_once __DIR__ . '/helpers.php';

$latestNewsQuery = 'SELECT A.id_berita, B.nm_kategori, A.judul, A.headline, A.pengirim, A.tanggal
                    FROM berita A
                    INNER JOIN kategori B ON A.id_kategori = B.id_kategori
                    ORDER BY A.id_berita DESC
                    LIMIT 5';
$latestNewsResult = mysqli_query($conn, $latestNewsQuery);

$metricQueries = [
    'berita' => 'SELECT COUNT(*) AS total FROM berita',
    'kategori' => 'SELECT COUNT(*) AS total FROM kategori',
    'pengirim' => 'SELECT COUNT(DISTINCT pengirim) AS total FROM berita'
];

$metrics = [
    'berita' => 0,
    'kategori' => 0,
    'pengirim' => 0
];

foreach ($metricQueries as $key => $query) {
    $result = mysqli_query($conn, $query);
    $metrics[$key] = $result ? (int) (mysqli_fetch_assoc($result)['total'] ?? 0) : 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Berita</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="app-body">
    <?php render_nav(); ?>
    <main class="app-shell">
        <?php render_flash_messages(); ?>

        <section class="hero-banner">
            <div class="hero-copy">
                <span class="section-kicker">Newsroom dashboard</span>
                <h1>Kelola berita dengan tampilan yang lebih rapi, ringan, dan terasa Verona.</h1>
                <p>Pantau jumlah berita, kategori, dan aktivitas kontributor dari satu halaman depan. Semua alur PHP tetap dipakai, hanya tampilannya yang kita angkat.</p>
                <div class="hero-actions">
                    <a href="arsip_berita.php" class="btn btn-primary">Lihat Arsip</a>
                    <?php if (is_logged_in()): ?>
                        <a href="input_berita.php" class="btn btn-secondary">Tulis Berita</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-secondary">Masuk untuk Kelola</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hero-visual">
                <img src="<?= e(verona_asset('layout/images/landing/screen.jpg')) ?>" alt="Preview Verona" class="hero-image">
                <img src="<?= e(verona_asset('layout/images/landing/hero-dot-effect.svg')) ?>" alt="" class="hero-dots">
            </div>
        </section>

        <section class="metric-grid">
            <article class="metric-card metric-card-blue">
                <div class="metric-content">
                    <span class="metric-label">Total Berita</span>
                    <strong class="metric-value"><?= $metrics['berita'] ?></strong>
                    <span class="metric-note">Seluruh artikel yang sudah tersimpan</span>
                </div>
                <img src="<?= e(verona_asset('demo/images/dashboard/users.svg')) ?>" alt="" class="metric-art">
            </article>

            <article class="metric-card metric-card-orange">
                <div class="metric-content">
                    <span class="metric-label">Kategori</span>
                    <strong class="metric-value"><?= $metrics['kategori'] ?></strong>
                    <span class="metric-note">Rubrik aktif dalam sistem</span>
                </div>
                <img src="<?= e(verona_asset('demo/images/dashboard/locations.svg')) ?>" alt="" class="metric-art">
            </article>

            <article class="metric-card metric-card-green">
                <div class="metric-content">
                    <span class="metric-label">Kontributor</span>
                    <strong class="metric-value"><?= $metrics['pengirim'] ?></strong>
                    <span class="metric-note">Pengirim unik yang pernah menulis</span>
                </div>
                <img src="<?= e(verona_asset('demo/images/dashboard/rate.svg')) ?>" alt="" class="metric-art">
            </article>

            <article class="metric-card metric-card-violet">
                <div class="metric-content">
                    <span class="metric-label">Status Akses</span>
                    <strong class="metric-value"><?= is_logged_in() ? 'Admin' : 'Guest' ?></strong>
                    <span class="metric-note"><?= is_logged_in() ? 'Siap menambah dan mengedit berita' : 'Mode baca publik aktif' ?></span>
                </div>
                <img src="<?= e(verona_asset('demo/images/dashboard/interactions.svg')) ?>" alt="" class="metric-art">
            </article>
        </section>

        <section class="dashboard-grid">
            <div class="surface-card content-panel">
                <div class="panel-header">
                    <div>
                        <span class="section-kicker">Breaking now</span>
                        <h2>Lima berita terbaru</h2>
                    </div>
                    <a href="arsip_berita.php" class="text-link">Lihat semua</a>
                </div>

                <div class="news-stack">
                    <?php if ($latestNewsResult && mysqli_num_rows($latestNewsResult) > 0): ?>
                        <?php while ($hasil = mysqli_fetch_assoc($latestNewsResult)): ?>
                            <article class="news-card">
                                <div class="news-card-top">
                                    <span class="news-badge"><?= e($hasil['nm_kategori']) ?></span>
                                    <span class="news-date"><?= e(format_datetime($hasil['tanggal'])) ?></span>
                                </div>
                                <h3><a href="berita_lengkap.php?id=<?= (int) $hasil['id_berita'] ?>"><?= e($hasil['judul']) ?></a></h3>
                                <p><?= nl2br(e($hasil['headline'])) ?></p>
                                <div class="news-card-bottom">
                                    <span>Oleh <strong><?= e($hasil['pengirim']) ?></strong></span>
                                    <a href="berita_lengkap.php?id=<?= (int) $hasil['id_berita'] ?>" class="text-link">Baca lengkap</a>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3>Belum ada berita</h3>
                            <p>Mulai tambahkan artikel baru agar dashboard ini terisi.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="side-stack">
                <section class="surface-card side-panel">
                    <div class="panel-header">
                        <div>
                            <span class="section-kicker">Quick actions</span>
                            <h2>Aksi cepat</h2>
                        </div>
                    </div>
                    <div class="action-list">
                        <a href="arsip_berita.php" class="action-item">
                            <span class="action-item-title">Buka arsip berita</span>
                            <span class="action-item-meta">Tinjau semua artikel yang sudah terbit</span>
                        </a>
                        <?php if (is_logged_in()): ?>
                            <a href="input_berita.php" class="action-item">
                                <span class="action-item-title">Tambah berita baru</span>
                                <span class="action-item-meta">Masuk ke form editor konten</span>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="action-item">
                                <span class="action-item-title">Login admin</span>
                                <span class="action-item-meta">Masuk untuk mulai mengelola konten</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="surface-card side-panel insight-panel">
                    <div class="panel-header">
                        <div>
                            <span class="section-kicker">Editorial note</span>
                            <h2>Alur kerja</h2>
                        </div>
                    </div>
                    <ul class="timeline-list">
                        <li>
                            <span class="timeline-dot"></span>
                            <div>
                                <strong>Tulis dan review</strong>
                                <p>Buat draft berita dari form admin yang sudah kita amankan.</p>
                            </div>
                        </li>
                        <li>
                            <span class="timeline-dot"></span>
                            <div>
                                <strong>Kelola arsip</strong>
                                <p>Edit atau hapus konten lewat daftar arsip yang lebih jelas.</p>
                            </div>
                        </li>
                        <li>
                            <span class="timeline-dot"></span>
                            <div>
                                <strong>Publikasikan</strong>
                                <p>Halaman depan langsung menampilkan ringkasan lima berita terbaru.</p>
                            </div>
                        </li>
                    </ul>
                </section>
            </aside>
        </section>
    </main>
 </body>
</html>
