<?php
include 'config/db.php';

// Proteksi Admin
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
if ($_SESSION['role'] !== 'admin') { die("Akses ditolak."); }

include 'templates/header.php';
?>

<h2>Manajemen Item (CRUD)</h2>
<a href="crud_create_form.php">Tambah Item Baru</a>
<br><br>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Item</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM items";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                echo "<td>
                        <a href='crud_update_form.php?id=" . $row['id'] . "'>Edit</a>
                        <a href='actions/delete_process.php?id=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus item ini?\");'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
$conn->close();
include 'templates/footer.php';
?>