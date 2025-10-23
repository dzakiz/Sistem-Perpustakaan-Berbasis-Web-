<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
}
include '../../koneksi.php';

if (isset($_GET['id'])) {
    $id_pmnjmn = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Ambil data peminjaman berdasarkan id_pmnjmn
    $queryPeminjaman = "SELECT id_dp FROM t_peminjaman WHERE id_pmnjmn = '$id_pmnjmn'";
    $resultPeminjaman = mysqli_query($koneksi, $queryPeminjaman);

    if ($resultPeminjaman && mysqli_num_rows($resultPeminjaman) > 0) {
        $dataPeminjaman = mysqli_fetch_assoc($resultPeminjaman);
        $id_dp = $dataPeminjaman['id_dp'];

        // Hapus data peminjaman
        $queryDelete = "DELETE FROM t_peminjaman WHERE id_pmnjmn = '$id_pmnjmn'";
        if (mysqli_query($koneksi, $queryDelete)) {
            // Update jumlah pustaka di t_datapustaka
            $queryUpdate = "UPDATE t_datapustaka SET jumlah = jumlah + 1 WHERE id_dp = '$id_dp'";
            if (mysqli_query($koneksi, $queryUpdate)) {
                echo "Data peminjaman berhasil dihapus dan jumlah pustaka diperbarui.";
                header("Location: transaksi.php");
                exit;
            } else {
                echo "Gagal memperbarui jumlah pustaka: " . mysqli_error($koneksi);
            }
        } else {
            echo "Gagal menghapus data peminjaman: " . mysqli_error($koneksi);
        }
    } else {
        echo "Data peminjaman tidak ditemukan.";
    }
} else {
    echo "ID tidak valid.";
}
?>
