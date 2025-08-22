<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
	$valuemenu="tbtlistdepta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Organization";
	$menu="Department";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		header("location:{$uri}?menu=tbtlistdepta.php");
		exit();
	}
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	if ($_POST["save"] || $_GET['action'] == 'change'){			
		$deptid=$_POST['deptid'];
		$deptname=$_POST['deptname'];
		$branchfrid=$_POST['branchfrid'];
		$companyid=$_POST['companyid'];
		$keyname=$_POST['keyname'];
		$rpthide="1, No";
	} else {
		$deptid = getMyCookies("deptidatts");
		$companyid=getMyCookies("companyid") == ""? $companyids: getMyCookies("companyid");
		$divisi =getMyCookies("cabang");
		$kodediv=explode(",",$divisi);
		$branch=$kodediv[1];
		$query="SELECT * FROM `tbtdivisiona` WHERE `divisionname` LIKE '%$branch%' and `branchfrid`='$companyid'";
		$r=sql_query($query);
		
		while($f=sql_fetch_array($r)){
			$branchfrid =$f['divisionid'] . "," . $f['divisionname'];
		}
		
		$sqlquery="SELECT * FROM `tbtdepta` WHERE `deptid`='$deptid' and `companyid`='$companyid' and `branchfrid` like '%$branchfrid%'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$deptname=$data['deptname'];
			$rpthide=$data['rpthide'];
			$keyname=$data['deptname'];	
		}
	}
	
	if ($_POST['save'])	save();
	
	function save() {
		global $keico_username;global $now;global $msg;global $deptid;global $deptname;global $branchfrid;
		global $rpthide;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $menu; global $module;
		global $query;global $keyname;global $num;global $companyid; global $uri;
		
		$keyid=$deptid;
		$companys=getMyCookies("companyid");
		$kodediv=explode(",",getMyCookies("cabang"));
		$branch=$kodediv[0];
		
		if (getMyCookies("deptidatts")!="" && getMyCookies("companyid") !="" && getMyCookies("cabang") !=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu] == "c"){ $authorized=1; }else{ $authorized=0; }
			}else{
				$authorized=0;
			}
			
			
		
			if ($authorized == 1){
				
				
				$query="SELECT * FROM `tbtdivisiona` WHERE `divisionid`='$branch' and `branchfrid`='$companys'";
				
				$r=sql_query($query);
				while($f=sql_fetch_array($r)){
					$cabang =$f['divisionid'].",".$f['divisionname'];
				}
				$sqlquery="SELECT * FROM `tbtdepta` WHERE `deptid`='$keyid' and `companyid`='$companys' and
				branchfrid='$cabang'";
				
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){
					$keyname=$data['deptname'];
				}
				
				if(strtolower($keyid) != strtolower($deptid) && strtolower($companys) != strtolower($companyid) && strtolower($cabang) != strtolower($branchfrid)) {
					cekID($deptid,$companyid,$branchfrid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Department ID has used by another department in list..');</script>";
						$msg="Save process fail.. Department ID has used by another department in list..";
					}else{
						deleteROW($keyid,$companys,$cabang);
						insertROW();
					}
				}else{					
					deleteROW($keyid,$companys,$cabang);
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($deptid,$companyid,$branchfrid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Department ID has used by another department in list..');</script>";
					$msg="Save process fail.. Department ID has used by another department in list..";
				}else{
					echo "Key Id =>".$keyid."<br/>";
					deleteROW($keyid,$companys,$cabang);
					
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
					Log_User($module, $menu, $keico_username, "Add", $deptid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", getMyCookies("deptidatts")." => ".$deptid);
				
					$query="select * from `tbseccompaccessa` where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="update `tbseccompaccessa` set `sectionid` = '$deptid', `sectionname` = '$deptname' ";
						$query.="where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
						sql_query($query);
					}
					
					$query="select * from `tbempinfa` where `deptid` = '$keyid,$keyname' and `companyid`='$companyid'
					and `divisionid` ='$branchfrid'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="update `tbempinfa` set `deptid` = '".$deptid.",".$deptname."' ";
						$query.="where `deptid` = '$keyid,$keyname' and `companyid`='$companyid' and `divisionid` ='$branchfrid'";
						sql_query($query);
					}
					
					$query="select * from `tbtsubdepta` where `branchfrid` = '$keyid,$keyname' and `companyid`='$companyid'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="update `tbtsubdepta` set `branchfrid` = '".$deptid.",".$deptname."' ";
						$query.="where `branchfrid` = '$keyid,$keyname' and `companyid`='$companyid'";
						sql_query($query);
					}
					$query="select * from `tbttitlea` where `branchfrid` = '$keyid,$keyname' and `companyid`='$companyid' 
					and `division` ='$branchfrid'";
					
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="update `tbttitlea` set `branchfrid` = '".$deptid.",".$deptname."' ";
						$query.="where `branchfrid` = '$keyid,$keyname' and `companyid`='$companyid' and `divisionid` ='$branchfrid'";
						//echo $query;
						sql_query($query);
					}
				}
			
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlistdepta.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $deptid;global $deptname;global $branchfrid;
		global $rpthide;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $menu; global $module;global $query;global $companyid;
		
		$query="INSERT INTO `tbtdepta` (`deptid`, `deptname`, `branchfrid`, `rpthide`, `updated`, ";
		$query.="`username`,`companyid`) VALUES ('$deptid', '$deptname', '$branchfrid', '$rpthide', '$now', '$keico_username','$companyid')";
	}
	
	function deleteROW($id,$company,$divisi){
		
		$query="delete from `tbtdepta` where `deptid` = '$id'";
		
		sql_query($query);
	}
	
	function cekID($id,$company,$divisi){
		global $num;
		
		$Rquery="select * from `tbtdepta` where `deptid` = '$id' and `companyid`='$company' and `branchfrid`='$divisi'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
	$query="select * from `tbtdivisiona` where `branchfrid` ='$companyid'";
?>
<html>
<head>
<title>Tabel -> Department</title>
<?php echo $grabber; ?>
<script type = "text/javascript" language="javascript">		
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
<p class="title_top_content">Department</p>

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

<form method="POST" name="frmTable" id="frmTable" action="<?php echo $uri; ?>?menu=tbtdepta.php&action=change">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Department Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Department ID</strong></td>
        <td width="786"><input type="text" name="deptid" id="deptid" val-title="Department ID" class="val-required" value="<?php echo $deptid; ?>" />
          <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Department Name</strong></td>
        <td><input name="deptname" id="deptname" type="text" val-title="Department Name" class="val-required" value="<?php echo $deptname;?>" size="40" />
          <input type="hidden" name="keyname" value="<?php echo $keyname;?>">
          <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
          </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>		
        <td>
            <select name="branchfrid" id="branchfrid" val-title="Division" class="val-required" style="width: 275px;">
              <?php 
                $query="select * from `tbtdivisiona` where `branchfrid` ='$companyid'";		 
                $mysql=sql_query($query);
                while($r=sql_fetch_array($mysql)){
                    $divName=$r['divisionname'];
                    $branch=$r['divisionid'].",".$r['divisionname'];
                    $branch_name=$r['divisionname'];
                    $ya=($branch == $branchfrid)? "selected": "";
                    
                    echo "<option value='$branch' $ya>$branch_name</option>";  
                }
            ?>
            </select>
          	<span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Company</strong></td>
        <td>
        	<select name="companyid" id="companyid" style="width: 275px;">
            <option value="<?php echo $companyid; ?>"><?php list($id, $name)=explode(",", $companyid); echo $name; ?></option>
            </select>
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
          <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistdepta.php'" class="button_delete">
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
