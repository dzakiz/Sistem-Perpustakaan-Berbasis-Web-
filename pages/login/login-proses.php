<?php
  // mengaktifkan session php
  session_start();

  // menghubungkan dengan koneksi
  include '../../koneksi.php';

  // menangkap data yang dikirim dari form
  $username = $_POST['username'];
  $password = $_POST['password'];

  // menyeleksi data admin dengan username dan password yang sesuai
  $data = mysqli_query($koneksi, "SELECT * FROM t_datapengguna WHERE BINARY username='$username' AND BINARY password='$password'");
  $dpengguna = mysqli_fetch_assoc($data);
  $idpengguna = $dpengguna['id_pengguna'];

  // menghitung jumlah data yang ditemukan
  $cek = mysqli_num_rows($data);

  // Jika login berhasil
  if($cek > 0){
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    $_SESSION['idpengguna'] = $idpengguna;
    header("location:../../index.php");
  } else {
    // Jika login gagal
    header("location:login.php?pesan=gagallogin");
  }
?>
