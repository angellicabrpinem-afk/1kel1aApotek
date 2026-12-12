<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audio dan Video</title>
    <link rel="stylesheet" href="style.css">
    <style>body{background-image:url('Sunset TPI.jpeg')}</style>
</head>
<body>
<?php include 'nav.php'; ?>
<main>
<h1>CHASING SUNSET</h1>
<p class="sub">Where time slows down and music takes over</p>
<div class="card center">
<div class="media"><video width="320" controls><source src="Sekru sunset.mp4" type="video/mp4"></video></div>
<p><i>"Tidak ada yang abadi dalam diri setiap manusia, tapi kenangan dan ingatan bisa diabadikan."</i></p>
</div>
<div class="card">
<h2 style="color:var(--ac)">Ismi's playlist</h2>
<?php
$lagu = [
    ['Backstreet Boys - Shape Of My Heart', 'Shape Of My Heart.mp3'],
    ['Bruno Mars - Risk It All',            'Risk It All.mp3'],
    ['Tulus - Jatuh Suka',                  'Jatuh Suka.mp3'],
];
foreach ($lagu as $l): ?>
<div class="lagu">
    <b><?= htmlspecialchars($l[0]) ?></b>
    <audio controls><source src="<?= htmlspecialchars($l[1]) ?>" type="audio/mpeg"></audio>
</div>
<?php endforeach; ?>
</div>
</main>
</body>
</html>
