<?php
	set_time_limit(18000);
	include "function_file/function_processa_auto.php";
	
	date_default_timezone_set("Asia/Jakarta");
	
	$companyids	=	"002,PT. Darya Varia Laboratoria Tbk";
	
	mysql_connect("localhost", "root", "123");
	mysql_select_db("db_hast_dv");
	
	$deptid 	=  	"";
	$titleid 	=  	"";
	$companyid 	=  "";
	$divisionid =  	"";
	
	
	
	$posting		=	"on";
	$chkpresent		=	"on";
	$chkabsent		=	"on";
	$chknotworking	=	"on";
	$chkleave		=	"on";
	$empid			=	str_replace("*","",$_POST['empid']);
	
	$dtawal = mktime(0, 0, 0, date("m"), date("d"), date("Y"));
	
	if($_POST['datepicker']=="" && $_POST['datepicker2']==""){
		$datepicker=date("Y-m-d",$dtawal);
		$datepicker2=date("Y-m-d");
	}else{
		
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
	}
	
	
	$keico_username="AUTO";
	
	// $empid="ID011600099";
	// $datepicker="2019-03-07";
	// $datepicker2="2019-03-08";
	// exit;
	
	if($empid==""){
		list($ym,$mm,$dm)=explode("-",$datepicker);
		$dtawal = mktime(0, 0, 0, $mm, $dm-1, $ym);
		$datepicker_del=date("Y-m-d",$dtawal);
		$in_temp=$_POST['in_temp'];
		if($_POST['in_temp']=="on"){
			mysql_query("DELETE FROM `rpt_dailytsa_temp` WHERE `username`='AUTO' AND `datem` between '$datepicker_del' AND '$datepicker2'");
			mysql_query("INSERT INTO `rpt_dailytsa_temp` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, `projectid`, `normalhour`, `splin`, `splout`, `break_ot`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, `overtime`, `datem_out`, `day`, `temp5`, `descr`, `earlyout`, `break`) SELECT * FROM `rpt_dailytsa_fix` WHERE `username`='AUTO' and `datem` between '$datepicker_del' and '$datepicker2'");
		}
		mysql_query("DELETE FROM `rpt_dailytsa_fix` WHERE `username`='AUTO' AND `datem` between '$datepicker_del' AND '$datepicker2'");
	}else{
		list($ym,$mm,$dm)=explode("-",$datepicker);
		$dtawal = mktime(0, 0, 0, $mm, $dm-1, $ym);
		$datepicker_del=date("Y-m-d",$dtawal);
		$in_temp=$_POST['in_temp'];
		if($_POST['in_temp']=="on"){
			mysql_query("DELETE FROM `rpt_dailytsa_temp` WHERE `username`='AUTO' AND `empid`='$empid' AND `datem` between '$datepicker_del' AND '$datepicker2'");
			mysql_query("INSERT INTO `rpt_dailytsa_temp` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, `projectid`, `normalhour`, `splin`, `splout`, `break_ot`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, `overtime`, `datem_out`, `day`, `temp5`, `descr`, `earlyout`, `break`) SELECT * FROM `rpt_dailytsa_fix` WHERE `username`='AUTO' AND `empid`='$empid' and datem between '$datepicker_del' and '$datepicker2'");
		}
		mysql_query("DELETE FROM `rpt_dailytsa_fix` WHERE `username`='AUTO' AND `empid`='$empid' AND `datem` between '$datepicker_del' AND '$datepicker2'");
	}
	


	$proses_manual=0;
	$by_proses="Auto";
	// echo "57 =>".$datepicker."<br/>";
	// echo "58 =>".$datepicker_del."<br/>";
	// echo "59 =>".$datepicker2."<br/>";
	
	ExecuteData("daily");	
	// exit;
	if($_POST['empid']=="" || $_POST['empid']=="*"){
		$S2="SELECT * FROM `rpt_dailytsa_fix` WHERE `username`='AUTO' AND `datem` between '$datepicker_del' AND '$datepicker2'"; 
	}else{
		$S2="SELECT * FROM `rpt_dailytsa_fix` WHERE `username`='AUTO' AND `empid`='".$_POST['empid']."' AND `datem` between '$datepicker_del' AND '$datepicker2'"; 
	}
	
	if($_GET['manual']=="1"){
		$by_proses="Manual";
	}
	
	$Q2=mysql_query($S2);
	while($D2=mysql_fetch_array($Q2)){
		$empid				=	$D2['empid'];
		$ID_sys_daily		=	date("YmdHis").$D2['empid'];
		$DATEIN_sys_daily	=	$D2['datem'];
		$DATEOUT_sys_daily	=	$D2['datem_out'];
		$TIMEIN_sys_daily	=	$D2['timein'];
		$TIMEOUT_sys_daily	=	$D2['timeout'];
				
		$S4="SELECT * FROM `sys_daily` WHERE `empid`='$empid' AND `date_in`='$DATEIN_sys_daily'";
			
		$Q4=mysql_query($S4);
		$D4=mysql_fetch_array($Q4);
		$c4=mysql_num_rows($Q4);
		
		if(($TIMEIN_sys_daily<>"00:00:00" && $TIMEOUT_sys_daily<>"00:00:00") && ($TIMEIN_sys_daily<>"" && $TIMEOUT_sys_daily<>"")){
			$S_DELETE			= "DELETE FROM `sys_daily` WHERE `empid`='$empid' AND `date_in`='$DATEIN_sys_daily'";
			mysql_query($S_DELETE);
			$S3					=	"INSERT INTO `sys_daily` (`id`,`empid`,`date_in`,`date_out`,`time_in`,`time_out`, `date_proses`, `by_proses`) VALUES('$ID_sys_daily','$empid','$DATEIN_sys_daily','$DATEOUT_sys_daily','$TIMEIN_sys_daily','$TIMEOUT_sys_daily','".date("Y-m-d H:i:s")."', '$by_proses')";
			$Q3					=	mysql_query($S3);
		}
	}
	
	
	$mytext="log/".date('YmdHis').".dat";
	
	if(!is_dir("setting")){
		@mkdir("setting", 0700);
	}

	$thisData="Datepicker=".$datepicker.";Datepicker2=".$datepicker2;
	$fh = fopen($mytext, 'w');
	fwrite($fh, $thisData);
	fclose($fh);
	
?>