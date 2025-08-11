<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>e-Exam SMK - Ujian Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .hero {
            background: #2c3e50;
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        .hero h1 {
            margin: 0;
            font-size: 36px;
        }
        .hero p {
            font-size: 18px;
            margin-top: 10px;
        }
        .container {
            padding: 30px;
            text-align: center;
        }
        .btn {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            margin: 10px;
            border-radius: 5px;
        }
        .btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<div class="hero">
    <h1>Selamat Datang di e-Exam SMK</h1>
    <p>Sistem Ujian Online untuk Siswa SMK</p>
</div>

<div class="container">
    <h2>Portal Ujian Online Kelas XII PPLG 2</h2>
    <p>Silakan login atau daftar terlebih dahulu untuk mengikuti ujian.</p>
    <a href="pages/login.php" class="btn">Login</a>
    <a href="pages/register.php" class="btn">Registrasi</a>
</div>

</body>
</html>
