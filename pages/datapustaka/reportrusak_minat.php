<?php
require "../../fpdf/fpdf.php";
$db = new PDO('mysql:host=localhost;dbname=db_simperpus', 'root', '');

// Kelas PDF
class myPDF extends FPDF
{
    function header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(276, 5, 'LAPORAN DATA PUSTAKA', 0, 0, 'C');
        $this->Ln();
        $this->SetFont('Times', '', 12);
        $this->Cell(276, 10, 'Simperpus - Sistem Manajemen Perpustakaan Kemhan Kuathan', 0, 0, 'C');
        $this->Ln(10);
    }

    function footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function headerTableBukuRusak()
    {
        $this->SetFont('Times', 'B', 12);
        $this->Cell(10, 10, 'Tabel Buku Rusak');
        $this->Ln();
        $this->SetFont('Times', 'B', 11);
        $this->Cell(15, 10, 'ID', 1, 0, 'C');
        $this->Cell(100, 10, 'Judul', 1, 0, 'C');
        $this->Cell(80, 10, 'Penerbit', 1, 0, 'C');
        $this->Cell(35, 10, 'ISBN', 1, 0, 'C');
        $this->Cell(40, 10, 'Kondisi', 1, 0, 'C');
        $this->Ln();
    }

    function viewTableBukuRusak($db)
    {
        $stmt = $db->prepare('SELECT d.id_dp, d.judul_dp, d.penerbit, d.isbn, p.kondisi 
            FROM t_pengembalian p 
            INNER JOIN t_datapustaka d ON p.id_dp = d.id_dp 
            WHERE p.kondisi = "Rusak"');
        $stmt->execute();

        $this->SetFont('Times', '', 11);
        $totalRusak = 0;
        while ($data = $stmt->fetch(PDO::FETCH_OBJ)) {
            $this->Cell(15, 10, $data->id_dp, 1, 0, 'C');
            $this->Cell(100, 10, $data->judul_dp, 1, 0, 'L');
            $this->Cell(80, 10, $data->penerbit, 1, 0, 'L');
            $this->Cell(35, 10, $data->isbn, 1, 0, 'L');
            $this->Cell(40, 10, $data->kondisi, 1, 0, 'C');
            $this->Ln();
            $totalRusak++;
        }

        $this->SetFont('Times', 'B', 11);
        $this->Cell(230, 10, 'Total Buku Rusak', 1, 0, 'C');
        $this->Cell(40, 10, $totalRusak, 1, 0, 'C');
        $this->Ln();
    }

    function headerTableBukuPopuler()
    {
        $this->SetFont('Times', 'B', 12);
        $this->Cell(10, 10, 'Tabel Buku Paling Banyak Dipinjam');
        $this->Ln();
        $this->SetFont('Times', 'B', 11);
        $this->Cell(15, 10, 'ID', 1, 0, 'C');
        $this->Cell(100, 10, 'Judul', 1, 0, 'C');
        $this->Cell(80, 10, 'Penerbit', 1, 0, 'C');
        $this->Cell(35, 10, 'ISBN', 1, 0, 'C');
        $this->Cell(30, 10, 'Jumlah', 1, 0, 'C');
        $this->Ln();
    }



    
    function viewTableBukuPopuler($db)
    {
        $stmt = $db->prepare('SELECT d.id_dp, d.judul_dp, d.penerbit, d.isbn, COUNT(p.id_dp) as jumlah_peminjaman 
            FROM t_peminjaman p 
            INNER JOIN t_datapustaka d ON p.id_dp = d.id_dp 
            GROUP BY d.id_dp 
            ORDER BY jumlah_peminjaman DESC');
        $stmt->execute();
    
        $this->SetFont('Times', '', 11);
        $totalBukuUnik = 0;
        $bukuTerpopuler = '';
        $idBukuTerpopuler = '';
        $jumlahPeminjamanTertinggi = 0;
        $dataBuku = [];
    
        while ($data = $stmt->fetch(PDO::FETCH_OBJ)) {
            $this->Cell(15, 10, $data->id_dp, 1, 0, 'C');
            $this->Cell(100, 10, $data->judul_dp, 1, 0, 'L');
            $this->Cell(80, 10, $data->penerbit, 1, 0, 'L');
            $this->Cell(35, 10, $data->isbn, 1, 0, 'L');
            $this->Cell(30, 10, $data->jumlah_peminjaman, 1, 0, 'C');
            $this->Ln();
            $totalBukuUnik++;
            $dataBuku[$data->judul_dp] = $data->jumlah_peminjaman;
               // Menyimpan buku yang paling banyak dipinjam
        if ($data->jumlah_peminjaman > $jumlahPeminjamanTertinggi) {
            $jumlahPeminjamanTertinggi = $data->jumlah_peminjaman;
            $bukuTerpopuler = $data->judul_dp;
            $idBukuTerpopuler = $data->id_dp;
        }
        }
            // Menampilkan total buku unik yang dipinjam
            $this->SetFont('Times', 'B', 11);
            $this->Cell(230, 10, 'Total Buku yang Dipinjam', 1, 0, 'C');
            $this->Cell(30, 10, $totalBukuUnik, 1, 0, 'C');
            $this->Ln();

            // Menampilkan buku yang paling banyak dipinjam
            if ($bukuTerpopuler) {
                $this->Cell(230, 10, 'Buku Paling Banyak Dipinjam (' . $bukuTerpopuler . ')', 1, 0, 'C');
                $this->Cell(30, 10, '(ID : ' . $idBukuTerpopuler. ')', 1, 0, 'C');
                $this->Ln();
            }
        $this->createBarChart($dataBuku);
    }

    function createBarChart($data)
    {
        $width = 500;
        $height = 300;
        $image = imagecreate($width, $height);
    
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        $blue = imagecolorallocate($image, 0, 102, 204);
    
        imagefilledrectangle($image, 0, 0, $width, $height, $white);
    
        imageline($image, 50, 250, 450, 250, $black);
        imageline($image, 50, 50, 50, 250, $black);
    
        $barWidth = 40;
        $spacing = 15;
        $maxValue = max($data);
        $x = 70;

        foreach ($data as $judul => $jumlah) {
            $barHeight = ($jumlah / $maxValue) * 180;
            imagefilledrectangle($image, $x, 250 - $barHeight, $x + $barWidth, 250, $blue);
            imagestring($image, 3, $x + 10, 250 - $barHeight - 15, $jumlah, $black);
            $shortTitle = substr($judul, 0, 10) . '...';
            imagestringup($image, 2, $x + 10, 270, $shortTitle, $black);
            $x += $barWidth + $spacing;
        }

        imagepng($image, "chart.png");
        imagedestroy($image);
    }
}

$pdf = new myPDF();
$pdf->AliasNbPages();
$pdf->AddPage('L', 'A4', 0);
$pdf->headerTableBukuRusak();
$pdf->viewTableBukuRusak($db);
$pdf->AddPage('L', 'A4', 0);
$pdf->headerTableBukuPopuler();
$pdf->viewTableBukuPopuler($db);
$pdf->AddPage('L', 'A4', 0); // Halaman baru untuk grafik
$pdf->Image('chart.png', 60, 50, 180, 120);
$pdf->Output('', 'Laporan Buku.pdf');
?>
