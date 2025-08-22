<?php
/**
 * Edit : Rahim Pulungan
 * Date : 02 Oct 2015
 */

    include 'common/function/function.php';
    include "function_file/function_pass.php";
    include "function_file/function_crypt.php";
    include 'function_file/function_cookies.php';
    require "function_file/function_CekAccess.php";

    $companyids=getMyCookies("companyselect_" . getMyCookies('keico_username'));//load company

    $keico_empid=getMyCookies("keico_empid");
    $username=str_replace(" ", "", trim(getMyCookies('keico_username')));

    if (strtolower(getMyCookies("keico_username"))<>"everyone"){
        $company=Cek_Access_ListComp("`tbempinfa`.`companyid`", getMyCookies('keico_username'));
        $division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", getMyCookies('keico_username'));
        $dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", getMyCookies('keico_username'));
        $title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", getMyCookies('keico_username'));
        $pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
    }

    $company="";
    if (strtolower(getMyCookies("keico_username"))=="admin"){
        $company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $username);

        if (empty($company)) {
            $company="`tbtcomppolicya`.`company`='" . $company . "'";
            $company2="[tbtcomppolicya].[company]='" . $company . "'";
        }
    }

    if (!empty($companyids)){ //untuk otorisasi kalo hanya pilih department itu aja...
        $companyid=" and (`tbempinfa`.`companyid`='$companyids')";
        $companyid2=" and ([tbempinfa].[companyid]='$companyids')";
    }

    $request=0;

    //baca yang request
    //1. baca yang leave
    $sql="SELECT * from `tbempinfa` inner join `tbaleavea` on `tbempinfa`.`empid`=`tbaleavea`.`empid`
          where ((`tbaleavea`.`approved`='' or `tbaleavea`.`approved` is null)/* or (`tbaleavea`.`approved2`=''
          or `tbaleavea`.`approved2` is null)*/){$companyid}";

    if (strtolower($username) == 'everyone') $sql.=" and (`tbempinfa`.`supervisor`='" . $username . "') ";
    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $ada=sql_fetch_array($Rquery);
    $request=sql_num_rows($Rquery);
    //echo "Leave " . $request . "<br />";
    if ($request != 0) SendSMS("Leave", $sql);

    sql_free_result($Rquery);

    //2. baca manual input
    $sql="SELECT `tbempinfa`.`empid` from `tbempinfa` inner join `tbarawdata` on `tbempinfa`.`empid`=`tbarawdata`.`empid`
        where `tbarawdata`.`nodeid`='0000000' and ((`tbarawdata`.`approved`='' and `tbarawdata`.`notapproved`='') or
        (`tbarawdata`.`approved` is null and `tbarawdata`.`notapproved` is null)){$companyid}";

    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $request+=sql_num_rows($Rquery);
    //echo "Manual Input " . $request . "<br />";
    if (sql_num_rows($Rquery)!=0) SendSMS("ManualInput", $sql);

    sql_free_result($Rquery);

    //3. baca overtime
    $now=date("Y-m-d");
    $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
    $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan

    $sql="SELECT `tbempinfa`.`empid` from `tbempinfa` inner join `tbaovertimea` on `tbempinfa`.`empid`=
         `tbaovertimea`.`empid` where ((`tbaovertimea`.`approved`='' or `tbaovertimea`.`approved` is null)
          /* or (`tbaovertimea`.`approved2`='' or `tbaovertimea`.`approved2`is null)*/){$companyid}";

    if (strtolower($username) == 'everyone') $sql.=" and (`tbempinfa`.`supervisor`='" . $username . "') ";
    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $request+=sql_num_rows($Rquery);
    //echo "Overtime " . $request . "<br />";
    if (sql_num_rows($Rquery)!=0) SendSMS("Overtime", $sql);

    sql_free_result($Rquery);

    //4. baca outpermit
    $now=date("Y-m-d");
    $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
    $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan

    $sql="SELECT `tbempinfa`.`empid`,`tbaoutpermita`.`datet` from `tbempinfa` inner join `tbaoutpermita` on
        `tbempinfa`.`empid`=`tbaoutpermita`.`empid` where ((`tbaoutpermita`.`approved`='' or
        `tbaoutpermita`.`approved` is null)/* or (`tbaoutpermita`.`approved2`='' or `tbaoutpermita`.`approved2`
        is null)*/){$companyid}";

    if (strtolower($username) == 'everyone') $sql.=" and (`tbempinfa`.`supervisor`='" . $username . "') ";
    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $request+=sql_num_rows($Rquery);
    //echo "Out Permit " . $request . "<br />";
    if (sql_num_rows($Rquery)!=0) SendSMS("OutPermit", $sql);

    sql_free_result($Rquery);

    //5. baca latepermit
    $now=date("Y-m-d");
    $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
    $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan

    $sql="SELECT * from `tbempinfa` inner join `tbalatepermita` on `tbempinfa`.`empid`=`tbalatepermita`.`empid`
        where ((`tbalatepermita`.`approved`='' or `tbalatepermita`.`approved` is null)/* or (`tbalatepermita`.`approved2`=''
        or `tbalatepermita`.`approved2` is null)*/){$companyid}";

    if (strtolower($username) == 'everyone') $sql.=" and (`tbempinfa`.`supervisor`='" . $username . "') ";
    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $request+=sql_num_rows($Rquery);
    //echo "Late Permit " . $request . "<br />";
    if (sql_num_rows($Rquery)!=0) SendSMS("LatePermit", $sql);

    sql_free_result($Rquery);

    //5. baca reentry
    $now=date("Y-m-d");
    $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
    $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan

    $sql="SELECT * from `tbempinfa` inner join `tbareentrypera` on `tbempinfa`.`empid`=`tbareentrypera`.`empid`
          where ((`tbareentrypera`.`approved`='' or `tbareentrypera`.`approved` is null)/* or (`tbareentrypera`.`approved2`=''
          or `tbareentrypera`.`approved2` is null)*/){$companyid}";

    if (strtolower($username) == 'everyone') $sql.=" and (`tbempinfa`.`supervisor`='" . $username . "') ";
    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $request+=sql_num_rows($Rquery);
    //echo "Re-Entry Permit " . $request . "<br />";
    if (sql_num_rows($Rquery)!=0) SendSMS("ReEntry", $sql);

    sql_free_result($Rquery);

    //6. baca transfer
    $now=date("Y-m-d");
    $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
    $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan

    $sql ="select `tbempinfa`.`empid` from `tbempinfa` inner join `tbemptransfera` on
        `tbempinfa`.`empid`=`tbemptransfera`.`empid` where (`datet_transfer` BETWEEN
        '$tgl2' AND '$tgl1') AND (`tbemptransfera`.`approved` = '' OR `tbemptransfera`.`approved`
        is null){$companyid}";

    if (strtolower($username) == 'everyone') $sql.=" and (`tbempinfa`.`supervisor`='" . $username . "') ";
    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $request+=sql_num_rows($Rquery);
    //echo "Emp. Transfer " . $request . "<br />";
    if (sql_num_rows($Rquery)!=0) SendSMS("Transfer", $sql);

    sql_free_result($Rquery);

    //karena suka ada data yang kosong maka cek deh, klo ada hapus
    $query5="delete from `tbsmsoutbox` where `TextDecoded`=''";
    $Rquery=sql_query($query5);
    sql_free_result($Rquery);

    //award
    $now=date("Y-m-d");
    $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
    $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan

    $sql ="select `tbempinfa`.`empid` from `tbempinfa` inner join `tbempaward` on
        `tbempinfa`.`empid`=`tbempaward`.`empid` where (`tbempaward`.`approved` = ''
        OR `tbempaward`.`approved` is null) AND (`tgl` BETWEEN '$tgl2' AND '$tgl1')
        {$companyid}";

    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $ada=sql_fetch_array($Rquery);
    $request+= sql_num_rows($Rquery);

    if (sql_num_rows($Rquery)!=0) SendSMS("Leave", $sql);

    sql_free_result($Rquery);

    //memorandum
    $now=date("Y-m-d");
    $tgl1=date("Y-m-d", strtotime($now) + (86400 * 14)); // + 3hari kedepan
    $tgl2=date("Y-m-d", strtotime($now) - (86400 * 14)); // - 7hari kedepan

    $sql ="select `tbempinfa`.`empid` from `tbempinfa` inner join `tbempmemorandum` on
        `tbempinfa`.`empid`=`tbempmemorandum`.`empid` where (`tbempmemorandum`.`approved` = ''
        OR `tbempmemorandum`.`approved` is null) AND (`tgl` BETWEEN '$tgl2' AND '$tgl1')
        {$companyid}";

    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $ada=sql_fetch_array($Rquery);

    if (sql_num_rows($Rquery)!=0) SendSMS("Leave", $sql, "Leave", $sql2);

    sql_free_result($Rquery);

    //training
    $sql ="select * from `tbempinfa` inner join `tbtrarequesta` on `tbempinfa`.`empid`=`tbtrarequesta`.`empid` where
          ((`tbtrarequesta`.`approved` = '' or `tbtrarequesta`.`approved` is NULL)/* or (`tbtrarequesta`.`approved2` = ''
          or `tbtrarequesta`.`approved2` is NULL)*/){$companyid}";

    if (strtolower($username) == 'everyone') $sql.=" and (`tbempinfa`.`supervisor`='" . $username . "') ";
    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $ada=sql_fetch_array($Rquery);
    $request+= sql_num_rows($Rquery);

    if (sql_num_rows($Rquery)!=0) SendSMS("Training", $sql);

    sql_free_result($Rquery);

    //recruitment
    $sql ="select * from `tbempinfa` inner join `tbrctrequesta` on `tbempinfa`.`empid`=`tbrctrequesta`.`empid`
          where (`tbrctrequesta`.`flags` = '' or `tbrctrequesta`.`flags` is NULL){$companyid}";

    if (strtolower($username) == 'everyone') $sql.=" and (`tbempinfa`.`supervisor`='" . $username . "') ";
    if (!empty($company)) $sql.=" AND (".$company.")";
    if (!empty($division)) $sql.=" AND (".$division.")";
    if (!empty($dept)) $sql.=" AND (".$dept.")";
    if (!empty($pos)) $sql.=" AND (".$pos.")";

    $Rquery=sql_query($sql);
    $ada=sql_fetch_array($Rquery);
    $request+= sql_num_rows($Rquery);

    if (sql_num_rows($Rquery)!=0) SendSMS("Recruitment", $sql);

    sql_free_result($Rquery);

    function SendSMS($desc, $query, $code="", $query2=""){
        /*$now=date('Y-m-d');

        $print='';
        $print2='';
        $companysms='';
        $divisionsms='';
        $deptsms='';
        $titlesms='';
        $nohp='';
        $empidsms='';
        $inthp=0;

        $sqlquery="SELECT * FROM `tbsecusernamea`";
        $Rquery=sql_query($sqlquery);
        while($data=sql_fetch_array($Rquery)){
            if ($data['empid']!=''){	//klo gak ada nomor empidnya berarti gak dikirim sms
                $sqlquery1="SELECT * FROM ``tbseccompaccessa` WHERE `grpcompaccessa`='".$data['grpcompaccessa']."'";
                $Rquery1=sql_query($sqlquery1);
                while($data1=sql_fetch_array($Rquery1)){
                    if ($data1['active']=='c'){
                        if ($data1['sectionstatus']=="company") {
                            $icompanysms++;
                            if ($icompanysms > 1) {$companysms=$companysms." OR "; $companysms2=$companysms2." OR ";}
                            $companysms=$companysms." (`tbempinfa`.`companyid` LIKE '%".$data1['sectionname']."%')";
                            $companysms2=$companysms2." ([tbempinfa].[companyid] LIKE '%".$data1['sectionname']."%')";
                        } else if ($data1['sectionstatus']=="division") {
                            $idivisionsms++;
                            if ($idivisionsms > 1) {$divisionsms=$divisionsms." OR "; $divisionsms2=$divisionsms2." OR ";}
                            $divisionsms=$divisionsms." (`tbempinfa`.`divisionid` LIKE '%".$data1['sectionname']."%')";
                            $divisionsms2=$divisionsms2." ([tbempinfa].[divisionid] LIKE '%".$data1['sectionname']."%')";
                        } else if ($data1['sectionstatus']=="dept") {
                            $ideptsms++;
                            if ($ideptsms > 1) {$deptsms=$deptsms." OR "; $deptsms2=$deptsms2." OR ";}
                            $deptsms=$deptsms." (`tbempinfa`.`deptid` LIKE '%".$data1['sectionname']."%')";
                            $deptsms2=$deptsms2." ([tbempinfa].[deptid] LIKE '%".$data1['sectionname']."%')";
                        } else if ($data1['sectionstatus']=="title") {
                            $ititlesms++;
                            if ($ititlesms > 1) {$titlesms=$titlesms." OR "; $titlesms2=$titlesms2." OR ";}
                            $titlesms=$titlesms." (`tbempinfa`.`titleid` LIKE '%".$data1['sectionname']."%')";
                            $titlesms2=$titlesms2." ([tbempinfa].[titleid] LIKE '%".$data1['sectionname']."%')";
                        }
                    }
                }//end while

                if (!empty($companysms)){
                    $print.=" AND (".$companysms.")";
                    $print2.=" AND (".$companysms2.")";
                }

                if (!empty($divisionsms)){
                    $print.=" AND (".$divisionsms.")";
                    $print2.=" AND (".$divisionsms2.")";
                }

                if (!empty($deptsms)){
                    $print.=" AND (".$deptsms.")";
                    $print2.=" AND (".$deptsms2.")";
                }

                if (!empty($titlesms)){
                    $print.=" AND (".$titlesms.")";
                    $print2.=" AND (".$titlesms2.")";
                }

                //status $print tidak diketahui mengarah kemana
                $q=sql_query($print, $print2);
                while($m=sql_fetch_array($q)){
                    $empidsms=$m['empid'];
                    $namesms=$m['firstname']." ".$m['midlename']." ".$m['lastname'];
                    $datet=$m['datet'];
                    $during=$m['during'];
                    //dapatkan empid svp-nya (data dari user yang di query)
                    if (!empty($m['supervisor'])){
                        $l="select `homehp` from `tbemppersinfa` where `empid`='".$m['supervisor']."'";
                        $qq=sql_query($l);
                        $mm=sql_fetch_array($qq);
                        if (!empty($mm['homehp'])){
                            $inthp++;
                            $nohp[$inthp]=$mm['homehp'];
                        }
                    }

                    //dapatkan empid svp-nya (data dari user security)
                    if (!empty($data['empid'])){
                        $l="select `homehp` from `tbemppersinfa` where `empid`='".$data['empid']."'";
                        $qq=sql_query($l);
                        $mm=sql_fetch_array($qq);
                        if (!empty($mm['homehp'])){
                            $inthp++;
                            $nohp[$inthp]=$mm['homehp'];
                        }
                    }

                    //load alat
                    $q="select `ID` from `tbsmsphones`";
                    $r=sql_query($q);
                    $mm=sql_fetch_array($r);
                    $phone=$mm['ID'];

                    //lalu kirim sms
                    for ($inti=1;$inti<=count($nohp);$inti++){
                        //cek dulu ke tabel hr_noti jadi tidak dikirim berulang2
                        $query5="select * from `tbnotisendsmsa` where `empid`='$empidsms' and
                                `identic`='$datet' and `codeid`='$code' and `notification`='$desc' and
                                `subject`='$desc' and `empids`='$nohp[$inti]'";
                        $mysql5=sql_query($query5);
                        $mm=sql_fetch_array($mysql5);
                        if (!$mm){
                            if ($nohp[$inti]<>''){
                                //simpan ke tabel tbnotisendsmsa
                                $query5="INSERT INTO `tbnotisendsmsa` (`empid`,`name`,`identic`,`codeid`,`notification`,`subject`";
                                $query5.=",`smsfrom`,`messages`, `empids`,`dateexecuted`,`username`,`updated`) VALUES ";
                                $query5.=" ('".$empidsms."','".$namesms."', '".$datet."'";
                                $query5.=",'".$code."','".$desc."','".$desc."'";
                                $query5.=",'".$phone."','".$emailm."','".$nohp[$inti]."'";
                                $query5.=",'$now','system', '$now')";
                                $mysql5=sql_query($query5);

                                //Kirim SMS ke DB SMS Gateway
                                $sqlquery ="INSERT INTO `tbsmsoutbox` (`UpdatedInDB`, `InsertIntoDB`, `SendingDateTime`, `Text`";
                                $sqlquery.=", `DestinationNumber`, `Coding`, `UDH`, `Class`, `TextDecoded`, `ID`, `MultiPart`, ";
                                $sqlquery.="`RelativeValidity`, `SenderID`, `SendingTimeOut`, `DeliveryReport`, `CreatorID`) ";
                                $sqlquery.="VALUES (CURRENT_TIMESTAMP, '0000-00-00 00:00:00', '0000-00-00 00:00:00', NULL, ";
                                $sqlquery.="'$nohp[$inti]', 'Default_No_Compression', NULL, '-1', '".$empidsms.", ".$namesms.", ";
                                $sqlquery.=$desc.", ".$datet.", ".$during."', NULL, 'false', '-1', '$phone', '0000-00-00 00:00:00',
                                $sqlquery.="'default', 'system')";

                                //Kirim SMS ke DB SMS Gateway
                                $sqlquery2 ="INSERT INTO [tbsmsoutbox] ([UpdatedInDB], [InsertIntoDB], [SendingDateTime]";
                                $sqlquery2.=", [DestinationNumber], [Coding], [Class], [TextDecoded], [MultiPart], [RelativeValidity]";
                                $sqlquery2.=", [SenderID], [SendingTimeOut], [DeliveryReport], [CreatorID]) VALUES (CURRENT_TIMESTAMP";
                                $sqlquery2.=", CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '$nohp[$inti]', 'Default_No_Compression'";
                                $sqlquery2.=", '-1', '".$empidsms.",".$namesms.",".$desc.",".$datet.",".$during."', 'false', '-1'";
                                $sqlquery2.=", '$phone', CURRENT_TIMESTAMP, 'default', 'system')";

                                $Rquery=sql_query($sqlquery);
                                sql_free_result($Rquery);
                            }
                        }

                    }//end for
                }//end while
            }//endif
        } */
    }

    if($request <> 0){
        $bg_color_active_records="#ffffff";
    }else{
        $bg_color_active_records="#116B8D";
    }
?>

<div style="float: left; width: 1px; line-height: 28px; color: #fff;">.:</div>
<div style="float: left; width:95%">
    <marquee  behavior="scroll" loop="-1" direction="left" scrolldelay="30" scrollamount="1" onmouseout="this.start()" onmouseover="this.stop()">
        <?php if($request > 0){ ?>
        <div id='request'>
            <a class="iframe"  href="javascript:Popup('notification.php?menu=ntfmain.php&data=request')" ><?php if (strtolower(getMyCookies("keico_username"))!="guest"){ if ($request<>0) { ?> <font style="font-size:13px"><b><?php echo $request;?> Active Request</b></font><?php }} ?></a>
        </div>
        <?php } else { ?>
            <!-- <div id='request'>
                <font style="font-size:13px; color: #116B8D;"><b>Request Empty</b></font>
            </div> -->
        <?php } ?>
    </marquee>
</div>
<div style="float: right; width: 1px; line-height: 28px; color: #fff;">:.</div>
<div style="clear: both;"></div>

						
	