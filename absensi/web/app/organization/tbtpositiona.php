<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbtlistpositiona.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Organization";
	$menu="Position";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlistpositiona.php");exit();}
	
	if ($_POST["save"]){
		$positionid=$_POST['positionid'];
		$companyid=$_POST['companyid'];
		$grade=$_POST['grade'];
		$descr=$_POST['descrposition'];
		$keyname=$_POST['keyname'];
		
		save();
	}else{
		$positionid=getMyCookies("positionidatts");
		$sqlquery="SELECT * FROM `tbtpositiona` WHERE `positionid`='$positionid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$grade=$data['grade'];
			$descr=$data['descr'];
			$keyname=$data['descr'];
			$companyid=$data['companyid'];
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $positionid;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $menu; global $module;global $query;global $num;
		global $uri;global $keyid; global $keyname;
	
		if (getMyCookies("positionidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("positionidatts");
				if(strtolower($keyid) != strtolower($positionid)) {
					cekID($positionid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Position ID has used by another position in list..');</script>";
						$msg="Save process fail.. Position ID has used by another position in list..";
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
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($positionid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Position ID has used by another position in list..');</script>";
					$msg="Save process fail.. Position ID has used by another position in list..";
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
			deleteROW2($keyid);
			insertROW2();
			if(empty($msg)){
				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $positionid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", getMyCookies("positionidatts")." => ".$positionid);
					
					$query="update `tbempinfa` set `positionid` = '".$positionid.",".$descr."'";
					$query.=" ,`titleid`='".$positionid.",".$descr."' where `positionid` = '$keyid,$keyname'";
					//echo $query;
					sql_query($query);
					
					$query="update `tbttitlea` set `titleid` = '".$positionid."', `titlename`='".$descr."' ";
					$query.="where `positionid` = '$keyid,$keyname' and `companyid`='$companyid'";
					//echo $query;
					sql_query($query);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlistpositiona.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $positionid;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $menu; global $module;global $query;
		global $companyid;
		
		$query="INSERT INTO `tbtpositiona` (`positionid`, `grade`, `descr`, `companyid`, `updated`, `username`) ";
		$query.="VALUES ('$positionid', '$grade', '$descr', '$companyid', '$now', '$keico_username')";
		
	}
	
	function deleteROW($id){
		$query="delete from `tbtpositiona` where `positionid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num; global $companyid;
		
		$Rquery="select * from `tbtpositiona` where `positionid` = '$id' AND `companyid` = '$companyid'";
		$sql=sql_query($Rquery);
		$num=sql_num_rows($sql);
	}
	
	function insertROW2(){
		global $keico_username;global $now;global $msg;global $positionid;global $grade;global $descr;global $updated;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $menu; global $module;global $query; global $companyid;
		
		$query="INSERT INTO `tbttitlea` (`titleid`, `titlename`, `updated`, `username`, `companyid`, `division`, `branchfrid`, ";
		$query.="`positionid`) VALUES ('$positionid', '$descr', '$now', '$keico_username', '$companyid', '', '', '$positionid,$descr')";
		//echo $query;exit;
		sql_query($query);
	}
	
	function deleteROW2($id){
		$query="delete from `tbttitlea` where `titleid` = '$id'";
		sql_query($query);
	}
	
?>
<html>
<head>
<title>Table -> Education</title>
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

<p class="title_top_content">Position</p>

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

<form method="POST" name="frmTable" id="frmTable" action="<?php echo $uri; ?>?menu=tbtpositiona.php">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Position Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Position ID</strong></td>
        <?php
            if(isset($_GET['action'])){
                if($_GET['action']=="edit"){
                    $readon="Readonly='readonly'";
                }else{
                    $readon="";
                }
            }
        ?>
        <td width="786"><input <?php echo $readon;?> type="text" name="positionid" val-title="Position ID" class="val-required" value="<?php echo $positionid; ?>"/><span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Position Name</strong></td>
        <td><input name="descrposition" type="text" id="descr" val-title="Position Name" class="val-required" value="<?php echo $descr; ?>" size="50">
            <input type="hidden" name="keyname" value="<?php echo $keyname; ?>">          
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Organization Level</strong></td>
        <td><select name="grade" id="grade">
        <?php
            for ($i=1;$i<=9;$i++){				
                $ya=($i==$grade)?"selected":"";
                echo "<option value='$i' $ya> $i</option>";  
            }
        ?>
        </select> 
        &nbsp;&nbsp;&nbsp;9 is the top level</td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td height="30" colspan="2" style="color:#F00;">Information:
        <br>Organization level is used to determine the organization chart
        <input type="hidden" name="companyid" id="companyid" value="<?php echo $companyid; ?>" />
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
          <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistpositiona.php'" class="button_delete">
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

