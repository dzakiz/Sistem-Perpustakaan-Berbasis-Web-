<?php
require "../../fpdf/fpdf.php";
$db = new PDO('mysql:host=localhost;dbname=db_simperpus', 'root', '');

/**
 * Class untuk membuat PDF laporan gabungan admin & pengunjung
 */
class myPDF extends FPDF
{
    function header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(190, 5, 'LAPORAN DATA ADMIN & PENGUNJUNG PERPUSTAKAAN', 0, 1, 'C');
        $this->Ln(5);
        $this->SetFont('Times', '', 12);
        $this->Cell(190, 10, 'Sistem Manajemen Perpustakaan Kemhan Kuathan', 0, 1, 'C');
        $this->Ln(5);
    }

    function footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function headerTable()
    {
        $this->SetFont('Times', 'B', 12);
        $this->Cell(190, 10, 'Tabel Data Admin & Pengunjung', 0, 1, 'C');
        $this->SetFont('Times', 'B', 11);
        $this->Cell(10, 10, 'No', 1, 0, 'C');
        $this->Cell(60, 10, 'Nama', 1, 0, 'C');
        $this->Cell(40, 10, 'Username', 1, 0, 'C');
        $this->Cell(40, 10, 'NIP', 1, 0, 'C');
        $this->Cell(40, 10, 'Level', 1, 0, 'C');
        $this->Ln();
    }

    function viewTable($db)
    {
        $nomor = 1;
        $this->SetFont('Times', '', 11);

        // Ambil data admin
        $stmtAdmin = $db->query('SELECT nama_pengguna AS nama, username, nip, level FROM t_datapengguna');
        while ($data = $stmtAdmin->fetch(PDO::FETCH_OBJ)) {
            // Ubah level menjadi teks yang sesuai
            $level = ($data->level == 1) ? 'Kepala Perpustakaan' : 'Admin Perpustakaan';

            $this->Cell(10, 10, $nomor . '.', 1, 0, 'C');
            $this->Cell(60, 10, $data->nama, 1, 0, 'L');
            $this->Cell(40, 10, $data->username, 1, 0, 'L');
            $this->Cell(40, 10, $data->nip, 1, 0, 'L');
            $this->Cell(40, 10, $level, 1, 0, 'C');
            $this->Ln();
            $nomor++;
        }

        // Ambil data pengunjung
        $stmtPengunjung = $db->query('SELECT nama_pgnjng AS nama, nip FROM t_datapengunjung');
        while ($data = $stmtPengunjung->fetch(PDO::FETCH_OBJ)) {
            $this->Cell(10, 10, $nomor . '.', 1, 0, 'C');
            $this->Cell(60, 10, $data->nama, 1, 0, 'L');
            $this->Cell(40, 10, $data->nama, 1, 0, 'L'); // Username diisi dengan nama
            $this->Cell(40, 10, $data->nip, 1, 0, 'L');
            $this->Cell(40, 10, 'Pengunjung', 1, 0, 'C');
            $this->Ln();
            $nomor++;
        }
    }
}

$pdf = new myPDF();
$pdf->AliasNbPages();
$pdf->AddPage('P', 'A4', 0);
$pdf->Ln();
$pdf->headerTable();
$pdf->viewTable($db);
$pdf->Output('', 'Laporan Data Admin dan Pengunjung.pdf');
?>
