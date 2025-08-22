<?php	
	include "function_file/function_cookies.php";	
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
	
	
	$company=getMyCookies("company_graphics");
	$division=getMyCookies("division_graphics");
	$dept=getMyCookies("department_graphics");
	$category=$_GET["category"];
	
	$empid=$_GET['empidx'];
	$username=$_GET['username'];
	
	$startdate=$_GET['startdate'];
	$enddate=$_GET['enddate'];
	
	
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification</title>

<script type="text/javascript">
	
	var stile = "top=150, left=250, width=700, height=800,scrollbars=1";
	  function Popup(apri) {
		window.open(apri, "", stile);
    }
	</script>
	
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Detail Overtime  <?php echo $empid;?></p>
	<table width="625" height="100" border="0">
	<?php
     
		  //cek ke employee
		$query="select * from `rpt_dailytsa` inner join `tbempinfa` on `rpt_dailytsa`.`empid`=`tbempinfa`.`empid` 
		where `rpt_dailytsa`.`username`='$username' and `rpt_dailytsa`.`empid`='$empid' and (`rpt_dailytsa`.`datem` between '$startdate' and '$enddate') and `rpt_dailytsa`.`overtime`<>'0' order by datem asc ";
		
		$db=sql_query($query);
		
		?><table width="800" height="10" border="1">
			<tr bgcolor="#999999">
				<td align="center">No</td>
				<td align="center">Name</td>
				<td align="center">Division Name</td>
				<td align="center">Dept Name</td>
				<td align="center">Date</td>
				<td align="center">Day</td>
				<td align="center">TimeIN</td>
				<td align="center">TimeOUT</td>
				<td align="center">Overtime</td>
				<td align="center">Desc</td>
			</tr>
			
		<?php
		$n=0;
		$totalot=0;
		while ($dr=sql_fetch_array($db)){			
			$n++;
			$totalot+=$dr[overtime] * 3600;
			echo "<tr>
				<td>$n</td>
				<td>".$dr[firstname]." ".$dr[midname]." ".$dr[lastname]."</td>
				<td>".$dr[divisionid]."</td>
				<td>".$dr[deptid]."</td>
				<td>$dr[datem]</td>
				<td>$dr[day]</td>
				<td>$dr[timein]</td>
				<td>$dr[timeout]</td>
				<td>$dr[overtime]</td>
				<td>".$dr[descr]."</td>
				</tr>";				  
		}?><tr><TH COLSPAN=8>Total</TH>			
			<td><?php echo gmdate("H:i", $totalot)?></td>
		<tr></table>
		
		<?php	
	?>
	</table><br><br><br>
    <input type="button" name="btnclose" id="btnclose" class="button_delete" onClick="window.close();" value="Close" />
</body>
</html>