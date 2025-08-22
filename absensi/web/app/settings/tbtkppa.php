<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistkppa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$module="Settings";
	$menu="KPP Pratama";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistkppa.php");exit();}
	
	if ($_POST["save"]){
		$id=$_POST['id'];
		$name=$_POST['name'];
		$address=$_POST['address'];
		$no_telp=$_POST['no_telp'];		
		$no_fax=$_POST['no_fax'];		
		
		save();
	}else{
		$id =getMyCookies("kppidatts");
		$sqlquery="SELECT * FROM `tbtkppa` WHERE `id`='$id'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$name=$data['name'];
			$address=$data['address'];
			$no_telp=$data['no_telp'];
			$no_fax=$data['no_fax'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $id;global $name;global $address;global $no_fax;
		global $no_telp;global $updated;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $query;global $num; global $module; global $menu;
	
		if (getMyCookies("kppidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("kppidatts");
				if(strtolower($keyid) != strtolower($id)) {
					cekID($id);
					if($num > 0) {
						echo "<script language='javascript'>alert('Bank ID has used by another bank in list..');</script>";
						$msg="Save process fail.. Bank ID has used by another bank in list..";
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
				cekID($id);
				if($num > 0) {
					echo "<script language='javascript'>alert('Bank ID has used by another bank in list..');</script>";
					$msg="Save process fail.. Bank ID has used by another bank in list..";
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
					Log_User($module, $menu, $keico_username, "Add", $id);
				}else{
					Log_User($module, $menu, $keico_username, "Update", getMyCookies("kppidatts")." => ".$id);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistkppa.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $id;global $name;global $address;global $no_fax;
		global $no_telp;global $updated;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $query;
		
		$query="INSERT INTO `tbtkppa` (`id`, `name`, `address`, `no_telp`, `no_fax`, `updated`, `username`) ";
		$query.="VALUES ('$id', '$name', '$address', '$no_telp', '$no_fax', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtkppa` where `id` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtkppa` where `id` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Table -> Bank</title>
<link type="text/css" href="style/style.css" media="screen" rel="stylesheet" />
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
<p class="title_top_content">KPP Pratama</p>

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

<form method="POST" name="frmTable" id="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtkppa.php">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">KPP Pratama Form</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Bank ID</strong></td>
        <td width="786"><input type="text" name="id" val-title="ID" class="val-required" value="<?php echo $id; ?>" onKeyPress="return NotSpace(event)"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Bank Name</strong></td>
        <td>
        	<input name="name" type="text" val-title="Name" class="val-required" value="<?php echo $name; ?>" maxlength="32" size="32">
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Address</strong></td>
        <td><textarea name="address" cols="35" style="height: 75px; resize: none;"><?php echo $address; ?></textarea></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>No. Telp</strong></td>
        <td><input name="no_telp" type="text" value="<?php echo $no_telp; ?>" maxlength="50" size="35"></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>No. Fax</strong></td>
        <td><input name="no_fax" type="text" value="<?php echo $no_fax; ?>" maxlength="50" size="35"></td>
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
          <input type="submit" name="save" class="button_add" value="   save   " onClick="return tanyasave()">
          <input type="submit" name="reload" class="button_other" value="  reload  ">
          <input type="button" name="cancel" class="button_delete" value="  cancel  " onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistkppa.php'">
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

