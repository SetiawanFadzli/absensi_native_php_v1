<?php
	include "common/function/function.php";
	include "function_file/function_pass.php";
	
	$act=$_GET["action"];
	
	if($act == "kpp"){
		$key=$_GET["id"];
		
		$query="SELECT * FROM `tbtkppa` WHERE `id`='$key'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
				
		if($r){
			echo json_encode($r);	
		} else {
			echo "";	
		}
		
		exit;
	} else if($act == "maxleave"){
		list($key, $name)=explode(",", $_GET["id"]);
		
		$query="SELECT * FROM `tbtleavea` WHERE `leaveid`='$key'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
				
		//echo $query;	//$r["maxdays"];
		echo $r["maxdays"];
			
		exit;
	}
