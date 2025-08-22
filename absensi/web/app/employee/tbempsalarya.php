<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_terbilang.php";
	include "function_file/function_history.php";

	getSystem();

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));

	global $label; global $field;
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbemplistsalarya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Employee";
	$menu="Log Salary Employee";

	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php"); exit;}

	$empid = getMyCookies("empidcookies");

	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');
			  window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php';
			  </script>";
		exit;
	}

	$query="select * from `tbsecusernamea` where `username`='$keico_username'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	if($r){
		$vslry=$r['viewsalary'];
	}else{
		$vslry="u";
	}

	$t=date("Y") - 3;
	$s="select * from `tbempprssalarya` where ";
	for($i=1; $i <= 5; $i++){
		$t++;
		$WHERE="empid='$empid' AND LEFT(`date`, 4)='$t' ORDER BY `date` DESC";

		$q=sql_query($s.$WHERE);
		$d=sql_fetch_array($q);
		$samount[$t]=floatval(decrypt($d['salarynew']));
		$sdtreal[$t]=$d['date'];
		$sdtnum[$t]=sql_num_rows($q);
		if($sdtreal[$t] == "" || $sdtreal[$t] == "0000-00-00"){
			$sdtreal[$t]=$t . "-01-01";
		}
	}

	$s="select * from `tbtempsalary` where username='$empid' and status='0'";
	$q=sql_query($s);
	$c=sql_num_rows($q);
	$d=sql_fetch_array($q);
	if($c > 0){
		$g=substr($d['date'],0,4);

		$samount[$g];
	}

	if ($_POST['save'] || strtolower($_GET["action"]) == "change"){
		$empid=$_POST['empid'];
		$name=$_POST['name'];
		$salary=$_POST['salary'];
		$taxid=$_POST['taxid'];
		$jamsostek=$_POST['jamsostek'];
		$maritalcid=$_POST['maritalcid'];
		$paygrpid=$_POST['paygrpid'];
		$astekcalc=$_POST['astekcalc'];
		$taxmethodid=$_POST['taxmethodid'];
		$otid=$_POST['otid'];
		$ovrautoid=$_POST['ovrautoid'];
		$currid=$_POST['currid'];
        $typepayment=$_POST['typepayment'];
        $datepicker=$_POST['datepicker'];
        $empgrade=$_POST['gradeid'];
        $typesalary=$_POST['typesalary'];
        $countdatesalary=count($_POST['sdate']);
        $countdate=count($_POST['tdate']);
        $datepicker1=$_POST['datepicker1'];
        $kppid=$_POST['kppid'];
        
        // Allowance
        $payaddid = str_replace(",", "", $_POST['payaddid']);
        $payattdid=$_POST['payattdid'];
        $paybonusid=$_POST['paybonusid'];
        $payeduid=$_POST['payeduid'];
        $payfamid=$_POST['payfamid'];
        $payjobid=$_POST['payjobid'];
        $payhostpitalid=$_POST['payhostpitalid'];
        $payhouseid=$_POST['payhouseid'];
        $paymealid=$_POST['paymealid'];
        $paymedicalid=$_POST['paymedicalid'];
        $payserviceid = $_POST['payserviceid'];
		$paythrid=$_POST['paythrid'];
        $paytransid=$_POST['paytransid'];
		$payportid=$_POST['payportid'];
		$payfunctid=$_POST['payfunctid'];
		$payvehicleid=$_POST['payvehicleid'];

        // Deduction
        $payspsiid=$_POST['payspsiid'];
        $mealdeducts[1]=array("meal" => $_POST['mealid'][1], "periode" => $_POST['mealdt'][1]);
        $mealdeducts[2]=array("meal" => $_POST['mealid'][2], "periode" => $_POST['mealdt'][2]);
        $mealdeducts[3]=array("meal" => $_POST['mealid'][3], "periode" => $_POST['mealdt'][3]);
        $mealdeducts[4]=array("meal" => $_POST['mealid'][4], "periode" => $_POST['mealdt'][4]);
        $mealdeducts[5]=array("meal" => $_POST['mealid'][5], "periode" => $_POST['mealdt'][5]);
        $transdeducts[1]=array("trans" => $_POST['transid'][1], "periode" => $_POST['transdt'][1]);
        $transdeducts[2]=array("trans" => $_POST['transid'][2], "periode" => $_POST['transdt'][2]);
        $transdeducts[3]=array("trans" => $_POST['transid'][3], "periode" => $_POST['transdt'][3]);
        $transdeducts[4]=array("trans" => $_POST['transid'][4], "periode" => $_POST['transdt'][4]);
        $transdeducts[5]=array("trans" => $_POST['transid'][5], "periode" => $_POST['transdt'][5]);
		$paycoopid=$_POST['paycoopid'];

        // Bank
		$bankid=$_POST['bankid'];
        $bank2id=$_POST['bank2id'];
        $bank3id=$_POST['bank3id'];
		$accnumber=$_POST['accnumber'];
		$accnumber2=$_POST['accnumber2'];
		$accnumber3=$_POST['accnumber3'];
		$accname=$_POST['accname'];
		$accname2=$_POST['accname2'];
		$accname3=$_POST['accname3'];
        $salrypertrans=floatval($_POST['salrypertrans']);
        $salrypertrans2=floatval($_POST['salrypertrans2']);
		$salrypertrans3=floatval($_POST['salrypertrans3']);

        // Insurance
        $insuranceid=$_POST['insuranceid'];
        $insurance2id=$_POST['insurance2id'];
        $insurance3id=$_POST['insurance3id'];
		$insurance=$_POST['insurance'];
		$insurance2=$_POST['insurance2'];
		$insurance3=$_POST['insurance3'];

		$rere=0;

        $a=date("Y") - 3;
		for($cds=1;$cds<=5;$cds++){
            $a++;
			$datesalary[$a]=$_POST['sdate'][$a];
            $samount[$a]=str_replace(",","",$_POST['samount'][$a]);
		}

        $a=date("Y") - 3;
		for($cdsa=1;$cdsa<=5;$cdsa++){
            $a++;
			$tdate[$cdsa]=$_POST['tdate'][$cdsa];
			$tstatus[$cdsa]=$_POST['tstatus'][$cdsa];
		}

		if(strtolower($_GET["action"]) == "change"){
			$samount[getMyCookies("year")]=getMyCookies("salary");
		}

		if ($_POST['save']) save();
	}else{
  		$query="select * from `tbempinfa` where `empid`='$empid'";
  		$mysql=sql_query($query);
  		$r=sql_fetch_array($mysql);
	  	$name=$r['firstname'];
	  	$name.=(empty($r['midname']))?"":" ".$r['midname'];
	  	$name.=(empty($r['lastname']))?"":" ".$r['lastname'];
	  	$salary=(empty($r['salary']))? "":" ".$r['salary'];
	  	$salary=@number_format(floatval(decrypt($salary)), 0, '.', ',');
		$taxid=$r['taxid'];
		$jamsostek=$r['jamsostek'];
		$maritalcid=$r['maritalcid'];
		$paygrpid=$r['paygrpid'];
		$astekcalc=$r['astekcalc'];
		$taxmethodid=$r['taxmethodid'];
		$otid=$r['otid'];
		$transid=$r['transid'];
		$ovrautoid=$r['ovrautoid'];
		$currid=$r['currid'];
        $typepayment=$r['typepayment'];
        $datepicker=$r['registerdate'];
        $empgrade=$r['empgrade'];
        $typesalary=$r['typesalary'];
        $datepicker1=$r['registerdatejamsostek'];
        $kppid=$r['kppid'];

        // Allowance
        $payaddid=@number_format(floatval(decrypt($r['payaddid'])));
        $payattdid=$r['payattdid'];
        $paybonusid=$r['paybonusid'];
        $payeduid=$r['payeduid'];
        $payfamid=$r['payfamid'];
        $payjobid=$r['payjobid'];
        $payhostpitalid=$r['payhostpitalid'];
        $payhouseid=$r['payhouseid'];
        $paymealid=$r['paymealid'];
        $paymedicalid=$r['paymedicalid'];
        $payserviceid = $r['payserviceid'];
		$paythrid=$r['paythrid'];
        $paytransid=$r['paytransid'];
		$payportid=$r['portoffgrp_allw'];
		$payfunctid=$r['fanctgrp_allw'];
		$payvehicleid=$r['Vehiclegrp_allw'];
		
        // Deduction
        $payspsiid=$r['payspsiid'];
		$paycoopid=$r['paycoopid'];

        // Bank
		$bankid=$r['bankid'];
		$bank2id=$r['bank2id'];
		$bank3id=$r['bank3id'];
        $accnumber=$r['accnumber'];
        $accnumber2=$r['accnumber2'];
		$accnumber3=$r['accnumber3'];
		$accname=$r['accname'];
		$accname2=$r['accname2'];
		$accname3=$r['accname3'];
        $salrypertrans=$r['salrypertrans'];
        $salrypertrans2=$r['salrypertrans2'];
		$salrypertrans3=$r['salrypertrans3'];

        // Insurance
		$insurance=$r['insurance'];
		$insurance2=$r['insurance2'];
		$insurance3=$r['insurance3'];
		$insuranceid=$r['insuranceid'];
		$insurance2id=$r['insurance2id'];
		$insurance3id=$r['insurance3id'];

		$s="select * from `tbemptaxstatusa` where `empid`='$empid'";
		$q=sql_query($s);
		$y=0;
		while($d=sql_fetch_array($q)){
			$y++;
			$tstatus[$y]=$d['maritalcid'];
			$tdate[$y]=$d['datet'];
		}

		if(isset($_GET['slyselected'])){
			$samount[getMyCookies("year")]=getMyCookies("salary");
			echo $samount[getMyCookies("year")]."<br />";
		}
	}

	$query="SELECT * FROM `tbsecdenyviewa` INNER JOIN `tbsecusernamea` ON `tbsecdenyviewa`.`grpdenyviewa` ";
	$query.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$empid' AND `tbsecusernamea`.`username` = ";
	$query.="'$keico_username' AND `tbsecusernamea`.`viewsalary`='c'";


  	$mysql=sql_query($query);
	$data=sql_fetch_array($mysql);
  	$num=sql_num_rows($mysql);
	if(strtolower($vslry) == "c"){
	  if($num > 0){
		  if(($data['empid']==$empid) && strtolower($keico_username)<>"admin"){
			  $vslry="c";
		  }else{
			  $vslry="u";
		  }
	  }else{
		  $vslry="c";
	  }
	}

	if (strtolower(getMyCookies("keico_username"))=="everyone"){
		if ($empid==getMyCookies("keico_empid")){
			$vslry="c";
			$ro="readonly";
		}
	}

	function save() {
		
        // System
        global $keico_username; global $now; global $fndmenu; global $arrmenuupd; global $menu; global $module; global $msg;

		global $empid; global $salary; global $taxid; global $jamsostek; global $maritalcid; global $paygrpid; global $astekcalc;
        global $taxmethodid; global $otid; global $ovrautoid; global $currid;	global $typepayment; global $datepicker; global $empgrade;
		global $typesalary; global $tstatus; global $datepicker1; global $kppid;

        // Allowance
        global $payaddid; global $payattdid; global $paybonusid; global $payeduid; global $payfamid; global $payhostpitalid;
        global $payhouseid; global $paymealid; global $paymedicalid; global $payjobid; global $payserviceid; global $paythrid;
        global $paytransid;global $payportid;global $payfunctid;global $payvehicleid;

        // Deduction
        global $mealdeducts; global $transdeducts; global $payspsiid; global $paycoopid;

        // Bank
        global $bankid; global $bank2id; global $bank3id; global $accnumber; global $accnumber2; global $accnumber3; global $accname;
        global $accname2; global $accname3; global $salrypertrans; global $salrypertrans2; global $salrypertrans3;

        // Insurance
        global $insurance;global $insurance2; global $insurance3; global $insuranceid; global $insurance2id; global $insurance3id;

		$salarys=explode(",",$salary);
		$slry="";
		for($i=0;$i<count($salarys);$i++){
			$slry.=$salarys[$i];
		}
		$gaji=encrypt($slry);
		$salary=number_format(floatval($slry), 0, ".", ",");

		$sqlquery="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);

		if ($Rfetch)
		{
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}

			if ($authorized==1){
				$cekBank=cekValid();
				if($cekBank){
					$yr=date("Y") - 3;

					if($_POST["salchange"] == 1){
						for($salaryar=1;$salaryar<=5;$salaryar++){
							$yr++;

							$sdate=$_POST['sdtreal'][$yr];
							$samount=$_POST['samount'][$yr];

							if($yr == date("Y")){
								$WHERE="`date` > '$sdate' and LEFT(`date`, 4)='$yr' and `empid`='$empid'";
								$WHERE2="`date` > '$sdate' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$yr'
										and `empid`='$empid'";
								$s="DELETE FROM `tbempprssalarya` where ";
								sql_query($s . $WHERE, $s . $WHERE2);
							}

							$s="SELECT * FROM `tbempprssalarya` where `date`='$sdate' and
								`empid`='$empid' ORDER BY `date` DESC";
							$q=sql_query($s);
							$j=sql_num_rows($q);
							if($j==0){
								$oldamount=$yr - 1;
								$samountold=$_POST['samount'][$oldamount];
								if(($sdate<>"") && ($samount<>"")){
                                    $samount=str_replace(",","",$samount);
									$samountold=str_replace(",","",$samountold);
									$samountold=encrypt($samountold);
									$samount=encrypt($samount);
									$s="INSERT INTO `tbempprssalarya` (`empid`, `salaryold`, `salarynew`,
										`date`, `status`) VALUES ('$empid', '$samountold', '$samount', '$sdate', '1')";
									sql_query($s);
									if($salaryar>1){
										$olddate=$yr - 1;
										$sdateold=$_POST['sdate'][$olddate];
										$WHERE="`status`='0' where `empid`='$empid' and LEFT(`date`, 4)='$olddate'";
										$WHERE2="`status`='0' where `empid`='$empid' and LEFT(CONVERT(CHAR(4),
												[fromdate]), 4)='$olddate'";
										$s="UPDATE `tbempprssalarya` SET `status`='0' where ";
										sql_query($s . $WHERE,$s . $WHERE2);
									}
									//echo $s."<br/>";
								}
							}else{
								$oldamount=$yr - 1;
								$samountold=$_POST['samount'][$oldamount];
								$samount=str_replace(",","",$samount);
								$samountold=str_replace(",","",$samountold);
								$samountold=encrypt($samountold);
								$samount=encrypt($samount);
								$s="UPDATE `tbempprssalarya` SET `salarynew`='$samount',
									`status`='1' WHERE `empid`='$empid' and `date`='$sdate'";
								sql_query($s);

								$WHERE="`empid`='$empid' and LEFT(`date`, 4)='$yr'";
								$WHERE2="`empid`='$empid' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$yr'";
								$s="UPDATE `tbempprssalarya` SET `salaryold`='$samountold' WHERE ";
								sql_query($s . $WHERE, $s . $WHERE2);

								if($salaryar > 1){
									$olddate=$yr - 1;
									$sdateold=$_POST['sdate'][$olddate];
									$WHERE="`empid`='$empid' and LEFT(`date`, 4)='$olddate'";
									$WHERE2="`empid`='$empid' and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$olddate'";
									$s="UPDATE `tbempprssalarya` SET `status`='1' where ";
									sql_query($s . $WHERE, $s . $WHERE2);
								}
							}
						}
					}

					for($salaryar=1;$salaryar<=5;$salaryar++){
						$sdate=$_POST['tdate'][$salaryar];
						$tstatus=$_POST['tstatus'][$salaryar];
						$s="SELECT * FROM `tbemptaxstatusa` where `datet`='$sdate' and `empid`='$empid'";
						$q=sql_query($s);
						$j=sql_num_rows($q);
						if($j==0){
							if(($sdate<>"") && ($tstatus<>"")){
								$s="INSERT INTO `tbemptaxstatusa` (`empid`,`maritalcid`,`datet`,`updated`,`username`) VALUES('$empid','$tstatus','$sdate','$now','$keico_username')";
								sql_query($s);
							}
						}else{
							if(($sdate<>"") && ($tstatus<>"")){
								$s="UPDATE `tbemptaxstatusa` SET `maritalcid`='$tstatus',`datet`='$sdate',`updated`='$$now' WHERE `empid`='$empid' and `datet`='$sdate'";
								sql_query($s);
							}
						}
					}

					$sqlquery="UPDATE `tbempinfa` SET `updated`='$now', `username`='$keico_username', `currid`='$currid',
							`taxid`='$taxid', `maritalcid`='$maritalcid', `paygrpid`='$paygrpid', `astekcalc`='$astekcalc',
							`jamsostek`='$jamsostek', `taxmethodid`='$taxmethodid', `ovrautoid`='$ovrautoid', `otid`='$otid',
							`typepayment`='$typepayment', `accname3`='$accname3', `registerdate`='$datepicker', `empgrade`='$empgrade',
							`typesalary`='$typesalary', `registerdatejamsostek`='$datepicker1', `kppid`='$kppid',

							`payaddid`='" . encrypt($payaddid) . "', `payattdid`='$payattdid', `paybonusid`='$paybonusid', `payeduid`='$payeduid',
							`payfamid`='$payfamid', `payhospitalid`='$payhostpitalid', `payhouseid`='$payhouseid', `payjobid`='$payjobid', `paymealid`='$paymealid',
							`paymedicalid`='$paymedicalid', `payserviceid`='$payserviceid', `paythrid`='$paythrid', `paytransid`='$paytransid',

							`payspsiid`='$payspsiid',`paycoopid`='$paycoopid',`portoffgrp_allw`='$payportid',`fanctgrp_allw`='$payfunctid', `Vehiclegrp_allw`='$payvehicleid',

							`bankid`='$bankid', `accnumber`='$accnumber', `accname`='$accname', `salrypertrans`='$salrypertrans',
							`bank2id`='$bank2id', `accnumber2`='$accnumber2', `accname2`='$accname2', `salrypertrans2`='$salrypertrans2',
							`bank3id`='$bank3id', `accnumber3`='$accnumber3', `salrypertrans3`='$salrypertrans3',

							`insurance`='$insurance', `insuranceid`='$insuranceid', `insurance2`='$insurance2',
							`insurance2id`='$insurance2id', `insurance3`='$insurance3', `insurance3id`='$insurance3id' WHERE `empid`='$empid'";

					$aktif=1;
				}else{
					echo "<script language='javascript'>
						  alert('Save process fail..\\nBank transfer exceeds capacity (max value 100%)..');
						  </script>";
					$msg="Save process fail.. Bank transfer exceeds capacity (max value 100%)..";
				}
			}else{
				echo "<script language='javascript'>
					  alert('You don`t have access to update data..');
					  </script>";
				$msg="You don't have access to update data..";
			}
		}

        $payaddid=@number_format(floatval($payaddid));

		$hasil=sql_query($sqlquery);
		if ($hasil)  {
			if(empty($msg)){
				// Insert or update history employee
				$now=date("Y-m-d H:i:s");
                $arrmealdeducts=$_SESSION["mealdeduct"];
                $arrtransdeducts=$_SESSION["transdeduct"];
				for($i=1; $i <= 5; $i++){
					$meals=$mealdeducts[$i];
					$arrmeal=$arrmealdeducts[$i];

					if($arrmeal["periode"] != ""){
						$query="DELETE FROM `tbempmealdeduca` WHERE `empid`='$empid' AND `date`='".$arrmeal["periode"]."'";
						sql_query($query);

						$query="INSERT INTO `tbempmealdeduca` VALUES ('$empid', '".$meals["meal"]."', '".$meals["periode"]."','".$keico_username."','$now')";
						sql_query($query);
					} else if($meals["periode"] != "") {
						$query="DELETE FROM `tbempmealdeduca` WHERE `empid`='$empid' AND `date`='".$meals["periode"]."'";
						sql_query($query);

						$query="INSERT INTO `tbempmealdeduca` VALUES ('$empid', '".$meals["meal"]."', '".$meals["periode"]."','".$keico_username."','$now')";
						sql_query($query);
					}

					$trans=$transdeducts[$i];
					$arrtrans=$arrtransdeducts[$i];
					if($arrtrans["periode"] != ""){
						$query="DELETE FROM `tbemptransdeduca` WHERE `empid`='$empid' AND `date`='".$arrtrans["periode"]."'";
						sql_query($query);

						$query="INSERT INTO `tbemptransdeduca` VALUES ('$empid', '".$trans["trans"]."', '".$trans["periode"]."','".$keico_username."','$now')";
						sql_query($query);
					} else if($trans["periode"] != "") {
						$query="DELETE FROM `tbemptransdeduca` WHERE `empid`='$empid' AND `date`='".$trans["periode"]."'";
						sql_query($query);

						$query="INSERT INTO `tbemptransdeduca` VALUES ('$empid', '".$trans["trans"]."', '".$trans["periode"]."','".$keico_username."','$now')";
						sql_query($query);
					}
				}
				//===============================================================================

				if($aktif==0){
					Log_User($module, $menu, $keico_username, "Add", $empid);
				}else{
					Log_User($module, $menu, $keico_username, "Update", $empid);
				}

				clearMyCookies("year");
				clearMyCookies("salary");

				echo "<script language='javascript'>
					  alert('Save process success..');
					  window.location='". $_SERVER["PHP_SELF"] . "?menu=tbemplistsalarya.php';
					  </script>";
			}
		}else{
			if(empty($msg)){
				echo "<script language='javascript'>
					  alert('Save process fail..');
					  </script>";
				$msg="Save process fail..";
			}
		}
	}

	function cekValid(){
		global $bankid;global $accnumber;global $bank2id;global $accnumber2;global $bank3id;global $accnumber3;
		global $accname;global $salrypertrans;global $accname2;global $salrypertrans2;global $accname3;
		global $salrypertrans3;global $empgrade;

		$rcdValid1=0; $rcdValid2=0; $rcdValid3=0;

		if (!empty($bankid) && !empty($accnumber) && !empty($accname) && !empty($salrypertrans)){
			$rcdValid1=1;
		}

		if (!empty($bank2id) && !empty($accnumber2) && !empty($accname2) && !empty($salrypertrans2)){
			$rcdValid2=1;
		}

		if (!empty($bank3id) && !empty($accnumber3) && !empty($accname3) && !empty($salrypertrans3)){
			$rcdValid3=1;
		}

		if ($rcdValid1 != 0 && $rcdValid2 != 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans2) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - ($salrypertrans + $salrypertrans2);
				return true;
			}
		}

		if ($rcdValid1 != 0 && $rcdValid2 != 0 && $rcdValid3 == 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans2)) > 100){
				return false;
			}else{
				$salrypertrans2=100 - $salrypertrans;
				return true;
			}
		}

		if ($rcdValid1 != 0 && $rcdValid2 == 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - $salrypertrans;
				return true;
			}
		}

		if ($rcdValid1 == 0 && $rcdValid2 != 0 && $rcdValid3 != 0){
			if ((floatval($salrypertrans2) + floatval($salrypertrans3)) > 100){
				return false;
			}else{
				$salrypertrans3=100 - $salrypertrans2;
				return true;
			}
		}

		if ($rcdValid1 != 0 && $rcdValid2 == 0 && $rcdValid3 == 0){
			if (floatval($salrypertrans) > 100){
				return false;
			}else{
				$salrypertrans=100;
				return true;
			}
		}

		if ($rcdValid1 == 0 && $rcdValid2 != 0 && $rcdValid3 == 0){
			if (floatval($salrypertrans2) > 100){
				return false;
			}else{
				$salrypertrans2=100;
				return true;
			}
		}

		if ($rcdValid1 == 0 && $rcdValid2 == 0 && $rcdValid3 != 0){
			if (floatval($salrypertrans3) > 100){
				return false;
			}else{
				$salrypertrans3=100;
				return true;
			}
		}

		if($rcdValid1 == 0 && $rcdValid2 == 0 && $rcdValid3 == 0){
			$salrypertrans=0;$salrypertrans2=0;$salrypertrans3=0;
			return true;
		}
	}

	if(empty($datepicker)){$datepicker=date("Y-m-d");}

	$salchange=floatval($_COOKIE["salchange"]);

	if($_COOKIE["dtchange"] != "") $sdtreal[date("Y")]=$_COOKIE["dtchange"];

	@setcookie("salchange", "", time() + 3600, "/");
	@setcookie("dtchange", "", time() + 3600, "/");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
.select1 {	min-width: 155px;
}
.select1 {	min-width: 155px;
}
</style>
<head>
<title>Employee -> Salary Employee</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	var salchange=0;

	$(function() {
		$( "#datepicker" ).datepicker({
			changeYear:true,
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});

		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );

		for(i=1; i<=5; i++){
			$( "#sdate" + i ).datepicker({
				changeYear:true,
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});

			$( "#sdate" + i ).datepicker( "option", "showAnim", "slideDown" );

			$( "#tdate" + i ).datepicker({
				changeYear:true,
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});

			$( "#tdate" + i ).datepicker( "option", "showAnim", "slideDown" );

			$( "#mealdt" + i ).datepicker({
				changeYear:true,
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});

			$( "#mealdt" + i ).datepicker( "option", "showAnim", "slideDown" );

			$( "#transdt" + i ).datepicker({
				changeYear:true,
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});

			$( "#transdt" + i ).datepicker( "option", "showAnim", "slideDown" );
		}

		$('#cboxClose').click(function(){
			window.location.href='employee.php?menu=tbempsalarya.php&slyselected=1';
		});
	});

	$(document).ready(function(){
		$(".iframe").colorbox({
			iframe:true,
			fastIframe:false,
			width:"95%",
			height:"90%",
			transition:"flat",
			scrolling : true,
			fixed: true
		});
	});

	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}

	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");

		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{
			return false;
		}
	}

	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("currid").value;
		var d=document.getElementById("salary").value;

		if(a.replace(" ","")=="" || b.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}

		return cekDate("datepicker");
	}

	function myOpenWindow(varfile, idfile) {
		myWindowHandle = window.open(
							varfile,
							'myWindowName',
							'resizable, status, scrollbars=yes, width=1100, height=900, top=80, left=80'
						);
	}

	function showSalary(index){
		$('a#showSalary' + index).trigger("click");
	}
</script>

<style type="text/css">
.select{
	min-width: 155px;
}
</style>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Salary Information</div>

<?php
	if($msg){
?>

<div class="message-error">
	<?php echo $msg; ?>
</div>

<script>
	setTimeout("$('.message-error').fadeOut(2500)", 3500);
</script>

<?php
	}
?>

<form action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempsalarya.php&action=change" method="POST" name="frmEMP">
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
          <tr>
              <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
          </tr>
          <tr>
              <td height="5" colspan="4"></td>
          </tr>
          <tr>
              <td width="120" height="25" style="padding-left: 5px;"><strong>Employee ID</strong></td>
              <td width="275" ><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" readonly style="background:#FFF"/></td>
              <td width="120"><strong>NPWP</strong></td>
              <td><input name="taxid" type="text" id="taxid" value="<?php echo $taxid; ?>" size="35"/></td>
          </tr>
          <tr>
              <td height="25" style="padding-left: 5px;"><strong>Full Name</strong></td>
              <td><input name="name" type="text" id="name" size="35" maxlength="30" readonly value="<?php echo $name;?>" style="background:#FFF"/></td>
              <td><strong>Jamsostek</strong></td>
              <td><input name="jamsostek" type="text" id="jamsostek" value="<?php echo $jamsostek; ?>" size="35"/></td>
          </tr>
          <tr>
              <td width="155" height="25" style="padding-left: 5px;">
                  <strong>Currency</strong>
                  <span style="vertical-align:top;color:#F00000">*</span>
              </td>
              <td>
                  <select class="select" name="currid" id="currid" <?php echo $ro;?>>
                      <option value="">==Select One==</option>
                      <?php
                      $query="select * from `tbtcurrencya` order by `currid`, `datefr`, `datetl` ASC";
                      $mysql=sql_query($query);
                      while($r=sql_fetch_array($mysql)){
                          $idcurr=$r['currid'];
                          $nmcurr=$r['currid'].",".$r['currname'];
                          $ya=(strtolower($nmcurr)==strtolower($currid))?"selected":"";
                          echo "<option value='$nmcurr' $ya> ".$r['currname']."</option>";
                      }
                      ?>
                  </select>
              </td>
              <td><strong>Registered NPWP</strong></td>
              <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img style="" src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
                  <!--<input id="datepicker" name="datepicker" type="text" class="slimpicker" value="<?php echo $datepicker;?>" />-->
              </td>
          </tr>
          <tr>
              <td height="25" style="padding-left: 5px;"><strong>Salary</strong></td>
              <td></td>
              <td><strong>Tax Status</strong></td>
              <td>
                  <input type="hidden" name="ovrautoid" id="ovrautoid" value="<?php echo $ovrautoid;?>"></td>
          </tr>
          <tr>
              <td height="5" colspan="4"></td>
          </tr>
          <tr>
              <td height="25" colspan="2" valign="top" style="padding-left: 5px;">
                  <table cellpadding="0" cellspacing="0" border="1" width="350" style="border-collapse: collapse; color: #FFF;">
                      <tr bgcolor="#116B8D">
                          <td width="135" height="25" align="center"><strong>Date</strong></td>
                          <td align="center"><strong>Amount</strong></td>
                      </tr>
                      <?php
                      if(strtolower($vslry)=='c') $typeBox="type=\"text\""; else $typeBox="type=\"password\"";

                      $output="";
                      $OutSal="";
                      $a=date("Y") - 3;
                      $yr=date("Y");
                      for($i=1; $i <= 3; $i++):
                          $a++;
                          $date_year=$a;

                          $samount[$a]=str_replace(",", "", $samount[$a]);

                          if(stristr($samount[$a], "."))
                              $samount[$a]=number_format($samount[$a], 2, ".", ",");
                          else
                              $samount[$a]=number_format($samount[$a], 0, ".", ",");

                          if($sdtnum[$a] > 1){
                              $onClick=" readonly=\"readonly\" onClick=\"showSalary({$i})\" ";
                              setMyCookies("sdtreal", $sdtreal[$a]);
                          }else{
                              $onClick="";
                          }

                          $output.="<tr>
							<td height=\"25\" align=\"center\">
								<input type=\"text\" name=\"sdate[$a]\" value=\"{$date_year}\" style=\"width: 90%; height: 25px; border: none; text-align: left;\" readonly=\"readonly\" /><input type=\"hidden\" name=\"sdtreal[$a]\" id=\"sdtreal{$a}\" value=\"{$sdtreal[$a]}\" />
							</td>
							<td align=\"center\">
								<input $typeBox name=\"samount[$a]\" id=\"samount{$a}\" value=\"{$samount[$a]}\" style=\"width: 90%; height: 100%; border: none; text-align: right;\" maxlength=\"12\" onKeyPress=\"return CurrencyValue(event)\" onChange=\"if('{$samount[$a]}' != this.value){ document.getElementById('salchange').value=1; }else{ document.getElementById('salchange').value=0; }\"$onClick/>
							</td>
						</tr>";

                          $OutSal.="<a class='iframe' href='employee.php?menu=showsalary.php&year={$date_year}&date={$sdtreal[$a]}' tyle='text-align:left; float:left;' id='showSalary{$i}'></a>";
                      endfor;

                      echo $output;
                      ?>

                  </table><input type="hidden" name="salchange" id="salchange" value="<?php echo $salchange; ?>" /><?php echo $OutSal; ?>
                  <div style="margin-top: 10px; font-weight: bold;"><a class='iframe' href="employee.php?menu=historysalary.php&id=<?php echo $empid;?>" style="text-decoration: none; color: #039;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">View All</a></div>
              </td>
              <td colspan="2">
                  <table cellpadding="0" cellspacing="0" border="1" width="350" style="border-collapse: collapse; color: #FFF;">
                      <tr bgcolor="#116B8D">
                          <td width="135" height="25" align="center"><strong>Date</strong></td>
                          <td align="center"><strong>Status</strong></td>
                      </tr>
                      <?php
                      $output="";
                      //$arrmarital=array(1 => "K0", "K1", "K2", "K3","TK0","TK1","TK2","TK3");
                      $arrmarital=array(1 => "1,K0", "2,K1", "3,K2", "4,K3", "5,TK0", "6,TK1", "7,TK2", "8,TK3");
                      for($i=1; $i <= 3; $i++):
                          $output.="<tr>
							<td height=\"25\" align=\"center\">
								<input type=\"text\" name=\"tdate[$i]\" id=\"tdate{$i}\" value=\"{$tdate[$i]}\" style=\"width: 90%; height: 100%; border: none; text-align: left;\" />
							</td>
							<td align=\"center\">
								<select name=\"tstatus[$i]\" style=\"width: 100%; margin-top: 0;border: none;\">";

                          $output.="<option value=\"\"></option>";

							
                          for($j=1; $j <= count($arrmarital); $j++){
                              $ya=(strtolower($arrmarital[$j]) == strtolower($tstatus[$i]))?"selected":"";
                              $output.="<option value=\"".$arrmarital[$j]."\" $ya> ".$arrmarital[$j]."</option>";
                          }

                          $output.="</select>
							</td>
						</tr>";
                      endfor;

                      echo $output;
                      ?>
                  </table>
                  <div style="margin-top: 10px; font-weight: bold;"><a href="javascript:void();" class="linkquest" onClick="myOpenWindow ('employee.php?menu=historystatus.php&id=<?php echo $empid;?>','<?php echo $empid; ?>')" style="text-decoration: none; color: #039;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'">View All</a></div>
              </td>
          </tr>
          <tr>
              <td height="5" colspan="4"></td>
          </tr>
          <tr >
              <td colspan="4">
                  <br />
                  <table width="100%" border="0" cellspacing="2" cellpadding="0" style="border:1px solid #CCC">
                      <tr>
                          <td colspan="4" height="30" class="title_in_box2">Payroll Group</td>
                      </tr>
                      <tr>
                          <td height="5" colspan="4"></td>
                      </tr>
                      <tr>
                          <td width="147" height="27" style="padding-left: 5px;"><strong>Payroll Component</strong></td>
                          <td width="285"><select onChange="frmEMP.submit();" class="select" name="paygrpid" id="paygrpid">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT (`leveltrk`) FROM `tbpayleveltrka` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $ya=(strtolower($data['leveltrk'])==strtolower($paygrpid))?"selected":"";
                                      echo "<option value='".$data['leveltrk']."' $ya> ".$data['leveltrk']."</option>";
                                  }
                                  ?>
                              </select>
                              <!--<a href="javascript:void();" class="linkquest" onClick="clickIMG('tbemplista.php?action=edit&id=<?php echo $r['empid'];?>');"><img src="images/find.gif" width="17" height="18" align="top" alt="Edit Employee" title="View Payroll Component" onClick="myOpenWindow ('settings.php?menu=tbpayleveltrka.php&id=<?php echo $paygrpid;?>','<?php echo $paygrpid; ?>')"></a>-->
                              <a class='iframe' href="settings.php?menu=tbpayleveltrka.php&id=<?php echo $paygrpid;?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View Component"></a>
                          </td>
                          <td height="27"><strong>PPH21 Parameter</strong></td>
                          <td><select class="select" name="astekcalc" id="astekcalc">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT (`taxarea`) FROM `tbpayparama`";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $ya=(strtolower($data['taxarea'])==strtolower($astekcalc))?"selected":"";
                                      echo "<option value='".$data['taxarea']."' $ya> ".$data['taxarea']."</option>";
                                  }
                                  ?>
                              </select>
                          </td>
                      </tr>
                      <tr>
                          <td height="27" style="padding-left: 5px;"><strong>Tax Method</strong></td>
                          <td><select class="select" name="taxmethodid" id="taxmethodid">
                                  <?php
                                  if(strtolower($taxmethodid)=="1,gross"){$ya1="selected";$ya1="";}
                                  if(strtolower($taxmethodid)=="2,gross up"){$ya2="";$ya2="selected";}
                                  if(strtolower($taxmethodid)=="3,nett"){$ya3="";$ya3="selected";}
                                  ?>
                                  <option value="1,Gross" <?php echo $ya1;?>>Gross</option>
                                  <option value="2,Gross Up" <?php echo $ya2;?>>Gross Up</option>
                                  <option value="3,Nett" <?php echo $ya3;?>>Nett</option>
                              </select>
                          </td>
						  <td><strong>Payment Type</strong></td>
                          <td>
                              <select class="select" name="typepayment" id="typepayment">
                                  <option value=""></option>
                                  <?php
                                  $arrpayment=array(1 => "1,Cash", "2,Transfer");
                                  for($i=1; $i <= count($arrpayment); $i++){
                                      $ya=(strtolower($typepayment)==strtolower($arrpayment[$i]))?"selected":"";
                                      $arrpayment_e=explode(",",$arrpayment[$i]);
                                      $arrpayment_name=$arrpayment_e[1];
                                      echo "<option value=\"".strtolower($arrpayment[$i])."\" $ya> ".$arrpayment_name."</option>";
                                  }
                                  ?>
                              </select>
                          </td>
                         <!-- <td><strong>Grade</strong></td>
                          <td>
                              <select class="select" name="gradeid" id="gradeid" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                             /*     $sqlquery="SELECT * FROM `tbpaygradea` order by `gradeid` ASC";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      if(strtolower($data['gradeid']) != strtolower($gradeid)){
                                          $ya=(strtolower($data['gradeid'])==strtolower($empgrade))?"selected":"";
                                          echo "<option value='".$data['gradeid']."'  $ya> ".$data['descr']."</option>";

                                          $gradeid=strtolower($data['gradeid']);
                                      }
                                  }
                                  ?>*/
                             // </select>
                              //<a class='iframe' href="settings.php?menu=tbpaygradea.php&id=<?php echo $gradeid;?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View Grade"></a>
                          </td>
						  -->
                      </tr>
                      <tr>
                          <td height="27" style="padding-left: 5px;"><strong>Overtime Group</strong></td>
                          <td>
                              <select onChange="frmEMP.submit();" class="select" name="otid" id="otid">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `payotid` FROM `tbpayovertma`";
                                  $Rquery=sql_query($sqlquery);
                                  
								  while($data=sql_fetch_array($Rquery)){
                                      $ya=(strtolower($data['payotid'])==strtolower($otid))?"selected":"";
                                      echo "<option value='".$data['payotid']."' $ya> ".$data['payotid']."</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayovertma.php&id=<?php echo $otid ?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View Overtime Group"></a>
                          </td>
                          
                      </tr>
                      <tr>
                          <td height="5" colspan="4"></td>
                      </tr>
                      <tr>
                          <td colspan="4" height="30" style="padding-left: 5px;">
                              <strong style="color:red;">ALLOWANCE</strong>
                          </td>
                      </tr>
                      <tr>
                         <td width="124" style="padding-left: 5px;"><strong>Title Allowance (fee)</strong></td>
                          <td>
                              <select class="select" name="payjobid" id="payjobid" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT (`jobgroup`) FROM `tbpayjobalwa` WHERE `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data['jobgroup'];
                                      $ya=(strtolower($key)==strtolower($payjobid))? " selected": "";

                                      echo "<option value='$key'{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayjobalwa.php&id=<?php echo $payjobid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Position Allowance">
                              </a>
                          </td>
                         <td height="27"><strong>Family Allowance (Fee)</strong></td>
                          <td>
                              <select name="payfamid" id="payfamid" class="select" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `famgroup` FROM `tbpayfamilyalwa` WHERE `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data["famgroup"];
                                      $ya=(strtolower($key) == strtolower($payfamid))? " selected": "";

                                      echo "<option value=\"$key\"{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayfamilya.php&id=<?php echo $payfamid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Family Allowance">
                              </a>
                          </td>
                    </tr>
					
					<tr>
                          <td height="27" style="padding-left: 5px;"><strong>Port Office Allowance (Fee)</strong></td>
                          <td>
                              <select name="payportid" id="payportid" class="select" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `portgrp` FROM `tbpayportalwa` WHERE `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data["portgrp"];
                                      $ya=(strtolower($key) == strtolower($payportid))? " selected": "";

                                      echo "<option value=\"$key\"{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayporta.php&id=<?php echo $payportid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Port Office Allowance">
                              </a>
                          </td>
                           <td><strong>Function Allowance (Fee)</strong></td>
                          <td>
                              <select name="payfunctid" id="payfunctid" class="select" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `functiongrp` FROM `tbpayfunctionalwa` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data["functiongrp"];
                                      $ya=(strtolower($key) == strtolower($payfunctid))? " selected": "";

                                      echo "<option value=\"$key\"{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayfunctiona.php&id=<?php echo $payfunctid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Function Allowance">
                              </a>
                          </td>
                      </tr>
					
                      <tr>
                          <td height="27" style="padding-left: 5px;"><strong>Meal Allowance</strong></td>
                          <td>
                              <select name="paymealid" id="paymealid" class="select" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `mealgrp` FROM `tbpaymeala` WHERE `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data["mealgrp"];
                                      $ya=(strtolower($key) == strtolower($paymealid))? " selected": "";

                                      echo "<option value=\"$key\"{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpaymeala.php&id=<?php echo $paymealid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Meal Allowance">
                              </a>
                          </td>
                           <td><strong>Transport Allowance</strong></td>
                          <td>
                              <select name="paytransid" id="paytransid" class="select" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `transgrp` FROM `tbpaytransa` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data["transgrp"];
                                      $ya=(strtolower($key) == strtolower($paytransid))? " selected": "";

                                      echo "<option value=\"$key\"{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpaytransa.php&id=<?php echo $paytransid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Transport Allowance">
                              </a>
                          </td>
                      </tr>
                      <tr>
                          <td width="124" style="padding-left: 5px;"><strong>Bonus Payment</strong></td>
                          <td>
                              <select class="select" name="paybonusid" id="paybonusid" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT (`bonusgrp`) FROM `tbpaybonusa` WHERE `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $ya=(strtolower($data['bonusgrp'])==strtolower($paybonusid))?"selected":"";
                                      echo "<option value='".$data['bonusgrp']."' $ya> ".$data['bonusgrp']."</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpaybonusa.php&id=<?php echo $paybonusid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Bonus Allowance">
                              </a>
                          </td>
                          <td height="27"><strong>THR Payment</strong></td>
                          <td width="262">
                              <select class="select" name="paythrid" id="paythrid" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT (`thrgrp`) FROM `tbpaythra` WHERE `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      if(strtolower($data['thrgrp'])==strtolower($paythrid)){
										  $ya="selected";
										  // $dtpay=$data['datepay'];
									  }else{
										  $ya="";
									  }
                                      echo "<option value='".$data['thrgrp']."' $ya> ".$data['thrgrp']."</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpaythra.php&id=<?php echo $paythrid;?>" title=""><img src="images/find.gif" width="17" height="18" align="bottom" alt="Edit Employee" title="View THR Payment"></a>
                          </td>
                       </tr>
					   <tr>
                          <td width="124" style="padding-left: 5px;"><strong>Vehicle Rental</strong></td>
                          <td>
                              <select class="select" name="payvehicleid" id="payvehicleid" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                   <?php
                                  $sqlquery="SELECT DISTINCT `vehiclegrp` FROM `tbpayvehiclealwa` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data["vehiclegrp"];
                                      $ya=(strtolower($key) == strtolower($payvehicleid))? " selected": "";

                                      echo "<option value=\"$key\"{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayvehiclea.php&id=<?php echo $payvehicleid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Function Allowance">
                               </a>
                          </td>
					   </tr>
                      <tr style="display:none;">
                          <td height="27" style="padding-left: 5px;"><strong>Attendance Allowance</strong></td>
                          <td>
                              <select onChange="frmEMP.submit();" class="select" name="payattdid" id="payattdid">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT (`attdgrp`) FROM `tbpayattda` WHERE `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data['attdgrp'];
                                      $ya=(strtolower($key)==strtolower($payattdid))? " selected": "";

                                      echo "<option value='$key'{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayattda.php&id=<?php echo $payattdid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Attendance Allowance">
                              </a>
                          </td>
                          <td><strong>Service Allowance</strong></td>
                          <td>
                              <select name="payserviceid" id="payserviceid" class="select" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `srvcgrp` FROM `tbpayservicealwa` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data["srvcgrp"];
                                      $ya=(strtolower($key) == strtolower($payserviceid))? " selected": "";

                                      echo "<option value=\"$key\"{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayservicealwa.php&id=<?php echo $payserviceid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Service Allowance">
                              </a>
                          </td>
                      </tr>
                      <tr style="display:none;">
                          <td style="padding-left: 5px;"><strong>Education Allowance</strong></td>
                          <td>
                              <select name="payeduid" id="payeduid" class="select" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `educgroup` FROM `tbpayeducalwa` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data["educgroup"];
                                      $ya=(strtolower($key) == strtolower($payeduid))? " selected": "";

                                      echo "<option value=\"$key\"{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayeducationa.php&id=<?php echo $payeduid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Education Allowance">
                              </a>
                          </td>
                          <td><strong>Additional Allowance</strong></td>
                          <td width="262">
                              <input type="text" size="24" name="payaddid" style="text-align: right;" value="<?php echo $payaddid?>"/> (IDR)
                          </td>
                     </tr>
                      <tr style="display:none;">
                          <td  height="27" style="padding-left: 5px;"><strong>Medical Payment</strong></td>
                          <td>
                              <select class="select" name="paymedicalid" id="paymedicalid" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `medicalgrp` FROM `tbpaymedicala` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $ya=(strtolower($data['medicalgrp'])==strtolower($paymedicalid))?"selected":"";
                                      echo "<option value='".$data['medicalgrp']."' $ya> ".$data['medicalgrp']."</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpaymedicala.php&id=<?php echo $paymedicalid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Medical Allowance">
                              </a>
                          </td>
                          <td height="27" ><strong>Hospital Payment</strong></td>
                          <td>
                              <select class="select" name="payhostpitalid" id="payhostpitalid" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT(`hospitalgrp`) FROM `tbpayhospitala` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $ya=(strtolower($data['hospitalgrp'])==strtolower($payhostpitalid))?"selected":"";
                                      echo "<option value='".$data['hospitalgrp']."' $ya> ".$data['hospitalgrp']."</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayhospitala.php&id=<?php echo $payhospitalid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Hospital Allowance">
                              </a>
                          </td>
                      </tr>
                      <tr style="display:none;">
                           <td height="27" style="padding-left: 5px;"><strong>House Allowance</strong></td>
                          <td>
                              <select class="select" name="payhouseid" id="payhouseid" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT(`housegroup`) FROM `tbpayhousealwa` WHERE `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  while($data=sql_fetch_array($Rquery)){
                                      $key=$data['housegroup'];
                                      $ya=(strtolower($key)==strtolower($payhouseid))? " selected": "";

                                      echo "<option value='$key'{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayhousea.php&id=<?php echo $payhouseid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View House Allowance">
                              </a>
                          </td>
                          <td></td>
                          <td></td>
                      </tr>
                      <tr>
                          <td height="5" colspan="4"></td>
                      </tr>
                      <tr>
                          <td colspan="4" height="30" style="padding-left: 5px;">
                              <strong style="color:red;">DEDUCTION</strong>
                          </td>
                      </tr>
                      <tr>
                          <td height="27" style="padding-left: 5px;"><strong>Union</strong></td>
                          <td>
                              <select name="payspsiid" id="payspsiid" class="select" onChange="frmEMP.submit();">
                                  <option value=""></option>
                                  <?php
                                  $sqlquery="SELECT DISTINCT `iuran` FROM `tbpayspsi` where `companyid`='$companyids'";
                                  $Rquery=sql_query($sqlquery);
                                  
								  while($data=sql_fetch_array($Rquery)){
                                      $key=$data['iuran'];
                                      $ya=(strtolower($key)==strtolower($payspsiid))? " selected": "";

                                      echo "<option value='$key'{$ya}>$key</option>";
                                  }
                                  ?>
                              </select>
                              <a class='iframe' href="settings.php?menu=tbpayuniona.php&id=<?php echo $payspsiid;?>">
                                  <img src="images/find.gif" width="17" height="18" align="bottom" title="View Union">
                              </a>
                          </td>
                          <td><strong>Cooperation members</strong></td>
                          <td>
                              <select class="select" name="paycoopid" id="paycoopid">
                                  <option value=""></option>
                                  <?php
                                  $arrpaycoop=array(1 => "1,Yes", "2,No");
                                  for($i=1; $i <= count($arrpaycoop); $i++){
                                      $ya=(strtolower($paycoopid)==strtolower($arrpaycoop[$i]))?"selected":"";
                                      $arrpaycoop_id=explode(",",$arrpaycoop[$i]);
                                      $arrpaycoop_name=$arrpaycoop_id[1];
                                      echo "<option value=\"".strtolower($arrpaycoop[$i])."\" $ya> ".$arrpaycoop_name."</option>";
                                  }
                                  ?>
                              </select>
                          </td>
                          <td></td>
                          <td></td>
                      </tr>
                      <tr style="display:none;">
                          <td height="27" colspan="2" style="padding-left: 5px;"><strong>Meal Deduction</strong></td>
                          <td height="27" colspan="2"><strong>Transport Deduction</strong></td>
                      </tr>
                      <tr style="display:none;">
                          <td height="27" colspan="2" style="padding-left: 5px;">
                              <table cellpadding="0" cellspacing="0" border="1" style="border-collapse: collapse;" width="90%" >
                                  <tr bgcolor="#116B8D">
                                      <td height="25" width="135" align="center" style="color: #FFF"><strong>Periode</strong></td>
                                      <td align="center" style="color: #FFF"><strong>Meal Group</strong></td>
                                  </tr>
                                  <?php
                                  $j=4;
                                  $k=0;
                                  $query="SELECT * FROM `tbempmealdeduca` WHERE `empid`='$empid' ORDER BY `date` DESC";
                                  $mysql=sql_query($query);
                                  $bar=sql_num_rows($mysql);
                                  while($r=sql_fetch_array($mysql)){
                                      $k++;

                                      $arrmeal[$k]=array("periode" => $r["date"], "meal" => $r["meal"]);

                                      $j--;

                                      if($j == 0) break;
                                  }

                                  $_SESSION["mealdeduct"]=$arrmeal;

                                  for($i=1; $i <= 5; $i++){
                                      ?>
                                      <tr>
                                          <td height="25" align="center">
                                              <input type="text" name="mealdt[<?php echo $i; ?>]" id="mealdt<?php echo $i; ?>" value="<?php echo $arrmeal[$i - 1]["periode"];?>" onFocus="this.select();" onKeyPress="return DateValue(event)" style="width: 95%; border: none;" />
                                          </td>
                                          <td>
                                              <select class="select1" name="mealid[<?php echo $i; ?>]" style="width: 100%; height: 100%; padding: 0; margin: 0;">
                                                  <option value=""></option>
                                                  <?php
                                                  $sqlquery="SELECT DISTINCT(`mealgrp`) AS `mealgrp` FROM `tbpaymealdeducta` WHERE `companyid`='$companyids'";
                                                  $Rquery=sql_query($sqlquery);
                                                  while($data=sql_fetch_array($Rquery)){
                                                      $ya=(strtolower($data['mealgrp'])==strtolower($arrmeal[$i - 1]["meal"]))?"selected":"";
                                                      echo "<option value='".$data['mealgrp']."'  $ya> ".$data['mealgrp']."</option>";
                                                  }
                                                  ?>
                                              </select>
                                          </td>
                                      </tr>
                                  <?php
                                  }
                                  ?>
                              </table>
                          </td>
                          <td height="27" colspan="2">
                              <table cellpadding="0" cellspacing="0" border="1" style="border-collapse: collapse;" width="90%">
                                  <tr bgcolor="#116B8D">
                                      <td height="25" width="135" align="center" style="color: #FFF"><strong>Periode</strong></td>
                                      <td align="center" style="color: #FFF"><strong>Transport Group</strong></td>
                                  </tr>
                                  <?php
                                  $j=4;
                                  $k=0;
                                  $query="SELECT * FROM `tbemptransdeduca` WHERE `empid`='$empid' ORDER BY `date` DESC";
                                  $mysql=sql_query($query);
                                  $bar=sql_num_rows($mysql);
                                  while($r=sql_fetch_array($mysql)){
                                      $k++;

                                      $arrtrans[$k]=array("periode" => $r["date"], "trans" => $r["transport"]);

                                      $j--;

                                      if($j == 0) break;
                                  }

                                  $_SESSION["transdeduct"]=$arrtrans;

                                  for($j=1; $j <= 5; $j++){
                                      ?>
                                      <tr>
                                          <td height="25" align="center">
                                              <input type="text" name="transdt[<?php echo $j; ?>]" id="transdt<?php echo $j; ?>" value="<?php echo $arrtrans[$j - 1]["periode"];?>" onFocus="this.select();" onKeyPress="return DateValue(event)" style="width: 95%; border: none;">
                                          </td>
                                          <td>
                                              <select name="transid[<?php echo $j; ?>]" style="width: 100%; height: 100%; padding: 0; margin: 0;">
                                                  <option value=""></option>
                                                  <?php
                                                  $sqlquery="SELECT DISTINCT(`transgrp`) AS `transgrp` FROM `tbpaytransdeducta` WHERE `companyid`='$companyids'";
                                                  $Rquery=sql_query($sqlquery);
                                                  
												  while($data=sql_fetch_array($Rquery)){
                                                      $ya=(strtolower($data['transgrp'])==strtolower($arrtrans[$j - 1]["trans"]))?"selected":"";
                                                      echo "<option value='".$data['transgrp']."'  $ya> ".$data['transgrp']."</option>";
                                                  }
                                                  ?>
                                              </select>
                                          </td>
                                      </tr>
                                  <?php
                                  }
                                  ?>
                              </table>
                          </td>
                      </tr>
                      <tr>
                          <td height="5" colspan="4"></td>
                      </tr>
                  </table>
              </td>
          </tr>
          <tr>
              <td height="5" colspan="4"></td>
          </tr>
      </table>
  </div>
  <div style="clear:both; height:10px"></div>
<div style="border:1px solid #CCC; width:850px; overflow:auto">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="8" class="title_in_box2">Transfer Payment</td>
    </tr>
    <tr>
      <td height="5" colspan="8"></td>
    </tr>
    <tr>
      <td width="56" height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 1</strong></td>
      <td width="207" style="padding:0">
      <select name="bankid" id="bankid" class="select">
      <option value=""></option>
      <?php
		  $sqlquery="SELECT * FROM `tbtbanka`";
		  $Rquery=sql_query($sqlquery);
		  while($data=sql_fetch_array($Rquery)){
			  $bank=$data['bankid'].",".$data['bankname'];
			  $bank_name=$data['bankname'];
			  $ya=(strtolower($bank)==strtolower($bankid))?"selected":"";
			  echo "<option value='$bank' $ya>$bank_name</option>";
		  }
	  ?>
      </select>
      </td>
      <td width="59" align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td width="116" style="padding:0"><strong>
        <input type="text" name="accnumber" value="<?php echo $accnumber; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td width="63" align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td width="113" style="padding:0"><strong>
        <input type="text" name="accname" value="<?php echo $accname; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td width="89" align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td width="97" style="padding:0"><strong>
        <input name="salrypertrans" type="text" onKeyPress="return NumberOnly(event)" value="<?php echo $salrypertrans; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 2</strong></td>
      <td style="padding:0"><select name="bank2id" id="bank2id" class="select">
        <option value=""></option>
        <?php
			$sqlquery="SELECT * FROM `tbtbanka`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){
				$bank=$data['bankid'].",".$data['bankname'];
				$bank_name=$data['bankname'];
				$ya=(strtolower($bank)==strtolower($bank2id))?"selected":"";
				echo "<option value='$bank' $ya>$bank_name</option>";
			}
		?>
      </select></td>
      <td align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input type="text" name="accnumber2" value="<?php echo $accnumber2; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input type="text" name="accname2" value="<?php echo $accname2; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input name="salrypertrans2" type="text" onKeyPress="return NumberOnly(event)" value="<?php echo $salrypertrans2; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="27" class="asADS" style="padding:0;padding-left:10px;" scope="row"><strong>Bank 3</strong></td>
      <td style="padding:0"><select name="bank3id" id="bank3id" class="select">
        <option value=""></option>
        <?php
			$sqlquery="SELECT * FROM `tbtbanka`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){
				$bank=$data['bankid'].",".$data['bankname'];
				$ya=(strtolower($bank)==strtolower($bank3id))?"selected":"";
				echo "<option value='$bank' $ya> $bank</option>";
			}
		?>
      </select></td>
      <td align="right" style="padding:0"><strong>A/C</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input type="text" name="accnumber3" value="<?php echo $accnumber3; ?>" size="20" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0"><strong>Name</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input type="text" name="accname3" value="<?php echo $accname3; ?>" size="17" onKeyPress="return NumberNString(event)"/>
      </strong></td>
      <td align="right" style="padding:0"><strong>% Transfer</strong>&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>
        <input name="salrypertrans3" type="text" onKeyPress="return NumberOnlyevent()" value="<?php echo $salrypertrans3; ?>" size="7" maxlength="3"/>
      </strong></td>
    </tr>
    <tr>
      <td height="5" colspan="8"></td>
    </tr>
  </table>
</div>

<div style="clear:both; height:10px"></div>
<div style="border:1px solid #CCC; width:850px; overflow:auto; ">
 
 <table width="100%" border="0" cellspacing="2" cellpadding="0" style="border:1px solid #CCC">
                      <tr>
                          <td colspan="4" height="30" class="title_in_box2">KPP Pratama</td>
                      </tr>
                      <tr>
                          <td height="5" colspan="4"></td>
                      </tr>
                      <tr>
                          <td width="147" height="32" style="padding-left: 5px;"><strong>ID KPP</strong></td>
                          <td colspan="3">
                              <select name="kppid" id="kppid" style="width: 350px;">
                                  <option value=""></option>
                                  <?php
                                  $query="SELECT `id`, `name` FROM `tbtkppa` ORDER BY `id` ASC";
                                  $mysql=sql_query($query);
                                  while($r=sql_fetch_array($mysql)){
                                      $key=$r["id"] . "," . $r["name"];
                                      $ya=$kppid == $r["id"]? " selected": "";
                                      echo "<option value=\"" . $r["id"] . "\"{$ya}>" . $key . "</option>";
                                  }
                                  ?>
                              </select>
                          </td>
                      </tr>
                      <tr>
                          <td height="32" style="padding-left: 5px;"><strong>No. Telp</strong></td>
                          <td width="285"><input type="text" name="kpptelp" value="<?php echo $kpptelp; ?>" size="39" readonly /></td>
                          <td width="124"><strong>No. Fax</strong></td>
                          <td width="262"><input type="text" name="kppfax" value="<?php echo $kppfax; ?>" size="39" readonly /></td>
                      </tr>
                      <tr>
                          <td height="32" valign="top" style="padding: 3px 0 0 5px;"><strong>KPP Address</strong></td>
                          <td colspan="3" style="padding-top: 3px;"><textarea name="kppaddress" style="width: 94%; height: 50px;" readonly><?php echo $kppaddress; ?></textarea></td>
                      </tr>
                      <tr>
                          <td height="5" colspan="4"></td>
                      </tr>
                  </table>
</div>

<div style="clear:both; height:10px"></div>
<div style="border:1px solid #CCC; width:850px; overflow:auto; display:none;">
  <table width="850" border="0" cellspacing="2" cellpadding="2" style="display:none;">
    <tr>
      <td height="30" colspan="4" class="title_in_box2">Insurance Information</td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
    <tr>
      <td width="125" height="27"><strong>Insurance 1</strong></td>
      <td width="273"><input type="text" name="insurance" value="<?php echo $insurance; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td width="162" style="padding:0"><strong>Insurance ID</strong></td>
      <td width="264" style="padding:0"><input type="text" name="insuranceid" value="<?php echo $insuranceid; ?>" size="30" onKeyPress="return NumberNString(event)"/></td>
    </tr>
    <tr>
      <td height="27"><strong>Insurance 2</strong></td>
      <td><input type="text" name="insurance2" value="<?php echo $insurance2; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>Insurance ID</strong></td>
      <td style="padding:0"><input type="text" name="insurance2id" value="<?php echo $insurance2id; ?>" size="30" onKeyPress="return NumberNstring(event)"/></td>
    </tr>
    <tr>
      <td height="27"><strong>Insurance 3</strong></td>
      <td><input type="text" name="insurance3" value="<?php echo $insurance3; ?>" size="30" onKeyPress="return NumberNString(event)"/>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td style="padding:0"><strong>Insurance ID</strong></td>
      <td style="padding:0"><input type="text" name="insurance3id" value="<?php echo $insurance3id; ?>" size="30" onKeyPress="return NumberNString(event)"/></td>
    </tr>
    <tr>
      <td height="5" colspan="4"></td>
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
      <td class="asADS"><input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave();"/>
        <input type="submit" name="reload" value="Reload" class="button_other">
        <input type="button" name="back" value="Back to list" class="button_delete" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistsalarya.php'">
        <span style="color:#F00000;font-weight:bold"><br /><br />* = Required
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Transfer Bank should value 100</span></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  </div>
  <br /><br />
  </form>
<script>
$(document).ready(function(e) {
	getKPP();

    $("#kppid").change(function(){
		getKPP();
	});

	function getKPP(){
		var valkey=$("#kppid").val();

		$.ajax({
			url: 'ajax.php?action=kpp&id=' + valkey,
			type: 'GET',
			datatype:"jsonp",
			enctype: false,
			success: function(data){
				if(data != ""){
					var json=$.parseJSON(data);

					$("input[name='kpptelp']").val(json.no_telp);
					$("input[name='kppfax']").val(json.no_fax);
					$("textarea[name='kppaddress']").text(json.address);
				} else {
                    $("input[name='kpptelp']").val("");
                    $("input[name='kppfax']").val("");
                    $("textarea[name='kppaddress']").text("");
                }
			}
		});
	}
});
$('input.slimpicker').each( function(el){var picker = new SlimPicker(el);});
</script>
</body>
</html>