<?php
session_start();
include '../config/db.php';

// Cek jika belum login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu'); window.location.href='../login.php';</script>";
    exit();
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Ambil hasil ujian
if ($role == 'siswa') {
    // Siswa hanya lihat hasilnya sendiri
    $query = "SELECT * FROM hasil_ujian WHERE user_id = '$user_id'";
} else {
    // Admin dan guru bisa lihat semua siswa
    $query = "SELECT hu.*, u.nama, u.username FROM hasil_ujian hu JOIN users u ON hu.user_id = u.id";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Ujian</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        th {
            background-color: #0ea5e9;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f1f5f9;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Hasil Ujian <?= ($role == 'siswa') ? $_SESSION['nama'] : 'Seluruh Siswa' ?></h2>
    <table>
        <thead>
            <tr>
                <?php if ($role != 'siswa'): ?>
                <th>Nama</th>
                <th>Username</th>
                <?php endif; ?>
                <th>Mata Ujian</th>
                <th>Nilai</th>
                <th>Tanggal Ujian</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($data = mysqli_fetch_assoc($result)): ?>
            <tr>
                <?php if ($role != 'siswa'): ?>
                <td><?= htmlspecialchars($data['nama']) ?></td>
                <td><?= htmlspecialchars($data['username']) ?></td>
                <?php endif; ?>
                <td><?= htmlspecialchars($data['ujian']) ?></td>
                <td><?= htmlspecialchars($data['nilai']) ?></td>
                <td><?= htmlspecialchars($data['tanggal']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
