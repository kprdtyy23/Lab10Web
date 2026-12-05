<?php

class BarangDatabase
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config_barang.php';

        $this->conn = new mysqli(
            $config_barang["host"],
            $config_barang["username"],
            $config_barang["password"],
            $config_barang["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException("Koneksi database barang gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    // Menampilkan semua barang
    public function getAllBarang()
    {
        $sql = "SELECT * FROM data_barang ORDER BY id_barang DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil barang berdasarkan ID
    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menambahkan barang
    public function tambahBarang($kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (kategori, nama, gambar, harga_beli, harga_jual, stok)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssddi",
            $kategori,
            $nama,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok
        );

        return $stmt->execute();
    }

    // Mengubah data barang
    public function updateBarang($id, $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang SET
            kategori = ?,
            nama = ?,
            gambar = ?,
            harga_beli = ?,
            harga_jual = ?,
            stok = ?
            WHERE id_barang = ?"
        );

        $stmt->bind_param(
            "sssddii",
            $kategori,
            $nama,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok,
            $id
        );

        return $stmt->execute();
    }

    // Menghapus barang
    public function hapusBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Menutup koneksi
    public function close()
    {
        $this->conn->close();
    }
}

?>
