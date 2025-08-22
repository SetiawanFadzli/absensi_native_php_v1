<?php
	session_start();
	
	include("../common/function/function.php");
	date_default_timezone_set("Asia/Jakarta"); 
	
	
	
	$valuemenu="../tbtsetipa.php";
	
	$myFile = $BACKDIR . "setting/tbt.dat";
	if(!file_exists($myFile)){
		$fh = @fopen($myFile, 'w');
		$data = @fwrite($fh, "0");
		@fclose($fh);	
	}
	
	$fh = @fopen($myFile, 'r');
	$data = fread($fh, filesize($myFile));
	@fclose($fh);	
	// echo "masuk";
	// exit;
	
	$mytext="../setting/setip.dat";
	if(!is_dir("setting")){
		@mkdir("setting", 0700);
	}
	// if(!function_exists("auto_insert_sysdaily")){
		// echo "29 => disini<br/>";
		// auto_insert_sysdaily();
	// }
	// exit;
	if (isset($_POST["save"])){
		$thisData="";
		$max=$_POST["max"];
		for ($i=1; $i <= $max; $i++){
			if(!empty($_POST["no".$i]) && !empty($_POST["name".$i]) && !empty($_POST["ip".$i]) && !empty($_POST["port".$i]) && !empty($_POST["ctrl".$i])){
				if(!empty($thisData)) $thisData.="\n";				
				$thisData.=$_POST["no".$i].",";
				$thisData.=$_POST["ip".$i].",";
				$thisData.=$_POST["port".$i].",";
				$thisData.=$_POST["type".$i].",";
				$thisData.=$_POST["name".$i].",";
				$thisData.=$_POST["ctrl".$i];
			}
		}
		
		$fh = fopen($mytext, 'w');
		fwrite($fh, $thisData);
		fclose($fh);
		
		getRow();
	}else{
		getRow();
	}
		
	function getRow(){
		global $lines;global $myrows;global $mytext;global $theData;global $max;
	
		if (file_exists($mytext)){
			$lines=array();
			$myrows=array();
			
			$fh = @fopen($mytext, 'r');
			$theData = @fread($fh, @filesize($mytext));
			@fclose($fh);
			$max=0;
			
			if(!empty($theData)){
				$lines=@explode("\n", $theData);
				for ($i=0; $i < count($lines); $i++){
					if(!empty($lines[0])){
						$max++;
						$myrows[$i]=@explode(",", $lines[$i]);
						$myrows[$i][7]=$myrows[$i][5];
						$myrows[$i][5]="Offline";
					}
				}
			}		
		}
	}
	
	function auto_insert_sysdaily(){
		// echo "masuk sini";
		$now="2019-07-15";
		$S="SELECT distinct(`empid`) FROM `db_hast_dv`.`tbarawdata` where datet='$now' AND (`ignore`='' OR `ignore` IS NULL) order by empid ASC";
		// echo "84 =>".$S."<br/>";
		// exit;
		$Q=sql_query($S);
		
		while($D=sql_fetch_array($Q)){
			$empid=$D['empid'];
			
			//cari time
			$S_time="SELECT * FROM `tbarawdata` WHERE `empid`='$empid' and `datet`='$now' LIMIT 1";
			$Q_time=sql_query($S_time);
			$D_time=sql_fetch_array($Q_time);
			$time=$D_time['time'];
			//
			
			$S_daily="SELECT count(`empid`) AS `ttl` FROM `sys_daily` WHERE `empid`='$empid' AND `date_in`='$now'";
			$Q_daily=sql_query($S_daily);
			$D_daily=sql_fetch_array($Q_daily);
			if($D_daily['ttl']==0){
				$id=date("YmdHis").$empid;
				$S_insert="INSERT INTO `sys_daily` (`id`, `empid`, `date_in`, `date_out`, `time_in`, `time_out`, `date_proses`, `by_proses`) VALUES ('$id', '$empid', '$now', '$now', '$time', '$time', '$now', 'Auto')";
				sql_query($S_insert);
				
				$S_update_flag_raw="UPDATE `tbarawdata` SET `ignore`='1' WHERE `empid`='$empid' and `datet`='$now' ";
				sql_query($S_update_flag_raw);
				// echo "102 => masuk <br/>";
			}
			// exit;
		}
	}
	
	if(isset($_GET['action'])){
		if($_GET["action"]=="changemax") $max=intval($_POST["max"]);
	}
	if($max <= 5) $max=5;
	
	$mytext="../status/status.dat";
	
	if (file_exists($mytext)){
		
		$lines=array();
			
		$fh = @fopen($mytext, 'r');
		$theData = @fread($fh, @filesize($mytext));
		@fclose($fh);
			
		if(!empty($theData)){
			$lines=@explode("\n", $theData);
			for ($i=0; $i < count($lines); $i++){
				if(!empty($lines[0])){
					for ($j=0; $j <= count($myrows); $j++){
						$fnd=@strstr($lines[$i], $myrows[$j][0].",".$myrows[$j][1]);
						if(!empty($fnd)){								
							$thisstatus=@explode(",", str_replace($myrows[$j][0].",".$myrows[$j][1].",", "", $lines[$i]));
							$thisyyyy=substr($thisstatus[1], 0, 4);
							$thismm=substr($thisstatus[1], 5, 2);
							$thisdd=substr($thisstatus[1], 8, 2);
							$thishh=substr($thisstatus[1], 11, 2);
							$thisii=substr($thisstatus[1], 14, 2);
							$thisss=substr($thisstatus[1], 17, 2);
							$thisdtmcn=date("Y-m-d H:i:s", mktime($thishh, $thisii + 3, $thisss, $thismm, $thisdd, $thisyyyy));
							if($thisdtmcn < date("Y-m-d H:i:s")){
								$myrows[$j][5]="Offline";
								$myrows[$j][6]=$thisstatus[1];
							}else{
								$myrows[$j][5]=(!empty($thisstatus[0]))?$thisstatus[0]:"Offline";
								$myrows[$j][6]=$thisstatus[1];
							}
							
							//get data from database
							$stsmch=explode(",",$lines[$i]);							
							$namamsn=$myrows[$j][4];
							$statusmsn='';
							$str="select * from `tbnotimachinelaststatus` where `noid` ='$stsmch[0]'  and `ipaddress`='$stsmch[1]'";		
							// echo $str."<br/>";
							$thismysql=sql_query($str);
							$thisexe=sql_fetch_array($thismysql);
							if($thisexe) $statusmsn=$thisexe['status'];
							list($tanggaltextfile,$jamtextfile)=explode(" ",$stsmch[3]);
							list($tanggaldb,$jamdb)=explode(" ",$thisexe['tgl_update']);
							$selisihjam=selisih($jamtextfile,$jamdb);
							// if($selisihjam>="00:30"){
								
							// }
							// echo "if ((strtolower(".$statusmsn.")<>strtolower(".$stsmch[2].")) && (".$selisihjam.">=00:30)) { <br/>";
							if ((strtolower($statusmsn)<>strtolower($stsmch[2])) && ($selisihjam>="01:00")) {
								// echo "masuk sini";
								//send sms
								//$str="SELECT * FROM `tbnotisetsmsa` WHERE `codeid`='SM'";
								//echo "asda ".$str."<br>";
								/*$thismysql=sql_query($str);
								$thisexe=sql_fetch_array($thismysql);
								if($thisexe) $nohp=$thisexe['empids'].",085883225038,082111214797,087873572501,081213616071";//disertain nomor teknisi		
								*/
								$nohp="08174944273,081283905119,085883225038,082111214797,087873572501,081320419512,082213030008,081280784776,08174944273";//disertain nomor teknisi
								
								//$nohp="085959251145,081320419512,089663189806";
								$nohpx='';								
								if ($nohp<>''){
									for ($h=0;$h<=strlen($nohp);$h++){
										$idx=substr($nohp,$h,1);									
										
										if ($idx=="," || $h==strlen($nohp) ){
											$mess="Info Device Attendance System: Location Machine ".$namamsn.", IP ".$stsmch[1]. ", Status ".$stsmch[2].", Date:".$stsmch[3];
											//$mess="IP ".$stsmch[1]. ", Status ".$stsmch[2].", Date:".$stsmch[3];
											
											//cek sebelumnya sudah ada nomor yang ada
											//buat sehari 3x kirim
											$str="select count(*) as total from `outbox` where `DestinationNumber`='$nohpx' and textdecoded='".$mess."' and UpdatedInDB='".date('Y-m-d H:i:s')."'";
											// echo $str."<br>";
											$thismysql=sql_query($str);	
											$thisexe=sql_fetch_array($thismysql);
											$ttlm=$thisexe['total'];											
											if ($ttlm==0){
												$str="SELECT count(*) as total FROM `outbox` WHERE `DestinationNumber`='$nohpx' and textdecoded='".$mess."' and DATE(UpdatedInDB)='".date('Y-m-d', strtotime("now"))."'";											
												$thismysql=sql_query($str);	
												$thisexe=sql_fetch_array($thismysql);
												$ttlm=$thisexe['total'];
												if ($ttlm<3){
													$str = "INSERT INTO outbox (DestinationNumber, TextDecoded, CreatorID) VALUES ('$nohpx', '$mess', 'Gammu')";											
													$thismysql=sql_query($str);											
												}
											}
											$nohpx='';
											$idx='';
										}
										$nohpx.=$idx;
									}									
								}
								
								//delete dulu deh
								$str="delete from `tbnotimachinelaststatus` where `noid`='$stsmch[0]' and `ipaddress`='$stsmch[1]'";
								$thismysql=sql_query($str);
								
								//baru insert
								$str="insert into `tbnotimachinelaststatus` values ('$stsmch[0]','$stsmch[1]','$namamsn','$stsmch[2]','$stsmch[3]')";								
								$thismysql=sql_query($str);
							}	
							break;
						}
					}
				}
			}
		}		
	}
	
	// Type Status yaitu 1=>New, 2=>All
	for($i=0; $i < count($myrows); $i++){
			if ($myrows[$i][3] == 1){
				$myrows[$i][3] = "New";
			}else if ($myrows[$i][3] == 2){
				$myrows[$i][3] = "All";
			}else{
				$myrows[$i][3] = "";
			}
	}
	
	function selisih($jam_masuk, $jam_keluar) {  
	list($h, $m, $s) = explode(":", $jam_masuk);
	$s1=(empty($s))? "00": $s;
	$m1=(empty($m))? "00": $m;
	$h1=(empty($h))? "00": $h;
	$dtAwal = mktime($h1, $m1, $s1, date("m"), date("d"), date("Y"));
		
	list($h, $m, $s) = explode(":", $jam_keluar);
	$s2=(empty($s))? "00": $s;
	$m2=(empty($m))? "00": $m;
	$h2=(empty($h))? "00": $h;
	$dtAkhir = mktime($h2, $m2, $s2, date("m"), date("d"), date("Y"));
	
	$dtSelisih =$dtAkhir-$dtAwal;
	
	$totalmenit=abs($dtSelisih/60);	
	$jam =explode(".",$totalmenit/60);
	$sisamenit=($totalmenit/60)-$jam[0];	
	$sisamenit2=abs($sisamenit*60);
	if (strlen($sisamenit2) < 2) $sisamenit2="0" . $sisamenit2;
	
	$jml_jam=$jam[0];
	$jmljam=sprintf("%02d", $jml_jam);	
	
	return $jmljam . ":" . sprintf("%02d", $sisamenit2);	
}
	
?>

  <table width="1030" border="1" cellspacing="2" cellpadding="2" style="border-collapse: collapse;">
    <tr bgcolor="#116B8D" style="color: #FFF;">
      <td width="120" height="25" align="center"><strong>Controller</strong></td>
      <td width="65" height="25" align="center"><strong>No. Machine</strong></td>
      <td align="center"><strong>Machine Name</strong></td>
      <td width="120" align="center"><strong>IP</strong></td>
      <td width="55" align="center"><strong>Port</strong></td>
      <td width="75" align="center"><strong>Collect Type</strong></td>
      <td width="55" align="center"><strong>Status</strong></td>
      <!--<td width="160" align="center"><strong>Date Status</strong></td>-->
    </tr>
    <?php
  	// for ($i=1; $i <= count($myrows); $i++){
	for ($i=1; $i <= $max; $i++){
		if(!isset($myrows[$i-1][0])){ //if variable is not set 
			$myrows[$i-1][0]="";
		}
		if(!isset($myrows[$i-1][1])){
			$myrows[$i-1][1]="";
		}
		if(!isset($myrows[$i-1][2])){
			$myrows[$i-1][2]="";
		}
		if(!isset($myrows[$i-1][3])){
			$myrows[$i-1][3]="";
		}
		if(!isset($myrows[$i-1][4])){
			$myrows[$i-1][4]="";
		}
		if(!isset($myrows[$i-1][5])){
			$myrows[$i-1][5]="";
		}
		if(!isset($myrows[$i-1][6])){
			$myrows[$i-1][6]="";
		}
		if(!isset($myrows[$i-1][7])){
			$myrows[$i-1][7]="";
		}
		if (trim(strtolower($myrows[$i-1][5])) == "offline"){
			$background="background:#FFE8EB"; 
		}else if (trim(strtolower($myrows[$i-1][5])) == "online"){
			$background="background:#E8ECFF"; 
		}else{
			$background="background:#FFFFFF";
		}//
  ?>
    <tr>
      <td height="25"><input name="ctrl<?php echo $i;?>2" type="text" id="ctrl<?php echo $i;?>2" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][7];?>" readonly="readonly" /></td>
      <td height="25"><input name="no<?php echo $i;?>2" type="text" id="no<?php echo $i;?>2" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][0];?>" readonly="readonly" /></td>
      <td><input name="name2<?php echo $i;?>" type="text" id="name2<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][4];?>" readonly="readonly" /></td>
      <td><input name="ip2<?php echo $i;?>" type="text" id="ip2<?php echo $i;?>" style="width:100%; <?php echo $background;?>" value="<?php echo $myrows[$i-1][1];?>" readonly="readonly" /></td>
      <td><input name="port2<?php echo $i;?>" type="text" id="port2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][2];?>" readonly="readonly" /></td>
      <td><input name="type2<?php echo $i;?>" type="text" id="type2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][3];?>" readonly="readonly" /></td>
      <td><input name="status2<?php echo $i;?>" type="text" id="status2<?php echo $i;?>" style="width:100%; <?php echo $background;?>; text-align:center" value="<?php echo $myrows[$i-1][5];?>" readonly="readonly" /></td>
      <!--<td><input name="update<?php echo $i;?>" type="text" id="update<?php echo $i;?>" style="width:100%; <?php echo $background;?>;" value="<?php echo $myrows[$i-1][6];?>" readonly="readonly" /></td>-->
    </tr>
    <?php
	
  	}
  ?>
  
  </table>

