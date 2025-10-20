<?php

ob_start();
require('../assets/pdf/fpdf.php');

$pdf = new FPDF("L","cm","A4");

$pdf->SetMargins(2,1,1);
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times','B',12);
$pdf->Image('../logoPT.png',1,1,2,2);
$pdf->SetX(4);            
$pdf->MultiCell(19.5,0.5,'LAPORAN DATA PENGELUARAN',0,'L');    
$pdf->SetFont('Arial','B',10);
$pdf->SetX(4);
$pdf->MultiCell(19.5,0.5,'PT. TRIPTA KARYA KONSULTINDO ',0,'L');
$pdf->SetX(4);
$pdf->MultiCell(19.5,0.5,'Jl. Bintaro Utama 3A No.9b,',0,'L');
$pdf->SetX(4);
$pdf->MultiCell(19.5,0.5,'Jurang Manggu Tim, Kec. Pd. Aren, Kota Tangerang Selatan, Banten 15225.',0,'L');
$pdf->Line(1,3.1,28.5,3.1);
$pdf->SetLineWidth(0.1);      
$pdf->Line(1,3.2,28.5,3.2);   
$pdf->SetLineWidth(0);
$pdf->ln(1);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,0.7,'Laporan data Pengeluaran',0,0,'C');
$pdf->ln(1);
$pdf->SetFont('Arial','B',10);
$pdf->ln(1);
$pdf->SetFont('Arial','B',8);
$pdf->Cell(3.5, 0.8, 'No', 1, 0, 'C');
$pdf->Cell(6, 0.8, 'Tanggal', 1, 0, 'C');
$pdf->Cell(8, 0.8, 'Keterangan', 1, 0, 'C');
$pdf->Cell(8, 0.8, 'Pengeluaran', 1, 0, 'C');
$pdf->ln();

$no=1;
include '../koneksi.php';

$ket      = $_POST['keterangan'];
$tanggal1 = date('Y-m-d', strtotime($_POST['tanggal1']));
$tanggal2 = date('Y-m-d', strtotime($_POST['tanggal2']));


$query=mysqli_query($koneksi, "SELECT * FROM data_keluar WHERE keterangan = '$ket' AND tanggal_keluar BETWEEN '$tanggal1' AND '$tanggal2'");
while($lihat=mysqli_fetch_array($query)){
	$pdf->Cell(3.5, 0.8, $no , 1, 0, 'C');
	$pdf->Cell(6, 0.8, $lihat['keterangan'],1, 0, 'C');
	$pdf->Cell(8, 0.8, $lihat['tanggal_keluar'],1, 0, 'C');
	$pdf->Cell(8, 0.8, 'Rp. '. number_format($lihat['jumlah']), 1, 0,'C');
	$pdf->ln();
	$no++;
}

$query1 = mysqli_query($koneksi, "SELECT sum(jumlah) as jumlahkeluar FROM data_keluar WHERE keterangan = '$ket' AND tanggal_keluar BETWEEN '$tanggal1' AND '$tanggal2'");
$data1  = mysqli_fetch_array($query1);
	$pdf->Cell(17.5, 0.8,'Total Pengeluaran',1, 0, 'C');
	$pdf->Cell(8, 0.8,'Rp. '. number_format($data1['jumlahkeluar']), 1, 0, 'C');

	$pdf->ln();
	$pdf->SetFont('Arial','B',10);
	
	$pdf->ln();
	$pdf->Cell(24,0.7,'PEMILIK PERUSAHAAN',0,0,'R');
	$pdf->ln();
	$pdf->ln();
	$pdf->ln();
	$pdf->Cell(23.7,0.7,'Ir.Lolly I.B Mongi',0,0,'R');
	
	$pdf->Output("laporan_data_masuk_$_POST[keterangan].pdf","I");
	
	?>
	
	