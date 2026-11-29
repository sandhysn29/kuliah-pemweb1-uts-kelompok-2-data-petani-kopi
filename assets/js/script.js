
const formPetani = document.getElementById("formPetani");
const daftarPetani = document.getElementById("daftarPetani");
const pesanSukses = document.getElementById("pesanSukses");
const pencarian = document.getElementById("pencarian");
const tombolSimpan = document.getElementById("tombolSimpan");
const batalEdit = document.getElementById("batalEdit");

let idEditPetani = null;

const API = "api_petani.php";

let dataPetani = [];


// MENGAMBIL DATA DARI DATABASE
async function ambilDataPetani(kataKunci = "") {
    try {
        const response = await fetch(
            `${API}?cari=${encodeURIComponent(kataKunci)}`
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error(hasil.pesan || "Gagal mengambil data.");
        }

        dataPetani = hasil.data;
        tampilkanData();
        await perbaruiRingkasan();

    } catch (error) {
        console.error(error);
        alert("Gagal mengambil data dari database!");
    }
}

// MENGISI PILIHAN NAMA PETANI PADA FORM PANEN
async function muatPilihanPetani() {
    const pilihanPetani = document.getElementById("panenPetani");

    try {
        const response = await fetch(API);
        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error("Gagal mengambil daftar petani.");
        }

        pilihanPetani.innerHTML =
            '<option value="">Pilih Petani</option>';

        hasil.data.forEach(petani => {
            const option = document.createElement("option");

            option.value = petani.id;
            option.textContent = petani.nama;

            pilihanPetani.appendChild(option);
        });

    } catch (error) {
        console.error("Gagal memuat pilihan petani:", error);
    }
}



// MENAMPILKAN DATA PADA TABEL
function tampilkanData() {
    daftarPetani.innerHTML = "";

    if (dataPetani.length === 0) {
        daftarPetani.innerHTML =
            '<tr><td colspan="6">Data petani tidak ditemukan.</td></tr>';
        return;
    }

    dataPetani.forEach((petani, index) => {
        const tr = document.createElement("tr");

        const nilai = [
            index + 1,
            petani.id_petani,
            petani.nama,
            petani.alamat,
            Number(petani.luas_lahan).toFixed(2)
        ];

        nilai.forEach(item => {
            const td = document.createElement("td");
            td.textContent = item;
            tr.appendChild(td);
        });

        // Tombol edit dan hapus
        const tdAksi = document.createElement("td");

        const tombolEdit = document.createElement("button");
        tombolEdit.textContent = "Edit";
        tombolEdit.type = "button";
        tombolEdit.style.backgroundColor = "#386641";
        tombolEdit.style.color = "white";
        tombolEdit.style.border = "none";
        tombolEdit.style.padding = "6px 12px";
        tombolEdit.style.borderRadius = "5px";
        tombolEdit.style.cursor = "pointer";
        tombolEdit.style.marginRight = "6px";

        tombolEdit.addEventListener("click", () => {
            mulaiEdit(petani);
        });

        tdAksi.appendChild(tombolEdit);

        const tombolHapus = document.createElement("button");

        tombolHapus.textContent = "Hapus";
        tombolHapus.type = "button";
        tombolHapus.style.backgroundColor = "#dc3545";
        tombolHapus.style.color = "white";
        tombolHapus.style.border = "none";
        tombolHapus.style.padding = "6px 12px";
        tombolHapus.style.borderRadius = "5px";
        tombolHapus.style.cursor = "pointer";

        tombolHapus.addEventListener("click", () => {
            hapusPetani(petani.id);
        });

        tdAksi.appendChild(tombolHapus);
        tr.appendChild(tdAksi);

        daftarPetani.appendChild(tr);
    });
}


// MENGEDIT DATA PETANI
function mulaiEdit(petani) {
    document.getElementById("nama").value = petani.nama;
    document.getElementById("idPetani").value = petani.id_petani;
    document.getElementById("alamat").value = petani.alamat;
    document.getElementById("luasLahan").value = petani.luas_lahan;

    idEditPetani = petani.id;
    tombolSimpan.textContent = "Update Data";
    batalEdit.hidden = false;

    formPetani.scrollIntoView({ behavior: "smooth" });
    document.getElementById("nama").focus();
}

function batalkanEdit() {
    formPetani.reset();
    idEditPetani = null;
    tombolSimpan.textContent = "Simpan Data";
    batalEdit.hidden = true;
}

batalEdit.addEventListener("click", batalkanEdit);


// MENAMBAHKAN DATA KE DATABASE
formPetani.addEventListener("submit", async function(event) {
    event.preventDefault();

    const nama = document.getElementById("nama").value.trim();
    const idPetani = document.getElementById("idPetani").value.trim();
    const alamat = document.getElementById("alamat").value.trim();
    const luasLahan = Number(
        document.getElementById("luasLahan").value
    );

    if (!nama || !idPetani || !alamat) {
        alert("Semua data wajib diisi!");
        return;
    }

    if (!Number.isFinite(luasLahan) || luasLahan <= 0) {
        alert("Luas lahan harus lebih dari 0!");
        return;
    }

    try {
        const sedangEdit = idEditPetani !== null;

        const response = await fetch(API, {
            method: sedangEdit ? "PUT" : "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                id: idEditPetani,
                nama: nama,
                idPetani: idPetani,
                alamat: alamat,
                luasLahan: luasLahan
            })
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error(hasil.pesan || "Data gagal disimpan.");
        }

        if (pesanSukses) {
            pesanSukses.textContent = hasil.pesan;
            pesanSukses.style.display = "block";
        }

        if (sedangEdit) {
            batalkanEdit();
        } else {
            formPetani.reset();
        }

        pencarian.value = "";

        await ambilDataPetani();
        await muatPilihanPetani();
        

    } catch (error) {
        alert(error.message);
    }
});


// PENCARIAN DATA PETANI
pencarian.addEventListener("input", function() {
    ambilDataPetani(pencarian.value.trim());
});


// MENGHAPUS DATA PETANI
async function hapusPetani(id) {
    const konfirmasi = confirm(
        "Apakah Anda yakin ingin menghapus data petani ini?"
    );

    if (!konfirmasi) {
        return;
    }

    try {
        const response = await fetch(API, {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                id: id
            })
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error(hasil.pesan || "Data gagal dihapus.");
        }

        alert(hasil.pesan);

        await ambilDataPetani(pencarian.value.trim());
        await muatPilihanPetani();

    } catch (error) {
        alert(error.message);
    }
}



// MEMPERBARUI RINGKASAN DAN GRAFIK DASHBOARD
async function perbaruiRingkasan() {
    try {
        const response = await fetch(API);
        const hasil = await response.json();

        if (!response.ok || !hasil.status) return;

        const semuaPetani = hasil.data;
        const totalLuas = Number(hasil.ringkasan.total_luas);
        const totalPanen = Number(hasil.ringkasan.total_panen);

        document.getElementById("totalPetani").textContent =
            `${semuaPetani.length} Petani`;

        document.getElementById("totalLuas").textContent =
            `${totalLuas.toFixed(2)} Hektare`;

            document.getElementById("totalPanen").textContent =
    `${totalPanen.toLocaleString("id-ID")} Kg`;

        // Memperbarui grafik
        if (chartPanen) {
            chartPanen.data.datasets[0].data = [
                totalLuas,
                totalPanen
            ];

            chartPanen.update();
        }

    } catch (error) {
        console.error("Gagal memperbarui ringkasan:", error);
    }
}




// GRAFIK LUAS LAHAN DAN HASIL PANEN
const elemenGrafik = document.getElementById("grafikPanen");
let chartPanen = null;

function buatGrafik() {
    if (typeof Chart === "undefined" || !elemenGrafik) {
        return;
    }

    chartPanen = new Chart(elemenGrafik, {
        type: "bar",

        data: {
            labels: [
                "Luas Lahan (Ha)",
                "Hasil Panen (Kg)"
            ],

            datasets: [{
                label: "Data",
                data: [0, 0],
                backgroundColor: [
                    "#386641",
                    "#8B5E34"
                ],
                borderRadius: 8,
                yAxisID: "y"
            }]
        },

        options: {
            responsive: true,

            plugins: {
                legend: {
                    display: false
                },

                title: {
                    display: true,
                    text: "Informasi Luas Lahan dan Hasil Panen"
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    type: "linear",
                    position: "left",
                    title: {
                        display: true,
                        text: "Nilai"
                    }
                }
            }
        }
    });
}

// MENJALANKAN APLIKASI
buatGrafik();
ambilDataPetani();
muatPilihanPetani();


const formPanen = document.getElementById("formPanen");
const daftarPanen = document.getElementById("daftarPanen");
const pesanPanen = document.getElementById("pesanPanen");

const API_PANEN = "api_panen.php";

// MENAMPILKAN DATA HASIL PANEN
async function tampilkanDataPanen() {
    try {
        const response = await fetch(API_PANEN);
        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error(hasil.pesan || "Gagal mengambil data panen.");
        }

        daftarPanen.innerHTML = "";

        if (hasil.data.length === 0) {
            daftarPanen.innerHTML =
                '<tr><td colspan="5">Belum ada data hasil panen.</td></tr>';
            return;
        }

        hasil.data.forEach((panen, index) => {
            const tr = document.createElement("tr");

            const nilai = [
                index + 1,
                panen.nama_petani,
                panen.tanggal_panen,
                Number(panen.jumlah_panen).toFixed(2),
                panen.keterangan || "-"
            ];

            nilai.forEach(item => {
                const td = document.createElement("td");
                td.textContent = item;
                tr.appendChild(td);
            });

            daftarPanen.appendChild(tr);
        });

    } catch (error) {
        console.error("Gagal menampilkan data panen:", error);
    }
}


// MENYIMPAN DATA HASIL PANEN
formPanen.addEventListener("submit", async function(event) {
    event.preventDefault();

    const idPetani = document.getElementById("panenPetani").value;
    const tanggal = document.getElementById("tanggalPanen").value;
    const jumlah = document.getElementById("jumlahPanen").value;
    const keterangan = document.getElementById("keteranganPanen").value;

    if (!idPetani || !tanggal || !jumlah) {
        alert("Petani, tanggal, dan jumlah panen wajib diisi!");
        return;
    }

    try {
        const response = await fetch(API_PANEN, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                id_petani: idPetani,
                tanggal_panen: tanggal,
                jumlah_panen: jumlah,
                keterangan: keterangan
            })
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.status) {
            throw new Error(hasil.pesan || "Data panen gagal disimpan.");
        }

        pesanPanen.textContent = hasil.pesan;
        pesanPanen.style.display = "block";

        formPanen.reset();

        await tampilkanDataPanen();
        await perbaruiRingkasan();

    } catch (error) {
        alert(error.message);
    }
});


// MENJALANKAN TAMPILAN DATA PANEN
tampilkanDataPanen();
