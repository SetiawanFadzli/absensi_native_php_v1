<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu=$menu;
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Employee";
	$menu="All Log Employee";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		$empid=getMyCookies("keico_empid");
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbemplogcontainera.php&empid={$empid}");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistloga.php");
		exit;
	}
	
	setMyCookies("pagetitle", $valuemenu);
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setMyCookies("pagecookies", $page);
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
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbemplogcontainera.php'</script>";
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
		$page=(intval($page) == 0)?1:$page;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Log Employee</title>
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Log Data List</div>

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

<form name="myFRM" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>?menu=tbemplistloga.php&page=1">
<?php
	$comp= explode(",",$companyids);
	$i=1;
	
	if (!empty($companyids)){
		$company="`tbempinfa`.`companyid` LIKE '%$comp[$i]%'";
		$company2="[tbempinfa].[companyid] LIKE '%$comp[$i]%'";
	}else{
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$company2=Cek_Access_ListComp("[tbempinfa].[companyid]",$keico_username);
	}
	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$division2=Cek_Access_ListDiv("[tbempinfa].[divisionid]",$keico_username);
	
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$dept2=Cek_Access_ListDept("[tbempinfa].[deptid]",$keico_username);
	
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$title2=Cek_Access_ListTitle("[tbempinfa].[titleid]",$keico_username);
	
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	$pos2=Cek_Access_ListPos("[tbempinfa].[positionid]");
	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa`";	
	$FROM2="[dbo].[tbempinfa]";
	
	$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
	$SQLNAME2="RTRIM(RTRIM([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname]) + ' ' + [tbempinfa].[lastname])";
	
	if (($viewallemployee == "c" && $viewnotcomplete == "c") || (strtolower($grpcompaccessa) == "admin")){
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
	$WHERE.="and `empstsid` <> '3,Not Active'";
	
	$WHERE2.=" and [empstsid] <>'3,Not Active'";
	if(empty($order)){
		$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
		
		$order2="RTRIM(RTRIM([tbempinfa].[firstname]+ ' ' + [tbempinfa].[midname])+ ' '+ [tbempinfa].[lastname])";
		$sort="ASC";
	}else{
		switch ($order){
			case "empid":
				$order = "`tbempinfa`.`empid`";
				$order2 = "[tbempinfa].[empid]";
				$sort=$sort;
				break;
			case "fullname":
				$order = "`tbempinfa`.`firstname`";
				$order2 = "[tbempinfa].[firstname]";
				$sort=$sort;
				break;
			case "positionid":
				$order = "`tbempinfa`.`positionid`";
				$order2 = "[tbempinfa].[positionid]";
				$sort=$sort;
				break;
			case "division":
				$order = "`tbempinfa`.`divisionid`";
				$order2 = "[tbempinfa].[divisionid]";
				$sort = $sort;
				break;
			case "dept":
				$order = "`tbempinfa`.`deptid`";
				$order2 = "[tbempinfa].[deptid]";
				$sort = $sort;
				break;
			case "companyid":
				$order = "`tbempinfa`.`companyid`";
				$order2 = "[tbempinfa].[companyid]";
				$sort = $sort;
				break;
		}
	}
	
	$property="style='background:#FFF; font-size:9px' readonly='readonly'";
	
  	$query="select `empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) ";
	$query.="As `fullname`, `positionid`, CASE WHEN `tbempinfa`.`positionid` = 'CEO,Director' THEN '--All Branch--' ELSE `divisionid` END AS `division`,CASE WHEN `tbempinfa`.`positionid` = 'CEO,Director' THEN '--All Branch--' ELSE `deptid` END AS `dept`,
	 		`companyid` from ".$FROM." where ".$WHERE;
	
	$query2="select [empid], RTRIM(RTRIM([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname]) + ' ' + [tbempinfa].[lastname]) ";
	$query2.="As [fullname], [positionid], CASE WHEN [tbempinfa].[positionid] = 'CEO,Director' THEN '--All Branch--' ELSE [divisionid] END AS [division],CASE WHEN [tbempinfa].[positionid] = 'CEO,Director' THEN '--All Branch--' ELSE [deptid] END AS [dept],  [companyid] from ".$FROM2." where ".$WHERE2;
	
	$listview=new listview();
	$listview->query($query,$query2);
	$listview->keylist("empid");
	$listview->actionlist(false, true, false);
	$listview->sortlist($order . " " . $sort,$order2 . " " . $sort);
	$listview->captionlist("employee id, full name, position, division, department, company");
	$listview->print_list();
?>
</form>
</body>
</html>