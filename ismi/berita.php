<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Berita Terbaru</title><link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>
<main>
<h1>Berita Terbaru</h1>
<p class="sub news-intro">Lima kabar pilihan Desember 2026 dari bidang lingkungan, transportasi, dan ekonomi. Gambar diambil dari media pemberitaan asalnya.</p>
<?php
$berita = [
 [
  'kategori'=>'Kebencanaan','tanggal'=>'7 Desember 2026','media'=>'Metro TV',
  'judul'=>'Banjir dan Longsor Landa Bener Meriah, 4.489 Jiwa Terdampak',
  'isi'=>[
   'Hujan berintensitas tinggi sejak Jumat (4/12) membuat debit Sungai Krueng Jambo Aye meluap. Pada Minggu (6/12), banjir dan tanah longsor merendam sejumlah gampong di Kabupaten Bener Meriah, Aceh, dan genangan juga terpantau di beberapa kecamatan di Aceh Utara.',
   'Badan Nasional Penanggulangan Bencana (BNPB) mencatat dampaknya di tujuh kecamatan. Warga yang mengungsi masih terus didata oleh BPBD setempat. Kejadian ini mengingatkan kita bahwa kesiapsiagaan dan informasi cuaca yang cepat bisa sangat menentukan keselamatan.'],
  'poin'=>['4.489 jiwa atau 2.131 kepala keluarga terdampak','184 rumah rusak dan 7 jembatan putus','Banjir juga menggenangi sebagian wilayah Aceh Utara'],
  'gambar'=>'https://cdn25.metrotvnews.com/dynamic/content/2026/12/07/KRXCzGEa/a_6b164d721faf9.jpeg?w=720',
  'alt'=>'Banjir dan longsor di Bener Meriah, Aceh',
  'url'=>'https://www.metrotvnews.com/read/KRXCzGEa-banjir-longsor-bener-meriah-bnpb-4-489-jiwa-di-7-kecamatan-terdampak'
 ],
 [
  'kategori'=>'Transportasi','tanggal'=>'7 Desember 2026','media'=>'ANTARA',
  'judul'=>'Kemenhub Sediakan 40 Ribu Tiket Kapal Gratis untuk Libur Nataru',
  'isi'=>[
   'Kementerian Perhubungan menyediakan 40.000 tiket kapal laut gratis bagi masyarakat yang bepergian selama libur Natal 2026 dan Tahun Baru 2027. Program ini dirancang untuk menjangkau 102 ruas pelayaran di berbagai daerah.',
   'Bagi masyarakat kepulauan seperti Papua, Maluku, dan Nusa Tenggara, kapal adalah urat nadi mobilitas. Calon penumpang tetap perlu mengecek jadwal, rute, dan cara pendaftaran resmi agar tidak ketinggalan kuota.'],
  'poin'=>['40.000 tiket gratis, 102 ruas pelayaran','Berlaku untuk libur Natal dan Tahun Baru','Ada pula diskon tiket kapal Pelni 30 persen'],
  'gambar'=>'https://cdn.antaranews.com/cache/1200x800/2026/03/14/pemberangkatan-mudik-kapal-laut-gratis-di-kendari-2751822.jpg',
  'alt'=>'Pemberangkatan mudik kapal laut gratis di Kendari',
  'url'=>'https://www.antaranews.com/berita/5903799/kemenhub-sediakan-40-ribu-tiket-kapal-gratis-ini-cara-daftarnya'
 ],
 [
  'kategori'=>'Transportasi','tanggal'=>'7 Desember 2026','media'=>'ANTARA',
  'judul'=>'Kapasitas Angkut KRL Lintas Cikarang Mulai Dioptimalkan',
  'isi'=>[
   'Mulai Senin (7/12), PT Kereta Api Indonesia mengoperasikan seluruh KRL Commuter Line Cikarang dengan formasi 12 kereta pada keberangkatan pagi. Sore harinya, dua perjalanan diperpanjang dari Stasiun Manggarai hingga Cikarang.',
   'Langkah ini diambil setelah banyak penumpang mengeluhkan kepadatan sejak berlakunya jadwal perjalanan kereta api (Gapeka) baru. KAI juga menyiapkan langkah jangka menengah untuk menambah sarana demi mengakomodasi peningkatan mobilitas masyarakat.'],
  'poin'=>['Rangkaian 12 kereta untuk perjalanan pagi','Dua perjalanan sore Manggarai–Cikarang','Dipicu keluhan kepadatan penumpang'],
  'gambar'=>'https://cdn.antaranews.com/cache/1200x800/2026/12/07/KAI-tambah-kapasitas-angkut-KRL-lintas-Cikarang-071226-ryl-4.jpg',
  'alt'=>'Penumpang KRL Commuter Line Cikarang',
  'url'=>'https://www.antaranews.com/foto/5903311/antisipasi-peningkatan-mobilitas-masyarakat-kapasitas-angkut-krl-lintas-cikarang-mulai-dioptimalkan'
 ],
 [
  'kategori'=>'Ekonomi','tanggal'=>'4 Desember 2026','media'=>'ANTARA',
  'judul'=>'61 Koperasi Merah Putih di Maluku Utara Dipercepat Verifikasinya',
  'isi'=>[
   'Pemerintah Provinsi Maluku Utara mempercepat verifikasi dan validasi 61 Koperasi Desa/Kelurahan Merah Putih (KDKMP) yang telah selesai dibangun hingga 1 Desember 2026. Tujuannya agar koperasi-koperasi itu segera bisa beroperasi melayani warga.',
   'Secara kelembagaan, terdapat sekitar 1.185 KDKMP yang tersebar di seluruh Maluku Utara. Verifikasi menjadi tahap penting untuk memastikan kesiapan koperasi sebelum benar-benar menggerakkan ekonomi di tingkat desa dan kelurahan.'],
  'poin'=>['61 koperasi rampung dibangun per 1 Desember','Sekitar 1.185 KDKMP di Maluku Utara','Tujuan: segera beroperasi'],
  'gambar'=>'https://cdn.antaranews.com/cache/1200x800/2026/12/04/IMG_5868.jpeg',
  'alt'=>'Koperasi Desa/Kelurahan Merah Putih di Maluku Utara',
  'url'=>'https://www.antaranews.com/berita/5899507/pemprov-percepat-verifikasi-61-kdkmp-di-malut'
 ],
 [
  'kategori'=>'Lingkungan','tanggal'=>'6 Desember 2026','media'=>'ANTARA',
  'judul'=>'PLN Tanam 3.200 Bibit Pohon di Lahan Bekas Karhutla Ketapang',
  'isi'=>[
   'Lewat Program Roots of Energy 2026, PLN UID Kalimantan Barat bersama pemerintah daerah menanam 3.200 bibit pohon di lahan bekas kebakaran hutan dan lahan di Kabupaten Ketapang. Bibit dibagikan ke empat desa dengan total area tanam 30,55 hektare.',
   'Menanam hanyalah awal. Bibit butuh perawatan berkelanjutan dan keterlibatan warga agar tumbuh dan memulihkan fungsi kawasan, sekaligus mencegah kebakaran terulang.'],
  'poin'=>['3.200 bibit pohon di 4 desa','Area tanam seluas 30,55 hektare','Program Roots of Energy 2026'],
  'gambar'=>'https://cdn.antaranews.com/cache/1200x800/2026/12/06/1002503455.jpg',
  'alt'=>'Penanaman bibit pohon di lahan bekas karhutla Ketapang',
  'url'=>'https://www.antaranews.com/berita/5902099/pln-tanam-3200-bibit-pohon-pada-lahan-bekas-karhutla-di-kalbar'
 ],
];
function kartu($b,$i,$feat=false){ ?>
<article class="news-card<?= $feat?' news-feature':'' ?>">
 <div class="news-img">
  <span class="news-tag"><?= htmlspecialchars($b['kategori']) ?></span>
  <img src="<?= htmlspecialchars($b['gambar']) ?>" alt="<?= htmlspecialchars($b['alt']) ?>" loading="<?= $feat?'eager':'lazy' ?>" referrerpolicy="no-referrer" onerror="this.style.display='none'">
 </div>
 <div class="news-content">
  <div class="news-meta"><span class="news-number"><?= $i+1 ?></span><b><?= htmlspecialchars($b['media']) ?></b><span>•</span><?= htmlspecialchars($b['tanggal']) ?></div>
  <h3><?= htmlspecialchars($b['judul']) ?></h3>
  <?php foreach ($b['isi'] as $p): ?><p><?= htmlspecialchars($p) ?></p><?php endforeach; ?>
  <ul class="news-points"><?php foreach ($b['poin'] as $t): ?><li><?= htmlspecialchars($t) ?></li><?php endforeach; ?></ul>
  <a class="read-more" href="<?= htmlspecialchars($b['url']) ?>" target="_blank" rel="noopener">Baca selengkapnya di <?= htmlspecialchars($b['media']) ?> ↗</a>
 </div>
</article>
<?php }
kartu($berita[0],0,true);
?>
<div class="berita">
<?php for ($i=1;$i<count($berita);$i++) kartu($berita[$i],$i); ?>
</div>
<p class="sub news-note">Foto dan data berasal dari media pemberitaan yang tertaut pada tiap kartu. Hak cipta gambar milik masing-masing media.</p>
</main>
</body></html>
