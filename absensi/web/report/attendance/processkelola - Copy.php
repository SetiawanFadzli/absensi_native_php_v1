<?php
	//session_start();
	set_time_limit(7200);//
	include "common/function/function.php";		
	include "function_file/function_processa.php";
	//include "function_file/function_getsys.php";
	//include "../../function_file/function_paging.php";
	
	date_default_timezone_set("Asia/Jakarta"); 

	processkelola();

	function processkelola(){
		global $datepicker; global $datepicker2;global $empid;
		
		
		$nows =date('H:i:s');
		
		//echo "sekr ".$nows;
		$kemarin = date('Y-m-d',mktime (0,0,0, date("m"), date("d")-1,date("Y")));
		$skrng = date('Y-m-d',mktime (0,0,0, date("m"), date("d"),date("Y")));
		
		//$empid = "*";		
		$deptid =  "*";
		$titleid =  "*";
		$companyid =  "*";
		$divisionid =  "*";
		$datepicker=$kemarin;
		$datepicker2=$skrng;
		
		if ($nows >= '0400:00' && $nows <= '04:05:00'){
			$select = sql_query("Select * from `tbempinfa` where empstsid <> '3,Non Active' and groupid <> '' and readertype <> ''");
			while($data = sql_fetch_array($select)){
				$empid = $data['empid'];

				
				$cek = sql_query("select * from `tbatempklola` where empid = '".$empid."'");
				$numR = sql_num_rows($cek);
				if($numR <= 0){
					ExecuteData("kelola");	
					sql_query("INSERT INTO `tbatempklola` VALUES('".$empid."','".$datepicker."')");
					
				}
			}
			
		}elseif ($nows >= '13:00:00' && $nows <= '14:05:00'){
		
			$datepicker=$skrng;
			$datepicker2=$skrng;
			//echo $datepicker."==>".$datepicker2;
			
			$select = sql_query("Select * from `tbempinfa` where empstsid <> '3,Non Active' and groupid <> '' and readertype <> ''");
			while($data = sql_fetch_array($select)){


				$empid = $data['empid'];
				$cek = sql_query("select * from `tbatempklola` where empid = '".$empid."'");
				$numR = sql_num_rows($cek);
				if($numR <= 0){
					ExecuteData("kelola");	

					sql_query("INSERT INTO `tbatempklola` VALUES('".$empid."','".$datepicker."')");
				}
			}
		}else{
			@sql_query("DELETE FROM `tbatempklola`");
		}
	}
	
	