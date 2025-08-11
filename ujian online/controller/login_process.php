<?php
session_start();
include '../config/db.php';

if (isset($_POST['login'])) {
    // Ambil input
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Cek user di database
    $query = "SELECT * FROM users WHERE username = '$username' AND status = 'aktif'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);

        // Cek password
        if (password_verify($password, $data['password'])) {
            // Set session
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];
            $_SESSION['nama'] = $data['nama_lengkap'];

            // Redirect berdasarkan role
            if ($data['role'] == 'admin') {
                header("Location: ../pages/dashboard_admin.php");
            } elseif ($data['role'] == 'guru') {
                header("Location: ../pages/dashboard_guru.php");
            } else {
                header("Location: ../pages/dashboard_siswa.php");
            }
            exit();
        } else {
            echo "<script>alert('Password salah!'); window.location.href='../pages/login.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan atau akun nonaktif!'); window.location.href='../pages/login.php';</script>";
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
