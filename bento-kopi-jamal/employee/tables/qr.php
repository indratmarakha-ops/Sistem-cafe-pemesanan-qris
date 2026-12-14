<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

// Ada ?id= berarti satu meja, tanpa id berarti semua meja aktif
$id = (int) ($_GET['id'] ?? 0);
$meja = ambil_semua($conn,
    'SELECT * FROM `tables` WHERE (? = 0 AND is_active = 1) OR id = ? ORDER BY table_number',
    'ii', $id, $id);

// Alamat yang dimasukkan ke QR mengikuti alamat yang sedang dibuka di browser
$host = $_SERVER['HTTP_HOST'];
$dasar = 'http://' . $host . BASE_URL . '/customer/index.php?token=';
$lokal = preg_match('/^(localhost|127\.0\.0\.1)(:|$)|\.test(:|$)/', $host);

$judul = 'QR Meja';
require __DIR__ . '/../../includes/header.php';
?>
<style>
    .daftar-qr { display: flex; flex-wrap: wrap; gap: 16px; }
    .kartu-qr { background: #fff; border: 1px solid #cbbcb0; border-radius: 10px; padding: 16px; text-align: center; width: 240px; break-inside: avoid; }
    .kartu-qr svg { width: 100%; height: auto; }
    .kartu-qr small { word-break: break-all; }
    @media print { .sidebar, .alat, .peringatan, h1 { display: none; } }
</style>

<?php if ($lokal): ?>
    <p class="error peringatan">QR ini belum bisa di-scan dari HP, karena alamatnya cuma dikenal laptop ini.
    Buka dashboard lewat alamat IP laptop (contoh: http://192.168.1.5<?= e(BASE_URL) ?>), lalu buka halaman ini lagi.</p>
<?php endif; ?>

<div class="alat">
    <a href="index.php">&larr; Kembali</a>
    <button type="button" onclick="window.print()">Cetak</button>
</div>

<div class="daftar-qr">
    <?php foreach ($meja as $m): ?>
        <div class="kartu-qr">
            <strong>Meja <?= $m['table_number'] ?></strong>
            <div class="qr" data-link="<?= e($dasar . $m['qr_token']) ?>"></div>
            <p>Scan untuk pesan</p>
            <small><a href="<?= e($dasar . $m['qr_token']) ?>"><?= e($dasar . $m['qr_token']) ?></a></small>
        </div>
    <?php endforeach; ?>
</div>

<script src="<?= BASE_URL ?>/assets/js/qrcode.js"></script>
<script>
    // Gambar QR untuk tiap meja
    document.querySelectorAll('.qr').forEach(function (kotak) {
        var qr = qrcode(0, 'M');
        qr.addData(kotak.dataset.link);
        qr.make();
        kotak.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 16, scalable: true });
    });
</script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
