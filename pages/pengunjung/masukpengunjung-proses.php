<?php
// Mengaktifkan session
session_start();

// Menghubungkan dengan database
include '../../koneksi.php';

// Tangkap data dari form
$nip = mysqli_real_escape_string($koneksi, $_POST['nip']);
$namapengunjung = mysqli_real_escape_string($koneksi, $_POST['namapengunjung']);
$keperluanpengunjung = mysqli_real_escape_string($koneksi, $_POST['keperluanpengunjung']);

// Cek apakah NIP dan Nama Pengunjung ada di database
$data = mysqli_query($koneksi, "SELECT * FROM t_datapengunjung WHERE BINARY nip='$nip' AND BINARY nama_pgnjng='$namapengunjung'");
$dpngjng = mysqli_fetch_assoc($data);
$cek = mysqli_num_rows($data);

if ($cek > 0) {
    $_SESSION['nip'] = $nip;
    $_SESSION['namapengunjung'] = $namapengunjung;
    $_SESSION['keperluanpengunjung'] = $keperluanpengunjung;
    $_SESSION['id_pgnjng'] = $dpngjng['id_pgnjng'];
    $_SESSION['status'] = "login";

    // Redirect ke caripustaka.php dengan NIP dan keperluan pengunjung
    header("location:/simtaka1/pages/caripustaka/caripustaka.php");
} else {
    // Jika login gagal
    header("location:masukpengunjung.php?pesan=tidakditemukan");
}
?>
