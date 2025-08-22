<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbpaylistcoop.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Cooperative";
	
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
	if($_GET['id']<>""){
		$empid=$_GET['id']; 
		$month=$_GET['month'];
		$year=$_GET['year']; 		
	}
	
	if (!empty($empid) || !empty(getMyCookies("ID")) || $_GET['action']=="selectuser") {	
		clearMyCookies("ID");
		
		$query="select * from `tbpaycoop` where `empid` = '$empid' And `month`='$month' And `year`='$year'";
		//echo $query."<br />";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if ($r) {
			$empid=$r['empid'];	
			$month=$r['month'];
			$year=$r['year'];
			$descr=$r['descr'];
			$amount=number_format((double)decrypt($r['amount']), 0, ".", ",");
		}
		
	} else { 
		//echo "  masuk2: ".$empid." ".$month." ".$year."<br />";
		$query="select * from `tbpaycoop` where `empid` = '$empid' And `month`='$month' And `year`='$year'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$empid=$r['empid'];	
		$month=$r['month'];
		$year=($r['year']);
		$descr=$r['descr'];
		$amount=number_format((double)decrypt($r['amount']), 0, ".", ",");	
		$msgs="";
		
	}
	
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$month=$_POST['month'];
		$year=$_POST['year'];
		$amount=$_POST['amount'];
		$descr=$_POST['descr'];
		
		$month=(!empty($_POST["month"]))?$_POST["month"]:date("m");
		$month=ceil($month);

		save();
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
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $empid;global $month;global $year;global $amount;global $username;
		global $descr;global $descr;global $fndmenu;global $arrmenuupd;global $menu;
		global $now;global $keico_username;global $uri; global $module;global $arrmenuwrt;
		
		if(getMyCookies("empid")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){
					$authorized=1;
				}else{
					$authorized=0;
				}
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
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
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
			$Rquery="SELECT * FROM `tbpaycoop` WHERE `empid`='$empid' and `month`='$month' and `year`='$year'";
			$mysql=sql_query($Rquery);
			$num=sql_num_rows($mysql);
			$row=sql_fetch_array($mysql);
			if(!$row){
				$query="delete from `tbpaycoop` where `empid`='$empid' and `month`='$month' and `year`='$year'";
				//echo $query;"<br/>";
				sql_query($query);
				
				$amount=encrypt($amount);
				$query="insert into `tbpaycoop` (`empid`, `month`, `year`, `amount`, `descr`, `update`, `username` ) values ('$empid', ";
				$query.="'$month', '$year', '$amount', '$descr', '$now', '$keico_username')";
				//echo $query;exit;
			
			}else{
				$msg="Save process fail.. Data cooperative with Employee ID and date selected has been used..";	
				echo "<script language='javascript'>alert('Save process fail.. Data cooperative with Employee ID and date selected has been used..');</script>";
			}
		}
		//echo $query;
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $empid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", $empid);
				}

				echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbpaylistcoop.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	
	
  	if(empty($year)){$year=date("Y");}
?>
<html>
	<head>
		<title>Payroll -> Cooperative</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">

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
	</head>
	<!--FORM===================================================================================================================================-->
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Cooperative</p>
		<form method="POST" name="frmcoop" action="<?php echo $uri; ?>?menu=tbpaycoop.php" name="frmTAS" id="frmTAS">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Cooperative Information</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="136" height="25"><strong>Employee ID</strong></td>
							<td width="700" ><span style="color:#F00000">
								<?php
									if(strtolower($keico_username) != "everyone"){
								?>
										<input name="empid" type="text" id="empid" val-title="Employee ID" class="val-required" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
								<?php
										if(getMyCookies("nolettercookies") == ""){
								?>
											<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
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
						</tr>
						<tr>
							<td height="25"><strong>Full Name</strong></td>
							<td>
								<input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
							</td>
						</tr>
						<tr>
								<td height="25"><strong>Month</strong></td>
								<td>
									<select class="textbox" name="month">
										<?php
											for($i=1;$i<=12;$i++){
												$ya=($month + 0 == $i)?"selected":"";
												$xmonth=(strlen($i) == 1)?"0".$i:$i;
												$nmmonth=date("F", mktime(0, 0, 0, $i, 1, 1980));
													echo "<option value='$xmonth' $ya> $nmmonth</option>";
											}
										?>
									</select class="textbox">
								</td>
  						</tr>
						<tr>
							<td width="136" height="25"><strong>Year</strong></td>
							<td>
								<select class="textbox" name="year">
								<?php
									for ($i=1980;$i<=date("Y")+5;$i++){
										$ya=($i == $year)?"selected":"";
											echo  "<option value='$i' $ya> $i</option>";
										}
								?>
								</select class="textbox">
							</td>
						</tr>
						<tr>
							<td height="25"><strong>Amount</strong></td>
							<td>
								<input name="amount" type="text" id="amount" size="34" value="<?php echo $amount;?>" style="background:#FFF">
							</td>
						</tr>
						<tr>
						  <td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
						  <td style="padding-top:5px;padding-bottom:5px;vertical-align:top"><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
						</tr>
						<tr>
							<td height="5"></td>
							<td></td>
						</tr>
					</table>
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
									<input type="submit" name="save" value="Save" class="button_add">
									<input type="submit" name="reload" value="Reload" class="button_other">
									<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $uri; ?>?menu=tbpaylistcoop.php'">
									<!--<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>-->
									<span style="color:#F00000;font-weight:bold"><br /><br />
									&nbsp;&nbsp;&nbsp;* = Required</span>
								</td>
							</tr>
							<tr>
								<td height="5"></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
				<?php printListEmp("frmTAS");?>
			</form>
		</body>
</html>
