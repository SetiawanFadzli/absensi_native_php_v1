<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbalistlatepermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Late Permit";
	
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
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");
		
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){		
		$empid=$_POST['empid'];	
		$datepicker=$_POST['datepicker'];
		$during=($_POST['during']);
		$hour_out=$_POST['hour_out'];
		$descr=$_POST['descr'];
		$passaway=($_POST['passaway']=="on")?"c":"u";	
		$approved=$_POST['approved'];
	}else{
		$query="select * from `tbalatepermita` where `noletter` = '$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$empid=$r['empid'];	
		$datepicker=$r['datet'];
		$during=($r['during']);
		$descr=$r['descr'];
		$passaway=$r['passaway'];	
		$approved=$r['approved'];
		$msgs="";
		
		if ($approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
	}
	
	if($_POST["save"]){save();}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $passaway;global $updateid;global $username;
		global $during;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $menu;
		global $now;global $keico_username; global $approved; global $uri; global $module;
		
		if(getMyCookies("nolettercookies")!=""){
			if($arrmenuupd[$fndmenu]=="c"){
				$query="SELECT * FROM `tbalatepermita` where `noletter` = '" . getMyCookies("nolettercookies") . "'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);	
				$authorized=($r["acc"] == $keico_username)? 1: 0;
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
				if($arrmenuwrt[$fndmenu]=="c"){
					$authorized=1;
				}else{
					$authorized=0;
				}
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
		}
	  
	  	if($cek==1){
			$Rquery="SELECT * FROM `tbalatepermita` WHERE `empid`='$empid' AND `noletter` = '" . getMyCookies("nolettercookies") . "'";
			$mysql=sql_query($Rquery);
			$num=sql_num_rows($mysql);
			
			if($num < 2){
				$Rquery="SELECT * FROM `tbalatepermita` WHERE `empid`='$empid' AND `startdate`='$datepicker' AND ";
				$Rquery.="`during`='$during'";
				$mysql=sql_query($Rquery);
				$row=sql_fetch_array($mysql);
				$num=sql_num_rows($mysql);
				
				if((strtolower($row["noletter"]) == strtolower($noletter)) || (empty($num))){
					$query="delete from `tbalatepermita` where `noletter` = '$noletter'";
					
					sql_query($query);
					
					$query="insert into `tbalatepermita` (`noletter`, `empid`, `datet`, `during`, `descr`, ";
					$query.="`passaway`, `updated`, `username`, `tgl_input`, `date_acc`, `acc`,`approved`,`notapproved`) values ('$noletter', '$empid', '$datepicker', ";
					$query.="'$during', '$descr', '$passaway', '$now', '$keico_username', '$now', '$now', '$keico_username'";
					
					if (strtolower($approved)=='c'){ 
						$query.=",'c' ,'')";
					}else if (strtolower($approved)=='u'){ 
						$query.=",'c','')";
					}else{
						$query.=",'c','')";
					}
				}else{
					$msg="Save process fail.. Data late permite with Employee ID and date and during has been used..";
					echo "
					<script language='javascript'>
					alert('Save process fail.. Data late permite with Employee ID and date and during has been used..');
					</script>";
				}
			}else{
				$msg="Save process fail.. Data late permite with Employee ID and date selected max 2 Data perdate..";
				echo "
				<script language='javascript'>
				alert('Save process fail.. Data late permite with Employee ID and date selected max 2 Data perdate..');
				</script>";
			}
		}
		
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
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbalistlatepermita.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	
	
	if(empty($passaway)) $passaway="c";
	if(empty($during)) $during="00:00";
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
?>
<html>
	<head>
		<title>Attendance -> Late Permit</title>
		<link href="common/style/jquery-ui.1.10.3.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/jquery-ui-timepicker-addon.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/style.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/style_text.css" type="text/css" media="screen" rel="stylesheet" />
	</head>
	<!--FORM===============================================================================================================-->
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Late Permit</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=tbalatepermita.php" name="frmTAS" id="frmTAS">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Late Information</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Employee ID</strong></td>
							<td width="700" >
								<?php
									if(strtolower($keico_username) != "everyone"){	
								?>
										<input name="empid" type="text" id="empid" val-title="Employee ID" class="val-required" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
										<?php 
											if(getMyCookies("nolettercookies")==""){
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
						<tr>
							<td height="25"><strong>Full Name</strong></td>
							<td>
								<input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
							</td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Date</strong></td>
							<td>
								<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" placeholder="YYYY-mm-dd"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Length</strong></td>
							<td>
								<input name="during" type="text" id="during" value="<?php echo $during; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
								HH:MM
								<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Full Time</strong></td>
							<td><input name="passaway" type="checkbox" id="passaway" <?php if(strtolower($passaway) == "c") echo "checked";?>></td>
						</tr>
						<tr>
							<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
							<td><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
						</tr>
						<tr>
							<td height="5"></td>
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
									$query="SELECT * FROM `tbalatepermita` where `noletter` = '" . getMyCookies("nolettercookies") . "'";
									$mysql=sql_query($query);
									$r=sql_fetch_array($mysql);	
									
									if($r["approved"] == '' || $r["approved"] == ' '){
								?>
										<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php
									}
								?>
								<input type="submit" name="reload" value="Reload" class="button_other">
								<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistlatepermita.php'" class="button_delete">
								<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
								<span style="color:#F00000;font-weight:bold"><br /><br />
								&nbsp;&nbsp;&nbsp;* = Require</span>
							</td>
						</tr>
					<tr>
						<td height="5"></td>
					</tr>
					</table>
				</div>
			</div>
			<?php printListEmp("frmTAS");?>
		</form>
<script src="common/script/jquery-2.1.1.min.js" language="javascript"></script>
<script src="common/script/jquery-ui.1.10.3.min.js" language="javascript"></script>
<script src="common/script/jquery-ui-timepicker-addon.js" language="javascript"></script>
<script src="common/script/jquery-ui-sliderAccess.js" language="javascript"></script>
<script src="common/script/jquery-maskinput.js" language="javascript"></script>
<script>
	$(function()
	{
		$('#during').timepicker();
		
		$("#datepicker").datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$("#datepicker").datepicker( "option", "showAnim", "slideDown" );
		
		$("#datepicker").mask('9999-99-99', {placeholder: '_'});
	});
			
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;} else { return validate("frmATS"); }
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
		if(confirm("Are you want to save this data ?!")){
			return cekDate("datepicker");
		}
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
		
	function cekValue(){
		var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
		var hour1=document.getElementById("during").value;
		HH1="";MM1="";
		
		if(hour1.replace(" ","") == "") hour1="00:00";
		
		var search1=hour1.search(":");
		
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
		
		document.getElementById("during").value=HH1+":"+MM1;
	}
</script>
	</body>
	<!--END FORM===============================================================================================================-->
</html>
