<?php
function prosestransferemployee(){
$now = date("Y-m-d");

	$sql = sql_query("select * from `tbemptransfera` where `datet_active` <= '$now'");
	while($ada = sql_fetch_array($sql)){
	
		$type = $ada['type_transfer'];
		$deptid = $ada['new_deptid'];
		$divisi = $ada['new_divisionid'];
		$pos = $ada['new_positionid'];
		$empid = $ada['empid'];
		$id=$ada['notransfer'];

		if(strtolower($type) == "mutasi"){						
			sql_query("update `tbempinfa` set `divisionid` = '".$divisi."', `deptid` = '".$deptid."', `positionid`= '".$pos."' where 
			`empid` = '".$empid."'");
		}

		$hasil=sql_query("update `tbemptransfera` set `approved`='c' where `notransfer`='$id'");
		$hasila=sql_query("select * from `tbemptransfera` where `notransfer`='$id'");
		$r=sql_fetch_array($hasila);
			if (!empty($r['notransfer'])){
				$empid=(!empty($r['empid']))?$r['empid']:"";
				$companyid=(!empty($r['new_companyid']))?$r['new_companyid']:"";
				$positionid=(!empty($r['new_positionid']))?$r['new_positionid']:"";
				$divisionid=(!empty($r['new_divisionid']))?$r['new_divisionid']:"";
				$deptid=(!empty($r['new_deptid']))?$r['new_deptid']:"";
				$titleid=(!empty($r['new_titleid']))?$r['new_titleid']:"";
				$supervisorid=(!empty($r['new_spv']))?$r['new_spv']:"";
				$placeid=(!empty($r['new_place']))?$r['new_place']:"";
				$jobdescid=(!empty($r['new_jobdesc']))?$r['new_jobdesc']:"";
				$reason=(!empty($r['reason']))?$r['reason']:"";
				$dttransfer=date("Y-m-d");
				$position=(!empty($r['old_positionid']))?$r['old_positionid']:"";
				
				$qry="update `tbempinfa` set companyid='$companyid',divisionid='$divisionid',deptid='$deptid',
				positionid='$positionid',titleid='$titleid',supervisor='$supervisorid',jobdesc='$jobdescid', `placeofjob`='$placeid' where 
				empid='$empid'";
				//echo $qry."<br>";
				sql_query($qry);
				
	//			checking_history($empid);
				
		/*		sql_query("update `tbempinfa` set `companyid`='$companyid', `divisionid`='$divisionid', `deptid`='$deptid',
					`positionid`='$positionid', `titleid`='$titleid', `supervisor`='$supervisorid', `jobdesc`='$jobdescid' where 
					`empid`='$empid' AND `updated`='".date("Y-m-d")."'");
				
			*/	
					
				$str="SELECT * FROM `tbempmutationa` where empid='$empid' and notransfer='$id'";
				
				$mysql=sql_query($str);
				$cek=sql_fetch_array($mysql);
				if ($cek){
					//update
					$str="update `tbempmutationa` set provider='$companyid',oldpositionid='$position',
					newpositionid='$positionid',descr='$reason', updated='".date('Y-m-d')."',username='$keico_username'
					where empid='$empid' and notransfer='$id'";
					sql_query($str);
				}else{
					//add
					$str="INSERT INTO `tbempmutationa` (empid,provider,datec,oldpositionid,newpositionid,descr,
					updated,username,notransfer) values('$empid','$companyid','$dttransfer','$position','$positionid','$reason',
					'".date('Y-m-d')."','$keico_username','$id')";
					sql_query($str);					
				}//endif
				//echo $str."<br>";exit;
			}					
		}
	if ($hasil){ 														
		$yes++;						
		Log_User($module, $menu, $keico_username, "Approve", $id);	
	}else{$no++;}
}
