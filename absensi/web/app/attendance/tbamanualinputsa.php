<?php
	include "function_file/function_getsys.php";
	include "function_file/function_history.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");	
		
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$valuemenu="tbalistmanualinputsa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Manual Input";
	
	if($arrmenuread[$fndmenu]!="c"){
		header("location:$valuemenu");
		exit();
	}
	
	if($_POST["save"]){		
		$dataFor=$_POST['data-for'];				
		$dataSet=$_POST['data-set'];
						
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$time=$_POST['time'];		
		$time3=$_POST['time3'];		
		$status=$_POST['status'];
		
		$datet2=$_POST['datet2'];
		$time2=$_POST['time2'];		
		$status2=$_POST['status2'];
		$chkenforce=$_POST['chkenforce'];
		$approved=$_POST['approved'];
		$datet3=$_POST['datet3'];
		$valid=0;		
		
		if($dataSet == 1){
			for($i=1; $i <= $_POST["count"]; $i++){
				$chks[$i]=$_POST["chk" . $i];
				
				if($chks[$i] == "on"){
					$valid=1;
				}
			}
		}
		
		if(($dataSet == 1 && $valid == 1) || ($dataSet == 0)){
			 save();
		} else {
			echo "<script>alert('Please select employee first.');</script>";	
		}
		
		$empid = getMyCookies("empid");
		setMyCookies("id", $empid);	

		$empid='';
		$time='00:00';
		$time2='00:00';
	} else if(strtolower($_GET["action"]) == "selected"){
		$empid = $_GET["empid"];
		$datet = date("Y-m-d");
		$datet2 = date("Y-m-d");
		$time = "00:00";
		$time2 = "00:00";
		
		$dataFor = $_COOKIE["dataFor"];
		$dataSet = $_COOKIE["dataSet"];	
		
		setMyCookies("id", $empid);
				
		$empid = getMyCookies("empid");
		$page=1;
	} else {		
		$empid = getMyCookies("empid");	
		$status = getMyCookies("fk");
		
		setMyCookies("id", $empid);	
		
		if($status == 30){ 
			$dataFor=1;
			$datet2 = getMyCookies("datet");
			$time2 = substr(getMyCookies("time"), 0, 5);
		} else {
			$datet = getMyCookies("datet");
			$datet3 = getMyCookies("datet3");
			$time = substr(getMyCookies("time"), 0, 5);
			if($empid != "")				
				$dataFor=0;	
			else
				$dataFor=2;	
		}
		
		$query="SELECT * FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet` = '$datet' AND 
				LEFT(`time`, 5) = '$time' AND `fk` = '$status' AND `nodeid` = '0000002'";
		$exec=sql_query($query);
		$r=sql_fetch_array($exec);		
		$approved=$r['approved'];
		
		$msgs="";
		if ($approved=='Accept' or $approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
	}
	
	if($_POST['reload']){
		$dataFor=2;
		$empid=$_POST['empid'];	
		$datet=$_POST['datet'];
		$time=$_POST['time'];		
		$time3=$_POST['time3'];		
		$status=$_POST['status'];
		
		$datet2=$_POST['datet2'];
		$time2=$_POST['time2'];		
		$status2=$_POST['status2'];
		$chkenforce=$_POST['chkenforce'];
		$approved=$_POST['approved'];
		$datet3=$_POST['datet3'];		
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind()'";
		$dataFor = $_COOKIE["dataFor"];
		$dataSet = $_COOKIE["dataSet"];	
	}

	function save() {
		global $msg; global $empid; global $datet; global $username; global $time; global $arrmenuupd; 
		global $status; global $fndmenu; global $arrmenuwrt; global $approved; global $keico_username; 
		global $menu; global $datet2; global $field_lock_pay; global $uri; global $chks; global $time3;
		global $status2; global $datet3; global $updateid; global $dataSet; global $time2; global $now; 
		global $dataFor; global $module;
		
		// Multiple employee select
		if($dataSet == 1){
		
			if ($fndmenu > 0){
				if($arrmenuwrt[$fndmenu]=="c") $authorized=1; else $authorized=0; 
			} else {
				$authorized=0;
			} // $fndmenu > 0
			
			if ($authorized == 1){			
				$msg="";
				
				for($i=0; $i < $_POST["count"]; $i++){
					$empid=$_POST['empid' . $i];
					GetLock_Payroll_Form('`tbarawdata`', 'empid',$empid, 'datet',$datet, "input");	
					
					if ($field_lock_pay > 0 && $chks[$i] == "on")
						$msg.="  - " . $empid . " : Cant Process because data has been Locked..\\n";
				} // for($i=0; $i < count($chks);
				
				if($msg != ""){
					echo "<script language='javascript'>alert('Error:\\n{$msg}');</script>";
				} else {
					$sql="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
						  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
						  `date_acc3`)  VALUES ";
					
					
					for($i=1; $i <= $_POST["count"]; $i++){	
						$empid=$_POST['empid' . $i];		
						
						if($dataFor == 0 && $chks[$i] == "on"){	
							// Hanya data in saja 
							$dt2=$datet;
							$dt=$datet;
							$tm=$time;	
							$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
							sql_query($query);
							
							$query=$sql . "('$empid', '$datet', '$time', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
							
							$hasil=sql_query($query);
						
							if ($hasil){
								Log_User($module, $menu, $keico_username, "Add", $empid);
									
								list($year, $month, $day)=explode("-", $dt);
									
								update_history_sum_daily($empid, $year, $dt);
							} // end $hasil = true
						} else if($dataFor == 1 && $chks[$i] == "on"){
							
							// Hanya data out saja 	
							$dt2=$datet2;
							$dt=$datet2;
							$tm=$time2;	
							$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
							sql_query($query);
							
							$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
									
							
							$hasil=sql_query($query);
						
							if ($hasil){
                                Log_User($module, $menu, $keico_username, "Add", $empid);
									
								list($year, $month, $day)=explode("-", $dt);
									
								update_history_sum_daily($empid, $year, $dt);
							}  // end $hasil = true
						} else if($dataFor == 2 && $chks[$i] == "on"){
							// data in dan out 	
							$dt2=$datet;
							$dt=$datet;
							$tm=$time;	
							$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
							sql_query($query);
							
							$query=$sql . "('$empid', '$datet', '$time', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
							
							$hasil=sql_query($query);
						
							if ($hasil){
                                Log_User($module, $menu, $keico_username, "Add", $empid);
									
								list($year, $month, $day)=explode("-", $dt);
									
								update_history_sum_daily($empid, $year, $dt);
							} // end $hasil = true
							
							$dt2=$datet2;
							$dt=$datet2;
							$tm=$time2;	
							$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
							sql_query($query);
							
							$query=$sql . "('$empid', '$datet', '$time2', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
							
							
							$hasil=sql_query($query);
							
							$q="INSERT INTO `dailytsa_2015` (`empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, `projectid`, `normalhour`, `splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, `overtime`, `datem_out`, `day`, `temp5`, `descr`, `flags`) 
									 VALUES ('$empid', '$datet', 'Non Shift', '', '$time', '$time2', '00:00', '00:00', '00:00', '', '08:00', '', '08:00', '', '', '0', '0', '0', '0', '0', '$datet2', '0', '', 'Present', '1')";		
							sql_query($q);
							
							//echo $q."<br/>";
							
							if ($hasil){
                                Log_User($module, $menu, $keico_username, "Add", $empid);
									
								list($year, $month, $day)=explode("-", $dt);
									
								update_history_sum_daily($empid, $year, $dt);
							} // end $hasil = true
						}elseif($dataFor == 3 && $chks[$i] == "on"){	
							// Hanya data in saja 
							$dt2=$datet;
							$dt=$datet;
							$tm=$time;	
							$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
							sql_query($query);
							
							$query=$sql . "('$empid', '$datet', '$time', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
							$hasil=sql_query($query);
						
							if ($hasil){
                                Log_User($module, $menu, $keico_username, "Add", $empid);
									
								list($year, $month, $day)=explode("-", $dt);
									
								update_history_sum_daily($empid, $year, $dt);
							} // end $hasil = true
						} else if($dataFor == 4 && $chks[$i] == "on"){
							// Hanya data out saja 	
							$dt2=$datet2;
							$dt=$datet2;
							$tm=$time2;	
							$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
							sql_query($query);
							
							$query=$sql . "('$empid', '$dt', '$tm', '$status2', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
							
							
						
							$hasil=sql_query($query);
						
							if ($hasil){
                                Log_User($module, $menu, $keico_username, "Add", $empid);
									
								list($year, $month, $day)=explode("-", $dt);
									
								update_history_sum_daily($empid, $year, $dt);
							}  // end $hasil = true
						} else if($dataFor == 5 && $chks[$i] == "on"){
							
							// data in dan out 	
							$dt2=$datet;
							$dt=$datet;
							$tm=$time;	
							$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
							sql_query($query);
							
							$query=$sql . "('$empid', '$datet', '$time', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
							
							$hasil=sql_query($query);
						
							if ($hasil){
                                Log_User($module, $menu, $keico_username, "Add", $empid);
									
								list($year, $month, $day)=explode("-", $dt);
									
								update_history_sum_daily($empid, $year, $dt);
							} // end $hasil = true
							
							$dt2=$datet2;
							$dt=$datet2;
							$tm=$time2;	
							$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
							sql_query($query);
							
							$query=$sql . "('$empid', '$dt', '$tm', '$status2', '0000000', 'E104', '0', '1', '0', '$now', 
									'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
							
							
							$hasil=sql_query($query);
						
							if ($hasil){
                                Log_User($module, $menu, $keico_username, "Add", $empid);
									
								list($year, $month, $day)=explode("-", $dt);
									
								update_history_sum_daily($empid, $year, $dt);
							} // end $hasil = true
						}
					} // for($i=0; $i < count($chks);
					// exit;
				} // $msg != ""
					
					
				if(empty($msg)){
					echo "<script language='javascript'>window.location='$uri?menu=tbamanualinputsa.php';</script>";
				}
			} else {
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			} // $authorized = 1
		} else {
			
			GetLock_Payroll_Form('`tbarawdata`', 'empid',$empid, 'datet',$datet, "input");	
			
			
			
			if ($field_lock_pay == 0){	
				if ($fndmenu > 0){
					if($arrmenuwrt[$fndmenu]=="c") $authorized=1; else $authorized=0; 
				} else {
					$authorized=0;
				} // $fndmenu > 0
				
				if ($authorized == 1){
					$aktif=0;
					$cek=1;
				}else{
					$msg="You don't have access to write data..";	
					echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
				} // $authorized = 1
				
				if($cek == 1){
					$sql="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, 
						  `proc`, `updateid`, `username`, `date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, 
						  `date_acc3`)  VALUES ";
							
							
					if($dataFor == 0){
						$dt2=$datet3;
						$dt=$datet;
						$tm=$time;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);						
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
						
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User($module, $menu, $keico_username, "Add", $empid);
								else
									Log_User($module, $menu, $keico_username, "Update", $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							}
						}
					} else if($dataFor == 1){ //Data Out Saja
						$dt2=$datet2;
						$dt=$datet;
						$tm=$time;
						$tm2=$time2;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						$query=$sql . "('$empid', '$dt2', '$tm2', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
						
						
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User($module, $menu, $keico_username, "Add", $empid);
								else
									Log_User($module, $menu, $keico_username, "Update", $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							}
						}
					} else if($dataFor == 2){
						$dt2=$datet3;
						$dt=$datet;
						$tm=$time;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
								
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User($module, $menu, $keico_username, "Add", $empid);
								else
									Log_User($module, $menu, $keico_username, "Update", $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							} // empty($msg)
						} // $hasil = true
						
						$dt2=$datet2;
						$dt=$datet2;
						$tm=$time2;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User("$module, $menu, $keico_username, Add", $empid);
								else
									Log_User($module, $menu, $keico_username, "Update", $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							} // empty($msg)
						} // $hasil = true
					} elseif($dataFor == 3){
						$dt2=$datet3;
						$dt=$datet;
						$tm=$time;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
						
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
						
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User($module, $menu, $keico_username, "Add", $empid);
								else
									Log_User($module, $menu, $keico_username, "Update", $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							}
						}
					}elseif($dataFor == 4){
						
						
						$dt2=$datet2;
						$dt=$datet;
						$tm=$time2;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						$query=$sql . "('$empid', '$dt2', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
						
						
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User($module, $menu, $keico_username, "Add", $empid);
								else
									Log_User($module, $menu, $keico_username, "Update", $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							}
						}
					} else if($dataFor == 5){
						$dt2=$datet3;
						$dt=$datet;
						$tm=$time;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
								
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User($module, $menu, $keico_username, "Add", $empid);
								else
									Log_User($module, $menu, $keico_username, "Update", $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							} // empty($msg)
						} // $hasil = true
						
						$dt2=$datet2;
						$dt=$datet2;
						$tm=$time2;
					
						$query="DELETE FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$dt2' AND `time`='$tm'"; 
						sql_query($query);
				
						$query=$sql . "('$empid', '$dt', '$tm', '$status2', '0000000', 'E104', '0', '1', '0', '$now', 
								'$keico_username', '$now', '$keico_username', 'c', 'u', '$now', '$now')";
						$hasil=sql_query($query);
						
						if ($hasil){ 
							if(empty($msg)){
								if($aktif == 0)
									Log_User($module, $menu, $keico_username, "Add", $empid);
								else
									Log_User($module, $menu, $keico_username, "Update", $empid);
								
								list($year, $month, $day)=explode("-", $datet);
								
								update_history_sum_daily($empid, $year, $datet);
							} // empty($msg)
						} // $hasil = true
					}
					
					if(empty($msg)){
						echo "<script language='javascript'>window.location='$uri?menu=tbamanualinputsa.php';</script>";
					}
				} // $cek = 1
			}else{
				echo "<script language='javascript'>alert('Cant Process because data has been Locked..');</script>";
			} // $field_lock_pay = 0
		}
	}	
	
	if(empty($time)) $time="00:00";
  	if(empty($datet)) $datet=date("Y-m-d"); 
	if(empty($time2)) $time2="00:00";
  	if(empty($datet2)) $datet2=date("Y-m-d");
?>
<html>
<head>
<title>Attendance -> Manual Input</title>
<?php echo $grabber; ?>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Manual Input</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbamanualinputsa.php" name="frmTAS">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2" id="tblContainer">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Manual Input Information</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr class="data-filter">
        <td width="136" height="25"><strong>Data For</strong></td>
        <td width="310">
        	<select name="data-for" onChange="changeView()" style="width: 95px;">
            <?php
				$dataFors=array("IN", "OUT", "IN & OUT", "BREAK OUT", "BREAK IN", "BREAK OUT & BREAK IN ");
				for($i=0; $i < count($dataFors); $i++){
					$ya=($i == $dataFor)? " selected": "";
					echo "<option value=\"{$i}\"{$ya}>{$dataFors[$i]}</option>";
				}
			?>	
            </select> 
        </td>
        <td width="62" <?php if($empid != "") echo "style=\"display: none;\""; ?>><strong>Data Set</strong></td>
        <td width="365" <?php if($empid != "") echo "style=\"display: none;\"" ;?>>           
        	<select name="data-set" onChange="changeData()" style="width: 135px;">
            <?php
				$dataSets=array("Single Data", "Multiple Data");
				for($i=0; $i < count($dataSets); $i++){
					$ya=($i == $dataSet)? " selected": "";
					echo "<option value=\"{$i}\"{$ya}>{$dataSets[$i]}</option>";
				}
			?>	
            </select>
        </td>
      </tr>
      <tr class="data-set">
        <td width="136" height="25"><strong>Employee ID</strong></td>
    	<td width="310" colspan="2" >
			<?php
                if(strtolower($keico_username) != "everyone"){
            ?>
            <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
            <?php 
                $query="select * from `tbarawdata` where `empid`='$empid' and `datet` = '$datet' and `time` = '$time'";
                $mysql=sql_query($query);
                $r=sql_fetch_array($mysql);	
                if($r["approved"] == '' || $r["approved"] == ' '){
            ?>    
                <input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
            <?php
                }
            ?>
    		<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			<?php
                }else{
            ?>
            <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
            <?php
                }
            ?>
    	</td>
      </tr>
      <tr class="data-set">
        <td height="25"><strong>Full Name</strong></td>
        <td colspan="3"><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF"></td>
      </tr>
      <tr class="data-for">
        <td></td>
      </tr>
      <tr class="data-for">
        <td></td>
      </tr>
      <tr class="data-for">
        <td></td>
      </tr>
      <tr>
        <td height="5"></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden;">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
	<tr>
	  <td height="30" class="title_in_box2"></td>
	</tr>
	<tr>
	  <td height="5"></td>
	</tr>
	<tr>
	  <td>
      <?php
          $query="SELECT * FROM `tbarawdata` where `empid` = '" . getMyCookies("empid") . "' AND `datet`='" . getMyCookies("datet") . "' AND
                 `time='" . getMyCookies("time") . "' AND `fk`='" . getMyCookies("fk") . "'";
          $mysql=sql_query($query);
          $r=sql_fetch_array($mysql);
          if($r["approved"] == '' || $r["approved"] == ' '){
      ?>
      <input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
      <?php
        }
      ?>
	  <input type="submit" name="reload" value="Reload" class="button_other">
	  <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistmanualinputsa.php'" class="button_delete">
	  <span style="color:#F00000;font-weight:bold">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	  <br /><br />
	  &nbsp;&nbsp;&nbsp;
      * = Required</span>
	  </td>
	</tr>
	<tr>
	  <td height="5"></td>
	</tr>
  </table>
  </div>
  
  <div id="list-multiple"></div>
</div>
<script>
	var dataFor=$("select[name='data-for']").val();	
	var dataSet=$("select[name='data-set']").val();	
	
	$(function() {
		$( "#time" ).timepicker();
		$( "#time2" ).timepicker();
		
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#datet" ).mask( "9999-99-99", {placeholder: "_"} );
		
		$( "#datet2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#datet2" ).mask( "9999-99-99", {placeholder: "_"} );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function tanyasave(){
		var rtgl= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var rtime= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		
		var dataFor=$("select[name='data-for']").val();	
		var dataSet=$("select[name='data-set']").val();	
		var msg="";
		var err=0;
		
		if(dataSet == 0){
			var id=$("#empid").val().replace(" ","");
			if(id == "") msg+="  - Employee Id empty.\n";
		}
		
		if(dataFor == 0){		
			var date=$("#datet").val().replace(" ","");
			var time=$("#time").val().replace(" ","");
			
			if(date == ""){
				msg+="  - Date In empty.\n";
			} else {
				var M= date.match(rtgl);
				if(!M) msg+="  - Date in not valid.\n";
			}
			
			if(time == ""){
				msg+="  - Time In empty.\n";
			} else {
				var M= time.match(rtime);
				if(!M) msg+="  - Time in not valid.\n"; 
			}
			
			if(msg != ""){
				alert('Error:\n' + msg);	
				err=1;
			}
		} else if(dataFor == 1){
			var date2=$("#datet2").val().replace(" ","");
			var time2=$("#time2").val().replace(" ","");
			
			if(date2 == ""){
				msg+="  - Date Out empty.\n";
			} else {
				var M= date2.match(rtgl);
				if(!M) msg+="  - Date out not valid.\n";
			}
			
			if(time2 == ""){
				msg+="  - Time Out empty.\n";
			} else {
				var M= time2.match(rtime);
				if(!M) msg+="  - Time in not valid.\n"; 
			}
			
			if(msg != ""){
				alert('Error:\n' + msg);	
				err=1;
			}
		}  else if(dataFor == 2){		
			var date=$("#datet").val().replace(" ","");
			var time=$("#time").val().replace(" ","");
			var date2=$("#datet2").val().replace(" ","");
			var time2=$("#time2").val().replace(" ","");
			
			if(date == ""){
				msg+="  - Date In empty.\n";
			} else {
				var M= date.match(rtgl);
				if(!M) msg+="  - Date in not valid.\n";
			}
			
			if(date2 == ""){
				msg+="  - Date Out empty.\n";
			} else {
				var M= date2.match(rtgl);
				if(!M) msg+="  - Date out not valid.\n";
			}
			
			if(time == ""){
				msg+="  - Time In empty.\n";
			} else {
				var M= time.match(rtime);
				if(!M) msg+="  - Time in not valid.\n";
			}
			
			if(time2 == ""){
				msg+="  - Time Out empty.\n";
			} else {
				var M= time2.match(rtime);
				if(!M) msg+="Time out not valid.\n";
			}
			
			if(msg != ""){				
				alert('Error:\n' + msg);	
				err=1;
			}
		}
		
		if(err == 1) return false;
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
	}

	buttonClicked=false;
	function myOpenWindow() {
		myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbamanualinputmuchtsa.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
	}

	function cekValue(){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		
		var hour1="";
		var hour2="";
		
		if($("#time").length > 0) hour1=document.getElementById("time").value;
		
		if($("#time2").length > 0) hour2= document.getElementById("time2").value;
		
		HH1=""; MM1=""; HH2=""; MM2="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		if(hour2.replace(" ","") == "") hour2="00:00";
		
		var search1=hour1.search(":");
		var search2=hour2.search(":");
		
		if(search1 != -1){
			var times1=hour1.split(":");
			HH1=times1[0];
			MM1=times1[1];
			
			if(HH1.length==0) HH1="00";
			if(HH1.length==1) HH1="0"+HH1;
			if(MM1.length==0) MM1="00";
			if(MM1.length==1) MM1="0"+MM1;
			
			if(parseFloat(HH1) > 23) HH1="23";
			if(parseFloat(HH1) < 1) HH1="00";
			if(parseFloat(MM1) > 59) MM1="59";
			if(parseFloat(MM1) < 1) MM1="00";
		}else{
			HH1="00";
			if(parseFloat(hour1) > 59){MM1="59";}
			else if(parseFloat(hour1) < 1) {MM1="00";}
			else{MM1=parseFloat(hour1);}
			
			var minute1=parseFloat(MM1)+'';
			if(minute1.length == 1) MM1="0"+parseInt(MM1);
		}
		
		if(search2 != -1){
			var times2=hour2.split(":");
			HH2=times2[0];
			MM2=times2[1];
			
			if(HH2.length==0) HH2="00";
			if(HH2.length==1) HH2="0"+HH2;
			if(MM2.length==0) MM2="00";
			if(MM2.length==1) MM2="0"+MM2;
			
			if(parseInt(HH2) > 23) HH2="23";
			//if(parseInt(HH2) < 1) HH2="00";		
			if(parseInt(MM2) > 59) MM2="59";
			if(parseInt(MM2) < 1) MM2="00";
		}else{
			HH2="00";
			if(parseFloat(hour2) > 59){MM2="59";}
			else if(parseFloat(hour2) < 1) {MM2="00";}
			else{MM2=parseFloat(hour2);}
			
			var minute2=parseFloat(MM2) + '';
			if(minute2.length == 1) MM2="0" + parseInt(MM2);
		}
		
		if($("#time").length > 0) document.getElementById("time").value=HH1+":"+MM1;
		if($("#time2").length > 0) document.getElementById("time2").value=HH2+":"+MM2;
	}
	
	function changeView(){
		var dataFor=$("select[name='data-for']").val();	
		
		var datet='<?php echo $datet; ?>';	
		var datet2='<?php echo $datet2; ?>';
		var datet3='<?php echo $datet3; ?>';	
		var time='<?php echo $time; ?>';
		var time2='<?php echo $time2; ?>';		
		
		var data={"dataFor" : dataFor, "set" : 2, "datet" : datet, 
				  "datet2" : datet2, "time" : time, "time2" : time2,
				  "datet3" : datet3};
		
		$("#tblContainer tr.data-for").remove();
		
		$.ajax({
			url: "app/attendance/template-form-manual.php",
			data: data,
			type: "POST",
			success: function(data){
				$("#tblContainer").append(data);
			}
		});
	}
	
	function changeData(){
		var dataSet=$("select[name='data-set']").val();	
		
		var datet='<?php echo $datet; ?>';	
		var datet2='<?php echo $datet2; ?>';
		var datet3='<?php echo $datet3; ?>';	
		var time='<?php echo $time; ?>';
		var time2='<?php echo $time2; ?>';		
		
		var data={"dataSet" : dataSet, "set" : 1, "datet" : datet, 
				  "datet2" : datet2, "time" : time, "time2" : time2,
				  "datet3" : datet3};
		
		$("#list-multiple").html("");
		$("#tblContainer tr.data-set").remove();
		
		$.ajax({
			url: "app/attendance/template-form-manual.php",
			data: data,
			type: "POST",
			success: function(data){
				$("#tblContainer").append(data);
				changeView();
			}
		});
		
		if(dataSet == 1){		
			var data={"dataSet" : dataSet, "set" : 3};
			
			$.ajax({
				url: "app/attendance/template-form-manual.php",
				data: data,
				type: "POST",
				success: function(data){
					$("#list-multiple").html(data);
				}
			});
		}
	}
	
	function createCookie(name, value) {
		var expires;
		var date = new Date();
		date.setTime(date.getTime() + (1 * 24 * 60 * 60 * 1000));
		expires = "; expires=" + date.toGMTString();
		document.cookie = encodeURIComponent(name) + "=" + encodeURIComponent(value) + expires + "; path=/";
	}
	
	changeData();
	
	//createCookie("dataFor", dataFor);
	//createCookie("dataSet", dataSet);
</script>
<?php printListEmp("frmTAS");?>
</form>
</body>
</html>
