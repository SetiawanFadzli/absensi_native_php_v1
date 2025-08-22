
<?php
	include "function_file/function_getsys.php";
	
	require "function_file/function_paging.php";
	
	require "function_file/function_connect_db_klola.php";
	
	getSystem();
	
	$valuemenu="tbemplista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));		
	$fnmc=$_SESSION['arrmenuwrt_'.$username][$fndmenu];
	$fnmr=$_SESSION['arrmenuread_'.$username][$fndmenu];
	$fnmu=$_SESSION['arrmenuupd_'.$username][$fndmenu];
	$fnmd=$_SESSION['arrmenudel_'.$username][$fndmenu];
	$hal="Master Employee";
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	//echo $companyids;
	setMyCookies("empid","");
	$maxdata=readMax();
	
	setMyCookies("pageactive_".getMyCookies('keico_username'), $valuemenu);//mengaktifkan menu yang sedang aktif
	clearMyCookies("mode");
	clearMyCookies("code");
	
	$datepicker=$_GET['datepicker'];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplista.php");
		exit;
	}

	if(!isset($_GET['page'])){
		$_GET['page']="";
	}
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if(!isset($_GET["action"])){
		$_GET['action']="";
	}
	
	if(!isset($_POST["go"])){
		$_POST["go"]="";
	}
	
	if($_POST['Export']){
		$txtContent=$_POST['txtContent'];
		echo "94 ".$txtContent."<br>";exit;
		if(!file_exists("empid_export_alldata_".$keico_username.".txt")){
			$fh = fopen("empid_export_alldata_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}else{
			$fh = fopen("empid_export_alldata_".$keico_username.".txt", 'w');
			fwrite($fh, $txtContent);
			fclose($fh);
		}
		echo "<script language='javascript'>window.open('". $_SERVER["PHP_SELF"] . "?menu=tbemplista_excel.php','_blank')</script>";
	}
		
	if($_GET["action"]=="add"){	
		$query="SELECT * FROM `tbempinfa` WHERE LEFT(`empstsid`, 1) <> '3'";
		$query_sql="SELECT * FROM [tbempinfa] WHERE LEFT([empstsid], 1) <> '3'";		
		$mysql=sql_query($query, $query_sql);
		$num=sql_num_rows($mysql);
				
		if(($num + 1) > $maxdata):
			echo "<script language='javascript'>alert('Reject by system. Employee data has reached the maximum.');</script>";
		else:	
			clearCOOKIES();
			
			echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php'</script>";
		endif;
		
	}else if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		setMyCookies("mode","edit");
		setMyCookies("modersign","");
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbempinfa.php'</script>";
	
	}else if($_POST["Delete"]){
		
		//clearCOOKIES();
		
		if ($fndmenu>0){
			if($fnmd=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		//echo "129 ".$authorized."<br/>";exit;
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval(@$_POST["num"]); $i++){
				
				
				if(isset($_POST["chk".$i])){				
				}else{
					$_POST["chk".$i]="";
				}
				
				if($_POST["chk".$i] == "on"){
					$id=$_POST["empid".$i];
					
					save_History('`tbempinfh`','`tbempinfa`','empid',$id);
					
					$query="SELECT * FROM `tbempinfa` WHERE `empid`='$id'";
					//echo "145 ".$query."<br/>";exit;
					$query2="SELECT * FROM [tbempinfa] WHERE [empid]='$id'";
					$mysql=sql_query($query, $query2);
					$r=sql_fetch_array($mysql,MYSQLI_ASSOC);
					
					$hasil=sql_query("delete from `tbempinfa` where `empid`='$id'");
					
					if ($hasil){ 
						$yes++;
						
						save_History('`tbemppersinfh`','`tbemppersinfa`','empid',$id);
						$hasil=sql_query("delete from `tbemppersinfa` where `empid`='$id'");
						if (!$hasil){ 
							Log_User("Delete", $hal, $id);	
						}else{
							Log_User("Delete", "Master Employee AND Master Personal", $id);	
						}
						
						@unlink($r["imagedir"]);
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	function formatDate($value){
		if($value<>"" && $value<>"0000-00-00" & $value<>"0"){
			$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
			return $value;
		}
	}
	
	function findArray($value, $arr=""){
		$str=strtolower($value);
		if(is_array($arr)) {
            $find = array_search($str, $arr["id"]);
            if ($find > 0) {
                if ($find > 0) $str = $arr["full"][$find];
            } else {
                $find = array_search($str, $arr["name"]);
                if ($find > 0) {
                    if ($find > 0) $str = $arr["full"][$find];
                } else {
                    $find = array_search($str, $arr["str"]);
                    if ($find > 0) $str = $arr["full"][$find]; else $str = $value;
                }
            }
        }
		
		return $str;
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Master Employee</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
$(document).ready( function () {
			
	$( "#datepicker" ).datepicker({ 
		changeYear:true,                        
		changeMonth:true,
		dateFormat: 'yy-mm-dd'
	});
	$( "#datepicker2" ).datepicker({ 
		changeYear:true,                        
		changeMonth:true,
		dateFormat: 'yy-mm-dd'
	});
	$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
			
	$('#myTable').DataTable({
		"dom": 'frtip',
		 "searching": false
		
		
	});
	
	$("#hris_search").val("<?php echo $hris_search;?>");
	$("#hris_search").trigger("keyup");
	
} );
				
function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}

function clickIMG(linkdirect){
	window.location=linkdirect;
}

	function checkAll(varObj, varCount) {

		for (i = 1; i <= varCount; i++) {
			if (document.getElementById(varObj + "(" + i + ")")) {
				var box = document.getElementById(varObj + "(" + i + ")").checked;
				// alert(box);

				if (box == false) {
					//alert(box);
					document.getElementById(varObj + "(" + i + ")").checked = true;
					var chk = document.getElementById("empid_up" + i).value;
					var OldText = $('#txtContent').val().trim();
					var CHK2 = OldText + "," + chk;
					$('#txtContent').val(CHK2);
					// $('#'+varObj+"("+i+")").trigger('click');

				}
			}
			var ty = 1;
		}

	}

	function uncheckAll(varObj, varCount) {
		var myclassname="ckbox";
		var count = $('.' + myclassname).length;
		$('#txtContent').val('');
		$('.' + myclassname).attr('checked', false);

		
	}
	
	function inptotext(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent").value = rep;
		}
	}
</script>
</head>

<body>
	<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Master Data List</div>
	<?php 
	if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";
	?>
	<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplista.php&page=1" enctype="multipart/form-data">
		<table width="1200" border="0" cellpadding="0" cellspacing="0">
			<tr>
				<td height="30" colspan="3">
					<table width="1200" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
						<thead>
							<tr bgcolor="#F3F3F3">
								<th width="50" height="30" align="center" style="<?php echo $border1;?>">
									<strong>No.</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Name</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Position</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Level</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Division</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Day</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Date In</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>Time In</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>Late</strong>
								</th>
								<th width="150" align="center" style="<?php echo $border1;?>">
									<strong>Date Out</strong>
								</th>
								<th width="100" align="center" style="<?php echo $border2;?>">
									<strong>Time Out</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Early Out</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Working</strong>
								</th>
								<th width="50" align="center" style="<?php echo $border1;?>">
									<strong>Variance</strong>
								</th>
								<th width="80" align="center" style="<?php echo $border1;?>">
									<strong>Remarks Of Absence</strong>
								</th>
							</tr>
						</thead>
						<tbody>
							<?php	
							
							$S="Select distinct(`rpt_dailytsa_fix`.`empid`) from  `rpt_dailytsa_fix` INNER JOIN `tbempinfa` ON `rpt_dailytsa_fix`.empid = `tbempinfa`.`empid` where `rpt_dailytsa_fix`.`username` = '".$keico_username."' AND ".$rhy." AND `datem` BETWEEN '$datepicker' AND '$datepicker2' order by `tbempinfa`.`firstname`";
							$query="SELECT * FROM `tbempinfa`";
							$Q=sql_query($query);
							$i=0;
						
							while($D=sql_fetch_array($Q,MYSQLI_ASSOC)){
								$SR_INDEX++;
								$SF="select * from `tbempinfa` WHERE `empid`='".$D['empid']."'";
								$QF=sql_query($SF);
								$DF=sql_fetch_array($QF,1);

								$name=$DF['firstname'];
								$position=$DF['positionid'];
								$level=$DF['titleid'];
								$division=$DF['divisionid'];
								$floor = $DF['insuranceid'];
							
								$selShiftHM = sql_query("Select * from `tbtshifta` where `shiftgroup` = '".$DF['shiftid']."'");
								$dataShiftHM = sql_fetch_array($selShiftHM,1);
									$normal = $dataShiftHM['normal'];
								$schedule = $dataShiftHM['shiftworkname'];
								
								$month = date("M-y", mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2),substr($datepicker,0,4)));
								
								?>
								<tr <?php echo $bgColor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										<?php echo $SR_INDEX;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $position;?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['NIK'];?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php
											echo $D['fullname'];//
										?>
									</td>
									<td width="150" align="left" style="<?php echo $border1;?>">
										<?php
											echo $D['divisionid'];
										?>
									</td>
									<td width="150" align="left" style="<?php echo $border1;?>">
										<?php
											echo $D['deptid'];
										?>
									</td>
									<td width="100" align="left" style="<?php echo $border2;?>">
										<?php
											echo $D['positionid'];
										?>
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										<?php
											echo $D['empcatid'];
										?>
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										
											<?php
												echo $D['empstsid'];
											?>
										
									</td>
									<td width="50" align="Left" style="<?php echo $border1;?>">
										<?php
												echo $D['empactive'];
											?>
									</td>
									<td width="80" align="Left" style="<?php echo $border1;?>">
										<?php
												echo $D['pointofdate'];
											?>
									</td>
									
								</tr>
								<?php
							}
							?>
						</tbody>
						
						<!--<textarea id="txtContent" name="txtContent" style="display:none">-->
						<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
						<input type="hidden" name="num" value="<?php echo $i;?>"/>
						<input type="hidden" name="count" value="<?php echo $i;?>"/>
					</table>
				</td>
			</tr>
		</table>
		
		<?php
		if(!isset($msg)){
			$msg="";
		}
	
		if($msg != ""){
		?>
			<style>
				.close{
					position: absolute; 
					top: 18px; 
					left: 95%; 
					border-radius: 50%; 
					-moz-border-radius: 50%; 
					-webkit-border-radius: 50%; 
					-khtml-border-radius: 50%; 
					border: 1px solid #e3e3e3;
					padding: 2px 7px 3px; 
					font-size: 16px; 
					font-family: arial; 
					background: #e5e5e5; 
					color: #fff;	
				}

				.close:hover{
					background: #c3c3c3; 
					color: #fff;	
					cursor: pointer;
				}

				.boxErr{
					resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
				}

				.boxMark{
					display: block; 
					opacity: 0.75; 
					height: 100%; 
					width: 100%; 
					position: absolute; 
					top: 0; 
					left: 0; 
					background: #fff;
				}

				.boxDialog{
					display: block; 
					height: 350px; 
					width: 700px; 
					position: absolute; 
					top: 50px; 
					left: 20%; 
					background: #fff; 
					border: 2px double #e3e3e3; 
					box-shadow: 7px 7px 4px #888888;
					-moz-box-shadow: 7px 7px 4px #888888;
					-webkit-box-shadow: 7px 7px 4px #888888;
					-khtml-box-shadow: 7px 7px 4px #888888;
					border-radius: 10px; 
					-moz-border-radius: 10px; 
					-webkit-border-radius: 10px; 
					-khtml-border-radius: 10px; 
					padding: 5px 20px;
				}
			</style>
			<div class="boxMark"></div>
			<div class="boxDialog">
				<p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
				<div class="boxErr"><?php 
				if(isset($msgErr)){	
				}else{
					$msgErr="";
				}
				
				echo $msgErr; ?></div>
				<div class="close" style="">x</div>
			</div>
			<script>
				$(document).ready(function(e) {
					$(".close, .boxMark").click(function(){
						closeMeDialog();
					});
				});

				function closeMeDialog(){
					$(".boxMark").fadeOut("slow");
					$(".boxDialog").fadeOut("slow");
				}
			</script>
<?php } ?>
</form>
</body>
</html>
