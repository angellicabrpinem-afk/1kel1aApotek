<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Rekam Medis • GoApotek</title>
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
    
    /* Kotak Latar Submenu - Menetap Stabil Tanpa Efek Sembunyi/Collapse */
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
    
    /* Kotak Putih Utama (Card Sederhana) */
    .table-container {
      background: #ffffff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }
    
    /* Pengaturan Header Kolom Tabel */
    .table th {
      width: 150px;
      background-color: #f8f9fa;
      font-weight: 600;
    }

    /* Pengaturan Gambar Bulat Pasien */
    .avatar-frame {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border: 2px solid #cca8e9;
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

   <!-- Sidebar - Desain Menetap Tidak Berubah -->
  <nav class="sidebar">
     <a href="#" class="fw-bold mb-2 d-block" style="pointer-events: none; font-size: 20px;">🍀 GoApotek</a>
    <a href="beranda.php">🏠 Beranda</a>
    
    <a href="#" class="d-flex justify-content-between align-items-center" style="pointer-events: none;">
      <span>📁 Data</span><i class="bi bi-chevron-down"></i>
    </a>
    
    <!-- Menggunakan DIV murni agar kotak transparan tidak hilang/bergeser saat pindah halaman -->
    <div class="submenu-box" id="subMenuData">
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
  <!-- Area Konten Utama -->
  <main class="main-wrapper">
    <div class="container">
      <h2 class="fw-bold mb-4" style="font-size: 16px !important;">Detail Rekam Medis Pasien</h2>

      <!-- Kotak Putih Utama (Card Sederhana) -->
      <div class="table-container">
        
        <!-- Header Profil Pasien Sederhana -->
        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
          <div class="d-flex align-items-center gap-3">
            <img src="aset/pasien rm3.jpeg" alt="Foto Pasien" class="rounded-circle avatar-frame">
            <div>
              <h3 class="fw-bold text-dark mb-1" style="font-size: 15px;">Putry Violita Mustary</h3>
              <p class="text-muted mb-0"><strong>No. RM:</strong> <span class="text-dark fw-bold">RM-0003</span> &bull; Perempuan &bull; 18 tahun</p>
            </div>
          </div>
          <div>
            <a href="rekammedis.php" class="btn btn-sm btn-outline-secondary fw-bold">
              <i class="bi bi-arrow-left"></i> Kembali
            </a>
          </div>
        </div>

        <h5 class="fw-bold mb-3 text-secondary"><i class="bi bi-journal-medical"></i> Riwayat Kunjungan Kesehatan (Terbaru di atas)</h5>

        <!-- Sistem Akordion Data Rekam Medis Ringkas -->
        <div class="accordion accordion-flush border rounded" id="riwayatAccordion">

          <!-- Kunjungan 1: 28 Mei 2026 -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="heading0">
              <button class="accordion-button fw-bold text-dark bg-light py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapse0" aria-expanded="true" aria-controls="collapse0">
                📅 28 Mei 2026 &mdash; Dr. Arini Asri, Sp.OG <span class="badge bg-info text-dark ms-2">Dismenore</span>
              </button>
            </h2>
            <div id="collapse0" class="accordion-collapse collapse show" aria-labelledby="heading0" data-bs-parent="#riwayatAccordion">
              <div class="accordion-body p-0">
                <table class="table table-bordered table-sm align-middle m-0">
                  <tbody>
                    <tr><th>Subjektif</th><td>Keluhan nyeri kram hebat di perut bagian bawah selama menstruasi.</td></tr>
                    <tr><th>Olah Raga / Vitals</th><td>Tensi: 110/70 mmHg, Nadi: 80x/menit, BB: 40 kg</td></tr>
                    <tr><th>Diagnosa</th><td class="fw-bold text-danger">Dismenore</td></tr>
                    <tr><th>Penatalaksanaan</th><td>Obat: Ibuprofen 400 mg diminum 3x sehari setelah makan hanya saat nyeri haid menyerang.</td></tr>
                    <tr><th>Saran / Edukasi</th><td>Gunakan kompres hangat di perut bawah saat kram, istirahat yang cukup. Olahraga ringan di luar masa haid, dan segera kembali jika nyeri tidak membaik dengan obat.</td></tr>
                    <tr><th>Next Follow-Up</th><td>Disesuaikan dengan jadwal kontrol, misal 1 bulan kemudian jika keluhan masih berlanjut.</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Kunjungan 2: 20 Mei 2026 -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="heading1">
              <button class="accordion-button collapsed fw-bold text-dark bg-light py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                📅 20 Mei 2026 &mdash; Dr. Amira, Sp.OG <span class="badge bg-secondary ms-2">Acne Vulgaris</span>
              </button>
            </h2>
            <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#riwayatAccordion">
              <div class="accordion-body p-0">
                <table class="table table-bordered table-sm align-middle m-0">
                  <tbody>
                    <tr><th>Subjektif</th><td>Keluhan timbul jerawat kemerahan dan meradang di area wajah bersisik dan kemerahan.</td></tr>
                    <tr><th>Olah Raga / Vitals</th><td>Tensi: 110/70 mmHg, Nadi: 76x/menit, BB: 40 kg</td></tr>
                    <tr><th>Diagnosa</th><td class="fw-bold text-danger">Acne Vulgaris</td></tr>
                    <tr><th>Penatalaksanaan</th><td>Obat: Kapsida 2x3 kapsul sehari.</td></tr>
                    <tr><th>Saran / Edukasi</th><td>Jaga kebersihan wajah dengan mencuci muka 2x sehari menggunakan sabun lembut, hindari memecahkan jerawat secara paksa, dan kurangi makanan berminyak/manis.</td></tr>
                    <tr><th>Next Follow-Up</th><td>-</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </main>
  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>