<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../login/login.php");
    exit;
}
include '../../koneksi.php'; // Sesuaikan dengan file koneksi Anda

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];

    if ($action === 'bayar') {
        // Bayar denda: Ubah denda dan keterlambatan menjadi 0
        $query = "UPDATE t_pengembalian SET denda = 0 WHERE id_pgmbln = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Denda berhasil dibayar.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal membayar denda.']);
        }
    } elseif ($action === 'batal') {
        // Ambil data pengembalian dan peminjaman untuk menghitung keterlambatan
        $query = "SELECT p.tgl_kmbl AS tgl_kembali_peminjaman, 
                         g.tgl_kmbl AS tgl_kembali_pengembalian, 
                         g.kondisi 
                  FROM t_peminjaman p
                  JOIN t_pengembalian g ON p.id_pmnjmn = g.id_pmnjmn
                  WHERE g.id_pgmbln = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->bind_result($tgl_kembali_peminjaman, $tgl_kembali_pengembalian, $kondisi);
        $stmt->fetch();
        $stmt->close();

        // Hitung keterlambatan (dalam hari) dan denda
        $late_days = max(0, (strtotime($tgl_kembali_pengembalian) - strtotime($tgl_kembali_peminjaman)) / (60 * 60 * 24));
        $denda = $late_days * 5000; // Denda Rp 5000 per hari keterlambatan

        // Tambahkan denda jika buku rusak
        if ($kondisi === 'rusak') {
            $denda += 50000; // Denda tambahan Rp 50.000 untuk buku rusak
        }

        // Update kembali denda dan keterlambatan di t_pengembalian
        $query = "UPDATE t_pengembalian SET denda = ?, ktrlmbtn = ? WHERE id_pgmbln = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param('iii', $denda, $late_days, $id);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Pembayaran denda dibatalkan, dan data diperbarui.', 'denda' => $denda, 'keterlambatan' => $late_days]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal membatalkan pembayaran denda.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode request tidak valid.']);
}
?>
