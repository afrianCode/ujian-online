<?php
session_start();

// Fungsi untuk cek apakah user sudah login
function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../pages/login.php");
        exit();
    }
}

// Fungsi untuk cek role tertentu
function cekRole($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != $role) {
        echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location.href = '../pages/login.php';</script>";
        exit();
    }
}

// Fungsi logout
function logout() {
    session_destroy();
    header("Location: ../index.php");
    exit();
}
?>
