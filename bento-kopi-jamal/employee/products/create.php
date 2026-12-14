<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

$id     = 0;
$produk = ['name' => '', 'category_id' => 0, 'price' => '', 'image' => null, 'is_available' => 1];
$judul  = 'Tambah Produk';
require __DIR__ . '/_form.php';
