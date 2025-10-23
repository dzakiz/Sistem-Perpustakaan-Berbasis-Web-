<?php
require "../../fpdf/fpdf.php";
$db = new PDO('mysql:host=localhost;dbname=db_simperpus', 'root', '');

/**
 *
 */
class myPDF extends FPDF
{
    function header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(276, 5, 'LAPORAN DATA TRANSAKSI', 0, 0, 'C');
        $this->Ln();
        $this->SetFont('Times', '', 12);
        $this->Cell(276, 10, 'Simperpus Sistem Manajemen Perpustakaan Kemhan Kuathan | Repost by Kemhan Kuathan', 0, 0, 'C');
        $this->Ln();
    }

    function footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function headerTablePeminjaman()
    {
        $this->SetFont('Times', 'B', 12);
        $this->Cell(10, 10, 'Tabel Peminjaman');
        $this->Ln();
        $this->SetFont('Times', 'B', 11);
        $this->Cell(10, 10, 'No', 1, 0, 'C');
        $this->Cell(24, 10, 'Tgl', 1, 0, 'C');
        $this->Cell(15, 10, 'ID', 1, 0, 'C');
        $this->Cell(60, 10, 'Nama Peminjam', 1, 0, 'C');
        $this->Cell(100, 10, 'Judul Pustaka', 1, 0, 'C');
        $this->Cell(45, 10, 'Status', 1, 0, 'C'); // Kolom Status Peminjaman
        $this->Ln();
    }

    function viewTablePeminjaman($db, $start_date, $end_date)
    {
        $total = 0;
        $nomor = 1;
        $this->SetFont('Times', '', 11);

        $stmt = $db->prepare('
        SELECT t_peminjaman.tgl_pjm, t_peminjaman.nomor_pmnjmn, t_peminjaman.id_pmnjmn, t_dataanggota.nama_anggota, t_datapustaka.judul_dp,
               CASE
                   WHEN t_pengembalian.id_pmnjmn IS NOT NULL THEN "Sudah Dikembalikan"
                   ELSE "Belum Dikembalikan"
               END AS status_peminjaman
        FROM t_peminjaman
        LEFT JOIN t_pengembalian
            ON t_peminjaman.id_pmnjmn = t_pengembalian.id_pmnjmn
        INNER JOIN t_dataanggota
            ON t_peminjaman.id_anggota = t_dataanggota.NIP
        INNER JOIN t_datapustaka
            ON t_peminjaman.id_dp = t_datapustaka.id_dp
        WHERE t_peminjaman.tgl_pjm BETWEEN :start_date AND :end_date
        ORDER BY t_peminjaman.tgl_pjm DESC');    
    
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();

        while ($data = $stmt->fetch(PDO::FETCH_OBJ)) {
            $tgl_pjm = date("d/m/y", strtotime($data->tgl_pjm));
            $this->Cell(10, 10, $nomor . '.', 1, 0, 'C');
            $this->Cell(24, 10, $tgl_pjm, 1, 0, 'C');
            $this->Cell(15, 10, $data->nomor_pmnjmn, 1, 0, 'C');
            $this->Cell(60, 10, $data->nama_anggota, 1, 0, 'L');
            $this->Cell(100, 10, $data->judul_dp, 1, 0, 'L');
            $this->Cell(45, 10, $data->status_peminjaman, 1, 0, 'C'); // Menampilkan status peminjaman
            $this->Ln();
            $total++;
            $nomor++;
        }

        $this->SetFont('Times', 'B', 11);
        $this->Cell(136, 10, 'Total Peminjaman', 1, 0, 'C');
        $this->Cell(118, 10, $total, 1, 0, 'C');
        $this->Ln();
    }

    function headerTablePengembalian()
    {
        $this->SetFont('Times', 'B', 12);
        $this->Cell(10, 10, 'Tabel Pengembalian');
        $this->Ln();
        $this->SetFont('Times', 'B', 11);
        $this->Cell(10, 10, 'No', 1, 0, 'C');
        $this->Cell(24, 10, 'Tgl', 1, 0, 'C');
        $this->Cell(15, 10, 'ID', 1, 0, 'C');
        $this->Cell(60, 10, 'Nama Peminjam', 1, 0, 'C');
        $this->Cell(100, 10, 'Judul Pustaka', 1, 0, 'C');
        $this->Cell(40, 10, 'Keterlambatan (hari)', 1, 0, 'C');
        $this->Cell(30, 10, 'Kondisi', 1, 0, 'C');
        $this->Ln();
    }

    function viewTablePengembalian($db, $start_date, $end_date)
    {
        $total = 0;
        $nomor = 1;
        $this->SetFont('Times', '', 11);

        $stmt = $db->prepare('
            SELECT t_pengembalian.tgl_kmbl, t_pengembalian.nomor_pgmbln, t_pengembalian.ktrlmbtn, t_pengembalian.kondisi, t_dataanggota.nama_anggota, t_datapustaka.judul_dp
            FROM t_pengembalian
            INNER JOIN t_dataanggota
                ON t_pengembalian.id_anggota = t_dataanggota.NIP
            INNER JOIN t_datapustaka
                ON t_pengembalian.id_dp = t_datapustaka.id_dp
            WHERE t_pengembalian.tgl_kmbl BETWEEN :start_date AND :end_date
            ORDER BY t_pengembalian.tgl_kmbl DESC');
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();

        while ($data = $stmt->fetch(PDO::FETCH_OBJ)) {
            $tgl_kmbl = date("d/m/y", strtotime($data->tgl_kmbl));
            $this->Cell(10, 10, $nomor . '.', 1, 0, 'C');
            $this->Cell(24, 10, $tgl_kmbl, 1, 0, 'C');
            $this->Cell(15, 10, $data->nomor_pgmbln, 1, 0, 'C');
            $this->Cell(60, 10, $data->nama_anggota, 1, 0, 'L');
            $this->Cell(100, 10, $data->judul_dp, 1, 0, 'L');
            $this->Cell(40, 10, $data->ktrlmbtn, 1, 0, 'R');
            $this->Cell(30, 10, $data->kondisi, 1, 0, 'R');
            $this->Ln();
            $total++;
            $nomor++;
        }

        $this->SetFont('Times', 'B', 11);
        $this->Cell(136, 10, 'Total Pengembalian', 1, 0, 'C');
        $this->Cell(143, 10, $total, 1, 0, 'C');
        $this->Ln();
    }
}

$start_date = $_GET['start_date'] ?? '2000-01-01';
$end_date = $_GET['end_date'] ?? date('Y-m-d');

$pdf = new myPDF();
$pdf->AliasNbPages();
$pdf->AddPage('L', 'A4', 0);
$pdf->Ln();
$pdf->headerTablePeminjaman();
$pdf->viewTablePeminjaman($db, $start_date, $end_date);
$pdf->AddPage('L', 'A4', 0);
$pdf->headerTablePengembalian();
$pdf->viewTablePengembalian($db, $start_date, $end_date);
$pdf->Output('', 'Laporan Data Transaksi.pdf');
?>
