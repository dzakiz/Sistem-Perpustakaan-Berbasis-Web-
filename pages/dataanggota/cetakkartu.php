<?php
require "../../fpdf/fpdf.php";

$db = new PDO('mysql:host=localhost;dbname=db_simperpus', 'root', '');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $db->prepare("SELECT * FROM t_dataanggota WHERE NIP = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $anggota = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($anggota) {
        // Ukuran kartu ID (85mm x 55mm)
        $pdf = new FPDF('L', 'mm', array(95, 75));
        $pdf->AddPage();

        // Header Hijau
        $pdf->SetFillColor(0, 102, 204); // Warna hijau
        $pdf->Rect(0, 0, 95, 15, 'F'); // Kotak hijau di atas
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(255, 255, 255); // Teks putih
           // Barcode NIP
           $barcodeFile = 'logokemhan.png'; // File barcode
           $pdf->Image($barcodeFile, 3, 1, 0, 13); // Posisi barcode   
        $pdf->SetY(3); // Naikkan posisi header
        $pdf->Cell(85, 2, 'KARTU ANGGOTA PERPUSTAKAAN', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(85, 13, 'Perpustakaan Ditjen Kuathan Kemhan RI', 0, 1, 'C');

        // Isi Data
        $pdf->SetTextColor(0, 0, 0); // Teks hitam
        $pdf->SetFont('Arial', '', 9);

        // NIP
        $pdf->Cell(25, 4, 'NIP', 0, 0);
        $pdf->Cell(55, 4, ': ' . $anggota['NIP'], 0, 1);

        // Nama
        $pdf->Cell(25, 4, 'Nama', 0, 0);
        $pdf->Cell(55, 4, ': ' . $anggota['nama_anggota'], 0, 1);

        // Satker
        $pdf->Cell(25, 4, 'Satker', 0, 0);
        $pdf->Cell(55, 4, ': ' . $anggota['satker'], 0, 1);

        // Alamat (gunakan MultiCell agar teks panjang tidak keluar dari halaman)
        $pdf->Cell(25, 4, 'Alamat', 0, 0);
        $pdf->MultiCell(55, 4, ': ' . $anggota['alamat'], 0);

        // Telepon
        $pdf->Cell(25, 4, 'Telepon', 0, 0);
        $pdf->Cell(55, 4, ': ' . $anggota['telp'], 0, 1);

        // Barcode NIP
        $barcodeFile = 'barcode.png'; // File barcode
        $pdf->Image($barcodeFile, 10, 44, 40, 13); // Posisi barcode

        // Tanda Tangan
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetXY(55, 38); // Posisi tanggal
        $pdf->Cell(30, 4, 'Jakarta, ' . date('d F Y'), 0, 1, 'C');
        $pdf->SetXY(55, 41); // Posisi jabatan
        $pdf->Cell(30, 4, 'Kepala Perpustakaan', 0, 1, 'C');
        $pdf->Image('ttdkapus.png', 60, 43, 15, 10); // Posisi tanda tangan

                // Nama Kepala Perpus (menimpa tanda tangan)
        $pdf->SetXY(55, 50); // Posisi nama kepala perpus (Y = 52, sedikit di bawah tanda tangan)
        $pdf->Cell(30, 4, 'Agustina', 0, 1, 'C');


        // Output PDF
        $pdf->Output('', 'Kartu_Anggota.pdf');
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "ID tidak ditemukan.";
}
?>