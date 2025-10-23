<!DOCTYPE html>
<?php
session_start();
include '../../koneksi.php';

// Pastikan pengunjung sudah login
if (!isset($_SESSION['nip']) || !isset($_SESSION['namapengunjung'])) {
    header("location:masukpengunjung.php?pesan=belumlogin");
    exit();
}

// Ambil data dari session
$nip = $_SESSION['nip'];
$namapengunjung = $_SESSION['namapengunjung'];
$keperluanpengunjung = $_SESSION['keperluanpengunjung'];
$id_pgnjng = $_SESSION['id_pgnjng']; // ID pengunjung yang login
?>

<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>SIMPERPUS | Cari Pustaka</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="../../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../../bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="../../dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="../../dist/css/skins/_all-skins.min.css">
  <link rel="icon" href="../../dist/img/logokemhan2.jpg" type="image/ico">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <link rel="stylesheet" href="../../custom.css"> 
  <style>
    .card {
      box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
      transition: 0.3s;
      width: 100%; /* Lebar kartu mengikuti container */
      max-width: 250px; /* Lebar maksimum kartu */
      border-radius: 5px;
      margin-bottom: 20px;
      background-color: #fff; /* Warna latar belakang kartu */
      overflow: hidden; /* Memastikan konten tidak meluber */
      min-height: 400px; /* Tinggi minimum kartu */
    display: flex;
    flex-direction: column;
    }

    .card:hover {
      box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
    }
    .card img {
      width: 100%; /* Lebar gambar mengikuti lebar kartu */
      height: 150px; /* Tinggi gambar disesuaikan */
      object-fit: cover; /* Memastikan gambar tidak terdistorsi */
      border-radius: 5px 5px 0 0; /* Sudut gambar dibulatkan */
    }
    .card-container {
      flex: 1; /* Memastikan konten mengisi sisa ruang di dalam kartu */
  padding: 10px; /* Padding di dalam kartu */
  text-align: center; /* Teks di tengah */
  overflow-y: auto; /* Menambahkan scrollbar jika konten melebihi tinggi */
  max-height: 200px; /* Batas tinggi konten */


}
.card-container h4 {
  margin: 10px 0;
  font-size: 16px; /* Ukuran font judul */
  white-space: normal; /* Teks akan wrap ke baris baru */
  overflow: visible; /* Teks tidak disembunyikan */
  word-wrap: break-word; /* Memastikan kata panjang dipotong dan wrap */
}

.card-container p {
  margin: 5px 0;
  font-size: 14px; /* Ukuran font konten */
  color: #555; /* Warna teks */
}

.card-container .btn {
  margin: 5px 0;
  font-size: 14px; /* Ukuran font tombol */
}
.label {
  display: inline-block;
  padding: 5px 10px;
  border-radius: 3px;
  font-size: 12px;
}

.label-danger {
  background-color: #d9534f;
  color: #fff;
}

.label-success {
  background-color: #5cb85c;
  color: #fff;
}

.btn {
  padding: 5px 10px;
  font-size: 12px;
  border-radius: 3px;
  cursor: pointer;
}

.btn-primary {
  background-color: #337ab7;
  color: #fff;
  border: none;
}

.btn-success {
  background-color: #5cb85c;
  color: #fff;
  border: none;
}

.btn-danger {
  background-color: #d9534f;
  color: #fff;
  border: none;
}

.btn-warning {
  background-color: #f0ad4e;
  color: #fff;
  border: none;
}
.row {
  display: flex;
  flex-wrap: wrap; /* Memastikan kartu wrap ke baris berikutnya jika tidak muat */
  gap: 20px; /* Jarak antar kartu */
}

.col-md-3 {
  flex: 0 0 calc(25% - 20px); /* Lebar 25% dengan jarak antar kartu */
  max-width: calc(25% - 20px); /* Lebar maksimum */
}
  </style>
</head>

<body class="hold-transition skin-blue layout-top-nav">
  <div class="wrapper">
    <header class="main-header">
      <nav class="navbar navbar-static-top">
        <div class="container">
          <div class="navbar-header">
            <a href="#" class="navbar-brand"><b>Sistem Manajemen Perpustakaan Kemhan Kuathan</b></a>
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
              <i class="fa fa-bars"></i>
            </button>
          </div>
           <!-- Tambahkan pesan Selamat Datang di sini -->
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li>
            <a href="#">
              <i class="fa fa-user"></i> Selamat datang, <?php echo htmlspecialchars($namapengunjung); ?>
            </a>
          </li>
        </ul>
      </div>
        </div>
      </nav>
    </header>

    <div class="content-wrapper">
      <div class="container">
        <section class="content-header">
          <h1>Cari Pustaka</h1>
          <ol class="breadcrumb">
            <li class="active"><i class="fa fa-search"></i> Cari Pustaka</li>
          </ol>
        </section>

        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                  <div class="col-xs-12" style="margin: 10px 0;">
                    <div class="box-tools">
                      <div class="input-group input-group-lg" style="width: 50%; margin: 0 auto;">
                        <input type="text" id="myInput" class="form-control" placeholder="Cari pustaka">
                        <div class="input-group-btn">
                          <button class="btn btn-default"><i class="fa fa-search"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Tombol Kembali ke Halaman Login -->
                <div class="row">
                  <div class="col-xs-12 text-right">
                    <a href="logout-proses.php" class="btn btn-warning btn-flat">Kembali</a>
                  </div>
                </div>

                <div class="box-body">
                  <div class="row" id="myTable">
                    <?php
                    $nomor = 1;
                    $pustaka = mysqli_query($koneksi, "SELECT * FROM t_datapustaka ORDER BY id_dp DESC");

                    while ($p = mysqli_fetch_assoc($pustaka)) {
                    ?>
                       <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="card">
                          <?php if (!empty($p['cover'])) { ?>
                            <a href="/simtaka1/uploads/covers/<?php echo htmlspecialchars($p['cover']); ?>" target="_blank">
                              <img src="/simtaka1/uploads/covers/<?php echo htmlspecialchars($p['cover']); ?>" alt="Cover Buku">
                            </a>
                          <?php } ?>
                          <div class="card-container" id="card-container-<?php echo $p['id_dp']; ?>">
                            <h4><b><?php echo htmlspecialchars($p['judul_dp']); ?></b></h4>
                            <p><b>Pengarang:</b> <?php echo htmlspecialchars($p['pengarang']); ?></p>
                            <p><b>Penerbit:</b> <?php echo htmlspecialchars($p['penerbit']); ?></p>
                            <p><b>Tahun:</b> <?php echo htmlspecialchars($p['tahun']); ?></p>
                            <p><b>ISBN:</b> <?php echo htmlspecialchars($p['isbn']); ?></p>
                            <p><b>Klasifikasi:</b> <?php echo htmlspecialchars($p['klasifikasi']); ?></p>
                            <p><b>Ketersediaan:</b> 
                              <?php if ($p['jumlah'] == 0) { ?>
                                <span class="label label-danger">Kosong</span>
                              <?php } else { ?>
                                <span class="label label-success">Tersedia</span>
                              <?php } ?>
                            </p>
                            <?php
                            // Ambil daftar semua buku yang sudah dipesan oleh pengunjung terakhir dari pesan_dp
                            $query_check = "SELECT pesan_dp, status FROM t_datapengunjung 
                            WHERE id_pgnjng = '$id_pgnjng'";

                            $check_result = mysqli_query($koneksi, $query_check);

                            // Simpan daftar buku yang sudah dipesan dalam array
                            $judul_dipesan = [];
                            $status_baca = [];

                            while ($row = mysqli_fetch_assoc($check_result)) {
                                // Pecah string menjadi array berdasarkan enter
                                $judul_terpisah = explode("\n", $row['pesan_dp']);
                                
                                foreach ($judul_terpisah as $judul) {
                                    $judul = trim($judul);
                                    $judul_dipesan[] = $judul; // Simpan judul dalam array
                                    $status_baca[$judul] = $row['status']; // Simpan status berdasarkan judul
                                }
                            }

                            // Periksa apakah buku ini sudah ada dalam daftar pesanan pengunjung terakhir
                            $buku_sudah_dipesan = false;
                            foreach ($judul_dipesan as $judul_dengan_id) {
                                // Pecah format "Judul [id_dp]" agar bisa dibandingkan dengan data pustaka
                                preg_match('/^(.*?) \[(\d+)\]$/', $judul_dengan_id, $matches);
                                if (!empty($matches) && trim($matches[2]) == $p['id_dp']) {
                                    $buku_sudah_dipesan = true;
                                    break; // Hentikan pencarian jika sudah ketemu
                                }
                            }
                            
                            $status_terakhir = $status_baca[trim($p['judul_dp'])] ?? null; // Ambil status baca terakhir

                            if ($p['jumlah'] > 0) {
                                if ($buku_sudah_dipesan && $status_terakhir !== "Selesai") {
                                    // Jika buku masih dalam peminjaman (belum selesai), tampilkan "Sudah Dipesan"
                                    echo '<button class="btn btn-success btn-sm" disabled>Sudah Dipesan</button>';
                                    echo '
                                    <form action="batalpesan-proses.php" method="post" style="display:inline;">
                                        <input type="hidden" name="id_dp" value="' . htmlspecialchars($p['id_dp']) . '">
                                        <button type="submit" name="batal_pesan" class="btn btn-warning btn-sm">Batal Dipesan</button>
                                    </form>';
                                } else {
                                    // Jika status terakhir adalah "Selesai" atau belum pernah dipesan, tampilkan tombol "Ingin Baca"
                                    echo '
                                    <form action="pesanbuku-proses.php" method="post">
                                        <input type="hidden" name="id_dp" value="' . htmlspecialchars($p['id_dp']) . '">
                                        <input type="hidden" name="judul_dp" value="' . htmlspecialchars($p['judul_dp']) . '">
                                        <button type="submit" name="pesan_buku" class="btn btn-primary btn-sm">Ingin Baca</button>
                                    </form>';
                                    
                                }
                            } else {
                                // Jika stok habis, tampilkan pesan stok kosong
                                echo '<button class="btn btn-danger btn-sm" disabled>Stok Kosong</button>';
                            }
                            ?>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>

    <footer class="main-footer">
      <div class="container">
        <div class="pull-right hidden-xs">
          <b>Versi</b> 1.0
        </div>
        <strong>Copyright &copy; 2024 Sistem Manajemen Perpustakaan Kemhan Kuathan | Repost by <a href='https://www.kemhan.go.id/kuathan/#' title='StokCoding.com' target='_blank'>Kemhan Kuathan</a></strong>
      </div>
    </footer>
  </div>

  <script src="../../bower_components/jquery/dist/jquery.min.js"></script>
  <script src="../../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <script>
    $(document).ready(function() {
      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase(); // Ambil nilai input dan ubah ke lowercase
        $("#myTable .col-md-3").filter(function() {
          // Cari teks di dalam kartu
          var cardText = $(this).text().toLowerCase();
          // Tampilkan atau sembunyikan kartu berdasarkan hasil pencarian
          $(this).toggle(cardText.indexOf(value) > -1);
        });
      });
    });

    document.addEventListener("DOMContentLoaded", function() {
      // Ambil semua container scroll
      const cardContainers = document.querySelectorAll('.card-container');

      // Loop melalui setiap container
      cardContainers.forEach(container => {
        // Gulir ke bawah
        container.scrollTop = container.scrollHeight;
      });
    });
  </script>
</body>

</html>