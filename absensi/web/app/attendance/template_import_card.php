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
	
	$server="localhost";
	$user="root";
	$pass="123";
	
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
	header('Content-Disposition: attachment; filename=example_TOTAL_ANNUAL_MANUAL.xls');
	$output="<table>
				<tr>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $fw\">Userid</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 185px; $fw\">Nama</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Empid</td>
					
				</tr>";
				
	$S="SELECT * FROM `tbempinfa`";
	$Q=@mysql_query($S);
	while($D=@mysql_fetch_array($Q)){
			$userid=$D['userid'];
			$cardid=$D['cardid'];
			$empid=$D['empid'];
			$nama=$D['firstname']." ".$D['midname']." ".$D['lastname'];
			$output.="<tr>
							<td align=\"center\" valign=\"middle\" style=\"$brtb $fw\">".$userid."</td>
							<td align=\"center\" valign=\"middle\" style=\"$brtb width: 185px; $fw\">".$nama."</td>
							<td align=\"center\" valign=\"middle\" style=\"$brtb $wd $fw\">".$empid."</td>
						</tr>";
	}
	echo "</table>";
	echo $output;