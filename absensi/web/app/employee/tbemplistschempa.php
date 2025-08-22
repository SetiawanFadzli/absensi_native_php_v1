<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbemplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Employee";
	$menu="Master Employee";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	//echo $companyids;
	
	$maxdata=readMax();
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	

	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistschempa.php");
		exit;
	}	
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if($_POST['save']){
		$num=$_POST['num'];
		$groupid=$_POST['groupid'];

		if($num<>0){
			for($t=1;$t<=$num;$t++){
				$emp=$_POST['empid'.$t];
				
				if($_POST['chkemp'.$t]=="on"){
					$S="UPDATE `tbempinfa` SET `groupid`='$groupid' WHERE `empid`='$emp'";
					sql_query($S);
				}
			}
			echo "<script language=\"javascript\">alert('Save process success..')</script>";
		}else{
			echo "<script language=\"javascript\">alert('No empid')</script>";
		}
		
	}else{
		$groupid=$_GET['id'];
	}
	
	if($_GET['action']=="change"){
		$dept=$_POST['dept'];
		$groupid=$_POST['groupid'];
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
		
	
	$tfind=getMyCookies("tfindcookies");
	
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Master Employee</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}

#listl{
	border: 1px solid #CCC;
	height: 50%;
	width: 700px;
	border-radius: 7px;
	box-shadow: 2px 1px 2px 2px #CCC;
	margin-bottom: 20px;
}
#scrl{
	overflow:scroll;
	height: 50%;
	width: 700px;
}
#listh{
	height: 39px;
    color: #FFF;
    width: 98.7%;
    border-radius: 7px 7px 0px 0px;
    text-align: right;
    padding-top: 1.5%;
    padding-right: 1.3%;
    background: transparent url("images/header.png") repeat scroll 0% 0%;
}
.fldh{
	background: transparent url("images/field.png") repeat scroll 0% 0%;
	height: 24px;
	color: #000;
	border-right: 1px solid #CCC;
	text-align: center;
	border-bottom: 1px solid #999;
}

.btnsave{
	min-width: 100px;
	background: transparent url("images/add2.png") repeat scroll 0% 0%;
	height: 28px;
	border: 1px solid #12658D;
	border-radius: 4px;
	color: #FFF;
	font-size: 13px;
	margin-left: 1%;
	padding: 0px 5px;
	margin-top:10px;
}
</style>
<script language="javascript">
function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}

function clickIMG(linkdirect){
	window.location=linkdirect;
}

function checkall(){
	j=parseInt(document.getElementById("num").value);
				
				for (i=1;i<=j;i++){
					document.getElementById("chk"+i).checked = true;
				}
			}

			function uncheckall(){
				j=parseInt(document.getElementById("num").value);
				
				for (i=1;i<=j;i++){
					document.getElementById("chk"+i).checked = false;
				}
			}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Master Data List</div>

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

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistschempa.php&action=change">
	<table>
		<Tr>
			<td>Department</td>
			<Td>:</td>
			<td>
				<select onChange="submit();" name="dept">
					<option></option>
					<?php
						$S="SELECT * FROM `tbtdepta`";
						$Q=sql_query($S);
						
						while($D=sql_fetch_array($Q)){
							if($dept==$D['deptid'].",".$D['deptname']){
								$ya="selected='selected'";
							}else{
								$ya="";
							}
					?>
							<option <?php echo $ya;?> value="<?php echo $D['deptid'].",".$D['deptname'];?>"><?php echo $D['deptname'];?></option>
					<?php
						}
					?>
				</select>
			</td>
		</tr>
	</table>
	<input type="hidden" name="groupid" value="<?php echo $groupid;?>"/>
    
	<div id="listl" style="width:96%; height:340px;">
    <div id="listh">
	<table border="0" cellpadding="1" cellspacing="0" style="width:101.3%; margin-top:1.6%;">
        <tr>
            <td class="fldh" width="60"><strong>Action</strong></td>
            <td class="fldh"  width="150"><strong>Employee ID</strong></td>
            <td class="fldh" width="290"><strong>Employee Name</strong></td>
            <td class="fldh" width="110"><strong>Group ID</strong></td>
        </tr>
    </table>

        </div>
		<div id="scrl" style="width:100%; height:230px;	">
		<table style="width:100%;" border="0">
		<?php
			$S="SELECT * FROM `tbempinfa`";
			if($dept<>""){
				$S.=" WHERE `deptid`='$dept'";
			}
			$Q=sql_query($S);
			
			WHILE($D=sql_fetch_array($Q)){
				$n++;
				$empid=$D['empid'];
				$fullname=$D['firstname']." ".$D['midname']." ".$D['lastname'];
				
				if(strtolower($groupid)==strtolower($D['groupid'])){
					$ya="checked='checked'";
				}else{
					$ya="";
				}
				
/*				if($n%2==0){
					$bgcolor="#ccc";
				}else{
					$bgcolor="#e0e0e9";
				}
*/		?>
			<tr bgcolor="<?php echo $bgcolor;?>">
				<td width="60" style="text-align:center;"><input type="checkbox" id="chk<?php echo $n;?>" <?php echo $ya;?> name="chkemp<?php echo $n;?>"/></td>
				<td  width="150">&nbsp;&nbsp; <input type="text" value="<?php echo $empid;?>" name = "empid<?php echo $n;?>" style = "border:none;" readonly></td>
				<td width="290">&nbsp;&nbsp;<?php echo $fullname;?></td>
				<td width="100">&nbsp;&nbsp;<?php echo $D['groupid'];?></td>
			</tr>
		<?php
			}
		?>
		<input type="hidden" name="num" id="num" value="<?php echo $n;?>"/>
	
	</table>
	
	</div>
	<input class="btnsave" type="submit" name="save" value="Save"/>
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				<a href="javascript:void();" onClick="checkall();">Check All</a>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a><p></p>
	</div>
	
	
</form>
	
</body>
</html>