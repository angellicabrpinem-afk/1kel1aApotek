<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Dokter - GoApotek</title>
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
    .sidebar { position: fixed; top: 0; left: 0; width: 200px; height: 100vh; background-color: #cca8e9; padding: 20px 10px; z-index: 1000; }
    .sidebar a { display: block; padding: 10px 15px; text-decoration: none; color: #333; font-weight: 500; }
    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.4); border-radius: 5px; }
    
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
    .container { max-width: 1140px; width: 100%; }
    
    /* Card Detail */
    .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 10px; background-color: #ffffff; }
    th { width: 180px; color: #555; vertical-align: top; }

    /* Ukuran gambar sedang & proporsional sesuai standar detail */
    .img-dokter-sedang {
      max-width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 8px;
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
      <h2 class="fw-bold mb-4" style="font-size: 16px !important;">Detail Dokter</h2>
      
      <div class="card p-4">
        <div class="row align-items-center">
          
          <!-- Sisi Kiri: Foto Dokter & Tombol Kembali di bawahnya -->
          <div class="col-md-4 text-center mb-3 mb-md-0">
            <img src="aset/dokter2.jpg" alt="Dr. Arini Asri" class="img-dokter-sedang shadow-sm mb-4">
            <div>
              <a href="dokterpraktek.php" class="btn btn-secondary w-75">🔙 Kembali</a>
            </div>
          </div>
          
          <!-- Sisi Kanan: Informasi Detail Dokter -->
          <div class="col-md-8">
            <h4 class="mb-3 fw-bold" style="font-size: 14px !important;">Dr. Arini Asri, Sp.OG</h4>
            <table class="table table-borderless m-0">
              <tbody>
                <tr><th>ID Dokter</th><td>: DR00184</td></tr>
                <tr><th>Spesialis</th><td>: Obstetri dan Ginekologi (Kandungan)</td></tr>
                <tr><th>Jadwal Praktek</th><td>: Selasa & Kamis, 10.00 - 16.00</td></tr>
                <tr><th>Pengalaman</th><td>: &gt; 10 tahun menangani ibu hamil &amp; persalinan</td></tr>
                <tr><th>Pendidikan</th><td>: Fakultas Kedokteran Universitas Indonesia (UI)</td></tr>
                <tr><th>Status</th><td>: <span class="badge bg-success">Aktif</span></td></tr>
                <tr><th>Kontak</th><td>: 0823-9918-3456</td></tr>
                <tr><th>Email</th><td>: Arinirafiqoh@gmail.com</td></tr>
              </tbody>
            </table>
          </div>
          
        </div>
      </div>
    </div>
  </main>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>