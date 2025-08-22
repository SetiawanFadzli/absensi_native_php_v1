<?php
	function convert_sql($STRING){
		$STR = "";
		
		$NUM = strlen($STRING);
		
		$J = 0;
		
		for($I = 0; $I <= $NUM; $I++){
			if(substr($STRING, $I, 1) == "`"){
				$J++;
			
				if($J % 2 != 0) $STR .= "["; else $STR .= "]";
			} else {
				$STR .= substr($STRING, $I, 1);
			}
		}
		
		$STR = str_replace(array("\t", "\n", "\r"), "", $STR);
		
		if(stristr($STR, "concat") != "") $STR = convert_concat($STR);
		if(stristr($STR, "convert") != "") $STR = convert_convert($STR);
		if(stristr($STR, "time_to_sec") != "") $STR = convert_timetosec($STR);
		if(stristr($STR, "sec_to_time") != "") $STR = convert_sectotime($STR);
		if(stristr($STR, "limit") != "") $STR = convert_limit($STR);
		if(stristr($STR, "show tables") != "") $STR = convert_showtable($STR);
		if(stristr($STR, "default null") != "") $STR = convert_defaultnull($STR);
		
		return $STR;
	}
	
	function convert_concat($VARCHAR){
		$STR=$VARCHAR;
		
		$FOUND=false;
		
		for($i=0; $i <= 1; $i++){
			if(stristr($STR, "concat") != "") {
				$TEMP = stristr($STR, "concat");
				$STR = substr(stristr($STR, "concat"), 6);
				$FOUND = true;
				$i--;
			} else {
				$i=1;	
			}
		}
		
		if($FOUND){		
			$J = 0;
			$K = 0;
			$CHAR = "";
			$num = strlen($STR);
			
			for($i = 0; $i <= $num; $i++){
				if(substr($STR, $i, 1) == "(") {
					$J++;
				} else if(substr($STR, $i, 1) == ")") {
					$K++;
				}
				
				if(($J != 1 && $J != $K)|| ($J != $K && substr($STR, $i, 1) != "("))	$CHAR .= substr($STR, $i, 1);
					
				if($J == $K) break;
			}
			
			$STRING = "";
			$ARR = explode(",", $CHAR);
			
			foreach($ARR as $INDEX => $VALUE){
				if($STRING != "") $STRING .= " + ";
				
				$STRING .= trim($VALUE);
			}					
			
			return convert_concat(str_replace($TEMP, $STRING . substr($STR, $i + 1), $VARCHAR));
		} else {
			return $VARCHAR;
		}		
	}
	
	function convert_limit($VARCHAR){
		$SQLFUNC=array("ORDER BY", "GROUP BY", "HAVING BY");
		
		$FOUND=0;
		
		for($i=0; $i <= 1; $i++){
			if(stristr($STR, "select") != "") {
				$FOUND++;
				$STR = stristr($STR, "select");
				$i--;
			} else {
				$i=1;	
			}
		}
		
		if($FOUND > 1){
			echo "Query can't be converted. (Query Problems)";
		} else {		
			$STR=$VARCHAR;
			$STR2=$STR;
			$FOUND=false;
			$FOUND2=false;
			
			if(stristr($STR, "limit") != "") {
				$TEMP = stristr($STR, "limit");
				$STR = substr(stristr($STR, "limit"), 5);
				$FOUND = true;
				$i--;
			} else {
				$i=1;	
			}
			
			for($i=0; $i < count($SQLFUNC); $i++){
				if(stristr($TEMP, $SQLFUNC[$i]) != ""){
					$num=strlen($TEMP);
					$num2=strlen(stristr($TEMP, $SQLFUNC[$i]));
					$CHAR=substr($TEMP, 0, $num - $num2);
					$CHAR2=stristr($TEMP, $SQLFUNC[$i]);
					
					break;
				}else{
					$CHAR=$STR;
				}
			}
			
			if(stristr($CHAR, ",") != ""){
				$n=str_replace("limit ", "", strtolower($CHAR));
				list($n1, $n2)=explode(",", str_replace(" ", "", $n));
				$nwhere=" WHERE [number] BETWEEN '" .$n1 ."' AND '". ($n2 + $n1)."'"; 
				
				$num = strlen($STR2);
				$CHAR = "";
				
				for($i = 0; $i <= $num; $i++){
					$CHAR .= substr($STR2, $i, 1);
					if(strtoupper($CHAR) == "SELECT ") break;
				}
				
				if(stristr($VARCHAR, $SQLFUNC[0]) != ""){
					$QR=substr(stristr($VARCHAR,"select "),7);
					$e_QR=explode(" ",$QR);
					
					IF($e_QR[0]=="*"){
						$ORDER=$CHAR2;
					}else{
						$TR=strlen($VARCHAR);
					
						for($i = 0; $i <= $TR; $i++){
							$CHARS.= substr($VARCHAR, $i, 1);
							
							if(substr($VARCHAR, $i, 1) == ",") {
								$TRS=str_replace("select ","",$CHARS);
								break;
							}
						}
					
						$TRS=str_replace("select ","",$CHARS);
						$TRS=str_replace(",","",$TRS);
						$ORDER="ORDER BY ".$TRS;
						
						$VARCHAR = "SELECT * FROM (" . strtoupper($CHAR) . "ROW_NUMBER() OVER ({$ORDER}) AS [number] "  . 
						str_replace($TEMP, " ", substr($STR2,$i)) . ") MyTable" . $nwhere;
					}
					
				} else {
					$TR=strlen($VARCHAR);
					
					for($i = 0; $i <= $TR; $i++){
						$CHARS.= substr($VARCHAR, $i, 1);
						
						if(substr($VARCHAR, $i, 1) == ",") {
							$TRS=str_replace("select ","",$CHARS);
							
							break;
						}
						
						if(substr($VARCHAR, $i, 1) == "*") {
							$TRS=str_replace("select ","",$CHARS);
							$FOUND3=true;
							break;
						}
					}
					
					if($FOUND3){
						$SS=substr(stristr($VARCHAR,"from "),5);
						$SS=explode(" ",$SS);
						$TABLE=str_replace(array("[","]"),"",$SS[0]);
						$query="select Column_name 
							from Information_schema.columns 
							where Table_name = '".$TABLE."'";
						$mysql=$GLOBALS["dbh"]->prepare($query);
						$mysql->execute();
						$column=$mysql->fetch();
						$column=$column[0];
						$ORDER="ORDER BY [".$column."]";
						
						$VARCHAR = "SELECT * FROM (" . strtoupper($CHAR) . "ROW_NUMBER() OVER ({$ORDER}) AS [number], "  . 
							str_replace($TEMP, " ", substr($STR2,$i)) . ") MyTable" . $nwhere;
						
					} else {
						$TRS=str_replace("select ","",$CHARS);
						$TRS=str_replace(",","",$TRS);
						$ORDER="ORDER BY ".$TRS;
					
						$VARCHAR = "SELECT * FROM (" . strtoupper($CHAR) . "ROW_NUMBER() OVER ({$ORDER}) AS [number], "  . $TRS . 
							str_replace($TEMP, " ", substr($STR2,$i)) . ") MyTable" . $nwhere;
					}
				}
			} else {
				$num = strlen($STR2);
				$CHAR = "";
				
				for($i = 0; $i <= $num; $i++){
					$CHAR .= substr($STR2, $i, 1);
					
					if(strtoupper($CHAR) == "SELECT "){
						break;
					}
				}
				
				$VARCHAR = strtoupper($CHAR) . "TOP " .$STR . str_replace($TEMP, " ", substr($STR2, $i));
			}
		}
		return $VARCHAR;
	}
	
	function convert_convert($VARCHAR){
		$STR=$VARCHAR;
		
		$FOUND=false;
		
		for($i=0; $i <= 1; $i++){
			if(stristr($STR, "convert") != "") {
				$TEMP = stristr($STR, "convert");
				$STR = substr(stristr($STR, "convert"), 7);
				$FOUND = true;
				$i--;
			} else {
				$i=1;	
			}
		}
		
		if($FOUND){		
			$J = 0;
			$K = 0;
			$CHAR = "";
			$num = strlen($STR);
			
			for($i = 0; $i <= $num; $i++){
				if(substr($STR, $i, 1) == "(") {
					$J++;
				} else if(substr($STR, $i, 1) == ")") {
					$K++;
				}
				
				if($J != 1 || $J != $K)	$CHAR .= substr($STR, $i, 1);
					
				if($J == $K) break;
			}
			
			$STRING = "";
			$ARR = explode(",", $CHAR);
			
			foreach($ARR as $INDEX => $VALUE){
				if($STRING != "") $STRING .= " AS ";
				
				$VALUE = trim($VALUE);

				if($INDEX > 0){
					$VALUE = strtoupper($VALUE);

					if($VALUE == "DECIMAL") $VALUE = "FLOAT";
				}

				$STRING .= trim($VALUE);
			}		
			
			return convert_convert(str_replace($TEMP, "CAST" . $STRING . substr($STR, $i), $VARCHAR));
		} else {
			return $VARCHAR;
		}		
	}
	
	function convert_defaultnull($VARCHAR){
		$STR=$VARCHAR;
		
		$FOUND=false;
		
		for($i=0; $i <= 1; $i++){
			if(stristr($STR, "DEFAULT NULL") != "") {
				$TEMP = stristr($STR, "DEFAULT NULL");
				$STR = substr(stristr($STR, "DEFAULT NULL"), strlen("DEFAULT NULL"));
				$FOUND = true;
				$i--;
			} else {
				$i=1;	
			}
		}
		
		if($FOUND){					
			return convert_defaultnull(str_replace($TEMP, "NULL" . $STRING . substr($STR, $i), $VARCHAR));
		} else {
			return $VARCHAR;
		}
	}
	
	function convert_sectotime($VARCHAR){
		$STR=$VARCHAR;
		
		$FOUND=false;
		
		for($i=0; $i <= 1; $i++){
			if(stristr($STR, "SEC_TO_TIME") != "") {
				$TEMP = stristr($STR, "SEC_TO_TIME");
				$STR = substr(stristr($STR, "SEC_TO_TIME"), 11);
				$FOUND = true;
				$i--;
			} else {
				$i=1;	
			}
		}
		
		if($FOUND){		
			$J = 0;
			$K = 0;
			$CHAR = "";
			$num = strlen($STR);
			
			for($i = 0; $i <= $num; $i++){
				if(substr($STR, $i, 1) == "(") {
					$J++;
				} else if(substr($STR, $i, 1) == ")") {
					$K++;
				}
				
				if($J != 1 || $J != $K)	$CHAR .= substr($STR, $i, 1);
					
				if($J == $K) break;
			}
			$STRING = "(SS, " . substr(stristr($CHAR, "("), 1) . ", 0) AS CHAR(20)) AS TIME)";
			
			return convert_sectotime(str_replace($TEMP, "CAST(CAST(DATEADD" . $STRING . substr($STR, $i + 1), $VARCHAR));
		} else {
			return $VARCHAR;
		}			
	}
	
	function convert_showtable($VARCHAR){
		$STR=$VARCHAR;
		
		$STR = substr(stristr($STR, "SHOW TABLES LIKE"), strlen("SHOW TABLES LIKE"));
		
		if($STR != ""){
			$VALUES=str_replace("'", "", trim($STR));
			$STRING=str_replace($VARCHAR, "SELECT * FROM sysobjects WHERE type = 'U' AND name = '{$VALUES}'", $VARCHAR);
		} else {
			$STRING=$VARCHAR;	
		}
		
		return $STRING;
	}
	
	function convert_timetosec($VARCHAR){
		$STR=$VARCHAR;
		
		$FOUND=false;
		
		for($i=0; $i <= 1; $i++){
			if(stristr($STR, "TIME_TO_SEC") != "") {
				$TEMP = stristr($STR, "TIME_TO_SEC");
				$STR = substr(stristr($STR, "TIME_TO_SEC"), 11);
				$FOUND = true;
				$i--;
			} else {
				$i=1;	
			}
		}
		
		if($FOUND){		
			$J = 0;
			$K = 0;
			$CHAR = "";
			$num = strlen($STR);
			
			for($i = 0; $i <= $num; $i++){
				if(substr($STR, $i, 1) == "(") {
					$J++;
				} else if(substr($STR, $i, 1) == ")") {
					$K++;
				}
				
				if($J != 1 || $J != $K)	$CHAR .= substr($STR, $i, 1);
					
				if($J == $K) break;
			}
			
			$STRING = "(SECOND, 0, " . substr(stristr($CHAR, "("), 1);
			
			return convert_timetosec(str_replace($TEMP, "DATEDIFF" . $STRING . substr($STR, $i + 1), $VARCHAR));
		} else {
			return $VARCHAR;
		}		
	}