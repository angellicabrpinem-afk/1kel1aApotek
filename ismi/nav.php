<?php
// Menu navigasi bersama.
$menu = [
    'landing.php' => 'Awal',
    'beranda.php' => 'Beranda',
    'berita.php'  => 'Berita',
    'galeri.php'  => 'Galeri',
    'profil.php'  => 'Profil',
    'audio.php'   => 'Audio & Video',
    'about.php'   => 'About',
    '../landing.php' => 'Pilih Anggota',
];
$aktif = basename($_SERVER['PHP_SELF']);
?>
<header class="site-brand">
    <p class="brand-kicker">Personal journal · 2026</p>
    <h2>Ruang Cerita Ismi</h2>
    <p class="brand-sub">A little archive of moments, thoughts &amp; growing</p>
</header>
<nav class="menu">
<?php foreach ($menu as $file => $label): ?>
    <a href="<?= $file ?>"<?= $aktif === $file ? ' class="aktif"' : '' ?>><?= $label ?></a>
<?php endforeach; ?>
</nav>
