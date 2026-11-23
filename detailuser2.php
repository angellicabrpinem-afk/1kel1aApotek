<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Operator 1 - GoApotek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
  
   <style>
    /* Dasar */
    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      touch-action: none;
      background-color: #e0f7fa;
      font-size: 12px;
    }
    
    /* Sidebar Tetap (Sama persis dengan beranda.php) */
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
    
    .sidebar > a { 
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

    /* Kotak Submenu */
    .submenu-box {
      padding: 5px 0 10px 15px; 
      background: rgba(0,0,0,0.05); 
      border-radius: 4px;
      margin: 5px 0 10px 0;      
    }
    
    /* Style Item Submenu */
    .submenu-box a {
      padding: 6px 10px !important; 
      margin: 0 6px 3px 6px !important;         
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
    
    /* Layout Utama */
    .main-wrapper { 
      margin-left: 200px; 
      padding: 20px; 
      width: calc(100vw - 200px); 
    }
    
    /* Konten Admin */
    .operator-main-container { 
      background: white; 
      padding: 25px; 
      border-radius: 10px; 
      box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
      max-width: 900px; 
    }
    
    .photo-section img { 
      width: 100%; 
      height: 250px; 
      object-fit: contain; 
      background: #f8f9fa; 
      border-radius: 8px; 
    }
    
    .tugas-list { 
      list-style-type: none; 
      padding-left: 0; 
      margin-bottom: 0; 
    }
  </style>
</head>
<body>

  <!-- Sidebar (Struktur & Ukuran Asli) -->
  <nav class="sidebar">
     <a href="#" class="fw-bold mb-2 d-block" style="pointer-events: none; font-size: 20px;">🍀 GoApotek</a>
    <a href="beranda.php">🏠 Beranda</a>
    
    <a href="#subMenuData" data-bs-toggle="collapse" class="d-flex justify-content-between align-items-center">
      <span>📁 Data</span>
      <i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
    </a>
    
    <div class="collapse show submenu-box" id="subMenuData">
      <a href="dataobat.php">💊 Data Obat</a>
      <a href="dokterpraktek.php">🩺 Dokter Praktek</a>
      <a href="riwayatkunjungan.php">📅 Riwayat Kunjungan</a>
      <a href="rekammedis.php">📋 Rekam Medis</a>
      <a href="Penjualan.php">🛒 Penjualan</a>
      <a href="user.php" class="active">🧑‍🧒‍🧒 User</a>
    </div>

    <a href="laporan.php">📈 Laporan</a>
    <a href="logout.php">🚪 Logout</a>
  </nav>

  <main class="main-wrapper">
    <div class="container-fluid">
    <h2 class="fw-bold mb-4" style="font-size: 16px !important;">Operator 1</h2>
      <div class="operator-main-container">
        <div class="row g-4">
          <div class="col-md-4">
            <div class="photo-section">
              <img src="aset/Anggota1.jpeg" alt="Foto Anggota">
            </div>
          </div>
          <div class="col-md-8">
            <table class="table table-borderless">
              <tr>
                <td class="fw-bold" style="width: 150px;">Nama Operator</td>
                <td>: <span class="fw-bold">Angellica Br Pinem</span></td>
              </tr>
              <tr>
                <td class="fw-bold">NIM</td>
                <td>: 16325009</td>
              </tr>
              <tr>
                <td class="fw-bold">Jurusan</td>
                <td>: Manajemen Informatika</td>
              </tr>
              <tr>
                <td class="fw-bold">Alamat</td>
                <td>: Jln. kptnapitupuluh</td>
              </tr>
              <tr>
                <td class="fw-bold">Kontak</td>
                <td>: 0821-9804-9494</td>
              </tr>
            </table>
            <div class="mt-4">
              <a href="user.php" class="btn btn-secondary btn-sm">← Kembali</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>