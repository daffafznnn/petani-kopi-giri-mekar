<?php
require __DIR__ . '/includes/db.php';
$activePage = 'beranda';
require __DIR__ . '/includes/header.php';

$pdo = getDb();
$jumlahPetani = (int)$pdo->query('SELECT COUNT(*) FROM petani')->fetchColumn();
$totalPanen = (float)($pdo->query('SELECT COALESCE(SUM(jumlah_panen_kg), 0) FROM panen')->fetchColumn());
?>
<main style="display:block;">
  <section class="card" style="max-width:700px;">
    <h2>Selamat Datang</h2>
    <p>Sistem Informasi Petani Kopi Giri Mekar membantu mencatat data petani dan hasil panen kopi
       di wilayah Giri Mekar, mempermudah pengelolaan data luas lahan dan hasil panen.</p>
    <p style="display:flex;gap:32px;margin-top:20px;">
      <span><strong style="color:var(--green-deep);font-size:22px;"><?= $jumlahPetani ?></strong><br><span class="muted-note">Petani terdaftar</span></span>
      <span><strong style="color:var(--brown);font-size:22px;"><?= number_format($totalPanen, 1) ?> kg</strong><br><span class="muted-note">Total panen tercatat</span></span>
    </p>
    <p class="muted-note">Angka di atas diambil langsung dari database (bukan statistik contoh), tapi datanya sendiri masih berisi data contoh (lihat label "(contoh)" di Data Petani) sampai diisi data riil.</p>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
