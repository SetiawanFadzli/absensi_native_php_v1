<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_setsearch.php";
	require "function_file/function_CekAccess.php";
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	//echo "c :".$companyids."<br/>";
	$valuemenu="tbalistovertimea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Overtime Letter";
	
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
	
	if(getMyCookies("nolettercookies")!="") {
		$noletter=getMyCookies("nolettercookies");
	}else{
		$emp = explode("-",$_POST['empid']);			
		$noletter=date("Ymd")."-".$emp[1];	
	}
	//echo $_GET["action"]."</br>";
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){	
		//echo "1"."</br>";
		$empid=$_POST['empid'];	
		$datepicker=$_POST['datepicker'];
		$typeot=$_POST['typeot'];
		$hour_in=$_POST['hour_in'];
		$hour_out=$_POST['hour_out'];
		$cutbreak=($_POST['cutbreak']=="on")?"c":"u";	
		$descr=$_POST['descr'];
		$usethistime=($_POST['usethistime']=="on")?"c":"u";	
		$approved=($_POST['approved']=="on")?"c":"u";
		$flagmeal=($_POST['flagmeal']=="on")?"1":"0";
		$otbreak=$_POST['otbreak'];		
		$totEmp = $_POST['totEmp'];
		$totSimpan = "";
		//echo $datepicker."</br>";
		
	}else{
		$query="select * from `tbaovertimea` where `noletter` = '$noletter' ";
		$mysql=sql_query($query);
		//$r=sql_fetch_array($mysql);
		while ($r=sql_fetch_array($mysql)){
		$empid=$r['empid'];	
		$datepicker=$r['startdate'];
		$typeot=$r['typeot'];
		$hour_in=$r['hour_in'];
		$hour_out=$r['hour_out'];
		$cutbreak=$r['cutbreak'];
		$descr=$r['descr'];
		$usethistime=$r['usethistime'];	
		$usercreated=$r['username'];	
		//echo "2".$datepicker." ".$query."</br>";
		$approved=trim($r['approved']);
		$flagmeal=$r['flagmeal'];
		$otbreak=$r['otbreak'];
		}
		$msgs="";
		
		$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];
		$list = 1;	

		if ($approved=='c'){
			$msgs="Approved by ".$r['username']." on ".$datepicker;
		}else if ($approved=='u' && $r['notapproved']=='c'){
			$msgs="Rejected by ".$r['username']." on ".$datepicker;
		}
		
	}
	
	if($_POST["save"]){save();}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		$listOT = "1";
		$empid=$_GET["empid"];	
		$page=1;

	}
		
	if(strtolower($keico_username) == "everyone") {$empid=getMyCookies("keico_empid");}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $usethistime;global $updateid;global $username;
		global $hour_in;global $hour_out;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $menu;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $module;
		global $flagmeal;global $otbreak;global $totEmp;global $totSimpan;global $arrmenuapp;
				
		if(getMyCookies("nolettercookies")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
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
			
			$totSimpan = 0;
			$totEmp=$_POST['totEmp'];
			$totEmp=($totEmp=="")?"0":$totEmp;
			//echo "totemp; ".$totEmp;exit;

			if($totEmp<>0){
				for($i=1;$i<=$totEmp;$i++){				
					$chkemp[$i] = $_POST['chkemp'.$i];
					if($chkemp[$i]=="on"){					
						$emp=$_POST['emp'.$i];
						
						$emps=explode("-",$emp);
						$dtletter=explode("-",$datepicker);
						$noletter = $dtletter[0].$dtletter[1].$dtletter[2]."-".$emps[1];
						//$noletter = date("Ymd")."-".$emps[1];
						
						$query="insert into `tbaovertimea` (`noletter`,`empid`,`startdate`,`typeot`, `hour_in`, `hour_out`, `descr`, `usethistime`, `updated`, ";
						$query.="`username`, `tgl_input`, `date_acc`, `acc`, `cutbreak`,`approved`,`notapproved`, `flagmeal`, `otbreak`) values ('$noletter', '$emp', ";
						$query.="'$datepicker', '$typeot', '$hour_in', '$hour_out', '$descr', '$usethistime', '$now', '$keico_username', '$now', '$now', ";
						$query.="'$keico_username', '$cutbreak' ";

						$query2="insert into [dbo].[tbaovertimea] ([noletter],[empid],[startdate],[typeot], [hour_in], [hour_out], [descr], [usethistime], [updated], ";
						$query2.="[username], [tgl_input], [date_acc], [acc], [cutbreak],[approved],[notapproved],[flagmeal],[otbreak]) values ('$noletter', '$emp', ";
						$query2.="'$datepicker', '$typeot', '$hour_in', '$hour_out', '$descr', '$usethistime', '$now', '$keico_username','$now', '$now', ";
						$query2.="'$keico_username', '$cutbreak' ";
						
						if($arrmenuapp[$fndmenu]=="c"){
							$query.=",'c','','$flagmeal', '$otbreak')";
							$query2.=",'c','', '$flagmeal', '$otbreak')";
							
						}else{
							$query.=",'','', '$flagmeal', '$otbreak')";
							$query2.=",'','', '$flagmeal', '$otbreak')";
						}

						/*if (strtolower($approved)=='c'){ 
						$query.=",'c','','$flagmeal', '$otbreak')";
						$query2.=",'c','', '$flagmeal', '$otbreak')";
						}else if (strtolower($approved)=='u'){ 
						$query.=",'c','', '$flagmeal', '$otbreak')";
						$query2.=",'c','', '$flagmeal', '$otbreak')";
						}else{
						$query.=",'c','', '$flagmeal', '$otbreak')";
						$query2.=",'c','', '$flagmeal', '$otbreak')";
						}*/						
						//echo $query."<br>";
						$hasil=sql_query($query, $query2);
						if($hasil){
							$totSimpan++;
						}

					}
				
				}
			}else{			
				$emps=explode("-",$empid);
				$dtletter=explode("-",$datepicker);
				$noletter = $dtletter[0].$dtletter[1].$dtletter[2]."-".$emps[1];
				
				$query="delete from `tbaovertimea` where `noletter` = '$noletter'";
				sql_query($query);
										
				$query="insert into `tbaovertimea` (`noletter`,`empid`,`startdate`,`typeot`, `hour_in`, `hour_out`, `descr`, `usethistime`, `updated`, ";
				$query.="`username`, `tgl_input`, `date_acc`, `acc`, `cutbreak`,`approved`,`notapproved`, `flagmeal`, `otbreak`) values ('$noletter', '$empid', ";
				$query.="'$datepicker', '$typeot', '$hour_in', '$hour_out', '$descr', '$usethistime', '$now', '$keico_username', '$now', '$now', ";
				$query.="'$keico_username', '$cutbreak' ";

				$query2="insert into [dbo].[tbaovertimea] ([noletter],[empid],[startdate],[typeot], [hour_in], [hour_out], [descr], [usethistime], [updated], ";
				$query2.="[username], [tgl_input], [date_acc], [acc], [cutbreak],[approved],[notapproved],[flagmeal],[otbreak]) values ('$noletter', '$empid', ";
				$query2.="'$datepicker', '$typeot', '$hour_in', '$hour_out', '$descr', '$usethistime', '$now', '$keico_username','$now', '$now', ";
				$query2.="'$keico_username', '$cutbreak' ";


				if($arrmenuapp[$fndmenu]=="c"){
					$query.=",'c','','$flagmeal', '$otbreak')";
					$query2.=",'c','', '$flagmeal', '$otbreak')";
					
				}else{
					$query.=",'','', '$flagmeal', '$otbreak')";
					$query2.=",'','', '$flagmeal', '$otbreak')";
				}
				//echo $query;
				$hasil=sql_query($query, $query2);
				$totSimpan = "";
			}
		}else{
			$msg="Save process fail.. Data overtime with Employee ID and date and hour in and hour out has been used..";
			echo "
			<script language='javascript'>
			alert('Save process fail.. Data overtime with Employee ID and date and hour in and hour out has been used..');
			</script>";
		}
		//echo $query;exit;
		
		
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $empid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", $empid);
				}
				
				list($year, $month, $day)=explode("-", $datepicker);
				update_history_sum_daily($empid, $year, $datepicker);	
							
				echo "<script language='javascript'>alert('$totSimpan Data Has been saved..');window.location='".$uri."?menu=tbalistovertimea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	

	$ArrComp=Cek_Access_Comp($keico_username);
	$arrdiv=Cek_Access_Div($keico_username);
	
	$arrdept=Cek_Access_Dept($keico_username);
	$arrpos=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}

	if(strtolower($keico_username) == "everyone"){
		$empid=getMyCookies("keico_empid");
		$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyids=$r['companyid'];
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$titleid=$r['titleid'];
	}
	
	if(empty($usethistime)) $usethistime="c";
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
?>

<html>
	<head>
		<title>Attendance -> Overtime Letter</title>
		<?php echo $grabber; ?>
		<script language="javascript">
			$(function() {
				$('#hour_in').timepicker();
				$('#hour_out').timepicker();
				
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
				if(!M){alert('Date not valid..'); return false;}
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
				document.getElementById("listOT").style.display="none";	
			}			
			function tanyasave(){
				var id=document.getElementById("empid").value.replace(" ","");
				
				if(id!=""){
					if(confirm("Are you want to save this data ?!")){
						return cekDate("datepicker");
					}
				}else{
					alert('Required is empty..');	
					return false;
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

			
			function cekValue(){
				var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
				var hour1=document.getElementById("hour_in").value;
				var hour2= document.getElementById("hour_out").value;
				HH1="";MM1="";HH2="";MM2="";
				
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
				
				document.getElementById("hour_in").value=HH1+":"+MM1;
				document.getElementById("hour_out").value=HH2+":"+MM2;
			}

			function limitText(limitField, limitCount, limitNum) {
				if (limitField.value.length > limitNum) {
					limitField.value = limitField.value.substring(0, limitNum);
				} else {
					limitCount.value = limitNum - limitField.value.length;
				}
			}
		</script>
	</head>

<body onLoad="cekValue(); <?php echo $load;?>">
	<p class="title_top_content">Overtime Letter</p>
	<form method="POST" action="<?php echo $uri; ?>?menu=tbaovertimea.php" name="frmTAS">
		<div id="container">
			
			<div style="border:1px solid #CCC; width:1080px; overflow:auto; margin-top:1px;">
				<table width="1080" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="3" class="title_in_box1">Overtime Information						
						</td>
							
					</tr>
					<tr>
						<td height="2" colspan="2"></td>
						<td rowspan="16">

						
							<?php
							if($divisionid <> ""){
							?>
							<div id="" style = "margin-right:20px;">
								<table width="400"  cellpadding="0" cellspacing="0" id="ntfempappointltra" style="margin-top:20px;bottom:0px;z-index: -1;">
									<tbody>
										<tr>
											<td>
												<div id="listluar" style="width:100%; height:500px;">
															<table width="100%" cellspacing="0" cellpadding="1" border="0">
																	<tr bgcolor="#116B8D">	
																		<td class="fieldlisth" width="41" height="25"></td>
																		<td class="fieldlisth" width="117" height="25">Emp. ID</td>
																		<td class="fieldlisth" width="135">Name</td>                           
																		<td class="fieldlisth" width="135">Division</td>                           
																		<td class="fieldlisth" width="156">Dept.</td>                           
																	</tr>																			
															</table>
														<div style = "height:450px; overflow:scroll; ">
															<table width="100%" cellspacing="0" cellpadding="0" border="0">
																  <?php
																  
																	if($divisionid <> "" and $deptid == ""){
																		//echo "s: ".$search."<br/>";exit;
																		$diva=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
																		$depta=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
																		$search=searchData3($empid, $companyids, $divisionid, $depta, $titleid);	
																		$S="SELECT * FROM `tbempinfa` where ".$search." and empstsid<>'3,Not Active'";
																		//echo "s: ".$S."<br/>";exit;
																	}elseif($divisionid <> "" and $deptid <> ""){
																		$S="SELECT * FROM `tbempinfa` where `divisionid` = '".$divisionid."' and `deptid` = '".$deptid."'";
																	}
																	
																	$S=$S." ORDER BY firstname";
																	//echo "s; ".$S."<br/>";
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
														<input type="" name = "totEmp" value = "<?php echo $n;?>" readonly/>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<a href="javascript:void();" onClick="checkall();" style = " color:#000; font-size:10;">Check All</a>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<a href="javascript:void();" onClick="uncheckall();" style = " color:#000; font-size:10;">UnCheck All</a><p></p>													
													</div>
												</div>
											</td>
										</tr>
								
									</tbody>
								</table>
								<?php }?>

							</div>							
						
						
						
						
						
						
						</td>		
					</tr>
					<tr>
						<td  height="25"><strong>Employee ID</strong></td>
						<td width="400">
							<?php
								if(strtolower($keico_username) != "everyone"){
							?>
							<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
							<?php
								if(getMyCookies("nolettercookies") == ""){
							?>
							<input type="button" name="searchemp" id="search" value="search" onClick="showFind();showFind2();">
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
															
							<input type="hidden" value="<?php echo $n;?>" name = "numUs"/>							
							<input type="hidden" value="<?php echo $n;?>" name = "num"  id = "num"/>							
						</td>
					</tr>
					<tr>
						<td height="25"><strong>Full Name</strong></td>
						<td>
							<input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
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
									$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyids' ORDER BY `deptid`";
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
						<td width="136" height="25"><strong>Date</strong></td>
						<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
						</td>
					</tr>
					<tr>
						<td height="25"><strong>Type</strong></td>
						<td>
							<select name="typeot" id="typeot">
								<option <?php if($typeot=='S'){print 'selected ';}?> value="S"> Single</option>
							</select>
						</td>
					</tr>
					<tr>
						<td height="25">&nbsp;</td>
						<td>
							Use time
							<input type="checkbox" name="usethistime" id="usethistime" <?php if(strtolower($usethistime) == "c") echo "checked";?>>
						</td>
					</tr>
					<tr id="rowHour" >						
						<td><strong>Hour overtime From &nbsp;&nbsp;&nbsp; </strong></td>
						<td>
							<input  name="hour_in" type="text" id="hour_in" value="<?php echo $hour_in; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
							&nbsp;&nbsp;&nbsp;
							TO 
							&nbsp;&nbsp;&nbsp;
							<input name="hour_out" type="text" id="hour_out" value="<?php echo $hour_out; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
							&nbsp;&nbsp;&nbsp;
							Format "HH:MM"
						</td>
					</tr>
					<tr>
						<td height="25">&nbsp;</td>
						<td>
							Cut Break 
							<input type="checkbox" name="cutbreak" id="cutbreak" <?php if(strtolower($cutbreak) == "c") echo "checked";?>>
						</td>
					</tr>
					<tr>
						<td><strong> OT Break </strong></td>
						<td>
							<input type="text" name="otbreak" id="otbreak" value="<?php echo $otbreak; ?>" size="3" maxlength="3" style="text-align:right;" onKeyPress="return NumberOnly(event)"> &nbsp;&nbsp; in minute
						</td>
					</tr>
					<tr>
						<td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
						<td>
							<!-- <form name="myform"> -->
							<textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyDown="limitText(this.form.descr,this.form.countdown,255);" onKeyUp="limitText(this.form.descr,this.form.countdown,255);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?> </textarea>
							<br>
							<font size="1">(Maximum characters: 255)
							You have <input readonly type="text" name="countdown" size="3" value="255"> characters left.</font>	
							<!-- </form> -->
						</td>
					</tr>
					<tr>
						<td height="25"><strong>Meal (for payroll)</strong></td>
						<td><input name="flagmeal" type="checkbox" id="flagmeal" <?php if(strtolower($flagmeal) == "1") echo "checked";?>></td>
					</tr>
					<tr>
						<td height="5"></td>
						<td></td>
					</tr>
				</table>
			</div>
<!-- list employee -->

			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:1080px; overflow:hidden;">
				<table width="100%" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" class="title_in_box2"></td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td>
							<?php
								$query="SELECT * FROM `tbaovertimea` where `noletter` = '" . getMyCookies("nolettercookies") . "'";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql);
								if($r["approved"] == '' || $r["approved"] == ' '){
							?>
							<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
							<?php
								}
							?>
							<input type="submit" name="reload" value="Reload" class="button_other">
							<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php'" class="button_delete">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br /> &nbsp;&nbsp;&nbsp;* = Required </span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
		</div>
		<?php printListEmp2("frmTAS");
		
		if($_GET['empid2']<>""){
			?>
				<div id="listOT">
					<div style="width:77%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center;">List Overtime Employee</div>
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
													<td class="fieldlisth" width="120" height="25">date</td>
													<td class="fieldlisth" width="60" height="25">Type</td>
													<td class="fieldlisth" width="30" height="25">In Hour</td>
													<td class="fieldlisth" width="90">Out Hour</td>
													<td class="fieldlisth" width="90">Break</td>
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
													
													
													$FROM="`tbaovertimea` INNER JOIN `tbempinfa` ON `tbaovertimea`.`empid` = `tbempinfa`.`empid`";
													$query="SELECT `tbaovertimea`.`noletter`, `tbempinfa`.`empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) AS fullname, `tbaovertimea`.`startdate`, CASE WHEN `tbaovertimea`.`typeot` = 's' THEN 'Single' ELSE '' END AS `typeot`, `tbaovertimea`.`hour_in`, `tbaovertimea`.`hour_out`, CASE WHEN `tbaovertimea`.`approved` = 'c' THEN 'Accept' WHEN `tbaovertimea`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, `tbaovertimea`.`otbreak` FROM ".$FROM." WHERE `tbempinfa`.`empid` = '".$_GET['empid2']."'";
													//echo $query;
													$sqlQuery = @sql_query($query);
													while($z = @sql_fetch_array($sqlQuery)){

												  ?>

												  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">    
													<td class="fieldvalue" height="28"><?php echo $z['noletter'];?></td>
													<td class="fieldvalue" height="28"><?php echo $z['fullname'];?></td>													
													<td class="fieldvalue" ><?php echo $z['startdate']."<br />";?></td>
													<td class="fieldvalue"><?php echo $z['typeot']."<br />";?></td>
													<td class="fieldvalue"><?php echo $z['hour_in']."<br />";?></td>
													<td class="fieldvalue"><?php echo $z['hour_out']."<br />";?></td>
													<td class="fieldvalue"><?php echo $z['otbreak']."<br />";?></td>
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
	<script>
		$(document).ready(function(){
			$('#usethistime').click(function(){
				if($('#usethistime').prop("checked")){
					useThisTime(1);
				}else{
					useThisTime(0);
				}
			});
		});
		
		function useThisTime(a){
			if(a==1){
				$('#rowHour').show();
				
			}else{
				$('#rowHour').hide();
			}	
		}
		
		<?php if(strtolower($usethistime) <> "c") echo "useThisTime(0)";?>
	</script>
</body>
</html>