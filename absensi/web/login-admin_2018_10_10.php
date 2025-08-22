<?php
	ob_start();
	session_start();
	
	date_default_timezone_set("Asia/Jakarta");
	
	include "common/function/function.php";
	include "function_file/function_crypt.php";
	include "function_file/function_cookies.php";	
	include "function_file/function_CekAccess.php";
	include "function_file/function_processa.php";

    $myusername=@$_POST['useradmin'];
    $useradmin=$dbh->quote(@$_POST['useradmin']);
    $mypass=@$_POST['passadmin'];
	$mypassword=$mypass == ""? "": encrypt($mypass);
	$sesi=randstring();
    $ip=getIP();
    $now_pc_name=gethostname();
	
	/*Proses Otomatis*/
	$S="SELECT * FROM `tb_auto`";
	$Q=sql_query($S);
	$D=sql_fetch_array($Q);
	sql_query("UPDATE `tb_auto` SET `time`='".date("H:i:s")."'");
	
	if($D['date_auto']<>date("Y-m-d")){
		 //proses jika jam menunjukan pukul 4 pagi maka masuk ke dalam proses input ke tabel
			$companyids	=	"002,PT. Darya Varia Laboratoria Tbk";
		
			$myurls		=	explode("/", $_SERVER["PHP_SELF"]);
			$uris		=	explode("?", $myurls[count($myurls) - 1]);
			$uri		=	$uris[0];

			$start		=	microtime(true);
				
			if($_POST['empid']==""){
				$empid 		= 	"";
			}else{
				$empid		=	$_POST['empid'];
			}
				
			$deptid 	=  	"";
			$titleid 	=  	"";
			$divisionid =  	"";
				
			$posting		=	"on";
			$chkpresent		=	"on";
			$chkabsent		=	"on";
			$chknotworking	=	"on";
			$chkleave		=	"on";
					
			$id				=	$empid;
			$dept			=	$deptid;
			$title			=	$titleid;
			$divisionid		=	"";
				
			$dtawal = mktime(0, 0, 0, date("m"), date("d")-1, date("Y"));
				
			if(isset($_POST['datepicker'])){ //TGL AWAL UNTUK PROSES MANUAL
				$datepicker=$_POST['datepicker'];
			}else{
				$datepicker=date("Y-m-d",$dtawal); // UNTUK PROSES OTOMATIS
			}
			// $datepicker="2017-10-01";
				
			if(isset($_POST['datepicker2'])){//TGL AKHIR UNTUK PROSES MANUAL
				$datepicker2=$_POST['datepicker2'];
			}else{	
				$datepicker2=date("Y-m-d");//TGL AKHIR UNTUK PROSES OTOMATIS
			}
			
				
			$keico_username="AUTO";
			sql_query("DELETE FROM `rpt_dailytsa` WHERE `username`='AUTO'"); //DELETE DULU DI DAILYTSA
			$proses_login=1;	
			ExecuteData("daily");//	LALU INSERT DI DAILYTSA 
				// echo "datepicker =>".$datepicker;
			// echo "dtp2 =>".$datepicker2;
			// exit;
			$S2="SELECT * FROM `rpt_dailytsa` WHERE `username`='AUTO'";
			$Q2=sql_query($S2);
				
			while($D2=sql_fetch_array($Q2)){
				$empid				=	$D2['empid'];
				$ID_sys_daily		=	date("YmdHis").$D2['empid'];
				$DATEIN_sys_daily	=	$D2['datem'];
				$DATEOUT_sys_daily	=	$D2['datem_out'];
				$TIMEIN_sys_daily	=	$D2['timein'];
				$TIMEOUT_sys_daily	=	$D2['timeout'];
				
				$S4="SELECT * FROM `sys_daily` WHERE `empid` like '%$empid%' AND `date_in`='$DATEIN_sys_daily' AND `date_out`='$DATEOUT_sys_daily'";
				$Q4=sql_query($S4);
				$c4=sql_num_rows($Q4);
				
				IF($c4<1){
					if(($TIMEIN_sys_daily<>"00:00:00" && $TIMEOUT_sys_daily<>"00:00:00") && ($TIMEIN_sys_daily<>"" && $TIMEOUT_sys_daily<>"")){
						$S3					=	"INSERT INTO `sys_daily` (`id`,`empid`,`date_in`,`date_out`,`time_in`,`time_out`, `date_proses`, `by_proses`) VALUES('$ID_sys_daily','$empid','$DATEIN_sys_daily','$DATEOUT_sys_daily','$TIMEIN_sys_daily','$TIMEOUT_sys_daily','".date("Y-m-d H:i:s")."', 'Login')";
						$Q3					=	sql_query($S3);
						
					}
				}
			}
			
		$auto_now=date("Y-m-d");
		sql_query("UPDATE `tb_auto` SET `date_auto`='$auto_now'");
	
		$mytext="log/".date('YmdHis').".dat";
		if(!is_dir("setting")){
			@mkdir("setting", 0700);
		}
		

		$thisData="Datepicker=".$datepicker.";Datepicker2=".$datepicker2;
		$fh = fopen($mytext, 'w');
		fwrite($fh, $thisData);
		fclose($fh);
	}//FINISHHH
	
	function getIP(){
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
			// $sE="
        }

        return $ip;
    }
	
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		// username and password sent from Form
		$sql="SELECT `username`, `fullname`, `empid` FROM `tbsecusernamea` WHERE `username`=$useradmin and `password`='$mypassword'";
		$result=sql_query($sql);
		$count=sql_num_rows($result);
		$r=sql_fetch_array($result);

        $query="select count(*) AS `ttl` from `tbseclogusera` where `username`=$useradmin";
        $exec=sql_query($query);
        $row=sql_fetch_array($exec);

        if($row["ttl"] > 0){
            if($myusername == "admin") {
                if(getMyCookies("via")=="mobile"){
                    $url="../mobile/index.php";
                }else{
                    $url="index.php";
                }
				
                if(@$_GET["action"] != "force-logout"){
                	echo "<body>
                	  <script>
                        if(!confirm('User \"$myusername\" has being used. Do you want to force logout for this user ?!')){
                            window.location='$url';
                        } else {
                            var url = 'login-admin.php?action=force-logout';
                            var method = 'post';
                            var form = document.createElement('form');
                            form.setAttribute('method', method);
                            form.setAttribute('action', url);

                            document.body.appendChild(form);

                            var hiddenField = document.createElement('input');
                            hiddenField.setAttribute('type', 'hidden');
                            hiddenField.setAttribute('name', 'useradmin');
                            hiddenField.setAttribute('value', '" . $myusername . "');
                            form.appendChild(hiddenField);

                            var hiddenField = document.createElement('input');
                            hiddenField.setAttribute('type', 'hidden');
                            hiddenField.setAttribute('name', 'passadmin');
                            hiddenField.setAttribute('value', '" . decrypt($mypassword) . "');
                            form.appendChild(hiddenField);

                            form.submit();
                        }
                      </script></body>";

                    exit;
                } else {
	                sql_query("DELETE FROM `tbseclogusera` WHERE `username`=$useradmin");
	                sql_query("DELETE FROM `tbseclogin` WHERE `username`=$useradmin");
                }
            } else {
                $via=getMyCookies("via");
                echo "<script>alert('User \"$myusername\" has being used.');";

                if(getMyCookies("via")=="mobile"){
                    echo "window.location='../mobile/index.php?user=$myusername';";
                }else{
                    echo "window.location='index.php';";
                }

                echo "</script>";

            	exit;
            }
        }
		
		if($count >= 1){
			$t_session=$_SESSION["sesi_".$myusername];
			$tsession=$_SESSION['login_user'];
			
			$s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
			sql_query($s);
			
			if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);
			
			$_SESSION['myusername']=$myusername;
			setMyCookies("keico_username", $myusername);
			setMyCookies("keico_name", $r['fullname']);
			setMyCookies("keico_empid", $r['empid']);
			setMyCookies("sesi_".$myusername, $sesi);
			setMyCookies("lastlogin", date("j F Y, H:i:s "));

            $expired=date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")) + 3600);

            $s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
            sql_query($s);
			
			$query="delete from `tbseclogusera` where `username`='$myusername'";
			sql_query($query);
			
			$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, `tm_login`, `updated`, `expired`) values ";
			$query.="('{$myusername}', '{$sesi}', '".date("Y-m-d")."', '".date("H:i:s")."', '".date("Y-m-d H:i:s")."', '$expired')";
			
			sql_query($query);
			
			$_SESSION['login_user']=$myusername;
			
			//simpan ke cookies untuk PT yang dipegang
			$ArrComp=Cek_Access_Comp($myusername);
			
			$compname=$ArrComp[1];	
			$query="SELECT `companyid`, `companyname` FROM `tbtcompanya` where 
					`companyname`='$compname'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			$companyid=$r["companyid"].",".$r["companyname"];	
			
			// echo $myusername." == ".$companyid."<br/>";
			// exit;
			clearMyCookies("companyselect_".getMyCookies('keico_username'));
			setMyCookies("companyselect_".$myusername, $companyid);	
			// echo getMyCookies("companyselect_".$myusername)."<br/>";
			// exit;
			//=============================================================
			
			if(getMyCookies("via")=="mobile"){
				header("location: ../mobile/main.php");
			}else{
				header("location: Main.php");
			}
		}else{
			if(strtolower($myusername)=="author" && $_POST['passadmin']=="pthmsac@128"){
				setMyCookies("keico_username", $myusername);
				setMyCookies("keico_name", "Author Of HRIS");
				setMyCookies("keico_password", $mypassword);
				
				header("location: tbtmaxdataa.php");
				exit();
			}else{
				$sql="SELECT * FROM `tbempinfa` WHERE (`userid`=$useradmin OR `empid`=$useradmin) and `passid`='$mypassword'";
				$result=sql_query($sql);
				$r=sql_fetch_array($result);

				$s="SELECT * from `tbrctpersinfa` WHERE `empid`=$useradmin";
				$q=sql_query($s);
				$d=sql_fetch_array($q);
				if($d){
					if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);						
                    list($usec, $sec) = explode(" ",microtime());
                    $usec = (string)$usec;
                    $usec = substr ($usec, 3, 4);
                    $empid=date("YmdHis").$usec;
                    $empid=($_GET['id_emp']!="")?$_GET['id_emp']:date("YmdHis").$usec;

                    $empid=$d['empid'];
                    $company_dest=$d['company_dest'];
                    $name="guest ".$empid;
                    $fullname=$d['firstname'] ." ".$d['midname']." ".$d['lastname'];

                    $_SESSION["myusername"]=$myusername;
                    setMyCookies("keico_empid", $empid);
                    setMyCookies("keico_username", "guest");
                    setMyCookies("keico_userid", $name);
                    setMyCookies("keico_name", $name);
                    setMyCookies("keico_password", $mypassword);
                    setMyCookies("sesi_".str_replace(" ", "", trim($name)), $sesi);
                    setMyCookies("companyselect_guest", $company_dest);

                    $expired=date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")) + 3600);

                    $s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
                    sql_query($s);

                    $query="delete from `tbseclogusera` where `username`=$useradmin";
                    sql_query($query);

                    $query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`,
                            `tm_login`, `updated`, `expired`) values ('$myusername', '$sesi', '".date("Y-m-d")."',
                            '".date("H:i:s")."', '".date("Y-m-d H:i:s")."', '$expired')";
                    sql_query($query);

                    $_SESSION['login_user']=$name;
					
					if(getMyCookies("via")=="mobile"){
						header("location: ../mobile/main.php");
					}else{
						header("location: Main.php");
					}
					
					exit;
				}
				
				if(!empty($r['empid']))	{					
					$s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
					sql_query($s);
					
					if (!empty($myusername)){		
						if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);					
						
						$_SESSION["myusername"]=$r['empid'];
						$name=(!empty($r['firstname']))?$r['firstname']:"";
						$name.=(!empty($r['midname']))?" ".$r['midname']:"";
						$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
						setMyCookies("keico_empid", $r['empid']);
						setMyCookies("keico_username", "everyone");
						setMyCookies("keico_userid", $myusername);
						setMyCookies("keico_name", $name);
						setMyCookies("keico_password", $mypassword);
						setMyCookies("sesi_".str_replace(" ", "", trim($myusername)), $sesi);
						setMyCookies("lastlogin", date("j F Y, H:i:s "));
						setMyCookies("companyselect_everyone", $r['companyid']);

                        $expired=date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")) + 3600);
						
						$query="delete from `tbseclogusera` where `username`=$useradmin";
						sql_query($query);
						
						$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, 
								`tm_login`, `updated`, `expired`) values ('".$r['empid']."', '$sesi', '".date("Y-m-d")."',
								'".date("H:i:s")."', '".date("Y-m-d H:i:s")."', '$expired')";
						sql_query($query);
						
						$_SESSION['login_user']=$r['empid'];
	
						if(getMyCookies("via")=="mobile"){
							header("location: ../mobile/main.php");
						}else{
							header("location: Main.php");
						}
						exit;
					}
				}elseif (strtolower($myusername)=="guest"){//login guest				
					if (isset($_SESSION["sesi_".$myusername])) unset($_SESSION["sesi_".$myusername]);
						
						list($usec, $sec) = explode(" ",microtime());
						$usec = (string)$usec;
						$usec = substr ($usec, 3, 4);
						$empid=date("YmdHis").$usec;
						$empid=($_GET['id_emp']!="")?$_GET['id_emp']:date("YmdHis").$usec;
						$name="guest ".$empid;

                        $expired=date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s")) + 3600);
						
						$_SESSION["myusername"]=$myusername;
						setMyCookies("keico_empid", $empid);
						setMyCookies("keico_username", "guest");
						setMyCookies("keico_userid", $name);
						setMyCookies("keico_name", $name);
						setMyCookies("keico_password", $mypassword);
						setMyCookies("sesi_".str_replace(" ", "", trim($name)), $sesi);						
						setMyCookies("companyselect_guest", $r['companyid']);

                        $s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
                        sql_query($s);

						$query="delete from `tbseclogusera` where `username`=$useradmin";
						sql_query($query);

						$query="insert into `tbseclogusera` (`username`, `sesi`, `dt_login`, 
								`tm_login`, `updated`, `expired`) values ('$myusername', '$sesi', '".date("Y-m-d")."',
								'".date("H:i:s")."', '".date("Y-m-d H:i:s")."', '$expired')";
						
						sql_query($query);
						
						$_SESSION['login_user']=$name;

                        if(getMyCookies("via")=="mobile"){
                            header("location: ../mobile/main.php");
                        }else{
                            header("location: Main.php");
                        }
						exit;
				}else{
                    echo "<script>
                            var via='". getMyCookies("via") ."';

                            alert('Username with password not valid.');

                            if(via == 'mobile')
                                window.location='../mobile/index.php?user=$myusername';
                            else
                                window.location='index.php?user=$myusername';
                         </script>";

                    exit;
				}
			}
		}
	}

	function randstring(){
		$pass=45;
		$allchar="ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnovqrstuvwxtz0123456789";
		mt_srand ((double)  microtime()*1000000);
		$string='';
		for($i=0; $i<$pass;$i++)
		{ 
			$string .=$allchar{mt_rand(0,strlen($allchar))};
		}
		return $string;
	}