<?php
/**
 * Edit : Rahim Pulungan
 * Date : 16 Oct 2015
 */

	include "function_file/function_getsys.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaylisthospitala.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$module="Payroll";
	$menu="Hospital Table";

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

    if($_POST["save"]){
        $grpmenuaccessa=$_POST['grpmenuaccessa'];
        $strdesc=$_POST['strdesc'];
        $start_date=$_POST['start_date'];
        $end_date=$_POST['end_date'];
        $maxday=$_POST['maxday'];
        $dayamount=$_POST['dayamount'];
        $yearamount=$_POST['yearamount'];
    }else{
        $id=getMyCookies("hospitalgrp");
        $id2=getMyCookies("datefr");
        $id3=getMyCookies("datetl");

        $query="select * from `tbpayhospitala` where `hospitalgrp`='$id' and `datefr`='$id2' and `datetl`='$id3'";
        $mysql=sql_query($query);
        $r=sql_fetch_array($mysql);

        $grpmenuaccessa=$r['hospitalgrp'];
        $strdesc=$r['strdesc'];
        $start_date=$r['datefr'];
        $end_date=$r['datetl'];
        $maxday=$r['maxday'];
        $dayamount=$r['dayamount'];
        $yearamount=$r['yearamount'];
    }

	// Membuat sebuah fungsi yang berguna untuk menyimpan data kedalam database
	function save(){
        global $grpmenuaccessa;
        global $strdesc;
        global $start_date;
        global $end_date;
        global $maxday;
        global $dayamount;
        global $yearamount;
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

        $id=getMyCookies("mealgrp");
        $id2=getMyCookies("datefr");
        $id3=getMyCookies("datetl");

        if(($id != $grpmenuaccessa || $id == "") && ($id2 != $start_date || $id2 == "") && ($id3 != $end_date || $id3 == "")){
            $sqlquery="SELECT * FROM `tbpayhospitala` WHERE `hospitalgrp`='$grpmenuaccessa' and `datefr`='$start_date' and `datetl`='$end_date'
                          AND `companyid`='$companyids'";
            $mysql=sql_query($sqlquery);
            $r=sql_fetch_array($mysql);
            if(!$r) {
                if ($id == "" && $id2 == "" && $id3 == "") {
                    if ($fndmenu > 0)
                        if ($arrmenuwrt[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery="INSERT INTO `tbpayhospitala` (`hospitalgrp`, `datefr`, `datetl`, `companyid`, `strdesc`, `maxday`,
                                  `dayamount`, `yearamount`, `updated`, `username`) VALUES ('$grpmenuaccessa', '$start_date', '$end_date',
                                  '$companyids', '$strdesc', '$maxday', '$dayamount', '$yearamount', '$now', '$keico_username')";
                        $aktif = 0;
                    } else $msg = "You don't have access to write data..";
                } else {
                    if ($fndmenu > 0)
                        if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery="update `tbpayhospitala` set `hospitalgrp`='$grpmenuaccessa', `datefr`='$start_date', `datetl`='$end_date',
                                  `strdesc`='$strdesc', `maxday`='$maxday', `dayamount`='$dayamount', `yearamount`='$yearamount',
                                  `updated`=NOW(), `username`='$keico_username' where `hospitalgrp`='$id' AND `datefr`='$id2' AND
                                  `datetl`='$id3'";

                        $aktif = 1;
                    } else $msg = "You don't have access to update data..";
                }
            } else $msg = "This group already exists in list..";
        }else{
            if ($fndmenu > 0)
                if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
            else $authorized = 0;

            if ($authorized==1){
                $sqlquery="update `tbpayhospitala` set `hospitalgrp`='$grpmenuaccessa', `datefr`='$start_date', `datetl`='$end_date',
                          `strdesc`='$strdesc', `maxday`='$maxday', `dayamount`='$dayamount', `yearamount`='$yearamount',
                          `updated`=NOW(), `username`='$keico_username' where `hospitalgrp`='$id' AND `datefr`='$id2' AND
                          `datetl`='$id3'";

                $aktif=1;
            }else{
                $msg="You don't have access to update data..";
            }
        }

        if ($msg == "") {
            $hasil = sql_query($sqlquery);
            if ($hasil) {
                if ($aktif == 0)  Log_User($module, $menu, $keico_username, "Add", $grpmenuaccessa);
                else Log_User($module, $menu, $keico_username, "Update", $grpmenuaccessa);

                if($aktif == 1) {
                    $query="UPDATE `tbempinfa` SET `payhospitalid`='$grpmenuaccessa' WHERE `payhospitalid`='$id'";
                    sql_query($query);
                }

                $msg = "Save process success..";

                echo "<script language=\"javascript\">alert('$msg'); window.location='$uri?menu=$valuemenu';</script>";
            } else $msg = "Save process fail..";
        }
	}

    $start_date=$start_date == ""? date("Y-m") . "-01": $start_date;
    $end_date=$end_date == ""? date("Y-m-d", mktime(0, 0, 0, date("m"), cal_days_in_month($CAL_GREGORIAN, date("m"), date("Y")), date("Y"))): $end_date;
?>
<html>
<head>
<title>Reimburse -> Hospital Table</title>
<?php echo $grabber; ?>
<script language="javascript">
    $(function() {
        $( "#datepicker" ).datepicker({
            changeYear:true,
            changeMonth:true,
            dateFormat: 'yy-mm-dd'
        });

        $( "#datepicker2" ).datepicker({
            changeYear:true,
            changeMonth:true,
            dateFormat: 'yy-mm-dd'
        });

        $( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
        $( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
    });

function URLSubmit(){
	document.frmHospital.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayhospitala.php&action=changelist';
	document.frmHospital.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	if (group.replace(" ","")!=""){
		if(confirm("Do yo want to save data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		alert ("Required data is empty...");
		return false;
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
		alert ("Required data is empty...");
	}
}
</script>
</head>

<body onLoad="<?php echo $event_clear;?>">
<p class="title_top_content">Hospital Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayhospitala.php" name="frmHospital">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Hospital Group</strong></td>
        <td width="723">
        <input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
        <span style="vertical-align:top;color:#F00000">*</span>
        </td>
      </tr>
      <tr>
        <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
            <input type="text" name="start_date" id="datepicker" value="<?php echo $start_date;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <input type="text" name="end_date" id="datepicker2" value="<?php echo $end_date;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
        </td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:10px"><strong>Payment Details</strong></td>
      	<td style="padding:0">
		<?php 
			if($based=="c"){$ya1="checked";}else{$ya1="";}
			if($fixmonth=="c"){$ya2="checked";}else{$ya2="";}
			if($othospital=="c"){$ya3="checked";}else{$ya3="";}
		?> 
        <table width=50% border=0>
          <tr>
            <td width=80% height="30"></td>
          </tr>
          <tr>
            <td width=80% height="35" valign="top">
            <input name='maxday' type='text' value="<?php echo $maxday;?>" size="5" maxlength='4' onKeyPress="return NumberOnly(event)">
            &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">Max Hospital day per year (d)</span></td>
          </tr>
          <tr>
            <td width=80% height="35" valign="top">
            <input name='dayamount' type='text' maxlength='11' value="<?php echo $dayamount;?>" onKeyPress="return CurrencyValue(event)">
            &nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Day (Rp)</span></td>
          </tr>
          <tr>
            <td width=80% height="25" valign="top">
            <input name='yearamount' type='text' maxlength='11' value="<?php echo $yearamount;?>" onKeyPress="return CurrencyValue(event)">&nbsp;&nbsp;&nbsp;<span style="color:#F00;font-size:12px;">per Year (Rp)</span></td>
          </tr>
        </table>
        </td>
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
            <input type="submit" name="save" class="button_add" value="Save" onClick="return saveClick();"<?php echo $dis;?>>
            <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=<?php echo $valuemenu; ?>'" class="button_delete">
            <input type="reset" name="clear" class="button_other" value="Clear">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      <span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Required</span>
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