<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	// hitung total halaman
	$Rlimit = 10;
	$page = @$_GET['page'];
	if (empty($page)){
		$position = 1;
		$page = 1;
		}
	else {
		$position = ($page * $Rlimit)-$Rlimit+1;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification -> New Employment</title>
<?php echo $grabber; ?>
<style type="text/css">
	td{
		font-family: Tahoma,"Trebuchet MS",Consolas;
		font-size: 11px;
	}
	
	td a:link, td a:visited{
		text-decoration:none;
		color:#00F;
		font-weight:700;
	}
	
	td a:hover{
		text-decoration:none;
		color:#306;
	}
	
	.listheader2{
		background: url("<?php echo 'images/header.png'; ?>")repeat scroll 0% 0% transparent;
		height: 39px;
		color: rgb(255, 255, 255);
		width: 98.7%;
		border-radius: 7px 7px 0px 0px;
		text-align: right;
		padding-top: 1.5%;
		padding-right: 1.3%;

	}
	.listbawah2 {
    height: 59px;
    width: 100%;
    background: url(<?php echo 'images/bawah.png'; ?>) repeat scroll 0% 0% transparent;
    border-radius: 0px 0px 10px 10px;
}
</style>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">New Employment</div>
	<table width="1000"  cellpadding="0" cellspacing="0" id="ntfempappointltra" style="margin-top:20px;">
		<tbody>
			<tr>
				<td>
					<div id="listluar">
						<table>
							<tbody>
								<tr>
									<td>
										<div class="listheader2">
											<table width="100%" cellspacing="0" cellpadding="1" border="0">
												<tbody>
													<tr>
														<td width="450"></td>
														<td width="450"></td>
														<td width="450"></td>
														</tr>
												</tbody>
											</table>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
						<table width="100%" cellspacing="0" cellpadding="0">
							<tr style="background:url('<?php echo 'images/field.png'; ?>');">
								<td class="fieldlisth" width="100" height="25">Award Name</td>
								<td class="fieldlisth" width="196">Given By</td>
								<td class="fieldlisth" width="206">Date</td>
							</tr>
							<?php
								$id=$_GET['id'];
								$now=date("Y-m-d");
								$mysql=sql_query("SELECT * FROM `tbempaward` WHERE `empid`='$id'");
			
								while($r=sql_fetch_array($mysql)){
							?>
									<tr>
										<td class="fieldvalue" width="100" height="25"><?php echo $r['namaaward']."<br />";?></td>
										<td class="fieldvalue" width="196"><?php echo $r['pemberiaward']."<br />";?></td>
										<td class="fieldvalue" width="206"><?php echo $r['tgl']."<br />";?></td>
									</tr>
							<?php
								}
							?>
							<tr>
								<td colspan="8">
									<div class="listbawah2">
										<div style="float: left; margin-top: 6px; margin-left: 10px; width: 48%;"></div>
										<div style="float: left; margin-top: 5px; margin-bottom: 5px; width: 49%;"></div>
										<div style="clear: both;"></div>
									</div>
								</td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
<?php
	if($_GET['notife']=="notife"){
?>
<div style="line-height:50px;">
<a href="javascript:window.close()" target="_parent" style="text-decoration:none; font-weight:bold; color:#F00" onMouseOver="this.style.color='#00F'" onMouseOut="this.style.color='#F00'">Back To First Page</a>
</div>
<?php
	}
?>
</body>
</html>