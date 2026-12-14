<?php
// Halaman yang dibuka setelah pelanggan scan QR. Tidak perlu login.
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';

$token = (string) ($_GET['token'] ?? '');
$meja = ambil_satu($conn, 'SELECT id, table_number FROM `tables` WHERE qr_token = ? AND is_active = 1', 's', $token);

if ($meja) {
    // Disimpan untuk dipakai halaman menu, keranjang, dan checkout
    $_SESSION['meja_id']    = $meja['id'];
    $_SESSION['meja_nomor'] = $meja['table_number'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bento Kopi Jamal</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
</head>
<body class="halaman-login">
    <main class="kartu">
        <h1>Bento Kopi Jamal</h1>
        <?php if ($meja): ?>
            <p>Selamat datang di <strong>Meja <?= $meja['table_number'] ?></strong>.</p>
            <p class="keterangan">Menu sedang disiapkan.</p>
        <?php else: ?>
            <p class="error">QR tidak valid atau meja tidak aktif. Silakan panggil pegawai.</p>
        <?php endif; ?>
    </main>
</body>
</html>
