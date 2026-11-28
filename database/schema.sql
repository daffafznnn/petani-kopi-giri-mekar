PRAGMA foreign_keys = ON;

CREATE TABLE petani (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  id_petani TEXT NOT NULL UNIQUE,
  nama TEXT NOT NULL,
  alamat TEXT,
  luas_lahan REAL
);

CREATE TABLE panen (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  petani_id INTEGER NOT NULL REFERENCES petani(id) ON DELETE RESTRICT,
  tanggal_panen TEXT NOT NULL,
  jumlah_panen_kg REAL NOT NULL
);

INSERT INTO petani (id_petani, nama, alamat, luas_lahan) VALUES
 ('PTN-001', 'Budi Santoso (contoh)', 'Kp. Giri Mekar', 1.2),
 ('PTN-002', 'Siti Aminah (contoh)', 'Kp. Cilengkrang', 0.8),
 ('PTN-003', 'Dedi Hidayat (contoh)', 'Kp. Giri Mekar', 2.1);

INSERT INTO panen (petani_id, tanggal_panen, jumlah_panen_kg) VALUES
 (1, '2026-10-05', 150.0),
 (2, '2026-10-05', 90.0),
 (3, '2026-10-12', 210.0);
