<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Siswa - Ujian Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', sans-serif;
        }
        .register-container {
            width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }
        form input {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #10b981;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #059669;
        }
        .footer-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Registrasi Siswa</h2>
    <form action="../controller/register_process.php" method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required placeholder="Masukkan nama lengkap">

        <label>Username</label>
        <input type="text" name="username" required placeholder="Username untuk login">

        <label>Email</label>
        <input type="email" name="email" required placeholder="contoh@email.com">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Password login">

        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" required placeholder="Ulangi password">

        <label>NISN</label>
        <input type="text" name="nisn" required placeholder="Nomor Induk Siswa Nasional">

        <label>Kelas</label>
        <input type="text" name="kelas" required placeholder="Contoh: XII PPLG 2">

        <label>Jurusan</label>
        <input type="text" name="jurusan" required placeholder="Contoh: PPLG">

        <button type="submit" name="register">Daftar</button>
    </form>
    <div class="footer-link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
</div>

</body>
</html>
