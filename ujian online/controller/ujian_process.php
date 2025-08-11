<?php
include '../config/db.php';
include '../config/session.php';

cekLogin();

// Proses Tambah Pengaturan Ujian (oleh admin atau guru)
if (isset($_POST['atur_ujian'])) {
    $mapel      = mysqli_real_escape_string($conn, $_POST['mapel']);
    $waktu      = intval($_POST['waktu']); // menit
    $jumlah     = intval($_POST['jumlah_soal']);
    $tanggal    = $_POST['tanggal'];
    $jam_mulai  = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $query = "INSERT INTO pengaturan_ujian (mapel, waktu, jumlah_soal, tanggal, jam_mulai, jam_selesai)
              VALUES ('$mapel', '$waktu', '$jumlah', '$tanggal', '$jam_mulai', '$jam_selesai')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pengaturan ujian berhasil disimpan.'); window.location.href='../pages/pengaturan_ujian.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan pengaturan.'); window.location.href='../pages/pengaturan_ujian.php';</script>";
    }
}

// Proses Simpan Jawaban Siswa (setelah submit ujian)
if (isset($_POST['submit_ujian'])) {
    $user_id = $_SESSION['user_id'];
    $mapel   = mysqli_real_escape_string($conn, $_POST['mapel']);
    $benar   = 0;
    $salah   = 0;
    $kosong  = 0;

    foreach ($_POST['jawaban'] as $id_soal => $jawaban_siswa) {
        // Ambil jawaban benar dari DB
        $query = mysqli_query($conn, "SELECT jawaban_benar FROM soal WHERE id = '$id_soal'");
        $data  = mysqli_fetch_assoc($query);
        $jawaban_benar = $data['jawaban_benar'];

        if ($jawaban_siswa == "") {
            $kosong++;
        } elseif ($jawaban_siswa == $jawaban_benar) {
            $benar++;
        } else {
            $salah++;
        }

        // Simpan jawaban siswa
        mysqli_query($conn, "INSERT INTO hasil_ujian (user_id, soal_id, jawaban_siswa, jawaban_benar, mapel)
                             VALUES ('$user_id', '$id_soal', '$jawaban_siswa', '$jawaban_benar', '$mapel')");
    }

    $nilai = $benar * 10;

    // Simpan rekap hasil
    mysqli_query($conn, "INSERT INTO rekap_nilai (user_id, mapel, benar, salah, kosong, nilai)
                         VALUES ('$user_id', '$mapel', '$benar', '$salah', '$kosong', '$nilai')");

    echo "<script>alert('Ujian selesai. Nilai Anda: $nilai'); window.location.href='../pages/dashboard_siswa.php';</script>";
}

?>
