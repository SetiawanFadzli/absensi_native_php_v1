<?php
	set_time_limit(18000);	
	include "common/function/function.php";
	
	mysql_connect("localhost", "root", "hastings");
	mysql_select_db("db_hast_dv");
	
	$startdate=$_GET['startdate'];
	$enddate=$_GET['enddate'];
	$divid=$_GET['division'];
	$empid=$_GET['nik'];
	
	$kondisi='';
	if ($divid!=''){
		if ($kondisi!=''){
			$kondisi=" AND ";
		}
		$kondisi.=" `tbempinfa`.`divisionid`='$divid'";
	}
	
	if ($empid!=''){
		if ($kondisi!=''){
			$kondisi=" AND ";
		}
		$kondisi.=" `tbempinfa`.`empid`='$empid'";
	}
	
	if($kondisi!=''){
		$where="where ".$kondisi;
	}
	
	
	// $sql="select * from `tbempinfa` INNER JOIN `rpt_dailytsa_fix` ON `tbempinfa`.`empid`=`rpt_dailytsa_fix`.`empid` ".$where." and `datem` between '".$startdate."' and '".$enddate."' AND (`day`='0' OR `day`='1') AND LEFT(`rpt_dailytsa_fix`.`empid`,2)='ID' order by datem";	
	$sql="select * from `tbempinfa` INNER JOIN `rpt_dailytsa_fix` ON `tbempinfa`.`empid`=`rpt_dailytsa_fix`.`empid` ".$where." and `datem` between '".$startdate."' and '".$enddate."' AND LEFT(`rpt_dailytsa_fix`.`empid`,2)='ID' order by datem";	
	// echo $sql."<br/>";
	$cari=mysql_query($sql);
	$j=0;
	while ($r1=mysql_fetch_array($cari)){		
		$j++;
		//remark
		$leave="";
		$sql2 = "SELECT * FROM tbsyskl_leave where empid = '".$r1['empid']."' and `startdate`<='".$r1['datem']."' and `enddate`>='".$r1['datem']."'";
		$sqlKlola = mysql_query($sql2);
					
		while($leaveKlola = mysql_fetch_array($sqlKlola)){
			if($leave == ""){
				$leave = $leaveKlola['remarks'];
			}else{
				$leave = $leave.",".$leaveKlola['remarks'];
			}
		}
		
		$S="SELECT * FROM `tbsyskl_emp` WHERE `empid`='".$r1['empid']."'";
		$Q=mysql_query($S);
		$D=mysql_fetch_array($Q);
		
		if($r1['day']=="0"){
			if($r1['timeout'] == "" || $r1['timein'] == ""){
				if($leave == "") { 
					// if(strtolower($D['workarea'])=="head office"){
						$leave = "A";
					// }
				}
			}
		}elseif(($r1['day']=='2' or $r1['day']=='3') && $leave ==""){
			$leave = $r1['descr'];
		}elseif(($r1['day']=='2' or $r1['day']=='3') && $leave !=""){
			$leave = $leave.",".$r1['descr'];
		
		}
		
		// $c[$r1['empid']][$r1['datem']]=array("empid"=>$r1['empid'],"division"=>$r1['divisionid'],"datem"=>$r1['datem'],"datem_out"=>$r1['datem_out'],"shiftid"=>$r1['shiftid'],"day"=>$r1['day'],"timein"=>$r1['timein'],"timeout"=>$r1['timeout'],"descr"=>$leave);
		$c[$j]=array("empid"=>$r1['empid'],"division"=>$r1['divisionid'],"datem"=>$r1['datem'],"datem_out"=>$r1['datem_out'],"shiftid"=>$r1['shiftid'],"day"=>$r1['day'],"timein"=>$r1['timein'],"timeout"=>$r1['timeout'],"descr"=>$leave);
		
	}
	// var_dump($c);
	// $datax = array($c);
	echo json_encode($c);
	
?>