<section id="konten">
    <h2>Konten</h2>

    <h3>Foto</h3>
    <div class="galeri">
        <?php foreach ($profil['foto_favorit'] as $f): ?>
            <figure>
                <img src="<?= htmlspecialchars($f[0]) ?>" alt="<?= htmlspecialchars($f[1]) ?>">
                <figcaption><?= htmlspecialchars($f[1]) ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>

    <h3>Video</h3>
    <?php foreach ($profil['video_favorit'] as $v): ?>
        <div class="media">
            <video controls>
                <source src="<?= htmlspecialchars($v[0]) ?>" type="video/mp4">
                Browser kamu tidak mendukung video.
            </video>
            <p><?= htmlspecialchars($v[1]) ?></p>
        </div>
    <?php endforeach; ?>
</section>
