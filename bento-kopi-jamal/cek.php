<?php
// Halaman tes sementara. Hapus kalau sudah berhasil.
require __DIR__ . '/config/koneksi.php';

echo '<h2>Koneksi database berhasil</h2>';
foreach (['users', 'tables', 'categories', 'products', 'orders', 'order_details', 'payments'] as $tabel) {
    $hasil = mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM `$tabel`");
    $baris = mysqli_fetch_assoc($hasil);
    echo "$tabel: {$baris['jumlah']} data<br>";
}
