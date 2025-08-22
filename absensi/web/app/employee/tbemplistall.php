<?php
	include "function_file/function_getsys.php";
	require "function_file/function_getdate.php";
    include "function_file/function_CekAccess.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
	$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];$empstsid = $_POST['empstsid'];
	
	function Cek_Access_Div($field,$keico_username){
		global $grpcompaccessa;
		
		$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
				  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);

		$grpcompaccessa=trim($data['grpcompaccessa']);
			
		$idivision=0; $division='';
		$sqlquery="SELECT `sectionid`, `sectionname` FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'
                  AND `active`='c' AND `sectionstatus`='division'";
		
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
            $idivision++;

            if ($idivision > 1) {$division=$division." OR ";}
            $division.=" (".$field." LIKE '%".$data['sectionname']."%') ";
		}
		return $division;
	}	
	
	$sqlquery="SELECT `grpmenuaccessa`, `grpcompaccessa`, `viewnotcomplete`, `viewallemployee` FROM 
			  `tbsecusernamea` WHERE `username`='$keico_username' and `activestatus`='active'";
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery);
	
	$grpmenuaccessa=trim($data['grpmenuaccessa']);
	$grpcompaccessa=trim($data['grpcompaccessa']);
	$viewnotcomplete= trim($data['viewnotcomplete']);
	$viewallemployee= trim($data['viewallemployee']);
	$idept = 0;
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
	$sqlquery="SELECT `active`, `sectionname`, `sectionstatus` FROM `tbseccompaccessa` WHERE 
			  `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="dept") {
				$idept++; 
				$ArrDept[$idept] = $data['sectionname'];
			} 
		}
	}
	$dept2=Cek_Access_Dept("`tbtdepta`.`deptname`",$keico_username);
	$dept22=Cek_Access_Dept("[tbtdepta].[deptname]",$keico_username);
	
	
	$div2=Cek_Access_Div("`tbtdivisiona`.`divisionname`",$keico_username);
	$div22=Cek_Access_Div("[tbtdivisiona].[divisionname]",$keico_username);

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
			
			function check_all()
			{
				var chk = document.getElementsByName('check_list[]');	
				for (i = 0; i < chk.length; i++)
				chk[i].checked = true ;
			}
			 
			function uncheck_all()
			{
				document.getElementsByName('check_all').checked = false;
				var chk = document.getElementsByName('check_list[]');
				for (i = 0; i < chk.length; i++)
				chk[i].checked = false ;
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
				font-weight:500;
			}
			
			td a:hover{
				text-decoration:none;
				color:#306;
			}
			
			.listheader2{
				background: url("images/header.png")repeat scroll 0% 0% transparent;
				height: 30px;
				color: rgb(255, 255, 255);
				width: 98.7%;
				border-radius: 7px 7px 0px 0px;
				text-align: right;
				padding-top: 0.5%;
				padding-right: 1.3%;
			}
			

			.listbawah2a {
			height: 5px;
			width: 100%;
			background: url("images/bawah.png") repeat scroll 0% 0% transparent;
			border-radius: 0px 0px 10px 10px;
			}

			
			.btnsave{
				min-width: 80px;
				background: transparent url("images/add2.png") repeat scroll 0% 0%;
				height: 20px;
				border: 1px solid #12658D;
				border-radius: 4px;
				color: #FFF;
				font-size: 13px;
				margin-left: 1%;
				padding: 0px 5px;
				margin-top:10px;
			}
			
			#listluar2{
			height:150px;
			overflow:auto;
			}

			#listluar3{
			height:90px;
			overflow:auto;
			}

			.fieldlisth{
				background: transparent url("images/field.png") repeat scroll 0% 0%;
				height: 24px;
				color: #000;
				border-right: 0px solid #CCC;
				text-align: center;
				border-bottom: 1px solid #999;
			}
			.fieldlisth2{
				background: transparent url("images/field.png") repeat scroll 0% 0%;
				height: 24px;
				color: #000;
				border-right: 0px solid #CCC;
				text-align: center;
				border-bottom: 1px solid #999;
			}
			</style>
		</head>

<body>
<form method="POST" action="<?php echo $uri; ?>?menu=tbemplistall.php" name="frmTAS">
<div style="width:100%; color:#116B8D; font-weight:bold; text-align:center; margin-left:-10px;">Employment List </div>
	<table width="1080"  cellpadding="0" cellspacing="0" id="tbemplistall" style="margin-top:2px; margin-left:-10px;">
		<tbody>
			<tr>
				<td>
					<div id="listluar">
						<table>
							<tbody>
								<tr>
									<td style="margin-left:5px;">									
										<div class="listheader2">
											<table>
												<tbody>
													<tr >
														<td width="900" colspan="1"></td>
														<td style="color:#FFF"><strong>Status</strong>
														<td>
															<?php
																if(strtolower($keico_username)!="everyone"){
															?>
															<select name="empstsid" id="empstsid" onChange="frmTAS.submit();">
																<option value="">*</option>
																<?php 
																	$arrStatus=array(1 => "1,Contract", "2,Permanent", "3,Not Active", "4,Probation", "5,Expatriate");
																	for($i=1; $i <= count($arrStatus); $i++){
																		$ya=(strtolower($empstsid)==strtolower($arrStatus[$i]))?"selected":"";
																		$arrStatus_e=explode(",",$arrStatus[$i]);
																		$arrStatus_name=$arrStatus_e[1];
																		echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus_name."</option>";
																	}
																?>
															</select>
															<?php
																}else{
																	echo "<input type=\"textbox\" name=\"empstsid\" value=\"$empstsid\" size=\"34\" style=\"background:#FFF\" readonly />";
																}
															?>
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
																	<select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
																		<option value="">*</option>
																		<?php
																		$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyids' and ($div2)";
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
														<td>
															<?php
																if(strtolower($keico_username) == "everyone"){
															?>
															<input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
															<?php
																} else {
															?>
																	<select name="deptid" id="deptid" onChange="frmTAS.submit();">
																		<option value="">*</option>
																		<?php
																		$sqlquery="SELECT * FROM `tbtdepta` where (`branchfrid`='$divisionid') and `companyid`='$companyids' ";
																		$Rquery=sql_query($sqlquery);
																		while($data=sql_fetch_array($Rquery)){
																		
																			for($i=0;$i<=$idept;$i++){
																				if(strtolower($ArrDept[$i])==strtolower($data['deptname'])){
																					$key=$data['deptid'] . ',' . $data['deptname'];

																					$ya=(strtolower($key) == strtolower($deptid))? " selected": "";

																					echo "<option value='$key'{$ya}>$key</option>";
																				}
																			}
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
																	<select name="titleid" id="titleid" onChange="frmTAS.submit();">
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
									</td>
								</tr>
							</tbody>
						</table>
						<table width="1060" cellspacing="0" cellpadding="0" border="0">
							<tr bgcolor="#116B8D" >	
								<td class="fieldlisth2" width="10">No.</td>
								<td class="fieldlisth" width="92">Employee ID</td>
								<td class="fieldlisth" width="180">Full Name</td>
								<td class="fieldlisth" width="50">Sex</td>
								<td class="fieldlisth" style="width:73px;">Join Date</td>
								<td class="fieldlisth" style = "text-align:center;width:30px;">Year</td>
								<td class="fieldlisth" style = "text-align:center;width:30px;">Month</td>
								<td class="fieldlisth" style = "text-align:center;width:25px;">Day</td>
								<td class="fieldlisth" width="65">State</td>
								<td class="fieldlisth" width="210">Division</td>
								<td class="fieldlisth" width="140">Department</td>
								<td class="fieldlisth" width="">Position</td>
								<td class="fieldlisth" width="20"></td>
							</tr>
						</table>
																
						<div id="listluar2">
							<table width="1060" cellspacing="0" cellpadding="0" border="0">
								  <?php
									$n=0;
									$now=date("Y-m-d");
									$company=Cek_Access_ListComp("`companyid`", $keico_username);
									$s="SELECT * FROM `tbempinfa` WHERE firstname<>'' ";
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
									if ($empstsid<>"") {
										$s=$s."AND `empstsid`='$empstsid' ";
									}
									
									$s=$s."AND ($company) ORDER BY `firstname` ASC";
									$mysql=sql_query($s);
									while($r=sql_fetch_array($mysql)){		
										$name_ex2=explode(",",$r['deptid']);
										$depart=$name_ex2[1];
										for($i=0;$i<=$idept;$i++){
											if(strtolower($ArrDept[$i])==strtolower($depart)){

									
											$name=$r['firstname'];
											if(!empty($r['midname'])){$name.=" ".$r['midname'];}
											if(!empty($r['lastname'])){$name.=" ".$r['lastname'];}
											$empid=$r['empid'];
											$name_ex=explode(",",$r['divisionid']);
											$dvi=$name_ex[1];
											$name_ex=explode(",",$r['deptid']);
											$dept=$name_ex[1];
											$name_ex=explode(",",$r['positionid']);
											$pos=$name_ex[1];
											$hireDate=$r['hiredate'];
											$mkYear=$r['mkYear'];
											$mkMonth=$r['mkMonth'];
											$mkDay=$r['mkDay'];
											$name_ex=explode(",",$r['empstsid']);
											$empsts=$name_ex[1];
											$n++;

											$query="select * from `tbemppersinfa` where `tbemppersinfa`.`empid`='$empid'";										
											$sql=sql_query($query);
											$dt=sql_fetch_array($sql);
													if($dt){
														$name_ex=explode(",",$dt['genderid']);
														$empsex=$name_ex[1];
													
											  ?>
											  <tr onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
												<td class="fieldlisth2" width="" ><?php echo $n;?></td>
												<td class="fieldvalue" width=""><a href="<?php echo $uri;?>?menu=tbempinfa.php&empdList=<?php echo $empid; ?>"><?php echo $empid;?></a></td>
												<td class="fieldvalue" width=""><?php echo $name;?></td>
												<td class="fieldvalue" width="" ><?php echo $empsex;?></td>
												<td class="fieldvalue" style = "text-align:center;"><?php echo $hireDate;?></td>
												<td class="fieldvalue" style = "text-align:center;" width=""><?php echo $mkYear;?></td>
												<td class="fieldvalue" style = "text-align:center;" width=""><?php echo $mkMonth;?></td>
												<td class="fieldvalue" style = "text-align:center;" width=""><?php echo $mkDay;?></td>
												<td class="fieldvalue" width=""><?php echo $empsts;?></td>
												<td class="fieldvalue" width=""><?php echo $dvi;?></td>
												<td class="fieldvalue" width=""><?php echo $dept;?></td>
												<td class="fieldvalue" width=""><?php echo $pos;?></td>
											</tr>
											  <?php
													}
												}
											}
										} //end employee
									?>
							</table>
						</div>

					</div>
					<div id="listluar">		
										
						<!--  buat list lain 1-->
						<table width="1060" cellspacing="0" cellpadding="0" border="0">
							<tr bgcolor="#116B8D">	
								<td class="fieldlisth2" width="10">No.</td>
								<td class="fieldlisth" width="92" style="text-align:center;">Employee ID</td>
								<td class="fieldlisth" width="180" style="text-align:center;">Full Name</td>
								<td class="fieldlisth" width="70">UserID</td>
								<td class="fieldlisth" width="103">Scedule</td>
								<td class="fieldlisth" width="80" style="text-align:center;">Shift</td>
								<td class="fieldlisth" width="40">Ann Lv</td>
								<td class="fieldlisth" width="39">Old Lv</td>
								<td class="fieldlisth" width="39">Add Lv</td>
								<td class="fieldlisth" width="35">Tax</td>
								<td class="fieldlisth" width="52">Marital</td>
								<td class="fieldlisth" width="40">Child</td>
								<td class="fieldlisth" width="">OT </td>
								<td class="fieldlisth" width="45">Union</td>
								<td class="fieldlisth" width="40">Coop</td>
								<td class="fieldlisth" width="">Locations</td>
							</tr>
						</table>
						<div id="listluar3">
							<table width="1060" cellspacing="0" cellpadding="0" border="0">
							
								  <?php
									$n=0;
									$now=date("Y-m-d");
									$company=Cek_Access_ListComp("`companyid`", $keico_username);
									$s="SELECT * FROM `tbempinfa` WHERE firstname<>'' ";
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
									if ($empstsid<>"") {
										$s=$s."AND `empstsid`='$empstsid' ";
									}
									
									$s=$s."AND ($company) ORDER BY `firstname` ASC";
									$mysql=sql_query($s);
									
									while($r=sql_fetch_array($mysql)){											
										$name_ex2=explode(",",$r['deptid']);
										$depart=$name_ex2[1];
										for($i=0;$i<=$idept;$i++){
											if(strtolower($ArrDept[$i])==strtolower($depart)){
									
									
													$name=$r['firstname'];
													if(!empty($r['midname'])){$name.=" ".$r['midname'];}
													if(!empty($r['lastname'])){$name.=" ".$r['lastname'];}
													$empid=$r['empid'];
													$scedule=$r['groupid'];
													$shift=$r['shiftid'];
													$userid=$r['userid'];
													$leavecrd=$r['leavecredits'];
													$leaveold=$r['leavecredits2'];
													
													$adLeave = $r['adLeave'];
													
													$otid=$r['otid'];
													$empUnion=$r['payspsiid'];
													$empcoop=$r['paycoopid'];
													$placeofjob=$r['placeofjob'];
													
													$name_ex=explode(",",$r['maritalcid']);
													$maritalid=$name_ex[1];
													$n++;
													
													$query="select * from `tbemptaxstatusa` where `tbemptaxstatusa`.`empid`='$empid'";
													$sql=sql_query($query);
													$dt=sql_fetch_array($sql);
													if($dt){
														$name_ex=explode(",",$dt['maritalcid']);
														$tax=$name_ex[1];
													 }
													$query="select * from `tbemppersinfa` where `tbemppersinfa`.`empid`='$empid'";
													$sql=sql_query($query);
													$dt=sql_fetch_array($sql);
													if($dt){
														$numchild=$dt['numofchild'];
													 }
											  ?>
											  <tr onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
												<td class="fieldlisth2" width="10" ><?php echo $n;?></td>
												<td class="fieldvalue" width="75"><a href="<?php echo $uri;?>?menu=tbempinfa.php&empdList=<?php echo $empid; ?>"><?php echo $empid;?></a></td>
												<td class="fieldvalue" width="165"><?php echo $name;?></td>
												<td class="fieldvalue" width="55"><?php echo $userid;?></td>
												<td class="fieldvalue" width="88"><?php echo $scedule;?></td>
												<td class="fieldvalue" width="44"><?php echo $shift;?></td>
												<td class="fieldvalue" width="24"><?php echo $leavecrd;?></td>
												<td class="fieldvalue" width="24"><?php echo $leaveold;?></td>
												<td class="fieldvalue" width="24"><?php echo $adLeave;?></td>
												<td class="fieldvalue" width="20"><?php echo $tax;?></td>
												<td class="fieldvalue" width="15"><?php echo $maritalid;?></td>
												<td class="fieldvalue" width="25"><?php echo $numchild;?></td>
												<td class="fieldvalue" width="25"><?php echo $otid;?></td>
												<td class="fieldvalue" width="25"><?php echo $empUnion;?></td>
												<td class="fieldvalue" width="10"><?php echo $empcoop;?></td>
												<td class="fieldvalue" width=""><?php echo $placeofjob;?></td>
											</tr>
											  <?php
												}
											}
										} //end employee
									?>
							</table>
						</div>
						<!--  end buat list lain 1 -->
					</div>
					
					<div id="listluar">
						<!--  buat list lain 2-->
						<table width="1060" cellspacing="0" cellpadding="0" border="0">
							<tr bgcolor="#116B8D">	
								<td class="fieldlisth2" width="10">No.</td>
								<td class="fieldlisth" width="300">Employee ID</td>
								<td class="fieldlisth" width="">Full Name</td>
								<td class="fieldlisth" width="">NPWP</td>
								<td class="fieldlisth" width="">BPJS TK</td>
							</tr>
						</table>
						<div id="listluar3">
							<table width="1060" cellspacing="0" cellpadding="0" border="0">
								  <?php
									$n=0;
									$now=date("Y-m-d");
									$company=Cek_Access_ListComp("`companyid`", $keico_username);
									$s="SELECT * FROM `tbempinfa` WHERE firstname<>'' ";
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
									if ($empstsid<>"") {
										$s=$s."AND `empstsid`='$empstsid' ";
									}
									
									$s=$s."AND ($company) ORDER BY `firstname` ASC";
									$mysql=sql_query($s);
									while($r=sql_fetch_array($mysql)){
										$name_ex2=explode(",",$r['deptid']);
										$depart=$name_ex2[1];
										for($i=0;$i<=$idept;$i++){
											if(strtolower($ArrDept[$i])==strtolower($depart)){								
											
												$name=$r['firstname'];
												if(!empty($r['midname'])){$name.=" ".$r['midname'];}
												if(!empty($r['lastname'])){$name.=" ".$r['lastname'];}
												$empid=$r['empid'];
												
												$NPWPEmp=$r['taxid'];
												$jamsostek=$r['jamsostek'];
												$n++;

											?>
									  <tr onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
										<td class="fieldlisth2" width="20" ><?php echo $n;?></td>
										<td class="fieldvalue" width="280"><a href="<?php echo $uri;?>?menu=tbempinfa.php&empdList=<?php echo $empid; ?>"><?php echo $empid;?></a></td>
										<td class="fieldvalue" width="295"><?php echo $name;?></td>
										<td class="fieldvalue" width="170"><?php echo $NPWPEmp;?></td>
										<td class="fieldvalue" width=""><?php echo $jamsostek;?></td>
									</tr>
									  <?php
											}
										}
									} //end employee
									?>
							</table>
						</div>
						<!--  buat list lain 2 -->

					</div>	
				</td>
			</tr>
		</tbody>
	</table>
 
</form>
</body>
</html>