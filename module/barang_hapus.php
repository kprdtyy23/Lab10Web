<?php
require_once __DIR__ . '/../class/BarangDatabase.php';

$id = filter_input(INPUT_POST, 'id_barang', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<h2>ID barang tidak valid.</h2>";
    echo '<a href="index.php?page=barang_list">Kembali</a>';
    return;
}

try {
    $db = new BarangDatabase();
    $berhasil = $db->hapusBarang($id);
    $db->close();

    if ($berhasil) {
        echo "<h2>Barang berhasil dihapus!</h2>";
    } else {
        echo "<h2>Barang gagal dihapus atau tidak ditemukan.</h2>";
    }

} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<h2>Terjadi kesalahan saat menghapus barang.</h2>";
}
?>

<p>
    <a href="index.php?page=barang_list">Kembali ke Daftar Barang</a>
</p>
