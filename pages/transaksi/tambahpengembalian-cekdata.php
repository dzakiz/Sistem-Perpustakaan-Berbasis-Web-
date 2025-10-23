<?php
session_start();

// Cek apakah pengguna sudah login
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
    exit;
}

include '../../koneksi.php';

// Ambil input dari form dan sanitasi untuk mencegah SQL Injection
$input = isset($_POST['nomorpeminjaman']) ? mysqli_real_escape_string($koneksi, $_POST['nomorpeminjaman']) : '';
$kondisiBuku = isset($_POST['kondisibuku']) ? mysqli_real_escape_string($koneksi, $_POST['kondisibuku']) : '';

// Pisahkan input nomor peminjaman jika dalam format "nomor_pmnjmn - id_anggota"
$parts = explode(' - ', $input);
$nomor_pmnjmn = isset($parts[0]) ? $parts[0] : ''; // Ambil hanya nomor_pmnjmn

// Pastikan nomor peminjaman dan kondisi buku tidak kosong
if (empty($nomor_pmnjmn) || empty($kondisiBuku)) {
    header("location:tambahpengembalian.php?pesan=input_invalid");
    exit;
}

// Cek apakah nomor peminjaman ada di database
$peminjaman = mysqli_query($koneksi, "SELECT * FROM t_peminjaman WHERE nomor_pmnjmn = '$nomor_pmnjmn'");
if (mysqli_num_rows($peminjaman) > 0) {
    // Nomor peminjaman ditemukan, simpan ke session
    $_SESSION['nomorpeminjaman'] = $nomor_pmnjmn;
    $_SESSION['kondisibuku'] = $kondisiBuku; // Simpan kondisi buku di session

    // Redirect ke halaman verifikasi
    header("location:tambahpengembalian-verifikasi.php");
    exit;
} else {
    // Jika tidak ditemukan, beri pesan error
    header("location:tambahpengembalian.php?pesan=tidakditemukan");
    exit;
}
?>
