<?php
	session_start();
	
	include("../common/function/function.php");
	
	$myFile = $BACKDIR . "setting/tbt.dat";
	if(!file_exists($myFile)){
		$fh = @fopen($myFile, 'w');
		$data = @fwrite($fh, "0");
		@fclose($fh);	
	}
	
	$fh = @fopen($myFile, 'r');
	$data = fread($fh, filesize($myFile));
	@fclose($fh);	
	
	if(trim($data) == "1"){		
		$thisuser=$_SESSION["keico_username"];
		$thisdate=date("Y-m-d");
		
		$myfile=$BACKDIR . "rd/".date("Ymd").".dat";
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
		$linesrows=0;
		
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
					$thisquery="insert into `tbarawdata`(`empid`, `datet`, `time`, `fk`, `trans`, `nodeid`, `event`, 
								`mode`, `proc`, `approved`, `notapproved`, `acc`, `updateid`, `username`) values 
								('$thisuserid', '$thisdt', '$thistime', '$thisfk', '0', '$thisnomachine', 'E104', 
								'$thismode', '0', 'c', 'u', 'System', '$thisdate', '$thisuser')";
					$succcess=sql_query($thisquery);
				}
			}
		}
		
		$_SESSION["linesrows"]=$thisline - 1;
	}