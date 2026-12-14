<?php
// Fungsi bantu yang dipakai halaman CRUD

// Amankan teks sebelum ditampilkan (anti XSS)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Jalankan prepared statement. $tipe: s = string, i = integer
function query($conn, $sql, $tipe = '', ...$data)
{
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$data);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// Ambil banyak baris / satu baris
function ambil_semua($conn, $sql, $tipe = '', ...$data)
{
    return mysqli_fetch_all(mysqli_stmt_get_result(query($conn, $sql, $tipe, ...$data)), MYSQLI_ASSOC);
}

function ambil_satu($conn, $sql, $tipe = '', ...$data)
{
    return mysqli_fetch_assoc(mysqli_stmt_get_result(query($conn, $sql, $tipe, ...$data)));
}

// Token CSRF: memastikan form dikirim dari website kita sendiri
function csrf_input()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function cek_csrf()
{
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        die('Form sudah kedaluwarsa. Kembali, muat ulang halaman, lalu coba lagi.');
    }
}

// Simpan pesan, pindah halaman, pesannya tampil sekali
function pindah($alamat, $pesan = '', $jenis = 'sukses')
{
    if ($pesan !== '') {
        $_SESSION['pesan'] = ['teks' => $pesan, 'jenis' => $jenis];
    }
    header('Location: ' . BASE_URL . $alamat);
    exit;
}
