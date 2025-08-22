<?php
	session_start();
	ob_start();
	include "function_file/function_cookies.php";
	include "function_file/function_CekAccess.php";

	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	

	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
    $DB=$data[4];

    sql_connect($nama_server, $nama_user, $passmy, $DB);
	
	
	
	$company=getMyCookies("companyid");
	$criteria="gender";
    $keico_username=getMyCookies("keico_username");

	$n=0;
	
	// echo "32 =>".$company."<br/>";
	
	switch (strtolower($criteria)){
		case "gender": 	
			$query = "SELECT count(*) as ttlemp FROM `tbempinfa`";
			
			
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttlemp=$row['ttlemp'];//jumlah employee					
			
			$kode[1]="L";
			$dept[1]="Male";
			$query="SELECT COUNT(DISTINCT(`tbempinfa`.`empid`)) as total FROM `tbempinfa` INNER JOIN `tbarawdata` ON `tbempinfa`.`empid`=`tbarawdata`.`empid` WHERE `tbempinfa`.`insurance`='L' AND `tbarawdata`.`datet`='".$_GET['startdate']."'";
			
			// echo $query."<br/>";
			
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[1]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[1]=0;
			}else{
				$value[1]=(intval($ttl) * 100) / $ttlemp;
			}		

			$kode[2]="P";
			$dept[2]="Female";
			$query=$query="SELECT COUNT(DISTINCT(`tbempinfa`.`empid`)) as total FROM `tbempinfa` INNER JOIN `tbarawdata` ON `tbempinfa`.`empid`=`tbarawdata`.`empid` WHERE `tbempinfa`.`insurance`='P' AND `tbarawdata`.`datet`='".$_GET['startdate']."'";

			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}				
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[2]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[2]=0;
			}else{
				$value[2]=(intval($ttl) * 100) / $ttlemp;
			}		
			
			$kode[3]="Other";
			$dept[3]="Other";			
			$totalC[3]=intval($ttlemp)-($totalC[1]+$totalC[2]);
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[3]=0;
			}else{
				$value[3]=(intval($ttl) * 100) / $ttlemp;
			}		
			
			$n=2;								
		break;
	}
	
	$cek=0;
	
	for ($i=1;$i<=$n;$i++){
		if ($value[$i]+0>0)$cek=1;	
	}	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Graphics - Working Day</title>
		<?php echo $grabber;?>
	</head>

	<body>

	<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for $criteria.</b></p>";
	}else{
	?>
		<center>
			<?php
			echo "<span style='font-size:14px;font-weight:bold;'>".date("d M Y", strtotime($_GET["startdate"]))."&nbsp;&nbsp;&nbsp;</span><br />";
			?>
			<span id="myChart1Container">Loading FusionCharts!</span>
	
			<script type="text/javascript">
				$(document).ready(function () {            
					$(".iframe").colorbox({
						iframe:true, 
						fastIframe:false, 
						width:"95%", 
						height:"90%", 
						transition:"flat", 
						scrolling : true
					});
				});
			
				$('#myChart1Container').insertFusionCharts({
					swfPath: "Charts/",
					id: "chart1",
					width: "<?php if(strtolower($criteria)=="department") echo "1200"; else if(strtolower($criteria)=="title") echo "1200"; else echo "600"; ?>",
					height: "600",		
					type: "<?php if(strtolower($criteria)=="gender") echo "Pie3D"; else echo "Column3D"; ?>",
					data: "graphic/employee/viewmanpowera.php?companyid=<?php echo $company;?>&startdate=<?php echo $_GET['startdate'];?>",
					dataFormat: "URIData"
				});
			</script>
	
			<table width="500" height="100" border="1">
				<tr bgcolor="#F3F3F3">
					<td style="color:#000; font-weight:bold; width:20px">No</td>
					<td style="color:#000; font-weight:bold ">Code</td>
					<td style="color:#000;font-weight:bold"><?php echo $criteria;?></td>
					<td style="color:#000;font-weight:bold">Count</td>
				</tr>
				<?php
				for ($i=1;$i<=$n;$i++){
					if ($dept[$i]<>"NULL"){	$total+=intval($totalC[$i]);}
					
					echo "";
					if (($i==$n) && ($dept[$i]=="NULL")){
						echo "<tr bgcolor=\"#FFF9FA\">
								<td height=\"25\">$i</td>
								<td>$kode[$i]</td>
								<td>$dept[$i]</td>
								<td><a class=\"iframe\" href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&data=$kode[$i]&startdate=".$_GET['startdate']."')\">$totalC[$i]</a></td>
								</tr>";					
					}else{
						echo "<tr>
								<td height=\"25\">$i</td>
								<td>$kode[$i]</td>
								<td>$dept[$i]</td>
								<td><a class=\"iframe\" href=\"".$uri."?menu=viewgraphlistmanpower.php&data=$kode[$i]&startdate=".$_GET['startdate']."\">$totalC[$i]</a></td>
								</tr>";				
					}
					if ($i==$n){
						echo "<tr bgcolor=\"#F3F3F3\">
							<td colspan=3 height=\"25\">Total $criteria</td>
							<td >$total</td>	
						</tr>";	
						echo "<tr bgcolor=\"#F3F3F3\">
							<td colspan=3 height=\"25\">Total Employee</td>
							<td>$ttlemp</td>	
						</tr>";	
					}
				}
				?>
			</table>
		</center>
	<?php
	}
	?>

	<script type="text/javascript">
	 <!--
	  var stile = "top=10, left=350, width=600, height=500 status=no, menubar=yes, toolbar=yes, scrollbars=yes";
		 function Popup(apri) {
			window.open(apri, "", stile);
		 }
	 //-->
	</script>
</body>
</html>