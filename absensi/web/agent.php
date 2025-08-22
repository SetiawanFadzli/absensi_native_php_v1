<?php
	include("common/function/function.php");
	set_time_limit(7200);
	
	session_start();
	$myFile = "setting/tbt.dat";
	
	if(!file_exists($myFile)){
		$fh = @fopen($myFile, 'w');
		$data = @fwrite($fh, "0");
		@fclose($fh);	
	}
	
	$fh = @fopen($myFile, 'r');
	$data = fread($fh, filesize($myFile));
	@fclose($fh);	
	
	if(trim($data)=="1"){			
		$myFile = "syshrms.dat";
		$fh = @fopen($myFile, 'r');
		$data = @explode("^=^", fread($fh, filesize($myFile)));
		@fclose($fh);
			
		$server=$data[0];
		$user=$data[1];
		$pass=$data[2];
		$DBTYPE=$data[3];
		$db=$data[4];
		
		$koneksi=sql_connect($server, $user, $pass,$db);
		//$pilih_db=sql_select_db("hr_hrms_sgl", $koneksi);
		
		$thisuser=$_SESSION["keico_username"];
		$thisdate=date("Y-m-d");
		
		$myfile="rd/".date("Ymd").".dat";
		$thisline=0;
		
		if (file_exists($myfile)){			
			$fh = @fopen($myfile, 'r');
			$thefile = @fread($fh, @filesize($myfile));
			@fclose($fh);
			
			if(!empty($thefile)){
				$thislines=@explode("\n", $thefile);		
				$thisline=count($thislines);
			}		
		}
		
		$linesrows=0;
		if ($thisline > $linesrows){					
			insertThisRow();
		}else if($thisline < $linesrows){
			$linesrows=0;
			insertThisRow();
		}
	}
		
	function insertThisRow(){
		global $linesrows;global $thisline;global $thisrows;global $thislines;global $thisdate;
		global $thisuser;
			
		for ($irows=$linesrows; $irows < $thisline; $irows++){
			if(!empty($thislines[$irows])){			
				$thisrows=@explode(",", $thislines[$irows]);
				$thisnomachine=$thisrows[0];
				$thisnomachine=substr("0000000", 0, 7 - strlen($thisnomachine)).$thisnomachine;
				$thisuserid=$thisrows[1];
				$thisfk=$thisrows[2];
				$thisdt=$thisrows[3];
				$thistime=$thisrows[4];
				$thismode=$thisrows[5];
					
				// Pencarian user ID untuk mendapatkan No Induk Karyawan
				$thisquery="select * from `tbempinfa` where `userid` = '$thisuserid'";
				
				$thismysql=sql_query($thisquery);
				$thisexe=sql_fetch_array($thismysql);
				if($thisexe) $thisuserid=$thisexe['empid'];
				
				//$thisquery="delete from `tbarawdata` where `datet` = '$thisdt' and `time`='$thistime' and `empid`='$thisuserid'";
				//sql_query($thisquery);
				
				$thisquery="select * from `tbarawdata` where `datet` = '$thisdt' and `time`='$thistime' and `empid`='$thisuserid'";
				$q=sql_query($thisquery);	
				$c=sql_num_rows($q);
				// Memasukan data dari mesin kedalam database
				
				if($c == 0){
					if ($thisuserid!='0'){
						$thisquery="insert into `tbarawdata` (`empid`, `datet`, `time`, `fk`, `trans`, `nodeid`, `event`, ";
						$thisquery.="`mode`, `proc`, `updateid`, `username`) values ('$thisuserid', '$thisdt', '$thistime', '$thisfk', ";
						$thisquery.="'0', '$thisnomachine', 'E104', '$thismode', '0', '$thisdate', '$thisuser')";
						$succcess=sql_query($thisquery);
					}
				}
			}
		}
		
		$_SESSION["linesrows"]=$thisline - 1;
	}
?>	
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>HRIS Agent</title>
<meta http-equiv="refresh" content="15" />
<script language="javascript" src="js/time_refresh_text.js"></script>
</head>

<body>
	<center>
        <h3>Agent HRIS</h3>
        <h5>For inserting data machine to database</h5>
        <p style="font-size: 9px;">Author By IT DEPT </h5>
    </center>
</body>
</html>