
<?php
require_once "koneksi.php";

header("Content-Type: application/json; charset=UTF-8");

try {
    // MENAMPILKAN DAN MENCARI DATA
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $cari = trim($_GET["cari"] ?? "");

        $sql = "SELECT id, id_petani, nama, alamat, luas_lahan
                FROM petani
                WHERE nama LIKE :cari
                ORDER BY id DESC";

        $stmt = $koneksi->prepare($sql);
        $stmt->execute([":cari" => "%" . $cari . "%"]);

        // Menghitung total luas lahan
$stmtLuas = $koneksi->query(
    "SELECT COALESCE(SUM(luas_lahan), 0) FROM petani"
);
$totalLuas = (float) $stmtLuas->fetchColumn();

// Menghitung total hasil panen
$stmtPanen = $koneksi->query(
    "SELECT COALESCE(SUM(jumlah_panen), 0) FROM panen"
);
$totalPanen = (float) $stmtPanen->fetchColumn();

echo json_encode([
    "status" => true,
    "data" => $stmt->fetchAll(PDO::FETCH_ASSOC),
    "ringkasan" => [
        "total_luas" => $totalLuas,
        "total_panen" => $totalPanen
    ]
]);
exit;
    }

    // MENAMBAHKAN DATA
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $input = json_decode(file_get_contents("php://input"), true);

        $nama = trim($input["nama"] ?? "");
        $idPetani = trim($input["idPetani"] ?? "");
        $alamat = trim($input["alamat"] ?? "");
        $luasLahan = $input["luasLahan"] ?? "";

        if ($nama === "" || $idPetani === "" || $alamat === "") {
            http_response_code(400);
            echo json_encode([
                "status" => false,
                "pesan" => "Semua data wajib diisi."
            ]);
            exit;
        }

        if (!is_numeric($luasLahan) || $luasLahan <= 0) {
            http_response_code(400);
            echo json_encode([
                "status" => false,
                "pesan" => "Luas lahan harus lebih dari 0."
            ]);
            exit;
        }

        $sql = "INSERT INTO petani
                (id_petani, nama, alamat, luas_lahan)
                VALUES (:id_petani, :nama, :alamat, :luas_lahan)";

        $stmt = $koneksi->prepare($sql);
        $stmt->execute([
            ":id_petani" => $idPetani,
            ":nama" => $nama,
            ":alamat" => $alamat,
            ":luas_lahan" => $luasLahan
        ]);

        echo json_encode([
            "status" => true,
            "pesan" => "Data petani berhasil disimpan!",
            "id" => $koneksi->lastInsertId()
        ]);
        exit;
    }

    // MENGUBAH DATA
    if ($_SERVER["REQUEST_METHOD"] === "PUT") {
        $input = json_decode(file_get_contents("php://input"), true);

        $id = $input["id"] ?? "";
        $nama = trim($input["nama"] ?? "");
        $idPetani = trim($input["idPetani"] ?? "");
        $alamat = trim($input["alamat"] ?? "");
        $luasLahan = $input["luasLahan"] ?? "";

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                "status" => false,
                "pesan" => "ID data tidak valid."
            ]);
            exit;
        }

        if ($nama === "" || $idPetani === "" || $alamat === "") {
            http_response_code(400);
            echo json_encode([
                "status" => false,
                "pesan" => "Semua data wajib diisi."
            ]);
            exit;
        }

        if (!is_numeric($luasLahan) || $luasLahan <= 0) {
            http_response_code(400);
            echo json_encode([
                "status" => false,
                "pesan" => "Luas lahan harus lebih dari 0."
            ]);
            exit;
        }

        $sql = "UPDATE petani
                SET id_petani = :id_petani, nama = :nama,
                    alamat = :alamat, luas_lahan = :luas_lahan
                WHERE id = :id";

        $stmt = $koneksi->prepare($sql);
        $stmt->execute([
            ":id_petani" => $idPetani,
            ":nama" => $nama,
            ":alamat" => $alamat,
            ":luas_lahan" => $luasLahan,
            ":id" => $id
        ]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "status" => false,
                "pesan" => "Data petani tidak ditemukan."
            ]);
            exit;
        }

        echo json_encode([
            "status" => true,
            "pesan" => "Data petani berhasil diubah!"
        ]);
        exit;
    }

    // MENGHAPUS DATA
    if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $input["id"] ?? "";

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                "status" => false,
                "pesan" => "ID data tidak valid."
            ]);
            exit;
        }

        $stmt = $koneksi->prepare("DELETE FROM petani WHERE id = :id");
        $stmt->execute([":id" => $id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "status" => false,
                "pesan" => "Data petani tidak ditemukan."
            ]);
            exit;
        }

        echo json_encode([
            "status" => true,
            "pesan" => "Data petani berhasil dihapus!"
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode([
        "status" => false,
        "pesan" => "Metode tidak diizinkan."
    ]);

} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        http_response_code(409);
        echo json_encode([
            "status" => false,
            "pesan" => "ID petani sudah terdaftar atau data terkait masih digunakan."
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            "status" => false,
            "pesan" => "Terjadi kesalahan database."
        ]);
    }
}
?>
