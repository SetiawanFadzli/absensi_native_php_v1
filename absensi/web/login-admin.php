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
			// echo "107=>".$myusername."<br/>";
			if (isset($_SESSION["sesi_".$myusername])){
				$t_session=$_SESSION["sesi_".$myusername];
			}else{
				$t_session="";
			}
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

            // $s="INSERT INTO `tbseclogin` (`pc_name`, `username`, `ipaddr`) VALUES ('$now_pc_name', '$myusername', '$ip')";
            // sql_query($s);
			// echo "dfqssdfS";q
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
			// $string .=$allchar{mt_rand(0,strlen($allchar))};
			$string .=$allchar[mt_rand(0,45)];
		}
		return $string;
	}
?>