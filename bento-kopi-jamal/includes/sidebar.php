<?php // Menu samping. Tambah link baru di sini kalau halamannya sudah jadi ?>
<nav class="sidebar">
    <strong>Bento Kopi Jamal</strong>
    <a href="<?= BASE_URL ?>/employee/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/employee/categories/index.php">Kategori</a>
    <a href="<?= BASE_URL ?>/employee/products/index.php">Produk</a>
    <a href="<?= BASE_URL ?>/employee/tables/index.php">Meja</a>
    <form method="post" action="<?= BASE_URL ?>/auth/logout.php">
        <button type="submit">Logout</button>
    </form>
</nav>
