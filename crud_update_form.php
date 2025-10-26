<?php
include 'config/db.php';

// Proteksi Admin
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
if ($_SESSION['role'] !== 'admin') { die("Akses ditolak."); }

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data lama untuk ditampilkan di form
$stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    die("Item tidak ditemukan.");
}

include 'templates/header.php';
?>

<h2>Edit Item: <?php echo htmlspecialchars($item['item_name']); ?></h2>
<form action="actions/update_process.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
    
    <label>Nama Item:</label>
    <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>
    <br>
    <label>Deskripsi:</label>
    <textarea name="description"><?php echo htmlspecialchars($item['description']); ?></textarea>
    <br>
    <button type="submit">Update</button>
</form>

<?php 
$stmt->close();
$conn->close();
include 'templates/footer.php'; 
?>