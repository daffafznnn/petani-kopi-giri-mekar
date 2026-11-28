let allPetani = [];
let editingId = null;

function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str ?? '';
  return div.innerHTML;
}

function showToast(el, message, isError) {
  el.textContent = message;
  el.className = 'toast ' + (isError ? 'show-error' : 'show-success');
  setTimeout(() => { el.className = 'toast'; el.textContent = ''; }, 3500);
}

function clearFieldError(fieldId, errId) {
  document.getElementById(fieldId).classList.remove('invalid');
  document.getElementById(errId).textContent = '';
}

function setFieldError(fieldId, errId, message) {
  document.getElementById(fieldId).classList.add('invalid');
  document.getElementById(errId).textContent = '⚠ ' + message;
}

function validateForm(nama, idPetani) {
  let valid = true;
  clearFieldError('field-nama', 'err-nama');
  clearFieldError('field-idpetani', 'err-idpetani');
  if (nama.trim() === '') {
    setFieldError('field-nama', 'err-nama', 'Nama petani wajib diisi.');
    valid = false;
  }
  if (idPetani.trim() === '') {
    setFieldError('field-idpetani', 'err-idpetani', 'ID Petani wajib diisi.');
    valid = false;
  }
  return valid;
}

function renderPetaniTable(rows) {
  const tbody = document.getElementById('tbody-petani');
  tbody.innerHTML = '';
  if (rows.length === 0) {
    tbody.innerHTML = '<tr><td class="empty-state" colspan="6">Tidak ada petani ditemukan.</td></tr>';
    return;
  }
  rows.forEach((p, i) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${i + 1}</td><td>${escapeHtml(p.id_petani)}</td><td>${escapeHtml(p.nama)}</td><td>${escapeHtml(p.alamat ?? '')}</td><td>${escapeHtml(p.luas_lahan ?? '-')}</td>
      <td class="actions">
        <button type="button" class="edit" data-id="${p.id}">Edit</button>
        <button type="button" class="delete" data-id="${p.id}">Hapus</button>
      </td>`;
    tbody.appendChild(tr);
  });
  tbody.querySelectorAll('button.edit').forEach(btn => btn.addEventListener('click', () => startEdit(btn.dataset.id)));
  tbody.querySelectorAll('button.delete').forEach(btn => btn.addEventListener('click', () => deleteRow(btn.dataset.id)));
}

function startEdit(id) {
  const p = allPetani.find(x => String(x.id) === String(id));
  if (!p) return;
  editingId = p.id;
  document.getElementById('editingId').value = p.id;
  document.getElementById('nama').value = p.nama;
  document.getElementById('idpetani').value = p.id_petani;
  document.getElementById('alamat').value = p.alamat ?? '';
  document.getElementById('luas').value = p.luas_lahan ?? '';
  document.getElementById('btn-simpan').textContent = 'Simpan Perubahan';
  document.getElementById('nama').focus();
}

async function deleteRow(id) {
  if (!confirm('Yakin hapus data petani ini?')) return;
  const res = await fetch(`api/petani.php?id=${id}`, { method: 'DELETE' });
  const json = await res.json();
  const toast = document.getElementById('toast-petani');
  if (!res.ok) {
    if (json.error === 'masih_ada_panen') {
      showToast(toast, 'Tidak bisa hapus: petani masih punya data panen.', true);
    } else {
      showToast(toast, 'Gagal menghapus data petani.', true);
    }
    return;
  }
  showToast(toast, 'Data petani berhasil dihapus.', false);
  await loadPetani();
}

async function loadPetani() {
  const res = await fetch('api/petani.php');
  const json = await res.json();
  allPetani = json.data;
  renderPetaniTable(allPetani);
  const canvas = document.getElementById('chart-luas-lahan');
  if (canvas) {
    drawBarChart(canvas, allPetani.map(p => ({ label: p.nama.replace(' (contoh)', ''), value: p.luas_lahan ?? 0 })));
  }
}

function resetForm() {
  document.getElementById('form-petani').reset();
  document.getElementById('editingId').value = '';
  editingId = null;
  document.getElementById('btn-simpan').textContent = 'Simpan';
  clearFieldError('field-nama', 'err-nama');
  clearFieldError('field-idpetani', 'err-idpetani');
}

async function submitForm(e) {
  e.preventDefault();
  const nama = document.getElementById('nama').value;
  const idPetani = document.getElementById('idpetani').value;
  const alamat = document.getElementById('alamat').value;
  const luas = document.getElementById('luas').value;

  if (!validateForm(nama, idPetani)) return;

  const btn = document.getElementById('btn-simpan');
  const toast = document.getElementById('toast-petani');
  const isEdit = !!editingId;
  btn.disabled = true;
  const originalLabel = btn.textContent;
  btn.textContent = 'Menyimpan…';

  try {
    const url = isEdit ? `api/petani.php?id=${editingId}` : 'api/petani.php';
    const method = isEdit ? 'PUT' : 'POST';
    const res = await fetch(url, {
      method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ nama, id_petani: idPetani, alamat, luas_lahan: luas === '' ? null : luas }),
    });
    const json = await res.json();
    if (!res.ok) {
      if (json.error === 'id_duplikat') {
        setFieldError('field-idpetani', 'err-idpetani', 'ID Petani sudah dipakai petani lain.');
      } else {
        showToast(toast, 'Gagal menyimpan data petani.', true);
      }
      return;
    }
    showToast(toast, isEdit ? 'Data petani berhasil diperbarui' : 'Data petani berhasil ditambahkan', false);
    resetForm();
    await loadPetani();
  } finally {
    btn.disabled = false;
    btn.textContent = originalLabel;
  }
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('form-petani').addEventListener('submit', submitForm);
  document.getElementById('search-petani').addEventListener('input', (e) => {
    const term = e.target.value.trim().toLowerCase();
    const filtered = term === '' ? allPetani : allPetani.filter(p => p.nama.toLowerCase().includes(term));
    renderPetaniTable(filtered);
  });
  loadPetani();
});
