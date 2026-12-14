<?php
// Dipakai bersama oleh create.php dan edit.php ($id = 0 berarti tambah baru)
$folderGambar = __DIR__ . '/../../assets/images/products/';
$kategori = ambil_semua($conn, 'SELECT id, name FROM categories ORDER BY name');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $produk['name']         = trim($_POST['name'] ?? '');
    $produk['category_id']  = (int) ($_POST['category_id'] ?? 0);
    $produk['price']        = trim($_POST['price'] ?? '');
    $produk['is_available'] = isset($_POST['is_available']) ? 1 : 0;

    // ---------- Validasi ----------
    if ($produk['name'] === '' || mb_strlen($produk['name']) > 100) {
        $error = 'Nama wajib diisi, maksimal 100 karakter.';
    } elseif (!in_array($produk['category_id'], array_map('intval', array_column($kategori, 'id')), true)) {
        $error = 'Pilih kategori.';
    } elseif (!ctype_digit($produk['price']) || $produk['price'] < 1 || $produk['price'] > 10000000) {
        $error = 'Harga harus angka bulat antara 1 dan 10.000.000.';
    }

    // ---------- Upload gambar (boleh dikosongkan) ----------
    $gambarLama = $produk['image'];
    $file = $_FILES['image'] ?? null;

    if ($error === '' && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $jenis = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        $info = $file['error'] === UPLOAD_ERR_OK ? getimagesize($file['tmp_name']) : false;

        if (!$info || !isset($jenis[$info[2]]) || $file['size'] > 2 * 1024 * 1024) {
            $error = 'Gambar harus JPG, PNG, atau WEBP, maksimal 2 MB.';
        } else {
            $namaFile = bin2hex(random_bytes(8)) . '.' . $jenis[$info[2]]; // nama acak
            if (move_uploaded_file($file['tmp_name'], $folderGambar . $namaFile)) {
                $produk['image'] = $namaFile;
            } else {
                $error = 'Gambar gagal disimpan.';
            }
        }
    }

    // ---------- Simpan ----------
    if ($error === '') {
        if ($id === 0) {
            query($conn, 'INSERT INTO products (category_id, name, price, image, is_available) VALUES (?, ?, ?, ?, ?)',
                'isisi', $produk['category_id'], $produk['name'], $produk['price'], $produk['image'], $produk['is_available']);
        } else {
            query($conn, 'UPDATE products SET category_id = ?, name = ?, price = ?, image = ?, is_available = ? WHERE id = ?',
                'isisii', $produk['category_id'], $produk['name'], $produk['price'], $produk['image'], $produk['is_available'], $id);
        }
        // Gambar diganti: hapus file lama
        if ($gambarLama && $gambarLama !== $produk['image'] && is_file($folderGambar . $gambarLama)) {
            unlink($folderGambar . $gambarLama);
        }
        pindah('/employee/products/index.php', 'Produk berhasil disimpan.');
    }
}

require __DIR__ . '/../../includes/header.php';
?>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="panel form">
    <?= csrf_input() ?>
    <label for="name">Nama produk</label>
    <input type="text" id="name" name="name" maxlength="100" value="<?= e($produk['name']) ?>" required>

    <label for="category_id">Kategori</label>
    <select id="category_id" name="category_id" required>
        <option value="">-- pilih --</option>
        <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id'] ?>" <?= (int) $produk['category_id'] === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="price">Harga (Rp)</label>
    <input type="number" id="price" name="price" min="1" max="10000000" value="<?= e($produk['price']) ?>" required>

    <label for="image">Gambar (opsional, maks. 2 MB)</label>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">

    <label class="cek"><input type="checkbox" name="is_available" <?= $produk['is_available'] ? 'checked' : '' ?>> Tersedia</label>

    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
</form>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
