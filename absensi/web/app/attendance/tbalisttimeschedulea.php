<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbalisttimeschedulea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Time Schedule";
	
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
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbalisttimeschedulea2.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbalisttimeschedulea.php");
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
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbalisttimeschedulea2.php'</script>";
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
	
	clearMyCookies("groupidtas");
	clearMyCookies("from_monthtas");
	clearMyCookies("from_yearstas");
	clearMyCookies("filtertas");
	clearMyCookies("showboxtas");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Time Schedule</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Time Schedule List</p>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbalisttimeschedulea.php&page=1">
<?php	
	$comp= explode(",",$companyids);
	$i=1;
	
	if (!empty($companyids)){
		$company="`tbempinfa`.`companyid` LIKE '%$comp[$i]%'";
	}else{
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	}
	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	
	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa`";	
		
	$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
	
	if ($viewallemployee=="c" && (strtolower($keico_username) == "admin" or strtolower($keico_username) == "samuel" or strtolower($keico_username) == "endang")){
	  	$WHERE="($SQLNAME like '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`currid` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND )";
		$WHERE.="$SQLNAME like '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`currid` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
		$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}else{
	  	$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")))";
		$WHERE.="AND ($SQLNAME LIKE '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`currid` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}

    $WHERE.=" AND `tbempinfa`.`companyid` = '$companyids'";
	
  	$query="select `empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`))
			, ' ', `tbempinfa`.`lastname`)) As `fullname`, `divisionid`, `deptid` from ".$FROM."
			where ".$WHERE;

	$listview=new listview();
	$listview->query($query);
	$listview->keylist("empid");
	$listview->actionlist(false, true, false);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("employee id, full name, division, department");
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