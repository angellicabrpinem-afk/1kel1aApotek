<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profil 4 • GoApotek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  
  <style>
    /* 1. Reset Universal & Lock Layar */
    * { font-size: 12px; box-sizing: border-box; }
    html, body { background-color: #e0f7fa; margin: 0; padding: 0; width: 100%; overflow-x: hidden; }

    /* 2. Sidebar Tetap */
    .sidebar { position: fixed; top: 0; left: 0; width: 200px; height: 100vh; background-color: #cca8e9; padding: 20px 10px; z-index: 1000; }
    .sidebar > a { display: block; padding: 10px 15px; text-decoration: none; color: #333; font-weight: 500; }
    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.4); border-radius: 5px; }

    /* 3. Submenu Style (Konsisten dengan Penjualan) */
    .submenu-box { padding: 5px 0 10px 15px; background: rgba(0,0,0,0.05); border-radius: 4px; margin: 5px 0 10px 0; }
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

    /* 4. Main Wrapper */
    .main-wrapper { margin-left: 200px; padding: 20px; width: calc(100vw - 200px); }
    
    /* 5. Card Stat */
    .card-stat { 
      padding: 20px; 
      border-radius: 12px; 
      border: none; 
      box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
      transition: 0.3s; 
      background-color: #ffffff;
    }
    .card-stat:hover { transform: translateY(-5px); box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
    
    .stat-icon { font-size: 24px; opacity: 0.8; }
  
    /* 6. Frame Profil (ukuran area sama dengan Beranda) */
    .profil-frame { width: 100%; height: calc(100vh - 95px); border: 0; border-radius: 12px; background: #ffffff; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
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
      <a href="dataobat.php">💊 Data Obat</a>
      <a href="dokterpraktek.php">🩺 Dokter Praktek</a>
      <a href="riwayatkunjungan.php">📅 Riwayat Kunjungan</a>
      <a href="rekammedis.php">📋 Rekam Medis</a>
      <a href="Penjualan.php">🛒 Penjualan</a>
      <a href="user.php">🧑‍🧒‍🧒 User</a>
    </div>
    <a href="laporan.php">📈 Laporan</a>
    <a href="#subMenuProfil" data-bs-toggle="collapse" class="d-flex justify-content-between align-items-center">
      <span>👤 Profil</span><i class="bi bi-chevron-down"></i>
    </a>
    <div class="collapse show submenu-box" id="subMenuProfil">
      <a href="profil1.php">👤 Profil 1</a>
      <a href="profil2.php">👤 Profil 2</a>
      <a href="profil3.php">👤 Profil 3</a>
      <a href="profil4.php" class="active">👤 Profil 4</a>
      <a href="profil5.php">👤 Profil 5</a>
    </div>
    <a href="logout.php">🚪 Logout</a>
  </nav>

  <!-- Konten Utama -->
  <main class="main-wrapper">
    <div class="container-fluid">
      <h2 class="fw-bold mb-3" style="font-size: 16px !important;">Profil 4 &mdash; Adrana</h2>

      <iframe class="profil-frame" src="profil/profil4/content.php" title="Profil Adrana"></iframe>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>