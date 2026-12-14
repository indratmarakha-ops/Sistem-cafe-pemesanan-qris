<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    pindah('/employee/products/index.php');
}
cek_csrf();

$id = (int) ($_POST['id'] ?? 0);
$produk = ambil_satu($conn, 'SELECT image FROM products WHERE id = ?', 'i', $id);

try {
    query($conn, 'DELETE FROM products WHERE id = ?', 'i', $id);
} catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() !== 1451) { // 1451 = sudah ada di pesanan
        throw $ex;
    }
    pindah('/employee/products/index.php', 'Produk sudah pernah dipesan, tidak bisa dihapus. Ubah statusnya jadi Habis.', 'error');
}

// Hapus juga file gambarnya
$path = __DIR__ . '/../../assets/images/products/' . ($produk['image'] ?? '');
if (!empty($produk['image']) && is_file($path)) {
    unlink($path);
}
pindah('/employee/products/index.php', 'Produk dihapus.');
