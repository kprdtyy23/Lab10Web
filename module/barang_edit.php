<?php
require_once __DIR__ . '/../class/BarangDatabase.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<h2>ID barang tidak valid.</h2>";
    return;
}

$db = new BarangDatabase();
$barang = $db->getBarangById($id);

if (!$barang) {
    $db->close();
    echo "<h2>Data barang tidak ditemukan.</h2>";
    return;
}

$pesan = "";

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
        $berhasil = $db->updateBarang(
            $id,
            $kategori,
            $nama,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok
        );

        if ($berhasil) {
            $pesan = "Data barang berhasil diperbarui!";
            $barang = $db->getBarangById($id);
        } else {
            $pesan = "Data barang gagal diperbarui.";
        }
    }
}

$db->close();

function e_barang($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}
?>

<h2>Edit Barang</h2>

<p><?= e_barang($pesan) ?></p>

<form method="POST">

    <p>
        <label>Kategori:</label><br>
        <input type="text" name="kategori" maxlength="30"
               value="<?= e_barang($barang['kategori']) ?>" required>
    </p>

    <p>
        <label>Nama Barang:</label><br>
        <input type="text" name="nama" maxlength="30"
               value="<?= e_barang($barang['nama']) ?>" required>
    </p>

    <p>
        <label>Nama File Gambar:</label><br>
        <input type="text" name="gambar" maxlength="100"
               value="<?= e_barang($barang['gambar']) ?>">
    </p>

    <p>
        <label>Harga Beli:</label><br>
        <input type="number" name="harga_beli" min="0"
               value="<?= e_barang($barang['harga_beli']) ?>" required>
    </p>

    <p>
        <label>Harga Jual:</label><br>
        <input type="number" name="harga_jual" min="0"
               value="<?= e_barang($barang['harga_jual']) ?>" required>
    </p>

    <p>
        <label>Stok:</label><br>
        <input type="number" name="stok" min="0"
               value="<?= e_barang($barang['stok']) ?>" required>
    </p>

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php?page=barang_list">Kembali</a>

</form>
