<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$produk = ambil_satu($conn, 'SELECT * FROM products WHERE id = ?', 'i', $id);
if (!$produk) {
    pindah('/employee/products/index.php', 'Produk tidak ditemukan.', 'error');
}

$judul = 'Edit Produk';
require __DIR__ . '/_form.php';
