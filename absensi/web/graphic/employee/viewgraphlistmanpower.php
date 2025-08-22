<?php
	include "function_file/function_cookies.php";
	include "function_file/function_CekAccess.php";	
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
    $DB=$data[4];

    sql_connect($nama_server, $nama_user, $passmy, $DB);
	
	$criteria="gender";		
	$keico_username=getMyCookies("keico_username");
	$company=getMyCookies("companyid");
	$data=$_GET['data'];
	$list=$_GET['list'];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Notification</title>
	<link href="../style/style.css" media="screen" type="text/css" rel="stylesheet" />
</head>
<body>
	<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style='font-weight: bold;color: #900;'>List <?php echo $data;?></span></p><br />
		<table width="625" height="100" border="0">
			<?php
				switch (strtolower($criteria)){
					case "gender":	
						$query = "SELECT * FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;			
						$execute=sql_query($query);
						$row=sql_fetch_array($execute);

						$kode[1]="M";
						$dept[1]="Male";
						
						$query="SELECT DISTINCT(`tbempinfa`.`empid`), `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`, `tbempinfa`.`insurance` FROM `tbempinfa` INNER JOIN `tbarawdata` ON `tbempinfa`.`empid`=`tbarawdata`.`empid` WHERE `tbempinfa`.`insurance`='$data' AND `tbarawdata`.`datet`='".$_GET['startdate']."'";
						$db=sql_query($query);
				?>
						<table width="500" height="10" border="1">
							<tr bgcolor="#999999" >
								<td>No</td>
								<td>Empid</td>
								<td>Name</td>
								<td>Gender</td>
							</tr>
							<?php
							$n=0;
							
							while ($dr=sql_fetch_array($db)){
								$n++;
								echo "<tr>
										<td>$n</td>
										<td>$dr[empid]</td>
										<td>$dr[firstname] $dr[midname] $dr[lastname]</td>
										<td>$dr[insurance]</td>
									</tr>";
							}?>
						</table>
				<?php
					break;
					
				}
				?>
		</table>
		<br><br><br>
    <!--<input type="button" name="btnclose" id="btnclose" onClick="window.close();" value="     close     " />-->
</body>
</html>