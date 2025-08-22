<?php
/**
 * Edit : Rahim Pulungan
 * Date : 09 Oct 2015
 */

    include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";

	getSystem();

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));

	$valuemenu="tbpaylistbonusa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$module="Payroll";
	$menu="THR Table";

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
		
	$lastnumber = 35;  //depand on number of field array
	$lastnumber2 = 15;  //depand on number of field array
	

	if ($_POST["save"]) {
        $grpmenuaccessa=$_POST["grpmenuaccessa"];
        $datepicker = $_POST['datepicker'];
        $datepicker2 = $_POST['datepicker2'];
        $monthpay = $_POST['monthpay'];
        $opsi = $_POST['opsi'];
        $amount = $_POST['amount'];
        $present = $_POST['present'];
        $amount2 = $_POST['amount2'];
        $present2 = $_POST['present2'];
        $based = $_POST['based'];
        $minwork = $_POST['minwork'];
        $multiple = $_POST['multiple'];
        $strdesc = $_POST['strdesc'];

        save();
	} else {
		if(isset($_GET['id'])){
			$id=$_GET['id'];
			$query = "select * from `tbpaybonusa` where `bonusgrp`='$id'";
		}else{
			$id=getMyCookies("bonusgrp");
			$id2=getMyCookies("datefr");
			$id3=getMyCookies("datetl");
			$query = "select * from `tbpaybonusa` where `bonusgrp`='$id' and `datefr`='$id2' and `datetl`='$id3'";
		}
        

        
        $mysql = sql_query($query);
        $r = sql_fetch_array($mysql);

        $grpmenuaccessa=$r["bonusgrp"];
        $datepicker = $r['datefr'];
        $datepicker2 = $r['datetl'];
        $monthpay = $r['monthpay'];
        $opsi = $r['opsi'];
        $amount = number_format(floatval(decrypt($r['amount'])), 0, ".", ",");
        $present = $r['present'];
        $amount2 = number_format(floatval(decrypt($r['amount2'])), 0, ".", ",");
        $present2 = $r['present2'];
        $based = $r['based'];
        $minwork = $r['minwork'];
        $multiple = $r['multiple'];
        $strdesc = $r['strdesc'];
    }

	function save()
    {
        // Variable form
        global $grpmenuaccessa;
        global $datepicker;
        global $datepicker2;
        global $monthpay;
        global $amount;
        global $opsi;
        global $present;
        global $amount2;
        global $present2;
        global $based;
        global $minwork;
        global $multiple;
        global $strdesc;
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

        $amount=str_replace(",", "", $amount);
        $amount2=str_replace(",", "", $amount2);

        $id=getMyCookies("bonusgrp");
        $id2=getMyCookies("datefr");
        $id3=getMyCookies("datetl");

        if(($id != $grpmenuaccessa || $id == "") && ($id2 != $datepicker || $id2 == "") && ($id3 != $datepicker2 || $id3 == "")){
            $sqlquery = "SELECT * FROM `tbpaybonusa` WHERE `bonusgrp`='$grpmenuaccessa' and `datefr`='$datepicker' and
                        `datetl`='$datepicker' and `companyid`='$companyids'";
            $mysql = sql_query($sqlquery);
            $r = sql_fetch_array($mysql);
            if (!$r) {
                if ($id == "" && $id2 == "" && $id3 == "") {
                    if ($fndmenu > 0)
                        if ($arrmenuwrt[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery = "insert into `tbpaybonusa` (`bonusgrp`, `datefr`, `datetl`, `companyid`, `monthpay`, `opsi`,
                                    `amount`, `amount2`, `present`, `present2`, `based`, `minwork`, `multiple`, `strdesc`, `updated`,
                                    `username`) values ('$grpmenuaccessa', '$datepicker', '$datepicker2', '$companyids', '$monthpay',
                                    '$opsi', '" . encrypt($amount) . "', '$present', '" . encrypt($amount2) ."', '$present2',
                                    '$based', '$minwork', '$multiple', '$strdesc', NOW(), '$keico_username')";

                        $aktif = 0;
                    } else $msg = "You don't have access to write data..";
                } else {
                    if ($fndmenu > 0)
                        if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery = "update `tbpaybonusa` set `bonusgrp`='$grpmenuaccessa', `companyid`='$companyids', `datefr`='$datepicker',
                                    `datetl`='$datepicker2', `monthpay`='$monthpay', `opsi`='$opsi', `amount`='" . encrypt($amount) . "',
                                    `amount2`='" . encrypt($amount2) . "', `present`='$present', `present2`='$present2', `based`='$based',
                                    `minwork`='$minwork', `multiple`='$multiple', `strdesc`='$strdesc', `updated`=NOW(), `username`='$keico_username'
                                    WHERE `bonusgrp`='$id' and `datefr`='$id2' and `datetl`='$id3' and `companyid`='$companyids'";

                        $aktif = 1;
                    } else $msg = "You don't have access to update data..";
                }
            } else $msg = "This group already exists in list..";
        } else {
            if ($fndmenu > 0)
                if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
            else $authorized = 0;

            if ($authorized == 1) {
                $sqlquery = "update `tbpaybonusa` set `bonusgrp`='$grpmenuaccessa', `companyid`='$companyids', `datefr`='$datepicker',
                            `datetl`='$datepicker2', `monthpay`='$monthpay', `opsi`='$opsi', `amount`='" . encrypt($amount) . "',
                            `amount2`='" . encrypt($amount2) . "', `present`='$present', `present2`='$present2', `based`='$based',
                            `minwork`='$minwork', `multiple`='$multiple', `strdesc`='$strdesc', `updated`=NOW(), `username`='$keico_username'
                            WHERE `bonusgrp`='$id' and `datefr`='$id2' and `datetl`='$id3' and `companyid`='$companyids'";

                $aktif = 1;
            } else $msg = "You don't have access to update data..";
        }

        if ($msg == "") {
            $hasil = sql_query($sqlquery);
            if ($hasil) {
                if ($aktif == 0)  Log_User($module, $menu, $keico_username, "Add", $grpmenuaccessa);
                else Log_User($module, $menu, $keico_username, "Update", $grpmenuaccessa);

                if($aktif == 1) {
                    $query="UPDATE `tbempinfa` SET `paybonusid`='$grpmenuaccessa' WHERE `paybonusid`='$id'";
                    sql_query($query);
                }

                $msg = "Save process success..";

                echo "<script language=\"javascript\">alert('$msg'); window.location='$uri?menu=$valuemenu';</script>";
            } else $msg = "Save process fail..";
        }

        $amount=number_format(floatval($amount), 0, ".", ",");
        $amount2=number_format(floatval($amount2), 0, ".", ",");
	}
	
  	if(empty($datepicker)){$datepicker=date("Y-m") . "-01";}
    if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), cal_days_in_month(CAL_GREGORIAN,date("m"), date("Y")), date("Y")));}

    $opsi=$opsi == ""? 0: $opsi;
?>
<html>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );

        $( "#datepicker2" ).datepicker({
            changeYear:true,
            changeMonth:true,
            dateFormat: 'yy-mm-dd'
        });

        $( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
function URLSubmit(){
	document.frmTHR.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaybonusa.php&action=changelist';
	document.frmTHR.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	var group2=document.getElementById('grpleveltrka').value;
	if (group.replace(" ","")!="" && group2.replace(" ","")!=""){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker');
		}else{
			return false;
		}
	}else{
		if (group.replace(" ","")==""){
			alert('THR group empty..');
			return false;
		}else if (group2.replace(" ","")==""){
			alert('Level transaction empty..');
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
<p class="title_top_content">Bonus Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaybonusa.php" name="frmTHR">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
        <table width="850" border="0" cellspacing="2" cellpadding="2">
            <tr>
                <td height="30" colspan="2" class="title_in_box1">Bonus Table Information</td>
            </tr>
            <tr>
                <td height="5" colspan="2"></td>
            </tr>
            <tr>
                <td width="125" height="27"><strong>Bonus Group</strong></td>
                <td width="175"><input name="grpmenuaccessa" type="text" id="grpmenuaccessa" value="<?php echo $grpmenuaccessa; ?>" size="34"/></td>
            </tr>
            <tr>
                <td><strong>Date</strong></td>
                <td>
                    <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
                    &nbsp;&nbsp;To&nbsp;&nbsp;
                    <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
                </td>
            </tr>
            <tr>
                <td><strong>Month Pay</strong></td>
                <td>
                    <select name="monthpay">
                        <?php
                        for($i = 1; $i <= 12; $i++){
                            $ya=$monthpay == $i? " selected": "";

                            echo "<option value=\"$i\"{$ya}>" . date("F", mktime(0, 0, 0, $i, 1, date("Y"))) . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td height="5" colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 0;">
                    <label><input type="radio" name="opsi" value="0"<?php if($opsi == 0) echo " checked"; ?> /> &nbsp; <strong>Bonus Absence</strong></label>
                </td>
            </tr>
            <tr>
                <td height="5" colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <table cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="166" height="31" style="padding-left: 35px"><strong>1. Amount</strong></td>
                            <td width="155">
                                <input name='amount' type='text' maxlength='11' value="<?php echo $amount;?>" onKeyPress="return CurrencyValue(event);">
                            </td>
                            <td width="131"><strong>2. Amount</strong></td>
                            <td>
                                <input name='amount2' type='text' maxlength='11' value="<?php echo $amount2;?>" onKeyPress="return CurrencyValue(event);">
                            </td>
                        </tr>
                        <tr>
                            <td height="30" style="padding-left: 35px"><strong>1. Not Present (Max)</strong></td>
                            <td>
                                <input name='present' type='text' maxlength='11' size="3" value="<?php echo $present;?>" onKeyPress="return CurrencyValue(event);">
                            </td>
                            <td><strong>2. Not Present (Max)</strong></td>
                            <td>
                                <input name='present2' type='text' maxlength='11' size="3" value="<?php echo $present2;?>" onKeyPress="return CurrencyValue(event);">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td height="5" colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 0;">
                    <label><input type="radio" name="opsi" value="1"<?php if($opsi == 1) echo " checked"; ?> /> &nbsp; <strong>Bonus Yearly</strong></label>
                </td>
            </tr>
            <tr>
                <td height="5" colspan="2"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <table cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="166" height="31" style="padding-left: 35px"><strong>Based On</strong></td>
                            <td width="155">
                                <select name='based' id='based'>
                                    <?php
                                    $arr=array(1 => "Based Salary", "Based + Allowance");
                                    for($i=1; $i <= count($arr); $i++){
                                        $ya=strtolower($arr[$i]) == strtolower($based)? " selected": "";

                                        echo "<option value=\"" . $arr[$i] . "\"{$ya}>" . $arr[$i] ."</option>";
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td height="30" style="padding-left: 35px"><strong>Min. Work</strong></td>
                            <td>
                                <input name='minwork' type='text' maxlength='11' size="3" value="<?php echo $minwork;?>" onKeyPress="return NumberOnly(event);"> &nbsp; (Years)
                            </td>
                        </tr>
                        <tr>
                            <td height="30" style="padding-left: 35px"><strong>Multiple</strong></td>
                            <td>
                                <input name='multiple' type='text' maxlength='11' size="3" value="<?php echo $multiple;?>" onKeyPress="return NumberOnly(event);">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td valign="top" style="padding-top:5px"><strong>Description</strong></td>
                <td style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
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
