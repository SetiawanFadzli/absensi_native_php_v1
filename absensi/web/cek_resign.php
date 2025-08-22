<?php
	set_time_limit(18000);
	include "function_file/function_processa_auto.php";
	
	date_default_timezone_set("Asia/Jakarta");
	
	$companyids	=	"002,PT. Darya Varia Laboratoria Tbk";
	
	mysql_connect("localhost", "root", "hastings");
	mysql_select_db("db_hast_dv");
	
	
	cekresignemp();

	
	function cekresignemp(){
		//echo "masuk sini";
		
		list($a, $b, $c)=explode("-", date("Y-m-d"));
		$dateExp1=date("Y-m-d", mktime(0, 0, 0, $b, $c + 1, $a));
		$dateExp2=date("Y-m-d", mktime(0, 0, 0, $b, $c + 2, $a));
		$S="SELECT * FROM `tbempinfa` WHERE `resigndate`='$dateExp2' or `resigndate`='$dateExp1'";
		//$S="SELECT * FROM `tbempinfa` WHERE `resigndate`='2019-01-31' or `resigndate`='$dateExp1'";
		
		$Q=mysql_query($S);
		$nohp="081289163400,081320419512,089663189806";
		while($D=mysql_fetch_array($Q)){
			$nohpx='';								
			if ($nohp<>''){
				for ($h=0;$h<=strlen($nohp);$h++){
					$idx=substr($nohp,$h,1);									
					
					if ($idx=="," || $h==strlen($nohp) ){
						$mess="Employee will be expired : Empid ".$D['empid'].", Name ".$D['firstname']. " " . trim($D['midname']). " ". trim($D['lastname']). ", Datersgn:".date("d-M-Y",strtotime($D['resigndate']));
						//$mess="IP ".$stsmch[1]. ", Status ".$stsmch[2].", Date:".$stsmch[3];
						
						//cek sebelumnya sudah ada nomor yang ada
						//buat sehari 3x kirim
						$str="select count(*) as total from `outbox` where `DestinationNumber`='$nohpx' and textdecoded='".$mess."' and UpdatedInDB='".date('Y-m-d H:i:s')."'";
						// echo $str."<br>";
						$thismysql=mysql_query($str);	
						$thisexe=mysql_fetch_array($thismysql);
						$ttlm=$thisexe['total'];											
						if ($ttlm==0){
							$str = "INSERT INTO outbox (DestinationNumber, TextDecoded, CreatorID) VALUES ('$nohpx', '$mess', 'Gammu')";
							
									
							$thismysql=mysql_query($str);											
						}
						$nohpx='';
						$idx='';
					}
					$nohpx.=$idx;
				}									
			}
		
			
		}
	}
?>