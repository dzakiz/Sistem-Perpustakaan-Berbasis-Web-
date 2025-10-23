<?php
session_start();
if($_SESSION['status'] != "login") {
    header("location:../login/login.php");
    exit();
}

include '../../koneksi.php';

// Validasi ID untuk mencegah SQL Injection
$id = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : null;

if ($id) {
    // Set NIP baru
    $new_nip = "12345678";

    // Update NIP di database
    $update = mysqli_query($koneksi, "UPDATE t_datapengunjung SET nip = '$new_nip' WHERE id_pgnjng = '$id'");

    if ($update) {
        echo "<script>
                alert('NIP berhasil direset ke 12345678');
                window.location.href='dataadmin.php';
              </script>";
    } else {
        echo "<script>
                alert('Reset NIP gagal: " . mysqli_error($koneksi) . "');
                window.location.href='dataadmin.php';
              </script>";
    }
} else {
    echo "<script>
            alert('ID pengguna tidak valid.');
            window.location.href='dataadmin.php';
          </script>";
}
?>
