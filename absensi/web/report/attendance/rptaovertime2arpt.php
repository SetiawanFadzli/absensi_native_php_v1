<?php	
	$myFile = "syshrms.dat";
	include "function_file/function_cookies.php"; 
	require ("function_file/function_crypt.php");		
	require ("function_file/function_CekAccess.php");		
	require ("function_file/function_cutoff.php");
	require_once ("report/fpdf16/fpdf.php");	
	
	$username=trim(getMyCookies('keico_username'));//$_GET['username'];
	$empid=$_GET['empid'];
	$deptid=str_replace("*","",$_GET['deptid']);
	$titleid=str_replace("*","",$_GET['titleid']);
	$shifts=str_replace("*","",$_GET['shifts']);

	$division=$_GET['divisionid'];
	//$datet=$_GET['datet'];
	//$datet2=$_GET['datet2'];
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$company=explode(',',$companyids);	
	
	list($compaid,$companame)=explode(",",$companyids);
	$S="SELECT * FROM `tbtcompanya` WHERE `companyid`='$compaid'";
	$Q=sql_query($S);
	$D=sql_fetch_array($Q);
	$companylogo=$D['imagedir'];
	
	$pdf = new FPDF('L','mm','A3');
	$n=1;
	$arr_month=array(1=>"January","February","March","April","May","June","July","August","September","October","November","December");
	
	list($c,$b,$a)=explode("-",$_GET['datepicker']);
	//echo "dt1: ".$_GET['datepicker']."<br/>";
	$datefrom = mktime(0, 0, 0, $b, $a, $c);
	
	list($f,$e,$d)=explode("-",$_GET['datepicker2']);
	//echo "dt2: ".$_GET['datepicker2']."<br/>";
	//Gets Unix timestamp END DATE	
	$dateend = mktime(0, 0, 0, $e, $d, $f);
	
	$difference = ($dateend-$datefrom); 	
	$daysago = floor($difference / 86400);
		
	//mulai create pdf
	$datenow=date('Y-m-d', $datefrom);
	$date=substr($datenow,8,2);
	$month=ceil(substr($datenow,5,2));
	$year=substr($datenow,0,4);
	$n=0;
	
	$q1="SELECT DISTINCT(`rptaovertimea`.`deptid`),`rptaovertimea`.`datet`,`rptaovertimea`.`username` FROM `rptaovertimea` where `username`='$username' ORDER BY deptid ASC";
	$q2=sql_query($q1);
	$num=sql_num_rows($q2);
	while($q3=sql_fetch_array($q2)){
		$deptid=$q3['deptid'];
		$datet=$q3['datet'];
		//echo "d: ".$datet."<br/>";
		$day = date('l', strtotime($datet));
		//echo "d: ".$datet.$deptid." s: ".$day;exit;
		$n=1;
		
		//cetak header
		kop();
		
		$S="SELECT * FROM `rptaovertimea` WHERE `username`='$username' AND `deptid`='$deptid' ORDER BY datet ASC, name ASC";
		$Q=sql_query($S);
			
		while($D=sql_fetch_array($Q)){
			$arr_ovt[$D['empid']][$D['datet']]=array("shiftin"=>$D['shiftin'],"shiftout"=>$D['shiftout'],"splin"=>$D['splin'],
												"splout"=>$D['splout'],"actina"=>$D['actin'],"actouta"=>$D['actout'],
												"descr"=>$D['descr'],"type"=>$D['shifttype'],"actine"=>$D['actine'],
												"actoute"=>$D['actoute'],);
			$empids=$D['empid'];			
			
			$b="SELECT * FROM `tbempinfa` WHERE `empid`='$empids'";
			$b1=sql_query($b);
			$b2=sql_fetch_array($b1);
			if ($b2) {
				$empid=$b2['empid'];
				$name=trim($b2['firstname']." ".trim($b2['midname']." ".$b2['lastname']));
				LIST($positionid,$position)=explode(",",$b2['positionid']);		
				LIST($divisionid,$division)=explode(",",$b2['divisionid']);
			}
			cetak();			
			$n++;			
		}
		footer();
	}
	
	if ($n>0){$pdf->Output();}//$pdf->Output();
	$pdf->Close();
	if ($num==0){ echo "<b>Record's Not Found !!</b>";}
	
	function cetak(){	
		global $pdf;
		global $n;
		global $name;
		global $position;
		global $arr_ovt;
		global $empid;
		global $datenow;
		
		$text=strtolower($arr_ovt[$empid][$datenow]['descr']);
		$ln=0;
		if (strlen($text)>=45) { $ln=1;} 
		
		$pdf->SetFont('Times','','10');
		/*Content*/
		if ($ln==0) {
			$pdf->Cell(10,5,$n,"Left Bottom Right","","C");
			$pdf->Cell(55,5,$name,"Bottom Right");
			$pdf->Cell(40,5,$position,"Bottom Right");
			$pdf->Cell(15,5,"","Bottom Right");
			$pdf->Cell(15,5,$arr_ovt[$empid][$datenow]['shiftin'],"Bottom Right","","C");
			$pdf->Cell(15,5,$arr_ovt[$empid][$datenow]['shiftout'],"Bottom Right","","C");
			$pdf->Cell(15,5,$arr_ovt[$empid][$datenow]['type'],"Bottom Right","","C");
			$pdf->Cell(18,5,"","Bottom Top Right","","C");
			$pdf->Cell(18,5,"","Bottom Top Right","","C");
			$pdf->Cell(18,5,$arr_ovt[$empid][$datenow]['splin'],"Bottom Top Right","","C");
			$pdf->Cell(18,5,$arr_ovt[$empid][$datenow]['splout'],"Bottom Top Right","","C");
			$pdf->Cell(18,5,$arr_ovt[$empid][$datenow]['actine'],"Bottom Top Right","","C");
			$pdf->Cell(18,5,$arr_ovt[$empid][$datenow]['actoute'],"Bottom Top Right","","C");
			$pdf->Cell(18,5,$arr_ovt[$empid][$datenow]['actina'],"Bottom Top Right","","C");
			$pdf->Cell(18,5,$arr_ovt[$empid][$datenow]['actouta'],"Bottom Top Right","","C");
			$pdf->Cell(15,5,"","Bottom Right","","C");
			$pdf->Cell(70,5,strtolower($arr_ovt[$empid][$datenow]['descr']),"Bottom Right","","L");
			$pdf->Ln();
		}else{
			// MultiCell($w, $h, $txt, $border=0, $align='J', $fill=0, $ln=1, $x='', $y='', $reseth=true, $stretch=0, $ishtml=false, $autopadding=true, $maxh=0)
			// set color for background
			$pdf->Cell(10,10,$n,"Left Bottom Right","","C");
			$pdf->Cell(55,10,$name,"Bottom Right");
			$pdf->Cell(40,10,$position,"Bottom Right");
			$pdf->Cell(15,10,"","Bottom Right");
			$pdf->Cell(15,10,$arr_ovt[$empid][$datenow]['shiftin'],"Bottom Right","","C");
			$pdf->Cell(15,10,$arr_ovt[$empid][$datenow]['shiftout'],"Bottom Right","","C");
			$pdf->Cell(15,10,$arr_ovt[$empid][$datenow]['type'],"Bottom Right","","C");
			$pdf->Cell(18,10,"","Bottom Top Right","","C");
			$pdf->Cell(18,10,"","Bottom Top Right","","C");
			$pdf->Cell(18,10,$arr_ovt[$empid][$datenow]['splin'],"Bottom Top Right","","C");
			$pdf->Cell(18,10,$arr_ovt[$empid][$datenow]['splout'],"Bottom Top Right","","C");
			$pdf->Cell(18,10,$arr_ovt[$empid][$datenow]['actine'],"Bottom Top Right","","C");
			$pdf->Cell(18,10,$arr_ovt[$empid][$datenow]['actoute'],"Bottom Top Right","","C");
			$pdf->Cell(18,10,$arr_ovt[$empid][$datenow]['actina'],"Bottom Top Right","","C");
			$pdf->Cell(18,10,$arr_ovt[$empid][$datenow]['actouta'],"Bottom Top Right","","C");
			$pdf->Cell(15,10,"","Bottom Right","","C");
			$pdf->SetFillColor(255, 255, 255);
			$pdf->MultiCell(70, 5, strtolower($arr_ovt[$empid][$datenow]['descr']), 1, 'J', 0, 0, '', '', true, 0, false, true, 0);
			//$pdf->Ln();
		}
	}
	
	function kop(){
		global $pdf;
		global $n;
		global $arr_month;
		global $date;
		global $month;
		global $year;
		global $deptid;
		global $day;
		global $companylogo;

		$pdf->AddPage();
	
		$judul="P.T. SUMISHO GLOBAL LOGISTICS INDONESIA";
		$sub="P.T. SUMISHO GLOBAL LOGISTICS";
		$alamat=" ";//"EJIP Industrial Park Plot 8E, Lemahabang - Bekasi 17550";
		$tlp=" ";//"Telp. (021)8970350     Fax. (021)8970303";
		$ket="OVERTIME REQUEST APPLICATION / REPORT";
		
		$w=180;	
		$pdf->SetLineWidth(0.10); //ketebalan garisnya
		
		
		$pdf->Ln();
			if(!empty($companylogo)){$pdf->Image($companylogo,12,4,28,28);}
			$pdf->SetFont('Times','B','14');
			$pdf->Cell(40,4,"");
			$pdf->Cell(100,4, $judul);
		
		$pdf->Ln();
			$pdf->Cell(95,4,"");
			$pdf->Cell(95,4,"");
			$pdf->Cell(40,4,"","Left Top Right");
			$pdf->Cell(40,4,"","Top Right");
			$pdf->SetFont('Times','B','12');
			$pdf->Cell(80,4,"Approval","Top Right","","C");
			$pdf->Cell(40,4,"","Top Right");
		
		$pdf->Ln();
			$pdf->Cell(95,4,"");
			$pdf->Cell(95,4,"");
			$pdf->SetFont('Times','B','12');
			$pdf->Cell(40,4,"Prepared by","Left Bottom Right","","C");
			$pdf->Cell(40,4,"Checked by","Bottom Right","","C");
			$pdf->Cell(40,4,"Overtime Plan","Top Bottom Right","","C");
			$pdf->Cell(40,4,"Actual Overtime","Top Bottom Right","","C");
			$pdf->Cell(40,4,"Acknowledged by","Bottom Right","","C");
			
		$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(95,4,"");
			$pdf->Cell(95,10,"");
			$pdf->Cell(40,10,"","Left Right","","C");
			$pdf->Cell(40,10,"","Right","","C");
			$pdf->Cell(40,10,"","Right","","C");
			$pdf->Cell(40,10,"","Right","","C");
			$pdf->Cell(40,10,"","Right","","C");

		
		$pdf->Ln();
			$pdf->SetFont('Times','B','14');
			$pdf->Cell(95,4, $ket);
			$pdf->Cell(95,10,"");
			$pdf->Cell(40,10,"","Left Right","","C");
			$pdf->Cell(40,10,"","Right","","C");
			$pdf->Cell(40,10,"","Right","","C");
			$pdf->Cell(40,10,"","Right","","C");
			$pdf->Cell(40,10,"","Right","","C");
		
		$pdf->Ln();
			$pdf->SetFont('Times','B','12');
			$pdf->Cell(95,10, "Day, Date           ".$day.", ".$arr_month[$month]." ".$date.", ".$year);		
			$pdf->Cell(95,10,"");
			$pdf->Cell(40,10,"","Left Bottom Right","","C");
			$pdf->SetFont('Times','','10');
			$pdf->Cell(40,10,"Supervisor","Bottom Right","","C");
			$pdf->Cell(40,10,"Manager","Bottom Right","","C");
			$pdf->Cell(40,10,"Manager","Bottom Right","","C");
			$pdf->Cell(40,10,"HR Dept","Bottom Right","","C");
			
		$pdf->Ln();
			$pdf->SetFont('Times','B','12');
			$pdf->Cell(95,10,"Dept./Section                 ".$deptid);		
		$pdf->Ln();		
			$pdf->SetFont('Times','B','11');
			/*Header*/
			$pdf->Cell(10,5,"","Left Top");
			$pdf->Cell(55,5,"","Left Top");
			$pdf->Cell(40,5,"","Left Top");
			$pdf->Cell(15,5,"","Left Top");
			$pdf->Cell(45,5,"Working Hour","Left Top","","C");
			$pdf->Cell(72,5,"Overtime Plan","Left Top","","C");
			$pdf->Cell(72,5,"Actual Overtime","Left Top","","C");
			$pdf->Cell(15,5,"Agreed","Left Top","","C");
			$pdf->Cell(70,5,"","Left Top Right");
			
		$pdf->Ln();	
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(10,5,"No.","Left","","C");
			$pdf->Cell(55,5,"Name","Left","","C");
			$pdf->Cell(40,5,"Position","Left","","C");
			$pdf->Cell(15,5,"TBM","Left","","C");
			$pdf->Cell(15,5,"","Top Left","","C");
			$pdf->Cell(15,5,"","Top Left","","C");
			$pdf->Cell(15,5,"","Top Left","","C");
			$pdf->Cell(36,5,"Before Working Hour","Top Left","","C");
			$pdf->Cell(36,5,"After Working Hour","Top Left","","C");
			$pdf->Cell(36,5,"Before Working Hour","Top Left","","C");
			$pdf->Cell(36,5,"After Working Hour","Top Left","","C");
			$pdf->Cell(15,5,"By","Left","","C");
			$pdf->Cell(70,5,"Job Description","Left Right","","C");
		
		$pdf->Ln();		
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(10,5,"","Left Bottom Right");
			$pdf->Cell(55,5,"","Bottom Right");
			$pdf->Cell(40,5,"","Bottom Right");
			$pdf->Cell(15,5,"","Bottom Right");
			$pdf->Cell(15,5,"In","Bottom Right","","C");
			$pdf->Cell(15,5,"Out","Bottom Right","","C");
			$pdf->Cell(15,5,"Non/Shift","Bottom Right","","C");
			$pdf->Cell(18,5,"Start","Bottom Top Right","","C");
			$pdf->Cell(18,5,"Finish","Bottom Top Right","","C");
			$pdf->Cell(18,5,"Start","Bottom Top Right","","C");
			$pdf->Cell(18,5,"Finish","Bottom Top Right","","C");
			$pdf->Cell(18,5,"Start","Bottom Top Right","","C");
			$pdf->Cell(18,5,"Finish","Bottom Top Right","","C");
			$pdf->Cell(18,5,"Start","Bottom Top Right","","C");
			$pdf->Cell(18,5,"Finish","Bottom Top Right","","C");
			$pdf->Cell(15,5,"Empl.","Bottom Right","","C");
			$pdf->Cell(70,5,"","Bottom Right","","C");
		$pdf->Ln();
	}
	
	function footer(){
		global $pdf;
		/*Footer*/
		$pdf->Cell(65,5,"Remarks","Left  Right","","C");
		$pdf->Cell(329,5,"","Bottom Right");
		
		$pdf->Ln();		
			$pdf->Cell(65,5,"","Left Bottom  Right");
			$pdf->Cell(329,5,"","Bottom Right");
		
		$pdf->Ln();
		$pdf->Ln();
			$pdf->Cell(240,5,"");
			$pdf->Cell(20,5,"Note :");
			$pdf->Cell(50,5,"1. This Overtime Request Application / Report shall be effective as of 29 November 2006");
		
		$pdf->Ln();
		
		$pdf->Ln();
		
		$pdf->Cell(240,5,"");
		$pdf->Cell(20,5,"");
		$pdf->Cell(50,5,"2. Please submit this Overtime Request Application / Report to HRD within 2 days");
		
		$pdf->Ln();
		$pdf->Cell(65,5,"F.HRD-09 Rev.03");

	}
	
?>