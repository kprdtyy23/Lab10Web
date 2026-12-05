
<?php
require_once __DIR__ . '/../class/BarangDatabase.php';

try {
    $db = new BarangDatabase();
    $barang = $db->getAllBarang();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $barang = [];
    echo "<p>Gagal mengambil data barang.</p>";
}
?>

<h2>Data Barang</h2>

<p>
    <a href="index.php?page=barang_tambah">+ Tambah Barang</a>
</p>

<p>
    <a href="index.php?page=barang_list">Muat Ulang Data</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Kategori</th>
        <th>Nama Barang</th>
        <th>Gambar</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($barang as $item): ?>
        <tr>
            <td><?= htmlspecialchars((string) $item['id_barang']) ?></td>
            <td><?= htmlspecialchars($item['kategori'] ?? '') ?></td>
            <td><?= htmlspecialchars($item['nama'] ?? '') ?></td>
            <td><?= htmlspecialchars($item['gambar'] ?? '') ?></td>
            <td><?= htmlspecialchars((string) $item['harga_beli']) ?></td>
            <td><?= htmlspecialchars((string) $item['harga_jual']) ?></td>
            <td><?= htmlspecialchars((string) $item['stok']) ?></td>

           <td>
    <a href="index.php?page=barang_edit&id=<?= (int) $item['id_barang'] ?>">
        Edit
    </a>

    <form action="index.php?page=barang_hapus" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus barang ini?');"
          style="display:inline;">

        <input type="hidden" name="id_barang"
               value="<?= (int) $item['id_barang'] ?>">

        <button type="submit">Hapus</button>
    </form>
</td>
        </tr>
    <?php endforeach; ?>
</table>
