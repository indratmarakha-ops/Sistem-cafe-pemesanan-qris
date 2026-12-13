<?php
// Mulai session (dipanggil di semua halaman yang butuh login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Alamat dasar project, dihitung otomatis.
// Jalan di http://localhost/bento-kopi-jamal maupun http://bento-kopi-jamal.test
$folderProject = str_replace('\\', '/', dirname(__DIR__));
$folderServer  = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
define('BASE_URL', substr($folderProject, strlen($folderServer)));
