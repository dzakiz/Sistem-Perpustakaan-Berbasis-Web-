<!DOCTYPE html>
<?php
session_start();
if ($_SESSION['status'] != "login") {
  header("location:../login/login.php");
}
$username = $_SESSION['username'];
include '../../koneksi.php';
$data = mysqli_query($koneksi, "select * from t_datapengguna where username = '$username'");
while ($d = mysqli_fetch_array($data)) {

  if (isset($_GET['pesan'])) {
    echo "<div class='alert alert-info'>" . htmlspecialchars($_GET['pesan']) . "</div>";
  }
  

?>


  <html>

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>SIMPERPUS | Transaksi</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="../../bower_components/bootstrap/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="../../bower_components/Ionicons/css/ionicons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="../../bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="../../dist/css/skins/_all-skins.min.css">
    <link rel="icon" href="../../dist/img/logokemhan2.jpg" type="image/ico">

    <link rel="stylesheet" href="../../custom.css">

    <style>
      /* Style dasar tombol */
.row .col-xs-12 a {
    display: inline-block;
    padding: 10px 20px;
    text-decoration: none;
    color: black;
    border: 1px solid #ccc;
    background: #f9f9f9;
    border-radius: 5px 5px 0 0;
    margin-right: 5px;
    transition: all 0.3s ease-in-out;
}

/* Style saat tombol aktif */
.row .col-xs-12 a.active {
    background: #EDF1F5;
    border-bottom: 0px solid white;
    font-weight: bold;
}

/* Hover efek */
.row .col-xs-12 a:hover {
    background: #e0e0e0;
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
    <style>
  .status-transaksi {
    color: white;
    font-weight: bold;
    text-align: center;
  }

  .status-transaksi.sudah {
    color: #4f86f7; /* Ganti dengan warna yang Anda inginkan */
  }

  .status-transaksi.belum {
    color: #8cbed6; /* Ganti dengan warna yang Anda inginkan */
  }
  

</style>

  </head>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    // Tangkap klik tombol bayar atau batal bayar
    document.querySelectorAll('.bayar-denda, .batal-bayar').forEach(function (button) {
      button.addEventListener('click', function () {
        const id = this.getAttribute('data-id'); // Ambil ID pengembalian
        const action = this.getAttribute('data-action'); // Tindakan (bayar atau batal)
        
        // Konfirmasi aksi
        const confirmationMessage = 
          action === 'bayar' 
            ? 'Apakah Anda yakin ingin membayar denda?' 
            : 'Apakah Anda yakin ingin membatalkan pembayaran denda?';
        if (!confirm(confirmationMessage)) {
          return;
        }

        // Kirim permintaan AJAX
        fetch('bayar_denda.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `id=${id}&action=${action}`
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert(data.message); // Tampilkan pesan berhasil
            location.reload(); // Reload halaman
          } else {
            alert(data.message); // Tampilkan pesan error
          }
        })
        .catch(error => console.error('Error:', error));
      });
    });
  });
</script>

  <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        <a href="../../index.php" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"><b>SIM</b>P</span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b>SIM</b>PERPUS Kuathan</span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <!-- Navbar Right Menu -->
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="../../dist/img/logokemhan2.jpg" class="user-image" alt="User Image">
                  <span class="hidden-xs"><?php echo $d['nama_pengguna']; ?></span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="../../dist/img/logokemhan2.jpg" class="img-circle" alt="User Image">

                    <p>
                      <?php echo $d['nama_pengguna']; ?>
                      <small><?php
                              if ($d['level'] == 1) {
                                echo "Kepala Perpustakaan";
                              } else {
                                echo "Admin Perpustakaan";
                              }
                              ?></small>
                    </p>
                  </li>
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left">
                      <a href="../pengaturanakun/pengaturanakun.php" class="btn btn-default btn-flat">Profil</a>
                    </div>
                    <div class="pull-right">
                      <a href="../login/logout-proses.php" class="btn btn-default btn-flat">Keluar</a>
                    </div>
                  </li>
                </ul>
              </li>
            </ul>
          </div>

        </nav>
      </header>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
              <img src="../../dist/img/logokemhan2.jpg" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
              <p><?php echo $d['nama_pengguna']; ?></p>
              <a href="#"><i class="fa fa-user text-success"></i> <?php
                                                                  if ($d['level'] == 1) {
                                                                    echo "Kepala Perpustakaan";
                                                                  } else {
                                                                    echo "Admin Perpustakaan";
                                                                  }
                                                                  ?></a>
            </div>
          </div>
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MENU</li>
            <li>
              <a href="../../index.php">
                <i class="fa fa-home"></i> <span>Beranda</span>
              </a>
            </li>
            <li class="active" style="<?php if ($d['level'] == 1) {
                                        echo $displaynone;
                                      } ?>">
              <a href="transaksi.php">
                <i class="fa fa-exchange"></i> <span>Transaksi</span>
              </a>
            </li>
            <li>
              <a href="../datapustaka/datapustaka.php">
                <i class="fa fa-book"></i> <span>Data Pustaka</span>
              </a>
            </li>
            <li style="<?php if ($d['level'] == 1) {
                          echo $displaynone;
                        } ?>">
              <a href="../dataanggota/dataanggota.php">
                <i class="fa fa-users"></i> <span>Data Anggota</span>
              </a>
            </li>
            <li style="<?php if ($d['level'] == 2) {
                          echo $displaynone;
                        } ?>">
              <a href="../dataadmin/dataadmin.php">
                <i class="fa fa-user"></i> <span>Data User</span>
              </a>
            </li>
            <li style="<?php if ($d['level'] == 2) {
                                        echo $displaynone;
                                      } ?>">
              <a href="../transaksi/laporandenda.php">
                <i class="fa fa-money"></i> <span>Data Denda</span>
              </a>
            </li>
            <li style="<?php if ($d['level'] == 2) {
                                        echo $displaynone;
                                      } ?>">
              <a href="../transaksi/laporantransaksi.php">
                <i class="fa fa-exchange"></i> <span>Data Transaksi</span>
              </a>
            </li>
            <li style="<?php if ($d['level'] == 2) {
                                        echo $displaynone;
                                      } ?>">
              <a href="../datapengunjung/laporanpengunjung.php">
                <i class="fa fa-user-secret"></i> <span>Data Pengunjung</span>
              </a>
            </li>
            <li style="<?php if ($d['level'] == 1) {
                          echo $displaynone;
                        } ?>">
              <a href="../datapengunjung/datapengunjung.php">
                <i class="fa fa-user-secret"></i> <span>Data Pengunjung</span>
              </a>
            </li>
            <li>
              <a href="../pengaturanakun/pengaturanakun.php">
                <i class="fa fa-gear"></i> <span>Pengaturan Akun</span>
              </a>
            </li>
            <li class="header" style="<?php if ($d['level'] == 2) {
                                        echo $displaynone;
                                      } ?>">LAPORAN</li>
            <li style="<?php if ($d['level'] == 2) {
                          echo $displaynone;
                        } ?>"><a target="_blank" href="../dataadmin/reportdataadmin.php"><i class="fa fa-circle-o"></i> <span>Data Admin</span></a></li>
            <li style="<?php if ($d['level'] == 2) {
                          echo $displaynone;
                        } ?>"><a target="_blank" href="../transaksi/reportdatatransaksi.php"><i class="fa fa-circle-o"></i> <span>Data Transaksi</span></a></li>
            <li style="<?php if ($d['level'] == 2) {
                          echo $displaynone;
                        } ?>"><a target="_blank" href="../datapustaka/reportdatapustaka.php"><i class="fa fa-circle-o"></i> <span>Data Pustaka</span></a></li>
             <li style="<?php if ($d['level'] == 2) {
                          echo $displaynone;
                        } ?>"><a target="_blank" href="../datapustaka/reportrusak_minat.php"><i class="glyphicon glyphicon-print"></i> <span>Pustaka Rusak & Diminati</span></a></li>
            <li style="<?php if ($d['level'] == 2) {
                          echo $displaynone;
                        } ?>"><a target="_blank" href="../dataanggota/reportdataanggota.php"><i class="fa fa-circle-o"></i> <span>Data Anggota</span></a></li>
            <li style="<?php if ($d['level'] == 2) {
                          echo $displaynone;
                        } ?>"><a target="_blank" href="../datapengunjung/reportdatapengunjung.php"><i class="fa fa-circle-o"></i> <span>Data Pengunjung</span></a></li>
           <li style="<?php if ($d['level'] == 2) {
                          echo $displaynone;
                        } ?>"><a target="_blank" href="../transaksi/reportdenda.php"><i class="glyphicon glyphicon-print"></i> <span>Data Denda</span></a></li>
        </ul>
        </section>
        <!-- /.sidebar -->
      </aside>

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            Transaksi
          </h1>
          <br>

          <div class="row">
          <div class="col-xs-12">
              <a href="#peminjaman" class="active">Lihat Peminjaman</a>
              <a href="#pengembalian">Lihat Pengembalian</a>
          </div>
      </div>

          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i> Beranda</a></li>
            <li class="active">Transaksi</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
        <div class="row">
            <div class="col-xs-12">
              <a href="tambahpeminjaman.php" class="btn btn-default margin-bottom" style="margin-right: 20px;"><i class="fa fa-upload"></i> Tambah Peminjaman</a>

              <form method="GET" action="reportdatatransaksi.php" class="form-inline pull-right" style="margin-bottom: 10px;" id="dateFilterForm">
                <div class="form-group">
                  Mulai Dari
                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                </div>
                <div class="form-group" style="margin-left: 10px;">
                Hingga
                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-default margin-bottom pull-right" style="margin-left: 10px;">
                    <i class="glyphicon glyphicon-print"></i> Laporan Transaksi
                </button>
            </form>


            </div>
           
            <!-- /.col -->
            <div class="row" id="peminjaman">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Transaksi Peminjaman</h3>
                </div>
                <!-- /.box-header -->

                <div class="box-body">
              
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th width="10px">No</th>
                        <th width="10px">Tgl</th>
                        <th width="10px">ID</th>
                        <th>Nama Anggota</th>
                        <th>Judul Pustaka</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Pengembalian</th>
                        <th>Status Peminjaman</th>                        
                        <!-- <th style="text-align: center">Batas Pengembalian</th> -->
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                                          // Ambil tanggal mulai dan tanggal akhir dari parameter GET
                    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
                    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

                    // Mulai query untuk mengambil data peminjaman
                    $query = "SELECT * FROM t_peminjaman";

                    // Jika tanggal mulai dan tanggal akhir ada, tambahkan kondisi WHERE untuk rentang tanggal
                    if ($start_date && $end_date) {
                         // Menggunakan format tanggal yang sesuai dengan database (yyyy-mm-dd)
                      $query .= " WHERE tgl_pjm BETWEEN '$start_date' AND '$end_date' ORDER BY tgl_pjm DESC";
                    } else {
                        // Jika tidak ada filter tanggal, ambil data dengan urutan terbaru
                        $query .= " ORDER BY id_pmnjmn DESC";
                    }

                    $peminjaman = mysqli_query($koneksi, $query);

                      $nomor = 1;
                      $peminjaman = mysqli_query($koneksi, "SELECT * FROM t_peminjaman ORDER BY id_pmnjmn DESC;");
                      while ($p = mysqli_fetch_array($peminjaman)) {
                        $id_anggota = $p['id_anggota'];
                        $anggota = mysqli_query($koneksi, "SELECT nama_anggota FROM t_dataanggota WHERE NIP = $id_anggota");
                        $a = mysqli_fetch_assoc($anggota);
                        $id_pustaka = $p['id_dp'];
                        $pustaka = mysqli_query($koneksi, "SELECT judul_dp FROM t_datapustaka WHERE id_dp = $id_pustaka");
                        $pu = mysqli_fetch_assoc($pustaka);
                        $id_pengguna = $p['id_pengguna'];
                        $pengguna = mysqli_query($koneksi, "SELECT nama_pengguna FROM t_datapengguna WHERE id_pengguna = $id_pengguna");
                        $peng = mysqli_fetch_assoc($pengguna);
                      ?>
                        <tr>
                          <td align="center"><?php echo $nomor; ?>.</td>
                          <td><?php
                              $newDate = date("d/m/y", strtotime($p['tgl_pjm']));
                              echo $newDate;
                              ?></td>
                          <td><?php echo $p['nomor_pmnjmn']; ?></td>
                          <td><?php echo $a['nama_anggota']; ?></td>
                          <td><?php echo $pu['judul_dp']; ?></td>
                           <!-- Menambahkan Tanggal pinjam -->
                        <td><?php
                            if ($p['tgl_pjm'] != null) {
                              $newDatepinjam = date("d/m/y", strtotime($p['tgl_pjm']));
                              echo $newDatepinjam;
                            } else {
                              echo '-'; // Menampilkan tanda '-' jika tanggal pinjam belum ada
                            }
                            ?></td>
                         <!-- Menambahkan Tanggal Kembali -->
                        <td><?php
                            if ($p['tgl_kmbl'] != null) {
                              $newDateKembali = date("d/m/y", strtotime($p['tgl_kmbl']));
                              echo $newDateKembali;
                            } else {
                              echo '-'; // Menampilkan tanda '-' jika tanggal kembali belum ada
                            }
                            ?></td>
                         
                         <td class="status-transaksi <?php 
                            // Cek apakah sudah ada data pengembalian
                            $id_pmnjmn = $p['id_pmnjmn']; // ID peminjaman
                            $pengembalian = mysqli_query($koneksi, "SELECT * FROM t_pengembalian WHERE id_pmnjmn = $id_pmnjmn");
                            if (mysqli_num_rows($pengembalian) > 0) {
                              echo "sudah"; // Jika sudah dikembalikan
                            } else {
                              echo "belum"; // Jika belum dikembalikan
                            }
                          ?>"><?php
                            if (mysqli_num_rows($pengembalian) > 0) {
                              echo '<span class="label label-primary">Sudah Dikembalikan</span>'; // Jika ada pengembalian
                            } else {
                              echo '<span class="label label-warning">Belum Dikembalikan</span>'; // Jika belum ada pengembalian
                            }
                          ?></td>

                      <td style="text-align: center; width: 10%">
                          <?php
                          $status = (mysqli_num_rows($pengembalian) > 0) ? "sudah" : "belum";
                          ?>
                          <a href="informasipeminjaman.php?id=<?php echo $p['id_pmnjmn']; ?>" class="btn btn-info btn-xs btn-flat"  style="margin-bottom: 5px; background: #3fc7d8; width: 100%; padding: 4px;"><i class="fa fa-eye"></i></a>
                          <a 
                            href="<?php echo ($status !== "sudah") ? "perbaruipeminjaman.php?id=" . $p['id_pmnjmn'] : "javascript:void(0);"; ?>" 
                            class="btn btn-default btn-xs btn-flat" 
                            style="margin-bottom: 5px; width: 100%; padding: 4px;  <?php echo ($status === "sudah") ? "pointer-events: none; opacity: 0.6;" : ""; ?>">
                            <i class="fa fa-pencil"></i>
                        </a>

                        <a 
                            onclick="<?php echo ($status !== "sudah") ? "deleteme(" . $p['id_pmnjmn'] . ")" : ""; ?>" 
                            class="btn btn-danger btn-xs btn-flat" 
                            style= "margin-bottom: 5px; width: 100%; padding: 4px; background: #e91c1c; margin: 0 5px 0 0; <?php echo ($status === "sudah") ? "pointer-events: none; opacity: 0.6;" : ""; ?>" >
                            <i class="fa fa-trash"></i>
                        </a>

                      </td>


                        </tr>
                      <?php
                        $nomor++;
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
            </div>
            <div class="row">
            <div class="col-xs-12"> 
            <a href="tambahpengembalian.php" class="btn btn-default margin-bottom" style="margin-right: 20px;"><i class="fa fa-download"></i> Tambah Pengembalian</a>
            
            <form method="post" action="reportdenda.php" class="form-inline pull-right" style="margin-bottom: 10px;" id="dateFilterForm">
                <div class="form-group">
                  Mulai Dari
                    <input type="date" name="start-date" id="start-date" class="form-control" required>
                </div>
                <div class="form-group" style="margin-left: 10px;">
                Hingga
                    <input type="date" name="end-date" id="end-date" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-default margin-bottom pull-right" style="margin-left: 10px;">
                    <i class="glyphicon glyphicon-print"></i> Laporan Denda
                </button>
            </form>
         
            </div>
            </div>
          
            <!-- /.col -->
            <div class="row" id="pengembalian">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <h3 class="box-title">Transaksi Pengembalian</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example2" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th width="10px">No</th>
                        <th width="10px">Tgl</th>
                        <th width="10px">ID</th>
                        <!-- <th style="text-align: center">Peminjaman</th> -->
                        <th>Nama Anggota</th>
                        <th>Judul Pustaka</th>
                        <!-- <th>Tanggal Pinjam</th> -->
                        <th>Keterlambatan</th>
                        <th>Kondisi Buku</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                    // Ambil tanggal mulai dan tanggal akhir dari parameter GET
                    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
                    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

                    // Mulai query untuk mengambil data peminjaman
                    $query = "SELECT * FROM t_pengembalian";

                    // Jika tanggal mulai dan tanggal akhir ada, tambahkan kondisi WHERE untuk rentang tanggal
                    if ($start_date && $end_date) {
                         // Menggunakan format tanggal yang sesuai dengan database (yyyy-mm-dd)
                      $query .= " WHERE tgl_kmbl BETWEEN '$start_date' AND '$end_date' ORDER BY tgl_kmbl DESC";
                    } else {
                        // Jika tidak ada filter tanggal, ambil data dengan urutan terbaru
                        $query .= " ORDER BY id_pgmbln DESC";
                    }

                    $pengembalian = mysqli_query($koneksi, $query);

                      $nomor = 1;
                      $pengembalian = mysqli_query($koneksi, "SELECT * FROM t_pengembalian ORDER BY id_pgmbln DESC");
                      while ($p = mysqli_fetch_array($pengembalian)) {
                        $id_pmnjmn = $p['id_pmnjmn'];
                        $peminjaman = mysqli_query($koneksi, "SELECT tgl_pjm, tgl_kmbl, nomor_pmnjmn FROM t_peminjaman WHERE id_pmnjmn = $id_pmnjmn");
                        $pe = mysqli_fetch_assoc($peminjaman);
                        $id_pustaka = $p['id_dp'];
                        $pustaka = mysqli_query($koneksi, "SELECT judul_dp FROM t_datapustaka WHERE id_dp = $id_pustaka");
                        $pu = mysqli_fetch_assoc($pustaka);
                        $id_anggota = $p['id_anggota'];
                        $anggota = mysqli_query($koneksi, "SELECT nama_anggota FROM t_dataanggota WHERE NIP = $id_anggota");
                        $a = mysqli_fetch_assoc($anggota);
                        $id_pengguna = $p['id_pengguna'];
                        $pengguna = mysqli_query($koneksi, "SELECT nama_pengguna FROM t_datapengguna WHERE id_pengguna = $id_pengguna");
                        $peng = mysqli_fetch_assoc($pengguna);
                      ?>
                        <tr>
                          <td align="center"><?php echo $nomor; ?>.</td>
                          <td><?php
                              $newDate = date("d/m/y", strtotime($p['tgl_kmbl']));
                              echo $newDate;
                              ?></td>
                          <td><?php echo $p['nomor_pgmbln']; ?></td>
                          <!-- <td style="text-align: center">#<?php echo $pe['nomor_pmnjmn']; ?></td> -->
                          <td><?php echo $a['nama_anggota']; ?></td>
                          <td><?php echo $pu['judul_dp']; ?></td>
                          <!-- <td><?php
                                    $newDate = date("d/m/Y", strtotime($pe['tgl_pjm']));
                                    echo $newDate;
                                    ?></td> -->
                          <td> 
                            <?php
                            if ($p['ktrlmbtn'] > 0) {
                              echo $p['ktrlmbtn'] . " hari";
                            } else {
                              echo "Tidak ada keterlambatan";
                            }
                            ?>
                            </td>
                            <td><?php echo $p['kondisi']; ?></td>

                            <td>
                            <?php
                            if ($p['ktrlmbtn'] == 0 && $p['kondisi'] == 'baik' && $p['denda'] == 0) {
                                echo "Tidak Ada Denda";
                            } elseif ($p['denda'] == 0) {
                                echo "Lunas";
                            } elseif ($p['ktrlmbtn'] > 0 || $p['kondisi'] == 'rusak') {
                                echo "Rp " . number_format($p['denda'], 0, ',', '.');
                            } else {
                                echo "Tidak Ada Denda";
                            }
                            ?>
                          </td>


                      <td style="display: flex; flex-direction: column; justify-content: flex-start; align-items: flex-start; text-align: left;">
                          <a href="informasipengembalian.php?id=<?php echo $p['id_pgmbln']; ?>" class="btn btn-info btn-xs btn-flat" style="padding : 6px; margin-bottom: 5px; width: 100%; background: #3fc7d8;">
                              <i class="fa fa-eye"></i>
                              Lihat Data
                          </a>
                          <a 
                          href="<?php 
                            echo ($p['denda'] == 0) 
                              ? "delete_pengembalian.php?id=" . $p['id_pgmbln'] 
                              : "javascript:void(0);"; ?>" 
                          class="btn btn-danger btn-xs btn-flat" 
                          style= "padding : 6px; background: #e91c1c; color: white; margin-bottom: 5px; width: 100%; <?php 
                            echo ($p['denda'] == 0) 
                              ? "" 
                              : "pointer-events: none; opacity: 0.6;"; ?>">
                          <i class="fa fa-trash"></i> Hapus Data
                        </a>

                      <?php if (($p['ktrlmbtn'] > 0 || $p['kondisi'] == 'rusak') && $p['denda'] > 0) { ?>
                    <!-- Tombol Bayar Denda --> 
                    <button 
                        class="btn btn-primary btn-xs btn-flat bayar-denda" 
                        data-id="<?php echo $p['id_pgmbln']; ?>" 
                        data-action="bayar"
                        style="margin-bottom: 5px; width: 100%; padding : 6px;">
                        <i class="fa fa-money"></i> Bayar Denda
                    </button>
                  <?php } elseif (($p['ktrlmbtn'] > 0 || $p['kondisi'] == 'rusak') && $p['denda'] == 0) { ?>
                    <!-- Tombol Batal Bayar -->
                    <button 
                        class="btn btn-danger btn-xs btn-flat batal-bayar" 
                        data-id="<?php echo $p['id_pgmbln']; ?>" 
                        data-action="batal"
                        style="margin-bottom: 5px; width: 100%; padding : 6px;">
                        <i class="fa fa-times"></i> Batal Bayar
                    </button>
                  <?php } ?>

                      </td>


                        </tr>
                      <?php
                        $nomor++;
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
            </div>
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
      </div>
      <!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b>Versi</b> 1.0
        </div>
        <strong>Copyright &copy; 2024 Sistem Manajemen Perpustakaan Kemhan Kuathan | Repost by <a href='https://www.kemhan.go.id/kuathan/#' title='StokCoding.com' target='_blank'>Kemhan Kuathan</a></strong>
      </footer>

      <!-- Control Sidebar -->
      <aside class="control-sidebar control-sidebar-dark">
        <!-- Create the tabs -->
        <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
          <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
          <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
        </ul>
        <!-- Tab panes -->
        <div class="tab-content">
          <!-- Home tab content -->
          <div class="tab-pane" id="control-sidebar-home-tab">
            <h3 class="control-sidebar-heading">Recent Activity</h3>
            <ul class="control-sidebar-menu">
              <li>
                <a href="javascript:void(0)">
                  <i class="menu-icon fa fa-birthday-cake bg-red"></i>

                  <div class="menu-info">
                    <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>

                    <p>Will be 23 on April 24th</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="javascript:void(0)">
                  <i class="menu-icon fa fa-user bg-yellow"></i>

                  <div class="menu-info">
                    <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>

                    <p>New phone +1(800)555-1234</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="javascript:void(0)">
                  <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>

                  <div class="menu-info">
                    <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>

                    <p>nora@example.com</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="javascript:void(0)">
                  <i class="menu-icon fa fa-file-code-o bg-green"></i>

                  <div class="menu-info">
                    <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>

                    <p>Execution time 5 seconds</p>
                  </div>
                </a>
              </li>
            </ul>
            <!-- /.control-sidebar-menu -->

            <h3 class="control-sidebar-heading">Tasks Progress</h3>
            <ul class="control-sidebar-menu">
              <li>
                <a href="javascript:void(0)">
                  <h4 class="control-sidebar-subheading">
                    Custom Template Design
                    <span class="label label-danger pull-right">70%</span>
                  </h4>

                  <div class="progress progress-xxs">
                    <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
                  </div>
                </a>
              </li>
              <li>
                <a href="javascript:void(0)">
                  <h4 class="control-sidebar-subheading">
                    Update Resume
                    <span class="label label-success pull-right">95%</span>
                  </h4>

                  <div class="progress progress-xxs">
                    <div class="progress-bar progress-bar-success" style="width: 95%"></div>
                  </div>
                </a>
              </li>
              <li>
                <a href="javascript:void(0)">
                  <h4 class="control-sidebar-subheading">
                    Laravel Integration
                    <span class="label label-warning pull-right">50%</span>
                  </h4>

                  <div class="progress progress-xxs">
                    <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
                  </div>
                </a>
              </li>
              <li>
                <a href="javascript:void(0)">
                  <h4 class="control-sidebar-subheading">
                    Back End Framework
                    <span class="label label-primary pull-right">68%</span>
                  </h4>

                  <div class="progress progress-xxs">
                    <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
                  </div>
                </a>
              </li>
            </ul>
            <!-- /.control-sidebar-menu -->

          </div>
          <!-- /.tab-pane -->
          <!-- Stats tab content -->
          <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
          <!-- /.tab-pane -->
          <!-- Settings tab content -->
          <div class="tab-pane" id="control-sidebar-settings-tab">
            <form method="post">
              <h3 class="control-sidebar-heading">General Settings</h3>

              <div class="form-group">
                <label class="control-sidebar-subheading">
                  Report panel usage
                  <input type="checkbox" class="pull-right" checked>
                </label>

                <p>
                  Some information about this general settings option
                </p>
              </div>
              <!-- /.form-group -->

              <div class="form-group">
                <label class="control-sidebar-subheading">
                  Allow mail redirect
                  <input type="checkbox" class="pull-right" checked>
                </label>

                <p>
                  Other sets of options are available
                </p>
              </div>
              <!-- /.form-group -->

              <div class="form-group">
                <label class="control-sidebar-subheading">
                  Expose author name in posts
                  <input type="checkbox" class="pull-right" checked>
                </label>

                <p>
                  Allow the user to show his name in blog posts
                </p>
              </div>
              <!-- /.form-group -->

              <h3 class="control-sidebar-heading">Chat Settings</h3>

              <div class="form-group">
                <label class="control-sidebar-subheading">
                  Show me as online
                  <input type="checkbox" class="pull-right" checked>
                </label>
              </div>
              <!-- /.form-group -->

              <div class="form-group">
                <label class="control-sidebar-subheading">
                  Turn off notifications
                  <input type="checkbox" class="pull-right">
                </label>
              </div>
              <!-- /.form-group -->

              <div class="form-group">
                <label class="control-sidebar-subheading">
                  Delete chat history
                  <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>
                </label>
              </div>
              <!-- /.form-group -->
            </form>
          </div>
          <!-- /.tab-pane -->
        </div>
      </aside>
      <!-- /.control-sidebar -->
      <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->

    <!-- jQuery 3 -->
    <script src="../../bower_components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="../../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- DataTables -->
    <script src="../../bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../../bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <!-- SlimScroll -->
    <script src="../../bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <!-- FastClick -->
    <script src="../../bower_components/fastclick/lib/fastclick.js"></script>
    <!-- AdminLTE App -->
    <script src="../../dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="../../dist/js/demo.js"></script>
    

    <!-- page script -->
    <script>
      $(function() {
        $('#example1').DataTable()
        $('#example2').DataTable()
        $('#example3').DataTable({
          'paging': true,
          'lengthChange': false,
          'searching': false,
          'ordering': true,
          'info': true,
          'autoWidth': false
        })
      })
      function deleteme(id) {
    if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        window.location.href = "delete_peminjaman.php?id=" + id;
    }
}
function deletemee(id) {
    if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        window.location.href = "delete_pengembalian.php?id=" + id;
    }
}

    </script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const startDateInput = document.getElementById('start_date');
  const endDateInput = document.getElementById('end_date');
  
  // Fungsi untuk mengubah format tanggal menjadi YYYY-MM-DD
  function formatDate(date) {
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0'); // Bulan mulai dari 0
    const year = d.getFullYear();
    return `${year}-${month}-${day}`;
  }

  // Fungsi untuk mengonversi tanggal format d/m/y menjadi yyyy-mm-dd
  function convertToDateFormat(dateStr) {
    const [day, month, year] = dateStr.split('/');
    const fullYear = '20' + year;  // Asumsi tahun menggunakan dua digit (contoh 24 menjadi 2024)
    return `${fullYear}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
  }

  // Fungsi untuk memfilter data
  function filterData() {
    const startDate = startDateInput.value ? formatDate(startDateInput.value) : '';
    const endDate = endDateInput.value ? formatDate(endDateInput.value) : '';
    
    // Memilih kedua tabel
    const tables = document.querySelectorAll('#example1, #example2');
    
    tables.forEach(table => {
      const rows = table.querySelectorAll('tbody tr');
      
      rows.forEach(row => {
        let rowDateText = '';
        
        if (table.id === 'example2') {
          // Untuk tabel #example2, kolom tanggal ada di kolom kedua
          rowDateText = row.cells[1].textContent.trim(); // Kolom ke-2 (index 1)
        } else {
          // Untuk tabel #example1, kolom tanggal ada di kolom keenam
          rowDateText = row.cells[5].textContent.trim(); // Kolom ke-6 (index 5)
        }

        if (rowDateText) {
          // Mengonversi tanggal dari format d/m/y ke yyyy-mm-dd
          const rowDate = convertToDateFormat(rowDateText);

          if (startDate && endDate) {
            // Filter berdasarkan rentang tanggal
            if (rowDate >= startDate && rowDate <= endDate) {
              row.style.display = '';
            } else {
              row.style.display = 'none';
            }
          } else {
            // Jika tidak ada filter tanggal, tampilkan semua baris
            row.style.display = '';
          }
        }
      });
    });
  }

  // Menambahkan event listener untuk input tanggal
  startDateInput.addEventListener('change', filterData);
  endDateInput.addEventListener('change', filterData);
});


document.addEventListener("DOMContentLoaded", function() {
    const buttons = document.querySelectorAll(".row .col-xs-12 a");

    buttons.forEach(button => {
        button.addEventListener("click", function() {
            buttons.forEach(btn => btn.classList.remove("active")); // Hapus active di semua tombol
            this.classList.add("active"); // Tambah active ke tombol yang diklik
        });
    });
});

</script>
  </body>

  </html>
<?php
}
?>