<?php
require_once __DIR__ . '/template/header.php';
require_once __DIR__ . '/template/sidebar.php';

$halaman = $_GET['page'] ?? 'home';

$daftarHalaman = [
    'home' => 'home.php',
    'user_list' => 'user_list.php',
    'tambah_user' => 'tambah_user.php',
    'barang_list' => 'barang_list.php',
    'barang_tambah' => 'barang_tambah.php',
    'barang_edit' => 'barang_edit.php',
    'barang_hapus' => 'barang_hapus.php'
];
?>

<main>
    <?php
    if (array_key_exists($halaman, $daftarHalaman)) {
        require __DIR__ . '/module/' . $daftarHalaman[$halaman];
    } else {
        echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
        echo "<p>Halaman yang kamu cari tidak tersedia.</p>";
    }
    ?>
</main>

<?php require_once __DIR__ . '/template/footer.php'; ?>
