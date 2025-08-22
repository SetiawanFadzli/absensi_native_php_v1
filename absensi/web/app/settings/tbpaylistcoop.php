<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	include "function_file/function_crypt.php";

	getSystem();
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================	

	$valuemenu="tbpaylistcoop.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Payroll";
	$menu="Cooperative";	
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$empid = $_POST['empid'];$name = $_POST['name'];$deptid = $_POST['deptid'];$titleid = $_POST['titleid'];	
	$companyid = $_POST['companyid'];$divisionid = $_POST['divisionid'];$empstsid = $_POST['empstsid'];
	
	//echo $_GET["action"];exit;
		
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
	
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	$from_month=(!empty($_POST["from_month"]))?$_POST["from_month"]:date("m");
	$from_month=ceil($from_month);
	$from_years=(!empty($_POST["from_years"]))?$_POST["from_years"]:date("Y");
	
	if($_POST["view"] or $_GET['action']=="selected" or $_GET['action']=="selected1"){
		$idemp=array();
		$month=array();
		$year=array();
		$amount=array();
		$descr=array();
		$action=array();
		$no=0;
		
		if($_GET['action']=="selected"){
		
			if($_POST['divisionid'] <> ""){
				$innerjoinA=" inner join `tbempinfa` on `tbpaycoop`.`empid`= `tbempinfa`.`empid` where 
							`tbpaycoop`.`empid`=`tbempinfa`.`empid` and `tbempinfa`.`divisionid` = '".$_POST['divisionid']."'";
			}else{
				$innerjoinA=" inner join `tbempinfa` on `tbpaycoop`.`empid`= `tbempinfa`.`empid` where 
							`tbpaycoop`.`empid`=`tbempinfa`.`empid` ";
			
			}
		}elseif($_GET['action']=="selected1"){
			if($_POST['deptid'] <> ""){
				$innerjoinA=" inner join `tbempinfa` on `tbpaycoop`.`empid`= `tbempinfa`.`empid` where 
						`tbpaycoop`.`empid`=`tbempinfa`.`empid`and `tbempinfa`.`divisionid` = '".$_POST['divisionid']."' and `tbempinfa`.`deptid` = '".$_POST['deptid']."'";
			}else{
				$innerjoinA=" inner join `tbempinfa` on `tbpaycoop`.`empid`= `tbempinfa`.`empid` where 
						`tbpaycoop`.`empid`=`tbempinfa`.`empid` and `tbempinfa`.`divisionid` = '".$_POST['divisionid']."'";			
			}
		}else{
			$innerjoinA=" inner join `tbempinfa` on `tbpaycoop`.`empid`= `tbempinfa`.`empid` where 
						`tbpaycoop`.`empid`=`tbempinfa`.`empid` ";		
		}
		if (!empty($companyid)){
			$comp=" and `tbempinfa`.`companyid`='$companyid'";
		}
		$WHERE = " And `tbpaycoop`.`month`= '$from_month' And `tbpaycoop`.`year`= '$from_years' ";
		$order = " ORDER BY `tbempinfa`.`firstname`";
		$sql= "select * from `tbpaycoop`".$innerjoinA.$comp.$WHERE.$order;

		//echo $sql."<br>";

		$exe=sql_query($sql);
		while($rexe=sql_fetch_array($exe)){
			//echo "masuk ";exit;
			$no++;
			$empid=$rexe['empid'];
			$month[$no]=$rexe['month'];
			$year[$no]=$rexe['year'];
			$amount[$no]=$rexe['amount'];
			$descr[$no]=$rexe['descr'];
			$idemp[$no]=$empid;
			//$action[$no]="c";			
			
			$query3="select * from `tbempinfa` where `empid` = '$empid'";
			$mysql3=sql_query($query3);
			$r3=sql_fetch_array($mysql3);
			$name[$no]=$r3['firstname'];
			$name[$no].=(!empty($r3['midname']))?" ".$r3['midname']:"";
			$name[$no].=(!empty($r3['lastname']))?" ".$r3['lastname']:"";
			
			//echo "id : ".$idemp[$no]." nm : ".$year[$no]." bln : ".$month[$no]."<br />";


		}
	}else if($_POST["import"]){
		import();
		
	}else if($_POST["add"]){
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbpaycoop.php");
		//echo "<script>window.location='$uri?menu=tbpaycoop.php';</script>";
		
	}
	
	if($_GET['delete']!="" and $_GET['delete']!="0"){
		$numdel = $_GET['delete'];
		$months=(!empty($_POST["from_month"]))?$_POST["from_month"]:date("m");
		$months=ceil($months);
		$years=(!empty($_POST["from_years"]))?$_POST["from_years"]:date("Y");
		
		//echo   "num ".$numUs;exit;	
		$yes=0; $fail=0; $msg="";
		
		for($i=1;$i<=$numdel;$i++){
			$empids=$_POST["empid" . $i];
			//$months=$_POST["month" . $i];
			//$years=$_POST["year" . $i];

			if($_POST["action".$i] == "on"){
				$query="DELETE FROM `tbpaycoop` WHERE `empid`='$empids' And `month`='$months' And `year`='$years'";
				//echo   "sql ".$query;exit;
				$r=sql_query($query);
				
				if(!$r){
					$msg.=" &bull; No: <b>$empids</b>, Query no respawn.<br />";

					$fail++;
				} else {
					$yes++;

					Log_User($module, $menu, $keico_username, "Delete", $empids . "-" .$months. "-" .$years);
				}
			 } 
		} // for 

		if($yes > 0 || $fail > 0){
			$msg="Yes : $yes<br />No : $fail<br />";

			if($fail > 0) $msg.="Details Process:<br />" . $msg;
		}
	
	}

	function clearCOOKIES(){
		clearMyCookies("empid");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}

	//***** Import *************************************************************************
	function import(){
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=trim(getMyCookies('keico_username'));
		$now=date("Y-m-d");
		$yes=0;
		$no=0;
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			//echo " masuk2 ".$keico_username;;
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			//echo "row: ".$highestRow."<br/>";	
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}

				$query="";
				$hal="Import Data coop request";		
				
				for ($j=0;$j<=4;$j++){
					switch ($j) {
						case 0://nik by userid
							$empid=trim($value[$j]); 
							break;
						case 2:	//amount
							$amount=trim($value[$j]);				
							$amount=($amount=="")?"0":$amount;
							$amount=round($amount);							
							break;									
						case 3://month
							$month=trim($value[$j]); 
							$month=($month=="")?"0":$month;
							break;
						case 4://tahun
							$year=trim($value[$j]); 
							$year=($year=="")?"0":$year;
							break;
						default: 
							break;									
					}
				}//end for
				
						
				if(!empty($value[0]) && $value[2]<>0){
					//echo " id : ".$empid." ,bln : ".$month." ,thn : ".$year." ,tot : ".$amount."<br />";
					$amount=encrypt($amount);
					$descr="";
					//echo " id : ".$empid." ,blv : ".$month." ,thn : ".$year." ,tot : ".$amount."<br />";exit;
					
					$s="select * from tbempinfa where userid='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$sq=@sql_fetch_array($q);
					if ($sq) {
						$empid=$sq["empid"];
					}
					
					//simpan di loan request
					$query="SELECT * FROM `tbpaycoop` WHERE `empid`='$empid' AND `month`='$month' AND `year`='$year'"; 
					$sql=@sql_query($query);
					$r=@sql_fetch_array($sql);					
					if(!$r){						
						$query="INSERT INTO `tbpaycoop` (`empid`, `month`,`year`, `amount`, `username`, `update` , `descr`) values ('$empid', '$month', ";
						$query.="'$year','$amount', '$keico_username', '$now', '$descr') ";
										
						//echo $query."<br/>";exit;
						$hasil = @sql_query($query);
					}else{
						$query="UPDATE `tbpaycoop` SET `amount`='$amount',`descr`='$descr',`username`='$keico_username',`update`='$now'";
						$query.=" WHERE `empid`='$empid' AND `month`='$month' AND `year`='$year'"; 
						
						//echo $query."<br/>";exit;
						$hasil = @sql_query($query); 
					}					
					
					if ($hasil){
						$yes++;
					}else{
						$no++;
					}					
					
				} //jika isi excell tidak kosong 
			}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				echo "Success Insert: ".$yes."<br />";
				echo "Success Update: ".$ya."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbpaylistcoop.php'>Click Me</a> if you want go to page ''Import cooperative '' again.. <br/>";
				echo $msg."<br/>";
				Log_User("-----", $hal, "-----");
			}
		}
	} //end func import
	
?>
<?php
	if($_GET['download']=="excel"){
		$mt=microtime(true);
				
			header("Content-Type: application/xls");
			header("Content-Disposition: attachment; filename={$mt}.xls");
			header("Pragma: no-cache");
			header("Expires: 0");
			
			$bl="border-left: 1px solid #666;";
			$br="border-right: 1px solid #666;";
			$bt="border-top: 1px solid #666;";
			$bb="border-bottom: 1px solid #666;";
			$bg="background: #CCC;";
			
			$output="<table><tr>";
			
			//for($i=0; $i < $numfields; $i++):
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>No.</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Process</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Date Pay</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Emp Id</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Name</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Letter Number</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Load Type</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Payment</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Installment</b></td>";
				$output.="<td style=\"$bg $bl $br $bt $bb\"><b>Notice</b></td>";
			//endfor;
			
			$output.="</tr>";
			
			$inccolor=0;
								
			while($r=sql_fetch_array($mysql)):			
				//$inccolor+=1; 
				//if (($inccolor >= $position) && ($inccolor < ($position + $this->limit))):	
					$output.="<tr>";
					
					for($j=0; $j < $numfields; $j++):
						$fieldname=sql_field_name($mysql, $j);
						$fieldtype=sql_field_type($mysql, $j);
						switch(strtolower($fieldtype)):
							case "tinyint, int, double, long, float":
								$style=" style=\"mso-number-format:\#\,\#\#0; $bl $br $bb\"";
								break;
							case "date":
								$style=" style=\"mso-number-format:\dd\ \mmmm\ \yyyy; $bl $br $bb\"";
								break;
							default:
								$style=" style=\"mso-number-format:\@; $bl $br $bb\"";
								break;
						endswitch;
						
						if(preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $value)) $style="style=\" mso-number-format:\dd\ \mmmm\ \yyyy; $bl $br $bb\"";	
						
						$output.="<td{$style}>" . $r[$fieldname] . " </td>";
					endfor;
					
					$output.="</tr>";
				//endif;
			endwhile;
			
			$output.="</table>";
			
			echo $output;
	}
?>
<html>
<head>
<title>Payroll -> Cooperative Transaction</title>
<?php echo $grabber; ?>
<script language="javascript">
$(function() {
				
			});
function checkAll(){
	varCount=parseInt(document.getElementById("no").value);
	
	for (i=1;i<=varCount;i++){
		var box=document.getElementById("action"+i);
		if (box != null){
			document.getElementById("action"+i).checked = true;
		}
	}
}

function uncheckAll(){
	varCount=parseInt(document.getElementById("no").value);
	
	for (i=1;i<=varCount;i++){
		var box=document.getElementById("action"+i);
		if (box != null){
			document.getElementById("action"+i).checked = false;
		}
	}
}
</script>
</head>

<body>
<p class="title_top_content">Cooperative Transaction List</p>

<?php
	if($msg){
?>

<div class="message-error">
	<?php echo $msg; ?>
</div>

<script>
	setTimeout("$('.message-error').fadeOut(2500)", 3500);
</script>

<?php
	}
?>

<form method="POST" action="<?php echo $uri; ?>?menu=tbpaylistcoop.php" name="frmcoop" enctype="multipart/form-data">
	<table width="930" border="0">
		<tr>
			<td><strong>Month</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				<select class="textbox" name="from_month">
					<?php
						for($i=1;$i<=12;$i++){
							$ya=($from_month + 0 == $i)?"selected":"";
							$month=(strlen($i) == 1)?"0".$i:$i;
							$nmmonth=date("F", mktime(0, 0, 0, $i, 1, 1980));
								echo "<option value='$month' $ya> $nmmonth</option>";
						}
					?>
				</select class="textbox">
				<select class="textbox" name="from_years">
					<?php
						for ($i=1980;$i<=date("Y")+5;$i++){
							$ya=($i == $from_years)?"selected":"";
								echo  "<option value='$i' $ya> $i</option>";
							}
					?>
				</select class="textbox"> &nbsp;&nbsp;&nbsp;
				<input type="submit" name="view" value="  view  " id="view"/>
			</td>
		</tr>
	</table>
	
	<br />
	<div style="clear:both"></div>
	
	<!--<div class="" style="width:98%; border:1px solid #CCC; border-radius:15px 15px 0px 0px; box-shadow:2px 1px 2px 2px rgb(204, 204, 204);">-->
	<table width="70%" cellpadding="1" cellspacing="1" bgcolor="#CCCCCC" style="border-radius:13px 13px 0px 0px;">
		<tr>
			<td colspan="10" style="background:#116B8D; height:60px;border-radius:13px 13px 0px 0px; color:#FFF; font-weight:bold;">
				<table ><!-- style = "float:right;" 
					<tr>
					</tr>-->
					<tr>
						<td onClick="checkAll()" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:100px; text-align:left; color:#FFF;">
							&nbsp;&nbsp;<img src='image/check.jpg' width='11' align='top' />&nbsp;&nbsp;Check All
						</td>				
						<td onClick="uncheckAll()" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100px; color:#FFF;">
							&nbsp;<img src='image/uncheck.gif' width='10' align='top' />&nbsp;&nbsp;UnCheck All
						</td>
						<td style = "color:#FFF;"><strong>Division</strong></td>
						<td>
							<?php
								if(strtolower($keico_username) == "everyone"){
							?>
							<input type="text" name="divisionid" id="divisionid" value="<?php echo $divisionid; ?>" style="width: 275px;" readonly>
							<?php
								} else {
							?>
							<select name="divisionid" id="divisionid" onChange="frmcoop.action='<?php echo $uri; ?>?menu=tbpaylistcoop.php&action=selected';frmcoop.submit();">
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
						<td style = "color:#FFF;"><strong>&nbsp;&nbsp; Department</strong></td>
						<td>
							<?php
								if(strtolower($keico_username) == "everyone"){
							?>
							<input type="text" name="deptid" id="deptid" value="<?php echo $deptid; ?>" style="width: 275px;" readonly>
							<?php
								} else {
							?>
							<select name="deptid" id="deptid" onChange="frmcoop.action='<?php echo $uri; ?>?menu=tbpaylistcoop.php&action=selected1';frmcoop.submit();">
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
					</tr>
		
				</table>
			</td>
		</tr>
		
		<tr style="color:#000; text-align:center; height:25px;" >
			<td style="font-family:Arial, Helvetica, sans-serif; background:url('<?php echo 'images/field.png'; ?>')">NO</td>
			<td style="background:url('<?php echo 'images/field.png'; ?>')">ACTION</td>
			<td style="background:url('<?php echo 'images/field.png'; ?>')">EMPLOYEE ID</td>
			<td style="background:url('<?php echo 'images/field.png'; ?>')">FULL NAME</td>
			<td style="background:url('<?php echo 'images/field.png'; ?>')">AMOUNT</td>
			<td style="background:url('<?php echo 'images/field.png'; ?>')">DESCR</td>
		</tr>
		<?php
			$nomor=0;
			for($i=1;$i<=$no;$i++){
				
					$nomor++;
		?>
		<tr style="color:#000; background-color:#fff;">
			<td style="text-align:center; width:2%;"><?php echo $nomor;?>
			</td>
            <td style="text-align:center; width:5%;">
				<input type="checkbox" name="action<?php echo $i;?>" id="action<?php echo $i;?>" <?php if(strtolower($action[$i]=='c')){echo "checked";}?>>
				<img src="image/edit.gif" width="18" height="18" align="center" onclick="window.location='settings.php?menu=tbpaycoop.php&action=edit&id=<?php echo $idemp[$i];?>&month=<?php echo $from_month;?>&year=<?php echo $from_years;?>'" onmouseover="this.style.cursor='pointer'" style="cursor: pointer;">
				
            </td>
            <td style="padding-left:5px; width:10%;">
            	<input name="empid<?php echo $i;?>" type="hidden" id="empid<?php echo $i;?>" value="<?php echo $idemp[$i];?>"><?php echo $idemp[$i];?>
            </td>
            <td style="padding-left:5px; width:20%;">
				<input name="name<?php echo $i;?>" type="hidden" id="name<?php echo $i;?>" value="<?php echo $name[$i];?>"><?php echo $name[$i];?>
            </td>
            <td style="padding-left:5px; text-align:right; width:10%;">
				<input name="amount<?php echo $i;?>" type="hidden" id="amount<?php echo $i;?>" value="<?php echo number_format(floatval(decrypt($amount[$i])), 0, ".", ",");?>"><?php echo number_format(floatval(decrypt($amount[$i])), 0, ".", ",");?>
			</td>	
            <td style="padding-left:5px; width:25%;">
				<input name="descr<?php echo $i;?>" type="hidden" id="descr<?php echo $i;?>" value="<?php echo $descr[$i];?>"><?php echo $descr[$i];?>            
			</td>
          </tr>
		<?php				
			//$nomor=$nomor-1;
			}
		?>
		
		<tr height="20" style="background:url('<?php echo "images/bawah.png"; ?>');">
			<td colspan="11">
				<input name="no" id="no" type="hidden" value="<?php echo $no;?>">
				<div style="height:2px;"></div>
				<div onClick="checkAll()" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:100px; text-align:left; margin-left:15px; ">
					<img src='<?php echo "image/check.jpg"; ?>' width='15' align='top' />&nbsp;&nbsp;Check All
				</div>				
				<div onClick="uncheckAll()" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:100px;">
					&nbsp;&nbsp;<img src='<?php echo "image/uncheck.gif"; ?>' width='14' align='top' />&nbsp;&nbsp;UnCheck All
				</div>
				<!--
				<div valign="bottom" onMouseOver="this.style.cursor='pointer'">
					<a href="<?php echo $uri; ?>?menu=tbpaylistcoop.php&download=excel" style="text-decoration:none">
					<img src="image/excel.gif" width="14" height="14" align="absbottom" title="Uncheck All" />
					<span style="color: #000;">Export List</span>
				</div>
				-->
				<div style="clear: both; margin-bottom: 10px;"></div>
			</td>
		</tr>
		<tr>
			<td>
				<input type="submit" name="add" value="Add" id="add" class="button_add">
			</td>
			<td>
				<input type="submit" name="delete" id="delete" value="Delete" class="button_delete" onClick="frmcoop.action='<?php echo $uri; ?>?menu=tbpaylistcoop.php&delete=<?php echo $no;?>';frmcoop.submit();">
				<!--<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>-->
			</td>
		</tr>
	</table>
	<!--</div>-->
	
	<br/>

	<table width="70%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
		<tr>
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Import Cooperative From MS. Excel</strong>
			</td>
			<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
				<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
			</td>
		</tr>
		<tr > 
			<td width="30%" height="60" >
				<input style="width:300px" type="file" name="files" id="files" >
			</td>					
			<td width="20%" height="60" style="text-align:center;">
				<input type="submit" name="import" id="import" class="button_add" value="import" />
				<!--<input type="submit" name="export" id="export" class="button_other" value="Export"/>-->
				<!--<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>-->
			</td>
		</tr>
	</table>
	
	<br/>

	<table width="70%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
		<td height="20" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
			<strong>&nbsp;&nbsp;	&nbsp;	Format Import</strong>
		</td>
		</tr>
		<tr > 
			<td width="50%" height="60" valign="center">
				<strong>&nbsp;&nbsp;	&nbsp;	Line 1 : Column Headings <br />
						&nbsp;&nbsp;	&nbsp;	Line 2 : Column Data  <br /><br />
						&nbsp;&nbsp;	&nbsp;	Column format :  <br />
						&nbsp;&nbsp;	&nbsp;  USER ID | NAME | DEDUCTION | MONTH | YEAR <br /><br />
						&nbsp;&nbsp;	&nbsp;	Information !  </strong> <br />
						&nbsp;&nbsp;	&nbsp;	Deduction : total potongan koperasi "text"| Month : Bulan Proses "text, ext: 2" | Year : Tahun Proses "text, ext: 2016"</strong> <br />

			</td>
		</tr>
	</table>

<?php	
if($msg != ""){
?>

<style>
    .close{
        position: absolute;
        top: 18px;
        left: 95%;
        border-radius: 50%;
        -moz-border-radius: 50%;
        -webkit-border-radius: 50%;
        -khtml-border-radius: 50%;
        border: 1px solid #e3e3e3;
        padding: 2px 7px 3px;
        font-size: 16px;
        font-family: arial;
        background: #e5e5e5;
        color: #fff;
    }

    .close:hover{
        background: #c3c3c3;
        color: #fff;
        cursor: pointer;
    }

    .boxErr{
        resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px;
        font-size: 12px; line-height: 18px; color: #000;
    }

    .boxMark{
        display: block;
        opacity: 0.75;
        height: 100%;
        width: 100%;
        position: absolute;
        top: 0;
        left: 0;
        background: #fff;
    }

    .boxDialog{
        display: block;
        height: 350px;
        width: 700px;
        position: absolute;
        top: 50px;
        left: 20%;
        background: #fff;
        border: 2px double #e3e3e3;
        box-shadow: 7px 7px 4px #888888;
        -moz-box-shadow: 7px 7px 4px #888888;
        -webkit-box-shadow: 7px 7px 4px #888888;
        -khtml-box-shadow: 7px 7px 4px #888888;
        border-radius: 10px;
        -moz-border-radius: 10px;
        -webkit-border-radius: 10px;
        -khtml-border-radius: 10px;
        padding: 5px 20px;
    }
</style>

<div class="boxMark"></div>
<div class="boxDialog">
    <p style="font-size: 16px; font-family: helvetica; color: red; font-weight: bold;">Message System</p>
    <div class="boxErr"><?php echo $msg; ?></div>
    <div class="close" style="">x</div>
</div>

<script>
    $(document).ready(function(e) {
        $(".close, .boxMark").click(function(){
            closeMeDialog();
        });
    });

    function closeMeDialog(){
        $(".boxMark").fadeOut("slow");
        $(".boxDialog").fadeOut("slow");
    }
</script>
<?php } ?>

</form>
</body>
</html>