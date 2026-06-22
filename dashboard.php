<?php
session_start();
require 'config.php';

// Jika belum login, tendang kembali ke halaman login
if (!isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

// Ambil data anggota dari database
$result = $conn->query("SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kelompok</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        table { margin: 0 auto; border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #007BFF; color: white; }
        tr:nth-child(even){ background-color: #f2f2f2; }
        .logout-btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1 style="color: #dc3545;">Melayani dari INSTANCE: 1</h1>

    <h2>Selamat datang, <?php echo $_SESSION["username"]; ?>!</h2>
    <hr style="width: 60%;">
    
    <h3>Daftar Anggota Kelompok</h3>
    
    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
        </tr>
        <?php $i = 1; ?>
        <?php while($row = $result->fetch_assoc()) : ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $row["nim"]; ?></td>
            <td><?php echo $row["nama"]; ?></td>
        </tr>
        <?php $i++; ?>
        <?php endwhile; ?>
    </table>

    <a href="logout.php" class="logout-btn">Logout</a>

</body>
</html>