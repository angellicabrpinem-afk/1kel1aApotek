<?php include 'komponen/header.php'; include 'komponen/menu.php'; include 'data/berita.php'; ?>
<main>
    <h1 class="judul" align="center">BERITA</h1>
    <p class="subjudul" align="center">Lima berita terkini dari lima kategori berbeda</p>
    <div class="berita-grid">
    <?php foreach ($berita as $id => $b): ?>
        <article class="berita-card">
            <a href="berita_detail.php?id=<?= $id ?>"><img src="<?= htmlspecialchars($b['gambar']) ?>" alt="<?= htmlspecialchars($b['judul']) ?>"></a>
            <div class="isi">
                <span class="badge"><?= htmlspecialchars($b['kategori']) ?></span>
                <h3><a href="berita_detail.php?id=<?= $id ?>"><?= htmlspecialchars($b['judul']) ?></a></h3>
                <p><?= htmlspecialchars($b['cuplikan']) ?></p>
                <p class="sumber">Sumber: <a href="<?= htmlspecialchars($b['url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($b['sumber']) ?></a></p>
            </div>
        </article>
    <?php endforeach; ?>
    </div>
</main>
<?php include 'komponen/footer.php'; ?>
