<?php
	include "function_file/function_getsys.php";
	require "function_file/function_getdate.php";
    include "function_file/function_CekAccess.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	

	$getshift= $_GET['GET'];
	
	//echo " shift1 : ".$getshift."<br>";
	if($_POST['save']){
		$num = $_POST['num'];
		$getshift2 = $_POST['getshift'];
		//echo " shift2 : ".$getshift2." n : ".$n."<br>";
		
		for($id = 1;$id<=$num;$id++){
			if($_POST['chk'.$id]=="on"){
				$empid = $_POST['empid'.$id];
				
				$sql = "UPDATE 	`tbempinfa` SET `shiftid` = '".$getshift2."' where `empid` = '".$empid."'";
				$hasil = @sql_query($sql);
				
			}
		}
		$getshift=$getshift2;
		if($id > 0 and $hasil){
			echo "<script language=\"javascript\">alert('Save process success..')</script>";
		}else{
			echo "<script language=\"javascript\">alert('No Employee Process..')</script>";
		}
	}elseif($_GET['action']=="selectuser"){	
		$getshift = $_POST['getshift'];
	}
	

	
	$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
	$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];


?>

<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Employee -> Employee List</title>
	<?php echo $grabber; ?>
	<script type="text/javascript" src="JQUERY.js"></script>
	<script language="javascript">
		function changeBG(IDSelect, IDEvent){
			if(parseInt(IDEvent) == 1){
				document.getElementById(IDSelect).style.background="#F9F9F9";
			}else{
				document.getElementById(IDSelect).style.background="#FFFFFF";
			}
		}


		function gotoLink(varParam, varPage){
				var linkPage='';
				
				if(varPage == 'addcontract'){linkPage='employee.php?menu=tbempappointltra.php?action=addcontract';
				}else if(varPage == 'viewcontract'){linkPage='employee.php?menu=tbempappointltra.php?action=selectuser2';}
				
				window.location=linkPage + "?" + varParam;
		}//end function gotolink
			
		function deleteRCD(varParam, varPage){
			if(confirm("Are you sure want to end contract?!")){
				window.location='<?php echo $uri; ?>?menu=ntfempappointltra2.php?action=delete&form=' + varPage + "&" + varParam;
			}
		}		

		function checkall(){
		j=parseInt(document.getElementById("num").value);
			
			for (i=1;i<=j;i++){
				document.getElementById("chk"+i).checked = true;
			}
		}

		function uncheckall(){
			j=parseInt(document.getElementById("num").value);
			
			for (i=1;i<=j;i++){
				document.getElementById("chk"+i).checked = false;
			}
		}		
		
	</script>
	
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

	.btnsave{
		min-width: 80px;
		background: transparent url("images/add2.png") repeat scroll 0% 0%;
		height: 30px;
		border: 1px solid #12658D;
		border-radius: 4px;
		color: #FFF;
		font-size: 13px;
		margin-left: 5%;
		margin-top: -2%;

	}

	</style>
</head>

<body>
<form method="POST" action="<?php echo $uri; ?>?menu=tbtshiftlist.php" name="frmTAS">
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employment List </div>
	<table width="900"  cellpadding="0" cellspacing="0" id="tbtshiftlist" style="margin-top:20px;">
		<tbody>
			<tr>
				<td>
					<div id="listluar">
						<table>
							<tbody>
								<tr>
									<td height="30%" style="margin-left:5px;">									
										<div class="listheader2">
											<table width="100%" cellspacing="0" cellpadding="1" border="0">
												<tbody>
													<tr>
														<td width="900" colspan="1">
														<input class="btnsave" type="submit" name="save" value="Save"/>
														<input type = "hidden" name = "getshift" value = "<?php echo $getshift;?>"/>
														</td>
														<td style="color:#FFF"><strong>&nbsp;&nbsp;&nbsp;&nbsp;Division </strong></td>
														<td >
															<?php
																if(strtolower($keico_username) == "everyone"){
															?>
															<input type="text" name="divisionid" id="divisionid" value="<?php echo $divisionid; ?>" style="width: 275px;" readonly>
															<?php
																} else {
															?>
																	<select name="divisionid" id="divisionid" onChange="frmTAS.action='<?php echo $uri; ?>?menu=tbtshiftlist.php&action=selectuser';frmTAS.submit();">
																		<option value="">*</option>
																		<?php
																		$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids'";
																		$Rquery=sql_query($sqlquery);
																		while($data=sql_fetch_array($Rquery)){
																			$key=$data['divisionid'] . ',' . $data['divisionname'];

																			$ya=(strtolower($key) == strtolower($divisionid))? " selected": "";

																			echo "<option value='$key'{$ya}>$key</option>";
																		}
																		?>
																	</select>
															<?php
																}
															?>
														</td>
														<td height="27" style="color:#FFF"><strong>&nbsp;&nbsp;&nbsp;&nbsp;Department</strong></td>
														<td > 
															<?php
																if(strtolower($keico_username) == "everyone"){
															?>
															<input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
															<?php
																} else {
															?>
																	<select name="deptid" id="deptid" onChange="frmTAS.action='<?php echo $uri; ?>?menu=tbtshiftlist.php&action=selectuser';frmTAS.submit();">
																		<option value="">*</option>
																		<?php
																		$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyids' ";
																		$Rquery=sql_query($sqlquery);
																		while($data=sql_fetch_array($Rquery)){
																			$key=$data['deptid'] . ',' . $data['deptname'];

																			$ya=(strtolower($key) == strtolower($deptid))? " selected": "";

																			echo "<option value='$key'{$ya}>$key</option>";
																		}
																		?>
																	</select>
															<?php
																}
															?>
														</td>
														<td height="27" style="color:#FFF"><strong>&nbsp;&nbsp;&nbsp;&nbsp;Position</strong></td>
														<td >
															<?php
																if(strtolower($keico_username) == "everyone"){
															?>
															<input type="text" name="titleid" id="titleid" value="<?php echo $titleid; ?>" style="width: 275px;" readonly>
															<?php
																} else {
															?>
																	<select name="titleid" id="titleid" onChange="frmTAS.action='<?php echo $uri; ?>?menu=tbtshiftlist.php&action=selectuser';frmTAS.submit();">
																		<option value="">*</option>
																		<?php
																		$sqlquery="SELECT * FROM `tbtpositiona` WHERE `companyid`='$companyids' ORDER BY `positionid` ASC";
																		$Rquery=sql_query($sqlquery);
																		while($data=sql_fetch_array($Rquery)){
																			$key=$data['positionid'] . ',' . $data['descr'];
																			$ya=(strtolower($key) == strtolower($titleid))? " selected": "";
																			echo "<option value='$key'{$ya}>$key</option>";
																		}
																		?>
																	</select>
															<?php
																}
															?>
														</td>
													</tr>
												</tbody>
											</table>
										</div>
											
											<a href="javascript:void();" onClick="checkall();"><img src="image/check.jpg" width = "15">Check All</a>
											&nbsp;&nbsp;
											<a href="javascript:void();" onClick="uncheckall();"><img src="image/uncheck.gif" width = "15">Uncheck All</a><p></p>									
									</td>
								</tr>
							</tbody>
						</table>						
						<table width="100%" height="50%" cellspacing="0" cellpadding="0">
							<tr bgcolor="#116B8D">	
								<td class="fieldlisth" width="50" height="25">Check</td>
								<td class="fieldlisth" >Employee ID</td>
								<td class="fieldlisth" >Full Name</td>
								<td class="fieldlisth" >Scedule</td>
								<td class="fieldlisth" >Shift</td>
								<td class="fieldlisth" >Department</td>
								<td class="fieldlisth" >Position</td>
							</tr>
							  <?php
								$n=0;
								$now=date("Y-m-d");
								$company=Cek_Access_ListComp("`companyid`", $keico_username);
								$s="SELECT * FROM `tbempinfa` WHERE `empstsid`<>'3,not active' ";
								if ($divisionid<>"") {
									if ($deptid<>"") {
										$s=$s."AND `divisionid`='$divisionid' AND `deptid`='$deptid' ";			
									} else {
										$s=$s."AND `divisionid`='$divisionid' ";			
									}
								}
								if ($titleid<>"") {
									$s=$s."AND `positionid`='$titleid' ";
								}
								
								$s=$s."AND ($company) ORDER BY `shiftid` ASC, `firstname` ASC,`empid` ASC";
								//echo $titleid."</br>";
								//echo $s;exit;
								$mysql=sql_query($s);
								while($r=sql_fetch_array($mysql)){	
									$n++;
									$name=$r['firstname'];
									if(!empty($r['midname'])){$name.=" ".$r['midname'];}
									if(!empty($r['lastname'])){$name.=" ".$r['lastname'];}
									$empid=$r['empid'];
									$scedule=$r['groupid'];
									$shift=$r['shiftid'];
									$dept=$r['deptid'];
									$pos=$r['positionid'];
			
									if(strtolower($getshift)==strtolower($r['shiftid'])){									
										$ya="";//"checked='checked'";
									}else{
										$ya="";
										
									}
									
									
							  ?>
							  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
								<td  class="fieldvalue" style="text-align:center;">
									<input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>" <?php echo $ya;?>/>
								</td>
								<td class="fieldvalue" height="28"><input type="text" style="border:none;" readonly name="empid<?php echo $n;?>" id="empid<?php echo $n;?>" value="<?php echo $empid;?>"/></td>
								<td class="fieldvalue"><?php echo $name."<br />";?></td>
								<td class="fieldvalue"><?php echo $scedule."<br />";?></td>
								<td class="fieldvalue"><?php echo $shift."<br />";?></td>
								<td class="fieldvalue"><?php echo $dept."<br />";?></td>
								<td class="fieldvalue"><?php echo $pos."<br />";?></td>
							</tr>
							  <?php
							  
								} //end employee
								?>
							<tr>
								<td colspan="8">
									<div class="listbawah2">
										<input type = "hidden" value = "<?php echo $n;?>" name = "num" id = "num" readonly/>
										<div style="float: left; margin-top: 6px; margin-left: 10px; width: 48%;"></div>
										<div style="float: left; margin-top: 5px; margin-bottom: 5px; width: 49%;"></div>
										<div style="clear: both;"></div>
									</div>
								</td>
							</tr>
						</table>						
					</div>	
				</td>
			</tr>
		</tbody>
	</table>
 
</form>
</body>
</html>