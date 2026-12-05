<?php
require_once __DIR__ . '/../class/BarangDatabase.php';

$pesan = "";

$kategori = "";
$nama = "";
$gambar = "";
$harga_beli = "";
$harga_jual = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kategori = trim($_POST["kategori"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $gambar = trim($_POST["gambar"] ?? "");
    $harga_beli = $_POST["harga_beli"] ?? "";
    $harga_jual = $_POST["harga_jual"] ?? "";
    $stok = $_POST["stok"] ?? "";

    if (
        $kategori === "" ||
        $nama === "" ||
        !is_numeric($harga_beli) ||
        !is_numeric($harga_jual) ||
        !filter_var($stok, FILTER_VALIDATE_INT) ||
        $harga_beli < 0 ||
        $harga_jual < 0 ||
        $stok < 0
    ) {
        $pesan = "Periksa kembali data yang kamu masukkan.";
    } else {
        try {
            $db = new BarangDatabase();

            $berhasil = $db->tambahBarang(
                $kategori,
                $nama,
                $gambar,
                $harga_beli,
                $harga_jual,
                $stok
            );

            $db->close();

            if ($berhasil) {
                $pesan = "Barang berhasil ditambahkan!";

                $kategori = "";
                $nama = "";
                $gambar = "";
                $harga_beli = "";
                $harga_jual = "";
                $stok = "";
            } else {
                $pesan = "Barang gagal ditambahkan.";
            }

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan barang.";
        }
    }
}

function aman($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}
?>

<h2>Tambah Barang</h2>

<p><?= aman($pesan) ?></p>

<form method="POST">

    <p>
        <label>Kategori:</label><br>
        <input type="text" name="kategori" maxlength="30"
               value="<?= aman($kategori) ?>" required>
    </p>

    <p>
        <label>Nama Barang:</label><br>
        <input type="text" name="nama" maxlength="30"
               value="<?= aman($nama) ?>" required>
    </p>

    <p>
        <label>Nama File Gambar:</label><br>
        <input type="text" name="gambar" maxlength="100"
               value="<?= aman($gambar) ?>">
    </p>

    <p>
        <label>Harga Beli:</label><br>
        <input type="number" name="harga_beli" min="0"
               value="<?= aman($harga_beli) ?>" required>
    </p>

    <p>
        <label>Harga Jual:</label><br>
        <input type="number" name="harga_jual" min="0"
               value="<?= aman($harga_jual) ?>" required>
    </p>

    <p>
        <label>Stok:</label><br>
        <input type="number" name="stok" min="0"
               value="<?= aman($stok) ?>" required>
    </p>

    <button type="submit">Simpan Barang</button>
    <a href="index.php?page=barang_list">Kembali</a>

</form>
