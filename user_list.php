
<?php
require_once __DIR__ . '/class/Database.php';

$pesan = "";
$users = [];

try {
    $db = new Database();

    // Proses hapus data
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus_id"])) {
        $id = (int) $_POST["hapus_id"];

        if ($id > 0 && $db->deleteUser($id)) {
            $pesan = "Data berhasil dihapus!";
        } else {
            $pesan = "Data gagal dihapus.";
        }
    }

    // Ambil seluruh data user
    $users = $db->getAllUsers();
    $db->close();

} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan saat mengakses database.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna</title>
</head>
<body>

    <h2>Daftar Pengguna</h2>

    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

    <p>
        <a href="tambah_user.php">Tambah Pengguna</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        <?php if (count($users) > 0): ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $user["id"]) ?></td>
                    <td><?= htmlspecialchars($user["nama"]) ?></td>
                    <td><?= htmlspecialchars($user["email"]) ?></td>
                    <td>
                        <form method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input
                                type="hidden"
                                name="hapus_id"
                                value="<?= (int) $user["id"] ?>"
                            >
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Belum ada data pengguna.</td>
            </tr>
        <?php endif; ?>
    </table>

</body>
</html>
