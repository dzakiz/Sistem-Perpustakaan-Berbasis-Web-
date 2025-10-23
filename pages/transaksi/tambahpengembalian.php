<!DOCTYPE html>
<?php
session_start();
if ($_SESSION['status'] != "login") {
  header("location:../login/login.php");
}
$username = $_SESSION['username'];
include '../../koneksi.php';

$display = $displaynone;
$pesan = "";

if (isset($_GET['pesan'])) {
  if ($_GET['pesan'] == "tidakditemukan") {
    $display = "";
    $pesan = "Nomor Peminjaman tidak ditemukan.";
  }
}

$data = mysqli_query($koneksi, "SELECT * FROM t_datapengguna WHERE username = '$username'");
while ($d = mysqli_fetch_array($data)) {
?>
  <html>

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>SIMPERPUS | Tambah Pengembalian</title>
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
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  </head>
  <script>
   // Fungsi untuk memuat data nomor peminjaman secara dinamis
async function loadpinjam() {
  const search = document.getElementById('nomorpeminjaman').value; // Ambil input
  if (search.length < 1) return; // Tidak perlu request jika input kosong

  try {
    const response = await fetch(`get_pinjam.php?search=${search}`); // Ambil data dari server
    const data = await response.json();

    const datalist = document.getElementById('listpinjam');
    datalist.innerHTML = ''; // Kosongkan datalist sebelumnya

    // Tambahkan opsi ke datalist
    data.forEach(item => {
      const option = document.createElement('option');
      option.value = `${item.id} - ${item.value}`; // Format: nomor_pmnjmn - anggota
      option.setAttribute('data-id', item.id); // Simpan nomor_pmnjmn
      datalist.appendChild(option);
    });
  } catch (error) {
    console.error("Gagal memuat data:", error);
  }
}

function setSelectedValue(inputId, datalistId) {
  const input = document.getElementById(inputId);
  const datalist = document.getElementById(datalistId);
  const options = Array.from(datalist.options);

  // Cari opsi yang sesuai dengan nilai input
  const selectedOption = options.find(option => option.value === input.value);

  if (selectedOption) {
    // Hanya ambil bagian sebelum " - " (nomor_pmnjmn)
    const nomorPmnjmn = selectedOption.value.split(" - ")[0].trim();
    input.value = nomorPmnjmn; // Set input menjadi nomor_pmnjmn saja
  }
}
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
            <li class="header">NAVIGASI UTAMA</li>
            <li>
              <a href="../../index.php">
                <i class="fa fa-home"></i> <span>Beranda</span>
              </a>
            </li>
            <li class="active" style="<?php if ($d['level'] == 1) {
                                        echo $displaynone;
                                      } ?>">
              <a href="../transaksi/transaksi.php">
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
            Tambah Pengembalian
          </h1>
          <ol class="breadcrumb">
            <li><a href="../../index.php"><i class="fa fa-home"></i> Beranda</a></li>
            <li><a href="transaksi.php">Transaksi</a></li>
            <li class="active">Tambah Pengembalian</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="alert alert-danger alert-dismissible" style="<?php echo $display; ?>">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h4><i class="icon fa fa-ban"></i> Sistem!</h4>
            <?php echo $pesan; ?>
          </div>
          <div class="row">
          <form class="form-horizontal" role="form" method="post" action="tambahpengembalian-cekdata.php">
                <div class="col-xs-12">
                </div>
                <div class="col-md-12">
                  <!-- general form elements -->
                  <div class="box box-primary">
                    <div class="box-header with-border">
                      <h3 class="box-title">Tambah Pengembalian</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                      <div class="form-group">
                        <div class="col-xs-offset-2">
                          <!-- Form Input ID peminjaman -->
                          <label class="col-sm-3 control-label" for="idPustaka">Nomor Peminjaman</label>
                          <div class="col-sm-4">
                            <div class="input-group">
                              <span class="input-group-addon">
                                <i class="fa fa-upload"></i>
                              </span>
                              <input
                                id="nomorpeminjaman"
                                name="nomorpeminjaman"
                                type="search"
                                class="form-control"
                                placeholder="Ketik ID peminjaman atau anggota"
                                oninput="loadpinjam()"
                                onblur="setSelectedValue('nomorpeminjaman', 'listpinjam')"
                                list="listpinjam"
                                required
                              >
                              <datalist id="listpinjam"></datalist>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Dropdown Input for Book Condition -->
                        <div class="form-group">
                          <div class="col-xs-offset-2">
                            <label class="col-sm-3 control-label" for="kondisibuku">Kondisi Buku</label>
                            <div class="col-sm-4">
                              <select id="kondisibuku" name="kondisibuku" class="form-control" required>
                                <option value="">Pilih Kondisi</option>
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <!-- /.form-group -->

                      </div>
                      <!-- /.box-body -->
                    </div>
                    <!-- /.box -->
                  </div>
                </div>
                <div class="col-xs-12 text-center">
                <a href="transaksi.php" class="btn btn-default" style="margin-right: 20px; margin-bottom: 20px;">Kembali</a>
                 <button type="submit" class="btn btn-primary" style="margin-bottom: 20px;">Kirim</button>
                </div>
              </form>
              <div class="col-xs-12">
  <div class="box">
    <div class="box-header">
      <h3 class="box-title">Data Peminjaman</h3>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
      <table id="example1" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th width="10px">No</th>
            <th width="10px">Nomor Peminjaman</th>
            <th>Nama Anggota</th>
            <th>Judul Pustaka</th>
            <th>Tanggal Pinjam</th>
            <th>Batas Pengembalian</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $nomor = 1;
          $peminjaman = mysqli_query($koneksi, "
            SELECT t_peminjaman.*, t_dataanggota.nama_anggota, t_datapustaka.judul_dp
            FROM t_peminjaman
            LEFT JOIN t_dataanggota ON t_peminjaman.id_anggota = t_dataanggota.NIP
            LEFT JOIN t_datapustaka ON t_peminjaman.id_dp = t_datapustaka.id_dp
            LEFT JOIN t_pengembalian ON t_peminjaman.id_pmnjmn = t_pengembalian.id_pmnjmn
            WHERE t_pengembalian.id_pmnjmn IS NULL
            ORDER BY t_peminjaman.id_pmnjmn DESC
          ");

          while ($p = mysqli_fetch_array($peminjaman)) {
            $id_anggota = $p['id_anggota'];
            $id_pustaka = $p['id_dp'];
            $id_pengguna = $p['id_pengguna'];

            // Mengambil Nama Pengguna
            $pengguna = mysqli_query($koneksi, "SELECT nama_pengguna FROM t_datapengguna WHERE id_pengguna = $id_pengguna");
            $peng = mysqli_fetch_assoc($pengguna);
          ?>
            <tr>
              <td align="center"><?php echo $nomor; ?>.</td>
              <td><?php echo $p['nomor_pmnjmn']; ?></td>
              <td><?php echo $p['nama_anggota']; ?></td>
              <td><?php echo $p['judul_dp']; ?></td>
              <td><?php
                  if ($p['tgl_pjm'] != null) {
                    echo date("d/m/y", strtotime($p['tgl_pjm']));
                  } else {
                    echo '-';
                  }
                  ?></td>
              <td><?php
                  if ($p['tgl_kmbl'] != null) {
                    echo date("d/m/y", strtotime($p['tgl_kmbl']));
                  } else {
                    echo '-';
                  }
                  ?></td>
              <td class="status-transaksi <?php 
                  // Cek apakah sudah ada data pengembalian
                  $id_pmnjmn = $p['id_pmnjmn'];
                  $pengembalian = mysqli_query($koneksi, "SELECT * FROM t_pengembalian WHERE id_pmnjmn = $id_pmnjmn");
                  if (mysqli_num_rows($pengembalian) > 0) {
                    echo "sudah";
                  } else {
                    echo "belum";
                  }
                  ?>">
                <?php
                if (mysqli_num_rows($pengembalian) > 0) {
                  echo "Sudah Dikembalikan";
                } else {
                  echo "Belum Dikembalikan";
                }
                ?>
              </td>
            </tr>
          <?php
            $nomor++;
          }
          ?>
        </tbody>
      </table>
    </div>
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
    <!-- FastClick -->
    <script src="../../bower_components/fastclick/lib/fastclick.js"></script>
    <!-- AdminLTE App -->
    <script src="../../dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="../../dist/js/demo.js"></script>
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
    </script>
  
  </body>

  </html>
<?php
}
?>