<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */

	include "function_file/function_getsys.php";

	getSystem();
	
	$valuemenu="tbtlistholidaya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Setting";
	$menu="Holiday";
	
	$tfind=$_GET['id'];
	//echo $tfind."<br/>";exit;
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistholidaya.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtholidaya.php';</script>";
	}else if($_GET["action"]=="edit"){
		$name=$_GET["name"];
		setMyCookies("holidayidatts", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtholidaya.php&descr=$name';</script>";
	}else if($_GET["action"]=="delete"){
		$year=$_POST["year"];
		
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized == 1){
			$yes=0; $no=0;
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["holidaydate" . $i];
                $id2=$_POST["descr" . $i];
				
				if($_POST["chk".$i] == "on"){					
					$mysql=sql_query("select * from `tbtholidaya` where `holidaydate`='$id' AND `descr`='$id2'");
					$row=sql_fetch_array($mysql);

					$hasil=sql_query("delete from `tbtholidaya` where `holidaydate`='$id' AND `descr`='$id2'");
					if ($hasil){ 
						$yes++;

						Log_User($module, $menu, $keico_username, "Delete", $id." => ".$id2);
						
						if(intval($row["calculation"]) > 1):
							for ($calc=1; $calc <= intval($row["calculation"]); $calc++){
								$newdate = strtotime('+' . ($calc - 1) . ' day', strtotime($row["holidaydate"]));
								$newdate = date('Y-m-d', $newdate);	
								
								list($year, $month, $day)=explode("-", $newdate);
								update_history_sum_daily("*", $year, $newdate);
							}
						else:
							list($year, $month, $day)=explode("-", $row["holidaydate"]);

							update_history_sum_daily("*", $year, $row["holidaydate"]);
						endif;
					}else{
						$no++;

                        $msg.=" &bull; ID: <b>$id2 ($id)</b>, Query no respawn.<br />";
					}
				}
			}
			
			SaveSession();

            if($yes > 0 || $no > 0){
                $msg="Yes : $yes<br />No : $no<br />";

                if($no > 0) $msg.="Details Process:<br />" . $msg;
            }
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$year=$_POST["year"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else if(strtolower($_GET["action"]) == "change"){
		$year=$_POST["year"];
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("holidayidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}

	function SaveSession(){
		$n=0;
		$query="select * from `tbtholidaya`";
		$mysql=sql_query($query);
		while($row=sql_fetch_array($mysql)){
			if($row['holidaydate']!="0000-00-00"){
				for($i=0;$i<intval($row['calculation']);$i++){
					$n++;
					$y=substr($row['holidaydate'], 0, 4);
					$m=substr($row['holidaydate'], 5, 2);
					$d=substr($row['holidaydate'], 8, 2);
					$dtnew=date("Y-m-d", mktime(0, 0, 0, $m, $d + $i, $y));
					$arrdate[$n]=$dtnew;
					$arrholiday[$n]=$row['descr'];
				}
			}
		}
		
		$query="select * from `tbsecusernamea`";
		$mysql=sql_query($query);
		while($row=sql_fetch_array($mysql)){
			$user=$row['username'];
			
			$_SESSION['arrdate_'.$user]=$arrdate;
			$_SESSION['arrholiday_'.$user]=$arrholiday;
		}
	}
	
	if(empty($year)) $year=date("Y");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Settings ->  Holiday</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Holiday List</p>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistholidaya.php&page=1">
<strong>Year &nbsp; &nbsp; :</strong> &nbsp; 
<select name="year" onChange="this.form.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistholidaya.php&page=1&action=change'; this.form.submit();">
<?php
	for($i=date("Y") - 10; $i <= date("Y") + 1; $i++):
		$ya=($year == $i)? " selected": "";
		
		echo "<option value=\"$i\"{$ya}>$i</option>";
	endfor;
?>
</select>
  <?php
  	
	// Pendifinisian variable pencarian	
	$FROM="`tbtholidaya`";	
	$WHERE="(`tbtholidaya`.`holidaydate` like '%$tfind%' or `tbtholidaya`.`descr` like '%$tfind%' or `tbtholidaya`.`calculation` ";
	$WHERE.="like '%$tfind%') and LEFT(`tbtholidaya`.`holidaydate`, 4)='$year'";
	
	$FROM2="[dbo].[tbtholidaya]";	
	$WHERE2="([holidaydate] like '%$tfind%' or [descr] like '%$tfind%' or [calculation] ";
	$WHERE2.="like '%$tfind%') and LEFT(CONVERT(CHAR(4), [holidaydate]), 4)='$year'";
	// akhir pendifinisian
	
  	$query="select `holidaydate`, `descr`, CONCAT(`calculation`, ' day') AS `calculation`, CASE WHEN `typedays` = 1 THEN 'Yes' ELSE 'No' END AS `typedays` , CASE WHEN `reliday` = 1 THEN 'Yes' ELSE 'No' END AS `reliday` from ".$FROM." where ".$WHERE;
  	$query2="select [holidaydate], [descr], [calculation] + ' day' AS [calculation], CASE WHEN `typedays` = 1 THEN 'Yes' ELSE 'No' END AS `typedays`, CASE WHEN `reliday` = 1 THEN 'Yes' ELSE 'No' END AS `reliday`  from ".$FROM2." where ".$WHERE2;
	
	$listview=new listview();
	$listview->query($query, $query2);
	$listview->keylist(array("id" => "holidaydate", "name" => "descr"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Holiday Date, Description, Calculation, Reduces Leave, Religion Day ");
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