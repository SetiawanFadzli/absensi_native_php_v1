<?php
/**
 * Edited : Rahim Pulungan
 * Date : 06 Oct 2015
 */

	include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	require "function_file/function_paging.php";

	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$valuemenu="tbalistmanualinputsa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Manual Input";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$dateend=date('Y-m-d',mktime(0,0,0,date('m'),date('d')-30,date('Y')));
	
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
		
	if($_GET["action"] == "add"){	
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbamanualinputsa.php");
		
	}else if($_GET["action"]=="edit"){
		setMyCookies("empid", $_GET["id"]);
		setMyCookies("datet", $_GET["datet"]);
		setMyCookies("time", $_GET["time"]);
		setMyCookies("fk", $_GET["fk"]);
		
		header("location:".$uri."?menu=tbamanualinputsa.php");
		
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
				$id=$_POST["empid" . $i];
				$date=date("Y-m-d", strtotime($_POST["datet" . $i]));
				$time=$_POST["time" . $i];
				
				if($_POST["chk".$i] == "on"){
					$query="DELETE FROM `tbarawdata` WHERE `empid`='$id' AND `datet` = '$date' AND `time` = '$time'";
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
		
	}else if($_GET["action"]=="approved"){
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];
		if($keico_username != "everyone") {
			if ($fndmenu>0){
				if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
			   if((strtolower($acesemp)=="admin") && (strtolower($acesmen)=="admin")){ //For Admin User
					$authorized=1;
				}else{
					$authorized=0;
				}
			}
		}else{
			$authorized=0;//For User
		}

        if ($authorized==1){
            for($i=1;$i<=intval(@$_POST["num"]);$i++){
                $id=$_POST["empid".$i];
                $date=date("Y-m-d", strtotime($_POST["datet".$i]));
                $time=$_POST["time".$i];
                $status=$_POST["status".$i];
                if($_POST["chk".$i] == "on"){//
                    $select = "SELECT * from `tbarawdata` where `empid` = '$id' and `datet` = '$date' and `time` = '$time' and `acc` <> '".$keico_username."'";
                    $cek = sql_query($select);
                    $row = sql_num_rows($cek);
                    if($row > 0){
                        $hasil=sql_query("update `tbarawdata` set `approved`='c',`notapproved`='u',`username`='".getMyCookies("keico_username")."',`updateid`='$now',
						`approved2`='c', `acc2`='".$keico_username."', `date_acc2`='$now' where `empid`='$id' and `datet`='$date' and `time`='$time'");

                        //==buat simpan kedalam tabel inbox by yanuar
                        $noreff="--";
                        $empid=$_POST["empid".$i];
                        $datet=$_POST["datet".$i];
                        $during=$_POST["during".$i];
                        $status=$_POST["status".$i];
                        $name=$_POST["name".$i];

                        $cekinbox=sql_query("select * from `tbnotiinboxa` where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
                        $r=sql_fetch_array($cekinbox);

                        if (!empty($r)){
                            $updateinbox=sql_query("update `tbnotiinboxa` set status = 'accept' where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
                            //echo 'update';
                        }else{
                            //echo 'tgl '.$datet."</br>".'lama '.$during."</br>".'username '.$keico_username;
                            save_inbox($empid,$datet,$time,$now,$keico_username,"manual input","--","0",$now,$keico_username,"accept",$noreff,$name);
                        }

                        $fail=0;
                    }else{
                        $fail=1;

                        $msg="You don't have access to approve data..";
                    }

                    if ($hasil && empty($fail)){
                        $yes++;

                        Log_User($module, $menu, $keico_username, "Update", $id);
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
        } else {
            $msg="You don't have access to approve data..";
        }
		
    }else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$fstatus=$_POST['fstatus'];
		$datefr=$_POST["datefr"];
		$datetl=$_POST["datetl"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("fstatus", $fstatus);
		setMyCookies("tfindtas", $tfind);
		setMyCookies("tdatefr", $datefr);
		setMyCookies("tdatetl", $datetl);
		
	}else if($_GET["action"]=="rejected"){
		
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["empid".$i];	
				$date=date("Y-m-d", strtotime($_POST["datet".$i]));
				$time=$_POST["time".$i];
				$status=$_POST["status".$i];
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * from `tbarawdata` where `empid` = '$id' and `datet` = '$date' and `time` = '$time' and `acc` <> '".$keico_username."'";
					$cek = sql_query($select);
					$row = sql_num_rows($cek);
					if($row > 0){
						$hasil=sql_query("update `tbarawdata` set `approved`='c',`notapproved`='',`username`='".getMyCookies("keico_username")."',`updateid`='$now', 
						`approved2`='c', `acc2`='".$keico_username."', `date_acc2`='$now' where `empid`='$id' and `datet`='$date' and `time`='$time'");	
						
						//==buat simpan kedalam tabel inbox by yanuar
						$noreff="--";
						$empid=$_POST["empid".$i];
						$datet=$_POST["datet".$i];
						$during=$_POST["during".$i];
						$status=$_POST["status".$i];
						$name=$_POST["name".$i];
						
						$cekinbox=sql_query("select * from `tbnotiinboxa` where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
						$r=sql_fetch_array($cekinbox);
						
						if (!empty($r)){
							$updateinbox=sql_query("update `tbnotiinboxa` set status = 'rejected' where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
							//echo 'update';
						}else{
							//echo 'tgl '.$datet."</br>".'lama '.$during."</br>".'username '.$keico_username;
							save_inbox($empid,$datet,$time,$now,$keico_username,"manual input","--","0",$now,$keico_username,"rejected",$noreff,$name);
						}
						$fail=0;
					}else{
						$fail=1;
						$msg="You don't have access to reject data..";		
					}
					if ($hasil && empty($fail)){ 
						$yes++;						
						Log_User($module, $menu, $keico_username, "Update", $id);	
					}else{
						$no++;
					}
				}
			}
		} else {
			$msg="You don't have access to reject data..";	
		}

	}else if($_POST["import"]){	
		
		import();

	}else if ($_GET["action"] == "change"){
			
		$tfind=$_POST["tfind"];
		$fstatus=$_POST['fstatus'];
		$datefr=$_POST["datefr"];
		$datetl=$_POST["datetl"];
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("fstatus", $fstatus);
		setMyCookies("tfindtas", $tfind);
		setMyCookies("tdatefr", $datefr);
		setMyCookies("tdatetl", $datetl);
		
	}else{
		
		$fstatus=getMyCookies("fstatus");
		$datefr=getMyCookies("datefr");
		$datetl=getMyCookies("datetl");
	}
	
	function clearCOOKIES(){
		clearMyCookies("empid");
		clearMyCookies("datet");
		clearMyCookies("time");
		clearMyCookies("fk");
		clearMyCookies("status");
		setMyCookies("pagecookies", "1");
		setMyCookies("dataFor", "");
		setMyCookies("dataSet", "");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
		clearMyCookies("fstatus");
		clearMyCookies("datefr");
		clearMyCookies("datetl");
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
				$hal="Import Data Manual";		
				
				for ($j=0;$j<=7;$j++){
					switch ($j) {
						case 0://nik
							$empid=trim($value[$j]); 
							//echo " nik: ".$empid."<br>";
							break;
						case 2:	//tanggal
							if (strlen(trim($value[$j]))==8) {
								//echo " jam1: ".$value[$j];
								$thn=substr($value[$j],0, 4);
								//echo " tgl: ".$tgl;
								$bln=substr($value[$j], 4, 2);
								//echo " bln: ".$bln;
								$tgl=substr($value[$j], -2);
								//echo " thn: ".$thn;
								$startdate=$thn."-".$bln."-".$tgl;
								//echo " jam: ".$startdate;	exit;
							}else {
								$startdate=formatDate($value[$j]);
							}
							
							//$startdate=formatDate($startdate);	
							//echo " jam: ".$startdate."<br>";						
							break;									
						case 3://start in
							$in=explode(".",trim($value[$j]));
							$hour_in=trim($in[0]).":".trim($in[1]).":00";
							$hour_in=($hour_in=="")?"00:00:00":$hour_in;
							//echo " in: ".$hour_in."<br>";
							break;
						case 4://end out
							$out=explode(".",trim($value[$j]));
							$hour_out=trim($out[0]).":".trim($out[1]).":00";
							$hour_out=($hour_out=="")?"00:00:00":$hour_out;
							//echo " out: ".$hour_out."<br>";
							break;
						default: 
							break;									
					}
				}//end for
				
				//echo " end "."<br>";exit;
				
				if(!empty($value[0])){
					
					$s="select * from tbempinfa where userid='$empid' and companyid like '%$t_cmpny%' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$sq=@sql_fetch_array($q);
					if ($sq) {
						$empid=$sq["empid"];
					}
					
					$empid_ex=explode("-",$empid);
					$noletter=str_replace("-","",$startdate)."_".$empid_ex[1];
savein:					
					if ($hour_in<>"") {
						$query="SELECT * FROM `tbarawdata` WHERE `empid` = '$empid' AND `datet`='$startdate' AND `time`='$hour_in'"; 
						//echo $query."<br/>";
						$sql=@sql_query($query);
						$r=@sql_fetch_array($sql);					
						if(!$r){						
							$query="INSERT INTO `tbarawdata` (`empid`, `datet`, `time`, `fk`, `nodeid`, `event`, `trans`, `mode`, `proc`, `updateid`, `username`, ";
							$query.="`date_acc`, `acc` , `approved`, `notapproved`, `date_acc2`, `date_acc3`)  VALUES ( '$empid', '$startdate', '$hour_in', ";
							$query.="'0', '0000000', 'E104', '0', '2', '0', '$now', '$keico_username', '$now', '$keico_username', 'c', 'u','$now', '$now')";
									 											
							//echo $query."<br/>";//exit;
							$hasil = @sql_query($query);
						}					
						if ($hasil){
							$yes++;
						}else{
							$no++;
						}
						if ($hour_out<>"") {
								$hour_in=$hour_out;
								$hour_out="";
								goto savein;
						}
					}
					
					
				} //jika isi excell tidak kosong 
			}//end for excell row
			$prc=1;	
			
			if ($prc==1){
				echo "Success Insert: ".$yes."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbalistmanualinputsa.php'>Click Me</a> if you want go to page ''Import manual '' again.. <br/>";
				echo $msg."<br/>";
				Log_User("-----", $hal, "-----");
			}
		}
	} //end func import
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
	if(empty($datefr)) $datefr=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, 1, date("Y")));
    if(empty($datetl)) $datetl=date("Y-m-d");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Manual Input</title>
    <?php echo $grabber; ?>

    <script language="javascript">
        $(function() {
            $( "#datefr" ).datepicker({
                changeYear:true,
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });

            $( "#datefr" ).datepicker( "option", "showAnim", "slideDown" );

            $( "#datetl" ).datepicker({
                changeYear:true,
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });

            $( "#datetl" ).datepicker( "option", "showAnim", "slideDown" );
        });

        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Manual Input List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistmanualinputsa.php&action=change&page=1" enctype="multipart/form-data">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">
Status &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; : 
    <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
    
        <?php
		if($_GET['ntf'] != ""){
			$fstatus = $_GET['ntf'];	
		}else{
			$fstatus=$fstatus;
		}
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select>
<br /><br />
Periode &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; : <input type="text" name="datefr" id="datefr" value="<?php echo $datefr;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datefr').focus();" align="top"> &nbsp; &nbsp; To &nbsp; &nbsp; <input type="text" name="datetl" id="datetl" value="<?php echo $datetl;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datetl').focus();" align="top">
</div>
<?php
	}
	
	// Pendifinisian variable pencarian	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
	
	$FROM="`tbarawdata` INNER JOIN `tbempinfa` ON `tbarawdata`.`empid` = `tbempinfa`.`empid`";	
	if(strtolower($keico_username) == "everyone"){
		$WHERE="`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."' or `tbarawdata`.`empid` like '".getMyCookies("keico_empid")."'";
	}elseif(isset($_GET['request'])){
		$WHERE="(`tbarawdata`.`datet` <= '{$datetl}')";
	}else{
		$WHERE="(`tbarawdata`.`datet` BETWEEN '{$datefr}' AND '{$datetl}')";
	}
	//$WHERE.="`tbarawdata`.`datet` >= '".$dateend."'";}
	if (strtolower($fstatus) == "approval"){
		$WHERE.=" AND `tbarawdata`.`approved`='c'";
	}else if (strtolower($fstatus)== "pending"){
		$WHERE.=" AND `tbarawdata`.`approved`='' AND `tbarawdata`.`notapproved`=''";
	}else if (strtolower($fstatus)== "rejected"){
		$WHERE.=" AND `tbarawdata`.`approved`='u'";
	}
	
	$WHERE.=" AND (`tbarawdata`.`empid` like '%$tfind%' OR $SQLNAME like '%$tfind%')";

	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.="((".$company.") AND (".$division.") AND (".$dept."))";// AND (".$title."))";
	}
	
	if($order == "") $order=" `datet` DESC";
	// akhir pendifinisian
	
  	$query="SELECT `tbempinfa`.`empid`, `tbarawdata`.`fk`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbarawdata`.`datet`, `tbarawdata`.`time`, CASE WHEN `tbarawdata`.`approved` = 'c' THEN 'Accept' WHEN `tbarawdata`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status` FROM ";
	$query.=$FROM." WHERE ".$WHERE." And (`tbarawdata`.`nodeid`='0000000')";
	
	//echo $query;
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "empid", "datet" => "datet", "time" => "time", "fk" => "fk"));
	$listview->keyapproval("status", "Accept, Pending");
	$listview->actionlist(true, true, true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 1, 0, 0, 0, 0, 0");
	$listview->captionlist("employee id, fk, full name, date, time, status, company");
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
						<strong>&nbsp;&nbsp;	&nbsp;	Import Data Manual From MS. Excel</strong>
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