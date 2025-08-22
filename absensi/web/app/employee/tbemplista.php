<?php
// echo "masuk";
	// exit;
	include "function_file/function_getsys.php";
	
	require "function_file/function_paging.php";
	
	require "function_file/function_connect_db_klola.php";
	
	
	
	
	$valuemenu="tbemplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Employee";
	$menu="Master Employee";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	//echo $companyids; 
	$maxdata=readMax();
	// echo "40 =>".getMyCookies("companyselect_".getMyCookies('keico_username'))."<br/>";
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
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php");
		exit;
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		$emp_status=getMyCookies("emp_status");
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	
	
	if(!empty($_GET["order"])){
		$emp_status=getMyCookies("emp_status");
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
	
	if(isset($_POST['emp_status'])){
		$emp_status=$_POST['emp_status'];
		setMyCookies("emp_status",$_POST['emp_status']);
	}
		
	if($_GET["action"]=="add"){	
		$query="SELECT * FROM `tbempinfa` WHERE LEFT(`empstsid`, 1) <> '3'";
		$query_sql="SELECT * FROM [tbempinfa] WHERE LEFT([empstsid], 1) <> '3'";		
		$mysql=sql_query($query, $query_sql);
		$num=sql_num_rows($mysql);
		
		if(($num + 1) > $maxdata):
			echo "<script language='javascript'>alert('Reject by system. Employee data has reached the maximum.');</script>";
		else:	
			clearCOOKIES();
			
			echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php'</script>";
		endif;
	}else if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["empid".$i];
				
				if($_POST["chk".$i] == "on"){					
					save_History('`tbempinfh`','`tbempinfa`','empid',$id);
					
					$query="SELECT * FROM `tbempinfa` WHERE `empid`='$id'";
					$query2="SELECT * FROM [tbempinfa] WHERE [empid]='$id'";
					$mysql=sql_query($query, $query2);
					$r=sql_fetch_array($mysql);
					
					$hasil=sql_query("delete from `tbempinfa` where `empid`='$id'");
					if ($hasil){ 
						$yes++;
						
						save_History('`tbemppersinfh`','`tbemppersinfa`','empid',$id);
						$hasil=sql_query("delete from `tbemppersinfa` where `empid`='$id'");
						if (!$hasil){ 
							Log_User($module, $menu, $keico_username, "Delete", $id);	
						}else{
							Log_User($module, $menu, $keico_username, "Delete", "Master Employee AND Master Personal", $id);	
						}
						
						@unlink($r["imagedir"]);
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
		if(strtolower($_GET["action"]) != "selected" and strtolower($_GET["action"]) != "findemp"){	
			/*if(strtolower(connectklola(1,"emp")) != "connected"){
				echo "<script>;alert('Please Check Connection to Database Klola');</script>";
				echo "Please Check Connection to Database Klola";exit;
			}*/
		}
		
	}
	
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
</script>
</head>

<body>
<div style="width:92%; line-height:20px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:8px;">Employee Master Data List</div>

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
	
	if(isset($_GET['selected'])){
		$emp_status=$_POST['emp_status'];
	}
?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&page=1&selected=change">
	<br/>
	<select onChange="submit()" name="emp_status">
		<option value="1,Active" <?php if($emp_status=="1,Active"){echo "selected='selected'";}?>>Active</option>
		<option value="3,Not Active" <?php if($emp_status=="3,Not Active"){echo "selected='selected'";}?>>Not Active</option>
		<option value="*" <?php if($emp_status=="*"){echo "selected='selected'";}?>>*</option>
	</select>
	<?php
	
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$company2=Cek_Access_ListComp("[tbempinfa].[companyid]",$keico_username);
	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$division2=Cek_Access_ListDiv("[tbempinfa].[divisionid]",$keico_username);
	
	//$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	//$dept2=Cek_Access_ListDept("[tbempinfa].[deptid]",$keico_username);
	
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$title2=Cek_Access_ListTitle("[tbempinfa].[titleid]",$keico_username);
	
	//$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	//$pos2=Cek_Access_ListPos("[tbempinfa].[positionid]");

	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa`";
	
	$FROM2="[dbo].[tbempinfa]";	
	
	$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
	
	$SQLNAME2="RTRIM(RTRIM([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname]) + ' ' + [tbempinfa].[lastname])";
	
	$WHERE = "(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
	$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
	$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
	$WHERE.="`tbempinfa`.`userid` LIKE '%$tfind%' OR ";
	$WHERE.="`tbempinfa`.`cardid` LIKE '%$tfind%' OR ";
	$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
	
	
	
	/*if (($viewallemployee == "c" && $viewnotcomplete == "c") || (strtolower($grpcompaccessa) == "admin")){
	  	$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
		
		$WHERE2="([tbempinfa].[empid] LIKE '%$tfind%' OR ".$SQLNAME2." LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[divisionid] LIKE '%$tfind%' OR [tbempinfa].[deptid] LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[titleid] LIKE '%$tfind%' OR [tbempinfa].[positionid] LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[companyid] LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";

		$WHERE2="([tbempinfa].[companyid]='' OR [tbempinfa].[divisionid]='' OR [tbempinfa].[deptid]='' ";
		$WHERE2.="OR [tbempinfa].[positionid]<>'' OR [tbempinfa].[titleid]='' OR ((".$company2.") AND (";
		$WHERE2.=$division.") AND (".$dept2.") AND (".$pos2."))) AND ";
		$WHERE2="([tbempinfa].[empid] LIKE '%$tfind%' OR ".$SQLNAME2." LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[divisionid] LIKE '%$tfind%' OR [tbempinfa].[deptid] LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[titleid] LIKE '%$tfind%' OR [tbempinfa].[positionid] LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[companyid] LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){
		$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";

		$WHERE2="([tbempinfa].[companyid]='' OR [tbempinfa].[divisionid]='' OR [tbempinfa].[deptid]='' ";
		$WHERE2.="OR [tbempinfa].[positionid]<>'' OR [tbempinfa].[titleid]='' OR ((".$company2.") AND (";
		$WHERE2.=$division.") AND (".$dept2.") AND (".$pos2."))) AND ";
		$WHERE2="([tbempinfa].[empid] LIKE '%$tfind%' OR ".$SQLNAME2." LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[divisionid] LIKE '%$tfind%' OR [tbempinfa].[deptid] LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[titleid] LIKE '%$tfind%' OR [tbempinfa].[positionid] LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[companyid] LIKE '%$tfind%')";
	}else{
		$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$pos."))) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
		
		$WHERE2="(((".$company2.") AND (".$division2.") AND (".$dept2.") AND (".$pos2."))) ";
		$WHERE2.="AND ([tbempinfa].[empid] LIKE '%$tfind%' OR ".$SQLNAME2." LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[divisionid] LIKE '%$tfind%' OR [tbempinfa].[deptid] LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[titleid] LIKE '%$tfind%' OR [tbempinfa].[positionid] LIKE '%$tfind%' OR ";
		$WHERE2.="[tbempinfa].[companyid] LIKE '%$tfind%')";
	}
	*/
	if(empty($order)){
		$order="`tbempinfa`.`firstname`";
		$order2="[tbempinfa].[firstname]";
		$sort="ASC";
	}else{
		
		switch ($order){
		
			case "fullname":
				$order="`tbempinfa`.`firstname`";
				$order2="[tbempinfa].[firstname]";
				$sort=$sort;
				break;
				
			case "empid" :
				$order="`tbempinfa`.`empid`";
				$order2="[tbempinfa].[empid]";
				$sort=$sort;
				break;
				
			case "positionid" :
				$order="`tbempinfa`.`positionid`";
				$order2="[tbempinfa].[positionid]";
				$sort=$sort;
				break;

			case "division" :
				$order="`tbempinfa`.`divisionid`";
				$order2="[tbempinfa].[divisionid]";
				$sort=$sort;
				break;
				
			case "dept" :
				$order="`tbempinfa`.`deptid`";
				$order2="[tbempinfa].[deptid]";
				$sort=$sort;
				break;
				
			case "companyid":
				$order="`tbempinfa`.`companyid`";
				$order2="[tbempinfa].[companyid]";
				$sort=$sort;
				break;
			
		}
		
		
	}

	//$WHERE.=" and `empstsid` <>'3,Not Active'";
	
	if($emp_status<>"" ){
		if($emp_status<>"*"){
			$WHERE.=" and (`empstsid` ='".$emp_status."')";
		}else{
			// clearMyCookies("emp_status");
		}
	}else{
		$WHERE.=" and (`empstsid` ='1,Active')";
		clearMyCookies("emp_status");
	}
	
	$WHERE2.=" and [empstsid] <>'3,Not Active'";

  	$query="select `empid`, CASE WHEN(`userid`='') THEN '0' else `userid` END AS `userid`, CASE WHEN(`cardid`='' or `cardid` is null) THEN '0' ELSE `cardid` END AS `cardid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) ";
	$query.="As `fullname`, CASE WHEN `tbempinfa`.`positionid` = 'CEO,Director' THEN '--All Branch--' ELSE `divisionid` END AS `division`, `deptid`,  `shiftid`, `empstsid`, (`k_spv`) AS `BM Number`,`vipcard`, `insurance2` from ".$FROM." where ".$WHERE;
	
	$query2="select [empid], RTRIM(RTRIM([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname]) + ' ' + [tbempinfa].[lastname]) ";
	$query2.="As [fullname], [positionid], CASE WHEN [tbempinfa].[positionid] = 'CEO,Director' THEN '--All Branch--' ELSE [divisionid] END AS [division],CASE WHEN [tbempinfa].[positionid] = 'CEO,Director' THEN '--All Branch--' ELSE [deptid] END AS [dept],  [shiftid] from ".$FROM2." where ".$WHERE2;
	
	

	$listview=new listview();
	$listview->query($query,$query2);
	$listview->keylist("empid");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort,$order2 . " " . $sort);
	// $listview->captionlist("employee id, User Id,Card Id,  full name, position, division, department, Shift");
	$listview->captionlist("employee id, User Id,Card Id,  full name,  division, deptid, Shift, Status, BM Number, VIPCard, Building");
	$listview->print_list();
?>
</form>
</body>
</html>