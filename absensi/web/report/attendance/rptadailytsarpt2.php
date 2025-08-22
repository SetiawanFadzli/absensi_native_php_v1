<?php
session_start();
ob_start();
?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php include "report/phprptinc/ewrcfg3.php"; ?>
<?php include "report/phprptinc/ewmysql.php"; ?>
<?php include "report/phprptinc/ewrfn3.php"; ?>
<?php include "function_file/function_cookies.php";?>


<link href="phprptcss/makerphp.css" type="text/css" media="screen" rel="stylesheet" />
<style type="text/css">
.organization {
	font-weight: bold;
	color: #900;
	font-size:12px;
	font-family:Tahoma, "Trebuchet MS", Arial;
}
.bground{
	background:#0033FF;
	color:#FFF;
}
</style>



<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px; display:none;">
  <br />
  <a href="rptadailya.php?export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="rptadailya.php?export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
  &nbsp;<a style="margin-right:50px;" href="rptadailya.php?fix=fix&<?php echo "datefr=$datefr&datetl=$datetl";?>">
  <button>Save to Fix Report</button></a>
  <br /><br />
</div>
<?php } ?>

<div id="report_summary" style="padding-left:10px; padding-right:10px">
<table class="ewGrid" cellspacing="0" border="1" style = "width:1324px;">
<tr>
<td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table class="ewTable ewTableSeparate" cellspacing="0" border="0" width = "100%">
<thead>
<tr class="ewTableHeader">
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground" width="20">
		No</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>No</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground" width="20">
		Day</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Day</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground">
		Date In</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Date In</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground">
		Time In</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Time In</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground">
		Late</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Late</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground">
		Date Out
		</td>
<?php } else { ?>
		<td  align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Date Out</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground">
		Time Out
		</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Time Out</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground">
		Early Out
		</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Early Out</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center"  valign="bottom" class="bground">
		Working
		</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Working</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center"  valign="bottom" class="bground">
		Variance
		</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Variance</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center"  valign="bottom" class="bground">
		Break
		</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Break</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center"  valign="bottom" class="bground">
		Remarks Of Absence
		</td>
<?php } else { ?>
		<td align="center" class="bground">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Remarks Of Absence</td>
			</tr></table>
		</td>
<?php } ?>
</tr>

  </thead>
  <tbody>
<?php		
			$n=0;
			$total_ot=0;$total_1=0;
			$total_2=0;$total_3=0;$total_4=0;
			$query_daily="select * from `hr_rpt`.`rpt_dailytsa` where `username`='$keico_username' order by `datem` asc";
				//echo $query_daily."<BR>";
			$proses=@mysql_query($query_daily);
			while($dt_day=@mysql_fetch_array($proses)){
				$arremp[$dt_day['empid']][$dt_day['datem']]=array("empid"=>$dt_day['empid'],"datem"=>$dt_day['datem'],
															"datem_out"=>$dt_day['datem_out'],"day"=>$dt_day['day'],
															"shiftid"=>$dt_day['shiftid'],"timein"=>$dt_day['timein'],
															"timeout"=>$dt_day['timeout'],"temp5"=>$dt_day['temp5'],
															"totalworking"=>$dt_day['totalworking'],"normalhour"=>$dt_day['normalhour'],
															"late"=>$dt_day['late'],"splin"=>$dt_day['splin'],"splout"=>$dt_day['splout'],
															"OV1"=>$dt_day['OV1'],"OV2"=>$dt_day['OV2'],"OV3"=>$dt_day['OV3'],
															"OV4"=>$dt_day['OV4'],"descr"=>$dt_day['descr']);
			}
			
			$query_sum=" select `tbempinfa`.`empid`, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`,
						 `tbempinfa`.`cardid`, `tbempinfa`.`deptid`, `tbempinfa`.`placeofjob`  from `hr_emp`.`tbempinfa`".$where;
			//echo $query_sum."</br>";
			$ono_sum=@mysql_query($query_sum);
			$sum=@mysql_num_rows($ono_sum);
			while($data_sum=@mysql_fetch_array($ono_sum)){ $n++;
				$Employee=$data_sum['empid'];// echo "jumlah :  $sum => employee ====> $n. ".$Employee." <BR>";
				$Emp_Name=$data_sum['firstname'];
				$Emp_Name.=(!empty($data_sum['midname']))?" ".$data_sum['midname']:"";
				$Emp_Name.=(!empty($data_sum['lastname']))?" ".$data_sum['lastname']:"";
				$cardid=(!empty($data_sum['cardid']))?" ".$data_sum['cardid']:"Card ID Empty";
				$deptid=(!empty($data_sum['deptid']))?$data_sum['deptid']:"";
				$department=explode(",",$deptid);
				$placejob=$data_sum['placeofjob'];
				
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#999999\" colspan=\"22\" $sItemRowClass style='padding-left:10px; border:1px solid #000;'><b>$Employee    :  $Emp_Name   :   $cardid Site : $placejob</b></td>";
				echo "</tr>";	
				
				for($a=1;$a<=$months;$a++){
					$tgl=date("Y-m-d",mktime(0,0,0,substr($d_start,5,2),substr($d_start,8,2)+$a-1,substr($d_start,0,4)));
					$datem=$arremp[$Employee][$tgl]['datem'];
					$datem_out=$arremp[$Employee][$tgl]['datem_out'];
					$day=$arremp[$Employee][$tgl]['day'];
					$shiftid=$arremp[$Employee][$tgl]['shiftid'];
					$timein=$arremp[$Employee][$tgl]['timein'];
					$timeout=$arremp[$Employee][$tgl]['timeout'];
					$temp5=$arremp[$Employee][$tgl]['temp5'];
					$totalworking=$arremp[$Employee][$tgl]['totalworking'];
					$normalhour=$arremp[$Employee][$tgl]['normalhour'];
					$late=$arremp[$Employee][$tgl]['late'];
					$slpin=$arremp[$Employee][$tgl]['splin'];
					$splout=$arremp[$Employee][$tgl]['splout'];
					$overtime=$arremp[$Employee][$tgl]['overtime'];
					$descr=$arremp[$Employee][$tgl]['descr'];
					$OV1=$arremp[$Employee][$tgl]['OV1'];
					$OV2=$arremp[$Employee][$tgl]['OV2'];
					$OV3=$arremp[$Employee][$tgl]['OV3'];
					$OV4=$arremp[$Employee][$tgl]['0V4'];
				/*$query_daily="select * from `hr_rpt`.`rpt_dailytsa` where `username`='$keico_username' and `empid`='$Employee' and 
								(`datem` between '$datefr' and '$datetl') order by `datem` asc"  ;echo $query_daily."<BR>";
				$proses=@mysql_query($query_daily);
				while($dt_day=@mysql_fetch_array($proses)){*/
					$ot1=($OV1=='0')?"-":$OV1;
					$ot2=($OV2=='0')?"-":$OV2;
					$ot3=($OV3=='0')?"-":$OV3;
					$ot4=($OV4=='0')?"-":$OV4;
					$otindex=($ot1 * 1.5) + ($ot2 * 2) + ($ot3 * 3) + ($ot4 * 4);
					
					echo "<tr>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$Employee."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$Emp_Name."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$department[1]."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' >
								<b>".date("d M y",strtotime($datem))."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' >
								<b>".date("d M Y",strtotime($datem_out))."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$day."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$shiftid."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$timein."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$timeout."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$temp5."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$totalworking."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$normalhour."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$late."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$splin."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$splout."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color'><b>".$overtime."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$ot1."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$ot2."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$ot3."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$ot4."</b></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><b>".$otindex."</b></td>";
					echo "<td $sItemRowClass align='left' style='$border $color' ><b>".$descr."</b></td>";
					echo "</tr>";
					$total_1+=$OV1;
					$total_2+=$OV2;
					$total_3+=$OV3;
					$total_4+=$OV4;
					$total_ot+=$overtime;
					$total_index+=$otindex;
					
					if(isset($_GET['fix'])){
						$s="DELETE FROM `hr_rpt`.`rpt_dailytsa_fix` where empid='$Employee' and datem between '$datefr' and '$datetl'";
						@mysql_query($s);
					
						$s="insert into `hr_rpt`.`rpt_dailytsa_fix` (`username`, `empid`, `datem`, `shiftid`, `leaveid`, `timein`, `timeout`,
							`breakout`, `breakin`, `late`, `totalworking`, `projectid`, `normalhour`, `hour_ot1`, `hour_ot2`, `hour_ot3`, 
							`hour_ot4`, `overtime`, `day`, `spl_ot`, `descr`, `temp1`, `temp2`, `temp3`, `temp4`, `temp5`, `remark`, 
							`splin`, `splout`, `datem_out`, `earlyout`, `nodein`, `nodeout`, `OV1`, `OV2`, `OV3`, `OV4`)
							values ('$keico_username', '$Employee', '$dt_day[datem]', '$dt_day[shiftid]', '$dt_day[leaveid]', 
							'$dt_day[timein]', '$dt_day[timeout]', '$dt_day[breakout]', '$dt_day[breakin]', '$dt_day[late]', 
							'$dt_day[totalworking]', '$dt_day[projectid]', '$dt_day[normalhour]', '$dt_day[hour_ot1]', '$dt_day[hour_ot2]', 
							'$dt_day[hour_ot3]', '$dt_day[hour_ot4]', '$dt_day[overtime]', '$dt_day[day]', '$dt_day[spl_ot]', 
							'$dt_day[descr]', '$dt_day[temp1]', '$dt_day[temp2]', '$dt_day[temp3]', '$dt_day[temp4]', '$dt_day[temp5]', 
							'$dt_day[remark]', '$dt_day[splin]', '$dt_day[splout]', '$dt_day[datem_out]', '$dt_day[earlyout]', 
							'$dt_day[nodein]', '$dt_day[nodeout]', '$dt_day[OV1]', '$dt_day[OV2]', '$dt_day[OV3]', '$dt_day[OV4]')";
						
						@mysql_query($s);
						//echo $s."<br>";
					}
					
				}
				
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" colspan=\"12\" ><b>Total</b></td>";
				echo "</tr>";
				
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" colspan=\"22\" ></td>";
				
				echo "</tr>";
				
			}
			//echo $output;
			if(isset($_GET['fix'])){
				echo "<script>alert('Fix data has been saved');</script>";
			}	
			//clearMyCookies("where");	

    ?>
  </tbody>
</table>
</div>
</td>
</tr>
</table>
</div>
</td>
</tr>
</table>
</div>
