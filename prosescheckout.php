<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Proses Checkout • GoApotek</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <style>
    /* 1. Reset Universal & Lock Layar */
    * { font-size: 12px; box-sizing: border-box; }
    html, body { background-color: #e0f7fa; margin: 0; padding: 0; width: 100%; overflow-x: hidden; }

    /* 2. Sidebar Tetap */
    .sidebar { position: fixed; top: 0; left: 0; width: 200px; height: 100vh; background-color: #cca8e9; padding: 20px 10px; z-index: 1000; }
    .sidebar a { display: block; padding: 10px 15px; text-decoration: none; color: #333; font-weight: 500; }
    .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.4); border-radius: 5px; }

    /* 3. Submenu Style (Konsisten) */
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

    /* 5. Konten Halaman Checkout */
    .container-box {
      background: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.03);
    }

    .table { margin-bottom: 0; }
    .table th { background-color: #f8f9fa; font-weight: bold; color: #333; }

    .btn-kembali-hijau {
      background-color: #198754;
      color: white !important;
      border: none;
      font-weight: bold;
      padding: 6px 16px;
      border-radius: 6px;
      text-decoration: none;
    }
    .btn-kembali-hijau:hover { background-color: #146c43; }

    .btn-checkout-lebar {
      background-color: #198754;
      color: white;
      font-weight: bold;
      font-size: 14px !important;
      border: none;
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      margin-top: 20px;
    }
    .btn-checkout-lebar:hover { background-color: #146c43; }

    .invoice-box {
      background: #fff;
      padding: 20px;
      border: 1px dashed #333;
      max-width: 380px;
      margin: 0 auto;
      text-align: left;
    }
    .flex-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
    .line { border-bottom: 1px dashed #000; margin: 10px 0; }
    .totals { font-weight: bold; text-align: right; }
    .print-title { display: none; }

    @media print {
      body * { visibility: hidden; }
      #suksesSection, #suksesSection :not(.no-print):not(.no-print *) { visibility: visible; }
      .no-print, .no-print * { display: none !important; visibility: hidden !important; }
      #suksesSection {
        position: absolute; left: 0; top: 0; width: 100%; margin: 0 !important; padding: 20px !important;
        display: flex !important; flex-direction: column; align-items: center; justify-content: center; background: #fff !important;
      }
      .print-title { display: block !important; font-size: 14px !important; font-weight: bold; text-align: center; margin-bottom: 15px; color: #000; }
      .invoice-box { width: 380px; border: 1px dashed #333 !important; margin: 0 auto !important; padding: 20px !important; }
      html, body { background-color: #fff !important; margin: 0 !important; padding: 0 !important; }
    }
  </style>
</head>
<body>

  <!-- Sidebar (Disamakan persis seperti Penjualan.php) -->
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
      <a href="rekammedis.php">📋 Rekam Medis</a>
      <a href="Penjualan.php" class="active">🛒 Penjualan</a>
      <a href="user.php">🧑‍🧒‍🧒 User</a>
    </div>
    <a href="laporan.php">📈 Laporan</a>
    <a href="logout.php">🚪 Logout</a>
  </nav>

  <!-- KONTEN AREA UTAMA -->
  <main class="main-wrapper">
    <div class="container-fluid p-0">
      
      <!-- HALAMAN INPUT KERANJANG & CHECKOUT -->
      <div id="keranjangSection" class="container-box">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
          <h2 class="fw-bold mb-0" style="font-size: 16px !important;">Proses Checkout</h2>
          <a href="Penjualan.php" class="btn-kembali-hijau"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead>
              <tr>
                <th>Gambar</th>
                <th>Nama Obat</th>
                <th>Harga</th>
                <th style="width: 70px;">Jumlah</th>
                <th>Subtotal</th>
                <th>Resep Dokter</th>
                <th class="no-print" style="width: 80px;">Aksi</th>
              </tr>
            </thead>
            <tbody id="keranjangBody">
              <!-- Item Belanja Masuk Otomatis Ke Sini -->
            </tbody>
            <tfoot>
              <tr class="fw-bold table-light">
                <td colspan="4" class="text-end">Total Harga</td>
                <td id="totalHarga" class="text-danger">Rp 0</td>
                <td colspan="2" class="no-print"></td>
              </tr>
            </tfoot>
          </table>
        </div>

        <!-- Pemilihan Metode Pembayaran -->
        <div class="mt-4 no-print">
          <label class="form-label fw-bold mb-2">Metode Pembayaran:</label>
          <select class="form-select" id="metodePembayaran" required>
            <option value="" disabled selected>-- Pilih Metode --</option>
            <option value="Tunai">Tunai / Cash</option>
            <option value="Bank Transfer">Bank Transfer (BCA/BRI)</option>
            <option value="QRIS">QRIS (GoPay/Dana/OVO)</option>
          </select>
        </div>

        <!-- Box QRIS Melayang -->
        <div id="qrisBox" class="mt-4 text-center border p-3 bg-light rounded" style="display:none; max-width: 300px; margin: 20px auto;">
          <h6 class="fw-bold mb-2">Scan QRIS GoApotek</h6>
          <img src="aset/qris.jpg" width="160" alt="QRIS" class="border p-1 bg-white">
          <p class="text-muted small mt-2 mb-0">Mendukung semua aplikasi e-wallet</p>
        </div>

        <!-- Tombol Checkout Utama Hijau Lebar -->
        <button class="btn-checkout-lebar no-print" onclick="prosesCheckout()">
          <i class="bi bi-check-circle-fill"></i> Checkout & Proses Transaksi
        </button>
      </div>

      <!-- HALAMAN NOTA SUKSES TRANSAKSI -->
      <div id="suksesSection" class="container-box text-center" style="display: none;">
        <div class="print-title">Proses Checkout • GoApotek</div>

        <div class="mb-4 no-print">
          <h4 class="text-success fw-bold">🎉 Transaksi Berhasil Disimpan!</h4>
          <p class="text-muted">Berikut adalah rincian nota digital pembayaran pelanggan:</p>
        </div>
        
        <div class="invoice-box" id="printArea"></div>

        <div class="mt-4 d-flex justify-content-center gap-2 no-print">
          <button class="btn btn-primary px-4" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Nota</button>
          <a href="Penjualan.php" class="btn btn-outline-secondary px-4" onclick="localStorage.removeItem('keranjang')">Transaksi Baru</a>
        </div>
      </div>

    </div>
  </main>

  <script>
    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];
    const obatWajibResep = ["Amoxicillin", "Diazepam"];

    document.addEventListener("DOMContentLoaded", function() {
      renderKeranjang();
      document.getElementById("metodePembayaran").addEventListener("change", function () {
        document.getElementById("qrisBox").style.display = (this.value === "QRIS") ? "block" : "none";
      });
    });

    function renderKeranjang() {
      const tbody = document.getElementById("keranjangBody");
      tbody.innerHTML = "";
      let total = 0;
      
      if (keranjang.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-4">Keranjang belanja Anda kosong. Silakan pilih obat kembali.</td></tr>`;
        document.getElementById("totalHarga").textContent = "Rp 0";
        return;
      }

      keranjang.forEach((item, index) => {
        const subtotal = item.harga * item.jumlah;
        total += subtotal;
        const butuhResep = obatWajibResep.some(keyword => item.nama.includes(keyword));
        
        tbody.innerHTML += `<tr>
          <td class="text-center">
            <img src="${item.img || 'aset/obat1.jpg'}" width="40" style="border-radius:4px;" onerror="this.src='aset/obat1.jpg'">
          </td>
          <td><strong>${item.nama}</strong></td>
          <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
          <td class="text-center">${item.jumlah}</td>
          <td><strong>Rp ${subtotal.toLocaleString('id-ID')}</strong></td>
          <td>${butuhResep ? '<input type="file" class="form-control form-control-sm input-resep" required>' : '-'}</td>
          <td class="no-print text-center">
            <button class="btn btn-danger btn-sm" onclick="hapusItem(${index})">Hapus</button>
          </td>
        </tr>`;
      });
      document.getElementById("totalHarga").textContent = "Rp " + total.toLocaleString('id-ID');
    }

    function hapusItem(index) {
      keranjang.splice(index, 1);
      localStorage.setItem("keranjang", JSON.stringify(keranjang));
      renderKeranjang();
    }

    function prosesCheckout() {
      const files = document.querySelectorAll('.input-resep');
      for (let f of files) {
        if (f.files.length === 0) {
          Swal.fire("Resep Dokter Wajib!", "Mohon sertakan atau upload foto resep dokter terlebih dahulu.", "warning");
          return;
        }
      }

      const metode = document.getElementById("metodePembayaran").value;
      if (!metode) {
        Swal.fire("Metode Belum Dipilih!", "Pilih salah satu metode pembayaran terlebih dahulu.", "warning");
        return;
      }

      if (keranjang.length === 0) return;

      let total = keranjang.reduce((a, b) => a + b.harga * b.jumlah, 0);
      let itemRows = keranjang.map(i => `
        <div class="flex-row">
          <span>${i.nama} (${i.jumlah}x)</span>
          <span>Rp ${(i.harga * i.jumlah).toLocaleString('id-ID')}</span>
        </div>
      `).join('');
      
      let waktuNota = new Date().toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' });

      document.getElementById("printArea").innerHTML = `
        <h5 style="text-align:center; font-weight:bold; margin-bottom:2px;">GoApotek</h5>
        <p style="text-align:center; margin-bottom:10px; color:#666; font-size:11px !important;">Struk Pembayaran Sah Digital</p>
        <div class="line"></div>
        <div class="small mb-2">Tgl: ${waktuNota}</div>
        <div class="small mb-2">No. Invoice: #INV-${Date.now().toString().slice(-6)}</div>
        <div class="line"></div>
        ${itemRows}
        <div class="line"></div>
        <div class="flex-row"><span>Metode Bayar:</span><span class="fw-bold">${metode}</span></div>
        <div class="totals text-danger fs-6 mt-2">Total Akhir: Rp ${total.toLocaleString('id-ID')}</div>
        <div class="line"></div>
        <p style="text-align:center; margin-top:15px; color:#888;" class="small">--- Semoga Lekas Sembuh ---</p>
      `;

      document.getElementById("keranjangSection").style.display = "none";
      document.getElementById("suksesSection").style.display = "block";
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>