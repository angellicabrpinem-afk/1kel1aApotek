<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Obat - GoApotek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
    
    .table-container { 
      background: white; 
      padding: 20px; 
      border-radius: 10px; 
      box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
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

   <!-- Sidebar -->
  <nav class="sidebar">
    <a href="#" class="fw-bold mb-2 d-block" style="pointer-events: none; font-size: 20px;">🍀 GoApotek</a> 
    <a href="beranda.php">🏠 Beranda</a>
    <a href="#subMenuData" data-bs-toggle="collapse" class="d-flex justify-content-between align-items-center">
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
      <!-- Judul disamakan dengan ukuran halaman dokter praktek -->
      <h2 class="fw-bold mb-4" style="font-size: 16px !important;">Data Obat</h2>
      
      <div class="d-flex justify-content-between mb-3">
        <input id="searchInput" class="form-control w-50" type="search" placeholder="Cari obat...">
        <a href="tambahdata.php" class="btn btn-primary">+ Tambah Data</a>
      </div>

      <div class="table-container">
        <table id="obatTable" class="table table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>No</th>
              <th>Nama Obat</th>
              <th>Jenis</th>
              <th>Kategori</th>
              <th>Stok</th>
              <th>Harga</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>1</td><td><strong>Paracetamol</strong></td><td>Tablet</td><td>Obat Bebas</td><td>100</td><td>Rp 15.000</td><td class="text-center"><a href="detailobat.php" class="btn btn-sm btn-outline-primary">👁️</a></td></tr>
            <tr><td>2</td><td><strong>Decolsin</strong></td><td>Tablet</td><td>Obat Bebas</td><td>150</td><td>Rp 10.000</td><td class="text-center"><a href="detailobat2.php" class="btn btn-sm btn-outline-primary">👁️</a></td></tr>
            <tr><td>3</td><td><strong>Kapsida</strong></td><td>Kapsul</td><td>Obat Bebas</td><td>200</td><td>Rp 30.000</td><td class="text-center"><a href="detailobat3.php" class="btn btn-sm btn-outline-primary">👁️</a></td></tr>
            <tr><td>4</td><td><strong>Ibuprofen</strong></td><td>Tablet</td><td>Obat Bebas Terbatas</td><td>250</td><td>Rp 10.000</td><td class="text-center"><a href="detailobat4.php" class="btn btn-sm btn-outline-primary">👁️</a></td></tr>
            <tr><td>5</td><td><strong>Amoxicillin</strong></td><td>Tablet</td><td>Obat Keras</td><td>50</td><td>Rp 20.000</td><td class="text-center"><a href="detailobat5.php" class="btn btn-sm btn-outline-primary">👁️</a></td></tr>
            <tr><td>6</td><td><strong>Diazepam</strong></td><td>Tablet</td><td>Obat Bebas Terbatas</td><td>25</td><td>Rp 30.000</td><td class="text-center"><a href="detailobat6.php" class="btn btn-sm btn-outline-primary">👁️</a></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
      const input = this.value.toLowerCase();
      document.querySelectorAll("#obatTable tbody tr").forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
      });
    });
  </script>
</body>
</html>