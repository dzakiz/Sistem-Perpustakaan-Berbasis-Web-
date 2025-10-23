<?php
include '../../koneksi.php';
session_start();

if (!isset($_SESSION['id_pgnjng'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location='../masukpengunjung.php';</script>";
    exit();
}

$id_pgnjng = $_SESSION['id_pgnjng']; // Ambil ID pengunjung yang sedang login

if (isset($_POST['pesan_buku'])) {
    // Data dari form
    $id_dp = mysqli_real_escape_string($koneksi, $_POST['id_dp']);
    $judul_dp = mysqli_real_escape_string($koneksi, $_POST['judul_dp']);

    // Ambil daftar pesanan buku sebelumnya
    $query_get_judul = "SELECT pesan_dp FROM t_datapengunjung WHERE id_pgnjng = '$id_pgnjng'";
    $result_judul = mysqli_query($koneksi, $query_get_judul);
    $row = mysqli_fetch_assoc($result_judul);
    $judul_lama = trim($row['pesan_dp']);

    // Format baru: "Judul Buku [id_dp]"
    $judul_dengan_id = "$judul_dp [$id_dp]";

    // Gabungkan dengan data lama jika tidak kosong
    $judul_baru = empty($judul_lama) ? $judul_dengan_id : $judul_lama . "\n" . $judul_dengan_id;

    // Update data pengunjung dengan daftar baru
    $query_update = "UPDATE t_datapengunjung 
                     SET id_dp = '$id_dp', pesan_dp = '$judul_baru', 
                         judul_dp = CONCAT(IFNULL(judul_dp, ''), '\n', '$judul_dengan_id'), 
                         status = 'Ingin Dibaca' 
                     WHERE id_pgnjng = '$id_pgnjng'";
    $result_update = mysqli_query($koneksi, $query_update);

    if ($result_update) {
        echo "<script>alert('Buku berhasil ditambahkan ke daftar baca!'); window.location='caripustaka.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan buku.'); window.location='caripustaka.php';</script>";
    }
}
?>
