<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Galeri | Ismi</title><link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>
<main class="galeri-wrap">
<h1>Galeri Kenangan</h1>
<p class="sub">Potongan cerita, momen berharga, dan perjalanan yang selalu ingin dikenang. Klik foto untuk memperbesar.</p>
<?php
// Judul & kategori foto. Urutan mengikuti nama file 01.jpg, 02.jpg, dst.
// Tambah foto baru? Cukup taruh di folder galeri/ (jpg/jpeg/png/webp), otomatis muncul.
$info = [
 '01.jpg'=>['Bersama Ibu','Keluarga'],
 '02.jpg'=>['Hari yang Dinanti','Keluarga'],
 '03.jpg'=>['Juara I, Musabaqah Putri','Prestasi'],
 '04.jpg'=>['Kemenangan Bersama Tim','Prestasi'],
 '05.jpg'=>['Ngopi Bareng Almamater','Kampus'],
 '06.jpg'=>['Donat dan Tawa','Kampus'],
 '07.jpg'=>['Wisuda Diploma 2026','Persahabatan'],
 '08.jpg'=>['Santai di Sela Kegiatan','Persahabatan'],
 '09.jpg'=>['Satu Jaket, Satu Cerita','Kampus'],
 '10.jpg'=>['Malam Penuh Syukur','Kebersamaan'],
 '11.jpg'=>['Biru yang Kubanggakan','Potret'],
 '12.jpg'=>['Selamat Ulang Tahun','Perayaan'],
 '13.jpg'=>['Dermaga dan Langit Biru','Perjalanan'],
];
$foto = glob('galeri/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
sort($foto);
?>
<div class="grid">
<?php foreach ($foto as $i => $f):
  $nama = basename($f);
  [$judul,$kat] = $info[$nama] ?? ['Momen berharga '.($i+1),'Kenangan'];
?>
<a class="gallery-item" href="<?= htmlspecialchars($f) ?>" data-caption="<?= htmlspecialchars($judul) ?>" data-cat="<?= htmlspecialchars($kat) ?>">
  <img src="<?= htmlspecialchars($f) ?>" alt="<?= htmlspecialchars($judul) ?>" loading="lazy">
  <span class="cap"><small><?= htmlspecialchars($kat) ?></small><?= htmlspecialchars($judul) ?></span>
</a>
<?php endforeach; ?>
</div>
</main>
<div class="lightbox" id="lightbox" aria-modal="true" role="dialog" aria-label="Tampilan foto besar">
<button class="lightbox-close" type="button" aria-label="Tutup">&times;</button>
<button class="lightbox-prev" type="button" aria-label="Foto sebelumnya">&#8249;</button>
<button class="lightbox-next" type="button" aria-label="Foto berikutnya">&#8250;</button>
<img src="" alt="Foto diperbesar" id="lightbox-image">
<div class="lightbox-caption" id="lightbox-caption"></div>
</div>
<script>
const items=[...document.querySelectorAll('.gallery-item')];
const lb=document.getElementById('lightbox'),img=document.getElementById('lightbox-image'),cap=document.getElementById('lightbox-caption');
let cur=0;
function show(n){
 cur=(n+items.length)%items.length;const it=items[cur];
 img.src=it.href;img.alt=it.dataset.caption;
 cap.innerHTML='';cap.append(it.dataset.caption);
 const s=document.createElement('small');s.textContent=it.dataset.cat+'  •  '+(cur+1)+' / '+items.length;cap.append(s);
}
function openLb(n){show(n);lb.classList.add('open');document.body.style.overflow='hidden';}
function closeLb(){lb.classList.remove('open');img.src='';document.body.style.overflow='';}
items.forEach((it,i)=>it.addEventListener('click',e=>{e.preventDefault();openLb(i);}));
lb.querySelector('.lightbox-close').onclick=closeLb;
lb.querySelector('.lightbox-prev').onclick=e=>{e.stopPropagation();show(cur-1);};
lb.querySelector('.lightbox-next').onclick=e=>{e.stopPropagation();show(cur+1);};
lb.addEventListener('click',e=>{if(e.target===lb)closeLb();});
document.addEventListener('keydown',e=>{
 if(!lb.classList.contains('open'))return;
 if(e.key==='Escape')closeLb();
 if(e.key==='ArrowLeft')show(cur-1);
 if(e.key==='ArrowRight')show(cur+1);
});
let x0=null;
lb.addEventListener('touchstart',e=>{x0=e.touches[0].clientX;},{passive:true});
lb.addEventListener('touchend',e=>{if(x0===null)return;const d=e.changedTouches[0].clientX-x0;if(Math.abs(d)>50)show(cur+(d<0?1:-1));x0=null;});
</script>
</body></html>
