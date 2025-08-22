<?php  header('Access-Control-Allow-Origin: https://hris.mbss.co.id/');?>
<?php
require('fpdf.php');

require('fpdf_protection.php');

$pdf=new FPDF_Protection();
$pdf->SetProtection(array('print'), 'qwerty');
$pdf->AddPage();
$pdf->SetFont('Arial');
$pdf->Write(10,'Anda berhasil membuka dokumen rahasia ini.');
$pdf->Output('contoh2.pdf','D');
?>
