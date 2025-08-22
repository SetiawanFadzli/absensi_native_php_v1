<?php
	include "function_file/function_getsys.php";

	getSystem();

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu="tbpaylistfunctiona.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
    $module="Payroll";
    $menu="Function Allowance";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistfunctiona.php");
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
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
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpayfunctiona.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("functiongrp", $_GET["id"]);
		setMyCookies("datefr", $_GET["datefr"]);
		setMyCookies("datetl", $_GET["datetl"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbpayfunctiona.php'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval($_POST["num"]);$i++){
				$id=$_POST["functiongrp".$i];
				$datefr = $_POST["datefr".$i];
				$datetl=$_POST["datetl".$i];
				
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("delete from `tbpayfunctionalwa` where `functiongrp`='$id' and `datefr`='$datefr' and `datetl`='$datetl'");
					
					if ($hasil){ 
						$yes++;

                        Log_User($module, $menu, $keico_username, "Delete", $id . "-" . $datefr . "-" . $datetl);
					}else{
						$no++;
					}
				}	
			}
			
			$page=1;
			if (empty($dat)){
				$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			}else{ $msg = $msg1;}
			
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){		
		clearMyCookies("functiongrp");
		clearMyCookies("datefr");
		clearMyCookies("datetl");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Function Allowance</title>

<?php echo $grabber; ?>

<script language="javascript">
function clickIMG(linkdirect){
	window.location=linkdirect;
}
</script>
</head>

<body>
<p class="title_top_content">Function Allowance</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistfunctiona.php&page=1">
<?php
	// Pendifinisian variable pencarian	
	$FROM="`tbpayfunctionalwa`";
	$WHERE="( `datefr` like '%$tfind%' or `datetl` like '%$tfind%' or ";
	$WHERE.="`strdesc` like '%$tfind%' or `functiongrp` like '%$tfind%') and ";
    $WHERE.="`companyid` = '$companyids'";
	// akhir pendifinisian
	
  	$query="select `functiongrp`, `strdesc`, `datefr`, `datetl` from ".$FROM." where ".$WHERE;
	
	if($order == "") $order="`strdesc` ASC, `datefr` DESC, `datetl`"; $sort="DESC";

	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "functiongrp", "datefr" => "datefr", "datetl" => "datetl"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Group Name, Description, Date From, Date Until");
	$listview->print_list(); 
?>
</form>
</body>
</html>