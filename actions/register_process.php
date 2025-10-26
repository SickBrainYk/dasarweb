<?php
include '../config/db.php';

// Ambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Validasi sederhana (bisa ditambahkan validasi lain)
if (empty($username) || empty($password)) {
    die("Username dan password tidak boleh kosong.");
}

// HASH password! Ini wajib untuk keamanan.
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Siapkan query (gunakan prepared statements untuk mencegah SQL Injection)
$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    echo "Registrasi berhasil! Silakan <a href='../login.php'>login</a>.";
} else {
    // Cek jika username sudah ada
    if ($conn->errno == 1062) { // Error code for duplicate entry
        echo "Username sudah digunakan. Coba username lain.";
    } else {
        echo "Error: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();
?>