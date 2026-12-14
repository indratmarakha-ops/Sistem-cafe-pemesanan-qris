<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

// Pencarian
$cari = trim($_GET['cari'] ?? '');
$kategori = ambil_semua($conn,
    'SELECT c.id, c.name, COUNT(p.id) AS jumlah_produk
     FROM categories c LEFT JOIN products p ON p.category_id = c.id
     WHERE c.name LIKE ?
     GROUP BY c.id, c.name
     ORDER BY c.name',
    's', "%$cari%");

$judul = 'Kategori';
require __DIR__ . '/../../includes/header.php';
?>
<div class="alat">
    <a class="tombol" href="create.php">+ Tambah Kategori</a>
    <form method="get">
        <input type="search" name="cari" placeholder="Cari kategori" value="<?= e($cari) ?>">
        <button type="submit">Cari</button>
    </form>
</div>
<div class="tabel">
<table>
    <tr><th>No</th><th>Nama</th><th>Jumlah Produk</th><th>Aksi</th></tr>
    <?php foreach ($kategori as $no => $k): ?>
        <tr>
            <td><?= $no + 1 ?></td>
            <td><?= e($k['name']) ?></td>
            <td><?= $k['jumlah_produk'] ?></td>
            <td class="aksi">
                <a href="edit.php?id=<?= $k['id'] ?>">Edit</a>
                <form method="post" action="delete.php" onsubmit="return confirm('Hapus kategori ini?')">
                    <?= csrf_input() ?>
                    <input type="hidden" name="id" value="<?= $k['id'] ?>">
                    <button type="submit" class="hapus">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$kategori): ?>
        <tr><td colspan="4">Tidak ada data.</td></tr>
    <?php endif; ?>
</table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
