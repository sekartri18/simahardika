<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIMAHARDIKA - Pengajuan Logistik</title>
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
        <p class="text-uppercase text-muted mb-1" id="pageSubtitle">Form Administrasi Barang dan Perlengkapan</p>
        <h1 class="page-title" id="pageTitle">Pengajuan Logistik</h1>
      </div>
      <div class="top-actions">
        <a class="back-button compact" href="pengajuan.php"><i class="fa-solid fa-arrow-left"></i><span>Back</span></a>
      </div>
    </div>

    <div class="card form-card mb-4">
      <div class="section-header">
        <div>
          <h2>Header Pengajuan</h2>
          <p>Lengkapi header administrasi sebelum menambahkan item.</p>
        </div>
      </div>
      <div class="row g-3 form-two-col">
        <div class="col-lg-6 left-col">
          <div class="mb-3">
            <label class="form-label">Kegiatan</label>
            <input id="headerKegiatan" type="text" class="form-control" placeholder="Contoh: Rapat Paripurna" />
          </div>
          <div class="mb-3">
            <label class="form-label">Dari Subbagian</label>
            <input id="headerSubbagian" type="text" class="form-control" placeholder="Contoh: Subbag Rumah Tangga" />
          </div>
          <div class="mb-3">
            <label class="form-label">Bank</label>
            <input id="headerBank" type="text" class="form-control" value="Bank Negara Indonesia" />
          </div>
        </div>
        <div class="col-lg-6 right-col">
          <div class="mb-3">
            <label class="form-label">Sub Kegiatan</label>
            <input id="headerSubKegiatan" type="text" class="form-control" placeholder="Contoh: Penyediaan Perlengkapan" />
          </div>
          <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input id="headerTanggal" type="date" class="form-control" />
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Penerima</label>
            <input id="headerPenerima" type="text" class="form-control" placeholder="Nama penerima" />
          </div>
          <div class="mb-3">
            <label class="form-label">Rekening Bank</label>
            <input id="headerRekening" type="text" class="form-control" placeholder="Isi rekening untuk kas daerah" />
          </div>
        </div>
      </div>
    </div>

    <div class="card form-card mb-4">
      <div class="section-header">
        <div>
          <h2>Tambah Item Pengajuan</h2>
          <p>Gunakan format tabel administrasi Excel pemerintahan dengan perhitungan otomatis.</p>
        </div>
      </div>
      <div class="row g-3 item-row item-two-col">
        <div class="col-lg-6 left-col">
          <div class="mb-3">
            <label class="form-label" id="itemJenisLabel">Uraian Belanja</label>
            <input id="itemJenis" type="text" class="form-control" placeholder="Contoh: Meja Lipat, Sound System" />
          </div>
          <div class="mb-3">
            <label class="form-label">Uraian</label>
            <textarea id="itemUraian" class="form-control" rows="3" placeholder="Deskripsikan kebutuhan belanja."></textarea>
          </div>
        </div>
        <div class="col-lg-6 right-col">
          <div class="mb-3">
            <label class="form-label">Qty</label>
            <input id="itemQty" type="number" class="form-control qty-input" min="1" />
          </div>
          <div class="mb-3">
            <label class="form-label">Harga Satuan</label>
            <input id="itemHarga" type="text" class="form-control harga-input" placeholder="25.000" />
          </div>
          <div class="mb-3">
            <label class="form-label">Subtotal</label>
            <input id="itemSubtotal" type="text" class="form-control subtotal-input" readonly placeholder="Rp0" />
          </div>
        </div>
      </div>
      <div class="mt-4 d-flex flex-wrap gap-2">
        <button class="btn btn-danger" id="saveItemButton" onclick="saveProposalItem()"><i class="fa-solid fa-plus me-2"></i>Tambah Item</button>
        <button class="btn btn-outline-secondary" onclick="resetItemForm()"><i class="fa-solid fa-rotate-left me-2"></i>Reset Form</button>
        <button class="btn btn-outline-danger" onclick="showPreview()"><i class="fa-solid fa-eye me-2"></i>Preview Excel</button>
        <button class="btn btn-danger" onclick="exportExcel()"><i class="fa-solid fa-file-excel me-2"></i>Download Excel</button>
      </div>
      <input type="hidden" id="currentItemIndex" value="" />
    </div>

    <div class="card table-card mb-4">
      <div class="section-header">
        <div>
          <h2>Rekap Item Pengajuan</h2>
          <p>Setiap item tercatat dalam tabel modern pemerintahan dan dapat diubah atau dihapus.</p>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table-modern w-100">
          <thead>
            <tr>
              <th>No</th>
              <th>Uraian Belanja</th>
              <th>Uraian</th>
              <th>Qty</th>
              <th>Harga Satuan</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="proposalTableBody">
            <tr>
              <td colspan="7" class="table-empty">Belum ada item pengajuan, tambahkan item pada formulir.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="summary-row mt-3">
        <div class="summary-label">Grand Total</div>
        <div class="summary-value" id="grandTotal">Rp0</div>
      </div>
    </div>

    <div class="card preview-card" id="previewCard">
      <div class="preview-header">
        <h2 id="previewTitle">Preview Excel</h2>
      </div>
      <div class="preview-empty">
        <p>Tekan tombol <strong>Preview Excel</strong> untuk melihat data sebelum diunduh.</p>
      </div>
    </div>

    <div class="footer">© 2026 SIMAHARDIKA</div>
  </main>

  <div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">
      <div class="modal-header">
        <h2>Detail Item Pengajuan</h2>
        <button class="btn-close" type="button" onclick="closeItemModal()"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3 item-row">
          <div class="col-12">
            <label class="form-label" id="modalItemJenisLabel">Uraian Belanja</label>
            <input id="modalItemJenis" type="text" class="form-control" />
          </div>
          <div class="col-12">
            <label class="form-label">Uraian</label>
            <textarea id="modalItemUraian" class="form-control" rows="3"></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Qty</label>
            <input id="modalItemQty" type="number" class="form-control qty-input" min="1" />
          </div>
          <div class="col-md-6">
            <label class="form-label">Harga Satuan</label>
            <input id="modalItemHarga" type="text" class="form-control harga-input" />
          </div>
          <div class="col-12">
            <label class="form-label">Subtotal</label>
            <input id="modalItemSubtotal" type="text" class="form-control subtotal-input" readonly />
          </div>
        </div>
      </div>
      <div class="modal-actions d-flex justify-content-end gap-2 mt-4">
        <button class="btn btn-outline-secondary" type="button" onclick="closeItemModal()">Batal</button>
        <button class="btn btn-danger" type="button" id="modalSaveButton" onclick="saveModalItem()">Perbarui Item</button>
      </div>
      <input type="hidden" id="modalItemIndex" value="" />
    </div>
  </div>

  <div class="loading-overlay" id="loadingOverlay">
    <div class="loading-box">
      <div class="spinner-border text-light" role="status"></div>
      <div class="loading-text">Memuat...</div>
    </div>
  </div>

  <div class="toast-container"></div>
  <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
  <script src="../assets/js/scripts.js"></script>
</body>
</html>
