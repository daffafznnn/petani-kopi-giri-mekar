# Sistem Informasi Petani Kopi Giri Mekar

UTS IF-025 Pemograman Web I. Aplikasi pencatatan data petani kopi dan hasil panen untuk kelompok tani Giri Mekar.

## Tech Stack

- PHP 8.x (native, tanpa framework), PDO
- SQLite 3
- HTML5, CSS3 (Grid + Flexbox)
- Vanilla JavaScript (fetch, Canvas 2D API untuk grafik)

## Struktur

```
index.php              Beranda (ringkasan jumlah petani & total panen dari DB)
data-petani.php         Form + tabel + grafik luas lahan (Full CRUD)
data-panen.php          Form + tabel + grafik total panen (Create + Read)
kontak.php              Halaman Kontak
includes/               Koneksi DB, header/footer bersama, helper response JSON
api/petani.php          Endpoint CRUD Data Petani
api/panen.php           Endpoint Create + Read Data Panen
assets/css/style.css    Desain hijau-cokelat tema kopi, responsif
assets/js/               Validasi, fetch dinamis, pencarian, grafik Canvas
database/schema.sql     Skema tabel petani & panen + data contoh
database/petani_kopi.sqlite  Database SQLite siap pakai (berisi data contoh berlabel)
```

## Menjalankan secara lokal

```bash
php -S localhost:8000 -t .
```

Lalu buka `http://localhost:8000/index.php`.

## Catatan

Data pada `petani_kopi.sqlite` adalah data contoh yang diberi label eksplisit `(contoh)`, bukan data petani sesungguhnya.
