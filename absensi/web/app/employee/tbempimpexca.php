<?php
	include "function_file/function_getsys.php";
	
	getSystem();
	set_time_limit(7200);
	
	$valuemenu	=	"tbempimpexca.php";
	$fndmenu	=	intval(@array_search($valuemenu,$arrmenu));
	$hal		=	"Log Work Experience Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ 
		header("location:tbemplistloga.php"); 
		exit;
	}
	
	$myurls		=	explode("/", $_SERVER["PHP_SELF"]);
	$uris		=	explode("?", $myurls[count($myurls) - 1]);
	$uri		=	$uris[0];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee - Import MS. Excell to Data</title>
		<?php echo $grabber; ?>
	</head>
	<?php
	$toprocess	=	$_POST["toprocess"];
	$aio 		= 	0;
	
	if (empty($toprocess) || $toprocess==1){
		$ya1	=	"selected"; 
		$ya2	=	""; 
		$ya3	=	"";
		$ya4	=	"";
		$ya5	=	"";
	}else if($toprocess==2){
		$ya1	=	""; 
		$ya2	=	"selected"; 
		$ya3	=	"";
		$ya4	=	"";
		$ya5	=	"";
	}
	
	if($_POST["download1"]){
		if($_POST['toprocess']==1){
			$myfile	=	"common/bin/Example Format Master Employee.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==2){
			$myfile	=	"common/bin/Example Format Master Salary.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==3){
			$myfile	=	"common/bin/Example Format Contract.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==4){
			$myfile	=	"common/bin/Example Format Family.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==5){
			$myfile	=	"common/bin/Example Format Allowance.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==6){
			$myfile	=	"common/bin/Example Format Taxsts.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==7){
			$myfile	=	"common/bin/Example Format Training.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==8){
			$myfile	=	"common/bin/Example Format Shift Employee.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==9){
			$myfile	=	"common/bin/Example Format Transport Employee.xls";
			echo "<script>window.open('$myfile', '_blank');</script>";
		}elseif($_POST['toprocess']==13){
			
		}elseif($_POST['toprocess']==12){
			// $myfile="common/bin/Example Format Employee Card.xls";
			header("location:app/attendance/template_import_card.php");
			// echo "<script>window.open('$myfile', '_blank');</script>";
		}
	}else if ($_POST["process"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
		
		$yes		=	0;
		$no			=	0;
		$onlyinsert	=	$_POST['check_in'];
		
		if (isset($_POST["check_in"])) {
			$onlyinsert = "1";	
		}else {
			$onlyinsert = "0";
		}		
		
		$path		=	$_FILES['files']['tmp_name'];
		$type		=	$_FILES['files']['type'];
		$date		=	date("Y-m-d");
		$user		=	str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company	=	getMyCookies("companyselect_" . $user);
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			$n		=	0;
			$arr	=	array();
			$arr1	=	array();
			$arr2	=	array();
			$arr3	=	array();
			$arr4	=	array();
			$arr5	=	array();
			$arr6	=	array();
			$arr7	=	array();
			$arr8	=	array();
			$arr9	=	array();
			$arr10	=	array();
			$arr11	=	array();
			$arr12	=	array();
			$arr13	=	array();
			$arr14	=	array();
			$arr15	=	array();
			
			//companylist
			$query	=	"select * from `tbtcompanya`";
			$sql	=	@sql_query($query);
			
			while ($r=@sql_fetch_array($sql)){
				$n++;
				$arr1["id"][$n]		=	strtolower($r["companyid"]);
				$arr1["name"][$n]	=	strtolower($r["companyname"]);
				$arr1["full"][$n]	=	$r["companyid"] . "," . $r["companyname"];
				$arr1["str"][$n]	=	strtolower($r["companyid"] . "," . $r["companyname"]);
			}// End Company List
			
			// Division List
			$query	=	"select * from `tbtdivisiona`";
			$sql	=	@sql_query($query);
			
			while ($r=@sql_fetch_array($sql)){
				$n++;
				$arr2["id"][$n]		=	strtolower($r["divisionid"]);
				$arr2["name"][$n]	=	strtolower($r["divisionname"]);
				$arr2["full"][$n]	=	$r["divisionid"] . "," . $r["divisionname"];
				$arr2["str"][$n]	=	strtolower($r["divisionid"] . "," . $r["divisionname"]);	
			}// End Division List
			
			// Dept List
			$query	=	"select * from `tbtdepta`";
			$sql	=	@sql_query($query);				
			
			while ($r=@sql_fetch_array($sql)){
				$n++;
				$arr3["id"][$n]		=	strtolower($r["deptid"]);
				$arr3["name"][$n]	=	strtolower($r["deptname"]);
				$arr3["full"][$n]	=	$r["deptid"] . "," . $r["deptname"];
				$arr3["str"][$n]	=	strtolower($r["deptid"] . "," . $r["deptname"]);
			}// End Department List				
				
			$query	=	"select * from `tbtpositiona`";
			$sql	=	@sql_query($query);					
			while ($r=@sql_fetch_array($sql)){
				$n++;
				$arr4["id"][$n]		=	strtolower($r["positionid"]);
				$arr4["name"][$n]	=	strtolower($r["descr"]);
				$arr4["full"][$n]	=	$r["positionid"] . "," . $r["descr"];
				$arr4["str"][$n]	=	strtolower($r["positionid"] . "," . $r["descr"]);
			}// End Position List
			
			// Title List
			$query	=	"select * from `tbttitlea`";
			$sql	=	@sql_query($query);					
			while ($r=@sql_fetch_array($sql)){
				$n++;
				$arr5["id"][$n]		=	strtolower($r["titleid"]);
				$arr5["name"][$n]	=	strtolower($r["titlename"]);
				$arr5["full"][$n]	=	$r["titleid"] . "," . $r["titlename"];
				$arr5["str"][$n]	=	strtolower($r["titleid"] . "," . $r["titlename"]);
			}// End Title List
			
			// Employee Status List
			$stids	=	array(1=>"1","2","3","4","5");
			$stnames=	array(1=>"Contract","Permanent","Not Active", "Probation", "Expatriate");				
			for ($i=1;$i<=5;$i++){
				$arr6["id"][$i]		=	strtolower($stids[$i]);
				$arr6["name"][$i]	=	strtolower($stnames[$i]);
				$arr6["full"][$i]	=	$stids[$i] . "," . $stnames[$i];
				$arr6["str"][$i]	=	strtolower($stids[$i] . "," . $stnames[$i]);
			}// End Employee Status List
			
			// Employee Category List
			$catids		=	array(1=>"1","2","3","4");
			$catnames	=	array(1=>"Monthly","Daily","Honorer","Expatriat");
			
			for ($i=1;$i<=4;$i++){
				$arr7["id"][$i]		=	strtolower($catids[$i]);
				$arr7["name"][$i]	=	strtolower($catnames[$i]);
				$arr7["full"][$i]	=	$catids[$i] . "," . $catnames[$i];
				$arr7["str"][$i]	=	strtolower($catids[$i] . "," . $catnames[$i]);
			}// End Employee Category List
			
			$relid		=	array(1 => "1", "2", "3", "4", "5");//religion list
			$relnm		=	array(1 => "Moslem", "Christian", "Catholic", "Hindu", "Buddha");
			
			for($i=1;$i<=5;$i++){
				$arr8["id"][$i]		=	strtolower($relid[$i]);
				$arr8["name"][$i]	=	strtolower($relnm[$i]);
				$arr8["full"][$i]	=	$relid[$i] . "," . $relnm[$i];
				$arr8["str"][$i]	=	strtolower($relid[$i] . "," . $relnm[$i]);
			}
			
			$genid		=	array(1 => "1", "2");//Genre List
			$gennm		=	array(1 => "Male", "Female");
			
			for($i=1;$i<=2;$i++){
				$arr9["id"][$i]		=	strtolower($genid[$i]);
				$arr9["name"][$i]	=	strtolower($gennm[$i]);
				$arr9["full"][$i]	=	$genid[$i] . "," . $gennm[$i];
				$arr9["str"][$i]	=	strtolower($genid[$i] . "," . $gennm[$i]);
			}
			
			$eduid	=	array(1 => "SD", "SMP", "MTS", "SMA", "SMK", "MA", "D3", "S1", "S2", "S3");//Education List
			$eduname=	array(1 => "Sekolah Dasar", "Sekolah Menengah Pertama", "Madrasah Stanawiyah", "Sekolah Menengah Atas", "Sekolah Menengah Kejuruan","Madrasah Aliyah","Diploma 3","Bachelor","Magister","Doctor");
			
			for($i=1;$i<=10;$i++){
				$arr10["id"][$i]=strtolower($eduid[$i]);
				$arr10["name"][$i]=strtolower($eduname[$i]);
				$arr10["full"][$i]=$eduid[$i] . "," . $eduname[$i];
				$arr10["str"][$i]=strtolower($eduid[$i] . "," . $eduname[$i]);
			}
			
			$otid	=	array(1 => "1", "2", "3");//Overtime List
			$otnm	=	array(1 => "No", "SPL", "Auto");
			
			for($i=1;$i<=3;$i++){
				$arr11["id"][$i]	=	strtolower($otid[$i]);
				$arr11["name"][$i]	=	strtolower($otnm[$i]);
				$arr11["full"][$i]	=	$otid[$i] . "," . $otnm[$i];
				$arr11["str"][$i]	=	strtolower($otid[$i] . "," . $otnm[$i]);
			}

			//currencylist
			$query	=	"select * from `tbtcurrencya`";
			$sql	=	@sql_query($query);
			
			while ($r=@sql_fetch_array($sql)){
				$n++;
				$arr12["id"][$n]	=	strtolower($r["currid"]);
				$arr12["name"][$n]	=	strtolower($r["currname"]);
				$arr12["full"][$n]	=	$r["currid"] . "," . $r["currname"];
				$arr12["str"][$n]	=	strtolower($r["currid"] . "," . $r["currname"]);
			}// End currencylist
				
			//Banklist
			$query	=	"select * from `tbtbanka`";
			$sql	=	@sql_query($query);					
			
			while ($r=@sql_fetch_array($sql)){
				$n++;
				$arr13["id"][$n]	=	strtolower($r["bankid"]);
				$arr13["name"][$n]	=	strtolower($r["bankname"]);
				$arr13["full"][$n]	=	$r["bankid"] . "," . $r["bankname"];
				$arr13["str"][$n]	=	strtolower($r["bankid"] . "," . $r["bankname"]);
			}// End Banklist
				
			//tax List
			$taxid	=	array(1 => "1", "2", "3", "4", "5", "6", "7", "8");
			$taxnm	=	array(1 => "K0", "K1", "K2", "K3", "TK0","TK1", "TK2", "TK3");
			
			for($i=1;$i<=8;$i++){
				$arr14["id"][$i]	=	strtolower($taxid[$i]);
				$arr14["name"][$i]	=	strtolower($taxnm[$i]);
				$arr14["full"][$i]	=	$taxid[$i] . "," . $taxnm[$i];
				$arr14["str"][$i]	=	strtolower($taxid[$i] . "," . $taxnm[$i]);
			}

			//tax methode
			$tax2id	=	array(1 => "1", "2", "3");
			$tax2nm	=	array(1 => "gross", "Gross Up", "Nett");
			
			for($i=1;$i<=3;$i++){
				$arr15["id"][$i]	=	strtolower($tax2id[$i]);
				$arr15["name"][$i]	=	strtolower($tax2nm[$i]);
				$arr15["full"][$i]	=	$tax2id[$i] . "," . $tax2nm[$i];
				$arr15["str"][$i]	=	strtolower($tax2id[$i] . "," . $tax2nm[$i]);
			}
			
			$reliid		=	array(1 => "1", "2", "3", "4", "5");//religi List
			$reliname	=	array(1 => "Islam", "Kristen", "Khatolik", "Hindu", "Budha");
			
			for($i=1;$i<=5;$i++){
				$arr["id"][$i]	=	strtolower($reliid[$i]);
				$arr["name"][$i]=	strtolower($reliname[$i]);
				$arr["full"][$i]=	$reliid[$i] . "," . $reliname[$i];
				$arr["str"][$i]	=	strtolower($reliid[$i] . "," . $reliname[$i]);
			}

			// Reader excell 
			$objPHPExcel 		= PHPExcel_IOFactory::load($path);
			$objWorksheet	 	= $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns 			= ord($highestColumn) - 64;
			// Reader Excell End
			// header('Content-Type: application/vnd.ms-excel');
			// header('Content-Disposition: attachment; filename=example_TOTAL_ANNUAL_MANUAL.xls');
			$output="<table>";
			
			for ($i=2; $i<=$highestRow; $i++){
				$value	=	array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell 	= $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				
				if ($toprocess=="1"){
					$query	=	"";
					$hal	=	"Import Data Master Employee";				
					$maxdata=	readMax();
						
					for ($j=0;$j<=37;$j++){
						switch ($j) {
							case 0: //nik
								$empid	=	trim($value[$j]);
								break;
							case 1:	// Pecah Nama Jika Ada
								$name		=	$value[$j];
								$name_ex	=	explode(" ",$name);
								$firstname	=	trim($name_ex[0]);
								$midname	=	trim($name_ex[1]);
								$lastname	=	trim($name_ex[2])." ".trim($name_ex[3])." ".trim($name_ex[4]);
								
								$firstname	=	str_replace(",","",$firstname);
								$firstname	=	str_replace("'","",$firstname);
								$midname==str_replace(",","",$midname);
								$midname==str_replace("'","",$midname);
								$lastname==str_replace(",","",$lastname);
								$lastname==str_replace("'","",$lastname);
								
								break;
							case 2://user id
								$userid		=	trim($value[$j]);
								break;
							case 3:	// find company
								$value[$j]	=	findArray(trim($value[$j]), $arr1);
								$cmpny		=	trim($value[$j]);
								break;									
							case 4: 	// find division
								$value[$j]	=	findArray(trim($value[$j]), $arr2);	
								$dvi		=	trim($value[$j]);
								break;									
							case 5:		// find department
								$value[$j]	=	findArray(trim($value[$j]), $arr3);
								$dept		=	trim($value[$j]);
								break;									
							case 6:		// find position
								$value[$j]	=	findArray(trim($value[$j]), $arr4);
								$emppos		=	trim($value[$j]);
								break;									
							case 7: //Hire Date
								if($value[$j]<>""){
									$value[$j]=substr($value[$j],0,10);
								}
								$hireDate	=	formatDate($value[$j]);
								break;									
							case 8:		// find employee status
								//$value[$j]=strtolower($value[$j]);
								if(strtolower($value[$j])=="tetap"){
									$value[$j]="permanent";
								}elseif(strtolower($value[$j])=="kontrak"){
									$value[$j]="contract";
								}elseif(strtolower($value[$j])=="percobaan"){
									$value[$j]="probation";
								}else{
									$value[$j]="not active";
								}
								$value[$j]	=	findArray($value[$j], $arr6);
								$empsts		=	$value[$j];
								break;									
							case 9: //group shift
								$groupshift	=	trim($value[$j]);
								break;
							case 10: //Scedule
								$scedule	=	trim($value[$j]);
								break;
							case 11: //email
								$email		=	trim($value[$j]);
								break;
							case 12: 
								$noHp		=	$value[$j];
								
								break;
							case 13:
								$cardid		=	trim($value[$j]);
								break;
							case 14:
								if(strtolower($value[$j])=="non aktif"){
									$empsts="3,Not Active";
								}
								break;
							default: 
								break;									
						}
					}							

					$s	=	"select * from tbempinfa where companyid like '%$t_cmpny%' and empstsid<>'3,Not Active'";
					$q	=	sql_query($s);
					$num=	sql_num_rows($q);
					
					
					if(($num + 1) >= 2000){//Pengecekan pada table MAX DATA
						$msg	=	"Reject by system. Employee data has reached the maximum.";
					}else{
						$msg	=	"";
						
						if(!empty($value[0])){
							$S_userid="select * from `tbempinfa` where `tbempinfa`.`userid`='$userid' ";
							$Q_userid=sql_query($S_userid);
							$C_usesrid=sql_num_rows($Q_userid);
							if($C_userid>1){
							
								}else{
								$query	=	"select * from `tbempinfa` where `tbempinfa`.`empid`='$empid'";
								$sql	=	@sql_query($query);
								$r		=	@sql_fetch_array($sql);
								
								if(!$r){						
									insert_master_employee();
								}else{ 
									if ($onlyinsert=="0") {
										update_master_employee();
									}
								}

								// jika proses insert data sukses, maka counter $sukses bertambah
								// jika gagal, maka counter $gagal yang bertambah 
								if ($hasil){
									$yes++;
									$sql	=	"select * from `tbemppersinfa` where `empid`='$empid'";
									$sql	=	@sql_query($sql);
									$r		=	@sql_fetch_array($sql);	
																
									// simpan status pajak
									if ($emptax<>"") {								
										$sdate	=	'2016-01-01';
										$query	=	"select * from `tbemptaxstatusa` where `empid`='$empid' and `datet`='$sdate'";
										$sql	=	@sql_query($query);
										$r		=	@sql_fetch_array($sql);
										
										if(!$r){
											insert_tax_status();									
										}else{
											if ($onlyinsert=="0") {
												update_tax_status();
											}
										}
									}//tbl tbemptaxstatusa
										
									// tbl tbemppersinfa
									$query	=	"select * from `tbemppersinfa` where `tbemppersinfa`.`empid`='$empid'";
									$sql	=	@sql_query($query);
									$r		=	@sql_fetch_array($sql);
									
									if(!$r){
										insert_personal_employee();
									}else{
										if ($onlyinsert=="0") {
											update_personal_employee();
										}
									}//tbl tbemppersinfa
										
								}//hasil
							}
						} //jika isi excell tidak kosong
					}//max data
					
				}if ($toprocess=="2"){ //salary employee
					$query	=	"";
					$hal	=	"Import Data Master Employee Salary";				
					
					for ($j=0;$j<=4;$j++){
						switch ($j) {
							case 0: //nik
								$empid	=	trim($value[$j]);
								break;
							case 2://Gaji 
								$samount=	trim($value[$j]); 
								$samount=	encrypt($samount);
								break;
							case 3:	//tahun
								$sdate	=	formatDate($value[$j]);
								break;									
							default: 
								break;									
						}
					}
									
					$s	=	"select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$q	=	sql_query($s);
					$r	=	sql_fetch_array($q);
					
					if($r){
						if(!empty($value[0])){
							$samountold	=	"0";
							$samountold	=	encrypt($samount);
							$query		=	"select * from `tbempprssalarya` where `date`='$sdate' and `empid`='$empid' ORDER BY `date` DESC";
							$sql		=	@sql_query($query);
							$r			=	@sql_fetch_array($sql);
							
							if(!$r){						
								$query	=	"INSERT INTO `tbempprssalarya` (`empid`, `salaryold`, `salarynew`,`date`, `status`) VALUES ('$empid', '$samountold', '$samount', '$sdate', '1')";
								
								$hasil 	=	@sql_query($query);
							}else{
								if ($onlyinsert=="0") {
									$query	=	"UPDATE `tbempprssalarya` SET `salarynew`='$samount',`status`='1' WHERE `empid`='$empid' and `date`='$sdate'";
									
									$hasil 	= @sql_query($query); 
								}
							}

							// jika proses insert data sukses, maka counter $sukses bertambah
							// jika gagal, maka counter $gagal yang bertambah 
							if ($hasil){
								$yes++;
								$sql	=	"select * from `tbemppersinfa` where `empid`='$empid'";
								$sql	=	@sql_query($sql);
								$r		=	@sql_fetch_array($sql);										
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee salary ada

				}if ($toprocess=="3"){ //contract employee
					$query	=	"";
					$hal	=	"Import Data Master Employee Contract";				
					
					for ($j=0;$j<=4;$j++){
						switch ($j) {
							case 0: //nik
								$empid	=	trim($value[$j]);
								break;
							case 2://in kontrak
								$datefr	=	formatDate($value[$j]);
								break;
							case 3:	//out kontrak
								$datetl	=	formatDate($value[$j]);
								break;									
							default: 
								break;									
						}
					}
					
					$s	=	"select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$q	=	sql_query($s);
					$r	=	sql_fetch_array($q);
					
					if($r){
						if(!empty($value[0])){
							$empid_ex	=	explode("-",$empid);
							$nocontract	=	str_replace("-","",$datefr)."_".$empid_ex[1];
							$empstsid	=	"1,Contract";

							$query		=	"select * from `tbempappointltra` where `empid`='$empid' AND `nocontract`='$nocontract' AND `datefr`='$datefr' AND `datetl`='$datetl'";
							$sql		=	@sql_query($query);
							$r			=	@sql_fetch_array($sql);
							
							if(!$r){						
								$query	=	"INSERT INTO `tbempappointltra` (`empid`,`nocontract`, `datet`, `empstsid`, `datefr`, `datetl`,`updated`, `username`, `flags`) VALUES ('$empid','$nocontract', '$datefr', '$empstsid', '$datefr','$datetl','$now', '$keico_username','0')";
								
								$hasil 	= 	@sql_query($query);
							}else{
								$query	=	"UPDATE `tbempappointltra` SET `empid`='$empid', `nocontract`='$nocontract', `datet`='$datefr', `datefr`='$datefr', `datetl`='$datetl', `empstsid`='$empstsid',`updated`='$now', `username`='$keico_username', `flags`='0' WHERE `empid`='$empid' AND `nocontract`='$nocontract' AND `datefr`='$datefr' AND `datetl`='$datetl'";
								
								$hasil 	= 	@sql_query($query); 
							}

							// jika proses insert data sukses, maka counter $sukses bertambah
							// jika gagal, maka counter $gagal yang bertambah 
							if ($hasil){
								$yes++;
								$sql	=	"update `tbempinfa` set `empstsid`='$empstsid',`resigndate`='$datetl',`updated`='$now', `username`='$keico_username' where `empid`='$empid'";	
								$sql	=	@sql_query($sql);
								$r		=	@sql_fetch_array($sql);										
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada				
				
				}if ($toprocess=="4"){ //family employee
					$query="";
					$hal="Import Data Master Employee Family";				
					//echo $hal."<br/>";exit;
					$isi=0;
					for ($j=0;$j<=9;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 2 ://nama suami atau istri
								$namefamily=trim($value[$j]);															
								break;
							case 3 :	//tgl lahir suami atau istri
								$datepicker=formatDate($value[$j]);
								$isi++;
								if ($namefamily<>"") {save();}
								break;									
							case 4://nama anak1
								$namefamily=trim($value[$j]);															
								break;
							case 5:	//tgl lahir suami atau istri
								$datepicker=formatDate($value[$j]);
								$isi++;
								if ($namefamily<>"") {save();}
								break;									
							case 6://nama suami atau istri
								$namefamily=trim($value[$j]);															
								break;
							case 7 :	//tgl lahir suami atau istri
								$datepicker=formatDate($value[$j]);
								$isi++;
								if ($namefamily<>"") {save();}
								break;									
							case 8 ://nama suami atau istri
								$namefamily=trim($value[$j]);															
								break;
							case 9 :	//tgl lahir suami atau istri
								$datepicker=formatDate($value[$j]);
								$isi++;
								if ($namefamily<>"") {save();}
								break;									
							default: 
								break;									
						} //end select
					} //end for	family				

				}if ($toprocess=="5"){ //employee allowance title
					$query="";
					$hal="Import Data Master Employee Allowance";				
					
					for ($j=0;$j<=5;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 2://title 
								$payjobid=trim($value[$j]); 
								$payjobid=str_replace("0","",$payjobid);
								break;
							case 3:	//fungtion								
								$fanctgrp_allw=trim($value[$j]); 
								$fanctgrp_allw=str_replace("0","",$fanctgrp_allw);
								break;
							case 4:	//family								
								$payfamid=trim($value[$j]); 
								$payfamid=str_replace("0","",$payfamid);
								break;
							case 5:	//port office								
								$payportid=trim($value[$j]); 
								$payportid=str_replace("0","",$payportid);
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$r=sql_fetch_array($q);
					if($r){						
						if(!empty($value[0])){														
							$query="UPDATE `tbempinfa` SET `payjobid`='$payjobid',`fanctgrp_allw`='$fanctgrp_allw', ";
							$query.="`payfamid`='$payfamid',`portoffgrp_allw`='$payportid' WHERE `empid`='$empid' ";
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp allow
				 
				}if ($toprocess=="6"){ //employee tax status
					$query="";
					$hal="Import Data Master Employee tax";				
					
					for ($j=0;$j<=5;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 2://taxsts 
								$emptax=trim($value[$j]); 
								if((substr(strtolower($emptax), 0, 2) == "tk") && (strlen($emptax)==2)){
									$emptax="TK0";
								}else{
									$emptax=trim($value[$j]);
								}
								$emptax=findArray($emptax, $arr14);
								$emptax=$emptax;
								echo $emptax." ";
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$r=sql_fetch_array($q);
					if($r){						
						$sdate='2016-01-01';
						$query="select * from `tbemptaxstatusa` where `empid`='$empid' and `datet`='$sdate'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						if(!$r){									
							$s="INSERT INTO `tbemptaxstatusa` (`empid`,`maritalcid`,`datet`,`updated`,`username`) ";
							$s.=" VALUES('$empid','$emptax','$sdate','$now','$keico_username')";
							$hasil = sql_query($s);										
						}else{
							if ($onlyinsert=="0") {
								$s="UPDATE `tbemptaxstatusa` SET `maritalcid`='$emptax',`datet`='$sdate',`updated`='$now' ";
								$s.=" WHERE `empid`='$empid' and `datet`='$sdate'";
								$hasil = sql_query($s);	
							}
						}
								
							if ($hasil){
								$yes++;
							}//hasil					
					}//jika di employee ada
				

				}if ($toprocess=="7"){ //employee training
					$query="";
					$hal="Import Data Master Employee Training";				
					
					for ($j=0;$j<=9;$j++){
						switch ($j) {
							case 0: //nik bu userid
								$empid=trim($value[$j]);
								break;
							case 5: //start
								$thn=substr($value[$j],0, 4);
								$bln=substr($value[$j], 4, 2);
								$tgl=substr($value[$j], -2);
								$datefr=$thn."-".$bln."-".$tgl;
								break;
							case 6: //end								
								$thn=substr($value[$j],0, 4);
								$bln=substr($value[$j], 4, 2);
								$tgl=substr($value[$j], -2);
								$datetl=$thn."-".$bln."-".$tgl;
								$datetl=($$thn=="")?$datefr:$datetl;
								break;
							case 7://topic 
								$topic=trim($value[$j]);
								$topic=substr($topic,0, 32);
								break;
							case 8://provider 
								$provider=trim($value[$j]);
								$provider=substr($provider,0, 32);
								break;
							case 9://descr 
								$descr=trim($value[$j]);
								$descr=substr($descr,0, 255);
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `userid`='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$r=sql_fetch_array($q);
					if($r){						
						$empid=$r["empid"];
						$typetra="TRA";
						
						$query="select * from `tbemptraininga` where `empid`='$empid' and `datefr`='$datefr' and `datetl`='$datetl' and `topic`='$topic'";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);
						
						if(!$r){									
							$s="INSERT INTO `tbemptraininga` (`empid`, `topic`, `datefr`, `datetl`, `typetra`, `provider`, `descr`, `address`, `weighting`, ";
							$s.="`score`, `updated`,`username`) VALUES ('$empid', '$topic', '$datefr', '$datetl', '$typetra', '$provider', '$descr','-', ";
							$s.="'0', '0', '$now','$keico_username')"; 
							
							$hasil = sql_query($s);										
						}else{
							if ($onlyinsert=="0") {
								$s="UPDATE `tbemptraininga` SET updated='$now', `username`='$keico_username', `typetra`='$typetra', `descr`='$descr', ";
								$s.="`address`='-', `provider`='$provider', `weighting`='0', `score`='0' where `empid`='$empid' and ";
								$s.="`datefr`='$datefr' and `datetl`='$datetl' and `topic`='$topic'";
								
								$hasil = sql_query($s);	
							}
						}
								
						if ($hasil){
							$yes++;
						}//hasil					
					}//jika di employee ada
					
				}if ($toprocess=="8"){ //employee shift
					$query="";
					$hal="Import Data Master Employee Shift";				
					
					for ($j=0;$j<=5;$j++){
						switch ($j) {
							case 0: //nik
								$empid=trim($value[$j]);
								break;
							case 2://shift 
								$groupshift=trim($value[$j]); 
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$r=sql_fetch_array($q);
					
					if($r){						
						if(!empty($value[0])){														
							$query="UPDATE `tbempinfa` SET `shiftid`='$groupshift' WHERE `empid`='$empid' ";
							
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp allow

				}if ($toprocess=="9"){ //employee allowance transport
					$query="";
					$hal="Import Data Master Employee Allowance";				
					
					for ($j=0;$j<=5;$j++){
						switch ($j) {
							case 0: //nik = userid
								$empid=trim($value[$j]);
								break;
							case 2://transport 
								$paytransid=trim($value[$j]); 
								$paytransid==($paytransid=="")?"0":$paytransid;
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbempinfa where `userid`='$empid' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$r=sql_fetch_array($q);
					if($r){						
						if(!empty($value[0])){
							$empid=$r["empid"];
							$query="UPDATE `tbempinfa` SET `paytransid`='$paytransid' WHERE `userid`='$empid' ";
							
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp allow
				 
				}if ($toprocess=="10"){ //employee religion
					$query="";
					$hal="Import Data Master Employee Religion";				
					
					for ($j=0;$j<=3;$j++){
						switch ($j) {
							case 0: //nik = userid
								$empid=trim($value[$j]);
								break;
							case 2://religi 
								$value[$j]=findArray($value[$j], $arr);
								$religi=trim($value[$j]); 
								$religi==($religi=="")?"":$religi;
								break;
							default: 
								break;									
						}
					}
								
					$s="select * from tbemppersinfa where `empid`='$empid'";
					$q=sql_query($s);
					$r=sql_fetch_array($q);
					
					if($r){						
						if(!empty($value[0])){
							//$empid=$r["empid"];
							$query="UPDATE `tbemppersinfa` SET `relid`='$religi' WHERE `empid`='$empid' ";
							
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}//hasil
						} //jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp religi
				 
				}if ($toprocess=="11"){ //employee education
					$query="";
					$hal="Import Data Master Employee Education";				
					
					for ($j=0;$j<=3;$j++){
						switch ($j) {
							case 0: //nik = userid
								$empid=trim($value[$j]);
								break;
							case 2://tamatan 
								$educateid=trim($value[$j]); 
								$educateid==($educateid=="")?"":$educateid;
								break;
							case 3://nama scool 
								$educatename=trim($value[$j]); 
								$educatename==($educatename=="")?"":$educatename;
								break;
							default: 
								break;									
						}
					}
					if(!empty($value[0])){			
						$s="select * from `tbempeducationa` where `empid`='$empid' ";
						$q=sql_query($s);
						$r=sql_fetch_array($q);
						
						if($r){						
							//$empid=$r["empid"];
							$query="UPDATE `tbempeducationa` SET `eduid`='$educateid',`schooln`='$educatename' WHERE `empid`='$empid' ";
							
							
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}//hasil
						} else{
							$query="INSERT INTO `tbempeducationa` (`empid`,`eduid`, `schooln`, `updated`, `username`) VALUES ('$empid','$educateid', '$educatename', '$now', '$keico_username')";
							$hasil = @sql_query($query);
								
							if ($hasil){
								$yes++;
							}//hasil
						}//jika isi excell tidak kosong
					}//jika di employee ada
				 //end emp edu
				}
				
			if ($toprocess=="12"){ //Import Card
					$query="";
					$hal="IMPORT CARD";				
					
					for ($j=0;$j<=3;$j++){
						switch ($j) {
							case 0: 
								$userid=$value[$j];
								break;
							case 1:
								$name=$value[$j];
								list($firstname,$midname,$lastname)=explode(" ",$name);
								break;
							case 2:
								$empid=$value[$j];
								
								break;
							default: 
								break;									
						}
					} 
				
					// if(!empty($userid) && substr($cardid,0,1) <> "-"){
					if(!empty($userid)){
						
						// $S="SELECT * FROM `tbempinfa` WHERE CONCAT(`firstname`,' ',`midname`, ' ',`lastname`)='$name'";
						
						// $Q=sql_query($S);
						// $D=sql_fetch_array($Q);
						
						
						// echo $D['userid']." ".$cardid." ".$D['empid']."<br/>";
						// $output.= "<tr>
								// <td>".$D['userid']."</td>
								// <td>".$cardid."</td>
								// <td>".$D['empid']."</td>
						// </tr>";
						$s="select * from `tbempinfa` where `empid`='$empid'";
						$q=sql_query($s);
						$r=sql_fetch_array($q);
						
						$query="UPDATE `tbempinfa` SET `userid`='' WHERE `userid`='$userid' ";
						$hasil = sql_query($query); 
						
						if($r){
							$query="UPDATE `tbempinfa` SET `userid`='$userid',`empstsid`='1,Contract' WHERE `empid`='$empid' ";
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}
						}else{
							$query="INSERT INTO `tbempinfa` (`empid`,`userid`,`companyid`,`deptid`,`divisionid`,`positionid`,`empstsid`, `firstname`, `midname`, `lastname`) VALUES ('$empid','$userid','002,PT. Darya Varia Laboratoria Tbk','69,Other','4,Other','99,Other','2,Permanent','$firstname','$midname','$lastname')";
							$hasil=sql_query($query);
							
							if($hasil){
								$yes++;
							}	
						}
					}
				}

				if ($toprocess=="13"){ //Import OLD User ID
					
					$query	=	"";
					$hal	=	"IMPORT CARD";				
					
					for ($j=0;$j<=3;$j++){
						switch ($j) {
							case 0: 
								$userid=$value[$j];
								break;
							case 1:
								$cardid=$value[$j];

								break;
							case 2:
								$empid=$value[$j];
								
								break;
							default: 
								break;									
						}
					}
	
					// if(!empty($userid) && substr($cardid,0,1) <> "-"){ 
					if(!empty($userid)){
						
						// $S="SELECT * FROM `tbempinfa` WHERE CONCAT(`firstname`,' ',`midname`, ' ',`lastname`)='$name'";
						
						// $Q=sql_query($S);
						// $D=sql_fetch_array($Q);
						
						
						// echo $D['userid']." ".$cardid." ".$D['empid']."<br/>";
						// $output.= "<tr>
								// <td>".$D['userid']."</td>
								// <td>".$cardid."</td>
								// <td>".$D['empid']."</td>
						// </tr>";
						$s	=	"select * from `tbempinfa` where `empid`='$empid'";
						// echo $s."<br/>"; 
						$q	=	sql_query($s);
						$r	=	sql_fetch_array($q);
						
						if($r){						
							$query	=	"UPDATE `tbempinfa` SET `userid_new`='$userid',`empstsid`='1,Contract' WHERE `empid`='$empid' ";
							$hasil 	=	sql_query($query); 
								
							if ($hasil){
								$yes++;
							}
						}else{
							$query="INSERT INTO `tbempinfa` (`empid`,`userid`,`companyid`,`deptid`,`divisionid`,`positionid`,`empstsid`) VALUES ('$empid','$userid','002,PT. Darya Varia Laboratoria Tbk','69,Other','4,Other','99,Other','2,Permanent')";
							// echo $query."<br/>";
							// $hasil=sql_query($query);
							
							if($hasil){
								$yes++;
							}	
						}
					}
				}


				if ($toprocess=="14"){ //Import Card
					$query="";
					$hal="IMPORT Shift Employee";				
					
					for ($j=0;$j<=3;$j++){
						switch ($j) {
							case 0: 
								$empid=$value[$j];
								break;
							case 1:
								$name=$value[$j];
								list($firstname,$midname,$lastname)=explode(" ",$name);
								break;
							case 2:
								$shiftid=$value[$j];
								
								break;
							default: 
								break;									
						}
					} 
				
					if(!empty($empid)){
						$s="select * from `tbempinfa` where `empid`='$empid'";
						$q=sql_query($s);
						$r=sql_fetch_array($q);
						
						
						
						if($r){
							$query="UPDATE `tbempinfa` SET `shiftid`='$shiftid' WHERE `empid`='$empid' ";
							$hasil = sql_query($query); 
								
							if ($hasil){
								$yes++;
							}
						}
					}
				}
			}
			$output.="</table>";
			echo $output;
			$prc=1; 
		}
	}
	
	function save() {
		global $keico_username;global $now;global $empid;global $namefamily;global $yes;					
		global $datepicker;global $status;global $status;global $fndmenu;global $isi;
		
		$s="select * from tbempinfa where `empid`='$empid' and empstsid<>'3,Not Active'";
		$q=sql_query($s);
		$r=sql_fetch_array($q);
		if($r){
			$sql="select * from tbemppersinfa where `empid`='$empid'";
			$quary=sql_query($sql);
			$rw=sql_fetch_array($quary);
			if($rw){ $sex=$rw['genderid'];}
			
			if ($isi==1) {
				switch ($sex) {
					case "1,Male": $status="Wife";break;
					default: $status="Husband";break;
				}
			} else { $status="Children"; }
										
			$query1="select * from `tbempfamilya` where `empid`='$empid' AND `name_family`='$namefamily' and `status_family`='$status2'";
			$sql=@sql_query($query1);
			$r=@sql_fetch_array($sql);
			
			if(!$r){						 
				$query="INSERT INTO `tbempfamilya` (`empid`, `name_family`, `status_family`, `born`,`updated`,`username`, `tgl_input`) VALUES ('$empid', '$namefamily', '$status', '$datepicker', '$now','$keico_username', '$now')";
				
				$hasil = @sql_query($query);
			}else{
				$query="UPDATE `tbempfamilya` SET `updated`='$now', `username`='$keico_username', `empid` = '$empid', `name_family`='$namefamily', `status_family`='$status', `born`='$datepicker', `tgl_input`='$now' WHERE `empid`='$empid' AND `name_family`='$namefamily' and `status_family`='$status' ";
				
				$hasil = @sql_query($query); 
			}

			// jika proses insert data sukses, maka counter $sukses bertambah
			// jika gagal, maka counter $gagal yang bertambah 
			if ($hasil){
				$yes++;
			}//hasil
		}//jika di employee ada
	} //save

	function findArray($value, $arr=""){
		$str=strtolower($value);
		
		if(is_array($arr)) {
            $find = array_search($str, $arr["id"]);
			
            if ($find > 0) {
                if ($find > 0) $str = $arr["full"][$find];
            } else {
                $find = array_search($str, $arr["name"]);
                if ($find > 0) {
                    if ($find > 0) $str = $arr["full"][$find];
                } else {
                    $find = array_search($str, $arr["str"]);
                    if ($find > 0) $str = $arr["full"][$find]; else $str = $value;
                }
            }
        }
		
		return $str;
	}
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}

	if ($prc==1){
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		echo "<a href='$uri?menu=tbempimpexca.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again.. <br/>";
		echo $msg."<br/>";
		Log_User("-----", $hal, "-----");
	}else{
?>
		<!--FORM===========================================================================================================================-->
		<body>
			<p class="title_top_content">Import Data From MS. Excel</p>
			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempimpexca.php" method="post" name="frmImp" enctype="multipart/form-data">
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Data Selector</td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="100" height="25" valign="top"><strong>Import File</strong></td>
							<td height="25" valign="top"><input style="width:550px" type="file" name="files" id="files"></td>
						</tr>
						<tr valign="top">
							<td><strong>Import To</strong></td>
							<td>
								<select name="toprocess" id="toprocess">
									<option value=""> &nbsp;&nbsp;&nbsp; ==Select One== &nbsp;&nbsp;&nbsp; </option>
									<?php
										$arr=array(1 => "Employee Master","Employee Salary","Log Contract", "Log Family", "Log Alowance", "Log TaxSts", "Log Training","Employee Shift","Transport Allowance","Employee Religion","Employee Education","IMPORT CARD","Import Old User Id", "Employee Shift");
										
										for ($i=1; $i <= count($arr); $i++){//
											if($i==1 || $i==12 || $i==13 || $i==14){
												$ya=(strtolower($toprocess) == strtolower($arr[$i]))?"selected":"";
												echo "<option value=\"$i\" $ya> $arr[$i]</option>";
											}
										}//
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td> </td>
							<td> <input type="checkbox" name="check_in" value="Check In"  /> Insert Only (for employee) </td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
					</table>
				</div>
				<div style="clear:both; height:10px;"></div>
				<div style="border:1px solid #CCC; width:850px; overflow:hidden">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" class="title_in_box2">Control Information</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
						<tr>
							<td>
								<input type="submit" name="process" id="process" class="button_add" value="Process" />
								<input type="submit" name="download1" id="download1" class="button_other" value="Download Format Example"/>
								<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
							</td>
						</tr>
						<tr>
							<td height="10"></td>
						</tr>
					</table>
				</div>
			</form>
		</body>
		<!--END FORM===========================================================================================================================-->
	<?php 
	}
	?>
</html>
<?php
function insert_master_employee(){
	GLOBAL $empid; GLOBAL $firstname; GLOBAL $midname; GLOBAL $lastname; GLOBAL $userid; GLOBAL $cmpny;
	GLOBAL $dvi; GLOBAL $dept; GLOBAL $emppos; GLOBAL $hireDate;  GLOBAL $empsts;  GLOBAL $empctg; GLOBAL $groupshift;
	GLOBAL $scedule; GLOBAL $leaveann; GLOBAL $leavecrd; GLOBAL $leavemax; GLOBAL $jamsostekid; GLOBAL $NPWPEmp;
	GLOBAL $taxmtd; GLOBAL $maritalid; GLOBAL $email; GLOBAL $empbanknm1; GLOBAL $empbankrk1; GLOBAL $empbanknm2;
	GLOBAL $empbankrk2; GLOBAL $empbanknm3; GLOBAL $empbankrk3; GLOBAL $placeofjob; GLOBAL $empUnion; GLOBAL $empcoop;
	GLOBAL $empaccnm1; GLOBAL $now; GLOBAL $keico_username; GLOBAL $leavecrd; GLOBAL $hasil; global $cardid; global $noHp;
	
	$query="INSERT INTO `tbempinfa` (`empid`,`firstname`,`midname`,`lastname`,`userid`,`companyid`,`divisionid`, ";
	$query.="`deptid`,`positionid`,`hiredate`,`empstsid`,`shiftid`,`groupid`,";
	$query.="`email`, ";
	$query.="`updated`,`username`,`resigndate`, `cardid`, `intphone`) VALUES (";
	$query.="'$empid','$firstname','$midname', '$lastname','$userid','$cmpny','$dvi','$dept','$emppos', ";
	$query.="'$hireDate','$empsts','$groupshift','$scedule', '$email', ";
	$query.="'$now', '$keico_username', '2020-12-30', '$cardid', '$noHp')";
	
	$hasil = sql_query($query) or die(sql_error());
}

function update_master_employee(){
	GLOBAL $dvi; GLOBAL $firstname; GLOBAL $midname; GLOBAL $lastname; GLOBAL $userid; GLOBAL $cmpny; GLOBAL $emppos; GLOBAL $dept;
	GLOBAL $hireDate; GLOBAL $empsts; GLOBAL $empctg; GLOBAL $groupshift; GLOBAL $scedule; GLOBAL $leaveann; GLOBAL $leavecrd;
	GLOBAL $leavemax; GLOBAL $jamsostekid; GLOBAL $NPWPEmp; GLOBAL $taxmtd; GLOBAL $maritalid; GLOBAL $email; GLOBAL $empid;
	GLOBAL $hasil;global $cardid; global $noHp;
	
	$query="update `tbempinfa` set `divisionid`='$dvi' ";
									
	if($firstname<>""){
		$query.=",`firstname`='$firstname'";
	}
									
	if($midname<>""){
		$query.=",`midname`='$midname'";
	}
									
	if($lastname<>""){
		$query.=",`lastname`='$lastname'";
	}
									
	if($userid<>""){
		$query.=",`userid`='$userid'";
	}
									
	if($cmpny<>""){
		$query.=",`companyid`='$cmpny'";
	}
									
	if($emppos<>""){
		$query.=",`positionid`='$emppos'";
	}
									
	if($cardid<>""){
		$query.=",`cardid`='$cardid'";
	}
									
	if($noHp<>""){
		$query.=",`intphone`='$noHp'";
	}
									
	if($dept<>""){
		$query.=",`deptid`='$dept'";
	}
									
	if($hireDate<>"" || $hireDate<>"0000-00-00"){
		$query.=",`hiredate`='$hireDate'";
	}
									
	if($empsts<>""){
		$query.=",`empstsid`='$empsts'";
	}
									
	if($empctg<>""){
		$query.=",`empcatid`='$empctg'";
	}
									
	if($groupshift<>""){
		$query.=",`shiftid`='$groupshift'";
	}
									
	if($scedule<>""){
		$query.=",`groupid`='$scedule'";
	}
									
	if($leaveann<>""){
		$query.=",`annualleave`='$leaveann'";
	}
									
	if($leavecrd<>""){
		$query.=",`leavecredits`='$leavecrd'";
	}
									
	if($leavemax<>""){
		$query.=",`maxcredits`='$leavemax'";
	}
									
	if($jamsostekid<>""){
		$query.=",`jamsostek`='$jamsostekid'";
	}
									
	if($NPWPEmp<>""){
		$query.=",`taxid`='$NPWPEmp'";
	}
									
	if($taxmtd<>""){
		$query.=",`taxmethodid`='$taxmtd'";
	}
									
	if($maritalid<>""){
		$query.=",`maritalcid`='$maritalid'";
	}
									
	if($email<>""){
		$query.=",`email`='$email'";
	}
									
	$query.="WHERE `empid`='$empid'";
	
	$hasil = @sql_query($query); 
}

function insert_tax_status(){
	GLOBAL $empid; GLOBAL $emptax; GLOBAL $sdate; GLOBAL $now; GLOBAL $keico_username;
	
	$s="INSERT INTO `tbemptaxstatusa` (`empid`,`maritalcid`,`datet`,`updated`,`username`) ";
	$s.=" VALUES('$empid','$emptax','$sdate','$now','$keico_username')";	
	sql_query($s);	
}

function update_tax_status(){
	GLOBAL $emptax; GLOBAL $sdate; GLOBAL $now; GLOBAL $empid;
	
	$s="UPDATE `tbemptaxstatusa` SET `maritalcid`='$emptax',`datet`='$sdate',`updated`='$now' ";
	$s.=" WHERE `empid`='$empid' and `datet`='$sdate'";
	sql_query($s);	
}

function insert_personal_employee(){
	GLOBAL $empid; GLOBAL $firstname; GLOBAL $midname; GLOBAL $lastname; GLOBAL $birthdate; GLOBAL $birthplace;
	GLOBAL $empktp; GLOBAL $empsex; GLOBAL $alamat; GLOBAL $maritalid; GLOBAL $numchild; GLOBAL $now; GLOBAL $keico_username;
	
	$s="INSERT INTO `tbemppersinfa` (`empid`,`firstname`,`midname`,`lastname`,`birthday`,`hometown`, ";
	$s.="`citizenid`,`genderid`,`address1`,`maritalid`,`numofchild`,`updated`, `username`) VALUES ('$empid', ";
	$s.="'$firstname','$midname','$lastname','$birthdate','$birthplace','$empktp','$empsex', ";
	$s.="'$alamat','$maritalid','$numchild','$now','$keico_username')"; 
	sql_query($s);	
}

function update_personal_employee(){
	GLOBAL $firstname; GLOBAL $midname; GLOBAL $lastname; GLOBAL $birthdate; GLOBAL $birthplace; GLOBAL $empktp;
	GLOBAL $empsex; GLOBAL $alamat; GLOBAL $maritalid; GLOBAL $numchild; GLOBAL $now; GLOBAL $keico_username;
	GLOBAL $empid;
	
	$s="UPDATE `tbemppersinfa` SET `firstname`='$firstname',`midname`='$midname',`lastname`='$lastname',`birthday`='$birthdate',`hometown`='$birthplace',`citizenid`='$empktp', ";
	$s.="`genderid`='$empsex',`address1`='$alamat',`maritalid`='$maritalid',`numofchild`='$numchild', ";
	$s.="`updated`='$now',`username`='$keico_username' WHERE `empid`='$empid'";
	sql_query($s);	
}
?>
