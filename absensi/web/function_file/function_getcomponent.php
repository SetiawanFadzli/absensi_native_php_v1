<?php
//karena untuk SGL saya sengaja urutkan function yang dipakai
//by toto 18 Feb 2016
//1. basic untuk Salary
function salary($v = 0){
    global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
    global $datepicker; global $datepicker2; global $countWork; global $totalmasuk;global $basicsalary;

    $desc[$h]=$r2['desc' . $i];

    if(floatval($r2["amount" . $i]) > 0) $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else $amount[$h]=$salary;
	
	
	//echo "gaji ".$amount[$h]."<br>";
	$basicsalary=$amount[$h];
    // Karyawan Baru mendapatkan upah harian
	//dari tanggal dia masuk sampai tanggal cuttof ada berapa hari
	//maka kalikan
    if($datepicker <= $r["hiredate"] && $datepicker2 >= $r["hiredate"]){
        $normal=0;
        $st=strtotime($r["hiredate"]);
        $nd=strtotime($datepicker2);
        for($n=$st; $n <= $nd; $n+=86400){
            $day=strtolower(date("D", $n));
			$normal++;
            //if($day != "sun" && $day != "sat") $normal++;
        }

        $feeDay=$amount[$h] / $countWork;	
		//echo "upah ".$feeDay."=".$amount[$h] ."/". $countWork."<br>";			
        $amount[$h]=$feeDay * $normal;
		//echo "hasil ".$amount[$h]."=".$feeDay ."*". $normal;
    }
	
	
	//karyawan resign		
	//dihitung dari tanggal start cuttof sampai tanggal dia resign
	//tgl resign gak diambil ya
	if($datepicker <= $r["resigndate"] && $datepicker2 >= $r["resigndate"]){
        $normal=0;
        $st=strtotime($datepicker);
        $nd=strtotime($r["resigndate"]);
        for($n=$st; $n <= $nd; $n+=86400){
            $day=strtolower(date("D", $n));
			$normal++;
            //f($day != "sun" && $day != "sat") $normal++;
        }
		
		if ($normal>0){
			$normal=$normal-1;
		}
        $feeDay=$amount[$h] / $countWork;	
		
        $amount[$h]=$feeDay * $normal;
    }
		
    if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}

//2. Title allowance
function title_allowance($v = 0){
    global $desc; global $amount; global $i; global $datepicker; global $datepicker2; global $statement;
    global $YT; global $h; global $r; global $r2; global $companyids; global $countWork; global $fixM;
    global $workNormal;global $inctx; global $incth; global $inctxth; global $dectx; global $decun; global $title_allowance;
	global $temp_titleallw;

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $grp = $r['payjobid'];

        $query = "SELECT `fixamount` FROM `tbpayjobalwa` WHERE `jobgroup`='$grp' AND `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
					
					
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);
        $fix=floatval(decrypt($r3["fixamount"]));
        $amount[$h]= $fix;		
    }

    $temp_titleallw=$amount[$h];
	if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}
//3. Family Allowance
function family_allowance($v = 0){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $r2; global $i; global $r; global $desc; global $amount;
    global $datepicker; global $datepicker2; global $companyids; global $temp_familyallw;

    $desc[$h]=$r2['desc' . $i];

    if(floatval($r2["amount" . $i]) > 0)
        $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else {		
        //$num=0; $num2=0; $count=0;
		$count=1;
        /*$query="SELECT * FROM `tbempfamilya` WHERE (`status_family`='wife' OR `status_family`='husband' OR `status_family`='children')
                    AND `empid`='".$r["empid"]."' ORDER BY `status_family` DESC, `born` ASC";
        $exec=sql_query($query);
        while($ROW=sql_fetch_array($exec)){
            $lenChild=intval($r["max_family"]) - 1;
            $lenChild=$lenChild > 0 ? $lenChild: 0;

            if(strtolower($ROW["status_family"]) == "children"){
                $num++;

                $age=floor((strtotime($datepicker2) - strtotime($ROW["born"])) / (86400 * 365));

                if($num <= $lenChild && $ROW["tgl_input"] <= $datepicker2 && $age < 24) $count++;
            }

            if(strtolower($ROW["status_family"]) == "husband" || strtolower($ROW["status_family"]) == "wife"){
                $num2++;

                if($num2 <= 1 && $ROW["tgl_input"] <= $datepicker2) $count++;
            }
        }*/

        $family=$r["payfamid"];
        $query="SELECT `fixamount` FROM `tbpayfamilyalwa` WHERE `famgroup`='$family' AND `datefr`<='$datepicker' AND
                    `datetl`>='$datepicker2' AND `companyid`='$companyids'";
        $exec=sql_query($query);
        $ROW=sql_fetch_array($exec);
        $fix=floatval(decrypt($ROW["fixamount"]));
        $amount[$h]=$count * $fix;
    }
	$temp_familyallw=$amount[$h];
    if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}

//4. Function Alloawance
function fungsional_allowance($v = 0){
    global $desc; global $amount; global $i; global $datepicker; global $datepicker2; global $statement;
    global $YT; global $h; global $r; global $r2; global $companyids; global $countWork; global $fixM;
    global $workNormal;global $inctx; global $incth; global $inctxth; global $dectx; global $decun; global $temp_functallw;

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $grp = $r['fanctgrp_allw'];

        $query = "SELECT `fixamount` FROM `tbpayfunctionalwa` WHERE `functiongrp`='$grp' AND `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
					
		
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);		
        $fix=floatval(decrypt($r3["fixamount"]));
		
		
        $amount[$h]= $fix;
    }

    $temp_functallw=$amount[$h];
    if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}
//5. Port Office Allowance
function Port_Off_Allowance($v = 0){
    global $desc; global $amount; global $i; global $datepicker; global $datepicker2; global $statement;
    global $YT; global $h; global $r; global $r2; global $companyids; global $countWork; global $fixM;
    global $workNormal;global $inctx; global $incth; global $inctxth; global $dectx; global $decun; global $temp_portoffallw;

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $grp = $r['portoffgrp_allw'];

        $query = "SELECT `fixamount` FROM `tbpayportalwa` WHERE `portgrp`='$grp' AND `datefr` <='$datepicker' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
		
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);		
        $fix=floatval(decrypt($r3["fixamount"]));
        $amount[$h]= $fix;
    }

    $temp_portoffallw=$amount[$h];
    if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}
//6. BPJS ALLW
function BPJSALW(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $salary; global $leveltrk; global $desc; global $amount; global $i; global $FROM_date;
    global $to_date; global $to_month; global $to_years; global $datepicker; global $datepicker2;
    global $FROM_month; global $r2; global $inctx; global $incth; global $dectx; global $inctxth;
    global $FROM_years; global $salarys; global $category; global $periode; global $idjamsostek;
    global $tblhist; global $fieldhist; global $maritalcid; global $r; global $decun; global $h;
    global $upah_pokok; global $bpjs; global $bpjs_active; global $bpjs_date; global $upahsgl;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    elseif(((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)) &&
        $datepicker2 >= "2015-07-01"){
        $bpjs="";

        if (getAllowance() > 0){
			if($datepicker < $r["resigndate"] && $datepicker2 > $r["resigndate"]){
				$amount[$h]=0;
			}else{
				//$prc=floatval($r2['perc'.$i]);
				//untuk JK = 0.24 %
				$amount[$h]=round((0.24 * $upahsgl)/100);
				
				//echo "201 ".$amount[$h]."=0.24 * ".$upahsgl."<br>";
				//JKM = 0.3 %
				$amount[$h]+=round((0.3 * $upahsgl)/100);
				
				//echo "205 ".$amount[$h]."=0.3 * ".$upahsgl."<br>";
				//keduanya di kali upah
				
				//selanjutnya untuk BPJS comp yang 4 %
				//dikali maksimal JPK yang di pph parameter			
				$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker2'
							AND `datetl`>='$datepicker2'";
				$mysql3=sql_query($query);
				$r3=sql_fetch_array($mysql3);
				if ($r3){
					$jpk=$r3['jsostekjpk'];				
					if($upahsgl >= $jpk) {
						$ramount = round(($jpk * 4) /100);
						//echo "218 ".$ramount."=".$jpk." 4/100<br>";
					}else{
						$ramount = round(($upahsgl * 4) / 100);
						//echo "221 ".$ramount."=".$upahsgl." 4/100<br>";
					}
					$amount[$h]+=$ramount;
				} 
				
				//echo "sadas ".$amount[$h]."==".$upahsgl."<br>";
			}
        }
    }
	
    getTxnThnD($amount[$h]);
}

//7. BPJS ALLW NON; yang karyawan ikut tenaga kerja tetapi yang bpjs 4% tidak dapat
function BPJSALW_NON(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $salary; global $leveltrk; global $desc; global $amount; global $i; global $FROM_date;
    global $to_date; global $to_month; global $to_years; global $datepicker; global $datepicker2;
    global $FROM_month; global $r2; global $inctx; global $incth; global $dectx; global $inctxth;
    global $FROM_years; global $salarys; global $category; global $periode; global $idjamsostek;
    global $tblhist; global $fieldhist; global $maritalcid; global $r; global $decun; global $h;
    global $upah_pokok; global $bpjs; global $bpjs_active; global $bpjs_date; global $upahsgl;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;
	//echo "masuk sini bpjsallw <br>";
    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    elseif(((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)) &&
        $datepicker2 >= "2015-07-01"){
        $bpjs="";

        if (getAllowance() > 0){
			if($datepicker < $r["resigndate"] && $datepicker2 > $r["resigndate"]){
				$amount[$h]=0;
			}else{
				//$prc=floatval($r2['perc'.$i]);
				//untuk JK = 0.24 %
				$amount[$h]=round((0.24 * $upahsgl)/100);
				
				//echo "201 ".$amount[$h]."=0.24 * ".$upahsgl."<br>";
				//JKM = 0.3 %
				$amount[$h]+=round((0.3 * $upahsgl)/100);
				
				//echo "205 ".$amount[$h]."=0.3 * ".$upahsgl."<br>";
				//keduanya di kali upah
				//echo "sadas ".$amount[$h]."==".$upahsgl."<br>";
				
				//echo "ammount ".$amount[$h]." upahnya ".$upahsgl."<br>";
			}
        }
    }
	
    getTxnThnD($amount[$h]);
}


function BPJSDED(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $salary; global $leveltrk; global $desc; global $amount; global $i; global $FROM_date;
    global $to_date; global $to_month; global $to_years; global $datepicker; global $datepicker2;
    global $FROM_month; global $r2; global $inctx; global $incth; global $dectx; global $inctxth;
    global $FROM_years; global $salarys; global $category; global $periode; global $idjamsostek;
    global $tblhist; global $fieldhist; global $maritalcid; global $r; global $decun; global $h;
    global $upah_pokok; global $bpjs; global $bpjs_active; global $bpjs_date; global $upahsgl;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    elseif(((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)) &&
        $datepicker2 >= "2015-07-01"){
        $bpjs="";

        if (getAllowance() > 0){
			if($datepicker < $r["resigndate"] && $datepicker2 > $r["resigndate"]){
				$amount[$h]=0;
			}else{
				//$prc=floatval($r2['perc'.$i]);
				//untuk JK = 0.24 %
				$amount[$h]=round((0.24 * $upahsgl)/100);
				//JKM = 0.3 %
				$amount[$h]+=round((0.3 * $upahsgl)/100);
				//keduanya di kali upah
				
				//selanjutnya untuk BPJS comp yang 4 %
				//dikali maksimal JPK yang di pph parameter
				
				
				$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker2'
							AND `datetl`>='$datepicker2'";
				$mysql3=sql_query($query);
				$r3=sql_fetch_array($mysql3);
				if ($r3){
					$jpk=$r3['jsostekjpk'];
					
					//bpjs company 4 %
					if($upahsgl >= $jpk) {
						$ramount = round(($jpk * 4) /100);
					}else{
						$ramount = round(($upahsgl * 4) / 100);
					}
					$amount[$h]+=$ramount;
					
					//bpjs employee 1%
					if($upahsgl >= $jpk) {
						$ramount = round(($jpk * 1) /100);
					}else{
						$ramount = round(($upahsgl * 1) / 100);
					}
					$amount[$h]+=$ramount;
				} 
			}
        }
    }
	
    getTxnThnD($amount[$h]);
}

function BPJSDED_NON(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $salary; global $leveltrk; global $desc; global $amount; global $i; global $FROM_date;
    global $to_date; global $to_month; global $to_years; global $datepicker; global $datepicker2;
    global $FROM_month; global $r2; global $inctx; global $incth; global $dectx; global $inctxth;
    global $FROM_years; global $salarys; global $category; global $periode; global $idjamsostek;
    global $tblhist; global $fieldhist; global $maritalcid; global $r; global $decun; global $h;
    global $upah_pokok; global $bpjs; global $bpjs_active; global $bpjs_date; global $upahsgl;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;
	
    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    elseif(((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)) &&
        $datepicker2 >= "2015-07-01"){
        $bpjs="";

        if (getAllowance() > 0){
			if($datepicker < $r["resigndate"] && $datepicker2 > $r["resigndate"]){
				$amount[$h]=0;
			}else{
				//$prc=floatval($r2['perc'.$i]);
				//untuk JK = 0.24 %
				$amount[$h]=round((0.24 * $upahsgl)/100);
				//JKM = 0.3 %
				$amount[$h]+=round((0.3 * $upahsgl)/100);
				//keduanya di kali upah
				
				//selanjutnya untuk BPJS comp yang 4 %
				//dikali maksimal JPK yang di pph parameter		
				//echo "ammount ".$amount[$h]." upahnya ".$upahsgl."<br>";
			}
        }
    }
	
    getTxnThnD($amount[$h]);
}
//7. Overtime
function overtime(){
    global $datepicker; global $datepicker2; global $r; global $amountot; global $i;
    global $leveltrk; global $arrSite; global $FROM_date; global $hourin; global $h;
    global $FROM_years;	global $to_years; global $r2; global $m; global $processtax;
    global $rentangwkt; global $fieldhist; global $start1_daily; global $FROM_month;
    global $countWork; global $arrOTL; global $gttlot; global $desc; global $amount;
    global $to_date; global $EmpTax; global $n; global $category; global $counthour;
    global $tblhist; global $salary; global $slyemp; global $process; global $arrPro;
    global $to_month; global $username; global $fixamount; global $bsdamount;
    global $periode; global $hourout; global $upah_pokok;
    global $tunjangan_tetap; global $ot_reg; global $ot_hol;

    $amountot=0;
    $counthour=0;
    $gttlot=0;
    $processtax=0;
    $flagh=$h;
    $amount[$h]=0;
	$ot_reg=0;
	$ot_hol=0;
    $desc[$h]=$r2['desc' . $i];

    if (strtolower($r['ovrautoid']) != "1,no"){
        $query="SELECT `datem`, `projectid`, `overtime`, `timein`, `timeout`, `work_day` FROM `tbamonthlytsa` WHERE
                    `empid`='" . $r["empid"] . "' AND (`datem` BETWEEN '$datepicker' AND '$datepicker2') AND `username`='$username' order by `datem`";
					
					
        $stmn=sql_query($query);
        while($exr=sql_fetch_array($stmn)){
            $processtax=1;
            $dt=$exr['datem'];
            $prj=$exr['projectid'];
            $ot=$exr['overtime'];
            $tin=$exr['timein'];
            $tout=$exr['timeout'];
            $wh=intval($exr['work_day']);
            $empid=$r['empid'];

            $ot_ex=explode(":",$ot);
            $Hour = $ot_ex[0];
            $Minute =round(($ot_ex[1] / 60)*100,2);
            $ot=$Hour .".". $Minute;

            if ($ot > 0){				
                if (strtolower($r['ovrautoid'])=="2,spl"){					
                    $fnd=intval(@array_search($empid, $arrOTL[$dt]));
					
					//jika di hari libur masuk maka hitung saja
					//BY Toto 19 Jan 2016
                    if ($fnd > 0 || $wh!='0' ){
						$cekOTL=1;
                    }else{
						$cekOTL=0;
					}		
					
                } else if(strtolower($r['ovrautoid'])=="3,auto")
                    $cekOTL=1;
                else
                    $cekOTL=0;

                if($cekOTL == 1){
					
					if ($wh=='0'){
						$ot_reg+=$ot;						
					}elseif($wh!='0'){
						$ot_hol+=$ot;						
					}
                    $site=0;
					
                    OTView($prj, $ot, $dt, $wh, $empid, $site);
                    $amount[$h]=(floatval($gttlot) + $amount[$h]);
                } // $cekOTL == 1
            } // $ot > 0
        } // while($exr=sql_fetch_array($stmn))

        if ($periode == 2){
            $processtax=1;

            $mktime=mktime(0, 0, 0, $FROM_month - 1, $start1_daily, $FROM_years);
            $datefr=date("Y-m-d", $mktime);

            //cek data overtime yang sebelumnya
            $str="SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r["empid"] . "' AND `datefr`='$datefr'";
            $mys=sql_query($str);
            $ff=sql_fetch_array($mys);
            for ($j = 1; $j <= 35; $j++){
                if (strtolower($desc[$h]) == strtolower($ff['desc' . $j]))
                    $summary=pembulatan(round(decrypt($ff['amount' . $j]) + $amount[$h]));
            } // for ($j = 1; $j <= 35; $j++)
        } // $periode == 2
    }

    $summary=($summary==""? $amount[$h]: $summary);

    getTxnThnD($summary);
}

function OTCalculation($prj, $OT, $DT, $ID, $MAXOT, $SITE,$WORK_DAY){
    global $r; global $row; global $gttlot; global $countWork; global $datepicker2;
    global $slyemp; global $tblhist; global $fieldhist; global $salarys; global $r3;
    global $TMA; global $rentangwkt; global $datepicker; global $upah_pokok;
    global $tunjangan_tetap;global $arrotreg; global $arrothol;

    $counthour=0;
    $rentangwkt=0;
    $Group_Makan = $r['lunchid'];

    if ($OT != "" || $OT != "0"){
        if (strtolower($r['ovrautoid']) == "2,spl"){
            $query="SELECT * FROM `tbaovertimea` WHERE `startdate`='$DT' AND `empid`='$ID'";			
            $mysql5=sql_query($query);
            $r5=sql_fetch_array($mysql5);
            if ($r5){
                if(strtolower($r5["cutbreak"]) == "c") $cut=1;
                else $cut=0;

                $jam1=substr($r5['hour_in'], 0, 2);
                $men1=substr($r5['hour_in'], 3, 2);
                $jam2=substr($r5['hour_out'], 0, 2);
                $men2=substr($r5['hour_out'], 3, 2);

                if ($r5['hour_in'] <  $r5['hour_out']){
                    $minutes=$men2 - $men1;
                    $minhour=0;

                    if ($minutes < 0){
                        $minutes=0;
                        $minhour=1;
                    }

                    $hours=$jam2 - $jam1 - $minhour - $cut;

                    $minutes=(strlen($minutes) == 1)? "0" . $minutes: $minutes;
                    $hours=(strlen($hours) == 1)? "0" . $hours: $hours;

                    $times=mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), substr($DT, 0, 4));
                } else {
                    $minutes=$men1 - $men2;
                    $minhour=0;

                    if ($minutes < 0){
                        $minutes=0;
                        $minhour=1;
                    }

                    $hours=24 - $jam1;
                    $hours+=$jam2 - $minhour - $cut;

                    $minutes=(strlen($minutes) == 1)? "0" . $minutes: $minutes;
                    $hours=(strlen($hours) == 1)? "0" . $hours: $hours;

                    $times=mktime($hours, $minutes, 0, substr($DT, 5, 2), substr($DT, 8, 2), substr($DT, 0, 4));
                }

                $rentangwkt=($times) / 3600;
                $rentangwkt=(($OT + 0) > $rentangwkt)? $rentangwkt: $OT;
            }else{ //jika hari libur dapat otomatis lembur
				$rentangwkt=$OT;
			}
        } else if (strtolower($r['ovrautoid']) == "3,auto")
            $rentangwkt=$OT;			
    } // $OT != "" || $OT != "0"
	
	
    if ($rentangwkt > $MAXOT) $rentangwkt=$MAXOT;

    $counthour=0; $x1=array(); $x2=array(); $x3=array(); $x4=array();
	
    for($g=1; $g <= 5; $g++){		
        if ($rentangwkt < 0){
            break;
        }elseif($row['h' . $g] < $rentangwkt){			
            if($row['h' . $g]==(-1)){
                $counthour+=floatval($row['x'.$g]) * $rentangwkt;

                if ($g == 1) $x1[$g]=$counthour;
                elseif($g == 2) $x2[$g]=$counthour;
                elseif($g == 3) $x3[$g]=$counthour;
                elseif($g == 4) $x4[$g]=$counthour;				
                break;
            } else{
                $counthour+=($row['x' . $g] * $row['h' . $g]);								
			}		
        } elseif($row['h' . $g] >= $rentangwkt){
            $counthour+=($row['x' . $g] * $rentangwkt);			
		}
		
					
        if ($g==1) $x1[$g]=$counthour;
        elseif($g==2) $x2[$g]=$counthour;
        elseif($g==3) $x3[$g]=$counthour;
        elseif($g==4) $x4[$g]=$counthour;
        $rentangwkt=$rentangwkt - $row['h' . $g];		
    }

    $counthour=round($counthour, 2);
	//echo "<br> total ot ".$counthour."<br><br>";
	if ($WORK_DAY=='0'){
		$arrotreg+=$counthour;		
		//echo "HARI BIASA ".$arrotreg."<br><br>";
	}else{
		$arrothol+=$counthour;		
		//echo "HARI LIBUR ".$arrothol."<br><br>";
	}
	
	//echo $DT."--".$OT."--->".$counthour."<br>";
    $query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker2'
		        AND `datetl`>='$datepicker2'";
				
    $mystm2=sql_query($query);
    $rstm2=sql_fetch_array($mystm2);
    if($rstm2){
        $otrmonthly=explode("/", $rstm2['otrmonthly']);
        $otrdaily=explode("/", $rstm2['otrdaily']);
        $vot = $rstm2['VOT'];

        if (strtolower($rstm2['jsostekbase']) == "grade/level"){			
            $query="SELECT * FROM `tbpaygradea` WHERE `gradea`='" . $r['empgrade'] . "'";
            $exec=sql_query($query);
            $r2=sql_fetch_array($exec);

            if(strtolower($r["empcatid"]) == "1,monthly")
                $gttlot=round((($counthour * floatval($otrmonthly[0])) / floatval($otrmonthly[1])) * floatval(decrypt($r2['gradea'])));
            elseif(strtolower($r["empcatid"]) == "2,daily")
                $gttlot=round($counthour * ((floatval(decrypt($r2['gradea'])) / floatval($otrdaily[0])) / floatval($otrdaily[1])));
        } else {
			
            if(strtolower($r["empcatid"]) == "1,monthly"){				
                $fee=$tunjangan_tetap + $upah_pokok;
                $fee2=$tunjangan_tetap + $upah_pokok;
				$fee=getAllowanceforOT($DT);
				
                $sly = (($fee / floatval($otrmonthly[1])) * $counthour);
				
				//echo "537 FGC ".$DT."===>".$sly ."= (( ".$fee ."/". floatval($otrmonthly[1]).") * ".$counthour."<br>";
                if($sly > $sly2) $gttlot=$sly;
                else $gttlot = $sly2;
            }else if(strtolower($r["empcatid"]) == "2,daily"){
                if($vot==0)
                    $gttlot=round($counthour * ($slyemp / floatval($otrdaily[1])));
                else {
                    $fee=getAllowanceforOT($DT);
                    $sly = round(($fee / floatval($otrdaily[1])) * $counthour);

                    $gttlot=$sly;
                }
            }
        }
    } else {
        $gttlot=0;
    }
}

function OTView($prj, $OT, $DT, $KET, $ID, $SITE){
    global $r; global $row; global $gttlot; global $countWork; global $rentangwkt;
    global $slyemp; global $fixamount; global $bsdamount;

    if($KET == 0){
        $KET=strtolower(date("l", strtotime($DT)));

        $keth=0;
    }else if($KET == 1){
        $KET=strtolower(date("l", strtotime($DT)));

        $keth=1;
    }else if($KET == 2){
        $KET="holiday";

        $keth=1;
	}else if($KET == 3){
        $KET="Religiousday";

        $keth=1;
    }

    $query="SELECT * FROM `tbpayovertma` WHERE `otday`='$KET' AND `payotid`='". $r["otid"] . "'";
	
    $exec=sql_query($query);
    $row=sql_fetch_array($exec);
    if($row){		
        OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE,$keth);
    }else{
        if($keth == 1){
            $KET="holiday";
            $query="SELECT * FROM `tbpayovertma` WHERE `otday`='$KET' AND `payotid`='$r[otid]'";
            $exec=sql_query($query);
            $row=sql_fetch_array($exec);
            if($row)
                OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE,$keth);
            else {
                $KET="everyday";
                $query="SELECT * FROM `tbpayovertma` WHERE `otday`='$KET' AND `payotid`='$r[otid]'";
                $exec=sql_query($query);
                $row=sql_fetch_array($exec);
                if($row){
                    OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE,$keth);
                }
            }
        }else if($keth!=1){
            $KET="everyday";
            $query="SELECT * FROM `tbpayovertma` WHERE `otday`='$KET' AND `payotid`='$r[otid]'";			
            $exec=sql_query($query);
            $row=sql_fetch_array($exec);
            if($row){				
                OTCalculation($prj, $OT, $DT, $ID, intval($row['maxot']), $SITE,$keth);
            }
        }
    }
}
//8. Meal Allowance
function meal(){
    global $desc; global $amount; global $i; global $datepicker; global $datepicker2; global $statement;
    global $YT; global $h; global $r; global $r2; global $companyids; global $countWork; global $fixM;
    global $workNormal;global $username;global $resigndate; global $monthlytsa_date; global $totalmasuk;
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;global $fromdate_rmd;global $enddate_rmd;
	global $monthlytsa_countramadhan;

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
    $amount[$h]=0;
	
	
	//cek apakah masuk kerja atau tidak
	$WHERE="WHERE (`datem` BETWEEN '$datepicker' AND '$datepicker2') AND `empid`='" . $r['empid'] . "'
						 AND `username`='$username' AND (`timein`<>'' or `timeout`<>'')";
    monthlytsa($WHERE, ""); //cari di function_file/function_set_array
	
	$totalmasuk=0;
	$presentamt=0;
	$totaldlamt=0;
	$totalotamt=0;
	$bolgetmeal=0;
	$bol_rmdn=0;
	for($j = 1; $j <= count($monthlytsa_date); $j++){
        if($monthlytsa_date[$j] >= $r['hiredate'] && $monthlytsa_date[$j] <= $resigndate){
			$totalmasuk++;            
        } // $find		
	}
	
    if(floatval(decrypt($r2["amount" . $i])) > 0){
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));			
    }else {
        $grp = $r['paymealid'];
		
		if ($grp!=''){
			$query = "SELECT `fixamount` FROM `tbpaymeala` WHERE `mealgrp`='$grp' AND `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
			$mysql3 = sql_query($query);
			$r3 = sql_fetch_array($mysql3);
			$presentamt = floatval(decrypt($r3["fixamount"])) * $totalmasuk;   
			$bolgetmeal=1;	
		
		}else{//ini untuk yang keluar kantor atau OT mealnya dicentang, tetapi di salary emp groupnya kosong
			$query = "SELECT `fixamount` FROM `tbpaymeala` WHERE `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
			$mysql3 = sql_query($query);
			$r3 = sql_fetch_array($mysql3);
		}
          
    }
	
	//selanjutnya cek tugas luar (tbaleavea) dan jika ada overtime
	$leavemeal=0;
	$sql="select count(*) as total from `tbaleavea` where `empid`='".$r['empid']."' and (`datet` BETWEEN '$datepicker' AND '$datepicker2') and `flagmeal`='1'";
	
	$mysql33=sql_query($sql);
	while ($r33=sql_fetch_array($mysql33)){                          
		  $leavemeal=$r33['total'];
	} 
	$totaldlamt = $leavemeal * floatval(decrypt($r3["fixamount"]));


	
	//overtime
	$otmeal=0;
	$sql="select count(*) as total from `tbaovertimea` where `empid`='".$r['empid']."' and (`startdate` BETWEEN '$datepicker' AND '$datepicker2') and `flagmeal`='1'";	
	$mysql33=sql_query($sql);
	while ($r33=sql_fetch_array($mysql33)){                          
		  $otmeal=$r33['total'];
	} 
	$totalotamt = $otmeal * floatval(decrypt($r3["fixamount"]));
	
	
	//selanjutnya cek jika ramadhan
	//biasanya semua kary diuangkan
	//keculai yang ikut makan tidak diuangkan	
	$bol_rmdn=0;
	if ($bolgetmeal==0){
		$meal_shiftrmd=0;
		$str="SELECT * FROM `tbtramadhana` where fromdate='$fromdate_rmd' and enddate='$enddate_rmd'";	
		$mys=sql_query($str);
		$rd=sql_fetch_array($mys);
		if ($rd){
			if ($rd['getmeal']=='1,yes'){
				$bol_rmdn=1;
				$idx=count($monthlytsa_date);//diambil data yang terakhir di monthlytsa
				
				
				//cek juga jika di tabel tbamealramadhana ada maka dipotong (berarti dia makan)
				$sql="select count(*) as total from `tbamealramadhana` where `startdate` between '$fromdate_rmd' and '$enddate_rmd'";
				$mys1=sql_query($sql);
				$rd1=sql_fetch_array($mys1);
				$meal_rmdn_pay=$monthlytsa_countramadhan[$idx]-$rd['total'];
				
				$meal_shiftrmd=$meal_rmdn_pay * floatval(decrypt($r3["fixamount"]));
				//echo $idx."==>".$meal_shiftrmd	."=".$monthlytsa_countramadhan[$idx] ."*". floatval(decrypt($r3["fixamount"]));
			}
		}
		$amount[$h]=$meal_shiftrmd+$totaldlamt+$totalotamt;
	}else{
		$amount[$h]=$presentamt+$totaldlamt+$totalotamt;
	}
    getTxnThnD($amount[$h]);
}
//9. Transport Allowance
function transport(){
    global $desc; global $amount; global $i; global $datepicker; global $datepicker2; global $statement;
    global $YT; global $h; global $r; global $r2; global $companyids; global $countWork; global $fixT;
    global $workNormal;global $username;global $resigndate; global $monthlytsa_date;
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;global $totalmasuk;

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
    $amount[$h]=0;
	
	
    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $grp = $r['paytransid'];
        $amount[$h]=0;
        $YT = 0;

        $query = "SELECT `fixamount` FROM `tbpaytransa` WHERE `transgrp`='$grp' AND `datefr` <='$datepicker2' AND
                      `datetl` >='$datepicker2' AND `companyid`='$companyids'";
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);
		$amount[$h] = floatval(decrypt($r3["fixamount"])) * $totalmasuk;    


		//
    }
    getTxnThnD($amount[$h]);
}
//10. Shift Allowance
function shiftAllw(){
    global $h; global $r ;global $r2; global $leveltrk; global $desc; global $amount; global $i;
    global $FROM_date; global $FROM_month; global $FROM_years; global $to_date; global $to_month;
    global $to_years; global $datepicker; global $datepicker2; global $inctx; global $incth;
    global $inctxth; global $Jadwal_day; global $hiredate; global $salary; global $countWork;
    global $hiredate; global $username; global $statement;global $decun; global $Jadwal_num;
    global $Jadwal_fixamount; global $Jadwal_month; global $dectx; global $Jadwal_shift;
    global $monthlytsa_leave; global $monthlytsa_date; global $monthlytsa_shiftid;
    global $monthlytsa_out; global $monthlytsa_overtime; global $monthlytsa_workday;
    global $Arrleave; global $ArrleaveData; global $leave_desc; global $leave_max;
    global $leave_present; global $monthlytsa_in; global $leave_reduce; global $shftname;global $shftgroup;global $shftammount;
	global $shiftallgroup;global $shiftallgroupcount;
	
	
	//reset monthlytsa
	for($j = 1; $j <= count($monthlytsa_date); $j++){			
		$monthlytsa_leave[$j]='';
		$monthlytsa_date[$j]='';
	}
			
    if($r['resign_aktif']=='c') $resigndate=date("Y-m-d", mktime(0, 0, 0, 12, 31, substr($datepicker, 0, 4) + 1));
    else $resigndate=$r['resigndate'];

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
	
	ArrShiftSGL($datepicker2); //cari di function_file/function_set_array
	$query2='';
    for($j = 1; $j <= count($shftname); $j++){
		if ($shftname[$j]<>""){
			if ($j==1){
				$query2.="`shiftid`='".trim(strtolower($shftname[$j]))."'";
			}else{
				$query2.=" or `shiftid`='".trim(strtolower($shftname[$j]))."'";
			}
			$shiftallgroup[$shftgroup[$j]]='';
			$shiftallgroupcount[$shftgroup[$j]]=0;
		}
	}  
	
	
    $WHERE="WHERE (`datem` BETWEEN '$datepicker' AND '$datepicker2') AND `empid`='" . $r['empid'] . "'
						 AND `username`='$username' AND (".$query2.") AND (`timein`<>'' or `timeout`<>'')";
    monthlytsa($WHERE, ""); //cari di function_file/function_set_array
	
	
	for($j = 1; $j <= count($monthlytsa_date); $j++){
		$find=array_search(strtolower($monthlytsa_shiftid[$j]), $shftname);		
		if($find){
            if($monthlytsa_date[$j] >= $r['hiredate'] && $monthlytsa_date[$j] <= $resigndate){	
                $dump=floatval(($shftammount[$find]));
				$shiftallgroup[$shftgroup[$find]]=$shftgroup[$find];				
				$shiftallgroupcount[$shftgroup[$find]]++;
				$amount[$h]+=$dump;
            } // $find
		}
	}
    getTxnThnD($amount[$h]);
}
//11. Vehicle Allowance
function vehicle_allowance(){
    global $desc; global $amount; global $i; global $datepicker; global $datepicker2; global $statement;
    global $YT; global $h; global $r; global $r2; global $companyids; global $countWork; global $fixM;
    global $workNormal;global $inctx; global $incth; global $inctxth; global $dectx; global $decun; global $totalmasuk;

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $grp = $r['Vehiclegrp_allw'];

        $query = "SELECT `fixamount` FROM `tbpayvehiclealwa` WHERE `vehiclegrp`='$grp' AND `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);		
        $fix=floatval(decrypt($r3["fixamount"]))  * $totalmasuk; 
        $amount[$h]= $fix;
		
		
    }
    getTxnThnD($amount[$h]);
}
//12. Other Transaction
function other(){
    global $h; global $r; global $r2; global $leveltrk; global $desc; global $amount; global $i;
    global $FROM_date; global $FROM_month; global $FROM_years; global $to_date; global $to_month;
    global $to_years; global $datepicker; global $datepicker2; global $inctx; global $periode;
    global $inctxth; global $dectx; global $decun; global $keico_username; global $start1_daily;
    global $salary; global $valother; global $flagh; global $desc; global $leveltrk; global $b;
    global $rot; global $descP; global $tblhist; global $fieldhist; global $incth; global $now;
    global $category; global $bolperiode; global $start1_daily;global $upah_pokok;
    global $tunjangan_tetap; global $thtIuran;

    $desc[$h]=$r2['desc' . $i];
	
	
    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $amount[$h]=0;
        //baca juga ke tabel other transaksi
        $bolperiode=0;
        $query="SELECT * FROM `tbpayothertranska` WHERE `empid`='".$r['empid']."' and
			        (`dateprocess` BETWEEN '$datepicker' AND '$datepicker2') order by `dateprocess` asc";
        $mysql3=sql_query($query);
        while ($r3=sql_fetch_array($mysql3)){
            for ($j=1; $j <= 50; $j++){
                if (strtolower($r3['desc' . $j]) == strtolower($desc[$h]))
                    $amount[$h]+=floatval(decrypt($r3['amount' . $j]));
            }//end for
        } // $r3=sql_fetch_array($mysql3)
		
    }
	
	//karena pinjaman koprasi masuk ke "Cooperation Members" maka digabungkan saja
	if ($desc[$h]=='Cooperation Members'){
		list($a,$b,$c)=explode('-',$datepicker2);
		//load ke tabel tbpaycoop		
		$query="SELECT * FROM `tbpaycoop` WHERE `empid`='".$r['empid']."' and
			        `month`=".floatval($b)." AND `year`=".floatval($a)." order by `empid` asc";
        $mysql3=sql_query($query);
        while ($r3=sql_fetch_array($mysql3)){ 
            $amount[$h]+=floatval(decrypt($r3['amount']));//floatval(($r3['amount']));
        }
	

		
		//dapatkan iuran cooperation member
		if (strtolower($r['paycoopid'])=='1,yes'){
			//dapat potongan 25000
			$amount[$h]+=25000;
		}	
	}
	
	
	
    getTxnThnD($amount[$h]);
}//end function

function attendanceDeduction(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $r; global $r2; global $h; global $i; global $amount; global $desc; global $countWork;
    global $fixA; global $fixM; global $fixT; global $notwork;global $basicsalary; global $datepicker; global $datepicker2;
	global $workstghhari; global $workfull;
    $desc[$h]=$r2['desc' . $i];
	
	
	if ($r["bolattendance"]<>"1,Yes"){//di tabel employee master (Ignore attendance) artinya diabaikan
		if(floatval(decrypt($r2["amount" . $i])) > 0)
			$amount[$h]=floatval(decrypt($r2['amount' . $i])) * (-1);
		else {
			//ini khusus untuk SGL
			//jika diinput (P7 absen 1/2 hari), maka upahnya dibagi 2 lagi
			//maaf ya hardcode... :)
			//toto 18 april 2016
			$workstghhari=0;
			$byrsal=0;
			$qry="select * from `tbamonthlytsa` where `datem` between '$datepicker' and
					 '$datepicker2' and `empid`='".$r['empid']."' and `username`='".getMyCookies(
					 "keico_username")."' and  and substring(`leaveid`,1,2)='P7' order by `datem`";
			$mys=sql_query($qry);
			$rd=sql_fetch_array($mys);
			while($rd=sql_fetch_array($mys)){
				$workstghhari++;
			}
			
			if ($workstghhari<>'0'){
				//TENTUKAN UPAHNYA
				$TMAperDay=round($basicsalary / $countWork)/2;
				$byrsal=$TMAperDay * $workstghhari;
				//total notwork dikurangi 
				$notwork=$notwork-$workstghhari;
				
			}
		
			$TMAperDay=round($basicsalary / $countWork);		
			$amount[$h]=($TMAperDay * $notwork) + $byrsal;// * (-1);
			//$amount[$h]=$TMAperDay * $notwork * (-1);
		}
	}else{
		//ini khusus untuk SGL
		//jika diinput (P7 absen 1/2 hari), maka upahnya dibagi 2 lagi
		//maaf ya hardcode... :)
		//toto 18 april 2016
		$workstghhari=0;
		$byrsal=0;
		$bysal1=0;
		$workfull=0;
		$qry="select * from `tbamonthlytsa` where `datem` between '$datepicker' and
				 '$datepicker2' and `empid`='".$r['empid']."' and `username`='".getMyCookies(
				 "keico_username")."' and  substring(`leaveid`,1,2)='P7' order by `datem`";
		
		$mys=sql_query($qry);		
		while($rd=sql_fetch_array($mys)){
			$workstghhari++;
		}
		
		if ($workstghhari<>'0'){
			//TENTUKAN UPAHNYA
			$TMAperDay=round($basicsalary / $countWork)/2;
			$byrsal=$TMAperDay * $workstghhari;		
			//echo "basic ".$basicsalary." countwork ".$countWork." upah ".$TMAperDay."*".$workstghhari. " bayar ".$byrsal;
			//total notwork dikurangi 
			//$notwork=$notwork-$workstghhari;
			
		}
		
		//baca lagi jika P2 maka full dipotong gajinya perhari
		$qry="select * from `tbamonthlytsa` where `datem` between '$datepicker' and
				 '$datepicker2' and `empid`='".$r['empid']."' and `username`='".getMyCookies(
				 "keico_username")."' and  substring(`leaveid`,1,2)='P2' order by `datem`";
		$mys=sql_query($qry);
		while($rd=sql_fetch_array($mys)){
			$workfull++;
		}
		if ($workfull<>'0'){
			//TENTUKAN UPAHNYA
			$TMAperDay=round($basicsalary / $countWork);
			$byrsal1=$TMAperDay * $workfull;				
		}
		$amount[$h]=$byrsal+$byrsal1;		
		
	}
    getTxnThnD($amount[$h]);
}

function spmi(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $r2; global $i; global $r; global $desc; global $amount;
    global $datepicker; global $datepicker2; global $companyids;

    $desc[$h]=$r2['desc' . $i];

    if(floatval($r2["amount" . $i]) > 0)
        $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else {
        $grp=$r["payspsiid"];

        $query="SELECT `amount` FROM `tbpayspsi` WHERE `iuran`='$grp' AND `datefr`<='$datepicker' AND
                    `datetl`>='$datepicker2' AND `companyid`='$companyids'";
		
		
        $exec=sql_query($query);
        $ROW=sql_fetch_array($exec);

        $amount[$h]=floatval(decrypt($ROW["amount"]));
		
		
    }

    getTxnThnD($amount[$h]);
}


function jht(){
    global $h; global $leveltrk; global $desc; global $amount; global $i; global $FROM_date;
    global $r2; global $to_month; global $to_years; global $datepicker; global $datepicker2;
    global $to_date; global $r; global $inctx; global $incth; global $salary; global $dectx;
    global $decun; global $salarys; global $fieldhist; global $periode; global $idjamsostek;
    global $tblhist; global $FROM_month; global $inctxth; global $category; global $FROM_years;
    global $maritalcid; global $upah_pokok;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;

    if(floatval($r2["amount" . $i]) > 0)
        $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    elseif((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)){
        $prc=floatval($r2['perc'.$i]);
        $query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker2' AND
                    `datetl`>='$datepicker2'";
        $mysql3=sql_query($query);
        $r3=sql_fetch_array($mysql3);
        if ($r3){
            $base=$r3['jsostekbase'];

            if(strtolower($base) == "based salary"){
                $amount[$h]=(($upah_pokok * $prc) / 100);
				//untuk pensiun
				$prc=1;
				$upah_pokok=$upah_pokok > $r3["pension"]? $r3["pension"]: $upah_pokok;
                $amount[$h]+=(($upah_pokok * $prc) / 100);
				//---------------------------
            }elseif(strtolower($base)=="based + allowance"){
				if($datepicker < $r["resigndate"] && $datepicker2 > $r["resigndate"]){
					$amount[$h]=0;
				}else{
					//untuk jht dan ensiun
					//karena di sgl distaukan maka cek persennya
					//jika ada tanda .(titik) maka itu untuk jht dan pensiun
					list($j,$p)=explode(".",$prc);
					if ($j<>0){
						$amount[$h] = round((getAllowance() * $j) / 100);	//jht	
					}
					
					//untuk tambahan pensiun 1 %
					//$prc=1;
					$based=getAllowance();
					$based=$based > $r3["pension"]? $r3["pension"]: $based;
					if ($p<>0){
						$amount[$h]+=round(($based * $p) / 100);					
					}					
				}
				
				//---------------------------------------------
            }elseif(strtolower($base)=="reg min payment umr"){
                $amount[$h]=((floatval($r3['regminpay2']) * $prc) / 100);
				//tambahan pensiun
				$prc=1;
				$based=floatval($r3['regminpay2']);
                $based=$based > $r3["pension"]? $r3["pension"]: $based;
                $amount[$h]+=(($based * $prc) / 100);
				//-------------------------------------------
            }elseif (strtolower($base) == "grade/level"){
                $query="SELECT * FROM `tbpaygradea` WHERE `gradeid`='" . $r['empgrade'] . "'";
                $exec=sql_query($query);
                $r2=sql_fetch_array($exec);

                $amount[$h]=((floatval(decrypt($r2['gradea'])) * $prc) / 100);
				
				//tamabahn pensiun
				$prc=1;
				$based=floatval(decrypt($r2['gradea']));
                $based=$based > $r3["pension"]? $r3["pension"]: $based;
                $amount[$h]+=(($based * $prc) / 100);
				//-----------------------------------
            }
        }
		
        getTxnThnD($amount[$h]);
		
		
    }
}

function additionaAllw(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $r2; global $i; global $r; global $desc; global $amount;
    global $companyids;

    $desc[$h]=$r2['desc' . $i];

    if(floatval($r2["amount" . $i]) > 0)
        $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else
        $amount[$h]=floatval(decrypt($r["payaddid"]));

    getTxnThnD($amount[$h]);
}

function Akumulasi_GrossUp($allwTax = 0, $notacum = 0){
    global $r; global $datefr; global $calc_periode; global $FROM_years; global $bln;
    global $inctxth; global $bjabatan; global $taxarea; global $brutopph; global $r2;
    global $inctx; global $incth; global $fieldhist; global $bdecun; global $display;
    global $amount; global $binctx; global $binctxth; global $bincth; global $bdectx;
    global $pkp; global $ptkp; global $ptkpwp; global $tanakistri; global $bjabpph21;
    global $jstk; global $ypph; global $desc; global $descP; global $h; global $mpph;
    global $month_now; global $calc_periode; global $pkpnormal;
    global $pph21monthly; global $datepicker2; global $datepicker; global $dependent;
    global $brutonml; global $bjabatan; global $ptkptunjangan; global $Tpph21monthly;
    global $salary; global $jminus; global $ynpph; global $hiredate; global $flagthr;
    global $dectx; global $tblhist; global $to_month; global $resigndate; global $r3;
    global $intTX; global $bruto; global $joindate; global $taxarea; global $pphdesc;
    global $brutopph; global $to_years; global $decun; global $bonus; global $cut1;
    global $year_process; global $monthminus; global $month_process; global $marital;
    global $thr; global $annual_income; global $pphpaid; global $pajak; global $cut2;
    global $display; global $ptdarr; global $loop; global $incpph; global $binc;
    global $btax; global $FINPROC; global $bpphpaid; global $pphdiff; global $bjabatan2;
    global $ypph2; global $pph21bonus; global $taxid;

	
	
		if($FINPROC == 1 && $notacum == 0){
			
			// Ambil data-data bulan sebelumnya pada tahun yang berjalan
			list($y, $m, $d)=explode("-", $datepicker2);
			$m+=0;			
			$btax=0; $binc=0; $bdecun=0; $bdectx=0; $pajak=0;			
			if($m > 1){
				$bloop=3;
				for ($n=($m - 1); $n >= 1; $n--){
					$dt1=date("Y-m-d", mktime(0, 0, 0, $n - 1, $cut1, $y));
					$dt2=date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y));						
					$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' 
							  AND `datefr`='$dt1' AND `datetl`='$dt2' AND `processpay`='sly'";
					$exec=sql_query($query);
					$row=sql_fetch_array($exec);
					
					// Apabila Income bulan lalu 0
					if($bloop != 0 && $binc == 0){
						$binc=floatval(decrypt($row['incometxth']));
					}
					
					if($bloop != 0 && $btax == 0){
						$btax=floatval(decrypt($row['incometxnth']));
					}
					
					$pajak+=floatval(decrypt($row['pph21paid']));
					
					//echo "hitung ".$query."--->incometxtth ".floatval(decrypt($row['incometxth']))." incometxnth ".floatval(decrypt($row['incometxnth']))." pajak1 ".floatval(decrypt($row['pph21paid']))." hasil pajak ".$pajak."<br>";
				}
			}
			
			$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' AND `datefr`='$datepicker' 
					  AND `datetl`='$datepicker2' AND `processpay`='thr'";
			
			$exec=sql_query($query);
			$row=sql_fetch_array($exec);
			if($row){
				$binc=floatval(decrypt($row['incometxth']));
				$btax=floatval(decrypt($row['incometxnth']));
				$pajak+=floatval(decrypt($row['pph21paid']));
			}
			
			$inctx+=$btax;
			$inctxth+=$binc;
			// ======================================================================================
		} else {
			
			if(substr($datepicker2, 5, 2) == 12 && $notacum == 0){
				
				$btax=0; $binc=0; $bpphpaid=0; $bpph21monthly=0;
				
				list($y, $m, $d)=explode("-", $datepicker2);
				$m+=0;
				
				for ($n=($m - 1); $n >= 1; $n--){
					
					$dt1=date("Y-m-d", mktime(0, 0, 0, $n - 1, $cut1, $y));
					$dt2=date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y));	
					
					$query = "SELECT * FROM `tbpayprocessa` where `empid`='".$r['empid']."' 
							  AND `datefr`='$dt1' AND `datetl`='$dt2' AND `processpay`='sly'";
					
					$exec=sql_query($query);
					$row=sql_fetch_array($exec);
					
					$binc+=floatval(decrypt($row['incometxth']));
					$btax+=floatval(decrypt($row['incometxnth']));
					$bpph21monthly+=floatval(decrypt($row['pph21monthly']));
					$bpphpaid+=floatval(decrypt($row['pph21paid']));
					$decun+=floatval(decrypt($row['deducatx']));
				}
				
				$inctx+=$btax;
				$inctxth+=$binc - $bpph21monthly;
			}
		}
		
		$incpph=$allwTax;
		
		$status_tax = substr($r['taxmethodid'],0,1);
		
		$s="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$r[empid]' order by `datet`";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$taxarea=$r['astekcalc'];
		$marital=$d['maritalcid'];
		
		if (strlen($marital) == 4){
			$janak=strtolower(substr($marital, 3, 1)) + 0;
		}elseif(strlen($marital) > 4){
			$janak=strtolower(substr($marital, 4, 1)) + 0;
		}
		
		$jistri=strtolower(substr($marital, 2, 1));
		$jistri = ($jistri == "s" || $jistri == "t")? 0: 1;
		$dependent=(int)$janak;
		
		if ($year_hire == $year_process){
			$scalemonth = $month_process - $month_hire;
		}else{
			$scalemonth = $month_process;
		}
		
		$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$query2="SELECT * FROM [dbo].[tbpayparama] WHERE [taxarea]='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";	
		$mysql=sql_query($query, $query2);	
		$r3=sql_fetch_array($mysql);
		
		// Maksimal jumlah tanggungan
		$maxa=intval($r3['maxnumdep']); 
		
		if($dependent > $maxa) 
			$tdependent=$maxa; 
		else 
			$tdependent=$dependent;			
		
		// Menghitung PTKP WP Sendiri
		if($marital != ""){
			$ptkpwp=$r3['yptkp']; 
		
			// Menghitung Tunjangan anak
			$tanak=$r3['ymaxamodep'] * $tdependent;
			 
			// Menghitung Tunjangan istri
			$tistri=$r3['ymaxamodep'] * $jistri; 
		}
		
		$ptkptunjangan=encrypt($tanak + $tistri);		
		$str_pph=strtolower($bjabpph21) == "1,yes"? 5: 0;
		$posalw=$r3['posalwperc'] == "0"? $str_pph: $r3['posalwperc'];	
		
		
		if(substr($r["hiredate"], 0, 7) == substr($datepicker2, 0, 7)){
			$hiremonth=substr($r["hiredate"], 5, 2) - 1;
			if(substr($datepicker2, 8, 2) + 0 >= 16){
				if(substr($r["hiredate"], 8, 2) >= 16){
					$periode=12 - $hiremonth + 1;
				} else {
					$periode=12 - $hiremonth;
				}
			} else {
				if(substr($r["hiredate"], 8, 2) >= 16){
					$periode=12 - $hiremonth - 1;
				} else {
					$periode=12 - $hiremonth;
				}
			}
		} else {
			$periode=12;	
		}
		
		// Bulan berjalan
		$MP=substr($datepicker2, 5, 2) + 0;
		if($MP == 0) $MP = 1;
		if($FINPROC == 0) $MP = 1;
		if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) $periode2 = $periode - 1; else $periode2=0;
		
		//untuk hitung THR
		$income=$inctxth - $inctx + $allwTax;	
		$income_yearly=($income * ($periode - $periode2)) / $MP;	
			
		 $bjabatan=$income * ($posalw / 100);	//$income_yearly * ($posalw / 100);	
		 //echo "Income =>".$income."=".$inctxth ."-". $inctx ."+". $allwTax.	"<br/>";
		 //echo "jabatan ".$bjabatan."==>".$income_yearly ."* (".$posalw." / 100) <br>";	
		// $bjabatan=$income * ($posalw / 100);	
		//$bjabatan=$income * ($posalw / 100);//$salary * ($posalw / 100);	
		
		//echo "biaya jab ".$bjabatan."=".$salary ."*".$posalw." / 100)<br>";	
		$bjabatan2=$inctx * ($posalw / 100);
		// echo $bjabatan."<br/>";
		
		
		// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
		if ($bjabatan > floatval($r3['yposalwamo'])){
			$bjabatan=floatval($r3['yposalwamo']);}
		
		// Penghitungan Gross Up
		// Income saat ini + pph 21 bulanan => Total income month		
		$incmonth=$income - $bjabatan - $decun;//$income_yearly - $bjabatan - $decun;
		
		//echo "income ".$incmonth."=".$income_yearly."-". $bjabatan ."-" .$decun."<br>";
		$brutopph=$incmonth;	
		
		$annual_income=($incmonth * ($periode - $periode2)) / $MP;	;//$income_yearly;
		
		//echo "annualincome ".$annual_income."=".$incmonth ."* (".$periode ."-". $periode2.")) / ".$MP."<br>";//$income_yearly;
		
		$annual_income2=$income_yearly + $inctx;
		$ptkp=$ptkpwp + $tanak + $tistri;// Menghitung PTKP	
		
		$pkp=$annual_income - $ptkp;//$incmonth - $ptkp; // Menghitung PKP
		//echo "PKP ".$pkp."=".$incmonth." - ".$ptkp."<br>";
		
		$pkp2=$income_yearly + $inctx - $bjabatan - $bjabatan2 - $decun - $ptkp; // Menghitung PKP
		
		if($pkp > 0){	
		
			// Perhitungan asli/normal
			$ypph=0;
			$pkp_mirror=$pkp;
			//echo "pkpmiror ".$pkp."<br><br>";
			for($t=1;$t<=5;$t++){				
				if ($pkp_mirror<=0){
					break;
				}else if ($r3['rate'.$t.'limit'] >= $pkp_mirror){
					$ypph=($pkp_mirror * ($r3['percrate'.$t] / 100)) + $ypph;
					//echo "ratepajak0x ".$t."==>".$ypph."=(".$pkp_mirror." * (".$r3['percrate'.$t]." / 100)) + ".$ypph."<br><br>";
				}else{
					$ypph=round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100)) + $ypph);				
					//echo "ratepajak1x ".$t."==>".$ypph."=(".$r3['rate'.$t.'limit'] ."* (".$r3['percrate'.$t] ."/ 100)) + ".$ypph."<br><br>";				
				}
				
				$pkp_mirror=$pkp_mirror - $r3['rate'.$t.'limit'];	
				//echo "hasilrate1 ".$pkp_mirror."=".$pkp_mirror ."-". $r3['rate'.$t.'limit']."<br>";	
			}
			// ========================================================
			
			//untuk yang NON NPWP maka perkaliannya beda
			if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){				
				$query=sql_query("select * from `tbpayparama` where `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'");	
				$rnpwp=sql_fetch_array($query);
				$ypph=round(($rnpwp['percnonnpwp'] / 100) * ($ypph));
				$ypph2=round(($rnpwp['percnonnpwp'] / 100) * ($ypph2));
			}//endif npwp
			
			if(substr($datepicker2, 5, 2) != 12){
				$pph21monthly=round($ypph * $MP) / $periode;
				$pph21monthly2=($ypph2 * $MP) / $periode;
			
				$pph21monthly=round($pph21monthly - $pajak);
				//$pph21bonus=$ypph2 - $ypph;
				$pphpaid=$pph21monthly + $pph21bonus;
			} else {
				$pph21monthly=round($ypph2);
				//$pph21bonus=$ypph2 - $ypph;
				$pphpaid=round($pph21monthly + $pph21bonus);
			}
			//echo "Pajak ".$pphpaid."<br><br>";
			/*echo "Total Income = " . $income ."<br />";
			echo "B. Jabatan = " . $bjabatan ."<br />";
			echo "Iuran THT = " . $decun ."<br />";
			echo "Net Income = " . $incmonth . "<br />";	
			echo "Annual Income = " . $annual_income . "<br />";	
			echo "PTKP = " . $ptkp . "<br />";		
			echo "PKP = " . $pkp . "<br />";		
			echo "Pph Monthly = " . $ypph . "<br />";	
			echo "Pph Paid = " . $pph21monthly . "<br />";	
			echo "<br /><br />";*/
			
			if($allwTax != $pph21monthly){					
				Akumulasi_GrossUp($pph21monthly, 1);
			} else {
				$h++;
				$desc[$h]="Tunjangan PPH21";
				$amount[$h]=$pph21monthly;
				$descP.="+";
				$display.="c";
				$ptdarr.="u";
				
				$h++;
				$desc[$h]="PPH21";
				$amount[$h]=$pph21monthly;
				$descP.="-";
				$display.="c";
				$ptdarr.="u";
				
				if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12){
					$pphdiff=$bpphpaid;
					$pphpaid=$apph21monthly - $bpphpaid;
				}
			}
		} else {
			$ypph=0;
			$pph21monthly=0;
			
			$h++;
			$desc[$h]="Tunjangan PPH21";
			$amount[$h]=0;
			$descP.="+";
			$display.="c";
			$ptdarr.="u";
			
			$h++;
			$desc[$h]="PPH21";
			$amount[$h]=0;
			$descP.="-";
			$display.="c";
			$ptdarr.="u";
		}
}

function Akumulasi_Pendapatan(){
    global $r; global $datefr; global $calc_periode; global $FROM_years; global $bln;
    global $inctxth; global $bjabatan; global $taxarea; global $brutopph; global $r2;
    global $inctx; global $incth; global $fieldhist; global $bdecun; global $display;
    global $amount; global $binctx; global $binctxth; global $bincth; global $bdectx;
    global $pkp; global $ptkp; global $ptkpwp; global $tanakistri; global $bjabpph21;
    global $jstk; global $ypph; global $desc; global $descP; global $h; global $mpph;
    global $month_now; global $calc_periode;  global $pkpnormal;
    global $pph21monthly; global $datepicker2; global $datepicker; global $dependent;
    global $brutonml; global $bjabatan; global $ptkptunjangan; global $Tpph21monthly;
    global $salary; global $jminus; global $ynpph; global $hiredate; global $flagthr;
    global $dectx; global $tblhist; global $to_month; global $resigndate; global $r3;
    global $intTX; global $bruto; global $joindate; global $taxarea; global $pphdesc;
    global $brutopph; global $to_years; global $decun; global $bonus; global $cut1;
    global $year_process; global $monthminus; global $month_process; global $marital;
    global $thr; global $annual_income; global $pphpaid; global $pajak; global $cut2;
    global $display; global $ptdarr; global $taxid; global $process; global $inctxth_x;
	
	
	//echo "1197 Akumulasi_Pendapatan<br>";
    $status_tax = substr($r['taxmethodid'],0,1);
	
	//echo "sebelumnya ".$inctxth."<br>";
	
	$inctxth_x=$inctxth;
    $month_now=$to_month + 0;
    $binctxth=0;  $bjabatan=0; $bincth=0; $mpph=0; $bdectx=0; $bbjabatan=0;
    $ptkpwp=0; $tsa=0; $jstk=0; $ptkptunjangan=0; $pkp=0; $ypph=0; $bruto=0;
    $brutonml=0; $jistri=0; $dependent=0; $ptkp=0; $pkpnormal=0; $ynpph=0;
    $janak=0; $bTpph21monthly=0; $binctx=0;

	
	
    // Ambil data-data bulan sebelumnya pada tahun yang berjalan
    list($y, $m, $d)=explode("-", $datepicker2);

    $m+=0;

    $btax=0; $binc=0; $bdecun=0; $bdectx=0;

    $jht1=0; $jht2=0; $jht3=0; $jht4=0;
    $bonus=0; $thr=0;
	
    if($m > 1){				
        // JHT 3,7%
        //$arr1=array(1 => "jht [3,7%]", "jamsostek [3,7%]", "bpjs (t) [3,7%]");
        // BPJS Pensiun 1%
        //$arr3=array(1 => "pensiun [1%]", "pension [1%]", "bpjs (tp) [1%]");
        // BPJS Kesehatan 1%
        //$arr4=array(1 => "bpjs [1%]", "jht (k) [1%]", "bpjs (k) [1%]");
		
		// JHT 2% dan pensiun
        $arr2=array(1 => "jht [2%]", "jamsostek [2%]", "bpjs (t) [2%]","jht & pensiun");
		
        $bloop=3;
        for ($n=($m - 1); $n >= 1; $n--){
            $dt1=date("Y-m-d", mktime(0, 0, 0, $n - 1, $cut1, $y));
            $dt2=date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y));

            $query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datefr`='$dt1' AND
                         `datetl`='$dt2' AND `processpay`='sly'";
			//echo "1377 ". $query."<br>";			 
            $exec=sql_query($query);
            $row=sql_fetch_array($exec);

            // Apabila Income bulan lalu 0
            //if($bloop != 0 && $binc == 0) $binc=floatval(decrypt($row['incometxth']));
			
			
			$binc+=floatval(decrypt($row['incometxth']));
			
			//echo "tanggal ".$dt2." hasil ".floatval(decrypt($row['incometxth']))." total ".$binc."<br>";

			//echo "1384 bloop ".$bloop." -- Income  " .$binc."<br>";
            // Apabila pajak bulan lalu ke-n lebih besar dari bulan lalu            
			//if($bloop != 0 && $btax < floatval(decrypt($row['pph21monthly'])))
            $btax+=floatval(decrypt($row['pph21monthly']));
			
			//echo "1388 pajak ".$btax." pajak asli ".floatval(decrypt($row['pph21monthly']))."<br>";
            //$bdectx+=floatval(decrypt($row['deducbtx']));
            $bdecun+=floatval(decrypt($row['deducatx']));

            for ($j=1; $j <= 50; $j++) {
                $value = floatval(decrypt($row['amount' . $j]));					
				if (array_search(strtolower($row['desc' . $j]), $arr2) > 0) {
                    $dectx += $value;
                    $jht2 += $value;					
                }
				
                /*if (array_search(strtolower($row['desc' . $j]), $arr1) > 0) {
                    $dectx += $value;

                    $jht1 += $value;
                }

                if (array_search(strtolower($row['desc' . $j]), $arr3) > 0) {
                    $dectx += $value;

                    $jht3 += $value;
                }

                if (array_search(strtolower($row['desc' . $j]), $arr4) > 0) {
                    $dectx += $value;

                    $jht4 += $value;
                }*/
            }

            $query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datefr`='$dt1' AND
                         `datetl`='$dt2' AND `processpay`='bns'";

            $exec2=sql_query($query);
            $row2=sql_fetch_array($exec2);

            for ($j=1; $j <= 50; $j++){
                $value=floatval(decrypt($row2['amount' . $j]));

                switch (strtolower($row2['desc' . $j])){
                    case "bonus":
                        $bonus+=$value;
                        break;
                }
            }

            $bloop--;

            $query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datefr`='$dt1' AND `datetl`='$dt2'
						  AND `periode_bonus`='" . substr($dt2, 0, 7) . "-01' AND `processpay`='thr'";
            $exec=sql_query($query);
            $row=sql_fetch_array($exec);
            if($row){
                for($c=1; $c <= 50; $c++){
                    if(strtolower($row["desc" . $c]) == "thr"){
                        $thr+=floatval(decrypt($row["amount" . $c]));
                        break;
                    } // strtolower($row["desc" . $c]) == "thr"
                } // for($c=1; $c <= 50; $c++)
            } // $row
        } // for ($n=($m - 1); $n >= 1; $n--)

        // Akumulasi thr pada bulan ini
        if($process != 2) {
           //$dectx=0;
            $query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datefr`='$datepicker' AND `datetl`='$datepicker2'
				  AND `periode_bonus`='" . substr($datepicker2, 0, 7) . "-01' AND `processpay`='thr'";
            $exec = sql_query($query);
            $row = sql_fetch_array($exec);

            if($row) $btax=floatval(decrypt($row['pph21monthly']));

            for ($c = 1; $c <= 50; $c++) {
                if (strtolower($row["desc" . $c]) == "thr") {
                    $thr += floatval(decrypt($row["amount" . $c]));
                    break;
                }
            }
        }
        // ======================================================================================

        // Akumulasi bonus pada bulan ini
        if($process != 3) {
            $query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datefr`='$datepicker' AND `datetl`='$datepicker2'
				  AND `periode_bonus`='" . substr($datepicker2, 0, 7) . "-01' AND `processpay`='bns'";
            $exec = sql_query($query);
            $row = sql_fetch_array($exec);

            if($row) $btax=floatval(decrypt($row['pph21monthly']));

            for ($c = 1; $c <= 50; $c++) {
                if (strtolower($row["desc" . $c]) == "bonus") {
                    $bonus += floatval(decrypt($row["amount" . $c]));
                    break;
                }
            }
        }
        // ======================================================================================

        if($process == 2 || $process == 3){
            $dectx=0;
            /*for ($j=1; $j <= 50; $j++){
                if (array_search(strtolower($desc[$j]), $arr1) > 0) $amount[$j]=0;
                if (array_search(strtolower($desc[$j]), $arr1) > 0) $amount[$j]=0;
                if (array_search(strtolower($desc[$j]), $arr1) > 0) $amount[$j]=0;
                if (array_search(strtolower($desc[$j]), $arr1) > 0) $amount[$j]=0;
            }*/
        }
		
    } // $m > 1
	
	
    $inctxth+=$binc + $bonus + $thr;
	//echo "1359 GROSS ".$inctxth." dari ".$binc ."+". $bonus ."+". $thr."<br><br>";
	
	
    $pajak=$btax;

    $addincome=$bonus + $thr;

    $s="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' order by `datet`";
    $q=sql_query($s);
    $d=sql_fetch_array($q);

    $taxarea=$r['astekcalc'];
    $marital=$d['maritalcid'];
    if($marital == "") $marital="1,S0";

    if (strlen($marital) == 4) $janak=strtolower(substr($marital, 3, 1)) + 0;
    elseif(strlen($marital) > 4) $janak=strtolower(substr($marital, 4, 1)) + 0;

    $jistri=strtolower(substr($marital, 2, 1));
    $jistri = ($jistri == "s" || $jistri == "t")? 0: 1;
    $dependent=(int)$janak;

    $year_hire=substr($hiredate, 0, 4);
    $year_process=substr($datepicker2, 0, 4);
    $month_hire=substr($hiredate, 5, 2) + 0;

    if ($year_hire == $year_process) $scalemonth = ($month_process - $month_hire) + 1;
    else $scalemonth = $month_process;

    $query="SELECT * FROM `tbpayparama` WHERE `taxarea`='$taxarea' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
    $mysql=sql_query($query);
    $r3=sql_fetch_array($mysql);

    // Maksimal jumlah tanggungan
    $maxa=intval($r3['maxnumdep']);

    if($dependent > $maxa) $tdependent=$maxa;
    else $tdependent=$dependent;

    // Menghitung PTKP WP Sendiri
    if($marital != ""){
        $ptkpwp=$r3['yptkp'];

        // Menghitung Tunjangan anak
        $tanak=$r3['ymaxamodep'] * $tdependent;

        // Menghitung Tunjangan istri
        $tistri=$r3['ymaxamodep'] * $jistri;
    }

    $ptkptunjangan=encrypt($tanak + $tistri);
	//echo "ptkp ".$ptkptunjangan."<br>";
    $str_pph=strtolower($bjabpph21) == "1,yes"? 5: 0;
    $posalw=$r3['posalwperc'] == "0"? $str_pph: $r3['posalwperc'];

    // digunakan untuk menghitung method gross up
    // Menghitung biaya jabatan Edit Toto
    if ($intTX <= 1) $bjabatan=round($inctxth * ($posalw / 100));
    else $bjabatan=round(($inctxth + floatval($Tpph21monthly)) * ($posalw / 100));
	
	//echo "B.Jabatan ".$bjabatan."<br>";
	
    //untuk hitung THR
    $binctx=round($inctx * ($r3['posalwperc']/100));

    //untuk cek perkaliannya sesuai dengan hire date dan tanggal resign
    if ($year_hire == $year_process) $D_Hire=13 - intval($month_hire);
    else if ($year_process > $year_hire) $D_Hire=12;

    list($vY, $vM, $vD)=explode("-", $r["hiredate"]);

    if($year_process == $vY){
        $calc_periode=(12 - ($vM - 1));
        $calc_pembagi=intval(substr($datepicker2, 5, 2)) - ($vM - 1);
    } else {
        $calc_periode=12;
        $calc_pembagi=intval(substr($datepicker2, 5, 2));
    }

    $year_resign=substr($resigndate, 0, 4);
    $year_process=substr($datepicker, 0, 4);
    $month_resign=substr($resigndate, 5, 2);

    if ($year_resign == $year_process) $D_Resign=12 - intval($month_resign);
    elseif ($year_process != $year_resign) $D_Resign=0;

    if($resigndate >= $datepicker && $resigndate <= $datepicker2){
        list($vY, $vM, $vD)=explode("-", $resigndate);

        if(intval(substr($resigndate, 8, 2)) <= 15) $xminperiode=0;
        else $xminperiode=1;
    } else $xminperiode=0;

    $inc=0;

    if(($calc_pembagi - $xminperiode) == 0)
        $x_periode=(30 * $calc_periode) / (30 * 1);
    else
        $x_periode=(30 * $calc_periode) / (30 * ($calc_pembagi - $xminperiode));

    $priode=$calc_pembagi - $xminperiode;

    // Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
    if ($bjabatan > (floatval($r3['mposalwamo']) * $priode)) $bjabatan=floatval($r3['mposalwamo']) * $priode;
	
	//echo "1463 B.Jabatan ".$bjabatan."<br>";
    // Biaya jabatan + deduction => Total deduct
    $bdeduct=$bjabatan + $dectx + $decun;
	//echo "1611 potongan ". $bdeduct."=".$bjabatan ."+". $dectx ."+". $decun."<br>";
	
	//echo "1468 Potongan B.Jab + JHT Pensiun ".$bjabatan ."+". $dectx ."+". $decun."=".$bdeduct."<br>";
    // Income tax - before income tax
    // $inc=$bonus + $thr;

    if (substr($r['taxmethodid'], 0, 1) == 1 || substr($r['taxmethodid'], 0, 1) == 3){
        // Penghitungan Gross dan Nett
        // Income saat ini - Total deduct
        $ttl_inc=$inctxth - $bdeduct;
		//echo "1474 GROSSS ".$ttl_inc."<br>";
        $bruto=(($ttl_inc / $scalemonth) * $calc_periode) + $inc;
        $brutonml=($ttl_inc / $scalemonth) * $calc_periode;
        $brutopph=$ttl_inc;
    }else if (substr($r['taxmethodid'], 0, 1) == 2){
        // Penghitungan Gross Up
        // Income saat ini + pph 21 bulanan => Total income month
        $incmonth=$inctxth + floatval($Tpph21monthly);

        // Before income + before pph 21 bulanan => Total before income month
        $bincmonth=$binctxth + floatval($bTpph21monthly);

        // Total income month - Total deduct
        $ttl_inc=$incmonth - $bdeduct;

        // Total before income month - Total before deduct
        $ttl_binc=$bincmonth;

        $bruto=((($ttl_inc + $ttl_binc) / ($scalemonth)) * $calc_periode) + $inc;
        $brutopph=$ttl_inc + $ttl_binc;
    }
	
    $annual_income=((round($brutopph) - $addincome) * ($x_periode) + $addincome);
	
	//echo "1498 Annual Income ".$annual_income. " Pengalinya ".$x_periode."<br>";
	

    $ptkp=round($ptkpwp + $tanak + $tistri);// Menghitung PTKP
	
	//echo "1503 PTKP =".$ptkp."<br>";
    $pkp=round($annual_income - $ptkp); // Menghitung PKP
    $pkp=intval($pkp / 1000) * 1000;

    $pkp_mirror=$pkp;
	
	//echo "1509 PKP ".$pkp_mirror."<br>";
    $status_tax=$status_tax = ""? 1: $status_tax;

    if($status_tax==1){
        //Gross
        for($t = 1; $t <= 5; $t++){
            if ($pkp_mirror <= 0)
                break;
            elseif ($r3['rate'.$t.'limit'] >= $pkp_mirror)
                $ypph=round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypph;
            else
                $ypph=round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypph;

            $pkp_mirror=$pkp_mirror - $r3['rate' . $t . 'limit'];
        }
    }elseif($status_tax == 3){
        //Nett
        for($t=1;$t<=5;$t++){
            if ($pkp_mirror<=0) break;
            else if ($r3['rate' . $t . 'limit'] >= $pkp_mirror)
                $ypph=round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypph;
            else
                $ypph=round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypph;

            $pkp_mirror=$pkp_mirror - $r3['rate' . $t . 'limit'];
        }
    }elseif($status_tax == 2){
        //Gross Up
        $nilai_awal=0;
        $temp_mid=0;
        $temp_limit = 0;
        $rate_awal=0;

        for($t=1; $t <= 4; $t++){
            $limit=$r3['rate' . $t . 'limit'];
            $perce=$r3['percrate' . $t];
            $mid=($limit -	$temp_limit) * ($perce / 100);
            $nilai_akhir=$limit - $mid;
            $rate_akhir=$nilai_akhir - $temp_mid;

            if($t == 4){
                if ($pkp_mirror > $nilai_awal)
                    $ypph=round(($pkp_mirror - $rate_awal) * ($perce / (100 - $perce)) + $temp_mid);
            } else {
                if ($pkp_mirror >= $nilai_awal && $pkp <= $rate_akhir)
                    $ypph=round(($pkp_mirror - $rate_awal) * ($perce / (100 - $perce)) + $temp_mid);
            }

            $rate_awal = $rate_akhir;
            $temp_limit = $limit;
            $temp_mid += $mid;
            $nilai_awal=$limit - $mid;
        }
    }

    $taxid=$r["taxid"];
    //untuk yang NON NPWP maka perkaliannya beda
    //if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
	if ($r["taxid"] == ""){
        $taxid="";
        $query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
        $exec=sql_query($query);
        $row=sql_fetch_array($exec);

        $ypph=round(($row['percnonnpwp'] / 100) * $ypph);
    }//endif npwp

    $pph21monthly=round($ypph  * ((30 * ($calc_pembagi - $xminperiode)) / ($calc_periode * 30)));
   // echo "1576 round(".$ypph."  * ((30 * (".$calc_pembagi." - ".$xminperiode.")) / (".$calc_periode." * 30)))<BR />";
	
    $pphpaid=$pph21monthly - $pajak;

    if($pphpaid < 0) $pphpaid=0;
	
	//echo "hasil Pajak ".$pphpaid."<br>";
    if($status_tax == 1){
        $h++;
        $desc[$h]="PPH21";
        $amount[$h]=$pphpaid;
        $descP.="-";
        $display.="c";
        $ptdarr.="u";
    }elseif($status_tax == 2){
        $h++;
        $desc[$h]="Tunjangan PPH21";
        $amount[$h]=$pphpaid;
        $descP.="T";
        $display.="u";
        $ptdarr.="u";
    }elseif($status_tax == 3){
        $h++;
        $desc[$h]="PPH21";
        $amount[$h]=$pphpaid;
        $descP.="T";
        $display.="u";
        $ptdarr.="u";
    }
}

function attendanceAllw(){
    global $desc; global $amount; global $i; global $datepicker; global $datepicker2; global $statement;
    global $YT; global $h; global $r; global $r2; global $companyids; global $countWork; global $fixA;
    global $workNormal;

    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $grp = $r['payattdid'];
        $amount[$h]=0;
        $YT = 0;

        $query = "SELECT `fixamount` FROM `tbpayattda` WHERE `attdgrp`='$grp' AND `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND`companyid`='$companyids'";
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);

        if(($r["hiredate"] >= $datepicker && $r["hiredate"] <= $datepicker2) ||
            ($r["resigndate"] >= $datepicker && $r["resigndate"] <= $datepicker2)) {
            if(substr($r["hiredate"], 8, 2) + 0 < 16 || substr($r["resigndate"], 8, 2) + 0 < 16)
                $amount[$h] = (floatval(decrypt($r3["fixamount"])) / $countWork) * $workNormal;
            else $amount[$h]=0;
        } else $amount[$h] = floatval(decrypt($r3["fixamount"]));
    }

    $fixA=$amount[$h];

    getTxnThnD($amount[$h]);
}



function bonus(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $r; global $r2; global $h; global $i; global $amount; global $desc; global $datepicker; global $datepicker2;
    global $notwork; global $companyids; global $periode_bonus;

    $desc[$h]=$r2['desc' . $i];

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $query="SELECT * FROM `tbpaybonusa` WHERE `bonusgrp`='" . $r["paybonusid"] . "' AND `datefr`<='$datepicker' AND
                `datetl`>='$datepicker2' AND `companyid`='$companyids'";
        $exec=sql_query($query);
        $r3=sql_fetch_array($exec);

        $opsi=$r3["opsi"];
        $based=$r3["based"];

        $length = floor((strtotime($datepicker2) - strtotime($r["hiredate"])) / (365 * 86400));

        if($opsi == 0) {
            if ($length >= 1 && $r3["monthpay"] == substr($datepicker2, 5, 2) + 0) {
                if ($r3["pressent"] <= $notwork)
                    $bonus = decrypt($r3["amount"]);
                elseif ($r3["pressent2"] <= $notwork)
                    $bonus = decrypt($r3["amount2"]);
            }
        } else {
            if ($length >= 1) {
                if($based == "Based Salary") {
                    $bonus = salary(1);
                } else {
                    $bonus = salary(1);
                    $bonus += serviceAllw(1);
                    $bonus += house_allowance(1);
                    $bonus += family_allowance(1);
                    $bonus += education_allowance(1);
                    $bonus += jobAllowance(1);
                }

                $bonus=$bonus * intval($r3["multiple"]);
            } else {
                list($y, $m, $d) = explode("-", $r["hiredate"]);

                $minPeriode=date("Y-m-d", mktime(0, 0, 0, $m + 3, $d, $y));
                if($minPeriode <= $datepicker2) {
                    if($based == "Based Salary") $bonus=salary(1);
                    else {
                        $bonus = salary(1);
                        $bonus += serviceAllw(1);
                        $bonus += house_allowance(1);
                        $bonus += family_allowance(1);
                        $bonus += education_allowance(1);
                        $bonus += jobAllowance(1);
                    }
                } // $minPeriode <= $datepicker2

                $month = 0;

                for ($j = 1; $j <= 12; $j++) {
                    $dateAdd = date("Y-m-d", mktime(0, 0, 0, $m + $j, $d, $y));

                    if ($dateAdd < $datepicker2) $month++;
                }

                $bonus = round(($bonus / 12) * $month);
            } // $length >= 1 && $r3["monthpay"] == substr($datepicker2, 5, 2) + 0
        } // $opsi == 0

        if($bonus != 0)  $periode_bonus=substr($datepicker2, 0, 7) . "-01";

        $amount[$h]=$bonus;
    } // floatval(decrypt($r2["amount" . $i])) > 0

    getTxnThnD($amount[$h]);
}



function education_allowance($v = 0){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $r2; global $i; global $r; global $desc; global $amount;
    global $datepicker; global $datepicker2; global $companyids;

    $desc[$h]=$r2['desc' . $i];

    if(floatval($r2["amount" . $i]) > 0)
        $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else {
        $num=0; $count=0;
        $query="SELECT * FROM `tbempfamilya` WHERE `status_family`='children' AND `empid`='" . $r["empid"] . "'
					ORDER BY `born` ASC";
        $exec=sql_query($query);
        while($ROW=sql_fetch_array($exec)){
            if(strtolower($ROW["status_family"]) == "children"){
                $num++;

                $age=floor((strtotime($datepicker2) - strtotime($ROW["born"])) / (86400 * 365));

                if($num <= $r["max_child"] && $ROW["tgl_input"] <= $datepicker2 &&
                    $age < $r["max_age"] && $age >= $r["min_age"]) $count++;
            } // strtolower($ROW["status_family"]) == "children"
        } // while($ROW=sql_fetch_array($exec))

        $grp=$r["payeduid"];

        $query="SELECT `fixamount` FROM `tbpayfamilyalwa` WHERE `educgroup`='$grp' AND `datefr`<='$datepicker' AND
                    `datetl`>='$datepicker2' AND `companyid`='$companyids'";
        $exec=sql_query($query);
        $ROW=sql_fetch_array($exec);

        $fix=floatval(decrypt($ROW["fixamount"]));

        $amount[$h]=$count * $fix;
    }

    if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}

function house_allowance($v = 0){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $r2; global $i; global $r; global $desc; global $amount;
    global $datepicker; global $datepicker2; global $companyids;

    $desc[$h]=$r2['desc' . $i];

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else {
        $grp=$r["payhouseid"];

        $query="SELECT `fixamount` FROM `tbpayhousealwa` WHERE `housegroup`='$grp' AND `datefr`<='$datepicker' AND
                    `datetl`>='$datepicker2' AND `companyid`='$companyids'";
        $exec=sql_query($query);
        $ROW=sql_fetch_array($exec);

        $amount[$h]=floatval(decrypt($ROW["fixamount"]));
    }

    if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}


function fee13(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
    global $datepicker; global $datepicker2; global $upah_pokok;

    $desc[$h]=$r2['desc' . $i];

    $length=floor((strtotime($datepicker2) - strtotime($r["hiredate"])) / (365 * 86400));

    if(floatval($r2["amount" . $i]) > 0){
        if($length >= 1 && (substr($datepicker2, 5, 2) + 0 == 12)) $amount[$h]=floatval(decrypt($r2["amount" . $i]));
        else $amount[$h]=0;
    } else {
        if($length >= 1 && (substr($datepicker2, 5, 2) + 0 == 12)) $amount[$h]=getAllowance();
        else $amount[$h]=0;
    }

    getTxnThnD($amount[$h]);
}

function fixallw(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
    global $datepicker; global $datepicker2; global $tunjangan_tetap;

    $desc[$h]=$r2['desc' . $i];

    if(floatval($r2["amount" . $i]) > 0)
        $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else {
        $length=floor((strtotime($datepicker) - strtotime($r["hiredate"])) / (365 * 86400));

        if($length > 0) $amount[$h]=round($salary * (25 /100));
        else  $amount[$h]=0;
    }

    $tunjangan_tetap=$amount[$h];

    getTxnThnD($amount[$h]);
}

function formslyemployee(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $r2; global $i; global $r; global $desc; global $amount;

    $desc[$h]=$r2['desc' . $i];
    $param=str_replace(" ", "_", strtolower($r2['desc' . $i]));
    $amount[$h]=floatval(decrypt($r[$param]));

    getTxnThnD($amount[$h]);
}

function formula(){

}

function getTxnThnD($summary){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $desc; global $jminus; global $salary; global $fieldhist; global $r2;
    global $r; global $i; global $tblhist; global $h; global $ptdarr;
    global $thtIuran;

    $parr=substr($r2['parr'], $i, 1);
    $taxarr=substr($r2['taxarr'], $i, 1);
    $tdarr=substr($r2['tdarr'], $i, 1);
    $tharr=substr($r2['tharr'], $i, 1);
    $disparr=substr($r2['disparr'], $i, 1);

    if ($taxarr == "c" && $tharr == "c"){
		if (strtolower($r2['stmnt' . $i])=='attendancededuction'){
			$summary=$summary * (-1);
			$inctxth+=$summary;
		}else{
			$inctxth+=$summary;
		}
		//echo "1850 ".$h."==".$summary." hasil ".$inctxth."<br>";
    }elseif ($taxarr == "c" && $tharr != "c"){
        $inctxth+=$summary;
        $inctx+=$summary;
		
		//echo "1855 ".$h."==".$summary." hasil ".$inctx."<br>";
    }

    if ($taxarr == "c" && $tdarr == "c"){
		$dectx+=$summary;
		//echo "1863 ".$h."==".$summary." hasil ".$dectx."<br>";
    }elseif ($taxarr != "c" && $tdarr == "c"){
		$decun+=$summary;
		//echo "1866 ".$h."==".$summary." hasil ".$decun."<br>";
	}

    if($tdarr == "c"){
        $ptdarr.="c";
        $thtIuran+=$summary;
    } else{
		$ptdarr.="u";
	}
}

function jobAllowance($v = 0){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $r2; global $i; global $r; global $desc; global $amount;
    global $datepicker; global $datepicker2; global $companyids;

    $desc[$h]=$r2['desc' . $i];

    if(floatval($r2["amount" . $i]) > 0) $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else{
        $grp = $r['payjobid'];

        $query = "SELECT `fixamount` FROM `tbpayjobalwa` WHERE `jobgroup`='$grp' AND `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);

        if($r3) $amount[$h] = floatval(decrypt($r3["fixamount"]));
        else $amount[$h] = 0;
    }

    if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}


function leaveAllw(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
    global $datepicker; global $datepicker2; global $upah_pokok;

    $desc[$h]=$r2['desc' . $i];

    $length=floor((strtotime($datepicker2) - strtotime($r["hiredate"])) / (365 * 86400));

    list($Y, $M, $D)=explode("-", $r["hiredate"]);

    $periode=substr($datepicker2, 0, 4) . "-" . $M . "-" . $D;

    if(floatval($r2["amount" . $i]) > 0){
        if($length >= 1 && $periode <= $datepicker2 && $periode >= $datepicker)
            $amount[$h]=floatval(decrypt($r2["amount" . $i]));
        else
            $amount[$h]=0;
    } else {
        if($length >= 1 && $periode <= $datepicker2 && $periode >= $datepicker)
            $amount[$h]=getAllowance();
        else
            $amount[$h]=0;
    }

    getTxnThnD($amount[$h]);
}

function leaveAllw2(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $h; global $i; global $r; global $r2;global $amount; global $desc; global $salary;
    global $datepicker; global $datepicker2; global $upah_pokok;

    $desc[$h]=$r2['desc' . $i];

    $length=floor((strtotime($datepicker2) - strtotime($r["hiredate"])) / (365 * 86400));

    list($Y, $M, $D)=explode("-", $r["hiredate"]);

    $periode=substr($datepicker2, 0, 4) . "-" . $M . "-" . $D;

    if(floatval(decrypt($r2["amount" . $i])) > 0){
        if($length >= 1 && $periode <= $datepicker2 && $periode >= $datepicker)
            $amount[$h]=floatval(decrypt($r2["amount" . $i]));
        else
            $amount[$h]=0;
    } else {
        if(($length % 7 == 0 || $length % 8 == 0) && ($length >= 1 && $periode <= $datepicker2 && $periode >= $datepicker))
            $amount[$h]=getAllowance();
        else
            $amount[$h]=0;
    }

    getTxnThnD($amount[$h]);
}

function loan(){
    global $desc; global $amount; global $r; global $r2; global $r3; global $h; global $descP;
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun; global $FROM_date;
    global $FROM_month; global $FROM_years; global $to_date; global $to_month; global $to_years;
    global $keico_username; global $now; global $salary; global $datepicker; global $datepicker2;
    global $tblhist; global $fieldhist; global $display;

    $descloan="";
    $query="SELECT `loantype`, `payamnt`,`principle`, `letternum`,`payseq` FROM `tbpayloantrka` WHERE `empid`='" . $r['empid'] . "' and
		        `processed`='c' AND (`dtofpay` BETWEEN '$datepicker' AND '$datepicker2') order by `loantype`, `dtofpay` asc";
	
	
    $mysql3=sql_query($query);
    while ($r3=sql_fetch_array($mysql3)){
        if ($descloan != $r3['loantype']){
            $h++;

            $desc[$h]=$r3['loantype']." ".$r3['payseq'];

            //$amount[$h]=floatval(decrypt($r3['payamnt']));
			$amount[$h]=floatval(decrypt($r3['principle']));
            $descloan=$r3['loantype']." ".$r3['payseq'];
            $descP.="-";
            $display.="c";
        } // $descloan != $r3['loantype']
    } // while ($r3=sql_fetch_array($mysql3))
}



function mealDeduction(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun; global $companyids;
    global $r; global $r2; global $h; global $i; global $amount; global $desc; global $countWork;
    global $fixM; global $work; global $datepicker; global $datepicker2; global $workNormal;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $query="SELECT * FROM `tbempmealdeduca` WHERE `empid`='" . $r["empid"] . "' ORDER BY `date` DESC";
        $sql=sql_query($query);
        while($row=sql_fetch_array($sql)){
            if($row["date"] <= $datepicker2) {
                $meal = $row["meal"];

                break;
            }
        }

        $query = "SELECT `amount`, `type` FROM `tbpaymealdeducta` WHERE `mealgrp`='$meal' AND `datefr`<='$datepicker2' AND
                    `datetl`>='$datepicker2' AND `companyid`='$companyids'";
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);
        $type=$r3["type"];

        if(($r["hiredate"] >= $datepicker && $r["hiredate"] <= $datepicker2) ||
            ($r["resigndate"] >= $datepicker && $r["resigndate"] <= $datepicker2)) {
            $grp = $r['paymealid'];

            if($fixM > 0) {
                $summary = $fixM;
            } else {
                $query = "SELECT `fixamount` FROM `tbpaymeala` WHERE `mealgrp`='$grp' AND `datefr`<='$datepicker2' AND
                    `datetl`>='$datepicker2' AND `companyid`='$companyids'";
                $mysql3 = sql_query($query);
                $r3 = sql_fetch_array($mysql3);

                $summary = (floatval(decrypt($r3["fixamount"])) / $countWork) * $workNormal;
            }
        } else $summary=floatval(decrypt($r3["amount"]));

        if($summary > 0){
            $amount[$h]=round($summary / $countWork) * $workNormal;

            if($type == "half") $amount[$h]=$amount[$h] / 2;
        }
    }

    getTxnThnD($amount[$h]);
}




function Pembulatan1000($angka,$rounding){
    $kelipatan = $rounding;
    if ($angka != 0) $sisa = $angka % $kelipatan;
    else $sisa=0;

    $hasilBulat = floor($angka - $sisa);

    return $hasilBulat;
}

function pension(){
    global $h; global $leveltrk; global $desc; global $amount; global $i; global $FROM_date;
    global $r2; global $to_month; global $to_years; global $datepicker; global $datepicker2;
    global $to_date; global $r; global $inctx; global $incth; global $salary; global $dectx;
    global $decun; global $salarys; global $fieldhist; global $periode; global $idjamsostek;
    global $tblhist; global $FROM_month; global $inctxth; global $category; global $FROM_years;
    global $maritalcid; global $upah_pokok;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;

    if(strtolower($category) == "1,monthly" || (strtolower($category) == "2,daily" && $periode == 2)){
        $desc[$h]=$r2['desc' . $i];
        $amount[$h]=0;

        $prc=floatval($r2['perc'.$i]);
		
		//if ($prc==''){$prc='1';} //untuk pension SGL hanya 1 persen
		
        $query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker2' AND
			        `datetl`>='$datepicker2'";
        $mysql3=sql_query($query);
        $r3=sql_fetch_array($mysql3);
        if ($r3){
            $base=$r3['jsostekbase'];
            if (strtolower($base) == "based salary"){
                $upah_pokok=$upah_pokok > $r3["pension"]? $r3["pension"]: $upah_pokok;

                $amount[$h]=(($upah_pokok * $prc) / 100);
            }else if(strtolower($base)=="based + allowance"){
                $based=getAllowance();
                $based=$based > $r3["pension"]? $r3["pension"]: $based;
                $amount[$h]=(($based * $prc) / 100);
            }else if (strtolower($base) == "grade/level"){
                $query="SELECT * FROM `tbpaygradea` WHERE `gradeid`='" . $r['empgrade'] . "'";
                $exec=sql_query($query);
                $r2=sql_fetch_array($exec);

                $based=floatval(decrypt($r2['gradea']));
                $based=$based > $r3["pension"]? $r3["pension"]: $based;
                $amount[$h]=(($based * $prc) / 100);
            }else if(strtolower($base)=="reg min payment umr"){
                $based=floatval($r3['regminpay2']);
                $based=$based > $r3["pension"]? $r3["pension"]: $based;
                $amount[$h]=(($based * $prc) / 100);
            } // strtolower($base) == ?
        } // $r3
    } // strtolower($category) == "1,monthly" || (strtolower($category) == "2,daily" && $periode == 2)

    getTxnThnD($amount[$h]);
}

function reimburse(){
    global $r; global $datepicker; global $datepicker2; global $h; global $desc;
    global $amount; global $descP; global $display; global $ptdarr;

    $WHERE="";
    $WHERE2=" ";

    $statement="";
    $query="SELECT `stmnt`, `ttl_amount`, `empid`, `date_treat`, `approved`, `processed` FROM `tbpayreimbursea` WHERE
                `empid` = '" . $r["empid"] . "' AND (`date_treat` BETWEEN '$datepicker' AND '$datepicker2') AND `approved`='c'
                ORDER BY `stmnt` ASC";
    $exec=sql_query($query);
    while($row=sql_fetch_array($exec)){
        if(!empty($row['stmnt'])){
            if(strtolower($statement) != strtolower($row['stmnt'])){
                $h++;

                $desc[$h]="Reimburse " . ucfirst($row['stmnt']);
                $amount[$h]+=$row['ttl_amount'];
                $descP.="-";
                $display.="c";
                $ptdarr.="u";
                $statement=$row['stmnt'];
            } else $amount[$h]+=$row['ttl_amount'];

            if(strtolower($row["processed"]) == 'u'){
                $query="UPDATE `tbpayreimbursea` SET `processed` = 'c',	`date_pay` = '$datepicker2' WHERE `processed`='u'";
                sql_query($query);
            }
        } // !empty($row['stmnt'])
    } // while($row=sql_fetch_array($exec))
}



function serviceAllw($v = 0){
    global $h; global $r; global $r2; global $leveltrk; global $desc; global $i; global $inctxth;
    global $FROM_date; global $FROM_month; global $FROM_years; global $to_date; global $to_month;
    global $countWork; global $inctx; global $kerja_datefr; global $kerja_datetl; global $salary;
    global $arrMasakerjaData; global $decun; global $statement; global $amount; global $to_years;
    global $kerja_amount; global $datepicker; global $datepicker2; global $incth; global $dectx;
    global $arrMasakerja; global $hiredate; global $ALLOWANCE;

    $Group_Masa=$r['masakerja_allw'];
    $GPay=$r['paygrpid'];

    $desc[$h]=$r2['desc' . $i];
    $statement[$h]=$r2['stmnt' . $i];
    $amount[$h]=0;

    if(floatval($r2["amount" . $i]) > 0)
        $amount[$h]=floatval(decrypt($r2["amount" . $i]));
    else {
        if(!empty($hiredate)){
            // Cek Apakah Sudah bekerja >= 1 tahun
            $selisih=abs(strtotime($datepicker2) - strtotime($hiredate));
            $year=floor($selisih / (365 * 86400));

            if($r["min_work"] <= $year) {
                $summary = 0;
                $arr = $ALLOWANCE["service"][$r["payserviceid"]];
                if (is_array($arr["datefr"])) {
                    foreach ($arr["datefr"] as $key => $value) {
                        if ($arr["datefr"][$key] <= $datepicker2 && $arr["datetl"][$key] >= $datepicker2)
                            $summary = $arr["amount"][$key];
                    } // foreach($arr["datefr"] as $key => $value)
                } // is_array($arr["datefr"])

                $amount[$h] = $year * $summary;
            } else $amount[$h] = 0;
            // $r["min_work"] <= $year
        } // !empty($hiredate)
    } // floatval($r2["amount" . $i]) > 0

    if($v == 1) return $amount[$h]; else getTxnThnD($amount[$h]);
}




function thr(){
    global $inctxth; global $dectx; global $decun; global $salary; global $process;
    global $h; global $desc; global $separate_slip; global $incth; global $tblhist;
    global $FROM_date; global $FROM_month; global $FROM_years; global $datepicker2;
    global $start1_daily; global $datepicker; global $fieldhist; global $leveltrk;
    global $r2; global $i; global $to_month; global $flagthr; global $amount;
    global $ranges; global $inctx; global $r; global $r3; global $to_date;
    global $to_years; global $periode_bonus;global $title_allowance; global $ammount_thr;

    $amount[$h]=0;

    $thr=0;
    $HR=0;
    $temp="";
    $arrDT=array();
    $arrNUM=array();
    $arrCHK=array();
    $arrDesc=array();
    $query="SELECT * FROM `tbpaythra` WHERE `thrgrp`='".$r["paythrid"]."' AND (`datepay` BETWEEN '$datepicker' AND '$datepicker2')
		        ORDER BY `thrgrp` ASC";
				
				
    $exec=sql_query($query);
    $row=sql_fetch_array($exec);

    $opsi=$row["opsi"];
    $based=$row["based"];
    $multiple=intval($row["multiple"]);
    list($y, $m, $d)=explode("-", $r["hiredate"]);
    $minPeriode=date("Y-m-d", mktime(0, 0, 0, $m + 12, $d, $y));
	
    if($opsi == 1) $amount[$h]=decrypt($row["fixamount"]);
    else {
        if($minPeriode < $datepicker2) {
            if($based == "Based Salary") $thr=salary(1);
            else {
                $thr=salary(1);		
                $thr += title_allowance(1);				
				$thr += family_allowance(1);
				$thr += fungsional_allowance(1);
				$thr += Port_Off_Allowance(1);
            }
			
			//echo "2485 FGC salary ".salary(1)." title ".title_allowance(1)." family ".family_allowance(1)." fungsional ".fungsional_allowance(1)." port ".Port_Off_Allowance(1)."<br>";
            $thr=$thr * $multiple;			
			//echo "2487 FGC hasil ".$thr."=".$thr ."*". $multiple."<br>";			
        } else {
            // Jika karyawan di bawah 1 tahun maka mendapatkan perhitungan prorate
            // Dan apabila karyawan dibawah 1 bulan tidak mendapatkan thr
            $minPeriode=date("Y-m-d", mktime(0, 0, 0, $m + 1, $d, $y));
			
            if($minPeriode <= $datepicker2) {
                if($based == "Based Salary") $thr=salary(1);
                else {
                    $thr = salary(1);
					
                    $thr += title_allowance(1);
                    $thr += family_allowance(1);
                    $thr += fungsional_allowance(1);
                    $thr += Port_Off_Allowance(1);
                    //$thr += jobAllowance(1);
                }

                $month=0;

                for($j = 1; $j <= 12; $j++){
                    $dateAdd=date("Y-m-d", mktime(0, 0, 0, $m + $j, $d, $y));

                    if($dateAdd < $datepicker2) $month++;
                }

                $thr=round(($thr / 12) * $month);				
            } else $thr=0;
        }

        $amount[$h]=$thr;
    }
	
	$ammount_thr=$amount[$h];
    if($thr != 0)  $periode_bonus=substr($datepicker2, 0, 7) . "-01";

    $desc[$h]=$r2['desc' . $i];

    getTxnThnD($amount[$h]);
}

function tugu_mandiri(){
    global $h; global $leveltrk; global $desc; global $amount; global $i; global $FROM_date;
    global $r2; global $to_month; global $to_years; global $datepicker; global $datepicker2;
    global $to_date; global $r; global $inctx; global $incth; global $salary; global $dectx;
    global $decun; global $salarys; global $fieldhist; global $periode; global $idjamsostek;
    global $tblhist; global $FROM_month; global $inctxth; global $category; global $FROM_years;
    global $maritalcid; global $upah_pokok; global $thtIuran;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;

    if((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)){
        $prc=floatval($r2['perc'.$i]);
        $amount[$h]=((getAllowance() * $prc) / 100);

        getTxnThnD($amount[$h]);
    }
}

function transDeduction(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun; global $companyids;
    global $r; global $r2; global $h; global $i; global $amount; global $desc; global $countWork;
    global $fixT; global $work; global $datepicker; global $datepicker2; global $workNormal;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    else {
        $query="SELECT * FROM `tbemptransdeduca` WHERE `empid`='" . $r["empid"] . "' ORDER BY `date` DESC";
        $sql=sql_query($query);
        while($row=sql_fetch_array($sql)){
            if($row["date"] <= $datepicker2) {
                $trans = $row["transport"];
                break;
            }
        }

        $query = "SELECT `amount`, `type`, `percentage` FROM `tbpaytransdeducta` WHERE `transgrp`='$trans' AND `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
        $mysql3 = sql_query($query);
        $r3 = sql_fetch_array($mysql3);
        $type=$r3["type"];
        $percentage=$r3["percentage"];

        if(($r["hiredate"] >= $datepicker && $r["hiredate"] <= $datepicker2) ||
            ($r["resigndate"] >= $datepicker && $r["resigndate"] <= $datepicker2)) {
            $grp = $r['paytransid'];

            if($fixT > 0) {
                $summary = $fixT;
            } else {
                $query = "SELECT `fixamount` FROM `tbpaytransa` WHERE `transgrp`='$grp' AND `datefr` <='$datepicker2' AND
                    `datetl` >='$datepicker2' AND `companyid`='$companyids'";
                $mysql3 = sql_query($query);
                $r3 = sql_fetch_array($mysql3);

                $summary = (floatval(decrypt($r3["fixamount"])) / $countWork) * $workNormal;
            }
        } else $summary=floatval(decrypt($r3["amount"]));

        if($summary > 0){
            $amount[$h]=($summary - (round($summary / $countWork) * $workNormal)) * ($percentage / 100);

            if($type == "half") $amount[$h]=$amount[$h] / 2;
        }
    }

    getTxnThnD($amount[$h]);
}

function BPJS(){
    global $inctx; global $incth; global $inctxth; global $dectx; global $decun;
    global $salary; global $leveltrk; global $desc; global $amount; global $i; global $FROM_date;
    global $to_date; global $to_month; global $to_years; global $datepicker; global $datepicker2;
    global $FROM_month; global $r2; global $inctx; global $incth; global $dectx; global $inctxth;
    global $FROM_years; global $salarys; global $category; global $periode; global $idjamsostek;
    global $tblhist; global $fieldhist; global $maritalcid; global $r; global $decun; global $h;
    global $upah_pokok; global $bpjs; global $bpjs_active; global $bpjs_date; global $upahsgl;

    $desc[$h]=$r2['desc' . $i];
    $amount[$h]=0;

    if(floatval(decrypt($r2["amount" . $i])) > 0)
        $amount[$h]=floatval(decrypt($r2['amount' . $i]));
    elseif(((strtolower($category) == "1,monthly") || (strtolower($category) == "2,daily" && $periode == 2)) &&
        $datepicker2 >= "2015-07-01"){
        $bpjs="";

        if (getAllowance() > 0){
            $prc=floatval($r2['perc'.$i]);
			
            $query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r['astekcalc'] . "' AND `datefr`<='$datepicker2'
                        AND `datetl`>='$datepicker2'";
            $mysql3=sql_query($query);
            $r3=sql_fetch_array($mysql3);
            if ($r3){
                $ptkp=$r3['yptkp'];
                $mptkp=$r3['mptkp'];
                $rangeSalary1= (($ptkp + ($mptkp * 2)) / 12) * 2;
                $rangeSalary2 = (($ptkp +($mptkp * 2)) / 12) * 1.5;

                $prc=floatval($r2['perc'.$i]);

                if(getAllowance() >= $rangeSalary1) $ramount = ($rangeSalary1 * $prc) /100;
                else $ramount = (getAllowance() * $prc) / 100;

                if($rangeSalary2 > getAllowance()) $bpjs="Plan 2";
                else $bpjs="Plan 1";

                $amount[$h]=$ramount;
            } // $r3*/
        } // getAllowance() > 0
    }

    getTxnThnD($amount[$h]);
}

function getAllowance($str=0){
    global $r; global $amount;global $temp_titleallw; global $temp_familyallw;global $temp_functallw;global $temp_portoffallw;
	global $upahsgl;global $r2; global $datepicker; global $datepicker2;global $basicsalary;

    $tot_sum=0;

    /*$query="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='" . $r["paygrpid"] . "'";	
    $exec=sql_query($query);
    $row=sql_fetch_array($exec);

    for($i = 1; $i <= 50; $i++){
        $desc=strtolower($row["desc" . $i]);
        if($desc == "base salary" || $desc == "basic salary" || $desc == "salary" || $desc == "upah") $tot_sum+=$amount[$i];
        elseif(strtolower(substr($row["starr"], $i, 1)) == "n") $tot_sum+=$amount[$i];
    }*/
	
	
	/*if($datepicker <= $r["hiredate"] && $datepicker2 >= $r["hiredate"]){//prorata
		//tidak diambil karena memakai gaji pul (untuk upah)
		echo "masuk";
	}else{*/
		
		$tot_sum=$basicsalary+$temp_titleallw+$temp_familyallw+$temp_functallw+$temp_portoffallw; //upahnya sgl		
		$upahsgl=$tot_sum;
	//}
    return $tot_sum;
}

function tax_gaji_thr(){
    global $inctxth; global $dectx; global $decun; global $salary; global $process;
    global $h; global $desc; global $separate_slip; global $incth; global $tblhist;
    global $FROM_date; global $FROM_month; global $FROM_years; global $datepicker2;
    global $start1_daily; global $datepicker; global $fieldhist; global $leveltrk;
    global $r2; global $i; global $to_month; global $flagthr; global $amount;
    global $ranges; global $inctx; global $r; global $r3; global $to_date;
    global $to_years; global $periode_bonus;global $title_allowance; global $ammount_thr;

    
	//nulai thr ditambah dengan income dibulan sebelumnya
	//keluarkan pajaknya
	$total_salary_prev=0;
	$salarynthr=0;
	//lalu cek income bulan terakir
	$query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `processpay`='sly' order by `datetl` desc limit 1";
	$exec=sql_query($query);
	$row=sql_fetch_array($exec);
	$total_salary_prev=floatval(decrypt($row['incometxth']));
	
	//cek bulan thr ini bulan apa
	list($y,$m,$d)=explode("-",$row['datetl']);	
	$monthlast=intval($m);
	$pengali=12-$monthlast;
	
	//total dari last month sampai desember
	$total_salary_dec=($total_salary_prev/$monthlast) * $pengali;
	
	echo $total_salary_dec."=(".$total_salary_prev."/".$monthlast.") * ".$pengali."<br>";
	
	//maka salary + THR
	$salarynthr=$ammount_thr+$total_salary_prev+$total_salary_dec;
	
	
	echo $query."==".$salarynthr."<br>";exit;
	
	//baru hitung thr aja
	//keluarkan pajaknya
	//nilai B
	
	//kemudian kurangi A-b
	//lalu pajaknya di grossup
	
               
    
}

function Akumulasi_Pendapatan_THR(){
    global $r; global $datefr; global $calc_periode; global $FROM_years; global $bln;
    global $inctxth; global $bjabatan; global $taxarea; global $brutopph; global $r2;
    global $inctx; global $incth; global $fieldhist; global $bdecun; global $display;
    global $amount; global $binctx; global $binctxth; global $bincth; global $bdectx;
    global $pkp; global $ptkp; global $ptkpwp; global $tanakistri; global $bjabpph21;
    global $jstk; global $ypph; global $desc; global $descP; global $h; global $mpph;
    global $month_now; global $calc_periode; global $pkpnormal;
    global $pph21monthly; global $datepicker2; global $datepicker; global $dependent;
    global $brutonml; global $bjabatan; global $ptkptunjangan; global $Tpph21monthly;
    global $salary; global $jminus; global $ynpph; global $hiredate; global $flagthr;
    global $dectx; global $tblhist; global $to_month; global $resigndate; global $r3;
    global $intTX; global $bruto; global $joindate; global $taxarea; global $pphdesc;
    global $brutopph; global $to_years; global $decun; global $bonus; global $cut1;
    global $year_process; global $monthminus; global $month_process; global $marital;
    global $thr; global $annual_income; global $pphpaid; global $pajak; global $cut2;
    global $display; global $ptdarr; global $taxid; global $process; global $inctxth_x;
	global $salry_thr;
	
	
    $status_tax = substr($r['taxmethodid'],0,1);	
	$inctxth_x=$inctxth;
    $month_now=$to_month + 0;
    $binctxth=0;  $bjabatan=0; $bincth=0; $mpph=0; $bdectx=0; $bbjabatan=0;
    $ptkpwp=0; $tsa=0; $jstk=0; $ptkptunjangan=0; $pkp=0; $ypph=0; $bruto=0;
    $brutonml=0; $jistri=0; $dependent=0; $ptkp=0; $pkpnormal=0; $ynpph=0;
    $janak=0; $bTpph21monthly=0; $binctx=0;
	$intulang=0;
	
	
    // Ambil data-data bulan sebelumnya pada tahun yang berjalan
    list($y, $m, $d)=explode("-", $datepicker2);
    $m+=0;
    $btax=0; $binc=0; $bdecun=0; $bdectx=0;
    $jht1=0; $jht2=0; $jht3=0; $jht4=0;
    $bonus=0; $thr=0;
	
    if($m > 1){				
		// JHT 2% dan pensiun
        $arr2=array(1 => "jht [2%]", "jamsostek [2%]", "bpjs (t) [2%]","jht & pensiun");
		
        $bloop=3;
        for ($n=($m - 1); $n >= 1; $n--){
			$intulang++;
            $dt1=date("Y-m-d", mktime(0, 0, 0, $n - 1, $cut1, $y));
            $dt2=date("Y-m-d", mktime(0, 0, 0, $n, $cut2, $y));

            $query = "SELECT * FROM `tbpayprocessa` WHERE `empid`='" . $r['empid'] . "' AND `datefr`='$dt1' AND
                         `datetl`='$dt2' AND `processpay`='sly'";
			//echo "1377 ". $query."<br>";			 
            $exec=sql_query($query);
            $row=sql_fetch_array($exec);
            
			$binc+=floatval(decrypt($row['incometxth']));
			
			
			//echo "2777 ".$query." incomtxth ".floatval(decrypt($row['incometxth']))." total ".$binc."<br>";
            // Apabila pajak bulan lalu ke-n lebih besar dari bulan lalu            
			//if($bloop != 0 && $btax < floatval(decrypt($row['pph21monthly'])))
            $btax+=floatval(decrypt($row['pph21paid']));
			
            $bdecun+=floatval(decrypt($row['deducatx']));

			//echo "pajak ".floatval(decrypt($row['pph21paid']))." total ".$btax."<br>";
			//echo "jht ".floatval(decrypt($row['deducatx']))." total ".$bdecun."<br>";
            for ($j=1; $j <= 50; $j++) {
                $value = floatval(decrypt($row['amount' . $j]));					
				if (array_search(strtolower($row['desc' . $j]), $arr2) > 0) {
                    $dectx += $value;
                    $jht2 += $value;					
                }
            }
            $bloop--;            
        } // for ($n=($m - 1); $n >= 1; $n--)
    } // $m > 1
	
	for ($intthr=1;$intthr<=2;$intthr++){		
		if ($intthr==1){				
			$inctxth+=$binc + $bonus + $thr;
		}else{
			$inctxth=$binc;
		}
		$inctxth_x=($binc/$intulang)*(12-$intulang);//disetahunkan dulu
		$inctxth+=$inctxth_x;
		
		if ($intthr==1){	
			$salry_thr=$inctxth;
		}
		//$pajak=$btax;
		$s="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' order by `datet`";
		$q=sql_query($s);
		$d=sql_fetch_array($q);

		$taxarea=$r['astekcalc'];
		$marital=$d['maritalcid'];
		if($marital == "") $marital="1,S0";

		if (strlen($marital) == 4) $janak=strtolower(substr($marital, 3, 1)) + 0;
		elseif(strlen($marital) > 4) $janak=strtolower(substr($marital, 4, 1)) + 0;

		$jistri=strtolower(substr($marital, 2, 1));
		$jistri = ($jistri == "s" || $jistri == "t")? 0: 1;
		$dependent=(int)$janak;
		
		$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='$taxarea' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
		$mysql=sql_query($query);
		$r3=sql_fetch_array($mysql);

		// Maksimal jumlah tanggungan
		$maxa=intval($r3['maxnumdep']);

		if($dependent > $maxa) $tdependent=$maxa;
		else $tdependent=$dependent;

		// Menghitung PTKP WP Sendiri
		if($marital != ""){
			$ptkpwp=$r3['yptkp'];
			// Menghitung Tunjangan anak
			$tanak=$r3['ymaxamodep'] * $tdependent;
			// Menghitung Tunjangan istri
			$tistri=$r3['ymaxamodep'] * $jistri;
		}

		$ptkptunjangan=encrypt($tanak + $tistri);
		//echo "ptkp ".$ptkptunjangan."<br>";
		$str_pph=strtolower($bjabpph21) == "1,yes"? 5: 0;
		$posalw=$r3['posalwperc'] == "0"? $str_pph: $r3['posalwperc'];

		// digunakan untuk menghitung method gross up
		// Menghitung biaya jabatan Edit Toto
		$bjabatan=round($inctxth * ($posalw / 100));
		// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
		if ($bjabatan > (floatval($r3['mposalwamo']) * 12)) $bjabatan=floatval($r3['mposalwamo']) * 12;
		// Biaya jabatan + deduction => Total deduct
		$bdeduct=$bjabatan + $dectx + $decun;
		
		// Penghitungan Gross dan Nett
		// Income saat ini - Total deduct
		$ttl_inc=$inctxth - $bdeduct;
		$brutopph=$ttl_inc;
		$annual_income=$brutopph;
		
		$ptkp=round($ptkpwp + $tanak + $tistri);// Menghitung PTKP
		
		$pkp=round($annual_income - $ptkp); // Menghitung PKP	
		$pkp=intval($pkp / 1000) * 1000;
		
	
		$ypph=0;
		$pkp_mirror=$pkp;
		$status_tax=$status_tax = ""? 1: $status_tax;
		for($t = 1; $t <= 5; $t++){
			if ($pkp_mirror <= 0){
				break;
			}elseif ($r3['rate'.$t.'limit'] >= $pkp_mirror){
				$ypph=round(($pkp_mirror * ($r3['percrate' . $t] / 100))) + $ypph;
			}else{
				$ypph=round(($r3['rate' . $t . 'limit'] * ($r3['percrate' . $t] / 100))) + $ypph;
			}
			$pkp_mirror=$pkp_mirror - $r3['rate' . $t . 'limit'];
		}
		
		
		$taxid=$r["taxid"];
		//untuk yang NON NPWP maka perkaliannya beda
		//if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){
		if ($r["taxid"] == ""){
			$taxid="";
			$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
			$exec=sql_query($query);
			$row=sql_fetch_array($exec);
			$ypph=round(($row['percnonnpwp'] / 100) * $ypph);
		}//endif npwp
		
		if ($intthr==1){
			$tax_salthr=$ypph;
		}else{
			$tax_sal=$ypph;
		}
		//end salary + thr
	}	
	
	$ypph=$tax_salthr-$tax_sal;
	Akumulasi_GrossUp_THR();
	
	
	$hasil_tax=$ypph-$tax_sal;
		
	$amount[$h]=$hasil_tax;
	$pphpaid=$hasil_tax;
	echo "hasil ".$amount[$h];
    
}
function Akumulasi_GrossUp_THR($allwTax = 0, $notacum = 0){
    global $r; global $datefr; global $calc_periode; global $FROM_years; global $bln;
    global $inctxth; global $bjabatan; global $taxarea; global $brutopph; global $r2;
    global $inctx; global $incth; global $fieldhist; global $bdecun; global $display;
    global $amount; global $binctx; global $binctxth; global $bincth; global $bdectx;
    global $pkp; global $ptkp; global $ptkpwp; global $tanakistri; global $bjabpph21;
    global $jstk; global $ypph; global $desc; global $descP; global $h; global $mpph;
    global $month_now; global $calc_periode; global $pkpnormal;
    global $pph21monthly; global $datepicker2; global $datepicker; global $dependent;
    global $brutonml; global $bjabatan; global $ptkptunjangan; global $Tpph21monthly;
    global $salary; global $jminus; global $ynpph; global $hiredate; global $flagthr;
    global $dectx; global $tblhist; global $to_month; global $resigndate; global $r3;
    global $intTX; global $bruto; global $joindate; global $taxarea; global $pphdesc;
    global $brutopph; global $to_years; global $decun; global $bonus; global $cut1;
    global $year_process; global $monthminus; global $month_process; global $marital;
    global $thr; global $annual_income; global $pphpaid; global $pajak; global $cut2;
    global $display; global $ptdarr; global $loop; global $incpph; global $binc;
    global $btax; global $FINPROC; global $bpphpaid; global $pphdiff; global $bjabatan2;
    global $ypph2; global $pph21bonus; global $taxid;global $salry_thr;
	
	
	$incpph=$ypph;
	echo "tunjangan pphp ".$incpph."<br>";	
	$status_tax = substr($r['taxmethodid'],0,1);	
	$s="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$r[empid]' order by `datet`";
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	$taxarea=$r['astekcalc'];
	$marital=$d['maritalcid'];
		
	if (strlen($marital) == 4){
		$janak=strtolower(substr($marital, 3, 1)) + 0;
	}elseif(strlen($marital) > 4){
		$janak=strtolower(substr($marital, 4, 1)) + 0;
	}
	
	$jistri=strtolower(substr($marital, 2, 1));
	$jistri = ($jistri == "s" || $jistri == "t")? 0: 1;
	$dependent=(int)$janak;
		
	$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";
	$query2="SELECT * FROM [dbo].[tbpayparama] WHERE [taxarea]='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'";	
	$mysql=sql_query($query, $query2);	
	$r3=sql_fetch_array($mysql);
		
	// Maksimal jumlah tanggungan
	$maxa=intval($r3['maxnumdep']); 
	
	if($dependent > $maxa) 
		$tdependent=$maxa; 
	else 
		$tdependent=$dependent;			
		
// Menghitung PTKP WP Sendiri
	if($marital != ""){
		$ptkpwp=$r3['yptkp']; 
	
		// Menghitung Tunjangan anak
		$tanak=$r3['ymaxamodep'] * $tdependent;
		 
		// Menghitung Tunjangan istri
		$tistri=$r3['ymaxamodep'] * $jistri; 
	}
	
	$ptkptunjangan=encrypt($tanak + $tistri);		
	$str_pph=strtolower($bjabpph21) == "1,yes"? 5: 0;
	$posalw=$r3['posalwperc'] == "0"? $str_pph: $r3['posalwperc'];	
		
		
	$periode=12;	
	// Bulan berjalan
	$MP=substr($datepicker2, 5, 2) + 0;
	if($MP == 0) $MP = 1;
	if($FINPROC == 0) $MP = 1;
	if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12) $periode2 = $periode - 1; else $periode2=0;
	
	//untuk hitung THR
	$income=$salry_thr + $allwTax;	
	$income_yearly=($income * ($periode - $periode2)) / $MP;	
		
	$bjabatan=round($income * ($posalw / 100));	//$income_yearly * ($posalw / 100);		
	
	
	$bjabatan2=$inctx * ($posalw / 100);
	
	// Membandingkan Biaya jabatan yang diterima dengan maksimal yang akan diterima
	if ($bjabatan > (floatval($r3['yposalwamo'])*12)){
		$bjabatan=floatval($r3['yposalwamo'])* 12;}
	
	// Penghitungan Gross Up
	// Income saat ini + pph 21 bulanan => Total income month		
	$incmonth=$income - $bjabatan - $bdecun;//$income_yearly - $bjabatan - $decun;
		
	//echo "income ".$incmonth."=".$income_yearly."-". $bjabatan ."-" .$decun."<br>";
	$brutopph=round($incmonth);	
	
	//$annual_income=($incmonth * ($periode - $periode2)) / $MP;	;//$income_yearly;
	
	//echo "annualincome ".$annual_income."=".$incmonth ."* (".$periode ."-". $periode2.")) / ".$MP."<br>";//$income_yearly;
	
	//$annual_income2=$income_yearly + $inctx;
	$ptkp=$ptkpwp + $tanak + $tistri;// Menghitung PTKP	
	
	$pkp=$brutopph - $ptkp;//$incmonth - $ptkp; // Menghitung PKP
	$pkp=intval($pkp / 1000) * 1000;
	//echo "PKP ".$pkp."=".$incmonth." - ".$ptkp."<br>";
	
	$pkp2=$income_yearly + $inctx - $bjabatan - $bjabatan2 - $decun - $ptkp; // Menghitung PKP
		
	if($pkp > 0){	
	
		// Perhitungan asli/normal
		$ypph=0;
		$pkp_mirror=$pkp;
		//echo "pkpmiror ".$pkp."<br><br>";
		for($t=1;$t<=5;$t++){				
			if ($pkp_mirror<=0){
				break;
			}else if ($r3['rate'.$t.'limit'] >= $pkp_mirror){
				$ypph=($pkp_mirror * ($r3['percrate'.$t] / 100)) + $ypph;
				//echo "ratepajak0x ".$t."==>".$ypph."=(".$pkp_mirror." * (".$r3['percrate'.$t]." / 100)) + ".$ypph."<br><br>";
			}else{
				$ypph=round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100)) + $ypph);				
				//echo "ratepajak1x ".$t."==>".$ypph."=(".$r3['rate'.$t.'limit'] ."* (".$r3['percrate'.$t] ."/ 100)) + ".$ypph."<br><br>";				
			}
			
			$pkp_mirror=$pkp_mirror - $r3['rate'.$t.'limit'];	
			//echo "hasilrate1 ".$pkp_mirror."=".$pkp_mirror ."-". $r3['rate'.$t.'limit']."<br>";	
		}
		// ========================================================
		
		//untuk yang NON NPWP maka perkaliannya beda
		if ($r["taxid"] == "" || $r["registerdate"] > $datepicker2){				
			$query=sql_query("select * from `tbpayparama` where `taxarea`='".$taxarea."' AND `datefr`<='$datepicker2' AND `datetl`>='$datepicker2'");	
			$rnpwp=sql_fetch_array($query);
			$ypph=round(($rnpwp['percnonnpwp'] / 100) * ($ypph));
			$ypph2=round(($rnpwp['percnonnpwp'] / 100) * ($ypph2));
		}//endif npwp
		
		if(substr($datepicker2, 5, 2) != 12){
			$pph21monthly=round($ypph * $MP) / $periode;
			$pph21monthly2=($ypph2 * $MP) / $periode;
		
			$pph21monthly=round($pph21monthly - $pajak);
			//$pph21bonus=$ypph2 - $ypph;
			$pphpaid=$pph21monthly + $pph21bonus;
		} else {
			$pph21monthly=round($ypph2);
			//$pph21bonus=$ypph2 - $ypph;
			$pphpaid=round($pph21monthly + $pph21bonus);
		}
		//echo "Pajak ".$pphpaid."<br><br>";
		echo "Total Income = " . $income ."<br />";
		echo "B. Jabatan = " . $bjabatan ."<br />";
		echo "Iuran THT = " . $bdecun ."<br />";
		echo "Net Income = " . $incmonth . "<br />";	
		echo "Annual Income = " . $annual_income . "<br />";	
		echo "PTKP = " . $ptkp . "<br />";		
		echo "PKP = " . $pkp . "<br />";		
		echo "Pph Monthly = " . $ypph . "<br />";	
		echo "Pph Paid = " . $pph21monthly . "<br />";	
		echo "<br /><br />";
		
		if($allwTax != $pph21monthly){					
			Akumulasi_GrossUp_THR($pph21monthly, 1);
		} else {			
			$amount[$h]=$pph21monthly;			
			if($FINPROC == 0 && substr($datepicker2, 5, 2) == 12){
				//$pphdiff=$bpphpaid;
				//$pphpaid=$apph21monthly - $bpphpaid;
			}
		}
	}	
}	
function getAllowanceforOT($dateot){
    global $r; global $amount;global $temp_titleallw; global $temp_familyallw;global $temp_functallw;global $temp_portoffallw;
	global $upahsgl;global $r2; global $datepicker; global $datepicker2;global $basicsalary;

    $tot_sum=0;
	
	list($y,$m,$d)=explode("-",$datepicker);
	list($yot,$mot,$dot)=explode("-",$dateot);
	
	if ($m==12){ //khusus bulan januari ada pembacaan ke bulan desember untuk gajinya
		if ($mot==12){
			$date1=$y."-".intval($m-1)."-".$d;
			$date2=intval($y-1)."12".$d;
			$query="SELECT * FROM `tbpayprocessa` WHERE `empid`='".$r['empid']." and `datefr`='$date1' and `datetl`='$date2' and `processpay`='sly'";	
			$exec=sql_query($query);
			$row=sql_fetch_array($exec);
			
			for($i = 1; $i <= 50; $i++){
				$desc=strtolower($row["desc" . $i]);
				if($desc == "base salary" || $desc == "basic salary" || $desc == "salary" || $desc == "upah"){
					$tot_sum+=$amount[$i];
				}elseif($desc == "title allowance"){
					$tot_sum+=$amount[$i];
				}elseif($desc == "fungsional allowance"){
					$tot_sum+=$amount[$i];
				}elseif($desc == "family allowance"){
					$tot_sum+=$amount[$i];
				}elseif($desc == "port_office_allowance"){
					$tot_sum+=$amount[$i];
				}
			}
		}else{
			$tot_sum=$basicsalary+$temp_titleallw+$temp_familyallw+$temp_functallw+$temp_portoffallw; //upahnya sgl		
		}
		$upahsgl=$tot_sum;
	}else{
		$tot_sum=$basicsalary+$temp_titleallw+$temp_familyallw+$temp_functallw+$temp_portoffallw; //upahnya sgl		
		$upahsgl=$tot_sum;
	}
    
	
	
	/*if($datepicker <= $r["hiredate"] && $datepicker2 >= $r["hiredate"]){//prorata
		//tidak diambil karena memakai gaji pul (untuk upah)
		echo "masuk";
	}else{*/
		
		
	//}
    return $tot_sum;
}