<?php
include '../../koneksi.php';

$query = "SELECT NIP, nama_anggota FROM t_dataanggota LIMIT 50"; // Tidak butuh parameter search
$result = mysqli_query($koneksi, $query);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = ['id' => $row['NIP'], 'value' => $row['nama_anggota']];
}

echo json_encode($data);
?>
