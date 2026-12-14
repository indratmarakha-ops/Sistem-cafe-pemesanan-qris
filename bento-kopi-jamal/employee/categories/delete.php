<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

// Hapus hanya boleh lewat form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    pindah('/employee/categories/index.php');
}
cek_csrf();

try {
    query($conn, 'DELETE FROM categories WHERE id = ?', 'i', (int) ($_POST['id'] ?? 0));
    pindah('/employee/categories/index.php', 'Kategori dihapus.');
} catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() !== 1451) { // 1451 = masih dipakai tabel lain
        throw $ex;
    }
    pindah('/employee/categories/index.php', 'Kategori masih dipakai produk, tidak bisa dihapus.', 'error');
}
