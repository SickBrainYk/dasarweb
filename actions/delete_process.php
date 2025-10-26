<?php
include '../config/db.php';

// Proteksi Admin
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
if ($_SESSION['role'] !== 'admin') { die("Akses ditolak."); }

// Ambil ID dari URL
$id = $_GET['id'];

// Query
$stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: ../crud_page.php"); // Kembali ke halaman daftar
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>