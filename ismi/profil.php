<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="style.css">
    <style>body{background-image:url('Pink.jpeg')}</style>
</head>
<body>
<?php include 'nav.php'; ?>
<main>
<?php
$data = [
    'Nama Lengkap'         => 'Angellica Br Pinem',
    'Nama Panggilan'       => 'Ismi',
    'Tempat/Tanggal Lahir' => 'Mardinding, 28 Agustus 2007',
    'Asal Daerah'          => 'Sumatera Utara',
    'Alamat'               => 'Jln. kptnapitupuluh',
    'Program Studi'        => 'Manajemen Informatika',
    'Semester'             => '1',
    'Cita-cita'            => 'Penulis',
    'Hobi'                 => 'Memasak & Menulis',
    'Makanan Favorit'      => 'Mie ayam',
    'Minuman Favorit'      => 'Kopi & Matcha',
    'Lagu Favorit'         => 'Indie Pop/Folk',
    'Warna Favorit'        => 'Coklat, Biru & Hitam',
    'Media Sosial'         => '@sylorest',
    'Motivasi Hidup'       => '"Tetap survive untuk hal-hal yang menyakitkan"',
];
?>
<h1>About Me</h1>
<p class="sub">Curated brief of my life</p>
<div class="card profil">
    <div class="foto">
        <img src="Ime.jpg" alt="Angellica Br Pinem">
        <p><b>Angellica Br Pinem</b><br>Mahasiswa</p>
    </div>
    <table class="tbl">
    <?php foreach ($data as $label => $isi): ?>
        <tr><td><?= htmlspecialchars($label) ?></td><td>:</td><td><?= htmlspecialchars($isi) ?></td></tr>
    <?php endforeach; ?>
    </table>
</div>
</main>
</body>
</html>
