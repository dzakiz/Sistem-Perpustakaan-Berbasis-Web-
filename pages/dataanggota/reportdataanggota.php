<?php
  require "../../fpdf/fpdf.php";
  $db = new PDO('mysql:host=localhost;dbname=db_simperpus','root','');

  /**
   *
   */
  class myPDF extends FPDF
  {
    function header(){
      // $this->Image('logo.png', 10, 6,-200);
      $this->SetFont('Arial', 'B', 14);
      $this->Cell(276, 5, 'LAPORAN DATA ANGGOTA', 0, 0, 'C');
      $this->Ln();
      $this->SetFont('Times', '', 12);
      $this->Cell(276, 10, 'Sistem Manajemen Perpustakaan Kemhan Kuathan | Repost by Kemhan Kuathan', 0, 0, 'C');
      $this->Ln();
    }
    function footer(){
      $this->SetY(-15);
      $this->SetFont('Arial', '', 8);
      $this->Cell(0, 10, 'Halaman '.$this->PageNo().'/{nb}', 0, 0, 'C');
    }
    function headerTable(){
      $today = date("d/m/Y");
      $this->SetFont('Times', 'B', 12);
      $this->Cell(10, 10, 'Tabel Anggota ');
      $this->Ln();
      $this->SetFont('Times', 'B', 11);
      $this->Cell(10, 10, 'No', 1, 0, 'C');
      $this->Cell(50, 10, 'NIP', 1, 0, 'C');
      $this->Cell(140, 10, 'Nama Anggota', 1, 0, 'C');
      $this->Cell(50, 10, 'Telepon', 1, 0, 'C');
      $this->Cell(27, 10, 'Denda', 1, 0, 'C');
      $this->Ln();
    }
    function viewTable($db){
      $totalpustaka = 0;
      $totalDenda = 0; // Variabel untuk menghitung total denda
      $nomor = 1;
      $this->SetFont('Times', '', 11);
   
      // Query data anggota dan denda dari tabel t_pengembalian
      $stmt = $db->query(
         'SELECT 
            t_dataanggota.NIP,
            t_dataanggota.nama_anggota,
            t_dataanggota.telp,
            IFNULL(SUM(t_pengembalian.denda), 0) AS total_denda
          FROM t_dataanggota
          LEFT JOIN t_pengembalian
          ON t_dataanggota.NIP = t_pengembalian.id_anggota
          GROUP BY t_dataanggota.NIP, t_dataanggota.nama_anggota, t_dataanggota.telp'
      );
   
      while ($data = $stmt->fetch(PDO::FETCH_OBJ)) {
         $denda = $data->total_denda > 0 ? ' Rp'. number_format($data->total_denda, 2, ',', '.')  : "Tidak ada denda";
   
         // Tampilkan data
         $this->Cell(10, 10, $nomor.'.', 1, 0, 'C');
         $this->Cell(50, 10, $data->NIP, 1, 0, 'C');
         $this->Cell(140, 10, $data->nama_anggota, 1, 0, 'L');
         $this->Cell(50, 10, $data->telp, 1, 0, 'L');
         $this->Cell(27, 10, $denda, 1, 0, 'L');
         $this->Ln();
   
         $totalDenda += $data->total_denda; // Tambahkan denda ke total
         $totalpustaka++;
         $nomor++;
      }
   
      // Total jumlah anggota
      $this->SetFont('Times', 'B', 11);
      $this->Cell(250, 10, 'Total Anggota', 1, 0, 'C');
      $this->Cell(27, 10, $totalpustaka, 1, 0, 'C');
      $this->Ln();
   
      // Total denda seluruh anggota
      $this->Cell(250, 10, 'Total Denda (Rp)', 1, 0, 'C');
      $this->Cell(27, 10, ' Rp'.number_format($totalDenda, 2, ',', '.') , 1, 0, 'C');
      $this->Ln();
   }
   

  }

  $pdf = new myPDF();
  $pdf->AliasNbPages();
  $pdf->AddPage('L', 'A4', 0);
  $pdf->Ln();
  $pdf->headerTable();
  $pdf->viewTable($db);
  $pdf->Output('','Laporan Data Anggota.pdf');
 ?>
