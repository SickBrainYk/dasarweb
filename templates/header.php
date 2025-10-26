<?php
// Kita bisa panggil db.php di sini agar session selalu dicek
// Tapi untuk contoh ini, kita asumsikan file utama sudah memanggilnya.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Template</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION['user_id'])) : ?>
            <a href="crud_page.php">CRUD</a>
            <a href="logout.php" style="float:right;">Logout</a>
        <?php else : ?>
            <a href="login.php" style="float:right;">Login</a>
        <?php endif; ?>
    </nav>
    <div class="container"></div>