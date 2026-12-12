<?php
include 'data/anggota.php';
$youtube_id = $anggota[0]['youtube_id'];
include 'komponen/header.php'; include 'komponen/menu.php';
?>
<main>
    <h1 class="judul" align="center">ABOUT</h1>
    
    <p class="subjudul" align="center">Halo, saya Alisa, mahasiswa D3 Manajemen Informatika kelas 1A (NIM 16325020). Website ini dibuat sebagai tugas praktikum Desain Web.</p>
    <div class="video" align="center">
        <h2>Video Perkenalan Diri</h2>
        <div class="video-wrap">
            <iframe src="https://www.youtube.com/embed/<?= $youtube_id ?>" title="Video perkenalan <?= htmlspecialchars($anggota[0]['nama']) ?>" frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
        <p>Link: <a href="https://youtu.be/<?= $youtube_id ?>" target="_blank" rel="noopener">https://youtu.be/<?= $youtube_id ?></a></p>
    </div>
    <br>
    <table class="kotak" align="center">
    <tr><td>
        <h2 align="center">Transkrip Video Perkenalan</h2>
        <p class="teks-about" style="text-align:justify">
        Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan nama saya Alisa, NIM 16325020, kelas 1A, jurusan D3 Manajemen Informatika. Ini video perkenalan saya untuk tugas desain web. Di video ini ada teman-teman dan kakak-kakak saya yang ikut menyapa. Terima kasih sudah menonton. Wa'alaikumsalam warahmatullahi wabarakatuh.
        </p>
    </td></tr>
    </table>
    <br>
</main>
<?php include 'komponen/footer.php'; ?>
