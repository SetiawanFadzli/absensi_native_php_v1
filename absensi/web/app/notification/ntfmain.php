<?php
include "function_file/function_getsys.php";
getSystem();

/**
 * Edit : Rahim Pulungan
 * Date : 02 Oct 2015
 */

$keico_empid=getMyCookies("keico_empid");
$getdata=$_GET['data'];
$comp_select=getMyCookies("companyselect_" . getMyCookies('keico_username'));//load company
$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];
$companyid="";

if (strtolower(getMyCookies("keico_username"))=="admin"){
    $companyid=Cek_Access_ListComp("`tbempinfa`.`companyid`", getMyCookies('keico_username'));

    if (!empty($comp_select)){
        $comp= explode(",", $comp_select);
        $x=0;
        $companyA=$comp[$x];
    }
}elseif(strtolower(getMyCookies("keico_username")) <> "admin"){
    $qry="SELECT * FROM `tbempinfa` where `empid`='" . getMyCookies("keico_empid") . "'";
    $x=sql_query($qry);
    $fetch=sql_fetch_array($x);

    if ($fetch){
        $comp_select=$fetch['companyid'];
        if (!empty($comp_select)){
            $comp= explode(",", $comp_select);
            $x=0;
            $companyA=$comp[$x];
        }
    }
}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>
<?php echo $grabber;?>
<style type="text/css">
td{
    font-size:12px;
    font-family:Arial, Arial, "Trebuchet MS";
    font-weight:bold;
}

a{
    text-decoration: none;
}
</style>
</head>

<script type="text/javascript">
var stile = "top=150, left=250, width=1000, height=" + screen.height + " status=no, menubar=no, toolbar=no, scrollbar=no";

function Popup(apri) {
    window.open(apri, "", stile);
}

function clickit(link) {
    window.open(link,'leftFrame');
}
</script>

<body>
    <?php
        $comp_select_e=explode(",",$comp_select);
        $comp_select_name=$comp_select_e[1];
    ?>
    <p style="height:25px; line-height:25px; color:#FFF; background:#116B8D; border: 1px solid #CCC; padding: 0 5px; font-weight: bold;">
        <strong>List <?php echo $getdata."  >>  ".$comp_select_name;?></strong>
    </p>

    <br />

    <table width="625" height="100" border="0">
    <?php
        switch (strtolower($getdata)){
            case "visimisi":
                $strsql="SELECT * from `tbtvisimisia` where `companyid`='$comp_select'";
                $db=sql_query($strsql);
                while ($data=sql_fetch_array($db)){
                    echo "
                        <tr>
                        <td>";?>
                        <img src="function_file/function_setimage.php?action=company&id=<?php echo substr($data["companyid"],0,strpos($data["companyid"],","));?>" width="80" height="90" title="COMPANY LOGO" />
                        <?php
                        echo "
                            <span style='font-weight: bold;color: #900;'>$data[companyid]</span><br />
                            <td align=\"justify\"><u>Vision</u> : $data[visi] (posted by : $data[username])<br /></td>
                            <td align=\"justify\"><u>Mision</u> : $data[misi] (posted by : $data[username])<br /><br /></td>
                        </td>
                        </tr>";
                }
                //echo $test;
                break;

            case "policy":
                $strsql="SELECT * from `tbtcomppolicya` order by policyno ASC";
                $db=sql_query($strsql);


                while ($data=sql_fetch_array($db)){
                    echo "
                        <tr>
                            <td align=\"justify\"><u>$data[policyname]</u> --> $data[content] <font:larger>(posted by: $data[username], $data[updated])</font><br /><br /></td>
                        </tr>";
                }

                break;

            case "request":
                if (strtolower(getMyCookies("keico_username"))<>"everyone"){
                    $company=Cek_Access_ListComp("`tbempinfa`.`companyid`", getMyCookies('keico_username'));
                    $division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", getMyCookies('keico_username'));
                    $dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", getMyCookies('keico_username'));
                    $title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", getMyCookies('keico_username'));
                    $pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
                }

                if (!empty($comp_select)){
                    $companyids=" and (`tbempinfa`.`companyid`='$comp_select')";
                }

                //1. baca yang leave
                $now=date("Y-m-d");
                $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
                $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan
                $sql="SELECT * from `tbempinfa` inner join `tbaleavea` on `tbempinfa`.`empid`=`tbaleavea`.`empid`  where
                      ((`tbaleavea`.`approved`='' or `tbaleavea`.`approved` is null)/* or (`tbaleavea`.`approved2`='' or
                      `tbaleavea`.`approved2` is null)*/){$companyids}";

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.") ";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);

                if ($request<>0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/ijin.gif' align='absmiddle'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistleavepermita.php&ntf=Pending\" title=\"\">$request Leave Request</a>
                                <br /><br />
                            </td>
                        </tr>";
                }

                //2. baca manual input====================================================================================================================
                $sql="SELECT * from `tbempinfa` inner join `tbarawdata` on `tbempinfa`.`empid`=`tbarawdata`.`empid`  where `tbarawdata`.`nodeid`='0000000' and  (`tbarawdata`.`approved`='' or `tbarawdata`.`approved` is null){$companyids}";

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);

                if ($request<>0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/manual.gif' align='absmiddle'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistmanualinputsa.php&ntf=Pending&request=active\" title=\"\">$request Manual Input Request</a>
                                <br /><br />
                            </td>
                        </tr>";
                }
                //====================================================================================================================

                //3. baca overtime====================================================================================================
                $now=date("Y-m-d");
                $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
                $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan
				
                $sql="SELECT * from `tbempinfa` inner join `tbaovertimea` on `tbempinfa`.`empid`=`tbaovertimea`.`empid`  where ";
                $sql.=" (`tbaovertimea`.`approved`='' or `tbaovertimea`.`approved` is null) ";//{$companyids}

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND(".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($pos)) $sql.=" AND (".$pos.")";
				//echo $sql;
                $mys=sql_query($sql);
                $request=sql_num_rows($mys);

                if ($request<>0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/ot.gif' align='absmiddle'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistovertimea.php&ntf=Pending\" title=\"\">$request Overtime Request</a>
                                <br /><br />
                            </td>
                        </tr>";
                }

                //4. baca outpermit==================================================================================================
                $now=date("Y-m-d");
                $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
                $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan
                $sql="SELECT * from `tbempinfa` inner join `tbaoutpermita` on `tbempinfa`.`empid`=`tbaoutpermita`.`empid`  where ";
                $sql.="((`tbaoutpermita`.`approved`='' or `tbaoutpermita`.`approved` is null)/* or
                        (`tbaoutpermita`.`approved2`='' or `tbaoutpermita`.`approved2` is null)*/){$companyids}";

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);

                if ($request<>0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/ijin.gif' align='absmiddle'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistearlyouta.php&ntf=Pending\" title=\"\">$request Out Permit Request</a>
                                <br /><br />
                            </td>
                        </tr>";
                }

                //5. baca latepermit ====================================================================================================================
                $now=date("Y-m-d");
                $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
                $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan
                $sql="SELECT * from `tbalatepermita` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbalatepermita`.`empid` where ";
                $sql.=" ((`tbalatepermita`.`approved`='' or `tbalatepermita`.`approved` is null)/* or
                        (`tbalatepermita`.`approved2`='' or `tbalatepermita`.`approved2` is null)*/){$companyids}";

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);

                if ($request<>0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/late.gif' align='absmiddle'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistlatepermita.php&ntf=Pending\" title=\"\">$request Late Permit Request</a>
                                <br /><br />
                            </td>
                        </tr>";
                }
                //====================================================================================================================


                //6. baca transfer mutasi,promosi====================================================================================================================
                $now=date("Y-m-d");
                $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
                $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan
                $sql ="select * from `tbempinfa` inner join `tbemptransfera` on `tbempinfa`.`empid`= `tbemptransfera`.`empid` where";
                $sql.=" (`datet_transfer` BETWEEN '$tgl2' AND '$tgl1') AND (`tbemptransfera`.`approved` = '' or `tbemptransfera`.`approved`
                        is NULL){$companyids}";

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                //echo $sql;

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);



                if ($request!=0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/notes.gif' align='absmiddle'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftEmp.php')\"  class='iframe' href=\"Employee.php?menu=tbemplisttransfera.php?ntf=Pending&ktg=All\" title=\"\">$request Transfer Request</a>
                                <br /><br />
                            </td>
                        </tr>";
                }
                //================================================================================================================================================================================

                //7. baca award================================================================================================================================================================================
                $now=date("Y-m-d");
                $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
                $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan
                $sql ="select * from `tbempaward` inner join `tbempinfa` on `tbempinfa`.`empid`=
                `tbempaward`.`empid` where (`tbempaward`.`approved` = '' or `tbempaward`.`approved` is NULL) AND (`tgl` BETWEEN '$tgl2'
                AND '$tgl1'){$companyids}";

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);

                if ($request!=0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/award.png' align='absmiddle' height='27'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftEmp.php')\" class='iframe' href=\"employee.php?menu=tbempaward.php&ntf=pending\" title=\"\">$request Award Employee</a>
                                <br /><br />
                            </td>
                        </tr>";
                }
                //================================================================================================================================================================================

                //8. baca memorandum================================================================================================================================================================================
                $now=date("Y-m-d");
                $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
                $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan
                $sql ="select * from `tbempmemorandum` inner join `tbempinfa` on `tbempinfa`.`empid`=
                `tbempmemorandum`.`empid` where (`tbempmemorandum`.`approved` = '' or `tbempmemorandum`.`approved` is NULL) AND (`tgl` BETWEEN
                '$tgl2' AND '$tgl1'){$companyids}";

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);

                if ($request!=0){
                    /*echo "
                        <tr>
                            <td align=\"justify\"><img src='images/letter.png' align='absmiddle' height='27'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftEmp.php')\" class='iframe' href=\"employee.php?menu=tbempmemorandum.php&ntf=pending\" title=\"\">$request Memorandum Employee</a>
                                <br /><br />
                            </td>
                        </tr>";*/
                }
                //================================================================================================================================================================================

                //9. baca retired/resigm================================================================================================================================================================================
                /*$sql ="select * from `tbempresret` inner join `tbempinfa` on `tbempinfa`.`empid`=
                `tbempresret`.`empid` where (`tbempresret`.`approved` = '') and `tbempresret`.`immadiate` = '".$keico_empid."'";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);
                if ($request!=0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/letter.png' align='absmiddle' height='27'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftEmp.php')\" class='iframe' href=\"employee.php?menu=tbempresreta.php&ntf=pending\" title=\"\">$request Resign/Retired Employee</a>
                                <br /><br />
                            </td>
                        </tr>";
                }*/
                //================================================================================================================================================================================

                //10. baca training=======================================================================================================
                $sql ="select * from `tbempinfa` inner join `tbtrarequesta` on `tbempinfa`.`empid`=
                `tbtrarequesta`.`empid` where (`tbtrarequesta`.`approved` = '' or `tbtrarequesta`.`approved` is NULL/* or `tbtrarequesta`.`approved2` = '' or `tbtrarequesta`.`approved2` is NULL*/){$companyids}";

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);
                if ($request!=0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/letter.png' align='absmiddle' height='27'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftTraining.php')\" class='iframe' href=\"training.php?menu=tbtralistrequesta.php&ntf=pending\" title=\"\">$request Training Employee</a>
                                <br /><br />
                            </td>
                        </tr>";
                }
                //========================================================================================================================

                //10. baca recruitment=======================================================================================================
                $sql ="select * from `tbempinfa` inner join `tbrctrequesta` on `tbempinfa`.`empid`=
                `tbrctrequesta`.`empid` where (`tbrctrequesta`.`flags` = '' or `tbrctrequesta`.`flags` is NULL){$companyids}";

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);
                if ($request!=0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/letter.png' align='absmiddle' height='27'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftRecruit.php')\" class='iframe' href=\"recruitment.php?menu=tbrctlistrequesta.php&ntf=pending\" title=\"\">$request Recruitment Employee</a>
                                <br /><br />
                            </td>
                        </tr>";
                }
                //========================================================================================================================

                //11 BACA Reentry
                    $now=date("Y-m-d");
                $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
                $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan
                $sql="SELECT * from `tbareentrypera` inner join `tbempinfa` on `tbempinfa`.`empid`=`tbareentrypera`.`empid` where ";
                $sql.=" ((`tbareentrypera`.`approved`='' or `tbareentrypera`.`approved` is null)/* or
                        (`tbareentrypera`.`approved2`='' or `tbareentrypera`.`approved2` is null)*/){$companyids}";

                if (strtolower(getMyCookies("keico_username")) == "everyone"){
                    $sql.=" and (`tbempinfa`.`supervisor`='" . getMyCookies("keico_empid") . "') ";
                }

                if (!empty($company)) $sql.=" AND (".$company.")";
                if (!empty($division)) $sql.=" AND (".$division.")";
                if (!empty($dept)) $sql.=" AND (".$dept.")";
                if (!empty($title)) $sql.=" AND (".$title.")";

                $mys=sql_query($sql);
                $request=sql_num_rows($mys);

                if ($request<>0){
                    echo "
                        <tr>
                            <td align=\"justify\"><img src='images/late.gif' align='absmiddle'> &nbsp; &nbsp;
                                <a target='mainFrame' onClick=\"clickit('mainLeftTas.php')\" class='iframe' href=\"attendance.php?menu=tbalistreentrypermita.php&ntf=Pending\" title=\"\">$request Re Entry Permit Request</a>
                                <br /><br />
                            </td>
                        </tr>";
                }
                //====================================================================================================================


            break;
        }


    ?>
    </table>

    <br /><br /><br />

    <input type="hidden" name="btnclose" id="btnclose" class="button_delete" onClick="window.close();" value="Close" />
</body>
</html>