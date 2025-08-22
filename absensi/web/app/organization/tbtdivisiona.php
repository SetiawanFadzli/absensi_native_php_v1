<?php
	include "function_file/function_cookies.php";
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistdivisiona.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Organization";
	$menu="Division";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlistdivisiona.php");exit();}
	
	$branchfrid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	 
	if($_POST["save"] || $_GET['action'] == 'change') {		
		$divisionname=$_POST['divisionname'];
		$branchfrid=$_POST['branchfrid'];
		$divisionid2=$_POST['divisionid2'];
		$keyname=$_POST['keyname'];
		if(empty($divisionid2)){
			$sekarang=date("Y-m-d");
			$query_cek="select * from `tbtdivisionidsetting` where `companyid`='$branchfrid' and ('$sekarang' between 
						`datefr` and `datetl`) order by datefr desc limit 1 ";			
			$exec=sql_query($query_cek);
			$ada=sql_fetch_array($exec);
			if($ada){
				if(strtolower($ada['type'])=='auto'){
					if(strtolower($ada['based'])=='auto increment'){
						$length=strlen(trim($ada['desc']));
						$query_num="select count(divisionid) as total, max(substring(divisionid,1," . $length . ")) as 
									maksimum from `tbtdivisiona` where `branchfrid`='$branchfrid' ";
						$proses=sql_query($query_num);
						$ono=sql_fetch_array($proses);
						
						if($ono['total'] > 0)
							$nil=intval($ono['maksimum']) + 1;
						else
							$nil=1;
						
						$divisionid=sprintf("%0" . $length . "d", $nil);
						
					} else {
						$nil=trim(ucwords($divisionname));
						
						$ketemu=strstr($nil," ");
						if($ketemu)$div=explode(" ",$nil);
						if(!empty($div)){
							$divisionid="";
							for($z=0; $z < count($div); $z++){
								if(!empty($div[$z])) $divisionid.=substr($div[$z], 0, 1);
							}
						} else {
							$divisionid=substr($nil, 0, 1);
						}						
					}
				} else {
					$divisionid=$_POST['divisionid'];					
				}
			 }else {
				$divisionid=$_POST['divisionid'];				
			}
		} else {
			$divisionid=$_POST['divisionid'];			
		}
		
		$rpthide="1, No";
		
		if($_POST['save']) save();
	}else{
		$divisionid = getMyCookies("divisionidatts");
		$sqlquery="SELECT * FROM `tbtdivisiona` WHERE `divisionid`='$divisionid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$divisionid=$data['divisionid'];
			$divisionname=$data['divisionname'];
			$keyname=$data['divisionname'];
			$branchfrid=$data['branchfrid'];
			$rpthide=$data['rpthide'];	
		}			 
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $divisionid;global $divisionname;global $levels;
		global $rpthide;global $branchfrid;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $menu; global $module;
		global $query;global $keyname;global $num; global $uri;
	
		if (getMyCookies("divisionidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized == 1){
				$keyid=getMyCookies("divisionidatts");
				
				if(strtolower($keyid) != strtolower($divisionid)) {
					cekID($divisionid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Division ID has used by another division in list..');</script>";
						$msg="Save process fail.. Division ID has used by another division in list..";
					}else{
						deleteROW($keyid);
						insertROW();
					}
				}else{					
					deleteROW($keyid);
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c") $authorized=1; else $authorized=0;
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($divisionid);
				
				if($num > 0) {
					echo "<script language='javascript'>alert('Division ID has used by another division in list..');</script>";
					$msg="Save process fail.. Division ID has used by another division in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  
	  	$hasil=sql_query($query);
	  	if ($hasil)  {
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $divisionid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", getMyCookies("divisionidatts")." => " . $divisionid);				
			
					$query="select * from `tbseccompaccessa` where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="update `tbseccompaccessa` set `sectionid` = '$divisionid', `sectionname` = '$divisionname' ";
						$query.="where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
						sql_query($query);
					}
					
					$query="select * from `tbempinfa` where `divisionid` = '$keyid,$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="update `tbempinfa` set `divisionid` = '" . $divisionid."," . $divisionname . "' ";
						$query.="where `divisionid` = '$keyid,$keyname'";
						sql_query($query);
					}
					
					$query="select * from `tbtdepta` where `branchfrid` = '$keyid,$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="update `tbtdepta` set `branchfrid` = '" . $divisionid . "," . $divisionname . "' ";
						$query.="where `branchfrid` = '$keyid,$keyname'";
						sql_query($query);
					}
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlistdivisiona.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $divisionid;global $divisionname;global $levels;
		global $rpthide;global $branchfrid;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $menu; global $module;
		global $query;
		
		$query="INSERT INTO `tbtdivisiona` (`divisionid`, `divisionname`, `branchfrid`, `rpthide`, `updated`, ";
		$query.="`username`) VALUES ('$divisionid', '$divisionname', '$branchfrid', '$rpthide', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtdivisiona` where `divisionid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtdivisiona` where `divisionid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	$skr=date("Y-m-d");
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$query_cek="select * from tbtdivisionidsetting where `companyid`='$companyids' and ('$skr' between `datefr` and `datetl`) order by datefr desc limit 1 ";
	$exec=sql_query($query_cek);
	$ada=sql_fetch_array($exec);
	
	if($ada){
		if(strtolower($ada['type'])=='auto'){
			$read="Readonly";
		}else {
			$read="";
		}
	}else {
		$read="";
	}
?> 
<html>
<head>
<title>Tabel -> Division</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
  		if(confirm("Do yo want to save data ?")){
			return validate("#frmTable");
		}else{			
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Division</p>

<?php
	if($msg){
?>

<div class="message-error">
	<?php echo $msg; ?>
</div>

<script>
	setTimeout("$('.message-error').fadeOut(2500)", 3500);
</script>

<?php
	}
?>

<form method="POST" name="frmTable" id="frmTable" action="<?php echo $uri; ?>?menu=tbtdivisiona.php&action=change">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Division Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Division ID</strong></td>
        <td width="786">
        	<input type="text" name="divisionid" id="divisionid" val-title="Division ID" class="val-required" value="<?php echo $divisionid; ?>" <?php echo $read;?>/>
          	<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division Name</strong></td>
        <td>
        	<input name="divisionname" id="divisionname" type="text" val-title="Division Name" class="val-required" value="<?php echo $divisionname; ?>" size="40" />
          	<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
          	<input type="hidden" name="keyname" value="<?php echo $keyname;?>">
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Branch</strong></td>
        <td>
        	<input type="text" name="branchfrid" id="branchfrid" val-title="Branch" class="val-required" value="<?php echo $branchfrid; ?>" size="40">
          	<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <th height="5" class="asADS" scope="row"></th>
      </tr>
      <tr>
        <td class="asADS">
          <input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add" >
          <input type="submit" name="reload" value="Reload" class="button_other">
          <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistdivisiona.php'" class="button_delete">
          <span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>
        </td>
      </tr>
      <tr>
        <th height="5" class="asADS" scope="row"></th>
      </tr>
    </table>
</div>
</form>
</body>
</html>
