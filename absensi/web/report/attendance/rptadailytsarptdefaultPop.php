	<link rel="stylesheet" type="text/css" href="common/style/jquery.ad-gallery.css">
	<link rel="stylesheet" type="text/css" href="common/style/styles.css" />
	<link rel="stylesheet" href="common/style/colorbox.css" />
	<link rel="stylesheet" type="text/css" href="common/style/demo.css" />
	<link rel="stylesheet" type="text/css" href="common/style/quake.slider.css" />
	<script type="text/javascript" src="common/script/jquery-1.3.2.js"></script>
	<script type="text/javascript" src="common/script/jquery-ui-1.7.2.custom.min.js"></script>
	<script type="text/javascript" src="common/script/jquery.min.js"></script>
	<script type="text/javascript" src="common/script/jquery.js"></script>
	<script type="text/javascript" src="common/script/jquery.fusioncharts.js"></script>
	<script type="text/javascript" src="common/script/FusionCharts.js"></script>
	<script type="text/javascript" src="common/script/quake.slider-min.js"></script>
	<script type="text/javascript" src="common/script/jquery.colorbox-min.js"></script>	

	<script type="text/javascript">	
	$(document).ready(function () {            
		$('.quake-slider').quake({ effects: ['swirlFadeIn', 'swirlFadeOut'],
			thumbnails: true,
			captionOpacity: '0.7'
		});				
		
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"95%", 
			height:"90%", 
			transition:"flat", 
			scrolling : true
		});
	});
		
	</script>

<form method="POST" action="<?php echo $uri; ?>?menu=rptadailytsarptdefault.php" name="frmTAS">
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
			<input name="empid" type="text" style="background:#FFF" value="<?php echo $empid2; ?>" readonly>
			<input type="hidden" name="searchemp" id="search" value="search" onClick="showFind()">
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
			<td height="27" valign="middle"><strong>Date In</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
				<input type="text" name="datepicker" id="datepicker" value="<?php echo $datein;?>" onFocus="this.select();">
				&nbsp;&nbsp;&nbsp;<strong>Date Out</strong>&nbsp;&nbsp;&nbsp; 
				<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $dateout;?>" onFocus="this.select();">

			<?php
				} else {
			?>
			<input type="text" name="datepicker" id="datepicker" value="<?php echo $datein;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
			&nbsp;&nbsp;&nbsp;<strong>Date Out</strong>&nbsp;&nbsp;&nbsp; 
			<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $dateout;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
			<?php
			}
			?>
			</td>
		  </tr>
		  <tr>
			<td height="27"><strong>Shift</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="shift" id="shift" value="<?php echo $shift; ?>" style="width: 275px;" readonly>
			<?php
				} else {
			?>

			<select name="shift" id="shift">
				<?php 
				$sqlquery="SELECT DISTINCT (`tbtshifta`.`shiftworkname`) FROM `tbtshifta` order by shiftworkname asc";
				//$sqlquery="SELECT * FROM `tbtshifta` ORDER BY 'shiftid' asc";
				$Rquery=sql_query($sqlquery);
				echo"<option value=''>Off</option>";
				while($data=sql_fetch_array($Rquery)){ 			
				echo $shift."<br>";
					$ya=(strtolower($shift)==strtolower($data['shiftworkname']))?"selected":"";
					$shift2=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
					
					echo "<option value'".$data["shiftworkname"]."' $ya> $shift2</option>";
				}//end whi

				?>
			</select>
			<?php
				}
			?>
			<input type="hidden" name="shift2" id="shift2" value="<?php echo $shift; ?>" style="width: 275px;" readonly>
			</td>
		  </tr>

			<tr>
			<td height="27"><strong>TIME</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="IN" id="IN" value="<?php echo $IN; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="IN" id="IN" value="<?php echo $IN; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;&nbsp;
						<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="OUT" id="OUT" value="<?php echo $OUT; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="OUT" id="OUT" value="<?php echo $OUT; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>

			</td>
		  </tr>	

		  <tr>
			<td height="27"><strong>BREAK</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="BREAKIN" id="BREAKIN" value="<?php echo $BREAKIN; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="BREAKIN" id="BREAKIN" value="<?php echo $BREAKIN; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;&nbsp;
						<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="BREAKOUT" id="BREAKOUT" value="<?php echo $BREAKOUT; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="BREAKOUT" id="BREAKOUT" value="<?php echo $BREAKOUT; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			</td>
		  </tr>
		  
		  <tr>
			<td height="27"><strong>Overtime</strong></td>
			<td>
			<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="OTIN" id="OTIN" value="<?php echo $OTIN; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="OTIN" id="OTIN" value="<?php echo $OTIN; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;&nbsp;
						<?php
				if(strtolower($keico_username) == "everyone"){
			?>
			<input type="text" name="OTOUT" id="OTOUT" value="<?php echo $OTOUT; ?>" style="width: 10%" maxlength="5" readonly>
			<?php
				} else {
			?>
				<input type="text" name="OTOUT" id="OTOUT" value="<?php echo $OTOUT; ?>" style="width: 10%" maxlength="5">
			<?php
				}
			?>
			
			&nbsp;&nbsp;&nbsp;
			<input name="mealOT" type="checkbox" id="mealOT" <?php if(strtolower($chkOT) == "1") echo "checked";?>>
			<strong>Meal (for payroll)</strong>
			
			</td>
		  </tr>
		  <tr>
			<td height="27">
				<strong>Leave</strong>
			</td>
			<td>
				<select name="leave" id="leave">
					<?php
					  $sqlquery="SELECT * FROM `tbtleavea` order by leaveid";
					  $Rquery=sql_query($sqlquery);
					  echo"<option value=''></option>";
					 
						while($data=sql_fetch_array($Rquery)){ 
							$leave2=$data['leaveid'].",".$data['leavename'];
							$leave_name=$data['leavename'];
							if (strtolower($leave) == strtolower($leave2)) { 
								$ya="selected";
							}else{ 
								$ya="";
							}
							echo "<option value='$leave2' $ya>$leave_name</option>";
						}
					?>
				</select>
				<input type="hidden" name="leave2" id="leave2" value="<?php echo $leave; ?>" style="width: 275px;" readonly>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				<input name="mealLeave" type="checkbox" id="mealLeave" <?php if(strtolower($chkleave) == "1") echo "checked";?>>
				<strong>Meal (for payroll)</strong>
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
			<input type="submit" name="save" id="save" class="button_add" value="Save" onClick="return cekDate('datepicker', 'datepicker2');" />
			</td>
		  </tr>
		  <tr>
			<td height="5"></td>
		  </tr>
		</table>
	  </div>
	</div>
</form>