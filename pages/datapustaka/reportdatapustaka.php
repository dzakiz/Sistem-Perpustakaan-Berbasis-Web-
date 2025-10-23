<?php
  require "../../fpdf/fpdf.php";
  $db = new PDO('mysql:host=localhost;dbname=db_simperpus', 'root', '');

  /**
   * Class untuk membuat laporan pustaka dalam format PDF
   */
  class myPDF extends FPDF
  {
    function header()
    {
      $this->SetFont('Arial', 'B', 14);
      $this->Cell(276, 5, 'LAPORAN DATA PUSTAKA', 0, 0, 'C');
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

    function headerTable($kategori)
    {
      $this->SetFont('Times', 'B', 12);
      // Menambahkan kategori ke judul tabel
      $this->Cell(10, 10, 'Tabel Data Pustaka Kategori: ' . ucfirst($kategori), 0, 0, 'L');
      $this->Ln();
      $this->SetFont('Times', 'B', 11);
      $this->Cell(10, 10, 'No', 1, 0, 'C');
      $this->Cell(140, 10, 'Judul Pustaka', 1, 0, 'C');
      $this->Cell(60, 10, 'Pengarang', 1, 0, 'C');
      $this->Cell(20, 10, 'Tahun', 1, 0, 'C');
      $this->Cell(27, 10, 'Klasifikasi', 1, 0, 'C');
      $this->Cell(20, 10, 'Jumlah', 1, 0, 'C');
      $this->Ln();
    }

    function viewTable($db, $kategori)
    {
      $totalpustaka = 0;
      $nomor = 1;
      $this->SetFont('Times', '', 11);

      // Query data pustaka berdasarkan kategori
      if ($kategori == 'semua') {
        $stmt = $db->query('SELECT * FROM t_datapustaka ORDER BY judul_dp');
      } else {
        $stmt = $db->prepare('SELECT * FROM t_datapustaka WHERE kategori = :kategori ORDER BY judul_dp');
        $stmt->bindParam(':kategori', $kategori);
        $stmt->execute();
      }

      while ($data = $stmt->fetch(PDO::FETCH_OBJ)) {
        $this->Cell(10, 10, $nomor . '.', 1, 0, 'C');
        $this->Cell(140, 10, $data->judul_dp, 1, 0, 'L');
        $this->Cell(60, 10, $data->pengarang, 1, 0, 'L');
        $this->Cell(20, 10, $data->tahun, 1, 0, 'L');
        $this->Cell(27, 10, $data->klasifikasi, 1, 0, 'L');
        $this->Cell(20, 10, $data->jumlah, 1, 0, 'R');
        $this->Ln();
        $totalpustaka++;
        $nomor++;
      }

      // Menambahkan total koleksi kategori
      $this->SetFont('Times', 'B', 11);

      // Menampilkan total koleksi pustaka sesuai kategori
      if ($kategori == 'semua') {
        $tkk = $db->query('SELECT COUNT(*) AS total FROM t_datapustaka');
        $datatkk = $tkk->fetch(PDO::FETCH_OBJ);
        $this->Cell(230, 10, 'Total Koleksi Pustaka Semua Kategori', 1, 0, 'C');
      } else {
        $tkk = $db->prepare('SELECT COUNT(*) AS total FROM t_datapustaka WHERE kategori = :kategori');
        $tkk->bindParam(':kategori', $kategori);
        $tkk->execute();
        $datatkk = $tkk->fetch(PDO::FETCH_OBJ);
        $this->Cell(230, 10, 'Total Koleksi Pustaka Kategori: ' . ucfirst($kategori), 1, 0, 'C');
      }

      $this->Cell(47, 10, $datatkk->total, 1, 0, 'C');
      $this->Ln();

      // Menampilkan total pustaka kosong
      $tkk = $db->query('SELECT COUNT(*) AS totalkoleksi FROM t_datapustaka WHERE jumlah = 0');
      $datatkk = $tkk->fetch(PDO::FETCH_OBJ);
      $this->Cell(230, 10, 'Total Pustaka Kosong', 1, 0, 'C');
      $this->Cell(47, 10, $datatkk->totalkoleksi, 1, 0, 'C');
      $this->Ln();

      // Menampilkan total pustaka tersedia
      $tkt = $db->query('SELECT COUNT(*) AS totalkoleksi FROM t_datapustaka WHERE jumlah != 0');
      $datatkt = $tkt->fetch(PDO::FETCH_OBJ);
      $this->Cell(230, 10, 'Total Pustaka Tersedia', 1, 0, 'C');
      $this->Cell(47, 10, $datatkt->totalkoleksi, 1, 0, 'C');
      $this->Ln();

      // Menampilkan total jumlah pustaka
      $jp = $db->query('SELECT SUM(jumlah) AS jumlahpustaka FROM t_datapustaka');
      $datajp = $jp->fetch(PDO::FETCH_OBJ);
      $this->Cell(230, 10, 'Total Jumlah Pustaka', 1, 0, 'C');
      $this->Cell(47, 10, $datajp->jumlahpustaka, 1, 0, 'C');
    }
  }

  // Ambil kategori dari parameter GET
  $kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'semua';

  $pdf = new myPDF();
  $pdf->AliasNbPages();
  $pdf->AddPage('L', 'A4', 0);
  $pdf->Ln();
  $pdf->headerTable($kategori); // Kirim kategori ke header
  $pdf->viewTable($db, $kategori); // Kirim kategori ke tabel data
  $pdf->Output('', 'Laporan Data Pustaka.pdf');
?>
