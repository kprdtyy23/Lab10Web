

<nav>
    <?php if (Auth::check()): ?>

        <p>Menu Pengguna</p>

        <a href="index.php?page=home">Home</a><br>
        <a href="index.php?page=dashboard/index">Dashboard</a><br>
        <a href="index.php?page=profile/index">Profil</a><br>
        <a href="index.php?page=barang_list">Daftar Barang</a><br>
        <a href="index.php?page=barang_tambah">Tambah Barang</a><br>
        <a href="index.php?page=user_list">Daftar User</a><br>

        <?php if (($_SESSION["user"]["role"] ?? "") === "admin"): ?>
            <a href="index.php?page=admin/kelola">Kelola Admin</a><br>
        <?php endif; ?>

        <a href="index.php?page=auth/logout">Logout</a><br>

    <?php else: ?>

        <p>Menu Pengunjung</p>

        <a href="index.php?page=home">Home</a><br>
        <a href="index.php?page=auth/login">Login</a><br>
        <a href="index.php?page=auth/register">Registrasi</a><br>

    <?php endif; ?>
</nav>
