<?php
include '../../koneksi.php';

if (isset($_POST['proses_pesanan'])) {
    $id_pgnjng = mysqli_real_escape_string($koneksi, $_POST['id_pgnjng']);

    // Update status ke "Diproses"
    $query = "UPDATE t_datapengunjung SET status = 'Diproses' WHERE id_pgnjng = '$id_pgnjng'";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pesanan berhasil diproses!'); window.location='datapengunjung.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses pesanan.'); window.location='datapengunjung.php';</script>";
    }
}

if (isset($_POST['selesaikan_pesanan'])) {
    $id_pgnjng = mysqli_real_escape_string($koneksi, $_POST['id_pgnjng']);

    // Update status ke "Selesai" dan kosongkan pesan_dp
    $query = "UPDATE t_datapengunjung SET status = 'Selesai', pesan_dp = '' WHERE id_pgnjng = '$id_pgnjng'";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pesanan berhasil diselesaikan!'); window.location='datapengunjung.php';</script>";
    } else {
        echo "<script>alert('Gagal menyelesaikan pesanan.'); window.location='datapengunjung.php';</script>";
    }
}
?>