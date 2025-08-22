<?php
	// require ("function_file/function_connectdb2.php");
	// include "../../common/function/function.php";
	// include "../../function_file/function_getsys.php";
	
	// $myFile = "../../syshrms.dat";
	
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	// $server=$data[0];
	// $user=$data[1];
	// $pass=$data[2];
	// $DBTYPE=$data[3];
	if(strlen($_GET['nodeid'])>1){
		$nodeid="00000".$_GET['nodeid'];
	}else{
		$nodeid="000000".$_GET['nodeid'];
	}
	
	$mytext="../../setting/setip.dat";
	if (file_exists($mytext)){
		// echo "24 <br/>";
		$lines=array();
		$myrows=array();
		$rr_building=array();
		
		$fh = @fopen($mytext, 'r');
		$theData = @fread($fh, @filesize($mytext));
		@fclose($fh);
		$max=0;
		
		if(!empty($theData)){
			$lines=@explode("\n", $theData);
			for ($i=0; $i < count($lines); $i++){
				// echo "36 <br/>";
				if(!empty($lines[0])){
					$max++;
					$myrows[$i]=@explode(",", $lines[$i]);
					// $rr_building[$i]=$myrows[$i][6];
					// echo "68=>".$rr;
					$myrows_inp[$myrows[$i][0]]=$myrows[$i][4];
				}
			}
		}		
	}
	
	//echo "47 =>".$myrows_inp[1];
	//exit;
	$datepicker2=$_GET['datepicker2'];
	$server="localhost";
	$user="root";
	$pass="hastings";
	
	// echo "Server=>".$server."<br/>";
	$koneksi=mysql_connect($server, $user, $pass) or die ("Gagal Koneksi ke server.Error".mysql_error());
	$pilih_db=mysql_select_db("db_hast_dv",$koneksi) or die ("Gagal pilih database.Error".mysql_error());
	
		//require ("function_file/function_CekAccess.php");
	
	
	// getSystem();			
	
	$bl="border-left: 1px solid #666;";
	$br="border-right: 1px solid #666;";
	$bt="border-top: 1px solid #666;";
	$bb="border-bottom: 1px solid #666;";
	$brtb="border: 1px solid #666;";
	$brt=$br . " " . $bt;
	$brb=$br . " " . $bb;
	$brtb=$br . " " . $bt . " " . $bb;
	$bg="background: #CCC;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$dt="mso-number-format:d\-mmm\-yyyy";
	
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename='.$myrows_inp[$_GET['nodeid']]."_".$datepicker2.'.xls');
	$output="<table>
				<Tr>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $fw\">".$myrows_inp[$_GET['nodeid']]."</td>
				</tr>
				<tr>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $fw\">Empid</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 185px; $fw\">Nama</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 185px; $fw\">Division</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Date</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Time</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Status</td>
					
				</tr>";
				
	$S="SELECT * FROM `tbarawdata` WHERE `nodeid`='$nodeid' AND `datet`>='$datepicker2'";
	
	$Q=@mysql_query($S);
	while($D=@mysql_fetch_array($Q)){
			$empid=$D['empid'];
			$S2="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
			$Q2=@mysql_query($S2);
			$D2=@mysql_fetch_array($Q2);
			$division=$D2['divisionid'];
			$date=$D['datet'];
			$time=$D['time'];
			$nama=$D2['firstname']." ".$D2['midname']." ".$D2['lastname'];
			
			if($D['fk']=="30"){
				$status="out";
			}else{
				$status="in";
			}
			
			$output.="<tr>
							<td align=\"center\" valign=\"middle\" style=\"$brtb $fw\">".$empid."</td>
							<td align=\"center\" valign=\"middle\" style=\"$brtb width: 185px; $fw\">".$nama."</td>
							<td align=\"center\" valign=\"middle\" style=\"$brtb width: 185px; $fw\">".$division."</td>
							<td align=\"center\" valign=\"middle\" style=\"$brtb width: 185px; $fw\">".$date."</td>
							<td align=\"center\" valign=\"middle\" style=\"$brtb width: 185px; $fw\">".$time."</td>
							<td align=\"center\" valign=\"middle\" style=\"$brtb width: 185px; $fw\">".$status."</td>
						</tr>";
	}
	echo "</table>";
	echo $output;