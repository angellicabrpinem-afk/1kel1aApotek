<?php
// content.php : file utama yang dibuka di browser.
// Menggabungkan header.php, menu.php, isi halaman, dan footer.php.

$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';
$daftar = ['beranda', 'profil', 'audio', 'about', 'utama'];
if (!in_array($page, $daftar)) {
    $page = 'beranda';
}

$judul = [
    'beranda' => 'Beranda',
    'profil'  => 'Profil',
    'audio'   => 'Audio&Video',
    'about'   => 'About',
    'utama'   => 'Halaman Lending',
];
$title = $judul[$page];
$bg = ($page == 'utama') ? 'white' : 'gold';

include 'header.php';

// menu tidak ditampilkan di halaman lending (utama)
if ($page != 'utama') {
    include 'menu.php';
}

switch ($page) {

    // ================= UTAMA (LANDING) =================
    case 'utama':
?>
<h1 align="center">Selamat Datang di Halaman Lending</h1>
<p align="center">Ini adalah halaman lending yang sederhana.</p>
<p align="center">Klik <a href="content.php?page=beranda">Di sini</a> untuk ke halaman utama</p>
<p align="center">
    <iframe width="560" height="315" src="https://www.youtube.com/embed/1B0g0cp4gCk?si=w27n81D9nGoqqWfd" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</p>
<?php
        break;

    // ================= PROFIL =================
    case 'profil':
        $biodata = [
            'Nama: Dea Veronica ',
            'Hobi: badminton',
            'Makanan favorit: mie ayam',
            'Hewan kesukaan: kucing',
            'Minuman favorit: es capucino',
            'Tinggi: 149',
            'Berat badan: 45',
            'Warna kesukaan: merah',
            'Jenis kelamin: perempuan',
            'Alamat: iman bonjol',
            'Status: belum nikah',
            'Ukuran kaki: 36',
            'Agama: katolik',
            'Umur: 19',
            'Saya anak baik',
        ];
?>
<h2 align="center">Profil</h2>
<p align="center">Selamat datang di halaman profil!</p>
<p align="center"><img src="sar1.jpeg" alt="dea" width="250" height="250"></p>
<table border="1" align="center" width="300" cellpadding="5" cellspacing="1">
    <tr height="50">
        <th>No</th>
        <th>Biodata</th>
    </tr>
    <?php foreach ($biodata as $i => $baris) { ?>
    <tr>
        <td align="center"><?= $i + 1; ?></td>
        <td align="center"><?= $baris; ?></td>
    </tr>
    <?php } ?>
</table>
<?php
        break;

    // ================= AUDIO & VIDEO =================
    case 'audio':
        $lagu = [
            ['judul' => 'lagu raim',    'gambar' => 'iqro.jpeg',          'audio' => 'lagu raim.mpeg'],
            ['judul' => '1000x',        'gambar' => '1000x.jpeg',         'audio' => '1000x.mpeg'],
            ['judul' => 'bahagia lagi', 'gambar' => 'bahagiaa lagi.jpeg', 'audio' => 'bahagia lagi.mpeg'],
        ];
?>
<h2 align="center"><b>Audio&amp;Video</b></h2>
<p align="center">Selamat datang di halaman audio dan video!</p>

<?php foreach ($lagu as $i => $l) { ?>
<p>
    <img src="<?= $l['gambar']; ?>" align="left" alt="<?= $l['judul']; ?>" width="100" height="100">
    <font color="brown"><?= $i + 1; ?>. <?= $l['judul']; ?></font>
    <audio src="<?= $l['audio']; ?>" controls></audio>
</p>
<br><br>
<?php } ?>

<p align="center">
    <video width="500" height="500" controls>
        <source src="videoplayback.mp4" type="video/mp4">
    </video>
</p>

<p align="center">WOW "ANUNYA" DIPASANG SUSUK BIAR LARIS ?! KESAKSIAN PELAKU PESUGIHAN JALATUNDA LC KARAOKE</p>
<table align="center">
    <tr>
        <td width="600">
            <p align="justify"><font color="brown">WOW "ANUNYA" DIPASANG SUSUK BIAR LARIS ?! KESAKSIAN PELAKU PESUGIHAN JALATUNDA LC KARAOKE:
            Kesaksian Teh Tania di tahun 2018 mengalami kejadian mistis ketika bekerja sebagai LC karaoke di Batam yang kala itu selalu sepi pelanggan.
            Melihat kondisi Teh Tania yang memprihatinkan, Rara (samaran) mengajaknya pergi ke Jawa Timur untuk bertemu seorang Mbah juru kunci dan melakukan ritual pemasangan susuk.
            Atas rekomendasi sang Mbah, Teh Tania ditawari untuk memasang "Susuk Jalatunda" dibagian alat vitalnya yang konon susuk tersebut berasal dari peninggalan seorang sinden.
            Apa yang selanjutnya terjadi dengan Teh Tania? tonton video sampai TAMAT !</font></p>
        </td>
    </tr>
</table>
<?php
        break;

    // ================= ABOUT =================
    case 'about':
?>
<h2 align="center"><b>About</b></h2>
<p align="center">Selamat datang di halaman about!</p>
<p align="center">
    <video width="300" height="300" controls>
        <source src="sariyati.mp4" type="video/mp4">
    </video>
</p>
<?php
        break;

    // ================= BERANDA (default) =================
    default:
?>
<h2 align="center">Beranda</h2>
<p align="center">Selamat datang di halaman Beranda!</p>
<p>Langkah hijrah dan perubahan hidup yang dijalani Ruben Onsu belakangan ini terus memantik
   rasa penasaran publik. Namun, di tengah fokusnya menata masa depan,
   Ruben kerap dibuat risih oleh ulah sebagian netizen yang gemar mengulik
   masa lalu serta membanding-bandingkan kehidupannya yang sekarang.</p>
<p align="center"><img src="91374-ruben-onsu.jpg" alt="91374-ruben-onsu" width="250" height="250"></p>
<p align="center"><font color="brown">ruben onsu: EMOH BALIK KE MASA LALU! RUBEN ONSU SEBUT TANGGAPI NETIZEN CUMA BUANG WAKTU</font></p>
<?php
        break;
}

include 'footer.php';