const STORAGE_KEY = 'simahardika_data';

const pageConfig = {
  fasilitasi: {
    title: 'Pengajuan Fasilitasi Tamu',
    subtitle: 'Form Administrasi Konsumsi & Jamuan',
    itemLabel: 'Jenis Belanja',
    itemPlaceholder: 'Contoh: Snack Rapat / Makan Siang',
    fileName: 'Pengajuan_Fasilitasi',
    exportTitle: 'PENGAJUAN FASILITASI TAMU'
  },
  atk: {
    title: 'Pengajuan ATK',
    subtitle: 'Form Administrasi Alat Tulis Kantor',
    itemLabel: 'Nama Barang',
    itemPlaceholder: 'Contoh: Pulpen, Kertas A4',
    fileName: 'Pengajuan_ATK',
    exportTitle: 'PENGAJUAN ATK'
  },
  logistik: {
    title: 'Pengajuan Logistik',
    subtitle: 'Form Administrasi Barang dan Perlengkapan',
    itemLabel: 'Uraian Belanja',
    itemPlaceholder: 'Contoh: Meja Lipat, Sound System',
    fileName: 'Pengajuan_Logistik',
    exportTitle: 'PENGAJUAN LOGISTIK'
  }
};

const ACTIVE_PROPOSAL_TYPE_KEY = 'simahardika_active_proposal_type';

function getActiveProposalType() {
  const type = localStorage.getItem(ACTIVE_PROPOSAL_TYPE_KEY) || 'fasilitasi';
  return pageConfig[type] ? type : 'fasilitasi';
}

function setActiveProposalType(type) {
  if (!pageConfig[type]) return;
  localStorage.setItem(ACTIVE_PROPOSAL_TYPE_KEY, type);
  renderProposalTypeSelection();
  renderProposalTypeUI();
}

function openProposalType(type) {
  if (!pageConfig[type]) return;
  setActiveProposalType(type);
  window.location.href = `${type}.php`;
}

window.openProposalType = openProposalType;
window.setActiveProposalType = setActiveProposalType;

function getProposalType(page) {
  return page === 'pengajuan' ? getActiveProposalType() : page;
}

function getPageName() {
  const page = window.location.pathname.split('/').pop();
  return page ? page.replace(/\.(html|php)$/i, '') : 'index';
}

function readStorage() {
  const raw = localStorage.getItem(STORAGE_KEY);
  return raw ? JSON.parse(raw) : {};
}

function writeStorage(data) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
}

function getProposalState(page) {
  const key = getProposalType(page);
  const data = readStorage()[key];
  if (!data) {
    return { header: {}, items: [] };
  }
  if (Array.isArray(data)) {
    return { header: {}, items: data };
  }
  return {
    header: data.header || {},
    items: Array.isArray(data.items) ? data.items : []
  };
}

function saveProposalState(page, state) {
  const storage = readStorage();
  const key = getProposalType(page);
  storage[key] = state;
  writeStorage(storage);
}

function setActiveNav() {
  const links = document.querySelectorAll('.sidebar .nav-link');
  const current = window.location.pathname.split('/').pop() || 'index.php';
  links.forEach(link => {
    link.classList.toggle('active', link.getAttribute('href') === current);
  });
}

function toggleSidebar() {
  const sidebar = document.querySelector('.sidebar');
  sidebar.classList.toggle('show');
}

function openToast(message, type = 'danger') {
  const container = document.querySelector('.toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  toast.className = `toast align-items-center text-bg-${type} border-0 show toast-message`;
  toast.role = 'alert';
  toast.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" aria-label="Close"></button></div>`;
  container.appendChild(toast);
  toast.querySelector('.btn-close').addEventListener('click', () => toast.remove());
  setTimeout(() => toast.remove(), 3800);
}

function formatRupiah(value) {
  const amount = Number(value) || 0;
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
}

function parseRupiah(value) {
  if (typeof value !== 'string') return Number(value) || 0;
  const numeric = value.replace(/[^0-9]/g, '');
  return numeric ? Number(numeric) : 0;
}

function downloadFile(filename, content, mimeType = 'text/plain') {
  const blob = new Blob([content], { type: mimeType });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href = url;
  link.download = filename;
  document.body.appendChild(link);
  link.click();
  link.remove();
  URL.revokeObjectURL(url);
}

function buildRecord(page, values) {
  const now = new Date();
  const date = now.toLocaleDateString('id-ID');
  switch (page) {
    case 'fasilitasi':
      return {
        id: `FSL-${Date.now()}`,
        kegiatan: values[0] || '',
        sub_kegiatan: values[1] || '',
        tanggal: values[2] || '',
        peserta: values[3] || '',
        jenis: values[4] || '',
        uraian: values[5] || '',
        qty: values[6] || '',
        harga: values[7] || '',
        subtotal: values[8] || '',
        status: 'Pending',
        date
      };
    case 'atk':
      return {
        id: `ATK-${Date.now()}`,
        barang: values[0] || '',
        jumlah: values[1] || '',
        harga: values[2] || '',
        uraian: values[3] || '',
        total: values[1] && values[2] ? formatRupiah(values[1] * values[2]) : formatRupiah(0),
        status: 'Pending',
        date
      };
    case 'logistik':
      return {
        id: `LOG-${Date.now()}`,
        nama: values[0] || '',
        jumlah: values[1] || '',
        tanggal: values[2] || '',
        kegiatan: values[3] || '',
        keterangan: values[4] || '',
        status: 'Pending',
        date
      };
    case 'nota':
      return {
        id: `NOTA-${Date.now()}`,
        nomor: values[0] || '',
        tujuan: values[1] || '',
        perihal: values[2] || '',
        lampiran: values[3] || '',
        file: values[4] || '',
        isi: values[5] || '',
        status: 'Draft',
        date
      };
    case 'dpp':
      return {
        id: `DPP-${Date.now()}`,
        kegiatan: values[0] || '',
        sub_kegiatan: values[1] || '',
        nama_paket: values[2] || '',
        kode_rup: values[3] || '',
        spesifikasi: values[4] || '',
        harga: values[5] || '',
        tanggal: values[6] || '',
        status: 'Draft',
        date
      };
    case 'billing':
      return {
        id: `BIL-${Date.now()}`,
        jenis: values[0] || '',
        nominal: values[1] || '',
        kode: values[2] || '',
        tanggal: values[3] || '',
        file: values[4] || '',
        status: 'Belum',
        date
      };
    default:
      return null;
  }
}

function addRecord(page, record) {
  const data = readStorage();
  if (!data[page]) data[page] = [];
  data[page].unshift(record);
  writeStorage(data);
  return data;
}

function renderProposalTable(page) {
  const tableBody = document.getElementById('proposalTableBody');
  if (!tableBody) return;
  const state = getProposalState(page);
  const items = state.items;
  if (!items.length) {
    tableBody.innerHTML = '<tr><td colspan="7" class="table-empty">Tidak ada item pengajuan, tambahkan item pada formulir.</td></tr>';
    return;
  }
  tableBody.innerHTML = items.map((item, index) => `
    <tr>
      <td>${index + 1}</td>
      <td>${item.jenis}</td>
      <td>${item.uraian}</td>
      <td>${item.qty}</td>
      <td>${formatRupiah(item.harga)}</td>
      <td>${formatRupiah(item.subtotal)}</td>
      <td class="text-end">
        <button class="btn btn-sm btn-outline-secondary me-2" onclick="editProposalItem(${index})"><i class="fa-solid fa-pen-to-square"></i></button>
        <button class="btn btn-sm btn-outline-danger" onclick="deleteProposalItem(${index})"><i class="fa-solid fa-trash"></i></button>
      </td>
    </tr>
  `).join('');
}

function updateGrandTotal(page) {
  const state = getProposalState(page);
  const total = state.items.reduce((sum, item) => sum + Number(item.subtotal || 0), 0);
  const totalElement = document.getElementById('grandTotal');
  if (totalElement) totalElement.textContent = formatRupiah(total);
  return total;
}

function syncHeaderInputs(page) {
  const state = getProposalState(page);
  document.getElementById('headerKegiatan').value = state.header.kegiatan || '';
  document.getElementById('headerSubKegiatan').value = state.header.sub_kegiatan || '';
  document.getElementById('headerSubbagian').value = state.header.subbagian || '';
  document.getElementById('headerTanggal').value = state.header.tanggal || '';
  document.getElementById('headerBank').value = state.header.bank || 'Bank Negara Indonesia';
  document.getElementById('headerRekening').value = state.header.bankAccount || '';
  document.getElementById('headerPenerima').value = state.header.penerima || '';
}

function syncHeaderState(page) {
  const state = getProposalState(page);
  state.header.kegiatan = document.getElementById('headerKegiatan')?.value || '';
  state.header.sub_kegiatan = document.getElementById('headerSubKegiatan')?.value || '';
  state.header.subbagian = document.getElementById('headerSubbagian')?.value || '';
  state.header.tanggal = document.getElementById('headerTanggal')?.value || '';
  state.header.bank = document.getElementById('headerBank')?.value || 'Bank Negara Indonesia';
  state.header.bankAccount = document.getElementById('headerRekening')?.value || '';
  state.header.penerima = document.getElementById('headerPenerima')?.value || '';
  saveProposalState(page, state);
}

function renderProposalTypeSelection() {
  const activeType = getActiveProposalType();
  document.querySelectorAll('.proposal-type-button').forEach(button => {
    const type = button.id.replace('type-', '');
    button.classList.toggle('active', type === activeType);
  });
}

function renderProposalTypeUI() {
  const page = getPageName();
  const type = getProposalType(page);
  const config = pageConfig[type];
  if (!config) return;
  document.getElementById('pageTitle')?.textContent = config.title;
  document.getElementById('pageSubtitle')?.textContent = config.subtitle;
  document.getElementById('itemJenisLabel')?.textContent = config.itemLabel;
  document.getElementById('modalItemJenisLabel')?.textContent = config.itemLabel;
  document.getElementById('itemJenis')?.setAttribute('placeholder', config.itemPlaceholder);
  document.getElementById('previewTitle')?.textContent = `${config.title} - Preview Excel`;
  syncHeaderInputs(page);
  renderProposalTable(page);
  updateGrandTotal(page);
}

function calculateItemSubtotal(event) {
  const target = event?.target;
  let wrapper = target?.closest('.item-row');
  if (!wrapper) {
    // try container columns
    wrapper = target?.closest('.left-col')?.parentElement || target?.closest('.right-col')?.parentElement;
  }
  // fallbacks: try to find inputs globally (main form or modal)
  const qtyInput = wrapper?.querySelector('.qty-input') || document.querySelector('.qty-input');
  const hargaInput = wrapper?.querySelector('.harga-input') || document.querySelector('.harga-input');
  const subtotalInput = wrapper?.querySelector('.subtotal-input') || document.querySelector('.subtotal-input');
  if (!qtyInput || !hargaInput || !subtotalInput) return;
  const qty = Number(qtyInput.value) || 0;
  const harga = parseRupiah(hargaInput.value || '0');
  const subtotal = qty * harga;
  subtotalInput.value = formatRupiah(subtotal);
}

function refreshAllSubtotals() {
  document.querySelectorAll('.item-row').forEach(wrapper => {
    const qtyInput = wrapper.querySelector('.qty-input');
    const hargaInput = wrapper.querySelector('.harga-input');
    const subtotalInput = wrapper.querySelector('.subtotal-input');
    if (!qtyInput || !hargaInput || !subtotalInput) return;
    const qty = Number(qtyInput.value) || 0;
    const harga = parseRupiah(hargaInput.value || '0');
    subtotalInput.value = formatRupiah(qty * harga);
  });
}

function applyRupiahMask(event) {
  const input = event.target;
  const numeric = parseRupiah(input.value);
  input.value = numeric ? formatRupiah(numeric) : '';
  calculateItemSubtotal(event);
}

function resetItemForm() {
  document.getElementById('itemJenis').value = '';
  document.getElementById('itemUraian').value = '';
  document.getElementById('itemQty').value = '';
  document.getElementById('itemHarga').value = '';
  document.getElementById('itemSubtotal').value = '';
  document.getElementById('currentItemIndex').value = '';
  document.getElementById('saveItemButton').textContent = 'Tambah Item';
}

function saveProposalItem() {
  const page = getPageName();
  const type = getProposalType(page);
  if (!pageConfig[type]) return;
  const jenis = document.getElementById('itemJenis')?.value.trim();
  const uraian = document.getElementById('itemUraian')?.value.trim();
  const qty = Number(document.getElementById('itemQty')?.value) || 0;
  const harga = parseRupiah(document.getElementById('itemHarga')?.value || '0');
  const subtotal = qty * harga;
  if (!jenis || !uraian || qty <= 0 || harga <= 0) {
    openToast('Lengkapi semua kolom item dan pastikan qty/harga lebih besar dari 0.', 'warning');
    return;
  }
  const state = getProposalState(page);
  const index = Number(document.getElementById('currentItemIndex')?.value);
  const itemData = { jenis, uraian, qty, harga, subtotal };
  if (!isNaN(index) && index >= 0 && index < state.items.length) {
    state.items[index] = itemData;
    openToast('Item pengajuan berhasil diperbarui.', 'success');
  } else {
    state.items.push(itemData);
    openToast('Item pengajuan berhasil ditambahkan.', 'success');
  }
  saveProposalState(page, state);
  renderProposalTable(page);
  updateGrandTotal(page);
  resetItemForm();
}

function editProposalItem(index) {
  const page = getPageName();
  const state = getProposalState(page);
  const item = state.items[index];
  if (!item) return;
  document.getElementById('modalItemJenis').value = item.jenis;
  document.getElementById('modalItemUraian').value = item.uraian;
  document.getElementById('modalItemQty').value = item.qty;
  document.getElementById('modalItemHarga').value = formatRupiah(item.harga);
  document.getElementById('modalItemSubtotal').value = formatRupiah(item.subtotal);
  document.getElementById('modalItemIndex').value = index;
  document.getElementById('modalSaveButton').textContent = 'Perbarui Item';
  // ensure modal subtotal displays correctly after populating fields
  openItemModal();
  refreshAllSubtotals();
}

function saveModalItem() {
  const page = getPageName();
  const index = Number(document.getElementById('modalItemIndex')?.value);
  const jenis = document.getElementById('modalItemJenis')?.value.trim();
  const uraian = document.getElementById('modalItemUraian')?.value.trim();
  const qty = Number(document.getElementById('modalItemQty')?.value) || 0;
  const harga = parseRupiah(document.getElementById('modalItemHarga')?.value || '0');
  const subtotal = qty * harga;
  if (!jenis || !uraian || qty <= 0 || harga <= 0) {
    openToast('Lengkapi semua kolom edit item sebelum menyimpan.', 'warning');
    return;
  }
  const state = getProposalState(page);
  if (isNaN(index) || index < 0 || index >= state.items.length) return;
  state.items[index] = { jenis, uraian, qty, harga, subtotal };
  saveProposalState(page, state);
  renderProposalTable(page);
  updateGrandTotal(page);
  closeItemModal();
  openToast('Item pengajuan berhasil diperbarui.', 'success');
}

function deleteProposalItem(index) {
  const page = getPageName();
  const state = getProposalState(page);
  if (!state.items[index]) return;
  state.items.splice(index, 1);
  saveProposalState(page, state);
  renderProposalTable(page);
  updateGrandTotal(page);
  openToast('Item pengajuan berhasil dihapus.', 'success');
}

function openItemModal() {
  const overlay = document.getElementById('modalOverlay');
  if (overlay) overlay.classList.add('show');
}

function closeItemModal() {
  const overlay = document.getElementById('modalOverlay');
  if (overlay) overlay.classList.remove('show');
}

function showPreview() {
  const page = getPageName();
  const type = getProposalType(page);
  const config = pageConfig[type];
  if (!config) return;
  syncHeaderState(page);
  const state = getProposalState(page);
  if (!state.items.length) {
    openToast('Tambahkan minimal satu item sebelum preview Excel.', 'warning');
    return;
  }
  const preview = document.getElementById('previewCard');
  if (!preview) return;
  const header = `Kegiatan: ${state.header.kegiatan || '-'}\nSub Kegiatan: ${state.header.sub_kegiatan || '-'}\nSubbagian: ${state.header.subbagian || '-'}\nTanggal: ${state.header.tanggal || '-'}`;
  const rows = state.items.map((item, index) => `
    <tr>
      <td>${index + 1}</td>
      <td>${item.jenis}</td>
      <td>${item.uraian}</td>
      <td>${item.qty}</td>
      <td>${formatRupiah(item.harga)}</td>
      <td>${formatRupiah(item.subtotal)}</td>
    </tr>`).join('');
  const total = updateGrandTotal(page);
  const pph23 = Math.round(total * 0.023);
  const kasDaerah = Math.round(total * 0.01);
  const net = total - pph23 - kasDaerah;
  preview.innerHTML = `
    <div class="section-header">
      <div>
        <h2>Preview Excel</h2>
        <p>Periksa data sebelum mengunduh file Excel.</p>
      </div>
      <button class="btn btn-outline-danger" onclick="closePreview()"><i class="fa-solid fa-xmark me-2"></i>Tutup Preview</button>
    </div>
    <div class="preview-details">
      <div><strong>${config.exportTitle}</strong></div>
      <div>${header.replace(/\n/g, '<br>')}</div>
    </div>
    <div class="table-responsive">
      <table class="table-modern w-100">
        <thead>
          <tr>
            <th>No</th>
            <th>Belanja</th>
            <th>Uraian Belanja</th>
            <th>Qty</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>${rows}</tbody>
      </table>
    </div>
    <div class="preview-summary">
      <div>Total Subtotal: <strong>${formatRupiah(total)}</strong></div>
      <div>Potongan PPh23 (2.3%): <strong>${formatRupiah(pph23)}</strong></div>
      <div>Potongan Kas Daerah (1%): <strong>${formatRupiah(kasDaerah)}</strong></div>
      <div>Nilai Setelah Potongan: <strong>${formatRupiah(net)}</strong></div>
    </div>
  `;
  preview.classList.add('show');
  preview.scrollIntoView({ behavior: 'smooth' });
}

function closePreview() {
  const preview = document.getElementById('previewCard');
  if (preview) preview.classList.remove('show');
}

function buildExcelData(page, state) {
  const rows = [];
  const header = state.header;
  const type = getProposalType(page);
  rows.push([pageConfig[type].exportTitle]);
  rows.push([]);
  rows.push(['Dari Subbagian', header.subbagian || '']);
  rows.push(['Tanggal', header.tanggal || '']);
  rows.push(['Kegiatan', header.kegiatan || '']);
  rows.push(['Sub Kegiatan', header.sub_kegiatan || '']);
  rows.push([]);
  rows.push(['No', 'Belanja', 'Uraian Belanja + Qty', 'Nominal']);
  state.items.forEach((item, index) => {
    rows.push([index + 1, item.jenis, `${item.uraian} x ${item.qty}`, item.subtotal]);
  });
  const total = state.items.reduce((sum, item) => sum + Number(item.subtotal || 0), 0);
  const pph23 = Math.round(total * 0.023);
  const kasDaerah = Math.round(total * 0.01);
  const net = total - pph23 - kasDaerah;
  rows.push([]);
  rows.push(['', '', 'Total Subtotal', total]);
  rows.push(['', '', 'Potongan PPh23 2.3%', pph23]);
  rows.push(['', '', 'Potongan Kas Daerah 1%', kasDaerah]);
  rows.push(['', '', 'Total Setelah Potongan', net]);
  rows.push([]);
  rows.push(['Nama Bank', header.bank || 'Bank Negara Indonesia']);
  rows.push(['Rekening Bank', header.bankAccount || '']);
  rows.push(['Nama Penerima', header.penerima || '']);
  rows.push([]);
  rows.push(['', '', '']);
  rows.push(['Bendahara Bagian Umum', 'Kasubbag Rumah Tangga', 'Bendahara Subbag Rumah Tangga']);
  rows.push(['(...........................)', '(...........................)', '(...........................)']);
  return rows;
}

function exportExcel() {
  const page = getPageName();
  const type = getProposalType(page);
  if (!pageConfig[type]) return;
  syncHeaderState(page);
  const state = getProposalState(page);
  if (!state.items.length) {
    openToast('Tambahkan item terlebih dahulu sebelum mengunduh Excel.', 'warning');
    return;
  }
  showLoading('Mempersiapkan file Excel...');
  setTimeout(() => {
    const workbook = XLSX.utils.book_new();
    const worksheet = XLSX.utils.aoa_to_sheet(buildExcelData(page, state));
    worksheet['!cols'] = [{ wch: 5 }, { wch: 30 }, { wch: 50 }, { wch: 18 }];
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Pengajuan');
    const filename = `${pageConfig[type].fileName}_${new Date().toISOString().slice(0, 10)}.xlsx`;
    XLSX.writeFile(workbook, filename);
    hideLoading();
    openToast('Excel berhasil diunduh.', 'success');
  }, 500);
}

function showLoading(message) {
  const loader = document.getElementById('loadingOverlay');
  if (!loader) return;
  loader.querySelector('.loading-text').textContent = message;
  loader.classList.add('show');
}

function hideLoading() {
  const loader = document.getElementById('loadingOverlay');
  if (!loader) return;
  loader.classList.remove('show');
}

function initProposalPage() {
  const page = getPageName();
  if (pageConfig[page]) {
    localStorage.setItem(ACTIVE_PROPOSAL_TYPE_KEY, page);
  }
  renderProposalTypeSelection();
  renderProposalTypeUI();
  // attach listeners to all qty/harga inputs (main form + modal) for responsive subtotal updates
  document.querySelectorAll('.qty-input').forEach(el => {
    el.removeEventListener('input', calculateItemSubtotal);
    el.addEventListener('input', calculateItemSubtotal);
    el.removeEventListener('change', calculateItemSubtotal);
    el.addEventListener('change', calculateItemSubtotal);
  });
  document.querySelectorAll('.harga-input').forEach(el => {
    el.removeEventListener('input', applyRupiahMask);
    el.addEventListener('input', applyRupiahMask);
    el.removeEventListener('change', applyRupiahMask);
    el.addEventListener('change', applyRupiahMask);
  });
  document.getElementById('headerKegiatan')?.addEventListener('change', () => syncHeaderState(page));
  document.getElementById('headerSubKegiatan')?.addEventListener('change', () => syncHeaderState(page));
  document.getElementById('headerSubbagian')?.addEventListener('change', () => syncHeaderState(page));
  document.getElementById('headerTanggal')?.addEventListener('change', () => syncHeaderState(page));
  document.getElementById('headerBank')?.addEventListener('change', () => syncHeaderState(page));
  document.getElementById('headerRekening')?.addEventListener('change', () => syncHeaderState(page));
  document.getElementById('headerPenerima')?.addEventListener('change', () => syncHeaderState(page));
  // refresh subtotal fields if page restored with values
  refreshAllSubtotals();
}

function initPage() {
  setActiveNav();
  const toggle = document.getElementById('menuToggle');
  if (toggle) toggle.addEventListener('click', toggleSidebar);
  if (typeof renderDashboard === 'function') {
    renderDashboard();
  }
  const page = getPageName();
  if (page === 'pengajuan') {
    return;
  }
  if (['fasilitasi', 'atk', 'logistik'].includes(page)) {
    initProposalPage();
  } else if (['nota', 'dpp', 'billing', 'arsip', 'approval'].includes(page) && typeof renderTable === 'function') {
    renderTable(page);
  }
}

document.addEventListener('DOMContentLoaded', initPage);
