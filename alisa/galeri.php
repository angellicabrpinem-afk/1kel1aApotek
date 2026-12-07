<?php include 'komponen/header.php'; include 'komponen/menu.php'; ?>
<main>
    <h1 class="judul" align="center">GALERI</h1>
    <p class="subjudul" align="center">Kebersamaan bersama keluarga dan teman (16 foto, orientasi landscape).</p>
    <div class="galeri-grid">
    <?php for ($i = 1; $i <= 16; $i++): $f = sprintf('assets/galeri/foto%02d.jpg', $i); ?>
        <a href="<?= $f ?>" class="galeri-item"><img src="<?= $f ?>" alt="Foto kebersamaan <?= $i ?>" loading="lazy"></a>
    <?php endfor; ?>
    </div>
    <dialog class="galeri-lightbox" id="galeri-lightbox" aria-label="Tampilan foto galeri">
        <button class="lightbox-close" type="button" data-action="close" aria-label="Tutup foto">&times;</button>
        <button class="lightbox-nav lightbox-prev" type="button" data-action="previous" aria-label="Foto sebelumnya">&lsaquo;</button>
        <img src="" alt="">
        <button class="lightbox-nav lightbox-next" type="button" data-action="next" aria-label="Foto berikutnya">&rsaquo;</button>
        <p class="lightbox-counter" aria-live="polite"></p>
    </dialog>
</main>
<script src="assets/js/galeri.js" defer></script>
<?php include 'komponen/footer.php'; ?>
