<?php
	session_start();
	//echo "fdfd".$BACKDIR;
	// error_reporting(0);
	// include $BACKDIR . "function_file/function_cookies.php";
	include $BACKDIR . "function_file/function_alllist.php";
	
	include $BACKDIR . "function_file/function_sys.php";
	include $BACKDIR . "function_file/function_cutoff.php";
	include $BACKDIR . "common/function/listview.php";
	
	

	// setSchedule();
	function setSchedule(){
		$month = (strlen(date("m"))==2)?date("m"):"0".date("m");
		$year = date("Y");
		$day = cal_days_in_month(CAL_GREGORIAN,$month,$year);
		
		$s="select * from `tbashfscha` where groupid='Staff' and left(datet,7)='{$year}-{$month}'";
		$q=sql_query($s);
		
		if(sql_num_rows($q) == 0){
			$from=$year . "-". $month ."-01";
			$end = $year . "-". $month ."-".$day;
			
			$n=0;
			
			for($i=strtotime($from); $i<= strtotime($end); $i+=86400){
				$dtanggal = date("D",$i);
				$n++;
				if(strtolower($dtanggal) == "sun" || strtolower($dtanggal)=="sat"){
					$shft[$n] = "Off/}";
				}else{
					$shft[$n] = "Non Shift/}";
				}
				
			}
				
			$s2="insert into `tbashfscha` values ('Staff','$from',''";
			$now=date("Y-m-d");
			
			for($k=1;$k<=31;$k++){
				$s2.=",'".$shft[$k]."'";
				
			}
			$s2.=",'$now','admin','0','','','','','')";
			
			sql_query($s2);
		}		
	}

	function Log_User($module="", $menu="", $username="", $activity="", $keyid=""){		
		if(!is_dir("log")){
			$dircr=mkdir("log", 0700);
		}
		
		$dateact=date("Y-m-d");
		$timet=date("H:i:s");
		$nw=date("Ymd");
		
		$name_file="log/log_".$nw.".txt";
		
		if(file_exists($name_file)){
			$fo=fopen($name_file, "a++");
			$wrtline = "\n" . $module . "\t\t" . $menu . "\t\t" . $GLOBALS["keico_username"] . "\t\t" . $dateact .
					   "\t\t" . $timet . "\t\t" . $activity . "\t\t" . $keyid;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}else{
			$fo=fopen($name_file, "w");
			$wrtline = $module . "\t\t" . $menu . "\t\t" . $GLOBALS["keico_username"] . "\t\t" . $dateact .
					   "\t\t" . $timet . "\t\t" . $activity . "\t\t" . $keyid;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}	
	}
	
	function Log_Change($change, $module, $menu){
		global $keico_username;
		
		if(!is_dir("log")){
			$dircr=mkdir("log", 0700);
		}
		
		$dateact=date("Y-m-d");
		$timet=date("H:i:s");
		$nw=date("Ymd");
		
		$name_file="log/log_change".$nw.".txt";
		
		if(file_exists($name_file)){
			$fo=fopen($name_file,"r");
			$fr=fread($fo, filesize($name_file));
			fclose($fo);
			
			$fo=fopen($name_file,"w");
			$wrtline = $fr."\n".$keico_username."\t\t".$module."\t\t".$menu."\t\t".$change;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}else{
			$fo=fopen($name_file,"w");
			$wrtline = $keico_username."\t\t".$module."\t\t".$menu."\t\t".$change;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}		
	}
	
	$keico_username=str_replace(" ", "", trim(getMyCookies("keico_username")));	
	$now=date("Y-m-d");
	
	$thisSesi=cekSesi();

	if (!$thisSesi && basename($_SERVER['PHP_SELF']) != "index.php"){
        if($keico_username != "") {
            echo "
            <script type='text/javascript'>
                alert('Your session has been expired. Please login again!');
                parent.document.location.href='index.php?action=logout';
            </script>";

            exit();
        } else {
            echo "
            <script type='text/javascript'>
                parent.document.location.href='index.php';
            </script>";

            exit();
        }
	}
	
	function cekSesi(){
        global $keico_username; global $userExpired;
		
		$username="";
        $userExpired = 0;
        $now = date("Y-m-d H:i:s");

        $s = "SELECT * FROM `tbseclogusera` WHERE `expired` < '$now'";
        $q = sql_query($s);
        while ($d = sql_fetch_array($q)) {
			
			if($username != "") $username.=",";
			
			$username.="'".$d['username']."'";

            if ($keico_username == $d["username"]) {
                $userExpired = 1;
            }
        }
			
		if($username != ""){
			sql_query("DELETE FROM `tbseclogusera` WHERE `username` IN ({$username})");
            sql_query("DELETE FROM `tbseclogin` WHERE `username` IN ({$username})");
		}

        if ($userExpired != 1) {
            if($keico_username == "everyone")
                $UID=getMyCookies("keico_empid");
            else
                $UID=$keico_username;

            $s = "SELECT * FROM `tbseclogusera` WHERE `username`='$UID'";
            $q = sql_query($s);
            $d = sql_fetch_array($q);
            if ($d) {
                $expired = date("Y-m-d H:i:s", strtotime($now) + 3600);

                sql_query("UPDATE `tbseclogusera` SET `expired`='$expired' WHERE `username`='$UID'");

                setMyCookies("keico_username", $keico_username);
                setMyCookies("keico_empid", getMyCookies("keico_empid"));
                setMyCookies("keico_userid", getMyCookies("keico_userid"));
                setMyCookies("keico_name", getMyCookies("keico_name"));
                setMyCookies("via", getMyCookies("via"));

                return true;
            } else if ($keico_username == "guest") {
                return true;
            } else if ($keico_username != "") {
                return false;
            }
        } else {
            return true;
        }
	}
	
	$now=date("Y-m-d");

	//deletepayroll_user_resign();
	// Mendefinisikan variable berdasarkan SESSION yang sudah dibuat pada awal form
	$arrmenu=$_SESSION['arrmenu_'.$keico_username];	
	$arrmenudel=$_SESSION['arrmenudel_'.$keico_username];
	$arrmenuupd=$_SESSION['arrmenuupd_'.$keico_username];
	$arrmenuread=$_SESSION['arrmenuread_'.$keico_username];
	$arrmenuwrt=$_SESSION['arrmenuwrt_'.$keico_username];
	$arrmenuapp=$_SESSION['arrmenuapp_'.$keico_username];
	$vwsly=$_SESSION['viewsalary_'.$keico_username];
	// Akhir pendefinisian variable
	
	$myfileaccesses=@explode("/", $_SERVER["SCRIPT_NAME"]);
	$myfileaccess=count($myfileaccesses) - 1;
	$valuemenu=$myfileaccesses[$myfileaccess];
	
	$ip=getIP(); // Mendapatkan Alamat IP
	
	if($ip != "127.0.0.1" && $ip != "::1"){	
		$file="setting/ipconf.dat";
		$fo=@fopen($file, "r+");

		if ($fo === false) {
			die("Error opening file.");
		}

		$fr=@fread($fo, filesize($file));
		@fclose($fo);
		
		$enabled=substr($fr, 0, 1);
		$query="select * from `tbseckonipa` where `ipaddr` = '$ip' AND `status` = '1'";
		$mysql=sql_query($query);
		$num=sql_num_rows($mysql);
		
		if($enabled == 1 && $num == 0){
			echo "<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; width: 450px; text-align: center;'><h2>IP FORBIDDEN</h2>Please contact your administrator, if you want to access this page..</div>";
				
			exit();
		}
	}
	
	// Perbaharui/refresh waktu expire untuk semua cookies yang berhubungan dengan system 
	setMyCookies("valuemenu", $valuemenu);
	setMyCookies("keico_username", $keico_username);
	setMyCookies("sesi_".$keico_username, getMyCookies("sesi_".$keico_username));
	setMyCookies("companyselect_".getMyCookies("keico_username"), getMyCookies("companyselect_".getMyCookies("keico_username")));

	// Akhir pembaharuan
		
	if ($userExpired == 1){
		echo "<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>Session is expired or User not set... Please go to <a href='index.php' target='_parent'>Login</a> page for set user...</div>";
		exit();
	}
	
	function getIP(){
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP'))
			$ipaddress = getenv('HTTP_CLIENT_IP');
		else if(getenv('HTTP_X_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		else if(getenv('HTTP_X_FORWARDED'))
			$ipaddress = getenv('HTTP_X_FORWARDED');
		else if(getenv('HTTP_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		else if(getenv('HTTP_FORWARDED'))
		   $ipaddress = getenv('HTTP_FORWARDED');
		else if(getenv('REMOTE_ADDR'))
			$ipaddress = getenv('REMOTE_ADDR');
		else
			$ipaddress = 'UNKNOWN';
			
		return trim($ipaddress);
	}
	
	function setCookies($name, $value){
		global $keico_username;
		
		dropCookies($name);
		
		if($value != ""){
			$value=encrypt($value);
			
			$date=date("Y-m-d H:i:s", mktime(date("H"), date("i") + 10, date("s"), date("m"), date("d"), date("Y")));
			
			$query="INSERT INTO `tbdumpcookies` (`name`, `value`, `expires`, `username`) VALUES";
			$query.="('$name', '$value', '$date', '$keico_username')";
			sql_query($query);
		}
	}
	
	function dropCookies($name){
		global $keico_username;
		
		$query="DELETE FROM `tbdumpcookies` WHERE `username`='$keico_username' AND `name`='$name'";
		sql_query($query);
	}
	
	function getCookies($name){
		global $keico_username;
		
		$value="";
		
		$query="SELECT * FROM `tbdumpcookies` WHERE `username`='$keico_username' AND `name`='$name'";
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		if(!empty($row["value"])) $value=decrypt($row["value"]);
		
		return $value;
	}
	
	function cekCookies(){
		global $keico_username;
		
		$date=date("Y-m-d H:i:s", mktime(date("H"), date("i") + 10, date("s"), date("m"), date("d"), date("Y")));
		
		$query="UPDATE `tbdumpcookies` set`expires`='$date' WHERE `username`='$keico_username'";
		sql_query($query);
		
		$query="DELETE FROM `tbdumpcookies` WHERE `expires` < '".date("Y-m-d")."'";
		sql_query($query);
	}
	
	function getAccess(){
		global $keico_username;
		
		if(strtolower($keico_username) != "everyone" || strtolower($keico_username) != "guest"){
			$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			$fullname=$r["fullname"];
			$useraccess=$r["grpcompaccessa"];
			$empid=$r["empid"];
			
			if(trim($empid) != ""){
				$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($query);
				
				$fullname=trim(trim($r["firstname"] . ' ' . $r["midname"]) . ' ' . $r["lastname"]);
			}
			
			$ARRACCESS=array("fullname" => $r["fullname"], "useraccess" => $r["grpmenuaccessa"]);
		} else {
			$ARRACCESS=array("fullname" => getMyCookies("keico_name"), "useraccess" => getMyCookies("keico_username"));
		}
		
		return $ARRACCESS;
	}
	
	function save_History($tablenew, $tableold, $parameter, $content){		
		$logquery="INSERT INTO ".$tablenew." SELECT * FROM ".$tableold." where ".$parameter."='$content'";
		sql_query($logquery);
	}
	
	function save_inbox($empid,$tglpengajuan,$lama,$tglapprove,$userapprove,$reason,$desc,$flag,$update,$username,$status,$noreff){	
		$tglpengajuan = date("Y-m-d",strtotime($tglpengajuan));
		$tglapprove = date("Y-m-d",strtotime($tglapprove));
		$update = date("Y-m-d",strtotime($update));
        $name="";
	
		$logquery="INSERT INTO `tbnotiinboxa` values ('$empid', '$tglpengajuan', '$lama', '$tglapprove', '$userapprove', 
					'$reason', '$desc', '$flag', '$update', '$username', '$status', '$noreff', '$name')";
		sql_query($logquery);
	}
	
	function save_annauncment($announcementno,$announcement,$subject,$company,$datefr,$datetl,$updated,$username){
		$update = date("Y-m-d", strtotime($updated));
		
		//dikurangin 10 hari
		$datestart=date("Y-m-d",mktime(0,0,0,substr($datefr,5,2),substr($datefr,8,2)-10,substr($datefr,0,4))); 
		$qry="Select `subject` from `tbtannouncementa` where subject='$subject' and 
			 datefr='$datestart' and datetl='$datetl'";
		$msql=sql_query($qry);
		$dat=sql_fetch_array($msql);
		if (empty($dat)) {
            $query = "INSERT INTO `tbtannouncementa` VALUES ('$announcementno', '$announcement', '$subject', '$company',
					'$datestart', '$datetl', '$updated', '$username')";
            sql_query($query);
        }
	}

    $company="";