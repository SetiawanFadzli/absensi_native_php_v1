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
require "function_file/function_connect_db_klola.php";

set_time_limit(7200);

$starttime = ewrpt_microtime();// Get page start time
$keico_username=getMyCookies("keico_username");
$conn = ewrpt_Connect();// Open connection to the database

$pdf = new FPDF('L','mm', 'A4');

$empid = getMyCookies("empid");
$companyid = getMyCookies("comp");
$divisionid = explode(",",getMyCookies("divisionid"));
$deptid = getMyCookies("deptid");
$datepicker = getMyCookies("datepicker");
$datepicker2 = getMyCookies("datepicker2");

	if(!empty($divisionid[0])){
	   if(!empty($where))$where.=" and ";
	   $where.=" `tbsyskl_emp`.`division` ='".$divisionid[0]."'";	
	}
	
	if($where != ""){
		$where = " where ".$where;
	}
	
$tgl1 = strtotime($datepicker);
$tgl2 = strtotime($datepicker2);
$diff_secs = abs($tgl1 - $tgl2);
$base_year = min(date("Y", $tgl1), date("Y", $tgl2));
$diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);


if(substr($datepicker2,5,2) > substr($datepicker,5,2) and substr($datepicker2,8,2) > substr($datepicker,8,2)){
	echo "<script language='javascript'>alert('Maximum 31 day...!'); window.location='".$_SERVER["PHP_SELF"]."?menu=rptarecapitulationa.php';</script>";
}	
if(strtolower(connectklola(1)) == "connected"){
	cetak();
	$pdf->Output();
	$pdf->Close();
}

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
		global $div;
		global $division2;
		global $numLeave;
		global $totalleave;
		global $rArrLeave;
		global $where;


		$selLeave = mysql_query("Select distinct(`remarks`) from `tbsyskl_leave` order by `remarks`");
		$numLeave = mysql_num_rows($selLeave);
		while($dataLeave=mysql_fetch_array($selLeave)){
			$totalleave++;
			$rArrLeave[$totalleave] = $dataLeave['remarks'];
			
		}

		
		
		$i = 0;
		$totalleave = 0;
		//echo "SELECT distinct(`division`) FROM `tbsyskl_emp` ".$where."order by `division`";
		
		$selectDiv = mysql_query("SELECT distinct(`division`) FROM `tbsyskl_emp` ".$where."order by `division`");
		while($data = mysql_fetch_array($selectDiv)){
			
			$div = $data['division'];
			//echo $div."<Br>";
			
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
			$pdf->Cell(40, 4, $data['division'], '0', 0, 'L', false);
			$pdf->ln();
			$pdf->ln();			


			$pdf->Cell(8, 8, 'No.', '1', 0, 'C', false);
			$pdf->Cell(15, 8, 'E.ID', '1', 0, 'C', false);
			$pdf->Cell(25, 8, 'NAME', '1', 0, 'C', false);
			$pdf->Cell((4.5) * (date("j", $diff)), 4, 'DATE', '1', 0, 'C', false);
			$pdf->Cell(2, 4, '', '1', 0, 'C', false);

			$pdf->Cell((5) * ($numLeave), 4, 'TOTAL ABSENCE', '1', 0, 'C', false);
			
			$pdf->ln();
			$pdf->Cell(48, 3, '', '0', 0, 'L', false);
			for($tgl = 0;$tgl<=date("j", $diff) -1;$tgl++){
				$pdf->Cell(4.5, 4, date("d", strtotime($datepicker) + (86400 * $tgl)), '1', 0, 'C', false);
			}
			$pdf->Cell(2, 4, '', '1', 0, 'C', false);
			
			for($iLeave=1;$iLeave<=$numLeave;$iLeave++){
				$pdf->Cell(5, 4, $rArrLeave[$iLeave], '1', 0, 'C', false);
			}
			
			
			$selEmp = mysql_query("SELECT * FROM `tbsyskl_emp` where `division` = '".$div."'");				
			$numEmp = mysql_num_rows($selEmp);
			
			if($numEmp > 0){
				while($dataEmp=mysql_fetch_array($selEmp)){
			
					//echo $division."<br>";
				
					$empid = $dataEmp['empid'];
					
					$name=$dataEmp['fullname'];
					isi();
					$division2 = $data['division'];
				}
			}
			footer();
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
	global $div;
	global $loopLeave;
	global $data;
	global $numLeave;
	global $totalleave;
	global $rArrLeave;
	
	
	//echo $sSql;

	//for($tgl = 0;$tgl<=date("j", $diff) -1;$tgl++){
		//echo $division2." <> ".$div."<br>";
		if($division2 <> $div){
			$no=1;
		}else{
			$no++;
		}
		
		$pdf->ln();
		$pdf->Cell(8, 4, $no, '1', 0, 'C', false);
		$pdf->Cell(15, 4, $empid, '1', 0, 'L', false);
		$pdf->Cell(25, 4, $name, '1', 0, 'L', false);
	
		$sql = "Select * from `tbsyskl_leave` where `empid` = '".$empid."' and `tbsyskl_leave`.`startdate` >= '".$datepicker."' and `tbsyskl_leave`.`enddate` <= '".$datepicker2."' order by `startdate`";
		//echo $sql;
		$extQuery = mysql_query($sql);

		while($r = mysql_fetch_array($extQuery)){
			//$leave = explode(",",$r['remarks']);
			//echo $r['empid']." DATE ".$r['startdate']." REMARKS ".$r['remarks']." durasi ".$r['qty']."<br>";
			$rArr[$r['empid']][$r['startdate']]=array("lvid"=>$r['remarks'],"durasi"=>$r['qty']);
			$rArr[$r['empid']][$r['remarks']]=$rArr[$r['empid']][$r['remarks']] + $r['qty'];
			
			
			
		}
		//echo "ad";
		for($tgl2 = 0;$tgl2<=date("j", $diff) -1;$tgl2++){
			$xd=date("Y-m-d", strtotime($datepicker) + (86400 * $tgl2));
			$xr=$rArr[$empid][$xd]['lvid'];
			$during=$rArr[$empid][$xd]['durasi'];
			
			if($during<>""){
				$xr_before=$xr;
				$xduring=$during;
			}
			
			if($xr_before<>"" && $xduring<>0){
				$xr=$xr_before;
				$xduring--;
			}else{
				$x_before=0;
				$xduring=0;
			}
			
			/*if($during==""){
				$xr_before="";
			}*/
			
			
			$pdf->Cell(4.5, 4, $xr, '1', 0, 'C', false);
		}
		$pdf->Cell(2, 4, '', '1', 0, 'C', false);					
		
		for($iLeave=1;$iLeave<=$numLeave;$iLeave++){

	//		echo $rArrLeave[$iLeave]."<Br>";
			$pdf->Cell(5, 4, $rArr[$empid][$rArrLeave[$iLeave]], '1', 0, 'C', false);					
		}
}		

function footer(){
	global $pdf;
	$pdf->ln();
	$pdf->ln();
	$pdf->ln();
	$pdf->Cell(5, 4, 'Definisi', '0', 1, 'L', false);

	
	$setLeave = sql_query("Select * from `tbtleavea` order by `leaveid`");
	while($dataLeave=sql_fetch_array($setLeave)){
		
		$pdf->Cell(10, 4, $dataLeave['leaveid'], '0', 0, 'L', false);
		$pdf->Cell(100, 4, $dataLeave['leavename'], '0', 0, 'L', false);
		$pdf->ln();
	}		
}
