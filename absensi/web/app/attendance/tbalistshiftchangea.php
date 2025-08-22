<?php
/**
 * Edited : Rahim Pulungan
 * Date : 06 Oct 2015
 */

	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";

	getSystem();

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu="tbalistshiftchangea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Shift Change";
	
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
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbalistshiftchangea.php");
		exit;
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
		
		header("location:".$uri."?menu=tbashiftchangea.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbashiftchangea.php");
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized == 1){
			$yes=0; $no=0;
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["noletter" . $i];
                $id2=$_POST["empid" . $i];
				
				if($_POST["chk" . $i] == "on"){
                    $query="delete from `tbashfchga` where `noletter`='$id' AND `empid`='$id2'";
					$hasil=sql_query($query);
					if ($hasil){ 
						$yes++;

						Log_User($module, $menu, $keico_username, "Delete", $id);
					}else{
						$no++;

                        $msg.=" &bull; No: <b>$id</b>, Query no respawn.<br />";
					}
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
		setMyCookies("tfindtas", $_POST["tfind"]);
	}else{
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
    <title>Attendance -> Shift Change</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Personal Shift Change List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistshiftchangea.php&page=1">
<?php
  	// Pendifinisian variable pencarian	
	$FROM="`tbashfchga` INNER JOIN `tbempinfa` ON `tbashfchga`.`empid` = `tbempinfa`.`empid`";
	if(strtolower($keico_username) == "everyone"){
		$WHERE="`tbashfchga`.`empid` like '$keico_empid'";
	}else{
		$WHERE="(`tbashfchga`.`noletter` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ";
        $WHERE.="' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or `tbashfchga`.`datet` ";
		$WHERE.="like '%$tfind%' or `tbempinfa`.`shiftid` like '%$tfind%' or `tbashfchga`.`oldshift` like '%$tfind%' or ";
		$WHERE.="`tbashfchga`.`newshift` like '%$tfind%' or `tbashfchga`.`empid` like '%$tfind%') AND `tbempinfa`.`companyid`='$companyids'";
	}
	
	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$pos."))) ";	//AND (".$title.")
	}
	// akhir pendifinisian
	
  	$query="SELECT `tbashfchga`.`noletter`, `tbempinfa`.`empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) AS fullname, `tbashfchga`.`datet`, `tbashfchga`.`oldshift`, `tbashfchga`.`newshift` FROM ".$FROM." WHERE ".$WHERE;
	
	
	//convert_query($query);
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("noletter");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, employee id, full name, date, old shift, new shift");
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