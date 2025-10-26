<?php
include '../config/db.php';

// Proteksi Admin
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
if ($_SESSION['role'] !== 'admin') { die("Akses ditolak."); }

// Ambil data
$id = $_POST['id'];
$item_name = $_POST['item_name'];
$description = $_POST['description'];

// Query
$stmt = $conn->prepare("UPDATE items SET item_name = ?, description = ? WHERE id = ?");
$stmt->bind_param("ssi", $item_name, $description, $id);

if ($stmt->execute()) {
    header("Location: ../crud_page.php"); // Kembali ke halaman daftar
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>