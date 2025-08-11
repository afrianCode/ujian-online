<?php
include '../config/db.php';
include '../config/session.php';

cekLogin();

if ($_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak! Hanya admin yang bisa mengelola user.'); window.location='../pages/dashboard_admin.php';</script>";
    exit();
}

// Tambah user
if (isset($_POST['tambah_user'])) {
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);
    $status     = 'aktif';

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location='../pages/daftar_user.php';</script>";
    } else {
        $sql = "INSERT INTO users (nama_lengkap, username, password, role, status)
                VALUES ('$nama', '$username', '$password', '$role', '$status')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('User berhasil ditambahkan.'); window.location='../pages/daftar_user.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan user.'); window.location='../pages/daftar_user.php';</script>";
        }
    }
}

// Edit user
if (isset($_POST['edit_user'])) {
    $id         = $_POST['id_user'];
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);
    $status     = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE users SET 
            nama_lengkap = '$nama',
            username = '$username',
            role = '$role',
            status = '$status'
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('User berhasil diperbarui.'); window.location='../pages/daftar_user.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui user.'); window.location='../pages/daftar_user.php';</script>";
    }
}

// Hapus user
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM users WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('User berhasil dihapus.'); window.location='../pages/daftar_user.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus user.'); window.location='../pages/daftar_user.php';</script>";
    }
}
?>
