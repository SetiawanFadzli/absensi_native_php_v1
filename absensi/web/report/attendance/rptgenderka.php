<?php
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	
	$server="localhost";
	$user="root";
	$pass="123";
	
	$koneksi=mysql_connect($server, $user, $pass) or die ("Gagal Koneksi ke server.Error".mysql_error());
	$pilih_db=mysql_select_db("db_hast_dv",$koneksi) or die ("Gagal pilih database.Error".mysql_error());
	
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
	header('Content-Disposition: attachment; filename=Gender_Data_'.$_GET["floor"].'.xls');
	
	$output="<table>
				<tr>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $fw\">Empid</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 185px; $fw\">Nama</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Division</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Deptid</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Attendance</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Floor</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Gender</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Remarks</td>
					
				</tr>";
	
	$query = "SELECT count(*) as ttlemp FROM `tbempinfa`";
			
	$execute=sql_query($query);
	$row=sql_fetch_array($execute);
	$ttlemp=$row['ttlemp'];//jumlah employee					
	
	$kode[1]="L";
	$dept[1]="Male";
	$query="SELECT DISTINCT(`tbempinfa`.`empid`) FROM `tbempinfa` INNER JOIN `tbarawdata` ON `tbempinfa`.`empid`=`tbarawdata`.`empid` WHERE `tbarawdata`.`datet`='".$_GET['startdate']."' AND `tbempinfa`.`insuranceid`='".$_GET['floor']."' ORDER BY `tbempinfa`.`firstname`";
	
	
	
	$total_male=0;
	$total_female=0;
	
	$Q_query=sql_query($query);
	WHILE($D_query=sql_fetch_array($Q_query)){
		$empid=$D_query['empid'];
		
		$S="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		
		$nama=$D['firstname']." ".$D['midname']." ".$D['lastname'];
		LIST($divid,$division)=explode(",",$D['divisionid']);
		LIST($dpid,$deptid)=explode(",",$D['deptid']);
		
		if($division==""){
			$division=$D['divisionid'];
		}
		if($deptid==""){
			$deptid=$D['deptid'];
		}
		
		$attendance="";
		$floor=$D['insuranceid'];
		$gender=$D['insurance'];
		
		$leave="";
		$sql2 = "SELECT * FROM tbsyskl_leave where empid = '".$empid."' and startdate <= '".$_GET['startdate']."' and enddate >= '".$_GET['startdate']."'";
		$sqlKlola = sql_query($sql2);
		$DKlola = sql_fetch_array($sqlKlola);
		$remarks=$DKlola['remarks'];
		
		$output.="<tr>
					<td align=\"center\" valign=\"middle\" style=\"$brtb $fw\">".$empid."</td>
					<td align=\"center\" valign=\"middle\" style=\"$brtb width: 185px; $fw\">".$nama."</td>
					<td align=\"center\" valign=\"middle\" style=\"$brtb $wd $fw\">".$division."</td>
					<td align=\"center\" valign=\"middle\" style=\"$brtb $wd $fw\">".$deptid."</td>
					<td align=\"center\" valign=\"middle\" style=\"$brtb $wd $fw\">".$attendance."</td>
					<td align=\"center\" valign=\"middle\" style=\"$brtb $wd $fw\">".$floor."</td>
					<td align=\"center\" valign=\"middle\" style=\"$brtb $wd $fw\">".$gender."</td>
					<td align=\"center\" valign=\"middle\" style=\"$brtb $wd $fw\">".$remarks."</td>
				</tr>";
					
		if(strtolower($gender)=="l"){			
			$total_male++;
		}
		
		if(strtolower($gender)=="p"){
			$total_female++;
		}
		
	}
	
	$output.="<tr><td></td></tr>";
	
	$output.="<tr>
				<td>Laki-laki</td>
				<td>:</td>
				<td>".$total_male."</td>
			</tr>";
	
	$output.="<tr>
				<td>Perempuan</td>
				<td>:</td>
				<td>".$total_female."</td>
			</tr>";
	
	
	echo "</table>";
	echo $output;
?>