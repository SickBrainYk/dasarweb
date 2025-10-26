<?php
include '../config/db.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Cari user berdasarkan username
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verifikasi password yang di-hash
    if (password_verify($password, $user['password'])) {
        // Password benar! Simpan data user ke session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Arahkan ke halaman utama
        header("Location: ../index.php");
        exit();
    } else {
        echo "Password salah.";
    }
} else {
    echo "Username tidak ditemukan.";
}

$stmt->close();
$conn->close();
?>