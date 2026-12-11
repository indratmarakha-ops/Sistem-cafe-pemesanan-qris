<?php
// Pengaturan database (default XAMPP: user root, password kosong)
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'midnight_cafe';

date_default_timezone_set('Asia/Jakarta');

// Kalau ada query gagal, PHP melempar exception
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Detail error dicatat di log, tidak ditampilkan ke pengunjung
    error_log($e->getMessage());
    die('Koneksi database gagal. Pastikan MySQL aktif dan database sudah di-import.');
}
