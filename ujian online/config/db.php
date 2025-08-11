<?php
// Konfigurasi database
$host     = "localhost";
$username = "root";
$password = ""; // Default XAMPP tidak pakai password
$database = "db_ujian_online";

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Koneksi berhasil
// echo "Koneksi database berhasil!";
?>
