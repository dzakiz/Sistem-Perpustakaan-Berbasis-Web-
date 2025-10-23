<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
}
include '../../koneksi.php';

// Ambil data dari form
$id = $_POST['id'];
$juduldp = $_POST['juduldp'];
$kategori = $_POST['kategori'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];
$isbn = $_POST['isbn'];
$klasifikasi = $_POST['klasifikasi'];
$jumlah = $_POST['jumlah'];

// Ambil nama file dan cover sebelumnya dari database
$result = mysqli_query($koneksi, "SELECT filebuku, cover FROM t_datapustaka WHERE id_dp = $id");
$row = mysqli_fetch_assoc($result);
$oldFileName = $row['filebuku'];
$oldCoverName = $row['cover'];

// Cek apakah file buku diunggah
if (isset($_FILES['filebuku']) && $_FILES['filebuku']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['filebuku']['tmp_name'];
    $fileName = $_FILES['filebuku']['name'];

    // Bandingkan nama file baru dengan nama file sebelumnya
    if ($fileName === $oldFileName) {
        echo 'Nama file buku yang diunggah sama dengan nama file sebelumnya. Tidak ada perubahan yang dilakukan untuk file buku.';
    } else {
        $uploadFileDir = '../../uploads/';
        $newFileName = time() . '_' . $fileName; // Menambahkan timestamp agar unik
        $dest_path = $uploadFileDir . $newFileName;

        // Pindahkan file ke direktori yang ditentukan
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            // Update nama file buku
            mysqli_query($koneksi, "UPDATE t_datapustaka SET filebuku = '$newFileName' WHERE id_dp = $id");
        } else {
            echo 'File buku gagal diunggah, mohon coba lagi.';
            exit;
        }
    }
}

// Cek apakah file cover diunggah
if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
    $coverTmpPath = $_FILES['cover']['tmp_name'];
    $coverName = $_FILES['cover']['name'];

    // Bandingkan nama cover baru dengan nama cover sebelumnya
    if ($coverName === $oldCoverName) {
        echo 'Nama file cover yang diunggah sama dengan nama file sebelumnya. Tidak ada perubahan yang dilakukan untuk cover.';
    } else {
        $coverUploadDir = '../../uploads/covers/';
        $newCoverName = time() . '_' . $coverName; // Menambahkan timestamp agar unik
        $coverDestPath = $coverUploadDir . $newCoverName;

        // Pindahkan file cover ke direktori yang ditentukan
        if (move_uploaded_file($coverTmpPath, $coverDestPath)) {
            // Update nama cover
            mysqli_query($koneksi, "UPDATE t_datapustaka SET cover = '$newCoverName' WHERE id_dp = $id");
        } else {
            echo 'File cover gagal diunggah, mohon coba lagi.';
            exit;
        }
    }
}

// Update data pustaka tanpa mengubah file jika tidak ada file yang diunggah
mysqli_query($koneksi, "UPDATE t_datapustaka SET judul_dp = '$juduldp', kategori = '$kategori', pengarang = '$pengarang', penerbit = '$penerbit', tahun = '$tahun', isbn = '$isbn', klasifikasi = '$klasifikasi', jumlah = '$jumlah' WHERE id_dp = $id");

// Redirect ke halaman data pustaka setelah update
header("location:datapustaka.php");
?>
