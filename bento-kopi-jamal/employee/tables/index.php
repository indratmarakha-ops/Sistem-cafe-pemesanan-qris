<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../includes/functions.php';

$halaman = '/employee/tables/index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int) ($_POST['id'] ?? 0);

    try {
        if ($aksi === 'tambah') {
            $nomor = trim($_POST['table_number'] ?? '');
            if (!ctype_digit($nomor) || $nomor < 1 || $nomor > 999) {
                pindah($halaman, 'Nomor meja harus angka 1 sampai 999.', 'error');
            }
            // Token acak supaya link meja tidak bisa ditebak
            query($conn, 'INSERT INTO `tables` (table_number, qr_token) VALUES (?, ?)',
                'is', (int) $nomor, bin2hex(random_bytes(16)));
            pindah($halaman, 'Meja ditambahkan.');
        } elseif ($aksi === 'status') {
            query($conn, 'UPDATE `tables` SET is_active = 1 - is_active WHERE id = ?', 'i', $id);
            pindah($halaman, 'Status meja diubah.');
        } elseif ($aksi === 'hapus') {
            query($conn, 'DELETE FROM `tables` WHERE id = ?', 'i', $id);
            pindah($halaman, 'Meja dihapus.');
        }
    } catch (mysqli_sql_exception $ex) {
        if ($ex->getCode() === 1062) { // nomor sudah ada
            pindah($halaman, 'Nomor meja sudah ada.', 'error');
        }
        if ($ex->getCode() === 1451) { // sudah punya pesanan
            pindah($halaman, 'Meja sudah punya riwayat pesanan. Nonaktifkan saja.', 'error');
        }
        throw $ex;
    }
}

$meja = ambil_semua($conn, 'SELECT * FROM `tables` ORDER BY table_number');

$judul = 'Meja';
require __DIR__ . '/../../includes/header.php';
?>
<div class="alat">
    <form method="post">
        <?= csrf_input() ?>
        <input type="hidden" name="aksi" value="tambah">
        <input type="number" name="table_number" min="1" max="999" placeholder="Nomor meja" required>
        <button type="submit">+ Tambah Meja</button>
    </form>
    <a class="tombol" href="qr.php">Cetak semua QR</a>
</div>
<div class="tabel">
<table>
    <tr><th>Meja</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($meja as $m): ?>
        <tr>
            <td><?= $m['table_number'] ?></td>
            <td><?= $m['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
            <td class="aksi">
                <a href="qr.php?id=<?= $m['id'] ?>">Lihat QR</a>
                <form method="post">
                    <?= csrf_input() ?>
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <button type="submit" name="aksi" value="status"><?= $m['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                    <button type="submit" name="aksi" value="hapus" class="hapus" onclick="return confirm('Hapus meja ini?')">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$meja): ?>
        <tr><td colspan="3">Belum ada meja.</td></tr>
    <?php endif; ?>
</table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
