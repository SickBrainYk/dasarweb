<?php
include 'config/db.php';

// Proteksi Admin
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
if ($_SESSION['role'] !== 'admin') { die("Akses ditolak."); }

include 'templates/header.php';
?>

<h2>Tambah Item Baru</h2>
<form action="actions/create_process.php" method="POST">
    <label>Nama Item:</label>
    <input type="text" name="item_name" required>
    <br>
    <label>Deskripsi:</label>
    <textarea name="description"></textarea>
    <br>
    <button type="submit">Simpan</button>
</form>

<?php include 'templates/footer.php'; ?>