<?php
include 'config/db.php'; // Memulai session

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum, tendang ke halaman login
    header("Location: login.php");
    exit();
}

// Ambil data user dari session
$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>

<?php include 'templates/header.php'; ?>

<h1>Selamat Datang, <?php echo htmlspecialchars($username); ?>!</h1>
<p>Peran Anda adalah: <strong><?php echo $role; ?></strong></p>

<?php if ($role === 'admin') : ?>
    <h2>Menu Admin</h2>
    <p>Hanya admin yang bisa melihat ini.</p>
    <ul>
        <li><a href="crud_page.php">Kelola Data (CRUD)</a></li>
        <li><a href="manage_users.php">Kelola User</a> (Fitur tambahan)</li>
    </ul>

<?php else : ?>
    <h2>Menu User</h2>
    <p>Ini adalah tampilan untuk user biasa.</p>
    <ul>
        <li><a href="view_items.php">Lihat Item</a></li>
    </ul>
<?php endif; ?>


<?php include 'templates/footer.php'; ?>