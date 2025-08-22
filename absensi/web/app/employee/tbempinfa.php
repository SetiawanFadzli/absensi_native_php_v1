<?php

	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	include "function_file/function_history.php";
	
	
	
	getSystem();
	
	if(isset($_POST['empid'])){
		setMyCookies("empid",$_POST['empid']);
		setMyCookies("firstname",$_POST['firstname']);
		setMyCookies("midname",$_POST['midname']);
		setMyCookies("lastname",$_POST['lastname']);
		setMyCookies("cardid",$_POST['cardid']);
		setMyCookies("userid",$_POST['userid']);
		setMyCookies("userid_new",$_POST['userid_new']);
		setMyCookies("password",$_POST['password']);
		setMyCookies("companyid",$_POST['companyid']);
		setMyCookies("positionid",$_POST['positionid']);
		setMyCookies("divisionid",$_POST['divisionid']);
		setMyCookies("deptid",$_POST['deptid']);
		setMyCookies("titleid",$_POST['titleid']);
		setMyCookies("jobdesc",$_POST['jobdesc']);
	}else{
		setMyCookies("empid","");
		setMyCookies("firstname","");
		setMyCookies("midname","");
		setMyCookies("lastname","");
		setMyCookies("cardid","");
		setMyCookies("userid","");
		setMyCookies("userid_new","");
		setMyCookies("password","");
		setMyCookies("companyid","");
		setMyCookies("positionid","");
		setMyCookies("divisionid","");
		setMyCookies("deptid","");
		setMyCookies("titleid","");
		setMyCookies("jobdesc","");
	}
	
	
	// echo "39 =>".getMyCookies('keico_username')."<br/>";
	// echo "40 =>".getMyCookies("companyselect_".getMyCookies('keico_username'))."<br/>";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Employee";
	$menu="Master Employee";

	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php"); exit;}
	
	$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' AND `activestatus`='active'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql);
	$user=$row["grpcompaccessa"];
	
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	
	while($data=sql_fetch_array($Rquery)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0; $idivision=0; $idept=0;$ititle=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $ArrTitle=array(); 
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";

	$Rquery=sql_query($sqlquery);
	
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrComp[$icompany]=$data['sectionname'];
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				$ArrDiv[$idivision]=$data['sectionname'];
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				$ArrDept[$idept]=$data['sectionname'];
			}else if ($data['sectionstatus']=="title") {
				$ititle++; 
				$ArrTitle[$ititle]=$data['sectionname'];
			}
		}
	}
    
	if($_GET['action']=='edit2'){
		$id_emp = $_GET['idemp'];
	}else{
		$id_emp = $_GET['empid'];	
	}
	
	if(empty($id_emp))$id_emp=getMyCookies("empidcookies");
	$empid=$id_emp;
	
	if(strtolower($_GET["action"]) == "findemp"){
		$supervisor=$_POST['supervisor'];
		$divisionid = $_POST['divisionid'];
		$depart = $_POST['deptid'];
		$positionid = $_POST['positionid'];
		$titleid = $_POST['titleid'];
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
		
	}else if(strtolower($_GET["action"]) == "selected"){
		$supervisor =$_GET["supervisor"];
		$page=1;
	}
	
	if(getMyCookies("empid")<>""){
		$empid=getMyCookies("empid");
		$firstname=getMyCookies("firstname");
		$midname=getMyCookies("midname");
		$lastname=getMyCookies("lastname");
		$cardid=getMyCookies("cardid");
		$userid=getMyCookies("userid");
		$userid_new=getMyCookies("userid_new");
		$passid=getMyCookies("password");
		$companyid=getMyCookies("companyid");
		$positionid=getMyCookies("positionid");
		$divisionid=getMyCookies("divisionid");
		$deptid=getMyCookies("deptid");
		$titleid=getMyCookies("titleid");
		$jobdesc=getMyCookies("jobdesc");
	}
	
	$query_cek="select * from `tbtempidsetting` where '$now' between `datefr` and `datetl` order by datefr desc limit 1";
	$cari=sql_query($query_cek);
	$ketemu=sql_fetch_array($cari);
	
	if($ketemu){
		 if(strtolower($ketemu['type'])=='manual'){
			 $read=" ";
		 }else{
			 $read="ReadOnly";
		 }
	}else {
		 $read=" ";
	}
	
	$chng=0;
	
	if($_GET['empdList'] <> ""){
		$empid = $_GET['empdList'];
	}
	
	
	
	if($_POST["save"] or $_GET["action"] == "change"){
		
		IF($_POST['divisionid']<>""){
			$chng=0;
		}else{
			$chng=1;
		}
		
		$empid=$_POST['empid'];
		$o=$_POST['userid'];
		$q=$_POST['userid_new'];
		
		$empid2=$_POST['id_emp']; //VALIDASI JIKA USER IDNYA SUDAH ADA YANG MENGGUNAKAN
		$s="select * from `tbempinfa` where userid='$o'";
		$q=sql_query($s);
		$c=sql_num_rows($q);
		$val_ada = sql_fetch_array($q);
		$val_empid = $val_ada['empid'];
		$count = strlen(decrypt($val_ada['passid']));
		$countnya="";
		
		
		
		for($b=1;$b<=$count;$b++){ $countnya.= "*";}
		
		if($countnya == $_POST['passid']){
			$passid = decrypt($_POST['passid2']);	
		}else{
			$passid = $_POST['passid'];
		}
		
		$query_cek="select * from `tbtempidsetting` where '$now' between `datefr` and `datetl` order by datefr desc limit 1";
		$cari=sql_query($query_cek);
		$ketemu=sql_fetch_array($cari);
			
		if($ketemu){
			if(strtolower($ketemu['type'])=='auto'){
				$s="select count(empid) as total from `tbempinfa`";
				$q=sql_query($s);
				$total=$s['total'];
						
				for($t=1;$t<=10;$t++){
					$desc=$ketemu['desc'.$t];
					$real=$ketemu['real'.$t];
					
					if($desc<>""){
						if($desc="Fixed Character"){
							$value.=$real;
						}
								
						if($desc=="Year"){
							$value.=$real;
						}
							
						if($desc=="Month"){
							$value.=$real;
						}
								
						if($desc=="Day"){
							$value.=$real;
						}
							
						if($desc=="Separator"){
							$value.=$real;
						}
								
						if($desc=="Number"){
							$length=strlen(trim($real));
							$nomor=$total + 1;
							$value.=sprintf("%0".$length."d",$nomor);
						}
					}
				}
			}
			$_POST['id_emp']=$value;	
		}
			
		$id_emp			=	$_POST['id_emp'];
		$firstname		=	trim($_POST['firstname']);
		$midname		=	trim($_POST['midname']);
		$lastname		=	trim($_POST['lastname']);
		$cardid			=	$_POST['cardid'];
		$userid			=	$_POST['userid'];
		$userid_new		=	$_POST['userid_new'];
		$companyid		=	$_POST['companyid'];
		$divisionid		=	$_POST['divisionid'];
		$subdivid		=	$_POST['subdivid'];
		$deptid			=	$_POST['deptid'];
		$subdeptid		=	$_POST['subdeptid'];
		$positionid		=	$_POST['positionid'];
		$titleid		=	$_POST['titleid'];
		$jobdesc		=	$_POST['jobdesc'];
		$datepicker		=	$_POST['datepicker'];			
		$datepicker2	=	$_POST["datepicker2"];
		$datepicker3	=	$_POST['datepicker3'];
		$empstsid		=	$_POST['empstsid'];
		$taxid			=	$_POST['taxid'];
		$taxmethodid	=	$_POST['taxmethodid'];
		$shiftid		=	$_POST['shiftid'];
		$groupid		=	$_POST['groupid'];
		$insurance		=	$_POST['genderid'];
		$insurance2		=	$_POST['insurance2'];
		$insurance3		=	$_POST['insurance3'];
		$insuranceid	=	$_POST['insuranceid'];
		$insurance2id	=	$_POST['insurance2id'];
		$insurance3id	=	$_POST['insurance3id'];
		$intphone		=	$_POST['intphone'];
		$extphone		=	$_POST['extphone'];
		$intfax			=	$_POST['intfax'];
		$bankid			=	$_POST['bankid'];
		$accnumber		=	$_POST['accnumber'];
		$bank2id		=	$_POST['bank2id'];
		$accnumber2		=	$_POST['accnumber2'];
		$bank3id		=	$_POST['bank3id'];
		$accnumber3		=	$_POST['accnumber3'];
		$accname		=	$_POST['accname'];
		$salrypertrans	=	$_POST['salrypertrans'];
		$accname2		=	$_POST['accname2'];
		$salrypertrans2	=	$_POST['salrypertrans2'];
		$accname3		=	$_POST['accname3'];
		$salrypertrans3	=	$_POST['salrypertrans3'];
		$dayvacright	=	$_POST['dayvacright'];
		$dayhospright=$_POST['dayhospright'];
		$daymedicalright=$_POST['daymedicalright'];
		$email=$_POST['email'];
		$placeofjob=$_POST['placeofjob'];
		$maxcredits=$_POST['maxcredits'];
		$jamsostek=$_POST['jamsostek'];
		$otid=$_POST['otid'];
		$empcatid=$_POST['empcatid'];
		$empclass=$_POST['empclass'];
		$empgrade=$_POST['empgrade'];
		$maritalcid=$_POST['maritalcid'];
		$ovrautoid=$_POST['ovrautoid'];
		$currid=$_POST['currid'];
		$grptblid=$_POST['grptblid'];
		$imagedir=$_POST['imagedir'];
		$astekcalc=$_POST['astekcalc'];
		$supervisor=$_POST['supervisor'];
		$codeid=$_POST['codeid'];
		$ignatt=$_POST['ignatt'];
		$reader=$_POST['reader'];
		$registerdatejamsostek=$_POST['datepicker4'];
		$grpreport=$_POST['grpreport'];
		$training=$_POST['training'];
		$email = $_POST['email'];
		$intphone = $_POST['intphone'];
		$extphone = $_POST['extphone'];
		$intfax = $_POST['intfax'];
		$annualleave = $_POST['annualleave'];
		$leavecredits = $_POST['leavecredits'];
		//buat leave tahun lalu
		$annualleave2 = $_POST['annualleave2'];
		$leavecredits2 = $_POST['leavecredits2'];
		//buat leave addtional
		$adleave= $_POST['adleave'];
		$floor = $_POST['floor'];
		$bmnumber = $_POST['bmnumber'];
		$vipcard=$_POST['vipcard'];	
		$building=$_POST['building'];
		$maxdata=readMax();
			
		if(empty($id_emp)){	//calculate annual leave & leavecredits	
			$Arr_Limit1=array();//Arr Leavecredits
			$Arr_Limit2=array();
			$Arr_Value=array();
			$QRY_Leave="SELECT * FROM `tbtleavecredits` WHERE `grade`='$positionid' AND ('$datepicker' BETWEEN `datefr` 
						AND `datetl`) ORDER BY `datefr`";
			$Exec=sql_query($QRY_Leave);
			$DT_Leave=sql_fetch_array($Exec);
			
			for($x=1;$x<=10;$x++){
				if(!empty($DT_Leave['value'.$x])){
					$Arr_Limit1[$x]=$DT_Leave['limit_awal'.$x];
					$Arr_Limit2[$x]=$DT_Leave['limit_akhir'.$x];
					$Arr_Value[$x]=$DT_Leave['value'.$x];
				}
			}
				
			if(!empty($datepicker)){
				$tgl=substr($datepicker,8,2);
				
				if(intval($tgl)<=15){
					$tambah=0;
				}else {
					$tambah=1;
				}
					
				$date_banding=date("Y-m-d",mktime(0,0,0,1,1,date("Y")));
				$NEW_HIRE=date("Y-m-d",mktime(0,0,0,substr($datepicker,5,2) + $tambah,1,substr($datepicker,0,4)));
				$HIRE2=date("Y-m-d",mktime(0,0,0,substr($NEW_HIRE,5,2),1,substr($date_banding,0,4)));
				$Compare=date("Y-m-d",mktime(0,0,0,substr($date_banding,5,2),substr($date_banding,8,2)-1,substr($date_banding,0,4)));
				$New_Comp=date("Y-m-d",mktime(0,0,0,substr($Compare,5,2),substr($Compare,8,2),substr($Compare,0,4)+1));// Masa kerja 1
					
				if($NEW_HIRE == $date_banding)$NEW_HIRE=$date_banding;
				if($NEW_HIRE > $Compare)$Compare=$New_Comp;
				$Masa_Kerja=round((strtotime($Compare) - strtotime($NEW_HIRE)) / (60 * 60 * 24 * 30));
				$Tahun_kerja=round($Masa_Kerja / 12,1);// Masa Kerja2
					
				$Masa_Kerja2=round((strtotime($New_Comp) - strtotime($NEW_HIRE)) / (60 * 60 * 24 * 30));
				$Tahun_kerja2=round($Masa_Kerja2 / 12,1);
				   
				$MAX=count($Arr_Value);
				$annualeave=0;
					
				for($y=1;$y<=count($Arr_Value);$y++){
					if($Tahun_kerja >=$Arr_Limit1[$y] && $Tahun_kerja <=$Arr_Limit2[$y]){
						if($y < $MAX){
							$z=$y+1;
								
							if($Tahun_kerja2 > $Arr_Limit2[$y] && $Tahun_kerja2 <=$Arr_Limit2[$z]){
								$Bulan=round((strtotime($New_Comp) - strtotime($HIRE2)) / (60 * 60 * 24 * 30));
								$Bulan_Old=12 - $Bulan;
								$Leave1=round(($Bulan_Old * $Arr_Value[$y])/12,1);
								$find=strstr($Leave1,".");
									
								if($find){
									$pecah=explode(".",$Leave1);
									
									if($pecah[1] < 5){
										$nambah=0;
									}else if($pecah[1]==5){
										$nambah=0.5;
									}else {
										$nambah=1;
									}	
									$Leave1=$pecah[0] + $nambah;
								}
								$Leave2=round(($Bulan * $Arr_Value[$z])/12,1);
								$find2=strstr($Leave2,".");
									 
								if($find2){
									$pecah2=explode(".",$Leave2);
								  
									if($pecah2[1] < 5){
										$nambah2=0;
									}else if($pecah2[1]==5){
										$nambah2=0.5;
									}else {
										$nambah2=1;
									}
								  $Leave2=$pecah2[0] + $nambah2;
								}
									$annualleave=$Leave1 + $Leave2;
								}else {
									$annualleave=$Arr_Value[$y];
								}
							}else if($y==$MAX){
								$annualleave=$Arr_Value[$y];
							}
						   break;  
					   }else if($Tahun_kerja < $Arr_Limit1[1]) {
							$annualleave=round(($Masa_Kerja * $Arr_Value[1])/12,1);
							$find=strstr($annualleave,".");
							if($find){
								$pecah=explode(".",$annualleave);
								if($pecah[1] < 5){
									$nambah=0;
								}else if($pecah[1]==5){
									$nambah=0.5;
								}else {
									$nambah=1;
								}
								$annualleave=$pecah[0] + $nambah;
							} 
							
							break;
					   }
					}
					 
					$leavecredits=$annualleave;
					$leaveupdate=$date_banding;
				}else {
					$a=$_POST['leaveupdate_date'];
					$b=$_POST['leaveupdate_month'];
					$c=$_POST['leaveupdate_years'];
					$leaveupdate=date('Y-m-d',mktime(0,0,0,(int)$b, (int)$a , (int)$c));
					$annualleave=$_POST['annualleave'];
					$leavecredits=$_POST['leavecredits'];
				}				
			}else {
				$a=$_POST['leaveupdate_date'];
				$b=$_POST['leaveupdate_month'];
				$c=$_POST['leaveupdate_years'];
				$leaveupdate=date('Y-m-d',mktime(0,0,0,(int)$b, (int)$a , (int)$c));
				$annualleave=$_POST['annualleave'];
				$leavecredits=$_POST['leavecredits'];
			}
			
		if ($_POST['save']) { 
			$query="SELECT COUNT(*) +
					CASE WHEN (SELECT LEFT(`empstsid`, 1) AS empsts FROM `tbempinfa` WHERE `empid`='{$id_emp}') = '3' THEN
						1
					ELSE
						0
					END
					AS ttl FROM `tbempinfa` WHERE LEFT(`empstsid`, 1) <> '3'";
			$query_sql="SELECT COUNT(*) +
					CASE WHEN (SELECT LEFT([empstsid], 1) AS empsts FROM [dbo].[tbempinfa] WHERE [empid]='{$id_emp}') = '3' THEN
						1
					ELSE
						0
					END
					AS ttl FROM [dbo].[tbempinfa] WHERE LEFT([empstsid], 1) <> '3'";
			
			$mysql=sql_query($query, $query_sql);
			$r=sql_fetch_array($mysql);
			
			if($r["ttl"] <= $maxdata || (getMyCookies("empidcookies")!="")){							
				if(empty($id_emp)){
					sql_query("insert into `tbempleavetemp` (`empid`,`leavecredits`,`annualeave`,`datet`,
					`updated`,`username`) VALUES ('$empid','$leavecredits','$annualleave','$leaveupdate','$now',
					'$keico_username')");				
				}
				$CekUserId=CekUserId();
				if($CekUserId<>""){
					// echo "masuk sini";
					// exit;
					echo "<script language='javascript'>alert('Mohon maaf user id sudah dipakai oleh ".$CekUserId." Mohon untuk dikosongkan terlebih dahulu kolom user id');</script>";
					// echo "<script type='text/javascript'>Alert('Mohon maaf user id sudah dipakai oleh Mohon untuk dikosongkan terlebih dahulu kolom user id');</script>";
				}else{
					save();
				}
				
			} else {
				$msg="Reject by system. Employee data has reached the maximum.";	
				echo "<script language='javascript'>alert('Reject by system. Employee data has reached the maximum.');</script>";				
			}
		}
	}else{
		$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$firstname=trim($data['firstname']);
			$midname=trim($data['midname']);
			$lastname=trim($data['lastname']);
			$cardid=$data['cardid'];
			$userid=$data['userid'];
			$userid_new=$data['userid_new'];
			$passid=decrypt($data['passid']);
			
			$count_pass = strlen($passid);
			$companyid=$data['companyid'];
			$positionid=$data['positionid']; 
			$divisionid=$data['divisionid']; 
			$deptid=$data['deptid']; 
			$titleid=$data['titleid']; 
			$jobdesc=$data['jobdesc'];	
			$datepicker=$data['hiredate'];
			$datepicker2=$data['registerdate'];
			$leaveupdate=$data['leaveupdate'];
			$leaveupdate_date=substr($leaveupdate,8,2);
			$leaveupdate_month=substr($leaveupdate,5,2);
			$leaveupdate_years=substr($leaveupdate,0,4);
			$empstsid=$data['empstsid'];
			$taxid=$data['taxid'];
			$taxmethodid=$data['taxmethodid'];
			$shiftid=$data['shiftid'];
			$groupid=$data['groupid'];
			$insurance=$data['insurance'];
			$insurance2=$data['insurance2'];
			$insurance3=$data['insurance3'];
			$insuranceid=$data['insuranceid'];
			$insurance2id=$data['insurance2id'];
			$insurance3id=$data['insurance3id'];
			$intphone=$data['intphone'];
			$extphone=$data['extphone'];
			$extfax=$data['extfax'];
			$intfax=$data['intfax'];
			$bankid=$data['bankid'];
			$accnumber=$data['accnumber'];
			$bank2id=$data['bank2id'];
			$accnumber2=$data['accnumber2'];
			$bank3id=$data['bank3id'];
			$accnumber3=$data['accnumber3'];
			$accname=$data['accname'];
			$salrypertrans=$data['salrypertrans'];
			$accname2=$data['accname2'];
			$salrypertrans2=$data['salrypertrans2'];
			$accname3=$data['accname3'];
			$salrypertrans3=$data['salrypertrans3'];	
			$dayvacright=$data['dayvacright'];
			$dayhospright=$data['dayhospright'];
			$daymedicalright=$data['daymedicalright'];
			$email=$data['email'];
			$placeofjob=$data['placeofjob'];
			$annualleave=$data['annualleave'];
			$leavecredits=$data['leavecredits'];
			$maxcredits=$data['maxcredits'];	
			$leave_update=$data['leaveupdate'];	
			$jamsostek=$data['jamsostek'];
			$otid=$data['otid'];
			$empcatid=$data['empcatid'];
			$paygrpid=$data['paygrpid'];
			$empclass=$data['empclass'];
			$empgrade=$data['empgrade'];
			$maritalcid=$data['maritalcid'];
			$ovrautoid=$data['ovrautoid'];
			$currid=$data['currid'];
			$grptblid=$data['grptblid'];
			$imagedir=$data['imagedir'];
			$astekcalc=$data['astekcalc'];
			$supervisor=($_GET["supervisor"]==""?$data['supervisor']:$_GET["supervisor"]);	
			$img=$data['imagedir'];
			$datepicker2=$data["resigndate"];
			$resign_aktif=$data['resign_aktif'];
			$codeid=$data['code'];
			$ignatt=$data['bolattendance'];
			$reader=$data['readertype'];
			$registerdatejamsostek=$data['registerdatejamsostek'];
			$grpreport=$data['grpreport'];
			$typesalary=$data['typesalary'];
			$email = $data['email'];
			$intphone = $data['intphone'];
			$extphone = $data['extphone'];
			$intfax = $data['intfax'];
			$annualleave2 = $data['annualleave2'];
			$leavecredits2 = $data['leavecredits2'];
			$adleave= $data['adLeave'];
			$floor = $data['insuranceid'];
			$genderid=$data['insurance'];
			$bmnumber=$data['k_spv'];
			$vipcard=$data['vipcard'];
			$building=$data['insurance2'];
			$PROSES=1;
		}
		// echo "masuk sini";
	// exit;
	}
	
	
	
	function CekUserId(){
			global $userid;
			
			$S="select * from `tbempinfa` WHERE `userid`='$userid'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q);
			$useridada="";
			
			if($D){
				if($userid<>"" && $userid<>0 && $userid<>"0"){
					$useridada=$D['firstname']." ".$D['midname']." ".$D['lastname'];
				}
			}
			return $useridada;
			
			
	}
	
	function save() {
		global $keico_username; global $now; global $msg; global $empid; global $firstname; global $midname; global $lastname;
		global $cardid; global $userid; global $userid_new; global $passid; global $companyid; global $divisionid; global $subdivid; global $deptid;
		global $subdeptid; global $positionid; global $jobdesc; global $datepicker; global $datepicker2;
		global $datepicker3;global $empstsid; global $taxid; global $taxmethodid; global $shiftid; global $groupid; global $insurance; 
		global $insurance2; global $insurance3; global $insuranceid; global $insurance2id; global $insurance3id; global $intphone; 
		global $extphone;global $extfax; global $intfax; global $bankid; global $accnumber; global $bank2id; global $accnumber2; 
		global $bank3id;global $accnumber3; global $accname; global $salrypertrans; global $accname2; global $salrypertrans2; 
		global $accname3;global $salrypertrans3; global $dayvacright; global $dayhospright; global $daymedicalright; global $email; 
		global $placeofjob;global $annualleave; global $leavecredits; global $maxcredits; global $leaveupdate; global $jamsostek; 
		global $otid;global $empcatid; global $empclass; global $empgrade; global $maritalcid;
        global $ovrautoid; global $currid; global $grptblid; global $salary; global $astekcalc;
		global $supervisor;global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $menu; global $module; global $codeid;
		global $ignatt; global $registerdatejamsostek; global $reader; global $filesave2;global $annualleave2; global $leavecredits2;
		global $adleave; global $floor; global $bmnumber; global $vipcard; global $building;
				
		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
		
		$file_name2 = $_FILES['image2']['name'];
		$tmp_name2  = $_FILES['image2']['tmp_name'];
		$file_size2 = $_FILES['image2']['size'];
		$file_type2 = $_FILES['image2']['type'];
	  
	  	$destination="image/picture/employee/";
		$file_content="";
		$filesave=", ";
	  	
		$destination2="image/picture/sign/";
		$file_content2="";
		$filesave2=", ";
		
		if (!empty($file_name)){
			$tempImg=$_POST["logoImg"];
			$tp=explode(".", $tempImg);
			$new=$destination . $empid . "." . $tp[count($tp) - 1];
			@rename($tempImg, $new);
			$upload=1;
			$temp=true;
		}else{
			$temp=true;	
		}
		
		if (!empty($file_name2)){
			$tempImg2=$_POST["logoImg2"];
			$tp=explode(".", $tempImg2);
			$new2=$destination2 . $empid . "." . $tp[count($tp) - 1];
			@rename($tempImg2, $new2);
			$upload=1;
			$temp=true;
		}else{
			$temp=true;	
		}

		if($temp):
			$file_content=$new;
			$filesave=", `imagedir`='$new', ";
			$file_content2=$new2;
			$filesave2=" `imagesignature`='$new2', ";
			$passid=encrypt($passid);
		  
			$id=getMyCookies("empidcookies");
			$access=1;
			
			if ($access == 1){
				if (getMyCookies("empidcookies")!=""){ 
					if ($fndmenu>0){
						if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}//
						
					if ($authorized==1){
						if($new=="" && $new2==""){
							$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
									  `firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid', 
									  `userid`='".ceil($userid)."', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid', 
									  `subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid', 
									  `titleid`='$positionid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `resigndate`='$datepicker2', 	
									  `supervisor`='$supervisor',  `empstsid`='$empstsid', `taxid`='$taxid', `taxmethodid`='$taxmethodid', 
									  `shiftid`='$shiftid', `groupid`='$groupid', `insurance`='$insurance', `intphone`='$intphone', 
									  `extphone`='$extphone', `intfax`='$intfax', `bankid`='$bankid', `accnumber`='$accnumber', 
									  `dayvacright`='$dayvacright', `dayhospright`='$dayhospright', `daymedicalright`='$daymedicalright', 
									  `email`='$email', `placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits', 
									  `maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `jamsostek`='$jamsostek', `registerdate`='$datepicker3',
									  `otid`='$otid', `empcatid`='$empcatid', `empclass`='$empclass', `empgrade`='$empgrade', `maritalcid`='$maritalcid',
									  `ovrautoid`='$ovrautoid', `currid`='$currid', `grptblid`='$grptblid', `astekcalc`='$astekcalc',
									  `insurance2`='$insurance2', `insurance3`='$insurance3', `insuranceid`='$floor',
									  `insurance2id`='$insurance2id', `insurance3id`='$insurance3id', `bank2id`='$bank2id',
									  `accnumber2`='$accnumber2', `bank3id`='$bank3id', `accnumber3`='$accnumber3', `accname`='$accname',
									  `salrypertrans`='$salrypertrans', `accname2`='$accname2', `salrypertrans2`='$salrypertrans2',
									  `accname3`='$accname3', `salrypertrans3`='$salrypertrans3', 
									  `code`='$codeid', `bolattendance`='$ignatt', `readertype`='$reader', `annualleave2`='$annualleave2', 
									  `leavecredits2`='$leavecredits2', `adleave`='$adleave', `k_spv`='$bmnumber',`vipcard`='$vipcard', `insurance2`='$building'  WHERE `empid`='$id'";
						}else if($new!="" && $new2==""){
							$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid',
                                      `firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid',
                                      `userid`='".ceil($userid)."', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid',
                                      `subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid',
                                      `titleid`='$positionid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `resigndate`='$datepicker2',
                                      `supervisor`='$supervisor', `empstsid`='$empstsid', `taxid`='$taxid', `taxmethodid`='$taxmethodid',
                                      `shiftid`='$shiftid', `groupid`='$groupid', `insurance`='$insurance', `intphone`='$intphone',
                                      `extphone`='$extphone', `intfax`='$intfax', `bankid`='$bankid', `accnumber`='$accnumber',
                                      `dayvacright`='$dayvacright', `dayhospright`='$dayhospright', `daymedicalright`='$daymedicalright',
                                      `email`='$email', `placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits',
                                      `maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `otid`='$otid', `empcatid`='$empcatid',
                                      `jamsostek`='$jamsostek', `registerdate`='$datepicker3', `empclass`='$empclass',
                                      `empgrade`='$empgrade', `maritalcid`='$maritalcid', `ovrautoid`='$ovrautoid', `grptblid`='$grptblid',
                                      {$filesave}`astekcalc`='$astekcalc', `insurance2`='$insurance2', `insurance3`='$insurance3',
                                      `insuranceid`='$floor', `insurance2id`='$insurance2id', `insurance3id`='$insurance3id',
                                      `bank2id`='$bank2id', `accnumber2`='$accnumber2', `bank3id`='$bank3id', `accnumber3`='$accnumber3',
                                      `accname`='$accname', `salrypertrans`='$salrypertrans', `accname2`='$accname2', `salrypertrans2`='$salrypertrans2',
                                      `accname3`='$accname3', `salrypertrans3`='$salrypertrans3', `code`='$codeid', `bolattendance`='$ignatt',
                                      `readertype`='$reader',  `annualleave2`='$annualleave2', 
									  `leavecredits2`='$leavecredits2', `adleave`='$adleave', `k_spv`='$bmnumber',`vipcard`='$vipcard',`insurance2`='$building' WHERE `empid`='$id'";
						}else if($new=="" && $new2!=""){
							$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid',
                                      `firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid',
                                      `userid`='".ceil($userid)."', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid',
                                      `subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid',
                                      `titleid`='$positionid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `resigndate`='$datepicker2',
                                      `supervisor`='$supervisor',  `empstsid`='$empstsid', `taxid`='$taxid', `taxmethodid`='$taxmethodid',
                                      `shiftid`='$shiftid', `groupid`='$groupid', `insurance`='$insurance', `intphone`='$intphone',
                                      `extphone`='$extphone', `intfax`='$intfax', `bankid`='$bankid', `accnumber`='$accnumber',
                                      `dayvacright`='$dayvacright', `dayhospright`='$dayhospright', `daymedicalright`='$daymedicalright',
                                      `email`='$email', `placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits',
                                      `maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `otid`='$otid', `empcatid`='$empcatid',
                                      `jamsostek`='$jamsostek', `registerdate`='$datepicker3', `empclass`='$empclass',
                                      `empgrade`='$empgrade', `maritalcid`='$maritalcid', `ovrautoid`='$ovrautoid', `grptblid`='$grptblid'
                                      {$filesave2}`astekcalc`='$astekcalc', `insurance2`='$insurance2', `insurance3`='$insurance3',
                                      `insuranceid`='$floor', `insurance2id`='$insurance2id', `insurance3id`='$insurance3id',
                                      `bank2id`='$bank2id', `accnumber2`='$accnumber2', `bank3id`='$bank3id', `accnumber3`='$accnumber3',
                                      `accname`='$accname', `salrypertrans`='$salrypertrans', `accname2`='$accname2', `salrypertrans2`='$salrypertrans2',
                                      `accname3`='$accname3', `salrypertrans3`='$salrypertrans3', `code`='$codeid', `bolattendance`='$ignatt',
                                      `readertype`='$reader',  `annualleave2`='$annualleave2', 
									  `leavecredits2`='$leavecredits2', `adleave`='$adleave', `k_spv`='$bmnumber',`vipcard`='$vipcard',`insurance2`='$building' WHERE `empid`='$id'";
						}else{
							$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid',
                                      `firstname`='$firstname', `midname`='$midname', `lastname`='$lastname', `cardid`='$cardid',
                                      `userid`='".ceil($userid)."', `passid`='$passid', `companyid`='$companyid', `divisionid`='$divisionid',
                                      `subdivid`='$subdivid', `deptid`='$deptid', `positionid`='$positionid', `subdeptid`='$subdeptid',
                                      `titleid`='$positionid', `jobdesc`='$jobdesc', `hiredate`='$datepicker', `resigndate`='$datepicker2',
                                      `supervisor`='$supervisor',  `empstsid`='$empstsid', `taxid`='$taxid', `taxmethodid`='$taxmethodid',
                                      `shiftid`='$shiftid', `groupid`='$groupid', `insurance`='$insurance', `intphone`='$intphone',
                                      `extphone`='$extphone', `intfax`='$intfax', `bankid`='$bankid', `accnumber`='$accnumber',
                                      `dayvacright`='$dayvacright', `dayhospright`='$dayhospright', `daymedicalright`='$daymedicalright',
                                      `email`='$email', `placeofjob`='$placeofjob', `annualleave`='$annualleave', `leavecredits`='$leavecredits',
                                      `maxcredits`='$maxcredits', `leaveupdate`='$leaveupdate', `otid`='$otid', `empcatid`='$empcatid',
                                      `jamsostek`='$jamsostek', `registerdate`='$datepicker3', `empclass`='$empclass',
                                      `empgrade`='$empgrade', `maritalcid`='$maritalcid', `ovrautoid`='$ovrautoid', `grptblid`='$grptblid'{$filesave}
                                      {$filesave2}`astekcalc`='$astekcalc',`insurance2`='$insurance2', `insurance3`='$insurance3',
                                      `insuranceid`='$floor', `insurance2id`='$insurance2id', `insurance3id`='$insurance3id',
                                      `bank2id`='$bank2id', `accnumber2`='$accnumber2', `bank3id`='$bank3id', `accnumber3`='$accnumber3',
                                      `accname`='$accname', `salrypertrans`='$salrypertrans', `accname2`='$accname2', `salrypertrans2`='$salrypertrans2',
                                      `accname3`='$accname3', `salrypertrans3`='$salrypertrans3', `code`='$codeid', `bolattendance`='$ignatt',
                                      `readertype`='$reader', `annualleave2`='$annualleave2', 
									  `leavecredits2`='$leavecredits2', `adleave`='$adleave', `k_spv`='$bmnumber',`vipcard`='$vipcard',`insurance2`='$building' WHERE `empid`='$id'";
						}
						
						$aktif=1;
					}else{
						$msg="You don't have access to update data..";	
						echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
					}
				}else{
					if ($fndmenu>0){
						if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
					
					if ($authorized==1){
						$S="select * from `tbempinfa` WHERE `empid`='$empid'";
						$Q=sql_query($S);
						$C=sql_num_rows($Q);
						
						if($C>0){
							echo "<script language='javascript'>alert('Employee ID Duplicate');window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php';</script>";
						}else{
							$sqlquery="INSERT INTO `tbempinfa`(`empid`, `firstname`, `midname`, `lastname`, `cardid`, `userid`, `passid`, 
										`companyid`, `divisionid`, `subdivid`, `deptid`, `subdeptid`, `positionid`, `titleid`, `jobdesc`, 
										`hiredate`, `resigndate`, `empstsid`, `taxid`, `taxmethodid`, `shiftid`, `groupid`, `insurance`, 
										`intphone`, `extphone`, `intfax`, `bankid`, `accnumber`, `dayvacright`,  `insurance3`, 
										`insuranceid`, `insurance2id`, `insurance3id`, `bank2id`, `accnumber2`, `bank3id`, `accnumber3`, 
										`updated`, `username`, `accname`, `salrypertrans`, `accname2`, `salrypertrans2`, `accname3`, 
										`salrypertrans3`, `supervisor`, `imagedir`, `imagesignature`, `salary`, `resign_aktif`, `empcatid`, 
										`dayhospright`, `daymedicalright`, `annualleave`, `leavecredits`,`maxcredits`, `ovrautoid`, `jamsostek`,  
										`registerdate`, `email`, `code`, `bolattendance`,`readertype`, `registerdatejamsostek`, `otid`,  
										`placeofjob`, `annualleave2`, `leavecredits2`, `adleave`, `k_spv`,`vipcard`, `insurance2`) VALUES ('$empid', '$firstname', '$midname', 
										'$lastname', '$cardid', '".ceil($userid)."', '$passid', '$companyid', '$divisionid', '$subdivid', '$deptid', 
										'$subdeptid', '$positionid', '$positionid','$jobdesc', '$datepicker', '$datepicker2', '$empstsid', 
										'$taxid', '$taxmethodid', '$shiftid', '$groupid', '$insurance', '$intphone', '$extphone', '$intfax', 
										'$bankid', '$accnumber', '$dayvacright', '$insurance3', '$floor', '$insurance2id', 
										'$insurance3id','$bank2id', '$accnumber2', '$bank3id', '$accnumber3', '$now', '$keico_username', 
										'$accname', '$salrypertrans', '$accname2', '$salrypertrans2', '$accname3', '$salrypertrans3', 
										'$supervisor', '$file_content', '$file_content2', '$salary', 'c', '$empcatid', '$dayhospright', 
										'$daymedicalright', '$annualleave', '$leavecredits', '$maxcredits', '$ovrautoid', '$jamsostek', 
										'$datepicker3', '$email', '$codeid', '$ignatt', '$reader', '$registerdatejamsostek', '$otid', 
										'$placeofjob', '$annualleave2', '$leavecredits2', '$adleave', '$bmnumber','$vipcard', '$building')";
							
							$aktif=0;
						}
					}else{
						$msg="You don't have access to write data..";	
						echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
					}
				}
			}
			
			// echo $sqlquery;
			// exit;
			
			$passid=decrypt($passid);
			$hasil=sql_query($sqlquery);   
			// exit;
			if ($hasil){
				if(empty($msg)){	
					
					// Insert or Update History Employee
					$id=(getMyCookies("empidcookies") == "")? $empid: getMyCookies("empidcookies");
				
					if($aktif==0){
						Log_User($module, $menu, $keico_username, "Add", $empid);
					}else{
						Log_User($module, $menu, $keico_username, "Update", $empid);					
					}
					
					Log_User($module, $menu, $keico_username, "Update", "Change ID", $id." To ".$empid);
					
					@rename($destination . getMyCookies("empidcookies") . ".jpg", $destination . $empid . ".jpg");
					@rename($destination2 . getMyCookies("empidcookies") . ".jpg", $destination2 . $empid . ".jpg");
					
					$query="UPDATE `tbempinfa` SET `imagedir` = '". $destination . $empid . ".jpg',";
					$query.=" `imagesignature` = '".$destination2 . $empid .".jpg' WHERE `empid` = '{$empid}'";
					
					sql_query($query);  
						
					$query="SELECT * FROM `tbempinfa` WHERE `empid` = '{$empid}'";
					$mysql=sql_query($query);  
					$r=sql_fetch_array($mysql); 
						
					if(!empty($r["imagedir"])){
						$types=explode(".", $r["imagedir"]);
						$type="." . $types[count($types)-1];
						
						if(@file_exists($r["imagedir"])){
							@rename($r["imagedir"], $destination . $empid . $type);
						}
						
						$query="UPDATE `tbempinfa` SET `imagedir` = '". $destination . $empid . $type . "' WHERE `empid` = '{$empid}'";
						
						sql_query($query);  
					}
						
					if(!empty($r["imagesignature"])):
						$types2=explode(".", $r["imagesignature"]);
						$type2="." . $types2[count($types2)];
											
						
						if(@file_exists($r["imagesignature"]))
							@rename($r["imagesignature"], $destination2 . $empid . $type2);
						
						$query="UPDATE `tbempinfa` SET `imagesignature` = '". $destination2 . $empid . $type2 . "'";
						$query.=" WHERE `empid` = '{$empid}'";
						sql_query($query);  
					endif;
				
					// Ubah Emp ID yang terdapat pada data log karyawan
					$query="update `tbempappointltra` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempcareera` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempcertificatea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempeducationa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempexprhista` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempfamilya` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempinfa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbemplanguagea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempmistakea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempmutationa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempothera` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbemprecrslta` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempsicksa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbempskillsa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbemptraininga` set `empid` = '$empid' where `empid` = '$id'";		
					sql_query($query);		
					
					// Ubah Emp ID yang terdapat pada data absensi
					$query="update `tbalatepermita` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbaleavea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbamonthlytsa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbaoutpermita` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbaovertimea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbarawdata` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbareentrypera` set `empid` = '$empid' where `empid` = '$id'";		
					sql_query($query);
					
					// Ubah Emp ID yang terdapat pada data gaji
					
					$query="update `tbpayloanorda` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbpayloantrka` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
				
									
					// Ubah Emp ID yang terdapat pada data penilaian
					$query="update `tbaprcoreanswa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbaprempa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbaprquesanswa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbaprquesta` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbaprquestlistempa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
									
					// Ubah Emp ID yang terdapat pada data latihan
					$query="update `tbtraactemplista` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtraactuala` set `moderator` = '$empid' where `moderator` = '$id'";
					sql_query($query);
					$query="select * from `tbtraattsa`";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$list=str_replace($id, $empid, $r['attende']);
						$query="update `tbtraattsa` set `attendee` = '$list' where `norequest` = '".$r['norequest']."'";
						sql_query($query);
					}
					$query="update `tbtraevalattendeea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtraplana` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtraevalattendeea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtraplana` set `moderator` = '$empid' where `moderator` = '$id'";
					sql_query($query);
					$query="update `tbtraplanemplista` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtraquesanswa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtraquesanswa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtraquesta` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtrareqemplista` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbtramentora` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="select * from `tbtraattsa`";
					$mysql=sql_query($query);
					
					while($r=sql_fetch_array($mysql)){
						$list=str_replace($id, $empid, $r['attende']);
						$query="update `tbtraattsa` set `attendee` = '$list', `empid` = '$empid' where `norequest` = '".$r['norequest']."'";
						sql_query($query);
					}
									
					// Ubah Emp ID yang terdapat pada data perencanaan kerja
					$query="update `tbplandetailsa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbplandutiesa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbplanjobdesca` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbplanjobplana` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbplanothera` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbplanphysicala` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbplanqualifya` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbplanrequirea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
									
					// Ubah Emp ID yang terdapat pada data pelamar kerja
					
					
					$query="update `tbrctphysicala` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctplana` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctplandutiesa` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctplanothera` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctplanphysicala` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctplanqualifya` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctplanrequirea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctqualifya` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctrequesta` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					$query="update `tbrctrequirea` set `empid` = '$empid' where `empid` = '$id'";
					sql_query($query);
					
					saveLog();
					
					if($upload == 1){ 
						@unlink("image/picture/employee/" . $empid . "_temp." . filetype($tempImg));
						@unlink("image/picture/employee/" . getMyCookies("keico_username") . "_temp." . filetype($tempImg));
						@unlink("image/picture/sign/" . $empid . "_temp." . filetype($tempImg2));
						@unlink("image/picture/sign/" . getMyCookies("keico_username") . "_temp." . filetype($tempImg2));
					}
					
					echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php';</script>";
				}
			}else{
				if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
			}
		else:
			$msg="Upload file fail.."; 
			echo "<script language='javascript'>alert('". $msg ."');</script>";
		endif;
		
		clearMyCookies("empid");
		clearMyCookies("firstname");
		clearMyCookies("midname");
		clearMyCookies("lastname");
		clearMyCookies("cardid");
		clearMyCookies("userid");
		clearMyCookies("password");
		clearMyCookies("companyid");
		clearMyCookies("positionid");
		clearMyCookies("divisionid");
		clearMyCookies("deptid");
		clearMyCookies("titleid");
		clearMyCookies("jobdesc");
	} 
	

	function createQuery(){
		global $keico_username; global $now; global $msg; global $empid; global $firstname; global $midname; global $lastname;
		global $cardid; global $userid; global $passid; global $companyid; global $divisionid; global $subdivid; global $deptid;
		global $subdeptid; global $positionid; global $titleid; global $jobdesc; global $datepicker; global $datepicker2;
		global $datepicker3;global $empstsid; global $taxid; global $taxmethodid; global $shiftid; global $groupid; global $insurance; 
		global $insurance2; global $insurance3; global $insuranceid; global $insurance2id; global $insurance3id; global $intphone; 
		global $extphone;global $extfax; global $intfax; global $bankid; global $accnumber; global $bank2id; global $accnumber2; 
		global $bank3id;global $accnumber3; global $accname; global $salrypertrans; global $accname2; global $salrypertrans2; 
		global $accname3;global $salrypertrans3; global $dayvacright; global $dayhospright; global $daymedicalright; global $email; 
		global $placeofjob;global $annualleave; global $leavecredits; global $maxcredits; global $leaveupdate; global $jamsostek; 
		global $otid;global $empcatid; global $paygrpid; global $empclass; global $empgrade; global $maritalcid; global $lunchid; 
		global $transid;global $ovrautoid; global $currid; global $grptblid; global $paythrid; global $paybonusid; global $salary; 
		global $paymedicalid;global $payhostpitalid; global $payloanid; global $astekcalc; global $supervisor; global $resign_aktif;	
		global $logquery;global $codeid;global $groupcutoff;global $annualleave2; global $leavecredits2; global $adleave; global $floor;
		global $bmnumber;
		
		$logquery="INSERT INTO `tbempinfa`(`empid`, `firstname`, `midname`, `lastname`, `cardid`, `userid`, `passid`, `companyid`, ";
		$logquery.="`divisionid`, `subdivid`, `deptid`, `subdeptid`, `positionid`, `titleid`, `jobdesc`, `hiredate`,  `empstsid`, ";
		$logquery.="`taxid`, `taxmethodid`, `shiftid`, `groupid`, `insurance`, `intphone`, `extphone`, `intfax`, `bankid`, `accnumber`, ";
		$logquery.="`dayvacright`, `insurance2`, `insurance3`, `insuranceid`, `insurance2id`, `insurance3id`,`bank2id`, `accnumber2`,  ";
		$logquery.="`bank3id`, `accnumber3`, `updated`, `username`, `accname`, `salrypertrans`, `accname2`, `salrypertrans2`, `accname3`, ";
		$logquery.="`salrypertrans3`, `supervisor`, `salary`, `resign_aktif`, `empcatid`, `dayhospright`, `daymedicalright`, `annualleave`, ";
		$logquery.="`leavecredits`, `maxcredits`, `ovrautoid`, `jamsostek`, `registerdate`, `email`,`code`, `annualleave2`, ";
		$logquery.="`leavecredits2`,`adleave`, `k_spv`) VALUES ('$empid', '$firstname', '$midname', '$lastname', '$cardid', '".ceil($userid)."', '$passid', ";
		$logquery.="'$companyid', '$divisionid', '$subdivid', '$deptid', '$subdeptid', '$positionid', '$positionid', '$jobdesc', ";
		$logquery.="'$datepicker', '$empstsid', '$taxid', '$taxmethodid', '$shiftid', '$groupid', '$insurance', '$intphone', '$extphone', ";
		$logquery.="'$intfax', '$bankid', '$accnumber', '$dayvacright', '$insurance2', '$insurance3', '$floor', '$insurance2id', ";
		$logquery.="'$insurance3id', '$bank2id', '$accnumber2', '$bank3id', '$accnumber3', '".date("Y-m-d H:i:s")."', '$keico_username', ";
		$logquery.="'$accname', '$salrypertrans', '$accname2', '$salrypertrans2', '$accname3', '$salrypertrans3', '$supervisor', '$salary', ";
		$logquery.="'c', '$empcatid', '$dayhospright', '$daymedicalright', '$annualleave', '$leavecredits', '$maxcredits', '$ovrautoid', ";
		$logquery.="'$jamsostek', '$datepicker3', '$email','$codeid', '$annualleave2', '$leavecredits2', '$adleave', '$bmnumber')";
	}
	
	function saveLog(){
		global $logquery;
		
		sql_query($logquery);
	}

	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") + 5));}
	if(empty($datepicker3)){$datepicker3=date("Y-m-d");}
	if(empty($registerdatejamsostek) || $registerdatejamsostek == '0000-00-00'){$registerdatejamsostek="";}
	if(empty($datepicker) || $datepicker== '0000-00-00'){$datepicker="";}
?>
<html>
	<head>
		<title>Employee -> Master Employee</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(function() {
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker2" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker3" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker4" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
				
				$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
			});
	
			function cekDate(varID, varID2, varID3){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var el2= document.getElementById(varID2);
				var el3= document.getElementById(varID3);
				var M= el.value.match(re);
				var M2= el2.value.match(re);
				var M3= el3.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
				if(!M2){alert('Date not valid..'); return false;}
				if(!M3){alert('Register date not valid..'); return false;}
			}
	
			function tanyasave(){
				if(confirm("Do yo want to save data ?")){
					return validate("#frmTable");
				}else{
					return false;
				}
			}
	
			function validData(){
				return validate("#frmTable");
			}
	
			function showWait(){
				var wait=document.getElementById("wait").style;
				var content=document.getElementById("content").style;
				var container=document.getElementById("container").style;
				wait.visibility="visible";
				wait.top="75px";
				content.visibility="hidden";
				container.visibility="hidden";
			}
	
			function showDefault(){
				document.getElementById("container").style.visibility="visible";	
				document.getElementById("srcEMP").style.visibility="visible";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			}
	
			function showFind(){
				document.getElementById("container").style.visibility="hidden";	
				document.getElementById("srcEMP").style.visibility="visible";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
				var empid = $('#empid').val();
				var firstname = $('#firstname').val();
				var midname = $('#midname').val();
				var lastname = $('#lastname').val();
				var cardid = $('#cardid').val();
				var userid = $('#userid').val();
				var password = $('#password').val();
				var companyid = $('#companyid').val();
				var positionid = $('#positionid').val();
				var divisionid = $('#divisionid').val();
				var deptid = $('#deptid').val();
				var titleid = $('#titleid').val();
				var jobdesc = $('#jobdesc').val();
				
				$.ajax({
					type:"POST",
					url:"employee.php?menu=tbempinfa.php",
					data:"empid="+empid+"&firstname="+firstname+"&midname="+midname+"&lastname="+lastname+"&cardid="+cardid+"&userid="+userid+"&password="+password+"&companyid="+companyid+"&positionid="+positionid+"&divisionid="+divisionid+"&deptid="+deptid+"&titleid="+titleid+"&jobdesc="+jobdesc
				});
			}
	
			function ValidateEmail(inputText){  
				var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;  
				
				if(inputText.value.match(mailformat)){  
					document.frmTable.email.focus();  
					return true;  
				}else{  
					alert("You have entered an invalid email address!");  
					document.frmTable.email.focus();  
					return false;  
				}  
			}
			
			function myOpenWindow(varfile, idfile) {
				myWindowHandle = window.open(varfile ,'myWindowName','resizable,status,scrollbars=yes,width=1100,height=900,top=80,left=80');
			}

			function showUpload(){
				$("div#uploadImg").css("display", "block");
			}
	
			function hideUpload(){
				$("div#uploadImg").css("display", "none");
			}
	
			function showUpload2(){
				$("div#uploadImg2").css("display", "block");
			}
	
			function hideUpload2(){
				$("div#uploadImg2").css("display", "none");
			}
	
			$(document).ready(function(){
				$("img#imgUpload").click(function(){
					$("input#image").click();
				});
				
				$("input#image").change(function(){ //Change Image Profile
					var formData=new FormData($('#frmTable')[0]);
					var inputs = $("input[type=file]");
					files = [];
					
					for (var i = 0; i < inputs.length; i++){
						files.push(inputs.eq(i).prop("files")[0]);
						
					}
					
					formData.append("image", files);
					
					$.ajax({
						url: "common/function/uploadImg.php?action=upload&id=employee",
						type: "POST",
						data: formData,
						success: function(data){
							$("img#img").attr("src", data);
							$("input#logoImg").val(data);
						},
						contentType: false,
						processData: false
					});
				});
				
				$("img#imgUpload2").click(function(){
					$("input#image2").click();
				});
				
				$("input#image2").change(function(){ //Change Signature
					var formData=new FormData($('#frmTable')[0]);
					var inputs = $("input[type=file]");
					files = [];
					
					for (var i = 0; i < inputs.length; i++){
						files.push(inputs.eq(i).prop("files")[0]);
					}
					
					formData.append("image2", files);
					
					$.ajax({
						url: "common/function/uploadImg.php?action=upload&id=sign",
						type: "POST",
						data: formData,
						success: function(data){
							$("img#img2").attr("src", data);
							$("input#logoImg2").val(data);
						},
						contentType: false,
						processData: false
					});
				});
			});	
		</script>
		<script src="ckeditor/ckeditor.js"></script>
		<style type="text/css">
			.select{
				min-width: 155px;	
			}
			#markUpload{
				position: absolute; width: 120px; height: 135px; left: 0px; top: 26px;
			}
			
			#markUpload2{
				position: absolute; width: 120px; height: 135px; left: 0px; top: 26px;
			}
			
			#imgUpload{
				position: absolute; left: 40px; top: 80px; cursor: pointer;
			}
			
			#imgUpload2{
				position: absolute; left: 42px; top: 55px; cursor: pointer;
			}
		</style>
	</head>
    <body id="content" <?php echo $load;?>>
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Master Data</div>

		<?php
		if($msg){
		?>

			<div class="message-error">
				<?php echo $msg; ?>
			</div>

			<script>
				setTimeout("$('.message-error').fadeOut(2500)", 3500);
			</script>

		<?php
		}
		?>

		<form id="frmTable" name="frmTable" method="POST" action="<?php echo $uri;?>?menu=tbempinfa.php&action=change" enctype="multipart/form-data">
			<div id='container' style="margin-top:20px; margin-top:20px;">
				<table width="120" border="0" cellspacing="0" cellpadding="0"; style="position:absolute; float:left; margin-left:867px; border-radius: 0 0 15px 15px; border: 1px solid #CCC;  background: #F9F9F9;">
					<tr>
						<td height="30" style="height: 25px; line-height: 25px; color: #FFF; background: #116B8D; padding: 0px 5px; font-weight: bold;" align="center"><strong>Picture</strong></td>
					</tr>
					<tr>
						<td align="center" height="135">
							<img src="function_file/function_setimage.php?action=employee&id=<?php echo $empid;?>" alt="Employee Images" width="100" height="125" style="border:#CCC 1px solid; margin: 0 5px; border-radius: 11px;" title="  change image  " longdesc="image/default.jpg" onMouseover="showUpload()" id="img" />
							<div id="uploadImg" style="display: none;" onMouseOut="hideUpload();">
								<div id="markUpload"></div><img id="imgUpload" src="image/uploadImg.gif" width="35" height="35" style="" title="  Upload Image  " longdesc="image/uploadImg.gif" />
							</div>
						</td>
					</tr>
				</table>
				<table width="120" border="0" cellspacing="0" cellpadding="0"; style="position:absolute; top:200px; float:left; margin-left:867px; border-radius: 0 0 15px 15px; border: 1px solid #CCC;  background: #F9F9F9; margin-top: 20px;">
					<tr>
						<td height="30" style="height: 25px; line-height: 25px; color: #FFF; background: #116B8D; padding: 0px 5px; font-weight: bold;" align="center"><strong>Sign</strong></td>
					</tr>
					<tr>
						<td align="center" height="90">
							<img src="function_file/function_setimage.php?action=sign&id=<?php echo $empid;?>" alt="Employee Images" width="100" height="80" style="border:#CCC 1px solid; margin: 0 5px; border-radius: 11px;" title="  change image  " longdesc="image/default.jpg" onMouseover="showUpload2()" id="img2" />
							<div id="uploadImg2" style="display: none;" onMouseOut="hideUpload2();">
								<div id="markUpload2"></div>
								<img id="imgUpload2" src="image/uploadImg.gif" width="35" height="35" style="" title="  Upload Image  " longdesc="image/uploadImg.gif" />
							</div>
						</td>
					</tr>
				</table>
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
						</tr>
						<tr>
							<td height="5" colspan="4"></td>
						</tr>
						<tr>
							<td width="154" height="25">
								<strong>Employee ID</strong>
								<span style="color:#F00000">*</span>
							</td>
							<td width="263" >
								<input val-title="empid" class="val-required" name="empid" type="text" id="empid" onKeyPress="return NotSpace(event)" value="<?php echo $empid; ?>" size="34" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?> <?php echo $read;?>/> <input type="hidden" name="id_emp" id="id_emp" value="<?php echo $id_emp;?>">
							</td>
							<td width="153"><strong>Card ID <?php echo $data['imagedir'];?></strong></td>
							<td>
								<input name="cardid" type="text" id="cardid" value="<?php echo $cardid; ?>" size="34" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?>/>
							</td>
						</tr>
						<tr>
						<td height="25">
							<strong>First Name</strong>
							<span style="color:#F00000">*</span>
						</td>
						<td>
							<input val-title="firstname" class="val-required" name="firstname" type="text" id="firstname" onKeyPress="return StringOnly(event)" value="<?php echo $firstname; ?>" size="34"/>
						</td>
						<td>
							<strong>VIP Card</strong>							
						</td>
						<td>
							<select val-title="vipcard" class="select" name="vipcard" id="vipcard">
								<option></option>
								<option value="Yes" <?php if($vipcard=="Yes"){echo "selected='selected'";}?>>Yes</option>
								<option value="" <?php if($vipcard==""){echo "selected='selected'";}?>>No</option>
							</select>
							
						</td>
						</tr>
						<tr>
							<td width="154" height="25"><strong>Mid Name</strong></td>
							<td>
								<input name="midname" type="text" onKeyPress="return StringOnly(event)" value="<?php echo $midname; ?>" size="34" id="midname" />
							</td>
							
							<td>
							<strong>User ID</strong>
							<span style="color:#F00000">*</span>
							</td>
							<td>
								<input val-title="userid" maxlength="8" name="userid" type="text"  class="val-required" id="userid" onKeyPress="return NumberOnly(event)" value="<?php echo $userid; ?>" size="34" <?php if(strtolower($keico_username)=="everyone"){ echo 'readonly="readonly" style="background:#FFFFFF;"';}?>/>
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Last Name</strong></td>
							<td>
								<input name="lastname" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $lastname; ?>" size="34" id="lastname"/>
							</td>
							<td valign="top">
								<strong>Building</strong>
								<span style="color:#F00000">*</span>
								<input type="file" name="image" id="image" style="display: none;" />
								<input type="text" name="logoImg" id="logoImg" style="display: none;" />
								<input type="file" name="image2" id="image2" style="display: none;" />
								<input type="text" name="logoImg2" id="logoImg2" style="display: none;" />
							</td>
							<td>
								<select name="building">
									<option></option>
									<option value="A" <?php if($building=="A"){echo "selected='selected'";}?>>A</option>
									<option value="C" <?php if($building=="C"){echo "selected='selected'";}?>>C</option>
								</select>
							</td>
							
							
						</tr>
						<tr>
							<td height="15" colspan="4"></td>
						</tr>
						<tr>
							<td colspan="4">
								<table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
									<tr>
										<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Company Information</strong></td>
									</tr>
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
									<tr>
										<td width="154" height="32" style="padding-left:3px;">
											<strong>Company</strong>
											<span style="color:#F00; font-weight: bold">*</span>
										</td>
										<td width="270" style="padding:0">
											<select val-title="companyid" name="companyid" id="companyid" onChange="frmTable.submit();" class="select val-required">
												<?php
												$pecah_company=explode(",",$companyids);
												$id_company=$pecah_company[0];
												echo "<option value=\"$companyids\" $ya>$pecah_company[1]</option>";
												?>
											</select>
										</td>
									</tr>
									<tr>
										<td height="32" style="padding-left:3px;">
											<strong>Division</strong>
											<span style="color:#F00; font-weight: bold">*</span>
										</td>
										<td style="padding:0">
											<?php
											$positions=@explode(",", $positionid);
											$posid=$positions[0];
											if(strtolower($keico_username)!="everyone"){
											?>
												<select val-title="divisionid" name="divisionid" id="divisionid" class="select val-required">
													<?php 				                     
														$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids' ORDER BY `divisionname` ASC";
														$Rquery=sql_query($sqlquery);
								  
													while($data=sql_fetch_array($Rquery)){ 
														$divName=$data['divisionname'];
														$div=$data['divisionid'].','.$data['divisionname'];
														$fnd=@array_search($divName,$ArrDiv);
														
														if(strtolower($div)== strtolower($divisionid)){
															$ya="selected='selected'";
														}else{
															$ya="";
															if($ulang_divisi<>"1"){
																echo "<option value=\"$divisionid\" selected='selected'>$divisionid</option>";
															}
															$ulang_divisi=1;
														}
														echo "<option value=\"$div\" $ya>$data[divisionname]</option>";
													}
													?>
												</select>
											<?php
											}
											?>
										</td>
										<td style="padding:0">&nbsp;</td>
										<td height="27">
											<input name="empgrade" type="hidden" value="<?php echo $empgrade;?>">
											<input name="empclass" type="hidden" value="<?php echo $empclass;?>">
											<input name="bankid" type="hidden" value="<?php echo $bankid;?>">
											<input name="accnumber" type="hidden" value="<?php echo $accnumber;?>">
											<input name="accname" type="hidden" value="<?php echo $accname;?>">
											<input name="salrypertrans" type="hidden" value="<?php echo $salrypertrans;?>">
											<input name="bank2id" type="hidden" value="<?php echo $bank2id;?>">
											<input name="accnumber2" type="hidden" value="<?php echo $accnumber2;?>">
										    <input name="accname2" type="hidden" value="<?php echo $accname2;?>">
										    <input name="salrypertrans2" type="hidden" value="<?php echo $salrypertrans2;?>">
										    <input name="ban3kid" type="hidden" value="<?php echo $bankid3;?>">
										    <input name="accnumber3" type="hidden" value="<?php echo $accnumber3;?>">
										    <input name="accname3" type="hidden" value="<?php echo $accname3;?>">
										    <input name="salrypertrans3" type="hidden" value="<?php echo $salrypertrans3;?>">
										    <input name="insurance" type="hidden" value="<?php echo $insurance;?>">
										    <input name="insuranceid" type="hidden" value="<?php echo $insuranceid;?>">
										    <input name="insurance2" type="hidden" value="<?php echo $insurance2;?>">
										    <input name="insurance2id" type="hidden" value="<?php echo $insurance2id;?>">
										    <input name="insurance3" type="hidden" value="<?php echo $insurance3;?>">
										    <input name="insurance3id" type="hidden" value="<?php echo $insurance3id;?>">
										    <input name="payhostpitalid" type="hidden" value="<?php echo $payhostpitalid;?>">
										    <input name="paymedicalid" type="hidden" value="<?php echo $paymedicalid;?>">
										    <input name="paybonusid" type="hidden" value="<?php echo $paybonusid;?>">
										    <input name="paythrid" type="hidden" value="<?php echo $paythrid;?>">
										    <input name="lunchid" type="hidden" value="<?php echo $lunchid;?>">
										    <input name="transid" type="hidden" value="<?php echo $transid;?>">
										    <input name="otid" type="hidden" value="<?php echo $otid;?>">
										    <input name="astekcalc" type="hidden" value="<?php echo $astekcalc;?>">
										    <input name="paygrpid" type="hidden" value="<?php echo $paygrpid;?>">
										    <input name="currid" type="hidden" value="<?php echo $currid;?>">
										    <input name="salary" type="hidden" value="<?php echo $salary;?>">
										    <input name="maritalcid" type="hidden" value="<?php echo $maritalcid;?>">
										    <input name="leaveupdate_date" type="hidden" value="<?php echo $leaveupdate_date;?>">
										    <input name="leaveupdate_month" type="hidden" value="<?php echo $leaveupdate_month;?>">
										    <input name="leaveupdate_years" type="hidden" value="<?php echo $leaveupdate_years;?>">
										    <input name="taxmethodid" type="hidden" value="<?php echo $taxmethodid;?>">
										</td>
									</tr>
									<tr>
										<td height="32" style="padding-left:3px;">
											<strong>Department</strong>
											<span style="color:#F00; font-weight: bold"></span>
										</td>
										<td style="padding:0">
											<?php
											$positions=@explode(",", $positionid);
											$posid=$positions[0];
											
											if(strtolower($keico_username)!="everyone"){
											?>
												<select val-title="deptid" name="deptid" id="deptid" class="select">
													<option value=""></option>
													<?php 				                     
													$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids' ORDER BY `divisionname` ASC";
													$Rquery=sql_query($sqlquery);
													$ulang_dept=0;
													while($data=sql_fetch_array($Rquery)){ 
														$deptName=$data['divisionname'];
														$dept=$data['divisionid'].','.$data['divisionname'];
														
														if(strtolower($dept)==strtolower($deptid)){
															$ya="selected='selected'";
														}else{
															$ya="";
															if($ulang_dept<>"1"){
																echo "<option value=\"$divisionid\" selected='selected'>$divisionid</option>";
															}
															$ulang_dept=1;
														}
														echo "<option value=\"$dept\" $ya>$data[divisionname]</option>";
													}
													?>
												</select>
											<?php		
											}
											?>
										</td>
										<td style="padding:0">&nbsp;</td>
										<td height="27">
											<input name="empgrade" type="hidden" value="<?php echo $empgrade;?>">
											<input name="empclass" type="hidden" value="<?php echo $empclass;?>">
											<input name="bankid" type="hidden" value="<?php echo $bankid;?>">
											<input name="accnumber" type="hidden" value="<?php echo $accnumber;?>">
											<input name="accname" type="hidden" value="<?php echo $accname;?>">
											<input name="salrypertrans" type="hidden" value="<?php echo $salrypertrans;?>">
											<input name="bank2id" type="hidden" value="<?php echo $bank2id;?>">
											<input name="accnumber2" type="hidden" value="<?php echo $accnumber2;?>">
											<input name="accname2" type="hidden" value="<?php echo $accname2;?>">
											<input name="salrypertrans2" type="hidden" value="<?php echo $salrypertrans2;?>">
											<input name="ban3kid" type="hidden" value="<?php echo $bankid3;?>">
											<input name="accnumber3" type="hidden" value="<?php echo $accnumber3;?>">
											<input name="accname3" type="hidden" value="<?php echo $accname3;?>">
											<input name="salrypertrans3" type="hidden" value="<?php echo $salrypertrans3;?>">
											<input name="insurance" type="hidden" value="<?php echo $insurance;?>">
											<input name="insuranceid" type="hidden" value="<?php echo $insuranceid;?>">
											<input name="insurance2" type="hidden" value="<?php echo $insurance2;?>">
											<input name="insurance2id" type="hidden" value="<?php echo $insurance2id;?>">
											<input name="insurance3" type="hidden" value="<?php echo $insurance3;?>">
											<input name="insurance3id" type="hidden" value="<?php echo $insurance3id;?>">
											<input name="payhostpitalid" type="hidden" value="<?php echo $payhostpitalid;?>">
											<input name="paymedicalid" type="hidden" value="<?php echo $paymedicalid;?>">
											<input name="paybonusid" type="hidden" value="<?php echo $paybonusid;?>">
											<input name="paythrid" type="hidden" value="<?php echo $paythrid;?>">
											<input name="lunchid" type="hidden" value="<?php echo $lunchid;?>">
											<input name="transid" type="hidden" value="<?php echo $transid;?>">
											<input name="otid" type="hidden" value="<?php echo $otid;?>">
											<input name="astekcalc" type="hidden" value="<?php echo $astekcalc;?>">
											<input name="paygrpid" type="hidden" value="<?php echo $paygrpid;?>">
											<input name="currid" type="hidden" value="<?php echo $currid;?>">
											<input name="salary" type="hidden" value="<?php echo $salary;?>">
											<input name="maritalcid" type="hidden" value="<?php echo $maritalcid;?>">
											<input name="leaveupdate_date" type="hidden" value="<?php echo $leaveupdate_date;?>">
											<input name="leaveupdate_month" type="hidden" value="<?php echo $leaveupdate_month;?>">
											<input name="leaveupdate_years" type="hidden" value="<?php echo $leaveupdate_years;?>">
											<input name="taxmethodid" type="hidden" value="<?php echo $taxmethodid;?>">
										</td>
									</tr>
									<tr>
										<td height="5" colspan="4"></td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td height="5" colspan="4"></td>
						</tr>
						<tr style="display:none;">
							<td colspan="4">
								<table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
									<tr>
										<td bgcolor="#F3F3F3" height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Job Description</strong></td>
									</tr>
									<tr>
										<td height="5"></td>
									</tr>
									<tr>
										<td height="25" align="center">
											<textarea name="jobdesc" id="jobdesc" cols="25" rows="10" onKeyPress="return NotCharSpecial(event)" style="background:#FFF;"<?php if(strtolower($keico_username)=="everyone") echo "readonly";?>><?php echo $jobdesc; ?></textarea>
											<script>
												CKEDITOR.replace('jobdesc', {resize_enabled: false, width: '98%'});
											</script>
										</td>
									</tr>
									<tr>
										<td height="5"></td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td height="5" colspan="4"></td>
						</tr>
						<tr>
							<td colspan="4"> <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
								<tr>
									<td bgcolor="#F3F3F3" height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Job Information</strong></td>
								</tr>
								<tr>
									<td height="5" colspan="4"></td>
								</tr>
								<tr>
									
								</tr>
								<tr>
									<td height="32" style="padding-left:3px;">
										<strong>Place Of Job</strong>
									</td>
									<td>
										<select>
											<option value="Head Office" <?php if(strtolower($placeofjob)=="head office"){echo "selected='selected'";}?>>Head Office</option>
											<option value="Field" <?php if(strtolower($placeofjob)=="field"){echo "selected='selected'";}?>>Field</option>
											<option value="Plant Citeureup" <?php if(strtolower($placeofjob)=="plant citeureup"){echo "selected='selected'";}?>>Plant Citeureup</option>
											<option value="Plant Gunung Putri" <?php if(strtolower($placeofjob)=="plant gunung putri"){echo "selected='selected'";}?>>Plant Gunung Putri</option>
											<option value="Others" <?php if(strtolower($placeofjob)=="others"){echo "selected='selected'";}?>>Others</option>
										</select>
									</td>
									<td>
										<strong>Shift Group</strong>
										<span style="color:#F00; font-weight: bold">*</span>
									</td>
									<td width="258">
										<?php
										if(strtolower($keico_username)!="everyone"){
										?>
											<select val-title="shiftid" class="val-required" name="shiftid" id="shiftid" style="width: 140px;">
												<option value=""></option>
												<?php 
												$sqlquery="SELECT DISTINCT(`shiftgroup`) FROM `tbtshifta` order by `shiftgroup` asc";
												$Rquery=sql_query($sqlquery);
												while($data=sql_fetch_array($Rquery)){ 
													$ya=(strtolower($data['shiftgroup'])==strtolower($shiftid))?"selected":"";
													echo "<option value='".$data['shiftgroup']."'  $ya> ".$data['shiftgroup']."</option>";
												} 
												?>
											</select>
										<?php
										}else{
											echo "<input type=\"textbox\" name=\"shiftid\" value=\"$shiftid\" size=\"34\" style=\"background:#FFF\" readonly />";
										}
										?>
									</td>
								</tr>
								<tr>
									<td height="32" style="padding-left:3px;"><strong>Join Date</strong>
										<span style="color:#F00; font-weight: bold">*</span>
									</td>
									<td width="270">
										<?php
										if($datepicker=="" || $datepicker=="0000-00-00"){
											$datepicker=date("Y-m-d");
										}
										
										if(strtolower($keico_username)!="everyone"){
										?>
											<input val-title="datepicker" class="val-required" type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
										<?php
										}else{
											echo "<input type=\"text\" name=\"datepicker\" size=\"22\" value=\"$datepicker\" style=\"background:#FFF;\" readonly />";
										}
										?>
									</td>
									<td height="32">
										<strong>Gender</strong>
									</td>
									<td>
										<select val-title="genderid" class="select" name="genderid" id="groupid">
											<option></option>
											<option value="L" <?php if($genderid=="L"){echo "selected='selected'";}?>>Laki-laki</option>
											<option value="P" <?php if($genderid=="P"){echo "selected='selected'";}?>>Perempuan</option>
										</select>
									</td>
								</tr>
								<tr>
									<td height="32" style="padding-left:3px;">
										<strong>Resign Date</strong>
										<span style="color:#F00; font-weight: bold">*</span>
									</td>
									<td width="270">
										<?php
										// echo $datepicker2."<br/>";
										if($datepicker2=="" || $datepicker2=="0000-00-00"){
											// echo "ss";
											$datepicker2="2090-01-01";
										}
										
										if(strtolower($keico_username)!="everyone"){
										?>
											<input val-title="datepicker2" class="val-required" type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" ><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
										<?php
										}else{
											echo "<input type=\"text\" name=\"datepicker2\" size=\"22\" value=\"$datepicker2\" style=\"background:#FFF;\" readonly />";
										}
										?>
									</td>
									<td><strong>Email</strong></td>
									<td width="258">
										<input name="email" type="email" value="<?php echo $email; ?>" size="33" maxlength="42" onKeyPress="return EmailValue(event)"/>
									</td>
								</tr>
								<tr>
									<td height="32" style="padding-left:3px;">
										<strong>Employee Status</strong>
										<span style=" color:#F00000; left: 513px; top: 488px;">*</span>
									</td>
									<td>
										<?php
										if(strtolower($keico_username)!="everyone"){
										?>
											<select val-title="empstsid" class="textbox select val-required" name="empstsid" id="empstsid">
											<option value=""></option>
            <?php 
				// $arrStatus=array(1 => "1,Contract", "2,Permanent", "3,Not Active", "4,Probation", "5,Expatriate", "6,Outsourcing");
				$arrStatus=array(1 => "1,Active", "3,Not Active");
				for($i=1; $i <= count($arrStatus); $i++){
					$ya=(strtolower($empstsid)==strtolower($arrStatus[$i]))?"selected":"";
					$arrStatus_e=explode(",",$arrStatus[$i]);
					$arrStatus_name=$arrStatus_e[1];
            		echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus_name."</option>";
				}
			?>
            </select class="textbox">
            <?php
				}else{
					echo "<input type=\"textbox\" name=\"empstsid\" value=\"$empstsid\" size=\"34\" style=\"background:#FFF\" readonly />";
				}
			?>
            </td>
			<td><strong>User ID Before</strong></td>
            <td width="258"><input name="intfax" type="text" value="<?php echo $intfax; ?>" size="25"/></td> 
            
          </tr>
          <tr>
            
            <td height="33" style="padding-left:3px;"><strong>Internal Phone</strong></td>
            <td width="270"><input  name="intphone" type="text" value="<?php echo $intphone; ?>" size="25"/></td>
            <td><strong>Card ID Before</strong></td>
            <td width="258"><input  name="extphone" type="text" value="<?php echo $extphone; ?>" size="25"/></td>
            </tr>
          <tr>
            
            <td height="33" style="padding-left:3px;"><strong>Remarks</strong></td>
            <td width="270"><textarea name="jobdesc" id="jobdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)" style="background:#FFF;"<?php if(strtolower($keico_username)=="everyone") echo "readonly";?>><?php echo $jobdesc; ?></textarea></td>
			<td><strong>Floor</strong></td>
            <td width="258"><input  name="floor" type="text" value="<?php echo $floor; ?>" size="25"/></td>
          </tr>
		  
		  <tr>
			<td></td>
			<td></td>
			<td><strong>Building Management Number</strong></td>
			<td width="258"><input name="bmnumber" type="text" value="<?php echo $bmnumber;?>" size="25"/></td>
		  </tr>
          <!--<tr>
            <td height="32" style="padding-left:3px;"><strong>Employee Category</strong>
            <span style="color:#F00000">*</span></td>
            <td>
            <?php
				if(strtolower($keico_username)!="everyone"){
			?>
            <select class="textbox select" name="empcatid" id="empcatid">
            <option value=""></option>
            <?php 
				$empcatid="1,Monthly";
				$arrCategory=array(1 => "1,Monthly", "2,Daily", "3,Honorer", "4,Expatriat");
				
				for($i=1; $i <= count($arrCategory); $i++){
					$ya=(strtolower($empcatid)==strtolower($arrCategory[$i]))?"selected":"";
					$arrCategory_e=explode(",",$arrCategory[$i]);
					$arrCategory_name=$arrCategory_e[1];
            		// echo "<option value=\"".$arrCategory[$i]."\" $ya> ".$arrCategory_name."</option>";
				}
			?>
            </select class="textbox">
            <?php
				}else{
					// echo "<input type=\"textbox\" name=\"empcatid\" value=\"$empcatid\" size=\"34\" style=\"background:#FFF\" readonly />";
				}
			?>
            </td>            
          </tr>-->
          <tr>
            <!--<td height="32" style="padding-left:3px;"><strong>Overtime Method</strong>
            <span style="color:#F00000">*</span></td>
            <td>
            <?php
				if(strtolower($keico_username)!="everyone"){
			?>
            <select val-title="ovrautoid" class="select val-required" name="ovrautoid" id="ovrautoid">
            <option value=""></option>
            <?php 
				$ovrautoid="1,No";
			  	$arrOT=array(1 => "1,No", "2,SPL", "3,Auto");
				
				for($i=1; $i <= count($arrOT); $i++){
					$ya=(strtolower($ovrautoid)==strtolower($arrOT[$i]))?"selected":"";
					$arrOT_e=explode(",",$arrOT[$i]);
					$arrOT_name=$arrOT_e[1];
            		echo "<option value=\"".$arrOT[$i]."\" $ya> ".$arrOT_name."</option>";
				}
 		  	?>
            </select>
            <?php
				}else{
					echo "<input type=\"textbox\" name=\"ovrautoid\" value=\"$ovrautoid\" size=\"34\" style=\"background:#FFF\" readonly />";
				}
			?>
            </td>-->
			<td>&nbsp;</td>
            <td width="258">&nbsp;</td>    
            </tr>
          <tr>
            <td height="5" colspan="4"></td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr style=" display:none;">
        <td height="141" colspan="4"> 
		<table width="100%" border="1" cellspacing="0" cellpadding="0" style="border:1px solid #CCC; display:inherit;">
        <tr>
          <td bgcolor="#F3F3F3" height="30" colspan="4" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Benefit Calculation</td>
        </tr>
        <tr>
          <td height="5" colspan="4"></td>
        </tr>
        <tr>
          <td height="27"><strong>Component Calculation</strong></td>
          <td><select class="textbox" name="paygrpid" id="paygrpid" class="select">
            <option value=""></option>
            <?php 
				$sqlquery="SELECT DISTINCT (`leveltrk`) FROM `tbpayleveltrka`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){
					$ya=(strtolower($data['leveltrk'])==strtolower($paygrpid))?"selected":"";
		  			echo "<option value='".$data['leveltrk']."' $ya> ".$data['leveltrk']."</option>";
				}
		  ?>
            </select>
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Payroll Component" onClick="myOpenWindow ('settings.php?menu=tbpayleveltrka.php&id=<?php echo $_POST['paygrpid'];?>','<?php echo $paygrpid; ?>')"></a></td>
          <td style="display:none;"><strong>Glasses</strong></td>
          <td style="display:none;"><select class="textbox" name="payglassesid" id="payglassesid" class="select">
            <option value=""></option>
            <?php 
				$sqlquery="SELECT DISTINCT(`glassesgrp`) FROM `tbpayglassesa`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){
					$ya=(strtolower($data['glassesgrp'])==strtolower($payglassesid))?"selected":"";
					echo "<option value='".$data['glassesgrp']."' $ya> ".$data['glassesgrp']."</option>";
				}
		  ?>
          </select class="textbox">
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Hospital Payment" onClick="myOpenWindow ('benefit.php?menu=tbpayglassesa.php&id=<?php echo $payglassesid;?>','<?php echo $payglassesid; ?>')"></a></td>
        	</tr>
        <tr style="display:none;">
          <td><strong>Medical Payment</strong></td>
          <td><select class="textbox" name="paymedicalid" id="paymedicalid" class="select">
            <option value=""></option>
            <?php 
				$sqlquery="SELECT DISTINCT `medicalgrp` FROM `tbpaymedicala`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['medicalgrp'])==strtolower($paymedicalid))?"selected":"";
					echo "<option value='".$data['medicalgrp']."' $ya> ".$data['medicalgrp']."</option>";
				}
		  ?>
            </select class="textbox">
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Medical Payment" onClick="myOpenWindow ('settings.php?menu=tbpaymedicala.php&id=<?php echo $_POST['paymedicalid'];?>','<?php echo $paymedicalid; ?>')"></a></td>
          <td width="154" height="27"><strong>Training Incentive</strong></td>
          <td width="233"><?php if(strtolower($keico_username)!='everyone'){ ?>
            <select name="training" id="training" class="select">
              <?php 
		  $query="select distinct traininggrp from `tbpaytraining`";
		  $myexecute=sql_query($query);
		  $row=sql_num_rows($myexecute);
		  if($row >0){
			  echo "<option value=\"\"></option>";
			  while($fetch=sql_fetch_array($myexecute)){
				 $ya=(strtolower($fetch['traininggrp'])==strtolower($training))?"selected":"";
				 echo "<option value=\"$fetch[traininggrp]\" $ya>$fetch[traininggrp]</option>"; 
			  }
		  }else {
			   echo "<option value=\"\">== Empty List == </option>";
		  }
		  ?>
            </select>
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Transport " onClick="myOpenWindow ('benefit.php?menu=tbpaytraining.php&id=<?php echo $_POST['training'];?>','<?php echo $training; ?>')"></a>
            <?php }else {
			echo "<input type=\"text\" name=\"training\" id=\"training\" value=\"$training\" readonly>";  
		  }?></td>
          </tr>
        <tr style="display:none;">
          <td height="27"><strong>Overtime Group</strong></td>
          <td><select class="textbox" name="otid" id="otid" class="select">
            <option value=""></option>
            <?php 
				$sqlquery="SELECT DISTINCT `payotid` FROM `tbpayovertma`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['payotid'])==strtolower($otid))?"selected":"";
					echo "<option value='".$data['payotid']."' $ya> ".$data['payotid']."</option>";
				}
		  ?>
            </select class="textbox">
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Overtime Group" onClick="myOpenWindow ('settings.php?menu=tbpayovertma.php&id=<?php echo $otid;?>','<?php echo $otid; ?>')"></a></td>
          <td><strong>Hospital Payment</strong></td>
          <td><select  class="textbox" name="payhostpitalid" id="payhostpitalid" class="select">
            <option value=""></option>
            <?php 
				$sqlquery="SELECT DISTINCT(`hospitalgrp`) FROM `tbpayhospitala`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['hospitalgrp'])==strtolower($payhostpitalid))?"selected":"";
					echo "<option value='".$data['hospitalgrp']."' $ya> ".$data['hospitalgrp']."</option>";
				}
		  ?>
            </select class="textbox">
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Hospital Payment" onClick="myOpenWindow ('settings.php?menu=tbpayhospitala.php&id=<?php echo $payhostpitalid;?>','<?php echo $payhostpitalid; ?>')"></a></td>
        </tr>
        <tr style="display:none;">
          <td height="27"><strong>Meal</strong></td>
          <td><select  class="textbox" name="lunchid" id="lunchid" class="select">
            <option value=""></option>
            <?php 
				$sqlquery="SELECT DISTINCT(`mealgrp`) FROM `tbpaymeala`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['mealgrp'])==strtolower($lunchid))?"selected":"";
          			echo "<option value='".$data['mealgrp']."'  $ya> ".$data['mealgrp']."</option>";
				}
		  ?>
          </select class="textbox">
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Meal" onClick="myOpenWindow ('settings.php?menu=tbpaymeala.php&id=<?php echo $lunchid;?>','<?php echo $lunchid; ?>')"></a></td>
          <td><strong>Type Payment</strong></td>
          <td><select class="textbox" name="typepayment" id="typepayment" class="select">
            <option value=""></option>
            <?php 
		  	$arrpayment=array(1 => "1,Cash", "2,Transfer");
			for($i=1; $i <= count($arrpayment); $i++){
				$ya=(strtolower($typepayment)==strtolower($arrpayment[$i]))?"selected":"";
				echo "<option value=\"".strtolower($arrpayment[$i])."\" $ya> ".$arrpayment[$i]."</option>";
			}
		  ?>
          </select class="textbox"></td>
        </tr>
        <tr>
          <td height="27" style="display:none;"><strong>Transport </strong></td>
          <td style="display:none;">
			<select class="textbox" name="transid" id="transid" class="select">
            <option value=""></option>
            <?php 
				$sqlquery="SELECT DISTINCT(`transgrp`) FROM `tbpaytransa`";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$ya=(strtolower($data['transgrp'])==strtolower($transid))?"selected":"";
          			echo "<option value='".$data['transgrp']."'  $ya> ".$data['transgrp']."</option>";
				}
		  ?>
            </select class="textbox">
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Transport " onClick="myOpenWindow ('settings.php?menu=tbpaytransa.php&id=<?php echo $_POST['transid'];?>','<?php echo $transid; ?>')"></a></td>
          <td height="27">&nbsp;</td>
          <td>&nbsp;</td>
          </tr>
        <tr>
          <td height="27" style="display:none;"><strong>Shift Allowance</strong></td>
          <td style="display:none;"><?php if(strtolower($keico_username)!='everyone'){ ?>
            <select name="shiftpaygrp" id="shiftpaygrp" class="select">
              <?php 
		  $query="select distinct shiftpaygrp from `tbpayshift`";
		  $myexecute=sql_query($query);
		  $row=sql_num_rows($myexecute);
		  if($row >0){
			  echo "<option value=\"\"></option>";
			  while($fetch=sql_fetch_array($myexecute)){
				 $ya=(strtolower($fetch['shiftpaygrp'])==strtolower($shiftpaygrp))?"selected":"";
				 echo "<option value=\"$fetch[shiftpaygrp]\" $ya>$fetch[shiftpaygrp]</option>"; 
			  }
		  }else {
			   echo "<option value=\"\">== Empty List == </option>";
		  }
		  ?>
            </select>
            <a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Transport " onClick="myOpenWindow ('benefit.php?menu=tbpayshift.php','<?php echo $shiftpaygrp; ?>')"></a>
            <?php }else {
			 echo "<input type=\"text\" name=\"shiftpaygrp\" id=\"shiftpaygrp\" value=\"$shiftpaygrp\" readonly>"; 
		  }?></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          
        </tr>
        <tr>
        
          <td height="5" colspan="4"></td>
        </tr>
      </table>
          <div style="clear:both; height:10px; display:none;"></div>
          <div style="border:1px solid #CCC; width:100%; overflow:auto; display:none;">
            <table width="100%" border="0" cellspacing="1" cellpadding="1" style="display:none;">
              <tr>
                <td height="30" colspan="8" style="color:#F00; border:1px solid #CCC"><strong>Transfer Payment</strong></td>
              </tr>
              <tr>
                <td height="5" colspan="8" class="asADS" scope="row"></td>
              </tr>
              <tr>
                <td width="56" height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 1</strong></td>
                <td width="207" style="padding:0"><select name="bankid" id="bankid" class="select">
                  <option value=""></option>
                  <?php 
					  $sqlquery="SELECT * FROM `tbtppka`";
					  $Rquery=sql_query($sqlquery);
					  while($data=sql_fetch_array($Rquery)){ 
						  $bank=$data['bankid'].",".$data['bankname'];
						  $ya=(strtolower($bank)==strtolower($bankid))?"selected":""; 
						  echo "<option value='$bank' $ya> $bank</option>";
						}
				?>
                </select></td>
                <td width="59" align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
                <td width="116" style="padding:0"><strong>
                  <input type="text" name="accnumber" value="<?php echo $accnumber; ?>" size="20" onKeyPress="return NumberNString(event)"/>
                </strong></td>
                <td width="63" align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
                <td width="113" style="padding:0"><strong>
                  <input type="text" name="accname" value="<?php echo $accname; ?>" size="17" onKeyPress="return NumberNString(event)"/>
                </strong></td>
                <td width="89" align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
                <td width="97" style="padding:0"><strong>
                  <input name="salrypertrans" type="text" class="val-number" onKeyPress="return NumberOnly()" value="<?php echo $salrypertrans; ?>" size="7" maxlength="3"/>
                </strong></td>
              </tr>
              <tr>
                <th height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 2</strong></th>
                <td style="padding:0"><select name="bank2id" id="bank2id" class="select">
                  <option value=""></option>
                  <?php 
					$sqlquery="SELECT * FROM `tbtppka`";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$bank=$data['bankid'].",".$data['bankname'];
						$ya=(strtolower($bank)==strtolower($bank2id))?"selected":""; 
						echo "<option value='$bank' $ya> $bank</option>";
					}
				?>
                </select></td>
                <td align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
                <td style="padding:0"><strong>
                  <input type="text" name="accnumber2" id="accnumber2" value="<?php echo $accnumber2; ?>" size="20" onKeyPress="return NumberNString(event)"/>
                </strong></td>
                <td align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
                <td style="padding:0"><strong>
                  <input type="text" name="accname2" id="accname2" value="<?php echo $accname2; ?>" size="17" onKeyPress="return NumberNString(event)"/>
                </strong></td>
                <td align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
                <td style="padding:0"><strong>
                  <input id="salrypertrans2" name="salrypertrans2" type="text" onKeyPress="return NumberOnly()" value="<?php echo $salrypertrans2; ?>" size="7" maxlength="3"/>
                </strong></td>
              </tr>
              <tr>
                <th height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 3</strong></th>
                <td style="padding:0"><select name="bank3id" id="bank3id" class="select">
                  <option value=""></option>
                  <?php 
			$sqlquery="SELECT * FROM `tbtbanka`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$bank=$data['bankid'].",".$data['bankname'];
				$ya=(strtolower($bank)==strtolower($bank3id))?"selected":""; 
				echo "<option value='$bank' $ya> $bank</option>";
			}
		?>
                </select></td>
                <td align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
                <td style="padding:0"><strong>
                  <input type="text" name="accnumber3" value="<?php echo $accnumber3; ?>" size="20" onKeyPress="return NumberNString(event)"/>
                </strong></td>
                <td align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
                <td style="padding:0"><strong>
                  <input type="text" name="accname3" value="<?php echo $accname3; ?>" size="17" onKeyPress="return NumberNString(event)"/>
                </strong></td>
                <td align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
                <td style="padding:0"><strong>
                  <input name="salrypertrans3" type="text" onKeyPress="return NumberOnly()" value="<?php echo $salrypertrans3; ?>" size="7" maxlength="3"/>
                </strong></td>
              </tr>
              <tr>
                <th height="5" colspan="8" class="asADS" scope="row"></th>
              </tr>
            </table>
          </div>
          <div style="clear:both; height:10px"></div>
            <table width="100%" border="1" cellspacing="2" cellpadding="2" style="display:none">
              <tr>
                <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Insurance Information</strong></td>
              </tr>
              <tr>
                <th height="5" colspan="4" class="asADS" scope="row"></th>
              </tr>
              <tr>
                <th width="145" height="27" align="left" class="asADS" scope="row"><strong>(1). Insurance Name</strong></th>
                <td width="261"><input type="text" name="insurance" value="<?php echo $insurance; ?>" size="30" onKeyPress="return NumberNString(event)"/>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td width="153" style="padding:0"><strong>(1). Insurance ID</strong></td>
                <td width="255" style="padding:0"><input type="text" name="insuranceid" value="<?php echo $insuranceid; ?>" size="30" onKeyPress="return NumberNString(event)"/></td>
              </tr>
              <tr>
                <th height="27" align="left" class="asADS" scope="row"><strong>(2). Insurance Name</strong></th>
                <td><input type="text" name="insurance2" value="<?php echo $insurance2; ?>" size="30" onKeyPress="return NumberNString(event)"/>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td style="padding:0"><strong>(2). Insurance ID</strong></td>
                <td style="padding:0"><input type="text" name="insurance2id" value="<?php echo $insurance2id; ?>" size="30" onKeyPress="return NumberNstring(event)"/></td>
              </tr>
              <tr>
                <th height="27" align="left" class="asADS" scope="row"><strong>(3). Insurance Name</strong></th>
                <td><input type="text" name="insurance3" value="<?php echo $insurance3; ?>" size="30" onKeyPress="return NumberNString(event)"/>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td style="padding:0"><strong>(3). Insurance ID</strong></td>
                <td style="padding:0"><input type="text" name="insurance3id" value="<?php echo $insurance3id; ?>" size="30" onKeyPress="return NumberNString(event)"/></td>
              </tr>
              <tr>
                <th height="5" colspan="4" class="asADS" scope="row"></th>
              </tr>
            </table>
          </div></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
	  <tr style = " display : none;">
        <td colspan="4"> 
			<table width="100%" height="130" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC;">
				<tr>
					<td bgcolor="#F3F3F3" height="30" colspan="8" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Leave Information</strong></td>
				</tr>     
				<tr>
					<td width="10%" style="padding-left:3px;"><strong>Max Credits</strong></td>
					<td>
						<input name="maxcredits" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" value="<?php echo $maxcredits; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?>/> times</td>
					
					<td width="12%" style="padding-left:3px;"><strong>Leave this year</strong></td>
					<td>
						<?php 
							$year=date("Y");
							$publicleave=0;
							$query="SELECT * FROM `tbtholidaya` where LEFT(`holidaydate`, 4)='$year' and `typedays` = 1" ;
							$sql=sql_query($query);
							while($r=sql_fetch_array($sql)){ 
								$publicleave++;
							} 
							$leavethisyear=$annualleave;//-$publicleave;		
						?>
						<input name="leavethisyear" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" value="<?php echo $leavethisyear; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> /> times</td>
					
					
					<td style="padding-left:3px;"><strong>Leave Credits</strong></td>
					<td width="10%">
						<input name="leavecredits" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" value="<?php echo $leavecredits; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> /> times</td>	
					
				 </tr>
				 <!--
				<tr>
					<td height="3" colspan="8" style="color:#FFF;background:#116B8D;border:1px solid #CCC"></td>
				</tr>   
				-->
				<tr>
					<td style="padding-left:3px;"><strong>Annual Leave</strong></td>
					<td width="10%">
						<input name="annualleave" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;'?>; width: 35px;" type="text" value="<?php echo $annualleave; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> /> times </td>
						
					<td width="12%" style="padding-left:3px;"><strong>Leave last year</strong></td>
					<td>
						<input name="annualleave2" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" value="<?php echo $annualleave2; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> /> times</td>		 		  
					
					<td style="padding-left:3px;"><strong>Usage LC</strong></td>
					<td width="15%">
						<?php 
							$year=date("Y");
							$transleave=0;
							$query="SELECT * FROM `tbaleavea` where LEFT(`datet`, 4)='$year' and `empid` = '$empid' and `approved` = 'c'" ;
							$sql=sql_query($query);
							while($r=sql_fetch_array($sql)){ 
								$transleave++;
							} 
						?>
						<input name="transleave" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" value="<?php echo $transleave; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> /> times
						<a class='iframe' href="attendance.php?menu=tbalistleavepermita.php&id=<?php echo "Yes";?>&empid=<?php echo $empid;?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View Leave"></a> 
					</td>		
				</tr>		
				<!--<tr>
					<td height="3" colspan="8" style="color:#FFF;background:#116B8D;border:1px solid #CCC"></td>
				</tr>   -->
				<tr>
					<td width="7%" style="padding-left:3px;"><strong>Leave Public</strong></td>
					<td width="15%">
						<?php 
							$year=date("Y");
							$publicleave=0;
							$query="SELECT * FROM `tbtholidaya` where LEFT(`holidaydate`, 4)='$year' and `typedays` = 1" ;
							$sql=sql_query($query);
							while($r=sql_fetch_array($sql)){ 
								$publicleave++;
							} 				
						?>
						<input name="publicleave" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;'?>; width: 35px;" type="text" value="<?php echo $publicleave; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> /> times
						<a class='iframe' href="settings.php?menu=tbtlistholidaya.php&id=<?php echo "Yes"; ?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View Holiday"></a> 
					</td>
						
					<td width="15%" style="padding-left:3px;"><strong>Leave Additional</strong></td>
					<td>
						<input name="adleave" style="text-align:right;<?php if(strtolower($keico_username)=="everyone") echo ' background:#FFF;';?>; width: 35px;" type="text" value="<?php echo $adleave; ?>" onKeyPress="return NumberOnly(event)" maxlength="4" <?php if(strtolower($keico_username)=="everyone") echo 'readonly';?> /> times</td>		 		  
				</tr>		
				<tr>
					<td height="5" colspan="4"></td>
				</tr>
			</table>
		</td>
		 <td colspan="4"> 
		 
		 
				
		 
		 </td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr style = " display: none;">
      <td colspan="4"> <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
        <tr>
          <td height="30" colspan="4" bgcolor="#F3F3F3" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Other Information</strong></td>
        </tr>
        <tr>
          <td height="5" colspan="4"></td>
        </tr>
        <tr>
          <td width="18%" height="29" style="padding-left:3px;"><strong>Jamsostek ID</strong></td>
          <td width="280px;"><input name="jamsostek" type="text" value="<?php echo $jamsostek; ?>" maxlength="32" size="30" onKeyPress="return NotSpace(event)" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF\" readonly";?> /> </td>
          <td width="18%" style="padding-left:3px;" width="10px"><strong>Registered Jamsostek</strong></td>
          <td><?php 
		  		if(strtolower($keico_username)!="everyone"){
		  ?>
            <input type="text" name="datepicker4" id="datepicker4" value="<?php echo $registerdatejamsostek;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker4').focus();" align="top">
           <!-- <input id="datepicker4" name="datepicker4" type="text" class="slimpicker" value="<?php echo $registerdatejamsostek;?>" />-->
            <?php
				}else{
					echo "<input type=\"text\" name=\"datepicker3\" size=\"30\" value=\"$datepicker3\" style=\"background:#FFF;\" readonly />";
				}
		  ?></td>
         </tr>
        <tr>
          <td height="29" style="padding-left:3px;"><strong>NPWP</strong></td>
          <td><input name="taxid" type="text" id="taxid" value="<?php echo $taxid; ?>" size="30" onKeyPress="return NotCharSpecial(event)" <?php if(strtolower($keico_username)=="everyone") echo "style=\"background:#FFF\" readonly";?> /></td>
          <td width="18%" style="padding-left:3px;" width="10px"><strong>Registered NPWP</strong></td>
          <td><?php 
		  		if(strtolower($keico_username)!="everyone"){
		  ?>
            <input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
            <!--<input id="datepicker3" name="datepicker3" type="text" class="slimpicker" value="<?php echo $datepicker3;?>" />-->
            <?php
				}else{
					echo "<input type=\"text\" name=\"datepicker3\" size=\"30\" value=\"$datepicker3\" style=\"background:#FFF;\" readonly />";
				}
		  ?></td>
        </tr>
        <tr>
          <td height="5" colspan="6"></td>
        </tr>
      </table>
      </td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="100%" border="0" cellspacing="2" cellpadding="2">
	  <tr>
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <input type="submit" name="save" value="Save" class="button_add" onClick="return tanyasave();return ValidateEmail(document.frmTable.email);">
        <input type="submit" name="reload" value="Reload" class="button_other">
        <input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php'">
        <span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>  
<?php printListSpv("frmTable");?>
</form>
<script>
    $(document).ready(function(){
        $("#positionid").change(function(){
            $("#titleid").val($(this).val());
        });
    });

    $('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});
</script>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</html>