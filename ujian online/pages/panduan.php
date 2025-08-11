<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panduan Ujian - Ujian Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #0f172a;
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
            color: #1e293b;
            margin-bottom: 20px;
        }
        ol, ul {
            color: #334155;
            font-size: 16px;
            line-height: 1.8;
        }
        .back-btn {
            display: inline-block;
            margin-top: 30px;
            background-color: #0ea5e9;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
        .back-btn:hover {
            background-color: #0284c7;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Panduan Ujian Online</h1>
</div>

<div class="container">
    <h2>Petunjuk Umum</h2>
    <ol>
        <li>Pastikan Anda sudah <strong>login</strong> menggunakan akun yang valid.</li>
        <li>Baca informasi ujian dengan teliti sebelum memulai.</li>
        <li>Pastikan koneksi internet stabil dan perangkat Anda dalam kondisi baik.</li>
        <li>Waktu ujian akan otomatis berjalan sejak Anda menekan tombol "Mulai Ujian".</li>
        <li>Setiap soal memiliki bobot nilai yang sama, kerjakan secara berurutan.</li>
        <li>Gunakan waktu sebaik mungkin dan pastikan semua soal terjawab sebelum waktu habis.</li>
        <li>Jika sudah selesai, klik tombol <strong>"Selesai Ujian"</strong> untuk mengirim jawaban.</li>
        <li>Setelah mengirim, Anda tidak bisa mengubah jawaban lagi.</li>
    </ol>

    <h2>Larangan Selama Ujian</h2>
    <ul>
        <li>Dilarang membuka tab lain selama ujian berlangsung.</li>
        <li>Dilarang menggunakan alat bantu seperti Google, ChatGPT, atau teman.</li>
        <li>Dilarang refresh atau menutup halaman ujian tanpa menyelesaikannya.</li>
        <li>Jika sistem mendeteksi kecurangan, hasil ujian akan dibatalkan.</li>
    </ul>

    <h2>Catatan</h2>
    <ul>
        <li>Jika mengalami kendala teknis, segera hubungi pengawas atau admin.</li>
        <li>Gunakan waktu dengan bijak dan fokus pada soal yang diberikan.</li>
    </ul>

    <a href="javascript:history.back()" class="back-btn">Kembali</a>
</div>

</body>
</html>
