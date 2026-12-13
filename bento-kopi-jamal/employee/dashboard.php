<?php
require_once __DIR__ . '/../includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Bento Kopi Jamal</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
</head>
<body>
    <main class="kartu">
        <h1>Dashboard</h1>
        <p>Halo, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong></p>
        <p class="keterangan">Role: <?= htmlspecialchars($_SESSION['role']) ?></p>

        <form method="post" action="<?= BASE_URL ?>/auth/logout.php">
            <button type="submit">Logout</button>
        </form>
    </main>
</body>
</html>
