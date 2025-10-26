<?php
include 'config/db.php'; // Ini akan otomatis memanggil session_start()

// Hapus semua data session
session_unset();

// Hancurkan session
session_destroy();

// Arahkan kembali ke halaman login
header("Location: login.php");
exit();
?>