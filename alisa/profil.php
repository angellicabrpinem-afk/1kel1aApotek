<?php include 'komponen/header.php'; include 'komponen/menu.php'; include 'data/anggota.php'; ?>
<main>
    <h1 class="judul" align="center">PROFIL</h1>
    <p class="subjudul" align="center">Biodata pribadi</p>
    <?php foreach ($anggota as $a): ?>
    <section class="anggota">
        <div class="card" align="center">
            <img class="foto-profil" src="<?= htmlspecialchars($a['foto']) ?>" alt="Foto <?= htmlspecialchars($a['nama']) ?>">
            <h2><?= htmlspecialchars($a['nama']) ?></h2>
        </div>
        <br>
        <table class="info">
            <?php $no = 1; foreach ($a['biodata'] as $k => $v): ?>
            <tr><td><?= $no++ ?>. <?= htmlspecialchars($k) ?></td><td><?= htmlspecialchars($v) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </section>
    <?php endforeach; ?>
</main>
<?php include 'komponen/footer.php'; ?>
