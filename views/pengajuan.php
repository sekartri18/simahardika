<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIMAHARDIKA - Pengajuan Terpadu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.4/css/all.min.css" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../assets/css/styles.css" />
</head>
<body>
  <div class="sidebar">
    <div class="brand">
      <i class="fa-solid fa-shield-halved"></i>
      <div>
        <strong>SIMAHARDIKA</strong>
        <small>Sistem Administrasi DPRD</small>
      </div>
    </div>
    <div class="section-label">Menu Utama</div>
    <a class="nav-link" href="index.php"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a class="nav-link" href="pengajuan.php"><i class="fa-solid fa-file-signature"></i> Pengajuan</a>
    <a class="nav-link" href="nota.php"><i class="fa-solid fa-file-lines"></i> Nota Dinas</a>
    <a class="nav-link" href="dpp.php"><i class="fa-solid fa-file-invoice-dollar"></i> DPP & Dokumen Pengadaan</a>
    <a class="nav-link" href="arsip.php"><i class="fa-solid fa-archive"></i> Arsip Dokumen</a>
    <a class="nav-link text-danger" href="#"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </div>

  <main class="main-content">
    <div class="topbar">
      <button class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
      <div>
        <p class="text-uppercase text-muted mb-1">Pengajuan Terpadu</p>
        <h1 class="page-title">Pilih Jenis Pengajuan</h1>
      </div>
      <div class="top-actions">
        <span class="badge rounded-pill bg-danger">Langkah 1 dari 2</span>
      </div>
    </div>

    <div class="card form-card mb-4">
      <div class="section-header">
        <div>
          <h2>Pilih Jenis Pengajuan</h2>
          <p>Setelah dipilih, Anda akan diarahkan ke halaman form pengajuan yang berisi header, item, dan rekap.</p>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <a class="btn btn-outline-danger w-100 p-4 h-100 proposal-type-button d-block" href="fasilitasi.php" onclick="openProposalType('fasilitasi'); return false;" id="type-fasilitasi">
            <div class="mb-2"><i class="fa-solid fa-mug-hot fa-2x"></i></div>
            <h5 class="mb-1">Fasilitasi Tamu</h5>
            <small class="text-muted d-block">Untuk konsumsi, jamuan, dan kebutuhan tamu.</small>
          </a>
        </div>
        <div class="col-md-4">
          <a class="btn btn-outline-danger w-100 p-4 h-100 proposal-type-button d-block" href="logistik.php" onclick="openProposalType('logistik'); return false;" id="type-logistik">
            <div class="mb-2"><i class="fa-solid fa-truck-fast fa-2x"></i></div>
            <h5 class="mb-1">Logistik</h5>
            <small class="text-muted d-block">Untuk barang dan perlengkapan operasional.</small>
          </a>
        </div>
        <div class="col-md-4">
          <a class="btn btn-outline-danger w-100 p-4 h-100 proposal-type-button d-block" href="atk.php" onclick="openProposalType('atk'); return false;" id="type-atk">
            <div class="mb-2"><i class="fa-solid fa-box fa-2x"></i></div>
            <h5 class="mb-1">ATK</h5>
            <small class="text-muted d-block">Untuk alat tulis kantor dan kebutuhan administrasi.</small>
          </a>
        </div>
      </div>
    </div>

    <div class="footer">© 2026 SIMAHARDIKA</div>
  </main>

  <div class="toast-container"></div>
  <script src="../assets/js/scripts.js"></script>
</body>
</html>
