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
	
	if ($_POST['preview']){
		$from_empid=$_POST['empid'];
		$to_empid=$_POST['empid2'];
		$datepicker = $_POST['datepicker'];
		$datepicker2 = $_POST['datepicker2'];
		
		
		
		$S="UPDATE tbarawdata SET `empid`='$to_empid' WHERE `empid`='$from_empid' AND `datet` BETWEEN '$datepicker' AND '$datepicker2'";
		sql_query($S);//UPDATE tbarawdata SET `empid`='44' WHERE `empid`='ID011006486' AND `datet` BETWEEN '2018-03-29' AND '2018-03-29'
		
			
		// exit;
		if($_POST['type']=="normal"){
			if($procCek!=1){
				// echo "<script>window.location='$uri?menu=rptadailytsarpt.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&rollback=0';</script>";
			}else{
				// echo "<script>window.location='$uri?menu=rptadailytsarpt.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid_get&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&rollback=0';</script>";
			}
			
		}else{
			// echo "<script>window.location='$uri?menu=rptadailytsarptPDF.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&rollback=0';</script>";
		}
	}else if($_POST["clear"]){
		// $empid 		= "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";
	}else{
		$empid 		= $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid 	= $_POST['companyid'];$divisionid = $_POST['divisionid'];
		$divChange 	= $_POST['divisionid'];
		
		
		if(strtolower($_GET["action"]) != "selected" and strtolower($_GET["action"]) != "findemp"){	
			
			if(strtolower(connectklola(1)) != "connected"){
				echo "<script>;alert('Please Check Connection to Database Klola');</script>";
				echo "Please Check Connection to Database Klola";exit;
			}
		}
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid	=	$_POST["tfind"];
		$load	=	"onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "findemp2"){
		$empid	=	getMycookies("empid_selected");
		$findid	=	$_POST["tfind2"];
		$load	=	"onLoad='showFind2();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid	=	$_GET["empid"];
		$empid2	=	getMyCookies("empid_selected2");
		$page	=	1;
		clearMyCookies("empid_selected");
		setMyCookies("empid_selected",$empid);
	}else if(strtolower($_GET["action"]) == "selected2"){
		$empid	=	getMycookies("empid_selected");
		$empid2	=	$_GET["empid"];	//
		$page	=	1;
		clearMyCookies("empid_selected2");
		setMyCookies("empid_selected2",$empid2);
	}else{
		clearMyCookies("empid_selected");
		clearMyCookies("empid_selected2");
	}
	


	$query	=	"select * from `tbempinfa` where `empid`='$empid'";
	$mysql	=	sql_query($query);
	$r		=	sql_fetch_array($mysql);
	$name	=	$r['firstname'];
	$name.=		(trim($r['midname']) != "")?" ".$r['midname']:"";
	$name.=		(trim($r['lastname']) != "")?" ".$r['lastname']:"";
	
	$divisionid	=	explode(",",$r['divisionid']);
	$divisionid = 	$divisionid[1];
	
	// if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}
	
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
	// if(empty($empid)){$empid="*";$name="*";} 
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
				
		/*$query="SELECT '$keico_username' AS `username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`, 
		  		`late`, `totalworking`, `projectid`, `normalhour`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, 
				`overtime`, `day`, `descr`, `temp5`, `splin`, 
				`splout`, `datem_out` FROM (" . $query . ") tbl_hist";*/
		
		$sql	=	"INSERT INTO `rpt_dailytsa` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`   
				,`timeout`, `breakout`, `breakin`, `late`, `latebreak`, `totalworking`, `projectid`, `normalhour` 
				,`splin`, `splout`, `hour_ot1`, `hour_ot2`, `hour_ot3`, `hour_ot4`, `overtime`, `datem_out` 
				,`day`, `temp5`, `descr`) {$query}";
		
		$return	=	sql_query($sql);
			
		//if(sql_error($return)) echo sql_error($return)."<br />";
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
	
	function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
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
	<p class="title_top_content">Data Change</p>
	<form method="POST" action="<?php echo $uri;?>?menu=rptachngdataa.php" name="frmTAS">
		<div id='container'>
			<div style="border:1px solid #CCC; width:1000px; overflow:auto; margin-top:20px;">
				<table width="1000" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="3" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5" colspan="3"></td>
					</tr>
					
					<tr>
						<td width="123" height="27"><strong>From ID</strong></td>
						<td width="400">
							<input name="empid" type="text" style="background:#FFF" value="<?php echo $empid;?>">
							<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
						</td>
						<td rowspan = "10">
						</td>
					</tr>
					
					<tr>
						<td width="123" height="27"><strong>To ID</strong></td>
						<td width="400">
							<input name="empid2" type="text" style="background:#FFF" value="<?php echo $empid2;?>">
							<input type="button" name="searchemp2" id="search2" value="search2" onClick="showFind2()">
						</td>
						<td rowspan = "10">
			
						</td>
					</tr>
					
				     
					
					<tr>
						<td height="27"><strong>Date</strong></td>
						<td>
							<input readonly="readonly" type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
							&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
							<input readonly="readonly" type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
						</td>
					</tr>
					
					
				
				  
				  <tr>
					<td height="5" colspan="2">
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
						<input type="submit" name="preview" id="preview" class="button_add" value="Proses" onClick="return cekDate('datepicker', 'datepicker2');" />
						<input type="submit" name="clear" id="clear" class="button_other" value="Clear">
						<input name="tag" type="hidden" id="tag" value="overtimereport">
						</td>
					  </tr>
					  <tr>
						<td height="5"></td>
					  </tr>
					</table>
					</div>		
					
					</td>
				  </tr>
				</table>
  </div>
  <div style="clear:both; height:10px;"></div>
  
</div>
</form>

<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptaklolatsa.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
<?php printListEmp("frmsearch","1");?>
</form>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>
