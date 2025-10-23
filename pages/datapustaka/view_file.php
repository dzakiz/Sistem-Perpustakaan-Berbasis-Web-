<?php
// Pastikan koneksi ke database sudah dilakukan di sini
// include('koneksi.php'); // Uncomment jika koneksi dilakukan di file lain

if (isset($_GET['id_dp'])) {
    $id_dp = $_GET['id_dp'];
    
    // Ambil filebuku dari database berdasarkan id_dp
    $query = mysqli_query($koneksi, "SELECT filebuku FROM t_datapustaka WHERE id_dp = '$id_dp'");
    $data = mysqli_fetch_assoc($query);
    
    if ($data) {
        $filebuku = $data['filebuku'];
        
        // Cek apakah file ada
        if (file_exists($filebuku)) {
            // Set header untuk mendownload file
            header('Content-Description: File Transfer');
            header('Content-Type: application/pdf'); // Sesuaikan dengan tipe file Anda
            header('Content-Disposition: inline; filename="' . basename($filebuku) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filebuku));
            readfile($filebuku);
            exit;
        } else {
            echo "File tidak ditemukan.";
        }
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "ID tidak valid.";
}
?>
