
<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$halaman = $_GET['page'] ?? 'home';

$daftarHalaman = [
    'home' => 'home.php',
    'user_list' => 'user_list.php',
    'tambah_user' => 'tambah_user.php',
    'barang_list' => 'barang_list.php',
    'barang_tambah' => 'barang_tambah.php',
    'barang_edit' => 'barang_edit.php',
    'barang_hapus' => 'barang_hapus.php',

    'auth/register' => 'auth/register.php',
    'auth/login' => 'auth/login.php',
    'auth/logout' => 'auth/logout.php',
    'dashboard/index' => 'dashboard/index.php',
    'profile/index' => 'profile/index.php',
    'admin/kelola' => 'admin/kelola.php',
];

// Halaman yang wajib login
$protectedRoutes = [
    'barang_tambah',
    'barang_edit',
    'barang_hapus',
    'dashboard/index',
    'profile/index',
    'admin/kelola'
];

if (in_array($halaman, $protectedRoutes, true)) {
    Auth::requireLogin();
}

require_once __DIR__ . '/template/header.php';
?>

<main>
    <?php
    if (array_key_exists($halaman, $daftarHalaman)) {
        require __DIR__ . '/module/' . $daftarHalaman[$halaman];
    } else {
        http_response_code(404);
        echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
        echo "<p>Halaman yang kamu cari tidak tersedia.</p>";
    }
    ?>
</main>

<?php require_once __DIR__ . '/template/footer.php'; ?>
