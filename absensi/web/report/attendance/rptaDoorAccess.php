<?php
	
	$_SESSION["countprocess"]=0;
	
	 //include "function_file/function_cookies.php";
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	
	include "function_file/function_processa.php";
	
	//require "function_file/function_CekAccess.php";
	
	
	require "function_file/function_connect_db_klola.php";
	getSystem();
		
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	set_time_limit(7200);
	
	if ($_POST['preview']){
		$start=microtime(true);
		
		$empid = str_replace("*", "", $_POST['empid']);
		$firstname = $_POST['name'];
		$deptid =  str_replace(array("*"), array("", "-amp-"), $_POST['deptid']);
		$titleid =  str_replace(array("*"), array("", "-amp-"), $_POST['titleid']);	
		$companyid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['companyid']);
		$divisionid =  str_replace(array("*"), array("", "-amp-"), $_POST['divisionid']);	
		
		
		setMyCookies("empid", $empid);		
		setMyCookies("divisionid",$divisionid);
		setMyCookies("deptid",$deptid);
		setMyCookies("titleid",$titleid);
		setMyCookies("comp",$companyid);
		setMyCookies("mesin",$_POST['mesin']);
		


		if(($_POST['datepicker']=="")&&($_POST['datepicker2']=="")){
			$datepicker=getMyCookies("datepicker");
			$datepicker2=getMyCookies("datepicker2");
		}else{
			$datepicker =$_POST['datepicker'];
			$datepicker2 =$_POST['datepicker2'];
			setMyCookies("datepicker",$datepicker);
			setMyCookies("datepicker2",$datepicker2);
		}
		
		$startdate=$datepicker;
		$enddate=$datepicker2;
		$mesin=$_POST['mesin'];
		//echo "Empid =>".$empid."<br/>";
		// setMyCookies("empid");
		
		//echo "masuk";
		//exit;
		
		// if($_POST['type']=="pdf"){
			//echo "<script>window.location='$uri?menu=rptaDoorAccessrpt2.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&mesin=$mesin&rollback=0';</script>";
			echo "<script>window.location='$uri?menu=rptaDoorAccessrpt2_pdf.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&mesin=$mesin&rollback=0';</script>";
	/*	}else{
			echo "<script>window.location='$uri?menu=rptadooraccessrpt.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&mesin=$mesin&rollback=0';</script>";
		}*/
		
		
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = "";
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];
		
		if(strtolower($_GET["action"]) != "selected" and strtolower($_GET["action"]) != "findemp"){	
			if(strtolower(connectklola(1)) != "connected"){
				// echo "<script>;alert('Please Check Connection to Database Klola');</script>";
				// echo "Please Check Connection to Database Klola";exit;
			}	
		}
		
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
		$titleid=$r['positionid'];
	}
	
	// Pendefinisian tgl
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, $cut1, date("Y")));}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), $cut2, date("Y")));}
	// Akhir Pendefinisian tgl
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrListDiv=Cek_Access_ListDiv("",$keico_username);
	
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_ListPos($keico_username);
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
</script>
<body id="content" <?php echo $load;?>>
<p class="title_top_content">Door Access Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptadooraccess.php" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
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
                <select name="deptid" id="deptid">
                    <option value="">*</option>
                <?php
						$sqlquery="SELECT * FROM `tbtdivisiona` order by divisionname ASC";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){
							$key=$data['divisionname'];

							$ya=(strtolower($key) == strtolower($deptid))? " selected": "";

							echo "<option value='$key'{$ya}>$key</option>";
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
        <input readonly="readonly" type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
        <input readonly="readonly" type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        </td>
      </tr>     
		<tr style="display:none">
		<td height="27">
			<strong>Type</strong>
		</td>
		<td>
			<select name = "type">
				<option value = "normal" selected>Normal</option>
				<option value = "pdf">PDF</option>
			</select>
		</td>

		</tr>  
		<tr>
		<td height="27">
			<strong>Mesin no</strong>
		</td>
		
		<td>
			<select name="mesin">
			<?php
			$mytext="setting/setip.dat";
			if (file_exists($mytext)){
				$fh = @fopen($mytext, 'r');
				$theData = @fread($fh, @filesize($mytext));
				@fclose($fh);
				if(!empty($theData)){
					$lines=@explode("\n", $theData);
					?><option value="all">*</option> <?php
					for ($i=0; $i < count($lines); $i++){
						if(!empty($lines[0])){
							$max++;
							$myrows[$i]=@explode(",", $lines[$i]);
							$noMachine=$myrows[$i][0];
							?>
								<option value="<?php echo $noMachine;?>"><?php echo $noMachine;?></option>
							<?php
						}
					}
				}
			}
			?>
			</select>
			<!--<input type="text" name="mesin"></td> -->
		</td>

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
        <input type="submit" name="preview" id="preview" class="button_add" value="View Report" onClick="return cekDate('datepicker', 'datepicker2');" />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
        <input name="tag" type="hidden" id="tag" value="overtimereport">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
</form>
<!-- <span style="color:red">
	* For demo, May and Juny.
</span> -->
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptadooraccess.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>
