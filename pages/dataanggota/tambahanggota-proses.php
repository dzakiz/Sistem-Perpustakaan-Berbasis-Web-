<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
}
include '../../koneksi.php';

$nip = $_POST['NIP']; // NIP diinputkan secara manual melalui form
$namaanggota = $_POST['namaanggota'];
$jeniskelamin = $_POST['jeniskelamin'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];
$satker = $_POST['satker'];
$subsatker = $_POST['subsatker'];

// Denda default ke 0
$denda = 0;

// Insert data ke tabel t_dataanggota
mysqli_query($koneksi, "
    INSERT INTO t_dataanggota (
        NIP, nama_anggota, jns_klmn, alamat, telp, satker, subsatker, denda
    ) VALUES (
        '$nip', '$namaanggota', '$jeniskelamin', '$alamat', '$telepon', '$satker', '$subsatker', '$denda'
    )
");

// Arahkan kembali ke halaman data anggota
header("location:dataanggota.php");
?>