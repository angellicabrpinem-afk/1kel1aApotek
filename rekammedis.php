<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rekam Medis - GoApotek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
  
  <style>
     /* Tambahan font universal 12px untuk semua elemen */
    * { font-size: 12px; }
    
    /* Mencegah halaman bergerak/geser ke kiri dan kanan (Anti-Scroll Horizontal) */
    html, body { 
      max-width: 100%;
      overflow-x: hidden;
       /* Mengunci agar tidak bisa ditarik/scroll */
    overflow: hidden;
    /* Mencegah pergerakan pada perangkat mobile */
    touch-action: none;
      background-color: #e0f7fa; 
      margin: 0; 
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
    
    /* Pengaturan Gambar Bulat */
    .icon-avatar {
        width: 45px;
        height: 45px;
        object-fit: cover;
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
      <a href="riwayatkunjungan.php">📅 Riwayat Kunjungan</a>
      <a href="rekammedis.php" class="active">📋 Rekam Medis</a>
      <a href="Penjualan.php">🛒 Penjualan</a>
      <a href="user.php">🧑‍🧒‍🧒 User</a>
    </div>

    <a href="laporan.php">📈 Laporan</a>
    <a href="logout.php">🚪 Logout</a>
  </nav>

  <!-- Konten Utama Halaman -->
  <main class="main-wrapper">
    <div class="container">
      <h2 class="fw-bold mb-4" style="font-size: 16px !important;">📋 Rekam Medis</h2>
      
      <input id="searchInput" type="search" class="form-control mb-3" placeholder="🔎 Cari nama pasien..." autocomplete="off">

      <div class="table-responsive bg-white rounded shadow-sm p-3">
        <table class="table table-hover align-middle m-0">
          <thead class="table-light">
            <tr>
              <th>Foto</th>
              <th>Nama</th>
              <th>Gender & Umur</th>
              <th>No. Rekam</th>
              <th class="text-center">Detail</th>
            </tr>
          </thead>
          <tbody id="patientTable">
            <tr data-name="la ode umar la maju">
              <td><img src="aset/pasien1.jpeg" alt="Foto" class="icon-avatar rounded-circle"></td>
              <td>La Ode Umar La Maju</td>
              <td>Laki-laki • 21 tahun</td>
              <td><strong>RM-0001</strong></td>
              <td class="text-center"><a href="detailrekammedis1.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
            </tr>
            <tr data-name="muhlis ramadani">
              <td><img src="aset/pasien2.jpeg" alt="Foto" class="icon-avatar rounded-circle"></td>
              <td>Muhlis Ramadani</td>
              <td>Laki-laki • 20 tahun</td>
              <td><strong>RM-0002</strong></td>
              <td class="text-center"><a href="detailrekammedis2.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
            </tr>
            <tr data-name="putry violita mustary">
              <td><img src="aset/pasien rm3.jpeg" alt="Foto" class="icon-avatar rounded-circle"></td>
              <td>Putry Violita Mustary</td>
              <td>Perempuan • 18 tahun</td>
              <td><strong>RM-0003</strong></td>
              <td class="text-center"><a href="detailrekammedis3.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>
      
  <script>
    document.getElementById("searchInput").addEventListener("input", function () {
      const q = this.value.trim().toLowerCase();
      document.querySelectorAll("#patientTable tr").forEach((row) => {
        row.style.display = row.getAttribute("data-name").includes(q) ? "" : "none";
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> 
</body>
</html>