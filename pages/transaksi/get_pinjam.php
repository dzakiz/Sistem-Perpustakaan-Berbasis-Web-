<?php
include '../../koneksi.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$query = "SELECT nomor_pmnjmn AS id, id_anggota AS value 
          FROM t_peminjaman 
          WHERE nomor_pmnjmn LIKE '%$search%' OR id_anggota LIKE '%$search%' 
          LIMIT 50";

$result = mysqli_query($koneksi, $query);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
