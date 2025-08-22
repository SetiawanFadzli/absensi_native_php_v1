<?php
function leaveprocess(){
	global $strsql;
	global $datelastyear;
	$strleaveprocess=$data; //"01-jan";//perhitungan cuti setiap n tgl dan n bulan setiap tahunnya
	$strdayprocess=substr($strleaveprocess,0,strlen($strleaveprocess)-strlen(strstr($strleaveprocess,"-")));
    $strdayprocess =sprintf("%02d", $strdayprocess);
    $strmonthprocess = substr($strleaveprocess,3,3);
    $datelastyear = date('Y')-2;
	$datelastyear  = $datelastyear."-12-31";
	
	$datbefyear= date("Y-m-d",mktime(0, 0, 0, date("m")-1 , date("d"), date("Y")));
/*	
	echo "strdayprocess :".$strdayprocess."<br/>";
	echo "strmonthprocess :".$strmonthprocess."<br/>";
	echo "strmonthprocess :".$strmonthprocess."<br/>";
	echo "now day :".(int)sprintf("%02d", date('d'))."<br/>";
	echo "now month :".strtolower(date('m'))."<br/>";
	echo "last year :".$datelastyear."<br/>";
*/	
    //Perhitungan lahir cuti tahunan / annual leave birth calculation	
    //If (((int)$strdayprocess <=(int)sprintf("%02d", date('d'))) and (strtolower($strmonthprocess)==strtolower(date('m')))) {
		$strsql="select datediff('$datelastyear', hiredate) as selisih,empid,hiredate,leavecredits,leaveupdate,maxcredits,empstsid 
		from `tbempinfa` where empstsid<>'3,Not Active'";	

		calculationleave();
	//}//endif
	
	//perhitungan dapat cuti setiap bulan
	/*
	If ((int)$strdayprocess ==(int)sprintf("%02d", date('d'))) {		
		$strsql="select datediff('$datelastyear', `hiredate`) as `selisih`, `empid`, `hiredate`, 
				`leavecredits`, `leaveupdate`, `maxcredits`	from `tbempinfa`";
				
		calculationleave();
	}
	*/
}//end function

function calculationleave(){
	global $strsql;
	global $datelastyear;
	global $tahun2;
	global $bulan2;
	global $hari2;
	
	$mysql=sql_query($strsql);		
	while($r=sql_fetch_array($mysql)){	
		$leavecredit=0;
		$leaveadd=0;
		$maxcredits=$r["maxcredits"]==''?"12":$r["maxcredits"];
		$empid=$r["empid"];
        If (!empty($r["hiredate"])){	
			if(substr($r['leaveupdate'],0,4) <> date("Y")){
				if (($r["selisih"]/365) >= 1){		//kalau sudah dapat setahun baru dapat hak cuti			  		
				

					$leavecredit2 = $r['leavecredits'];		//sisa tahun lalu			
					$leavecredit = 12;
					$leaveupdate=$r['leaveupdate']==''?"2003-01-01":$r['leaveupdate'];
					$hiredate=$r["hiredate"];
					
					$jd2 = date("Y")."-".date("m")."-".date("d");				
					$monthdiff=floor(dateDiff("-",$hiredate,$jd2)/30); //$monthdiff=floor(dateDiff("-",$leaveupdate,$jd2)/30);
					
					//echo "leaveupdate : ".$leaveupdate."<br/>";
					//echo "hiredate : ".$hiredate."<br/>";
					//echo "selisih bulan : ".$monthdiff."<br/>";exit;
					
					//set default
					$annualeave = $r["annualeave"]==''?"12":$r["annualeave"];

					If ($leavecredit > $maxcredits) {
						$leavecredit = $maxcredits;}

					If ($leavecredit != $r["leavecredits"]) {
						//edit
						$strsql="update `tbempinfa` set `leavecredits`='$leavecredit',	`leaveupdate`=now(), 
								`annualleave`='$annualeave', `maxcredits`='$maxcredits' where `empid`='$empid'";
						$hasil=sql_query($strsql);   
					}else{
						$strsql="update `tbempinfa` set `tbempinfa`.`leaveupdate`=now() where 
								`tbempinfa`.`empid`='$empid'";	
						$hasil=sql_query($strsql);   
					}//endif		 
				}else{				
					$now = substr($r['hiredate'],0,4)."-12-31";
					datediffForLeave($r['hiredate'],$now);

					if(substr($r['updateleave'],0,4) <> date("Y") and date("m-d") >= substr($r['hiredate'],5,5) and substr($r['hiredate'],0,4) <> date("Y")){						
						$strsql="update `tbempinfa` set `leavecredits`='$bulan2',	`leaveupdate`=now(), 
								`annualleave`='$bulan2', `maxcredits`='$maxcredits' where `empid`='$empid'";
								//echo "KURANG ".$strsql."<br>";
						$hasil=sql_query($strsql);   					
					}
					
					
					
				}
			}
		}//endif
	}//end while
}


function datediffForLeave($tgl1, $tgl2){
	global $tahun2;
	global $bulan2;
	global $hari2;

	$tgl1 = (is_string($tgl1) ? strtotime($tgl1) : $tgl1);

	$tgl2 = (is_string($tgl2) ? strtotime($tgl2) : $tgl2);
	$diff_secs = abs($tgl1 - $tgl2);
	$base_year = min(date("Y", $tgl1), date("Y", $tgl2));
	$diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);

	$tahun2 =  date("Y", $diff) - $base_year;

	$bulan2 = date("n", $diff) - 1;
	$hari2 = date("j", $diff) - 1;
}


function processMK(){
global $tahun;
global $bulan;
global $hari;
$now1 = date("Y")-1;
$now = $now1."-12-31";	

	$strsql = "select empid,hiredate,leavecredits,leaveupdate,maxcredits,mkUpdate,adLeaveUpdate,empstsid from `tbempinfa` where empstsid<>'3,Not Active'";
	$excstrsql = sql_query($strsql);
	while($data = sql_fetch_array($excstrsql)){
		$tahun = "";
		$bulan = "";
		$hari = "";
		
		datediff2($data['hiredate'],$now);
		
		if($data['empid'] <> "" and $data['mkUpdate'] <> $now){//update MK sehari 1 kali by novan
			$strsql = "UPDATE tbempinfa set mkYear = '".$tahun."', mkMonth = '".$bulan."', mkDay = '".$hari."', mkUpdate = '".$now."' where `empid` = '".$data['empid']."'";
			sql_query($strsql);
		}
			
		if(substr($data['adLeaveUpdate'],0,4) <> date("Y")){
			if($tahun <> 5){
				if($tahun >= 10 and $tahun < 15){
					$adLeave = 2;
				}elseif($tahun >= 15 and $tahun < 20){
					$adLeave = 4;
				}elseif($tahun >= 20){
					$adLeave = 5;
				}else{
					$adLeave = 0;
				}
				$strsql = "UPDATE tbempinfa set adLeave = '".$adLeave."', `adLeaveUpdate` = '".date("Y-m-d")."' where `empid` = '".$data['empid']."'";
				sql_query($strsql);							
			}
		}
		
		
	}
}

function datediff2($tgl1, $tgl2){
global $tahun;
global $bulan;
global $hari;

	$tgl1 = (is_string($tgl1) ? strtotime($tgl1) : $tgl1);

	$tgl2 = (is_string($tgl2) ? strtotime($tgl2) : $tgl2);
	$diff_secs = abs($tgl1 - $tgl2);
	$base_year = min(date("Y", $tgl1), date("Y", $tgl2));
	$diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);

	$tahun =  (date("Y", $diff) - $base_year);
	$bulan = date("n", $diff) - 1;
	$hari = date("j", $diff) - 1;
}



function dateDiff($dformat,  $beginDate,$endDate){
	$date_parts1=explode($dformat, $beginDate);
	$date_parts2=explode($dformat, $endDate);
	$start_date =gregoriantojd($date_parts1[1],$date_parts1[2], $date_parts1[0]);
	$end_date=gregoriantojd($date_parts2[1],$date_parts2[2], $date_parts2[0]);
	
	return $end_date - $start_date; 
}


function deducleave() {
	
	$query="SELECT empid,leavecredits,annualleave,leavecredits2,annualleave2,adLeave,empstsid FROM `tbempinfa` where empstsid<>'3,Not Active'";
	$strsql = sql_query($query);
	
	while($dt = sql_fetch_array($strsql)){	
		$empid=$dt['empid'];
		$annualleave=$dt['annualleave'];
		$oldleave=$dt['annualleave2'];
		$adleave=$dt['adLeave'];
		
		$totleave=0;
		$totleave=$annualleave+$oldleave+$adleave;
		
		$dtawal=date("Y")-1;
		$dtawal=dtawal."-12-16";//sesuai awal cut off
		$dtakhir=date("Y");//sesuai akhir cutt off
		$dtakhir=$dtakhir."-12-15";//date("Y-m-d");
		$totdeduc=0;
				
		$qry2="SELECT empid,datet,leaveid,during FROM `tbaleavea` where `empid` = '$empid' and (datet>='$dtawal' and datet<='$dtakhir') ORDER BY datet";
		$str2 = sql_query($qry2);
		
		while ($dt2 = sql_fetch_array($str2)){	
			$leaveidx=explode(",",$dt2['leaveid']);
			$leaveid=trim($leaveidx[0]);
			$during=$dt2['during'];
			//echo " empid ".$empid." leave ".$leaveid."<br>";
			$ada=0;
			$qry3="SELECT leaveid,reduceleave FROM `tbtleavea` WHERE `leaveid`='$leaveid' and reduceleave=1";
			//echo " empid ".$empid." leave ".$qry3."<br>";
			$str3 = sql_query($qry3);
			//$dt3 = sql_fetch_array($str3);
			if ($dt3 = @sql_fetch_array($str3)){
				$totdeduc=$totdeduc+$during;
				//echo " empid ".$empid." deduce ".$during."<br>";
			}
		}
		
		$dtawala=date("Y")."-01-01";
		$dtakhira=date("Y")+1;
		$dtakhira=$dtakhira."-01-01";
		$totdeduch=0;

		$qry1="SELECT count(`typedays`) as `ttldeduc` FROM `tbtholidaya` where (`typedays` = 1) and (holidaydate>='$dtawala' and holidaydate<'$dtakhira') ORDER BY holidaydate";
		$str1 = sql_query($qry1);
		$row=sql_fetch_array($str1);
		$totdeduch=$row['ttldeduc'];//jumlah leave public			
		
		$totleave=$totleave-($totdeduc+$totdeduch);

		$sql1 = "UPDATE tbempinfa set leavecredits = '$totleave' where `empid` = '$empid'";
		//if ($empid=="121016-E0656"){
		//echo " lv ".$sql1." th ".$dtakhir."<br>";
		//}
		$hasil=sql_query($sql1);							
		
	}
	
}