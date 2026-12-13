<?php
// Taruh di baris paling atas setiap halaman employee/
require_once __DIR__ . '/../config/app.php';

// Belum login? lempar ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

// Supaya tombol Back tidak menampilkan halaman lama setelah logout
header('Cache-Control: no-store');
