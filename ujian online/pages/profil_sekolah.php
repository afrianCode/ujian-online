<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Sekolah - Ujian Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9fafb;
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
            color: #111827;
        }
        p {
            color: #374151;
            line-height: 1.8;
            font-size: 16px;
        }
        .logo-sekolah {
            width: 100px;
            margin-bottom: 20px;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            background-color: #3b82f6;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
        .back-btn:hover {
            background-color: #2563eb;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Profil Sekolah</h1>
</div>

<div class="container">
    <center>
        <img src="../assets/img/logo-sekolah.png" alt="Logo Sekolah" class="logo-sekolah">
    </center>
    
    <h2>Nama Sekolah: SMK Negeri Contoh</h2>
    <p><strong>Alamat:</strong> Jl. Pendidikan No.123, Kota Edukasi, Indonesia</p>
    <p><strong>Akreditasi:</strong> A</p>

    <h3>Visi:</h3>
    <p>
        Menjadi sekolah kejuruan unggulan yang menghasilkan lulusan berkompeten, berkarakter, dan siap bersaing di dunia industri dan global.
    </p>

    <h3>Misi:</h3>
    <ul>
        <li>Menyelenggarakan pendidikan berbasis teknologi dan kejuruan sesuai dengan kebutuhan industri.</li>
        <li>Mengembangkan karakter siswa yang disiplin, bertanggung jawab, dan kreatif.</li>
        <li>Meningkatkan kualitas tenaga pendidik dan sarana pendidikan.</li>
        <li>Menjalin kerja sama dengan dunia usaha dan dunia industri.</li>
    </ul>

    <h3>Program Keahlian:</h3>
    <ul>
        <li>Pengembangan Perangkat Lunak dan Gim (PPLG)</li>
        <li>Teknik Komputer dan Jaringan (TKJ)</li>
        <li>Multimedia</li>
        <li>Rekayasa Perangkat Keras</li>
    </ul>

    <a href="javascript:history.back()" class="back-btn">Kembali</a>
</div>

</body>
</html>
