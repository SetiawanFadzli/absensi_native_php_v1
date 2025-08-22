<?php
	function connectklola($a,$param_menu=""){
		global $serverid; global $dbnameid; global $param;
		
		$param=$param_menu;
		// echo "Param =>".$param."<br/>";
		
		$param=$param;
		
		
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
			// echo $serverid." ".$dbnameid." ".$userid." ".$passid."";
		}
		// exit;
		//echo $serverid."<br/>";
		
		$serverid = explode(":",$serverid);
		$serverid[0].=":5506";
		// echo $serverid[0]."<br/>";
		// echo $userid."<br/>";
		// echo $passid."<br/>";
		//echo $dbnameid."<br/>";
		// $conn1 = @mysql_connect($serverid[0], $userid, $passid);
		
		
		// echo "42=>".$serverid[0];
		
		if($userid==""){
			$hasil = "Connection Failed";
		}else{
			$conn = mysql_connect($serverid[0], $userid, $passid);
			mysql_select_db($dbnameid);
			if($conn){
				// echo "Tes";  
				$hasil = "connected";
				saveDBTemp(1);
				mysql_close(@mysql_connect($serverid[0], $userid, $passid));
			}else{
				// echo "masuk sini";
				// exit;
				$hasil = "Connection Failed";
				// connectklola(1);
				
			}
		}
		
		return $hasil;
	}
	
	function saveDBTemp($a){
		global $param;
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		
		if($param=="rptdaily"){
			sql_query("DELETE from tbsyskl_leave");
		}
		
		if($param=="emp"){
			sql_query("DELETE from tbsyskl_emp");
		}
		//sql_query("DELETE from tbempinfa where LENGTH(empid) <>'4'"); //dikosongkan di tbempinfa kecuali karyawan outsourching. 
		// sql_query("UPDATE `tbempinfa` SET `empstsid`='3,Not Active'");
		// echo "param =>".$param."<br/>";
		if($param=="rptdaily"){		
			$selLeave = mysql_query("Select * from tbsyskl_leave");		
			while($data = mysql_fetch_array($selLeave)){
				// echo "INSERT INTO tbsyskl_leave VALUES('".$data['empid']."','".$data['startdate']."','".$data['enddate']."','".$data['qty']."','".$data['remarks']."') <br/>";
				sql_query("INSERT INTO tbsyskl_leave VALUES('".$data['empid']."','".$data['startdate']."','".$data['enddate']."','".$data['qty']."','".$data['remarks']."')");
			}
		}
		// exit;
		// $selEmp = mysql_query("Select * from `tbsyskl_emp` where workarea = 'Head Office' and emp_status = 'Aktif'");
		if($param=="emp"){
			$selEmp = mysql_query("Select * from `tbsyskl_emp`");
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
					if($data['empid']=="ID010005761"){
					// echo "UPDATE `tbempinfa` SET `shiftid` = '".$shift."', `divisionid` = '".$data['division']."' where `empid` = '".$data['empid']."'<br>";
					}
					if(date("Y-m-d")>="2019-05-06" && date("Y-m-d")<="2019-06-06"){
						$S="UPDATE `tbempinfa` SET `divisionid` = '".$data['division']."' where `empid` = '".$data['empid']."'";
					}else{
						// $S="UPDATE `tbempinfa` SET `shiftid` = '".$shift."', `divisionid` = '".$data['division']."' where `empid` = '".$data['empid']."'";
						$S="UPDATE `tbempinfa` SET `divisionid` = '".$data['division']."' where `empid` = '".$data['empid']."'";
					}
					
					sql_query($S);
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
				}//

				
				$selEmpHM = sql_query("Select * from `tbempinfa` where empid = '".$data['empid']."'");
				/*if($data['empid']=="2971"){
					echo "Select * from `tbempinfa` where empid = '".$data['empid']."'";
				}*/
				$numEmpHM = sql_num_rows($selEmpHM);
				
				if(strtolower($data['emp_status'])=="aktif"){
					$sts="1,Active";
				}else{
					$sts="3,Not Active";
				}
				
				$joindate=$data['joindate'];
				
				if($data['resigndate']=="" || $data['resigndate']=="0000-00-00"){
					$resigndate="2091-01-01";
				}else{
					$resigndate=$data['resigndate'];
				}
				
				$placeofjob=$data['workarea'];
				
				if($numEmpHM > 0 ){
					sql_query("UPDATE `tbempinfa` SET `divisionid` = '".$data['division']."', `empstsid`='".$sts."', `hiredate`='".$joindate."', `resigndate`='".$resigndate."', `placeofjob`='".$placeofjob."' where `empid` = '".$data['empid']."'");
				}else{
					//echo "INSERT INTO `tbempinfa`(empid,firstname, midname, lastname,userid,companyid,divisionid,deptid,positionid) VALUES('".$data['empid']."','".$strname1."','".$strname2."','".$strname3."','".$data['userid']."','".$companyids."','".$data['division']."','68,Other','".$data['title']."')"."<Br>";
					if(strtolower($data['workarea'])=="head office"){
						sql_query("INSERT INTO `tbempinfa`(empid,firstname, midname, lastname,userid,companyid,divisionid,deptid,positionid, shiftid, readertype,groupid,empstsid,hiredate) VALUES('".$data['empid']."','".$strname1."','".$strname2."','".$strname3."','".$data['userid']."','".$companyids."','".$data['division']."','4,Others','".$data['title']."','".$shift."', '4','Normal','1,Contract','".date('Y-m-d')."')");				
					}/*else{
						sql_query("UPDATE `tbempinfa` SET `divisionid` = '".$data['division']."', `empstsid`='".$sts."' where `empid` = '".$data['empid']."'");
					}*/
				}
				///exit;
			}
		}
	}	