<?php

use Dompdf\Dompdf;

require 'vendor/autoload.php';
	
	$con=mysqli_connect("localhost", "root", "", "db_hast_dv");
	if ($con->connect_error) {
		die("Koneksi gagal: " . $conn->connect_error);
	} else {
		echo "Koneksi berhasil!";
	}

	include "function_file/function_getsys.php";
	
	require "function_file/function_paging.php";
	
	require "function_file/function_connect_db_klola.php";

	//$s="select * from `tbempinfa`";

	/*$q=sql_query($s);
	while($d=sql_fetch_array($q,1)){
		echo $d['empid'];
	}*/



	$gempid=explode("-",$_GET['empid']);




	
	$keico_username = "auto";
	$datepicker=$_GET['datepicker'];
	$datepicker2=$_GET['datepicker2'];
	$rhy="";
	if(count($gempid)=="" || count($gempid)==0){
		$EW_REPORT_TABLE_SQL_FROM = "`rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON `rpt_dailytsa_fix`.empid = `tbempinfa`.`empid` where `rpt_dailytsa_fix`.`username` = '".$keico_username."' AND `datem` BETWEEN '$datepicker' AND '$datepicker2' order by `tbempinfa`.`firstname`";
	}else{
		for($rt=0;$rt<count($gempid);$rt++){
			$gempid[$rt]=str_replace("^_^","",$gempid[$rt]);
			if($rt>=1){
				$rhy.=" OR ";
			}
			$rhy.="`tbempinfa`.`empid`='".$gempid[$rt]."'";
			
		}
		$EW_REPORT_TABLE_SQL_FROM = "`rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON `rpt_dailytsa_fix`.empid = `tbempinfa`.`empid` where `rpt_dailytsa_fix`.`username` = '".$keico_username."' AND ".$rhy." AND `datem` BETWEEN '$datepicker' AND '$datepicker2' order by `tbempinfa`.`firstname`";
	}

	//$EW_REPORT_TABLE_SQL_FROM = "`rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON `rpt_dailytsa_fix`.empid = `tbempinfa`.`empid` where `rpt_dailytsa_fix`.`username` = 'admin' AND ".$rhy." AND `datem` BETWEEN '$datepicker' AND '$datepicker2' order by `tbempinfa`.`firstname`";

	$EW_REPORT_TABLE_SQL_SELECT = "Select distinct(`rpt_dailytsa_fix`.`empid`) from  " . $EW_REPORT_TABLE_SQL_FROM;
	//echo $EW_REPORT_TABLE_SQL_SELECT;
	$QUERY=sql_query($EW_REPORT_TABLE_SQL_SELECT);
	$SR_EMPID="";
	$SR_INDEX=0;
	while($D=sql_fetch_array($QUERY,1)){
		$SR_INDEX++;
		$SF="select * from `tbempinfa` WHERE `empid`='".$D['empid']."'";
		$QF=sql_query($SF);
		$DF=sql_fetch_array($QF,1);

		$name=$DF['firstname'];
		$position=$DF['positionid'];
		$level=$DF['titleid'];
		$division=$DF['divisionid'];
		$floor = $DF['insuranceid'];

		$selShiftHM = sql_query("Select * from `tbtshifta` where `shiftgroup` = '".$DF['shiftid']."'");
		$dataShiftHM = sql_fetch_array($selShiftHM,1);
		$normal = $dataShiftHM['normal'];
		$schedule = $dataShiftHM['shiftworkname'];
		$month = date("M-y", mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2),substr($datepicker,0,4)));
		
		
		if($SR_EMPID<>$D['empid']){
			$output.="
				<table border = '0' width = '1200'>
					<tr>
						<td width = '100'></td>
						<td width = '300' style = 'text-align: left;'></td>
						<td rowspan = '8' style = 'width:500px;'>
					</td>
					<td rowspan = '8'></td>
					<td rowspan = '8'></td>
					<td rowspan = '8'></td>
					<td rowspan = '8'></td>
					<td rowspan = '8'></td>
					<td rowspan = '8'></td>
					<td rowspan = '8'></td>														
					<td rowspan = '8'></td>
					<td rowspan = '8'>
						<table>
							<tr>
								<td></td>
							</tr>
							<tr>
								<td></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td>Name</td>
					<td style = 'text-align: left;'>&nbsp;". $name."</td>
				</tr>
				<tr>
					<td>Position Title</td>
					<td style = 'text-align: left;'>&nbsp;". $position."</td>
				</tr>
				<tr>
					<td>Level</td>
					<td style = 'text-align: left;'>&nbsp;". $level."</td>
				</tr>
				<tr>
					<td>Division</td>
					<td style = 'text-align: left;'>&nbsp;". $division."</td>
				</tr>
				<tr>
					<td>Standard (hours)</td>
					<td style = 'text-align: left;'>&nbsp;".$normal."</td>
				</tr>
				<tr>
					<td>Month</td>
					<td style = 'text-align: left;'>&nbsp;".$month."</td>
				</tr>
				<tr>
					<td>Schedule</td>
					<td style = 'text-align: left;'>&nbsp;". $schedule."</td>
				</tr>
				<tr>
					<td>Floor</td>
					<td style = 'text-align: left;'>&nbsp;". $floor."</td>
				</tr>
			</table>
			";	


			$output.="<table width='1200' cellspacing='0' class='ewGrid'>
						<tr>
							<td class='ewTableHeader'>No.</td>
							<td class='ewTableHeader'>Day</td>
							<td class='ewTableHeader'>Date In</td>
							<td class='ewTableHeader'>Time In</td>
							<td class='ewTableHeader'>Late</td>
							<td class='ewTableHeader'>Date Out</td>
							<td class='ewTableHeader'>Time Out</td>
							<td class='ewTableHeader'>Early Out</td>
							<td class='ewTableHeader'>Working</td>
							<td class='ewTableHeader'>Variance</td>
							<td class='ewTableHeader'>Remarks Of Absence</td>
						</tr>";
		}


		$SR_EMPID=$D['empid'];





		$empid=$D['empid'];
		$sql 	= 	sql_query("Select * from `rpt_dailytsa_fix` where `empid` = '".$empid."' and `rpt_dailytsa_fix`.`username` = '".$keico_username."' AND `datem` BETWEEN '$datepicker' AND '$datepicker2' order by datem");
													
		if($empid2 <> $empid){
			$no	=	0;
		}
		//echo "ss";
		while($record = sql_fetch_array($sql,1)){
			//echo "Ss";
			$no++;
	
			if (@$sExport <> "") { 
				$border2 = "border:1px solid #000;";
			}
	
			$leave_yl	=	"";
			$sql2 		= 	"SELECT * FROM tbsyskl_leave where empid = '".$empid."' and startdate <= '".$record['datem']."' and enddate >= '".$record['datem']."'";
			$sqlKlola 	= sql_query($sql2);
	
			while($leaveKlola = sql_fetch_array($sqlKlola)){
				if($leave_yl == ""){
					$leave_yl = $leaveKlola['remarks'];
				}else{
					$leave_yl = $leave_yl.",".$leaveKlola['remarks'];
				}
			}
	
			if($record['day']=="0"){
				if($record['timeout'] == "" || $record['timein'] == ""){
					if($leave_yl == "") { 
						// if(strtolower($dataEmpKL['workarea'])=="head office"){
							$leave_yl = "A";
						// }
					}
				}
			}elseif(($record['day']=='2' or $record['day']=='3') && $leave_yl ==""){
				$leave_yl = $record['descr'];
			}elseif(($record['day']=='2' or $record['day']=='3') && $leave_yl !=""){
				$leave_yl = $leave_yl.",".$record['descr'];
			
			}
			
			$selisihawal 	= "";
			$working_yl 	= "";
			if(substr($record['timeout'],0,2)=="00"){
				// $record['timeout']="24:".substr($record['timeout'],3,2); 
			}
			
			if($record['timeout']<>"" && $record['timein']<>"" && $record['datem']<>"" && $record['datem_out']<>""){
				$selisihawal 	= selisihjambreak3($record['timeout'],$record['timein'],$record['datem'],$record['datem_out']);
			}else{
				$selisihawal 	= selisihjambreak2($record['timeout'],$record['timein']);
			}
				
			if($selisihawal<>"00:00" && $record['timeout']!="" && $record['timein']!=""){
				$working_yl = $selisihawal;
			}
			
			read_ramadhan($record['datem'],$record['shiftid']);	
			
			if(selisihjambreak2($working_yl,$hasil_akhir) != "00:00" &&  $record['timeout'] != ""){
				$vari= substr(selisihjambreak($working_yl,$hasil_akhir),0,1); 
			}
	
			if($record['day']<>'0'){
				$sty=" style='background-color:#CCC'";
			}elseif(($leave_yl=="A" || $vari=="-")){
				if($leave_yl<>"A" && $leave_yl<>""){
					$sty="";
				}else{
					if($leave_yl=="A"){
						$sty=" style=''";
					}else{
						$sty=" style='background-color:yellow'";
					}
				}
			}else{
				$sty="";
			}

		

		
		$output.="<tr>
			<td>".$no."</td>
			<td>".date("l", mktime(0,0,0,substr($record['datem'],5,2),substr($record['datem'],8,2),substr($record['datem'],0,4)))."</td>
			<td>". $record['datem']."</td>
			<td>".$record['timein']."</td>";
			
			$r_late="";
			$r_early="";
			if($record['late'] != "00:00" && $record['day'] == 0){
				$r_late=$record['late'];
			}	
			if($record['timeout']!="" && $record['timein']!="" && $record['day'] == 0){
				$r_early=$record['earlyout'];
			}
		
		$output.="<td>".$r_late."</td>
				<td>".$record['datem_out']."</td>
				<td>".$record['timeout']."</td>
				<td>".$record['earlyout']."</td>
		";	

		$selisihawal = "";
		$working = "";
																	
		if($record['timeout']<>"" && $record['timein']<>"" && $record['datem']<>"" && $record['datem_out']<>""){
			$selisihawal 	= selisihjambreak3($record['timeout'],$record['timein'],$record['datem'],$record['datem_out']);
		}else{
			$selisihawal 	= selisihjambreak2($record['timeout'],$record['timein']);
		}
																	
		if($selisihawal<>"00:00" && $record['timeout']!="" && $record['timein']!=""){
			$S="SELECT `shiftid` from `tbempinfa` WHERE `empid`='".$record['empid']."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q);
			$Shid=$D['shiftid'];
			$Shid=$record['shiftid'];
																		
			$dy=strtolower(substr(date("l",strtotime($record['datem'])),0,3));
																		
			if($dy=="fri"){
				$dy=$dy;
			}else{
				$dy="eve";
			}
			
			$S="SELECT * FROM `tbtshifta` WHERE `shiftworktype`='work' and `shiftday`='$dy' and `shiftworkname`='$Shid'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q);
																		
			$S2="SELECT * FROM `tbtshifta` WHERE `shiftworktype`='break' and `shiftday`='$dy' and `shiftworkname`='$Shid'";
			$Q2=sql_query($S2);
			$D2=sql_fetch_array($Q2);
			$BREAK=selisihjambreak2($D2['shiftout'],$D2['shiftin']);
																		
			if($record['late'] != "00:00" && $record['day'] == 0){
				if($record['timeout']<>"" && $record['timein']<>"" && $record['datem']<>"" && $record['datem_out']<>""){
					$selisihawal 	= selisihjambreak3($record['timeout'],$record['timein'],$record['datem'],$record['datem_out']);
				}else{
					$selisihawal 	= selisihjambreak2($record['timeout'],$record['timein']);
				}
			}else{
				if($record['timeout']<>"" && $record['timein']<>"" && $record['datem']<>"" && $record['datem_out']<>""){
					$selisihawal 	= selisihjambreak3($record['timeout'],$D['shiftin'],$record['datem'],$record['datem_out']);
				}else{
					$selisihawal 	= selisihjambreak2($record['timeout'],$D['shiftin']);
				}
			}
																		
			$working = selisihjambreak2($selisihawal, $BREAK);
			
			if($record['timein']>=$D2['shiftin'] && $record['timeout']>=$D2['shiftin']){
				$output.="<td>". $selisihawal."</td>";
			}elseif($record['timeout']>=$D2['shiftin'] && $record['timeout']<=$D2['shiftout']){
				$output.="<td>". $selisihawal."</td>";
			}else{
				IF($record['timeout']>=$D2['shiftin']){
					$output.="<td>". $working."</td>";
				}else{
					$output.="<td>". $selisihawal."</td>";
				}
			}
		}
		$r_variance="";
		if(selisihjambreak($selisihawal,$normal) != "00:00" &&  $record['timeout'] != ""){
			$r_variance=selisihjambreak($selisihawal,$hasil_akhir); //
		}

		$output.="<td>".$r_variance."</td>";

		$leave="";
		$sql2 = "SELECT * FROM tbsyskl_leave where empid = '".$empid."' and startdate <= '".$record['datem']."' and enddate >= '".$record['datem']."'";
		$sqlKlola = sql_query($sql2);
																
		while($leaveKlola = sql_fetch_array($sqlKlola,1)){
			if($leave == ""){
				$leave = $leaveKlola['remarks'];
			}else{
				$leave = $leave.",".$leaveKlola['remarks'];
			}
		}
																		
		if($record['day']=="0"){
			if($record['timeout'] == "" || $record['timein'] == ""){
				if($leave == "") { 
					// if(strtolower($dataEmpKL['workarea'])=="head office"){ //permintaan pak bowo tanggal 2019 maret 5
						$leave = "A";
					// }
				}
			}
		}elseif(($record['day']=='2' or $record['day']=='3') && $leave ==""){
			$leave = $record['descr'];
		}elseif(($record['day']=='2' or $record['day']=='3') && $leave !=""){
			$leave = $leave.",".$record['descr'];
		
		}

		$output.="<td>".$leave."</td>";

		$output.="	
		</tr>";
			
		}



	}
	//echo $EW_REPORT_TABLE_SQL_SELECT;

	






$output.="	
</table>";

	//header("Content-Disposition: attachment; filename=Master Insurance.xls");	
	//header("Content-Type: application/vnd.ms-excel");
	
	//echo $output;
	
$dompdf = new Dompdf();
$dompdf->loadHtml($output);
$dompdf->setPaper('A3', 'portrait');
$dompdf->render();
$dompdf->stream('laporan.pdf', ["Attachment" => false]);
?>

<style>
	.ewGrid{
		border-collapse: separate;
	}
	.ewTableHeader{
		background-color:#2647A0;
		color:#FFFFFF;
		border-bottom:1px solid;
		border-right:1px solid;
		border-color:#4F93E3;
		background-image:url('report/phprptimages/blue.png');
		background-repeat:repeat;
		line-height:normal;

	}
</style>
<?php
	function selisihjambreak2($jamawal,$jamahir){
		$variance = strtotime($jamawal) - strtotime($jamahir);
		$jamvariance = floor(($variance % 86400) /3600);
		$menitvariance= floor(($variance %3600) /60);
		$variance = strtotime($jamvariance.":".$menitvariance);
		$variance = date("H:i",$variance);
		
		$selisihjam=$variance;
		return $selisihjam;
		
	}
	
	function selisihjambreak3($jam_keluar,$jam_masuk,$datein,$dateout) { 
		
		list($h,$m,$s) = explode(":",$jam_masuk);
		list($yIn,$moIn,$dIn)=explode("-",$datein);
		$dtAwal = mktime($h,$m,$s,$moIn,$dIn,$yIn); 
		list($h,$m,$s) = explode(":",$jam_keluar); 
		list($yOut,$moOut,$dOut)=explode("-",$dateout);
		$dtAkhir = mktime($h,$m,$s,$moOut,$dOut,$yOut); 
		$dtSelisih = $dtAkhir-$dtAwal; $totalmenit=$dtSelisih/60; 
		$jam =explode(".",$totalmenit/60); 
		$sisamenit=($totalmenit/60)-$jam[0]; 
		$sisamenit2=$sisamenit*60; 
		$jml_jam=$jam[0]; 
		return sprintf("%02d",$jml_jam).":".sprintf("%02d",$sisamenit2); 
	}
	
	function read_ramadhan($tglskr,$shfid){
		global $datenow; global $bolramadhan;global $cutin_rmd; global $cutout_rmd; 
		global $cutbreak_rmd; global $shift_rmd; global $fromdate_rmd;global $enddate_rmd;	
		global $hasil_akhir;
		
		$bolramadhan='0';
		$cutin_rmd='0';
		$str="SELECT * FROM `tbtramadhana` where fromdate<='$tglskr' and enddate>='$tglskr'";	
		$mys=sql_query($str);
		$rd=sql_fetch_array($mys);
		
		if(date("Y-m-d")>="2019-05-06" && date("Y-m-d")<="2019-06-06"){
			$hasil_akhir="08:30";
		}else{
			$hasil_akhir="09:00";
		}
		
		if ($rd){
			$bolramadhan='1';
			$fromdate_rmd=$rd['fromdate'];
			$enddate_rmd=$rd['enddate'];
			$cutin_rmd="00:".$rd['cutin'];
			$cutout_rmd="00:".$rd['cutout'];
			$cutbreak_rmd="00:".$rd['cutbreak'];
			$shift_rmd=$rd['shift'];
			
			$shift_rmd_ex=explode(",",$shift_rmd);
			for($i=0;$i<count($shift_rmd_ex);$i++){
				if($shfid==$shift_rmd_ex[$i]){
					$S="SELECT * FROM `tbtshifta` WHERE `shiftworkname`='$shift_rmd_ex[$i]' AND `shiftworktype`='work'";
					$Q=sql_query($S);
					$D=sql_fetch_array($Q);
					$tmin=$D['shiftin'];
					$tmout=$D['shiftout'];
					
					$hasil_in=selisihjambreak2($tmin,$cutin_rmd);
					$hasil_out=selisihjambreak2($tmout,$cutout_rmd);
					$hasil_out=selisihjambreak2($hasil_out,$cutbreak_rmd);
					$hasil_akhir=selisihjambreak2($hasil_out,$hasil_in);
					// echo "awal puasa ".$rd['fromdate']." ahir ".$rd['enddate']."====> ".$tglskr."=====>".$shift_rmd."--".$hasil_akhir."--hasil in =".$hasil_in."---".$hasil_out."<br>";
					break;
				}
			}	
		}
	} 

	function selisihjambreak($jamawal,$jamahir){
		$variance = strtotime($jamawal) - strtotime($jamahir);
		if(substr($variance,0,1)=="-"){
			$min="-";
			$variance =  strtotime($jamahir) - strtotime($jamawal);
		}else{
			$min="";
		}
		$jamvariance = floor(($variance % 86400) /3600);
		$menitvariance= floor(($variance %3600) /60);
		$variance = strtotime($jamvariance.":".$menitvariance);
		$variance = date("H:i",$variance);
		$selisihjam=$min.$variance;
		return $selisihjam;
	}
?>