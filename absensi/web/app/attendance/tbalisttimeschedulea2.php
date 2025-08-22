<?php
/**
 * Edited : Rahim Pulungan
 * Date : 06 Oct 2015
 */

	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	require "function_file/function_CekAccess.php";

	getSystem();

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

	
	$valuemenu="tbalisttimeschedulea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Time Schedule";
	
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
		
		header("location:".$uri."?menu=tbalisttimeschedulea2.php");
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
		setMyCookies("empidcookies", getMyCookies("empidcookies"));
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbatimeschedulea.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		setMyCookies("empidcookies", getMyCookies("empidcookies"));
		
		header("location:".$uri."?menu=tbatimeschedulea.php");
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized == 1){
			$yes=0;$no=0;
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["noletter".$i];
				
				if($_POST["chk".$i] == "on"){		
					$mysql=sql_query("select * from `tbatimescha` where `noletter`='$id'");
					$r=sql_fetch_array($mysql);			
					$hasil=sql_query("delete from `tbatimescha` where `noletter`='$id'");
					if ($hasil){ 
						$yes++;

						Log_User($module, $menu, $keico_username, "Delete", $id);	
					}else{
						$no++;

                        $msg.=" &bull; No: <b>$id</b>, Query no respawn.<br />";
					}
				}
			}

            if($yes > 0 || $fail > 0){
                $msg="Yes : $yes<br />No : $fail<br />";

                if($fail > 0) $msg.="Details Process:<br />" . $msg;
            }
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"] || $_POST["process"]){
		$tfind=$_POST["tfind"];
		$groupid=$_POST["groupid"];
		$showbox=$_POST["showbox"];
		$order="";
		$sort="";
		
		if($_POST["process"]):
			$filter=1;
		else:
			$filter=getMyCookies("filtertas");
		endif;
		
		clearMyCookies("order");
		clearMyCookies("sort");

		setMyCookies("tfindtas", $_POST["tfind"]);
		setMyCookies("groupidtas", $_POST["groupid"]);
		setMyCookies("from_monthtas", $_POST["from_month"]);
		setMyCookies("from_yearstas", $_POST["from_years"]);
		setMyCookies("filtertas", $_POST["filter"]);
		setMyCookies("showboxtas", $_POST["showbox"]);
	}else{
		$tfind=getMyCookies("tfindtas");
		$groupid=getMyCookies("groupidtas");
		$from_month=getMyCookies("from_monthtas");
		$from_years=getMyCookies("from_yearstas");
		$filter=getMyCookies("filtertas");
		$showbox=getMyCookies("showboxtas");
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
		clearMyCookies("groupidtas");
		clearMyCookies("from_monthtas");
		clearMyCookies("from_yearstas");
		clearMyCookies("filtertas");
		clearMyCookies("showboxtas");
	}
	
	$from_month=((empty($_POST["from_month"]))? date("m"): $_POST["from_month"]) + 0;
	$from_years=(empty($_POST["from_years"]))? date("Y"): $_POST["from_years"];	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Time Schedule</title>
<?php echo $grabber; ?>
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

function myfilter(){
	if($("#filterlist").attr("class") == 1){
		$("#filterlist .box").hide(1000);
		$("#filterlist .title").html("Filter &nbsp; &nbsp; ++");
		$("#filterlist").attr("class", 0);
	} else {
		$("#filterlist .box").show(1000);
		$("#filterlist .title").html("Filter &nbsp; &nbsp; --");
		$("#filterlist").attr("class", 1);
	}

	$("#showbox").val($("#filterlist").attr("class"));
}

function loadbox(){
	var box='<?php echo $showbox; ?>';
	if(box == 1){
		$("#filterlist .box").css({display: 'block'});
		$("#filterlist .title").html("Filter &nbsp; &nbsp; --");
	} else {
		$("#filterlist .box").css({display: 'none'});
		$("#filterlist .title").html("Filter &nbsp; &nbsp; ++");
	}
}
</script>
</head>

<body onLoad="loadbox();">
<p class="title_top_content">Time Schedule List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalisttimeschedulea2.php&page=1">
<div id="filterlist" class="<?php echo $showbox; ?>">
	<span onClick="myfilter();" class="title">Filter &nbsp; &nbsp; ++</span>
	<div class="box">
		<table width="350" border="0" cellpadding="0" cellspacing="0">
			<tr>
            	<td width="125" height="25" valign="top">Group ID</td>
            	<td>
                	<select name="groupid">
                    <?php
						$query="SELECT distinct(`groupid`) FROM `tbashfscha`";
						$mysql=sql_query($query);
						if(sql_num_rows($mysql) > 0):
							echo "<option value=\"\">== Select One ==</option>";
						else:
							echo "<option value=\"\">== No Data ==</option>";
						endif;

						while($r=sql_fetch_array($mysql)):
							$ya=($r["groupid"] == $groupid)? " selected":  "";
							echo "<option value=\"{$r["groupid"]}\"{$ya}>".$r["groupid"]."</option>";
						endwhile;
					?>
                    </select>
                </td>
            </tr>
			<tr>
            	<td width="125" height="25" valign="top">Periode</td>
            	<td>
                	<select name="from_month">
                    <?php
						$arr=array(1 => "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
						for($i=1; $i <= 12; $i++):
							$ya=($i == $from_month)? " selected":  "";
							echo "<option value=\"$i\"{$ya}>".$arr[$i]."</option>";
						endfor;
					?>
                    </select>
                    &nbsp
                	<select name="from_years">
                    <?php
						for($i=date("Y") - 10; $i <= (date("Y") + 1); $i++):
							$ya=($i == $from_years)? " selected":  "";
							echo "<option value=\"$i\"{$ya}>".$i."</option>";
						endfor;
					?>
                    </select>
                </td>
            </tr>
			<tr>
            	<td colspan="2" height="10">&nbsp;</td>
            </tr>
			<tr>
            	<td width="125"  valign="top">&nbsp;</td>
            	<td>
                	<input type="submit" name="process" class="button_other" value="Process" />
                	<input type="hidden" name="filter" id="filter" value="<?php echo $filter; ?>" />
                	<input type="hidden" name="showbox" id="showbox" value="<?php echo $showbox; ?>" />
                </td>
            </tr>
		</table>
	</div>
</div>
<?php
  	// Pendifinisian variable pencarian	
	$from_month=(strlen($from_month) > 1)? $from_month: "0" . $from_month;
	$empid=(getMyCookies("empidcookies") == "")? getMyCookies("keico_empid"): getMyCookies("empidcookies");
	$periode=$from_years . "-" . $from_month;

	$FROM="`tbatimescha` INNER JOIN `tbempinfa` ON `tbatimescha`.`empid` = `tbempinfa`.`empid`";
	if(strtolower($keico_username) == "everyone"){
		$WHERE="(`tbatimescha`.`noletter` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or `tbempinfa`.`midname` ";
		$WHERE.="like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%' or `tbempinfa`.`groupid` like '%$tfind%' or ";
		$WHERE.="`tbatimescha`.`datefr` like '%$tfind%' or `tbatimescha`.`datetl` like '%$tfind%') AND `tbatimescha`.`empid`";
		$WHERE.=" = '$empid'";
		
		$WHERE2="([tbatimescha].[noletter] like '%$tfind%' or [tbempinfa].[firstname] like '%$tfind%' or [tbempinfa].[midname] ";
		$WHERE2.="like '%$tfind%' or [tbempinfa].[lastname] like '%$tfind%' or [tbempinfa].[groupid] like '%$tfind%' or ";
		$WHERE2.="[tbatimescha].[datefr] like '%$tfind%' or [tbatimescha].[datetl] like '%$tfind%') AND [tbatimescha].[empid]";
		$WHERE2.=" = '$empid'";
	}else{
		$WHERE="(`tbatimescha`.`noletter` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or `tbempinfa`.`midname` ";
		$WHERE.="like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%' or `tbempinfa`.`groupid` like '%$tfind%' or ";
		$WHERE.="`tbatimescha`.`datefr` like '%$tfind%' or `tbatimescha`.`datetl` like '%$tfind%') AND `tbatimescha`.`empid`";
		$WHERE.=" = '$empid'";
		
		$WHERE2="([tbatimescha].[noletter] like '%$tfind%' or [tbempinfa].[firstname] like '%$tfind%' or [tbempinfa].[midname] ";
		$WHERE2.="like '%$tfind%' or [tbempinfa].[lastname] like '%$tfind%' or [tbempinfa].[groupid] like '%$tfind%' or ";
		$WHERE2.="[tbatimescha].[datefr] like '%$tfind%' or [tbatimescha].[datetl] like '%$tfind%') AND [tbatimescha].[empid]";
		$WHERE2.=" = '$empid'";
	}
		
	if($filter == 1){
		$WHERE.=" AND ((`tbatimescha`.`datefr` <= '$periode' AND `tbatimescha`.`datetl` >= '$periode') AND ";
		$WHERE.="`tbatimescha`.`groupid`='$groupid')";
		$WHERE2.=" AND ((CONVERT(CHAR(7), [tbatimescha].[datefr]) <= '$periode' AND CONVERT(CHAR(7), ";
		$WHERE2.="[tbatimescha].[datetl]) >= '$periode') AND [tbatimescha].[groupid] LIKE '%$groupid')";
	}
	
	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";	
	}
	// akhir pendifinisian
	
  	$query="SELECT `tbatimescha`.`noletter`, `tbempinfa`.`empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) AS fullname, `tbatimescha`.`groupid`, `tbatimescha`.`datefr`, `tbatimescha`.`datetl`, `tbempinfa`.`companyid` FROM ".$FROM." WHERE ".$WHERE;
	$query2="SELECT `tbatimescha`.`noletter`, `tbempinfa`.`empid`, `tbempinfa`.`firstname` + ' ' + `tbempinfa`.`midname` + ' ' + `tbempinfa`.`lastname`) AS fullname, `tbatimescha`.`groupid`, `tbatimescha`.`datefr`, `tbatimescha`.`datetl`, `tbempinfa`.`companyid` FROM ".$FROM." WHERE ".$WHERE2;

	$listview=new listview();
	$listview->query($query, $query2);
	$listview->keylist(array("id" => "noletter", "empid" => "empid"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, employee id, full name, groupid, Starting Date, End Date, company");
	$listview->print_list();
	
	if(strtolower($keico_username) != "everyone")
		echo "<input type=\"button\" name=\"back\" class=\"button_delete\" value=\"Back\" onclick=\"document.location='{$uri}?menu=tbalisttimeschedulea.php'\" />";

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