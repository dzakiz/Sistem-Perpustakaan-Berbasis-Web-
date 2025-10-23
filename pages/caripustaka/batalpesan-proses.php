<?php
include '../../koneksi.php';
session_start();

if (!isset($_SESSION['id_pgnjng'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location='../masukpengunjung.php';</script>";
    exit();
}

$id_pgnjng = $_SESSION['id_pgnjng']; // Ambil ID pengunjung yang sedang login

if (isset($_POST['batal_pesan'])) {
    $id_dp = mysqli_real_escape_string($koneksi, $_POST['id_dp']);

    // Ambil daftar pesanan buku dari pengunjung yang sedang login
    $query_get_judul = "SELECT pesan_dp FROM t_datapengunjung WHERE id_pgnjng = '$id_pgnjng'";
    $result_judul = mysqli_query($koneksi, $query_get_judul);
    $row = mysqli_fetch_assoc($result_judul);
    $judul_lama = trim($row['pesan_dp']);

    if (!empty($judul_lama)) {
        // Hapus buku berdasarkan ID
        $judul_array = explode("\n", $judul_lama);
        $judul_baru = [];

        foreach ($judul_array as $judul) {
            if (!preg_match('/\[' . $id_dp . '\]$/', trim($judul))) {
                $judul_baru[] = trim($judul);
            }
        }

        // Simpan daftar baru
        $judul_update = implode("\n", $judul_baru);

        // Jika semua pesanan dihapus, kosongkan juga status
        $status_update = empty($judul_update) ? "" : "Ingin Dibaca";

        $query_update = "UPDATE t_datapengunjung 
                         SET pesan_dp = '$judul_update', judul_dp = '$judul_update', status = '$status_update'
                         WHERE id_pgnjng = '$id_pgnjng'";
        $result_update = mysqli_query($koneksi, $query_update);

        if ($result_update) {
            echo "<script>alert('Pesanan buku dibatalkan.'); window.location='caripustaka.php';</script>";
        } else {
            echo "<script>alert('Gagal membatalkan pesanan.'); window.location='caripustaka.php';</script>";
        }
    } else {
        echo "<script>alert('Tidak ada buku untuk dibatalkan.'); window.location='caripustaka.php';</script>";
    }
}
?>
