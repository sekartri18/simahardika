<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIMAHARDIKA - Nota Dinas</title>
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
        <p class="text-uppercase text-muted mb-1">Nota Dinas</p>
        <h1 class="page-title">Form Nota Dinas</h1>
      </div>
      <div class="top-actions">
        <span class="badge rounded-pill bg-danger">Kosong</span>
      </div>
    </div>

    <div class="card form-card mb-4">
      <div class="section-header">
        <div>
          <h2>Form Nota Dinas</h2>
          <p>Catat nomor surat manual dan isi nota dinas resmi.</p>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Nomor Surat</label>
          <input type="text" class="form-control" placeholder="NOTA/SETWAN/2026/xxx" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Tujuan Surat</label>
          <input type="text" class="form-control" placeholder="Kepada ..." />
        </div>
        <div class="col-md-4">
          <label class="form-label">Perihal</label>
          <input type="text" class="form-control" placeholder="Permohonan ..." />
        </div>
        <div class="col-md-6">
          <label class="form-label">Lampiran</label>
          <input type="text" class="form-control" placeholder="-" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Upload Scan TTD Basah</label>
          <input type="file" class="form-control" accept="image/*,application/pdf" />
        </div>
        <div class="col-12">
          <label class="form-label">Isi Nota Dinas</label>
          <textarea class="form-control" rows="6" placeholder="Masukkan isi nota dinas secara lengkap"></textarea>
        </div>
      </div>
      <div class="mt-4 d-flex flex-wrap gap-2">
        <button class="btn btn-danger" onclick="submitForm(this,'Nota Dinas')"><i class="fa-solid fa-floppy-disk me-2"></i>Simpan</button>
        <button class="btn btn-outline-danger" onclick="openToast('Preview nota akan ditampilkan setelah diisi')"><i class="fa-solid fa-eye me-2"></i>Preview</button>
        <button class="btn btn-outline-danger" onclick="simulateDownload(this,'Cetak PDF')"><i class="fa-solid fa-file-pdf me-2"></i>Cetak PDF</button>
        <button class="btn btn-outline-danger" onclick="simulateDownload(this,'Export Word')"><i class="fa-solid fa-file-word me-2"></i>Export Word</button>
      </div>
    </div>

    <div class="card preview-card">
      <div class="section-header">
        <div>
          <h2>Preview Nota Dinas</h2>
          <p>Isi form untuk melihat preview dokumen resmi.</p>
        </div>
      </div>
      <div class="border rounded-4 p-4 text-muted" style="min-height: 240px; background: var(--surface-2);">
        <p>Belum ada data nota dinas. Silakan lengkapi form di atas.</p>
      </div>
    </div>

    <div class="footer">© 2026 SIMAHARDIKA</div>
  </main>

  <div class="toast-container"></div>
  <script src="../assets/js/scripts.js"></script>
</body>
</html>
