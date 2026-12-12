<?php
$menu = ['beranda.php'=>'Beranda','profil.php'=>'Profil','audio_video.php'=>'Audio dan Video','galeri.php'=>'Galeri','berita.php'=>'Berita','about.php'=>'About','../landing.php'=>'Pilih Anggota'];
$aktif = basename($_SERVER['PHP_SELF']);
if ($aktif === 'berita_detail.php') $aktif = 'berita.php';
?>
<nav>
<?php foreach ($menu as $file => $label): ?>
    <a href="<?= $file ?>" class="<?= $aktif === $file ? 'aktif' : '' ?>"><?= $label ?></a>
<?php endforeach; ?>
</nav>
