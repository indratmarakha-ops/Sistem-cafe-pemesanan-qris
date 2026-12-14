<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$kategori = ambil_satu($conn, 'SELECT COUNT(*) AS jumlah FROM categories');
$produk   = ambil_satu($conn, 'SELECT COUNT(*) AS jumlah FROM products');

$judul = 'Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<p>Halo, <strong><?= e($_SESSION['name']) ?></strong> (<?= e($_SESSION['role']) ?>)</p>
<div class="ringkasan">
    <div class="panel">Kategori<b><?= $kategori['jumlah'] ?></b></div>
    <div class="panel">Produk<b><?= $produk['jumlah'] ?></b></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
