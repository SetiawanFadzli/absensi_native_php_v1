<?php
	error_reporting(E_ALL & ~ E_NOTICE);
	//error_reporting(0);
	$myFile = "syshrms.dat";
	$descriptionmy="adadgerggGdgfvKPEK23-404T0JEGMMVOSDPWEP,F-34,R4,,F-KS-CK0W0ER34JTN430243TRREGRGFDGDFGDFGD";
	$descriptionmy.="FGCXWDASPDQWE0-ERWE23MDSMCZsoandoasndiweriewfnianONIASNIANSOndneonononaooOodnowqndOoconoo";
	$descriptionmy.="oODOJWOQJR002394389JWQNDOWNON24N5N4NNONoONDOdSADA";
	
	$INSUB=1;
	
	if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') $PROTOCOL="https:"; else $PROTOCOL="http:";  
	
	$DIRS=explode("/", $_SERVER["REQUEST_URI"]);
	if($INSUB == 1){
	
		$URI=$PROTOCOL . "//" . $_SERVER["SERVER_NAME"] . ":/" . $DIRS[1] . "/web/";
		// $URI=$PROTOCOL . "//" . $_SERVER["SERVER_NAME"] . "/" . $DIRS[1] . "/web/";
	} else {
	
		$URI=$PROTOCOL . "//" . $_SERVER["SERVER_NAME"] . ":/web/";
		// $URI=$PROTOCOL . "//" . $_SERVER["SERVER_NAME"] . "/web/";
	}
	
	if(count($DIRS) - $INSUB == 3){
		$BACKDIR="../web/";
	} else {
		$BACKDIR=str_repeat("../", (count($DIRS) - $INSUB) - 3) . "../web/";
	}
	
	//list($report,$noreport)=explode("?",$DIRS[3]);
	$a=explode("?",$DIRS[3]);
	$report=$a[0];
	if(isset($noreport)){
		$noreport=$a[1];
	}else{
		$noreport="";
	};	
	//list($rptname,$rptdefault)=explode("_",$report);
	$b=explode("_",$report);
	$rptname=$b[0];
	if(isset($rptdefault)){
		$rptdefault=$b[1];
	}else{
		$rptdefault="";
	};	
	
	if(!file_exists($BACKDIR . $myFile)){
		if(strtolower($rptdefault)=="report.php"){
			$fh = fopen("../../syshrms.dat", 'w');
		}else{
			$fh = fopen($BACKDIR . $myFile, 'w');
		}
		fwrite($fh, "localhost^=^root^=^^=^" . $descriptionmy);
		fclose($fh);
	}
	
	// $URI="http://localhost/absensi/web/";	
	$FILEVALUE = file_get_contents($URI . $myFile);
	$data = @explode("^=^", $FILEVALUE);
	
	// For connection
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$dbh="";
	
	//echo "58 ".$server." ".$user." ".$DB." ".$pass."<br/>";
	sql_connect($server, $user, $pass, $DB);
	
	function sql_connect($host, $user, $password, $database){			
		if(strtolower($GLOBALS["DBTYPE"]) == "mysql"){
			$dsn = "mysql:host={$host}; dbname={$database}";
			
		}else{ 
			$dsn = "mssql:host={$host}; dbname={$database}";
		}
		
		$options=array(
						PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
					  );
					
		try {
			$GLOBALS["dbh"]=new PDO($dsn, $user, $password);
		} catch (PDOException $e) {
			echo  "Connection failed: " . $e->getMessage() . "<br />";
			exit;
		}
	}
	
	function query($query){
		return $GLOBALS["dbh"]->prepare($query);
	}
	
	function sql_query($params, $params2=""){
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			if(empty($params2)):					
				$params=convert_sql($params);
			else:
				$params=$params2;
			endif;
		endif;	
		
		try {
			$mysql=query($params);
			$mysql->execute();
		} catch (PDOException $e) {
			echo  "QUERY Error : " . $e->getMessage() . "<br />";
		}
		
		return $mysql;
	}
	
	function sql_free_result($result){
		/*try{
			return $result->closeCursor();
		} catch(PDOException $e){
			$err=$result->errorInfo();

			//echo $err[2] . "<br />";
			
			return false;
		}*/
	}
	
	function sql_real_escape_string($str, $link=""){
		return $GLOBALS["dbh"]->quote($str);
	}
	
	function sql_fetch_array($result){
		if(isset($result)){
			try{
				return $result->fetch();
			} catch(PDOException $e){
				$err=$result->errorInfo();
				
				//echo $err[2] . "<br />";
				
				return false;
			}
		}
	}

	function sql_fetch_object($result){
		if(isset($result)){
			try{
				return $result->fetch(PDO::FETCH_OBJ);
			} catch(PDOException $e){
				$err=$result->errorInfo();

				//echo $err[2] . "<br />";

				return false;
			}
		}
	}

    function sql_insert_id(){
        return $GLOBALS["dbh"]->lastInsertId();
    }
	
	function sql_num_rows($result){
		if(isset($result)){
			try{
				return $result->rowCount();
			} catch(PDOException $e){
				$err=$result->errorInfo();
				
				//echo $err[2] . "<br />";
				
				return false;
			}
		}
	}
	
	function sql_num_fields($result){
		if(isset($result)){
			try{
				return $result->columnCount();
			} catch(PDOException $e){
				$err=$result->errorInfo();
				
				//echo $err[2] . "<br />";
				
				return false;
			}
		}
	}
	
	function sql_field_name($result, $offset=""){
		if(isset($result)){
			try{
				$meta=$result->getColumnMeta($offset);
				
				return $meta["name"];
			} catch(PDOException $e){
				$err=$result->errorInfo();
				
				//echo $err[2] . "<br />";
				
				return false;
			}
		}
	}
	
	function sql_field_type($result, $offset=""){
		if(isset($result)){
			try{
				$meta=$result->getColumnMeta($offset);
				
				return $meta["type"];
			} catch(PDOException $e){
				$err=$result->errorInfo();
				
				//echo $err[2] . "<br />";
				
				return false;
			}
		}
	}
	
	function sql_field_length($result, $offset=""){
		if(isset($result)){
			try{
				$meta=$result->getColumnMeta($offset);
				
				return $meta["len"];
			} catch(PDOException $e){
				$err=$result->errorInfo();
				
				echo $err[2] . "<br />";
				
				return false;
			}
		}
	}
	
	function sql_error($result){
		if(isset($result)){
			/*if($result->errorCode() > 0){
				
			} else {
				$err = $result->errorInfo();
				//echo $err[2] . "<br />";
			}*/
		}
	}
	
	function mssql_escape_string($data) {
		if(is_numeric($data)) return $data;
		
		$unpacked = unpack('H*hex', $data);
		
		return '0x' . $unpacked['hex'];
	}
	
	function replace_query($str, $mode=0){
		$needle=array("` ", " `", "+`", "`;", "(`", "`)", "`,", "`.", ".`", "\n`", "\t`", ",`", "`=", "=`", "`");
		$replace=array("] ", " [", "+[", "];", "([", "])", "],", "].", ".[", "\n[", "\t[", ",[", "]=", "=[", "]");
		
		$str=str_replace($needle, $replace, $str);
		
		return $str;
	}
	
	function update_history_sum_daily($empid, $year, $date){
		if($empid != "*"):
			$WHERE="`empid` = '". $empid ."' AND ";
			$WHERE2="[empid] = '". $empid ."' AND ";
		endif;
		
		$tbl="dailytsa_" . $year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($sql)) echo sql_error($sql)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($sql)) echo sql_error($sql)."<br />";
		}		
		
		if($num > 0){		
			$query="UPDATE `{$tbl}` SET `flags` = '1' WHERE {$WHERE}`datem` = '" . $date ."'";
			$return=sql_query($query);
			sql_free_result($return);
		}
		
		$tbl="monthlytsa_" . $year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($return)) echo sql_error($return)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($return)) echo sql_error($return)."<br />";
		}		
		
		if($num > 0){	
			$query="UPDATE `{$tbl}` SET `flags` = '1' WHERE {$WHERE}`datem` = '" . $date ."'";
			$return=sql_query($query);
			sql_free_result($return);
		}
	}
	
	function delete_history_daily($empid, $year, $date){
		$tbl="dailytsa_" . $year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($sql)) echo sql_error($sql)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($sql)) echo sql_error($sql)."<br />";
		}
				
		if($num > 0){	
			$query="DELETE FROM `{$tbl}` WHERE `empid` = '". $empid ."' AND `datem` = '" . $date ."'";
			$return=sql_query($query);
			sql_free_result($return);
		}
	}
	
	function delete_history_monthly($empid, $year, $date){
		$tbl="monthlytsa_" . $year;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server"){	
			$script="SELECT COUNT(*) AS num FROM sysobjects WHERE type = 'U' AND name = '{$tbl}'";	
			$sql=sql_query('', $script);
			$r=sql_fetch_array($sql);
			$num=intval($r["num"]);
			if(sql_error($sql)) echo sql_error($sql)."<br />";
		} else {
			$script="SHOW TABLES LIKE '{$tbl}'";
			$sql=sql_query($script);
			$r=sql_fetch_array($sql);
			$num=sql_num_rows($sql);
			if(sql_error($sql)) echo sql_error($sql)."<br />";
		}
		
		if($num > 0){			
			$query="DELETE FROM `{$tbl}` WHERE `empid` = '". $empid ."' AND `datem` = '" . $date ."'";
			$return=sql_query($query);
			sql_free_result($return);
		}
	}
	
	function rejectBySystem(){
		$last=date("Y-m-d");
		$first=date("Y-m-d", mktime(0, 0, 0, 0, date("d") - 14, date("Y")));	
		
		// overtime
		$sql="UPDATE `tbaovertimea` SET `approved`='u', `approved2`='u', `acc2`='Reject By System', 
			 `date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		$return=sql_query($sql);
		sql_free_result($return);
		
		// late
		$sql="UPDATE `tbalatepermita` SET `approved`='u', `notapproved`='u', `approved2`='u', `acc2`='Reject By System', 
			 `date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		$return=sql_query($sql);
		sql_free_result($return);
		
		// leave out
		$sql="UPDATE `tbaleavea` SET `approved`='u', approved2='u', acc2='Reject By System', 
			 `date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		$return=sql_query($sql);
		sql_free_result($return);
		
		// manual input
		$sql="UPDATE `tbarawdata` SET `approved`='u', approved2='u', `acc2`='Reject By System', 
			` date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL AND `nodeid` = '0000000'";
			 
		$return=sql_query($sql);
		sql_free_result($return);
		
		// early out
		$sql="UPDATE `tbaoutpermita` SET `approved`='u', approved2='u', `acc2`='Reject By System', 
			 `date_acc2`='$last' WHERE `tgl_input` < '$first' AND `approved` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		$return=sql_query($sql);
		sql_free_result($return);
		
		// Applicant Request
		$sql="UPDATE `tbrctrequesta` SET `flags`='u', approved_by='Reject By System', 
			 date_acc='$last' WHERE `tgl_input` < '$first' AND `approved_by` = '' AND `tgl_input` <> '0000-00-00' 
			 AND `tgl_input` <> NULL";
			 
		$return=sql_query($sql);
		sql_free_result($return);
	}
	
	function compress_image($source, $quality){ 
		$info = getimagesize($source); 
		$split=explode(".", $source);
		$destination=str_replace("." . $split[count($split) - 1], "", $source);
		$destination.="_temp" . "." . $split[count($split) - 1]; 
		
		if ($info['mime'] == 'image/jpeg') 
			$image = @imagecreatefromjpeg($source); 
		elseif ($info['mime'] == 'image/gif') 
			$image = @imagecreatefromgif($source); 
		elseif ($info['mime'] == 'image/png') 
			$image = @imagecreatefrompng($source); 
					
		@imagejpeg($image, $destination, $quality); 
		@unlink($source);
		@rename($destination, $source);
	}
	
	function imgset($url, $style="", $param=""){
		if(!empty($style)) $styles="style=\"{$style}\""; else $styles="";
		if(!empty($param)) $scripts="{$param}"; else $scripts="";
		
		$output="<img src=\"{$url}\" align=\"top\" {$styles} {$scripts} />";
		
		echo $output;	
	}
	
	function spaceset($repeat){
		$output="";
		
		for($i=1; $i <= $repeat; $i++){
			$output.="&nbsp;";	
		}
		
		echo $output;
	}
	
	function convertTotime($int){
		list($ss, $ms)=explode(".", $int);
		
		$ms=intval($ms);
		
		if($ss >= 60){	
			$ii=floor($ss / 60);
			$ss=$ss % 60;
			
			if($ii >= 60){
				$hh=floor($ii / 60);
				$ii=$ii % 60;
			} else {
				$hh="00";
			}
			
			if(strlen($hh) == 1) $hh="0" . $hh;
			if(strlen($ii) == 1) $ii="0" . $ii;
		} else {
			$hh="00";
			$ii="00";
		}
		
		if(strlen($ss) == 1) $ss="0" . $ss;
	
		$time=$hh . ":";
		$time.=$ii . ":";
		$time.=$ss . ".";
		$time.=$ms;
		
		return $time;
	}
	
	function mysqlEx($query){
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		
		return $row;
	}
	
	function readMax($file="common/bin/maxdata.dat"){
		$data="";
		
		if(file_exists($file)){
			$fp=fopen($file, "r");
			$fr=fread($fp, filesize($file));
			fclose($fp);
			
			$datas=explode("-", decrypt($fr));
			$data=$datas[1];	
		}
		
		return $data;
	}
	
	function getFile($str){
		$file=$str;
		
		for($i=1; $i <= 5; $i++){
			if(!file_exists($file)):
				$file.="../" . $file;
			else:
				break;
			endif;
		}
		
		return $file;
	}
	
	function valSecurity(){		
		if($GLOBALS["arrmenuread"][$GLOBALS["fndmenu"]]!="c"){ header("location:" . $_SERVER["PHP_SELF"] . "?menu=tbemplistloga.php"); exit;}
		
		if(empty($GLOBALS["empid"])) $GLOBALS["empid"]=getMyCookies("empidcookies");		
				
		if(empty($GLOBALS["empid"])):
			echo "<script language='javascript'>
				  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
				  window.location='" . $_SERVER["PHP_SELF"] . "?menu=tbemplistloga.php';
				  </script>";
			exit;
		endif;
	}
	
	function feedURI($link){
		$DIRS=explode("/", $_SERVER["REQUEST_URI"]);
		if(count($DIRS) > 2) $parent=$DIRS[1] . "/web/"; else $parent="web/";
		
		$RESULT="http://" . $_SERVER['HTTP_HOST'] . "/" . $parent . $link;
		
		return $RESULT;
	}
	
	function MenuSelected(){
		$URI=$_SERVER['REQUEST_URI'];
		$params=substr(stristr($URI , "?"), 1, strlen($URI) - 1);
		$param=stristr($params, "&", true);
		$result=(empty($param))? $params: $param;
		$results=explode("=", $result);
		
		return strtolower($results[1]);
	}
	
	function setScript(){
		$output="
						
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI(
				 "common/style/jquery-ui.1.10.3.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/jquery.jOrgChart.css"
				 ) . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/jquery-ui-timepicker-addon.css") . "\" />	
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/table.css") . "\" />	
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/style.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("common/style/style_text.css") . "\" />
				 <link type=\"text/css\" media=\"screen\" rel=\"stylesheet\" href=\"". feedURI("POPUP/css/colorbox.css") . "\" />
				 
				 
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-2.1.1.min.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-migrate-1.1.1.min.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-ui.1.10.3.min.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery.fusioncharts.js") . "\"></script> 
				 <script type=\"text/javascript\" src=\"". feedURI("POPUP/js/jquery.colorbox.js")."\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-ui-timepicker-addon.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-ui-sliderAccess.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/jquery-maskinput.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/ajax.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/event_keypress.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/script.js") . "\"></script>
				 <script type=\"text/javascript\" src=\"". feedURI("common/script/time_refresh_text.js") . "\"></script>";

		return $output;
	}
	
	function encrypt($sData, $sKey='keico'){
		$sResult = '';
		for($i=0;$i<strlen($sData);$i++){
			$sChar    = substr($sData, $i, 1);
			$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
			$sChar    = chr(ord($sChar) + ord($sKeyChar));
			$sResult .= $sChar;
		}
		return encode_base64($sResult);
	}
	
	function decrypt($sData, $sKey='keico'){
		$sResult = '';
		$sData   = decode_base64($sData);
		for($i=0;$i<strlen($sData);$i++){
			$sChar    = substr($sData, $i, 1);
			$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
			$sChar    = chr(ord($sChar) - ord($sKeyChar));
			$sResult .= $sChar;
		}
		return $sResult;
	}
	
	function refresh_cookies(){
		include "function_file/function_cookies.php";
		
		$username=getMyCookies("keico_username");
		
		setMyCookies("keico_empid", getMyCookies("keico_empid"));
		setMyCookies("keico_username", $username);
		setMyCookies("keico_userid", getMyCookies("keico_userid"));
		setMyCookies("keico_name", getMyCookies("keico_name"));
		setMyCookies("keico_password", getMyCookies("keico_password"));
		setMyCookies("sesi_".getMyCookies("keico_username"), getMyCookies("sesi_".$username));
		setMyCookies("lastlogin", getMyCookies("lastlogin"));
		setMyCookies("companyselect_".$username, getMyCookies("companyselect_".$username));	
		setMyCookies("companyselect_everyone", getMyCookies("companyselect_everyone"));
		setMyCookies("companyselect_guest", getMyCookies("companyselect_guest"));
	}
	
	function getBrowser(){
		$u_agent = $_SERVER['HTTP_USER_AGENT'];
		$bname = 'Unknown';
		$platform = 'Unknown';
		$version= "";
	
		if (preg_match('/linux/i', $u_agent)) { //First get the platform?
			$platform = 'linux';
		}
		
		elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
			$platform = 'mac';
		}
		elseif (preg_match('/windows|win32/i', $u_agent)) {
			$platform = 'windows';
		}
	   
		if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)){// Next get the name of the useragent yes seperately and for good reason
			$bname = 'Internet Explorer';
			$ub = "MSIE";
		}
		elseif(preg_match('/Firefox/i',$u_agent))
		{
			$bname = 'Mozilla Firefox';
			$ub = "Firefox";
		}
		elseif(preg_match('/Chrome/i',$u_agent))
		{
			$bname = 'Google Chrome';
			$ub = "Chrome";
		}
		elseif(preg_match('/Safari/i',$u_agent))
		{
			$bname = 'Apple Safari';
			$ub = "Safari";
		}
		elseif(preg_match('/Opera/i',$u_agent))
		{
			$bname = 'Opera';
			$ub = "Opera";
		}
		elseif(preg_match('/Netscape/i',$u_agent))
		{
			$bname = 'Netscape';
			$ub = "Netscape";
		}
	   
		// finally get the correct version number
		$known = array('Version', $ub, 'other');
		$pattern = '#(?<browser>' . join('|', $known) .
		')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
		if (!preg_match_all($pattern, $u_agent, $matches)) {
			// we have no matching number just continue
		}
	   
		// see how many we have
		$i = count($matches['browser']);
		if ($i != 1) {
			//we will have two since we are not using 'other' argument yet
			//see if version is before or after the name
			if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
				$version= $matches['version'][0];
			}
			else {
				$version= $matches['version'][1];
			}
		}
		else {
			$version= $matches['version'][0];
		}
	   
		// check if we have a number
		if ($version==null || $version=="") {$version="?";}
	   
		return array(
			'userAgent' => $u_agent,
			'name'      => $bname,
			'version'   => $version,
			'platform'  => $platform,
			'pattern'    => $pattern
		);
	} 
	
	function encode_base64($sData){
		$sBase64 = base64_encode($sData);
		return strtr($sBase64, '+/', '-_');
	}
	
	function decode_base64($sData){
		$sBase64 = strtr($sData, '-_', '+/');
		return base64_decode($sBase64);
	}
	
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
			if(stristr($VARCHAR, "select") != "") {
				$FOUND++;
				$STR = stristr($VARCHAR, "select");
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
                        $CHARS="";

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

                    $CHARS="";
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
			return convert_defaultnull(str_replace($TEMP, "NULL" . $STR . substr($STR, $i), $VARCHAR));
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
	
	function setField($arr){
		$notval="0123456789";
		
		if(is_array($arr)){
			foreach($arr as $key => $value){
				if(strpos($notval, $key) == 0 && strstr($notval, $key) == ""){
					$GLOBALS[$key]=$value;
				}
			}
		}
	}
	//rejectBySystem();