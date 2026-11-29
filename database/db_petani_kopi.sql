-- ============================================================
--  Database: db_petani_kopi
--  Sistem Informasi Petani Kopi Giri Mekar
--  UTS Pemrograman Web 1 — Kelompok 2
--
--  Cara pakai (phpMyAdmin / MySQL):
--  1. Import file ini ke MySQL (tab Import di phpMyAdmin),
--     atau jalankan:  mysql -u root < db_petani_kopi.sql
--  2. Pastikan koneksi.php memakai database db_petani_kopi.
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_petani_kopi
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_petani_kopi;

-- Tabel petani: data petani kopi.
-- id_petani (NIK/ID) dibuat UNIQUE supaya tidak bisa dobel,
-- sesuai pesan error 409 di api_petani.php.
CREATE TABLE IF NOT EXISTS petani (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_petani  VARCHAR(30)  NOT NULL UNIQUE,
  nama       VARCHAR(100) NOT NULL,
  alamat     TEXT         NOT NULL,
  luas_lahan DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel panen: riwayat hasil panen per petani.
-- Foreign key sengaja tanpa ON DELETE CASCADE: petani yang
-- masih punya data panen tidak boleh dihapus (API akan
-- mengembalikan error 409 "data terkait masih digunakan").
CREATE TABLE IF NOT EXISTS panen (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_petani     INT UNSIGNED NOT NULL,
  tanggal_panen DATE         NOT NULL,
  jumlah_panen  DECIMAL(10,2) NOT NULL,
  keterangan    TEXT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_panen_petani
    FOREIGN KEY (id_petani) REFERENCES petani (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Data contoh (dipakai juga untuk screenshot di README)
-- ------------------------------------------------------------
INSERT INTO petani (id_petani, nama, alamat, luas_lahan) VALUES
  ('3204011503850001', 'Budi Santoso',  'Kp. Giri Mekar, Desa Cikole',   2.50),
  ('3204012207900002', 'Siti Rahma',    'Kp. Pasir Angin, Desa Cikole', 1.75),
  ('3204010305820003', 'Agus Wijaya',   'Kp. Cibeureum, Desa Cikole',   3.20),
  ('3204011706880004', 'Dewi Lestari',  'Kp. Giri Mekar, Desa Cikole',   0.85),
  ('3204012511750005', 'Joko Prasetyo', 'Kp. Sukamaju, Desa Cikole',    2.00);

INSERT INTO panen (id_petani, tanggal_panen, jumlah_panen, keterangan) VALUES
  (1, '2026-11-10', 150.00, 'Kopi arabika, kualitas baik'),
  (3, '2026-11-12', 210.00, 'Panen pertama musim ini'),
  (2, '2026-11-15',  95.00, 'Kopi robusta'),
  (5, '2026-11-18', 120.00, NULL);
