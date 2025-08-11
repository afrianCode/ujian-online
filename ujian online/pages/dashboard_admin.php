<?php
session_start();
include '../config/session.php';

// Cek apakah user login dan merupakan admin
if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses ditolak! Halaman ini hanya untuk Admin.'); window.location='../index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Ujian Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #0ea5e9;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
        }
        .nav-links {
            margin-top: 30px;
        }
        .nav-links a {
            display: block;
            margin-bottom: 12px;
            padding: 12px;
            background-color: #10b981;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
        }
        .nav-links a:hover {
            background-color: #059669;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Selamat Datang, Admin</h1>
    <p>Halo <?php echo $_SESSION['nama']; ?>! Anda login sebagai <strong>Administrator</strong></p>
</div>

<div class="container">
    <h2>Menu Admin</h2>
    <div class="nav-links">
        <a href="kelola_soal.php">Kelola Soal</a>
        <a href="pengaturan_ujian.php">Pengaturan Tes Ujian</a>
        <a href="daftar_user.php">Kelola Pengguna</a>
        <a href="hasil_ujian.php">Lihat Hasil Ujian</a>
        <a href="profil_sekolah.php">Profil Sekolah</a>
        <a href="panduan.php">Panduan Ujian</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

</body>
</html>
