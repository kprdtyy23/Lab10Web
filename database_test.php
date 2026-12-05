<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "<h2>Koneksi Database Berhasil!</h2>";
    echo "Class Database berhasil terhubung ke MySQL.";

    $db->close();

} catch (Throwable $e) {
    echo "<h2>Koneksi Database Gagal!</h2>";
    echo htmlspecialchars($e->getMessage());
}

?>
