<?php
include 'data/berita.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!isset($berita[$id])) { http_response_code(404); }
include 'komponen/header.php'; include 'komponen/menu.php';
?>
<main>
<?php if (!isset($berita[$id])): ?>
    <h1 class="judul" align="center">Berita tidak ditemukan</h1>
    <p align="center"><a href="berita.php">&larr; Kembali ke Berita</a></p>
<?php else: $b = $berita[$id]; ?>
    <article class="detail">
        <span class="badge"><?= htmlspecialchars($b['kategori']) ?></span>
        <h1><?= htmlspecialchars($b['judul']) ?></h1>
        <p><small><?= htmlspecialchars($b['tanggal']) ?> &bull; <?= htmlspecialchars($b['sumber']) ?></small></p>
        <img src="<?= htmlspecialchars($b['gambar']) ?>" alt="<?= htmlspecialchars($b['judul']) ?>">
        <?php foreach (explode("\n\n", $b['isi']) as $par): ?>
        <p><?= htmlspecialchars($par) ?></p>
        <?php endforeach; ?>
        <p class="sumber">Sumber: <a href="<?= htmlspecialchars($b['url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($b['sumber']) ?> &ndash; baca berita lengkap</a></p>
        <p><a href="berita.php">&larr; Kembali ke Berita</a></p>
    </article>
<?php endif; ?>
</main>
<?php include 'komponen/footer.php'; ?>
