<?php 
session_start();
ob_start();
include "function_file/function_getsys.php";
include "function_file/function_paging.php";

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

$keico_username=getMyCookies("keico_username");

$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active' LIMIT 1";
$Rquery=sql_query($sqlquery);

while($data=sql_fetch_array($Rquery)){
	$grpmenuaccessa=$data['grpmenuaccessa'];
	$grpcompaccessa=$data['grpcompaccessa'];
	$viewnotcomplete= $data['viewnotcomplete'];
	$viewallemployee= $data['viewallemployee'];
}

if($_GET['AttCorrection']=="1"){
	$empid2 = $_GET['empid'];
	$name = $_GET['name'];
	$datein = $_GET['datein'];
	$dateout = $_GET['dateout'];
	$shift = $_GET['shift'];

	//LEAVE
	$select = "SELECT * FROM tbaleavea where datet = '".$datein."'";

	$exc_select = sql_query($select);
	$dataLeave = sql_fetch_array($exc_select);
	$leave = $dataLeave['leaveid'];
	$chkleave = $dataLeave['flagmeal'];
	
	//OVERTIME
	$select2 = "SELECT * FROM tbaovertimea where startdate = '".$datein."' and empid = '".$empid2."'";
	
	$exc_select2 = sql_query($select2);
	$dataOT = sql_fetch_array($exc_select2);
	$OTIN = $dataOT['hour_in'];
	$OTOUT = $dataOT['hour_out'];
	
	$chkOT=$dataOT['flagmeal'];
	
		
	//echo $empid." == ".$name." == ".$datein." == ".$dateout." == ".$shift." == ".$leave;

}

if($_POST['save']){
	$empid = $_POST['empid'];
	$shift = $_POST['shift'];
	$shift2 = $_POST['shift2'];
	$leave = $_POST['leave'];
	$leave2 = $_POST['leave2'];
	$datetin = $_POST['datepicker'];
	$datetout = $_POST['datepicker2'];
	
	$IN = $_POST['IN'];
	$OUT = $_POST['OUT'];
	
	$OTIN = $_POST['OTIN'];
	$OTOUT = $_POST['OTOUT'];
	
	$mealOT=($_POST['mealOT']=="on")?"1":"0";
	$mealLeave=($_POST['mealLeave']=="on")?"1":"0";
	
	$noletter=date("YmdHis");	
	
	
	
	if($_POST['shift'] <> $_POST['shift2']){
		
		save_shift();
	}

	if($leave <> $leave2){
		save_leave();
	}
	
	if($IN <> "" or $OUT <> ""){
		save_manual_input();
	}	
	
	if($OTIN <> "" or $OTOUT <> ""){
		save_OT();
	}	
	
}

	function save_OT() {
		global $msg;global $noletter;global $empid;global $datepicker;global $usethistime;global $updateid;global $username;
		global $hour_in;global $hour_out;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $menu;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $module;
		global $mealOT;global $OTIN;global $OTOUT;global $datetin;
		
		/*if(getMyCookies("nolettercookies")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
				$aktif=1;
				$cek=1;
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
				$aktif=0;
				$cek=1;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}*/
	  
	  //	if($cek==1){
			$query="delete from `tbaovertimea` where `empid` = '$empid' and startdate = '$datetin'";
			sql_query($query);
					
			$query="INSERT  `tbaovertimea` (`noletter`,`empid`,`startdate`,`typeot`, `hour_in`, `hour_out`, `descr`, `usethistime`, ";
			$query.="`updated`, `username`, `cutbreak`,`approved`,`notapproved`, `tgl_input`, `date_acc`, `acc`, `flagmeal`) values ( ";
			$query.="'$noletter','$empid', '$datetin', 'S', '$OTIN', '$OTOUT', '', 'c', '$now', ";
			$query.="'$keico_username', 'c', 'c', 'u', '$now', '$now', '$keico_username', '$mealOT') ";
		
		/*}else{
			$msg="Save process fail.. Data overtime with Employee ID and date and hour in and hour out has been used..";
			echo "
			<script language='javascript'>
			alert('Save process fail.. Data overtime with Employee ID and date and hour in and hour out has been used..');
			</script>";
		}*/
	//	echo $query;exit;
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $empid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", $empid);
				}
				
				list($year, $month, $day)=explode("-", $datepicker);
				update_history_sum_daily($empid, $year, $datepicker);	
							
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=rptadailytsarptdefault.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	

	function save_manual_input() {
		global $msg;global $empid;global $updateid;global $username;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username;global $cutbreak; global $approved;global $IN;global $OUT;global $datetin;global $datetout;
	
		if ($IN <> ''){
			$timein1=substr($timein1,0,5);
			$Rquery="SELECT * FROM `tbarawdata` WHERE `empid`='$empid' AND `datet`='$datetin' and substr(`time`,1,5)='$IN'";
			
			$mysql=@mysql_query($Rquery);
			$row=@mysql_fetch_array($mysql);
			$num=@mysql_num_rows($mysql);
			if(empty($num)){
				$query="insert into `tbarawdata` (`empid`,`datet`,`time`,`fk`,`trans`,`nodeid`,`event`,`mode`,`proc`,`updateid`,`username`,`approved`,`notapproved`)";
				$query.=" values ('$empid','$datetin', '$IN', '0','0','0000000','E104','0','0','$now','$keico_username','c','')";
				//echo $query."<br>";
				$hasil=sql_query($query);
			}
		}

		if ($OUT<>''){
		
			$timeout1=substr($timeout1,0,5);
			$Rquery1="SELECT * FROM `tbarawdata` WHERE `empid`='$empid' AND `datet`='$datetout' and substr(`time`,1,5)='$OUT'";
			//echo $Rquery1."<br>";
			$mysql1=@mysql_query($Rquery1);
			$row1=@mysql_fetch_array($mysql1);
			$num1=@mysql_num_rows($mysql1);
			if(empty($num1)){
				$query="insert into `tbarawdata` (`empid`,`datet`,`time`,`fk`,`trans`,`nodeid`,`event`,`mode`,`proc`,`updateid`,`username`,`approved`,`notapproved`)";
				$query.=" values ('$empid','$datetout', '$OUT','30','0','0000000','E104','0','0','$now','$keico_username','c','')";
				//echo $query."<br>";
				$hasil=sql_query($query);
			}
		}
		
	}
	function save_shift() {
		global $msg;global $empid;global $datepicker;global $oldshift;global $newshift;global $descr;
		global $updateid;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	  	global $menu;global $noletter;global $now;global $uri;global $module; global $datetin;
		
			//if ($fndmenu>0){
			//	if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			//}else{
			//	$authorized=0;
			//}
				
			//if ($authorized==1){
			
				$query="delete from `tbashfchga` where `empid` = '$empid' and datet = '$datetin'";
				sql_query($query);
			
				$sqlquery="INSERT INTO `tbashfchga` (`noletter`, `empid`, `datet`, `oldshift`, `newshift`, ";
				$sqlquery.="`descr`, `updated`, `username`) VALUES ('$noletter', '".$_POST['empid']."', '".$_POST['datepicker']."', '".$_POST['shift2']."', ";
				$sqlquery.="'".$_POST['shift']."','Att Correction','".date("Y-m-d")."','$keico_username')";
				$aktif=0;
			//}else{
			//	$msg="You don't have access to write data..";	
			//	echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			//}

		//echo $sqlquery;exit;
		//convert_query($sqlquery);exit;
		$hasil=sql_query($sqlquery);
		if ($hasil){
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $noletter);
				}else{
					Log_User($module, $menu, $keico_username, "Update", getMyCookies("nolettercookies")." => ".$noletter);
				}
				
				list($year, $month, $day)=explode("-", $datepicker);
				update_history_sum_daily($empid, $year, $datepicker);
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=rptadailytsarptdefault.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}//endif
	}//end function	SHIFT

	function save_leave() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leave;global $leave2;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $menu;global $useraccess;global $noletter;
		global $approved; global $uri; global $module; global $flagleave;global $mealLeave;global $datetin;
	
		//leaveprocess("cuti");
		
		
		
		$noletter=date("YmdHis");
		$leaves=@explode(",", $leave);
		$query="select * from `tbtleavea` where `leaveid` = '".$leaves[0]."'";
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$during=($r['maxdays'] < intval($during))?$r['maxdays']:intval($during);  
		}
		  
		if($during == 0){$during=1;}//cari leave	
	
		
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			//if ($authorized==1){
				$query="SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND  `datet`='" .$datetin. "'";
				
				
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				
				if(empty($num)){
					$sqlquery="INSERT INTO `tbaleavea`(`noletter`, `empid`, `datet`, `during`, `workday`, `leaveid`,`letter`, `descr`,  ";
					$sqlquery.="`updateid`, `username`, `flagleave`, `flagmeal`, `approved`, `notapproved`, `acc`, `date_acc`, `tgl_input`) ";
					$sqlquery.="VALUES ('$noletter', '$empid', '$datetin', '$during', '$workday', '$leave', '$letter', '$descr', ";
					$sqlquery.="'$now', '$keico_username', '$flagleave', '$mealLeave',";
					
					if (strtolower($grpcompaccessa)=='admin'){
						$sqlquery.="'','','', '', '$now')";
						decrementleave($leaveid,$during,$empid,$flagleave);	
					}else{
						$sqlquery.="'','','', '', '$now')";
					}
					
					$aktif=0;
				}else{
					$sqlquery="UPDATE `tbaleavea` SET `datet`='$datetin', `during`='$during', `workday`='$workday', `leaveid`='$leave', ";
					$sqlquery.="`letter`='$letter', `descr`='$descr', `updateid`='$now', `username`='$keico_username', `empid`='$empid', ";				  
					$sqlquery.="`flagleave`='$flagleave',`flagmeal`='$mealLeave'";				  

					if (strtolower($approved)=='c'){ 
						$sqlquery.=", `approved`='$approved', `notapproved`='u', `acc`='$keico_username', `date_acc`='$now'"; 			
						$leavedec=intval($r['during']) - ($during);		
						
						decrementleave($leaveid,$during,$empid,$flagleave);
					}else if (strtolower($approved)=='u'){ 
						$sqlquery.=", `approved`='$approved', `notapproved`='c', `acc`='$keico_username', `date_acc`='$now' "; 	
					}else{
						$sqlquery.=", `approved`='$approved', `notapproved`='', `acc`='$keico_username', `date_acc`='$now' "; 	
					}

					$sqlquery.="WHERE `empid` ='$empid' and `datet` = '$datetin'"; 				
					}
			//}else{
			//	$msg="You don't have access to write data..";	
			//	echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			//}
		
		//echo $sqlquery; exit;
		$hasil=sql_query($sqlquery);   		
		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $empid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", $empid." | ".$datepicker);
				}
				
				list($year, $month, $day)=explode("-", $datepicker);
				update_history_sum_daily($empid, $year, $datepicker);
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=rptadailytsarptdefault.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}   
	}
	


header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0

include "report/phprptinc/ewrcfg3.php"; 
include "report/phprptinc/ewmysql.php";
include "report/phprptinc/ewrfn3.php";
include "function_file/function_cookies.php"; 

$starttime = ewrpt_microtime();// Get page start time
$keico_username=getMyCookies("keico_username");
$conn = ewrpt_Connect();// Open connection to the database
define("EW_REPORT_TABLE_VAR", "Daily_Report", TRUE);// Table level constants
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "Daily_Report_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "Daily_Report_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "Daily_Report_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "Daily_Report_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "Daily_Report_orderby", TRUE);

$chkpresent = "";
$chknotworking = "";
$chkabsent = "";
$chkleave = "";
$chknotcomplete = "";


$chkpresent = getMyCookies("chkpresent");
$chknotworking = getMyCookies("chknotworking");
$chkabsent = getMyCookies("chkabsent");
$chkleave = getMyCookies("chkleave");
$chknotcomplete = getMyCookies("chknotcomplete");
$chkearlyout = getMyCookies("chkearlyout");
$chklate = getMyCookies("chklate");

$datepicker = getMyCookies("datepicker");
$datepicker2 = getMyCookies("datepicker2");
$empid = getMyCookies("empid");

//echo $chkpresent."===".$chknotworking."===".$chkabsent."===".$chkleave."===".$chknotcomplete."===".$chkearlyout."===".$chklate;


//if(($_GET['chkpresent']=="on") && ($_GET['chknotworking']=="on") && ($_GET['chkabsent']=="on") && ($_GET['chkleave']=="on")&& ($_GET['chknotcomplete']=="on") 
if(($chkpresent=="on") && ($chknotworking=="on") && ($chkabsent=="on") && ($chkleave=="on")&& ($chknotcomplete=="on")&& ($chkearlyout=="on") && ($chklate=="on")){
	if($empid <> ""){
		$where=" and `rpt_dailytsa`.`empid`='$empid'";
		$where2=" and [rpt_dailytsa].[empid]='$empid'";
	}else{
		$where="";
		$where2="";
	}
}else{
	$check="";
	if($empid<>""){
		$where.=" and (`rpt_dailytsa`.`empid`='$empid') and (";
		$where2.=" and ([rpt_dailytsa].[empid]='$empid') and (";
	}else{
		$where=" and (";
		$where2=" and (";
	}

	if($chkpresent<>"" ){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`timein`<>'' or `timeout`<>'')";
		$check2.="([timein]<>'' or [timeout]<>'')";
	}

	if($chknotworking<>""){
		if(($check<>"") ||($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`day` <> '0')";
		$check2.="([day] <> '0')";
	}
	
	if($chkabsent<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`rpt_dailytsa`.`descr`='Record Not Found')";
		$check2.="(`rpt_dailytsa`.`descr`='Record Not Found')";
	}
	
	if($chkleave<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`leaveid`<>'')";
		$check2.="([leaveid]<>'')";
	}
	
	if($chknotcomplete<>"" ){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`descr`='Data Not Complete')";
		$check2.="(`descr`='Data Not Complete')";
	}
	if($chklate<>""){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		$check.="(`late`<>'00:00')";
		$check2.="(`late`<>'00:00')";
	}
	
	if($chkearlyout<>"" ){
		if(($check<>"") || ($check2<>"")){
			$check.="or";
			$check2.="or";
		}
		
		$check.="(((`timein`<>'' && `timeout`<>'') && (`totalworking`<`normalhour`)&& (`day`='0')) || SUBSTR(`descr`, 0, 2)='OP')";
		$check2.="(((`timein`<>'' && `timeout`<>'') && (`totalworking`<`normalhour`)&& (`day`='0')) || SUBSTR(`descr`, 0, 2)='OP')";
	}
	
	$where.=$check." )";
	$where2.=$check2 . " )";
}


$EW_REPORT_TABLE_SQL_FROM = "`rpt_dailytsa` inner join `tbempinfa` on `tbempinfa`.`empid`=`rpt_dailytsa`.`empid` and `rpt_dailytsa`.`username`='$keico_username' where `rpt_dailytsa`.`datem` between '$datepicker' and '$datepicker2' ".$where."";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT `rpt_dailytsa`.`leaveid`,`tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,SUBSTRING(`tbempinfa`.`companyid`, INSTR(tbempinfa.companyid, ',' ) +1 ) AS companyid,SUBSTRING(tbempinfa.deptid, INSTR(tbempinfa.deptid, ',' ) +1 ) AS deptid,substring(tbempinfa.positionid,instr(tbempinfa.positionid,',')+1) as positionid,rpt_dailytsa.datem,rpt_dailytsa.datem_out,rpt_dailytsa.day,rpt_dailytsa.shiftid,rpt_dailytsa.timein,rpt_dailytsa.timeout,rpt_dailytsa.breakout,rpt_dailytsa.breakin,rpt_dailytsa.temp5,rpt_dailytsa.projectid,rpt_dailytsa.descr,rpt_dailytsa.totalworking,rpt_dailytsa.normalhour,rpt_dailytsa.late,rpt_dailytsa.overtime,rpt_dailytsa.splin,rpt_dailytsa.splout,rpt_dailytsa.break_ot,rpt_dailytsa.hour_ot1,rpt_dailytsa.hour_ot2,rpt_dailytsa.hour_ot3,rpt_dailytsa.hour_ot4,(rpt_dailytsa.hour_ot1+rpt_dailytsa.hour_ot2+rpt_dailytsa.hour_ot3+rpt_dailytsa.hour_ot4) as totalot FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_FROM2 = "[dbo].[rpt_dailytsa] inner join [dbo].[tbempinfa] on [tbempinfa].[empid]=[rpt_dailytsa].[empid] and [rpt_dailytsa].[username]='$keico_username' where [rpt_dailytsa].[datem] between '$_GET[datepicker]' and '$_GET[datepicker2]' ".$where2."";
$EW_REPORT_TABLE_SQL_SELECT2="SELECT [rpt_dailytsa].[leaveid], [tbempinfa].[empid], 
[tbempinfa].[firstname],[tbempinfa].[midname],[tbempinfa].[lastname],
SUBSTRING([tbempinfa].[companyid], CHARINDEX(',',[tbempinfa].[companyid]) + 1, 50) AS [companyid],
SUBSTRING([tbempinfa].[deptid], CHARINDEX(',',[tbempinfa].[deptid]) + 1, 50) AS [deptid],
substring([tbempinfa].[positionid], CHARINDEX(',',[tbempinfa].[positionid]) + 1, 50) as [positionid],
[rpt_dailytsa].[datem],
[rpt_dailytsa].[datem_out],
[rpt_dailytsa].[day],
[rpt_dailytsa].[shiftid],
[rpt_dailytsa].[timein],
[rpt_dailytsa].[timeout],
[rpt_dailytsa].[breakin],
[rpt_dailytsa].[breakout],
[rpt_dailytsa].[temp5],
[rpt_dailytsa].[totalworking],
[rpt_dailytsa].[normalhour],
[rpt_dailytsa].[late],
[rpt_dailytsa].[splin],
[rpt_dailytsa].[splout],
[rpt_dailytsa].[hour_ot1],
[rpt_dailytsa].[hour_ot2],
[rpt_dailytsa].[hour_ot3],
[rpt_dailytsa].[hour_ot4], 
[rpt_dailytsa].[descr],
[rpt_dailytsa].[break_ot],
[rpt_dailytsa].[overtime]
 FROM " . $EW_REPORT_TABLE_SQL_FROM2;


$EW_REPORT_TABLE_SQL_WHERE = "";

$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`,`tbempinfa`.`empid`, `rpt_dailytsa`.`datem` ASC";
$EW_REPORT_TABLE_SQL_ORDERBY2 = "[tbempinfa].[firstname], [tbempinfa].[midname], [tbempinfa].[lastname], [rpt_dailytsa].[datem] ASC";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = "";
$af_empid = NULL; // Popup filter for rctid
$af_firstname = NULL; // Popup filter for firstname//
$af_deptid = NULL; // Popup filter for midname
$af_titleid = NULL; // Popup filter for lastname
$af_datem = NULL; // Popup filter for companyid
$af_timein = NULL; // Popup filter for divisionid
$af_timeout = NULL; // Popup filter for deptid
$af_projectid = NULL; // Popup filter for titleid
$af_remark = NULL; // Popup filter for provider
$sExport = @$_REQUEST["export"]; // Load export request

if ($sExport == "excel") {
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.xls');
}

if ($sExport == "word") {
	header('Content-Type: application/vnd.ms-word');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.doc');
}

// Initialize common variables
// Paging variables
$nRecCount = 0; // Record count
$nStartGrp = 0; // Start group
$nStopGrp = 0; // Stop group
$nTotalGrps = 0; // Total groups
$nGrpCount = 0; // Group count
$nDisplayGrps = 50; // Groups per page
$nGrpRange = 50;
$sClearExtFilter = "";// Clear field for ext filter
// Non-Text Extended Filters
// Text Extended Filters
// Custom filters
$ewrpt_CustomFilters = array();
$x_empid = NULL;// Field variables
$x_firstname = NULL;
$x_deptid = NULL;
$x_titleid = NULL;
$x_datem = NULL;
$x_timein = NULL;
$x_timeout = NULL;
$x_projectid = NULL;
$x_remark = NULL;
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;// Detail variables
$o_firstname = NULL; $t_firstname = NULL; $ft_firstname = 200; $rf_firstname = NULL; $rt_firstname = NULL;
$o_timein = NULL; $t_timein = NULL; $ft_timein = 200; $rf_timein = NULL; $rt_timein = NULL;
$o_timeout = NULL; $t_timeout = NULL; $ft_timeout = 200; $rf_timeout = NULL; $rt_timeout = NULL;
$o_projectid = NULL; $t_projectid = NULL; $ft_projectid = 200; $rf_projectid = NULL; $rt_projectid = NULL;
$o_normalhour = NULL; $t_normalhour = NULL; $ft_normalhour = 200; $rf_normalhour = NULL; $rt_normalhour = NULL;
$o_overtime = NULL; $t_overtime = NULL; $ft_overtime = 200; $rf_overtime = NULL; $rt_overtime = NULL;
$o_remark = NULL; $t_remark = NULL; $ft_remark = 200; $rf_remark = NULL; $rt_remark = NULL;
$sFilter = ""; // Filter
// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields
$nDtls = 14;
$nGrps = 1;
$val = ewrpt_InitArray($nDtls, 0);
$cnt = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$smry = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$mn = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$mx = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$grandsmry = ewrpt_InitArray($nDtls, 0);
$grandmn = ewrpt_InitArray($nDtls, NULL);
$grandmx = ewrpt_InitArray($nDtls, NULL);
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);// Set up if accumulation required

SetUpDisplayGrps();// Set up groups per page dynamically

SetupPopup();// Set up popup filter

$sExtendedFilter = "";// Extended filter
$sPopupFilter = GetPopupFilter();// Build popup filter


if ($sPopupFilter <> "") {//echo "popup filter: " . $sPopupFilter . "<br>";
	if ($sFilter <> "")
		$sFilter = "($sFilter) AND ($sPopupFilter)";
	else
		$sFilter = $sPopupFilter;
}


$bFilterApplied = FALSE;// No filter
$sSort = getSort();// Get sort



// if(strtolower($DBTYPE)=="sql server"){// Get total count
	// $sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT2, $EW_REPORT_TABLE_SQL_WHERE2, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY2, $sFilter, @$sSort);
// }else{
	$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
// }
//echo $sSql;
$nTotalGrps = GetCnt($sSql);


if ($nDisplayGrps <= 0){ // Display all groups
	$nDisplayGrps = $nTotalGrps;
	$nStartGrp = 1;
}//

$bShowFirstHeader = ($nTotalGrps > 0);// Show header

if (EW_REPORT_EXPORT_ALL && @$sExport <> ""){// Set up start position if not export all
    // $nDisplayGrps = $nTotalGrps;
	 SetUpStartGroup(); 
}else{
    SetUpStartGroup(); 
}

$rs = GetRs($sSql, $nStartGrp, $nDisplayGrps);// Get current page records

include "report/phprptinc/header.php";
?>

<script language="javascript">
	$(function() {
		$("#datepicker").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker").datepicker( "option", "showAnim", "slideDown" );
		$("#datepicker").mask('9999-99-99', {placeholder: '_'});
	});
	$(function() {
		$("#datepicker2").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker2").datepicker( "option", "showAnim", "slideDown" );
		$("#datepicker2").mask('9999-99-99', {placeholder: '_'});
	});

</script>

<?php if($_GET['AttCorrection']=="1"){ ?>
<form method="POST" action="<?php echo $uri; ?>?menu=rptadailytsarptdefault.php" name="frmTAS">
	<div id='container'>
	  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
		  <tr>
			<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
		  </tr>
		  <tr>
			<td height="5" colspan="2"></td>
		  </tr>
		  <tr>
			<td width="123" height="27"><strong>Employee ID</strong></td>
			<td width="713">
			<?php
				if(strtolower($keico_username) != "everyone"){
			?>
			<input name="empid" type="text" style="background:#FFF" value="<?php echo $empid2; ?>" readonly>
			<input type="hidden" name="searchemp" id="search" value="search" onClick="showFind()">
			<?php
				}else{
			?>
			<input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
			<?php
				}
			?>
			</td>
		  </tr>
		  <tr>
			<td height="27"><strong>Name</strong></td>
			<td>
			<input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF;">
				<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="posting" >&nbsp;-->
			</td>
		  </tr>
		  <tr>
			<td height="27" valign="middle"><strong>Date In</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
				<input type="text" name="datepicker" id="datepicker" value="<?php echo $datein;?>" onFocus="this.select();">
				&nbsp;&nbsp;&nbsp;<strong>Date Out</strong>&nbsp;&nbsp;&nbsp; 
				<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $dateout;?>" onFocus="this.select();">

			<?php
				} else {
			?>
			<input type="text" name="datepicker" id="datepicker" value="<?php echo $datein;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
			&nbsp;&nbsp;&nbsp;<strong>Date Out</strong>&nbsp;&nbsp;&nbsp; 
			<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $dateout;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
			<?php
			}
			?>
			</td>
		  </tr>
		  <tr>
			<td height="27"><strong>Shift</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="shift" id="shift" value="<?php echo $shift; ?>" style="width: 275px;" readonly>
			<?php
				} else {
			?>

			<select name="shift" id="shift">
				<?php 
				$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by shiftworkname asc";
				//$sqlquery="SELECT * FROM `tbtshifta` ORDER BY 'shiftid' asc";
				$Rquery=sql_query($sqlquery);
				echo"<option value=''>Off</option>";
				while($data=sql_fetch_array($Rquery)){ 			
				echo $shift."<br>";
					$ya=(strtolower($shift)==strtolower($data['shiftworkname']))?"selected":"";
					$shift2=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
					
					echo "<option value'".$data["shiftworkname"]."' $ya> $shift2</option>";
				}//end whi

				?>
			</select>
			<?php
				}
			?>
			<input type="hidden" name="shift2" id="shift2" value="<?php echo $shift; ?>" style="width: 275px;" readonly>
			</td>
		  </tr>

			<tr>
			<td height="27"><strong>TIME</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="IN" id="IN" value="<?php echo $IN; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="IN" id="IN" value="<?php echo $IN; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;&nbsp;
						<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="OUT" id="OUT" value="<?php echo $OUT; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="OUT" id="OUT" value="<?php echo $OUT; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>

			</td>
		  </tr>	

		  <tr>
			<td height="27"><strong>BREAK</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="BREAKIN" id="BREAKIN" value="<?php echo $BREAKIN; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="BREAKIN" id="BREAKIN" value="<?php echo $BREAKIN; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;&nbsp;
						<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="BREAKOUT" id="BREAKOUT" value="<?php echo $BREAKOUT; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="BREAKOUT" id="BREAKOUT" value="<?php echo $BREAKOUT; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			</td>
		  </tr>
		  
		  <tr>
			<td height="27"><strong>Overtime</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="OTIN" id="OTIN" value="<?php echo $OTIN; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="OTIN" id="OTIN" value="<?php echo $OTIN; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;&nbsp;
						<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="OTOUT" id="OTOUT" value="<?php echo $OTOUT; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="OTOUT" id="OTOUT" value="<?php echo $OTOUT; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			
			&nbsp;&nbsp;&nbsp;
			<input name="mealOT" type="checkbox" id="mealOT" <?php if(strtolower($chkOT) == "1") echo "checked";?>>
			<strong>Meal (for payroll)</strong>
			
			</td>
		  </tr>
		  <tr>
			<td height="27">
				<strong>Leave</strong>
			</td>
			<td>
				<select name="leave" id="leave">
					<?php
					  $sqlquery="SELECT * FROM `tbtleavea` order by leaveid";
					  $Rquery=sql_query($sqlquery);
					  echo"<option value=''></option>";
					 
						while($data=sql_fetch_array($Rquery)){ 
							$leave2=$data['leaveid'].",".$data['leavename'];
							$leave_name=$data['leavename'];
							if (strtolower($leave) == strtolower($leave2)) { 
								$ya="selected";
							}else{ 
								$ya="";
							}
							echo "<option value='$leave2' $ya>$leave_name</option>";
						}
					?>
				</select>
				<input type="hidden" name="leave2" id="leave2" value="<?php echo $leave; ?>" style="width: 275px;" readonly>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				<input name="mealLeave" type="checkbox" id="mealLeave" <?php if(strtolower($chkleave) == "1") echo "checked";?>>
				<strong>Meal (for payroll)</strong>
			</td>
		  </tr>
		  
		</table>
	  </div>
	  <div style="clear:both; height:10px;"></div>
	  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
		  <tr>
			<td height="30" class="title_in_box2"></td>
		  </tr>
		  <tr>
			<td height="5"></td>
		  </tr>
		  <tr>
			<td class="asADS">
			<input type="submit" name="save" id="save" class="button_add" value="Save" onClick="return cekDate('datepicker', 'datepicker2');" />
			</td>
		  </tr>
		  <tr>
			<td height="5"></td>
		  </tr>
		</table>
	  </div>
	</div>
</form>

<?php
}
?>
<br>
<?php
if (@$sExport == "") { ?>
	<script type="text/javascript">
		var EW_REPORT_DATE_SEPARATOR = "-";
		if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; // Default date separator
	</script>
<?php 
}

if (@$sExport == "") { 
?>
	<script src="phprptjs/popup.js" type="text/javascript"></script>
	<script src="phprptjs/ewrptpop.js" type="text/javascript"></script>
	<script src="FusionChartsFree/JSClass/FusionCharts.js" type="text/javascript"></script>
	<script type="text/javascript">
		var EW_REPORT_POPUP_ALL = "(All)";
		var EW_REPORT_POPUP_OK = "  OK  ";
		var EW_REPORT_POPUP_CANCEL = "Cancel";
		var EW_REPORT_POPUP_FROM = "From";
		var EW_REPORT_POPUP_TO = "To";
		var EW_REPORT_POPUP_PLEASE_SELECT = "Please Select";
		var EW_REPORT_POPUP_NO_VALUE = "No value selected!";// popup fields
	</script>



		<script type="text/javascript">
			$(document).ready(function () {            
				$('.quake-slider').quake({ effects: ['swirlFadeIn', 'swirlFadeOut'],
					thumbnails: true,
					captionOpacity: '0.7'
				});				
				
				$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
			});
			
			function showcolorbox(){
				$("a#clrbox").trigger("click");
			}
			function tes(){
				alert('Tes');
			}
		</script>
	

<?php 
} 



if (@$sExport == "") { 
?>

<style>
	.ewTableHeaderBtn2 {
    
    font-family: Verdana;
    font-size: xx-small;
	}
	
	.ewTableHeader2{
		
		font-family: Verdana;
    font-size: xx-small;
	    background-color: #2647A0;
    color: #FFF;
    border-bottom: 1px solid #4F93E3;
    border-right: 1px solid #4F93E3;
    border-color: #4F93E3;
    background-image: url("report/phprptimages/blue.png");
    background-repeat: repeat;
    line-height: normal;
}

.ewTableHeader2 td {
		color : #FFF;
}
	
	.ewTableHeader2 .ewTableHeaderBtn2 td {
    background: transparent none repeat scroll 0% 0%;
    
    border: 0px none;
     white-space: nowrap;
	
	   
	}
</style>
	<table width="1200" border="0" cellpadding="0" cellspacing="0" id="ewContainer"><!-- Table Container (Begin) -->
		<tr>
			<td colspan="3">
				<div id="ewTop" class="phpreportmaker"><!-- Top Container (Begin) -->
					<a name="top"></a><!-- top slot -->
<?php 
} 

if (@$sExport == "") { 
?>
	<a href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&export=html&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $chkpresent;?>&chknotworking=<?php echo $chknotworking;?>&chkabsent=<?php echo $chkabsent;?>&chkleave=<?php echo $chkleave;?>&AttCorrection=0">Printer Friendly</a>&nbsp;&nbsp;
	<a href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&export=excel&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $chkpresent;?>&chknotworking=<?php echo $chknotworking;?>&chkabsent=<?php echo $chkabsent;?>&chkleave=<?php echo $chkleave;?>&AttCorrection=0">Export to Excel</a>&nbsp;&nbsp;
	<a href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&export=word&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $chkpresent;?>&chknotworking=<?php echo $chknotworking;?>&chkabsent=<?php echo $chkabsent;?>&chkleave=<?php echo $chkleave;?>&AttCorrection=0">Export to Word</a>
	<?php
		if($_GET['rollback']==1){
	?>
			&nbsp;&nbsp;&nbsp;&nbsp;<button><a href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&fix=fix_report&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $chkpresent;?>&chknotworking=<?php echo $chknotworking;?>&chkabsent=<?php echo $chkabsent;?>&chkleave=<?php echo $chkleave;?>">Save To Fix Report</a></button>
	<?php
		}
	?>
	<br /><br />
<?php
} 

 if (@$sExport == "") { 
 ?>
				</div>
			</td>
		</tr>
		<tr><!-- Top Container (End) -->
			<td width="6" valign="top">
				<div id="ewLeft" class="phpreportmaker"><!-- Left Container (Begin) -->
				
				</div><!-- Left slot -->
			</td>
			<td width="902" valign="top" class="ewPadding">
				<div id="ewCenter" class="phpreportmaker"><!-- Left Container (End) --><!-- Center Container - Report (Begin) -->
				<!-- center slot -->
<?php 
}
?>
					<div id="report_summary"><!-- summary report starts -->
						<table width="1650" cellspacing="0" class="ewGrid">
							<tr>
								<td width="1401" class="ewGridContent">
								<table class="ewTable ewTableSeparate" cellspacing="0">
										<thead>
														<tr>
															<?php 
															if (@$sExport <> ""){
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" >
																	Employee ID
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2" >
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="107px"><!--126-->
																		<tr>
																			<td>Employee ID</td>
																		</tr>
																	</table>
																</td>
															<?php
															} //
															 
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Name
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="97px"><!--115-->
																		<tr>
																			<td>Name</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															/*
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Company
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Company</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															*/
															
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>" >
																	Date
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="97px"><!--125-->
																		<tr>
																			<td>Date</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
														/*	if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Date Out
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Date Out</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} */
															
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Day
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="120px;">
																		<tr>
																			<td>Day</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Shift
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2" >
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="95px"><!--97-->
																		<tr>
																			<td>Shift</td>
																		</tr>
																	</table>
																</td>
															<?php
															} 
															
															if(@$sExport <> ""){
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	IN
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="90px"><!--53-->
																		<tr>
																			<td>IN</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if(@$sExport <> ""){ 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	OUT
																</td>
															<?php 
															}else{
															?>
																	<td class="ewTableHeader2">
																		<table cellspacing="0" class="ewTableHeaderBtn2" width="90px">
																			<tr>
																				<td>OUT</td>
																			</tr>
																		</table>
																	</td>
															<?php 
															}
															
															if(@$sExport <> ""){
															?>
																<!--<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Break OUT
																</td>-->
															<?php 
															}else{
															?>
																<!--<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Break OUT</td>
																		</tr>
																	</table>
																</td>-->
															<?php 
															} 
															
															if (@$sExport <> "") {
															?>
																<!--<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Break IN
																</td>-->
															<?php 
															} else {
															?>
																<!--<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Break IN</td>
																		</tr>
																	</table>
																</td>-->
															<?php 
															}
																
															if(@$sExport <> "") {
															?>
																<!--<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Total Break
																</td>-->
															<?php 
															}else{
															?>
																<!--<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Total Break</td>
																		</tr>
																	</table>
																</td>-->
															<?php 
															} 
															
															if (@$sExport <> "") { ?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Working
																</td>
															<?php 
															}else{
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="48px"><tr>
																	<td>Working</td>
																	</tr></table>
																</td>
															<?php 
															}
															
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Normal Hour
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="54px;"><tr>
																	<td>Normal Hour</td>
																	</tr></table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Late
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="63px">
																		<tr>
																			<td>Late</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	SPL IN
																</td>
															<?php 
															}else{
															?>
																<td class="ewTableHeader2" >
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="68px">
																		<tr>
																			<td>SPL IN</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	SPL OUT
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2" >
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="50px">
																		<tr>
																			<td>SPL OUT</td>
																		</tr>
																	</table>
																</td>
															<?php 
															}
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Break OT
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2" >
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="50px">
																		<tr>
																			<td>Break OT</td>
																		</tr>
																	</table>
																</td>
															<?php 
															}
															
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Real OT
																</td>
															<?php 
															}else{
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2"  width="50px">
																		<tr>
																			<td>Real OT</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Conv OT
																</td>
															<?php 
															}else{
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="50px">
																		<tr>
																			<td>Conv OT</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Description
																</td>
															<?php
															}else{
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="150px;">
																		<tr>
																			<td>Description</td>
																		</tr>
																	</table>
																</td>
															<?php 
															}

if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Department
																</td>
															<?php 
															} else { 
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="150px;">
																		<tr>
																			<td>Department</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">
																	Position
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader2">
																	<table cellspacing="0" class="ewTableHeaderBtn2" width="150px;">
																		<tr>
																			<td>Position</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 															
															?>
														</tr>
													</thead>
													</table>
									<div class="ewGridMiddlePanel" style="overflow:auto; height:500px;"><!-- Report Grid (Begin) -->
										<table class="ewTable ewTableSeparate" cellspacing="0">
											<?php
											if(EW_REPORT_EXPORT_ALL && @$sExport <> ""){// Set the last group to display if not export all
												$nStopGrp = $nTotalGrps;
											}else{
												$nStopGrp = $nStartGrp + $nDisplayGrps - 1;
											}

											if (intval($nStopGrp) > intval($nTotalGrps)){// Stop group <= total number of groups
												$nStopGrp = $nTotalGrps;
												$nRecCount = 0;
											}

											if ($nTotalGrps > 0) {// Get first row
												GetRow(1);
												$nGrpCount = 1;
											}
											$r=0;//
											
											// while (($rs && !$rs->EOF) || $bShowFirstHeader) {
											while (($rs && !$rs->EOF) || $bShowFirstHeader){
												if(@$sExport <> ""){//
													$border1="background-color:#ACB5FD; border:1px solid #000;"; 
													$border2="border:1px solid #000;";
												}else{		
													$border1=""; 
													$border2="";	
												}
												
												if ($bShowFirstHeader){// Show header
												?>
													
													<tbody>
														<?php
														$bShowFirstHeader = FALSE;
												}
														$nRecCount++;
														$sItemRowClass = " class=\"ewTableRow\"";// Set row color
		
														if (@$sExport <> "") {
															$ncolor++;
															if($ncolor % 2 == 0){
																$color="background:#F9F9F9;";
															}else{
																// $color="background:#FFF;";
															}
														}
														
														if ($nRecCount % 2 <> 1)// Display alternate color for rows
															$sItemRowClass = " class=\"ewTableAltRow\"";
														
														
														/*if($_GET['getreport']=="fix"){
															$s="select * from `tbempinfa` where `tbempinfa`.`empid`='$x_empid'";
															$s2="select * from [dbo].[tbempinfa] where [tbempinfa].[empid]='$x_empid'";
															$q=sql_query($s,$s2);
															$d=sql_fetch_array($q);
															$x_firstname=$d['firstname'];
															$x_midname=$d['midname'];
															$x_lastname=$d['lastname'];
															$pecah_companyid=explode(",",$d['companyid']);
															$x_companyid=$pecah_companyid[1];
															$pecah_deptid=explode(",",$d['deptid']);
															$x_deptid=$pecah_deptid[0];
															$pecah_titleid=explode(",",$d['titleid']);
															$x_titleid=$pecah_titleid[1];
														}*/
														
														if (ewrpt_ViewValue($x_late) != '00:00') $color2="color: red; "; else $color2=""; 
														
														if(ewrpt_ViewValue($x_descr) =="Data Not Complete"){
															$color2="color: blue; ";
														}
														
														if(ewrpt_ViewValue($x_day) == "2"){//
															$color2="color : #0F808F; ";
														}
														
														if(ewrpt_ViewValue($x_day) == "1"){//
															$color2="color : green; ";
														}//
														?>
														<tr>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:98px;">
																<?php echo ewrpt_ViewValue($x_empid) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>  width:89px;">
																<?php echo ewrpt_ViewValue($x_firstname) ." ". ewrpt_ViewValue($x_midname) ." ".ewrpt_ViewValue($x_lastname) ?>
															</td>
															<!--
															<td<?php //echo $sItemRowClass; ?> style="<?php //echo $color2 . $border2.' '.$color;?>">
																<?php //echo ewrpt_ViewValue($x_companyid) ?>
															</td>
															-->
																
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:89px;">
																<?php
																if(strtolower($grpcompaccessa)=="admin"){
																?>
																	<a class="iframe" href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&AttCorrection=1&empid=<?php echo ewrpt_ViewValue($x_empid) ?>&name=<?php echo ewrpt_ViewValue($x_firstname) ." ". ewrpt_ViewValue($x_midname) ." ".ewrpt_ViewValue($x_lastname) ?>&datein=<?php echo date("Y-m-d", strtotime(ewrpt_ViewValue($x_datem))) ?>&dateout=<?php echo date("Y-m-d", strtotime(ewrpt_ViewValue($x_datem_out))) ?>&datein=<?php echo date("Y-m-d", strtotime(ewrpt_ViewValue($x_datem))) ?>&shift=<?php echo ewrpt_ViewValue($x_shiftid) ?>"><?php echo date("d M Y", strtotime(ewrpt_ViewValue($x_datem))) ?></a>
																<?php 
																}else{
																?>
																	<?php echo date("d M Y", strtotime(ewrpt_ViewValue($x_datem))) ?>
																<?php 
																} 
																?>
															</td>
															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:110px;">
																<?php echo date("l", strtotime(ewrpt_ViewValue($x_datem))); ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:87px;">
																<?php echo ewrpt_ViewValue($x_shiftid) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:81px;" align="center">
																<?php echo ewrpt_ViewValue($x_timein) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:83px;" align="center">
																<?php echo ewrpt_ViewValue($x_timeout) ?>
															</td>
															<!--<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>" align="center">
																<?php 
																	if(ewrpt_ViewValue($x_breakout) == "null")
																		echo "";
																	else 
																		echo ewrpt_ViewValue($x_breakout); 
																 ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>" align="center">
																<?php 
																	if(ewrpt_ViewValue($x_breakin) == "null")
																		echo "";
																	else 
																		echo ewrpt_ViewValue($x_breakin); 
																 ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>" align="center">
																<?php echo ewrpt_ViewValue($x_temp5) ?>
															</td>-->
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:44px;" align="center">
																<?php 
																	if(ewrpt_ViewValue($x_totalworking) == "null")
																		echo "";
																	else 
																		echo ewrpt_ViewValue($x_totalworking); 
																 ?>
															</td>
															 <td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:60px;" align="center">
																<?php echo ewrpt_ViewValue($x_normalhour) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:55px;" align="center">
																<?php 
																	if ($x_late=='0' || $x_late==''){
																		echo ewrpt_ViewValue($x_late) ;
																	 }else{
																		echo "<font color=#FF0000>".$x_late.  "</font>";
																	 }
																?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>  width:63px;" align="center">
																<?php echo ewrpt_ViewValue($x_splin) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:45px;" align="center">
																<?php echo ewrpt_ViewValue($x_splout) ?>
															</td>
															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:45px;" align="center">
																<?php echo ewrpt_ViewValue($x_break_ot) ?>
															</td>
															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:45px;" align="center">
																<?php echo ewrpt_ViewValue($x_overtime) ?>
															</td>
															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:49px;" align="center">
																<?php echo ewrpt_ViewValue($x_totalot) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:135px;">
																<?php echo ewrpt_ViewValue($x_descr) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:138px;">
																<?php echo ewrpt_ViewValue($x_deptid) ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?> width:123px;">
																<?php echo ewrpt_ViewValue($x_titleid) ?>
															</td>	
														</tr>
														<?php
														
														AccumulateSummary();// Accumulate page summary

														GetRow(2);// Get next record
														
														$nGrpCount++;
											} // End while
											?>
													</tbody>
													<tfoot>
													</tfoot>
										</table>
										</div>
									
									<?php 
									if(@$sExport == ""){
									?>
										<div class="ewGridLowerPanel">
											<form action="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
												<table border="0" cellspacing="0" cellpadding="0">
													<tr>
														<td nowrap>
															<?php
															if (!isset($Pager)){
																$Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps);
															}
															
															if ($Pager->RecordCount > 0) { 
															?>
																<table border="0" cellspacing="0" cellpadding="0">
																	<tr>
																		<td>
																			<span class="phpreportmaker">Page&nbsp;</span>
																		</td>
																		<?php 
																		if ($Pager->FirstButton->Enabled) {
																		?><!--first page button-->
																			<td>
																				<a href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&start=<?php echo $Pager->FirstButton->Start ?>&getreport=<?php echo $_GET['getreport'];?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">
																					<img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0">
																				</a>
																			</td>
																		<?php
																		}else{
																		?>
																			<td>
																				<img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0">
																			</td>
																		<?php 
																		}
																		
																		if ($Pager->PrevButton->Enabled) { 
																		
																		?>
																			<td><!--previous page button-->
																				<a href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&start=<?php echo $Pager->PrevButton->Start ?>&getreport=<?php echo $_GET['getreport'];?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">
																					<img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0">
																				</a>
																			</td>
																		<?php
																		}else{
																		?>
																			<td>
																				<img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0">
																			</td>
																		<?php
																		}
																		?>
																		<td><!--current page number-->
																			<input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4">
																		</td>
																		<?php
																		
																		if ($Pager->NextButton->Enabled) {
																		
																		?>
																			<td><!--next page button-->
																				<a href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&start=<?php echo $Pager->NextButton->Start ?>&getreport=<?php echo $_GET['getreport'];?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">
																					<img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0">
																				</a>
																			</td>	
																		<?php
																		}else{
																		?>
																			<td>
																				<img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0">
																			</td>
																		<?php 
																		} 
																		
																		if ($Pager->LastButton->Enabled) { 
																		?>
																			<td><!--last page button-->
																				<a href="<?php echo $uri;?>?menu=rptadailytsarptdefault.php&start=<?php echo $Pager->LastButton->Start ?>&getreport=<?php echo $_GET['getreport'];?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">
																					<img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0">
																				</a>
																			</td>	
																		<?php
																		} else {
																		?>
																			<td>
																				<img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0">
																			</td>
																		<?php 
																		} 
																		?>
																			<td>
																				<span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span>
																			</td>
																	</tr>
																</table>
														</td>	
														<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
														<td>
															<span class="phpreportmaker"> 
																<?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?>
															</span>
															<?php 
															} else { 
															
																if ($sFilter == "0=101") { 
															?>
																	<span class="phpreportmaker">Please enter search criteria</span>
																<?php 
																}else{
																?>
																	<span class="phpreportmaker">No records found</span>
																<?php 
																}
																?>
															<?php 
															} 
															?>
														</td>
														<?php
														if ($nTotalGrps > 0) {
														?>
															<td nowrap>&nbsp;&nbsp;&nbsp;&nbsp;</td>
															<td align="right" valign="top" nowrap>
																<span class="phpreportmaker">Records Per Page&nbsp;
																	<select name="<?php echo EW_REPORT_TABLE_GROUP_PER_PAGE; ?>" onChange="this.form.submit();" class="phpreportmaker">
																		<option value="1"<?php if ($nDisplayGrps == 1) echo " selected" ?>>1</option>
																		<option value="2"<?php if ($nDisplayGrps == 2) echo " selected" ?>>2</option>
																		<option value="3"<?php if ($nDisplayGrps == 3) echo " selected" ?>>3</option>
																		<option value="4"<?php if ($nDisplayGrps == 4) echo " selected" ?>>4</option>
																		<option value="5"<?php if ($nDisplayGrps == 5) echo " selected" ?>>5</option>
																		<option value="10"<?php if ($nDisplayGrps == 10) echo " selected" ?>>10</option>
																		<option value="20"<?php if ($nDisplayGrps == 20) echo " selected" ?>>20</option>
																		<option value="50"<?php if ($nDisplayGrps == 50) echo " selected" ?>>50</option>
																		<option value="ALL"<?php if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] == -1) echo " selected" ?>>All</option>
																	</select>
																</span>
															</td>
															<td>
																<?php
																if($_GET['rollback']==1){
																?>
																	&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" name="btn_fix" value="Save To Fix Report"/>
																<?php
																}
																?>
															</td>
														<?php 
														} 
														?>
													</tr>
												</table>
											</form>
										</div>
									<?php 
									}
									?>
								</td>
							</tr>
						</table>
					</div>
					<?php 
					if(@$sExport == ""){
					?><!-- Summary Report Ends -->
						</div><br />
						</td>
						<td width="113" valign="top">
							<div id="ewRight" class="phpreportmaker">
							</div>
						</td><!-- Right slot -->
					</tr><!-- Right Container (End) -->
					<tr><!-- Bottom Container (Begin) -->
						<td colspan="3">
							<div id="ewBottom" class="phpreportmaker">
							</div>
							<br />
						</td><!-- Bottom slot  
					</tr>
				</table><!-- Bottom Container (End) --><!-- Table Container (End) -->
				
				<table>
					<tr>
						<td style="background-color:#000;">&nbsp;</td>
						<td>Present</td>
						<td style="background-color:red">&nbsp;</td>
						<td>Late</td>
						<td style="background-color:green">&nbsp;</td>
						<td>Current Holiday</td>
						<td style="background-color:blue">&nbsp;</td>
						<td>Data not Complete</td>
						<td style="background-color:#0F808F">&nbsp;</td>
						<td>National Holiday</td>
					</tr>
				</table>

<?php 
} 
$conn->Close();

if (defined("EW_REPORT_DEBUG_ENABLED")){// display elapsed time
	echo ewrpt_calcElapsedTime($starttime);
}

include "report/phprptinc/footer.php"; 

function AccumulateSummary() {// Accummulate summary  
	global $smry, $cnt, $col, $val, $mn, $mx;
	$cntx = count($smry);
	for ($ix = 0; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy]++;
			if ($col[$iy]) {
				$valwrk = $val[$iy];
				if (is_null($valwrk) || !is_numeric($valwrk)) {

				} else {// skip
					$smry[$ix][$iy] += $valwrk;
					if (is_null($mn[$ix][$iy])) {
						$mn[$ix][$iy] = $valwrk;
						$mx[$ix][$iy] = $valwrk;
					} else {
						if ($mn[$ix][$iy] > $valwrk) $mn[$ix][$iy] = $valwrk;
						if ($mx[$ix][$iy] < $valwrk) $mx[$ix][$iy] = $valwrk;
					}
				}
			}
		}
	}
	$cntx = count($smry);
	
	for ($ix = 1; $ix < $cntx; $ix++) {
		$cnt[$ix][0]++;
	}
}


function ResetLevelSummary($lvl) {// Reset level summary
	global $smry, $cnt, $col, $mn, $mx, $nRecCount;

	
	$cntx = count($smry);// Clear summary values
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy] = 0;
			if ($col[$iy]) {
				$smry[$ix][$iy] = 0;
				$mn[$ix][$iy] = NULL;
				$mx[$ix][$iy] = NULL;
			}
		}
	}
	
	$cntx = count($smry);
	
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnt[$ix][0] = 0;
	}

	// Clear old values
	// Reset record count

	$nRecCount = 0;
}


function AccumulateGrandSummary() {// Accummulate grand summary
	global $cnt, $col, $val, $grandsmry, $grandmn, $grandmx;
	@$cnt[0][0]++;
	for ($iy = 1; $iy < count($grandsmry); $iy++) {
		if ($col[$iy]) {
			$valwrk = $val[$iy];
			if (is_null($valwrk) || !is_numeric($valwrk)) {

				// skip
			} else {
				$grandsmry[$iy] += $valwrk;
				if (is_null($grandmn[$iy])) {
					$grandmn[$iy] = $valwrk;
					$grandmx[$iy] = $valwrk;
				} else {
					if ($grandmn[$iy] > $valwrk) $grandmn[$iy] = $valwrk;
					if ($grandmx[$iy] < $valwrk) $grandmx[$iy] = $valwrk;
				}
			}
		}
	}
}


function GetCnt($sql) {// Get count
	global $conn;
	
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}


function GetRs($sql, $start, $grps) {// Get rs
	global $conn;
	
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);
	$rswrk = $conn->Execute($wrksql);
	return $rswrk;
}


function GetRow($opt) {// Get row values
	global $rs, $val;
	
	if (!$rs)
		return;
	if ($opt == 1) { // Get first row
		$rs->MoveFirst();
	} else { // Get next row
		$rs->MoveNext();
	}
	if (!$rs->EOF) {
		$GLOBALS['x_empid'] = $rs->fields('empid');
		$GLOBALS['x_firstname'] = $rs->fields('firstname');
		$GLOBALS['x_midname'] = $rs->fields('midname');
		$GLOBALS['x_lastname'] = $rs->fields('lastname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('positionid');
		$GLOBALS['x_datem'] = $rs->fields('datem');
		$GLOBALS['x_datem_out'] = $rs->fields('datem_out');
		$GLOBALS['x_day'] = $rs->fields('day');
		$GLOBALS['x_shiftid'] = $rs->fields('shiftid');
		$GLOBALS['x_timein'] = $rs->fields('timein');
		$GLOBALS['x_timeout'] = $rs->fields('timeout');
		$GLOBALS['x_breakout'] = $rs->fields('breakout');
		$GLOBALS['x_breakin'] = $rs->fields('breakin');
		$GLOBALS['x_temp5'] = $rs->fields('temp5');
		$GLOBALS['x_totalworking'] = $rs->fields('totalworking');
		$GLOBALS['x_normalhour'] = $rs->fields('normalhour');
		$GLOBALS['x_late'] = $rs->fields('late');	
		$GLOBALS['x_overtime'] = $rs->fields('overtime');	
		$GLOBALS['x_hour_ot1'] = $rs->fields('hour_ot1');	
		$GLOBALS['x_hour_ot2'] = $rs->fields('hour_ot2');	
		$GLOBALS['x_hour_ot3'] = $rs->fields('hour_ot3');	
		$GLOBALS['x_hour_ot4'] = $rs->fields('hour_ot4');	
		$GLOBALS['x_totalot'] = $rs->fields('totalot');	
		$GLOBALS['x_descr'] = $rs->fields('descr');	
		$GLOBALS['x_splin'] = $rs->fields('splin');	
		$GLOBALS['x_splout'] = $rs->fields('splout');
		$GLOBALS['x_break_ot'] = $rs->fields('break_ot');		
		//$GLOBALS['x_OV1'] = $rs->fields('OV1');
		//$GLOBALS['x_OV2'] = $rs->fields('OV2');
		//$GLOBALS['x_OV3'] = $rs->fields('OV3');
		//$GLOBALS['x_OV4'] = $rs->fields('OV4');
		
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_firstname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_deptid'];
		$val[5] = $GLOBALS['x_titleid'];
		$val[6] = $GLOBALS['x_datem'];
		$val[7] = $GLOBALS['x_day'];
		$val[8] = $GLOBALS['x_shiftid'];
		$val[9] = $GLOBALS['x_timein'];
		$val[10] = $GLOBALS['x_timeout'];
		$val[11] = $GLOBALS['x_breakout'];
		$val[12] = $GLOBALS['x_breakin'];
		$val[13] = $GLOBALS['x_temp5'];
		$val[14] = $GLOBALS['x_totalworking'];
		$val[15] = $GLOBALS['x_normalhour'];
		$val[16] = $GLOBALS['x_late'];		
		$val[17] = $GLOBALS['x_overtime'];		
		$val[18] = $GLOBALS['x_hour_ot1'];		
		$val[19] = $GLOBALS['x_hour_ot2'];		
		$val[20] = $GLOBALS['x_hour_ot3'];		
		$val[21] = $GLOBALS['x_hour_ot4'];		
		$val[22] = $GLOBALS['x_totalot'];		
		$val[23] = $GLOBALS['x_descr'];
		$val[24] = $GLOBALS['x_datem_out'];
		$val[25] = $GLOBALS['x_break_ot'];
		//$val[25] = $GLOBALS['x_OV1'];
		//$val[26] = $GLOBALS['x_OV2'];
		//$val[27] = $GLOBALS['x_OV3'];
		//$val[28] = $GLOBALS['x_OV4'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_firstname'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_datem'] = "";
		$GLOBALS['x_day'] = "";
		$GLOBALS['x_shiftid'] = "";
		$GLOBALS['x_timein'] = "";
		$GLOBALS['x_timeout'] = "";
		$GLOBALS['x_breakout'] ="";
		$GLOBALS['x_breakin'] = "";
		$GLOBALS['x_temp5'] = "";
		$GLOBALS['x_totalworking'] = "";
		$GLOBALS['x_normalhour']="";
		$GLOBALS['x_late']="";	
		$GLOBALS['x_overtime']="";	
		$GLOBALS['x_hour_ot1']="";	
		$GLOBALS['x_hour_ot2']="";	
		$GLOBALS['x_hour_ot3']="";	
		$GLOBALS['x_hour_ot4']="";	
		$GLOBALS['x_totalot']="";
		$GLOBALS['x_descr'] = "";	
		$GLOBALS['x_datem_out']="";
		$GLOBALS['x_break_ot']="";
		//$GLOBALS['x_OV1']="";
		//$GLOBALS['x_OV2']="";
		//$GLOBALS['x_OV3']="";
		//$GLOBALS['x_OV4']="";
	}
}


function SetUpStartGroup() {//  Set up starting group
	global $nStartGrp, $nTotalGrps, $nDisplayGrps;

	
	if ($nDisplayGrps == 0)// Exit if no groups
		return;

	
	if (@$_REQUEST[EW_REPORT_TABLE_START_GROUP] != "") {// Check for a 'start' parameter
		$nStartGrp = $_REQUEST[EW_REPORT_TABLE_START_GROUP];
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (@$_REQUEST["pageno"] != "") {
		$nPageNo = $_REQUEST["pageno"];
		if (is_numeric($nPageNo)) {
			$nStartGrp = ($nPageNo-1)*$nDisplayGrps+1;
			if ($nStartGrp <= 0) {
				$nStartGrp = 1;
			} elseif ($nStartGrp >= intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1) {
				$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1;
			}
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
		} else {
			$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];
		}
	} else {
		$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];	
	}

	
	if (!is_numeric($nStartGrp) || $nStartGrp == "") { // Avoid invalid start group counter // Check if correct start group counter
		$nStartGrp = 1; // Reset start group counter
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (intval($nStartGrp) > intval($nTotalGrps)) { // Avoid starting group > total groups
		$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to last page first group
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (($nStartGrp-1) % $nDisplayGrps <> 0) {
		$nStartGrp = intval(($nStartGrp-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to page boundary
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	}
}


function SetupPopup() {// Set up popup
	global $conn, $sFilter;

	if (count($_POST) > 0) {// Initialize popup	// Process post back form
		$sName = @$_POST["popup"]; // Get popup form name
		
		if ($sName <> "") {
			$cntValues = (is_array(@$_POST["sel_$sName"])) ? count($_POST["sel_$sName"]) : 0;
			if ($cntValues > 0) {
				$arValues = ewrpt_StripSlashes($_POST["sel_$sName"]);
				
				if (trim($arValues[0]) == ""){ // Select all
					$arValues = EW_REPORT_INIT_VALUE;
					$_SESSION["sel_$sName"] = $arValues;
					$_SESSION["rf_$sName"] = ewrpt_StripSlashes(@$_POST["rf_$sName"]);
					$_SESSION["rt_$sName"] = ewrpt_StripSlashes(@$_POST["rt_$sName"]);
					ResetPager();
				}
			}
		}
	} elseif (@$_REQUEST["cmd"] <> "") {// Get 'reset' command
		$sCmd = $_REQUEST["cmd"];
		if (strtolower($sCmd) == "reset") {
			ResetPager();
		}
	}
}// Load selection criteria to array


function ResetPager() {// Reset pager
	global $nStartGrp, $nTotalGrps;// Reset start position (reset command)
	
	$nStartGrp = 1;
	$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
}

function SetUpDisplayGrps() {// Set up number of groups displayed per page
	global $nDisplayGrps, $nStartGrp;
	
	$sWrk = @$_REQUEST[EW_REPORT_TABLE_GROUP_PER_PAGE];
	
	if ($sWrk <> "") {
		
		if (is_numeric($sWrk)) {
			$nDisplayGrps = intval($sWrk);
		} else {
			
			if (strtoupper($sWrk) == "ALL") { // display all groups
				$nDisplayGrps = -1;
			} else {
				$nDisplayGrps = 100; // Non-numeric, load default
			}
		}
		$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] = $nDisplayGrps; // Save to session
		$nStartGrp = 1;// Reset start position (reset command)
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} else {
		if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] <> "") {
			$nDisplayGrps = $_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE]; // Restore from session
		} else {
			$nDisplayGrps = 50; // Load default
		}
	}
}

function GetPopupFilter() {// Return poup filter
	$sWrk = "";
	return $sWrk;
}


//-------------------------------------------------------------------------------
// Function getSort
// - Return Sort parameters based on Sort Links clicked
// - Variables setup: Session[EW_REPORT_TABLE_SESSION_ORDER_BY], Session["sort_Table_Field"]
function getSort(){
	echo $_REQUEST['cmd'];// Check for a resetsort command
	if (strlen(@$_REQUEST["cmd"]) > 0) {
		$sCmd = @$_REQUEST["cmd"];
		if ($sCmd == "resetsort") {
			$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY] = "";
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = 1;
			$_SESSION["sort_Daily_Report_empid"] = "";
			$_SESSION["sort_Daily_Report_firstname"] = "";
			$_SESSION["sort_Daily_Report_deptid"] = "";
			$_SESSION["sort_Daily_Report_titleid"] = "";
			$_SESSION["sort_Daily_Report_datem"] = "";
			$_SESSION["sort_Daily_Report_day"] = "";
			$_SESSION["sort_Daily_Report_shiftid"] = "";
			$_SESSION["sort_Daily_Report_timein"] = "";
			$_SESSION["sort_Daily_Report_timeout"] = "";
			$_SESSION["sort_Daily_Report_breaout"] = "";
			$_SESSION["sort_Daily_Report_breakin"] = "";
			$_SESSION["sort_Daily_Report_temp5"] = "";
			$_SESSION["sort_Daily_Report_totalworking"] = "";
			$_SESSION["sort_Daily_Report_normalhour"] = "";
			$_SESSION["sort_Daily_Report_late"] = "";			
			$_SESSION["sort_Daily_Report_overtime"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot1"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot2"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot3"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot4"] = "";			
			$_SESSION["sort_Daily_Report_totalot"] = "";			
			$_SESSION["sort_Daily_Report_remark"] = "";
			//$_SESSION["sort_Daily_Report_OV1"] = "";	
			//$_SESSION["sort_Daily_Report_OV2"] = "";	
			//$_SESSION["sort_Daily_Report_OV3"] = "";	
			//$_SESSION["sort_Daily_Report_OV4"] = "";	
		}
	} elseif (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY]) > 0) {// Check for an Order parameter
		$sSortSql = "";
		$sSortField = "";
		$sOrder = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY];
		if (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE]) > 0) {
			$sOrderType = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE];
		} else {
			$sOrderType = "";
		}
	}
	return @$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY];
}
?>
