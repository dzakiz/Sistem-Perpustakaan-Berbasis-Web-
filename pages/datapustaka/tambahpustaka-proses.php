<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
    exit;
}

include '../../koneksi.php';

// Mendapatkan data dari form
$juduldp = $_POST['juduldp'];
$kategori = $_POST['kategori'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];
$isbn = $_POST['isbn'];
$klasifikasi = $_POST['klasifikasi'];
$jumlah = $_POST['jumlah'];

// Cek apakah file buku diunggah
if (isset($_FILES['filebuku']) && $_FILES['filebuku']['error'] === UPLOAD_ERR_OK) {
    $fileBuku = $_FILES['filebuku'];
    $fileBukuName = $fileBuku['name'];
    $fileBukuTmpName = $fileBuku['tmp_name'];
    $uploadDir = "../../uploads/";
    $fileBukuPath = $uploadDir . basename($fileBukuName);
    
    // Validasi tipe file
    $fileBukuType = pathinfo($fileBukuPath, PATHINFO_EXTENSION);
    $allowedTypesBuku = ['pdf'];

    if (in_array(strtolower($fileBukuType), $allowedTypesBuku)) {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($fileBukuTmpName, $fileBukuPath)) {
            $fileBukuStored = basename($fileBukuName);
        } else {
            echo "Terjadi kesalahan saat mengunggah file buku.";
            exit;
        }
    } else {
        echo "Tipe file buku yang diunggah tidak valid. Hanya PDF yang diperbolehkan.";
        exit;
    }
} 
// Cek apakah file cover diunggah
if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
    $cover = $_FILES['cover'];
    $coverName = $cover['name'];
    $coverTmpName = $cover['tmp_name'];
    $coverUploadDir = "../../uploads/covers/"; // Direktorinya untuk cover
    $coverPath = $coverUploadDir . basename($coverName);
    
    // Validasi tipe file
    $coverType = pathinfo($coverPath, PATHINFO_EXTENSION);
    $allowedTypesCover = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array(strtolower($coverType), $allowedTypesCover)) {
        if (!is_dir($coverUploadDir)) {
            mkdir($coverUploadDir, 0777, true);
        }

        if (move_uploaded_file($coverTmpName, $coverPath)) {
            $coverStored = basename($coverName);
        } else {
            echo "Terjadi kesalahan saat mengunggah cover.";
            exit;
        }
    } else {
        echo "Tipe file cover yang diunggah tidak valid. Hanya JPG, JPEG, PNG, GIF yang diperbolehkan.";
        exit;
    }
}
// Menyimpan data ke database
$sql = "INSERT INTO t_datapustaka (judul_dp, kategori, pengarang, penerbit, tahun, isbn, klasifikasi, jumlah, filebuku, cover) 
        VALUES ('$juduldp', '$kategori', '$pengarang', '$penerbit', '$tahun', '$isbn', '$klasifikasi', '$jumlah', '$fileBukuStored', '$coverStored')";

if (mysqli_query($koneksi, $sql)) {
    header("location:datapustaka.php");
} else {
    echo "Error saat menyimpan ke database: " . mysqli_error($koneksi);
}
?>
