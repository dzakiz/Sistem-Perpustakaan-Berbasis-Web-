<?php
// Menyertakan file koneksi ke database
include '../../koneksi.php';

// Menangani parameter pencarian jika ada
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Mengamankan input pencarian untuk mencegah SQL injection
$search = mysqli_real_escape_string($koneksi, $search);

// Query SQL untuk mengambil data pustaka berdasarkan pencarian judul pustaka
$query = "SELECT id_dp, judul_dp FROM t_datapustaka WHERE judul_dp LIKE '%$search%' OR id_dp LIKE '%$search%' LIMIT 50"; // Menambahkan pencarian berdasarkan id_dp juga

// Menjalankan query ke database
$result = mysqli_query($koneksi, $query);

// Membuat array untuk menampung data yang akan dikirimkan sebagai respon
$data = [];

// Memeriksa jika query berhasil
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Hanya mengirim id_dp
        $data[] = ['id' => $row['id_dp'], 'value' => $row['judul_dp']];
    }
} else {
    // Menangani jika query gagal
    $data = ['error' => 'Query gagal: ' . mysqli_error($koneksi)];
}

// Mengatur header untuk CORS jika dibutuhkan
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Menyampaikan hasil query dalam format JSON
echo json_encode($data);
?>
