<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */

    include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	include "function_file/function_leaveprocess.php";
	require "function_file/function_paging.php";

	getSystem();

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));

	$valuemenu="tbalistleavepermita.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Leave Permit";
	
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
	//echo $_GET["action"];
	if($_GET["action"]=="add"){	
		
		clearCOOKIES();

		header("location:".$uri."?menu=tbaleavepermita.php");
	} else if($_GET["action"]=="edit") {
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbaleavepermita.php");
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
            if($num > 0) {$authorized=1;}
        }

        if ($authorized == 1){
            $yes=0; $fail=0; $msg="";

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter" . $i];
                $id2=$_POST["empid" . $i];

                if($_POST["chk".$i] == "on"){
                    if($keico_username != "everyone") {
                        $query="DELETE FROM `tbaleavea` WHERE `noletter`='$id' AND `empid`='$id2'";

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
                                b.`lastname`)) AS `fullname` FROM `tbaleavea` a INNER JOIN `tbempinfa` b ON a.`empid`
                                =b.`empid` WHERE a.`noletter`='$id' AND b.`supervisor`='$keico_empid'";

                        $mysql=sql_query($query);
                        $r=sql_fetch_array($r);
                        if($r){
                            $name=$r["fullname"];
                            $query="update `tbaleavea` set `approved`='c', `notapproved`='u', `acc`='$name',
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

                if($fail > 0) {$msg.="Details Process:<br />" . $msg;}
				deducleave();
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
        } else {
             $authorized=0; //For User
        }

        if ($authorized == 1){
            $yes=0; $fail=0; $msg="";

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid" . $i];

                if($_POST["chk".$i] == "on"){
                    if($keico_username != "everyone") {
                        $query="SELECT * FROM `tbaleavea` WHERE `noletter`='$id' AND `empid`='$id2'";
                        $mysql=sql_query($query);
                        $r=sql_fetch_array($mysql);
                        $empid=$id2;
						$leaveid=$r["leaveid"];
                        $during=$r["during"];
						$flagleave=$r["flagleave"];
						
						/*--This query used when there is one else approval*/
                        /*$query="update `tbaleavea` set `approved`='$app', `notapproved`='$napp', `acc`='$keico_username',
							    `date_acc`=NOW(), `updateid`=NOW() where `noletter`='$id' AND `empid`='$id2'";*/
						
						
						/*--This query used when there is no one else approval*/
						$query="update `tbaleavea` set `approved`='$app', `notapproved`='$napp', `acc`='$keico_username',
							    `date_acc`=NOW(), `approved2`='$app', `acc2`='$keico_username', `date_acc2`=NOW(), `updateid`=NOW() where `noletter`='$id' AND `empid`='$id2'";		
							
						
                        $r=sql_query($query);
                        if(!$r){
                            $msg.=" &bull; No: <b>$id</b>, Query no respawn.<br />";

                            $fail++;
                        } else {
                            $yes++;

                            Log_User($module, $menu, $keico_username, ucfirst($action), $id . "-" . $id2);

                            if($action == "approved") {decrementleave($leaveid, $during, $empid,$flagleave);}
                        }
                    } else {
                        $query="SELECT * FROM `tbaleavea` WHERE `noletter`='$id' AND `empid`='$id2'";
                        $mysql=sql_query($query);
                        $r=sql_fetch_array($mysql);
                        $empid=$id2;
						$leaveid=$r["leaveid"];
                        $during=$r["during"];
						$flagleave=$r["flagleave"];

                        $query="SELECT a.`noletter`, RTRIM(CONCAT(RTRIM(CONCAT(b.`firstname`, ' ', b.`midname`)) , ' ',
                                b.`lastname`)) AS `fullname` FROM `tbaleavea` a INNER JOIN `tbempinfa` b ON a.`empid`
                                =b.`empid` WHERE a.`noletter`='$id' AND b.`supervisor`='$keico_empid'";

                        $mysql=sql_query($query);
                        $r=sql_fetch_array($mysql);
                        if($r){
                            $name=$r["fullname"];
                            $query="update `tbaleavea` set `approved`='$app', `notapproved`='$napp', `acc`='$name',
							    `date_acc`=NOW(), `updated`=NOW() where `noletter`='$id' AND `empid`='$id2'";

                            $r=sql_query($query);
                            if(!$r){
                                $msg.=" &bull; No: <b>$id</b>, Query no respawn.<br />";

                                $fail++;
                            } else {
                                $yes++;

                                Log_User($module, $menu, $keico_username, ucfirst($action), $id . "-" . $id2);

                                if($action == "approved") {decrementleave($leaveid, $during, $empid,$flagleave);}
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

                if($fail > 0) {$msg.="Details Process:<br />" . $msg;}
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

	}else if($_POST["import"]){	
		import();
		//deducleave();
		
	} else if ($_GET["action"] == "change") {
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
	
	function decrementleave($leaveid, $during, $empid,$flagleave){
		global $bolleave;	
		
		$leaveid=substr($leaveid, 0, strlen($leaveid) - strlen(strstr($leaveid, ",")));
		$query="SELECT * FROM `tbtleavea` WHERE `leaveid`='$leaveid'";
		$mysql=sql_query($query);
		while($data=sql_fetch_array($mysql)){
			if ($data['reduceleave'] == 1) $bolleave=1; else $bolleave=0;
		}//end while
		
		//baru edit deh leave credit di employee
		if ($bolleave == 1){
			$strsql="SELECT * FROM `tbempinfa` WHERE `tbempinfa`.`empid`='$empid'";
			$Rquery=sql_query($strsql);
			if ($flagleave==1) {
				while($data=sql_fetch_array($Rquery)){
					$credit=floatval($data["leavecredits"]) - floatval($during);

					$query="update `tbempinfa` set `leavecredits`='$credit' where `empid`='$empid'";
					sql_query($query);				
				}
			}elseif ($flagleave==2) {
				while($data=sql_fetch_array($Rquery)){
					$credit=floatval($data["leavecredits2"]) - floatval($during);

					$query="update `tbempinfa` set `leavecredits2`='$credit' where `empid`='$empid'";
					sql_query($query);				
				}			
			}
		}
	}

	//***** Import *************************************************************************
	function import(){
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		$keico_username=trim(getMyCookies('keico_username'));
		$now=date("Y-m-d");
		$yes=0;
		$no=0;
		
		if (!empty($path) || $type=="application/vnd.ms-excel"){
			//echo " masuk2 ".$keico_username;;
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			//echo "row: ".$highestRow."<br/>";	
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}

				$query="";
				$hal="Import Data Leave";		
				
				for ($j=0;$j<=6;$j++){
					switch ($j) {
						case 0://nik pake userid
							$empid=trim($value[$j]); 
							break;
						case 2:	//tanggal
							//echo " jam1: ".$value[$j];
							$thn=substr($value[$j],0, 4);
							//echo " tgl: ".$tgl;
							$bln=substr($value[$j], 4, 2);
							//echo " bln: ".$bln;
							$tgl=substr($value[$j], -2);
							//echo " thn: ".$thn;
							$datet=$thn."-".$bln."-".$tgl;
							//echo " jam2: ".$datet;
							//$datet=formatDate($datet);	
							//echo " jam: ".$datet;																			
							break;									
						case 3://kode
							$leaveid=trim($value[$j]); 
							break;
						case 4://durasi
							$during=trim($value[$j]); 
							//echo " dur: ".$during;exit;
							$during=($during=="")?"0":$during;
							break;
						case 5://meal
							$flagmeal=trim($value[$j]); 
							$flagmeal=($flagmeal=="")?"0":$flagmeal;
							break;
						case 6://keterangan
							$descr=trim($value[$j]); 
							break;
						default: 
							break;									
					}
				}//end for
				
				$adalv=0;
				$s="SELECT * FROM `tbtleavea` Where leaveid='$leaveid'";
				$q=sql_query($s);
				$sq=@sql_fetch_array($q);
				if ($sq) {
					$leaveid=$sq['leaveid'].",".$sq['leavename'];
					$adalv=1;
				}

				if(!empty($value[0]) && $adalv==1){
					$usethistime="c";
					$typeot="S";
										
					$s="select * from tbempinfa where userid='$empid' and companyid like '%$t_cmpny%' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$sq=@sql_fetch_array($q);
					if ($sq) {
						$empid=$sq["empid"];
					}
					
					$empid_ex=explode("-",$empid);
					$noletter=str_replace("-","",$datet)."_".$empid_ex[1];
					$flagleave=1; //set ke old leave dulu
					
					$query="SELECT * FROM `tbaleavea` WHERE empid='$empid' and datet='$datet'"; 
					$sql=@sql_query($query);
					$r=@sql_fetch_array($sql);
					
					if(!$r){						
						$query="INSERT INTO `tbaleavea`(`noletter`, `empid`, `datet`, `during`, `workday`, `leaveid`,`letter`, `descr`, `updateid`,  ";
						$query.="`username`, `approved`, `notapproved`, `acc`, `date_acc`, `tgl_input`, `flagleave`, `flagmeal`) VALUES ('$noletter', ";
						$query.="'$empid', '$datet', '$during', 'c', '$leaveid', 'c', '$descr', '$now', '$keico_username', 'c', 'u', '$keico_username', ";
						$query.="'$now', '$now', '$flagleave', '$flagmeal')";	
						
						//echo $query."<br/>";exit;
						$hasil = @sql_query($query);
					}else{
						$query="UPDATE `tbaleavea` SET `datet`='$datet', `during`='$during', `workday`='c', `leaveid`='$leaveid', `letter`='c', ";
						$query.="`descr`='$descr', `updateid`='$now', `username`='$keico_username', `approved`='c', acc`='$keico_username', ";
						$query.="`date_acc`='$now',`flagleave`='$flagleave',`flagmeal`='$flagmeal' ";				  
						$query.="WHERE empid='$empid' and datet='$datet' ";
						
						//echo $query."<br/>";exit;
						$hasil = @sql_query($query); 
					}
					if ($hasil){
						$yes++;
					}else{
						$no++;
					}					
					
				} //jika isi excell tidak kosong 
			}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				echo "Success : ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbalistleavepermita.php'>Click Me</a> if you want go to page ''Import overtime '' again.. <br/>";
				echo $msg."<br/>";
				Log_User("-----", $hal, "-----");
			}
		}
	} //end func import
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
		
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Leave Permit List</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Leave Permit List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistleavepermita.php&action=change&page=1" enctype="multipart/form-data">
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
		$title=Cek_Access_ListPos("`tbempinfa`.`positionid`",$keico_username);
		
	}
	// Pendifinisian variable pencarian	
	$FROM="`tbaleavea` INNER JOIN `tbempinfa` ON `tbaleavea`.`empid` = `tbempinfa`.`empid`";	
	if(strtolower($keico_username) == "everyone"){		
		$WHERE="((`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') or (`tbaleavea`.`empid` like '".getMyCookies("keico_empid")."'))";
	}else{
		$WHERE="(`tbaleavea`.`noletter` like '%$tfind%' or `tbaleavea`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ";
        $WHERE.="' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or `tbaleavea`.`datet` like '%$tfind%' or `tbaleavea`.`during` ";
        $WHERE.="like '%$tfind%') AND `tbempinfa`.`companyid`='$companyids'";
	}
	
	if (strtolower($fstatus)== "approval"){
		$WHERE.=" AND (`tbaleavea`.`approved`='c') ";
	}else if (strtolower($fstatus)== "pending"){
		$WHERE.=" AND (`tbaleavea`.`approved`='' OR `tbaleavea`.`approved` IS NULL)";
	}else if (strtolower($fstatus)== "rejected"){
		$WHERE.=" AND (`tbaleavea`.`approved`='u') ";
	}
	
	if (strtolower(getMyCookies("keico_username"))<>"everyone")	$WHERE.=" AND(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title."))) ";
	if($order=="id") $ORDER="`tbaleavea`.`datet` DESC, `tbaleavea`.`empid`";
	if($order=="name") $ORDER="`tbaleavea`.`datet` DESC, `tbempinfa`.`firstname`";
	if($order=="date") $ORDER="`tbaleavea`.`datet`";
	if($order=="during") $ORDER="`tbaleavea`.`datet` DESC, `tbaleavea`.`during`";
	
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbaleavea`.`empid` ASC, `tbaleavea`.`datet` DESC";
	}
	// akhir pendifinisian
	
	if($_GET['id']=="Yes"){
		$query="SELECT `tbaleavea`.`noletter`, `tbempinfa`.`empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) AS fullname, `tbaleavea`.`datet`, `tbaleavea`.`leaveid`, `tbaleavea`.`during`, CASE WHEN `tbaleavea`.`approved` = 'c' THEN 'Accept' WHEN `tbaleavea`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status` FROM ".$FROM." WHERE `tbempinfa`.`empid` = '".$_GET['empid']."'";
	}else{
		$query="SELECT `tbaleavea`.`noletter`, `tbempinfa`.`empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) AS fullname, `tbaleavea`.`datet`, `tbaleavea`.`leaveid`, `tbaleavea`.`during`, CASE WHEN `tbaleavea`.`approved` = 'c' THEN 'Accept' WHEN `tbaleavea`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status` FROM ".$FROM." WHERE ".$WHERE;
	}

	//echo $query;
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("noletter");
	$listview->keyapproval("status", "Accept, Pending");
	$listview->actionlist(true, true, true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, Employee id, Full name, date, Descr, Length, Status");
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

			<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Data Leave From MS. Excel</strong>
					</td>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
					</td>
				</tr>
				<tr > 
					<td width="30%" height="60" valign="center">
						<input style="width:550px" type="file" name="files" id="files" >
					</td>					
					<td width="30%" height="60" valign="center">
						<input type="submit" name="import" id="import" class="button_add" value="import" />
						<!--<input type="submit" name="export" id="export" class="button_other" value="Export"/>-->
						<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>
					</td>
					</tr>
			</table>

</form>
</body>
</html>