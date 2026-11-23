<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Obat - GoApotek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
  
  <style>
    /* Dasar */
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    /* Mengunci agar tidak bisa ditarik/scroll */
    overflow: hidden;
    /* Mencegah pergerakan pada perangkat mobile */
    touch-action: none;
    /* Properti dasar Anda */
    background-color: #e0f7fa;
    font-size: 12px;
}
    
    /* Sidebar - Menetap Stabil di Kiri */
    .sidebar { 
      position: fixed; 
      top: 0; 
      left: 0; 
      width: 200px; 
      height: 100vh; 
      background-color: #cca8e9; 
      padding: 20px 10px; 
      z-index: 1000; 
    }
    
    .sidebar a { 
      display: block; 
      padding: 10px 15px; 
      text-decoration: none; 
      color: #333; 
      font-weight: 500; 
    }
    
    .sidebar a:hover, .sidebar a.active { 
      background: rgba(255,255,255,0.4); 
      border-radius: 5px; 
    }
    
    .submenu-box {
      padding-left: 15px; 
      background: rgba(0,0,0,0.05); 
      border-radius: 4px;
    }
    
      .submenu-box a {
      padding: 6px 10px !important; 
      margin: 0 6px 3px 6px !important; /* Memberikan jarak kiri-kanan agar kotaknya di tengah */
      font-size: 11px !important;   
      font-weight: 500 !important;
      text-decoration: none !important;
      color: #333 !important;
      display: block !important;
      border-radius: 5px;
    }

    .submenu-box a:hover, .submenu-box a.active {
      background: rgba(255,255,255,0.5); 
    }
    /* Layout Utama Kanan - Mengunci pergeseran layout */
    .main-wrapper { 
      margin-left: 200px; 
      padding: 20px; 
      box-sizing: border-box;
    }
    
    .container { 
      max-width: 1140px; 
      width: 100%;
    }
    
    /* Card Detail */
    .card { 
      border: none; 
      box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
      border-radius: 10px; 
    }
    
    th { 
      width: 150px; 
      color: #555; 
    }

   /* Ukuran gambar diperkecil agar lebih proporsional */
  .img-obat-sedang {
    max-width: 120px; /* Sebelumnya 180px */
    height: 120px;    /* Sebelumnya 180px */
    object-fit: cover;
    border-radius: 8px;
    display: block;
    margin: 0 auto;   /* Memastikan gambar tetap di tengah kolom */
  }

     /* Memberi jarak pada kotak submenu */
    .submenu-box {
      padding-left: 15px; 
      padding-top: 5px;    
      padding-bottom: 10px; 
      background: rgba(0,0,0,0.05); 
      border-radius: 4px;
      margin-bottom: 10px;  
      margin-top: 5px;      
    }

    /* Mengatur jarak antar link di dalam submenu */
    .submenu-box a {
      padding: 6px 10px !important; 
      margin-bottom: 2px;          
      font-size: 11px !important;   
    }
  </style>
</head>
<body>

  <!-- Sidebar - Desain Konsisten GoApotek -->
  <nav class="sidebar">
     <a href="#" class="fw-bold mb-2 d-block" style="pointer-events: none; font-size: 20px;">🍀 GoApotek</a>
    <a href="beranda.php">🏠 Beranda</a>
    
    <a href="#subMenuData" data-bs-toggle="collapse" class="d-flex justify-content-between align-items-center" aria-expanded="true">
      <span>📁 Data</span><i class="bi bi-chevron-down"></i>
    </a>
    
    <div class="collapse show submenu-box" id="subMenuData">
      <a href="dataobat.php" class="active">💊 Data Obat</a>
      <a href="dokterpraktek.php">🩺 Dokter Praktek</a>
      <a href="riwayatkunjungan.php">📅 Riwayat Kunjungan</a>
      <a href="rekammedis.php">📋 Rekam Medis</a>
      <a href="Penjualan.php">🛒 Penjualan</a>
      <a href="user.php">🧑‍🧒‍🧒 User</a>
    </div>

    <a href="laporan.php">📈 Laporan</a>
    <a href="logout.php">🚪 Logout</a>
  </nav>

  <!-- Konten Utama Halaman -->
  <main class="main-wrapper">
    <div class="container">
      <h2 class="fw-bold mb-4" style="font-size: 16px !important;">Detail Obat</h2>
      
      <div class="card p-4">
        <div class="row align-items-center">
        <!-- Ubah bagian ini di dalam HTML -->
       <div class="col-md-3 text-center mb-3 mb-md-0" style="padding-top: 10px;">
       <img src="aset/obat1.jpg" alt="Paracetamol" class="img-obat-sedang shadow-sm">
       </div>
          
          <!-- Informasi Obat -->
          <div class="col-md-9">
            <table class="table table-borderless m-0">
              <tbody>
                <tr><th>Nama Obat</th><td>: Paracetamol</td></tr>
                <tr><th>Golongan</th><td>: Obat Bebas</td></tr>
                <tr><th>Bentuk</th><td>: Tablet</td></tr>
                <tr><th>Stok</th><td>: <span class="badge bg-success">100</span></td></tr>
                <tr><th>Harga</th><td>: Rp 4.000</td></tr>
                <tr><th>Expired</th><td>: 2027-05-14</td></tr>
                <tr><th>Manfaat</th><td>: Meredakan demam dan nyeri ringan-sedang.</td></tr>
                <tr><th>Dosis</th><td>: Dewasa: 500-1000 mg (3-4x sehari).</td></tr>
                <tr><th>Aturan Pakai</th><td>: Diminum setelah makan.</td></tr>
              </tbody>
            </table>
            <div class="mt-4">
              <a href="dataobat.php" class="btn btn-secondary">🔙 Kembali</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>