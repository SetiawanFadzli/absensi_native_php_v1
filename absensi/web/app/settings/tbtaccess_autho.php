<?php
	
	$_SESSION["countprocess"]=0;

	include "function_file/function_getsys.php";	
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	
	require "function_file/function_connect_db_klola.php";
	getSystem();
	
	$companyids	=	getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls		=	explode("/", $_SERVER["PHP_SELF"]);
	$uris		=	explode("?", $myurls[count($myurls) - 1]);
	$uri		=	$uris[0];
	
	if($_POST['preview2']){
		$stdate=$_POST['datepicker3'];
		
		echo "<script>window.location='attendance_report.php?menu=rptgenderka.php&startdate=$stdate&floor=18';</script>";
	}
	
	if($_POST['preview3']){
		$stdate=$_POST['datepicker3'];
		
		echo "<script>window.location='attendance_report.php?menu=rptgenderka.php&startdate=$stdate&floor=19';</script>";
	}	
	
	if ($_POST['preview']){
		// echo "31=>".$keico_username."<br/>";
		// exit;
		$totEmp = $_POST['totEmp'];
		$ACTION=$_POST['optaction'];
		
		if($ACTION==""){
			echo "<script type='text/javascript'>alert('Please choose action');</script>";
		}else{
			for($intProc = 0;$intProc<=$totEmp;$intProc++){
				if($_POST['chkemp'.$intProc] == "on"){
					$EMPID=$_POST['emp'.$intProc];
					$S="select * from `tbempinfa` WHERE `empid`='$EMPID'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q);
					$USERID=$D['userid'];
					$S="SELECT * FROM `tbtaccess_autho` WHERE `empid`='$EMPID' AND `created_by`='System'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q);
					
					if(!$D){
						// sql_query("INSERT INTO `tbtaccess_autho`(`empid`,`userid`,`datet_active`,`flag`,`createddate`,`status_access`,`descr`,`date_process`,`created_by`,`username`) VALUES('$EMPID','$USERID','".date("Y-m-d")."','0','".date("Y-m-d H:i:s")."','$ACTION','','0000-00-00 00:00:00','System','$keico_username')");
						sql_query("INSERT INTO `tbtaccess_autho`(`empid`,`userid`,`datet_active`,`flag`,`createddate`,`status_access`,`descr_twr_a`,`date_process`,`created_by`,`username`,`flag_c`,`descr_twr_c`) VALUES('$EMPID','$USERID','".date("Y-m-d")."','0','".date("Y-m-d H:i:s")."','$ACTION','','0000-00-00 00:00:00','System','$keico_username','0','')");
					}
				}
			}
		}
		echo "<script type='text/javascript'>alert('Save process success');</script>";
	}else if($_POST["clear"]){
		// $empid 		= "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";
		echo "<script type='text/javascript'>document.location.href='".$uri."?menu=rptadailytsa.php'</script>";
	}else{
		$empid 			= 	$_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid 		= 	$_POST['companyid'];$divisionid = $_POST['divisionid'];
		$divChange 		= 	$_POST['divisionid'];
		$deptChange		=	$_POST['deptid'];
		$buildChange	=	$_POST['building'];
		$empsts			=	$_POST['empsts'];
		
		
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid	=	$_POST["tfind"];
		$load	=	"onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid	=	$_GET["empid"];	
		$page	=	1;
	}
	
	$query	=	"select * from `tbempinfa` where `empid`='$empid'";
	$mysql	=	sql_query($query);
	$r		=	sql_fetch_array($mysql);
	$name	=	$r['firstname'];
	$name.=		(trim($r['midname']) != "")?" ".$r['midname']:"";
	$name.=		(trim($r['lastname']) != "")?" ".$r['lastname']:"";
	
	$divisionid	=	explode(",",$r['divisionid']);
	$divisionid = 	$divisionid[1];
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}
	
	if(strtolower($keico_username) == "everyone"){
		$empid		=	getMyCookies("keico_empid");
		$query		=	"SELECT * FROM `tbempinfa` where `empid`='$empid'";
		$mysql		=	sql_query($query);
		$r			=	sql_fetch_array($mysql);
		$name		=	$r['firstname'];
		$name.=		(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=		(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyids	=	$r['companyid'];
		$companyid	=	$r['companyid'];
		$divisionid	=	$r['divisionid'];
		$deptid		=	$r['deptid'];
		$titleid	=	$r['titleid'];
	}
	
	// Pendefinisian tgl
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));}
	// Akhir Pendefinisian tgl
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
	
	function insertData(){
		global $keico_username; global $datepicker; global $datepicker2; global $empid;	
				
		$sqlR				=	"DELETE from `rpt_dailytsa` WHERE `username`='$keico_username'";
		sql_query($sqlR);
		
		$histdaily			=	array();
		$histmonthly		=	array();
		
		$dt1				=	$datepicker; // Tanggal mulai proses
		$dt2				=	$datepicker2; // Tanggal akhir proses
		
		list($a1, $b1, $c1)	=	explode("-", $dt1);
		list($a2, $b2, $c2)	=	explode("-", $dt2);
		
		$loop				=	$a2 - $a1 + 1; // Parameter pengulangan
		$d_start			=	$c1; // Parameter hari awal proses
		$m_start			=	$b1; // Parameter bulan awal proses
		$d_end				=	$c2; // Parameter hari akhir proses
		$m_end				=	$b2; // Parameter bulan akhir proses
		
		$query				=	"";
		
		for($i=1; $i <= $loop; $i++){
			$year	=	($i - 1) + $a1;
			
			if($i == $loop && $i == 1){
				$date1	=	$year . "-" . $m_start . "-" . $d_start;
				$date2	=	$year . "-" . $m_end . "-" . $d_end;
			}else{
				if($i == 1){
					$date1	=	$year . "-" . $m_start . "-" . $d_start;// Penentuan tanggal penyaringan data awal
					$date2	=	$year . "-12-31";
				} else if($i == $loop){
					$date1	=	$year . "-01-01";// Penentuan tanggal penyaringan data akhir
					$date2	=	$year . "-" . $m_end . "-" . $d_end;
				} else {
					$date1	=	$year . "-01-01";
					$date2	=	$year . "-12-31";// Penentuan tanggal penyaringan data pertengahan
				}
			}
			
			$tbl	=	"dailytsa_" . $year;// Nama table yang ingin di view
			
			if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){// Periksa keberadaan table pada database history
				$script	=	"SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
				$sql	=	sql_query('', $script);
				$r		=	sql_fetch_array($sql);
				$num	=	intval($r["num"]);
				if(sql_error($sql)) echo sql_error($sql)."<br />";
			} else {
				$script	=	"SHOW TABLES LIKE '{$tbl}'";
				$sql	=	sql_query($script);
				$r		=	sql_fetch_array($sql);
				$num	=	sql_num_rows($sql);
				if(sql_error($sql)) echo sql_error($sql)."<br />";
			}
			
			sql_free_result($sql);	
			
			if($num > 0){
				if($query != "") $query.=" UNION ";// Memasukan script kedalam memory	
				
				$query.=	"SELECT '$keico_username' AS `username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`   
				,`timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, `projectid`, `normalhour` 
				,`splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, `overtime`, `datem_out` 
				,`day`, `temp5`, `descr` FROM `{$tbl}` WHERE `datem` BETWEEN '$date1' AND '$date2'";
				
				
				$script	=	"UPDATE `{$tbl}` SET `flags` = '1' WHERE `datem` BETWEEN '$date1' AND '$date2'"; // Update flags history daily
				$sql	=	sql_query($script);
				if(sql_error($sql)) echo sql_error($sql)."<br />";
			}
		}
				
		$sql	=	"INSERT INTO `rpt_dailytsa` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`   
				,`timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, `projectid`, `normalhour` 
				,`splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, `overtime`, `datem_out` 
				,`day`, `temp5`, `descr`) {$query}";
		
		$return	=	sql_query($sql);
	}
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
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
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
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function checkall(){<!--Log-201611082-->
		j=parseInt(document.getElementById("num").value);
		
		for (i=1;i<=j;i++){
			document.getElementById("chk"+i).checked = true;
		}
	}

	function uncheckall(){<!--Log-201611082-->
		j=parseInt(document.getElementById("num").value);
		
		for (i=1;i<=j;i++){
			document.getElementById("chk"+i).checked = false;
		}
	}
</script>
<body id="content" <?php echo $load;?>>
	<p class="title_top_content">Access Authoritation</p>
	<form method="POST" action="<?php echo $uri; ?>?menu=tbtaccess_autho.php" name="frmTAS">
		<div id='container'>
			<div style="border:1px solid #CCC; width:650px; overflow:auto; margin-top:20px;">
				<table width="650px" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="3" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5" colspan="3"></td>
					</tr>
					<tr>
						<td colspan="2">
							<div id="" style = "margin-left:5px; margin-right:10px;">
								<table width="400"  cellpadding="0" cellspacing="0" id="ntfempappointltra" style="margin-top:2px;bottom:0px;z-index: -1;">
									<tbody>
										<tr>
											<td>
												<input name="check" type="button" value="    Check All    " onClick="checkall();">  <!--Log-201611082-->
												<input name="uncheck" type="button" value="  UnCheck All  " onClick="uncheckall();"><!--Log-201611082-->
												
												<p></p>
												<div id="listluar" style="width:100%; height:400px;">
													<table width="100%" cellspacing="0" cellpadding="1" border="0">
														<tr bgcolor="#116B8D">	
															<td class="fieldlisth" width="30" height="25"></td>
															<td class="fieldlisth" width="87" height="25">Emp. ID</td>
															<td class="fieldlisth" width="99">Name</td>                           
															<td class="fieldlisth" width="98">Division</td>
															<td class="fieldlisth" width="100">Deptid</td>
															<td class="fieldlisth" width="115">Status</td>                           
														</tr>																			
													</table>
													<div style = "height:350px; overflow:scroll; ">
														<table width="100%" cellspacing="0" cellpadding="0" border="0">
															<?php
															
															if($divChange !=""){
																$S="SELECT * FROM `tbempinfa` where divisionid like '%".$divChange."%'"; //Log-201611081
															}else{
																$S="SELECT * FROM `tbempinfa`";
															}
															
															if($deptChange !=""){
																$S="SELECT * FROM `tbempinfa` where `deptid` like '%".$deptChange."%'";
																if($divChange<>""){
																	$S.=" AND divisionid like '%".$divChange."%'";
																}
															}else{
																if($divChange !=""){
																	$S="SELECT * FROM `tbempinfa` where divisionid like '%".$divChange."%'"; //Log-201611081
																}else{
																	$S="SELECT * FROM `tbempinfa`";
																}
															}
															
															if(isset($_POST['empsts']) || $_POST['empsts']<>""){
																if($_POST['empsts']<>""){
																	if($divChange<>"" || $deptChange<>""){
																		$S.=" AND ";
																	}else{
																		$S.=" WHERE ";
																	}
																	$S.=" `tbempinfa`.`empstsid`='".$_POST['empsts']."'";
																}
															}else{
																if($divChange<>"" || $deptChange<>""){
																	$S.=" AND ";
																}else{
																	$S.=" WHERE ";
																}
																$S.=" (`tbempinfa`.`empstsid`='1,Active') and ((`tbempinfa`.`cardid`<>'') && (`tbempinfa`.`cardid`<>'0'))";
															}
															
															if($buildChange<>""){
																$S.=" AND (`insurance2`='".$buildChange."')";
															}
															
															$S.="ORDER BY `firstname` ASC";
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
																
																$div = $D['divisionid'];
																list($did,$dname)=explode(",",$div);
																
																if($dname==""){
																	$div=$did;
																}else{
																	$div=$dname;
																}
																
																$dept = $D['deptid'];
																list($deid,$dename)=explode(",",$dept);
																if($dename==""){
																	$dept=$deid;
																}else{
																	$dept=$dename;
																}
																
															?>
																<tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">    
																	<td class="fieldvalue" height="25"><input type="checkbox" id="chk<?php echo $n;?>" <?php echo $ya;?> name="chkemp<?php echo $n;?>" <?php if($chkemp[$n]=="on"){echo "checked";}else{echo "unchecked";}?>/></td>
																	<td class="fieldvalue" height="28"><input type="text" name = "emp<?php echo $n;?>" readonly value="<?php echo $empids;?>" style = "border:0px;width:85px"/></td>
																	<td class="fieldvalue" height="28"><input type="text" name = "name<?php echo $n;?>" readonly value="<?php echo $fullname;?>" style = "border:0px;width:100px"/></td>													
																	<td class="fieldvalue" height="28"><input type="text" name = "div<?php echo $n;?>" readonly value="<?php echo $div;?>" style = "border:0px;width:100px"/></td>
																	<td class="fieldvalue" height="28"><input type="text" name = "dept<?php echo $n;?>" readonly value="<?php echo $dept;?>" style="border:0px;width:100px"/></td>
																	<?php
																		list($empstsid,$empstsname)=explode(",",$D['empstsid']);
																	?>
																	<td class="fieldvalue" height="28"><input type="text" name = "name<?php echo $n;?>" readonly value="<?php echo $empstsname;?>" style = "border:0px;width:100px"/></td>													
																</tr>
															<?php
															}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
															?>	
														</table>
													</div>
													<div class="listbawah2" style = "height:28px; padding-top:5px; display:inherit;">
														&nbsp;&nbsp;Total : &nbsp;&nbsp;&nbsp; <?php echo $n;?>
														<input type="hidden" id="num" name = "totEmp" value = "<?php echo $n;?>" readonly/>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<a href="javascript:void();" onClick="checkall();" style = " color:#000; font-size:10;display:none;">Check All</a>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<a href="javascript:void();" onClick="uncheckall();" style = " color:#000; font-size:10;display:none;">UnCheck All</a>
														
														<p></p>
														
													</div>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>					
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Division</strong></td>
						<td>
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
									$sqlquery="SELECT * FROM `tbtdivisiona` order by divisionname ASC";
									$Rquery=sql_query($sqlquery);
										
									while($data=sql_fetch_array($Rquery)){
										$key=$data['divisionname'];

										$ya=(strtolower($key) == strtolower($divChange))? " selected": "";

										echo "<option value='$key' $ya>$key</option>";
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
							?>
								<input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
							<?php
							} else {
							?>
								<select name="deptid" id="deptid" onChange="frmTAS.submit();">
									<option value="">*</option>
									<?php                    
									$sqlquery="SELECT * FROM `tbtdivisiona` order by divisionname ASC";
									$Rquery=sql_query($sqlquery);
										
									while($data=sql_fetch_array($Rquery)){
										$key=$data['divisionname'];

										$ya=(strtolower($key) == strtolower($deptChange))? " selected": "";

										echo "<option value='$key' $ya>$key</option>";
									}
									?>
								
								</select>
							<?php
							}
							?>
						</td>
					</tr> 
					<tr>
						<Td>
							<strong>Action</strong> 
						</td>
						<td>
							<select name="optaction">
								<option></option>
								<option value="1">Open Access</option>
								<option value="2">Close Acess</option>
							</select>
						</td>
					</tr>
					<tr>
						<td>
							<input type="submit" name="preview" id="preview" class="button_add" value="Set" onClick="return cekDate('datepicker', 'datepicker2');" />
						</td>
					</tr>
					
					
					
				
					
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
		</div>
	</form>

	<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptadailytsa.php&action=findemp" method="post">
		<?php printListEmp("frmsearch");?>
	</form>

	<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;">
		<img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong>
	</div>
</body>
