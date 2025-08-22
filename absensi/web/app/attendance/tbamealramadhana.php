<?php
	
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	require "function_file/function_CekAccess.php";
	getSystem();
		
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));

	$ArrComp=Cek_Access_Comp($keico_username);
	$arrdiv=Cek_Access_Div($keico_username);
	
	$arrdept=Cek_Access_Dept($keico_username);
	$arrpos=Cek_Access_Title($keico_username);
	
	
	$valuemenu="tbalistmealramadhana.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="attendance";
	$menu="meal ramadhan";

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if ($_POST["cancel"]){
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbalistmealramadhana.php';</script>";
	}
	
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$empid=$_POST['empid'];
		$totEmp=$_POST['totEmp'];
		
		$tgl1 = strtotime($datepicker);
		$tgl2 = strtotime($datepicker2);
		$diff_secs = abs($tgl1 - $tgl2);
		$base_year = min(date("Y", $tgl1), date("Y", $tgl2));
		$diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);
		
		if($_POST["save"]){
			if(substr($datepicker2,5,2) > substr($datepicker,5,2) and substr($datepicker2,8,2) > substr($datepicker,8,2)){
				echo "<script language='javascript'>alert('Maximum 31 day...!'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbamealramadhana.php';</script>";
			}		
			save();
		}
	}else{
		$empid = $_GET['empid'];
		$datepicker=$_GET['startdate'];
		$datepicker2=$_GET['startdate'];
		$datepicker3=$_GET['startdate'];
		
		$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];
		
		
	}
		
	
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];

		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(trim($r['midname']) != "")?" ".$r['midname']:"";
	$name.=(trim($r['lastname']) != "")?" ".$r['lastname']:"";
	
	
	
function save() {
		global $keico_username; global $now; global $msg; global $datepicker; global $datepicker2; global $enddate; global $updated; global $username; 
		global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $menu; global $module;global $empid; global $diff;global $intSuccess;
		global $totEmp;
		//echo $totEmp;exit;

		if ($_POST['date1']!=""){

			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}

			if ($authorized==1){
				$intSuccess = 0;
				
				if($totEmp > 0){
					for($b=0;$b<=$totEmp;$b++){
					
						if($_POST['chk'.$b] == "on"){
							for($a=0;$a<=date("j", $diff) - 1;$a++){
								$query=sql_query("delete from `tbamealramadhana` where `startdate`='".date("Y-m-d", strtotime($datepicker) + (86400 * $a))."' and `empid` = '".$_POST['emp'.$b]."'");
								$sqlquery="INSERT INTO `tbamealramadhana` (`empid`,`startdate`, `updated`, `username`) VALUES ('".$_POST['emp'.$b]."','".date("Y-m-d", strtotime($datepicker) + (86400 * $a))."','$now','$keico_username')";
							
								//echo date("Y-m-d", strtotime($datepicker) + (86400 * $a))."<Br>";
								
								//echo $sqlquery."<Br>";
								$hasil=sql_query($sqlquery);
								if($hasil){
									$intSuccess++;
								}
								
							}
						}
					}
				}else{
					for($a=0;$a<=date("j", $diff) - 1;$a++){
						$query=sql_query("delete from `tbamealramadhana` where `startdate`='".$_POST['date1']."' and `empid` = '".$_POST['empid']."'");
						$sqlquery="INSERT INTO `tbamealramadhana` (`empid`,`startdate`, `updated`, `username`) VALUES ('".$_POST['empid']."','".date("Y-m-d", strtotime($datepicker) + (86400 * $a))."','$now','$keico_username')";
											
						//echo $sqlquery."<Br>";
						$hasil=sql_query($sqlquery);
						if($hasil){
							$intSuccess++;
						}
						
					}				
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
			
				$intSuccess = 0;
			
				if($totEmp > 0){
					for($b=0;$b<=$totEmp;$b++){
					
						if($_POST['chk'.$b] == "on"){
							for($a=0;$a<=date("j", $diff) - 1;$a++){
								$query=sql_query("delete from `tbamealramadhana` where `startdate`='".$_POST['date1']."' and `empid` = '".$_POST['empid']."'");
								$sqlquery="INSERT INTO `tbamealramadhana` (`empid`,`startdate`, `updated`, `username`) VALUES ('".$_POST['emp'.$b]."','".date("Y-m-d", strtotime($datepicker) + (86400 * $a))."','$now','$keico_username')";
							
								//echo date("Y-m-d", strtotime($datepicker) + (86400 * $a))."<Br>";
								
								//echo $sqlquery."<Br>";
								$hasil=sql_query($sqlquery);
								if($hasil){
									$intSuccess++;
								}
								
							}
						}
					}
				}else{
					for($a=0;$a<=date("j", $diff) - 1;$a++){
						$query=sql_query("delete from `tbamealramadhana` where `startdate`='".$_POST['date1']."' and `empid` = '".$_POST['empid']."'");
						$sqlquery="INSERT INTO `tbamealramadhana` (`empid`,`startdate`, `updated`, `username`) VALUES ('".$_POST['empid']."','".date("Y-m-d", strtotime($datepicker) + (86400 * $a))."','$now','$keico_username')";
											
						//echo $sqlquery."<Br>";
						$hasil=sql_query($sqlquery);
						if($hasil){
							$intSuccess++;
						}						
					}
				}
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		if ($hasil){ 

			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $datepicker);
				}else{
					Log_User($module, $menu, $keico_username, "Update", getMyCookies("ramadhanidatts")." => ".$datepicker);
				}
				
				echo "<script language='javascript'>alert('$intSuccess Data  Has been proccess..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbalistmealramadhana.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d");
	//if(empty($datepicker2)) $datepicker2=date("Y-m-d", strtotime($datepicker) + (86400 * 29));
	
?>

<?php echo $grabber;?>
<script language="javascript">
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
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		wait.background="#FFF";
		container.display="none";
//		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
//		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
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
	function checkall(){
		j=parseInt(document.getElementById("totEmp").value);

		for (i=1;i<=j;i++){
			document.getElementById("chk"+i).checked = true;
		}
	}

	function uncheckall(){
		j=parseInt(document.getElementById("totEmp").value);

		for (i=1;i<=j;i++){
			document.getElementById("chk"+i).checked = false;
		}
	}
	
</script>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Meal Ramadhan</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbamealramadhana.php" name="frmTAS">
<div id='container' style="border:1px solid #CCC; width:91.8%;">
	<table border="0" width="90%">
		<tr>
			<td>

	  <div style="border:1px solid #CCC; width:500px; overflow:auto; margin-top:20px;">
					<table width="500" border="0" cellspacing="2" cellpadding="2">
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
						<input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
						<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
						<?php
							}else{
						?>
						<input name="empid" type="text" value="<?php echo $empid;?>" readonly style="background:#FFF">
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
						<td height="27" valign="middle"><strong>Company</strong></td>
						<td>
						<?php
							if(strtolower($keico_username) == "everyone"){
						?>
						<input type="text" name="companyid" id="companyid" value="<?php echo $companyid; ?>" style="width: 275px;" readonly>
						<?php
							} else {
						?>
						<select name="companyid" id="companyid" onChange="frmTAS.submit();">
						  <?php 
							$comp=explode(",", $companyids);
							
							if (!empty($companyids)){
								$query="SELECT * FROM `tbtcompanya` where `companyid`='$comp[0]'";
							}else{
								$query="SELECT * FROM `tbtcompanya`";
								echo "<option value=\"\" >*</option>";
							}
							
							$Rquery=sql_query($query);
							while($data=sql_fetch_array($Rquery)){ 
								$compName=$data['companyname'];
								$companys=$data['companyid'] . ',' . $data['companyname'];
								$find=array_search($compName, $ArrComp);
								if($find){
									$ya=(strtolower($companys) == strtolower($companyid))? " selected": "";
									echo "<option value='$companys'{$ya}>$compName</option>";
								}
							}
						?>
						</select>
						<?php
							}
						?>
						</td>
					</tr>
				<tr>
										<td height="27"><strong>Division</strong></td>
										<td>
										<?php
											if(strtolower($keico_username) == "everyone"){
												echo "d1: ".$divisionid."<br/>";
										?>
										<input type="text" name="divisionid" id="divisionid" value="<?php echo $divisionid; ?>" style="width: 275px;" readonly>
										<?php
											} else {
										?>
												<select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
													<option value="">*</option>
													<?php
													$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids'";
													echo "d2: ".$sqlquery."<br/>";
													$Rquery=sql_query($sqlquery);
													while($data=sql_fetch_array($Rquery)){
														$key=$data['divisionid'] . ',' . $data['divisionname'];
														$find=array_search($data['divisionname'], $arrdiv);
														if($find){
															$ya=(strtolower($key) == strtolower($divisionid))? " selected": "";
															echo "<option value='$key'{$ya}>$key</option>";
														}
													}
													?>
												</select>
										<?php
											}
										?>
										</td>
									</tr>
									<tr>
										<td height="27"><strong>Department</strong></td>
										<td>
										<?php
											if(strtolower($keico_username) == "everyone"){
												echo "dp1: ".$deptid."<br/>";
										?>
										<input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
										<?php
											} else {
										?>
												<select name="deptid" id="deptid" onChange="frmTAS.submit();">
													<option value="">*</option>
													<?php
													$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyids' ";
													echo "dp2: ".$sqlquery."<br/>";
													$Rquery=sql_query($sqlquery);
													while($data=sql_fetch_array($Rquery)){
														$key=$data['deptid'] . ',' . $data['deptname'];
														$find=array_search($data['deptname'], $arrdept);
														if($find){
															$ya=(strtolower($key) == strtolower($deptid))? " selected": "";
															echo "<option value='$key'{$ya}>$key</option>";
														}
													}
													?>
												</select>
										<?php
											}
										?>
										</td>
									</tr>	  
					<tr>
						<td height="27"><strong>Date</strong></td>
						<td>
						<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
						<input type="hidden" name="date1" id="date1" value="<?php echo $datepicker3;?>"> 
						&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
						<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
						</td>
					  </tr>

					  </table>

					  </div>
					  <div style="clear:both; height:10px;"></div>
					  <div style="border:1px solid #CCC; width:500px; overflow:hidden">
						<table width="500" border="0" cellspacing="2" cellpadding="2">
						  <tr>
							<td height="30" class="title_in_box2"></td>
						  </tr>
						  <tr>
							<td height="5"></td>
						  </tr>
						  <tr>
							<td class="asADS">
							<input type="submit" name="save" id="save" class="button_add" value="Save" />
							<input type="submit" name="cancel" id="cancel" class="button_delete" value="Cancel">
							<input name="tag" type="hidden" id="tag" value="overtimereport">
							</td>
						  </tr>
						  <tr>
							<td height="5"></td>
						  </tr>
						</table>
					  </div>
					  
					
				</td>
				<td>
<?php
							if($divisionid <> ""){
							?>
							<div id="" style = "margin-right:20px;">
								<table width="400"  cellpadding="0" cellspacing="0" id="ntfempappointltra" style="margin-top:20px;bottom:0px;z-index: -1;">
									<tbody>
										<tr>
											<td>
												<div  style="width:100%; height:315px;">
															<table width="100%" cellspacing="0" cellpadding="1" border="0">
																	<tr bgcolor="#116B8D" style = "color:#FFF; font-weight:bold;">	
																		<td width="41" height="25"></td>
																		<td width="117" height="25">Emp. ID</td>
																		<td width="135">Name</td>                           
																		<td width="135">Division</td>                           
																		<td width="156">Dept.</td>                           
																	</tr>																			
															</table>
														<div style = "height:248px; overflow:scroll; ">
															<table width="100%" cellspacing="0" cellpadding="0" border="0">
																  <?php
																  
																	if($divisionid <> "" and $deptid == ""){
																		//echo "s: ".$search."<br/>";exit;
/*																		$diva=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
																		$depta=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
																		$search=searchData2($empid, $companyids, $diva, $depta, $titleid);	
*/																		//echo "s: ".$search."<br/>";exit;
																		$S="SELECT * FROM `tbempinfa` where `divisionid` = '".$divisionid."'";
																	}elseif($divisionid <> "" and $deptid <> ""){
																		$S="SELECT * FROM `tbempinfa` where `divisionid` = '".$divisionid."' and `deptid` = '".$deptid."'";
																	}
																	
																	$S=$S." ORDER BY firstname";
																	//echo $S."<br/>";
																	$Q=sql_query($S);
																	$n=0;

																	while($D=sql_fetch_array($Q)){
																		$n++;
																		$empids=$D['empid'];
																		$fullname=$D['firstname']." ".$D['midname']." ".$D['lastname'];
																		
																		if($n%2==0){
																			$bgcolor="#ccc";
																		}else{
																			$bgcolor="#e0e0e0";
																		}
																		
																		$dept2 = explode(",",$D['deptid']);
																		$dept = $dept2[1];

																		$div2 = explode(",",$D['divisionid']);
																		$div = $div2[1];
																		
																  ?>
																  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">    
																	<td class="fieldvalue" height="28"><input type="checkbox" id="chk<?php echo $n;?>" <?php echo $ya;?> name="chkemp<?php echo $n;?>" <?php if($chkemp[$n]=="on"){echo "checked";}else{echo "unchecked";}?>/></td>
																	<td class="fieldvalue" height="28"><input type="text" name = "emp<?php echo $n;?>" readonly value="<?php echo $empids;?>" style = "border:0px;width:85px"/></td>
																	<td class="fieldvalue" height="28"><input type="text" name = "name<?php echo $n;?>" readonly value="<?php echo $fullname;?>" style = "border:0px;width:100px"/></td>													
																	<td class="fieldvalue" height="28"><input type="text" name = "name<?php echo $n;?>" readonly value="<?php echo $div;?>" style = "border:0px;width:100px"/></td>													
																	<td class="fieldvalue" height="28"><input type="text" name = "name<?php echo $n;?>" readonly value="<?php echo $dept;?>" style = "border:0px;width:100px"/></td>													
																  </tr>
																  <?php
																  
																			}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
																	?>
																		
															</table>
														</div>
			
													<div class="listbawah2" style = "height:28px; padding-top:5px;">
														&nbsp;&nbsp;Total : &nbsp;&nbsp;&nbsp;
														<input type="text" name = "totEmp" id = "totEmp" value = "<?php echo $n;?>" readonly style = "width:50px;"/>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<a href="javascript:void();" onClick="checkall();" style = " color:#000; font-size:10; font-weight:bold">Check All</a>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<a href="javascript:void();" onClick="uncheckall();" style = " color:#000; font-size:10; font-weight:bold">UnCheck All</a><p></p>													
													</div>
												</div>
											</td>
										</tr>
								
									</tbody>
								</table>

							</div>							
						<?php }?>				
				</td>
			</tr>

		</table>	
		
		</div>
		<?php printListEmp("frmTAS");?>
</form>
<!-- <span style="color:red">
	* For demo, May and Juny.
</span> -->

<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>
