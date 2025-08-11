<?php
include '../config/db.php';

if (isset($_POST['register'])) {
    // Ambil input dari form
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $konfirmasi = mysqli_real_escape_string($conn, $_POST['konfirmasi']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

    // Validasi password
    if ($password != $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak sesuai!'); window.location.href='../pages/register.php';</script>";
        exit();
    }

    // Cek apakah username sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location.href='../pages/register.php';</script>";
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Simpan ke tabel users
    $query_user = "INSERT INTO users (username, password, nama_lengkap, email, role, status) 
                   VALUES ('$username', '$hashed_password', '$nama', '$email', 'siswa', 'aktif')";
    $result_user = mysqli_query($conn, $query_user);

    if ($result_user) {
        $user_id = mysqli_insert_id($conn); // ID terakhir dari user

        // Simpan ke tabel siswa
        $query_siswa = "INSERT INTO siswa (user_id, nisn, kelas, jurusan) 
                        VALUES ('$user_id', '$nisn', '$kelas', '$jurusan')";
        $result_siswa = mysqli_query($conn, $query_siswa);

        if ($result_siswa) {
            echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='../pages/login.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data siswa!'); window.location.href='../pages/register.php';</script>";
        }
    } else {
        echo "<script>alert('Registrasi gagal!'); window.location.href='../pages/register.php';</script>";
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
