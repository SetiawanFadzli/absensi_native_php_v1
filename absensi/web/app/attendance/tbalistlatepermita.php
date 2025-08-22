<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */

    include "function_file/function_getsys.php";
	require "function_file/function_paging.php";

	getSystem();

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu="tbalistlatepermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Late Permit";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

    $keico_empid=getMyCookies("keico_empid");
    $fstatus=$_GET['ntf'];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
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
		
		header("location:".$uri."?menu=tbalatepermita.php");
	} else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbalatepermita.php");
	} else if($_GET["action"] == "delete") {
        clearCOOKIES();

        if($keico_username != "everyone") {
            if ($fndmenu > 0) {
                if ($arrmenudel[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
            } else {
                $authorized = 0;
            }
        } else {
            $keico_empid=getMyCookies("keico_empid");
            $query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor`='$keico_empid'";
            $r = sql_query($query);
            $num = sql_num_rows($r);
            if($num > 0) $authorized=1;
        }

        if ($authorized == 1){
            $yes=0; $fail=0; $msg="";

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter" . $i];
                $id2=$_POST["empid" . $i];

                if($_POST["chk".$i] == "on"){
                    if($keico_username != "everyone") {
                        $query="DELETE FROM `tbalatepermita` WHERE `noletter`='$id' AND `empid`='$id2'";

                        $r=sql_query($query);
                        if(!$r){
                            $msg.=" &bull; No: <b>$id</b>, Query no respawn.<br />";

                            $fail++;
                        } else {
                            $yes++;

                            Log_User($module, $menu, $keico_username, "Delete", $id . "-" . $id2);
                        }
                    } else {
                        $query="SELECT a.`noletter`, RTRIM(CONCAT(RTRIM(CONCAT(b.`firstname`, ' ', b.`midname`)) , ' ',
                                b.`lastname`)) AS `fullname` FROM `tbalatepermita` a INNER JOIN `tbempinfa` b ON a.`empid`
                                =b.`empid` WHERE a.`noletter`='$id' AND b.`supervisor`='$keico_empid'";

                        $mysql=sql_query($query);
                        $r=sql_fetch_array($mysql);
                        
						if($r){
                            $name=$r["fullname"];
                            $query="update `tbalatepermita` set `approved`='c', `notapproved`='u', `acc`='$name',
							    `date_acc`=NOW(), `updated`=NOW() where `noletter`='$id' AND `empid`='$id2'";

                            $r=sql_query($query);
                           
						   if(!$r){
                                $msg.=" &bull; No: <b>$id</b>, Query no respawn.<br />";

                                $fail++;
                            } else {
                                $yes++;

                                Log_User($module, $menu, $keico_empid, "Delete", $id . "-" . $id2);
                            }
                        } else {
                            $msg.=" &bull; No: <b>$id</b>, You don't have access to delete data.<br />";

                            $fail++;
                        }
                    }
                } // if $_POST["chk" . $i] == "on"
            } // for $i <= $_POST["num"]

            if($yes > 0 || $fail > 0){
                $msg="Yes : $yes<br />No : $fail<br />";

                if($fail > 0) $msg.="Details Process:<br />" . $msg;
            }
        } else {
            $msg="You don't have access to delete data..";
        }
    } else if($_GET["action"] == "approved" || $_GET["action"] == "rejected") {
        clearCOOKIES();
		
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];	

        $action=$_GET["action"];
        
		if($action == "approved"){
            $app="c"; $napp=" ";
        } else {
            $app=" "; $napp="c";
        }

        if($keico_username != "everyone") {// For Admin Super User
            if ($fndmenu > 0) {
                if ($arrmenuapp[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
            } else {
                if((strtolower($acesemp)=="admin") && (strtolower($acesmen)=="admin")){ //For Admin User
					$authorized=1;
				}else{
					$authorized=0;
				}
            }
        } else {// For User
            $authorized=0;
        }

        if ($authorized == 1){
            $yes=0; $fail=0; $msg="";

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid" . $i];

                if($_POST["chk".$i] == "on"){
                    if($keico_username != "everyone") {
                        $query="update `tbalatepermita` set `approved`='$app', `notapproved`='$napp', `acc`='$keico_username',
							    `date_acc`=NOW(), `updated`=NOW() where `noletter`='$id' AND `empid`='$id2'";

                        $r=sql_query($query);
                        if(!$r){
                            $msg.=" &bull; No: <b>$id</b>, Query no respawn.<br />";

                            $fail++;
                        } else {
                            $yes++;

                            Log_User($module, $menu, $keico_username, ucfirst($action), $id . "-" . $id2);
                        }
                    } else {
                        $query="SELECT a.`noletter`, RTRIM(CONCAT(RTRIM(CONCAT(b.`firstname`, ' ', b.`midname`)) , ' ',
                                b.`lastname`)) AS `fullname` FROM `tbalatepermita` a INNER JOIN `tbempinfa` b ON a.`empid`
                                =b.`empid` WHERE a.`noletter`='$id' AND b.`supervisor`='$keico_empid'";

                        $mysql=sql_query($query);
                        $r=sql_fetch_array($r);
                        if($r){
                            $name=$r["fullname"];
                            $query="update `tbalatepermita` set `approved`='$app', `notapproved`='$napp', `acc`='$name',
							    `date_acc`=NOW(), `updated`=NOW() where `noletter`='$id' AND `empid`='$id2'";

                            $r=sql_query($query);
                            if(!$r){
                                $msg.=" &bull; No: <b>$id</b>, Query no respawn.<br />";

                                $fail++;
                            } else {
                                $yes++;

                                Log_User($module, $menu, $keico_username, ucfirst($action), $id . "-" . $id2);
                            }
                        } else {
                            $msg.=" &bull; No: <b>$id</b>, You don't have access to $action data.<br />";

                            $fail++;
                        }
                    }
                } // if $_POST["chk" . $i] == "on"
            } // for $i <= $_POST["num"]

            if($yes > 0 || $fail > 0){
                $msg="Yes : $yes<br />No : $fail<br />";

                if($fail > 0) $msg.="Details Process:<br />" . $msg;
            }
        } else {
            $msg="You don't have access to $action data..";
        }
    } else if($_POST["go"]) {
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
	}else if ($_GET["action"] == "change"){
		$fstatus=$_POST['fstatus'];
	} else {
		$tfind=getMyCookies("tfindtas");
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Late Permit</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Late Permit List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistlatepermita.php&action=change&page=1">
<?php if ($arrmenuwrt[$fndmenu]=="c"){ ?>
    <div class="quest">
        Status :
        <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
        <?php
            $arrStatus=array(1=>"All", "Pending", "Approval", "Rejected");
            for ($i=1; $i <= count($arrStatus); $i++){
                $ya=($arrStatus[$i] == $fstatus)?" selected": "";
                echo "<option value='" . $arrStatus[$i] . "'{$ya}>" . $arrStatus[$i] . "</option>";
            }
        ?>
        </select>
    </div>
    <br />
<?php } ?>
<?php
  	if (strtolower(getMyCookies("keico_username"))<>"everyone"){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	}

	// Pendifinisian variable pencarian	
	$FROM="`tbalatepermita` INNER JOIN `tbempinfa` ON `tbalatepermita`.`empid` = `tbempinfa`.`empid`";	
	if(strtolower($keico_username) == "everyone"){
		$WHERE="((`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') or (`tbalatepermita`.`empid` like '".getMyCookies("keico_empid")."'))";
	}else{
		$WHERE="(`tbalatepermita`.`noletter` like '%$tfind%' or `tbalatepermita`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ";
        $WHERE.="' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or `tbalatepermita`.`datet` like '%$tfind%' or `tbalatepermita`.`during` ";
        $WHERE.="like '%$tfind%') AND `tbempinfa`.`companyid`='$companyids'";
	}
	
	if (strtolower($fstatus)== "approval"){
		$WHERE.=" AND (`tbalatepermita`.`approved`='c') ";
	}else if (strtolower($fstatus)== "pending"){
		$WHERE.=" AND (`tbalatepermita`.`approved`='' OR `tbalatepermita`.`approved` IS NULL)";
	}else if (strtolower($fstatus)== "rejected"){
		$WHERE.=" AND (`tbalatepermita`.`approved`='u') ";
	}

	if (strtolower(getMyCookies("keico_username"))<>"everyone")	$WHERE.=" AND (".$company." AND ".$division." AND ".$dept." AND ".$title.") ";
	// akhir pendifinisian
	
  	$query="SELECT `tbalatepermita`.`noletter`, `tbempinfa`.`empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) AS fullname, `tbalatepermita`.`datet`, `tbalatepermita`.`during`, CASE WHEN `tbalatepermita`.`approved` = 'c' THEN 'Accept' WHEN `tbalatepermita`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status` FROM ".$FROM." WHERE ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("noletter");
	$listview->keyapproval("status", "Accept, Pending");
	$listview->actionlist(true, true, true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, Employee id, full name, date, Length, Status");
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
        resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px;
        font-size: 12px; line-height: 18px; color: #000;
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
    <p style="font-size: 16px; font-family: helvetica; color: red; font-weight: bold;">Message System</p>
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