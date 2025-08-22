<?php 
session_start();
ob_start();

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];


//include "report/phprptinc/ewrcfg3.php"; 
//include "report/phprptinc/ewmysql.php";

use Dompdf\Dompdf;

require 'vendor/autoload.php';

$dompdf = new Dompdf();
$dompdf->loadHtml('<h1>Laporan PDF</h1><p>Ini isi laporan.</p>');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('laporan.pdf');
