<?php
	$output="";

	$query = "select `birthday`, `address1`, `hometown`, `hometelp` from `tbemppersinfa` 
				WHERE `empid` = '$empid'";
	
	$mysql= sql_query($query);
	$row = sql_fetch_array($mysql);
	$birthday = $row['birthday'];
	$address = $row['address1'];
	$hometown = $row['hometown'];
	$hometelp = $row['hometelp']; 
	
	//get nama company //Habis masa kontrak //Set alert
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$company2=Cek_Access_ListComp("[tbempinfa].[companyid]",$keico_username);
	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$division2=Cek_Access_ListDiv("[tbempinfa].[divisionid]",$keico_username);
	
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$dept2=Cek_Access_ListDept("[tbempinfa].[deptid]",$keico_username);
	
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$title2=Cek_Access_ListTitle("[tbempinfa].[titleid]",$keico_username);
	
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	$pos2=Cek_Access_ListPos("[tbempinfa].[positionid]");
	
	$i=0;
	$x=0;
	$alert=0;

    if($keico_username == "everyone")
        $valid=" AND 1=0";
    else
        $valid=" AND 1=1";

	$query="select `empid`, `firstname`, `midname`, `lastname` from `tbempinfa` where 
			($company) and ($division) and ($dept) and ($pos) and `empstsid`<>'3,not active' AND `empstsid`<>'2,Permanent'{$valid} order by `empid` asc";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){		
		$query="select `empid`, `flags`, `datetl`, `nocontract`, `empstsid` from `tbempappointltra` 
				where `empid`='".$r['empid']."' order by `datetl` desc";
		
		$mysql2=sql_query($query);
		$z=sql_fetch_array($mysql2);
		//ada peringatan -30 hari sebelum tanggal end	
		if($z){
			list($a, $b, $c)=explode("-", $z["datetl"]);
			
			$dateExp=date("Y-m-d", mktime(0, 0, 0, $b, $c - 30, $a));
			
			if ($now >= $dateExp){
				$alert=1;
				
				$i++;
				
				$query="select `empid` from `tbnotisenda` where `codeid`='EC' and `empid` ='" . 
						 $r['empid'] . "' AND `identic`='" . $z['nocontract'] . "'";
				$mysql3=sql_query($query);
				$sql3=sql_fetch_array($mysql3);		
				if (!$sql3) {
					$query="select `codeid`, `notification`, `subject`, `emailfrom`, `empids` 
							from `tbnotiseta` where `codeid`='EC'";
					$mysql4=sql_query($query);
					$sql4=sql_fetch_array($mysql4); 
					
					$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";  
					$emailm.="Notice   : Employee contracts expired notification \r\n ";
					$emailm.="Name     : ".$r['firstname']." ".$r['lastname']." \r\n ";
					$emailm.="Emp id   : ".$r['empid']." \r\n ";
					$emailm.="Contract : ".$z['nocontract']." \r\n ";
					$emailm.="Exp Date : ".$z['datetl']." \r\n \r\n \r\n \r\n";  
					$emailm.="PT HASTINGS MITRATAMA \r\n ";
					$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
					$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
					$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";  
					$emailm.="DISCLAIMER \r\n ";
					$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
					$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
					$emailm.=" received this email in error please notify the system manager. \r\n ";  
						
					if ($sql4) {
						$query="INSERT INTO `tbnotisenda` (`empid`, `name`, `identic`, `codeid`, 
								`notification`, `subject`, `emailfrom`, `messages`, `empids`, `dateexecuted`, 
								`username`, `updated`) VALUES ('".$r['empid']."','".$r['firstname']." ".
								$r['lastname']."', '".$z['nocontract']."', '".$sql4['codeid']."', 
								'".$sql4['notification']."','".$sql4['subject']."', '".$sql4['emailfrom']."', 
								'".$emailm."','".$sql4['empids']."', '$now', '$keico_username', '$now')";
								
						$mysql5=sql_query($query);  
					}
				}
  
				$query3a="select `empid` from `tbnotisendsmsa` where `codeid`='EC' and `empid`=
						'".$r['empid']."' AND `identic`='".$z['nocontract']."'";
				$mysql3=sql_query($query3a);
				$sql3=sql_fetch_array($mysql3);			
				
				if (!$sql3) {	
					$query4a="select `codeid`, `notification`, `subject`, `smsfrom`, `empids` from 
							`tbnotisetsmsa` where `codeid`='EC'";
					$mysql4=sql_query($query4a);
					$sql4=sql_fetch_array($mysql4);  
					$emailm ="KEICO HRMS INF \r\n";  
					$emailm.="Notice   : Employee contracts expired \r\n";
					$emailm.="Name     : ".$r['firstname']." \r\n";
					$emailm.="Emp id   : ".$r['empid']." \r\n";
					$emailm.="Contract : ".$z['nocontract']." \r\n";
					$emailm.="Exp Date : ".$z['datetl']." \r\n \r\n"; 											
					if ($sql4) {
						$query5="INSERT INTO `tbnotisendsmsa` (`empid`, `name`, `identic`, 
								`codeid`, `notification`, `subject`, `smsfrom`, `messages`, `empids`, 
								`dateexecuted`, `username`, `updated`) VALUES ('".$r['empid']."', 
								'".$r['firstname']." ".$r['lastname']."', '".$z['nocontract']."', 
								'".$sql4['codeid']."', '".$sql4['notification']."', '".$sql4['subject']."', 
								'".$sql4['smsfrom']."', '".$emailm."', '".$sql4['empids']."', '$now', 
								'$keico_username', '$now')";
						$mysql5=sql_query($query5);  
					}
				} 
			}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
		}//Pencarian data Contract Employee berdasarkan ID Employee
	}//Pencarian data Master Employee berdasarkan status karyawan
	
	if($i > 0){
		$announcement=1;
		
		$link="notification.php?menu=ntfempappointltra2.php&contract=contract";
		
		$output.="<li style='margin-bottom:10px'>The employment contract will be expired: <b>$i</b> 
				   <a class='iframe' href='" . $link . "'>View</a></li>";
	}
	
	//ulang tahun
	$query="select count(`tbempinfa`.`empid`) as `ttl` from `tbempinfa` inner join `tbemppersinfa` 
			on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` where MID(`tbemppersinfa`.`birthday`,6,5) = 
			'".substr($now,5,5)."' and ";
	$query.="((".$company.") AND (".$division.") AND (".$dept.") AND (".$pos."))";			
			/*and ($company)*/ 
	$query.="order by `tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, 
			`tbempinfa`.`deptid`, `tbempinfa`.`titleid`, `tbempinfa`.`empid` asc";
	
	$query2="select count([tbempinfa].[empid]) as [ttl] from [dbo].[tbempinfa] inner join 
			[dbo].[tbemppersinfa] on [tbempinfa].[empid]=[tbemppersinfa].[empid] where 
			SUBSTRING(CAST([tbemppersinfa].[birthday] AS CHAR(20)), 6, 5) = '".substr($now, 5, 5).
			"' and ({$company2})";
	$mysql=sql_query($query, $query2);
	$r=sql_fetch_array($mysql);								
	
	
	if ($r['ttl'] > 0){
		
		$alert=1;	
		
		$output.="<li style='margin-bottom:10px; color:#333'>The employment birthday: <b>".$r['ttl']."</b> &nbsp;
					 <span class='aview'>
					   <a class='iframe' href='notification.php?menu=ntfempbirtha.php&ut=ulangtahun'>View</a>
					</span>
				   </li>";
			
		$query="select `empid`, `firstname`, `lastname`, `birthday` from `tbemppersinfa` where 
				SUBSTRING(`tbemppersinfa`.`birthday`, 6, 5)='" . substr($now, 5, 5) . "'";
		$mysql2=sql_query($query);										
		
		while($sql2=sql_fetch_array($mysql2)){
			$query="select `empid` from `tbnotisenda` where `codeid`='EA' and `empid` ='" . $sql2['empid'] . "' 
					 AND `identic`='" . $sql2['birthday'] . "'";
			$mysql3=sql_query($query);
			$sql3=sql_fetch_array($mysql3);		
				
			if (!$sql3){
				$query4="select `codeid`, `notification`, `subject`, `emailfrom`, `empids` from `tbnotiseta` where `codeid`='EA'";
				$query42="select [codeid], [notification], [subject], [emailfrom], [empids] from [dbo].[tbnotiseta] where [codeid]='EA'";
				$mysql4=sql_query($query4. $query42);
				$sql4=sql_fetch_array($mysql4);
				$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
				$emailm.="Notice   : \r\n ";
				$emailm.="Name     : ".$sql2['firstname']." ".$sql2['lastname']." \r\n ";
				$emailm.="Emp id   : ".$sql2['empid']." \r\n ";
				$emailm.="Date of birth : ".$sql2['birthday']." \r\n \r\n \r\n \r\n";
				$emailm.="PT HASTINGS MITRATAMA \r\n ";
				$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
				$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
				$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
				$emailm.="DISCLAIMER \r\n ";
				$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
				$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
				$emailm.=" received this email in error please notify the system manager. \r\n ";
					
				if ($sql4) {
					$query5="INSERT INTO `tbnotisenda` (`empid`, `name`, `identic`, `codeid`, `notification`, `subject`";
					$query5.=", `emailfrom`, `messages`, `empids`, `dateexecuted`, `username`, `updated`) VALUES ";
					$query5.=" ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', '".$sql2['birthday']."'";
					$query5.=",'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."'";
					$query5.=",'".$sql4['emailfrom']."','".$emailm."','".$sql4['empids']."'";
					$query5.=",'$now','$keico_username', '$now')";
					$mysql5=sql_query($query5);
				}
			}
			
			//untuk menyimpan dalam tabel notifikasi SMS
			$query3="select `empid` from `tbnotisendsmsa` where `codeid`='EA' and `empid` 
					='".$sql2['empid']."' AND `identic`='".$sql2['birthday']."'";
			//*************************************************** 
			$mysql3=sql_query($query3);
			$sql3=sql_fetch_array($mysql3);	
			if (!$sql3) {	
				$query4="select `codeid`, `notification`, `subject`, `smsfrom`, `empids` from 
						`tbnotisetsmsa` where `codeid`='EA'";
				$mysql4=sql_query($query4);
				$sql4=sql_fetch_array($mysql4);
				$emailm ="KEICO HRMS INF \r\n";
				$emailm.="Notice  : Birthday \r\n";
				$emailm.="Name    : ".$sql2['firstname']." \r\n";
				$emailm.="Emp id  : ".$sql2['empid']." \r\n";
				$emailm.="Date of birth : ".$sql2['birthday']." \r\n \r\n";
				$emailm.="PT HASTINGS MITRATAMA \r\n";
				$emailm.="PIK, Jakarta 14470 \r\n";												
				
				if ($sql4) {
					$fullname=trim($sql2['firstname']." ".$sql2['lastname']);
					$query5="INSERT INTO `tbnotisendsmsa` (`empid`, `name`, `identic`, `codeid`, 
							`notification`, `subject`, `smsfrom`, `messages`, `empids`, `dateexecuted`, 
							`username`, `updated`) VALUES ('".$sql2['empid']."', '".$fullname."', 
							'".$sql2['birthday']."', '".$sql4['codeid']."', '".$sql4['notification']."', 
							'".$sql4['subject']."', '".$sql4['smsfrom']."', '".$emailm."', 
							'".$sql4['empids']."', '$now', '$keico_username', '$now')";
					$mysql5=sql_query($query5);
				}
			}
		}
	}
	
	//Memorandum
	$empmemo=getMyCookies("keico_empid");
	$now=date("Y-m-d");	
	$s="SELECT * FROM `tbempmemorandum` WHERE (`empid`='$empmemo') AND (`tgl`='$now') AND (`approved`='c')";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$output.="<li>You Get : <b>".$d['jenismemo']."</b></li>";
	}
	
	//new employee	
	$query="select count(`tbempinfa`.`empid`) as ttl from `tbempinfa` where `hiredate`>='$now' and 
			`hiredate`<='$now' /*and ($company)*/";

	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);								
	
	if($r['ttl']>0){
		$alert=1;	
		
		$link="notification.php?menu=ntfnewempa.php&notife=notife";
		
		$output.="<li>The new employment: <b>".$r['ttl']."</b> 
				 	 <span class='aview'>
					 	<a class='iframe' href='" . $link . "'>View</a>
					 </span>
				  </li>";
				  
		$mysql2=sql_query("select * from `tbempinfa` where `hiredate`='$now'");									
		
		while($sql2=sql_fetch_array($mysql2)){
			//untuk menyimpan dalam tabel notifikasi EMAIL
			$query3="select `empid`, `firstname`, `lastname`, `hiredate` from `tbnotisenda` where 
					`codeid`='NE' and `empid` ='".$sql2['empid']."' AND `identic`='".$sql2['hiredate']."'"; 
			//***************************************************
			$mysql3=sql_query($query3);
			$sql3=sql_fetch_array($mysql3);												
			
			if (!$sql3) {
				$query4="select `codeid`, `notification`, `subject`, `emailfrom`, `empids` from 
						`tbnotiseta` where `codeid`='NE'";
				$mysql4=sql_query($query4, $query42);
				$sql4=sql_fetch_array($mysql4);	
				$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
				$emailm.="Notice   : New Employee Welcome \r\n ";
				$emailm.="Name     : ".$sql2['firstname']." ".$sql2['lastname']." \r\n ";
				$emailm.="Emp id   : ".$sql2['empid']." \r\n ";
				$emailm.="Date of joining : ".$sql2['hiredate']." \r\n \r\n \r\n \r\n ";
				$emailm.="PT HASTINGS MITRATAMA \r\n ";
				$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
				$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
				$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
				$emailm.="DISCLAIMER \r\n ";
				$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
				$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
				$emailm.=" received this email in error please notify the system manager. \r\n ";
					
				if ($sql4) {
					$query5="INSERT INTO `tbnotisenda` (`empid`, `name`, `identic`, `codeid`, `notification`, 
							`subject`, `emailfrom`, `messages`, `empids`, `dateexecuted`, `username`, `updated`) 
							VALUES ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', 
							'".$sql2['hiredate']."','".$sql4['codeid']."','".$sql4['notification']."',
							'".$sql4['subject']."','".$sql4['emailfrom']."','".$emailm."',
							'".$sql4['empids']."','$now','$keico_username', '$now')";
					$mysql5=sql_query($query5);
				}
			}
			
			//untuk menyimpan dalam tabel notifikasi SMS	
			$query3="select `empid` from `tbnotisendsmsa` where `codeid`='NE' and `empid` ='".$sql2['empid']."' 
					AND `identic`='".$sql2['hiredate']."'";  
			//***************************************************
			$mysql3=sql_query($query3);
			$sql3=sql_fetch_array($mysql3);
			
			if (!$sql3) {
				$query4="select `codeid`, `notification`, `subject`, `smsfrom`, `empids` from `tbnotisetsmsa` 
						where `codeid`='NE'";
				$mysql4=sql_query($query4, $query42);
				$sql4=sql_fetch_array($mysql4);
				$emailm ="KEICO HRMS INF \r\n";
				$emailm.="Notice  : New Employee \r\n";
				$emailm.="Name    : ".$sql2['firstname']." \r\n";
				$emailm.="Emp id  : ".$sql2['empid']." \r\n ";
				$emailm.="Joining : ".$sql2['hiredate']." \r\n \r\n";
				$emailm.="PT HASTINGS MITRATAMA \r\n ";
				$emailm.="Pantai Indah Kapuk, Jakarta 14470";
				
				if ($sql4) {
					$query5="INSERT INTO `tbnotisendsmsa` (`empid`, `name`, `identic`, `codeid`, `notification`, 
							`subject`, `smsfrom`, `messages`, `empids`, `dateexecuted`, `username`, `updated`) 
							VALUES ('".$sql2['empid']."','".$sql2['firstname']." ".$sql2['lastname']."', 
							'".$sql2['hiredate']."','".$sql4['codeid']."','".$sql4['notification']."',
							'".$sql4['subject']."','".$sql4['smsfrom']."','".$emailm."',
							'".$sql4['empids']."','$now','$keico_username', '$now')";
					$mysql5=sql_query($query5);
				}
			}
		}
	}
	
	$before=date("Y-m-d",mktime(0,0,0,date("m"),date("d") - 14,date("Y")));  
	$now=date("Y-m-d");
	$query="select `tbempinfa`.`empid`, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`, 
				`tbempinfa`.`positionid`, `tbemppersinfa`.`birthday` from `tbempinfa` inner join 
				`tbemppersinfa` on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` where 
				substring(`tbemppersinfa`.`birthday`, 6, 5) between '".substr($before,5,5)."' and 
				'".substr($now,5,5)."' and `tbempinfa`.`empstsid` !='3,Not Active' and ($company)";
	$query2="select [tbempinfa].[empid], [tbempinfa].[firstname], [tbempinfa].[midname], [tbempinfa].[lastname], 
				[tbempinfa].[positionid], [tbemppersinfa].[birthday] from [dbo].[tbempinfa] inner join 
				[dbo].[tbemppersinfa] on [tbempinfa].[empid]=[tbemppersinfa].[empid] where substring(CAST(
				[tbemppersinfa].[birthday] AS CHAR(20)),6,5) between '".substr($before,5,5)."' and '".substr($now,5,5)."' 
				and [tbempinfa].[empstsid] !='3,Not Active' and ({$company2})";
	
	$mysql=sql_query($query, $query2);
	$retire=0;
	
	while($r=sql_fetch_array($mysql)){
		$lahir=$r['birthday'];
		$abs=abs(strtotime($now) - strtotime($lahir));
		$year=floor($abs / (60 * 60 * 24 * 365));	
		$positions=@explode(",", strtolower($r["positionid"]));
		$position=$positions[1];	
		$query_cek="select `age` from `tbtretiringa` where `level`='$r[positionid]' and `datefr` <= '$before' 
					and `datetl` >='$now' order by `datetl` desc";
		
		$ketemu=sql_query($query_cek);
		$ono=sql_fetch_array($ketemu);								
		if($ono){
			$batasan=$ono['age'];
		}else {
			$query_cek="select `age` from `tbtretiringa` where level='$r[positionid]' and `datefr` <= '$before' 
						and `datetl` >='$now' order by `datetl` desc";
			
			$ketemu=sql_query($query_cek);
			$ono=sql_fetch_array($ketemu);
			if($ono){
				$batasan=$ono['age'];
			}
		}
		
		if(($year >= $batasan) && ($batasan <>"")){	
			$retire++;
			$name=$r['firstname'];
			
			if($r['midname']!=""){
				$name.=" ".$r['midname'];
			}
			
			if($r['lastname']!=""){
				$name.=" ".$r['lastname'];	
			}
			
			$query3="select `empid` from `tbnotisenda` where `codeid`='ER' and `empid` ='".$r['empid']."' 
					AND `identic`='".$r['birthday']."'";
			$mysql3=sql_query($query3, $query32);
			$sql3=sql_fetch_array($mysql3);											
			if (!$sql3) {
				$query4="select `codeid`, `notification`, `subject`, `emailfrom`, `empids` from `tbnotiseta` 
						where `codeid`='ER'";
				$mysql4=sql_query($query4, $query42);
				$sql4=sql_fetch_array($mysql4);
				$emailm ="[KEICO HRMS INFORMATION] \r\n \r\n ";
				$emailm.="Notice   : Employee Will Retire \r\n ";
				$emailm.="Name     : ".$name." \r\n ";
				$emailm.="Emp id   : ".$r['empid']." \r\n ";
				$emailm.="Date of birth : ".$r['birthday']." \r\n ";
				$emailm.="Retirement Age  : ".$year." \r\n \r\n \r\n \r\n";
				$emailm.="PT HASTINGS MITRATAMA \r\n ";
				$emailm.="Jl. Marina Raya, Perkantoran Exclusive \r\n ";
				$emailm.="Bukit Golf Mediterania, Blok D-5 \r\n ";
				$emailm.="Pantai Indah Kapuk, Jakarta 14470 \r\n \r\n ";
				$emailm.="DISCLAIMER \r\n ";
				$emailm.=" This email and any files transmitted with it are confidential and intended solely \r\n ";
				$emailm.=" for the use of the individual or entity to whom they are addressed. If you have \r\n ";
				$emailm.=" received this email in error please notify the system manager. \r\n ";											
				if ($sql4) {
					$query5="INSERT INTO `tbnotisenda` (`empid`, `name`, `identic`, `codeid`, `notification`, 
							`subject`, `emailfrom`, `messages`, `empids`, `dateexecuted`, `username`, `updated`) 
							VALUES ('".$r['empid']."','".$r['firstname']." ".$r['lastname']."', '".$r['birthday']."',
							'".$sql4['codeid']."','".$sql4['notification']."','".$sql4['subject']."',
							'".$sql4['emailfrom']."','".$emailm."','".$sql4['empids']."','$now',
							'$keico_username', '$now')";						
					$mysql5=sql_query($query5);
				}
			}
			
			//untuk menyimpan dalam tabel notifikasi SMS
			$query3="select `empid` from `tbnotisendsmsa` where `codeid`='ER' and `empid` ='".$r['empid']."' 
					AND `identic`='".$r['birthday']."'"; 
			//***************************************************
			$mysql3=sql_query($query3);
			$sql3=sql_fetch_array($mysql3);	
			if (!$sql3) {
				$query4="select `codeid`, `notification`, `subject`, `smsfrom`, `empids` from 
						`tbnotisetsmsa` where `codeid`='ER'";
				$mysql4=sql_query($query4);
				$sql4=sql_fetch_array($mysql4);
				$emailm ="KEICO HRMS INF \r\n";
				$emailm.="Notice   : Employee Will Retire \r\n ";
				$emailm.="Name     : ".$name." \r\n ";
				$emailm.="Emp id   : ".$r['empid']." \r\n ";
				$emailm.="Date of birth : ".$r['birthday']." \r\n ";
				$emailm.="Retirement Age  : ".$year." \r\n \r\n ";
				$emailm.="PT HASTINGS MITRATAMA \r\n";
				$emailm.="PIK, Jakarta 14470 \r\n";
				if ($sql4) {
					$fullname=trim($r['firstname']." ".$r['lastname']);
					$query5="INSERT INTO `tbnotisendsmsa` (`empid`, `name`, `identic`, `codeid`, 
							`notification`, `subject`, `smsfrom`, `messages`, `empids`, `dateexecuted`, 
							`username`, `updated`) VALUES ('".$r['empid']."', '".$fullname."', 
							'".$r['birthday']."', '".$sql4['codeid']."', '".$sql4['notification']."', 
							'".$sql4['subject']."', '".$sql4['smsfrom']."', '".$emailm."', 
							'".$sql4['empids']."', '$now', '$keico_username', '$now')";
					$mysql5=sql_query($query5);
				}
			}
		}
	}
	
	if ($retire >0){
		$alert=1;
		$output.="<li style='margin-bottom:10px'>Employee Who Will Be Retiring: ";
		$output.="<b>".$retire."</b> &nbsp;<span class='aview'><a class='iframe'";
		$output.=" href='notification.php?menu=ntfempretire.php&retire=retire'>";
		$output.="View</a></span></li>";
	}
	
	//Mencari data notifikasi yang belum di email untuk dikirim
	$query="SELECT `emailfrom`, `empids`, `subject`, `messages`, `sent`, `codeid`, `empid`, 
			`identic` FROM `tbnotisenda` WHERE `sent` <= '0' AND `dateexecuted` <= '$now' AND 
			`empids`<>''";	
	$mysql6=sql_query($query);								
	while($sql6=sql_fetch_array($mysql6)){
		$emailfrom=$sql6['emailfrom'];
		$query="select * from `tbnotihosta` where `emailfrom`='$emailfrom'";
		$mysql7=sql_query($query);
		$sql7=sql_fetch_array($mysql7);
			
		if ($sql7) {
			$from = $emailfrom;
			$to = $sql6['empids'];
			$subject = "[KEICO HRMS] ".$sql6['subject'];
			$body = $sql6['messages'];
			$host = $sql7['host'];
			$port = $sql7['port'];
			$username = $emailfrom;  //<> give errors
			$password = decrypt($sql7['password']);
			$headers = array ('From' => $from,
					  'To' => $to,
					  'Subject' => $subject);
			$smtp = Mail::factory('smtp',
					  array ('host' => $host,
						'port' => $port,
						'auth' => true,
						'username' => $username,
						'password' => $password));
			$mail = $smtp->send($to, $headers, $body);
					
			if (PEAR::isError($mail)) {
				
			} else {
				$sqlquery="UPDATE `tbnotisenda` SET `sent`='" . ($sql6['sent'] + 1) . "', 
						  `sendsts`='sent " . $now . "' WHERE `codeid`='" . $sql6['codeid'] . "' 
						  and `empid` ='" . $sql6['empid'] . "' AND `identic`='" . $sql6['identic'] . "'";
						  
				$mysql=sql_query($sqlquery);
			}
		}
	}
	
	//Mencari data notifikasi yang belum di SMS untuk dikirim
	$query="SELECT `smsfrom`, `messages`, `empids`, `empid`, `identic`, `codeid`, `sent` 
			FROM `tbnotisendsmsa` WHERE `sent` <= '0' AND `dateexecuted` <= '$now' AND 
			`empids`<>''"; 
	$mysql6=sql_query($query);
	while($sql6=sql_fetch_array($mysql6)){
		$smsfrom=trim($sql6['smsfrom']);
		$messages=$sql6['messages'];
		$empids=$sql6['empids'];
		$homehp = explode(",", $empids);
		
		$query="select `ID` from `tbsmsphones` where `ID`='$smsfrom'";
		$query2="select CAST([ID] AS TEXT) AS [ID] from [dbo].[tbsmsphones] where [ID]='$smsfrom'";
		$mysql7=sql_query($query, $query2);
		$sql7=sql_fetch_array($mysql7);		
										
		if($sql7) {
			while($homehp[$cnti] != "") {
				//Kirim SMS ke DB SMS Gateway
				$cnti++;
				$nullDT="0000-00-00 00:00:00";
				$sqlquery ="INSERT INTO `tbsmsoutbox` (`UpdatedInDB`, `InsertIntoDB`, `SendingDateTime`, 
							`Text`, `DestinationNumber`, `Coding`, `UDH`, `Class`, `TextDecoded`, 
							`ID`, `MultiPart`, `RelativeValidity`, `SenderID`, `SendingTimeOut`, 
							`DeliveryReport`, `CreatorID`) VALUES (CURRENT_TIMESTAMP, '$nullDT', 
							'$nullDT', NULL, '".$homehp[$cnti]."', 'Default_No_Compression', NULL, 
							'-1', '$messages', NULL, 'false', '-1', '$smsfrom', '0000-00-00 00:00:00', 
							'default', '$keico_username')";
							
				$Rquery=sql_query($sqlquery);
				
				$sqlquery="UPDATE `tbnotisendsmsa` SET `sent`='".($sql6['sent']+1)."', 
						  `sendsts`='sent ".$now."' WHERE `codeid`='".$sql6['codeid']."' 
						  and `empid`='".$sql6['empid']."' AND `identic`='".$sql6['identic']."'";
						  
				$mysql=sql_query($sqlquery);
			}
		}
	}
	
	// $output="";
	
	//inbox Messages employee
	$now=date("Y-m-d");
	$query="select count(`ID`) AS `ttl` from `tbsmsphones` where `ID`='$smsfrom'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
		
	if ($r['ttl'] > 0){
		$alert=1;
		
		$link=$uri . "?menu=notification.php&menu=ntfmaininbox.php";
		
		$output.="<li style='margin-bottom:10px'>
				      You Have Inbox : 
					  
					  <a href=javascript:Popup('" . $link . "')>" . $r['ttl'] . "</a> 
					  
					  <span class='aview'>
					    <a href=javascript:Popup('" . $link . "')>View</a>
					  </span>
				   </li>";
	}else{
		$alert=0;
	}
	
	//informasi data yang tidak lengkap bagi semua karyawan
	if (strtolower($username) == "everyone"){
		$sql="SELECT count(`empid`) as `total` FROM `tbemppersinfa` WHERE `empid`='$keico_empid'";
		$dr=sql_query($sql);
		$rc=sql_fetch_array($dr);
		
		if ($rc['total']==0){
			$alert=1;
			$link="employee.php?menu=tbemplistloga.php";
			$output.="<li style='margin-bottom:10px'>
						 <span>
						 	<a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href='" . $link . "'>Please Complete your Data Personal</a>
						 </span>
					   </li>";	
		}			
	}
	
	//Announcement Applicant;
	$date_rc=date("Y-m-d");
	$s="select `empid`,`date_rc` from `tbrctpersinfa` where `date_rc`='$date_rc' and `flags` <> '1'";
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	$applicant_count=sql_num_rows($q);
	$applicant_id=$d['empid'];								
	if($d){		
		$announcement=1;
		
		$link="recruitment.php?menu=tbrctlista.php&id_emp=" . $applicant_id;
		
		$output.="<li style='margin-bottom:10px'>
					 Applicant Count Today <b>$applicant_count</b>
					 
					 <a class='iframe' href='" . $link . "'>View</a>
				   </li>";
	}
	
	if($output != ""){
		if(getMyCookies("via") == "mobile")
			$wd="";
		else
			$wd=" style=\"width:350px\"";
?>

    <div class="dragbox" id="item2"<?php echo $wd; ?>>
    	<?php
    		if(getMyCookies("via") == "mobile"){
    	?> 
    	<div class="notif-ico h2">Alert</div>
        <div>
        	<ol style="margin-left: 20px; width: 100%;">
            <?php 
            	echo $output;
            ?>             
            </ol>
        </div>
        <div style="clear:both;"></div>
    	<?php
    		} else {
    	?>
        <h2 style="color:#FFF; text-align:center;">Alert</h2>
        <div class="dragbox-content"  style="text-align:left;">
            <div style=" min-height:100px;">
                <ol style="margin-left: 20px; width: 100%; list-style-image:url('<?php echo "images/warning.gif";?>');">
                <?php 
		           	echo $output;
		        ?>           
                </ol>
            </div>
            <div style="clear:both;"></div>
        </div>
        <?php 
    		}
        ?>
    </div>

<?php
	}