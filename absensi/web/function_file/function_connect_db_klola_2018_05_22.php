<?php

	function connectklola($a){
		$myFile = "setting/tbt2.dat";
		if (file_exists($myFile)){		
			
			$fh = @fopen($myFile, 'r');
			$thefile = @fread($fh, @filesize($myFile));
			@fclose($fh);
				
			if(!empty($thefile)){
				
				$CONTENTS=@explode("^_^", $thefile);	
			
				$CONTENT=count($CONTENTS);
				$serverid=$CONTENTS[0];
				$dbnameid=$CONTENTS[1];
				$userid=$CONTENTS[2];
				$passid=$CONTENTS[3];
			}		
			//echo $serverid." ".$dbnameid." ".$userid." ".$passid."";
		}
		//echo $serverid."<br/>";
		
		$serverid = explode(":",$serverid);
		$serverid[0].=":5506";
		//echo $serverid[0]."<br/>";
		//echo $userid."<br/>";
		//echo $passid."<br/>";
		//echo $dbnameid."<br/>";
		// $conn1 = @mysql_connect($serverid[0], $userid, $passid);
		//3396000
		
		$conn = @mysql_connect($serverid[0], $userid, $passid);
		@mysql_select_db($dbnameid);
		
		if($conn){
			
			$hasil = "connected";
			saveDBTemp(1);
			mysql_close(@mysql_connect($serverid[0], $userid, $passid));
		}else{
			$hasil = "Connection Failed";
			// connectklola(1);
			
		}
		
		return $hasil;
	}
	
	function saveDBTemp($a){
		// echo "masuk";

		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		
		sql_query("DELETE from tbsyskl_leave");
		sql_query("DELETE from tbsyskl_emp");
		//sql_query("DELETE from tbempinfa where LENGTH(empid) <>'4'"); //dikosongkan di tbempinfa kecuali karyawan outsourching. 
		sql_query("UPDATE `tbempinfa` SET `empstsid`='3,Not Active'");
		
		$selLeave = mysql_query("Select * from tbsyskl_leave");
		
		while($data = mysql_fetch_array($selLeave)){
			// echo "Masuk Sini";
			sql_query("INSERT INTO tbsyskl_leave VALUES('".$data['empid']."','".$data['startdate']."','".$data['enddate']."','".$data['qty']."','".$data['remarks']."')");
		}
		
		$selEmp = mysql_query("Select * from `tbsyskl_emp` where workarea = 'Head Office' and emp_status = 'Aktif'");
		$c=mysql_num_rows($selEmp);
		//echo $c;
		while($data = mysql_fetch_array($selEmp)){
		//ECHO $data['shift']."','".$data['workarea'] ."<BR/>";
		//echo 	"WW -> INSERT INTO tbsyskl_emp ('empid','fullname','spvlevel','division','title','shift','workarea') VALUES('".$data['empid']."','".$data['fullname']."','".$data['spvlevel']."','".$data['division']."','".$data['title']."','".$data['shift']."','".$data['workarea']."') <br/>";
			sql_query("INSERT INTO tbsyskl_emp (`empid`,`fullname`,`spvlevel`,`division`,`title`,`shift`,`workarea`) VALUES('".$data['empid']."','".$data['fullname']."','".$data['spvlevel']."','".$data['division']."','".$data['title']."','".$data['shift']."','".$data['workarea']."')");
			if($data['shift']!=""){
				$shift = "";
				if($data['shift']=="1"){
					$shift = "staff800";
				}else{
					$shift = "staff830";
				}
				//echo "UPDATE `tbempinfa` SET `shiftid` = '".$shift."', `divisionid` = '".$data['division']."' where `empid` = '".$data['empid']."'<br>";
			
				sql_query("UPDATE `tbempinfa` SET `shiftid` = '".$shift."' where `empid` = '".$data['empid']."'");
			}
			$strname = explode(" ",$data['fullname']);
			
			$strname1="";
			$strname2="";
			$strname3="";
			
			if(count($strname) >= 1){
				$strname1 = $strname[0];
				
			}
			if(count($strname) >= 2){
				$strname2 = $strname[1];
			}
			if(count($strname) >= 3){
				$strname3 = $strname[2]." ".$strname[3]." ".$strname[4];
			}

			
			$selEmpHM = sql_query("Select * from `tbempinfa` where empid = '".$data['empid']."'");
			$numEmpHM = sql_num_rows($selEmpHM);
			
			if($numEmpHM > 0 ){
				sql_query("UPDATE `tbempinfa` SET `divisionid` = '".$data['division']."', `empstsid`='1,Contract' where `empid` = '".$data['empid']."'");
				
			}else{
				//echo "INSERT INTO `tbempinfa`(empid,firstname, midname, lastname,userid,companyid,divisionid,deptid,positionid) VALUES('".$data['empid']."','".$strname1."','".$strname2."','".$strname3."','".$data['userid']."','".$companyids."','".$data['division']."','68,Other','".$data['title']."')"."<Br>";
				sql_query("INSERT INTO `tbempinfa`(empid,firstname, midname, lastname,userid,companyid,divisionid,deptid,positionid, shiftid, readertype,groupid,empstsid,hiredate) VALUES('".$data['empid']."','".$strname1."','".$strname2."','".$strname3."','".$data['userid']."','".$companyids."','".$data['division']."','68,Other','".$data['title']."','".$shift."', '4','Normal','1,Contract','".date("Y-m-d")."')");				
			}
			///exit;
		}		
	}	