<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
  	getSystem();
	
	$valuemenu="tbashiftschedulea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Shift Schedule";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ((strtolower($_GET['action'])=='selectuser1') or (strtolower($_GET['action'])=='selectuser2')){		
		if ($_GET['action']=='selectuser2') {
			$groupid = $_GET['groupid'];
			$datet = $_GET['datet'];
			$from_years=substr($_GET['datet'],0,4)+0;
			$from_month=substr($_GET['datet'],5,2)+0;
			$schtype=$_GET['schtype'];
		}else{
			$schtype=$_POST['schtype'];
			$groupid = $_POST['selectgroupid'];
			setMyCookies("selectgroup",$groupid);
			$from_years =$_POST["from_years"];
			$from_month =$_POST["from_month"];
			$from_date= "01";
			$datet=date("Y-m-d",mktime(0,0,0,(int)$_POST['from_month'],(int)$from_date,(int)$_POST['from_years']));
		}//endif	
		
		$sqlquery="SELECT * FROM `tbashfscha` WHERE groupid='$groupid' and datet='$datet' and `schtype`='$schtype' ORDER BY `datet` DESC";		
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		
		$schtype=$data['schtype'];
		$datet = $data['datet'];		
		$datet_year=substr($datet,0,4);
		$datet_month=substr($datet,5,2);		
		$flagcopy=($data['flagcopy']=="1"?"checked":"");
		$monthflag=$data['monthflag'];
		//shift1
		for ($s=1;$s<=32;$s++) {
			$d= sprintf("%02d", $s); //selalu 2 digit 
			$posisi=strpos($data["d_$d"],'/');
			$shift[$s]=substr($data["d_$d"],0,$posisi);
			$batas[$s]=$posisi;
		
		}//end for			
		
		//shift2
		for ($s=1;$s<=32;$s++) {
			$d= sprintf("%02d", $s); //selalu 2 digit 
			$posisi=strpos($data["d_$d"],'}');	
			$posisi=$posisi-$batas[$s];
			$shiftsatu[$s]=substr($data["d_$d"],$batas[$s]+1,$posisi-1);	
		}//end for
		
		//shift3
		for ($s=1;$s<=32;$s++) {
			$d= sprintf("%02d", $s); //selalu 2 digit 
			$posisi=strpos($data["d_$d"],'}');
			$shiftdua[$s]=substr($data["d_$d"],$posisi+1,$posisi);
		}//end for
		
		$updateid=$data['updateid'];
		$keico_username=$data['username'];
	}else{		
		$groupid=$_POST['groupid'];
		$from_years =$_POST["from_years"];
		$from_month =$_POST["from_month"];
		$from_date= "01";
		$datet=date("Y-m-d",mktime(0,0,0,(int)$_POST['from_month'],(int)$from_date,(int)$_POST['from_years']));
		$schtype=$_POST['schtype'];	
		$updateid=$_POST['now()'];
		$flagcopy=($_POST['flagcopy']=="on"?"1":"0");
		if ($flagcopy=="1"){
			$datet2=date("Y-m-d",mktime(0,0,0,(int)$_POST['from_month2'],(int)$from_date,(int)$_POST['from_years2']));
		}
		
		$shift=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftsatu=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftdua=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		
		//shift1
		for ($s=1;$s<=32;$s++) {
			$shift[$s]=$_POST['shift'.$s];			
		}//end for	
		
		//shift2
		for ($s=1;$s<=32;$s++) {
			$shiftsatu[$s]=$_POST['shiftsatu'.$s];	
		}//end for
		
		//shift3
		for ($s=1;$s<=32;$s++) {
			$shiftdua[$s]=$_POST['shiftdua'.$s];		
		}//end for
	}//endif

	
	if($_GET['del']!="" and $_GET['del']!="0"){
		$groupid =  getMyCookies("selectgroup");
		$numUs = $_GET['del'];

		for($i=1;$i<=$numUs;$i++){
			$chkemp[$i] = $_POST['chkemp'.$i];
			if($chkemp[$i]=="on"){
				$emp = $_POST['emp'.$i];
				$sqlquery = sql_query("UPDATE `tbempinfa` SET `groupid` = 'Staff' where `empid` = '".$emp."'");
			}
			$chkemp[$i] = "";
		}
	}
	
	if (empty($from_years)) $from_years = date("Y");
	if (empty($from_month)) $from_month = date("m");
	if (empty($from_years2)) $from_years2 = date("Y");
	if (empty($from_month2)) $from_month2 = date("m");
	
	if ($_POST['clear']) { 
		clear();
	}else if ($_POST['save']) {
		$countchkemp=count($_POST['chkemp']);
		/*
		for($t=1;$t<=$countchkemp;$t++){
			$emp=$_POST['chkemp'][$t];
			save();
		}*/
		save();
	}
	else if ($_POST['delete']){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}
	else if ($_POST["import"]){ import();}
	else if ($_POST['export']) {
		$myfile="common/bin/Import Schedule HRMS.xls";
		echo "<script>window.open('$myfile', '_blank');</script>";
	}
	
	//load shift untuk di simpan sebagai variable
	$sqlquery="SELECT DISTINCT(`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by `shiftworkname` asc";			
			
	
	$Rquery=sql_query($sqlquery);
	$cntshift = 1;
	$tblshift[$cntshift]="OFF";
	$tblshiftsatu[$cntshift] = "OFF";
	$tblshiftdua[$cntshift] = "OFF";
	
	while($data=sql_fetch_array($Rquery)){ 
		$cntshift += 1;
		$tblshift[$cntshift] = $data["shiftworkname"];
		$tblshiftsatu[$cntshift] = $data["shiftworkname"];
		$tblshiftdua[$cntshift] = $data["shiftworkname"];
	}//end while
	
			
	function copydata(){
		global $msg;global $groupid;global $datet;global $schtype;global $updateid;global $keico_username;global $month;
		global $shift;global $shiftsatu;global $shiftdua;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	    global $menu; global $flagcopy;  global $datet2; global $idx; global $t; global $module;
		global $shift_x; global $shiftsatu_x; global $shiftdua_x;	global $datashift; global $datashift1;	global $datashift2;
		
		
		$datashift="";
		$idx=0;
		//baca dulu ya ke tabel
		
		for ($i=1; $i<=31;$i++){
			if ($shift[$i]<>"" || $shiftsatu[$i]<>"" || $shiftdua[$i]<>""){				
				$idx++;
				$datashift.=$shift[$i]."^_^";
				$datashift1.=$shiftsatu[$i]."^_^";
				$datashift2.=$shiftdua[$i]."^_^";
			}
		}
		
		//udah dapat baru di explode ya		
		$t=0;
		$expshift=explode("^_^",$datashift);
		$expshift1=explode("^_^",$datashift1);
		$expshift2=explode("^_^",$datashift2);
		for ($i=0; $i<=$idx;$i++){	
			$t++;
			$shift[$i+1]=$expshift[$i];		
			$shiftsatu[$i+1]=$expshift1[$i];
			$shiftdua[$i+1]=$expshift2[$i];

			$shift_x[$i+1]=$expshift[$i];			
			$shiftsatu_x[$i+1]=$expshift1[$i];
			$shiftdua_x[$i+1]=$expshift2[$i];
		}			
		$idx++;			
	}
	function save() {
		global $msg;global $groupid;global $datet;global $schtype;global $updateid;global $keico_username;global $month;
		global $shift;global $shiftsatu;global $shiftdua;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	    global $menu; global $flagcopy; global $datashift; global $datet2; global $idx; global $t; global $hasil;
		global $shift_x; global $shiftsatu_x; global $shiftdua_x; global $new; global $num_of_days; global $monthflag;
		global $datashift; global $datashift1;	global $datashift2; global $module; global $years; global $aktif;
		global $emp;
		
		if($emp<>""){
			$S="UPDATE `tbempinfa` SET `groupid`='$groupid' WHERE `empid`='$emp'";
			sql_query($S);
		}
		
		$monthflag="";
		$datashift="";
		$datashift1="";
		$datashift2="";
		
		$datepicker=$datet;
		if ($flagcopy=="1"){
			copydata();

			$monthflag=$datet;
			$date1 = new DateTime($datet);
			$date2 = new DateTime($datet2);
			$interval = date_diff($date1, $date2);
			
			$month=$interval->format('%m');
			$year=$interval->format('%y');
			$days=$interval->format('%d');
			
			if ($month==0 && $years==0 && $days<>0){
				$jcount=1;
			}else{				
				$years=$year * 12;			
				$jcount=($years+$month);
			}
				
				save_data($datepicker);
				/*$idx=1;	
				$new=1;	
				$awal=$int;	
			}*///end for
			
		}else{
			save_data($datepicker);
		}
		
		if ($hasil){
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $groupid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", $groupid." | ".$datet);
				}
				
				$msg="Save process success..";					
				echo "<script language=\"javascript\">alert('Save process success..')</script>";
			}
		}else{ 
			if(empty($msg)) $msg="Save process fail.."; echo "<script language=\"javascript\">alert('Save process fail..');</script>";
		}
	}//endif function			
	
	function save_data($datet){
		global $msg;global $groupid;global $schtype;global $updateid;global $keico_username;global $month;
		global $shift;global $shiftsatu;global $shiftdua;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	    global $menu; global $flagcopy; global $datashift; global $datet2; global $idx; global $t; global $hasil;
		global $datashift; global $datashift1;	global $datashift2; global $t; global $num_of_days;global $monthflag;
        global $aktif;
		
		$sqlquery="SELECT * FROM `tbashfscha` WHERE groupid='$groupid' and datet='$datet'"; 
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);
		if ($Rfetch){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c") $authorized=1; else $authorized=0; 
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$sqlquery="UPDATE `tbashfscha` SET schtype = '$schtype'";
				
				for ($i=1; $i<=31;$i++){
					$d= sprintf("%02d", $i);
					$sqlquery=$sqlquery .", d_$d='".$shift[$i].'/'.$shiftsatu[$i].'}'.$shiftdua[$i]."'";
				}		  
					
				$sqlquery=$sqlquery ." ". ",username='$keico_username',updateid=NOW(),`flagcopy`='$flagcopy',`monthflag`='$monthflag',`shift1`='$datashift',`shift2`='$datashift1',`shift3`='$datashift2',`countshift`='$t' where groupid='$groupid' and datet='$datet'";
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
					
				echo "<script language=\"javascript\">alert('Save process fail.. You don`t have access to update data..');</script>";
			}
		}else{		   
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c") $authorized=1; else $authorized=0;
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="INSERT INTO `tbashfscha` (`groupid`,`datet`,`schtype`";
															  
				for ($i=1;$i<=31;$i++){
					$days= sprintf("%02d", $i); 
					$sqlquery=$sqlquery . ",`d_$days`";
				}		
				
				$sqlquery=$sqlquery . ",`updateid`,`username`,`flagcopy`,`monthflag`,`shift1`,`shift2`,`shift3`,`countshift`) VALUES ('$groupid','$datet','$schtype'";
				
				for ($i=1;$i<=31;$i++){			  
					$sqlquery=$sqlquery . ",'".$shift[$i].'/'.$shiftsatu[$i].'}'.$shiftdua[$i]."'";
				}		  
					
				$sqlquery=$sqlquery . ", NOW(),'$keico_username','$flagcopy','$monthflag','$datashift','$datashift1','$datashift2','$t')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
					
				echo "<script language=\"javascript\">alert('Save process fail.. You don`t have access to write data..');</script>";
			}
		}//endif
		//convert_query($sqlquery);exit;
		$hasil=sql_query($sqlquery);	
	}
	
	function delete(){
		global $msg;global $groupid;global $datet;global $schtype;global $updateid;global $keico_username;
		global $month;global $shift;global $shift1;global $menu;global $module;
	  
		$sqlquery = "DELETE FROM `tbashfscha` WHERE `tbashfscha`.`groupid` = '$groupid' and datet='$datet'";
	  
		$hasil=sql_query($sqlquery);  
		if ($hasil){ 
			clear();
			
			$msg="Delete process success..";
			
			Log_User($module, $menu, $keico_username, "Delete", $groupid." | ".$datet);
		}else{ 
			$msg="Delete process fail..";
		}
	}
	
	//***** CLEAR *************************************************************************
	function clear(){
		global $groupid;global $datet;global $schtype;global $month;global $shift;global $shift1;
		global $from_years;global $from_month;global $shiftsatu;global $shiftdua;
	
		$groupid="";$datet="";$schtype="";$month="";$shift=array();$shift1="";$from_years=date("Y");
		$from_month=date("m");$shiftsatu=array();$shiftdua=array();
	}

	//***** Import *************************************************************************
	function import(){
		global $msg;global $groupid;global $schtype;global $updateid;global $keico_username;global $month;
		global $shift;global $shiftsatu;global $shiftdua;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	    global $menu; global $flagcopy; global $datashift; global $datet2; global $idx; global $t; global $hasil;
		global $datashift; global $datashift1;	global $datashift2; global $t; global $num_of_days;global $monthflag;
        global $aktif;
				
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
	
		$yes=0;
		$no=0;
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			echo "row: ".$highestRow."<br/>";	
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
			
				$query="";
				$hal="Import Data Scedule";		
				
				for ($j=0;$j<=1;$j++){
					switch ($j) {
						case 0://Scedule name 
							$groupid=trim($value[$j]); 
							echo $groupid."<br/>";
							break;
						case 1:	//tahun
							echo "1 : ".$value[$j]."<br/>";
							$datet=formatDate($value[$j]);
							echo "2 : ".$datet."<br/>";
							break;									
						default: 
							break;									
					}
				}
				
				for ($j=2;$j<=32;$j++){
					$value[$j]=trim($value[$j]); 
					
					for ($tj=1;$tj<=$cntshift;$tj++) {
						$ya=(strtolower($tblshift[$tj]) == strtolower($value[$j]))?"selected":"";
						$value[$j]=$ya;							
						break;					
					} 
				}
				
				if(!empty($value[0])){
							
					$query="SELECT * FROM `tbashfscha` WHERE groupid='$groupid' and datet='$datet'"; 
					$sql=@sql_query($query);
					$r=@sql_fetch_array($sql);
					
					if(!$r){						
						$query="INSERT INTO `tbashfscha` (`groupid`,`datet`";
						for ($i=1;$i<=31;$i++){
							$days= sprintf("%02d", $i); 
							$query=$query . ",`d_$days`";
						}		
						$query=$query . ",`updateid`,`username`,`flagcopy`,`schtype`) VALUES ('$groupid','$datet'";
						for ($j=2;$j<=32;$j++){			  
							$query=$query . ",'".$value[$j].'/}'."'";
						}		  
						$query=$query . ",NOW(),'$keico_username','0','')";//'" .NOW()."'
										
						//echo $query."<br/>";exit;
						$hasil = @sql_query($query);
					}else{
						$query="UPDATE `tbashfscha` SET `username`='$keico_username'";
						
						$j=2;
						for ($i=1; $i<=31;$i++){
							$days= sprintf("%02d", $i);
							$query=$query . ", d_$days='".$value[$j]."'";
							$j=$j+1;
						}	
						
						$query=$query . ",`updateid`=NOW(),`flagcopy`='0',`schtype`='' where `groupid`='$groupid' and `datet`='$datet'";
						
						//echo $query."<br/>";exit;
						$hasil = @sql_query($query); 
					}
					if ($hasil){
						$yes++;
					}else{
						$no++;
					}					
					
				} //jika isi excell tidak kosong 
			}//end for 
			$prc=1;	
			
			if ($prc==1){
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbashiftschedulea.php'>Click Me</a> if you want go to page ''Import Scedule (Shift Scedule)'' again.. <br/>";
				echo $msg."<br/>";
				Log_User("-----", $hal, "-----");
			}
		}
	} //end func import
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}

?>
<html>
<head>
<title>Attendance -> Shift Shedule</title>
<?php echo $grabber; ?>
<script type="text/javascript" language="javascript">
function tanyadel(){
  	var groupid=document.getElementById("groupid").value.replace(" ","");
  
  	if (groupid!=""){
    	if(confirm("Do yo want delete data ?")){
     		return true;
    	}else{
  			alert('Group ID empty..');
      		return false;
    	}
  	}else{
  		alert('Group ID empty..');
    	return false;
  	}
}
	
function tanyasave(){
  	var groupid=document.getElementById("groupid").value.replace(" ","");
  
  	if (groupid!=""){
    	if(confirm("Do yo want to save data ?")){
      		return true;
   	 	}else{
  	  		alert('Group ID empty..');
      		return false;
    	}
  	}else{		
  		alert('Group ID empty..');
    	return false;
  	}
}
$(function()
    {
        $('#link_content').colorbox({opacity:0.3});	
		
		$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
});
</script> 
<style> 
#myScrollTable tbody {
clear: both;

height: 300px;
overflow:auto;
float:right;
width:245px;
border:1px solid #CCC;
}

#myScrollTable2 tbody {
clear: both;

height: 350px;
overflow:auto;
float:right;
width:245px;
border:1px solid #CCC;
}

</style>
</head>

<body>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">
		Shift Schedule
	</div>
		<form method="POST" name="frmSchedule" action="<?php echo $uri; ?>?menu=tbashiftschedulea.php" enctype="multipart/form-data">
			<div style="border:1px solid #CCC; width:102%; overflow:auto; margin-top:20px;">
				<table width="65%" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
							<strong>Shift Schedule Information</strong>
						</td>
						<td rowspan="9">
						<table width="200" height="710" border="0" cellspacing="2" cellpadding="2">
						  <tr style = "background:rgb(17, 107, 141) none repeat; height:35px; text-align:center; color:#FFF;font-weight:bold;">
						    <td height="23">Shift Code</td>
						    <td>Hour In</td>
						    <td>Hour Out</td>
					      </tr>
						  <tr>
						    <td colspan="3" style = "height:10px;">
								<table cellspacing='2' cellpadding='1' border="0" id="myScrollTable" style = "float:right; width:250px; height:300px;">
								<?php
									$s="SELECT DISTINCT(`shiftworkname`), `shiftin`, `shiftout` FROM `tbtshifta` WHERE `shiftworktype`='work' ";
									$q=@sql_query($s);
									while($d=@sql_fetch_array($q)){
								?>
							   <tr >
									<td width="130">
										&nbsp;<?php echo $d['shiftworkname'];?>
									</td>								
									<td width="93">
										&nbsp;<?php echo $d['shiftin'];?>
									</td>
									<td width="70">
										&nbsp;<?php echo $d['shiftout'];?>
									</td>
								</tr>
								<?php
									}
								?>			
							</table>                            
                            </td>
					      </tr>
						  <tr>

						    <td height="24" style = "background:rgb(17, 107, 141) none repeat; height:35px; text-align:center; color:#FFF;font-weight:bold;" colspan="3">Schedule this Mount</td>
					      </tr>
						  <tr>
						    <td colspan="3" style= "width:350px">
							<table cellspacing='1' cellpadding='1' id="myScrollTable2" style = "float:right; width:250px;">
							<?php
								$from_date= "01";
								$datet=date("Y-m-d",mktime(0,0,0,(int)$from_month,(int)$from_date,(int)$from_years));

								$s="SELECT * FROM `tbashfscha` WHERE datet='$datet'"; 
								$q=@sql_query($s);
								while($d=@sql_fetch_array($q)){
								
							?>
							<tr >
								<td width="50px">
									<?php echo $d['groupid'];?>
								</td>								
								<td style="font-size:9px;">
									<?php 
										$dd="";														
										for ($i=1;$i<=31;$i++){
											$dd= sprintf("%02d", $i);
											$dd= $d["d_$dd"];
											
											$sch=str_replace("/}","",$dd);
											$sch=($sch=="")?"-".$sch:$sch;
											if ($i<>31) {
												echo $sch." ";
											} else {
												echo $sch;
											}															
										}
									?>
								</td>
							</tr>
							<?php
								}
							?>			
							</table>	                            
                            </td>
					      </tr>
						  </table>
						
											
						
						</td>

					</tr>
					<tr>
						<td>
							<table>
								<tr>
									<td width="100" height="25">
										<strong>&nbsp;&nbsp; Group ID</strong>
									</td>
									<td>
										<input name="groupid" type="text" id="groupid" value="<?php echo $groupid; ?>">
										<select name="selectgroupid" id="selectgroupid" onChange="frmSchedule.action='<?php echo $uri; ?>?menu=tbashiftschedulea.php&action=selectuser1';frmSchedule.submit();">
											<option value=""></option>
											<?php 
												$sqlquery="SELECT DISTINCT(`groupid`) FROM `tbashfscha` ORDER BY `groupid`";
												$Rquery=sql_query($sqlquery);
												while($data=sql_fetch_array($Rquery)){ 
													$ya=(strtolower($data["groupid"]) == strtolower($groupid))?"selected":""; 
													echo "<option value=\"".$data["groupid"]."\"  $ya> ".$data["groupid"]."</option>";
												} 
											?>
										</select> &nbsp;&nbsp;&nbsp;
										<?php 
										/*if ($groupid<>"") {?>
											<a href='<?php echo $uri;?>?menu=tbaschedulewizard.php?id=<?php echo $groupid;?>' id="link_content">&nbsp;&nbsp;Manage User</a>
										<?php //}?>*/
										
										if($groupid<>""){
										?>
										 <a class='iframe' href="employee.php?menu=tbemplistschempa.php&id=<?php echo $groupid; ?>" title="">
											<img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View Employee">
										</a>
										<?php
										}
										?>
									</td>
								</tr>
								 <tr>
									<td height="25"><strong>&nbsp;&nbsp; Date</strong></td>
									<td><select class="textbox" name="from_month" onChange="frmSchedule.action='<?php echo $uri; ?>?menu=tbashiftschedulea.php&action=selectuser1&groupid=<?php echo $groupid;?>&datet=<?php echo $datet;?>';frmSchedule.submit();">
									  <?php
										for($i=1;$i<=12;$i++){
											$ya=($from_month+0==$i)?"selected":"";
											$namemonth=date("F",mktime(0,0,0,$i+1,0,0));
											$valmonth=(strlen($i)==1)?"0".$i:$i;
											echo "<option value='$valmonth' $ya> $namemonth</option>";
										}
									?>
									</select class="textbox">
									  <select class="textbox" name="from_years" onChange="frmSchedule.action='<?php echo $uri; ?>?menu=tbashiftschedulea.php&action=selectuser1&groupid=<?php echo $groupid;?>&datet=<?php echo $datet;?>';frmSchedule.submit();">
										<?php
										for ($i=2000;$i<=date("Y");$i++){
											$ya=($from_years==$i)?"selected":"";
											echo "<option value='$i' $ya> $i</option>";
										}
									?>
									  </select class="textbox">
									  &nbsp;&nbsp;&nbsp;<?php if ($flagcopy=="checked1") echo "The data schedule from month ".$monthflag;?></td>
								  </tr>
								   <tr>
										<td height="25">&nbsp;</td>
										<td><input type="hidden" name="flagcopy" id="flagcopy"  <?php echo $flagcopy;?>>
										  <span id="result_box" style = "display:none;">The next shift will read from this setting(Roster)</span>
										  <select class="textbox" name="from_month2" style="visibility:hidden">
											<?php
											for($i=1;$i<=12;$i++){
												$ya=($from_month2+0==$i)?"selected":"";
												$namemonth=date("F",mktime(0,0,0,$i+1,0,0));
												$valmonth=(strlen($i)==1)?"0".$i:$i;
												echo "<option value='$valmonth' $ya> $namemonth</option>";
											}
										?>
										  </select class="textbox">
										  <select class="textbox" name="from_years2" style="visibility:hidden" >
											<?php
											for ($i=2000;$i<=2037;$i++){
												$ya=($from_years2==$i)?"selected":"";
												echo "<option value='$i' $ya> $i</option>";
											}
										?>
										  </select class="textbox"></td>
									  </tr>
							</table>
						</td>

						<td style="border:solid 1px #ccc">
							<table border="0" style="width:100%; height:30px;" cellspacing="0" cellpadding="0">
									<tr>
										<td style="color:#FFF;background:#116B8D;border:1px solid #CCC;width:50px; text-align:center;"><strong>Action</strong></td>
										<td style="color:#FFF;background:#116B8D;border:1px solid #CCC;width:100px;"><strong>&nbsp;Employee ID</strong> </td>
										<td style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>&nbsp;Employee Name</strong></td>
									</tr>
							</table>
							<div style="height:80px; overflow:auto; width:100%; border:0px solid #CCC;">
								<table style="width:100%;" border="0">
									<?php
										$S="SELECT * FROM `tbempinfa` where groupid='$groupid'";
										$Q=sql_query($S);
										$n=0;
										
										while($D=sql_fetch_array($Q)){
											$n++;
											$empid=$D['empid'];
											$fullname=$D['firstname']." ".$D['midname']." ".$D['lastname'];
											
											if($n%2==0){
												$bgcolor="#ccc";
											}else{
												$bgcolor="#e0e0e0";
											}
											
											if(strtolower($groupid)==strtolower($D['groupid'])){
												$ya="checked='checked'";
											}else{
												$ya="";
											}
											
									?>
										<tr>
											<td width="46" align="center"><input type="checkbox" name="chkemp<?php echo $n;?>" <?php if($chkemp[$n]=="on"){echo "checked";}else{echo "unchecked";}?>/></td>
											<td width="96">&nbsp;<input type="text" value ="<?php echo $empid;?>" name = "emp<?php echo $n;?>" style = "border:0px;width:90px;" readonly/></td>
											<td width="">&nbsp;<?php echo $fullname;?></td>
										</tr>
									<?php
										}
									?>
									
								</table>
								<input type="hidden" value="<?php echo $n;?>" name = "numUs"/>
							</div>
						</td>
					</tr>
	<tr>
		<td height="2" colspan="2">
		  
		  <?php
		if($n != 0){
		?>
		  <input type="submit" name="del" id="del" class="button_delete" value="DELETE" onClick="frmSchedule.action='<?php echo $uri; ?>?menu=tbashiftschedulea.php&del=<?php echo $n;?>';frmSchedule.submit();" style = "float:right;"><strong style = "float:right;">Total Employee <?php echo $n;?></strong>
		  <?php 
		}else{
			echo "<br>";
			echo "<br>";
		}
		?>
		  
	    </td>
		</tr>

	<tr>
		<td colspan="2">
			<table width="90%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;" bordercolor='#33CCCC'>			
				<tr>
					<td>
						<?php			
							if(isset($prm) and $prm > 0) {$m=$prm+$chm; }     
							$m= $from_month;      // Finds today's date
							$y= $from_years;     // Finds today's year	
							$no_of_days = date('t',mktime(0,0,0,$m,1,$y)); // This is to calculate number of days in a month			
							$mn=date('M',mktime(0,0,0,$m,1,$y)); // Month is calculated to display at the top of the calendar				
							$yn=date('Y',mktime(0,0,0,$m,1,$y)); // Year is calculated to display at the top of the calendar			
							$month=$mn ." ". $yn;  //definisi bulan dan tahun berjalan             
							$j= date('w',mktime(0,0,0,$m,1,$y)); // This will calculate the week day of the first day of the month
								 
							for($k=1; $k<=$j; $k++){ // Adjustment of date starting
								$adj .="<td>&nbsp;</td>";
							}			  
							/// end for	- Starting of top line showing name of the days of the week	
						?>
						<!-- <table cellspacing='1' cellpadding='1' align='center' width='983' border='0' bgcolor="#F3F3F3"> -->
							<tr bgcolor='#116B8D'>
								<td colspan='8' align='center' height='28' style="font-size:12px;">
									<strong style="color:white;"><?php echo $mn." ".$yn;?></strong>
								</td>
							</tr>
							<tr>
								<td height="2" colspan="2"></td>
							</tr>
							<tr bgcolor='#116B8D'>
								<td height="25" align='center' style="font-size:12px;"><strong style="color:white;">Sun</strong></td>
								<td align='center' style="font-size:12px;"><strong style="color:white;">Mon</strong></td>
								<td align='center' style="font-size:12px;"><strong style="color:white;">Tue</strong></td>
								<td align='center' style="font-size:12px;"><strong style="color:white;">Wed</strong></td>
								<td align='center' style="font-size:12px;"><strong style="color:white;">Thu</strong></td>
								<td align='center' style="font-size:12px;"><strong style="color:white;">Fri</strong></td>
								<td align='center' style="font-size:12px;"><strong style="color:white;">Sat</strong></td>
							</tr>
							<?php				  			  
								// End of the top line showing name of the days of the week - Starting of the days//

								$n=0;
								for($i=1;$i<=$no_of_days;$i++){	
									$day2= sprintf("%02d", $i);	
									$tahun = strtotime( $mn . " " .$day2. " " .$yn );
									$myDate = date( 'y-m-d', $tahun );
									$nameday=substr(strftime("%a", $tahun),0,3);
									$n++;
									
									//shift yang pertama
									if (strtolower($nameday)=="sat" || strtolower($nameday)=="sun" || strtolower($nameday)=="min" 
										|| strtolower($nameday)=="sab") {		
										echo $adj."<td bgcolor='#F3F3F3' cellspan=4 align='center' height='20' style='line-height:25px;'>";
										$color="color:#000000;";			
									} else { 	
										echo $adj."<td bgcolor='#CCCCCC' align='center' height='20' style='line-height:25px;'>";
										$color="";		
									}		
									
									echo "<div style='float:left; width:30px; $color'>$day2</div>"; 
									echo "<div style='float:left;'>"; 
									echo "<select name='shift$i'>";
									echo "<option value=''>-</option>";	
									
									//load shift
									for ($tj=1;$tj<=$cntshift;$tj++) {
										$ya=(strtolower($tblshift[$tj]) == strtolower($shift[$i]))?"selected":"";
										echo "<option value='$tblshift[$tj]' $ya style='width:90px;'> $tblshift[$tj]</option>";
									} //end if
									
									echo "</select>"; //tutup select yang pertama		
									echo "</div>";
									echo "<div style='clear:both'></div>";
												   
									$adj='';
									$j ++;
								   
									if($j==7){echo "</tr><tr>"; $j=0;}
								}//end for

								$sisakolom=7 - $j;

								if($j > 0){
									for($i=0; $i < $sisakolom; $i++){
										echo "<td>&nbsp;</td>";
									}
									
									echo "</tr>";
								}
							?>
						<!-- </table> -->
					</td>
				<tr>
			</table>
		</td>					
		</tr>
	  
	<tr>
	<td colspan="2" height="10"></td>					
		</tr>
	<tr>
		<td colspan="2">
			<?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
			<?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
			<input type="submit" name="save" id="save" class="button_add" value="Save" <?php echo $dis; ?>  onClick="return tanyasave();">
			<input type="submit" name="delete" id="delete" class="button_delete" value="Delete" <?php echo $del; ?>  onClick="return tanyadel();">
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   
		</td>
		
		</tr>

	<tr>
		<td height="5" colspan="2"></td>					
		</tr>
  
	<tr>
		<td colspan="2">
			<table width="93%" border="1" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Data Scedule From MS. Excel</strong>
					</td>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
					</td>
				</tr>
				<tr > 
					
					<td width="30%" height="60" valign="center">
						<input style="width:550px" type="file" name="files" id="files" >
					</td>					
					<td>
						<input type="submit" name="import" id="import" class="button_add" value="Import" />
						<!--<input type="submit" name="export" id="export" class="button_other" value="Export"/>-->
						<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
					</td>
					</tr>
			</table>
		</td>
					
				  </tr>

	<tr>
		<td colspan="2" height="10"></td>
		</tr>
</table>



</div>


</form>
</body>
</html>
