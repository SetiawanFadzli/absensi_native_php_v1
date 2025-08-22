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

$starttime = ewrpt_microtime();// Get page start time
$keico_username=getMyCookies("keico_username");
$conn = ewrpt_Connect();// Open connection to the database
$datepicker = getMyCookies("datepicker");
$datepicker2 = getMyCookies("datepicker2");


if(($_GET['chkpresent']=="on") && ($_GET['chknotworking']=="on") && ($_GET['chkabsent']=="on") && ($_GET['chkleave']=="on")){
	if($_GET['empid']<>""){
		$where=" and `rpt_dailytsa`.`empid`='$_GET[empid]'";
		$where2=" and [rpt_dailytsa].[empid]='$_GET[empid]'";
	}else{
		$where="";
		$where2="";
	}
}else{
	$check="";
	if($_GET['empid']<>""){
		$where.=" and (`rpt_dailytsa`.`empid`='$_GET[empid]') and (";
		$where2.=" and ([rpt_dailytsa].[empid]='$_GET[empid]') and (";
	}else{
		$where=" and (";
		$where2=" and (";
	}

	if($_GET['chkpresent']<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`timein`<>'' or `timeout`<>'')";
		$check2.="([timein]<>'' or [timeout]<>'')";
	}

	if($_GET['chknotworking']<>""){
		if(($check<>"") ||($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`day` <> '0')";
		$check2.="([day] <> '0')";
	}
	
	if($_GET['chkabsent']<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`timein`='' and `timeout`='')";
		$check2.="([timein]='' and [timeout]='')";
	}
	
	if($_GET['chkleave']<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`leaveid`<>'')";
		$check2.="([leaveid]<>'')";
	}
	
	$where.=$check." )";
	$where2.=$check2 . " )";
}

$pdf = new FPDF('L','mm', 'A4');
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
		global $normal;
		global $workarea;

		$n = 0;
		$i = 0;
		//echo "Select distinct(`rpt_dailytsa`.`empid`) from `rpt_dailytsa` INNER JOIN `tbempinfa` ON `rpt_dailytsa`.empid = `tbempinfa`.`empid` where `rpt_dailytsa`.`username` = '".$keico_username."' order by `empid`";
		$selectEmp = sql_query("Select distinct(`rpt_dailytsa`.`empid`) from `rpt_dailytsa` INNER JOIN `tbempinfa` ON `rpt_dailytsa`.empid = `tbempinfa`.`empid` where `rpt_dailytsa`.`username` = '".$keico_username."' order by `tbempinfa`.`firstname`");
		while($data = sql_fetch_array($selectEmp)){
			
			$empid = $data['empid'];
			
			$selEmpHM = sql_query("Select * from `tbempinfa` where `empid` = '".$data['empid']."'");
			$dataEmpHM = sql_fetch_array($selEmpHM);

			$selEmpKL = sql_query("Select * from `tbsyskl_emp` where `empid` = '".$data['empid']."'");
			$dataEmpKL = sql_fetch_array($selEmpKL);
			$numdataEmpKL = sql_num_rows($selEmpKL);
			$workarea = $dataEmpKL['workarea'];
			
			$selShiftHM = sql_query("Select * from `tbtshifta` where `shiftgroup` = '".$dataEmpHM['shiftid']."'");
			$dataShiftHM = sql_fetch_array($selShiftHM);

			if($numdataEmpKL > 0){
				$name=$dataEmpKL['fullname']; 
				$position = $dataEmpKL['title']; 
				$division = $dataEmpKL['division'];
				$level = $dataEmpKL['spvlevel'];													
			}else{
			
				$name=$dataEmpHM['firstname'];
				$name.=(!empty($dataEmpHM['midname']))?" ".$dataEmpHM['midname']:"";
				$name.=(!empty($dataEmpHM['lastname']))?" ".$dataEmpHM['lastname']:"";				
				

				$pos = explode(',',$dataEmpHM['positionid']);
				$position = $pos[1];														

				$div = explode(',',$dataEmpHM['divisionid']);
				$division = $div[1];													
				$level = "-";													
			}				

			$schedule = $dataShiftHM['shiftworkname'];
			$normal = $dataShiftHM['normal'];
			
			$month = date("M-y", mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2),substr($datepicker,0,4)));
			
			
				$pdf->AddPage();
				
				$judul="SALARY RECEIVE"; $terima="SALARY"; $iuran="IURAN"; $potongan="DEDUCTION";	
				$pdf->SetFont('Times','B','11');
				// Garis
				$w=145;	
				
				$pdf->SetLineWidth(0.25);
				$pdf->Cell(0, 3, "", 0, 1, 'L');			
				
					
				// Baris 1 Isi 3 Kolom
				$pdf->SetFont('Arial','','6');
				$pdf->Cell(5, 4, 'E.ID', '0', 0, 'L', false);
				$pdf->Cell(20, 4, '', '0', 0, 'L', false);
				$pdf->Cell(40, 4, $data['empid'], '0', 0, 'L', false);
				$pdf->ln();
				$pdf->Cell(5, 4, 'Name', '0', 0, 'L', false);
				$pdf->Cell(20, 4, '', '0', 0, 'L', false);
				$pdf->Cell(40, 4, $name, '0', 0, 'L', false);
				$pdf->ln();
				$pdf->Cell(5, 4, 'Position Title', '0', 0, 'L', false);
				$pdf->Cell(20, 4, '', '0', 0, 'L', false);
				$pdf->Cell(40, 4, $position, '0', 0, 'L', false);
				$pdf->ln();
				$pdf->Cell(5, 4, 'Level', '0', 0, 'L', false);
				$pdf->Cell(20, 4, '', '0', 0, 'L', false);
				$pdf->Cell(40, 4, $level, '0', 0, 'L', false);
				$pdf->ln();
				$pdf->Cell(5, 4, 'Division', '0',0, 'L', false);
				$pdf->Cell(20, 4, '', '0', 0, 'L', false);
				$pdf->Cell(40, 4, $division, '0', 0, 'L', false);
				$pdf->ln();
				$pdf->Cell(5, 4, 'Standard (hours)', '0', 0, 'L', false);
				$pdf->Cell(20, 4, '', '0', 0, 'L', false);
				$pdf->Cell(40, 4, $normal, '0', 0, 'L', false);
				$pdf->ln();
				$pdf->Cell(5, 4, 'Month', '0', 0, 'L', false);
				$pdf->Cell(20, 4, '', '0', 0, 'L', false);
				$pdf->Cell(40, 4, $month, '0', 0, 'L', false);
				$pdf->ln();
				$pdf->Cell(5, 4, 'Schedule', '0', 0, 'L', false);
				$pdf->Cell(20, 4, '', '0', 0, 'L', false);
				$pdf->Cell(40, 4, $schedule, '0', 0, 'L', false);
				//LOGO
				$pdf->Image("image/logo.gif",250,14,35,20);
				
				$pdf->ln();
				$pdf->ln();

				$pdf->Cell(15, 4, 'No.', '1', 0, 'C', false);
				$pdf->Cell(25, 4, 'Day', '1', 0, 'C', false);
				$pdf->Cell(25, 4, 'Date In', '1', 0, 'C', false);
				$pdf->Cell(20, 4, 'Time In', '1', 0, 'C', false);
				$pdf->Cell(20, 4, 'Late', '1', 0, 'C', false);
				$pdf->Cell(25, 4, 'Date Out', '1', 0, 'C', false);
				$pdf->Cell(20, 4, 'Time Out', '1', 0, 'C', false);
				$pdf->Cell(20, 4, 'Early Out', '1', 0, 'C', false);
				$pdf->Cell(25, 4, 'Working', '1', 0, 'C', false);
				$pdf->Cell(25, 4, 'Variance', '1', 0, 'C', false);
				$pdf->Cell(25, 4, 'Break', '1', 0, 'C', false);
				$pdf->Cell(35, 4, 'Remark of Absence', '1', 0, 'C', false);				
				$pdf->ln();
				isi();

			
			$empid2 = $data['empid'];
			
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
	global $totalworking;
	global $standard;
	global $variance;
	global $jamvariance;
	global $menitvariance;
	global $working;
	global $normal;
	global $workarea;
	
	
	//echo $sSql;
	
	$sql = "Select * from `rpt_dailytsa` where `empid` = '".$empid."' and `rpt_dailytsa`.`username` = '".$keico_username."' order by datem";
	
//	echo $sql."<br>";
	$extQuery = sql_query($sql);
	//echo $empid2." == ".$empid."<br>";
	if($empid2 <> $empid){
		$no=0;
	}
	
	while($r = sql_fetch_array($extQuery)){
		//echo $empid2." <> ".$empid."<br>";
		$no++;
		$pdf->Cell(15, 4, $no, '1', 0, 'C', false);
		
		$pdf->Cell(25, 4, date("l", mktime(0,0,0,substr($r['datem'],5,2),substr($r['datem'],8,2),substr($r['datem'],0,4))), '1', 0, 'L', false);
		$pdf->Cell(25, 4, $r['datem'], '1', 0, 'C', false);
		$pdf->Cell(20, 4, $r['timein'], '1', 0, 'C', false);
		if($r['late'] != "00:00"){
			$pdf->Cell(20, 4, $r['late'], '1', 0, 'C', false);
		}else{
			$pdf->Cell(20, 4, "", '1', 0, 'C', false);
		}
		$pdf->Cell(25, 4, $r['datem_out'], '1', 0, 'C', false);
		$pdf->Cell(20, 4, $r['timeout'], '1', 0, 'C', false);
		if($r['timeout']!=""){
			$pdf->Cell(20, 4, $r['earlyout'], '1', 0, 'C', false);
		}else{
			$pdf->Cell(20, 4, "", '1', 0, 'C', false);
		}
		$selisihawal = "";
		$working = "";
		$selisihawal = selisihjambreak($r['timeout'],$r['timein']);
		if($selisihawal<>"00:00" && $r['timeout']!=""){
			$working = selisihjambreak($selisihawal, $r['break']);
			$pdf->Cell(25, 4, $working, '1', 0, 'C', false);
		}else{
			$pdf->Cell(25, 4, "", '1', 0, 'C', false);
		}

		
		
		if(selisihjambreak($working,$normal) != "00:00" && $working >= $normal && $r['timeout'] != ""){
		//echo $normal."ad";
			$pdf->Cell(25, 4, selisihjambreak($working,$normal), '1', 0, 'C', false);
		}else{
			$pdf->Cell(25, 4, "", '1', 0, 'C', false);
		}

		
		
		$pdf->Cell(25, 4, $r['break'], '1', 0, 'C', false);
		
		$leave = "";

		
		$leave="";
		$sql2 = "SELECT * FROM tbsyskl_leave where empid = '".$empid."' and startdate <= '".$r['datem']."' and enddate >= '".$r['datem']."'";
		
		$sqlKlola = sql_query($sql2);
		while($leaveKlola = sql_fetch_array($sqlKlola)){
			if($leave == ""){
				$leave = $leaveKlola['remarks'];
			}else{
				$leave = $leave.",".$leaveKlola['remarks'];
			}
		}

		if($r['day']=="0"){
		
			if($r['timeout'] == "" || $r['timein'] == ""){

				if($leave == "") { 
				
					if(strtolower($workarea)=="head office"){
						$leave = "A";
					}
				}
			}
			
		}elseif($r['day']=='2' && $leave ==""){
			$leave = $r['descr'];
		
		}elseif($r['day']=='2' && $leave !=""){
			$leave = $leave.",".$r['descr'];
		
		}
		
		$pdf->Cell(35, 4, $leave, '1', 0, 'C', false);
		$pdf->ln();
	}

		$nomor = 0;
		$setLeave = sql_query("Select * from `tbtleavea` order by `leaveid`");
		while($dataLeave=sql_fetch_array($setLeave)){		
			$nomor++;
				$pdf->Cell(8, 4, $dataLeave['leaveid'], '0', 0, 'L', false);
				$pdf->Cell(4, 4, "=", '0', 0, 'L', false);
				$pdf->Cell(35, 4, $dataLeave['leavename'], '0', 0, 'L', false);
				
				if($nomor ==6){
				$pdf->Ln();
				}
		}	
}
function selisihjambreak($jamawal,$jamahir){
	$variance = strtotime($jamawal) - strtotime($jamahir);			
	$jamvariance = floor(($variance % 86400) /3600);
	$menitvariance= floor(($variance %3600) /60);
	$variance = strtotime($jamvariance.":".$menitvariance);
	$variance = date("H:i",$variance);
	
	$selisihjam=$variance;
	return $selisihjam;
	
}
