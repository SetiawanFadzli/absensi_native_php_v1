<?php
/**
 * Edited : Rahim Pulungan
 * Date : 05 Oct 2015
 */

    include "function_file/function_getsys.php";
	include "common/function/PHPExcel.php";
	include "common/function/PHPExcel/IOFactory.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	//$keico_username=getMyCookies('keico_username');
	$valuemenu="tbalistovertimea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Attendance";
	$menu="Overtime Letter";
	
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
		//echo "1"."<br/>";
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		//echo "2 ".getMyCookies("fstatus")." ".getMyCookies("datefr"). " ".getMyCookies("datetl")." ".getMyCookies("order")."<br/>";
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
		$datefr=getMyCookies("datefr");
		$datetl=getMyCookies("datetl");
		$fstatus=getMyCookies("fstatus");
		//echo "2i ".$fstatus." ".$datefr. " ".$datetl." ".$order."<br/>";
	}
	
	//echo "pst :".$_POST["import"];
	
	if($_GET["action"]=="add") {
		//echo "3"."<br/>";
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbaovertimea.php");
		
	}else if($_GET["action"]=="edit") {
		//echo "4"."<br/>";
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbaovertimea.php");
		
	} else if($_GET["action"] == "delete") {
		//echo "5"."<br/>";
        clearCOOKIES();

		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$acesemp=$d['grpcompaccessa'];
		$acesemp=substr($acesemp,0,5);
		$acesmen=$d['grpmenuaccessa'];
		$acesmen=substr($acesmen,0,5);		
		$authorized=0;		
		
       if($keico_username != "everyone") {
            if ($fndmenu > 0) {				
                if ($arrmenuapp[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
			} else {
               $authorized=0;
            }
       } else {
            $keico_empid=getMyCookies("keico_empid");
            $query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor`='$keico_empid'";
            $r = sql_query($query);
            $num = sql_num_rows($r);
            if($num > 0) $authorized=1;
        }
		$authorized=0;
		for($i=1; $i <= intval(@$_POST["num"]); $i++){
			$aprov=$_POST["status" . $i];				
			if($_POST["chk".$i] == "on"){
				//if ((strtolower($acesemp)=="admin") && (strtolower($aprov)=="accept")) {
					//$authorized=1;
				//}else {
					if (strtolower($aprov)=="pending") $authorized=1;
				//}
			}
		}

        if ($authorized == 1){
            $yes=0; $fail=0; $msg="";

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter" . $i];
                $id2=$_POST["empid" . $i];
				$aprov=$_POST["status" . $i];
				//echo "sts: ".$aprov."<br/>";exit;
				
                if($_POST["chk".$i] == "on"){
                    if($keico_username != "everyone") {
						
						$query="DELETE FROM `tbaovertimea` WHERE `noletter`='$id' AND `empid`='$id2'";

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
                                b.`lastname`)) AS `fullname` FROM `tbaovertimea` a INNER JOIN `tbempinfa` b ON a.`empid`
                                =b.`empid` WHERE a.`noletter`='$id' AND b.`supervisor`='$keico_empid'";

                        $mysql=sql_query($query);
                        $r=sql_fetch_array($mysql);
                       
					   if($r){
                            $name=$r["fullname"];
                            $query="update `tbaovertimea` set `approved`='c', `notapproved`='u', `acc2`='$keico_username',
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
		//echo "6"."<br/>";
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
             $authorized=0;//For User
        }

        if ($authorized == 1){
            $yes=0; $fail=0; $msg="";

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid" . $i];

                if($_POST["chk".$i] == "on"){
                    if($keico_username != "everyone") {
                        $query="update `tbaovertimea` set `approved`='$app', `notapproved`='$napp', `acc2`='$keico_username',
							    `updated`=NOW() where `noletter`='$id' AND `empid`='$id2'";
                        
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
                                b.`lastname`)) AS `fullname` FROM `tbaovertimea` a INNER JOIN `tbempinfa` b ON a.`empid`
                                =b.`empid` WHERE a.`noletter`='$id' AND b.`supervisor`='$keico_empid'";

                        $mysql=sql_query($query);
                        $r=sql_fetch_array($r);
                        if($r){
                            $name=$r["fullname"];
                            $query="update `tbaovertimea` set `approved`='$app', `notapproved`='$napp', `acc2`='$name',
							    `updated`=NOW() where `noletter`='$id' AND `empid`='$id2'";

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
    } else if(($_POST["go"])) {//|| (isset($_GET['page']))){
		//echo "7 ".$_POST['tfindtas']." ".$_POST["datefr"]. " ".$_POST["datetl"]."<br/>";
		$tfind=$_POST["tfind"];
		
		//$fstatus=$_POST["fstatus"];
		//setMyCookies("fstatus", $fstatus);
		
		if(getMyCookies("tdatefr")==""){			
			$datefr=$_POST["datefr"];
			setMyCookies("tdatefr", $datefr);
		}else{
			clearMyCookies("tdatefr");
			$datefr=$_POST["datefr"];//getMyCookies("tdatefr");
			setMyCookies("tdatefr", $datefr);
		}
		
		if(getMyCookies("tdatetl")==""){
			$datetl=$_POST["datetl"];
			setMyCookies("tdatetl", $datetl);
		}else{
			clearMyCookies("tdatetl");
			$datetl=$_POST["datetl"];//getMyCookies("tdatetl");
			setMyCookies("tdatetl", $datetl);
		}			
		
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
		//echo "7i ".getMyCookies("tfindtas")." ".getMyCookies("tdatefr"). " ".getMyCookies("tdatetl")." ".getMyCookies("order")."<br/>";
		
	}else if($_POST["import"]){
		import();
	
	} else if ($_GET["action"] == "change") {
		//echo "8 ".getMyCookies("fstatus")." ".$_POST["datefr"]. " ".$datetl." ".getMyCookies("tfindtas")."<br/>";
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
	} else if (isset($_GET['page'])){
		//echo "9a ".$_POST['fstatus']." ".$_POST["datefr"]. " ".$_POST["datetl"]."<br/>";
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
		if(getMyCookies("tdatefr")==""){			
			$datefr=$_POST["datefr"];
			setMyCookies("tdatefr", $datefr);
		}ELSE{
			$datefr=getMyCookies("tdatefr");
		}
		
		if(getMyCookies("tdatetl")==""){
			$datetl=$_POST["datetl"];
			setMyCookies("tdatetl", $datetl);
		}else{
			$datetl=getMyCookies("tdatetl");
		}			
		//echo "9b ".getMyCookies("fstatus")." ".getMyCookies("tdatefr"). " ".getMyCookies("tdatetl")."<br/>";
	} else{
		//echo "9 ".getMyCookies("fstatus")." ".getMyCookies("datefr"). " ".$_POST["datetl"]." ".getMyCookies("tfindtas")."<br/>";
		$tfind=getMyCookies("tfindtas");
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
		$fstatus=getMyCookies("fstatus");
		//$datefr=getMyCookies("datefr");
		//$datetl=getMyCookies("datetl");
		if(getMyCookies("tdatefr")==""){			
			$datefr=$_POST["datefr"];
			setMyCookies("tdatefr", $datefr);
		}ELSE{
			$datefr=getMyCookies("tdatefr");
			setMyCookies("tdatefr", $datefr);
		}
		
		if(getMyCookies("tdatetl")==""){
			$datetl=$_POST["datetl"];
			setMyCookies("tdatetl", $datetl);
		}else{
			$datetl=getMyCookies("tdatetl");
			setMyCookies("tdatetl", $datetl);
		}		
		//echo "9. ".getMyCookies("fstatus")." ".getMyCookies("tdatefr"). " ".getMyCookies("tdatetl").$order.$sort."<br/>";
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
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
				$hal="Import Data overtime";		
				
				for ($j=0;$j<=7;$j++){
					switch ($j) {
						case 0://nik
							$empid=trim($value[$j]); 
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
								//echo " no: ".$i;
								//echo " nik: ".$empid;
								//echo " jam: ".$startdate;	exit;
							}
							
							//echo " jam2: ".$startdate;
							//$startdate=formatDate($startdate);	
							//echo " jam: ".$startdate;							
							break;									
						case 3://start ot
							$in=explode(".",trim($value[$j]));
							$hour_in=trim($in[0]).":".trim($in[1]);;
							//echo " hr1: ".$hour_in;exit;
							$hour_in=($hour_in=="")?"00:00:00":$hour_in;
							break;
						case 4://end ot
							$out=explode(".",trim($value[$j]));
							$hour_out=trim($out[0]).":".trim($out[1]);;
							//echo " hr2: ".$hour_out;
							$hour_out=($hour_out=="")?"00:00:00":$hour_out;
							break;
						case 5://break ot
							$otbreak=trim($value[$j]); 
							$cutbreak=($otbreak<>"")?"c":"u";
							//echo " ot: ".$otbreak;							
							//echo " break: ".$cutbreak;exit;
							break;
						case 6://meal
							$flagmeal=trim($value[$j]); 
							$flagmeal=($flagmeal=="")?"0":$flagmeal;
							break;
						case 7://keterangan
							$descr=trim($value[$j]); 
							break;
						default: 
							break;									
					}
				}//end for
						
				if(!empty($value[0])){
					
					$s="select * from tbempinfa where userid='$empid' and companyid like '%$t_cmpny%' and empstsid<>'3,Not Active'";
					$q=sql_query($s);
					$sq=@sql_fetch_array($q);
					if ($sq) {
						$empid=$sq["empid"];
					}
					
					$empid_ex=explode("-",$empid);
					$noletter=str_replace("-","",$startdate)."_".$empid_ex[1];
					
					$query="SELECT * FROM `tbaovertimea` WHERE empid='$empid' and startdate='$startdate'"; 
					$sql=@sql_query($query);
					$r=@sql_fetch_array($sql);					
					if(!$r){						
						$query="INSERT INTO `tbaovertimea` (`noletter`,`empid`,`startdate`,`typeot`, `hour_in`, `hour_out`, `descr`, `usethistime`,  ";
						$query.="`updated`,`username`, `cutbreak`,`approved`,`notapproved`, `tgl_input`, `date_acc`, `acc`, `flagmeal`, `otbreak`) values ( ";
						$query.="'$noletter','$empid', '$startdate', 'S', '$hour_in', '$hour_out', '$descr', 'c', '$now', '$keico_username', '$cutbreak', ";
						$query.="'c', 'u', '$now', '$now', '$keico_username', '$flagmeal', '$otbreak') ";
										
						//echo $query."<br/>";exit;
						$hasil = @sql_query($query);
					}else{
						$query="UPDATE `tbaovertimea` SET `noletter`='$noletter',`typeot`='S',`hour_in`='$hour_in',`hour_out`='$hour_out', `descr`='$descr', ";
						$query.="`usethistime`='c', `updated`='$now', `username`='$now', `cutbreak`='$cutbreak', `approved`='c', `notapproved`='u', ";
						$query.="`date_acc`='$now', `acc`='$keico_username', `flagmeal`='$flagmeal', `otbreak`='$otbreak'";
						$query.=" WHERE empid='$empid' and startdate='$startdate' ";
						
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
				echo "Success Insert: ".$yes."<br />";
				echo "Success Update: ".$ya."<br />";
				echo "Failed : ".$no."<br /><br />";
				echo "<a href='$uri?menu=tbalistovertimea.php'>Click Me</a> if you want go to page ''Import overtime '' again.. <br/>";
				echo $msg."<br/>";
				Log_User("-----", $hal, "-----");
			}
		}
	} //end func import
	
	function formatDate($value){
		$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
		return $value;
	}
	
	if(empty($datefr)) $datefr=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y")));
    if(empty($datetl)) $datetl=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y")));

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Overtime Letter</title>

    <?php echo $grabber; ?>

    <script language="javascript">
		$(document).ready(function () {            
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
						
				
				$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
			});
			
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Overtime Letter List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistovertimea.php&action=change&page=1" enctype="multipart/form-data">
<?php if ($arrmenuwrt[$fndmenu]=="c"){ ?>
    <div class="quest">
        &nbsp; Status :
        <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
        <?php
            $arrStatus=array(1=>"All", "Pending", "Approval", "Rejected");
            for ($i=1; $i <= count($arrStatus); $i++){
                $ya=(strtolower($arrStatus[$i]) == strtolower($fstatus))?" selected": "";
                echo "<option value='" . $arrStatus[$i] . "'{$ya}>" . $arrStatus[$i] . "</option>";
            }
        ?>
        </select> &nbsp; &nbsp; &nbsp;
		 Periode : 
		<input type="text" name="datefr" id="datefr" value="<?php echo $datefr;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datefr').focus();" align="top"> &nbsp; &nbsp; To &nbsp; &nbsp; 
		<input type="text" name="datetl" id="datetl" value="<?php echo $datetl;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datetl').focus();" align="top">
    </div>
    
<?php } ?>
<?php
	$FROM="`tbaovertimea` INNER JOIN `tbempinfa` ON `tbaovertimea`.`empid` = `tbempinfa`.`empid`";
	
	if ($tfind<>"") {
		if(strtolower($keico_username) == "everyone"){
			$WHERE="((`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') or (`tbaovertimea`.`empid` like '".getMyCookies("keico_empid")."'))";
		}else{
			$WHERE="((`tbaovertimea`.`noletter` like '%$tfind%') or (RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ";
			$WHERE.="' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) like '%$tfind%') or (`tbaovertimea`.`startdate` ";
			$WHERE.="like '%$tfind%') or (`tbaovertimea`.`typeot` like '%$tfind%') or (`tbaovertimea`.`hour_in` like '%$tfind%') or ";
			if (strtolower($fstatus)== "pending"){
				$WHERE.="(`tbaovertimea`.`hour_out` like '%$tfind%') or (`tbaovertimea`.`empid` like '%$tfind%')) "; //AND `tbempinfa`.`companyid`='$companyids'				
			}else{
				$WHERE.="(`tbaovertimea`.`hour_out` like '%$tfind%') or (`tbaovertimea`.`empid` like '%$tfind%')) AND (`tbaovertimea`.`startdate` BETWEEN '{$datefr}' AND '{$datetl}') "; //AND `tbempinfa`.`companyid`='$companyids'
			}
		}
	}else{
		if (strtolower($fstatus)<> "pending"){
			$WHERE=" (`tbaovertimea`.`startdate` BETWEEN '{$datefr}' AND '{$datetl}')  ";
		}
	}
	
	if (strtolower($fstatus)== "approval"){		
		if(!empty($fstatus))$WHERE.=" AND ";
		$WHERE.=" (`tbaovertimea`.`approved`='c') ";
	}else if (strtolower($fstatus)== "pending"){
		if ($WHERE<>""){
			if(!empty($fstatus))$WHERE.=" AND ";
		}
		$WHERE.=" (`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` IS NULL)";
	}else if (strtolower($fstatus)== "rejected"){
		if(!empty($fstatus))$WHERE.=" AND ";
		$WHERE.=" (`tbaovertimea`.`approved`='u') ";
	}
		
	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		//$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.=" ((".$company.") AND (".$division.") AND (".$dept.") ) ";//AND (".$title."))) ";
	
	}
	
	if($sortlist=="id") $sortlist.="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`empid`";
	if($sortlist=="name") $sortlist.="`tbaovertimea`.`startdate` DESC, `tbempinfa`.`firstname` ASC";
	if($sortlist=="date") $sortlist.="`tbaovertimea`.`startdate`";
	if($sortlist=="type") $sortlist.="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`typeot`";
	if($sortlist=="hour1") $sortlist.="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`hour_in`";
	if($sortlist=="hour2") $sortlist.="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`hour_out`";
	if(!empty($order)){ 
		$sortlist=" ".$order." ".$sort;
	}else{
		$sortlist="`tbempinfa`.`firstname` ASC, `tbaovertimea`.`startdate` ASC";
	}
	// akhir pendifinisian
	
  	$query="SELECT `tbaovertimea`.`noletter`, `tbempinfa`.`empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)) , ' ', `tbempinfa`.`lastname`)) AS fullname, ";
	$query.="`tbempinfa`.`divisionid`,`tbempinfa`.`deptid`,`tbaovertimea`.`startdate`,`tbaovertimea`.`hour_in`,`tbaovertimea`.`hour_out`,   ";
	$query.="CASE WHEN `tbaovertimea`.`approved` = 'c' THEN 'Accept' WHEN `tbaovertimea`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, ";
	$query.="`tbaovertimea`.`otbreak`,`tbaovertimea`.`descr`,`tbaovertimea`.`acc`, ";
	$query.="CASE WHEN `tbaovertimea`.`approved` = 'c' And `tbaovertimea`.`acc2`='' THEN `tbaovertimea`.`acc` ELSE `tbaovertimea`.`acc2` END AS `aprov` FROM ".$FROM." WHERE ".$WHERE;

	// echo $query;
	
	//echo $sortlist." ".$order." ".$sort."</br>";
	//echo "sts ".$fstatus."====>".$query."</br>";
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("noletter","startdate");
	$listview->keyapproval("status", "Accept, Pending");
	$listview->actionlist(true, true, true, true, true,false,false);
	$listview->sortlist($sortlist);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, employee id, full name, division, departmen, date, in ot, out ot, status, break, job, pic, aprov");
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
<?php 
	} 
	if (strtolower($keico_username) == "admin") {
?>
	
			<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Data Overtime From MS. Excel</strong>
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
						<!--<?php if(!empty($msg)){echo "<br />&nbsp;&nbsp;&nbsp;$msg";}?>-->
					</td>
					</tr>
			</table>

<?php
	}
?>
	  
</form>
</body>
</html>