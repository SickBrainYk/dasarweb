<?php
include 'config/db.php';

// Proteksi Halaman: Cek apakah user sudah login
// Kita tidak perlu cek 'role' karena user biasa BOLEH melihat ini.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'templates/header.php';
?>

<h2>Daftar Item Tersedia</h2>
<p>Ini adalah daftar item yang ada di database. Anda hanya dapat melihatnya.</p>
<br>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Item</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Query untuk mengambil semua item
        $sql = "SELECT id, item_name, description FROM items ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Loop data dan tampilkan
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                echo "</tr>";
            }
        } else {
            // Tampilkan jika tidak ada data
            echo "<tr><td colspan='3'>Belum ada item yang ditambahkan.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
// Tutup koneksi dan panggil footer
$conn->close();
include 'templates/footer.php';
?>