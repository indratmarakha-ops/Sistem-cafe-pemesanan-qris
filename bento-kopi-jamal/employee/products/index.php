<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

// Pencarian nama + filter kategori (0 = semua)
$cari   = trim($_GET['cari'] ?? '');
$filter = (int) ($_GET['kategori'] ?? 0);

$produk = ambil_semua($conn,
    'SELECT p.*, c.name AS kategori
     FROM products p JOIN categories c ON c.id = p.category_id
     WHERE p.name LIKE ? AND (? = 0 OR p.category_id = ?)
     ORDER BY c.name, p.name',
    'sii', "%$cari%", $filter, $filter);
$kategori = ambil_semua($conn, 'SELECT id, name FROM categories ORDER BY name');

$judul = 'Produk';
require __DIR__ . '/../../includes/header.php';
?>
<div class="alat">
    <a class="tombol" href="create.php">+ Tambah Produk</a>
    <form method="get">
        <input type="search" name="cari" placeholder="Cari produk" value="<?= e($cari) ?>">
        <select name="kategori">
            <option value="0">Semua kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $filter === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Cari</button>
    </form>
</div>
<div class="tabel">
<table>
    <tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($produk as $p): ?>
        <tr>
            <td>
                <?php if ($p['image']): ?>
                    <img src="<?= BASE_URL ?>/assets/images/products/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
                <?php else: ?>-<?php endif; ?>
            </td>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['kategori']) ?></td>
            <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
            <td><?= $p['is_available'] ? 'Tersedia' : 'Habis' ?></td>
            <td class="aksi">
                <a href="edit.php?id=<?= $p['id'] ?>">Edit</a>
                <form method="post" action="delete.php" onsubmit="return confirm('Hapus produk ini?')">
                    <?= csrf_input() ?>
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button type="submit" class="hapus">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$produk): ?>
        <tr><td colspan="6">Tidak ada data.</td></tr>
    <?php endif; ?>
</table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
