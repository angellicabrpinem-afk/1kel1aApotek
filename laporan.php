<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan Transaksi • GoApotek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  
  <style>
    /* 1. Kunci Layout Stabil */
    * { font-size: 12px; box-sizing: border-box; }
    html, body { background-color: #e0f7fa; margin: 0; padding: 0; width: 100%; overflow-x: hidden; }
    
    /* 2. Sidebar Tetap */
    .sidebar { position: fixed; top: 0; left: 0; width: 200px; height: 100vh; background-color: #cca8e9; padding: 20px 10px; z-index: 1000; }
    .sidebar > a { display: block; padding: 10px 15px; text-decoration: none; color: #333; font-weight: 500; }
    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.4); border-radius: 5px; }

    /* 3. Submenu Konsisten dengan Index */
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
    .main-wrapper { margin-left: 200px; padding: 20px; width: calc(100vw - 200px); min-height: 100vh; }
    
    /* 5. Kartu Laporan & Grafik */
    .report-card { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); height: 130px; }
    .chart-container { 
      background: white; padding: 10px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
      height: 180px; display: flex; align-items: center; justify-content: center;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <nav class="sidebar">
     <a href="#" class="fw-bold mb-2 d-block" style="pointer-events: none; font-size: 20px;">🍀 GoApotek</a>
    <a href="beranda.php">🏠 Beranda</a>
    <a href="#subMenuData" data-bs-toggle="collapse" class="d-flex justify-content-between align-items-center">
      <span>📁 Data</span><i class="bi bi-chevron-down" style="font-size: 0.8rem;"></i>
    </a>
    <div class="collapse show submenu-box" id="subMenuData">
      <a href="dataobat.php">💊 Data Obat</a>
      <a href="dokterpraktek.php">🩺 Dokter Praktek</a>
      <a href="riwayatkunjungan.php">📅 Riwayat Kunjungan</a>
      <a href="rekammedis.php">📋 Rekam Medis</a>
      <a href="Penjualan.php">🛒 Penjualan</a>
      <a href="user.php">🧑‍🧒‍🧒 User</a>
    </div>
    <a href="laporan.php" class="active">📈 Laporan</a>
    <a href="logout.php">🚪 Logout</a>
  </nav>

  <main class="main-wrapper">
    <div class="container-fluid">
      <h2 class="fw-bold mb-4" style="font-size: 16px !important;">Laporan Transaksi</h2>

      <div class="row g-3">
        <div class="col-sm-6 col-xl-3"><div class="report-card"><div class="text-primary fw-bold mb-2">Laporan Harian</div><table class="table table-sm table-borderless"><tr><td>Tanggal</td><td>: 21 Juni 2026</td></tr><tr><td>Total</td><td>: Rp 1.070.000</td></tr></table><a href="harian.php" class="btn btn-outline-primary btn-sm w-100">Lihat Detail</a></div></div>
        <div class="col-sm-6 col-xl-3"><div class="report-card"><div class="text-success fw-bold mb-2">Laporan Mingguan</div><table class="table table-sm table-borderless"><tr><td>Periode</td><td>: 01-07 Juli</td></tr><tr><td>Total</td><td>: Rp 9.435.000</td></tr></table><a href="mingguan.php" class="btn btn-outline-success btn-sm w-100">Lihat Detail</a></div></div>
        <div class="col-sm-6 col-xl-3"><div class="report-card"><div class="text-info fw-bold mb-2">Laporan Bulanan</div><table class="table table-sm table-borderless"><tr><td>Bulan</td><td>: Juni 2026</td></tr><tr><td>Total</td><td>: Rp 18.000.000</td></tr></table><a href="bulanan.php" class="btn btn-outline-info btn-sm w-100">Lihat Detail</a></div></div>
        <div class="col-sm-6 col-xl-3"><div class="report-card"><div class="text-danger fw-bold mb-2">Laporan Tahunan</div><table class="table table-sm table-borderless"><tr><td>Tahun</td><td>: 2026</td></tr><tr><td>Total</td><td>: Rp 199.200.000</td></tr></table><a href="tahunan.php" class="btn btn-outline-danger btn-sm w-100">Lihat Detail</a></div></div>
      </div>

      <div class="row mt-4 g-3">
        <div class="col-md-3"><h6 class="text-center fw-bold">Grafik Harian</h6><div class="chart-container"><canvas id="harianChart"></canvas></div></div>
        <div class="col-md-3"><h6 class="text-center fw-bold">Grafik Mingguan</h6><div class="chart-container"><canvas id="laporanChart"></canvas></div></div>
        <div class="col-md-3"><h6 class="text-center fw-bold">Grafik Bulanan</h6><div class="chart-container"><canvas id="bulananChart"></canvas></div></div>
        <div class="col-md-3"><h6 class="text-center fw-bold">Grafik Tahunan</h6><div class="chart-container"><canvas id="tahunanChart"></canvas></div></div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const chartOptions = { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { font: { size: 9 } } } } };
    new Chart(document.getElementById('harianChart'), { type: 'bar', data: { labels: ['08', '11', '14', '17', '20'], datasets: [{ data: [15, 32, 12, 28, 20], backgroundColor: '#0d6efd' }] }, options: chartOptions });
    new Chart(document.getElementById('laporanChart'), { type: 'bar', data: { labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'], datasets: [{ data: [20, 10, 11, 33, 12], backgroundColor: '#28a745' }] }, options: chartOptions });
    new Chart(document.getElementById('bulananChart'), { type: 'bar', data: { labels: ['W1', 'W2', 'W3', 'W4'], datasets: [{ data: [42, 48, 39, 51], backgroundColor: '#0dcaf0' }] }, options: chartOptions });
    new Chart(document.getElementById('tahunanChart'), { type: 'line', data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'], datasets: [{ data: [12, 15, 13, 18, 19], borderColor: '#dc3545', fill: true }] }, options: chartOptions });
  </script>
</body>
</html>