<?php
session_start();
require_once __DIR__ . "/class/Auth.php";

Auth::requireRole("admin");

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengujian REST API</title>
</head>
<body>

    <h2>Pengujian REST API Barang</h2>

    <button onclick="getBarang()">Tampilkan Barang</button>

    <hr>

    <form id="formBarang">
        <input type="text" name="kategori"
               placeholder="Kategori" required><br><br>

        <input type="text" name="nama"
               placeholder="Nama Barang" required><br><br>

        <input type="text" name="gambar"
               placeholder="Nama Gambar"><br><br>

        <input type="number" name="harga_beli"
               placeholder="Harga Beli" min="0" required><br><br>

        <input type="number" name="harga_jual"
               placeholder="Harga Jual" min="0" required><br><br>

        <input type="number" name="stok"
               placeholder="Stok" min="0" required><br><br>

        <button type="submit">Tambah Barang</button>
    </form>

    <hr>
<h3>Edit Barang</h3>

<form id="formEdit">
    <input type="number" name="id_barang"
           placeholder="ID Barang" required><br><br>

    <input type="text" name="kategori"
           placeholder="Kategori" required><br><br>

    <input type="text" name="nama"
           placeholder="Nama Barang" required><br><br>

    <input type="text" name="gambar"
           placeholder="Nama Gambar"><br><br>

    <input type="number" name="harga_beli"
           placeholder="Harga Beli" min="0" required><br><br>

    <input type="number" name="harga_jual"
           placeholder="Harga Jual" min="0" required><br><br>

    <input type="number" name="stok"
           placeholder="Stok" min="0" required><br><br>

    <button type="submit">Edit Barang</button>
</form>

<hr>

<h3>Hapus Barang</h3>

<form id="formHapus">
    <input type="number" name="id_barang"
           placeholder="ID Barang" required>

    <button type="submit">Hapus Barang</button>
</form>

<hr>
    <h3>Hasil API</h3>
    <pre id="hasil"></pre>

    <script>
        const csrfToken = <?= json_encode($_SESSION["csrf_token"]) ?>;
    </script>

    <script src="assets/js/barang-api.js"></script>

</body>
</html>