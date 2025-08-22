<?php 
session_start();
ob_start();

include "function_file/function_getsys.php";
	
require "function_file/function_paging.php";

require "function_file/function_connect_db_klola.php";

$empid=$_GET['empid'];

if(!empty($empid)){
   if(!empty($where))$where.=" and ";
   $where.="`tbarawdata`.`empid` ='".$empid."'";	
   $whereKL.=" `tbsyskl_emp`.`empid` ='".$empid."'";	
}		

if(!empty($divisionid)){
   if(!empty($whereKL))$whereKL.=" and ";
   $whereKL.=" `tbsyskl_emp`.`division` ='".$divisionid."'";	
}
if($whereKL!=""){
	$whereKL = " where ".$whereKL;
}

//echo "whereKL=>".$whereKL."<br/>";
//exit;

$whereKL="WHERE `empid`='ID010406069'";

$selectEmp = sql_query("Select * from `tbsyskl_emp` ".$whereKL."");
$_GET['datepicker']="2016-04-01";
$_GET['datepicker2']="2016-04-30";

$datepicker=$_GET['datepicker'];
$datepicker2=$_GET['datepicker2'];

//echo $selectEmp;

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];


//include "report/phprptinc/ewrcfg3.php"; 
//include "report/phprptinc/ewmysql.php";

use Dompdf\Dompdf;

require 'vendor/autoload.php';


while($data = sql_fetch_array($selectEmp)){
	$empid=$data['empid'];
	$output.="<table style='border: solid black 1px;'>
		<tr>
			<td>E.ID</td>
			<Td>:</td>
			<td>".$data['empid']."</td>
		</tr>
		<tr>
			<td>Name</td>
			<Td>:</td>
			<td>".$data['fullname']."</td>
		</tr>
		<tr>
			<td>Position Title</td>
			<Td>:</td>
			<td>".$data['title']."</td>
		</tr>
		<tr>
			<td>level</td>
			<Td>:</td>
			<td>".$data['spvlevel']."</td>
		</tr>
		
		<tr>
			<td>division</td>
			<Td>:</td>
			<td>".$data['division']."</td>
		</tr>
	</table>";

	$output.="
	<table>
		<tr>
			<td style='border: solid black 1px;'>Date</td>
			<td style='border: solid black 1px;'>In / Out</td>
			<td style='border: solid black 1px;'>Time</td>
			<td style='border: solid black 1px;'>Variance In</td>
			<td style='border: solid black 1px;'>Variance Out</td>
			<td style='border: solid black 1px;'>Mode</td>
		</tr>";

	$sql = "Select * from `tbarawdata` where `empid` = '".$empid."' and `tbarawdata`.`datet` BETWEEN '".$datepicker."' and '".$datepicker2."' order by `datet`, `time`";
	//echo $sql;
	$extQuery = sql_query($sql);
	$no++;
	while($record = sql_fetch_array($extQuery)){
		$no++;

		$ARRDATE[$no] = $record['datet'];

		$ARRTIME[$no] = $record['time'];
		$ARRFK[$no] = $record['fk'];
		$ARRMODE[$no] = $record['mode'];
		
	}

	//echo "74=>".$no;

	for($inARR=1;$inARR<=$no;$inARR++){
		
		if($ARRFK[$inARR]==0){
			$fk = "IN";
		}elseif($ARRFK[$inARR]==30){
			$fk = "OUT";
		}	
		
		if($tglvarian <> $ARRDATE[$inARR]){															
			$jamvarian="";
			$tglvarian="";
			$varian = "";
			//$no = 0;								
			$tglvarian1 = "";
		}																
		
		if($ARRMODE[$inARR]==0){
			$mode = "by CD 2";
		}elseif($ARRMODE[$inARR]==1){
			$mode = "by ID";
		}elseif($ARRMODE[$inARR]==2){
			$mode = "by CD";
		}elseif($ARRMODE[$inARR]==3){
			$mode = "by ID&CD";
		}elseif($ARRMODE[$inARR]==4){
			$mode = "by FP";
		}elseif($ARRMODE[$inARR]==5){
			$mode = "by ID&FP";
		}elseif($ARRMODE[$inARR]==6){
			$mode = "by CD&FP";
		}elseif($ARRMODE[$inARR]==7){
			$mode = "by ID&CD&FP";
		}elseif($ARRMODE[$inARR]==9){
			$mode = "AP/By CD 2";
		}
		//echo "ARRTIME=>".$ARRTIME[$inARR]."<BR/>";
		//if($ARRTIME[$inARR]<>""){
			$dd1= substr($ARRTIME[$inARR],0,2)."<br/>";
			$dd2= substr($ARRTIME[$inARR],3,2)."<br/>";
			$dd3= substr($ARRTIME[$inARR],6,2)."<br/>";
			$dd1=intval($dd1);
			$dd2=intval($dd2);
			$dd3=intval($dd3);
			/*echo "mulai baris  <br/>";
			echo $dd1."<br/>";
			echo $dd2."<br/>";
			echo $dd3."<br/>";
			echo "<br/>";
			echo mktime(0,0,0,$dd1, $dd2,$dd3);*/
		//}
		

		
		
		//echo mktime(0,0,0,"0", "0","0");
		//echo "akhir baris  <br/>";
		$recordtime = date("H:i",mktime($dd1, $dd2,$dd3));
		//$recordtime="";
		
		$varian="";		
		
		if(($tglvarian == $ARRDATE[$inARR])){

		//echo $tglvarian." <> ".$ARRDATE[$inARR]."<Br>";
		
			if($jamvarian <> "" && $tglvarian <> ""){// && $recordtime == "13:16"){
			
				//echo $ARRFK[$inARR]." <> ".$ARRFK[$inARR + 1]."<Br>";
				//if ($fkvarian<>$ARRFK[$inARR]){
				if ($ARRFK[$inARR] <> $ARRFK[$inARR + 1] or $ARRDATE[$inARR] <> $ARRDATE[$inARR + 1] ){
				
					if ($indexstatus>=1){
						//echo "index ".$indexstatus."<br>";
						if ($tglvarian1<>''){							
							list($tglv,$jamv)=explode("==>",$tglvarian1);							
							$varian =  datediff($ARRDATE[$inARR]." ".$recordtime,$tglv." ".$jamv);							
							//echo "236 tglvarian1 ".$tglvarian1." hasil ".$varian."<br><br>";
						}else{
							$varian =  datediff($ARRDATE[$inARR]." ".$recordtime,$tglvarian." ".$jamvarian);
							//echo "239 varian hasil ".$varian."<br><br>";
						}
						
					}else{
						
						if ($tglvarian1<>''){							
							list($tglv,$jamv)=explode("==>",$tglvarian1);							
							$varian =  datediff($ARRDATE[$inARR]." ".$recordtime,$tglv." ".$jamv);
							
							//echo "246 tglvarian1 ".$tglvarian1." hasil ".$varian."<br><br>";
						}else{
							$varian =  datediff($ARRDATE[$inARR]." ".$recordtime,$tglvarian." ".$jamvarian);
							
							//echo $ARRDATE[$inARR]." ".$ARRTIME[$inARR]." - ".$tglvarian." ".$jamvarian;
							//echo "249 varian hasil ".$varian."<br><br>";
						}																			
					}
					$tglvarian1=$ARRDATE[$inARR]."==>".$recordtime;//simpan sebagai data terakhir
					$indexstatus=0;
				}else{
					$indexstatus++;//jika kondisi terusan in atau out
					//echo "index ".$indexstatus." KONDISI SAMA ".$r['datet']." jam ".$r['time']." fk ".$r['fk']."<br>";
				}
				
				if($varian=="0:0"){
					$varian=="";
				}
				
			}else{
				$varian = "";
			}
		}else{
			$varian = "";
		}

		list($jam,$menit,$detik)=explode(":",$recordtime);
		if (@$sExport <> "") { 
			$border2 = "border:1px solid #000;";
		}
		
		$output.="
			<tr>
				<td style='border: solid black 1px;'>".$ARRDATE[$inARR]."</td>
				<td style='border: solid black 1px;'>".$fk."</td>
				<td style='border: solid black 1px;'>". $jam.":".$menit."Time</td>";
				
				if(strtolower($fk)=="out"){
					$varianin=$varian;
					$varianout="";
				}else{
					$varianin="";
					$varianout=$varian;
				}
				$output.="
				<td style='border: solid black 1px;'>".$varianin."</td>
				<td style='border: solid black 1px;'>".$varianout."</td>
				<td style='border: solid black 1px;'>".$mode."</td>
			</tr>
		";

	}


	$output.="	
	</table>
	";
}


$dompdf = new Dompdf();
$dompdf->loadHtml($output);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('laporan.pdf', ["Attachment" => false]);
