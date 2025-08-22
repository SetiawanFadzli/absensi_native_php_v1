<?php

// include "function_file/function_getsys.php";
	include "common/function/function.php";
	include  "function_file/function_cookies.php";
	include  "function_file/function_alllist.php";
	include  "function_file/function_sys.php";
	include  "function_file/function_cutoff.php";
	
	include "common/function/listview.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	require "function_file/function_connect_db_klola.php";
	// getSystem();
	date_default_timezone_set("Asia/Jakarta");
	
	// echo "Masuk";
	// echo "Empid =>".$_POST['empid'];
	// echo "Datepicker =>".$_POST['datepicker'];
	// echo "Datepicker =>".$_POST['datepicker2'];
	// exit;
	if($_POST['ResetFlag']){
		sql_query("UPDATE `tb_auto` SET `date_auto`='2000-01-01'");
		echo "Reset Success, back to form";
		exit;
	}
	// echo "masuk sini";
	
	// exit;
	
	
	$S="SELECT * FROM `tb_auto`";
	$Q=sql_query($S);
	$D=sql_fetch_array($Q);
	
	if($D['date_auto']<>date("Y-m-d")){
		$companyids	=	"002,PT. Darya Varia Laboratoria Tbk";
		// echo "masuk sini";
		$myurls		=	explode("/", $_SERVER["PHP_SELF"]);
		$uris		=	explode("?", $myurls[count($myurls) - 1]);
		$uri		=	$uris[0];
		$start		=	microtime(true);
		
		if($_POST['empid']=="" || $_POST['empid']=="*"){
			$empid 		= 	"";
			$id="";
		}else{
			$empid		=	$_POST['empid'];
			sql_query("DELETE FROM `sys_daily` WHERE `empid` like '%$empid%' and `date_in` between '".$_POST['datepicker']."' and '".$_POST['datepicker2']."'");
		}
		// exit;
		// $firstname 	= 	$_POST['name'];
		$deptid 	=  	"";
		$titleid 	=  	"";
		$companyid 	=  "";
		$divisionid =  	"";
		
		$posting		=	"on";
		$chkpresent		=	"on";
		$chkabsent		=	"on";
		$chknotworking	=	"on";
		$chkleave		=	"on";
			
		// $id				=	$empid;
		$dept			=	$deptid;
		$title			=	$titleid;
		$company		=	$companyid;
		$divisionid		=	"";
		
		// $dtawal = mktime(0, 0, 0, date("m"), date("d"), date("Y"));
		$dtawal = mktime(0, 0, 0, date("m"), date("d")-1, date("Y"));
		
		if(isset($_POST['datepicker'])){
			$datepicker=$_POST['datepicker'];
		}else{
			$datepicker=date("Y-m-d",$dtawal);
		}
		
		if(isset($_POST['datepicker2'])){
			$datepicker2=$_POST['datepicker2'];
		}else{	
			$datepicker2=date("Y-m-d");
		}
		
		
		$keico_username="AUTO";
		sql_query("DELETE FROM `rpt_dailytsa` WHERE `username`='AUTO'");
		$proses_login=1;
		if($_GET['manual']==1){
			$proses_manual=1;
			$by_proses="Manual";
		}else{
			$proses_manual=0;
			$by_proses="Auto";
		}
		ExecuteData("daily");	
		
		$S2="SELECT * FROM `rpt_dailytsa` WHERE `username`='AUTO'"; 
		$Q2=sql_query($S2);
				
		while($D2=sql_fetch_array($Q2)){
			$empid				=	$D2['empid'];
			$ID_sys_daily		=	date("YmdHis").$D2['empid'];
			$DATEIN_sys_daily	=	$D2['datem'];
			$DATEOUT_sys_daily	=	$D2['datem_out'];
			$TIMEIN_sys_daily	=	$D2['timein'];
			$TIMEOUT_sys_daily	=	$D2['timeout'];
					
			// sql_query("DELETE FROM `sys_daily` WHERE `empid`='$empid' AND `date_in`='$DATEIN_sys_daily' AND `date_out`='$DATEOUT_sys_daily'");
			$S4="SELECT * FROM `sys_daily` WHERE `empid`='$empid' AND `date_in`='$DATEIN_sys_daily' AND `date_out`='$DATEOUT_sys_daily'";
			$Q4=sql_query($S4);
			$c4=sql_num_rows($Q4);
					
			IF($c4<1){
				if(($TIMEIN_sys_daily<>"00:00:00" && $TIMEOUT_sys_daily<>"00:00:00") && ($TIMEIN_sys_daily<>"" && $TIMEOUT_sys_daily<>"")){
					$S3					=	"INSERT INTO `sys_daily` (`id`,`empid`,`date_in`,`date_out`,`time_in`,`time_out`, `date_proses`, `by_proses`) VALUES('$ID_sys_daily','$empid','$DATEIN_sys_daily','$DATEOUT_sys_daily','$TIMEIN_sys_daily','$TIMEOUT_sys_daily','".date("Y-m-d H:i:s")."', '$by_proses')";
					$Q3					=	sql_query($S3);
				}
			}
		}
		$auto_now=date("Y-m-d");
		sql_query("UPDATE `tb_auto` SET `date_auto`='$auto_now'");
		
		$mytext="log/".date('YmdHis').".dat";
		
		if(!is_dir("setting")){
			@mkdir("setting", 0700);
		}
	

		$thisData="Datepicker=".$datepicker.";Datepicker2=".$datepicker2;
		$fh = fopen($mytext, 'w');
		fwrite($fh, $thisData);
		fclose($fh);
	}
?>