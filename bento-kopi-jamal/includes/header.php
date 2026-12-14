<?php // Sebelum include file ini, isi variabel $judul ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - Bento Kopi Jamal</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
</head>
<body>
<div class="layout">
<?php require __DIR__ . '/sidebar.php'; ?>
<main class="isi">
    <h1><?= e($judul) ?></h1>
    <?php if (isset($_SESSION['pesan'])): ?>
        <p class="<?= e($_SESSION['pesan']['jenis']) ?>"><?= e($_SESSION['pesan']['teks']) ?></p>
        <?php unset($_SESSION['pesan']); ?>
    <?php endif; ?>
