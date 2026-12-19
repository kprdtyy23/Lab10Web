<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../class/Auth.php";
require_once __DIR__ . "/../class/BarangDatabase.php";

if (!Auth::check()) {
    http_response_code(401);
    echo json_encode([
        "status" => false,
        "message" => "Silakan login terlebih dahulu."
    ]);
    exit;
}

try {

    $db = new BarangDatabase();
    $method = $_SERVER["REQUEST_METHOD"];

    // Validasi akses untuk POST, PUT, DELETE
    if (in_array($method, ["POST", "PUT", "DELETE"])) {

        if (($_SESSION["user"]["role"] ?? "") !== "admin") {
            http_response_code(403);
            echo json_encode([
                "status" => false,
                "message" => "Akses ditolak."
            ]);
            exit;
        }

        $token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

        if (empty($_SESSION["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $token)) {

            http_response_code(403);
            echo json_encode([
                "status" => false,
                "message" => "Token CSRF tidak valid."
            ]);
            exit;
        }
    }

    $data = json_decode(
        file_get_contents("php://input"), true
    );

    // Validasi data POST dan PUT
    if (in_array($method, ["POST", "PUT"])) {

        if (
            !is_array($data) ||
            !isset(
                $data["kategori"],
                $data["nama"],
                $data["harga_beli"],
                $data["harga_jual"],
                $data["stok"]
            ) ||
            !is_string($data["kategori"]) ||
            !is_string($data["nama"]) ||
            trim($data["kategori"]) === "" ||
            trim($data["nama"]) === "" ||
            !is_string($data["gambar"] ?? "") ||
            !is_numeric($data["harga_beli"]) ||
            !is_numeric($data["harga_jual"]) ||
            filter_var($data["stok"], FILTER_VALIDATE_INT) === false ||
            $data["harga_beli"] < 0 ||
            $data["harga_jual"] < 0 ||
            $data["stok"] < 0
        ) {
            http_response_code(400);
            echo json_encode([
                "status" => false,
                "message" => "Data barang tidak valid."
            ]);
            exit;
        }
    }

    switch ($method) {

        // GET - Tampilkan barang
        case "GET":

            $hasil = $db->getAllBarang();

            http_response_code(200);

            echo json_encode([
                "status" => true,
                "message" => "Data barang berhasil ditampilkan.",
                "data" => $hasil
            ]);

            break;

        // POST - Tambah barang
        case "POST":

            $hasil = $db->tambahBarang(
                $data["kategori"],
                $data["nama"],
                $data["gambar"] ?? "",
                $data["harga_beli"],
                $data["harga_jual"],
                $data["stok"]
            );

            http_response_code($hasil ? 201 : 500);

            echo json_encode([
                "status" => $hasil,
                "message" => $hasil
                    ? "Barang berhasil ditambahkan."
                    : "Barang gagal ditambahkan."
            ]);

            break;

        // PUT - Edit barang
        case "PUT":

            $id = filter_var(
                $data["id_barang"] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$id || $id < 1) {
                http_response_code(400);
                echo json_encode([
                    "status" => false,
                    "message" => "ID barang tidak valid."
                ]);
                break;
            }

            if (!$db->getBarangById($id)) {
                http_response_code(404);
                echo json_encode([
                    "status" => false,
                    "message" => "Barang tidak ditemukan."
                ]);
                break;
            }

            $hasil = $db->updateBarang(
                $id,
                $data["kategori"],
                $data["nama"],
                $data["gambar"] ?? "",
                $data["harga_beli"],
                $data["harga_jual"],
                $data["stok"]
            );

            http_response_code($hasil ? 200 : 500);

            echo json_encode([
                "status" => $hasil,
                "message" => $hasil
                    ? "Barang berhasil diubah."
                    : "Barang gagal diubah."
            ]);

            break;

        // DELETE - Hapus barang
        case "DELETE":

            $id = filter_var(
                $data["id_barang"] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$id || $id < 1) {
                http_response_code(400);
                echo json_encode([
                    "status" => false,
                    "message" => "ID barang tidak valid."
                ]);
                break;
            }

            if (!$db->getBarangById($id)) {
                http_response_code(404);
                echo json_encode([
                    "status" => false,
                    "message" => "Barang tidak ditemukan."
                ]);
                break;
            }

            $hasil = $db->hapusBarang($id);

            http_response_code($hasil ? 200 : 500);

            echo json_encode([
                "status" => $hasil,
                "message" => $hasil
                    ? "Barang berhasil dihapus."
                    : "Barang gagal dihapus."
            ]);

            break;

        default:

            http_response_code(405);

            echo json_encode([
                "status" => false,
                "message" => "Method tidak diizinkan."
            ]);

            break;
    }

    $db->close();

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "status" => false,
        "message" => "Terjadi kesalahan pada server."
    ]);
}