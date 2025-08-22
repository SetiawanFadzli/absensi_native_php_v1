<?php
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	if ($_POST['preview']){
		$start=microtime(true);
		
		$empid = str_replace("*", "", $_POST['empid']);
		$firstname = $_POST['name'];
		$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
		$titleid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['titleid']);	
		$companyid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['companyid']);
		$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);	
		$wa = $_POST['workarea'];
		
		$posting=$_POST['posting'];
		$chkpresent=$_POST['chkpresent'];
		$chkabsent=$_POST['chkabsent'];
		$chknotworking=$_POST['chknotworking'];
		$chkleave=$_POST['chkleave'];
			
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
			
		$end=microtime(true);
		$time=$end - $start;
		
		echo "<script>window.location='$uri?menu=rptadailytsarpt.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa';</script>";
		// echo "<script>window.location='$uri?menu=rptadailytsarptdef.php&datepicker=$datepicker&datepicker2=$datepicker2&empid=$empid&chkpresent=$chkpresent&chknotworking=$chknotworking&chkabsent=$chkabsent&chkleave=$chkleave&rollback=0&divisionid=$divisionid&deptid=$deptid&posid=$titleid&wa=$wa';</script>";
	}else if($_POST["clear"]){
		$empid = "*";$name = "*";$deptid = "";$titleid = "";$companyid = "";$divisionid = ""; $wa="";
	}else{
		$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
		$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];$workarea = $_POST['workarea'];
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
		$titleid=$r['titleid'];
		$wa = $r['placeofjob'];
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
<p class="title_top_content">Daily Report</p>
<form method="POST" action="<?php echo $uri; ?>?menu=rptadailytsa.php" name="frmTAS">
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
        <input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
        <option value="" >*</option>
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
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Position</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" name="titleid" id="titleid" value="<?php echo $titleid; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
				$ada=0;
				if ($divisionid<>"") {
					$sqlquery="SELECT DISTINCT(`positionid`) FROM `tbempinfa` Where divisionid='$divisionid' ORDER BY `positionid` ASC";
					$ada=1;
				}else if (($divisionid<>"") && ($dept<>"")){
					$sqlquery="SELECT DISTINCT(`positionid`) FROM `tbempinfa` Where divisionid='$divisionid' and deptid='$deptid' ORDER BY `positionid` ASC";;
					$ada=1;
				}else{
					$sqlquery="SELECT DISTINCT(`positionid`), `descr` FROM `tbtpositiona` ORDER BY `descr` ASC";
					$ada=0;
				}
				if ($ada==1) {
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$titles=$data['positionid'];
						$titlesx=explode(",",$data['positionid']);
						$titleName=$titlesx[1];
							$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
							echo "<option value='$titles' $ya> ".$titlesx[1]."</option>";
					} 
					
				}else{
					$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
					//$sqlquery="SELECT DISTINCT(`positionid`), `descr` FROM `tbtpositiona` ORDER BY `descr` ASC";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$titleName=$data['descr'];
						$titles=$data['positionid'].','.$data['descr'];
						// $iso=array_search($titleName,$ArrTitle);
						// if($iso){
							$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
							echo "<option value='$titles' $ya> ".$data['descr']."</option>";
						// }
					} 
				}
		?>
            </select>
        <?php
			} //echo "po2s ".$titleid." ".$sqlquery." ".$ada."<br/>";
		?>
        </td>
      </tr>
	  <tr>
        <td height="27"><strong>Working Area</strong></td>
        <td>
        <?php
        	if(strtolower($keico_username) == "everyone"){
		?>
        <input type="text" name="workarea" id="workarea" value="<?php echo $workarea; ?>" style="width: 275px;" readonly>
        <?php
			} else {
		?>
        <select name="workarea" id="workarea">
            <option value="">*</option>
            <?php 
			$id=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			$sqlquery="SELECT DISTINCT(`placeofjob`) as worka FROM `tbempinfa` order by worka";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 				
				$wa=$data['worka'];				
				$ya=(strtolower($wa) == strtolower($workarea))?"selected":"";
				echo "<option value='$wa' $ya> ".$data['worka']."</option>";
				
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
        <input type="text" name="datepicker" id="datepicker" value="<?php echo date("Y-m-d");?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo date("Y-m-d");?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130">
                    <input name="chkpresent" type="checkbox" id="chkpresent" checked>&nbsp; Present
                </td>
                <td>
                    <input name="chknotworking" type="checkbox" id="chknotworking" checked>&nbsp; Not working(Off)
                </td>
              </tr>
            </table>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130">
                    <input name="chkabsent" type="checkbox" id="chkabsent" checked>&nbsp; Absent
                </td>
                <td>
                    <input name="chkleave" type="checkbox" id="chkleave" checked>&nbsp; Leave
                </td>
              </tr>
            </table>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td>
            <table>
              <tr>
                <td width="130" style="display:none">
                    <input type="checkbox" name="rollback" id="rollback"  />&nbsp; Rollback Process
                </td>
                <td>
                    
                </td>
              </tr>
            </table>        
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
<form name="frmsearch" action="<?php echo $uri; ?>?menu=rptadailytsa.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</body>
