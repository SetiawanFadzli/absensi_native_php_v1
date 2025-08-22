<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */

    include "function_file/function_getsys.php";

	getSystem();

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu="tbtlistdepta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Organization";
	$menu="Department";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:{$uri}?menu=tbtlistdepta.php");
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
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtdepta.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("deptidatts", $_GET["id"]);
		setMyCookies("companyid", $_GET["companyid"]);
		setMyCookies("cabang", $_GET["dt"]);
		setMyCookies("deptname", $_GET["deptname"]);
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtdepta.php'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized == 1){
			$yes=0; $no=0;
			
			for($i=1; $i <= intval($_POST["num"]); $i++){
                $id=$_POST["deptid" . $i];
                $id2=$_POST["deptname" . $i];

                if($_POST["chk" . $i] == "on"){
                    $query="SELECT * FROM `tbempinfa` WHERE `deptid`='" . $id . "," . $id2 . "'";
                    $mysql=sql_query($query);
                    $num=sql_num_rows($mysql);
                    if($num == 0) {
                        $r=sql_query("DELETE FROM `tbtdepta` WHERE `deptid`='$id' AND `companyid`='$companyids'");

                        if ($r) {
                            $yes++;

                            Log_User($module, $menu, $keico_username, "Delete", $id);
                        } else {
                            $no++;

                            $msg .= " &bull; ID: <b>$id</b>, Query no respawn.<br />";
                        }
                    } else {
                        $no++;

                        $msg .= " &bull; ID: <b>$id</b>, The department is already in use in employee.<br />";
                    } // Cek company in employee
				}
			}

            if($yes > 0 || $no > 0){
                $msg="Yes : $yes<br />No : $no<br />";

                if($no > 0) $msg.="Details Process:<br />" . $msg;
            }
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
		clearMyCookies("deptidatts");
		clearMyCookies("cabang");
		clearMyCookies("deptname");
		clearMyCookies("companyid");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Organization -> Department</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Department List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbtlistdepta.php&page=1">
<?php
  	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";

	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
	
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				if ($icompany > 1) {$company=$company." OR ";}
				$company=$company." (`tbtdepta`.`companyid` LIKE '%".$data['sectionname']."%')";
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				if ($idivision > 1) {$division=$division." OR ";}
				$division=$division." (`tbtdepta`.`branchfrid` LIKE '%".$data['sectionname']."%')";
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				if ($idept > 1) {$dept=$dept." OR ";}
				$dept=$dept." (`tbtdepta`.`deptname` LIKE '%".$data['sectionname']."%')";
			} 
		}
	}
	
	$company=Cek_Access_ListComp("`tbtdepta`.`companyid`",$keico_username);
	// Pendifinisian variable pencarian	
	$FROM="`tbtdepta`";
	if($tfind<>""){	
	$WHERE="(`tbtdepta`.`deptid` like '%$tfind%' or `tbtdepta`.`deptname` like '%$tfind%' or `tbtdepta`.`branchfrid` ";
	$WHERE.="like '%$tfind%' or `tbtdepta`.`companyid` like '%$tfind%') and (`companyid` like '%$companyids%')";
	// akhir pendifinisian
	}else{
		$WHERE ="`companyid` like '%$companyids%'";
	}
	
  	$query="SELECT `deptid`, `deptname`, `branchfrid` FROM ".$FROM." WHERE ".$WHERE;

	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "deptid", "dt" => "branchfrid", "deptname" => "deptname"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("department id, department name, branch");
	$listview->print_list();

if($msg != ""){
?>
<style>
.close{
	position: absolute; 
	top: 18px; 
	left: 95%; 
	border-radius: 50%; 
	-moz-border-radius: 50%; 
	-webkit-border-radius: 50%; 
	-khtml-border-radius: 50%; 
	border: 1px solid #e3e3e3;
	padding: 2px 7px 3px; 
	font-size: 16px; 
	font-family: arial; 
	background: #e5e5e5; 
	color: #fff;	
}

.close:hover{
	background: #c3c3c3; 
	color: #fff;	
	cursor: pointer;
}

.boxErr{
	resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
}

.boxMark{
	display: block; 
	opacity: 0.75; 
	height: 100%; 
	width: 100%; 
	position: absolute; 
	top: 0; 
	left: 0; 
	background: #fff;
}

.boxDialog{
	display: block; 
	height: 350px; 
	width: 700px; 
	position: absolute; 
	top: 50px; 
	left: 20%; 
	background: #fff; 
	border: 2px double #e3e3e3; 
	box-shadow: 7px 7px 4px #888888;
	-moz-box-shadow: 7px 7px 4px #888888;
	-webkit-box-shadow: 7px 7px 4px #888888;
	-khtml-box-shadow: 7px 7px 4px #888888;
	border-radius: 10px; 
	-moz-border-radius: 10px; 
	-webkit-border-radius: 10px; 
	-khtml-border-radius: 10px; 
	padding: 5px 20px;
}
</style>
<div class="boxMark"></div>
<div class="boxDialog">
	<p style="font-size: 16px; font-family: helvetica; color: red;">Message System : </p>
    <div class="boxErr"><?php echo $msg; ?></div>
    <div class="close" style="">x</div>
</div>
<script>
$(document).ready(function(e) {
    $(".close, .boxMark").click(function(){
		closeMeDialog();
	});
});

function closeMeDialog(){
	$(".boxMark").fadeOut("slow");
	$(".boxDialog").fadeOut("slow");
}
</script>
<?php } ?>
</form>
</body>
</html>