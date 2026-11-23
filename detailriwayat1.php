<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Pasien - GoApotek</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Bootstrap Icons -->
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
    
    /* Card Detail Putih Kontainer */
    .table-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    th { width: 180px; color: #555; vertical-align: top; }

    /* Ukuran gambar sedang & proporsional sesuai standar detail */
    .patient-img-sedang {
      max-width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 8px;
      border: 3px solid #cca8e9;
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
      <a href="dokterpraktek.php">🩺 Dokter Praktek</a>
      <a href="riwayatkunjungan.php" class="active">📅 Riwayat Kunjungan</a>
      <a href="rekammedis.php">📋 Rekam Medis</a>
      <a href="Penjualan.php">🛒 Penjualan</a>
      <a href="user.php">🧑‍🧒‍🧒 User</a>
    </div>

    <a href="laporan.php">📈 Laporan</a>
    <a href="logout.php">🚪 Logout</a>
  </nav>

  <!-- Area Konten Utama -->
  <main class="main-wrapper">
    <div class="container">
      <h2 class="fw-bold mb-4" style="font-size: 16px !important;">Detail Riwayat Pasien</h2>

      <!-- Kotak Putih Utama (Card) -->
      <div class="table-container">
        <div class="row align-items-center">
          
          <!-- Sisi Kiri: Foto Pasien & Tombol Kembali di bawahnya -->
          <div class="col-md-4 text-center mb-3 mb-md-0">
            <img src="aset/pasien1.jpeg" alt="Foto Umar" class="patient-img-sedang shadow-sm mb-4" />
            <div>
              <a href="riwayatkunjungan.php" class="btn btn-secondary w-75">
                <i class="bi bi-arrow-left"></i> Kembali
              </a>
            </div>
          </div>

          <!-- Sisi Kanan: Informasi Detail Riwayat Pasien -->
          <div class="col-md-8">
            <h4 class="mb-3 fw-bold" style="font-size: 14px !important;">La Ode Umar La Maju <span class="badge bg-info text-dark ms-2 fw-normal" style="font-size: 10px;">Pasien Rawat Jalan</span></h4>
            <table class="table table-borderless m-0">
              <tbody>
                <tr><th>Nama Pasien</th><td>: <span class="fw-semibold">La Ode Umar La Maju</span></td></tr>
                <tr><th>Tanggal Kunjungan</th><td>: 1 Juni 2026</td></tr>
                <tr><th>Dokter Pemeriksa</th><td>: Dr. Tirta Mandira Hudhi</td></tr>
                <tr><th>Keluhan</th><td>: Migren 1 Minggu</td></tr>
                <tr><th>Diagnosa</th><td>: Sakit Kepala Sebelah</td></tr>
                <tr><th>Resep Obat</th><td>: <span class="badge bg-secondary px-2 py-1">Decolsin</span></td></tr>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </main>
  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>