
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Informasi Petani Kopi Giri Mekar</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
    <h1>Sistem Informasi Petani Kopi Giri Mekar</h1>
    <p>Kelompok Petani Kopi Giri Mekar</p>
</header>

<nav>
    <ul>
        <li><a href="#beranda">Beranda</a></li>
        <li><a href="#data-petani">Data Petani</a></li>
        <li><a href="#data-panen">Data Panen</a></li>
        <li><a href="#kontak">Kontak</a></li>
    </ul>
</nav>

<main>

    <!-- BERANDA -->
    <section id="beranda">
        <h2>Selamat Datang</h2>

        <p>
            Selamat datang di Sistem Informasi Petani Kopi Giri Mekar.
            Aplikasi ini digunakan untuk mengelola informasi petani,
            luas lahan, dan data hasil panen kopi.
        </p>

        <div class="ringkasan">

            <div class="card">
                <h3>Total Petani</h3>
                <p id="totalPetani">0 Petani</p>
            </div>

            <div class="card">
                <h3>Total Luas Lahan</h3>
                <p id="totalLuas">0 Hektare</p>
            </div>

            <div class="card">
                <h3>Total Hasil Panen</h3>
                <p id="totalPanen">0 Kg</p>
            </div>

        </div>
    </section>


    <!-- DATA PETANI -->
    <section id="data-petani">

        <h2>Form Input Data Petani</h2>

        <div id="pesanSukses" role="status" aria-live="polite"></div>

        <form id="formPetani">

            <label for="nama">Nama Petani</label>
            <input
                type="text"
                id="nama"
                name="nama"
                placeholder="Masukkan nama petani"
                required
            >

            <label for="idPetani">NIK atau ID Petani</label>
            <input
                type="text"
                id="idPetani"
                name="idPetani"
                placeholder="Masukkan NIK atau ID petani"
                required
            >

            <label for="alamat">Alamat</label>
            <textarea
                id="alamat"
                name="alamat"
                placeholder="Masukkan alamat petani"
                required
            ></textarea>

            <label for="luasLahan">Luas Lahan (Hektare)</label>
            <input
                type="number"
                id="luasLahan"
                name="luasLahan"
                placeholder="Contoh: 2.5"
                min="0.01"
                step="0.01"
                required
            >

            <button type="submit" id="tombolSimpan">Simpan Data</button>
            <button type="button" id="batalEdit" hidden>Batal Edit</button>

        </form>


        <h2 class="judul-tabel">Daftar Data Petani</h2>

        <input
            type="search"
            id="pencarian"
            placeholder="Cari nama petani..."
            aria-label="Cari nama petani"
        >

        <div class="table-container">

            <table id="tabelPetani">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Petani</th>
                        <th>Nama Petani</th>
                        <th>Alamat</th>
                        <th>Luas Lahan (Hektare)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="daftarPetani">
                    <tr>
                        <td colspan="6">Belum ada data petani.</td>
                    </tr>
                </tbody>

            </table>

        </div>

    </section>


    <!-- DATA HASIL PANEN -->
    <section id="data-panen">

        <h2>Data Hasil Panen</h2>

        <p>
            Bagian ini digunakan untuk mengelola data hasil panen kopi
            berdasarkan petani, tanggal panen, dan jumlah hasil panen.
        </p>


        <!-- FORM INPUT PANEN -->
        <div class="form-panen">

            <h3>Tambah Data Hasil Panen</h3>

            <form id="formPanen">

                <label for="panenPetani">Nama Petani</label>

                <select id="panenPetani" required>
                    <option value="">Pilih Petani</option>
                </select>


                <label for="tanggalPanen">Tanggal Panen</label>

                <input
                    type="date"
                    id="tanggalPanen"
                    required
                >


                <label for="jumlahPanen">Jumlah Panen (Kg)</label>

                <input
                    type="number"
                    id="jumlahPanen"
                    min="0.01"
                    step="0.01"
                    placeholder="Contoh: 150"
                    required
                >


                <label for="keteranganPanen">Keterangan</label>

                <textarea
                    id="keteranganPanen"
                    placeholder="Masukkan keterangan panen"
                ></textarea>


                <button type="submit">Simpan Data Panen</button>

            </form>

            <p id="pesanPanen" role="status" aria-live="polite"></p>

        </div>


        <!-- TABEL RIWAYAT PANEN -->
        <h3 class="judul-tabel">Riwayat Hasil Panen</h3>

        <div class="table-container">

            <table id="tabelPanen">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Petani</th>
                        <th>Tanggal Panen</th>
                        <th>Jumlah Panen (Kg)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody id="daftarPanen">
                    <tr>
                        <td colspan="5">Belum ada data panen.</td>
                    </tr>
                </tbody>

            </table>

        </div>


        <!-- GRAFIK -->
        <div class="grafik-container">

            <h3>Grafik Luas Lahan dan Hasil Panen</h3>

            <canvas id="grafikPanen"></canvas>

        </div>

    </section>


    <!-- KONTAK -->
    <section id="kontak">

        <h2>Kontak</h2>

        <p>Kelompok Petani Kopi Giri Mekar</p>

        <p>
            Aplikasi ini dibuat untuk membantu pengelolaan
            data petani dan hasil panen.
        </p>

    </section>

</main>


<footer>
    <p>
        &copy; 2026 Sistem Informasi Petani Kopi Giri Mekar.
        All Rights Reserved.
    </p>
</footer>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>
