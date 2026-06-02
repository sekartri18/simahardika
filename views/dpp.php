<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIMAHARDIKA - DPP & Dokumen Pengadaan</title>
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
        <p class="text-uppercase text-muted mb-1">DPP & Dokumen Pengadaan</p>
        <h1 class="page-title">Form DPP</h1>
      </div>
      <div class="top-actions">
        <span class="badge rounded-pill bg-danger">Kosong</span>
      </div>
    </div>

    <div class="card form-card mb-4">
      <div class="section-header">
        <div>
          <h2>Upload RKA / RUP</h2>
          <p>Unggah file PDF RKA atau RUP lalu lengkapi form pengadaan.</p>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-xl-4">
          <div class="upload-area">
            <p><i class="fa-solid fa-cloud-arrow-up fa-2x"></i></p>
            <p>Tarik dan lepas file PDF di sini</p>
            <p class="text-muted">Unggah RKA / RUP untuk data pengadaan.</p>
          </div>
          <div class="mt-3 text-muted">File akan diproses setelah unggah.</div>
        </div>
        <div class="col-xl-8">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Kegiatan</label>
              <select class="form-select">
                <option selected disabled>Pilih kegiatan</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Sub Kegiatan</label>
              <select class="form-select">
                <option selected disabled>Pilih sub kegiatan</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Nama Paket</label>
              <select class="form-select">
                <option selected disabled>Pilih paket</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Kode RUP</label>
              <select class="form-select">
                <option selected disabled>Pilih kode RUP</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Spesifikasi Teknis</label>
              <textarea class="form-control" rows="5" placeholder="Masukkan spesifikasi teknis paket pengadaan"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Perkiraan Harga</label>
              <input type="text" class="form-control" placeholder="Rp 0" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Pengajuan</label>
              <input type="date" class="form-control" />
            </div>
          </div>
          <div class="mt-4 d-flex flex-wrap gap-2">
            <button class="btn btn-danger" onclick="submitForm(this,'DPP')"><i class="fa-solid fa-save me-2"></i>Simpan Draft</button>
            <button class="btn btn-outline-danger" onclick="simulateDownload(this,'Generate Excel')"><i class="fa-solid fa-file-excel me-2"></i>Generate Excel</button>
            <button class="btn btn-outline-danger" onclick="simulateDownload(this,'Generate Word')"><i class="fa-solid fa-file-word me-2"></i>Generate Word</button>
            <button class="btn btn-outline-danger" onclick="openToast('Preview dokumen pengadaan akan tersedia setelah mengisi data')"><i class="fa-solid fa-eye me-2"></i>Preview Dokumen</button>
          </div>
        </div>
      </div>
    </div>

    <div class="card table-card">
      <div class="section-header">
        <div>
          <h2>Tabel Data Pengadaan</h2>
          <p>Data akan ditampilkan setelah pengajuan dibuat.</p>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table-modern w-100">
          <thead>
            <tr>
              <th>Kegiatan</th>
              <th>Sub Kegiatan</th>
              <th>Nama Paket</th>
              <th>Kode RUP</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="5" class="table-empty">Belum ada dokumen pengadaan.</td>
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
