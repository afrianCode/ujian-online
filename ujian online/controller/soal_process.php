<?php
include '../config/db.php';
include '../config/session.php';

cekLogin();
cekRole('admin'); // Atau 'guru' jika fitur digunakan oleh guru

// Proses Tambah Soal
if (isset($_POST['tambah_soal'])) {
    $mapel      = mysqli_real_escape_string($conn, $_POST['mapel']);
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $a          = mysqli_real_escape_string($conn, $_POST['a']);
    $b          = mysqli_real_escape_string($conn, $_POST['b']);
    $c          = mysqli_real_escape_string($conn, $_POST['c']);
    $d          = mysqli_real_escape_string($conn, $_POST['d']);
    $jawaban    = mysqli_real_escape_string($conn, $_POST['jawaban']);

    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO soal (mapel, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar, dibuat_oleh)
              VALUES ('$mapel', '$pertanyaan', '$a', '$b', '$c', '$d', '$jawaban', '$user_id')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Soal berhasil ditambahkan.'); window.location.href='../pages/kelola_soal.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan soal.'); window.location.href='../pages/kelola_soal.php';</script>";
    }
}

// Proses Edit Soal
if (isset($_POST['edit_soal'])) {
    $id         = $_POST['id'];
    $mapel      = mysqli_real_escape_string($conn, $_POST['mapel']);
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $a          = mysqli_real_escape_string($conn, $_POST['a']);
    $b          = mysqli_real_escape_string($conn, $_POST['b']);
    $c          = mysqli_real_escape_string($conn, $_POST['c']);
    $d          = mysqli_real_escape_string($conn, $_POST['d']);
    $jawaban    = mysqli_real_escape_string($conn, $_POST['jawaban']);

    $query = "UPDATE soal SET 
                mapel = '$mapel',
                pertanyaan = '$pertanyaan',
                pilihan_a = '$a',
                pilihan_b = '$b',
                pilihan_c = '$c',
                pilihan_d = '$d',
                jawaban_benar = '$jawaban'
              WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Soal berhasil diperbarui.'); window.location.href='../pages/kelola_soal.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui soal.'); window.location.href='../pages/kelola_soal.php';</script>";
    }
}

// Proses Hapus Soal
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $query = "DELETE FROM soal WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Soal berhasil dihapus.'); window.location.href='../pages/kelola_soal.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus soal.'); window.location.href='../pages/kelola_soal.php';</script>";
    }
}
?>
