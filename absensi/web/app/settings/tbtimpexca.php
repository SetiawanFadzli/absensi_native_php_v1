<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbtimpexca.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$menu ="Table Import MS. Excel";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Table - Import MS. Excell to Data</title>
		<?php echo $grabber; ?>
	</head>
	<?php	
		$toprocess=$_POST["toprocess"];
	
		if (empty($toprocess) || $toprocess==1){
			$ya1="selected"; $ya2=""; $ya3="";
			$ya4="";$ya5="";
		}else if($toprocess==2){
			$ya1=""; $ya2="selected"; $ya3="";
			$ya4="";$ya5="";
		}else if($toprocess==3){
			$ya1=""; $ya2=""; $ya3="selected";
			$ya4="";$ya5="";
		}else if($toprocess==4){
			$ya1=""; $ya2=""; $ya3="";
			$ya4="selected";$ya5="";
		}else if($toprocess==5){
			$ya1=""; $ya2=""; $ya3="";
			$ya4="";$ya5="selected";
		}
	
		if($_POST['example']){
			if ($toprocess == 1){
				$url='common/bin/temp_bank.xls';
			}else if($toprocess == 2){
				$url='common/bin/temp_education.xls';
			}else if($toprocess == 3){
				$url='common/bin/temp_division.xls';
			}else if($toprocess == 4){
				$url='common/bin/temp_department.xls';
			}else if($toprocess == 5){
				$url='common/bin/temp_position.xls';
			}	
			echo "<iframe src=\"$url\" style=\"display: none;\"></iframe>";
		}
		
		 
		if ($_POST["process"]){
			require 'common/function/PHPExcel.php';
			require_once 'common/function/PHPExcel/IOFactory.php';
			
			// ========================================================
			// Diperbaharui oleh bon
			// Agar bisa membaca format excell 2003 ke atas
			// ========================================================
			
			
			$yes=0;
			$no=0;
			$path=$_FILES['files']['tmp_name'];
			$type=$_FILES['files']['type'];
			$date=date("Y-m-d");
			$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
			$company=getMyCookies("companyselect_" . $user);
			
			if (!empty($path) || $type=="application/vnd.ms-excel"){			
				$arr=array();
				$n=0;
			
				if($toprocess == 3){
					$query="SELECT * FROM `tbtcompanya`";
					$mysql=sql_query($query);
					
					while($r=sql_fetch_array($mysql)){
						$n++;
						$arr["id"][$n]=strtolower($r["companyid"]);
						$arr["name"][$n]=strtolower($r["companyname"]);
						$arr["full"][$n]=$r["companyid"] . "," . $r["companyname"];
						$arr["str"][$n]=strtolower($r["companyid"] . "," . $r["companyname"]);
					}
				}else if($toprocess == 4){
					$query="SELECT * FROM `tbtdivisiona` where `branchfrid`='$company'";
					$mysql=sql_query($query);
					
					while($r=sql_fetch_array($mysql)){
						$n++;
						$arr["id"][$n]=strtolower($r["divisionid"]);
						$arr["name"][$n]=strtolower($r["divisionname"]);
						$arr["full"][$n]=$r["divisionid"] . "," . $r["divisionname"];
						$arr["str"][$n]=strtolower($r["divisionid"] . "," . $r["divisionname"]);
					}
				}else if($toprocess == 5){
					$query="SELECT * FROM `tbtpositiona`";
					$mysql=sql_query($query);
					
					while($r=sql_fetch_array($mysql)){
						$n++;
						$arr["id"][$n]=strtolower($r["positionid"]);
						$arr["name"][$n]=strtolower($r["descr"]);
						$arr["full"][$n]=$r["positionid"] . "," . $r["descr"];
						$arr["str"][$n]=strtolower($r["positionid"] . "," . $r["descr"]);
					}
				}else if($toprocess == "kpp"){
					$query="SELECT * FROM `tbtkppa`";
					$mysql=sql_query($query);
					
					while($r=sql_fetch_array($mysql)){
						$n++;
						$arr["id"][$n]=strtolower($r["id"]);
						$arr["name"][$n]=strtolower($r["name"]);
						$arr["full"][$n]=$r["id"] . "," . $r["name"];
						$arr["str"][$n]=strtolower($r["id"] . "," . $r["name"]);
					}
				}else if($toprocess == "slycalc"){
					$query="SELECT * FROM `tbpayprocessa`";
					$mysql=sql_query($query);
					
					while($r=sql_fetch_array($mysql)){
						$n++;
						$arr["id"][$n]=strtolower($r["id"]);
						$arr["name"][$n]=strtolower($r["name"]);
						$arr["full"][$n]=$r["id"] . "," . $r["name"];
						$arr["str"][$n]=strtolower($r["id"] . "," . $r["name"]);
					}
				}
			
				$objPHPExcel = PHPExcel_IOFactory::load($path); // Reader excell 
				$objWorksheet = $objPHPExcel->getActiveSheet();
				$worksheetTitle     = $objWorksheet->getTitle();
				$highestRow         = $objWorksheet->getHighestRow();
				$highestColumn      = $objWorksheet->getHighestColumn();
				$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
				$nrColumns = ord($highestColumn) - 64; // Reader Excell End
			
				for ($row = 2; $row <= $highestRow; $row++) { // Baca data dimulai dari baris ke-2
					$value=array();
					$desc=array();
					for ($col = 0; $col < $highestColumnIndex; $col++) {
					   $cell = $objWorksheet->getCellByColumnAndRow($col, $row);
					   $value[] = $cell->getValue();					   
					}
					
					if ($toprocess == 1){
						$query="INSERT INTO `tbtbanka` (`bankid`, `bankname`, `branch`, `bankaddr`, `updated`, 
								`username`) VALUES (";
						
						for ($j=0; $j < 4; $j++){
							$query.="'" . $value[$j] . "', ";
						}
						
						$query.="'$date', '$user')";
					} else if ($toprocess == 2) {
						$query="INSERT INTO `tbteducationa` (`eduid`, `grade`, `descr`, `updated`, `username`) 
								VALUES (";
						
						for ($j=0; $j < 3; $j++){
							$query.="'".$value[$j]."', ";
						}
						
						$query.="'$date', '$user')";
					} else if ($toprocess == 3) {
					
						$query="INSERT INTO `tbtdivisiona` (`divisionid`, `divisionname`, `branchfrid`, `updated`, 
								`username`) VALUES (";
						
						for ($j=0; $j < 3; $j++){
							if($j == 2)	{
								$value[$j]=findArray($value[$j]);
							}
							
							$query.="'" . $value[$j] . "', ";
						}
						
						$query.="'$date', '$user')";
					} else if ($toprocess == 4) {
						$query="INSERT INTO `tbtdepta` (`deptid`, `deptname`, `branchfrid`, `companyid`, `updated`, 
								`username`) VALUES (";
						
						for ($j=0; $j < 3; $j++){
							if($j == 2)	$value[$j]=findArray($value[$j]);
							$query.="'".$value[$j]."', ";
						}
						
						$query.="'$company', '$date', '$user')";
					} else if ($toprocess == 5) {
						$query="INSERT INTO `tbtpositiona` (`positionid`, `descr`, `grade`, `companyid`, `updated`, 
								`username`) VALUES (";
						
						for ($j=0; $j < 3; $j++){
							$query.="'".$value[$j]."', ";
						}
						
						$query.="'$company', '$date', '$user')";
					}else if ($toprocess == "kpp") {
						$query="INSERT INTO `tbtkppa` (`id`, `name`, `address`, `no_telp`, `no_fax`, `updated`, 
								`username`) VALUES (";
						
						for ($j=0; $j <= 4; $j++){
							$query.="'".$value[$j]."', ";
						}
						
						$query.="NOW(), '$user')";
					}else if ($toprocess == "slycalc") {
						//cek userid, jika kosong maka tidak disimpan
						
						if ($value[1] <>""){
							//cari nama by empid
							$cari="select * from `tbempinfa` where `userid`='$value[1]'";
							$sql2=sql_query($cari);
							$r2=sql_fetch_array($sql2);
							$empid_x=$r2['empid'];
							$nama_x=$r2['firstname']." ".$r2['midname']." ".$r2['lastname'];
							$companyid_x=$r2['companyid'];
							$divisionid_x=$r2['divisionid'];
							$deptid_x=$r2['deptid'];
							$titleid_x=$r2['titleid'];
							$leveltrk=$r2['paygrpid'];
							$pph21param=$r2['astekcalc'];
							$empsts=$r2['empstsid'];
							//---------------------------------------------------------------------------------------------------
								
							
							$query="INSERT INTO `tbpayprocessa` (`empid`, `name`, `leveltrk`, `pph21param`, 
							`empsts`, `companyid`, `deptid`, `titleid`, `datefr`, `datetl`, `processpay`, `maritalsts`,
							`annual_income`, `incometxth`, `incometxnth`, `incomentx`, `deducbtx`, `deducatx`, 
							`ptkpbiayajbt`, `ptkpwpsendiri`, `ptkptunjangan`, `ptkptotal`, `pkp`, `pph21annual`, 
							`pph21annual2`, `pph21monthly`, `pph21prev`, `pph21paid`, `pph21dec`, 
							`pnarr`, `netto`,";
							
							//mendapatkan komponen table
							$querys="select * from `tbpayleveltrka` where `leveltrk`='$leveltrk' and 
									`companyid`='$companyid_x'";	
							
							$h=0;		
							$sql2=sql_query($querys);
							$r2=sql_fetch_array($sql2);
							for($i=1; $i <= 50; $i++){	
								if ($r2['desc'.$i]<>""){
									$h++;		
									$desc[$h]=$r2['desc'.$i];
									//echo "awal ".$empid_x."--".$h."==>".$desc[$h]."<br>";
								}
							}
							
						
							if ($value[32]<>0){//jika ada pinjaman
								$h++;
								$desc[$h]="Company Loan";
								//echo "loan ".$empid_x."--".$h."==>".$desc[$h]."<br>";
							}
							
							$h++;
							$desc[$h]="PPH21";
							//echo "pphg21 ".$empid_x."--".$h."==>".$desc[$h]."<br>";
							//-------------------------------------------------------------
							
							for ($i=1; $i <= 50; $i++){
								if($desc[$i] != "")	$query.="`desc".$i."`, `amount".$i."`,";
							}
							
							
							$query.="`disparr`,`updated`,`username`) values ";							
							
							
							//nilai dari excell
							
							$query.="('".$empid_x."','$value[7]','$leveltrk','$pph21param','$empsts','$companyid_x','$deptid_x',
							'$titleid_x',";
							
							//ini utk tgl						
							$value[5]=date($format="Y-m",PHPExcel_Shared_Date::ExcelToPHP($value[5]));
							list($y,$m)=explode("-",$value[5]);
							
							
							if ($m==1){ 
								$dfr=$y-1;
								$m=12;
							}else{
								$dfr=$y;
								$m=$m-1;	
							}
							
							$datefr=$dfr."-".$m."-16";
							$datetl=$value[5]."-15";
							
							$query.="'$datefr','$datetl','sly',";
							
							//CEK SUDAH ADA DATA BELUM DI TBPAYRPOCESSA
							//KALAU SUDAH ADA DIHAPUS DULU 
							$strdelete="DELETE FROM `tbpayprocessa` where `empid`='$empid_x' and (`datefr`='$datefr' and `datetl`='$datetl' and `processpay`='sly')";
							$sql2=sql_query($strdelete);
							
							$annualinc=encrypt(0);
							$incometxth=encrypt($value[27]);
							$incometxnth=encrypt(0);
							$incomentx=encrypt(0);
							$deducbtx=encrypt(0);
							$deducatx=encrypt($value[31]);
							$ptkpbiayajbt=encrypt(0);
							$ptkpwpsendiri=encrypt(0);
							$ptkptunjangan=encrypt(0);
							
							//get status pajak dari excell
							//terpaksa harcode dulu ya, karena oimport hanya 1 kali aja untuk penyamaan sistem
							//dan ini berlaku untuk bulan jan-maret 2016 dengan ptkp tahun 2016
							$ptkp_nilai=0;
							$statuspjk=strtolower($value[11]);							
							if ($statuspjk=='s'){
								$sts_pjk='5,TK0';
								$ptkp_nilai=36000000;
							}elseif ($statuspjk=='m'){
								$sts_pjk='1,K0';
								$ptkp_nilai=39000000;
							}elseif ($statuspjk=='m1'){
								$sts_pjk='2,K1';	
								$ptkp_nilai=42000000;
							}elseif ($statuspjk=='m2'){
								$sts_pjk='3,K2';
								$ptkp_nilai=45000000;
							}elseif ($statuspjk=='m3'){
								$sts_pjk='4,K3';
								$ptkp_nilai=48000000;
							}
							
							$ptkptotal=encrypt($ptkp_nilai);
							
							
							
							$pkp=encrypt(0);
							$pph21annual=encrypt(0);
							$pph21annual2=encrypt(0);
							
							//marital status						
							$query.="'".$value[11]."','$annualinc','$incometxth','$incometxnth','$incomentx','$deducbtx',
							'$deducatx','$ptkpbiayajbt','$ptkpwpsendiri','$ptkptunjangan','$ptkptotal','$pkp','$pph21annual','$pph21annual2',";
							
							
							//pph21						
							$pph21prev=encrypt(0);
							$pph21dec=encrypt(0);
							
							$query.="'".encrypt($value[29])."','$pph21prev','".encrypt($value[29])."','$pph21dec','1++++++++++++++---------',";
							
							
							//neto						
							$query.="'".encrypt($value[38])."',";
							
							//Mulai komponen tabel
							$h=0;
							for ($j=13; $j <= 17; $j++){
								$h++;
								$amount[$j]=(empty($value[$j]))?0:$value[$j];		
								$query.="'$desc[$h]','".encrypt($amount[$j])."',";
								
							}	
							$h++;
							$amount[26]=(empty($value[26]))?0:$value[26];		
							$query.="'$desc[$h]','".encrypt($amount[26])."',";
							
							$h++;
							$amount[20]=(empty($value[20]))?0:$value[20];		
							$query.="'$desc[$h]','".encrypt($amount[20])."',";
							
							$h++;
							$amount[19]=(empty($value))?0:$value[19];		
							$query.="'$desc[$h]','".encrypt($amount[19])."',";
							
							$h++;
							$amount[18]=(empty($value[18]))?0:$value[18];		
							$query.="'$desc[$h]','".encrypt($amount[18])."',";
							
							$h++;
							$amount[23]=(empty($value[23]))?0:$value[23];		
							$query.="'$desc[$h]','".encrypt($amount[23])."',";
							
							$h++;
							$amount[21]=(empty($value[21]))?0:$value[21];		
							$query.="'$desc[$h]','".encrypt($amount[21])."',";
							
							$h++;
							$amount[25]=(empty($value[25]))?0:$value[25];		
							$query.="'$desc[$h]','".encrypt($amount[25])."',";
							
							$h++;
							$amount[24]=(empty($value[24]))?0:$value[24];		
							$query.="'$desc[$h]','".encrypt($amount[24])."',";
							
							$h++;
							$amount[22]=(empty($value[22]))?0:$value[22];		
							$query.="'$desc[$h]','".encrypt($amount[22])."',";
							
							$h++;
							$amount[31]=(empty($value[31]))?0:$value[31];		
							$query.="'$desc[$h]','".encrypt($amount[31])."',";
							
							$h++;
							$amount[30]=(empty($value[30]))?0:$value[30];		
							$query.="'$desc[$h]','".encrypt($amount[30])."',";
							
							$h++;
							$amount[28]=(empty($value[28]))?0:$value[28];		
							$query.="'$desc[$h]','".encrypt($amount[28])."',";
							
							$h++;
							$amount[33]=(empty($value[33]))?0:$value[33];		
							$query.="'$desc[$h]','".encrypt($amount[33])."',";
							
							$h++;
							$amount[34]=(empty($value[34]))?0:$value[34];		
							$query.="'$desc[$h]','".encrypt($amount[34])."',";
							
							$h++;
							$amount[36]=(empty($value[36]))?0:$value[36];		
							$query.="'$desc[$h]','".encrypt($amount[36])."',";
							
							$h++;
							$amount[35]=(empty($value[35]))?0:$value[35];		
							$query.="'$desc[$h]','".encrypt($amount[35])."',";
							
							if ($value[32]<>0){//jika ada pinjaman
								$h++;
								$amount[32]=(empty($value[32]))?0:$value[32];		
								$query.="'$desc[$h]','".encrypt($amount[32])."',";
							}
							
							$h++;
							$amount[29]=(empty($value[29]))?0:$value[29];		
							$query.="'$desc[$h]','".encrypt($amount[29])."',";
							
							$query.="'1ccccccccccccccccccccccc',";
							//==============================================end componen table=======================
						
							$query.="'".date("Y-m-d")."', '$user')";						
							//-----------------------------------------------------------
						}
					}
					
						//echo $query."<br><br>";
					/*if ($empid_x=='150406-K6125'){
						echo $query;
					}*/
					
					//echo $query."<br>";
					$prc=1;
					$sql=sql_query($query);
					if($sql) $yes++; else $no++; 
				}
			}
		}
		
	
		function findArray($value){
			global $arr;
			
			$str=strtolower($value);
			
			$find=array_search($str, $arr["id"]);
			if($find > 0){
				if($find > 0) $str=$arr["full"][$find];
			} else {
				$find=array_search($str, $arr["name"]);
				
				if($find > 0){
					$str=$arr["id"][$find].",".$arr["name"][$find];
					
					if($find > 0) $str=$arr["full"][$find];
				} else {
					$find=array_search($str, $arr["str"]);				
					if($find > 0) $str=$arr["full"][$find]; else $str=$value;
				}
			}
			
			return $str;
		}
	
	$menu ="Table Import Data";
	
	if ($prc==1){
		echo "Success : ".$yes."<br />";
		echo "Failed : ".$no."<br /><br />";
		echo "<a href='?menu=tbtimpexca.php'>Click Me</a> if you want go to page ''Import Data MS. Excel'' again..";
	}else{
?>
		<body>
			<p class="title_top_content">Import Data From MS. Excel</p>
			<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtimpexca.php" method="post" name="frmImp" enctype="multipart/form-data">
				<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Data Selector</strong></td>
						</tr>
						<tr>
							<td height="5" colspan="2"></td>
						</tr>
						<tr>
							<td width="125" height="25" valign="top"><strong>Import File</strong></td>
							<td height="25" valign="top"><input type="file" name="files" id="files"></td>
						</tr>
						<tr valign="top">
							<td><strong>Import To</strong></td>
							<td>
								<select name="toprocess" id="toprocess" style="width: 150px;">
									<option value="3" <?php echo $ya3;?>>Division</option>
									<!--<option value="4" <?php echo $ya4;?>>Department</option>
									<option value="5" <?php echo $ya5;?>>Position</option>-->
									<!--<option value="kpp" <?php echo $ya6;?>>KPP Pratama</option>
									<option value="slycalc" <?php echo $ya7;?>>Salary Calculation</option>-->
								</select>
							</td>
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
							<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Control Information</strong></td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
						<tr>
							<td>
								<input type="submit" name="process" class="button_add" id="process" value="Process">
								<input type="submit" name="example" class="button_delete" id="example" value="Example Download"/>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
				<br/>
				<div style="width:850px; overflow:hidden; color:#C00">
					Note : <br/>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Import Division - Company ID / Company Name Column must be match with existing company data <br/>
							&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
				</div>
			</form>
		</body>
	<?php 
	}
	?>
</html>