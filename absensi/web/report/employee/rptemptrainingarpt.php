<?php	
	
	require ("function_file/function_convertmoney.php");	
	include "function_file/function_cookies.php"; 
	require ("function_file/function_terbilang.php");	
	require ("function_file/function_crypt.php");		
	require ("function_file/function_pass.php");	
	require ("function_file/function_CekAccess.php");		
	require ("function_file/function_cutoff.php");
	
	require ("function_file/function_Pembulatan.php");
	
	require_once ("report/fpdf16/fpdf.php");	
	
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	global $arrholiday;
	global $arrOT;
	global $work_day;
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies('keico_username');
	$empid=str_replace("*","",$_GET['empid']);	
	$deptid=str_replace("*","",$_GET['deptid']);
	$titleid=str_replace("*","",$_GET['titleid']);
	$companyids=$_GET["companyid"];
	$category=$_GET["category"];
	$periode=$_GET["periode"];
	$process=$_GET['process'];
	$from_month=$_GET["from_month"];
	$from_years=$_GET['from_years'];
	$grpreport=$_GET['grpreport'];
		
	if ($process==1){ // Process = Salary
		$processpay="sly";
	}else if($process==2){ // Process = THR
		$processpay="thr";
	}else if($process==3){ // Process = Bonus
		$processpay="bns";
	}
	
	if (strtolower($category) == "2,daily"){
		if ($periode=="1"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end1_daily, $from_years));
		}else if ($periode=="2"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
		}else{
			$datepicker="0000-00-00";
			$datepicker2="0000-00-00";
		}
	}else if (strtolower($category) == "1,monthly" || strtolower($category) == "4,expatriat"){
		$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
		$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	}

    list($Y1, $M1, $D1)=explode("-", $datepicker);
    list($Y2, $M2, $D2)=explode("-", $datepicker2);
	
	setMyCookies("deptidpay", $deptid);
	setMyCookies("titleidpay", $titleid);
	setMyCookies("date_payslip", $datepicker2);
	setMyCookies("categorypay", $category);

	
	
	
	$arrmnth=array(1=>"Januari","Febuari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
	$mnth=$_GET['from_month'];
	
	$query="SELECT * FROM `tbtstandardworka` WHERE `yearfr` = '".$_POST['from_years']."'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$ttlwork=$r[$_POST['from_month'] + 0];
	
	if ($empid!=""){$myemp=" and b.`empid`='$empid'";}
	if ($deptid!=""){$mydept=" and b.`deptid`='$deptid'";}
	if ($titleid!=""){$mytitle=" and b.`titleid`='$titleid'";}
	
	$cekcompany=0;
		
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$query="SELECT * FROM `tbempinfa` WHERE `companyid`='$companyids' AND `divisionid`='DKA,Divisi Keuangan dan Administrasi' 
			AND `positionid`='MG,Manager'";
	$q=sql_query($query);
	$r=sql_fetch_array($q);
	$advisorName=trim(trim($r["firstname"]." ".$r["midname"])." ".$r["lastname"]);
	$advisorSign=$r["imagesignature"];
	$data=getMyCookies("queryemp");
	$query="SELECT `tbempinfa`.`empid`, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`, `tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`titleid`, `tbemptraininga`.`topic`, `tbemptraininga`.`provider`, `tbemptraininga`.`address`,  `tbemptraininga`.`datefr`,  `tbemptraininga`.`datetl`, `tbemptraininga`.`score`, `tbemptraininga`.`descr` FROM `tbempinfa` inner join `tbemptraininga` on `tbempinfa`.`empid`=`tbemptraininga`.`empid`";
	if($data<>""){
		$query.=" WHERE ".$data;
	}
	
	
	$sql = sql_query ($query);
	$r= sql_fetch_array($sql);
	
	if ($r[0]==""){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$ordpage=0;
		$pdf = new FPDF('P','mm', 'A3');
		$sql = sql_query ($query);
		// while($r = sql_fetch_array($sql)){

				cetak();
		// }
		
		$pdf->Output();
		$pdf->Close();
	}	
	
	function cetak(){
		global $query;
		global $sql;
		global $username;	
		global $pdf;
		global $r;
		global $kolomA1;
		global $kolomB1;
		global $kolomC1;
		global $kolomA2;
		global $kolomB2;
		global $kolomC2;
		global $ttlA;
		global $ttlB;
		global $ttlC;
		global $ttlAB;
		global $namecompany;
		global $ordpage;
		global $idmoney;
		global $idmoneyter;
		global $ttlter;
		global $datepicker;
		global $datepicker2;
		global $empid;
		global $category;
		global $paygroup;
		global $gp;
		global $otid;
		global $vslry;
		global $arrholiday;
		global $work_day;
		global $gaji;
		global $empcatid;
		global $empgrade;
		global $companyids;
		global $ttlAB_1;
		global $simbol;
		global $cut1;
		global $cut2;
		global $from_years;
		global $process;
		global $advisorSign;
		global $advisorName;
		global $rapel;
		global $iurantht;
        global $bpjsTK;
        global $bpjsT37;
		global $mnth;
		global $arrmnth;
		global $positionid;
		global $TRA;
		global $TRB;

       
		
		$pdf->AddPage();
		
		$pdf->SetFont('Times','B','7');
		
		// Garis
		$w=145;	
		$pdf->Cell(0, 3, "", 0, 1, 'L');		
		$pdf->Ln();
		$pdf->Ln();
		
		$pdf->SetLineWidth(0.25);
		$pdf->Cell(0, 3, "", 0, 1, 'L');			
	
		// Baris 1 Isi 3 Kolom
		$pdf->SetFont('Times','B','15');
		$pdf->Cell(160, 5, "PT. SUMISHO GLOBAL LOGISTICS INDONESIA");
		$pdf->SetFont('Times','B','7');
		$pdf->Cell(60, 5, "PIC",1,'','C');
		$pdf->Cell(60, 5, "Dept Head of HRD",1,'','C');
		$pdf->Ln();
		
		// Baris 2 Isi 3 Kolom
		$pdf->SetFont('Times','B','15');
		$pdf->Cell(160, 5, "LIST TRAINING EMPLOYEE");
		$pdf->Cell(60, 25, "",1);
		$pdf->Cell(60, 25, "",1);
		$pdf->Ln();
		$pdf->Ln();
		
		$pdf->SetFont('Times','B','7');
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(5, 5, "NO.",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(25, 5, "USER ID",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(30, 5, "NAME",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(30, 5, "DEPT/SECTION",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(20, 5, "POSITION",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(10, 5, "SEQ",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(15, 5, "FROM",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(15, 5, "TO",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(45, 5, "COURSE NAME",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(45, 5, "PROVIDER",1,"","C",1);
		$pdf->SetFillColor(201,201,201);
		$pdf->Cell(40, 5, "COURSE DESCRIPTION",1,"","C",1);
		$pdf->Ln();
		
		$n=0;
		$seq=1;
		$pdf->SetFont('Times','','6');
		
		
		while($r = sql_fetch_array($sql)){
			if($r['empid']==$empid){
				$seq++;
			}else{
				$seq=1;
			}
			$n++;
			$empid=$r['empid'];
			$name = $r['firstname']." ".$r['midname']." ".$r['lastname'];
			list($deptid,$dept)=explode(",",$r['deptid']);
			list($postid,$post)=explode(",",$r['titleid']);
			$datefr=$r['datefr'];
			$datetl=$r['datetl'];
			$topic=$r['topic'];
			$provider=$r['provider'];
			$desc=$r['descr'];
			
			$pdf->Cell(5, 3, $n,"Right Left");
			$pdf->Cell(25, 3, $empid,"Right");
			$pdf->Cell(30, 3, $name,"Right");
			$pdf->Cell(30, 3, $dept,"Right");
			$pdf->Cell(20, 3, $post,"Right");
			$pdf->Cell(10, 3, $seq,"Right");
			$pdf->Cell(15, 3, $datefr,"Right");
			$pdf->Cell(15, 3, $datetl,"Right");
			$pdf->Cell(45, 3, $topic,"Right");
			$pdf->Cell(45, 3, $provider,"Right");
			$pdf->Cell(40, 3, substr($desc,0,29),"Right");
			$pdf->Ln();
			
			
		}
		$pdf->Cell(5, 3, "","Bottom Left Right");
		$pdf->Cell(25, 3, "","Bottom Right");
		$pdf->Cell(30, 3, "","Bottom Right");
		$pdf->Cell(30, 3, "","Bottom Right");
		$pdf->Cell(20, 3, "","Bottom Right");
		$pdf->Cell(10, 3, "","Bottom Right");
		$pdf->Cell(15, 3, "","Bottom Right");
		$pdf->Cell(15, 3, "","Bottom Right");
		$pdf->Cell(45, 3, "","Bottom Right");
		$pdf->Cell(45, 3, "","Bottom Right");
		$pdf->Cell(40, 3, "","Bottom Right");
		$pdf->Ln();
				
	}
	
function selisihnormal($jam_masuk, $jam_keluar) {  
	global $datenow;

	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($H,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00":$s;
	$m2=(empty($m))?"00":$m;
	$h2=(empty($h))?"00":$H;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	//pulang pagi	
	if($dtAkhir < $dtAwal){
		$totaljam=date("H:s",(mktime(24, 0, 0, date("m"), date("d"), date("Y")) - $dtAwal) + $dtAkhir);
		$dtSelisih=$totaljam * 3600;		
	}else{
		$dtSelisih =$dtAkhir - $dtAwal;	
	}

	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60)- $jam[0];	
	$sisamenit2=abs($sisamenit*60);
	
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);
		
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);
}

function selisih($jam_masuk, $jam_keluar) {  
	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00": $s;
	$m2=(empty($m))?"00": $m;
	$h2=(empty($h))?"00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	$dtSelisih =$dtAkhir - $dtAwal;
	
	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	
	if (strlen($sisamenit2)<2) $sisamenit2="0" . $sisamenit2; 
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);
	
}

function selisihbedahari($jam_masuk, $tglmasuk, $jam_keluar, $tglkeluar) {  
	list($h,$m,$s) = explode(":", $jam_masuk);
	$s1=(empty($s))?"00":$s;
	$m1=(empty($m))?"00":$m;
	$h1=(empty($h))?"00":$h;
	$dtAwal = mktime($h1, $m1, $s1, substr($tglmasuk, 5, 2), substr($tglmasuk, 8, 2), substr($tglmasuk, 0, 4));
		
	list($h,$m,$s) = explode(":", $jam_keluar);
	$s2=(empty($s))?"00": $s;
	$m2=(empty($m))?"00": $m;
	$h2=(empty($h))?"00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, substr($tglkeluar, 5, 2),substr($tglkeluar, 8, 2), substr($tglkeluar, 0, 4));
	$dtSelisih =$dtAkhir - $dtAwal;
	
	$totalmenit=abs($dtSelisih / 60);	
	$jam =explode(".", $totalmenit / 60);
	$sisamenit=($totalmenit / 60) - $jam[0];	
	$sisamenit2=abs($sisamenit * 60);
	
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2; 
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);	
}

function setholiday($tgl){
	global $datenow; global $work_day; global $arrholiday;	
	
	for ($inth=1; $inth <= count($arrholiday); $inth++){		
		if ($arrholiday[$inth]["holidaydate"] == $tgl){		
			$work_day=2;
		}//endif
	}//end for 
}//function holiday