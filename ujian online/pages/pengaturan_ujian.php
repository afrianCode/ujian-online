<?php
session_start();
include '../config/db.php';

// Cek role
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'guru')) {
    echo "<script>alert('Akses ditolak!'); window.location.href='dashboard_siswa.php';</script>";
    exit();
}

// Proses simpan pengaturan
if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $durasi = $_POST['durasi'];
    $status = $_POST['status'];

    $cek = mysqli_query($conn, "SELECT * FROM pengaturan_ujian");
    if (mysqli_num_rows($cek) > 0) {
        // update
        mysqli_query($conn, "UPDATE pengaturan_ujian SET tanggal='$tanggal', waktu='$waktu', durasi='$durasi', status='$status'");
    } else {
        // insert
        mysqli_query($conn, "INSERT INTO pengaturan_ujian (tanggal, waktu, durasi, status) VALUES ('$tanggal', '$waktu', '$durasi', '$status')");
    }
    header("Location: pengaturan_ujian.php?success=1");
    exit();
}

// Ambil data pengaturan
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan_ujian LIMIT 1"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Ujian</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            font-family: sans-serif;
        }
        label {
            display: block;
            margin: 12px 0 5px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #94a3b8;
            border-radius: 4px;
        }
        .btn {
            background: #0ea5e9;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .success {
            background: #d1fae5;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #34d399;
            color: #065f46;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Pengaturan Tes Ujian</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="success">Pengaturan berhasil disimpan!</div>
    <?php endif; ?>

    <form method="post">
        <label>Tanggal Ujian</label>
        <input type="date" name="tanggal" value="<?= $data['tanggal'] ?? '' ?>" required>

        <label>Waktu Mulai</label>
        <input type="time" name="waktu" value="<?= $data['waktu'] ?? '' ?>" required>

        <label>Durasi (menit)</label>
        <input type="number" name="durasi" value="<?= $data['durasi'] ?? '' ?>" required>

        <label>Status Ujian</label>
        <select name="status" required>
            <option value="aktif" <?= (isset($data['status']) && $data['status'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
            <option value="nonaktif" <?= (isset($data['status']) && $data['status'] == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
        </select>

        <button type="submit" name="simpan" class="btn">Simpan Pengaturan</button>
    </form>
</div>

</body>
</html>
        