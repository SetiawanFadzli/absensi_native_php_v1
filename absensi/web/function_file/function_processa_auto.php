<?php
$host="localhost";
$database="db_hast_dv";
$dsn = "mysql:host={$host}; dbname={$database}";
$conn=new PDO($dsn, "root", "");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "Koneksi berhasil!";
}

function ExecuteData($strreport, $action=""){			
	global $empid;	global $firstname; global $companyid; global $divisionid; global $deptid; global $p;
	global $shiftid; global $groupid; global $chkpresent; global $chkabsent; global $chknotworking; 
	global $chkleave; global $keico_username; global $arrholiday; global $arrleave; global $intholiday;
	global $intleave; global $intshiftchange; global $arrshiftchange; global $intshift; global $arrshift;
	global $intrawdata;	global $arrrawdata;	global $intovertime; global $intschedule;
	global $arrschedule; global $shiftgroup;	global $intmonthlysheet; global $arrmonthlysheet; 
	global $datepicker; global $datepicker2; global $from_years; global $from_month;global $datenow; 
	global $from_date; global $to_years; global $to_month; global $to_date; global $otid; global $arrot;
	global $arrotr;global $strreport_param;global $datatitle; global $titleid; global $leaveemp; 
	global $dataempstsid;global $overtimeemp;global $rawdataemp; global $arrrawdataemp; global $titleid; 
	global $arrrawdataemptgl; global $tblhist; global $fieldhist; global $dataempresign; global $emp_resign; 
	global $scheduleemp;  global $bolschgroup; global $dataarrshift; global $dataarrshift1; global $dataarrshift2; 
	global $arrschedule1;global $arrlatepermita; global $arremplatepermita; global $arroutpermita; 
	global $arrrepermita; global $arrreempoutpermita; global $datareadot; global $emp_read_ot; global $companyids;
	global $arrrawdata;global $arrrawdataemptgl;global $arrrawdataemp;global $rawdataemp;global $histdaily;
	global $arrgroupsch;global $bolapusreport; global $posting; global $dtLock; global $arrQ; 	 
	global $arrN3; global $QN; global $QN2; global $QN3; global $arrHD; global $arrHM; global $arrN;  
	global $arrempoutpermita; global $countshift; global $shiftarr; global $arrfk; global $empstsid;
	global $data; global $fieldhist; global $titleid; global $arrN2; global $intcnt; global $histmonthly;
	global $ovt; global $reader; global $cut1; global $cut2; global $selEmpid; global $arrgetDataDay; global $dtto; global $dtfrom;
	global $count_shift_rmd; global $earlyout;global $strbreakdv; global $strinbreak;global $jambreak;global $mntbreak;global $datebreak;
	global $procCek; global $joindate;global $in_temp;
	
	
	
	// Set penampung query monthly sheet pertama kal 
	$arrN=1; // Variable nilai index sebuah array penampung query
	$arrN2=1; // Variable nilai index sebuah array penampung query history daily
	$arrN3=1; // Variable nilai index sebuah array penampung query history monthly
	$arrQ=array(); // Variable array penampung query 
	$arrHD=array(); // Variable array penampung query history daily
	$arrHM=array(); // Variable array penampung query history monthly
	$QN=0; // Variable penjumlah data dalam satuan, Max data 1000
	$QN2=0; // Variable penjumlah data dalam satuan, Max data 1000 (history daily)
	$QN3=0; // Variable penjumlah data dalam satuan, Max data 1000 (history monthly) 
	
	$strreport_param= $strreport;//definisi nama eksekusi data
	list($from_years, $from_month, $from_date) =explode("-", $datepicker);
	
			
	if(empty($from_years)) $from_years=$_POST['from_years'];
	if(empty($from_month)) $from_month=$_POST['from_month'];
	
	list($to_years, $to_month, $to_date) =explode("-", $datepicker2);		
	if(empty($to_years)) $to_years=$_POST['to_years'];
	if(empty($to_month)) $to_month=$_POST['to_month'];

	$dataemp= array();
	$datashift= array();
	$datagroup= array();
	$dataot=array();
	$arrot=array();
	$fromdate=$from_date;
	$todate=$to_date;
	$category=$_POST['category'];//baca kategori dari proses payroll
	
		
	
	if($strreport == 'kelola'){//ini untuk kirim data ke tabel kelola
		$keico_username='admin';
	}
	
	
	//=========================================================================
	
	//===============================================PROSES PENGOLAHAN DATA=====================================================
	// Set search filter
	$WH="";
	$WH2="";
	if($empid != "")$WH.=" AND b.`empid`='$empid'";
	if($companyid != "")$WH.=" AND b.`companyid`='$companyid'";
	if($divisionid != "")$WH.=" AND b.`divisionid`='$divisionid'";
	
	if($deptid != "")$WH.=" AND b.`deptid`='$deptid'";
	if($titleid != "")$WH.=" AND b.`titleid`='$titleid'";
	
	$dtawal_hol = mktime(0, 0, 0, $from_month, $from_date-1, $from_years);
	$dtfrom_hol=date("Y-m-d",$dtawal_hol);
	
	$dtfrom=$from_years."-".$from_month."-".$from_date;
	$dtto=$to_years."-".$to_month."-".$to_date;
	
	// echo "91 =>".$dtfrom_hol."<br/>";
	// exit;
	
	//load holiday berdasarkan tanggal dan simpan di memory
	$intholiday=0;
	$arrHol=array();
	$calc=0;				
	$sqlR="SELECT `holidaydate`, `reoccurrence`, `calculation`,`reliday`, `descr` FROM `tbtholidaya` WHERE `holidaydate` 
		  BETWEEN '$dtfrom_hol' AND '$dtto' ORDER BY `holidaydate` ASC";
	
	$RqueryR=mysql_query($sqlR);
	
	while ($r=mysql_fetch_array($RqueryR)){ 			
		if ($r["calculation"] <= 1){
			$intholiday++;	
			$arrholiday[$intholiday]=array("holidaydate" => $r["holidaydate"], "reoccurrence" => $r["reoccurrence"],
										   "reliday" => $r["reliday"],"calculation" => $r["calculation"], "descr" => $r["descr"],
										   "index" => $intholiday);
			$arrHol[$intholiday]=$r["holidaydate"];
		} else {				
			$intd=0;
			
			for ($calc=1; $calc <= $data["calculation"]; $calc++){				
				$intholiday++;			
							
				$tgl = $r["holidaydate"];
				$newdate = strtotime('+' . $intd . ' day', strtotime($tgl));
				$newdate = date('Y-m-d', $newdate);	
				$arrholiday[$intholiday]=array("holidaydate" => $newdate, "reoccurrence" => $r["reoccurrence"], 
											   "reliday" => $r["reliday"],"calculation" => $r["calculation"], "descr" => $r["descr"], 
											   "index" => $intholiday);
				$arrHol[$intholiday]=$newdate;							   
				$intd++	;
			}//end for
		}//endif
	}//end while 
	
	//load leave berdasarkan tanggal dan simpan di memory		
	$intleave=0;
	$int=0;
	
	//load shift
	$intshift=0;		
	$sqlR="SELECT `shiftgroup`, `shiftname`, `shiftday`, `shiftworkname`, `shiftworktype`, `shiftin`, 
			`shiftout`, `shifttoleransi`, `shiftearlyin`, `shiftmaxout`, `shiftfkin`, `shiftfkout`, 
			`shiftcutbreak`, `shiftffwh`, `daylimit` FROM `tbtshifta`";
	$RqueryR=mysql_query($sqlR);	
	
	while($r=mysql_fetch_array($RqueryR)){ 
		$intshift++;
		$arrshift[$intshift]=array("shiftgroup" => $r['shiftgroup'], "shiftname" => $r['shiftname'], 
								   "shiftday" => $r["shiftday"], "shiftworkname" => $r['shiftworkname'], 
								   "shiftworktype" => $r['shiftworktype'], "shiftin" => $r['shiftin'], 
								   "shiftout" => $r['shiftout'], "shifttoleransi" => $r['shifttoleransi'], 
								   "shiftearlyin" => $r['shiftearlyin'], "shiftmaxout" => $r['shiftmaxout'], 
								   "shiftfkin" => $r['shiftfkin'], "shiftfkout" => $r['shiftfkout'], 
								   "shiftcutbreak" => $r['shiftcutbreak'], "shiftffwh" => $r['shiftffwh'], 
								   "daylimit" => $r['daylimit']);		
			
		$shiftarr[$r["shiftgroup"]]=$r["shiftworkname"];		
	}
	
	//baca function key		
	$sqlR="SELECT * FROM `tbtfka`";
	$RqueryR=mysql_query($sqlR);
	$r=mysql_fetch_array($RqueryR);
	
	if ($r){
		for ($int=0; $int <= 39; $int++){				
			$arrfk['fk' . $int]=$r['fk' . $int] ;
		}
	}
	
	//=====================================================================================================	
	
	// echo "161 =>".$empid;
	// exit;
	
	if($empid==""){
		$sqlR="SELECT * FROM `tbempinfa` where `empstsid` <> '3,Not Active'";
	}else{
		$sqlR="SELECT * FROM `tbempinfa` where `empid`='$empid'";
	}
	// $sqlR="SELECT * FROM `tbempinfa` where `empid`='ID010005761'";
	
	
	$sqlR2="";

	$intcnt=0;		
	$nt=0;	
	$nt2=0;
	$start=microtime(true);

	if($strreport == 'kelola'){
		$sqlR	=	"select * from `tbempinfa` where empid = '".$empid."'";
		$sqlR2	=	"select * from `tbempinfa`";
	}
	$RqueryR=mysql_query($sqlR);
	
	while($data=mysql_fetch_array($RqueryR)){
		$joindate = $data['hiredate'];//
		$int++;//
		$count_shift_rmd=0;
		
		if($selEmpid != "") $selEmpid.=", ";
		$selEmpid.="'".$data['empid']."'";
		
		$reader=$data["readertype"];
		
		SumMonthly();
		
		$empid=$data["empid"];
		
		monthlytimesheet();		
	}//end while
	$end=microtime(true);
	
	if($selEmpid == "") $selEmpid="''";
	
	// Insert daily and monthly
	$start=microtime(true);
	insAttd();
	$end=microtime(true);
}//end function 




function monthlytimesheet(){
	global $chkpresent; global $chkabsent; global $chknotworking; global $keico_username; global $boladatanggal; 
	global $chkleave; global $bolschedule; global $empid; global $datenow; global $datadatem; global $shiftfkin;
	global $shiftid; global $groupid; global $shiftout; global $shiftin; global $shiftearlyin; global $intleave;
	global $shifttoleransi; global $shiftmaxout; global $shiftfkout; global $shiftcutbreak_b; global $shiftffwh; 
	global $shiftcutbreak; global $leaveid; global $work_day; global $descr; global $timein; global $intholiday;
	global $timeout; global $otid; global $arrshift; global $intrawdata; global $arrrawdata; global $shiftgroup;
	global $strlate; global $strworking; global $to_date; global $strbreak; global $shiftbreakin; global $arrot;
	global $shiftbreakout; global $intshift; global $bolmonthlysheet; global $hourbreakout; global $histmonthly;
	global $intmonthlysheet; global $arrmonthlysheet; global $strovertimehour; global $from_years; global $arrQ;
	global $normalhour; global $datarecord; global $from_month; global $from_date; global $to_years; global $QN;
	global $to_month; global $arrHD; global $datepicker; global $arrgroupsch; global $datepicker2; global $arrN;
	global $hourbreakin; global $bolshiftchange;  global $bolschedule; global $strreport_param; global $titleid;
	global $tglout; global $tglin; global $emp_resign; global $arrrawdataemp; global $datadatem; global $spl_in; 
	global $daysago; global $spl_out; global $rawdataemp; global $strworking; global $totalbreak; global $arrN2;
	global $intcnt;	global $histdaily; global $dtLock; global $intloop; global $arrN3; global $QN2; global $QN3; 	
	global $arrHM; global $reader; global $latebreak;global $arrotreg; global $arrothol; global $leave_late; 
	global $data; global $groupid_x; global $break_ot; global $start_early; global $end_early; global $start_after; global $end_after;
	global $count_shift_rmd; global $earlyout; global $jambreak; global $nodein; global $joindate;global $in_temp;
	
	
	
	//============================================================================
	// By Rahim Pulungan
	// Pengertian variable penampung bulk data / multiple insert
	// Data Daily, Monthly, Hist Monthly selalu kosong
	// Apabila pada tanggal diproses terdapat data dalam Hist Daily maka tidak perlu diproses
	// Setiap akhir proses akan dimasukan kedalam variable array untuk dijadikan satu variable
	// yang dibuat untuk diproses kedalam database. (tidak diproses satu-satu)
	//============================================================================
	
	$nows=date('Y-m-d h:i:s');
	$divisionid=$data['divisionid'];
	$deptid=$data['deptid'];
	$titleid=$data['titleid'];
	$positionid=$data['positionid'];
	$groupid_x=$data['shiftid'];//group shift
	// $groupid_x="staff730";
	
	$cekMonth=0;
	$datadatem=array();//untuk penyimpanan di memory tanggal yang ada di monthlytimesheet
	$pdatem=0;	
	$yr=""; // Variable penampung nilai berupa tahun
	
	$DAILY=""; // Variable Query penampung untuk daily
	$MONTHLY=""; // Variable Query penampung untuk monthly
	$DAILYHIST=""; // Variable Query penampung untuk history daily
	$MONTHLYHIST=""; // Variable Query penampung untuk history monthly
	$KELOLA="";
	$arrotreg=0;
	$arrothol=0;
	// Set variable tanggal yang di pilih oleh user
	$a = $from_date-1; $b = $from_month; $c = $from_years; //lihat tanggal dibelakang antisipasi mereka pulang malam smpai lewat hari agar tidak dibawa lagi
	$d = $to_date; $e = $to_month; $f = $to_years;
	
	 //Gets Unix timestamp START DATE 
	$datefrom = mktime(0, 0, 0, $b, $a, $c);
	
	//Gets Unix timestamp END DATE	
	$dateend = mktime(0, 0, 0, $e, $d, $f);
		
	//Calcuates Difference
	$difference = ($dateend-$datefrom); 		
	
	//Calculates Days Old	
	$daysago = floor($difference / 86400); 	
	$g=0;
	
	for ($p=0;$p <=$daysago;$p++){
		$QN++; // Merupakan query Number penampung nilai array
		$g++;
		
		if ($p != 0) $datefrom += 86400; 
		
		$datenow=date('Y-m-d', $datefrom);
		
		// echo "291 =>".$shiftid."==".$datenow."<br/>";
		// if($datenow>=$joindate){
		// Menset var array tahun untuk pertama kali
		if($yr == ""){
			$yr=substr($datenow, 0, 4);
			$arrY[]=$yr;
		}
		
		// Memasukan query yang sudah di set kedalam memory lalu mengosongkan kembali variable bersangkutan
		if($yr != substr($datenow, 0, 4)){
			$yr=substr($datenow, 0, 4);
			$arrY[]=$yr;
		}
		
		if($histdaily[$empid][$datenow]["date"] != $datenow){				
			$datadatem    = array();//untuk penyimpanan di memory tanggal yang ada di monthlytimesheet
			$leaveid=''; $timein=''; $timeout=''; $projectid=''; $normalhour=''; $remark=''; $descr='';
			$strlate=''; $strworking=''; $work_day=''; $strovertimehour=''; $pdatem=0;	
			$boladatanggal=0;
		
			//if($histdaily[$empid][$datenow]["flags"] === true) $boladatanggal=1;
		
			if ($boladatanggal==0){
				$break_ot="";
				$bolmonthlysheet=0;	
				$groupid=$arrgroupsch[$datenow];
				
				// echo "318 =>".$groupid."==".$datenow."<br/>";
				//baca holiday
				holiday($datenow);
				
				//baca data raw
				rawdata($datenow);
				//baca overtime
				list($jam, $menit) = explode(":", ($strovertimehour));			
				$menit=(int)(empty($menit))? "00": $menit / 60;
				$jam=(int)((empty($jam))? "00": $jam);
				$totalot=($strovertimehour);
				
				$timein1=''; $timeout1='';
				
				//khusus pas untuk yang cutt off
				if ($p==0){
					if ($timein=="" && $timeout==""){
						//cek ada in apa tidak
						$fnd=$arrrawdataemp[$empid][$datenow];
						
						if ($fnd != 0){
							$fnd=$arrrawdataemp[$empid][$datenow];	
							
							if ($fnd == 30){
								$bacaraw=@explode("^_^", $rawdataemp[$fnd]);	
								$timein="00:00";
								$timeout=$bacaraw[2];
								
								list($y, $m, $d)=explode("-", $tglin);
								list($h, $i)=explode(":", $timein);
								list($h2, $i2)=explode(":", $timeout);
								
								$strworkin=mktime(intval($h), intval($i), 0, intval($m), intval($d), intval($y));
								$strworkout=mktime(intval($h2), intval($i2), 0, intval($m), intval($d), intval($y));
								$strworking=date("H:i", mktime(0, (($strworkout-$strworkin) / 60), 0, 0, 0, 0));
								$descr.=($descr == "")? " : Present": $descr;
							}
						}//
					}
				}
			
				// Apabila tanggal resign karyawan dari tanggal yang diproses	
				//============================================
				if ($emp_resign <= $datenow){
					$timein="";
					$timeout="";
					$normalhour='00:00';
					$strworking='00:00';
					$descr.=' : Resign';
				}
				//============================================
				
				$timein=(is_null($timein))? "": $timein;
				$timeout=(is_null($timeout))? "": $timeout;
					
				if ($tglin != '' and $tglout != ''){					
					list($years, $months, $days)=explode("-", $datenow);
					
					$timein = substr($timein, 0,5);
					$timeout = substr($timeout, 0,5);
					
					// Hitung jumlah overtime perLevel jam
					//============================================
					$arrot=array();		
					
					if(floatval($totalot) > 0 && !is_null($totalot)){ 						
						calc_overtime($otid, $totalot, $work_day);
					}
					//============================================ 
					
					$strlate=(is_null($strlate) || trim($strlate) == "")? '00:00': $strlate;
					
					// echo "786 datenow =>".$datenow." == ".$strlate."<br/>";
					
					if ($leave_late=='1'){$strlate='00:00';}//jika di tabel leave latenya yes
					
					$strworking=(is_null($strworking) || trim($strworking) == "")? '00:00': $strworking;
					$normalhour=(is_null($normalhour) || trim($normalhour) == "")? '00:00': $normalhour;
					$totalot=floatval($totalot);
					$descr=($descr == "")? "Record Not Found": $descr;
					
					for($h=1; $h <= 4; $h++){
						$arrot[$h]=(is_null($arrot[$h]))? 0: $arrot[$h];
					}//
					
					$script="'$empid', '$datenow', '$shiftid', '$leaveid', '".trim($timein)."', '".trim($timeout)."', ";
					$script.="'$hourbreakout', '".trim($hourbreakin)."', '".trim($strlate)."', '".trim($latebreak)."', '".trim($strworking)."', ";
					$script.="'$projectid', '".$normalhour."', '$spl_in', '$spl_out', '$arrot[1]', '$arrot[2]', '$arrot[3]', ";
					$script.="'$arrot[4]', '$totalot', '$tglout', '".intval($work_day)."', '$totalbreak', '".trim($descr)."','$break_ot','$earlyout', '$jambreak'";
					
					$scripth="'$empid', '$divisionid', '$deptid', '$positionid', '$titleid',  '$datenow', '$shiftid', '$leaveid', '".trim($timein)."', '".trim($timeout)."', ";
					$scripth.="'$hourbreakout', '".trim($hourbreakin)."', '".trim($strlate)."', '".trim($latebreak)."', '".trim($strworking)."', ";
					$scripth.="'$projectid', '".$normalhour."', '$spl_in', '$spl_out', '$arrot[1]', '$arrot[2]', '$arrot[3]', ";
					$scripth.="'$arrot[4]', '$totalot', '$tglout', '".intval($work_day)."', '$totalbreak', '".trim($descr)."','$break_ot'";
					
					$DAILY="('$keico_username', {$script})";
						
					$DAILYHIST="({$scripth}, '0')"; 
			
					$script="'$empid', '$datenow', 'c', '$shiftid', '$leaveid', '".trim($timein)."', '".trim($timeout)."', ";
					$script.="'$tglout', '$projectid', '$normalhour', '$totalot', '".trim($descr)."', '".intval($work_day)."', ";
					$script.="'$totalbreak', '".trim($strlate)."', '', '$start_early', '$end_early', '$start_after', '$end_after','$shiftin','$shiftout','$count_shift_rmd'";							
										
					$MONTHLY="('$keico_username', {$script})";
					
					$MONTHLYHIST="({$script}, '0')";
					
					if($strreport_param == 'kelola'){
						$KELOLA='';
							
						if ($timein<>'' or $timeout<>''){
							//cek dulu deh kedalam database, jika sudah ada jangan diinsert
							//$sql1="select * from `sys_vtrs_employee_absen` where `attendance_id`='$empid' and `datein_ac`='$datenow $timein' and `dateout_ac`='$tglout $timeout'";
							$sql1="select * from `sys_vtrs_employee_absen` where `attendance_id`='$empid' and `datein_sc`='$datenow $shiftin' and `dateout_sc`='$datenow $shiftout'";
							$mysql=mysql_query($sql1);
							$r=mysql_fetch_array($mysql);
							
							if($r){
								//hapus
								$sql2="delete from `sys_vtrs_employee_absen` where `attendance_id`='$empid' and `datein_sc`='$datenow $shiftin' and `dateout_sc`='$datenow $shiftout'";
								$mysql=mysql_query($sql2);
							}	
							
							$empidk=substr($empid,3,8);
							$script1="'$nodein','$empid','$shiftid','$datenow $shiftin','$datenow $shiftout','$datenow $timein','$tglout $timeout','1','','$nows','99',''";
							
							$KELOLA="({$script1})";							
						}
					}
				}
			}
		}else{
			$DAILY="('$keico_username', ". $histdaily[$empid][$datenow]["query"] . ")";
			
			if($empid <> $GLOBALS['tmpempid']){
				$GLOBALS['tmpempid']=$empid;
				$GLOBALS['countemp']++;
			}
			
			$MONTHLY="('$keico_username', ".$histmonthly[$empid][$datenow]["query"].")";
				
			$MONTHLYHIST="(".$histmonthly[$empid][$datenow]["query"].", '1')";
		}
		
		if($QN == 1001){
			$QN=1; // Mengembalikan nilai Query Number menjadi normal kembali
			$arrN++;
		}
		
		if($DAILYHIST != ""){
			$QN2++;
			
			if($QN2== 1001){
				$QN2=1;
				$arrN2++;
			}
			
			$arrHD[$yr][$arrN2][$QN2]=$DAILYHIST;
		}	
		
		if($MONTHLYHIST != ""){	
			$QN3++;	
				
			if($QN3== 1001){
				$QN3=1;
				$arrN3++;
			}
			
			$arrHM[$yr][$arrN3][$QN3]=$MONTHLYHIST;
		}		
		
		$arrQ[$arrN][$QN]["daily"]=$DAILY;
		$arrQ[$arrN][$QN]["monthly"]=$MONTHLY;
		$arrQ[$arrN][$QN]["kelola"]=$KELOLA;
		// }
	}	
}//end function

function rawdata($datenow){
	global $datenow; global $groupid; global $shiftgroup; global $empid; global $timein; global $intrawdata;  
	global $datarecord; global $adadatarecord; global $intshift; global $arrshift; global $arrempoutpermita; 
	global $shiftin; global $shiftout; global $shifttoleransi; global $arrrawdataemptgl; global $arrrawdata;
	global $shiftearlyin; global $shiftmaxout; global $shiftfkin; global $shiftfkout; global $shiftcutbreak; 
	global $titleid; global $descr; global $shiftid; global $strlate; global $shiftbreakin; global $timeout; 
	global $shiftcutbreak_b; global $normalhour; global $bolschedule; global $strovertimehour; global $intr; 
	global $overtimein;	global $overtimeout; global $overtimecutbreak; global $overtimeffwh; global $spl_in; 
	global $work_day; global $hourbreakout; global $hourbreakin; global $totalbreak; global $bolshiftchange; 
	global $bolschedule; global $tglout; global $tglin; global $empstsid; global $strbreak; global $spl_out; 
	global $overtimeemp; global $shiftffwh; global $arrrawdataemp; global $datatitle; global $arroutpermita; 
	global $strworking; global $rawdataemp; global $shiftbreakout; global $arrrepermita; 
	global $arrlatepermita; global $daymaxlimit; global $arrgroupsch; global $datadatem; 
	global $arremplatepermita; global $arrreempoutpermita; global $reader; global $arrholiday; global $latebreak;
	global $flag_record;global $flag_record1;  global $groupid_x;global $break_ot; global $earlyout;
	global $jamearly;global $mntearly;global $strbreakdv; global $strinbreak;global $jambreak;global $mntbreak;global $datebreak;
	global $reader; global $cutout_rmd; global $in_temp;
	//============================================================================
	// By Rahim Pulungan
	// Pengertian variable penampung raw data
	// Semua penampung raw data di buat didalam fungsi sumMonthly
	// $arrrawdata berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai array
	//        time, fk, nodeid, dan flag		
	// $arrrawdataemp berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai fk
	// $arrrawdataemptgl berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai 1
	// $rawdataemp berupa array dengan key empid dan key tanggal dan variable tersebut berisikan nilai array
	// time, fk, nodeid, dan flag		
	//============================================================================
	
	$adadatarecord=0; $hourbreakout=""; $hourbreakin=""; $totalbreak=""; $timein=""; $timeout=""; $shiftid=""; 
	$jam_isti=""; $spl_in=''; $spl_out=''; $latebreak="";$earlyout = ""; $jambreak="";
	
	//cek ada tggl nya gak	
	//antisipasi jika tanggalnya > 1	
	$index	=	0;
	$rd		=	$rawdataemp[$empid][$datenow];	

	if(is_array($rd)){		
		for($i=0; $i < count($rd); $i++){
			$bacaraw=@explode("^_^", $rd[$i]);			
			$mode=intval($bacaraw[4]);			
			
			if($bacaraw[1] == '30'){
				$index++;
			}
			
			if ($bacaraw[1] != '30'){
				$index--;
				break;
			}

//			}
		}
	}	
	
	// Apabila nilai index tidak bernilai kosong
	if ($index != "" || $index >= 0){
		
		// Apabila index bernilai 0 atau group shift bernilai driver
		if($index != "" || $index >= 0 || (strtolower($shiftgroup) == 'driver')){	
	
			// Ambil data dari variable array raw data dengan index yang sudah ditentukan
			$bacaraw=@explode("^_^", $rd[0]); 
			// Apabila data raw array index 1 bernilai tidak sama 30 atau group shift bernilai driver	
			
			//if ($bacaraw[1] != "30" || strtolower($shiftgroup) == 'driver'){			
			if (strtolower($shiftgroup) != 'driver'){			
				
				$adadatarecord++;				
				
				// Cari schedule code berdasarkan shift dengan tanggal yang ditentukan
				schedule($datenow);	
				 
				// Set variable berisikan data raw berupa waktu
				$timeraw=$bacaraw[0];		
				$datarecord=$bacaraw[0];
				
				// Set default variable daymaxlimit bernilai 1 apabila sebelumnya bernilai 0
				// Nilai awal variable daymaxlimit berada dalam fungsi shift
				if ($daymaxlimit == 0) $daymaxlimit=1;
				
				// Pecah tanggal
				list($a, $b, $c)=explode("-", $datenow);
				
				// Set variable tglses dengan nilai tanggal yang ditentukan ditambah 1 hari
				$tglses=dateadd(0, 0, 0, $b, $c, $a, $daymaxlimit, "hari", "short", "-");	
				
				// Set nilai awal variable timein dan timeout menjadi blank 		  
				$timein=''; $timeout='';
				
				// Cari shift code berdasarkan grup shift dengan tanggal yang ditentukan
				
				shift($datenow,$tglses);
				
				// Proses absence untuk mendapatka waktu masuk dan waktu keluar
				def_inout($empid, $datenow, $tglses, $timeraw);
				
				if($timeout!=""){
					$timeout = date("H:i",strtotime($timeout));
				}
				
				if(strtotime($timeout) < strtotime($shiftout)){
					if($tglout==$tglin){//LOG-20161102
						//$jamearly= floor((strtotime($timeout) % 86400) /3600);
						//$mntearly= floor((strtotime($timeout) %3600) /60);
						// exit;
						if ($cutout_rmd<>''){
							read_ramadhan($tglin);
							$trmdh="00:".$cutout_rmd;
							 // echo "Puasa ".$datenow." awal pulang ".$shiftout." ramadahan".$trmdh."<br>";
							$shiftout=selisihjambreak2($trmdh,$shiftout);
							// echo "ahir ".$datenow."--".$shiftout."==>".$cutout_rmd."<br>";
						}
						 // echo "cek awal ".$datenow." awal pulang ".$shiftout." TO ".$timeout."<br>";
						if (strtotime($shiftout)>strtotime($timeout)) {
							$earlyout = strtotime($shiftout) - strtotime($timeout);
						

							$jamearly= floor(($earlyout % 86400) /3600);
							$mntearly= floor(($earlyout %3600) /60);
							$earlyout = strtotime($jamearly.":".$mntearly);
							$earlyout = date("H:i",$earlyout);
						}
						// echo "early out ".$datenow."--".$earlyout."<br>";
					}
				}
				
				// Apabila in dan outnya sudah didefinisikan	
				if ($timein != '' and $timeout != ''){ 	
					//Hitung late					
					//=============================================================================
					// Pecah waktu variable timein
					list($a, $b)=explode(":", $timein);
					$mkin=mktime(intval($a), intval($b), 0, 0, 0, 0);
					
					// Pecah waktu variable shiftin
					list($a, $b)=explode(":", $shiftin);
					$mksin=mktime(intval($a), intval($b), 0, 0, 0, 0);
					
					// echo "635 =>".$shiftin."<br/>";
					//hohoho kagak 
					if ($work_day == '0'){
						if($empid=="ID019301485" && $datenow=="2018-08-06"){
							// echo "914 mkin =>".$mkin."<br/>";
							// echo "915 mkin =>".$mksin."<br/>";
						}
						// Apabila variable waktu timein lebih besar dari waktu shiftin
						if ($mkin > $mksin){ 
							// Hitung selisih waktu dari variable timein dengan shiftin
							$strlate=selisih($shiftin, $timein);
							
							// Perbandingan late toleransi	
							//==================================================
							// Pecah variable waktu strlate
							list($a, $b) = explode(":", $strlate);		
							
							// Apabila variable strlate lebih kecil atau sama dengan shifttoleransi
							// maka set variable strlate menjadi '00:00'
							if($empid=="ID019301485" && $datenow=="2018-08-06"){
								// echo "929 =>".$strlate."<br/>";
							}
							if (intval(substr($a * 60 + $b, -2, 2)) <= intval($shifttoleransi)){ 
								$strlate="00:00";	
							}
							
							if($empid=="ID019301485" && $datenow=="2018-08-06"){
								// echo "934 =>".$strlate."<br/>";
							}
							// echo "1061 =".$datenow." ==".$strlate."<br/>";
							// Apabila nilai variable strlate tidak sama '00:00' atau '' 
							if ($strlate != '00:00' || $strlate != ''){
								// Baca late permit
								
								if ($arrlatepermita != ''){
									// Cari kombinasi tanggal dengan empid dalam variable aray arrlatepermita
									$index=array_search($datenow . "^_^" . $empid, $arrlatepermita);		
									
									// Apabila variable index bernilai						  									
									if ($index){						
										// Pecah variable array arremplatepermita dengan key index yang sudah
										// ditentukan sebelumnya
									
										list($a, $b, $c)=@explode("^_^", $arremplatepermita[$index]);
										
										// Apabila hasil pemecahan dengan index 1 bernilai c
										if (strtolower($b) == 'c'){
										  	$strlate="00:00";
										  	$descr="LP :" . $c . "->";
										}else{
											list($hlt,$mlt)=explode(":",$a);
											list($hslt,$mslt)=explode(":",$strlate);
											
											$rslt=($hlt * 60) + $mlt; //shiroi
											$rslt2=($hslt * 60) + $mslt;
											
										  	$descr="LP " . $rslt2 . " Minute -> ";
											
											$rs=$rslt2 - $rslt;
											
											if($rs <= 0){
												$strlate="00:00";
											}else{
												$strlate=gmdate("H:i",intval($rs) * 60) ;
											}
											
											$strlate="00:00";
											
										  	// $strlate=selisih($strlate, $a);	
										}
									}							
								}
								
							}
							//==================================================
						}else{
							$strlate="00:00";
						}
					}else{
						$strlate="00:00";
					}
					//=============================================================================
					
					// echo "716 =>".$strlate."<br/>";
					
					//baca early out untuk ganti timeout
					
					$strworkin=strtotime($tglin . " " . $timein);
					$strworkout=strtotime($tglout . " " . $timeout);					
					
					$diff = intval($strworkout) - intval($strworkin);                 
					$diffday = intval(floor($diff / 86400));
					$modday = ($diff % 86400);
					$diffhour = intval(floor($modday / 3600));
					$diffminute = intval(floor(($modday % 3600) / 60));
					$diffsecond = ($modday % 60);
					  
					if ($diffday >= 1) $diff_day=24 * $diffday;
					  
					$strworking=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);
					
					//baca reeentry permit yg berpengaruh terhadap jumlah work	
					
					//hitung break				
					if ($shiftcutbreak_b == 'c'){	
						$shiftbreakout=$shiftbreakout;
						$shiftbreakin=$shiftbreakin;
						$strbreak=selisih($shiftbreakout, $shiftbreakin);						
						$strworking=selisih($strworking, $strbreak);
					}else{
						$shiftbreakout='';
						$shiftbreakin='';
					}//endif
												
					//hitung break function
					list($h, $i)=explode(":", $hourbreakout);
					$hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					list($h, $i)=explode(":", $hourbreakin);
					$hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));
					
					$latebreak=selisih($shiftbreakout, $hourbreakin);
					$totalbreak=selisih($hourbreakin, $hourbreakout);
		 
					//hitung overtime
				}elseif ($timein == '' and $timeout == ''){ 				
					schedule($datenow);		
					
					//readovertime();		
					
				}//endif
				
				if (($timein != '' && $timeout == '') || ($timein == '' && $timeout != '' && $work_day != '2')){
					$tglout=$datenow;
					$descr.=" Data Not Complete";		  
				}elseif ($timein!='' and $timeout!=''){
					if ($work_day == '0'){
						$descr.=" Present";		
					}else if ($work_day == '1'){
						if (strtolower($shiftgroup)=='driver'){
							if ($timein=='') $timein="08:00";
							if ($timeout=='') $timeout="17:00";
						}				
						
						$descr.=" Current Holiday : Present";			
					}else if ($work_day == '2' && $work_day <> '1'){	
						if (strtolower($shiftgroup) == 'driver'){
							if ($timein == '') $timein="08:00";
							if ($timeout == '') $timeout="17:00";
						}
						$descr.=" : Present";			
					}
				}//endif	
		   	}
		}
    }elseif($index == 0){//Jika hanya ada satu data raw data di manual input
        // Ambil data dari variable array raw data dengan index yang sudah ditentukan
        $bacaraw=@explode("^_^", $rd[$index]);

        // Apabila data raw array index 1 bernilai tidak sama 30 atau group shift bernilai driver
        if ($bacaraw[1] != "30" || strtolower($shiftgroup) == 'driver'){
            $adadatarecord++;

            // Cari schedule code berdasarkan shift dengan tanggal yang ditentukan			
            schedule($datenow);
            // Set variable berisikan data raw berupa waktu
            $timeraw=$bacaraw[0];

            // Set default variable daymaxlimit bernilai 1 apabila sebelumnya bernilai 0
            // Nilai awal variable daymaxlimit berada dalam fungsi shift
            if ($daymaxlimit == 0) $daymaxlimit=1;

            // Pecah tanggal
            list($a, $b, $c)=explode("-", $datenow);

            // Set variable tglses dengan nilai tanggal yang ditentukan ditambah 1 hari
            $tglses=dateadd(0, 0, 0, $b, $c, $a, $daymaxlimit, "hari", "short", "-");
			
            // Set nilai awal variable timein dan timeout menjadi blank
            $timein=''; $timeout='';
			
			// Cari shift code berdasarkan grup shift dengan tanggal yang ditentukan
			
            shift($datenow,$tglses);
			
			// Proses absence untuk mendapatka waktu masuk dan waktu keluar
            def_inout($empid, $datenow, $tglses, $timeraw);
			//def_inout_flag($empid, $datenow, $tglses, $timeraw);

            // Apabila in dan outnya sudah didefinisikan
            if ($timein != '' and $timeout != ''){
                //Hitung late
                //=============================================================================
                // Pecah waktu variable timein
                list($a, $b)=explode(":", $timein);
                $mkin=mktime(intval($a), intval($b), 0, 0, 0, 0);

                // Pecah waktu variable shiftin
                list($a, $b)=explode(":", $shiftin);
                $mksin=mktime(intval($a), intval($b), 0, 0, 0, 0);

                if ($work_day == '0'){
                    // Apabila variable waktu timein lebih besar dari waktu shiftin
                    if ($mkin > $mksin){
                        // Hitung selisih waktu dari variable timein dengan shiftin
                        $strlate=selisih($shiftin, $timein);

                        // Perbandingan late toleransi
                        //==================================================
                        // Pecah variable waktu strlate
                        list($a, $b) = explode(":", $strlate);

                        // Apabila variable strlate lebih kecil atau sama dengan shifttoleransi
                        // maka set variable strlate menjadi '00:00'
                        if (substr($a * 60 + $b, -2, 2) <= $shifttoleransi)
                            $strlate="00:00";

                        // Apabila nilai variable strlate tidak sama '00:00' atau ''
                        if ($strlate != '00:00' || $strlate != ''){
                            // Baca late permit
                            if ($arrlatepermita != ''){
                                // Cari kombinasi tanggal dengan empid dalam variable aray arrlatepermita
                                $index=array_search($datenow . "^_^" . $empid, $arrlatepermita);

                                // Apabila variable index bernilai
                                if ($index){
                                    // Pecah variable array arremplatepermita dengan key index yang sudah
                                    // ditentukan sebelumnya
                                    list($a, $b, $c)=@explode("^_^", $arremplatepermita[$index]);

                                    // Apabila hasil pemecahan dengan index 1 bernilai
                                    if (strtolower($b) == 'c'){
                                        $strlate="00:00";
                                        $descr="LP :" . $c . "->";
                                    }else{
                                        $strlate=selisih($strlate, $a);
                                        $descr="LP " . $c . "->";
                                    }
                                }
                            }
                        }
                        //==================================================
                    }else{
                        $strlate="00:00";
                    }
                }else{
                    $strlate="00:00";
                }
                //=============================================================================
				
				// echo "881 =>".$strlate."==".$datenow."<br/>";
				
                //baca early out untuk ganti timeout
                if ($arroutpermita != ''){
                    $index=array_search($datenow.'^_^'.$empid, $arroutpermita);

                    if ($index != ""){
                        $outpermit=@explode("^_^", $arrempoutpermita[$index]);
                        if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :" . $outpermit[2] . "->";
                    }
                }

                $strworkin=strtotime($tglin . " " . $timein);
                $strworkout=strtotime($tglout . " " . $timeout);
                $diff = intval($strworkout) - intval($strworkin);
                $diffday = intval(floor($diff / 86400));
                $modday = ($diff % 86400);
                $diffhour = intval(floor($modday / 3600));
                $diffminute = intval(floor(($modday % 3600) / 60));
                $diffsecond = ($modday % 60);

                if ($diffday >= 1) $diff_day=24 * $diffday;

                $strworking=sprintf("%02d", ($diff_day + $diffhour)) . ":" . sprintf("%02d", $diffminute);

                //baca reeentry permit yg berpengaruh terhadap jumlah work
                if (is_array($arrreempoutpermita)){
                    $index=array_search($datenow . '^_^' . $empid, $arrrepermita);
                    if ($index){
                        $repermit=@explode("^_^", $arrreempoutpermita[$index]);
                        if ($repermit[1]=='c'){
                            $strworking="00:00";
                            $descr="RP :" . $repermit[2] . "->";
                        }else{
                            $strworking=selisih($strworking, $repermit[0]);
                            $descr="RP :" . $repermit[2] . "->";
                        }
                    }
                }
				
				//hitung break
                if ($shiftcutbreak_b == 'c'){
                    $shiftbreakout=$shiftbreakout;
                    $shiftbreakin=$shiftbreakin;
                    $strbreak=selisih($shiftbreakout, $shiftbreakin);
                    $strworking=selisih($strworking, $strbreak);
                }else{
                    $shiftbreakout='';
                    $shiftbreakin='';
                }//endif


                //hitung break function
                list($h, $i)=explode(":", $hourbreakout);
                $hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));

                list($h, $i)=explode(":", $hourbreakin);
                $hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));

                $totalbreak=selisih($hourbreakin, $hourbreakout);
                $latebreak=selisih($shiftbreakout, $hourbreakin);

                //hitung overtime
                list($h ,$i)=explode(':', $strworking);
                $work=mktime(intval($h), intval($i), 0, 0, 0, 0);

                list($h ,$i)=explode(':', $normalhour);
                $normal=mktime(intval($h), intval($i), 0, 0, 0, 0);

                if ($work > $normal){
                    //baca overtime leter /spl
                    readovertime();
                }else{
                    //baca overtime letter
                    readovertime();
                }//endif
            }else{
                schedule($datenow);
                readovertime();
            }//endif

            list($h, $i)=explode(":", $hourbreakout);
            $hourbreakout=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));

            list($h, $i)=explode(":", $hourbreakin);
            $hourbreakin=date("H:i", mktime(intval($h), intval($i), 0, 0, 0, 0));

            if (($timein != '' && $timeout == '') || ($timein == '' && $timeout != '' && $work_day != '2')){
				if ($arroutpermita != ''){
                    $index=array_search($datenow.'^_^'.$empid, $arroutpermita);

                    if ($index != ""){
                        $outpermit=@explode("^_^", $arrempoutpermita[$index]);
                        if ($outpermit[0]<>'00:00') $timeout=$outpermit[0]; $descr="OP :" . $outpermit[2] . "->";
                        $descr.=" Present";
                    }else{
                        $descr.=" Data Not Complete";
                    }
                }

                if (is_array($arrreempoutpermita)){
                    $index=array_search($datenow . '^_^' . $empid, $arrrepermita);
                    if ($index){
                        $repermit=@explode("^_^", $arrreempoutpermita[$index]);
                        if ($repermit[1]=='c'){
                            $strworking="00:00";
                            $descr="RP :" . $repermit[2] . "->";
                        }else{
                            $strworking=selisih($strworking, $repermit[0]);
                            $descr="RP :" . $repermit[2] . "->";
                        }
                    }
                }

                $strworking=selisih($timein,$timeout);
                $tglout=$datenow;
                readovertime();
            }elseif ($timein!='' and $timeout!=''){
                if ($work_day == '0'){
                    $descr.=" Present";
                }else if ($work_day == '1'){
                    if (strtolower($shiftgroup)=='driver'){
                        if ($timein=='') $timein="08:00";
                        if ($timeout=='') $timeout="17:00";
                    }

                    $descr.=" Current Holiday : Present";
                }else if ($work_day == '2' && $work_day <> '1'){
                    if (strtolower($shiftgroup) == 'driver'){
                        if ($timein == '') $timein="08:00";
                        if ($timeout == '') $timeout="17:00";
                    }

                    $descr.=" : Present";
                }
            }//endif
        }
	}

    if (($adadatarecord==0) || ((strtolower($shiftid)=='nw' || strtolower($shiftid)=='off') ||
            $timein=='' && $timeout=='')){
			
        $tglin=$datenow;
        $tglout=$datenow;
		
		if ($timein==''){			
			$timein="";
		}
		
		if ($timeout==''){
			$timeout="";
		}
		
		if ($strworking=='00:00'){
			$strworking="00:00";
		}
		 
        $datarecord="00:00";

        schedule($datenow);
		if ($daymaxlimit == 0) $daymaxlimit=1;
		list($a, $b, $c)=explode("-", $datenow);
				
		// Set variable tglses dengan nilai tanggal yang ditentukan ditambah 1 hari
		$tglses=dateadd(0, 0, 0, $b, $c, $a, $daymaxlimit, "hari", "short", "-");	
		
		// Cari shift code berdasarkan grup shift dengan tanggal yang ditentukan			
		shift($datenow,$tglses);
		
        if ($work_day == '0'){
            $descr="Record Not Found";
        }else if($work_day=='1'){
            if (strtolower($shiftgroup) == 'driver'){
                $timein="08:00";
                $timeout="17:00";
            }

            $descr="Current Holiday";
        }else if($work_day=='2'){
            //kalau hari libur dianggap masuk semua	kecuali PHL
            if (strtolower($shiftgroup) == 'driver'){
                $timein="08:00";
                $timeout="17:00";
            }

            $descr=$descr;
        }
     
		//baca spl
        readovertime();
    }else{
        if($work_day == '1'){
            $descr="Current Holiday";
        }elseif($work_day == '2'){
            for($intrd=1;$intrd<=count($arrholiday);$intrd++){
                $dtHoliday = $arrholiday[$intrd]['holidaydate'];
                
				if($dtHoliday==$datenow){
                    $descr="".$arrholiday[$intrd]['descr'];
                    break;
                }
            }
        }
    }

    if (strtolower($shiftgroup) == 'driver'){
        if($work_day=='2'){
            $timein="08:00";
            $timeout="17:00";
            $descr=$descr;
        }
    }
}//function rawdata

function readovertime(){
	global $datenow; global $overtimeemp; global $strovertimehour; global $empid; global $spl_in;
	global $emp_read_ot; global $timein; global $timeout; global $shiftin; global $shiftout;
	global $spl_out; global $tglout; global $work_day; global $strworking; global $jam_isti; global $break_ot;
	global $start_early;global $end_early;global $start_after;global $end_after;
	
	
	$ovt=$GLOBALS["ovt"][$empid][$datenow];
	
	if (strtolower($emp_read_ot) == "3,auto"){	
		//if($datenow == $tglout){				
			if($timeout > $shiftout){					
				if(!($timein == "" || $timeout == "")){
					if($work_day != 0){					

						$overtime=selisihnormal($timein, $timeout);
					}else{					
						$overtime=selisihnormal($shiftout, $timeout);						
					}
					
					if($ovt['cutbreak'] == 'c' && $overtime > 0){
						$overtime=selisih($overtime, "01:00");
					}					
					$strovertimehour=acumOT($overtime);
				}
			}else{
				if(!($timein == "" || $timeout == "")){
					if($work_day != 0){						
						$overtime=$strworking;
					}					
					if($ovt['cutbreak'] == 'c' && $overtime > 0){
						$overtime=selisih($overtime, "01:00");
					}
					
					$strovertimehour=acumOT($overtime);
				}
			}
		//}else{//tgl >
		//}
	}elseif(strtolower($emp_read_ot) == "2,spl"){
		if($ovt["flags"] == 1){					
			if($timein != "" && $timeout != ""){			
				
				$spl_in=$ovt['hour_in'];
				$spl_out=$ovt['hour_out'];
				
				if ($spl_in=='00:00')$spl_in='23:59';
				//awal masuk kerja
				list($d, $e)=explode(":", $shiftin);
				$varshiftin_x=mktime(intval($d), intval($e), 0, 0, 0,0);	
				
				//akhir masuk kerja
				list($d, $e)=explode(":", $shiftout);
				$varshiftout_x=mktime(intval($d), intval($e), 0, 0, 0,0);	
				
				//timein
				list($a, $b, $c)=explode("-", $datenow);
				list($d, $e)=explode(":", $timein);		
				$vartimein=mktime(intval($d), intval($e), 0, $b, $c, $a);	
				$vartimein_x=mktime(intval($d), intval($e), 0, 0, 0,0);	//untuk banding early
				
				//sekarang untuk yang splin kasih -5 jam untuk spare early ot dari jam in
				$vartimein_early=mktime(intval($d)-5, intval($e), 0, $b, $c, $a);	
				
				//timeout	
				list($a, $b, $c)=explode("-", $tglout);
				list($d, $e)=explode(":", $timeout);		
				$vartimeout=mktime(intval($d), intval($e), 0, $b, $c, $a);							
				$vartimeout_x=mktime(intval($d), intval($e), 0, 0, 0,0);	
				//sekarang untuk yang splout kasih 5 jam untuk spare after ot dari jam out
				$vartimeout_after=mktime(intval($d)+5, intval($e), 0, $b, $c, $a);							
				
				$sisavarjamreal=$vartimeout_after-$vartimein_early; //ini sebagai batasannya untuk yang OT
				
				//1. spl_in pakai yang tanggal sekarang				
				list($a, $b, $c)=explode("-", $datenow);
				list($d, $e)=explode(":", $spl_in);
				$tmpspl_in=mktime(intval($d), intval($e), 0, $b, $c, $a);
				if(($tmpspl_in>=$vartimein_early)&& ($tmpspl_in<=$vartimeout_after)){					
				//if (($sisavarjamreal-$tmpspl_in)<1) {
					//berarti pakai tanggal besoknya yaitu pakai tglout
				}else{
					list($a, $b, $c)=explode("-", $tglout);
					list($d, $e)=explode(":", $spl_in);
					$tmpspl_in=mktime(intval($d), intval($e), 0, $b, $c, $a);
					/*if ($datenow=="2016-01-16"){
						echo "masuksini  $strworking <br>";
					}*/
					
				}
				
				//2. spl_out sama seperti splin
				list($a, $b, $c)=explode("-", $datenow);
				list($d, $e)=explode(":", $spl_out);
				$tmpspl_out=mktime(intval($d), intval($e), 0, $b, $c, $a);	
			
				if(($tmpspl_out>=$vartimein_early)&& ($tmpspl_out<=$vartimeout_after)){						
				}else{
					//berarti pakai tanggal besoknya yaitu pakai tglout
					list($a, $b, $c)=explode("-", $tglout);
					list($d, $e)=explode(":", $spl_out);
					$tmpspl_out=mktime(intval($d), intval($e), 0, $b, $c, $a);			
					
				}
				
					
				if(strtolower($ovt["usethistime"]) == "u"){	
					$overtime=selisihnormal($timein, $timeout);					
				} else {	
					
					//definsikan splin dan spl out
					if ($vartimein<$tmpspl_in){
						$splin_x=$spl_in;						
					}else{
						list($d, $e)=explode(":", $timein);//agar detiknya tidak kebawa
						$splin_x=$d.":".$e;					
					}
					
					
					if ($vartimeout>$tmpspl_out){
						$splout_x=$spl_out;							
					}else{
						list($d, $e)=explode(":", $timeout);//agar detiknya tidak kebawa
						$splout_x=$d.":".$e;	
					}
					
					list($d, $e)=explode(":", $splin_x);
					$splinx=mktime(intval($d), intval($e), 0, 0, 0, 0);
					
					list($d, $e)=explode(":", $splout_x);
					$sploutx=mktime(intval($d), intval($e), 0, 0, 0, 0);
					
					//ini jika yang dimasukkan spl in dan out diluar dari jam real	
					//bandingkan nilai overtime sama jumlah workingnya
					//jika jumlah ot>strworking maka splin dan out jadi 0
					//tapi yang jam working jumlahkan dulu dengan jam istirahat
					list($a, $b)=explode(":", $jam_isti);
					
					list($d, $e)=explode(":", $strworking);
					$strwork_x=mktime(intval($d)+intval($a), intval($e)+59, 0, 0, 0, 0);
					
					$overtime=selisihnormal($splin_x, $splout_x);	
					list($d, $e)=explode(":", $overtime);
					$strot_x=mktime(intval($d), intval($e), 0, 0, 0, 0);
					
					/*if ($datenow=="2016-02-15"){
						echo "1585 ".$datenow."--".$splin_x."--".$splout_x." hasil ".$strot_x."==>".date('H:i:s',$strot_x)." jam kerja ".date('H:i:s',$strwork_x)." break ".$jam_isti."<br>";
					}*/
					if ($strwork_x<$strot_x){
						$splin_x=0;
						$splout_x=0;
					}
					
					//cek apakah hari kerja atau hari libur
					//karena kalau hari kerja terkadang ot nya 2 kali 
					//di early dan after
					//maka bandingkan dengan jam normal
					//kecuali hari libur ya, itu langsung saja
					$overtime=selisihnormal($splin_x, $splout_x);					
					list($d, $e)=explode(":", $overtime);
					$bilot=mktime(intval($d), intval($e), 0, 0, 0, 0);
					
					$bandingOT=mktime(10,0, 0, 0, 0, 0);
					
					
					$start_after=$splin_x;
					$end_after=$splout_x;
					
					//jika di hari biasa lemburnya ,elebihi dari 10 jam maka itu menandakan bahwa ada early dan after
					if ($work_day=='0' && $bilot>=$bandingOT){												
						//hitung yang early dulu
						if ($vartimein_x<$varshiftin_x){
							if ($varshiftin_x>$splinx){
								$otearly=selisihnormal($splin_x, $shiftin);
								$start_early=$splin_x;
								$end_early=$shiftin;								
							}
						}						
						
						//lalu hitung yang after
						if ($vartimeout_x>$varshiftout_x){						
							if ($varshiftout_x<=$sploutx){										
								$otafter=selisihnormal($shiftout,$splout_x);
								$start_after=$shiftout;
								$end_after=$splout_x;
							}
						}
											
						
						//lalu dijumlahkan early dan after					
						list($d, $e)=explode(":", $otearly);
						$early_x=mktime(intval($d), intval($e), 0, 0,0,0);
						
						list($d2, $e2)=explode(":", $otafter);
						$after_x=mktime(intval($d2) + $d, intval($e2) + $e, 0, 0,0,0);
						
						$sumearlyafter=$after_x;

						if ($otearly=='' || $otafter==''){
							//if ($sploutx>$splinx){
								$overtime=selisihnormal($splin_x, $splout_x);									
							//}else{
							//	$overtime=0;								
							//}
						}elseif ($otearly!='' && $otafter!=''){
							$overtime=date('H:i',$sumearlyafter);							
						}
						
						/*if($datenow=='2016-01-18'){
									echo "1644 ".$overtime." dari ".$splin_x." to ".$splout_x."<br>";	
								}*/
					}
				}
				$break_ot="0";
				
				$breakot=$ovt['otbreak'];//dipotong 1 jam istirahat
				$breakot=($breakot=="")?"0":$breakot;
				$break_ot=$breakot;	
				$breakot=$breakot*60;
				
				$totalmenit=abs($breakot/60);	
				$jam =explode(".",$totalmenit/60);
				$sisamenit=($totalmenit/60)-$jam[0];	
				$sisamenit2=abs($sisamenit*60);
				if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
				
				$jml_jam=$jam[0];
				$jmljam=sprintf("%02d", $jml_jam);	
				
				$breakot= $jmljam . ":" . sprintf("%02d", $sisamenit2);	
				
				if($ovt['cutbreak'] == 'c' && $overtime > 0){
					$overtime=selisih($overtime, $breakot); //"01:00"					
				}
				
					
				$strovertimehour=acumOT($overtime);
			}		
		}//endif spl jika ada
	}//endif status ot
}

function acumOT($hour){
	list($Hour, $Menit)=@explode(":", $hour);
	
	if(intval($Menit) > 0){ //Kelipatan 15 Menit
		if($Menit >= 45){
			$Menit = 45;
		}elseif($Menit >= 30){
			$Menit=30;
		}elseif($Menit >= 15){
			$Menit=15;
		}else{
			$Menit = 0;
		}
	}
	
	$Hour_str=$Hour;
	$Minute_str=$Menit;
	
	$intM=$Minute_str / 60;					
	$intHM=$Minute_str % 60;
	
	$strovertimehour=str_pad($Hour_str + $intM, 2, "0", STR_PAD_RIGHT) . ":" . str_pad($intHM, 2, "0", STR_PAD_RIGHT);
	$overtime=$Hour + $intM;
	$strovertimehour=floatval($overtime);	
	
	return $strovertimehour;
}

function def_inout($uid, $tglawal, $tglahir, $record){
    global $shiftin; global $shiftfkin; global $shifttoleransi; global $shiftearlyin; global $shiftmaxout;
    global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $intrawdata; global $bolschedule;
    global $arrrawdata; global $datenow; global $empid; global $timein; global $timeout; global $work_day;
    global $intr; global $hourbreakout; global $hourbreakin; global $arrfk; global $tglout; global $tglin;
    global $arrrawdataemp; global $daymaxlimit; global $nodein; global $nodeout; global $shiftid;
    global $shiftout; global $reader; global $index_raw; global $flag_record;global $flag_record1; global $noletter;
	global $jambreak;global $strbreakdv; global $strinbreak;global $jambreak;global $mntbreak;global $datebreak; 

	
    $timein='';
    $timeout='';
    $nodein="";
    $nodeout="";
    $data_temp='';
    $node_temp="";
	$indexraw=0;
	
    if($daymaxlimit == 0 || empty($daymaxlimit)) $daymaxlimit=1;
	if ($shiftmaxout==''){$shiftmaxout="04:59:59";}
	if ($shiftearlyin==''){$shiftearlyin="05:00:00";}
	
	
	/*if ($datenow=="2016-02-10"){
		echo "1780 ".$tglawal. " tglses ".$tglahir." awal ".$shiftearlyin." ahir ".$shiftmaxout." shiftid ".$shiftid."<br>";
	}
	*/
	
	$truckin[$datenow]='';//untuk trucking 17 May 2016
    $tawal = strtotime($tglawal);
    $takhir = strtotime($tglahir);
    for ($intrd=$tawal; $intrd <= $takhir; $intrd += 86400){		
        $dtint=date("Y-m-d", $intrd);
		
        $rdata=$arrrawdata[$uid][$dtint];
        $rdataemp=$arrrawdataemp[$uid][$dtint];	
		
        for($hcount=0; $hcount < count($rdata); $hcount++){
			
            $a=$dtint; //tanggal
            $b=$uid; //userid
			$tgl_r=$rdata[$hcount]['datet'];//tgl real transaksi
            $flag=$rdata[$hcount]['flag']; 			
            list($h, $m)=explode(":", $rdata[$hcount]['time']);
			$ignoretruck=$rdata[$hcount]['ignore']; 	
			
			
			//tentukan batas jam earlyin dan tanggal in			
			list($h, $m)=explode(":", $shiftearlyin);
			list($year, $month, $day) =explode("-",$tglawal);
			if(($h<>"") || ($m<>"")){
				$time_awal=mktime($h, $m, 0, $month, $day, $year);
			}
						
			//lalu tentukan jam pulang max out dan tanggal out
			
			list($h1, $m1)=explode(":", $shiftmaxout);
			//menentukan tgl outnya 18 May 2016
			if (mktime($h,$m,0,0,0,0)<mktime($h1,$m1,0,0,0,0)){
				$tglahir=$tglawal;
			}else{
				$tglahir=$tglahir;
			}			
			
			list($year1, $month1, $day1) =explode("-",$tglahir);
			if(($h1<>"") || ($m1<>"")){
				$time_akhir=mktime($h1, $m1, 0, $month1, $day1, $year1);
			}						
			
			$sisa_time=$time_akhir-$time_awal;
			
			
			//real time			
			list($h_real, $m_real,$s_real)=explode(":",  $rdata[$hcount]['time']);
			list($year_real, $month_real, $day_real) =explode("-",$tgl_r);
			if ($h_real=='' && $m_real=='')break;	//kalau jamin real kosong maka keluar		
			$time_real=mktime($h_real, $m_real, 0, $month_real, $day_real, $year_real);	
			$time_reald=($h_real * 3600) + ($m_real * 60)+($s_real * 60);
				
			$tawal=$time_real-$time_awal; //perbandingan jam range awal dengan real jam			
			
			
			if ($flag_record[$time_real][$uid]!='1'){
				$sisa1=$sisa_time-$time_reald; //kalau hasilnya minus maka itu sudah keluar dari range	
				
				$rrf=$hcount-1;
				//echo "index now FK ".$hcount."===>".$rdata[$hcount]['fk']." time now ".$rdata[$hcount]['time']." index prev ".$rrf."==>".$rdata[$rrf]['fk']." time prev ".$rdata[$rrf]['time']." break ".$jambreak."<br>";
				
				$rdata[$hcount]['time'] = date("H:i",mktime(substr($rdata[$hcount]['time'],0,2), substr($rdata[$hcount]['time'],3,2),substr($rdata[$hcount]['time'],6,2)));
				
				if($datenow==$datebreak){//Log-201611083
					if($rdata[$hcount]['fk']==0 && $rdata[$hcount]['datet'] == $datebreak && $rdata[$hcount]['time'] >= $shiftin && $rdata[$hcount]['time'] <= $shiftout){	

						list($h,$m,$s)=explode(":",$rdata[$hcount]['time']);
						
						$jambreak = date("H:i",mktime(substr(selisihjambreak($h.":".$m,$strinbreak),0,2) + substr($jambreak,0,2),substr(selisihjambreak($h.":".$m,$strinbreak),3,5)  + substr($jambreak,3,5),0,0,0,0));
						
					}
				}
				
				//if (($sisa1>1 && $tawal>1)){						
				// echo "tmreal ".$time_real." >=".$time_awal." && ". $time_real."<=".$time_akhir." masuk<br>";

				if (($time_real>=$time_awal && $time_real<=$time_akhir)){						
					$indexraw++;
					if ($indexraw=='1'){
						if ($timein==''){	
							if ($tglawal==$tgl_r){
								$intr=$dtint;	
								$tglin=$dtint;
								$timein=$rdata[$hcount]['time'];
								$nodein=$rdata[$hcount]['nodeid'];
								$rdata[$intr]['flag']='1';
								$flag_record[$time_real][$uid]="1";			

								if ($noletter=='1'){ //khusus trucking 17 May 2016								
									$truck_in[$datenow]='1';
								}//end noletter 17 may 2016	
							}
						}
					
					}elseif ($indexraw>1){						
						if ($timein!=''){
							if (($tglawal==$tgl_r) ||($tglahir==$tgl_r)){
								$intr=$dtint;
								$tglout=$dtint;
								$timeout=$rdata[$hcount]['time'];
								$nodeout=$rdata[$hcount]['nodeid'];
								$rdata[$intr]['flag']='1';
								$flag_record[$time_real][$uid]="1";									
							}
						}
						
						if ($noletter=='1'){ //khusus trucking 17 May 2016
							if ($ignoretruck=='1'){
								if ($truck_in[$datenow]==''){
									$intr=$dtint;	
									$tglin=$dtint;
									$timein=$rdata[$hcount]['time'];
									$nodein=$rdata[$hcount]['nodeid'];
									$truck_in[$datenow]='1';
								}else{
									$intr=$dtint;
									$tglout=$dtint;
									$timeout=$rdata[$hcount]['time'];
									$nodeout=$rdata[$hcount]['nodeid'];
									$rdata[$intr]['flag']='1';
									$flag_record[$time_real][$uid]="1";	
								}
								
							}
						}///end noletter 17 May 2016	
					}//end timeout
					
					list($h,$m,$s)=explode(":",$rdata[$hcount]['time']);
					$strinbreak = $h.":".$m;
					$datebreak = $rdata[$hcount]['datet'];					
				}
				
			}//flag
		}
	}
}//end function

function selisihjambreak($jamawal,$jamahir){
	$variance = strtotime($jamawal) - strtotime($jamahir);			
	$jamvariance = floor(($variance % 86400) /3600);
	$menitvariance= floor(($variance %3600) /60);
	$variance = strtotime($jamvariance.":".$menitvariance);
	$variance = date("H:i",$variance);
	
	$selisihjam=$variance;
	return $selisihjam;
	
}
function Baca_flag_Record($uid, $datenow,$tglahir){
    global $shiftin; global $shiftfkin; global $shifttoleransi; global $shiftearlyin; global $shiftmaxout;
    global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $intrawdata; global $bolschedule;
    global $arrrawdata; global $datenow; global $empid; global $timein; global $timeout; global $work_day;
    global $intr; global $hourbreakout; global $hourbreakin; global $arrfk; global $tglout; global $tglin;
    global $arrrawdataemp; global $daymaxlimit; global $nodein; global $nodeout; global $shiftid;
    global $shiftout; global $reader; global $index_raw; global $flag_record;global $datarecord; 

	
    $timein='';
    $timeout='';
    $nodein="";
    $nodeout="";
    $data_temp='';
    $node_temp="";
	
	
    $tawal = strtotime($datenow);
    $takhir = strtotime($tglahir);
    for ($intrd=$tawal; $intrd <= $takhir; $intrd += 86400){		
        $dtint=date("Y-m-d", $intrd);		
        $rdata=$arrrawdata[$uid][$dtint];
        $rdataemp=$arrrawdataemp[$uid][$dtint];		
        for($hcount=0; $hcount < count($rdata); $hcount++){
            $a=$dtint; //tanggal
            $b=$uid; //userid
			$tglr=$rdata[$hcount]['datet'];//tgl real transaksi
            $flag=$rdata[$hcount]['flag']; 			
            list($h, $m)=explode(":", $rdata[$hcount]['time']);
			//real time			
			list($h_real, $m_real)=explode(":",  $rdata[$hcount]['time']);
			list($year_real, $month_real, $day_real) =explode("-",$a);
			if ($h_real=='' && $m_real=='')break;	//kalau jamin real kosong maka keluar		
			$time_real=mktime($h_real, $m_real, 0, $month_real, $day_real, $year_real);	
				
			$tawal=$time_real-$time_awal; //perbandingan jam range awal dengan real jam			
			if ($flag_record[$time_real][$uid]!='1' && $tglr==$datenow){				
				$datarecord=$rdata[$hcount]['time'];
				//echo "1803 ".$tglr."---".$datarecord."<br>";
				break;
			}//flag
		}
	}
}//end function


function schedule($datenow){
	global $bolschedule; global $datepicker2; global $dataarrshift2; global $scheduleemp; global $arrgroupsch;
	global $intschedule; global $arrschedule; global $shiftgroup; global $bolshiftchange; global $bolschedule; 
	global $dataarrshift; global $dataarrshift1; global $countshift; global $datepicker; global $arrschedule1; 		
	global $intshift; global $arrshift; global $groupid; global $shiftid; global $reader;
	
	$bolschedule=0;
	
	list($y, $m, $d)=explode("-", $datenow);
	$date=date('d',mktime(0,0,0, $m, $d, $y));
	$d=sprintf("%02d", $date); //selalu 2 digit 	
	

	if ($arrschedule != ''){		
		$fnd=array_search($groupid, $arrschedule);		
		if ($fnd){
			//schedule biasa
			$schdata=@explode("^_^", $scheduleemp[$fnd]);
			
			$fnd2=array_search($groupid . "^_^" . substr($datenow,0,7) . "-01^_^0", $arrschedule1);
			
			if ($fnd2){		
				// print_r($scheduleemp)."<br/>";
				// echo "<p></p>";
				$schdata=@explode("^_^", $scheduleemp[$fnd2]);
				// print_r ($scheduleemp[$fnd2])."<br/>";
				
				if ($schdata[2] != '1'){
					for ($i=1; $i <= 31; $i++){
						$intg=sprintf("%02d", $i); //selalu 2 digit 
						if (sprintf("%02d", $i) == $d){
							
							$schshift=$schdata[$i + 2];
							
							if ($schshift != "-/-}-"){
								$posisi=strpos($schshift, '/');
								$shiftid=substr($schshift, 0, $posisi);	
								
								if ($shiftid<>''){
									$bolschedule=1;
								}else{
									$bolschedule=0;
								}
							}else{
								$bolschedule=0;
							}//endif						
							break;
						}else{
							$bolschedule=0;
						}
					}
				}
			}
		}
	}		
	
	shiftchange($datenow);	
	
}//function schedule

function shiftchange($datenow){
	global $datenow; global $groupid; global $shiftid; global $empid; global $intshiftchange; global $bolschedule; 
	global $arrshiftchange; global $bolshiftchange;	
	
	
	$bolshiftchange=0;
	$intshiftchange=1;//SHIROI QILIQ
	for ($ints=1; $ints <= $intshiftchange; $ints++){	
		if ($arrshiftchange[$ints]['empid'] == $empid){			
			if ($arrshiftchange[$ints]['datet'] == $datenow){				
				$shiftid=$arrshiftchange[$ints]['newshift'];
			
				$bolshiftchange=1;
				break;
			}//endif
		}//endif
	}//end for
	//echo "2042 ".$datenow."--".$bolschedule." shiftc ".$bolshiftchange."==".$shiftid."<br>";
}//function schedule

function shift($datenow,$tglakhir){
	global $datenow; global $groupid; global $shiftid; global $empid; global $shiftin; global $shiftout;
	global $daymaxlimit; global $shiftarr; global $shiftearlyin; global $shiftfkout; global $overtimein;
	global $descr; global $shiftcutbreak; global $shiftbreakin; global $shiftbreakout; global $intshift;
	global $work_day; global $bolschedule; global $hour_diff; global $shiftid; global $overtimecutbreak; 
	global $shiftfkin; global $bolmonthlysheet; global $shiftffwh; global $datarecord; global $arrshift;
	global $overtimeout; global $bolschedule; global $shiftmaxout; global $normalhour; global $shiftgroup; 
	global $overtimeffwh; global $shifttoleransi; global $bolshiftchange; global $shiftcutbreak_b;  
	global $reader; global $data; $shiftarr; global $normalhourx; global $flag_record;global $flag_record1;
	global $arrholiday; global $in_temp;
	
	// echo "1681 -=>".$shiftgroup."<br/>";
	// $shiftgroup="staff730";
	
	if ($datarecord==''){//jika memakai schedule jika shiftnya kosong maka biarin saja, kan dicari shiftnya		
		if ($shiftid == '' || strtolower($shiftid) == 'nw' || strtolower($shiftid) == 'off'){
	
			$shiftid=$shiftarr[$shiftgroup];		
			
			if(!empty($shiftid)){
				// Apabila nilai variable identic sama dengan 1 
				$bolschedule=($bolschedule === 1)? 0: 1;
			}
		}//endif 		
	}
	
	
	 // $shiftid=1;
	// echo "1687 =>".$shiftid."==".$datenow."<br/>";
	if($work_day=='') $work_day=0;	
	$intst=0;
	$shiftbreakout="";
	$shiftbreakin="";	
	$intshift=count($arrshift);	
	// $shiftid="1_rmd";
	
	if ($shiftid=='')Baca_flag_Record($empid, $datenow,$tglakhir);
	
	// echo $shiftid="1";
	
	//yang ada schedule (shift sudah fix)
	if (($bolschedule == 1 && $shiftid != '')|| ($bolshiftchange=='1')){			
	
		get_jam_shift($datenow);
			
	}else{
		if ($bolmonthlysheet == 0){			
			if ($datarecord != 0) findingshift($datarecord);//tentukan shiftnya lebih dekat ke mana sesuai record	
		}
		if($shiftid==""){
			$shiftid=$shiftarr[$data['shiftid']];
		}
		// $shiftid="1_rmd";
		// echo "1714 =>".$shiftid."==".$datenow."<br/>";

		get_jam_shift($datenow);		
	}		
	
	
	
	if ($bolschedule == 0){
		if ($work_day == 1 || $work_day == 2 || $work_day==3){
			$normalhour="00:00";
		}			
	}
	// Apabila shift id bernilai off
	if (strtolower($shiftid) == 'off'){
		$work_day=1;
		$normalhour="00:00";		
	}//end off
	//echo "2130 ".$datenow."--".$normalhour."<br>";
}//function schedule

function get_jam_shift($datenow){
	global $datenow; global $groupid; global $shiftid; global $empid; global $shiftin; global $shiftout;
	global $daymaxlimit; global $shiftarr; global $shiftearlyin; global $shiftfkout; global $overtimein;
	global $descr; global $shiftcutbreak; global $shiftbreakin; global $shiftbreakout; global $intshift;
	global $work_day; global $bolschedule; global $hour_diff; global $overtimecutbreak; 
	global $shiftfkin; global $bolmonthlysheet; global $shiftffwh; global $datarecord; global $arrshift;
	global $overtimeout; global $shiftmaxout; global $normalhour; global $shiftgroup; 
	global $overtimeffwh; global $shifttoleransi; global $bolshiftchange; global $shiftcutbreak_b;  
	global $reader; global $data; $shiftarr; global $normalhourx; global $flag_record;global $flag_record1;
	global $arrholiday;global $groupid_x; global $jam_isti;global $bolramadhan;global $cutin_rmd; global $cutout_rmd; 
	global $cutbreak_rmd; global $shift_rmd; global $shift_choice; global $bol_cut_rmd; global $count_shift_rmd;
	global $in_temp;
	
	// echo $in_temp."<br/>";
	// exit;
	
	read_ramadhan ($datenow);
	$bol_cut_rmd=0;
	$datahari=getdatadate($datenow);//mendapatkan shiftday	

	$boladawork='0';
	//cari dulu apakah tgl ini dan data hari ada jam kerjanya
	//sebegai antisipasi pada hari libur mingguan mereka masuk, tentunya cari jam worknya
	//yang di shift tidak ada definisi worknya tapi adanya off
	foreach ($arrshift as $key => $val) {
	  if(($val['shiftgroup'] == $shiftgroup) && (strtolower($val['shiftday']) == strtolower($datahari)) && (strtolower($val['shiftworkname']) == strtolower($shiftid))){		
		if ($val['shiftworktype']=='work'){
			$boladawork=1;	
		}
	  }
	}
	
	$shiftcutbreak_b='';
	$shifttoleransi="";
	$shiftin="";
	
	if($in_temp=="on"){
		$S="SELECT * FROM `rpt_dailytsa_temp` WHERE `empid`='$empid' AND `datem`='$datenow'";
		$Q=mysql_query($S);
		$D=mysql_fetch_array($Q);
		
		$shiftid=$D['shiftid'];
		$S="SELECT * FROM `tbtshifta` WHERE  `shiftworkname`='$shiftid'";
		$Q=mysql_query($S);
		$D=mysql_fetch_array($Q);
		$groupid_x=$D['shiftgroup'];
	}
	// echo "1755 =>".$groupid_x."<br/>";
	// echo "1776 =>".$shiftid."<br/>";
	for ($ints=1; $ints <= $intshift; $ints++){				
		$rshift=$arrshift[$ints];		
		$shiftworktype=strtolower($rshift['shiftworktype']);
		
		$arrshiftworkname=$rshift['shiftworkname'];
		// echo "1784 =>".$rshift['shiftworkname']."<br/>";
		$arrshiftday=$rshift['shiftday'];
		$arrshiftgroup=$rshift['shiftgroup'];	
		// $arrshiftgroup="staff730";
		$daymaxlimit=$rshift['daylimit'];	 		

		if(strtolower($arrshiftworkname) == strtolower($shiftid)){
			// ECHO "1791 =>".$datenow."=> if(strtolower(".$arrshiftworkname.") == strtolower(".$shiftid.")){ <br/>";
			if ((strtolower($groupid_x) == strtolower($arrshiftgroup))|| $bolschedule==1){
				// Apabila shift type bernilai work
				if ((strtolower($arrshiftday)==strtolower($datahari))||($datahari=='hol') ||($boladawork=='0')){
					// echo $datenow."==>".$arrshiftday."==>".$arrshiftworkname."===>".$shiftworktype." GROUP ".$arrshiftgroup." ada sched ".$bolschedule."<br>";
					if (strtolower($shiftworktype) == 'work'){					
						// echo "2181 ".strtolower($shiftworktype)."---".$datenow."<br>";	
				
						$shiftday=$rshift["shiftday"];
						$shiftid=$rshift["shiftworkname"];
						// $shiftid="//
						// $shiftid="1_rmd";
						// echo "1792 =>".$shiftid."<br/>";
						$shiftin=$rshift["shiftin"];					
						$shiftout=$rshift["shiftout"];
						$shifttoleransi=$rshift["shifttoleransi"];
						$shiftearlyin=$rshift["shiftearlyin"];					
						
						// Penambahan oleh bon,
						// Ambil terlebih dahulu data hari every day sebagai default
						// Apabila pada hari tertentu tidak ada data maka data default yang dipakai
						if(strtolower($shiftday) == "eve") $GLOBALS["temp_early"]=$shiftearlyin;
						if(trim($shiftearlyin) == "") $shiftearlyin=$GLOBALS["temp_early"];
						
						$shiftmaxout=$rshift["shiftmaxout"];
						$shiftfkin=$rshift["shiftfkin"];
						$shiftcutbreak=$rshift["shiftcutbreak"];
						$shiftfkout=$rshift["shiftfkout"];
						$shiftffwh=$rshift["shiftffwh"];
						
						$normalhourx=selisihnormal($shiftin, $shiftout);
						
						$work_day=($work_day == ""? 0: $work_day);		
						
						//khusus untuk ramadahan
						$indrmd=0;
						if ($bolramadhan=='1'){
							for ($rmd=0;$rmd<=strlen($shift_rmd);$rmd++){
								$ind=substr($shift_rmd,$rmd,1);
								if ($ind=="," or $rmd==strlen($shift_rmd)){
									$indrmd++;
									if (($arrshiftworkname==$shf_r) && $bol_cut_rmd=='0'){	
										$bol_cut_rmd='1';
										$count_shift_rmd++;
										//echo "2222 ".$datenow."==>".$shf_r." in ".$shiftin." out ".$shiftout." jumlah ".$count_shift_rmd."<br>";
										$shift_choice=$arrshiftworkname;
										$time_in_rmd=intval(substr($shiftin,0,2)*3600)+intval(substr($shiftin,3,2)*60)+($cutin_rmd * 60);
										$time_out_rmd=intval(substr($shiftout,0,2)*3600)+intval(substr($shiftout,3,2)*60)+($cutout_rmd * 60);
										
										$shiftin=gmdate("H:i", $time_in_rmd);
										$shiftout=gmdate("H:i", $time_out_rmd);
										//$time_in_rmd=mktime(substr($shiftin,0,2),substr($shiftin,3,2),0,0,0,0);	
										
										//echo "2225 ".$datenow."==>".$shf_r." in ".$shiftin." out ".$shiftout." cutin ".$cutin_rmd." cutout ".$cutout_rmd."<br>";
										break;
									}
									$shf_r="";
								}else{
									$shf_r.=$ind;
								}
							}
						}																			
					}elseif (strtolower($shiftworktype) == 'break'){				
						$shiftbreakin=$rshift["shiftin"];
						$shiftbreakout=$rshift["shiftout"];
						$shiftcutbreak_b="c";																
					}elseif (strtolower($shiftworktype) == 'overtime'){				
						$overtimein=$rshift["shiftin"];
						$overtimeout=$rshift["shiftout"];
						$overtimecutbreak=$rshift["shiftcutbreak"];					
						$overtimeffwh=$rshift["shiftffwh"];					
					}//end ot			
				}
			}//groupid
		}//endif shift
	}
	
	//untuk mendapatkan jam istirahat
	$bol_cut_rmd='0';
	
	if ($shiftcutbreak_b == 'c'){			
		if ($work_day == 0){
			$jam_isti=selisih($shiftbreakout, $shiftbreakin);
			
			//khusus untuk ramadahan
			$indrmd=0;
			
			if ($bolramadhan=='1'){
				for ($rmd=0;$rmd<=strlen($shift_rmd);$rmd++){
					$ind=substr($shift_rmd,$rmd,1);
					if ($ind=="," or $rmd==strlen($shift_rmd)){
						$indrmd++;						
						if (($shift_choice==$shf_r) && $bol_cut_rmd=='0'){	
							$bol_cut_rmd='1';
							$break_rmd=intval(substr($jam_isti,0,2)*3600)+intval(substr($jam_isti,3,2)*60)+($cutbreak_rmd * 60);	
							$jam_isti=gmdate("H:i", $break_rmd);							
							break;
						}
						$shf_r="";
					}else{
						$shf_r.=$ind;
					}
				}
			}	
			
			$normalhourx=selisihnormal($shiftin, $shiftout);
			$jamnormal=selisih($normalhourx, $jam_isti);
			$normalhour=$jamnormal;	
		}	
	}else{
		if ($work_day == 0){
			$normalhourx=selisihnormal($shiftin, $shiftout);
			$jamnormal=selisih($normalhourx, $jam_isti);
			$normalhour=$jamnormal;	
		}
	}			
	
	for ($ints=1; $ints <= $intshift; $ints++){	//dapatkan hari liburnya ya berdasarkan shift yang sudah didapat
		$rshift=$arrshift[$ints];		
		$shiftworktype=strtolower($rshift['shiftworktype']);
		$arrshiftworkname=$rshift['shiftworkname'];
		$arrshiftday=$rshift['shiftday'];
		$arrshiftgroup=$rshift['shiftgroup'];			
		$daymaxlimit=$rshift['daylimit'];
		
		if ($arrshiftworkname==$shiftid){
			if (strtolower($shiftworktype) == 'off'){	//cari offnya
				if ($arrshiftday==$datahari){
					if($work_day<>2 || $work_day<>3){
						$work_day=1;
						$normalhour="00:00";
					}
				}
			}
		}
	}
}

function read_ramadhan($tglskr){
	global $datenow; global $bolramadhan;global $cutin_rmd; global $cutout_rmd; 
	global $cutbreak_rmd; global $shift_rmd; global $fromdate_rmd;global $enddate_rmd;	
	
	$bolramadhan='0';
	$cutin_rmd='0';
	$str="SELECT * FROM `tbtramadhana` where fromdate<='$tglskr' and enddate>='$tglskr'";	
	$mys=mysql_query($str);
	$rd=mysql_fetch_array($mys);
	
	if ($rd){
		$bolramadhan='1';
		$fromdate_rmd=$rd['fromdate'];
		$enddate_rmd=$rd['enddate'];
		$cutin_rmd=$rd['cutin'];
		$cutout_rmd=$rd['cutout'];
		$cutbreak_rmd=$rd['cutbreak'];
		$shift_rmd=$rd['shift'];
	}
	
}
function def_inout_flag($uid,$tglawal,$tglahir,$record){
	global $shiftin; global $shiftout; global $shifttoleransi; global $shiftearlyin; global $shiftmaxout;
	global $shiftfkin; global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $intrawdata;
	global $arrrawdata; global $datenow; global $empid; global $timein; global $timeout; global $tglin;
	global $intr; global $hourbreakout; global $hourbreakin; global $arrfk; global $bolout; global $tglout;
	global $data_temp;
	
	$timein='';
	$timeout='';
	$bolout=0;
	$data_temp='';
	$tglout="";
	
	
	for ($intrd=1; $intrd <= count($arrrawdata); $intrd++){	
		$rdata=$arrrawdata[$intrd];
		$a=date($rdata['datet']);
		$b=$rdata['empid'];	
		$flag=$rdata["flag"];	
		$time=mktime(substr($rdata['time'],0,2),substr($rdata['time'],3,2),0,0,0,0);		
		if($flag==0){
			
			  $datafk= $arrfk["fk".$rdata['fk']];//baca function key					  
			
			  if (strtolower($datafk)=='in'){	if ($timein<>'' && $timeout<>'' && $a<>$tglawal){break;}}				
  
			  //-----------------------------------
			  if ((strtolower($datafk)=='in' || $datafk=='') && ($timein=='') && ($a==$tglawal)){	
				  $tglin=$rdata['datet'];		
				  $timein=$rdata['time'];		
				  if (($tglin<>$a)){break;}//jika sudah tanggalnya beda dan ketemu in lagi maka keluar
				  $rdata["flag"]='1';					
				  $intr=$intrd;	
				  $bolout=1;		
			  }elseif ((strtolower($datafk)=='in' || $datafk=='') && ($bolout=='1')){	
				  if ($rdata['datet']<>"" && $rdata['time']<>""){
					  $tglout=$rdata['datet'];
					  $rdata["flag"]='1';
					  $data_temp=$rdata[time];	
					  $intr=$intrd;											  
				  }
			  }

			  if ((strtolower($datafk)=="out" || $datafk=='') && ($bolout==1)){
				  if ($rdata['datet']<>"" && $rdata['time']<>""){
					  $tglout=$rdata['datet'];						
					  $timeout=$rdata['time'];	
					  $rdata["flag"]='1';			
					  $intr=$intrd;	
				  }										
			  }else if((strtolower($datafk)=='break out') && ($hourbreakout=='')){										
				  $hourbreakout=$rdata['time'];
				  $rdata["flag"]='1';
				  $intr=$intrd;					
			  }else if((strtolower($datafk)=='break in') && ($hourbreakin=='')){
				  $hourbreakin=$rdata['time'];
				  $rdata["flag"]='1';
				  $intr=$intrd;								
			  }				
		}
	}//end for
}//end function

function def_inout_flag_Driver($uid, $tglawal, $tglahir, $record){
	global $shiftin; global $shiftout; global $shifttoleransi;	global $shiftearlyin; global $shiftmaxout;
	global $shiftfkin; global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $intrawdata;	
	global $arrrawdata;	global $datenow; global $empid; global $timein;	global $timeout; global $tglin;	
	global $intr; global $hourbreakout;	global $hourbreakin; global $arrfk; global $bolout; global $tglout;
	global $data_temp;
	
	$timein='';
	$timeout='';
	$bolout=0;
	$data_temp='';
	$tglout="";

	for ($intrd=1; $intrd <= count($arrrawdata); $intrd++){		
		$rdata=$arrrawdata[$intrd];
		
		$a=date($rdata['datet']);
		$b=$arrrawdata[$intrd]['empid'];	
		$flag=$arrrawdata[$intrd]["flag"];	
		
		list($h, $i)=explode(":", $rdata['time']);
		
		$time=mktime($h, $i, 0, 0, 0, 0);		
		if($flag == 0){	
			//baca function key
			$datafk= $arrfk["fk" . $rdata['fk']];		
			if ($a > $datenow){
				$timein=($timein == ""? "00:00": $timein);
				$timeout=($timeout == ""? "00:00": $timeout);
				
				$tglin=($tglin == ""? $tglawal: $tglin);
				$tglout=($tglout == ""? $tglawal: $tglout);
				break;
			}								

			if ((strtolower($datafk) == 'in' || $datafk == '') && ($timein == '') && ($a == $datenow)){	
				$tglin=$rdata['datet'];		
				$timein=$rdata['time'];		
				
				//jika sudah tanggalnya beda dan ketemu in lagi maka keluar
				if(($tglin != $a)) break;
				
				$rdata["flag"]='1';					
				$intr=$intrd;	
				$bolout=1;					
			}elseif ((strtolower($datafk) == 'in' || $datafk == '') && ($bolout == '1')){	
				if ($rdata['datet'] != "" && $rdata['time'] != ""){
					$tglout=$rdata['datet'];
					$rdata["flag"]='1';
					$timeout=$rdata['time'];	
					$intr=$intrd;
				}
			}elseif ((strtolower($datafk) == "out" || $datafk == '') && ($bolout == 1)){
				if ($rdata['datet'] != "" && $rdata['time'] != ""){
					$tglout=$rdata['datet'];						
					$timeout=$rdata['time'];	
					$rdata["flag"]='1';			
					$intr=$intrd;	
				}		
			}elseif ((strtolower($datafk) == "out" || $datafk == '') && ($bolout == 0)){
				if ($rdata['datet'] != "" && $rdata['time'] != ""){
					$tglout=$rdata['datet'];						
					$timeout=$rdata['time'];	
					$rdata["flag"]='1';			
					$intr=$intrd;	
				}			
			}else if((strtolower($datafk) == 'break out') && ($hourbreakout == '')){										
				$hourbreakout=$rdata['time'];
				$rdata["flag"]='1';
				$intr=$intrd;					
			}else if((strtolower($datafk) == 'break in') && ($hourbreakin == '')){	
				$hourbreakin=$rdata['time'];
				$rdata["flag"]='1';
				$intr=$intrd;								
			}				
		}		
	}//end for
}//end function

function FindingShift($datarecord){
	global $intshift; global $arrshift; global $defaultdiff;
	global $shiftgroup; global $datenow; global $shiftid; global $default_temp;
	
	$arr=$arrshift[$datarecord];
	$datahari=getdatadate($datenow);//mendapatkan shiftday
	$defaultdiff="300";//pendekatan 1 jam tadinya 200	
	$countshift=0;
	$banding=0;
	
	for ($intst=1;$intst<=$intshift;$intst++){	
		$rshift=$arrshift[$intst];
		//if (($arr["shiftworkname"] == $shiftid) || ($arr["shiftgroup"] == $shiftgroup)){
		if (strtolower($rshift["shiftgroup"]) == strtolower($shiftgroup)){			
		
			//if (($rshift["shiftworktype"] == 'work' && $rshift["shiftday"] == $datahari) or $datahari == 'sun'){	//diabaikan dulu harinya ya
			if (($rshift["shiftworktype"] == 'work' )){	
				$countshift++;
			
				list($a, $b, $c)=explode("-", $datenow);
				$hdr=mktime(substr($datarecord, 0, 2), substr($datarecord, 3, 2), 0, $b, $c, $a);				
				$hdf=mktime(substr($rshift["shiftin"], 0, 2), substr($rshift["shiftin"], 3, 2), 0, $b, $c, $a);
				
				$hour_diff1=($hdr - $hdf) / 60;	
				$hour_diff=abs($hour_diff1);
				
				if ($datarecord == "00:00"){
					$shiftid=$rshift["shiftworkname"];		
					break;
				}
				$default_temp[$countshift]=$hour_diff;
				$shift_temp[$countshift]=$rshift["shiftworkname"];
				$shiftid=$rshift["shiftworkname"];
					
				//bandingkan dengan yang sebelumnya					
				
				if ($banding==0){
					$banding=$default_temp[$countshift];						
					$cc=$countshift;						
				}else{						
					if ($banding<=$default_temp[$countshift]){
						$banding=$banding;
						$shiftid=$shift_temp[$cc];
					}else{
						$banding=$default_temp[$countshift];
						$cc=$countshift;
					}
				}		
			}//endif work		
		}//endif
	}//end for
}//end function

function getdatadate($tgl){
	global $work_day; global $shiftid; global $shiftgroup; global $intshift;
	global $arrshift; global $bolschedule;	
	
	$data=date("D", strtotime($tgl));
	if ($work_day=='2' || $work_day=='3') $data="hol";
	
	//pastikan di shift ada	
	$ketemu=0;
	
	foreach ($arrshift as $key => $val) {			
	  if(($val['shiftgroup'] == $shiftgroup) && (strtolower($val['shiftday']) == strtolower($data)) ){		
		  $ketemu=1;		  
		  return strtolower($data);
	  }
	}
	
	if ($ketemu == 0 && ($work_day != '2')|| $work_day!='3') $data="eve";
	return strtolower($data);	
}

function holiday($datenow){
	global $datenow; global $work_day; global $descr; global $timein; global $timeout; 
	global $intholiday; global $arrholiday; global $normalhour; global $strlate; 
	global $shiftid; 
	
	
	if(count($arrholiday) > 0){
		foreach ($arrholiday as $key => $val):
			if ($val['holidaydate'] == $datenow):
				if ($val['reliday']=='1'){
					$work_day=3;
				}else{
					$work_day=2;
				}
				
				if ($timein=='' && $timeout=='') {
					$timein="";
					$timeout="";
					$projectid="";
				}			
				
				$normalhour="00:00";
				$strlate="";
				$reoccurrence =$val["reoccurrence"];
				$calculation=$val["calculation"];
				$descr="".$val["descr"];
				
                break;
		   endif;
	   endforeach;
	}
}//function holiday

function leave($datenow){
	global $datenow; global $empid; global $work_day; global $descr; global $get_date_add; global $work_day;
	global $leaveid; global $intleave; global $arrleave; global $during; global $duringw; global $normalhour;
	global $leaveemp; global $leave_late;
	
	$leave_late	=0;	
	$fnd=@array_search($empid . "^_^" . $datenow, $arrleave);	
	if(!empty($fnd)){
		$leaves=@explode("^_^", $leaveemp[$fnd]);
		if ($leaves[2] != 2 && $leaves[2] != 1){
			$leaveid=$leaves[3];
			
			if(empty($leaves[4])){
				$descr=$leaves[3];
			}else{
				$descr=$leaveid." (".$leaves[4]." )";
			}
			
			//jika late-nya = 1 maka dihilangkan jam keterlambatan jika ada telat
			// cek di tabel tbtleavea
			list($a, $b)=explode(",", $leaves[3]);
			$sql="select * from `tbtleavea` where `leaveid`='$a'";
			$mys=mysql_query($sql);
			while($r=mysql_fetch_array($mys)){
				if ($r['late']=='1'){
					$leave_late=1;					
				}
			}
			
			if ($leave_late<>'1'){
				$normalhour="00:00";
			}
		}else{
			$leaveid="------";
			$descr="";
		}
	}
	
	
}//function holiday

function dateadd($jam, $menit, $detik, $bulan, $tanggal, $tahun, $interval, $param, $format, $separator){
	global $get_date_add;	
	
	$t = mktime($jam, $menit, $detik, $bulan, $tanggal, $tahun);
	$get_date = date('d M Y H:i:s', $t);
	
	switch($param){
		case "detik": $param="second"; break;
		case "menit": $param="minute"; break;
		case "jam": $param="hour"; break;
		case "hari": $param="day"; break;
		case "bulan": $param="month"; break;
		case "tahun": $param="year";// H:i:s
	}//end switch
	
	$add_time = strtotime($get_date . ' +' . $interval . ' ' . $param);
	switch($format){		
		case "short": $get_date_add = date('Y' . $separator . 'm' . $separator . 'd', $add_time); break;
		case "long": $get_date_add = date('Y' . $separator . 'm' . $separator . 'Y H:i:s', $add_time); break;
	}//end switch
	
	return $get_date_add;
}

function selisih($jam_masuk, $jam_keluar) {  
	list($h, $m, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h, $m, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))? "00": $s;
	$m2=(empty($m))? "00": $m;
	$h2=(empty($h))? "00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	$dtSelisih =$dtAkhir-$dtAwal;
	
	$totalmenit=abs($dtSelisih/60);	
	$jam =explode(".",$totalmenit/60);
	$sisamenit=($totalmenit/60)-$jam[0];	
	$sisamenit2=abs($sisamenit*60);
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);	
}
function selisihbreak($jamawal,$jamahir){
	$variance = strtotime($jamahir) - strtotime($jamawal);			
	$jamvariance = floor(($variance % 86400) /3600);
	$menitvariance= floor(($variance %3600) /60);
	$variance = strtotime($jamvariance.":".$menitvariance);
	$variance = date("H:i",$variance);
	
	$selisihjam=$variance;
	return $selisihjam;	
}
function selisihjambreak2($jamawal,$jamahir){
	$variance = strtotime($jamawal) - strtotime($jamahir);
	$jamvariance = floor(($variance % 86400) /3600);
	$menitvariance= floor(($variance %3600) /60);
	$variance = strtotime($jamvariance.":".$menitvariance);
	$variance = date("H:i",$variance);
	
	$selisihjam=$variance;
	return $selisihjam;
	
}

function selisihbedahari($jam_masuk, $tglmasuk, $jam_keluar, $tglkeluar) {  
	list($y, $m, $d) = explode(":", $tglmasuk);
	list($h, $i, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$i1=(empty($i))? "00": $i;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $i1, $s1, $m, $d, $y);
		
	list($y, $m, $d) = explode(":", $tglkeluar);
	list($h, $i, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))? "00": $s;
	$i2=(empty($i))? "00": $i;
	$h2=(empty($h))? "00": $h;
	$dtAkhir = mktime($h2, $i2, $s2, $m, $d, $y);
	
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

function selisihnormal($jam_masuk, $jam_keluar) {
	global $datenow;
	
	
	if ($jam_masuk<>'' && $jam_keluar<>''){
		//echo "jammasuk ".$jam_masuk." jam keluar ".$jam_keluar."<br>";
		list($h1, $m1, $s1) = explode(":", $jam_masuk);
		
		$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
		list($h1, $m1, $s1) = explode(":", $jam_keluar);	
		$dtAhir = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
		if ($dtAhir<$dtAwal){
			list($h1, $m1, $s1) = explode(":", $jam_keluar);
			$jam_keluar=24 + abs($h1).":".$m1;
		}
		
		list($h, $m, $s) = explode(":", $jam_masuk);
		//$buatWaktuMulai=mktime($h,$m,$s,1,1,1);
		
		$s1=(empty($s))? "00": $s;
		$m1=(empty($m))? "00": $m;
		$h1=(empty($h))? "00": $h;
		
		$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
			
		list($h, $m, $s) = explode(":", $jam_keluar);
		
		$s2=(empty($s))?"00":$s;
		$m2=(empty($m))?"00":$m;
		$h2=(empty($h))?"00":$h;
		$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
		
		//pulang pagi	
		if($dtAkhir < $dtAwal){		
			$totaljam=date("H:s", (mktime(24, 0, 0, date("m"), date("d"), date("Y")) - $dtAwal) + $dtAkhir);
			$dtSelisih=$totaljam * 3600;				
		}else{
			$dtSelisih =$dtAkhir - $dtAwal;	
		}

		$totalmenit=abs($dtSelisih / 60);	
		$jam =explode(".", $totalmenit / 60);
		
		
		$sisamenit=($totalmenit / 60) - $jam[0];	
		

		$sisamenit2=abs($sisamenit * 60);
		if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
		
		$jml_jam=$jam[0];
		$jmljam=sprintf("%02d", $jml_jam);	
		
		return $jmljam . ":" . sprintf("%02d", $sisamenit2);
	}
}
	
function calc_overtime($otid, $realot, $kode_hari){
	global $arrot; global $arrotr;global $arrotreg; global $arrothol;
	//dipisahkan antara jam dan menitnya
	list($jam, $menit) = explode(":", $realot);

	//$menit=($menit * 60) / 100;
	$menit=(int)(empty($menit))?"00":$menit;
	
	$jam=(int)((empty($jam))?"00":$jam)*60;	
	$totalot=$realot;//$jam+$menit;
	
	if ($kode_hari=='0'){					
		$strsql="SELECT `payotid` FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";			
		$ex=mysql_query($strsql);
		$adadata=mysql_fetch_array($ex);
		
        if ($adadata)
			$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";
		else
			$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='everyday'";	
	}elseif ($kode_hari=='1' || $kode_hari=='2'){	
		$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='holiday'";	
	}elseif ($kode_hari=='3'){	
		$strsql="SELECT * FROM `tbpayovertma` WHERE `payotid`='$otid' AND `otday`='Religiousday'";	
	}
	
	$exec=mysql_query($query);
	$ex=mysql_query($strsql);
	$row=mysql_fetch_array($ex);
	$MAXOT=intval($row['maxot']);
	
	$counthour=0;
    $rentangwkt=0;
	$hasilcalot=0;
	$arrot1=array(); $arrot2=array(); $arrot3=array(); $arrot4=array();
	$rentangwkt=$totalot;
	if ($rentangwkt > $MAXOT) $rentangwkt=$MAXOT;
	
	//echo $rentangwkt."<br>";
	for($g=1; $g <= 5; $g++){		
        if ($rentangwkt < 0){
            break;
        }elseif($row['h' . $g] < $rentangwkt){			
            if($row['h' . $g]==(-1)){
                $counthour+=floatval($row['x'.$g]) * $rentangwkt;
				$hasilcalot=floatval($row['x'.$g]) * $rentangwkt;
                if ($g == 1) $arrot[$g]=$hasilcalot;
                elseif($g == 2) $arrot[$g]=$hasilcalot;
                elseif($g == 3) $arrot[$g]=$hasilcalot;
                elseif($g == 4) $arrot[$g]=$hasilcalot;			

                break;
            } else{
                $counthour+=($row['x' . $g] * $row['h' . $g]);	
				$hasilcalot=($row['x' . $g] * $row['h' . $g]);				
			}		
        } elseif($row['h' . $g] >= $rentangwkt){
            $counthour+=($row['x' . $g] * $rentangwkt);	
			$hasilcalot=($row['x' . $g] * $rentangwkt);	
		}
		
					
        if ($g==1) $arrot[$g]=$hasilcalot;
        elseif($g==2) $arrot[$g]=$hasilcalot;
        elseif($g==3) $arrot[$g]=$hasilcalot;
        elseif($g==4) $arrot[$g]=$hasilcalot;
        $rentangwkt=$rentangwkt - $row['h' . $g];		
    }
}//end function

//Function SumMonthly

function SumMonthly(){
	global $dataemp; global $dataempresign; global $datagroup; global $datashift;
	global $datareadot; global $datatitle; global $dataempstsid; global $from_date;
	global $fromdate; global $dataot; global $data; global $from_date2;global $mk;
	global $arrrawdata; global $shiftgroup; global $titleid; global $datepicker; global $emp_resign; 
	global $from_years; global $from_month; global $datepicker2; global $shiftid;
	global $arrrawdataemptgl; global $empstsid; global $to_month; global $otid; global $arrgroupsch; 
	global $to_years; global $rawdataemp; global $groupid; global $emp_read_ot;
	global $arrrawdataemp; global $int; global $to_date; global $reader; global $arrshiftchange;
	global $proses_login; global $proses_manual;
	
	$dataemp[$int] = $data['empid'];	
	$datagroup[$int] = $data['groupid'];	//schedule
	$datashift[$int] = $data['shiftid'];	//shift	
	$dataot[$int]= $data['otid'];//overtime ID
	$datareadot[$int]= $data['ovrautoid'];//baca status overtime(no,spl,auto)
	$datatitle[$int]= $data['titleid'];//baca titleid
	$dataempstsid[$int]= $data['empstsid'];//employee status (kontrak,permanen,daily)
	$dataempresign[$int]= $data['resigndate'];//resign status (kontrak,permanen,daily)
	
	if(is_null($dataempresign[$int]) || $dataempresign[$int]=="0000-00-00")
		$dataempresign[$int]="9999-99-99"; 
	else 
		$dataempresign[$int]=$dataempresign[$int]; 
	
	$empid=$dataemp[$int];
	
	$from_date2= $fromdate;	
	
	$datestart=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, 1, $from_years));
	$dateuntil=date("Y-m-d", mktime(0, 0, 0, $from_month + 1, 1, $from_years));
	
	$datestart2=date("Y-m-d", mktime(0, 0, 0, $to_month - 1, 1, $to_years));
	$dateuntil2=date("Y-m-d", mktime(0, 0, 0, $to_month + 1, 1, $to_years));
	
	$arrgroupsch=array();
	$num=0;
	
	
	if($num == 0){
		$groupid=$data["groupid"];		
		$datefr=strtotime($datepicker);
		$datetl=strtotime($datepicker2) + 86400;
		$duration=$datetl - $datefr;
		for($i = $datefr; $i <= $datetl; $i++):
			$arrgroupsch[date("Y-m-d", $i)]=$groupid;
			$i+=86400;
		endfor;
	}
	
	//cari shiftchange berdasarkan data yang diambil dari user tsb
	$dt1=date("Y-m-d", strtotime($from_years."-".$from_month."-".$from_date) - 86400);
	$dt2=date("Y-m-d", strtotime($to_years."-".$to_month."-".$to_date) + 86400);
	

	//load raw data	
	//cek dulu schedule yang hari kemarin ada yang pulang lewat hari	
	list($a, $b, $c)=explode("-", $datepicker);		
	$mk=date('Y-m-d', mktime(0, 0, 0, $b, $a - 1, $c));
	
	//schedule ($mk); //cek schedulenya dulu (antisipasi kalau data yang pulang pagi)			
	if ($shiftid != '')	shift($mk,$datepicker);
	
	$titleid=strtolower($datatitle[$int]);//di set jabatannya
							
	$dt1=date("Y-m-d", strtotime($from_years . "-" . $from_month . "-" . $from_date) - 86400);
	$dt2=date("Y-m-d", strtotime($to_years . "-" . $to_month . "-" . $to_date) + 86400);	
	
	$h=0;
	$j=0;	
	
	$sqlR="SELECT `empid`, `datet`, `time`, `fk`, `nodeid`, `mode` FROM `tbarawdata` WHERE 
		`empid`='$empid' AND (`datet` BETWEEN '$dt1' AND '$dt2') ORDER BY `datet` 
		ASC, `time` ASC";
	$RqueryR=mysql_query($sqlR);
	
	while($r=mysql_fetch_array($RqueryR)){ 
		$h++;
		
		if (($data['fk']=='30')){// && ($j=='0')){//antisipasi jika data yang pertama adalah out maka gak diambil
		}else{
			if($data['nodeid'] !='0000000'){
				$j++;	
				
				$combStr=$r['empid']."^_^".$r['datet'];
				$fk=$r['fk'] == "-1"? "0": $r['fk'];
				$value=$r['time']."^_^".$fk."^_^".$r['nodeid']."^_^".$r['flag']."^_^".$r['mode']."^_^".$r['datet'];
				
				$arrrawdata[$r['empid']][$r['datet']][]=array("time" => $r["time"], "fk" => $r['fk'], 
									  "nodeid" => $r['nodeid'], "flag"=>'0', 
									  "mode" => $r['mode'],"datet"=>$r['datet']);
				$arrrawdataemptgl[$r['empid']][$r['datet']][]=1;					
				$arrrawdataemp[$r['empid']][$r['datet']][]=$r['fk'];			
				$rawdataemp[$r['empid']][$r['datet']][]=$value;
			}else if ($data['nodeid']=='0000000' && $data['approved']=='c'){
				$j++;	
				$arrrawdata[$intrawdata]=array("empid"=>$data['empid'],"datet"=>$data['datet'],"time"=>$data["time"],
				"fk"=>$data['fk'],"nodeid"=>$data['nodeid'],"flag"=>'0');
				
				$arrrawdataemptgl[$intrawdata]=$data['empid']."^_^".$data['datet'];
				$arrrawdataemp[$intrawdata]=$data['empid']."^_^".$data['datet']."^_^".$data['fk'];			
				$rawdataemp[$intrawdata]=$data['empid']."^_^".$data['datet']."^_^".$data['time']."^_^".$data['fk']
				."^_^".$data['nodeid']."^_^".$data['flag'];	
			}
			//echo $r['time']."   ".$r['datet']."<Br>";
		}
		
	}
	
	
    //================================END Raw Data==========================================================			
	//baru lakukan pemprosesan									
	$empid=$dataemp[$int]; //nomor empid
	$shiftgroup=$datashift[$int]; //nama grup shift	
	$groupid=$datagroup[$int];	//nama grup id schedule
	$otid=$dataot[$int]; //nama group overtime
	$titleid=$datatitle[$int];
	$empstsid=$dataempstsid[$int];//employee status
	$emp_resign=$dataempresign[$int];//tanggal resign
	$emp_read_ot=$datareadot[$int];//baca status overtimenya
}



function insAttd(){
	global $arrQ;
	
	$tdaily="";
	$tmonthly="";
		
	// Template Query daily and monthly earlyout
	$tQD="INSERT INTO `rpt_dailytsa_fix` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, 
		  `timein`, `timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, 
		  `projectid`, `normalhour`, `splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, 
		  `hour_ot4`, `overtime`, `datem_out`, `day`, `temp5`, `descr`,`break_ot`,`earlyout`,`break`) VALUES ";
		  
	$tQM="INSERT INTO `tbamonthlytsa` (`username`, `empid`, `datem`, `autom`, `shiftid`, 
		 `leaveid`, `timein`, `timeout`, `datem_out`, `projectid`, `normalhour`, `overtime`, 
		 `remark`, `work_day`,  `latebreak`, `late`, `driving`, `otearlys`, `otearlye`, `otafters`,
		 `otaftere`,`shift_in`,`shift_out`,`count_shift_rmd`) VALUES ";
	
	$tKM="INSERT INTO `sys_vtrs_employee_absen` (`machine_id`, `attendance_id`, `shift_id_sc`, `datein_sc`, 
		 `dateout_sc`, `datein_ac`, `dateout_ac`, `fstatus`, `description`, `createdate`, `moduser`,`moddate`) VALUES ";
		  
	foreach($arrQ as $idxs => $a){
		$daily="";
		$monthly="";
		$kelola="";
		
		if(is_array($arrQ[$idxs])){
			foreach($arrQ[$idxs] as $idx => $b){
				$QD=$arrQ[$idxs][$idx]["daily"];
				$QM=$arrQ[$idxs][$idx]["monthly"];
				$KM=$arrQ[$idxs][$idx]["kelola"];
				
				if($daily != "") $daily.=", ";
				$daily.=$QD;
				
				if($monthly != "") $monthly.=", ";
				$monthly.=$QM;
				
				if ($KM<>""){
					if($kelola != "") $kelola.=", ";
					$kelola.=$KM;
				}
				
			} // foreach $arrQ[$idxs]
		} // is_array($arrQ[$idxs])
		
		if($daily != ""){
			$start=microtime(true);
			$query=$tQD . $daily;
			// echo $query."<br/>";
			$mysql=mysql_query($query);
		} // $daily != ""
		
		
		if($monthly != ""){
			$start=microtime(true);
			$query=$tQM . $monthly;	
			$mysql=mysql_query($query);
		} // $monthly != ""
		
		/*if($kelola != ""){
			$start=microtime(true);
			$query=$tKM . $kelola;	
			$mysql=mysql_query($query);
		}*/
	} // foreach $arrQ	
}
?>