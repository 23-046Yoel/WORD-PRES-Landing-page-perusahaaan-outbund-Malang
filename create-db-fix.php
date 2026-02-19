<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'wordpress_magangg';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "BERHASIL: Database '$dbname' siap digunakan.\n";
} else {
    echo "ERROR saat membuat database: " . $conn->error . "\n";
}

$conn->close();
?>
