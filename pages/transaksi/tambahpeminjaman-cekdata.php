<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
    exit;
}
include '../../koneksi.php';

// Ambil data dari form
$nomoranggota = $_POST['nomoranggota'];
$nomorpustaka = $_POST['nomorpustaka'];
$tanggalpinjam = $_POST['tanggalpinjam'];
$tanggalkembali = $_POST['tanggalkembali'];

// Validasi anggota dan pustaka
$anggota = mysqli_query($koneksi, "SELECT * FROM t_dataanggota WHERE NIP = '$nomoranggota'");
$cekanggota = mysqli_num_rows($anggota);

$pustaka = mysqli_query($koneksi, "SELECT * FROM t_datapustaka WHERE id_dp = '$nomorpustaka'");
$cekpustaka = mysqli_num_rows($pustaka);

// Cek validasi
if ($cekanggota == 0 && $cekpustaka == 0) {
    header("location:tambahpeminjaman.php?pesan=tidakditemukan");
    exit;
} elseif ($cekanggota == 0) {
    header("location:tambahpeminjaman.php?pesan=anggotatidakditemukan");
    exit;
} elseif ($cekpustaka == 0) {
    header("location:tambahpeminjaman.php?pesan=pustakatidakditemukan");
    exit;
} else {
    // Simpan data dalam sesi untuk diteruskan ke langkah berikutnya
    $_SESSION['nomoranggota'] = $nomoranggota;
    $_SESSION['nomorpustaka'] = $nomorpustaka;
    $_SESSION['tanggalpinjam'] = $tanggalpinjam;
    $_SESSION['tanggalkembali'] = $tanggalkembali;

    // Arahkan ke halaman verifikasi
    header("location:tambahpeminjaman-verifikasi.php");
    exit;
}
?>
