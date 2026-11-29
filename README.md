# Sistem Informasi Petani Kopi Giri Mekar

Aplikasi web sederhana untuk mengelola data petani kopi dan hasil panen Kelompok Petani Kopi Giri Mekar.

Dibuat untuk memenuhi **Ujian Tengah Semester (UTS) Pemrograman Web 1** — Studi Kasus: Aplikasi Data Petani Kopi Giri Mekar.

## Anggota Kelompok 2

| No | Nama | Kelas | NIM |
|----|------|-------|-----|
| 1 | Dimas Arya Purnama Alam | TIF RM 24B | 24552011097 |
| 2 | Sandika Pryatna | TIF RM 24B | 24552011119 |
| 3 | Syauqi Anwar Makarim | TIF RM 24B | 24552011118 |
| 4 | Muhamad Sholihuddin | TIF RM 24B | 22552012034 |
| 5 | Sandhy Safarudin Nurdiansyah | TIF K 23B | 23552011464 |
| 6 | Gema Rajab Fauzan | TIF RM 24B | 24552011115 |
| 7 | Muhamad Rizaldy | TIF RM 24B | 24552011113 |
| 8 | Rafi Kanz Basarah | TIF RM 24B | 24552011081 |

## Tentang Aplikasi

Aplikasi satu halaman ini dipakai untuk:

- Mencatat data petani (nama, NIK/ID, alamat, luas lahan).
- Mencatat hasil panen (petani, tanggal, jumlah, keterangan).
- Melihat ringkasan total petani, total luas lahan, dan total hasil panen.
- Melihat grafik luas lahan dan hasil panen.

Data disimpan di database MySQL, bukan lagi di array JavaScript, jadi data tidak hilang saat halaman dimuat ulang.

## Teknologi yang Digunakan

- **HTML** — struktur halaman (`index.php`)
- **CSS** — desain tema hijau-cokelat dan layout responsif (`assets/css/style.css`)
- **JavaScript** — validasi, tabel dinamis, pencarian, dan grafik (`assets/js/script.js`)
- **PHP (PDO)** — API JSON untuk data petani dan panen (`api_petani.php`, `api_panen.php`, `koneksi.php`)
- **MySQL** — database `db_petani_kopi` (skema di `database/db_petani_kopi.sql`)
- **Chart.js (CDN)** — grafik batang luas lahan dan hasil panen

## Struktur Folder

```text
.
├── index.php                  # Halaman utama aplikasi
├── api_petani.php             # API data petani (GET, POST, DELETE)
├── api_panen.php              # API data panen (GET, POST)
├── koneksi.php                # Koneksi PDO ke MySQL
├── test_db.php                # Tes koneksi database
├── assets/
│   ├── css/style.css          # Tema hijau-cokelat + media query
│   └── js/script.js           # Fetch API, validasi, pencarian, grafik
├── database/
│   └── db_petani_kopi.sql     # Skema tabel + data contoh
└── images/
    ├── preview-desktop.png    # Tampilan desktop
    ├── preview-tablet.png     # Tampilan tablet
    ├── preview-hp.png         # Tampilan HP
    ├── demo-tambah-petani.png # Demo tambah data + pesan sukses
    ├── demo-pencarian.png     # Demo pencarian nama
    ├── demo-edit-petani.png   # Demo mode edit (form terisi + tombol Update)
    └── code/                  # Potongan kode implementasi
```

## Cara Menjalankan

1. Install XAMPP, lalu jalankan **Apache** dan **MySQL**.
2. Salin folder ini ke `C:\xampp\htdocs\data-petani-kopi`.
3. Buat database dengan mengimpor `database/db_petani_kopi.sql` lewat phpMyAdmin (tab **Import**), atau lewat terminal:
   ```bash
   mysql -u root < database/db_petani_kopi.sql
   ```
   File ini membuat database `db_petani_kopi`, tabel `petani` dan `panen`, beserta data contoh (5 petani, 4 data panen).
4. Pastikan pengaturan di `koneksi.php` sesuai (host `localhost`, database `db_petani_kopi`, user `root`, tanpa password).
5. Buka `http://localhost/data-petani-kopi/` di browser.
6. Untuk mengecek koneksi saja, buka `http://localhost/data-petani-kopi/test_db.php`.

Catatan: grafik Chart.js dimuat lewat CDN, jadi browser perlu koneksi internet saat pertama membuka halaman.

## Fitur yang Diimplementasikan

### 1. Struktur HTML

- Header dengan judul **"Sistem Informasi Petani Kopi Giri Mekar"**.
- Menu navigasi: Beranda, Data Petani, Data Panen, Kontak.
- Form input data petani: Nama Petani, NIK atau ID Petani, Alamat, Luas Lahan (hektare), tombol Simpan.
- Tabel data petani dengan kolom No, ID Petani, Nama Petani, Alamat, Luas Lahan (hektare).
- Tambahan di luar soal: kartu ringkasan (Total Petani, Total Luas Lahan, Total Hasil Panen), form dan tabel riwayat hasil panen, serta tombol Edit dan Hapus di tiap baris petani.

### 2. Desain CSS

- Warna dominan hijau (`#386641`, `#183d2b`) dan cokelat (`#6b4226`, `#8b5e34`) sesuai tema perkebunan kopi.
- Layout memakai Flexbox (menu navigasi) dan Grid (kartu ringkasan).
- Form dan tabel dibuat rapi dan mudah dibaca (padding, garis bawah baris, hover).
- Responsif dengan media query 768px dan 480px: kartu ringkasan menumpuk jadi satu kolom, menu membungkus, ukuran judul mengecil.
- Grafik batang untuk data luas lahan dan hasil panen (Chart.js).

### 3. JavaScript

- Validasi input: nama, ID petani, dan alamat tidak boleh kosong; luas lahan harus lebih dari 0.
- Tombol Simpan mengirim data ke server (fetch POST) dan tabel diperbarui otomatis tanpa reload halaman.
- Pesan sukses "Data petani berhasil disimpan!" tampil setelah data tersimpan.
- Pencarian data petani berdasarkan nama, langsung menyaring saat diketik (fetch GET dengan parameter `?cari=`).

### 4. Database (CRUD)

- Validasi di sisi server: nama, ID, dan alamat wajib diisi; luas lahan harus lebih dari 0.
- Tombol Simpan menyimpan data ke tabel `petani` di database secara dinamis.
- Pesan sukses tampil setelah data tersimpan di database.
- Pencarian berdasarkan nama dilakukan di database (`LIKE %nama%`).
- Tambahan: ubah data petani (PUT) — tombol Edit mengisi form dengan data lama, tombol Simpan berubah menjadi Update Data, dan tombol Batal Edit membatalkan mode edit. Hapus data petani (DELETE) dengan konfirmasi, dan pengelolaan data panen (tambah + tampil dengan JOIN ke tabel petani).

## Tampilan Aplikasi

### Desktop

![Tampilan desktop](images/preview-desktop.png)

### Tablet

![Tampilan tablet](images/preview-tablet.png)

### HP

![Tampilan HP](images/preview-hp.png)

### Demo: Tambah Data Petani

Form diisi lalu tombol Simpan ditekan — pesan sukses muncul dan tabel bertambah satu baris (5 menjadi 6 petani).

![Demo tambah petani](images/demo-tambah-petani.png)

### Demo: Pencarian Nama

Mengetik "siti" di kolom pencarian langsung menyaring tabel menjadi satu baris (Siti Rahma).

![Demo pencarian](images/demo-pencarian.png)

### Demo: Edit Data Petani

Tombol Edit mengisi form dengan data petani yang dipilih, tombol Simpan berubah menjadi Update Data, dan muncul tombol Batal Edit.

![Demo edit petani](images/demo-edit-petani.png)

## Bukti Implementasi (Potongan Kode)

### Koneksi database dengan PDO

![Koneksi PDO](images/code/code-koneksi-pdo.png)

### Validasi dan INSERT data petani di API

![API petani POST](images/code/code-api-petani-post.png)

### Update data petani di API (PUT)

![API petani PUT](images/code/code-api-petani-put.png)

### Submit form petani (fetch POST)

![Submit form](images/code/code-js-submit.png)

### Mode edit (isi form dan tombol Update)

![Mode edit](images/code/code-js-edit.png)

### Pencarian nama petani (fetch GET)

![Pencarian](images/code/code-js-pencarian.png)

### Grafik Chart.js

![Grafik](images/code/code-js-grafik.png)

### Media query responsif

![Media query](images/code/code-css-responsif.png)

## Catatan

- Data contoh yang terisi setelah import SQL: 5 petani (Budi Santoso, Siti Rahma, Agus Wijaya, Dewi Lestari, Joko Prasetyo) dan 4 data panen, total luas lahan 10,30 hektare dan total hasil panen 575 Kg.
- ID petani (NIK/ID) bersifat unik — data dengan ID yang sama tidak bisa disimpan dua kali.
- Petani yang masih memiliki data panen tidak bisa dihapus (database menolak dengan error 409).
- Grafik menampilkan total luas lahan dan total hasil panen dalam satu sumbu nilai, jadi batang luas lahan terlihat kecil dibanding batang panen karena satuannya berbeda (hektare vs kilogram).
