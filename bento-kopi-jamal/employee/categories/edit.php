<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$data = ambil_satu($conn, 'SELECT name FROM categories WHERE id = ?', 'i', $id);
if (!$data) {
    pindah('/employee/categories/index.php', 'Kategori tidak ditemukan.', 'error');
}

$nama  = $data['name'];
$judul = 'Edit Kategori';
require __DIR__ . '/_form.php';
