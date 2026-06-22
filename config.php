<?php
$host = "MASUKKAN_PRIVATE_IP_DATABASE_DISINI"; 
$user = "admin";
$pass = "password123";
$db   = "db_tugas";

$conn = new mysqli($host, $user, $pass, $db);

// Variabel untuk menampung pesan status
$status_koneksi = "";

if ($conn->connect_error) {
    die("Koneksi ke Database GAGAL: " . $conn->connect_error);
} else {
    $status_koneksi = "Koneksi ke Database Berhasil (Connected)";
}
?>