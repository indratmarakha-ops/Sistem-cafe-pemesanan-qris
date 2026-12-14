<?php
// Dipakai bersama oleh create.php dan edit.php ($id = 0 berarti tambah baru)
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama = trim($_POST['name'] ?? '');

    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($nama) > 50) {
        $error = 'Nama kategori maksimal 50 karakter.';
    } else {
        try {
            if ($id === 0) {
                query($conn, 'INSERT INTO categories (name) VALUES (?)', 's', $nama);
            } else {
                query($conn, 'UPDATE categories SET name = ? WHERE id = ?', 'si', $nama, $id);
            }
            pindah('/employee/categories/index.php', 'Kategori berhasil disimpan.');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) { // 1062 = nama sudah dipakai
                throw $ex;
            }
            $error = 'Nama kategori sudah ada.';
        }
    }
}

require __DIR__ . '/../../includes/header.php';
?>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="panel form">
    <?= csrf_input() ?>
    <label for="name">Nama kategori</label>
    <input type="text" id="name" name="name" maxlength="50" value="<?= e($nama) ?>" required autofocus>
    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
</form>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
