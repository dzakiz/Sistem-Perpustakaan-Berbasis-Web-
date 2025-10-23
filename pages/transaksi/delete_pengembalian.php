<?php
session_start();
if ($_SESSION['status'] != "login") {
  header("location:../login/login.php");
}
$username = $_SESSION['username'];
include '../../koneksi.php';

if (isset($_GET['id'])) {
    $id_pgmbln = $_GET['id'];

    $query = "DELETE FROM t_pengembalian WHERE id_pgmbln = $id_pgmbln";
    if (mysqli_query($koneksi, $query)) {
        echo "Data berhasil dihapus.";
        header("Location: transaksi.php"); // Redirect ke halaman utama
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    echo "ID tidak valid.";
}
?>
