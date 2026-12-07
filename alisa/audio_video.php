<?php
// Daftar lagu: file => judul. Ganti judul sesuai lagu aslinya.
$penyanyi = 'Tulus';
$lagu = [
  'assets/audio/haikal.mp3' => 'Lagu 1',
  'assets/audio/umar.mp3'   => 'Lagu 2',
  'assets/audio/viol.mp3'   => 'Lagu 3',
];
include 'komponen/header.php'; include 'komponen/menu.php';
?>
<main>
    <h1 class="judul" align="center">Audio dan Video</h1>
    <div class="video" align="center">
        <h2>Maruko-chan di YouTube</h2>
        <div class="video-wrap">
            <iframe src="https://www.youtube.com/embed/pEPKh4kavJg" title="Maruko-chan di YouTube" frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
        <p><a href="https://youtu.be/pEPKh4kavJg" target="_blank" rel="noopener">Tonton Maruko-chan di YouTube</a></p>

        <h2>Video Dokumentasi Hidup</h2>
        <video width="320" height="240" controls><source src="assets/video/muhlis.mp4" type="video/mp4">Browser Anda tidak mendukung elemen video.</video>
        <p>Perjalanan seru bersama teman yang ingin saya jadikan kenangan.</p>

        <h2>Audio Kisah Hidup</h2>
        <p><i>Penyanyi: <?= htmlspecialchars($penyanyi) ?></i></p>
        <?php foreach ($lagu as $file => $judul_lagu): ?>
        <p><b><?= htmlspecialchars($judul_lagu) ?></b><br><audio src="<?= $file ?>" controls></audio></p>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'komponen/footer.php'; ?>
