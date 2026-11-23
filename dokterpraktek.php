<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dokter Praktek - GoApotek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  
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
    
    /* Penyeimbang struktur baris Bootstrap agar tidak memicu scrollbar */
    .row {
      margin-right: 0px;
      margin-left: 0px;
    }
    
    /* Card Dokter */
    .card { 
      border: none; 
      box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
      transition: 0.3s; 
    }
    
    .card:hover { 
      transform: translateY(-5px); 
      box-shadow: 0 8px 12px rgba(0,0,0,0.15); 
    }
    
    .card-img-top {
      height: 200px;
      object-fit: cover;
      object-position: 20% 0%; 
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
      <a href="dataobat.php">💊 Data Obat</a>
      <a href="dokterpraktek.php" class="active">🩺 Dokter Praktek</a>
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
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0" style="font-size: 16px !important;">Dokter Praktek</h2>
        <a href="tambahdokter.php" class="btn btn-primary">+ Tambah Dokter</a>
      </div>
      
      <div class="row g-4">
        <!-- Dokter 1 -->
        <div class="col-md-4 mb-3">
          <div class="card h-100">
            <img src="aset/dokter2.jpg" class="card-img-top" alt="dr. Arini">
            <div class="card-body">
              <h6 class="card-title fw-bold">dr. Arini Asri, Sp.OG</h6>
              <p class="card-text">Spesialis: Kandungan</p>
              <a href="detaildokter2.php" class="btn btn-sm btn-success">Detail</a>
            </div>
          </div>
        </div>
        
        <!-- Dokter 2 -->
        <div class="col-md-4 mb-3">
          <div class="card h-100">
            <img src="aset/tirta.webp" class="card-img-top" alt="Dr.Tirta">
            <div class="card-body">
              <h6 class="card-title fw-bold">Dr.Tirta Mandira Hudhi</h6>
              <p class="card-text">Spesialis: Umum</p>
              <a href="detaildokter3.php" class="btn btn-sm btn-success">Detail</a>
            </div>
          </div>
        </div>
        
        <!-- Dokter 3 -->
        <div class="col-md-4 mb-3">
          <div class="card h-100">
            <img src="aset/dokter4crop.jpg" class="card-img-top" alt="dr. Amira">
            <div class="card-body">
              <h6 class="card-title fw-bold">dr. Amira, Sp.OG</h6>
              <p class="card-text">Spesialis: Kulit</p>
              <a href="detaildokter.php" class="btn btn-sm btn-success">Detail</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>