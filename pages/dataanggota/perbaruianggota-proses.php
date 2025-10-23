<?php
  session_start();
  if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
  }

  include '../../koneksi.php';

  // Ambil data yang dikirimkan melalui form
  $id = $_POST['NIP']; // NIP yang diubah
  $namaanggota = $_POST['namaanggota'];
  $jeniskelamin = $_POST['jeniskelamin'];
  $telepon = $_POST['telepon'];
  $alamat = $_POST['alamat'];
  $satker = $_POST['satker']; // Satuan Kerja
  $subsatker = $_POST['subsatker']; // Sub Satuan Kerja

  // Menampilkan ID untuk debugging (opsional)
  echo $id;

  // Query untuk memperbarui data anggota
  // Perhatikan bagian WHERE yang menggunakan NIP untuk identifikasi anggota yang akan diubah
  $query = "UPDATE t_dataanggota SET 
            nama_anggota = '$namaanggota', 
            jns_klmn = '$jeniskelamin', 
            telp = '$telepon', 
            alamat = '$alamat', 
            satker = '$satker', 
            subsatker = '$subsatker' 
            WHERE NIP = '$id'";  // Menggunakan NIP sebagai identifier anggota

  // Eksekusi query
  if (mysqli_query($koneksi, $query)) {
    // Jika berhasil, alihkan ke halaman data anggota
    header("location:dataanggota.php");
  } else {
    // Jika gagal, tampilkan error
    echo "Error: " . mysqli_error($koneksi);
  }
?>
