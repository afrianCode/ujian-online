<?php
session_start();
include '../config/session.php';

// Cek apakah user login dan merupakan siswa
if ($_SESSION['role'] != 'siswa') {
    echo "<script>alert('Akses ditolak! Halaman ini hanya untuk Siswa.'); window.location='../index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa - Ujian Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #6366f1;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 800px;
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
            background-color: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
        }
        .nav-links a:hover {
            background-color: #2563eb;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Selamat Datang, Siswa</h1>
    <p>Halo <?php echo $_SESSION['nama']; ?>! Anda login sebagai <strong>Siswa</strong></p>
</div>

<div class="container">
    <h2>Menu Siswa</h2>
    <div class="nav-links">
        <a href="mulai_ujian.php">Mulai Ujian</a>
        <a href="hasil_saya.php">Lihat Hasil Ujian</a>
        <a href="panduan.php">Panduan Ujian</a>
        <a href="profil_saya.php">Profil Saya</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

</body>
</html>
