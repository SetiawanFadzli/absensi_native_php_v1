<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Employee";
	$menu="Master Personal Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php"); exit;}

	if($_POST['save'] || $_GET["action"] == "change") {
		$empid=$_POST['empid'];
		$firstname=$_POST['firstname'];
		$midname=$_POST['midname'];
		$lastname=$_POST['lastname'];
		$datepicker=$_POST['datepicker'];
		$hometown=$_POST['hometown'];
		$relid=$_POST['relid'];
		$genderid=$_POST['genderid'];
		$address1=$_POST['address1'];
		$city1=$_POST['city1'];
		$email=$_POST['email'];
		$province1=$_POST['province1'];
		$postcode1=$_POST['postcode1'];
		$address2=$_POST['address2'];
		$city2=$_POST['city2'];
		$province2=$_POST['province2'];
		$postcode2=$_POST['postcode2'];
		$maritalid=$_POST['maritalid'];
		$numofchild=floatval($_POST['numofchild']);
		$burdofchild=floatval($_POST['burdofchild']);
		$hometelp=$_POST['hometelp'];
		$homehp=$_POST['homehp'];
		$homefax=$_POST['homefax'];
		$weight=floatval($_POST['weight']);
		$height=floatval($_POST['height']);
		$blood=$_POST['blood'];
		$nationality=$_POST['nationality'];
		$ethnic=$_POST['ethnic'];
		$citizenid=$_POST['citizenid'];
		$drvlicenseid=$_POST['drvlicenseid'];
		$blindcolor=$_POST['blindcolor'];
		$duedate=$_POST['duedate'];
		if ($_POST['save']) save();
	}else{
		$empid=getMyCookies("empidcookies");
		$sqlquery="SELECT * FROM `tbemppersinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$firstname=$data['firstname'];
			$midname=$data['midname'];
			$lastname=$data['lastname'];			
			$datepicker=$data['birthday'];
			$hometown=$data['hometown'];
			$relid=$data['relid'];
			$genderid=$data['genderid'];
			$address1=$data['address1'];
			$city1=$data['city1'];
			$province1=$data['province1'];
			$postcode1=$data['postcode1'];
			$address2=$data['address2'];
			$city2=$data['city2'];
			$province2=$data['province2'];
			$postcode2=$data['postcode2'];
			$email=$data['email'];
			$maritalid=$data['maritalid'];
			$numofchild=floatval($data['numofchild']);
			$burdofchild=floatval($data['burdofchild']);
			$hometelp=$data['hometelp'];
			$homehp=$data['homehp'];
			$homefax=$data['homefax'];
			$weight=floatval($data['weight']);
			$height=floatval($data['height']);
			$blood=$data['blood'];
			$nationality=$data['nationality'];
			$ethnic=$data['ethnic'];
			$citizenid=$data['citizenid'];
			$drvlicenseid=$data['drvlicenseid'];
			$blindcolor=$data['blindcolor'];
			$duedate=$data['duedate'];
		}
	
		if (empty($firstname) && empty($midname) && empty($lastname)){
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r){
				$firstname=$r['firstname'];
				$midname=$r['midname'];
				$lastname=$r['lastname'];
			}
		}	
	}
	
	if ($fndmenu>0){
		if($arrmenuread[$fndmenu]!="c"){
			echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
		}
	}else{
		echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $firstname;global $midname;global $lastname;
		global $datepicker;global $hometown;global $relid;global $genderid;global $address1;global $address2;
		global $city1;global $province1;global $postcode1;global $city2;global $province2;global $postcode2;
		global $foto;global $maritalid;global $numofchild;global $burdofchild;global $hometelp;global $homehp;
		global $homefax;global $weight;global $height;global $blood;global $nationality;global $ethnic;global $citizenid;
		global $drvlicenseid;global $hobby;global $eduid;global $edudescription;global $guarantee;global $email;
		global $blindcolor;global $fndmenu;global $arrmenuupd;global $menu; global $module; global $duedate;
	
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$sqlquery="select * from `tbemppersinfa` where `empid` = '$empid'";
			$mysql=sql_query($sqlquery);
			$r=sql_fetch_array($mysql);
			if($r){
				save_History('`tbemppersinfh`','`tbemppersinfa`','empid',$empid);//pindahkan data lama ke history
				
				$sqlquery="UPDATE `tbemppersinfa` SET `empid`='$empid', `firstname`='$firstname', `midname`='$midname', ";
				$sqlquery.="`lastname`='$lastname', `birthday`='$datepicker', `hometown`='$hometown', `relid`='$relid', ";
				$sqlquery.="`genderid`='$genderid', `address1`='$address1', `address2`='$address2', `city1`='$city1', ";
				$sqlquery.="`province1`='$province1', `postcode1`='$postcode1', `city2`='$city2', `province2`='$province2', ";
				$sqlquery.="`postcode2`='$postcode2', `maritalid`='$maritalid', `burdofchild`='$burdofchild', ";
				$sqlquery.="`hometelp`='$hometelp', `homehp`='$homehp', `homefax`='$homefax', `weight`='$weight', `height`='$height', ";
				$sqlquery.="`blood`='$blood', `nationality`='$nationality', `ethnic`='$ethnic', `citizenid`='$citizenid', ";
				$sqlquery.="`drvlicenseid`='$drvlicenseid', `blindcolor`='$blindcolor', `updated`='$now', `username`='$keico_username', `duedate`='$duedate' ";
				$sqlquery.="WHERE `empid`='$empid'";
				
				createQuery();
			}else{
				$sqlquery="INSERT INTO `tbemppersinfa` (`empid`, `firstname`, `midname`, `lastname`, `birthday`, ";
				$sqlquery.="`hometown`, `relid`, `genderid`, `address1`, `address2`, `city1`, `province1`, `postcode1`, ";
				$sqlquery.="`city2`, `province2`, `postcode2`, `maritalid`, `burdofchild`, `hometelp`, ";
				$sqlquery.="`homehp`, `homefax`, `weight`, `height`, `blood`, `nationality`, `ethnic`, `citizenid`, ";
				$sqlquery.="`drvlicenseid`, `blindcolor`, `updated`, `username`, `duedate`) VALUES ('$empid', '$firstname', '$midname', ";
				$sqlquery.="'$lastname', '$datepicker', '$hometown', '$relid', '$genderid', '$address1', '$address2', ";
				$sqlquery.="'$city1', '$province1', '$postcode1', '$city2', '$province2', '$postcode2', '$maritalid', ";
				$sqlquery.="'$burdofchild', '$hometelp', '$homehp', '$homefax', '$weight', '$height', ";
				$sqlquery.="'$blood', '$nationality', '$ethnic', '$citizenid', '$drvlicenseid', '$blindcolor', '$now', ";
				$sqlquery.="'$keico_username', '$duedate')"; 
				
				createQuery();
			}
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
		}
		
		$hasil=sql_query($sqlquery);
		if ($hasil)  { 
			if(empty($msg)){
				Log_User($module, $menu, $keico_username, "Update", $empid);
				
				saveLog();
				
				$msg="Save process success..";
				echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemppersinfa.php&empid=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
	
	function createQuery(){
		global $keico_username;global $now;global $msg;global $empid;global $firstname;global $midname;global $lastname;
		global $datepicker;global $hometown;global $relid;global $genderid;global $address1;global $address2; global $city1;
		global $province1;global $postcode1;global $city2;global $province2;global $postcode2; global $foto;global $maritalid;
		global $numofchild;global $burdofchild;global $hometelp;global $homehp;global $homefax;global $weight;global $height;
		global $blood;global $nationality;global $ethnic;global $citizenid;global $drvlicenseid;global $hobby;global $eduid;
		global $edudescription;global $guarantee;global $email;global $blindcolor;global $logquery; global $duedate;
		
		$logquery="INSERT INTO `tbemppersinfa` (`empid`, `firstname`, `midname`, `lastname`, `birthday`,`hometown`, `relid`, ";
		$logquery.="`genderid`, `address1`, `address2`, `city1`, `province1`, `postcode1`, `city2`, `province2`, `postcode2`, ";
		$logquery.="`maritalid`, `burdofchild`, `hometelp`, `homehp`, `homefax`, `weight`, `height`, `blood`, ";
		$logquery.="`nationality`, `ethnic`, `citizenid`, `drvlicenseid`, `blindcolor`, `updated`, `username`, `duedate`) VALUES ('$empid', ";
		$logquery.="'$firstname', '$midname', '$lastname', '$datepicker', '$hometown', '$relid', '$genderid', '$address1', '$address2', ";
		$logquery.="'$city1', '$province1', '$postcode1', '$city2', '$province2', '$postcode2', '$maritalid', ";
		$logquery.="'$burdofchild', '$hometelp', '$homehp', '$homefax', '$weight', '$height', '$blood', '$nationality', '$ethnic', ";
		$logquery.="'$citizenid', '$drvlicenseid', '$blindcolor', '".date("Y-m-d H:i:s")."', '$keico_username', '$duedate')";
	}
	
	function saveLog(){
		global $logquery;
		
		sql_query($logquery);
	}
	
	if($blindcolor=="c"){$ya1="checked";$ya2="";}else{$ya1="";$ya2="checked";}
	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 20));}
?>
<html>
<head>
<title>Employee - Master Personal</title>
<?php echo $grabber; ?>
<script type="text/javascript" language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#duedate" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#duedate" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyadel(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want delete data ?")){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	function tanyasave(){
		if(confirm("Do yo want to save data ?")){
			return validate("#frmTable");
		}else{
			return false;
		}
		
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("citizenid").value;
		var c=document.getElementById("relid").value;
		var d=document.getElementById("genderid").value;
		var e=document.getElementById("address1").value;
		var f=document.getElementById("city1").value;
		var g=document.getElementById("province1").value;
		var h=document.getElementById("postcode1").value;
		var i=document.getElementById("blood").value;
		var j=document.getElementById("nationality").value;
		var k=document.getElementById("maritalid").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" ||  
		   d.replace(" ","")=="" || e.replace(" ","")=="" || f.replace(" ","")=="" ||
		   g.replace(" ","")=="" || h.replace(" ","")=="" || i.replace(" ","")=="" ||  
		   j.replace(" ","")=="" || k.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
	
	function data_copy(){
		if(document.frmTable.copy[0].checked){
			document.frmTable.address2.value=document.frmTable.address1.value;
			document.frmTable.city2.value=document.frmTable.city1.value;
			document.frmTable.province2.value=document.frmTable.province1.value;
			document.frmTable.postcode2.value=document.frmTable.postcode1.value;
		}else{
			document.frmTable.address2.value="";
			document.frmTable.city2.value="";
			document.frmTable.province2.value="";
			document.frmTable.postcode2.value="";
		}
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Personal Information</div>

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

<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemppersinfa.php&action=change" enctype="multipart/form-data">
  <div style="left:870px; position:absolute; margin-left:40px;">
  <table width="120" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC; text-align:center"><strong>Picture</strong></td>
  </tr>
  <tr>
    <td style="padding:0" align="center" height="135"><img src="function_file/function_setimage.php?action=employee&id=<?php echo $empid;?>" alt="Images Employee" width="100" height="125" style="border:#CCC 1px solid" /></td>
  </tr>
</table>
  </div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:10px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
                <tr>
                  <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
                </tr>
                <tr>
                  <td height="5" colspan="4"></td>
                </tr>
                <tr>
                  <td width="156" height="25"><strong>Employee ID</strong></td>
                  <td width="277" ><input name="empid" type="text" id="empid" onKeyPress="return NotSpace(event)" value="<?php echo $empid; ?>" size="34" readonly style="background:#FFF"/></td>
                  <td width="155"><strong>Citizen ID</strong>
                  <span style="vertical-align:top;color:#F00000">*</span></td>
                  <td><input val-title="citizenid" class="val-required" name="citizenid" type="text" id="citizenid" onKeyPress="return NotSpace(event)" value="<?php echo $citizenid; ?>" size="34"/></td>
                </tr>
				
                <tr>
                  <td height="25"><strong>First Name</strong></td>
                  <td><input name="firstname" type="text" id="firstname" onKeyPress="return StringOnly(event)" value="<?php echo $firstname; ?>" size="34" readonly style="background:#FFF"/></td>
                  <td><strong>Due Date</strong></td>
                  <td><input name="duedate" type="text" id="duedate" onFocus="this.select();" onKeypress="return DateValue(event)" value="<?php echo $duedate;?>"/><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('duedate').focus();" align="top"></td>
                </tr>
                <tr>
                  <td width="156" height="25"><strong>Mid Name</strong></td>
                  <td><input name="midname" type="text" onKeyPress="return StringOnly(event)" value="<?php echo $midname; ?>" size="34" readonly style="background:#FFF"/></td>
                  <td>&nbsp;</td>
                  <td valign="top">&nbsp;</td>
                </tr>
                <tr>
                  <td height="25"><strong>Last Name</strong></td>
                  <td><input name="lastname" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $lastname; ?>" size="34" readonly style="background:#FFF"/></td>
                  <td class="asADS">&nbsp;</td>
                  <td width="236">&nbsp;</td>
                </tr>
                <tr>
                  <td height="15" colspan="4"></td>
                </tr>
                <tr>
                  <td colspan="4"> <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
                    <tr>
                      <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Personal Information 1</td>
                    </tr>
                    <tr>
                      <td height="5" colspan="4"></td>
                    </tr>
                    <tr>
                      <td width="150" height="27" style="padding-left: 5px;"><strong>Home Town</strong></td>
                      <td width="286"><input name="hometown" type="text" onKeyPress="return StringNSpace(event)" value="<?php echo $hometown; ?>" size="34"/></td>
                      <td width="166" style="padding-left: 5px;"><strong>Religion</strong>
                        <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="238"><select name="relid" id="relid" val-title="relid" class="val-required">
                        <option value=""></option>
                        <?php
				  	$arrrel=array(1=>"1,Islam","2,Kristen","3,Khatolik","4,Hindu","5,Budha");
					for ($i=1;$i<=count($arrrel);$i++){
						$ya=(strtolower($arrrel[$i])==strtolower($relid))?"selected":"";
						$arrrel_e=explode(",",$arrrel[$i]);
						$arrrel_name=$arrrel_e[1];
						echo "<option value='".$arrrel[$i]."' $ya> ".$arrrel_name."</option>";
					}
				  ?>
                      </select></td>
                    </tr>
                    <tr>
                      <td height="27" style="padding-left: 5px;"><strong>Birthday</strong></td>
                      <td width="286">
                      <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
                      <!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
                      </td>
                      <td width="166" style="padding-left: 5px;"><strong>Gender</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td><select name="genderid" id="genderid" val-title="genderid" class="val-required">
                        <option value=""></option>
                        <?php
				  	$arrgen=array(1=>"1,Male","2,Female");
					for ($i=1;$i<=count($arrgen);$i++){
						$ya=(strtolower($arrgen[$i])==strtolower($genderid))?"selected":"";
						$arrgen_e=explode(",",$arrgen[$i]);
						$arrgen_name=$arrgen_e[1];
						echo "<option value='".$arrgen[$i]."' $ya> ".$arrgen_name."</option>";
					}
				  ?>
                      </select></td>
                    </tr>
                    <tr>
                      <td height="25" colspan="4"></td>
                    </tr>
                    <tr>
                      <td height="27" valign="top" style="padding-left: 5px;"><strong>Permanent Address</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td height="27" colspan="5">
                        <textarea val-title="address1" class="val-required" name="address1" id="address1" cols="25" style="width:97%; resize: none; height: 75px;" onKeyPress="return NotCharSpecial(event)"><?php echo $address1; ?></textarea></td>
                    </tr>
                    <tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>City</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286"><input val-title="city1" class="val-required" type="text" name="city1" id="city1" value="<?php echo $city1; ?>" onKeyPress="return StringNSpace(event)"/></td>
                      <td width="166" style="padding-left: 5px;">&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
                    <tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Province</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286"><input val-title="province1 " class="val-required" type="text" name="province1" id="province1" value="<?php echo $province1; ?>" onKeyPress="return StringNSpace(event)"/></td>
                      <td width="166" style="padding-left: 5px;">&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
                    <tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td width="286"><input val-title="postcode1" class="val-required" type="text" name="postcode1" id="postcode1" value="<?php echo $postcode1; ?>" maxlength="5" onKeyPress="return NumberOnly(event)"/></td>
                      <td>&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
                    <tr>
                      <td height="35"></td>		
                      <td height="25" colspan="3">
                      <input type="radio" name="copy" value="yes" onClick="data_copy()";>Same as above
                      &nbsp; &nbsp;
                      <input type="radio" name="copy" value="no" onClick="data_copy()";>Not Same
                      </td>  				
                    </tr>                    
                    <tr>
                      <td height="27" valign="top" style="padding-left: 5px;"><strong>Current Address</strong></td>
                      <td height="27" colspan="3"><textarea name="address2" id="address2" cols="25" rows="5" style="width:97%; resize: none; height: 75px;" onKeyPress="return NotCharSpecial(event)"><?php echo $address2; ?></textarea></td>
                    </tr>
                    <tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>City</strong></td>
                      <td width="286"><input type="text" name="city2" value="<?php echo $city2; ?>" onKeyPress="return StringNSpace(event)"/></td>
                      <td width="166" style="padding-left: 5px;">&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
                    <tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Province</strong></td>
                      <td width="286"><input type="text" name="province2" value="<?php echo $province2; ?>" onKeyPress="return StringNSpace(event)"/></td>
                      <td width="166" style="padding-left: 5px;">&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
                    <tr>
                      <td height="27" style="padding-left: 5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Post Code</strong></td>
                      <td><input type="text" name="postcode2" value="<?php echo $postcode2; ?>" maxlength="5" onKeyPress="return NumberOnly(event)"/></td>
                      <td width="166" style="padding-left: 5px;">&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
                    <tr>
                      <td height="5" colspan="4"></td>
                    </tr>
                  </table>
                  </td>
                </tr>
                <tr>
                  <td height="5" colspan="4"></td>
                </tr>
                <tr>
                  <td colspan="4"> <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
                    <tr>
                      <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Personal Information 2</td>
                    </tr>
                    <tr>
                      <td height="5" colspan="4"></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Home Telp</strong></td>
                      <td width="292"><input type="text" name="hometelp" value="<?php echo $hometelp; ?>" onKeyPress="return NumberOnly(event)"/></td>
                      <td width="157" style="padding-left: 5px;"><strong>Ethnic</strong></td>
                      <td width="242"><input type="text" name="ethnic" value="<?php echo $ethnic; ?>" onKeyPress="return StringNSpace(event)"/></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Home Hp</strong></td>
                      <td><input type="text" name="homehp" value="<?php echo $homehp; ?>" onKeyPress="return NumberOnly(event)"/></td>
                      <td style="padding-left: 5px;"><strong>Drive License</strong></td>
                      <td><select name="drvlicenseid">
                        <option value=""></option>
                        <?php
				  	$arrdrive=array(1=>"-","A","B1","B2","C");
					for ($i=1;$i<=count($arrdrive);$i++){
						$ya=(strtolower($arrdrive[$i])==strtolower($drvlicenseid))?"selected":"";
						echo "<option value='".$arrdrive[$i]."' $ya>".$arrdrive[$i]."</option>";
					}
				  ?>
                      </select></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Home Fax</strong></td>
                      <td><input type="text" name="homefax" value="<?php echo $homefax; ?>" onKeyPress="return NumberOnly(event)"/></td>
                      <td width="157" style="padding-left: 5px;"><strong>Marital Status</strong>
                        <span style="vertical-align:top;color:#F00000">*</span></td>
						<td width="242"><select val-title="maritalid" class="val-required" name="maritalid" id="maritalid">
                        <option value=""></option>
                        <?php
							$arrmarit=array(1=>"1,Single","2,Married");
							for ($i=1;$i<=count($arrmarit);$i++){
								$ya=(strtolower($arrmarit[$i])==strtolower($maritalid))?"selected":"";
								$arrmarit_e=explode(",",$arrmarit[$i]);
								$arrmarit_name=$arrmarit_e[1];
								echo "<option value='".$arrmarit[$i]."' $ya>".$arrmarit_name."</option>";
							}
						?>
                      </select><div style="display:none;"> Tax Status Connected </div></td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Weight </strong></td>
                      <td><input name="weight" type="text" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $weight; ?>" size="5" maxlength="3"/>
                        kg </td>
                      <td width="157" style="padding-left: 5px;"><strong>Number Of Children </strong></td>
                      <td width="242"><input name="numofchild" type="text" style="text-align:center" value="<?php echo $numofchild; ?>" size="5" maxlength="2" readonly /> &nbsp; <div style="display:none;">(Auto filled from family data)</div</td>
                    </tr>
                     <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Height</strong></td>
                      <td><input name="height" type="text" style="text-align:right" onKeyPress="return NumberOnly(event)" value="<?php echo $height; ?>" size="5" maxlength="3"/>
                        cm</td>
                      <td width="157" style="padding-left: 5px; display:none;"><strong>Burd Of Child </strong></td>
                      <td width="242"><input name="burdofchild" type="hidden" style="text-align:center" onKeyPress="return NumberOnly(event)" value="<?php echo $burdofchild; ?>" size="5" maxlength="2"/></td>
                    </tr>
                     <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Blood</strong>
                        <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td><select val-title="blood" class="val-required" name="blood" id="blood">
                        <option value=""></option>
                        <?php
				  	$arrblood=array(1=>"-","A","B","AB","O");
					for ($i=1;$i<=count($arrblood);$i++){
						$ya=(strtolower($arrblood[$i])==strtolower($blood))?"selected":"";
						echo "<option value='".$arrblood[$i]."' $ya>".$arrblood[$i]."</option>";
					}
				  ?>
                      </select></td>
                      <td width="157" style="padding-left: 5px;"><strong>Color Blindness</strong></td>
                      <td width="242">
                        <input type="radio" name="blindcolor" id="blindcolor" value="c" <?php echo $ya1;?>>
  &nbsp;&nbsp;&nbsp;Yes&nbsp;&nbsp;
  <input type="radio" name="blindcolor" id="blindcolor" value="u" <?php echo $ya2;?>>
  &nbsp;&nbsp;&nbsp;No</td>
                    </tr>
                    <tr>
                      <td width="149" height="27" style="padding-left: 5px;"><strong>Nationality</strong>
                      <span style="vertical-align:top;color:#F00000">*</span></td>
                      <td><input val-title="nationality" class="val-required" type="text" name="nationality" id="nationality" value="<?php echo $nationality; ?>" onKeyPress="return StringNSpace(event)"/></td>
                      <td width="157" style="padding-left: 5px;">&nbsp;</td>
                      <td height="27">&nbsp;</td>
                    </tr>
                    <tr>
                      <td height="5" colspan="4"></td>
                    </tr>
                  </table>
                  </td>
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
          <td height="5"></td>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="button" name="reload" value="Reload" class="button_other" onClick="window.location='<?php echo $uri; ?>?menu=tbemppersinfa.php'">
            <span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
      </table>
    </div>
</form>
<script>$$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});</script>				 
</body>
</html>
