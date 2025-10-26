<?php
// Mulai session di file koneksi agar semua file memilikinya
session_start();

$host = 'localhost';
$db_user = 'root';
$db_pass = ''; // Sesuaikan jika Anda menggunakan password
$db_name = 'db_template_website';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}
?>