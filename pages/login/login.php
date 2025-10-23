<?php
// Pastikan tidak ada spasi atau baris kosong sebelum tag PHP ini.
$pesan = "Masukkan <br> Username dan Password";
if (isset($_GET['pesan'])) {
  if ($_GET['pesan'] == "gagallogin") {
    $pesan = "Kombinasi username dan password salah, silahkan coba kembali";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>SIMPERPUS | Log in</title>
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
    /* Background Gradient */
    body {
        background: linear-gradient(to right, #d32f2f, #7b1fa2);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px; /* Supaya tidak terlalu mepet di layar kecil */
    }

    /* Container Utama */
    .login-container {
        display: flex;
        flex-direction: row; /* Default: Berdampingan */
        width: 100%;
        max-width: 900px;
        height: auto;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    /* Panel Kiri */
    .left-panel {
        background: linear-gradient(to bottom, #2F4F4F, #B8860B);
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
            height: auto;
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

<body class="hold-transition login-page" style="
/* background: url('kantor.jpg') no-repeat center; */
/* background-size: 100%;  */
">
<div class="login-container">
    <div class="left-panel">
    <img src="logokemhannn.png" alt="Logo Kemhan" class="logo">
    <div class="login-logo">
        <a href="../../index.php" style="color: white; text-decoration: none;"><b>SIM</b>PERPUS<br>Ditjen Kuathan</a>
        <div class="lead" style="font-size: 20px;">
          Sistem Informasi Manajemen Perpustakaan
        </div>
        </div>
    <!-- <img src="logo.png" alt=""> -->
  </div>
  <div class="right-panel">
  <!-- /.login-logo -->
  <div class="login-box-body">
  <p class="login-box-msg <?php if (isset($_GET['pesan']) && $_GET['pesan'] == "gagallogin") { echo "text-red"; } ?>" style="font-size: 20px; font-weight: bold;">
    <?php echo $pesan; ?>
</p>


    <form action="login-proses.php" method="post">
      <div class="form-group has-feedback" style="margin-bottom: 20px;">
        <input type="text" class="form-control" name="username" placeholder="Username" required>
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback" style="margin-bottom: 20px;">
        <input type="password" class="form-control" name="password" placeholder="Password" required>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row" style="margin-bottom: 20px;">
        <!-- /.col -->
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary btn-block" style="padding: 9px; font-size: 18px;">Masuk</button>
          <br><center><p>Repost by <a href='https://www.kemhan.go.id/kuathan/' title='StokCoding.com' target='_blank'>Kemhan Kuathan</a></p></center>
          
        </div>
        <!-- /.col -->
      </div>
    </form>

    <div class="social-auth-links" >
      <a href="../pengunjung/pengunjung.php" class="btn btn-default btn-flat"><i class="fa fa-user-secret"></i> Data Kunjungan / Anggota</a>
    </div>
    <!-- /.social-auth-links -->

  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
</div>

<!-- jQuery 3 -->
<script src="../../bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="../../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="../../plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' /* optional */
    });
  });
</script>
</body>
</html>
