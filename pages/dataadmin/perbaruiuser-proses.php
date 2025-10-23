<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
}
include '../../koneksi.php';

// Ambil data dari form
$id = $_POST['id'];
$namaadmin = $_POST['namauser'];
$nip = $_POST['nip'];
$username = $_POST['username'];

// Query Update dengan validasi error
$query = "UPDATE t_datapengunjung SET 
          nama_pgnjng = '$namaadmin', 
          nip = '$nip', 
          nama_pgnjng = '$username' 
          WHERE id_pgnjng = '$id'";

if (mysqli_query($koneksi, $query)) {
    header("location:dataadmin.php");
} else {
    die("Update Gagal: " . mysqli_error($koneksi));
}
?>
