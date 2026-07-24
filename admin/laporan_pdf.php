<?php
require('../library/fpdf185/fpdf.php');
include '../koneksi.php';
include 'functions_laporan.php';

$ta_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ta_id FROM ta WHERE ta_status = 1 LIMIT 1"));
$ta_aktif_id = $ta_aktif ? $ta_aktif['ta_id'] : 0;

// intance object dan memberikan pengaturan halaman PDF
$pdf=new FPDF('L','mm','A4');

$pdf->AddPage();

$pdf->SetFont('Arial','B',13);
$pdf->Cell(280,10,'LAPORAN POINT PRESTASI & PELANGGARAN SISWA',0,0,'C');

$tgl_dari = normalize_laporan_date($_GET['tanggal_dari']);
$tgl_sampai = normalize_laporan_date($_GET['tanggal_sampai']);
$urutkan = isset($_GET['urutkan']) ? $_GET['urutkan'] : '';

if ($tgl_dari === '' || $tgl_sampai === '') {
    die('Format tanggal tidak valid.');
}

$tgl_dari_sql = mysqli_real_escape_string($koneksi, $tgl_dari);
$tgl_sampai_sql = mysqli_real_escape_string($koneksi, $tgl_sampai);

// Memberikan space kebawah agar tidak terlalu rapat
$pdf->Cell(10,15,'',0,1);
$pdf->SetFont('Arial','B',9);

$pdf->Cell(35,6,'DARI TANGGAL',0,0);
$pdf->Cell(5,6,':',0,0);
$pdf->Cell(35,6, date('d-m-Y', strtotime($tgl_dari)) ,0,0);
$pdf->Cell(10,6,'',0,1);
$pdf->Cell(35,6,'SAMPAI TANGGAL',0,0);
$pdf->Cell(5,6,':',0,0);
$pdf->Cell(35,6, date('d-m-Y', strtotime($tgl_sampai)) ,0,0);
$pdf->Cell(10,6,'',0,1);
$pdf->Cell(35,6,'URUTAN',0,0);
$pdf->Cell(5,6,':',0,0);
$pdf->Cell(35,6, $urutkan ,0,0);

$pdf->Cell(10,10,'',0,1);
$pdf->SetFont('Arial','B',9);

$pdf->Cell(14,7,'NO',1,0,'C');
$pdf->Cell(110,7,'NAMA SISWA' ,1,0,'C');
$pdf->Cell(50,7,'NIS',1,0,'C');
$pdf->Cell(50,7,'TOTAL PRESTASI',1,0,'C');
$pdf->Cell(50,7,'TOTAL PELANGGARAN',1,0,'C');

$pdf->Cell(10,7,'',0,1);
$pdf->SetFont('Arial','',10);


$no=1;
if(isset($_GET['urutkan'])){
  if($urutkan == ""){
    $u = "";
  }else if($urutkan == "prestasi_terbanyak"){
    $u = " order by total_prestasi desc";
  }else if($urutkan == "pelanggaran_terbanyak"){
    $u = " order by total_pelanggaran desc";
  }
}else{
  $u = "";
}

$where_clause = '';
if (isset($_GET['kelas_id']) && $_GET['kelas_id'] !== '') {
    $kelas_id = mysqli_real_escape_string($koneksi, $_GET['kelas_id']);
    $dedupe_sql = laporan_dedupe_siswa_sql($kelas_id, $koneksi);
    $where_clause = "WHERE EXISTS (SELECT 1 FROM kelas_siswa ks WHERE ks.ks_siswa = s.siswa_id AND ks.ks_kelas = '$kelas_id') $dedupe_sql";
}

$prestasi_sub = laporan_prestasi_subquery_sql('s.siswa_id', $tgl_dari_sql, $tgl_sampai_sql, $ta_aktif_id, true);
$pelanggaran_sub = laporan_pelanggaran_subquery_sql('s.siswa_id', $tgl_dari_sql, $tgl_sampai_sql, $ta_aktif_id, true);

$data = mysqli_query($koneksi, "SELECT s.siswa_id, s.siswa_nama, s.siswa_nis,
    $prestasi_sub AS total_prestasi,
    $pelanggaran_sub AS total_pelanggaran
    FROM siswa s
    $where_clause
    $u");
while($d = mysqli_fetch_array($data)){
  $pdf->Cell(14,6, $no++,1,0,'C');
  $pdf->Cell(110,6, $d['siswa_nama'],1,0,'C');
  $pdf->Cell(50,6, $d['siswa_nis'],1,0,'C');
  $pdf->Cell(50,6, $d['total_prestasi'],1,0,'C');
  $pdf->Cell(50,6, $d['total_pelanggaran'],1,1,'C');
}

$pdf->Output();

?>