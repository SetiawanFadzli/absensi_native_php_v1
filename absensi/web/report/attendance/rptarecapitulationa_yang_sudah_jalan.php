<?php
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	require "function_file/function_connect_db_klola.php";
	getSystem();
	
	set_time_limit(7200);
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//===========================	
	//
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	
	/*if(substr($datepicker2,5,2) > substr($datepicker,5,2) and substr($datepicker2,8,2) > substr($datepicker,8,2)){
		echo "<script language='javascript'>alert('Maximum 31 day...!'); window.location='".$_SERVER["PHP_SELF"]."?menu=rptarecapitulationa.php';</script>";
	}*/	
	
	if ($_POST["preview"]){
		$start=microtime(true);
		$empid = str_replace("*", "", $_POST['empid']);
		$deptid =  $_POST['deptid'];
		$titleid =  $_POST['titleid'];
		$companyid =  $_POST['companyid'];
		$divisionid =  $_POST['divisionid'];	

		$TEMP=array("nik" => $empid, "company" => $companyid, "division" => $divisionid, 
					"department" => $deptid, "title" => $titleid);
		
		
		$end=microtime(true);
		
		
		$empid = $TEMP["empid"];
		// $empid="ID011800146";
		$companyid =  $TEMP["company"];
		$divisionid =  $TEMP["division"];	
		$deptid =  $TEMP["department"];
		$titleid =  $TEMP["title"];	
				
		setMyCookies("empid", $empid);		
		setMyCookies("divisionid",$divisionid);
		setMyCookies("comp",$companyid);
		
		$rty=ceil(substr($_POST['datepicker'],5,2)) - 1;
		// $xfv=ceil(substr($rty,5,2))-1;
		$xfv_m=sprintf("%02d", $rty);
		
		$rty2=ceil(substr($_POST['datepicker2'],5,2)) - 1;
		// $xfv2=ceil(substr($rty2,5,2))-1;
		$xfv_m2=sprintf("%02d",$rty2);
		
		$datepicker =substr($_POST['datepicker'],0,4)."-". $xfv_m ."-".substr($_POST['datepicker'],8,2);
		
		// echo "XFV_M2 =>".$xfv_m2."<br/>";
		if($xfv_m2=="03" || $xfv_m2=="02"){
			// echo "masuk";
			$datepicker2 =substr($_POST['datepicker2'],0,4)."-02-28";
		}else{
			$datepicker2 =substr($_POST['datepicker2'],0,4)."-". $xfv_m2 ."-".substr($_POST['datepicker2'],8,2);
		}
		
		// echo $datepicker;
		// $empid="ID011800156";
		
		if($xfv_m<>"00"){
			// echo "masuk sini";
			$datepicker=substr($_POST['datepicker'],0,4)."-01-01";
			// exit;
			ExecuteData("daily");
		}
		
		// exit;//
		$start=microtime(true);
		$empid = str_replace("*", "", $_POST['empid']);
		$deptid =  $_POST['deptid'];
		$titleid =  $_POST['titleid'];
		$companyid =  $_POST['companyid'];
		$divisionid =  $_POST['divisionid'];	

		$TEMP=array("nik" => $empid, "company" => $companyid, "division" => $divisionid, 
					"department" => $deptid, "title" => $titleid);
		
		//ExecuteData("recap", 1);
		$end=microtime(true);
		//echo "Proses report memakan waktu " . ($end - $start) . "ms<br />";
		
		$empid = $TEMP["empid"];
		$companyid =  $TEMP["company"];
		$divisionid =  $TEMP["division"];	
		$deptid =  $TEMP["department"];
		$titleid =  $TEMP["title"];	
				
		setMyCookies("empid", $empid);		
		setMyCookies("divisionid",$divisionid);
		setMyCookies("comp",$companyid);


		if(($_POST['datepicker']=="")&&($_POST['datepicker2']=="")){
			$datepicker=getMyCookies("datepicker");
			$datepicker2=getMyCookies("datepicker2");
		}else{
			$datepicker =$_POST['datepicker'];
			$datepicker2 =$_POST['datepicker2'];
			setMyCookies("datepicker",$datepicker);
			setMyCookies("datepicker2",$datepicker2);
		}
		
		
		
		
		ExecuteData("daily");
		
		if($_POST['type']=="pdf"){
			header("location:".$uri."?menu=rptarecapitulationarptPDF.php&startdate=$startdate&enddate=$enddate");		
		}else{
			header("location:".$uri."?menu=rptarecapitulationarpt.php&startdate=$startdate&enddate=$enddate");		
		}
	} else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];
		
		/*if(strtolower(connectklola(1)) != "connected"){
			echo "<script>;alert('Please Check Connection to Database Klola');</script>";
			echo "Please Check Connection to Database Klola";exit;   . 
		}*/		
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
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}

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
	
	// Pendefinisian tgl
	$dtinc=(date("d") > $cut1)?0:1;
	
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - $dtinc, $cut1, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + (1 - $dtinc), $cut2, date("Y")));}
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if(empty($empid)){$empid="*";$name="*";} 
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
<head>
<title>Attendance - Report Weekly</title>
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
	
	function tanyasave(){
	

		var date = document.getElementById("datepicker").value;
		var date2 = document.getElementById("datepicker2").value;
		//str = date2;
		
		
		//document.write(date2.substr(5,2));
		//alert('TEST'); 
		//document.location.href='?menu=rptarecapitulationa.php';
		//return validate("#frmTAS");
		
		if(date2.substr(5,2) > date.substr(5,2) && date2.substr(8,2) > date.substr(8,2)){
			alert('Maximum 31 day...!'); 
			return false;
			//document.location.href='?menu=rptarecapitulationa.php';
		}
	}

</script>
</head>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Recapitulation Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptarecapitulationa.php" name="frmTAS" id="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr style = "display:none;">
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
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr style = "display:none;">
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
		?>
        <input type="text" name="divisionid" id="divisionid" value="<?php echo $divisionid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
                <select name="divisionid" id="divisionid">
                    <option value="">*</option>
                <?php
						$sqlquery="SELECT * FROM `tbtdivisiona` order by divisionname ASC";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){
							$key=$data['divisionname'];

							$ya=(strtolower($key) == strtolower($divisionid))? " selected": "";

							echo "<option value='$key'{$ya}>$key</option>";
						}
				?>
			</select>
        <?php
			}//
		?>
        </td>
      </tr>     
	  
	  
	  <tr>
        <td height="27"><strong>Date</strong></td>
        <td><input readonly="readonly" type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
          <input readonly="readonly" type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
		  <strong style = "color: #C00;">* Maximum 31 day.</strong>
		  </td>
      </tr>
		<tr style="display:none">
		<td height="27">
			Type
		</td>
		<td>
			<select name = "type">
				<option value = "normal" selected>Normal</option>
				<option value = "pdf">PDF</option>
			</select>
		</td>

		</tr>	  
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return tanyasave();return cekDate('datepicker', 'datepicker2');"/ />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
        </td>
      </tr>
	  <tr>
		<td style="color:red">
			* This process will take a long time because processing previous month
		</td>
	  </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptarecapitulationa.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</html>
