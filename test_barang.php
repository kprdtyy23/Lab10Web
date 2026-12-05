<?php
require_once __DIR__ . '/class/BarangDatabase.php';

try {
    $db = new BarangDatabase();

    echo "<h2>Koneksi Database Barang Berhasil!</h2>";
    echo "Database latihan01 berhasil terhubung.";

    $db->close();

} catch (Throwable $e) {
    echo "<h2>Koneksi Gagal!</h2>";
    echo htmlspecialchars($e->getMessage());
}
?>
