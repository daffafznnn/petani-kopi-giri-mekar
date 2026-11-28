<?php
$activePage = 'petani';
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="card">
    <h2>Form Data Petani</h2>
    <form id="form-petani" novalidate>
      <input type="hidden" id="editingId" value="">
      <div class="field" id="field-nama">
        <label for="nama">Nama Petani</label>
        <input id="nama" name="nama" type="text" required>
        <span class="err-msg" id="err-nama" role="alert"></span>
      </div>
      <div class="field" id="field-idpetani">
        <label for="idpetani">NIK / ID Petani</label>
        <input id="idpetani" name="idpetani" type="text" required>
        <span class="err-msg" id="err-idpetani" role="alert"></span>
      </div>
      <div class="field">
        <label for="alamat">Alamat</label>
        <input id="alamat" name="alamat" type="text">
      </div>
      <div class="field">
        <label for="luas">Luas Lahan (hektare)</label>
        <input id="luas" name="luas" type="number" step="0.1" min="0">
      </div>
      <button type="submit" class="primary" id="btn-simpan">Simpan</button>
      <span class="toast" id="toast-petani" role="status"></span>
    </form>
  </section>

  <div class="content-col">
    <section class="card">
      <h2>Data Petani</h2>
      <div class="toolbar">
        <input type="search" id="search-petani" placeholder="Cari nama petani…" aria-label="Cari nama petani">
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>No</th><th>ID Petani</th><th>Nama Petani</th><th>Alamat</th><th>Luas Lahan (ha)</th><th>Aksi</th></tr></thead>
          <tbody id="tbody-petani"></tbody>
        </table>
      </div>
    </section>

    <section class="card chart-card">
      <h2>Grafik Luas Lahan per Petani</h2>
      <canvas id="chart-luas-lahan" width="900" height="220" role="img" aria-label="Diagram batang luas lahan per petani"></canvas>
      <p class="muted-note">Diurut descending, value label di atas tiap bar.</p>
    </section>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/chart.js"></script>
<script src="assets/js/petani.js"></script>
