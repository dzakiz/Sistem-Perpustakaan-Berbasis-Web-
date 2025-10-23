<?php
require "../../fpdf/fpdf.php";
$db = new PDO('mysql:host=localhost;dbname=db_simperpus', 'root', '');

/**
 * Class untuk membuat PDF laporan pengunjung
 */
class myPDF extends FPDF
{
    function header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(276, 5, 'LAPORAN DATA PENGUNJUNG', 0, 0, 'C');
        $this->Ln();
        $this->SetFont('Times', '', 12);
        $this->Cell(276, 10, 'Sistem Manajemen Perpustakaan Kemhan Kuathan | Repost by Kemhan Kuathan', 0, 0, 'C');
        $this->Ln();
    }

    function footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function headerTable($start_date, $end_date)
    {
        $this->SetFont('Times', 'B', 12);
        $this->Cell(276, 10, "Periode: " . date("d/m/Y", strtotime($start_date)) . " - " . date("d/m/Y", strtotime($end_date)), 0, 1, 'C');
        $this->SetFont('Times', 'B', 11);
        $this->Cell(10, 10, '#', 1, 0, 'C');
        $this->Cell(50, 10, 'Nama Pengunjung', 1, 0, 'C');
        $this->Cell(45, 10, 'NIP', 1, 0, 'C');
        $this->Cell(42, 10, 'Keperluan', 1, 0, 'C');
        $this->Cell(115, 10, 'Judul', 1, 0, 'C');
        $this->Cell(20, 10, 'Tanggal', 1, 0, 'C');
        $this->Ln();
    }

    function viewTable($db, $start_date, $end_date)
    {
        $totalpustaka = 0;
        $nomor = 1;
        $this->SetFont('Times', '', 11);
    
        // Query berdasarkan tanggal yang dipilih
        $stmt = $db->prepare("SELECT * FROM t_datapengunjung WHERE tgl BETWEEN :start_date AND :end_date ORDER BY tgl DESC");
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();
    
        while ($data = $stmt->fetch(PDO::FETCH_OBJ)) {
            $tanggal = date("d/m/Y", strtotime($data->tgl));
            
                // Pisahkan judul berdasarkan newline dan hapus elemen kosong
        $judulList = array_filter(explode("\n", $data->judul_dp), 'strlen');

        // Format judul dengan nomor
        $formattedJudul = "";
        foreach (array_values($judulList) as $index => $judul) { // array_values untuk reset index
            $formattedJudul .= ($index + 1) . ". " . trim($judul) . "\n";
        }

    
            // Hitung tinggi baris berdasarkan jumlah judul
            $lineHeight = 6; // Tinggi setiap baris
            $judulCount = count($judulList);
            $rowHeight = max(10, $judulCount * $lineHeight); // Minimal 10px, lebih tinggi jika banyak judul
    
            // Simpan posisi awal untuk MultiCell
            $posX = $this->GetX();
            $posY = $this->GetY();
            
            // Cetak kolom normal
            $this->Cell(10, $rowHeight, $nomor . '.', 1, 0, 'C');
            $this->Cell(50, $rowHeight, $data->nama_pgnjng, 1, 0, 'L');
            $this->Cell(45, $rowHeight, $data->nip, 1, 0, 'L');
            $this->Cell(42, $rowHeight, $data->kprluan, 1, 0, 'L');
    
            // Cetak MultiCell untuk judul buku
            $this->SetX($posX + 147); // Geser ke posisi kolom "Judul"
            $this->MultiCell(115, $lineHeight, trim($formattedJudul), 1, 'L');
    
            // Kembali ke posisi awal untuk mencetak tanggal
            $this->SetXY($posX + 262, $posY);
            $this->Cell(20, $rowHeight, $tanggal, 1, 1, 'C');
            
            $totalpustaka++;
            $nomor++;
        }
    
        // Cetak total pengunjung
        $this->SetFont('Times', 'B', 11);
        $this->Cell(262, 10, 'Total Pengunjung', 1, 0, 'C');
        $this->Cell(20, 10, $totalpustaka, 1, 0, 'C');
        $this->Ln();
    }
    
    
}
// Ambil data tanggal dari parameter URL
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date("Y-m-d");
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date("Y-m-d");

$pdf = new myPDF();
$pdf->AliasNbPages();
$pdf->AddPage('L', 'A4', 0);
$pdf->Ln();
$pdf->headerTable($start_date, $end_date);
$pdf->viewTable($db, $start_date, $end_date);
$pdf->Output('', 'Laporan Data Pengunjung.pdf');
?>
