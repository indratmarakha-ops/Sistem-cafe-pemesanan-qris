<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/koneksi.php';

// Sudah login? langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/employee/dashboard.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validasi input kosong
    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // Prepared statement: input user tidak digabung ke query (anti SQL injection)
        $stmt = mysqli_prepare($conn, 'SELECT id, name, password, role FROM users WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        // Cocokkan password dengan hash di database
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // ganti ID session setelah login

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            header('Location: ' . BASE_URL . '/employee/dashboard.php');
            exit;
        }

        // Pesan sengaja dibuat umum, tidak memberi tahu mana yang salah
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pegawai - Bento Kopi Jamal</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
</head>
<body class="halaman-login">
    <main class="kartu">
        <h1>Bento Kopi Jamal</h1>
        <p class="keterangan">Login pegawai</p>

        <?php if ($error !== ''): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
