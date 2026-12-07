<?php
// header.php : bagian kepala halaman
// variabel $title dan $bg diisi dari tiap halaman sebelum include header.php
if (!isset($title)) { $title = 'Halaman'; }
if (!isset($bg))    { $bg = 'gold'; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <style>
        a {
            text-decoration: none;
            color: gold;
        }
    </style>
</head>
<body bgcolor="<?= $bg; ?>">