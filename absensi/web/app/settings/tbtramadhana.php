<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistramadhana.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Setting";
	$menu="Ramadhan";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistramadhana.php");exit();}

	if ($_POST["save"]){
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$calculation=$_POST['calculation'];
		$getmeal=$_POST['getmeal'];
	
		$cutin=$_POST['cutin'];
		$cutout=$_POST['cutout'];
		$cutbreak=$_POST['cutbreak'];
		$numShift=$_POST['num'];
		
		save();
	}else{
		//$datepicker = getMyCookies("ramadhanidatts");
		$datepicker = $_GET['startdate'];
		$enddate=$_GET['enddate'];
		$sqlquery="SELECT * FROM `tbtramadhana` WHERE `fromdate`='$datepicker' and `enddate`='$enddate'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$calculation=$data['calculation'];
			$getmeal=$data['getmeal'];
			$cutin=$data['cutin'];
			$cutout=$data['cutout'];
			$cutbreak=$data['cutbreak'];
			$shift=explode(",",$data['shift']);
			$datepicker2 = $data['enddate'];
			
		}
	}
	
	function save() {
		global $keico_username; global $now; global $msg; global $datepicker; global $datepicker2; 
		global $reoccurrence; global $calculation; global $enddate; global $updated; global $username; 
		global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $menu; global $module;global $getmeal;
		global $cutin;global $cutout;global $cutbreak;global $numShift; global $intShift;
	
		if (getMyCookies("ramadhanidatts")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$num=0;
				if($datepicker != getMyCookies("ramadhanidatts") || $datepicker2 != $_GET['enddate']){
					$query="select * from `tbtramadhana` where `fromdate`='$datepicker' and `enddate`='$enddate'";
					$mysql=sql_query($query);
					$num=sql_num_rows($mysql);
				}
				
				if($num > 0){
					echo "<script language='javascript'>alert('Duplicate data..');</script>";
					$msg="Save process fail.. Duplicate data..";
				}else{
					$sqlquery="UPDATE `tbtramadhana` SET `fromdate`='$datepicker', `enddate`=
								'$datepicker2', `calculation`='$calculation', `updated`='$now', `username`
								='$keico_username', `getmeal` = '$getmeal', `cutin` = '$cutin', `cutout` = '$cutout', `cutbreak` = '$cutbreak',";

					$shift = "";
					$nn = 0;
					
					for($intShift=0;$intShift<=$numShift;$intShift++){
						if($_POST['chk'.$intShift]=="on"){
							$nn++;
							if($nn==1){
								$shift.= $_POST['shiftname'.$intShift];
							}else{
								$shift.= ",".$_POST['shiftname'.$intShift];
							}
						}
						
					}				
					$sqlquery.="`shift`='".$shift."' ";

					$sqlquery.="WHERE `fromdate`='".getMyCookies("ramadhanidatts")."' 
								and `enddate`='".$_GET['enddate']."'";
					$aktif=1;
				}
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
				$sqlquery="INSERT INTO `tbtramadhana` (`fromdate`, `enddate`, `calculation`
						, `updated`, `username`, `getmeal`, `cutin`, `cutout`, `cutbreak`, `shift`) VALUES ('$datepicker', '$datepicker2', '$calculation', 
						'$now', '$keico_username', '$getmeal', '$cutin', '$cutout', '$cutbreak'";
				$shift = "";
				$nn = 0;
				for($intShift=0;$intShift<=$numShift;$intShift++){
					
					if($_POST['chk'.$intShift]=="on"){
						$nn++;
						if($nn==1){
							$shift.= $_POST['shiftname'.$intShift];
						}else{
							$shift.= ",".$_POST['shiftname'.$intShift];
						}
					}
					
				}
						
				$sqlquery.= ",'".$shift."')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
//		echo $sqlquery;exit;
		$hasil=sql_query($sqlquery);
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $datepicker);
				}else{
					Log_User($module, $menu, $keico_username, "Update", getMyCookies("ramadhanidatts")." => ".$datepicker);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistramadhana.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d", strtotime($datepicker) + (86400 * 29));
?>
<html>
<head>
<title>Table -> Ramadhan</title>
<?php echo $grabber; ?>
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
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		
		var el= document.getElementById(varID2);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;} else { return validate("#frmTable"); }
	}
	
	function tanyasave(){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker', 'datepicker2');
		}else{
			return false;
		}
	}
</script>
<style> 
#myScrollTable tbody {
clear: both;

height: 300px;
overflow:auto;
float:right;
width:245px;
border:1px solid #CCC;
}

#myScrollTable2 tbody {
clear: both;

height: 350px;
overflow:auto;
float:right;
width:245px;
border:1px solid #CCC;
}

</style>
</head>

<body>
<p class="title_top_content">Ramadhan</p>
<form method="POST" name="frmTable" id="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtramadhana.php&enddate=<?php echo $_GET["enddate"]; ?>">
<div style="border:1px solid #CCC; width:972px; overflow:auto">
	<table border="0">
		<tr>
			<td>
				<table width="700" border="0" cellspacing="2" cellpadding="2">
				  <tr>
					<td height="30" colspan="4" class="title_in_box1">Ramadhan Information</td>
				  </tr>
				  <tr>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
				  </tr>
				  <tr>
					<td width="126" height="27"><strong>Starting Date</strong></td>
					<td>
						<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute">
					</td>
					<td height="27" valign="top"><strong>Ending Date</strong></td>
					<td>
						<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" style="position:absolute">
					</td>
					
				  </tr>
				  <tr>
				  </tr>
				  <tr>
					<td height="27"><strong>Calculation</strong></td>
					<td>
						<input name="calculation" id="calculation" type="text" value="<?php echo $calculation; ?>" size="5" style="text-align:center" readonly />
						days
						<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*
					</span></td>
					<td></td>
					<td></td>
				  </tr>
				  <tr>
					<td height="27"><strong>All Get Meal</strong></td>
					<td>
						<select name = "getmeal">
						
							<?php
							if($getmeal=="1,yes"){$ya="selected";$ya1="";}else{$ya="";}
							if($getmeal=="2,no"){$ya1="selected";$ya="";}else{$ya1="";}
							?>
							<option value = "1,yes" <?php echo $ya;?>>1,yes</option>
							<option value = "2,no" <?php echo $ya1;?>>2,No</option>
						</select>
					</td>
					<td></td>
					<td></td>
				  </tr>	  
				  <tr>
					<td height="27"><strong>Cut In</strong></td>
					<td>
						<input type = "text" name = "cutin" value = "<?php echo $cutin;?>" maxlength="5" style = "width:50px;"/>
					</td>
					<td></td>
					<td></td>
				  </tr>	  	  
				  <tr>
					<td height="27"><strong>Cut Out</strong></td>
					<td>
						<input type = "text" name = "cutout" value = "<?php echo $cutout;?>" maxlength="5" style = "width:50px;"/>
						&nbsp;&nbsp; <Strong>Minute</strong>
					</td>
					<td></td>
					<td></td>
				  </tr>	  	  
				  <tr>
					<td height="27"><strong>Cut Break</strong></td>
					<td>
						<input type = "text" name = "cutbreak" value = "<?php echo $cutbreak;?>" maxlength="5" style = "width:50px;"/>
						&nbsp;&nbsp; <Strong>Minute</strong>
					</td>
					<td></td>
					<td></td>
				  </tr>	  	  
				  <tr>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
				  </tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:700px; overflow:hidden">
				<table width="700" border="0" cellspacing="2" cellpadding="2">
				  <tr>
					<td height="30" class="title_in_box2"></td>
				  </tr>
				  <tr>
					<th height="5" class="asADS" scope="row"></th>
				  </tr>
				  <tr>
					<td class="asADS">
					  <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
					  <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistramadhana.php'">
					  <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
					  <span style="color:#F00000;font-weight:bold"><br /><br />
						&nbsp;&nbsp;&nbsp;* = Required</span>
					</td>
				  </tr>
				  <tr>
					<th height="5" class="asADS" scope="row"></th>
				  </tr>
				</table>
			</td>
			<td>
				<table width="250" height="310" border="0" cellspacing="2" cellpadding="2">
				<tr style = "background:rgb(17, 107, 141) none repeat; height:15px; text-align:center; color:#FFF;font-weight:bold;">
				<td width = "130" height="26">Shift</td>
				<td>In</td>
				<td>Out</td>
				</tr>
				<tr>
				<td colspan="3" style = "height:318px;">
					<table cellspacing='2' cellpadding='1' border="0" id="myScrollTable" style = " width:250px; height:310px;">
					<?php
						$n=0;
						$s="SELECT DISTINCT(`shiftworkname`), `shiftin`, `shiftout` FROM `tbtshifta` WHERE `shiftworktype`='work' ";
						$q=@sql_query($s);
						while($d=@sql_fetch_array($q)){
						$n++;
						
						
						
						for($a = 0;$a<=count($shift);$a++){
//						echo strtolower($shift[$a])."==".strtolower($d['shiftworkname'])."<br>";
							if(strtolower($d['shiftworkname'])==strtolower($shift[$a])){
								$ya="checked='checked'";
								$a=count($shift);
							}else{
								$ya="";
							}
						}
					?>
				   <tr >
						<td>
							<input type="checkbox" id="chk<?php echo $n;?>" <?php echo $ya;?> name="chk<?php echo $n;?>"/>
						</td>								
				   
						<td width="140">
							<input type="text" id="shiftname<?php echo $n;?>" name="shiftname<?php echo $n;?>" value = "<?php echo $d['shiftworkname'];?>" style = "width:100px; border:none;" readonly/>
						</td>								
						<td width="80">
							&nbsp;<?php echo $d['shiftin'];?>
						</td>
						<td width="80">
							&nbsp;<?php echo $d['shiftout'];?>
						</td>
					</tr>
					<?php
						}
					?>			
					<input type="hidden" name="num" value = "<?php echo $n;?>"/>
				</table>                            
				</td>
				</tr>
				</table>
				
			</td>
		</tr>
	</table>
</div>
<script>
	$(document).ready(function(){
		var miliday = 24 * 60 * 60 * 1000;
		var dt1=new Date($("#datepicker").val());
		var dt2=new Date($("#datepicker2").val());
		
		var diff=(Date.parse(dt2) - Date.parse(dt1)) / miliday;
		
		$("#calculation").val(diff);
	});
</script>
</form>
</body>
</html>

