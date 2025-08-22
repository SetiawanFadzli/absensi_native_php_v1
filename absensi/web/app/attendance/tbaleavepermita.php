<?php

	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
  	include "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbalistleavepermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Leave Permit";
	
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
	
	$SQL="select `tbsecusernamea`.`grpcompaccessa` from `tbsecusernamea` inner join `tbseccompaccessa` "; //cek apakah bisa approved atau ngga
	$SQL.="on `tbsecusernamea`.`grpcompaccessa` = `tbseccompaccessa`.`grpcompaccessa` where ";
	$SQL.="`tbsecusernamea`.`username` = '$keico_username'";
	
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql);
	$useraccess=$r['grpcompaccessa'];

	if(getMyCookies("nolettercookies")!=""){
		$hals="edit";
		$noletter=getMyCookies("nolettercookies");
	}else{
		$hals="new";
		$noletter=date("YmdHis");		   
	} 
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];

		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$listLeave = "1";
		$empid=$_GET["empid"];	
		$page=1;
	}else{
		// $empid=(getMyCookies("keico_empid")!="")?getMyCookies("keico_empid"):$_POST['empid'];
	}
	
	if(strtolower($_GET["action"])=="selected"){
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$workday=($_POST['workday']=="on")?"c":"u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter']=="on")?"c":"u";
		$descr=$_POST['descr'];
		$approved=$_POST['approved'];
		$flagleave=$_POST['flagleave'];	
		$flagmeal=($_POST['flagmeal']=="on")?"1":"0";
		
	}elseif($_POST["save"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$workday=($_POST['workday']=="on")?"c":"u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter']=="on")?"c":"u";
		$descr=$_POST['descr'];
		$approved=$_POST['approved'];
		$flagleave=$_POST['flagleave'];
		$flagmeal=($_POST['flagmeal']=="on")?"1":"0";
		
		save();
		deducleave();
		
	}else if(strtolower($_GET["action"])=="change"){
		$leaveid=$_POST['select'];
		$empid=$_POST['empid'];
		$name_ex=explode(",",$leaveid);
		$idleave=trim($name_ex[0]);
		$s="select * from `tbtleavea` where `leaveid`='$idleave'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$red=$d['reduceleave'];
		
	}else{
		$noletter=getMyCookies("nolettercookies");
		$query="SELECT * FROM `tbaleavea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$empid=$r['empid'];
		$datepicker=$r['datet'];
		$during=$r['during'];
		$workday=$r['workday'];
		$leaveid=$r['leaveid'];
		$letter=$r['letter'];
		$descr=$r['descr'];
		$approved=$r['approved'];
		$flagleave=$r['flagleave'];
		$flagmeal=$r['flagmeal'];
		$msgs="";
		
		if ($approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
	}
	
	
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	$leavecredit=0; //menampilkan leave credit
	$leavecredit2=0; //menampilkan leave old
	$strsql="select * from `tbempinfa` where `empid`='$empid'";
	$Rquery=sql_query($strsql);
	
	while($data=sql_fetch_array($Rquery)){
		$leavecredit=$data['leavecredits'];
		$leavecredit2=$data['leavecredits2'];
	}		

	function save() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $menu;global $useraccess;global $noletter;
		global $approved; global $uri; global $module; global $flagleave;global $flagmeal;
	
		//leaveprocess("cuti");
	  
		$leaves=@explode(",", $leaveid);
		$query="select * from `tbtleavea` where `leaveid` = '".$leaves[0]."'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$during=($r['maxdays'] < intval($during))?$r['maxdays']:intval($during);  
		}
		  
		if($during == 0){$during=1;}//cari leave	
	
		if(getMyCookies("nolettercookies")!=""){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){			
					$query="SELECT * FROM `tbaleavea` WHERE `noletter`='" . getMyCookies("nolettercookies") . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);	
					$authorized=($r["acc"] == $keico_username)? 1: 0;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
							
				$strsql="select * from `tbtleavea` where `tbtleavea`.leaveid='".substr($r["leaveid"],0,strpos($r["leaveid"],","))."'";	 //kalau ada balikin dulu 		
				$Rquery=sql_query($strsql);
				while($data=sql_fetch_array($Rquery)){		
					if ($data['reduceleave']==1) $bolleave=1; else $bolleave=0;
				}
				
				if ($bolleave==1)decrementleave($r["leaveid"], $r["during"] * (-1), $r["empid"],0);//balikin dulu ya
				
				$sqlquery="UPDATE `tbaleavea` SET `datet`='$datepicker', `during`='$during', `workday`='$workday', `leaveid`='$leaveid', ";
				$sqlquery.="`letter`='$letter', `descr`='$descr', `updateid`='$now', `username`='$keico_username', `empid`='$empid', ";				  
				$sqlquery.="`flagleave`='$flagleave',`flagmeal`='$flagmeal'";				  
				
				if (strtolower($approved)=='c'){ 
					$sqlquery.=", `approved`='$approved', `notapproved`='u', `acc`='$keico_username', `date_acc`='$now'"; 			
					$leavedec=intval($r['during']) - ($during);		
					
					decrementleave($leaveid,$during,$empid,$flagleave);
				}else if (strtolower($approved)=='u'){ 
					$approved='c';
					$sqlquery.=", `approved`='$approved', `notapproved`='', `acc`='$keico_username', `date_acc`='$now'"; 	
				}else{
					$approved='c';
					$sqlquery.=", `approved`='$approved', `notapproved`='', `acc`='$keico_username', `date_acc`='$now'"; 	
				}
				
				$sqlquery.="WHERE `noletter` ='$noletter'"; 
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
				$query="SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND  `noletter`='" . getMyCookies("nolettercookies") . "'";
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				
				if(empty($num)){
					$sqlquery="INSERT INTO `tbaleavea`(`noletter`, `empid`, `datet`, `during`, `workday`, `leaveid`,`letter`, `descr`,  ";
					$sqlquery.="`updateid`, `username`, `flagleave`, `flagmeal`, `approved`, `notapproved`, `acc`, `date_acc`, `tgl_input`) ";
					$sqlquery.="VALUES ('$noletter', '$empid', '$datepicker', '$during', '$workday', '$leaveid', '$letter', '$descr', ";
					$sqlquery.="'$now', '$keico_username', '$flagleave', '$flagmeal',";
					
					if (strtolower($grpcompaccessa)=='admin'){
						$sqlquery.="'c','u','$keico_username', '$now', '$now')";
						decrementleave($leaveid,$during,$empid,$flagleave);	
					}else{
						$sqlquery.="'c','u','$keico_username', '$now', '$now')";
					}
					
					$aktif=0;
				}else{
					$msg="Save process fail.. Data leave with Employee ID and date selected has been used..";	
					echo "<script language='javascript'>alert('Save process fail.. Data leave with Employee ID and date selected has been used..');</script>";
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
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
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistleavepermita.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}   
	}
	
	function decrementleave($leaveid,$during,$empid,$flagleave){
		global $bolleave;	
		
		//echo $flagleave;exit;
		$leaveid=substr($leaveid,0,strlen($leaveid)-strlen(strstr($leaveid,",")));		
		$strsql="select * from `tbtleavea` where `tbtleavea`.`leaveid`='$leaveid'";
		$Rquery=sql_query($strsql);
		
		while($data=sql_fetch_array($Rquery)){		
			if ($data['reduceleave']==1){
				$bolleave=1;
			}else{ $bolleave=0;}
		}
		
		if ($bolleave==1){ //baru edit deh leave credit di employee	
			$strsql="select * from `tbempinfa` where `tbempinfa`.`empid`='$empid'";
			$Rquery=sql_query($strsql);		
			if ($flagleave==1) {
				while($data=sql_fetch_array($Rquery)){
					$hasil=$data["leavecredits"]-$during;
					$strsql="update `tbempinfa` set `tbempinfa`.`leavecredits`='$hasil'
					where `tbempinfa`.`empid`='$empid'";
					$hasil=sql_query($strsql);   				
				}
			}elseif ($flagleave==2) {
				while($data=sql_fetch_array($Rquery)){
					$hasil=$data["leavecredits2"]-$during;
					$strsql="update `tbempinfa` set `tbempinfa`.`leavecredits2`='$hasil'
					where `tbempinfa`.`empid`='$empid'";
					$hasil=sql_query($strsql);   				
				}
			} 
		}
	}
	
	function delete(){
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $noletter;global $descr;global $updateid;global $username;global $menu;global $module;
        global $keico_username;global $flagleave;
	  
		$cari="select * from `tbaleavea` where `noletter`='$noletter'";
		$Rquery=sql_query($cari);
		$data=sql_fetch_array($Rquery);
		
		decrementleave($data['leaveid'],$data['during']*-1,$empid,$data['flagleave']);
	  
		$sqlquery="DELETE FROM `tbaleavea` WHERE `noletter`='$noletter'";    	  
		$hasil=sql_query($sqlquery);		
		
		if ($hasil){
			deducleave();
			$msg="Delete process success..";
			Log_User($module, $menu, $keico_username, "Delete", $empid." | ".$datepicker);
		}else{ 
			$msg="Delete process fail..";
		}
	}
	
	if(empty($datepicker)) {
		$datepicker=date("Y-m-d");
		}
	
	
?>
<html>
	<head>
		<title>Attendance -> Leave Permit</title>
		<?php echo $grabber; ?>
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
			
			function cekDate(varID){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var M= el.value.match(re);
				if(!M){alert('Date not valid..'); return false;} else { return cekMaxLeave(); }
			}
			
			function cekMaxLeave(){
				var  max=$("#maxleave").val();
				var  during=$("#during").val();
				

				if(floatval(during) > floatval(max)){
					//alert(intval(during) & " : " & intval(max));
					alert("Length days is greater than max days!");
					
					return false;
				}
				
				return validate("#frmTAS");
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
				if(confirm("are you sure want save this data ?!")){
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
			function showFind2(){
				document.getElementById("listLeave").style.display="none";	
			}
			
			function myOpenWindow() {
				myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbaleavepermitmucha.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
			}
		</script>
	</head>
	<!--FORM============================================================================================================================-->
	<body <?php echo $load;?>>
		<p class="title_top_content">Leave Permit</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=tbaleavepermita.php&action=change" name="frmTAS" id="frmTAS">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="4" class="title_in_box1">Leave Information</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Employee ID</strong></td>
							<td ><span style="color:#F00000">
								<?php
									if(strtolower($keico_username) != "everyone"){
								?>
										<input name="empid" type="text" id="empid" val-title="Employee ID" class="val-required" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
										<?php
											if(getMyCookies("nolettercookies") == ""){
										?>
										<input type="button" name="searchemp" id="search" value="search" onClick="showFind();showFind2();">
										<?php
											}
										?>
									<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
								<?php
									}else{
								?>
										<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
								<?php
									}
								?>
							</td>
							<td height="25"><strong>Full Name</strong></td>
							<td><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF"></td>
						</tr>
						<tr>
							<td height="25"><strong>Leave Code</strong></td>
							<td>
								<select name="select" id="select" onchange="submit();">  <!--onchange="submit();" -->
									<?php
									  $sqlquery="SELECT * FROM `tbtleavea` order by leaveid";
									  $Rquery=sql_query($sqlquery);
									  echo"<option value=''></option>";
									 
										while($data=sql_fetch_array($Rquery)){ 
											$leave=$data['leaveid'].",".$data['leavename'];
											$leave_name=$data['leavename'];
											$reduce=$data['reduceleave'];
											if ($reduce==1) {
												$flagleave=1;
											}
											if (strtolower($leaveid) == strtolower($leave)) { 
												$ya="selected";
											}else{ 
												$ya="";
											}
											echo "<option value='$leave' $ya>$leave_name</option>";
										}
									?>
								</select>
							</td>
							<td>
								<strong>max days : &nbsp; <span class="vmaxleave"></span></strong>
								<input type="hidden" name="maxleave" id="maxleave" />
							</td>
						</tr>						
						<tr>
							<td width="136" height="25"><strong>Date</strong></td>
							<td>
								<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" placeholder="YYYY-mm-dd" /><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
							</td>
						</tr>						
						<tr>
							<td height="25"><strong>Duration</strong></td>
							<td>
								<input name="during" type="text" id="during" value="<?php echo $during; ?>" size="3" maxlength="3" style="text-align:right;" onKeyPress="return NumberOnly(event)"> 
							  days 
							</td>
							<td height="25"><strong>by Letter</strong></td>
							<td><input name="letter" type="checkbox" id="letter" <?php if(strtolower($letter) == "c") echo "checked";?>></td>
						</tr>	
						
							<?php
							if($red==1){
							?>
								<tr>
									<td height="25"><strong>Reduce</strong></td>
									<td>
										<input name="flagleave" value="1" type="radio" id="flagleave" <?php if(strtolower($flagleave) == "1") echo "checked";?>> by Leave credit
										<!--<input name="flagleave" value="2" type="radio" id="flagleave" <?php if(strtolower($flagleave) == "2") echo "checked";?>> by Leave old-->
									</td>							
									<td> <strong >Leave Credit: &nbsp;&nbsp;<?php echo $leavecredit;?></strong></td>
									<!--<td> <strong>Leave Old : &nbsp;&nbsp;<?php echo $leavecredit2;?></strong></td>-->
								</tr>
							<?php
							}
							?>
						
						<tr>
							<td style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
							<td><textarea name="descr" style="width: 200px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>								
						</tr>
						<tr>
							<td height="25"><strong>Meal (for payroll)</strong></td>
							<td><input name="flagmeal" type="checkbox" id="flagmeal" <?php if(strtolower($flagmeal) == "1") echo "checked";?>></td>
						</tr>
						<tr>
						  <td height="5" colspan="4"></td>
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
									$query="SELECT * FROM `tbaleavea` where `noletter` = '" . getMyCookies("nolettercookies") . "'";
									$mysql=sql_query($query);
									$r=sql_fetch_array($mysql);	
									if($r["approved"] == '' || $r["approved"] == ' '){ 
								?>
										<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php 
									}
								?>
								<input type="submit" name="reload" value="Reload" class="button_other">
								<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php'" class="button_delete">
								<?php 
								if ($ttlwait>0){
								$link="frmTRA.action='".$uri."?menu=tbaleaveprocessa.php';frmTRA.submit();"
								?>
								<input type="button" name="show" id="show" value="show leave permit" onClick="<?php echo $link;?>" class="button_add">
								<?php
								}
								?>

								<a class='iframe' style="text-decoration:none;" href="<?php echo $uri; ?>?menu=tbaeventcalendar.php" title=""><input type="button" name="event" value="Event Calendar" class="button_add"></a>
								<input name="workday" type="checkbox" id="workday" style="visibility:hidden" checked>
								<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
								<span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
			</div>
			
			<?php 
			printListEmp("frmTAS");
			if($_GET['empid2']<>""){
			?>
				<div id="listLeave">
					<div style="width:77%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center;">List Leave Employee</div>
						<table width="1200"  cellpadding="0" cellspacing="0" id="ntfempappointltra" style="margin-top:20px;bottom:0px;z-index: -1;">
							<tbody>
								<tr>
									<td>
										<div id="listluar" style="width:70%">
											<table>
												<tbody>
													<tr>
														<td>
															<div class="listheader2" style="width:98.7%">
																<table width="100%" cellspacing="0" cellpadding="1" border="0">
																	<tbody>
																		<tr>
																			<td width="450"></td>
																			<td width="450"></td>
																			<td width="450"></td>
																		</tr>
																	</tbody>
																</table>
															</div>
														</td>
													</tr>
												</tbody>
											</table>
											<table width="100%" cellspacing="0" cellpadding="0">
												<tr bgcolor="#116B8D">	
													
													<td class="fieldlisth" width="102" height="25">Letter Number</td>
													<td class="fieldlisth" width="150">Full name</td>                            
													<td class="fieldlisth" width="120" height="25">Descr</td>
													<td class="fieldlisth" width="60" height="25">date</td>
													<td class="fieldlisth" width="30" height="25">Length</td>
													<td class="fieldlisth" width="90">Status</td>
												</tr>
												  <?php
													$n=0;
													$now=date("Y-m-d");
													$company=Cek_Access_ListComp("`companyid`", $keico_username);
													$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
													$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
													$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
													$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
													
													$FROM="`tbaleavea` INNER JOIN `tbempinfa` ON `tbaleavea`.`empid` = `tbempinfa`.`empid`";	
													$query="SELECT `tbaleavea`.`noletter`, `tbempinfa`.`empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) AS fullname, `tbaleavea`.`datet`, `tbaleavea`.`leaveid`, `tbaleavea`.`during`, CASE WHEN `tbaleavea`.`approved` = 'c' THEN 'Accept' WHEN `tbaleavea`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status` FROM ".$FROM." WHERE `tbempinfa`.`empid` = '".$_GET['empid2']."'";
													//echo $query;
													$sqlQuery = @sql_query($query);
													while($z = @sql_fetch_array($sqlQuery)){

												  ?>
												  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">    
													<td class="fieldvalue" height="28"><?php echo $z['noletter'];?></td>
													<td class="fieldvalue" height="28"><?php echo $z['fullname'];?></td>													
													<td class="fieldvalue" ><?php echo $z['leaveid']."<br />";?></td>
													<td class="fieldvalue"><?php echo $z['datet']."<br />";?></td>
													<td class="fieldvalue"><?php echo $z['during']."<br />";?></td>
													<td class="fieldvalue"><?php echo $z['status']."<br />";?></td>
												  </tr>
												  <?php
												  
															}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
													?><tr>

													<td colspan="9">
														<div class="listbawah2">
															<div style="float: left; margin-top: 6px; margin-left: 10px; width: 48%;"></div>
															<div style="float: left; margin-top: 5px; margin-bottom: 5px; width: 49%;"></div>
															<div style="clear: both;"></div>
														</div>
													</td>

												</tr>
											</table>
									<?php }?>
								</div>	
						</td>
					</tr>
				</tbody>
			</table>		
		</div>
		</form>
		<style type="text/css">
			td{
				font-family: Tahoma,"Trebuchet MS",Consolas;
				font-size: 11px;
			}
			
			td a:link, td a:visited{
				text-decoration:none;
				color:#00F;
				font-weight:700;
			}
			
			td a:hover{
				text-decoration:none;
				color:#306;
			}
			
			.listheader2{
				background: url("images/header.png")repeat scroll 0% 0% transparent;
				height: 39px;
				color: rgb(255, 255, 255);
				width: 98.7%;
				border-radius: 7px 7px 0px 0px;
				text-align: right;
				padding-top: 1.5%;
				padding-right: 1.3%;

			}
			.listbawah2 {
			height: 59px;
			width: 100%;
			background: url("images/bawah.png") repeat scroll 0% 0% transparent;
			border-radius: 0px 0px 10px 10px;
		}
		</style>
		<script language="javascript">
			$(function() {
				getMaxDays();
				
				$("#select").change(function(){
					getMaxDays();
				});
			});			

			function getMaxDays(){
				var valkey=$("#select").val();
				
				// alert(valkey);
				$.ajax({
					url: 'ajax.php?action=maxleave&id=' + valkey,
					type: 'GET',
					enctype: false,
					success: function(data){
						//alert(url);
						$(".vmaxleave").html(data);
						$("#maxleave").val(data);
						
					}
				});
			}
		</script>
	</body>
</html>

	
	
	
