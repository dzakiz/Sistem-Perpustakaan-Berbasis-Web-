<?php
include '../../koneksi.php';
session_start();

$today = date("Y-m-d"); // Format tanggal yang benar

if (isset($_POST['submitpengunjung'])) {
    $nip = mysqli_real_escape_string($koneksi, $_POST["nip"]);
    $namapengunjung = mysqli_real_escape_string($koneksi, $_POST['namapengunjung']);
    $keperluanpengunjung = mysqli_real_escape_string($koneksi, $_POST['keperluanpengunjung']);

    // **Cek apakah NIP sudah ada di t_datapengunjung**
    $cek_nip = mysqli_query($koneksi, "SELECT * FROM t_datapengunjung WHERE nip = '$nip' LIMIT 1");
    if (mysqli_num_rows($cek_nip) > 0) {
        header("location:pengunjung.php?pesan=tidakditemukan");
        exit();
    }

    // **Simpan ke database jika belum ada**
    mysqli_query($koneksi, "INSERT INTO t_datapengunjung (nama_pgnjng, nip, kprluan, tgl) VALUES ('$namapengunjung','$nip', '$keperluanpengunjung','$today')");

    // **Ambil ID pengunjung yang baru ditambahkan**
    $id_pgnjng = mysqli_insert_id($koneksi);

    // **Buat session login**
    $_SESSION['nip'] = $nip;
    $_SESSION['namapengunjung'] = $namapengunjung;
    $_SESSION['keperluanpengunjung'] = $keperluanpengunjung;
    $_SESSION['id_pgnjng'] = $id_pgnjng;
    $_SESSION['status'] = "login";

    header("location:/simtaka1/pages/caripustaka/caripustaka.php");
    exit();
} 

else if (isset($_POST['submitanggota'])) {
    $nomoranggota = mysqli_real_escape_string($koneksi, $_POST['nomoranggota']);
    $keperluanpengunjung = mysqli_real_escape_string($koneksi, $_POST['keperluanpengunjung']);

    // **Cek apakah anggota sudah ada di t_datapengunjung**
    $cek_nip = mysqli_query($koneksi, "SELECT * FROM t_datapengunjung WHERE nip = '$nomoranggota' LIMIT 1");
    if (mysqli_num_rows($cek_nip) > 0) {
        echo "<script>alert('Anda Sudah Isi Data, Silakan Masuk.'); window.location='masukpengunjung.php';</script>";
        exit();
    }

    // **Cek apakah NIP ada di t_dataanggota**
    $anggota = mysqli_query($koneksi, "SELECT * FROM t_dataanggota WHERE NIP = '$nomoranggota'");
    $cek = mysqli_num_rows($anggota);

    if ($cek > 0) {
        $dang = mysqli_fetch_assoc($anggota);
        $nama = $dang['nama_anggota']; // Menggunakan nama asli anggota
        $pekerjaan = "Anggota";

        // **Insert ke database**
        mysqli_query($koneksi, "INSERT INTO t_datapengunjung (nama_pgnjng, nip, pkrjaan, kprluan, tgl) VALUES ('$nama', '$nomoranggota', '$pekerjaan', '$keperluanpengunjung','$today')");

        // **Ambil ID pengunjung yang baru ditambahkan**
        $id_pgnjng = mysqli_insert_id($koneksi);

        // **Buat session login**
        $_SESSION['nip'] = $nomoranggota;
        $_SESSION['namapengunjung'] = $nama;
        $_SESSION['keperluanpengunjung'] = $keperluanpengunjung;
        $_SESSION['id_pgnjng'] = $id_pgnjng;
        $_SESSION['status'] = "login";

        header("location:/simtaka1/pages/caripustaka/caripustaka.php");
        exit();
    } else {
        header("location:pengunjung.php?pesan=tidakditemukan");
        exit();
    }
}
?>
