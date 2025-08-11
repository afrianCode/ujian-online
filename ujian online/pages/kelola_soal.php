<?php
session_start();
include '../config/db.php';

// Cek jika bukan admin/guru
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'guru')) {
    echo "<script>alert('Akses ditolak!'); window.location.href='dashboard_siswa.php';</script>";
    exit();
}

// Proses hapus soal
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM soal WHERE id='$id'");
    header("Location: kelola_soal.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Soal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: sans-serif;
            background: #f0f4f8;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        th {
            background-color: #0f172a;
            color: white;
        }
        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
        }
        .btn-add {
            background-color: #10b981;
            color: white;
        }
        .btn-edit {
            background-color: #3b82f6;
            color: white;
        }
        .btn-delete {
            background-color: #ef4444;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Kelola Soal Ujian</h2>

    <a href="tambah_soal.php" class="btn btn-add">+ Tambah Soal</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Soal</th>
                <th>Pilihan A</th>
                <th>Pilihan B</th>
                <th>Pilihan C</th>
                <th>Pilihan D</th>
                <th>Kunci Jawaban</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $soal = mysqli_query($conn, "SELECT * FROM soal ORDER BY id ASC");
            while ($row = mysqli_fetch_assoc($soal)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['soal']}</td>
                        <td>{$row['a']}</td>
                        <td>{$row['b']}</td>
                        <td>{$row['c']}</td>
                        <td>{$row['d']}</td>
                        <td>{$row['kunci']}</td>
                        <td>
                            <a href='edit_soal.php?id={$row['id']}' class='btn btn-edit'>Edit</a>
                            <a href='kelola_soal.php?hapus={$row['id']}' class='btn btn-delete' onclick=\"return confirm('Yakin ingin hapus soal ini?')\">Hapus</a>
                        </td>
                    </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
            