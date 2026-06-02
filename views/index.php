<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIMAHARDIKA - Dashboard</title>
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
        <p class="text-uppercase text-muted mb-1">Dashboard</p>
        <h1 class="page-title">Ringkasan Administrasi Rumah Tangga</h1>
      </div>
      <div class="top-actions">
        <span class="badge rounded-pill bg-danger">Siap pakai</span>
      </div>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-md-6 col-xl-3">
        <div class="card card-feature p-4">
          <div class="icon"><i class="fa-solid fa-file-circle-plus fa-lg"></i></div>
          <div>Total Pengajuan</div>
          <h3 id="dashboardTotalCount">0</h3>
          <small>Belum ada data</small>
        </div>
      </div>
      <div class="col-md-6 col-xl-3">
        <div class="card card-feature p-4" style="background: linear-gradient(135deg, #f87171 0%, #7f1d1d 100%);">
          <div class="icon"><i class="fa-solid fa-hourglass-half fa-lg"></i></div>
          <div>Pending Approval</div>
          <h3 id="dashboardPendingCount">0</h3>
          <small>Belum ada tugas</small>
        </div>
      </div>
      <div class="col-md-6 col-xl-3">
        <div class="card card-feature p-4" style="background: linear-gradient(135deg, #fb7185 0%, #991b1b 100%);">
          <div class="icon"><i class="fa-solid fa-box-archive fa-lg"></i></div>
          <div>Arsip Dokumen</div>
          <h3 id="dashboardArchiveCount">0</h3>
          <small>Belum ada dokumen</small>
        </div>
      </div>
      <div class="col-md-6 col-xl-3">
        <div class="card card-feature p-4" style="background: linear-gradient(135deg, #fca5a5 0%, #7f1d1d 100%);">
          <div class="icon"><i class="fa-solid fa-file-invoice-dollar fa-lg"></i></div>
          <div>Billing Pajak</div>
          <h3 id="dashboardBillingCount">0</h3>
          <small>Belum ada billing</small>
        </div>
      </div>
    </div>

    <div class="card p-4 mb-4">
      <div class="section-header">
        <div>
          <h2>Grafik Pengajuan Bulanan</h2>
          <p>Data akan tampil setelah pengajuan pertama.</p>
        </div>
      </div>
      <canvas id="dashboardChart" height="220"></canvas>
    </div>

    <div class="card p-4">
      <div class="section-header">
        <div>
          <h2>Aktivitas Terbaru</h2>
          <p>Belum ada aktivitas saat ini.</p>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table-modern w-100">
          <thead>
            <tr>
              <th>Nomor Dokumen</th>
              <th>Jenis</th>
              <th>Pengaju</th>
              <th>Tanggal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="dashboardActivityBody">
            <tr>
              <td colspan="5" class="table-empty">Tidak ada data. Silakan buat pengajuan melalui menu.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="footer">© 2026 SIMAHARDIKA • Langsung bisa digunakan tanpa backend.</div>
  </main>

  <div class="toast-container"></div>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <script src="../assets/js/scripts.js"></script>
  <script>
    const ctx = document.getElementById('dashboardChart')?.getContext('2d');
    if (ctx) {
      new Chart(ctx, {
        type: 'line',
        data: {
          labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
          datasets: [{
            label: 'Pengajuan',
            data: Array(12).fill(0),
            borderColor: '#7f1d1d',
            backgroundColor: 'rgba(127,29,29,0.15)',
            pointBackgroundColor: '#7f1d1d',
            tension: 0.3,
            fill: true
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } },
          scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(127,29,29,0.1)' } },
            x: { grid: { display: false } }
          }
        }
      });
    }
  </script>
</body>
</html>
