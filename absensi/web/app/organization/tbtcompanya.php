<?php
	include "function_file/function_cookies.php";
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistcompanya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Organization";
	$menu="Company";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlistcompanya.php");exit();}
	$comp_id=$_GET['comp'];
	if(empty($comp_id))$comp_id=getMyCookies("companyidatts");
	$companyid=$comp_id;	
	
	$query_cek="select * from `tbtcompanyidsetting` where '$now' between `datefr` and `datetl`  order by datefr desc ";
	$exec_cek=sql_query($query_cek);
	$ono=sql_fetch_array($exec_cek);
	if($ono){
		if(strtolower($ono['type'])=='manual'){
			$read="";
		}else {
			$read="ReadOnly";
		}
	}else {
		$read="";
	}
	 
	if($_POST["save"] || $_GET['action']=='change') {
		$comp_id=$_POST['comp_id'];
		$npwp=$_POST['npwp'];
		
		$levels=$_POST['levels'];
		
		$companyname=$_POST['companyname'];
		$address1=$_POST['address1'];
		$address2=$_POST['address2'];
		$city=$_POST['city'];
		$citycode=$_POST['citycode'];
		$postcode=$_POST['postcode'];
		$province=$_POST['province'];
		$fax=$_POST['fax'];
		$telp=$_POST['telp'];
		$homepage=$_POST['homepage'];
		$email=$_POST['email'];
		$country=$_POST['country'];
		$countrycode=$_POST['countrycode'];
		$rpthide=/*$_POST['rpthide']*/"1, No";		
		$imgWidth=$_POST['w'];
		$imgHeight=$_POST['h'];
		$imgBorder=$_POST['border'];	
		$imgTop=$_POST['t'];
		$imgLeft=$_POST['l'];
		$imgTop2=$_POST['t2'];
		$imgLeft2=$_POST['l2'];		
		$keyname=$_POST['keyname'];
		if(empty($comp_id)){
			$query="select * from `tbtcompanyidsetting` where '$now' between `datefr` and `datetl` order by datefr desc limit 1";
			
			$exec_cek=sql_query($query);
			$ketemu=sql_fetch_array($exec_cek);
			if($ketemu){
				if(strtolower($ketemu['type'])=='auto'){
					if(strtolower($ketemu['based'])=='auto increment'){
						$length=strlen(trim($ketemu['desc']));
						$query_select="select count(companyid) as total from `tbtcompanya` where length(companyid)='$length'";
						//echo $query_select."</br>";
						$query_cek=sql_query($query_select);
						$find=sql_fetch_array($query_cek);
							if($find['total'] > 0){
								$nomor=$find['total'] + 1;
							}else {
								$nomor=1;
							}
						$id=sprintf("%0".$length."d",$nomor);
					}else {
						$desc=$ketemu['desc'];
						$query_select = "selec count(companyid) as total from `tbtcompanya` order by `companyid` DESC limit 1";
						$query_cek=sql_query($query_select);
						$d_cek=sql_fetch_array($query_cek);
						$total=$d_cek['total'] + 1;
						$id=$desc.$total;
						
					}
					$companyid=$id;
					
				}else {
					$companyid=$_POST['companyid'];
				}
			}else {
				$companyid=$_POST['companyid'];
			}
		}else {
			$companyid=$_POST['companyid'];
		}
		if($_POST['save']){
			
			save();
		}
	}
	if(!empty($comp_id)){		
		$sqlquery="SELECT * FROM `tbtcompanya` WHERE `companyid`='$comp_id'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$companyid=$data['companyid'];
			$npwp=$data['npwp'];
			$levels=$data['levels'];
			$companyname=$data['companyname'];
			$keyname=$data['companyname'];
			$address1=$data['address1'];
			$address2=$data['address2'];
			$city=$data['city'];
			$citycode=$data['citycode'];
			$postcode=$data['postcode'];
			$province=$data['province'];
			$telp=$data['telp'];
			$fax=$data['fax'];
			$homepage=$data['homepage'];
			$email=$data['email'];
			$country=$data['country'];
			$countrycode=$data['countrycode'];
			$rpthide=$data['rpthide'];	
			$imgWidth=$data['imgWidth'];
			$imgHeight=$data['imgHeight'];
			$imgBorder=$data['imgBorder'];	
			$imgTop=$data['imgTop'];
			$imgLeft=$data['imgLeft'];
			$imgTop2=$data['imgTop2'];
			$imgLeft2=$data['imgLeft2'];	
		}		
	}	
	
	function save() {
		global $keico_username; global $now; global $msg; global $arrmenuupd; global $npwp; global $province; 
		global $companyname; global $address1; global $address2; global $city; global $citycode; global $menu; 
		global $postcode; global $telp; global $homepage; global $imgTop; global $country; global $companyid; 
		global $countrycode; global $file_name; global $arrmenuwrt; global $file_content; global $imgBorder;	
		global $num; global $query; global $uri; global $rpthide; global $fndmenu; global $email; global $fax; 
		global $imgWidth; global $imgHeight; global $imgLeft; global $imgTop2; global $imgLeft2; global $levels;
		global $keyname; global $module;
		
		$keyid=getMyCookies("companyidatts");
		$keyname=getMyCookies("companynameatts");
		
		$length_file_name= strlen($_POST['logoImg']) - 11;
		$file_name=substr($_POST['logoImg'],11,$length_file_name);
		$file_name_ex=explode(".",$file_name);
		$file_name=$file_name_ex[0];
		
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
		  
		$file_content="";
		$filesave=", ";
		$destination="image/logo/";
		$upload=0;
		
		if (!empty($file_name)){			
			$tempImg=$_POST["logoImg"];
			$new=$destination . $companyid . "." . filetype($tempImg);
			@rename($tempImg, $new);
			$upload=1;
			$temp=true;
		} else {
			$temp=true;	
			$query="SELECT * FROM `tbtcompanya` WHERE `companyid` = '" . getMyCookies("companyidatts") . "'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$new=$r["imagedir"];
		}
		
		if($temp):
			$file_content=$new;
		
			if ($keyid != ""){ 			
				if ($fndmenu > 0){
					if($arrmenuupd[$fndmenu]=="c") $authorized=1; else $authorized=0; 
				}else{
					$authorized=0;
				}
			
				if ($authorized == 1){
					if(strtolower($keyid) != strtolower($companyid)) {
						cekID($companyid);
						
						if($num > 0) {
							$msg="Save process fail.. Company ID has used by another company in list..";
							echo "<script language='javascript'>alert('Company ID has used by another company in list..');</script>";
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
				if ($fndmenu > 0){
					if($arrmenuwrt[$fndmenu]=="c") $authorized=1; else $authorized=0; 
				}else{
					$authorized=0;
				}
			
				if ($authorized == 1){
					cekID($companyid);
					
					if($num > 0) {
						echo "<script language='javascript'>alert('Company ID has used by another company in list..');</script>";
						$msg="Save process fail.. Company ID has used by another company in list..";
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
			if ($hasil){
				if(empty($msg)){
					if($aktif == 0){
						Log_User($module, $menu, $keico_username, "Add", $companyid);
					}else{
						Log_User($module, $menu, $keico_username, "Update", $keyid . " => " . $companyid);
						
						if(getMyCookies("companyselect_".getMyCookies('keico_username')) == $keyid . "," . $keyname){
							setMyCookies("companyselect_".getMyCookies('keico_username'), $companyid . "," . $companyname);
						
							echo "<script>top.frames['topFrame'].location.href = 'MainTop.php';</script>";
						}
						
						$query="update `tbseccompaccessa` set `sectionid` = '$companyid', `sectionname` = 
								'$companyname' where `sectionid` = '$keyid' and `sectionname` = '$keyname'";
						sql_query($query);
						
						$query="update `tbtannouncementa` set `company` = '" . $companyid . "," . $companyname . "' 
								where `company` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbtcutoffa` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbtstandardworka` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbequipment` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbtracategorya` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbtraplanemplista` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbtraquesanswa` set `companyid` = '" . $companyid . "," . $companyname . "' where 
								`companyid` = '$keyid,$keyname'";
						sql_query($query);
							
						$query="update `tbtrareqemplista` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbtrarequesta` set `companyid` = '" . $companyid . "," . $companyname . "' where 
								`companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbempinfa` set `companyid` = '" . $companyid . "," . $companyname . "' where 
								`companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbtdepta` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";
						sql_query($query);
						
						$query="update `tbtdivisiona` set `branchfrid` = '" . $companyid . "," . $companyname . "' 
								where `branchfrid` = '$keyid,$keyname'";
						sql_query($query);
												
						$query="update `tbtvisimisia` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";							
						sql_query($query);
						
						$query="update `tbttitlea` set `companyid` = '" . $companyid . "," . $companyname . "' 
								where `companyid` = '$keyid,$keyname'";
						sql_query($query);

                        $query="update `tbtpositiona` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        // Payroll Change
                        $query="update `tbpayallwpresenta` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayattda` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaybonusa` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaycompensationa` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayeca` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayeducalwa` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayexpatriata` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayfamilyalwa` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayglassesa` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaygradea` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayhospitala` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayhousealwa` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayjobalwa` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayleveltrka` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayloanorda` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayloantrka` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaylockprocessa` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaylongshift` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaymeala` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaymealdeducta` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaymealtransa` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaymedicala` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaymilka` set `companyid` = '" . $companyid . "," . $companyname . "' where
								`companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayothertranska` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayovertma` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaypremi` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayprocessa` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayrapela` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayreimbursea` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaypremi` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayretirea` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayservicealwa` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayshifta` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaytechnica` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaythra` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaytraininga` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaytransa` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaytransdeducta` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpayuniona` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);

                        $query="update `tbpaywovernightalwa` set `companyid` = '" . $companyid . "," . $companyname . "'
								where `companyid` = '$keyid,$keyname'";
                        sql_query($query);
					}
					
					
					
					// if($keyid != $companyid){
						
						Log_User("Update", "Change ID Company", $keyid . " To " . $companyid);
						
						$query="SELECT * FROM `tbtcompanya` WHERE `companyid` = '{$companyid}'";
						
						$mysql=sql_query($query);  
						$r=sql_fetch_array($mysql); 
						
						// if(!empty($r["imagedir"])):
							$types=explode(".", $r["imagedir"]);
							$type="." . $types[count($types)];
													
							// if(@file_exists($r["imagedir"]))
								// @rename($r["imagedir"], $destination . $companyid . $type);
							
							$query="UPDATE `tbempinfa` SET `imagedir` = '" . $destination . $companyid . $type . " WHERE
									`companyid` = '{$companyid}'";
							sql_query($query);  
						// endif;
					// }
					
					if($upload == 1){ 
						@unlink("image/" . $companyid . "_temp." . filetype($tempImg));
						@unlink("image/" . getMyCookies("keico_username") . "_temp." . filetype($tempImg));
					}
				
					echo "<script language='javascript'>
							alert('Save process success..'); 
							window.location='organization.php?menu=tbtlistcompanya.php';
						  </script>";
				}
			}else{
				if(empty($msg)){
					$msg="Save process fail.."; 
					echo "<script language='javascript'>alert('Save process fail..');</script>";
				}
			}
		else:
			$msg="Upload file fail.."; 
			echo "<script language='javascript'>alert('" . $msg . "');</script>";
		endif;
	}
	
	function insertROW(){
		global $keico_username; global $now; global $companyid; global $npwp; global $imgTop; global $levels; 
		global $companyname; global $address1; global $address2; global $city; global $citycode; global $menu; global $module;
		global $postcode; global $province; global $homepage; global $country; global $imgWidth; global $fax; 
		global $arrmenuupd; global $arrmenuwrt; global $query; global $imgHeight; global $telp; global $msg; 
		global $rpthide; global $countrycode; global $file_content; global $imgBorder; global $imgLeft; 
		global $imgTop2; global $imgLeft2; global $fndmenu; global $email; 
		
		$query="INSERT INTO `tbtcompanya` (`companyid`, `npwp`, `levels`, `companyname`, `address1`, `address2`, `city`, 
				`citycode`, `postcode`, `province`, `telp`, `fax`, `homepage`, `email`, `country`, `countrycode`, `imagedir`, 
				`rpthide`, `updated`, `username`, `imgWidth`, `imgHeight`, `imgBorder`, `imgTop`, `imgLeft`, `imgTop2`, 
				`imgLeft2`) VALUES ('$companyid', '$npwp', '$levels', '$companyname', '$address1', '$address2', '$city', 
				'$citycode', '$postcode', '$province', '$telp', '$fax', '$homepage', '$email', '$country', '$countrycode', 
				'$file_content', '$rpthide', '$now', '$keico_username', '$imgWidth', '$imgHeight', '$imgBorder', '$imgTop', 
				'$imgLeft', '$imgTop2', '$imgLeft2')";
	}
	
	function deleteROW($id){		
		$query="delete from `tbtcompanya` where `companyid` = '$id'";
		
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtcompanya` where `companyid` = '$id'";
		
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
	if(trim($imgWidth) == "") $imgWidth="150px";
	if(trim($imgHeight) == "") $imgHeight="100px";
	if(trim($imgLeft2) == "") $imgLeft2="60px";
	if(trim($imgTop2) == "") $imgTop2="35px";
?>
<!DOCTYPE html>
<html>
<head>
<title>Tabel -> Company</title>

<?php echo $grabber; ?>

<script type = "text/javascript" language="javascript">	
	function tanyadel(){
		var frm=document.forms["frmTable"];
		var companyid=frm.companyid.value.replace(" ","");
		if (companyid!=""){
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
			return validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		return validate("#frmTable");
	}
	
	function showUpload(){
		$("div#uploadImg").css("display", "block");
	}
	
	function hideUpload(){
		$("div#uploadImg").css("display", "none");
	}
	
	$(document).ready(function(){
		$(".iframe").colorbox({
			iframe:true, 
			fastIframe:false, 
			width:"480px", 
			height:"375px", 
			transition:"flat", 
			scrolling : true,
			fixed: true
		});
		
		$('#cboxClose').click(function(){
			jQuery('#cboxClose').click();
		});
	});

	function changeImg(){
		var w=$("input#w").val();
		var h=$("input#h").val();
		var border=$("input#border").val();
		var t=$("input#t").val();
		var l=$("input#l").val();
		var t2=$("input#t2").val();
		var l2=$("input#l2").val();
		
		$("img#img").css({width: w, height: h, borderRadius: border});
		$("div#markUpload").css({width: w, height: h});
		$("div#frameImg").css({width: w, height: h, borderRadius: border});
		$("img#imgUpload").css({top: (parseInt(t2.replace("px", "")) + 12), left: (parseInt(l2.replace("px", "")) + 12)});
	}
</script>	

<style>
	.content{
		background-color:#fff;
		width:80%;
		height:600px;
		margin:20px auto;
		padding:20px;
	}
	
	.preview_container{
		width:100px;
		height:100px;
		overflow:hidden;
		margin-bottom:5px;
	}
	
	.left{
		width:250px;
		float:left;
	}
	
	.right{
	
		float:right;
	}
	
	#markUpload{
		position: absolute; width: <?php echo $imgWidth; ?>; height: <?php echo $imgHeight; ?>; left: 0; top: 0; 
	}
	
	#imgUpload{
		position: absolute; left: <?php echo (intval(str_replace("px", "", $imgLeft2)) + 12); ?>; top: <?php echo (intval(str_replace("px", "", $imgTop2)) + 12); ?>; cursor: pointer;
	}
</style>
</head>

<body id="content">

<p class="title_top_content">Company</p>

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

<form id="frmTable" action="<?php echo $uri; ?>?menu=tbtcompanya.php&action=change" method="POST" enctype="multipart/form-data" name="frmTable">
<div id='container' style="margin-top:20px; margin-top:20px;">
    <table border="0" cellspacing="0" cellpadding="0" style="position: absolute; border: 2px solid #DEDEDE; float: left; margin-left: 867px; padding: 10px;">
        <tr>
            <td>
                <img id="img" src="function_file/function_setimage.php?action=company&id=<?php echo $companyid;?>" alt="Company Logo" width="<?php echo str_replace("px", "", $imgWidth); ?>" height="<?php echo str_replace("px", "", $imgHeight); ?>" style="border:#FFF 1px solid; border-radius: <?php echo $imgBorder; ?>" title="  Company Logo  " longdesc="image/default.jpg" onMouseOver="showUpload();" /><div id="uploadImg" class="iframe" style="display: none;" onMouseOut="hideUpload();" href="other.php?menu=upload_image.php&title=company&id=<?php echo $companyid; ?>"><div id="markUpload"></div><img id="imgUpload" src="image/uploadImg.gif" width="35" height="35" style="" title="  Upload Image  " longdesc="image/uploadImg.gif" /></div>
            </td>
        </tr>
    </table>
  	<div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Company Information</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Company ID</strong>
          <span style="vertical-align:top;color:#F00000">*</span></td>
        <td width="289"><input name="companyid" type="text" val-title="Company ID" class="val-required" id="companyid" value="<?php echo $companyid; ?>" size="15" <?php echo $read;?>/>
        <input type="hidden" name="comp_id" id="comp_id" value="<?php echo $comp_id;?>">
		<input type="hidden" name="comp_id_setting" id="comp_id_setting" value="<?php echo $read;?>"/>
		</td>
        <td width="151"><strong>Company Status</strong>
        <span style="vertical-align:top;color:#F00000">*</span></td>
        <td width="258"><select name="levels" val-title="Company Status" class="val-required" id="levels">
          <option value="">===Select One===</option>
          <option value="1,Group" <?php if ($levels=="1,Group") { echo "selected"; } ?> >Group</option>
          <option value="2,Company" <?php if ($levels=="2,Company") { echo "selected"; } ?> >Company</option>
          <option value="3,Branch" <?php if ($levels=="3,Branch") { echo "selected"; } ?> >Branch</option>
          <option value="4,Outlet" <?php if ($levels=="4,Outlet") { echo "selected"; } ?> >Outlet</option>
        </select></td>
      </tr>
      <tr>
        <td height="27"><strong>Company Name</strong>
          <span style="vertical-align:top;color:#F00000">*</span></td>
        <td><input name="companyname" val-title="Company Name" class="val-required" id="companyname" type="text" value="<?php echo $companyname; ?>" size="35" />
        <input type="hidden" name="keyname" value="<?php echo $keyname;?>"></td>
        <td><strong>NPWP</strong>
        <span style="vertical-align:top;color:#F00000">*</span></td>
        <td>
        	<input name="npwp" type="text" val-title="NPWP" class="val-required" id="npwp" value="<?php echo $npwp; ?>" size="35" maxlength="50" />
            <input type="file" name="image" id="image" style="display: none;" />
          	<input type="text" name="logoImg" id="logoImg" style="display: none;" />
            <input type="text" name="w" id="w" style="display: none;" />
            <input type="text" name="h" id="h" style="display: none;" />
            <input type="text" name="border" id="border" style="display: none;" />
            <input type="text" name="t" id="t" style="display: none;" />
            <input type="text" name="l" id="l" style="display: none;" />
            <input type="text" name="t2" id="t2" style="display: none;" />
            <input type="text" name="l2" id="l2" style="display: none;" />
        </td>
      </tr>
      <tr>
        <td height="10" colspan="4"></td>
      </tr>
      <tr>
        <td colspan="4"> <table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
        <tr>
          <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Address Information</td>
        </tr>
        <tr>
          <td height="10" colspan="4"></td>
        </tr>
        <tr>
          <td width="126" height="27" valign="top"><strong>Address</strong>
            <span style="vertical-align:top;color:#F00000">*</span></td>
          <td colspan="3"><textarea name="address1" val-title="Address" class="val-required" id="address1" style="width: 94%; height: 65px;"><?php echo $address1; ?></textarea></td>
          </tr>
        <tr>
          <td height="27"><strong>Country</strong>
            <span style="vertical-align:top;color:#F00000">*</span></td>
          <td width="285"><input type="text" name="country" val-title="Country" class="val-required" id="country" value="<?php echo $country; ?>" size="35" onKeyPress="return StringNSpace(event)" /></td>
          <td><strong>Country Code</strong>
            <span style="vertical-align:top;color:#F00000">*</span></td>
          <td width="253"><input type="text" name="countrycode" val-title="Country Code" class="val-required" value="<?php echo $countrycode; ?>" id="countrycode" size="8" /></td>
        </tr>
        <tr>
          <td height="27"><strong>City</strong>
            <span style="vertical-align:top;color:#F00000">*</span></td>
          <td><input name="city" type="text" id="city" val-title="City" class="val-required" value="<?php echo $city; ?>" onKeyPress="StringNSpace(event)" size="35"/></td>
          <td width="150"><strong>City Code</strong>
            <span style="vertical-align:top;color:#F00000">*</span></td>
          <td width="253"><input name="citycode" type="text" val-title="City Code" class="val-required" id="citycode" value="<?php echo $citycode; ?>" size="8"/></td>
        </tr>
        <tr>
          <td height="27"><strong>Province</strong>
            <span style="vertical-align:top;color:#F00000">*</span></td>
          <td><input name="province" type="text" id="province" val-title="Province" class="val-required" value="<?php echo $province; ?>" onKeyPress="StringNSpace(event)" size="35"/></td>
          <td width="150"><strong>Post Code</strong>
            <span style="vertical-align:top;color:#F00000">*</span></td>
          <td><input name="postcode" type="text" id="postcode" val-title="Post Code" class="val-required" value="<?php echo $postcode; ?>" size="8"/></td>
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
        <td colspan="4"> <table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
        <tr>
          <td bgcolor="#F3F3F3" height="30" colspan="4" class="title_in_box2">Other Information</td>
        </tr>
        <tr>
          <td height="5" colspan="4"></td>
        </tr>
        <tr>
          <td width="126" height="27"><strong>Telp</strong></td>
          <td width="285"><input type="text" name="telp" value="<?php echo $telp; ?>"size="25" /></td>
          <td width="150"><strong>Homepage</strong></td>
          <td width="253"><input type="text" name="homepage" value="<?php echo $homepage; ?>" size="35" /></td>
          </tr>
        <tr>
          <td height="27"><strong>Fax</strong></td>
          <td><input type="text" name="fax" value="<?php echo $fax; ?>"size="25" /></td>
          <td><strong>Email</strong></td>
          <td><input type="text" name="email" val-title="Email" class="val-email" value="<?php echo $email; ?>" size="35" /></td>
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
    </table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
    	<td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
    	<td height="5" scope="row"></td>
      </tr>
      <tr>
    	<td>
            <input type="submit" name="save" value="Save" class="button_add" onClick="return tanyasave()">
            <input type="submit" name="reload" value="Reload" class="button_other">
            <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistcompanya.php'" class="button_delete">
            <span style="color:#F00000;font-weight:bold"><br /><br />&nbsp;&nbsp;&nbsp;* = Required</span>
    	</td>
      </tr>
      <tr>
    	<td height="5" scope="row"></td>
      </tr>
    </table>
</div>
</form>
</body>
</html>
