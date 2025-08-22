<?php 
session_start();
ob_start();

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];
set_time_limit(7200);
include "report/phprptinc/ewrcfg3.php"; 
include "report/phprptinc/ewmysql.php";
include "report/phprptinc/ewrfn3.php";
include "function_file/function_cookies.php"; 
require ("function_file/function_crypt.php");		
require ("function_file/function_pass.php");	
require "function_file/function_connect_db_klola.php";
require_once ("report/fpdf16/fpdf.php");	


$starttime = ewrpt_microtime();// Get page start time
$keico_username=getMyCookies("keico_username");
$conn = ewrpt_Connect();// Open connection to the database

$empid = $_GET['empid'];
$status = $_GET['status'];
$divisionid = $_GET['divisionid'];
$deptid = $_GET['deptid'];
$datepicker = $_GET['datepicker'];
$datepicker2 = $_GET['datepicker2'];

$companyids=explode(",",getMyCookies("companyselect_".getMyCookies('keico_username')));
$idcomp = $companyids[0];

$query="SELECT `imagedir`, `imgWidth`, `imgHeight`, `imgBorder`, `imgTop2`, `imgLeft2` FROM 
		`tbtcompanya` WHERE `companyid` = '$idcomp'"; 
$result=sql_query($query);
$r=sql_fetch_array($result);

$compimg=$r["imagedir"];

if(!empty($empid)){
	if(!empty($whereKL))$whereKL.=" and ";
   $whereKL.=" `tbempinfa`.`empid` ='".$empid."'";	
}	

if($status<>""){
	if(!empty($whereKL))$whereKL.=" and ";
	$whereKL.=" `tbtaccess_autho`.`flag` ='".$status."'";	
}

if(!empty($whereKL)){
	$whereKL.=" and ";
}
	$whereKL.=" `tbtaccess_autho`.`datet_active` BETWEEN '".$datepicker."' AND '".$datepicker2."'";			

if(!empty($divisionid)){
   if(!empty($whereKL))$whereKL.=" and ";
   $whereKL.=" `tbempinfa`.`divisionid` ='".$divisionid."'";	
}		

if(!empty($deptid)){
   if(!empty($whereKL))$whereKL.=" and ";
   $whereKL.=" `tbempinfa`.`deptid`  LIKE '%".$deptid."%'";	
}
if($whereKL!=""){
	$whereKL = " where ".$whereKL;
}
$pdf = new FPDF('P','mm', 'A4');

cetak();

$pdf->Output();
$pdf->Close();

function cetak(){
	global $keico_username;	
	global $pdf;
	global $r;
	global $datepicker;
	global $datepicker2;
	global $empid;
	global $empid2;
	global $n;
	global $i;
	global $where;
	global $whereKL;

	header_pdf();

	$pdf->Cell(10, 4, 'No', '1', 0, 'C', false);
	$pdf->Cell(25, 4, 'Empid', '1', 0, 'C', false);
	$pdf->Cell(25, 4, 'Nama', '1', 0, 'C', false);
	$pdf->Cell(20, 4, 'User ID', '1', 0, 'C', false);
	$pdf->Cell(20, 4, 'Date Active', '1', 0, 'C', false);
	$pdf->Cell(25, 4, 'Status', '1', 0, 'C', false);
	$pdf->Cell(55, 4, 'Description', '1', 0, 'C', false);
	
	$selectEmp = "Select * from `tbtaccess_autho` INNER JOIN `tbempinfa` ON `tbtaccess_autho`.`empid`=`tbempinfa`.`empid`".$whereKL;
	$Q = sql_query($selectEmp);
	$no=0;
	
	while($data = sql_fetch_array($Q)){
		$no++;
		$pdf->ln();
		$empid = $data['empid'];
		$S_empid="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q_empid=sql_query($S_empid);
		$D_empid=sql_fetch_array($Q_empid);
		$userid=$D_empid['userid'];
		$fullname=$D_empid['firstname']." ".$D_empid['midname']." ".$D_empid['lastname'];
		
		if($data['flag']=="1"){
			$status="Sukses";
		}else{
			$status="Gagal";
		}
		$pdf->Cell(10, 4, $no, '1', 0, 'C', false);
		$pdf->Cell(25, 4, $data['empid'], '1', 0, 'C', false);
		$pdf->Cell(25, 4, $fullname, '1', 0, 'C', false);
		$pdf->Cell(20, 4, $userid, '1', 0, 'C', false);
		$pdf->Cell(20, 4, date("d F Y",strtotime($data['datet_active'])), '1', 0, 'C', false);
		$pdf->Cell(25, 4, $status, '1', 0, 'C', false);
		$pdf->Cell(55, 4, $data['descr'], '1', 0, 'C', false);
		
		if($no%58==0){
			header_pdf();
		}
	}
}

function header_pdf(){
	global $pdf;
	$pdf->SetFont('Times','B','11');
	// Garis
	$w=145;	
	$pdf->AddPage();
	$pdf->SetLineWidth(0.25);
	$pdf->Cell(0, 3, "", 0, 1, 'L');			
	
	// Baris 1 Isi 3 Kolom
	$pdf->SetFont('Arial','','6');
	$pdf->Cell(5, 4, '', '0', 0, 'L', false);
	$pdf->Cell(20, 4, '', '0', 0, 'L', false);
	$pdf->Cell(40, 4, '', '0', 0, 'L', false);
	$pdf->ln();
	$pdf->Cell(5, 4, '', '0', 0, 'L', false);
	$pdf->Cell(20, 4, '', '0', 0, 'L', false);
	$pdf->Cell(40, 4, "", '0', 0, 'L', false);
	$pdf->ln();
	$pdf->Cell(5, 4, '', '0', 0, 'L', false);
	$pdf->Cell(20, 4, '', '0', 0, 'L', false);
	$pdf->Cell(40, 4, "", '0', 0, 'L', false);
	$pdf->ln();
	$pdf->Cell(5, 4, '', '0', 0, 'L', false);
	$pdf->Cell(20, 4, '', '0', 0, 'L', false);
	$pdf->Cell(40, 4, "", '0', 0, 'L', false);
	$pdf->ln();
	$pdf->Cell(5, 4, '', '0',0, 'L', false);
	$pdf->Cell(20, 4, '', '0', 0, 'L', false);
	$pdf->Cell(40, 4, "", '0', 0, 'L', false);
	$pdf->Image("image/logo.gif",110,14,35,20);
	$pdf->ln();
	$pdf->ln();
}
