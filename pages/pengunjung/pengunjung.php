<?php
$pesan = "Silahkan isi data kunjungan <br> Untuk Mencari Buku";

if (isset($_GET['pesan'])) {
  if ($_GET['pesan'] == "berhasil") {
    $pesan = "Selamat datang";
  } elseif ($_GET['pesan'] == "tidakditemukan") {
    $pesan = "Anda Sudah Pernah Berkunjung, <br> Silahkan Klik Masuk";
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>SIMPERPUS | Data Kunjungan</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="../../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="../../bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../../plugins/iCheck/square/blue.css">
  <link rel="icon" href="../../dist/img/logokemhan2.jpg" type="image/ico">

  <style>
    /* Background */
    body {
        background: #d7dad9;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px; /* Agar tidak mepet di layar kecil */
    }

    /* Container Utama */
    .login-container {
        display: flex;
        flex-direction: row; /* Default: berdampingan */
        width: 100%;
        max-width: 900px;
        height: auto; /* Supaya responsif */
        background: #fff;
        border-radius: 10px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    /* Panel Kiri */
    .left-panel {
        background: linear-gradient(to bottom, #2F4F4F, #B8860B) !important;
        color: #fff;
        flex: 1;
        text-align: center;
        padding: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .left-panel img {
        width: 150px;
        margin-bottom: 15px;
    }

    .left-panel h2 {
        font-size: 22px;
        font-weight: bold;
        margin-top: 10px;
    }

    /* Panel Kanan */
    .right-panel {
        flex: 1;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* Tombol */
    .btn-primary {
        background-color: #B8860B;
        border-color: #B8860B;
    }

    .btn-primary:hover {
        background-color: #D4AF37;
        border-color: #D4AF37;
    }

    /* Link Lupa Password */
    .forgot-password {
        text-align: center;
        margin-top: 10px;
    }

    .forgot-password a {
        color: #d32f2f;
        font-size: 14px;
    }

    .forgot-password a:hover {
        text-decoration: underline;
    }

    /* Responsif untuk Layar Kecil (HP) */
    @media screen and (max-width: 768px) {
        .login-container {
            flex-direction: column; /* Panel jadi bertumpuk */
            height: auto; /* Supaya tidak terlalu panjang */
        }

        .left-panel {
            padding: 20px;
        }

        .right-panel {
            padding: 20px;
        }
    }
</style>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition login-page">
<div class="login-container">
    <div class="left-panel">
    <img src="../login/logokemhannn.png" alt="Logo Kemhan" class="logo">
    <div class="login-logo">
      <a href="../../index.php" style="color: white; text-decoration: none;"><b>SIM</b>PERPUS Kuathan</a>
      <h6 class="lead">Sistem Manajemen Perpustakaan Kemhan Kuathan | Repost by <a href='https://www.kemhan.go.id/kuathan/#' title='StokCoding.com' target='_blank' style="color: white; text-decoration: none;">Kemhan Kuathan</a></h6>
    </div>
    </div>
    <div class="right-panel">
    <!-- /.login-logo -->
    <div class="login-box-body">
    <p class="login-box-msg 
  <?php 
  if (isset($_GET['pesan'])) { // Pastikan pesan ada
    if ($_GET['pesan'] == "berhasil") {
      echo "text-green";
    } elseif ($_GET['pesan'] == "tidakditemukan") {
      echo "text-red";
    }
  } 
  ?>" style="font-size: 20px; font-weight: bold;">
  <?php echo $pesan; ?>
</p>


      <form action="pengunjung-proses.php" method="post">
        <div class="form-group has-feedback">
          <input type="text" class="form-control" name="nip" placeholder="NIP" required>
          <span class="glyphicon glyphicon-barcode form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input type="text" class="form-control" name="namapengunjung" placeholder="Nama" required>
          <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
        <select class="form-control" name="keperluanpengunjung" required>
          <option value="" disabled selected>Pilih Keperluan</option>
          <option value="Membaca Buku">Membaca Buku</option>
          <option value="Melihat Data Buku">Melihat Data Buku</option>
        </select>
      </div>
      
      <center>
        <p style="font-size: 17px;">Pernah Berkunjung? 
          <a href="masukpengunjung.php" style="color: #B8860B; text-decoration: none; font-size: 17px;" 
            onmouseover="this.style.textDecoration='underline'" 
            onmouseout="this.style.textDecoration='none'">
            Masuk
          </a>
        </p>
      </center>



        <div class="row">
          <div class="col-xs-12">
            <button type="submit" name="submitpengunjung" class="btn btn-primary btn-block btn-flat" style="padding: 9px; margin-bottom: 13px; font-size: 15px;" >Kirim</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

<!-- Tombol Kembali ke Halaman Login -->
<div class="row">
  <div class="col-xs-12">
    <a href="../login/logout-proses.php" class="btn btn-warning btn-block btn-flat" style="padding: 9px; margin-bottom: 20px;font-size: 15px;">Kembali ke Login</a>
  </div>
</div>
    </div>
    </div>
    <!-- /.login-box-body -->
  </div>
  <!-- /.login-box -->

  <!-- jQuery 3 -->
  <script src="../../bower_components/jquery/dist/jquery.min.js"></script>
  <!-- Bootstrap 3.3.7 -->
  <script src="../../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <!-- iCheck -->
  <script src="../../plugins/iCheck/icheck.min.js"></script>
  <script>
    $(function() {
      $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%' /* optional */
      });
    });
  </script>
</body>

</html>