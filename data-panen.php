<?php
$activePage = 'panen';
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="card">
    <h2>Form Data Panen</h2>
    <form id="form-panen" novalidate>
      <div class="field">
        <label for="petaniId">Petani</label>
        <select id="petaniId" name="petaniId" required>
          <option value="">-- pilih petani --</option>
        </select>
      </div>
      <div class="field">
        <label for="tanggalPanen">Tanggal Panen</label>
        <input id="tanggalPanen" name="tanggalPanen" type="date" required>
      </div>
      <div class="field" id="field-jumlah">
        <label for="jumlahPanen">Jumlah Panen (kg)</label>
        <input id="jumlahPanen" name="jumlahPanen" type="number" step="0.1" min="0.1" required>
        <span class="err-msg" id="err-jumlah" role="alert"></span>
      </div>
      <button type="submit" class="primary" id="btn-simpan-panen">Simpan</button>
      <span class="toast" id="toast-panen" role="status"></span>
    </form>
  </section>

  <div class="content-col">
    <section class="card">
      <h2>Data Panen</h2>
      <div class="table-wrap">
        <table>
          <thead><tr><th>No</th><th>Tanggal</th><th>Nama Petani</th><th>Jumlah Panen (kg)</th></tr></thead>
          <tbody id="tbody-panen"></tbody>
        </table>
      </div>
    </section>

    <section class="card chart-card">
      <h2>Grafik Total Panen per Petani</h2>
      <canvas id="chart-panen" width="900" height="220" role="img" aria-label="Diagram batang total panen per petani"></canvas>
      <p class="muted-note">Diurut descending, value label di atas tiap bar.</p>
    </section>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="assets/js/chart.js"></script>
<script src="assets/js/panen.js"></script>
