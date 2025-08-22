<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	//===========================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if ($_POST['preview'] || $_GET['action']=='change'){	
		$empid = str_replace("*", "", $_POST['empid']);
		$firstname = $_POST['name'];
		$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
		$titleid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['titleid']);	
		$companyid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['companyid']);
		$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
		
		$posting=$_POST['posting'];
		$chkpresent=$_POST['chkpresent'];
		$chkabsent=$_POST['chkabsent'];
		$chknotworking=$_POST['chknotworking'];
		$chkleave=$_POST['chkleave'];
		
	
		$datepicker =$_POST['datepicker'];
		$datepicker2 =$_POST['datepicker2'];
		
		$startdate=$datepicker;
		$enddate=$datepicker2;
		
		if($_POST['preview']){
			ExecuteData("daily");	
		
			echo "<script type=\"text/javascript\">
					window.location='{$uri}?menu=tbacorrectionviewa.php';
				  </script>";
			exit;	
		}
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";$subdeptid="";$poolid="";
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];$subdeptid=$_POST['subdeptid'];$poolid=$_POST['poolid'];
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}

	// Pendefinisian tgl
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d");}
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
?>

<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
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
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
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

</script>
<style> 
#myScrollTable tbody {
clear: both;

height: 240px;
overflow:auto;
float:right;
width:540px;
border:1px solid #CCC;
}
</style>
<body id="content" <?php echo $load;?>>
	<p class="title_top_content">Attendance Correction</p>
	<form method="POST" action="<?php echo $uri; ?>?menu=tbacorrectiona.php" name="frmTAS">
		<div id='container' style="width:1100px" >
			<div style="border:1px solid #CCC; width:550px; overflow:auto; margin-top:10px;">
				<table width="550" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123" height="27"><strong>Employee ID</strong></td>
						<td width="213">
							<?php
								if(strtolower($keico_username) != "everyone"){
							?>
							<input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
							<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
							<?php
								}else{
							?>
							<input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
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
							<select name="companyid" id="companyid" onChange="frmTAS.submit();">
								<?php 
									echo $companyids;
									$comp= explode(",",$companyids);
									$i=0;
									
									if (!empty($companyids)){
										$query="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
									}else{
										$query="SELECT * FROM `tbtcompanya`";
										?><option value="" >*</option><?php
									}
									
									$Rquery=sql_query($query);
									while($data=sql_fetch_array($Rquery)){ 
										$compName=$data['companyname'];
										$companys=$data['companyid'].','.$data['companyname'];
										$find=array_search($compName,$ArrComp);
										if($find){
											$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
											echo "<option value='$companys' $ya>$compName</option>";
										}
									}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Division</strong></td>
						<td>
							<select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
								<option value="">*</option>
								<?php 
									$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
									$Rquery=sql_query($sqlquery);
									while($data=sql_fetch_array($Rquery)){ 
										$divName=$data['divisionname'];
										$divs=$data['divisionid'].','.$data['divisionname'];
										$ketemu=array_search($divName,$ArrDiv);
										if($ketemu){
											$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
											echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
										}
									} 
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Department</strong></td>
						<td>
							<select name="deptid" id="deptid" onChange="frmTAS.submit();">
								<option value="">*</option>
								<?php 
									$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
									$Rquery=sql_query($sqlquery);
									while($data=sql_fetch_array($Rquery)){ 
										$deptName=$data['deptname'];
										$depts=$data['deptid'].','.$data['deptname'];
										$ono=array_search($deptName,$ArrDept);
										if($ono){
											$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
											echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
										}
									} 
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Position</strong></td>
						<td>
							<select name="titleid" id="titleid">
								<option value="">*</option>
								<?php 
									$sqlquery="SELECT * FROM `tbtpositiona` where `companyid`='$companyid' ";
									$Rquery=sql_query($sqlquery);
									while($data=sql_fetch_array($Rquery)){ 
										$titleName=$data['positionid'];
										$titles=$data['positionid'].','.$data['descr'];
										$iso=array_search($titleName,$ArrTitle);
										if($iso){
											$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
											echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
										}
									} 
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Date</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
							&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
							<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:550px; overflow:hidden">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" class="title_in_box2"></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="preview" id="preview" class="button_add" value="Process View" onClick="return cekDate('datepicker', 'datepicker2');" />
							<input type="submit" name="clear" id="clear" class="button_other" value="Clear">
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
			
			
			<table cellspacing='2' cellpadding='1' style = "float:right; width:545px;margin-top:-32%; height:33px;">
				<tr style="color:#FFF;background:#116B8D;border:1px solid #CCC; text-align:center;">
					<td width="5%"> <strong> Cek</strong> </td>
					<td width="18%"> <strong>Employee ID</strong> </td>
					<td width="30%"> <strong>Name</strong> </td>
					<!--
					<td width="30%"> <strong>Division</strong></td>
					<td width="30%"><strong>Department</strong></td>
					<td width="30%"><strong>Position</strong></td>
					-->
				</tr>
			</table>
			<table cellspacing='2' cellpadding='1' id="myScrollTable" style = "float:right; margin-top:-29%;">
				<?php
					$s="SELECT * FROM `tbempinfa` ORDER BY firstname ";
					$q=@sql_query($s);
					while($d=@sql_fetch_array($q)){
						$divx=explode(",",$d['divisionid']); 
						$depx=explode(",",$d['deptid']); 
						$posx=explode(",",$d['positionid']); 
				?>
			   <tr >
					<td width="5" align="center"><input type="checkbox" name="chkemp[<?php echo $n;?>]" value="<?php echo $empid;?>"/></td>
					<td width="18%" style="color:black;"> &nbsp;<?php echo $d['empid'];?> </td>								
					<td width="30%" style="color:black;"> &nbsp;<?php echo $d['firstname']." ".$d['midname']." ".$d['lastname'];?> </td>	
					<!--
					<td width="30%"> &nbsp;<?php echo $divx[1];?> </td>								
					<td width="30%"> &nbsp;<?php echo $depx[1];?> </td>								
					<td width="30%"> &nbsp;<?php echo $posx[1];?> </td>	
					-->
				</tr>
				<?php
					}
				?>			
			</table>	
			
		</div>
	</form>
	
	<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptadailytsa.php&action=findemp" method="post">
		<?php printListEmp("frmsearch");?>
	</form>
	<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
	<br /><br /><br /><br /><br /><br /><br /><br />
</body>
