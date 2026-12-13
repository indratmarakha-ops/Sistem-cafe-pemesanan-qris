<?php
require_once __DIR__ . '/../config/app.php';

// Logout hanya lewat tombol (POST), bukan cuma buka link
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];                      // kosongkan data session
    setcookie(session_name(), '', time() - 3600, '/'); // hapus cookie session
    session_destroy();                   // hapus session di server
}

header('Location: ' . BASE_URL . '/auth/login.php');
exit;
