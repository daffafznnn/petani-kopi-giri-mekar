let allPanen = [];

function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str ?? '';
  return div.innerHTML;
}

function showPanenToast(message, isError) {
  const el = document.getElementById('toast-panen');
  el.textContent = message;
  el.className = 'toast ' + (isError ? 'show-error' : 'show-success');
  setTimeout(() => { el.className = 'toast'; el.textContent = ''; }, 3500);
}

async function loadPetaniOptions() {
  const res = await fetch('api/petani.php');
  const json = await res.json();
  const select = document.getElementById('petaniId');
  json.data.forEach(p => {
    const opt = document.createElement('option');
    opt.value = p.id;
    opt.textContent = p.nama;
    select.appendChild(opt);
  });
}

function renderPanenTable(rows) {
  const tbody = document.getElementById('tbody-panen');
  tbody.innerHTML = '';
  if (rows.length === 0) {
    tbody.innerHTML = '<tr><td class="empty-state" colspan="4">Tidak ada data panen.</td></tr>';
    return;
  }
  rows.forEach((p, i) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${i + 1}</td><td>${escapeHtml(p.tanggal_panen)}</td><td>${escapeHtml(p.nama_petani)}</td><td>${escapeHtml(p.jumlah_panen_kg)}</td>`;
    tbody.appendChild(tr);
  });
}

async function loadPanen() {
  const res = await fetch('api/panen.php');
  const json = await res.json();
  allPanen = json.data;
  renderPanenTable(allPanen);

  const agregat = {};
  allPanen.forEach(p => {
    const label = p.nama_petani.replace(' (contoh)', '');
    agregat[label] = (agregat[label] || 0) + p.jumlah_panen_kg;
  });
  const items = Object.entries(agregat).map(([label, value]) => ({ label, value }));
  const canvas = document.getElementById('chart-panen');
  if (canvas) drawBarChart(canvas, items);
}

async function submitPanenForm(e) {
  e.preventDefault();
  const petaniId = document.getElementById('petaniId').value;
  const tanggal = document.getElementById('tanggalPanen').value;
  const jumlah = document.getElementById('jumlahPanen').value;

  document.getElementById('field-jumlah').classList.remove('invalid');
  document.getElementById('err-jumlah').textContent = '';

  if (!petaniId || !tanggal) return; // required attr browser sudah cegah ini
  if (!jumlah || Number(jumlah) <= 0) {
    document.getElementById('field-jumlah').classList.add('invalid');
    document.getElementById('err-jumlah').textContent = '⚠ Jumlah panen harus lebih dari 0.';
    return;
  }

  const btn = document.getElementById('btn-simpan-panen');
  btn.disabled = true;
  const original = btn.textContent;
  btn.textContent = 'Menyimpan…';

  try {
    const res = await fetch('api/panen.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ petani_id: Number(petaniId), tanggal_panen: tanggal, jumlah_panen_kg: jumlah }),
    });
    const json = await res.json();
    if (!res.ok) {
      const msg = json.error === 'jumlah_tidak_valid' ? 'Jumlah panen tidak valid.'
        : json.error === 'petani_tidak_ditemukan' ? 'Petani tidak ditemukan.'
        : 'Gagal menyimpan data panen.';
      showPanenToast(msg, true);
      return;
    }
    showPanenToast('Data panen berhasil ditambahkan', false);
    document.getElementById('form-panen').reset();
    await loadPanen();
  } finally {
    btn.disabled = false;
    btn.textContent = original;
  }
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('form-panen').addEventListener('submit', submitPanenForm);
  loadPetaniOptions();
  loadPanen();
});
