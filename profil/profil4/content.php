<?php
// content.php : file utama Profil 4 (Adrana - 16325014 - 2A)
// File asli yang dikirim hanya berisi folder modules/, jadi halaman pembungkus ini
// dibuat agar modul biodata, konten, audio, dan kontak bisa tampil.
// TODO: lengkapi data di bawah ini dengan data asli Adrana.
$profil = [
    "nama"          => "Adrana",
    "foto"          => "media/foto.jpg",   // taruh foto di profil/profil4/media/
    "telepon"       => "-",
    "foto_favorit"  => [
        // ["media/foto1.jpg", "Keterangan foto"],
    ],
    "video_favorit" => [
        // ["media/video1.mp4", "Keterangan video"],
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Adrana</title>
</head>
<body>

<h1 align="center">Website Profil Adrana</h1>
<p align="center">==============================</p>

<?php
include "modules/biodata.php";
include "modules/konten.php";
include "modules/audio.php";
include "modules/kontak.php";
?>

<p align="center">==============================</p>
<h3 align="center">Adrana | NIM 16325014 | Kelas 2A</h3>

</body>
</html>
