<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIMAHARDIKA - Arsip Dokumen</title>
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
        <p class="text-uppercase text-muted mb-1">Arsip Dokumen</p>
        <h1 class="page-title">Manajemen Arsip Digital</h1>
      </div>
      <div class="top-actions">
        <span class="badge rounded-pill bg-danger">Kosong</span>
      </div>
    </div>

    <div class="card form-card mb-4">
      <div class="row g-3">
        <div class="col-md-4">
          <input class="form-control" placeholder="Cari dokumen..." />
        </div>
        <div class="col-md-3">
          <select class="form-select">
            <option selected>Filter Tahun</option>
            <option>2026</option>
            <option>2025</option>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select">
            <option selected>Filter Jenis Dokumen</option>
            <option>DPP Excel</option>
            <option>Nota Dinas</option>
            <option>RKA</option>
            <option>RUP</option>
            <option>Bukti Billing</option>
            <option>Scan TTD</option>
          </select>
        </div>
        <div class="col-md-2 text-end">
          <button class="btn btn-danger" onclick="openToast('Fitur pencarian siap digunakan')"><i class="fa-solid fa-search me-2"></i>Cari</button>
        </div>
      </div>
    </div>

    <div class="card table-card">
      <div class="section-header">
        <div>
          <h2>Tabel Arsip Dokumen</h2>
          <p>Semua arsip akan muncul setelah Anda menambahkan data.</p>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table-modern w-100">
          <thead>
            <tr>
              <th>Nama Dokumen</th>
              <th>Jenis</th>
              <th>Tahun</th>
              <th>Upload</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="5" class="table-empty">Belum ada arsip dokumen.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="footer">© 2026 SIMAHARDIKA</div>
  </main>

  <div class="toast-container"></div>
  <script src="../assets/js/scripts.js"></script>
</body>
</html>
