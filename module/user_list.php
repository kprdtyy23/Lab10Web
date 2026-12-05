<?php
require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();
    $users = $db->getAllUsers();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $users = [];
    echo "<p>Gagal mengambil data pengguna.</p>";
}
?>

<h2>Daftar Pengguna</h2>

<p><a href="index.php?page=tambah_user">Tambah Pengguna</a></p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
    </tr>

    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars((string) $user['id']) ?></td>
            <td><?= htmlspecialchars($user['nama']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>