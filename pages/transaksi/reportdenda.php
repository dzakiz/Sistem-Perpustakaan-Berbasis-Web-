<?php
require "../../fpdf/fpdf.php";
$db = new PDO('mysql:host=localhost;dbname=db_simperpus', 'root', '');

/**
 * Kelas untuk membuat laporan PDF
 */
class myPDF extends FPDF
{
    function header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(276, 5, 'LAPORAN DENDA', 0, 0, 'C');
        $this->Ln();
        $this->SetFont('Times', '', 12);
        $this->Cell(276, 10, 'Simperpus Sistem Manajemen Perpustakaan Kemhan Kuathan', 0, 0, 'C');
        $this->Ln();
    }

    function footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function headerTableDenda()
    {
        $this->SetX(30); // Geser tabel ke kanan sejauh 30 unit
        $this->SetFont('Times', 'B', 12);
        $this->Cell(10, 10, 'Tabel Denda');
        $this->Ln();
        $this->SetX(30);
        $this->SetFont('Times', 'B', 11);
        $this->Cell(10, 10, 'No', 1, 0, 'C');
        $this->Cell(24, 10, 'Tgl', 1, 0, 'C');
        $this->Cell(15, 10, 'ID', 1, 0, 'C');
        $this->Cell(60, 10, 'Nama Peminjam', 1, 0, 'C');
        $this->Cell(40, 10, 'Keterlambatan (hari)', 1, 0, 'C');
        $this->Cell(40, 10, 'Kondisi', 1, 0, 'C');
        $this->Cell(30, 10, 'Denda (Rp)', 1, 0, 'C');
        $this->Ln();
    }

    function viewTableDenda($db, $start_date, $end_date)
    {
        $total_denda = 0;
        $nomor = 1;
        $this->SetFont('Times', '', 11);

        $stmt = $db->prepare('
            SELECT t_pengembalian.tgl_kmbl, t_pengembalian.nomor_pgmbln, t_pengembalian.ktrlmbtn, t_pengembalian.kondisi, t_dataanggota.nama_anggota
            FROM t_pengembalian
            INNER JOIN t_dataanggota
                ON t_pengembalian.id_anggota = t_dataanggota.NIP
            WHERE (t_pengembalian.ktrlmbtn > 0 OR t_pengembalian.kondisi = "rusak")
            AND t_pengembalian.tgl_kmbl BETWEEN :start_date AND :end_date
            ORDER BY t_pengembalian.tgl_kmbl DESC
        ');

        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();

        while ($data = $stmt->fetch(PDO::FETCH_OBJ)) {
            // Perhitungan denda
            $denda_keterlambatan = $data->ktrlmbtn * 5000;
            $denda_kondisi = ($data->kondisi == 'rusak') ? 50000 : 0;
            $total_denda_item = $denda_keterlambatan + $denda_kondisi;

            $tgl_kmbl = date("d/m/y", strtotime($data->tgl_kmbl));
            $this->SetX(30); // Geser baris tabel ke kanan sejauh 30 unit
            $this->Cell(10, 10, $nomor . '.', 1, 0, 'C');
            $this->Cell(24, 10, $tgl_kmbl, 1, 0, 'C');
            $this->Cell(15, 10, $data->nomor_pgmbln, 1, 0, 'C');
            $this->Cell(60, 10, $data->nama_anggota, 1, 0, 'L');
            $this->Cell(40, 10, $data->ktrlmbtn, 1, 0, 'C');
            $this->Cell(40, 10, ucfirst($data->kondisi), 1, 0, 'C');
            $this->Cell(30, 10, number_format($total_denda_item, 0, ',', '.'), 1, 0, 'R');
            $this->Ln();

            $total_denda += $total_denda_item;
            $nomor++;
        }

        // Menampilkan total denda di bawah tabel
        $this->SetFont('Times', 'B', 11);
        $this->SetX(30); // Geser baris tabel ke kanan sejauh 30 unit
        $this->Cell(189, 10, 'Total Denda', 1, 0, 'C');
        $this->Cell(30, 10, number_format($total_denda, 0, ',', '.'), 1, 0, 'R');
        $this->Ln();
    }
}

$start_date = isset($_POST['start-date']) ? $_POST['start-date'] : '2000-01-01';
$end_date = isset($_POST['end-date']) ? $_POST['end-date'] : date('Y-m-d');


$pdf = new myPDF();
$pdf->AliasNbPages();
$pdf->AddPage('L', 'A4', 0);
$pdf->Ln();
$pdf->headerTableDenda();
$pdf->viewTableDenda($db, $start_date, $end_date);
$pdf->Output('', 'Laporan Denda.pdf');
?>
