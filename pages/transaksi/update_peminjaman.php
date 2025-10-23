<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
}

include '../../koneksi.php';

// Ambil data dari form
$id_pmnjmn = $_POST['id_pmnjmn'];
$iddp = $_POST['id_dp'];
$idanggota = $_POST['id_anggota'];
$tglpjm = date('Y-m-d', strtotime($_POST['tgl_pjm']));
$tglkmbl = date('Y-m-d', strtotime($_POST['tgl_kmbl']));

// Debug data untuk memastikan data diterima dengan benar
echo "ID Peminjaman: $id_pmnjmn<br>";
echo "ID Pustaka: $iddp<br>";
echo "ID Anggota: $idanggota<br>";
echo "Tanggal Pinjam: $tglpjm<br>";
echo "Tanggal Kembali: $tglkmbl<br>";
// exit; // Hapus ini jika tidak ingin menghentikan eksekusi

// Query update
$query = "UPDATE t_peminjaman SET 
          tgl_pjm = '$tglpjm', 
          tgl_kmbl = '$tglkmbl' 
          WHERE id_pmnjmn = '$id_pmnjmn'";

if (mysqli_query($koneksi, $query)) {
    echo "Data berhasil diperbarui!";
    header("location:transaksi.php");
} else {
    echo "Query gagal: " . $query . "<br>";
    echo "Error: " . mysqli_error($koneksi);
}
?>
