<?php
	include "../../common/function/function.php";	
	include "../../function_file/function_cookies.php";	
	include "../../function_file/function_CekAccess.php";	
	$myFile = "../../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
    $DB=$data[4];

    sql_connect($nama_server, $nama_user, $passmy, $DB);

	$company=getMyCookies("companyid");
	$criteria="gender";	
	$keico_username=getMyCookies("keico_username");
	$n=0;	
	switch (strtolower($criteria)){
		case "gender": 	
			$query = "SELECT count(*) as `ttlemp` FROM `tbempinfa`";			
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttlemp=$row['ttlemp'];//jumlah employee					
			
			$kode[1]="M";
			$dept[1]="Male";
			$query="SELECT COUNT(DISTINCT(`tbempinfa`.`empid`)) as total FROM `tbempinfa` INNER JOIN `tbarawdata` ON `tbempinfa`.`empid`=`tbarawdata`.`empid` WHERE `tbempinfa`.`insurance`='L' AND `tbarawdata`.`datet`='".$_GET['startdate']."'";
			
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[1]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[1]=0;
			}else{
				$value[1]=(intval($ttl) * 100) / $ttlemp;
			}				
			
			$kode[2]="F";
			$dept[2]="Female";
			$query="SELECT COUNT(DISTINCT(`tbempinfa`.`empid`)) as total FROM `tbempinfa` INNER JOIN `tbarawdata` ON `tbempinfa`.`empid`=`tbarawdata`.`empid` WHERE `tbempinfa`.`insurance`='P' AND `tbarawdata`.`datet`='".$_GET['startdate']."'";
			
			
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[2]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[2]=0;
			}else{
				$value[2]=(intval($ttl) * 100) / $ttlemp;
			}		
			$n=2;								
		break;
	}	

		echo "<graph caption='Percentage By $criteria' xAxisName='$criteria' yAxisName='Percentase' numberPrefix=''>";
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			
		for ($i=0;$i<=$n;$i++) {
			echo "<set name='$kode[$i]' value='$value[$i]' color='$colors[$i]' />";
		}
				  
		echo "</graph>";
?>