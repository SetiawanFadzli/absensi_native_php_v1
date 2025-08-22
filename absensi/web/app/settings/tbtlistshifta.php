<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */

	include "function_file/function_getsys.php";

	getSystem();

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu="tbtlistshifta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Setting";
	$menu="Standard Work";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistshifta.php");
	}
	clearMyCookies("ID");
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
		// clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtshifta.php';</script>";
	}else if($_GET["action"]=="edit"){
		
		setMyCookies("ID", $_GET["id"]);
		setMyCookies("yearatts", $_GET["yearfr"]);
		
		
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtshifta.php';</script>";
		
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
				$id=$_POST["shiftgroup" . $i];
								
				if($_POST["chk" . $i] == "on"){
					
					$empshift=0;					
					$qr="Select * from `tbempinfa` where `shiftid`='$id'";
					$hqr=sql_query($qr);
					$rq=sql_fetch_array($hqr);					
					if ($rq){ 
						//echo $id;
						$empshift=1;
					}
					
					if ($empshift==0) {
						// echo "delete from `tbtshifta` where `shiftgroup`='$id'";
						$r=sql_query("delete from `tbtshifta` where `shiftgroup`='$id'");
						if ($r){
							$yes++;

							Log_User($module, $menu, $keico_username, "Delete", $id." - ".$year);	
						}else{
							$no++;

							$msg.=" &bull; Year: <b>$id</b>, Query no respawn.<br />";
						}
					}else {
						//echo "ada ";
						$msg.="Data is still used by the employee master data ! ";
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
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("ID");
		clearMyCookies("yearatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Settings -> Group Shift</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Group Shift List</p>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistshifta.php&page=1">
<?php
  	// Pendifinisian variable pencarian	
	$FROM="`tbtshifta`";	
	$WHERE="`shiftgroup` like '%$tfind%' ";
	$order="`tbtshifta`.`shiftname`";
	// akhir pendifinisian
	
  	$query="select DISTINCT(`shiftgroup`), `shiftname` from ".$FROM."WHERE".$WHERE;

	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "shiftgroup"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Group ID, Description");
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