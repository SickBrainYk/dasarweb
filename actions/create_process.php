<?php
include '../config/db.php';

// Proteksi Admin
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
if ($_SESSION['role'] !== 'admin') { die("Akses ditolak."); }

// Ambil data
$item_name = $_POST['item_name'];
$description = $_POST['description'];
$user_id = $_SESSION['user_id']; // Catat siapa yang membuat

// Query
$stmt = $conn->prepare("INSERT INTO items (item_name, description, created_by_user_id) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $item_name, $description, $user_id);

if ($stmt->execute()) {
    header("Location: ../crud_page.php"); // Kembali ke halaman daftar
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>