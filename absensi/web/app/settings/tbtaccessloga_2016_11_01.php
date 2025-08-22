<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	require "function_file/function_connect_db_klola.php";
	
	getSystem();

	

	
	$valuemenu="tbtaccessloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Setting";
	$Menu="Access Log";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

		
	if ($_POST["save"]){
		$myFile = "setting/tbt2.dat";
		$myFile2 = "syshrms.dat";
		// $BACKDIR="../";
		$serverid=$_POST["serverid"];
		$dbnameid=$_POST["dbnameid"];
		$userid=$_POST["userid"];
		$passid=$_POST["passid"];
		$CONTENT=$serverid."^_^".$dbnameid."^_^".$userid."^_^".$passid;
		
	
		$fh = @fopen($myFile2, 'r');
		$thefile = @fread($fh, @filesize($myFile2));
		@fclose($fh);
		$CONTENTS_MYSQL=@explode("^=^", $thefile);	
		$SERVER_MYSQL=$CONTENTS_MYSQL[0];
		$USER_MYSQL=$CONTENTS_MYSQL[1];
		$DB_MYSQL=$CONTENTS_MYSQL[4];
		$PASS_MYSQL=$CONTENTS_MYSQL[2];
		
		
		$CONTENT_MYSQL=$SERVER_MYSQL."^_^".$DB_MYSQL."^_^".$USER_MYSQL."^_^".$PASS_MYSQL;
		
		
		$CONTENT.="^_^".$CONTENT_MYSQL;
		
		$fh = @fopen($myFile, 'w');
		@fwrite($fh, $CONTENT);
		@fclose($fh);	
		
		
		
		/*$serverName = $serverid;
		
		$connectionInfo = array( "Database"=>$dbnameid, "UID"=>$userid, "PWD"=>$passid);
		$serverName = explode(":",$serverName);

		
		$conn=@mysql_connect($serverName[0], $userid, $passid);
		//$conn = sql_connect( $serverName, $connectionInfo);
		
		*/
		if(strtolower(connectklola(1)) == "connected"){
			echo "<script type='text/javascript'>alert('Connected');</script>";
			
			/*$select = mysql_query("select * from `tbsyskl_emp`") or die(mysql_error());
			while($data = mysql_fetch_array($select)){
				echo "Adad";
				
				
				echo " EMPID = ".$data['empid']." USER ID = ".$data['userid']." NAMA = ".$data['fullname']." DEPT = ".$data['department']." TITLE = ".$data['title']."<br>";
				
				
				
			}*/
		}else{
			echo "<script type='text/javascript'>alert('Not Connected');</script>";
		}
		
		/*$fh = @fopen($myFile, 'w');
		$data = @fwrite($fh, "0");
		@fclose($fh);	
		
		/*$fh = fopen($BACKDIR . $myFile, 'w');
		fwrite($fh, "localhost^=^root^=^^=^" . $descriptionmy);
		fclose($fh);*/
	}elseif($_POST['saveagent']){
		$myFile = "setting/agentklola.dat";
		
		$fh = @fopen($myFile, 'w');
		@fwrite($fh, $_POST['urlagent']);
		@fclose($fh);
	}elseif($_POST['saveLogo']){
		$myFile = "setting/linkLogo.dat";
		
		$fh = @fopen($myFile, 'w');
		@fwrite($fh, $_POST['urlLogo']);
		@fclose($fh);
	}else{
		$myFile = "setting/tbt2.dat";
		if (file_exists($myFile)){		
			
			$fh = @fopen($myFile, 'r');
			$thefile = @fread($fh, @filesize($myFile));
			@fclose($fh);
				
			if(!empty($thefile)){
				
				$CONTENTS=@explode("^_^", $thefile);	
			
				$CONTENT=count($CONTENTS);
				$serverid=$CONTENTS[0];
				$dbnameid=$CONTENTS[1];
				$userid=$CONTENTS[2];
				$passid=$CONTENTS[3];
			}		
		}
		
		$myFile2 = "setting/agentklola.dat";
		
		if (file_exists($myFile2)){		
			
			$fh2 = @fopen($myFile2, 'r');
			$thefile2 = @fread($fh2, @filesize($myFile2));
			@fclose($fh2);
				
			if(!empty($thefile2)){
				$urlagent = $thefile2;
			}		
		}

		$myFile3 = "setting/linkLogo.dat";
		
		if (file_exists($myFile3)){		
			
			$fh3 = @fopen($myFile3, 'r');
			$thefile3 = @fread($fh3, @filesize($myFile3));
			@fclose($fh3);
				
			if(!empty($thefile3)){
				$urlLogo = $thefile3;
			}		
		}
		
	}
	
	$datepicker=$_POST["datepicker"];
	
	if ($_POST["export"]){
		echo "<script>window.open('app/settings/tbtaccesslogexporta.php?date1=$datepicker2&date2=$datepicker3', '_blank');</script>";
	}else if ($_POST["restart"]){
		exec("C:\\xampp\htdocs\hrms_emi\setting\shellService.exe");
	}else if ($_POST["get"]){
		$dt=str_replace("-", "", $_POST["datepicker"]);
		
		$myfile="rd/".$dt.".dat";
		$thisline=0;
		
		if (file_exists($myfile)){
			$fh = @fopen($myfile, 'r');
			$thefile = @fread($fh, @filesize($myfile));
			@fclose($fh);
				
			if(!empty($thefile)){
				$thislines=@explode("\n", $thefile);		
				$thisline=count($thislines);
			}		
		}
		
		for ($i=0; $i < $thisline; $i++){
			if(!empty($thislines[$i])){
				$row=@explode(",", $thislines[$i]);
				$no=$row[0];
				$no=substr("0000000", 0, 7 - strlen($no)).$no;
				$id=$row[1];
				$fk=$row[2];
				$dt=$row[3];
				$time=$row[4];
				$mode=$row[5];
					
				// Pencarian user ID untuk mendapatkan No Induk Karyawan
				$thisquery="select * from `tbempinfa` where `userid` = '$id'";
				$thismysql=sql_query($thisquery);
				$thisexe=sql_fetch_array($thismysql);
				if($thisexe) $id=$thisexe['empid'];
					
				$thisquery="delete from `tbarawdata` where `datet` = '$dt' and `time`='$time' and `empid`='$id'";
				sql_query($thisquery);//
					
				// Memasukan data dari mesin kedalam database
				$thisquery="insert into `tbarawdata`(`empid`, `datet`, `time`, `fk`, `trans`, `nodeid`, `event`, 
							`mode`, `proc`, `updateid`, `username`, `approved`, `notapproved`, `acc`) values ('$id', 
							'$dt', '$time', '$fk', '0', '$no', 'E104', '$mode', '0', '$now', '$keico_username', 'c', 
							'u', 'System')";
				sql_query($thisquery);
			}
		}
		
		if ($datepicker==date("Y-m-d")) $_SESSION["linesrows"]=$thisline - 1;
		
		$datepicker=$_POST["datepicker"];
	}
	
	if(!file_exists($myFile)){
		$fh = @fopen($myFile, 'w');
		$data = @fwrite($fh, "0");
		@fclose($fh);	
	}
	
	$fh = @fopen($myFile, 'r');
	$text = fread($fh, filesize($myFile));
	@fclose($fh);	
	
	if($text!="1"){ $ya1="checked"; $ya2=""; } else { $ya1=""; $ya2="checked"; }
	
	if ($fndmenu>0){
		if($arrmenuread[$fndmenu]!="c"){
			echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
		}
	}else{
		echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
	}
	
	$mytext="setting/setip.dat";
	getFileTextStatus();
	
	if (strtolower($_GET["action"]) == "viewemployee"){
		setMyCookies("empidemp", $_GET["id"]);
		
		header("location:employee.php?menu=tbempinfa.php");
	}
	if(strtolower($_GET["action"]) == "findemp"){
		clearMyCookies("tCaricookies");
		$findid=$_POST["tCari"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		//echo "masuk";
		$tfind=$_GET["empid"];	
		$tCari2=$_GET["empid"];	
		
		$_SESSION['tCariEmp'] = $_GET["empid"];
		//setMyCookies("tCariEmp",$_GET["empid"]);
		
		
		clearMyCookies("tCaricookies");
		//setMyCookies("tCaricookies", $tCari2);

		
		$page=1;
		$GO = 1;
		
		$datepicker2 = date("Y-m-d");	
		$datepicker3 = date("Y-m-d");			
	}
	
	if (getMyCookies("pagetitle") != $valuemenu){

		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tCaricookies");
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtaccessloga.php");
	}
	
	setMyCookies("pagetitle", $valuemenu);
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		$datepicker2 = getMyCookies("datepicker2");
		$datepicker3 = getMyCookies("datepicker3");


		$tCari2=$_POST["tCari2"];
		$tfind = $_SESSION['tCariEmp'];//getMyCookies("tCariEmp");

		$order="";
		$sort="";
		$GO=1;


		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if(!empty($_GET["order2"])){
		$order=strtolower($_GET["order2"]);
		if(strtolower(getMyCookies("order2")) == strtolower($_GET["order2"])){
			$sort=(strtolower(getMyCookies("sort2"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		$datepicker2 = getMyCookies("datepicker2");
		$datepicker3 = getMyCookies("datepicker3");


		if($_SESSION['tCariEmp'] == ""){
			$tfind = "";
		}else{
			$tfind = $_SESSION['tCariEmp'];//getMyCookies("tCariEmp");
			$tCari2=$_SESSION['tCariEmp'];
		}

		$GO=1;


		setMyCookies("order2", $order);
		setMyCookies("sort2", $sort);
	}else{
		$order=getMyCookies("order2");
		$sort=getMyCookies("sort2");
	}
		
	if($_POST['clear2']){
		$_SESSION['tCariEmp'] = "";
		$tfind = "";
		$tCari2 = "";
	}	
	
	if($_POST["go2"]){	
		$datepicker2 = $_POST['datepicker2'];
		$datepicker3 = $_POST['datepicker3'];
		
		setMyCookies("datepicker2", $datepicker2);
		setMyCookies("datepicker3", $datepicker3);

		if($_SESSION['tCariEmp'] == ""){
			$tfind = "";
		}else{
			$tfind = $_SESSION['tCariEmp'];//getMyCookies("tCariEmp");
			$tCari2=$_SESSION['tCariEmp'];
		}

		$order="";
		$sort="";
		$GO=1;
		
		
		
		
		clearMyCookies("order");
		clearMyCookies("sort");
		
		//$tfind = getMyCookies("tCaricookies");
	
	
	}else{
		// $tfind=getMyCookies("tfindcookies");
	}
	if($_GET['page'] > 1 or $_GET['limits'] <> ""){
		
		$datepicker2 = getMyCookies("datepicker2");
		$datepicker3 = getMyCookies("datepicker3");

		if($_SESSION['tCariEmp'] == ""){
			$tfind = "";
		}else{
			$tfind = $_SESSION['tCariEmp'];//getMyCookies("tCariEmp");
			$tCari2=$_SESSION['tCariEmp'];
		}
		$order="";
		$sort="";
		$GO=1;
	}

	function clearCOOKIES(){
			echo "clear2"."<br/>";
		clearMyCookies("empidemp");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tCaricookies");
		clearMyCookies("order2");
		clearMyCookies("sort2");
		
	}
	
	function getFileTextStatus(){	
		global $thisrowtext;global $mytext;
		
		if (file_exists($mytext)){
			$lines=array();
			$myrows=array();
			
			$fh = @fopen($mytext, 'r');
			$theData = @fread($fh, @filesize($mytext));
			@fclose($fh);
			$max=0;
			
			if(!empty($theData)){
				$lines=@explode("\n", $theData);
				for ($i=0; $i < count($lines); $i++){
					if(!empty($lines[0])){
						$max++;
						$myrows[$i]=@explode(",", $lines[$i]);
						$thisrowtext[$max]=substr("0000000", 0, 7 - strlen($myrows[$i][0])).$myrows[$i][0].",".$myrows[$i][4];
					}
				}
			}		
		}
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if($GO==""){
		$_SESSION['tCariEmp'] = "";
		clearMyCookies("datepicker2");
		clearMyCookies("datepicker3");
		
		$datepicker2 = date("Y-m-d");	
		$datepicker3 = date("Y-m-d");	

		setMyCookies("datepicker2", $datepicker2);
		setMyCookies("datepicker3", $datepicker3);
		
	
//		$datepicker2 = $_POST['datepicker2'];
//		$datepicker3 = $_POST['datepicker3'];	
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Table -> Access Log</title>
		<link href="common/style/jquery-ui.1.10.3.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/jquery-ui-timepicker-addon.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/style.css" type="text/css" media="screen" rel="stylesheet" />
		<link href="common/style/style_text.css" type="text/css" media="screen" rel="stylesheet" />

		<?php echo $grabber; ?>
		
	<style type="text/css">
		img{border:0;}
		.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
		.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
		
		.title{
			font-family:Georgia, "Times New Roman", Times, serif;
			font-size:11px;
			font-weight:bold;
			color:#930;
			text-decoration:underline;
			line-height:25px;
		}
	</style>
	<script src="common/script/jquery-2.1.1.min.js" language="javascript"></script>
	<script src="common/script/jquery-ui.1.10.3.min.js" language="javascript"></script>
	<script src="common/script/jquery-ui-timepicker-addon.js" language="javascript"></script>
	<script src="common/script/jquery-ui-sliderAccess.js" language="javascript"></script>
	<script src="common/script/jquery-maskinput.js" language="javascript"></script>
	<script language="javascript">
		$(function() {
			$("#datepicker").datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			
			$("#datepicker").datepicker( "option", "showAnim", "slideDown" );
			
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
		
		function cekDate(varID){
			var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
			var el= document.getElementById(varID);
			var M= el.value.match(re);
			if(!M){alert('Date not valid..'); return false;}
			return showWait();
		}
		
		function showWait(){
			var wait=document.getElementById("wait").style;
			var content=document.getElementById("content").style;
			wait.visibility="visible";
			wait.top="75px";
			content.visibility="hidden";
		}
		
		function changeBG(varID, eventMouse){
			if (eventMouse == 1){
				window.document.getElementById(varID).style.background="#F5F5F5";
			}else{
				window.document.getElementById(varID).style.background="#FFFFFF";	
			}
		}
		
		function clickIMG(linkdirect){
			window.location=linkdirect;
		}
		
		function cekSelected(){
			h=0;
			i=0;
			j=parseInt(document.getElementById("num").value);
			
			for (i=1;i<=j;i++){
				if(document.getElementById("chk"+i).checked == true){
					h=1;
					if(confirm("Are your sure for delete selected records..?!")){
						document.forms["frmAccLog"].action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&action=delete'; document.forms["frmAccLog"].submit();
					}else{
						break;
					}
				}
			}
			
			if(h==0){alert ("No Records selected for delete..");}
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

<body id="content" <?php echo $load;?>>
	<p class="title_top_content">Access Log</p>
	<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

	<form name="frmAccLog" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&page=1" id="frmAccLog">
	
		<p><span class="title">List Data Log</p>
		
			<table width="900" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td style="padding:0">
					<strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;
								<!--<?php
									if(strtolower($keico_username) != "everyone"){	
								?>
										<input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>"> 
										<?php 
											if(getMyCookies("nolettercookies")==""){
										?>
												<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
										<?php 
											} 
										?>
								<?php
									}else{
								?>
										<input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>">
								<?php
									}
								?>-->
					<input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>" readonly> 
					<input name="tCari2" type="hidden" value="<?php echo $tCari2;?>"> 
					&nbsp;&nbsp;
					<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
					<input type="submit" name="clear2" id="clear2" value="Clear">
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Start Date</strong>
					<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" style = "width:120px;"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
					&nbsp; &nbsp; &nbsp; <strong>End Date</strong>
					<input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" style = "width:120px;"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input name="go2" type="submit" class="go" value="GO">
					</td>
				</tr>
			</table>
			<br />

		<div class="quest">
			<table width="900" border="1" bordercolor="#CCC" cellpadding="2" cellspacing="2" style="border-collapse: collapse; margin-bottom: 10px;">
				<tr bgcolor="#116B8D" style="color: #FFF;">
					<td width="123" height="25" align="center" style="font-size:9px">
						<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order2=id'" onMouseOver="this.style.cursor='pointer';"><strong>Employee ID</strong>
							<?php 
								if($order=="id") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
							?>
						</div>
					  </td>
					<td width="200" align="center" style="font-size:9px">
						<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order2=name'" onMouseOver="this.style.cursor='pointer';"><strong>Full Name</strong>
							<?php 
								if($order=="name") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
							?>
						</div>
					</td>
					<td width="122" align="center" style="font-size:9px">
						<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order2=datet'" onMouseOver="this.style.cursor='pointer';"><strong>Date</strong>
							<?php 
								if($order=="datet") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
							?>
						</div>
					</td>
					 <td width="92" align="center" style="font-size:9px">
						<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order2=timet'" onMouseOver="this.style.cursor='pointer';"><strong>Time</strong>
							<?php 
								if($order=="timet") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
							?>
						</div>
					</td>
					<td width="92" align="center" style="font-size:9px">
						<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order2=status'" onMouseOver="this.style.cursor='pointer';"><strong>Status</strong>
							<?php 
								if($order=="status") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
							?>
						</div>
					</td>
					<td width="119" align="center" style="font-size:9px">
						<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order2=nid'" onMouseOver="this.style.cursor='pointer';"><strong>NID</strong>
							<?php 
								if($order=="nid") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
							?>
						</div>
					</td>
					<td width="92" align="center" style="font-size:9px">
						<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order2=mode'" onMouseOver="this.style.cursor='pointer';"><strong>Mode</strong>
							<?php 
								if($order=="mode") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
							?>
						</div>
					</td>
				</tr>
				
				<?php
				
				//echo "go : ".$GO."<br/>";
				if($GO = 1){
					
					$Rlimit=$_REQUEST["limits"];
					if(empty($Rlimit)) $Rlimit=15;
					
//					echo "f : ".$tfind."<br/>";
//					echo "l : ".$Rlimit."<br/>";
					
					$position=($page * $Rlimit)-$Rlimit+1;
					
///					echo "p : ".$position."<br/>";
					
					$n=0;
					
					// Pendifinisian variable pencarian	
						
					$FROM="`tbempinfa` a inner join `tbarawdata` b on ";
					$FROM.="a.`empid`=b.`empid`";	
					
					//$tgl=strtotime(date('Y-m-d'))-(86400*30); // -3 hari dari tgl skr
					//$tgl1=date('Y-m-d',$tgl);
					
					
					$tgl = $datepicker2;
					$tgl2 = $datepicker3;
					

					
					$WHERE="(a.`empid` like '%".$tfind."%' or CONCAT(a.`firstname`, ' ', a.`midname`, ' ', a.`lastname`) like '%".$tfind."%')";
					
					if ($tCari2==''){
						$WHERE.=" and b.`datet` >='$tgl' and b.`datet` <= '$tgl2' and b.`time`<>'00:00:00'";
					}else{
						$WHERE.=" and b.`datet` >='$tgl' and b.`datet` <= '$tgl2' and b.`time`<>'00:00:00'";
					}
	
					if($order=="id") $ORDER="a.`empid`";
					if($order=="name") $ORDER="a.`firstname`";
					if($order=="datet") $ORDER="b.`datet`";
					if($order=="timet") $ORDER="b.`time`";
					if($order=="status") $ORDER="b.`fk`";
					if($order=="nid") $ORDER="b.`nodeid`";
					if(!empty($ORDER)){ 
						$ORDER=" ORDER BY ".$ORDER." ".$sort;
					}else{
						$ORDER=" ORDER BY b.`datet` desc, b.`time` desc";
					}
					// akhir pendifinisian
					
					$query="a.`empid`, a.`firstname`, a.`midname`, a.`lastname`, ";
					$query.="b.`datet`, b.`time`, b.`fk`, b.`nodeid`, b.`mode` from ".$FROM." where ".$WHERE.$ORDER;
					
					if(strtolower($DBTYPE) == "sql server")
						$query="SELECT TOP 1000 " . $query;
					else
						$query="SELECT " . $query;
						
					//if($Rlimit <> 15){
					//	$query = $query." LIMIT ". $Rlimit;
					//}
					
					//echo " sql : ".$query;"<br>";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$inccolor+=1; 

						if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
						{			
							$n++;
							
							$name=$r['firstname'];
							$name.=(!empty($r['midname']))?" ".$r['midname']:"";
							$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
							
							$datet=date("d F Y", strtotime($r['datet']));
							$timet=$r['time'];
							$status=intval($r['fk']);
							$nid=$r['nodeid'];	
							$mode=$r['mode'];
							
							$query="select * from `tbtfka`";
							$exequery=sql_query($query);
							$row=sql_fetch_array($exequery);
							$status=$row['fk'.$status];			
							
							for($i=1;$i<=count($thisrowtext);$i++){
								$fnd=@strstr($thisrowtext[$i], $nid);
								if(!empty($fnd)){
									$nid="&nbsp;&nbsp;&nbsp;".str_replace($nid.",", "", $thisrowtext[$i]);
									break;
								}
							}
							
							if($mode ==  0) $status="OUT";
							
							/*mode 0 = "by CD2"
							  mode 1 = "by ID"
							  mode 2 = "by CD"
							  mode 3 = "by ID&CD"
							  mode 4 = "by FP"
							  mode 5 = "by ID&FP"
							  mode 6 = "by CD&FP"
							  mode 7 = "by ID&CD&FP"
							  mode 8 = "Access by Limit Time"
							  mode 9 = "Anti pass back"
							  mode 10 = "Time Zone"
							  mode 11 = "Area"
							 */  

							switch ($mode) {
								case 0:
									$mode="by CD2";
									break;
								case 1:
									$mode="by ID";
									break;
								case 2:
									$mode="by CD";
									break;
								case 3:
									$mode="by ID&CD";
									break;
								case 4:
									$mode="by FP";
									break;
								case 5:
									$mode="by ID&FP";
									break;
								case 6:
									$mode="by CD&FP";
									break;
								case 7:
									$mode="by ID&CD&FP";
									break;
								case 8:
									$mode="Access by Limit Time";
									break;
								case 9:
									$mode="Anti pass back";
									break;
								case 10:
									$mode="Time Zone";
									break;
								case 11:
									$mode="Area";
									break;
							}
							
				
					?>
					<tr onMouseOver="changeBG('bg<?php echo $n;?>', '1');" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>" >      
						<td height="25" style="padding:0"><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" readonly value="<?php echo "&nbsp;&nbsp;&nbsp;".$r['empid'];?>" style="background:#FFF; font-size:9px; width:100%; border:0;"></td>
						<td style="padding:0"><input name="name" type="text" id="name" readonly value="<?php echo "&nbsp;&nbsp;&nbsp;".$name;?>" style="background:#FFF; font-size:9px; width:100%; border:0;"></td>
						<td style="padding:0"><input name="datet" type="text" id="datet" readonly value="<?php echo "&nbsp;&nbsp;&nbsp;".$datet;?>" style="background:#FFF;font-size:9px; width:100%; border:0;"></td>
						<td style="padding:0"><input name="timet" type="text" id="timet" readonly value="<?php echo $timet;?>" style="background:#FFF; width:100%; text-align:center; font-size:9px; border:0; "></td>
						<td style="padding:0"><input name="status" type="text" id="status" readonly value="<?php echo strtoupper($status);?>" style="background:#FFF; width:100%;font-size:9px; text-align:center; border:0;"></td>
						<td style="padding:0"><input name="nid" type="text" id="nid" readonly value="<?php if($nid =="0000000"){echo "&nbsp;&nbsp;&nbsp;MANUAL";}else{ echo $nid; }?>" style="background:#FFF; width:100%;font-size:9px; border:0;"></td>
						<td style="padding:0"><input name="mode" type="text" id="mode" readonly value="<?php if($mode =="1"){ echo "&nbsp;&nbsp;&nbsp;MANUAL";}else{ echo $mode;}?>" style="background:#FFF; width:100%;font-size:9px; text-align:center; border:0;"></td>
					</tr>
					<?php
						}
					}
				}
					?>
			</table>
		</div>
		<?php
			
			$Rcount=sql_num_rows($mysql);
			$Rpages=ceil($Rcount/$Rlimit);	
			$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
			$PagingPage->PrintLinkPage();
			//echo " pg :".$PagingPage."<br>";
				
		?>
		<br /><br />
	
	</div>
	<?php printListEmp("frmAccLog");?>
	<br/>
	<hr width="900" color="#666666" align="left">
	<br/>
	<div id="container">
		<table width="900" border="0" cellspacing="3" cellpadding="2">
			<tr>
				<td height="30" colspan="3" class="title_in_box1">Connection To Database KLOLA</td>
			</tr>
			<tr>
				<td height="5" colspan="3"></td>
			</tr>
			<tr>
				<td width="126" height="27"><strong>Server Name</strong></td>
				<td  width="0">
					<input type="text" name="serverid" val-title="server id" class="val-required" value="<?php echo $serverid; ?>" />
					<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
				</td>
			</tr>
			<tr>
				<td height="27"><strong>Database Name</strong></td>
				<td>
					<input name="dbnameid" type="text" val-title="db name id" class="val-required" value="<?php echo $dbnameid; ?>" maxlength="32" size="32">
					<span style="vertical-align:top;color:#F00000">&nbsp;*</span>
					
				</td>
			</tr>
			<tr>
				<td height="27"><strong>User Name</strong></td>
				<td><input name="userid" type="text" value="<?php echo $userid; ?>" maxlength="32" size="32"></td>
			</tr>
			<tr>
				<td height="27" valign="top"><strong>Password</strong></td>
				<td><input type="password" name="passid" id="passid" value="<?php echo $passid;?>" autocomplete="off" /></td>
				<td width="950" height="50"><input name="save" type="submit" class="button_add" value="Test Connection"> </td>
			</tr>
			<tr>
				<td height="5" colspan="3"></td>
			</tr>	  
		</table>
		<br />
		<table width="900" border="0" cellspacing="3" cellpadding="2">
			<tr>
				<td height="30" colspan="3" class="title_in_box1">Setting Agent Klola</td>
			</tr>
			<tr>
				<td height="5" colspan="3"></td>
			</tr>
			<tr>
				<td width="50" height="27"><strong>URL</strong></td>
				<td  width="0">
					<input type="text" name="urlagent" val-title="server id" class="val-required" value="<?php echo $urlagent; ?>" style = "width:400px;" />
					<input name="saveagent" type="submit" class="button_add" value="Save">
				</td>
			</tr>
			<tr>
				<td height="5" colspan="3"></td>
			</tr>	  
		</table>
<br>		
		<table width="900" border="0" cellspacing="3" cellpadding="2">
			<tr>
				<td height="30" colspan="3" class="title_in_box1">Setting Link Logo</td>
			</tr>
			<tr>
				<td height="5" colspan="3"></td>
			</tr>
			<tr>
				<td width="50" height="27"><strong>URL</strong></td>
				<td  width="0">
					<input type="text" name="urlLogo" val-title="server id" class="val-required" value="<?php echo $urlLogo; ?>" style = "width:400px;" />
					<input name="saveLogo" type="submit" class="button_add" value="Save">
				</td>
			</tr>
			<tr>
				<td height="5" colspan="3"></td>
			</tr>	  
		</table>
<br>		
		<table width="900" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td height="30" colspan="2" class="title_in_box2" style="padding:0 5px;">Get Data Machine</td>
			</tr>
			<tr>
				<td height="5" colspan="2" style="border-left:1px solid #CCC; border-right:1px solid #CCC;">&nbsp;</td>
			</tr>
			<tr>
				<td width="104" height="30" style="line-height:25px; border-left:1px solid #CCC; padding-left: 15px;"><strong>Date</strong></td>
				<td width="796" style="line-height:25px; border-right:1px solid #CCC;">
				<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
				&nbsp; &nbsp; &nbsp; 
				<input name="get" type="submit" class="button_other" value="  Get Data Machine  " onClick="return cekDate('datepicker');">
				&nbsp;</td>
			</tr>
			<tr>
				<td height="15" colspan="2" style="border:1px solid #CCC; border-top:0;"></td>
			</tr>
		</table>
		<br />	
		<br /><br />
		

</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>