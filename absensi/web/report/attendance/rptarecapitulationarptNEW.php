<?php 
session_start();
ob_start();

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];


include "report/phprptinc/ewrcfg3.php"; 
include "report/phprptinc/ewmysql.php";
include "report/phprptinc/ewrfn3.php";

include "function_file/function_cookies.php"; 
require ("function_file/function_crypt.php");		
require ("function_file/function_pass.php");	
require ("function_file/function_cutoff.php");
require_once ("report/fpdf16/fpdf.php");	

$starttime = ewrpt_microtime();// Get page start time
$keico_username=getMyCookies("keico_username");
$conn = ewrpt_Connect();// Open connection to the database

$pdf = new FPDF('L','mm', 'A4');

$datepicker = $_GET['startdate'];
$datepicker2 = $_GET['enddate'];

$tgl1 = strtotime($datepicker);
$tgl2 = strtotime($datepicker2);
$diff_secs = abs($tgl1 - $tgl2);
$base_year = min(date("Y", $tgl1), date("Y", $tgl2));
$diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);

if(substr($datepicker2,5,2) > substr($datepicker,5,2) and substr($datepicker2,8,2) > substr($datepicker,8,2)){
	echo "<script language='javascript'>alert('Maximum 31 day...!'); window.location='".$_SERVER["PHP_SELF"]."?menu=rptarecapitulationa.php';</script>";
}	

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
		global $diff;
		global $name;


		$n = 0;
		$i = 0;
		$selectDiv = sql_query("Select distinct(`tbtdivisiona`.`divisionid`), divisionname from `tbtdivisiona` order by `divisionid`");
		while($data = sql_fetch_array($selectDiv)){
			
			$div = $data['divisionid'].",".$data['divisionname'];
			
			$pdf->AddPage();
			
			$judul="SALARY RECEIVE"; $terima="SALARY"; $iuran="IURAN"; $potongan="DEDUCTION";	
			$pdf->SetFont('Times','B','11');
			// Garis
			$w=145;	
			
			$pdf->SetLineWidth(0.25);
			$pdf->Cell(0, 3, "", 0, 1, 'L');			
			
				
			// Baris 1 Isi 3 Kolom
			$pdf->SetFont('Arial','','5');
			$pdf->Cell(7, 4, '', '0', 0, 'L', false);
			$pdf->Cell(5, 4, 'MONTH', '0', 0, 'L', false);
			$pdf->Cell(10, 4, '', '0', 0, 'L', false);
			$pdf->Cell(40, 4, date("F Y",mktime(substr($datepicker2, 5,2), substr($datepicker2, 8,2), substr($datepicker2, 0,4))), '0', 0, 'L', false);
			$pdf->ln();
			$pdf->Cell(7, 4, '', '0', 0, 'L', false);
			$pdf->Cell(5, 4, 'DIVISION', '0', 0, 'L', false);
			$pdf->Cell(10, 4, '', '0', 0, 'L', false);
			$pdf->Cell(40, 4, $data['divisionname'], '0', 0, 'L', false);
			$pdf->ln();
			$pdf->ln();			


			$pdf->Cell(8, 8, 'No.', '1', 0, 'C', false);
			$pdf->Cell(15, 8, 'E.ID', '1', 0, 'C', false);
			$pdf->Cell(25, 8, 'NAME', '1', 0, 'C', false);
			$pdf->Cell((4.5) * (date("j", $diff)), 4, 'DATE', '1', 0, 'C', false);
			$pdf->Cell(2, 4, '', '1', 0, 'C', false);
			$pdf->ln();
			$pdf->Cell(48, 3, '', '0', 0, 'L', false);
			for($tgl = 0;$tgl<=date("j", $diff) -1;$tgl++){
				$pdf->Cell(4.5, 4, date("d", strtotime($datepicker) + (86400 * $tgl)), '1', 0, 'C', false);
			}
			$pdf->Cell(2, 4, '', '1', 0, 'C', false);
			
			$selEmp = sql_query("Select * from `tbempinfa`  where `tbempinfa`.`divisionid` = '".$div."' and `tbempinfa`.`empstsid` <> '3,Not Active'");				
			$numEmp = sql_num_rows($selEmp);
			
			if($numEmp > 0){
				while($dataEmp=sql_fetch_array($selEmp)){
			
					$division = $dataEmp['divisionid'];
					//echo $division."<br>";
				
					$empid = $dataEmp['empid'];
					
					$name=$dataEmp['firstname'];
					$name.=(!empty($dataEmp['midname']))?" ".$dataEmp['midname']:"";
					$name.=(!empty($dataEmp['lastname']))?" ".$dataEmp['lastname']:"";				
					isi();
				}
					
				$division2 = $dataEmp['divisionid'];
			}
			
		}
	}
	

function isi(){
	global $keico_username;	
	global $pdf;
	global $r;
	global $no;
	global $sSql;
	global $empid2;
	global $empid;
	global $datepicker;
	global $datepicker2;	
	global $name;
	global $diff;
	global $division2;
	global $division;
	global $loopLeave;
	
	
	//echo $sSql;

	$pdf->ln();
	$pdf->Cell(8, 4, $no, '1', 0, 'C', false);
	$pdf->Cell(15, 4, $empid, '1', 0, 'L', false);
	$pdf->Cell(25, 4, $name, '1', 0, 'L', false);
	$loopDiff = date("j", $diff);
	for($tgl = 0;$tgl<=$loopDiff - 1;$tgl++){	
		$sql = "Select * from `tbaleavea` where `empid` = '".$empid."' and `tbaleavea`.`datet` = '".date("Y-m-d", strtotime($datepicker) + (86400 * $tgl))."' order by `datet`";
		//echo $sql."<Br>";
		if($division2 <> $division){
			$no=0;
		}			
		$extQuery = sql_query($sql);
		if(sql_num_rows($extQuery) > 0){
		
			while($r = sql_fetch_array($extQuery)){

				$no++;		
				$leav = explode(",",$r['leaveid']);
				$pdf->Cell(4.5, 4, $leav[0], '1', 0, 'C', false);
			}
		}else{
		
				$pdf->Cell(4.5, 4, '', '1', 0, 'C', false);
		}
	}
		$pdf->Cell(2, 4, '', '1', 0, 'C', false);			
}		
	