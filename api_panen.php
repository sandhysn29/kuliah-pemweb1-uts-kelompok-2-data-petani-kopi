
<?php
header("Content-Type: application/json");
require_once "koneksi.php";

try {
    // MENGAMBIL DATA PANEN
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $sql = "SELECT 
                    panen.id,
                    petani.nama AS nama_petani,
                    panen.tanggal_panen,
                    panen.jumlah_panen,
                    panen.keterangan
                FROM panen
                JOIN petani ON panen.id_petani = petani.id
                ORDER BY panen.tanggal_panen DESC";

        $stmt = $koneksi->query($sql);

        echo json_encode([
            "status" => true,
            "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ]);
        exit;
    }

    // MENYIMPAN DATA PANEN
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $data = json_decode(file_get_contents("php://input"), true);

        $idPetani = $data["id_petani"] ?? "";
        $tanggal = $data["tanggal_panen"] ?? "";
        $jumlah = $data["jumlah_panen"] ?? "";
        $keterangan = $data["keterangan"] ?? "";

        if (!$idPetani || !$tanggal || !$jumlah) {
            throw new Exception("Data panen wajib diisi!");
        }

        if (!is_numeric($jumlah) || $jumlah <= 0) {
            throw new Exception("Jumlah panen harus lebih dari 0!");
        }

        $cek = $koneksi->prepare("SELECT id FROM petani WHERE id = ?");
        $cek->execute([$idPetani]);

        if (!$cek->fetch()) {
            throw new Exception("Petani tidak ditemukan!");
        }

        $stmt = $koneksi->prepare(
            "INSERT INTO panen 
            (id_petani, tanggal_panen, jumlah_panen, keterangan)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $idPetani,
            $tanggal,
            $jumlah,
            $keterangan
        ]);

        echo json_encode([
            "status" => true,
            "pesan" => "Data hasil panen berhasil disimpan!"
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode([
        "status" => false,
        "pesan" => "Metode tidak diizinkan."
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "pesan" => $e->getMessage()
    ]);
}
