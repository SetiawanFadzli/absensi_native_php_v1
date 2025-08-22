<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbnotistslstsma.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Notification";
	$menu="SMS STATUS";
	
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
	
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:".$uri."?menu=tbnotistsa.php");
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
		clearMyCookies("order");
		clearMyCookies("sort");
		
		$showFill = getMyCookies("showFill");
		if($showFill=="outbox" && $_GET['limits']!=""){
			$sort="desc";
			$order="sendingdatetime";
		}else{
			$sort="desc";
			$order="ReceivingDateTime";
		
		}
	}
	$showFill = getMyCookies("showFill");
	
	if($showFill=="outbox" && $_GET['limits']!=""){
		$ya6="selected";
		$show="style = \"display:inherit\"";
		$showFil = "outbox";
		if($_GET['limits']!=""){	
			$filter = getMyCookies("filter");
			if($filter=="*"){
				$ya = "selected";
				$filter = "";
				setMyCookies("filter", "*");
			}elseif($filter=="delivered"){
				$ya1 = "selected";
				$filter = "`sentitems`.`Status` = 'SendingOKNoReport'";
				setMyCookies("filter", "delivered");
			}elseif($filter=="pending"){
				$ya2 = "selected";
				$filter = "`sentitems`.`Status` <> 'SendingOKNoReport'";
				setMyCookies("filter", "pending");
			}	
		}
	}elseif($showFill=="inbox" && $_GET['limits']!=""){
		$show="style = \"display:none\"";
		$ya5="selected";
		$showFil = "inbox";
		
	}elseif($_GET['limits']==""){
		$ya5="selected";
		$show="style = \"display:none\"";
		$sort="desc";
		$order="ReceivingDateTime";
		$showFill = "inbox";
		clearMyCookies("showFill");
	
	}
	
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["empid"]);
		setMyCookies("identiccookies", $_GET["identic"]);
		setMyCookies("subjectcookies", $_GET["subject"]);
		echo "<script language='javascript'>window.location='".$uri."?menu=tbnotistsa.php'</script>";


	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	

	
	if($_POST['show']=="outbox" && $_GET['limits']==""){
		$ya6="selected";
		$show="style = \"display:inherit\"";
		$showFill = "outbox";
		$sort="desc";
		$order="sendingdatetime";

		if($_GET['page']=="1"){//
			if($_POST['filter']=="*"){
				$ya = "selected";
				$filter = "";
				setMyCookies("filter", "*");
				setMyCookies("showFill", "outbox");
			}elseif($_POST['filter']=="delivered"){
				$ya1 = "selected";
				$filter = "`sentitems`.`Status` = 'SendingOKNoReport' ";
				setMyCookies("filter", "delivered");
				setMyCookies("showFill", "outbox");
			}elseif($_POST['filter']=="pending"){
				$ya2 = "selected";
				$filter = "`sentitems`.`Status` <> 'SendingOKNoReport' ";
				setMyCookies("filter", "pending");
				setMyCookies("showFill", "outbox");
			}		
		}
		
	}elseif($_POST['show']=="inbox" && $_GET['limits']==""){
		$ya5="selected";
		$show="style = \"display:none\"";
		$sort="desc";
		$order="ReceivingDateTime";
		if($_GET['page']=="1"){
			setMyCookies("showFill", "inbox");
			$showFill = "inbox";
			setMyCookies("show", "");
		}
	}elseif($_GET['limits']==""){
		$ya5="selected";
		$show="style = \"display:none\"";
		$sort="desc";
		$order="ReceivingDateTime";
		$showFill = "inbox";
		clearMyCookies("showFill");
	
	}
	
	if($_POST['show']=="" && $showFill == ""){
		$ya5 = "selected";
		$show="style = \"display:none\"";
		$showFill="inbox";
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Employee Performance Assessment</title>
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

 $(document).ready(function(){
	 $('#popup2').click(function(){
		// alert($('#TextDecoded2').val());
		// alert($(".popuplist").attr('id'));
	 });
 });
 
 function topuplist(a){
	alert($('#TextDecoded' + a).val());
 }


</script>
</head>

<body>
<p class="title_top_content">SMS STATUS</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="frmEMP" method="post" action="<?php echo $uri; ?>?menu=tbnotistslstsma.php&page=1">

<table>
	<tr>
		<td>
			Show : 
			<select name = "show" onchange = "submit()">
				<option value = "inbox" <?php echo $ya5;?>>Inbox</option>
				<option value = "outbox" <?php echo $ya6;?>>Outbox</option>
			</select>		
		</td>
		<td <?php echo $show;?>>
			Filter Status : 
			<select name = "filter"onchange = "submit()">
				<option value = "*" <?php echo $ya;?>>*</option>
				<option value = "delivered" <?php echo $ya1;?>>Delivered</option>
				<option value = "pending" <?php echo $ya2;?>>Pending</option>
			</select>		
		</td>
	</tr>
</table>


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
		if ($data['sectionstatus']=="company") {
			$icompany++; 
			if ($icompany > 1) {$company=$company." OR ";}
			$company=$company." `tbempinfa`.`companyid` LIKE '%".$data['sectionname']."%'";
		} else if ($data['sectionstatus']=="division") {
			$idivision++; 
			if ($idivision > 1) {$division=$division." OR ";}
			$division=$division." `tbempinfa`.`divisionid` LIKE '%".$data['sectionname']."%'";
		} else if ($data['sectionstatus']=="dept") {
			$idept++; 
			if ($idept > 1) {$dept=$dept." OR ";}
			$dept=$dept." `tbempinfa`.`deptid` LIKE '%".$data['sectionname']."%'";
		} else if ($data['sectionstatus']=="title") {
			$ititle++; 
			if ($ititle > 1) {$title=$title." OR ";}
			$title=$title." `tbempinfa`.`titleid` LIKE '%".$data['sectionname']."%'";
		} 
	}
	
//***************************************************************************************
				$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
				$Rquery=sql_query($sqlquery);
				$n=0;
				while($data=sql_fetch_array($Rquery)){
					$n++;
					$arrPos[$n]=$data['positionid'].",".$data['descr'];
				}
//***************************************************************************************

	for($i=1;$i<=count($arrPos);$i++){ 
		if ($i > 1) {$pos=$pos." OR ";}
		$pos=$pos." `tbempinfa`.`positionid` LIKE '%".$arrPos[$i]."%'";
	}
	
	if($showFill=="inbox"){	
	
		$WHERE = "";
		if($tfind!=""){
			if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
				$WHERE=" where `inbox`.`TextDecoded` LIKE '%$tfind%'";
			} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
				$WHERE=" where `inbox`.`TextDecoded` LIKE '%$tfind%'";		
			} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
				$WHERE=" where `inbox`.`TextDecoded` LIKE '%$tfind%'";		
			}else{		
				$WHERE=" where `inbox`.`TextDecoded` LIKE '%$tfind%'";		
			}		
		}

		
		$query="select `inbox`.`SenderNumber`,`inbox`.`TextDecoded`, `inbox`.`ReceivingDateTime` from `inbox` ".$WHERE;
		
		
		//echo $query;
		$listview=new listview();
		$listview->query($query);
		$listview->keylist(array("SenderNumber" => "SenderNumber"));
		$listview->actionlist(false, false, false);
		//echo $order."   ".$sort;
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Sender Number, Subject, Received date");
		$listview->print_list();				
	}else{
		// Pendifinisian variable pencarian
		$FROM="FROM `sentitems`";	
		
		$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
		
		//echo $division." dept ".$dept." title ".$title." pos ".$position."<br>";
		
		// akhir pendifinisian
		
		if($filter<>""){
			$WHERE.="WHERE ".$filter;
		}
		
		if($tfind<>""){
			if($WHERE<>""){
				$WHERE.=" AND ";
				$WHERE.=" (`DestinationNumber` LIKE '%$tfind%' OR `SendingDateTime` LIKE '%$tfind%')";
			}ELSE{
				$WHERE=" WHERE (`DestinationNumber` LIKE '%$tfind%' OR `SendingDateTime` LIKE '%$tfind%')";
			}
			
		}
		
		$query="select `DestinationNumber`, `SendingDateTime`, `TextDecoded`, (CASE WHEN `Status`='SendingOKNoReport' THEN 'Delivered' ELSE 'Pending' END) as `status`";
		$query.=$FROM.$WHERE;
		
		$listview=new listview();
		$listview->query($query);
		$listview->keylist(array("empid" => "empid", "identic" => "identic", "subject" => "subject"));
		$listview->actionlist(false, false, false);
		
		$listview->sortlist($order . " " . $sort);
		$listview->captionlist("Destination Number, Sending Date, Text, Status");
		$listview->print_list();		
	}

?>
</form>
</body>
</html>