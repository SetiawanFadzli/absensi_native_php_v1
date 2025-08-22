<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */
	include "function_file/function_cookies.php";
    include "function_file/function_getsys.php";

    getSystem();

    $companyids=getMyCookies("companyselect_" . getMyCookies('keico_username'));

    $valuemenu="tbtlistdivisiona.php";
    $fndmenu=intval(@array_search($valuemenu,$arrmenu));
    $module="Organization";
    $menu="Division";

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

        header("location:{$uri}?menu=tbtlistdivisiona.php");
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

        echo "<script language='javascript'>window.location='{$uri}?menu=tbtdivisiona.php'</script>";
    }else if($_GET["action"]=="edit"){
        setMyCookies("divisionidatts", $_GET["id"]);

        echo "<script language='javascript'>window.location='{$uri}?menu=tbtdivisiona.php'</script>";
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
                $id=$_POST["divisionid" . $i];
                $id2=$_POST["divisionname" . $i];

                if($_POST["chk".$i] == "on"){
                    $query="SELECT * FROM `tbempinfa` WHERE `divisionid`='" . $id . "," . $id2 . "'";
                    $mysql=sql_query($query);
                    $num=sql_num_rows($mysql);
                    if($num == 0) {
                        $query = "SELECT * FROM `tbtdepta` WHERE `branchfrid`='" . $id . "," . $id2 . "'";
                        $mysql = sql_query($query);
                        $num = sql_num_rows($mysql);
                        if ($num > 0) {
                            $no++;

                            $msg .= " &bull; ID: <b>$id</b>, The division is already in use in the department.<br />";
                        } else {
                            $r = sql_query("delete from `tbtdivisiona` where `divisionid`='$id'");
                            if ($r) {
                                $yes++;

                                Log_User($module, $menu, $keico_username, "Delete", $id);
                            } else {
                                $no++;

                                $$msg.=" &bull; ID: <b>$id</b>, Query no respawn.<br />";
                            }
                        } // Cek division in department
                    } else {
                        $no++;

                        $msg .= " &bull; ID: <b>$id</b>, The division is already in use in employee.<br />";
                    } // Cek division in employee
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
        clearMyCookies("divisionidatts");
        setMyCookies("pagecookies", "1");
        clearMyCookies("order");
        clearMyCookies("sort");
        clearMyCookies("tfindcookies");
    }
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Organization -> Division List</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Division List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbtlistdivisiona.php&page=1">
<?php
	$pecah_companyids=explode(",",$companyids);
	$companyids=$pecah_companyids[1];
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
				$company=$company." (`tbtdivisiona`.`branchfrid` LIKE '%".$data['sectionname']."%')";
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				if ($idivision > 1) {$division=$division." OR ";}
				$division=$division." (`tbtdivisiona`.`divisionname` LIKE '%".$data['sectionname']."%')";
			} 
		}
	}
	
	$company=Cek_Access_ListComp("`tbtdivisiona`.`branchfrid`",$keico_username);
	
	// Pendifinisian variable pencarian	
	$FROM="`tbtdivisiona`";
	if($tfind<>""){
		$WHERE="(`tbtdivisiona`.`divisionid` like '%$tfind%' or `tbtdivisiona`.`divisionname` like '%$tfind%' or `tbtdivisiona`.`branchfrid` ";
		$WHERE.="like '%$tfind%')";
	
		//if(!empty($WHERE))$WHERE.=" AND ";
		//$WHERE.=" (".$company.") AND (".$division.") ";
		$WHERE.= "AND  `tbtdivisiona`.`branchfrid` like '%$companyids%'";
	}else{
		$WHERE="`tbtdivisiona`.`branchfrid` like '%$companyids%'";
	}
	
	
  	$query="SELECT `divisionid`, `divisionname`, `branchfrid` FROM ".$FROM." WHERE ".$WHERE;
	
	//convert_query($query);
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("divisionid");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("division id, division name, branch");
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