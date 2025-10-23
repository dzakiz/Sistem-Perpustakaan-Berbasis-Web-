<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
    exit;
}
include '../../koneksi.php';

// Membuat nomor pengembalian yang unik
do {
    $nomorpgmbln = rand(pow(10, 5 - 1), pow(10, 5) - 1);
    $sql = mysqli_query($koneksi, "SELECT * FROM t_pengembalian WHERE nomor_pgmbln = $nomorpgmbln");
    $cek = mysqli_num_rows($sql);
} while ($cek >= 1);

// Mengambil data POST
$idpmnjmn = $_POST['idpmnjmn'];
$idanggota = $_POST['idanggota'];
$iddp = $_POST['iddp'];
$idpengguna = $_POST['idpengguna'];
$ktrlmbtn = $_POST['keterlambatan']; // jumlah keterlambatan (hari)
$tglkmbl = $_POST['tanggalkembali']; // tanggal pengembalian
$kondisiBuku = $_POST['kondisiBuku'];
$jumlahdp = $_POST['jumlahdp'];

// Denda per hari
$dendaPerHari = 5000;

// Hitung total denda berdasarkan jumlah hari keterlambatan
$totalDenda = 0;
if (is_numeric($ktrlmbtn) && $ktrlmbtn > 0) {
    $totalDenda = $ktrlmbtn * $dendaPerHari;
}

// Tambahkan denda tambahan berdasarkan kondisi buku
if ($kondisiBuku == 'rusak') {
    $totalDenda += 50000; // Denda tambahan jika buku rusak
} 


// Debugging (opsional, hapus di produksi)
echo "Jumlah Keterlambatan (hari): " . $ktrlmbtn . "<br>";
echo "Tanggal Pengembalian: " . $tglkmbl . "<br>";
echo "Denda Keterlambatan: Rp " . number_format($totalDenda, 0, ',', '.') . "<br>";

// Cek jika tanggal pengembalian valid
if (strtotime($tglkmbl)) {
    // Query untuk memasukkan data pengembalian
    $insertQuery = "INSERT INTO t_pengembalian (id_pmnjmn, nomor_pgmbln, id_anggota, id_dp, id_pengguna, ktrlmbtn, kondisi, tgl_kmbl, denda) 
                    VALUES ('$idpmnjmn', '$nomorpgmbln', '$idanggota', '$iddp', '$idpengguna', '$ktrlmbtn', '$kondisiBuku', '$tglkmbl', '$totalDenda')";
    mysqli_query($koneksi, $insertQuery);

    // Update jumlah buku yang tersedia
    $jumlahdp = $jumlahdp + 1;
    mysqli_query($koneksi, "UPDATE t_datapustaka SET jumlah = $jumlahdp WHERE id_dp = $iddp");

    // Jika ada keterlambatan atau kondisi buku rusak/hilang, update denda anggota
    if ($totalDenda > 0) {
        mysqli_query($koneksi, "UPDATE t_dataanggota SET denda = '$totalDenda' WHERE NIP = '$idanggota'");
    }

    // Redirect ke halaman transaksi setelah proses selesai
    header("location:transaksi.php");
} else {
    // Tanggal pengembalian tidak valid
    echo "Tanggal yang dimasukkan tidak valid.";
}
?>
