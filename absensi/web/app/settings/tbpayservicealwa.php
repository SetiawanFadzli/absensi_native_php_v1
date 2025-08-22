<?php
/**
 * Edit : Rahim Pulungan
 * Date : 09 Oct 2015
 */

	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaylistservicealwa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$module="Payroll";
	$menu="Service Allowance";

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
	
	$lastnumber2 = 10;  //depand on number of field array
	
	if ($_POST['save']){
		$grpmenuaccessa=$_POST['grpmenuaccessa'];
        $grpmenuaccessa1=$_POST['grpmenulista'];
        $tanggal=$_POST['date'];
        $datefr=$_POST['datefr'];
        $datetl=$_POST['datetl'];
        $strdesc=$_POST['strdesc'];
        $datepicker=$_POST['datepicker'];
        $datepicker2=$_POST['datepicker2'];
        $work=$_POST['work'];
        $amount=str_replace(",", "", $_POST['amount']);

        save();
	}else{
		if(isset($_GET['id'])){
			$id=$_GET['id'];
			$query="select * from `tbpayservicealwa` where `srvcgrp`='$id'";
		}else{
			$id=getMyCookies("srvcgrp");
			$id2=getMyCookies("datefr");
			$id3=getMyCookies("datetl");
			
			$query="select * from `tbpayservicealwa` where `srvcgrp`='$id' and datefr='$id2' and `datetl`='$id3'";
		}
		$mysql=sql_query($query);
        $r=sql_fetch_array($mysql);

        $grpmenuaccessa=$r['srvcgrp'];
        $strdesc=$r['descr'];
        $datepicker=$r['datefr'];
        $datepicker2=$r['datetl'];
        $work=$r['min_work'];
        $amount=number_format(floatval(decrypt($r['amount'])), 0, ".", ",");
	}

	function save() {
        // Variable form
        global $grpmenuaccessa;
        global $strdesc;
        global $datepicker;
        global $fixamount;
        global $datepicker2;
        global $work;
        global $amount;
        global $companyids;

        // Variable system, don't erase
        global $now;
        global $msg;
        global $keico_username;
        global $fndmenu;
        global $arrmenuupd;
        global $arrmenuwrt;
        global $module;
        global $menu;
        global $uri;
        global $valuemenu;

        $id=getMyCookies("srvcgrp");
        $id2=getMyCookies("datefr");
        $id3=getMyCookies("datetl");

        if(($id != $grpmenuaccessa || $id == "") && ($id2 != $datepicker || $id2 == "") && ($id3 != $datepicker2 || $id3 == "")) {
            $query = "SELECT * FROM `tbpayservicealwa` WHERE `srvcgrp` ='$grpmenuaccessa' AND `datefr`='$datepicker' AND
                      `datetl`='$datepicker2'";
            $mysql = sql_query($query);
            $r = sql_fetch_array($mysql);
            if (!$r) {
                if ($id == "" && $id2 == "" && $id3 == "") {
                    if ($fndmenu > 0)
                        if ($arrmenuwrt[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery = "insert into `tbpayservicealwa` (`srvcgrp`, `datefr`, `datetl`, `companyid`, `min_work`, `amount`,
                                    `descr`, `updated`, `username`) values ('$grpmenuaccessa', '$datepicker', '$datepicker2', '$companyids',
                                    '$work', '" . encrypt($amount) . "', '$strdesc', '$now', '$keico_username')";
                        $aktif = 0;
                    } else $msg = "You don't have access to write data..";
                } else {
                    if ($fndmenu > 0)
                        if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if($authorized == 1){
                        $sqlquery = "update `tbpayservicealwa` set `srvcgrp`='$grpmenuaccessa', `datefr`='$datepicker', `datetl`='$datepicker2',
                                    `companyid`='$companyids', `min_work`='$work', `amount`='" . encrypt($amount) . "', `updated`=NOW(),
                                    `username`='$keico_username' where `srvcgrp`='$id' and `datefr`='$id2' and `datetl`='$id3'";

                        $aktif = 1;
                    } else $msg = "You don't have access to update data..";
                }
            } else $msg = "This group already exists in list..";
        } else {
            if ($fndmenu > 0)
                if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
            else $authorized = 0;

            if($authorized == 1){
                $sqlquery = "update `tbpayservicealwa` set `srvcgrp`='$grpmenuaccessa', `datefr`='$datepicker', `datetl`='$datepicker2',
                            `companyid`='$companyids', `min_work`='$work', `amount`='" . encrypt($amount) . "', `updated`=NOW(),
                            `username`='$keico_username' where `srvcgrp`='$id' and `datefr`='$id2' and `datetl`='$id3'";

                $aktif = 1;
            } else $msg = "You don't have access to update data..";
        }

        if($msg == "") {
            $mysql = sql_query($sqlquery);
            if ($mysql) {
                if ($aktif == 0) Log_User($module, $menu, $keico_username, "Add", $grpmenuaccessa);
                else Log_User($module, $menu, $keico_username, "Update", $grpmenuaccessa . " | " . $datepicker);

                if($aktif == 1) {
                    $query="UPDATE `tbempinfa` SET `payserviceid`='$grpmenuaccessa' WHERE `payserviceid`='$id'";
                    sql_query($query);
                }

                $msg = "Save process success..";

                echo "<script language=\"javascript\">alert('$msg'); window.location='$uri?menu=$valuemenu';</script>";
            } else $msg = "Save process fail..";
        }

        $fixamount=number_format(floatval($amount), 0, ".", ",");
	}

$datepicker=$datepicker == ""? date("Y-m") . "-01": $datepicker;
$datepicker2=$datepicker2 == ""? date("Y-m-d", mktime(0, 0, 0, date("m"), cal_days_in_month($CAL_GREGORIAN, date("m"), date("Y")), date("Y"))): $datepicker2;
?>
<html>
<head>
    <title>Benefit -> Service Allowance</title>

    <?php echo $grabber;?>

    <script language="javascript">
        $(function() {
            $( "#datepicker" ).datepicker({
                changeYear:true,
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });

            $( "#datepicker" ).datepicker( "option", "showAnim", "drop" );

            $( "#datepicker2" ).datepicker({
                changeYear:true,
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });

            $( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
        });

        function cekDate(varID,varID2){
            var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
            var el= document.getElementById(varID);
            var el2= document.getElementById(varID2);
            var M= el.value.match(re);
            var M2= el2.value.match(re);
            if(!M || !M2){alert('Date not valid..'); return false;}
        }

        function URLSubmit(){
            document.frmTHR.action='settings.php?menu=tbpaylistservicealwa.php&action=changelist';
            document.frmTHR.submit();
        }

        function saveClick(){
            var group=document.getElementById('grpmenuaccessa').value;
            if (group.replace(" ","")!="" && group2.replace(" ","")!=""){
                if(confirm("Do yo want to save data ?")){
                    return cekDate('datepicker','datepicker2');
                }else{
                    return false;
                }
            }else{
                if (group.replace(" ","")==""){
                    alert('Require empty..');
                    return false;
                }
            }
        }

        function deleteClick(){
            var group=document.getElementById('grpmenuaccessa').value;
            if (group.replace(" ","")!=""){
                if(confirm("Do yo want delete data ?")){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
        }

        function keynumbers(e){
            var unicode=e.charCode? e.charCode : e.keyCode
            if (unicode!=8){ if (unicode<48||unicode>57) return false }
        }
    </script>
    <style type="text/css">
        <!--
		#Note{
			font-family:Tahoma, "Trebuchet MS", Arial;
			font-size:12px;
			color:#F00;
			line-height:20px;
		}
		
		.style5{
			padding:0;	
		}
        -->
    </style>

<body>
<p class="title_top_content">Service Allowance</p>
<form method="POST" action="settings.php?menu=tbpayservicealwa.php" name="frmTHR">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC;"><strong>Service Allowance</strong></td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr>
          <td width="133" height="27"><strong>Group Name</strong></td>
          <td width="733">
              <input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
          </td>
        </tr>
        <tr>
          <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
          <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
        </tr>
        <tr>
          <td><strong>Valid Date</strong></td>
          <td>
            <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
            &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
            <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top"><input type="hidden" name="datefr" id="datefr" value="<?php echo $datefr;?>"><input type="hidden" name="datetl" id="datetl" value="<?php echo $datetl;?>">
          </td>
        </tr>
        <tr>
            <td><strong>Min Work</strong></td>
            <td>
                <input name='work' type='text' onKeyPress="return NumberOnly(event)" maxlength='11' size="3" value="<?php echo $work;?>"> Year
            </td>
        </tr>
        <tr>
        <td><strong>Amount </strong></td>
        <td><input type="text" name="amount" id="amount" value="<?php echo $amount;?>" onKeyPress="return NumberOnly(event)"> / Month
        </tr>
        <tr>
        </tr>

        <tr>
          <td height="5" colspan="2"></td>
        </tr>
    </table>
</div>
<div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
            <td height="30" class="title_in_box2"></td>
        </tr>
        <tr>
            <td height="5"></td>
        </tr>
        <tr>
            <td class="asADS">
                <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis; ?> onClick="return saveClick();">
                <input type="reset" name="clear" class="button_other" value="Clear">
                <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=<?php echo $valuemenu; ?>'" class="button_delete">
                <?php if(!empty($msg)) echo str_repeat("&nbsp;", 3) . $msg; ?>
                <?php echo "<span style=\"color:#F00000;font-weight: bold;\"><br /><br />" . str_repeat("&nbsp;", 3) . "* = Required</span>"; ?>
            </td>
        </tr>
        <tr>
            <td height="5"></td>
        </tr>
    </table>
  </div>
</form>
</body>
</html>
