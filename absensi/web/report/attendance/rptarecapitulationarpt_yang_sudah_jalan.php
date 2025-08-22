	<?php 
session_start();
ob_start();

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

set_time_limit(7200);

/*header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
*/



include "report/phprptinc/ewrcfg3.php"; 
include "report/phprptinc/ewmysql.php";
include "report/phprptinc/ewrfn3.php";
include "function_file/function_cookies.php"; 
require "function_file/function_connect_db_klola.php";



$empid = getMyCookies("empid");
$companyid = getMyCookies("comp");
$divisionid = explode(",",getMyCookies("divisionid"));
$deptid = getMyCookies("deptid");
$datepicker = getMyCookies("datepicker");
$datepicker2 = getMyCookies("datepicker2");

if(!empty($divisionid[0])){
   if(!empty($where))$where.=" and ";
   $where.=" `tbsyskl_emp`.`division` ='".$divisionid[0]."'";	
}

if($where != ""){
	$where = " where ".$where." AND division <> '' ";
}else{
	$where = " where division <> '' ";
}
// $where=" where `tbempinfa`.`empid`='ID011800156'";

$companyids=explode(",",getMyCookies("companyselect_".getMyCookies('keico_username')));
$idcomp = $companyids[0];

$query="SELECT `imagedir`, `imgWidth`, `imgHeight`, `imgBorder`, `imgTop2`, `imgLeft2` FROM 
		`tbtcompanya` WHERE `companyid` = '$idcomp'"; 
//echo $query;exit;
$result=sql_query($query);
$r=sql_fetch_array($result);

$compimg=$r["imagedir"];


$tgl1 = strtotime($datepicker);
$tgl2 = strtotime($datepicker2);
$diff_secs = abs($tgl1 - $tgl2);
$base_year = min(date("Y", $tgl1), date("Y", $tgl2));
$diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);

if(substr($datepicker2,5,2) > substr($datepicker,5,2) and substr($datepicker2,8,2) > substr($datepicker,8,2)){
	echo "<script language='javascript'>alert('Maximum 31 day...!'); window.location='".$_SERVER["PHP_SELF"]."?menu=rptarecapitulationa.php';</script>";
}	


$selLeave = sql_query("Select distinct(`remarks`) from `tbsyskl_leave` where remarks <> '' order by `remarks`");
$numLeave = sql_num_rows($selLeave);
while($dataLeave=sql_fetch_array($selLeave)){
	$totalleave++;
	$rArrLeave[$totalleave] = $dataLeave['remarks'];
	
}
$starttime = ewrpt_microtime();// Get page start time
$keico_username=getMyCookies("keico_username");
$conn = ewrpt_Connect();// Open connection to the database
define("EW_REPORT_TABLE_VAR", "Daily_Report", TRUE);// Table level constants
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "Daily_Report_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "Daily_Report_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "Daily_Report_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "Daily_Report_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "Daily_Report_orderby", TRUE);


$EW_REPORT_TABLE_SQL_FROM = "";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT distinct(`division`) FROM `tbsyskl_emp` INNER JOIN `tbempinfa` ON `tbsyskl_emp`.`empid` = `tbempinfa`.`empid` ".$where."order by `division`";
// $EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM `tbsyskl_emp` INNER JOIN `tbempinfa` ON `tbsyskl_emp`.`empid` = `tbempinfa`.`empid` WHERE `tbempinfa`.`empid`='ID010506186' order by `division`";







$EW_REPORT_TABLE_SQL_WHERE = "";

$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "";
$EW_REPORT_TABLE_SQL_ORDERBY2 = "";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = "";
$af_empid = NULL; // Popup filter for rctid
$af_firstname = NULL; // Popup filter for firstname
$af_deptid = NULL; // Popup filter for midname
$af_titleid = NULL; // Popup filter for lastname
$af_datem = NULL; // Popup filter for companyid
$af_timein = NULL; // Popup filter for divisionid
$af_timeout = NULL; // Popup filter for deptid
$af_projectid = NULL; // Popup filter for titleid
$af_remark = NULL; // Popup filter for provider
$sExport = @$_REQUEST["export"]; // Load export request

if ($sExport == "excel") {

	header("Pragma: public");
	header("Expires: 0");
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header("Content-Type: application/force-download");
	header("Content-Type: application/octet-stream");
	header("Content-Type: application/download");;
	//header("Content-Disposition: attachment;filename=hasilexport.xls ");
	header("Content-Transfer-Encoding: binary ");

	//header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.xls');
}

if ($sExport == "word") {
	header('Content-Type: application/vnd.ms-word');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.doc');
}

// Initialize common variables
// Paging variables
$nRecCount = 0; // Record count
$nStartGrp = 0; // Start group
$nStopGrp = 0; // Stop group
$nTotalGrps = 0; // Total groups
$nGrpCount = 0; // Group count
$nDisplayGrps = 50; // Groups per page
$nGrpRange = 50;
$sClearExtFilter = "";// Clear field for ext filter
// Non-Text Extended Filters
// Text Extended Filters
// Custom filters
$ewrpt_CustomFilters = array();
$x_empid = NULL;// Field variables
$x_firstname = NULL;
$x_deptid = NULL;
$x_titleid = NULL;
$x_datem = NULL;
$x_timein = NULL;
$x_timeout = NULL;
$x_projectid = NULL;
$x_remark = NULL;
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;// Detail variables
$o_firstname = NULL; $t_firstname = NULL; $ft_firstname = 200; $rf_firstname = NULL; $rt_firstname = NULL;
$o_timein = NULL; $t_timein = NULL; $ft_timein = 200; $rf_timein = NULL; $rt_timein = NULL;
$o_timeout = NULL; $t_timeout = NULL; $ft_timeout = 200; $rf_timeout = NULL; $rt_timeout = NULL;
$o_projectid = NULL; $t_projectid = NULL; $ft_projectid = 200; $rf_projectid = NULL; $rt_projectid = NULL;
$o_normalhour = NULL; $t_normalhour = NULL; $ft_normalhour = 200; $rf_normalhour = NULL; $rt_normalhour = NULL;
$o_overtime = NULL; $t_overtime = NULL; $ft_overtime = 200; $rf_overtime = NULL; $rt_overtime = NULL;
$o_remark = NULL; $t_remark = NULL; $ft_remark = 200; $rf_remark = NULL; $rt_remark = NULL;
$sFilter = ""; // Filter
// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields
$nDtls = 14;
$nGrps = 1;
$val = ewrpt_InitArray($nDtls, 0);
$cnt = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$smry = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$mn = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$mx = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$grandsmry = ewrpt_InitArray($nDtls, 0);
$grandmn = ewrpt_InitArray($nDtls, NULL);
$grandmx = ewrpt_InitArray($nDtls, NULL);
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);// Set up if accumulation required

SetUpDisplayGrps();// Set up groups per page dynamically

SetupPopup();// Set up popup filter

$sExtendedFilter = "";// Extended filter
$sPopupFilter = GetPopupFilter();// Build popup filter


if ($sPopupFilter <> "") {//echo "popup filter: " . $sPopupFilter . "<br>";
	if ($sFilter <> "")
		$sFilter = "($sFilter) AND ($sPopupFilter)";
	else
		$sFilter = $sPopupFilter;
}


$bFilterApplied = FALSE;// No filter
$sSort = getSort();// Get sort



// if(strtolower($DBTYPE)=="sql server"){// Get total count
	// $sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT2, $EW_REPORT_TABLE_SQL_WHERE2, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY2, $sFilter, @$sSort);
// }else{
	$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);
// }



//
// exit;
$nTotalGrps = GetCnt($sSql);
// echo $sSql;

if ($nDisplayGrps <= 0){ // Display all groups
	$nDisplayGrps = $nTotalGrps;
	$nStartGrp = 1;
}//

$bShowFirstHeader = ($nTotalGrps > 0);// Show header

if (EW_REPORT_EXPORT_ALL && @$sExport <> ""){// Set up start position if not export all
    // $nDisplayGrps = $nTotalGrps;
	 SetUpStartGroup(); 
}else{
    SetUpStartGroup(); 
}

$rs = GetRs($sSql, $nStartGrp, $nDisplayGrps);// Get current page records

include "report/phprptinc/header.php";

if (@$sExport == "") { ?>
	<script type="text/javascript">
		var EW_REPORT_DATE_SEPARATOR = "-";
		if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; // Default date separator
	</script>
<?php 
}

if (@$sExport == "") { 
?>
	<script src="phprptjs/popup.js" type="text/javascript"></script>
	<script src="phprptjs/ewrptpop.js" type="text/javascript"></script>
	<script src="FusionChartsFree/JSClass/FusionCharts.js" type="text/javascript"></script>
	<script type="text/javascript">
		var EW_REPORT_POPUP_ALL = "(All)";
		var EW_REPORT_POPUP_OK = "  OK  ";
		var EW_REPORT_POPUP_CANCEL = "Cancel";
		var EW_REPORT_POPUP_FROM = "From";
		var EW_REPORT_POPUP_TO = "To";
		var EW_REPORT_POPUP_PLEASE_SELECT = "Please Select";
		var EW_REPORT_POPUP_NO_VALUE = "No value selected!";// popup fields
	</script>
<?php 
} 

if (@$sExport == "") { 
?>
	<table width="1200" border="0" cellpadding="0" cellspacing="0" id="ewContainer"><!-- Table Container (Begin) -->
		<tr>
			<td colspan="3">
				<div id="ewTop" class="phpreportmaker"><!-- Top Container (Begin) -->
					<a name="top"></a><!-- top slot -->
<?php 
} 

if (@$sExport == "") { 
?>
	<a href="<?php echo $uri;?>?menu=rptarecapitulationarpt.php&export=excel&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">Export to Excel</a>&nbsp;&nbsp;
	<?php
		if($_GET['rollback']==1){
	?>
			&nbsp;&nbsp;&nbsp;&nbsp;<button><a href="<?php echo $uri;?>?menu=rptarecapitulationarpt.php&fix=fix_report&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">Save To Fix Report</a></button>
	<?php
		}
	?>
	<br /><br />
<?php
} 

 if (@$sExport == "") { 
 ?>
				</div>
			</td>
		</tr>
		<tr><!-- Top Container (End) -->
			<td width="6" valign="top">
				<div id="ewLeft" class="phpreportmaker"><!-- Left Container (Begin) -->
				
				</div><!-- Left slot -->
			</td>
			<td width="1200" valign="top" class="ewPadding">
				<div id="ewCenter" class="phpreportmaker"><!-- Left Container (End) --><!-- Center Container - Report (Begin) -->
				<!-- center slot -->
<?php 
}
?>
					<div id="report_summary" style = " width:110%;"><!-- summary report starts -->
						<?php
						
						$selDaily = sql_query($sSql);
						while($data = sql_fetch_array($selDaily)){
						
							$div = $data['division'];
							$empid = $data['empid'];

							
							//$selEmp = sql_query("Select * from `tbempinfa` where `empid` = '".$data['empid']."'");
							//$dataEmp = sql_fetch_array($selEmp);

							$name=$data['fullname'];
						
						?>
						<table border = "0">
							<tr>
								<td>MONTH</td>
								<td>&nbsp;&nbsp;&nbsp;</td>
								<td><?php echo date("F Y",mktime(0,0,0,substr($datepicker, 5,2), substr($datepicker, 8,2), substr($datepicker, 0,4)));?></td>
							</tr>
							<tr>
								<td>DIVISION</td>
								<td></td>
								<td><?php echo $data['division'];?></td>
							</tr>
						</table>

                      <table width="1500" cellspacing="0" cellpadding="0" class="ewTable ewTableSeparate" style=" font-size:10px"  border="1">
						  <tr class="ewGridContent">
							<td rowspan="2" align="center" class="ewTableHeader" style = "background-color:#ACB5FD;" width = "10">No.</td>
							<td rowspan="2" align="center" class="ewTableHeader" style = "background-color:#ACB5FD;">E. ID</td>
							<td rowspan="2" align="center" class="ewTableHeader" style = "background-color:#ACB5FD; width:250px;">NAME</td>
							<td colspan="<?php echo date("j", $diff);?>" align="center" class="ewTableHeader" style = "background-color:#ACB5FD;">DATE</td>
							<td align="center" class="ewTableHeader" style = "background-color:#ACB5FD;"></td>
							<td align="center" colspan="<?php echo $numLeave + 2;?>" class="ewTableHeader" style = "background-color:#ACB5FD;">TOTAL ABSENCE</td>
							<td align="center" class="ewTableHeader" style = "background-color:#ACB5FD;"></td>
							<td align="center" colspan="<?php echo $numLeave + 2;?>" class="ewTableHeader" style = "background-color:#ACB5FD;">TOTAL PREVIOUS</td>
						  </tr>
						  <tr>
						  <?php
							for($tgl = 0;$tgl<=date("j", $diff) -1;$tgl++){
						  ?>
							<td style="text-align:center;" class="ewTableHeader" style = "background-color:#ACB5FD;" width="20"><?php echo date("d", strtotime($datepicker) + (86400 * $tgl));?></td>
							<?php
							}
							?>
							<td align="center" class="ewTableHeader" style = "background-color:#ACB5FD;"></td>
							<?php
								for($iLeave=1;$iLeave<=$numLeave;$iLeave++){


							?>                                                    
							<td align="center" width="20" class="ewTableHeader" style = "background-color:#ACB5FD;"><?php echo $rArrLeave[$iLeave];?></td>
							<?php
								}
							?>
							<td align="center" width="20" class="ewTableHeader" style = "background-color:#ACB5FD;">A</td>
							<td align="center" width="20" class="ewTableHeader" style = "background-color:#ACB5FD;">Y</td>
							
							<!--Total Previous-->
							
							
							<td align="center" class="ewTableHeader" style = "background-color:#ACB5FD;"></td>
							<?php
								for($iLeave_prev=1;$iLeave_prev<=$numLeave;$iLeave_prev++){


							?>                                                    
							<td align="center" width="20" class="ewTableHeader" style = "background-color:#ACB5FD;"><?php echo $rArrLeave[$iLeave_prev];?></td>
							<?php
								}
							?>
							<td align="center" width="20" class="ewTableHeader" style = "background-color:#ACB5FD;">A</td>
							<td align="center" width="20" class="ewTableHeader" style = "background-color:#ACB5FD;">Y</td>
							
							
							<!---->
							
						  </tr>
						  
						<?php

								//echo "SELECT * FROM `tbsyskl_emp`  INNER JOIN `tbempinfa` ON `tbsyskl_emp`.`empid` = `tbempinfa`.`empid` where `tbsyskl_emp`.`division` = '".$div."'";
								$selEmp = sql_query("SELECT * FROM `tbsyskl_emp`  INNER JOIN `tbempinfa` ON `tbsyskl_emp`.`empid` = `tbempinfa`.`empid` where `tbsyskl_emp`.`division` = '".$div."' ORDER BY `fullname`");				
								// $selEmp = sql_query("SELECT * FROM `tbsyskl_emp`  INNER JOIN `tbempinfa` ON `tbsyskl_emp`.`empid` = `tbempinfa`.`empid` where `tbsyskl_emp`.`empid` = 'ID011800146' ORDER BY `fullname`");				
								$numEmp = sql_num_rows($selEmp);
								
								
												
												
								$xfv=ceil(substr($datepicker,5,2))-1;
								$xfv_m=sprintf("%02d", $xfv);
								
								$xfv2=ceil(substr($datepicker2,5,2))-1;
								$xfv_m2=sprintf("%02d", $xfv2);
								// $datepicker="2017-02-01";
								
								// echo "Datepicker2 =>".$datepicker2."<br/>";
								// $tgl1 = strtotime(substr($datepicker,0,4) . "-". $xfv_m ."-".substr($datepicker,8,2));
								// $tgl2 = strtotime(substr($datepicker2,0,4) . "-". $xfv_m2 ."-".substr($datepicker2,8,2));
								
								$tgl1 = strtotime($datepicker);
								$tgl2 = strtotime($datepicker2);
								
								$tgl1_rev = strtotime(substr($datepicker,0,4)."-01-01");
								$tgl2_rev = strtotime($datepicker2);
								// echo "Tgl1 =>".$tgl1."<br/>";
								// echo "Tgl2 =>".$tgl2."<br/>";
								$diff_secs = abs($tgl1_rev - $tgl2_rev);
								$base_year = min(date("Y", $tgl1), date("Y", $tgl2));
								// echo "Diff secs =>".$diff_secs."<br/>";
								// echo "Base year =>".$base_year."<br/>";
								// $diff_prev = mktime(0, 0, $diff_secs, 1, 1, $base_year);
								$diff_prev = $diff_secs/86400;;
								// echo "Diff prev =>".$diff_prev."<br/>";
								// echo "date j =>".date("j", $diff_prev)."<br/>";
								$xfv=ceil(substr($datepicker,5,2))-1;
								$xfv_m=sprintf("%02d", $xfv);
								// $datepicker_prev=substr($datepicker,0,4) . "-". $xfv_m ."-".substr($datepicker,8,2);
								$datepicker_prev=substr($datepicker,0,4)."-01-01";

								
								if($numEmp > 0){
									while($dataEmp=sql_fetch_array($selEmp)){
								
										//echo $division."<br>";
										if($division2 <> $div){									
											$no=1;
											
										}else{
											
											$no++;
										}
										$intA = 0;
										$intY = 0;
										$intA_prev=0;
										$intY_prev=0;
										$empid = $dataEmp['empid'];
										
										$name=$dataEmp['fullname'];
										$leave_yl="";
								?>
										<tr>
											<td align="center" style = "border-left:1px solid #BFD3EE"><?php echo $no;?></td>
											<td width="80">&nbsp;<?php echo $empid;?></td>
											<td width="150">&nbsp;<?php echo $name;?></td>
											<?php
												for($tgl2 = 0;$tgl2<=date("j", $diff) -1;$tgl2++){
													$xd									=	date("Y-m-d", strtotime($datepicker) + (86400 * $tgl2));												
													//$sql = "Select * from `tbsyskl_leave` where `empid` = '".$empid."' and `tbsyskl_leave`.`startdate` >= '".$datepicker."' and `tbsyskl_leave`.`enddate` <= '".$datepicker2."' order by `startdate`";
													$sql 								=	"Select * from `tbsyskl_leave` where `empid` = '".$empid."' and `tbsyskl_leave`.`startdate` <= '".$xd."' and `tbsyskl_leave`.`enddate` >= '".$xd."' order by `startdate`";											
													$extQuery 							= 	sql_query($sql);
													$r 									= 	sql_fetch_array($extQuery);
													
													$rArr[$r['empid']][$xd]				=	array("lvid"=>$r['remarks'],"durasi"=>"1");
													$rArr[$r['empid']][$r['remarks']]	=	$rArr[$r['empid']][$r['remarks']] + 1;												
												}
											
												for($tgl2 = 0;$tgl2<=date("j", $diff) -1;$tgl2++){
													$xd=date("Y-m-d", strtotime($datepicker) + (86400 * $tgl2));
													$xr=$rArr[$empid][$xd]['lvid'];
													$during=$rArr[$empid][$xd]['durasi'];
													
													if($during<>""){
														$xr_before=$xr;
														$xduring=$during;
													}
													
													if($xr_before<>"" && $xduring<>0){
														$xr=$xr_before;
														$xduring--;
													}else{
														$x_before=0;
														$xduring=0;
													}
													
													/*if($during==""){
														$xr_before=""; 
													}*/
												
													// echo "Select * from `rpt_dailytsa` where `empid` = '".$empid."' and `rpt_dailytsa`.`username` = '".$keico_username."' and `datem` = '".$xd."'order by datem <br/>";
												
													$sqlRpt = sql_query("Select * from `rpt_dailytsa` where `empid` = '".$empid."' and `rpt_dailytsa`.`username` = '".$keico_username."' and `datem` = '".$xd."'order by datem");
													$dataRpt = sql_fetch_array($sqlRpt);
								
													if($dataRpt['day']=="0"){
														if($dataRpt['timeout'] == "" || $dataRpt['timein'] == ""){
															if($xr == "") { 
																if(strtolower($dataEmp['workarea'])=="head office"){
																	$xr = "A";
																	$intA = $intA + 1;
																	
																}
															}
														}
														
														
														$leave_yl	=	"";
														$sql2 		= 	"SELECT * FROM tbsyskl_leave where empid = '".$empid."' and startdate <= '".$xd."' and enddate >= '".$xd."'";
														$sqlKlola 	= sql_query($sql2);
													
														while($leaveKlola = sql_fetch_array($sqlKlola)){
															if($leave_yl == ""){
																$leave_yl = $leaveKlola['remarks'];
															}else{
																$leave_yl = $leave_yl.",".$leaveKlola['remarks'];
															}
														}
																
														$selEmpKL = sql_query("Select * from `tbsyskl_emp` where `empid` = '".$empid."'");
														$dataEmpKL = sql_fetch_array($selEmpKL);
													
														if($dataRpt['day']=="0"){
															if($dataRpt['timeout'] == "" || $dataRpt['timein'] == ""){
																if($leave_yl == "") { 
																	if(strtolower($dataEmpKL['workarea'])=="head office"){
																		$leave_yl = "A";
																	}
																}
															}
														}elseif(($dataRpt['day']=='2' or $dataRpt['day']=='3') && $leave_yl ==""){
															$leave_yl = $record['descr'];
														}elseif(($dataRpt['day']=='2' or $dataRpt['day']=='3') && $leave_yl !=""){
															$leave_yl = $leave_yl.",".$record['descr'];
														}
													
														//MENCARI YANG KUNING
														if($dataRpt['timeout']<>"" && $dataRpt['timein']<>"" && $dataRpt['datem']<>"" && $dataRpt['datem_out']<>""){
															$selisihawal 	= selisihjambreak3($dataRpt['timeout'],$dataRpt['timein'],$dataRpt['datem'],$dataRpt['datem_out']);
														}else{
															$selisihawal 	= selisihjambreak2($dataRpt['timeout'],$dataRpt['timein']);
														}
													
														if($selisihawal<>"00:00" && $dataRpt['timeout']!="" && $dataRpt['timein']!=""){
															// $working_yl = selisihjambreak2($selisihawal, $record['break']); 
															$working_yl = $selisihawal;
														}
														
														read_ramadhan($xd,$dataRpt['shiftid']);
														
														if(selisihjambreak2($working_yl,$hasil_akhir) != "00:00" &&  $dataRpt['timeout'] != ""){
															$vari= substr(selisihjambreak($working_yl,$hasil_akhir),0,1); 
														}
													
														if(($leave_yl=="A" || $vari=="-")){
															if($leave_yl<>"A" && $leave_yl<>""){
																
															}else{
																if($leave_yl=="A"){
																	
																}else{
																	// $sty=" style='background-color:yellow'";
																	$intY=$intY + 1;
																}
															}
														}//------------------------------
														
														$sty="";
													}else{
														$sty="style='background-color:#CCC'";
													}
													echo "<td ".$sty."  align=\"center\">".$xr."</td>";
												}										
												
												echo "<td style = \"background:#BFD3EE;\"></td>";
													
												for($iLeave=1;$iLeave<=$numLeave;$iLeave++){
													echo "<td align=\"center\">".$rArr[$empid][$rArrLeave[$iLeave]]."</td>";
													//$pdf->Cell(5, 4, $rArr[$empid][$rArrLeave[$iLeave]], '1', 0, 'C', false);					
												}	
												echo "<td align=\"center\">".$intA." </td>";
												echo "<td align=\"center\">".$intY."</td>";
												
												//TOTAL PREVIOUS LEAVE
											if(substr($datepicker_prev,5,2)<>"00"){
												// for($tgl2 = 0;$tgl2<=date("j", $diff_prev) -1;$tgl2++){
												for($tgl2 = 0;$tgl2<=$diff_prev;$tgl2++){
													$xd=date("Y-m-d", strtotime($datepicker_prev) + (86400 * $tgl2));		
													
													
													//$sql = "Select * from `tbsyskl_leave` where `empid` = '".$empid."' and `tbsyskl_leave`.`startdate` >= '".$datepicker."' and `tbsyskl_leave`.`enddate` <= '".$datepicker2."' order by `startdate`";
													$sql = "Select * from `tbsyskl_leave` where `empid` = '".$empid."' and `tbsyskl_leave`.`startdate` <= '".$xd."' and `tbsyskl_leave`.`enddate` >= '".$xd."' order by `startdate`";											
													$extQuery = sql_query($sql);

													$r = sql_fetch_array($extQuery);
													//$rArr[$r['empid']][$r['remarks']] = "";
													//$rArr[$r['empid']][$xd]="";
													
													$rArr_prev[$r['empid']][$xd]=array("lvid"=>$r['remarks'],"durasi"=>"1");
													$rArr_prev[$r['empid']][$r['remarks']]=$rArr_prev[$r['empid']][$r['remarks']] + 1;												
												}
												// for($tgl2 = 0;$tgl2<=date("j", $diff_prev) -1;$tgl2++){
												for($tgl2 = 0;$tgl2<=$diff_prev;$tgl2++){
													$xd=date("Y-m-d", strtotime($datepicker_prev) + (86400 * $tgl2));
													$xr=$rArr_prev[$empid][$xd]['lvid'];
													$during=$rArr_prev[$empid][$xd]['durasi'];
														
													if($during<>""){
														$xr_before=$xr;
														$xduring=$during;
													}
														
													if($xr_before<>"" && $xduring<>0){
														$xr=$xr_before;
														$xduring--;
													}else{
														$x_before=0;
														$xduring=0;
													}
														
													/*if($during==""){
														$xr_before="";
													}*/
														
													$sqlRpt = sql_query("Select * from `rpt_dailytsa` where `empid` = '".$empid."' and `rpt_dailytsa`.`username` = '".$keico_username."' and `datem` = '".$xd."'order by datem");
													// echo "Select * from `rpt_dailytsa` where `empid` = '".$empid."' and `rpt_dailytsa`.`username` = '".$keico_username."' and `datem` = '".$xd."'order by datem <br/>";
													
													$dataRpt = sql_fetch_array($sqlRpt);

													if($dataRpt['day']=="0"){
														if($dataRpt['timeout'] == "" || $dataRpt['timein'] == ""){
															if($xr == "") { 
																if(strtolower($dataEmp['workarea'])=="head office"){
																	$xr = "A";
																	
																	$S_hire="SElect `empid`,`hiredate` from `tbempinfa` where `empid`='$empid'";
																	$Q_hire=sql_query($S_hire);
																	$D_hire=sql_fetch_array($Q_hire);
																	$hiredate=$D_hire['hiredate'];
																	
																	if(substr($hiredate,0,7)<>substr($dataRpt['datem'],0,7)){
																		$intA_prev = $intA_prev + 1;
																	}
																	
																	
																	
																}
															}
														}
														
														//MENCARI YANG KUNING
														if($dataRpt['timeout']<>"" && $dataRpt['timein']<>"" && $dataRpt['datem']<>"" && $dataRpt['datem_out']<>""){
															$selisihawal 	= selisihjambreak3($dataRpt['timeout'],$dataRpt['timein'],$dataRpt['datem'],$dataRpt['datem_out']);
														}else{
															$selisihawal 	= selisihjambreak2($dataRpt['timeout'],$dataRpt['timein']);
														}
													
														if($selisihawal<>"00:00" && $dataRpt['timeout']!="" && $dataRpt['timein']!=""){
															// $working_yl = selisihjambreak2($selisihawal, $record['break']); 
															$working_yl = $selisihawal;
														}
													
														if(selisihjambreak2($working_yl,$hasil_akhir) != "00:00" &&  $dataRpt['timeout'] != ""){
															$vari= substr(selisihjambreak($working_yl,$hasil_akhir),0,1); 
														}
													
														if(($leave_yl=="A" || $vari=="-")){
															if($leave_yl<>"A" && $leave_yl<>""){
																
															}else{
																if($leave_yl=="A"){
																	
																}else{
																	// $sty=" style='background-color:yellow'";
																	$S_hire="SElect `empid`,`hiredate` from `tbempinfa` where `empid`='$empid'";
																	$Q_hire=sql_query($S_hire);
																	$D_hire=sql_fetch_array($Q_hire);
																	$hiredate=$D_hire['hiredate'];
																	
																	if(substr($hiredate,0,7)<>substr($dataRpt['datem'],0,7)){
																		$intY_prev=$intY_prev + 1;
																	}
																	
																}
															}
														}
														$sty="";
													}else{
														$sty="style='background-color:#CCC'";
													}
												}
												
												echo "<td style = \"background:#BFD3EE;\"></td>";
											
												for($iLeave=1;$iLeave<=$numLeave;$iLeave++){
													if(substr($datepicker,5,5)<>"01-01"){
														$total_rArr=(int)$rArr_prev[$empid][$rArrLeave[$iLeave]] + (int)$rArr[$empid][$rArrLeave[$iLeave]];
													}else{
														$total_rArr= (int)$rArr[$empid][$rArrLeave[$iLeave]];
													}
													echo "<td align=\"center\">".$total_rArr."</td>";
													//$pdf->Cell(5, 4, $rArr[$empid][$rArrLeave[$iLeave]], '1', 0, 'C', false);					
												}
												if(substr($datepicker,5,5)<>"01-01"){
													
													$total_int=(int)$intA_prev + (int)$intA;
													$total_intY=(int)$intY_prev + (int)$intY;
												}else{
													
													$total_int=(int)$intA;
													$total_intY=(int)$intY;
												}
												
												
													echo "<td align=\"center\">".$total_int."</td>";
													echo "<td align=\"center\">".$total_intY."</td>";
												
												
											}else{
												echo "<td style = \"background:#BFD3EE;\"></td>";
												
												for($iLeave=1;$iLeave<=$numLeave;$iLeave++){
													$total_rArr=(int)$rArr_prev[$empid][$rArrLeave[$iLeave]] + (int)$rArr[$empid][$rArrLeave[$iLeave]];
													echo "<td align=\"center\">0</td>";
													//$pdf->Cell(5, 4, $rArr[$empid][$rArrLeave[$iLeave]], '1', 0, 'C', false);					
												}
												$total_int=(int)$intA_prev + (int)$intA;
												echo "<td align=\"center\">0</td>";
											}
											//PREVIOUS LEAVE VALUE END
											
											$division2 = $data['division'];
										?>									
											
										</tr>
								<?php	
										//isi();
									}
						}
						?>                          
                      </table>
                      <p><br>
	<?php
		echo "<table>";
		echo "<tr>";
		echo "<td>Definisi</td>";
		echo "<td></td>";
		echo "</tr>";

			$setLeave = sql_query("Select * from `tbtleavea` order by `leaveid`");
			while($dataLeave=sql_fetch_array($setLeave)){
				echo "<tr>";
				echo "<td>".$dataLeave['leaveid']."</td>";
				echo "<td>".$dataLeave['leavename']."</td>";
				echo "</tr>";
			}	
		echo "<table>";
	?>	
  <br>
                      </p>
<?php						
							
							
							}
							$empid2 = $data['empid'];
						?>	
					</div>
					<?php 
					if(@$sExport == ""){
					?><!-- Summary Report Ends -->
						</div><br />
						</td>
						<td width="113" valign="top">
							<div id="ewRight" class="phpreportmaker">
							</div>
						</td><!-- Right slot -->
					</tr><!-- Right Container (End) -->
					<tr><!-- Bottom Container (Begin) -->
						<td colspan="3">
							<div id="ewBottom" class="phpreportmaker">
							</div>
							<br />
						</td><!-- Bottom slot  
					</tr>
				</table><!-- Bottom Container (End) --><!-- Table Container (End) -->
<?php 
} 
$conn->Close();

if (defined("EW_REPORT_DEBUG_ENABLED")){// display elapsed time
	echo ewrpt_calcElapsedTime($starttime);
}

include "report/phprptinc/footer.php"; 

function AccumulateSummary() {// Accummulate summary  
	global $smry, $cnt, $col, $val, $mn, $mx;
	$cntx = count($smry);
	for ($ix = 0; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy]++;
			if ($col[$iy]) {
				$valwrk = $val[$iy];
				if (is_null($valwrk) || !is_numeric($valwrk)) {

				} else {// skip
					$smry[$ix][$iy] += $valwrk;
					if (is_null($mn[$ix][$iy])) {
						$mn[$ix][$iy] = $valwrk;
						$mx[$ix][$iy] = $valwrk;
					} else {
						if ($mn[$ix][$iy] > $valwrk) $mn[$ix][$iy] = $valwrk;
						if ($mx[$ix][$iy] < $valwrk) $mx[$ix][$iy] = $valwrk;
					}
				}
			}
		}
	}
	$cntx = count($smry);
	
	for ($ix = 1; $ix < $cntx; $ix++) {
		$cnt[$ix][0]++;
	}
}


function ResetLevelSummary($lvl) {// Reset level summary
	global $smry, $cnt, $col, $mn, $mx, $nRecCount;

	
	$cntx = count($smry);// Clear summary values
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy] = 0;
			if ($col[$iy]) {
				$smry[$ix][$iy] = 0;
				$mn[$ix][$iy] = NULL;
				$mx[$ix][$iy] = NULL;
			}
		}
	}
	
	$cntx = count($smry);
	
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnt[$ix][0] = 0;
	}

	// Clear old values
	// Reset record count

	$nRecCount = 0;
}


function AccumulateGrandSummary() {// Accummulate grand summary
	global $cnt, $col, $val, $grandsmry, $grandmn, $grandmx;
	@$cnt[0][0]++;
	for ($iy = 1; $iy < count($grandsmry); $iy++) {
		if ($col[$iy]) {
			$valwrk = $val[$iy];
			if (is_null($valwrk) || !is_numeric($valwrk)) {

				// skip
			} else {
				$grandsmry[$iy] += $valwrk;
				if (is_null($grandmn[$iy])) {
					$grandmn[$iy] = $valwrk;
					$grandmx[$iy] = $valwrk;
				} else {
					if ($grandmn[$iy] > $valwrk) $grandmn[$iy] = $valwrk;
					if ($grandmx[$iy] < $valwrk) $grandmx[$iy] = $valwrk;
				}
			}
		}
	}
}


function GetCnt($sql) {// Get count
	global $conn;
	
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}


function GetRs($sql, $start, $grps) {// Get rs
	global $conn;
	
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);
	$rswrk = $conn->Execute($wrksql);
	return $rswrk;
}


function GetRow($opt) {// Get row values
	global $rs, $val;
	
	if (!$rs)
		return;
	if ($opt == 1) { // Get first row
		$rs->MoveFirst();
	} else { // Get next row
		$rs->MoveNext();
	}
	if (!$rs->EOF) {
		$GLOBALS['x_empid'] = $rs->fields('empid');
		$GLOBALS['x_firstname'] = $rs->fields('firstname');
		$GLOBALS['x_midname'] = $rs->fields('midname');
		$GLOBALS['x_lastname'] = $rs->fields('lastname');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('positionid');
		$GLOBALS['x_datem'] = $rs->fields('datem');
		$GLOBALS['x_datem_out'] = $rs->fields('datem_out');
		$GLOBALS['x_day'] = $rs->fields('day');
		$GLOBALS['x_shiftid'] = $rs->fields('shiftid');
		$GLOBALS['x_timein'] = $rs->fields('timein');
		$GLOBALS['x_timeout'] = $rs->fields('timeout');
		$GLOBALS['x_breakout'] = $rs->fields('breakout');
		$GLOBALS['x_breakin'] = $rs->fields('breakin');
		$GLOBALS['x_temp5'] = $rs->fields('temp5');
		$GLOBALS['x_totalworking'] = $rs->fields('totalworking');
		$GLOBALS['x_normalhour'] = $rs->fields('normalhour');
		$GLOBALS['x_late'] = $rs->fields('late');	
		$GLOBALS['x_overtime'] = $rs->fields('overtime');	
		$GLOBALS['x_hour_ot1'] = $rs->fields('hour_ot1');	
		$GLOBALS['x_hour_ot2'] = $rs->fields('hour_ot2');	
		$GLOBALS['x_hour_ot3'] = $rs->fields('hour_ot3');	
		$GLOBALS['x_hour_ot4'] = $rs->fields('hour_ot4');	
		$GLOBALS['x_totalot'] = $rs->fields('totalot');	
		$GLOBALS['x_descr'] = $rs->fields('descr');	
		$GLOBALS['x_splin'] = $rs->fields('splin');	
		$GLOBALS['x_splout'] = $rs->fields('splout');	
		//$GLOBALS['x_OV1'] = $rs->fields('OV1');
		//$GLOBALS['x_OV2'] = $rs->fields('OV2');
		//$GLOBALS['x_OV3'] = $rs->fields('OV3');
		//$GLOBALS['x_OV4'] = $rs->fields('OV4');
		
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_firstname'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_deptid'];
		$val[5] = $GLOBALS['x_titleid'];
		$val[6] = $GLOBALS['x_datem'];
		$val[7] = $GLOBALS['x_day'];
		$val[8] = $GLOBALS['x_shiftid'];
		$val[9] = $GLOBALS['x_timein'];
		$val[10] = $GLOBALS['x_timeout'];
		$val[11] = $GLOBALS['x_breakout'];
		$val[12] = $GLOBALS['x_breakin'];
		$val[13] = $GLOBALS['x_temp5'];
		$val[14] = $GLOBALS['x_totalworking'];
		$val[15] = $GLOBALS['x_normalhour'];
		$val[16] = $GLOBALS['x_late'];		
		$val[17] = $GLOBALS['x_overtime'];		
		$val[18] = $GLOBALS['x_hour_ot1'];		
		$val[19] = $GLOBALS['x_hour_ot2'];		
		$val[20] = $GLOBALS['x_hour_ot3'];		
		$val[21] = $GLOBALS['x_hour_ot4'];		
		$val[22] = $GLOBALS['x_totalot'];		
		$val[23] = $GLOBALS['x_descr'];
		$val[24] = $GLOBALS['x_datem_out'];
		//$val[25] = $GLOBALS['x_OV1'];
		//$val[26] = $GLOBALS['x_OV2'];
		//$val[27] = $GLOBALS['x_OV3'];
		//$val[28] = $GLOBALS['x_OV4'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_firstname'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_datem'] = "";
		$GLOBALS['x_day'] = "";
		$GLOBALS['x_shiftid'] = "";
		$GLOBALS['x_timein'] = "";
		$GLOBALS['x_timeout'] = "";
		$GLOBALS['x_breakout'] ="";
		$GLOBALS['x_breakin'] = "";
		$GLOBALS['x_temp5'] = "";
		$GLOBALS['x_totalworking'] = "";
		$GLOBALS['x_normalhour']="";
		$GLOBALS['x_late']="";	
		$GLOBALS['x_overtime']="";	
		$GLOBALS['x_hour_ot1']="";	
		$GLOBALS['x_hour_ot2']="";	
		$GLOBALS['x_hour_ot3']="";	
		$GLOBALS['x_hour_ot4']="";	
		$GLOBALS['x_totalot']="";
		$GLOBALS['x_descr'] = "";	
		$GLOBALS['x_datem_out']="";
		//$GLOBALS['x_OV1']="";
		//$GLOBALS['x_OV2']="";
		//$GLOBALS['x_OV3']="";
		//$GLOBALS['x_OV4']="";
	}
}


function SetUpStartGroup() {//  Set up starting group
	global $nStartGrp, $nTotalGrps, $nDisplayGrps;

	
	if ($nDisplayGrps == 0)// Exit if no groups
		return;

	
	if (@$_REQUEST[EW_REPORT_TABLE_START_GROUP] != "") {// Check for a 'start' parameter
		$nStartGrp = $_REQUEST[EW_REPORT_TABLE_START_GROUP];
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (@$_REQUEST["pageno"] != "") {
		$nPageNo = $_REQUEST["pageno"];
		if (is_numeric($nPageNo)) {
			$nStartGrp = ($nPageNo-1)*$nDisplayGrps+1;
			if ($nStartGrp <= 0) {
				$nStartGrp = 1;
			} elseif ($nStartGrp >= intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1) {
				$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1;
			}
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
		} else {
			$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];
		}
	} else {
		$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];	
	}

	
	if (!is_numeric($nStartGrp) || $nStartGrp == "") { // Avoid invalid start group counter // Check if correct start group counter
		$nStartGrp = 1; // Reset start group counter
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (intval($nStartGrp) > intval($nTotalGrps)) { // Avoid starting group > total groups
		$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to last page first group
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (($nStartGrp-1) % $nDisplayGrps <> 0) {
		$nStartGrp = intval(($nStartGrp-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to page boundary
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	}
}


function SetupPopup() {// Set up popup
	global $conn, $sFilter;

	if (count($_POST) > 0) {// Initialize popup	// Process post back form
		$sName = @$_POST["popup"]; // Get popup form name
		
		if ($sName <> "") {
			$cntValues = (is_array(@$_POST["sel_$sName"])) ? count($_POST["sel_$sName"]) : 0;
			if ($cntValues > 0) {
				$arValues = ewrpt_StripSlashes($_POST["sel_$sName"]);
				
				if (trim($arValues[0]) == ""){ // Select all
					$arValues = EW_REPORT_INIT_VALUE;
					$_SESSION["sel_$sName"] = $arValues;
					$_SESSION["rf_$sName"] = ewrpt_StripSlashes(@$_POST["rf_$sName"]);
					$_SESSION["rt_$sName"] = ewrpt_StripSlashes(@$_POST["rt_$sName"]);
					ResetPager();
				}
			}
		}
	} elseif (@$_REQUEST["cmd"] <> "") {// Get 'reset' command
		$sCmd = $_REQUEST["cmd"];
		if (strtolower($sCmd) == "reset") {
			ResetPager();
		}
	}
}// Load selection criteria to array


function ResetPager() {// Reset pager
	global $nStartGrp, $nTotalGrps;// Reset start position (reset command)
	
	$nStartGrp = 1;
	$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
}

function SetUpDisplayGrps() {// Set up number of groups displayed per page
	global $nDisplayGrps, $nStartGrp;
	
	$sWrk = @$_REQUEST[EW_REPORT_TABLE_GROUP_PER_PAGE];
	
	if ($sWrk <> "") {
		
		if (is_numeric($sWrk)) {
			$nDisplayGrps = intval($sWrk);
		} else {
			
			if (strtoupper($sWrk) == "ALL") { // display all groups
				$nDisplayGrps = -1;
			} else {
				$nDisplayGrps = 100; // Non-numeric, load default
			}
		}
		$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] = $nDisplayGrps; // Save to session
		$nStartGrp = 1;// Reset start position (reset command)
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} else {
		if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] <> "") {
			$nDisplayGrps = $_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE]; // Restore from session
		} else {
			$nDisplayGrps = 50; // Load default
		}
	}
}

function GetPopupFilter() {// Return poup filter
	$sWrk = "";
	return $sWrk;
}


//-------------------------------------------------------------------------------
// Function getSort
// - Return Sort parameters based on Sort Links clicked
// - Variables setup: Session[EW_REPORT_TABLE_SESSION_ORDER_BY], Session["sort_Table_Field"]
function getSort(){
	echo $_REQUEST['cmd'];// Check for a resetsort command
	if (strlen(@$_REQUEST["cmd"]) > 0) {
		$sCmd = @$_REQUEST["cmd"];
		if ($sCmd == "resetsort") {
			$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY] = "";
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = 1;
			$_SESSION["sort_Daily_Report_empid"] = "";
			$_SESSION["sort_Daily_Report_firstname"] = "";
			$_SESSION["sort_Daily_Report_deptid"] = "";
			$_SESSION["sort_Daily_Report_titleid"] = "";
			$_SESSION["sort_Daily_Report_datem"] = "";
			$_SESSION["sort_Daily_Report_day"] = "";
			$_SESSION["sort_Daily_Report_shiftid"] = "";
			$_SESSION["sort_Daily_Report_timein"] = "";
			$_SESSION["sort_Daily_Report_timeout"] = "";
			$_SESSION["sort_Daily_Report_breaout"] = "";
			$_SESSION["sort_Daily_Report_breakin"] = "";
			$_SESSION["sort_Daily_Report_temp5"] = "";
			$_SESSION["sort_Daily_Report_totalworking"] = "";
			$_SESSION["sort_Daily_Report_normalhour"] = "";
			$_SESSION["sort_Daily_Report_late"] = "";			
			$_SESSION["sort_Daily_Report_overtime"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot1"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot2"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot3"] = "";			
			$_SESSION["sort_Daily_Report_hour_ot4"] = "";			
			$_SESSION["sort_Daily_Report_totalot"] = "";			
			$_SESSION["sort_Daily_Report_remark"] = "";
			//$_SESSION["sort_Daily_Report_OV1"] = "";	
			//$_SESSION["sort_Daily_Report_OV2"] = "";	
			//$_SESSION["sort_Daily_Report_OV3"] = "";	
			//$_SESSION["sort_Daily_Report_OV4"] = "";	
		}
	} elseif (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY]) > 0) {// Check for an Order parameter
		$sSortSql = "";
		$sSortField = "";
		$sOrder = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY];
		if (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE]) > 0) {
			$sOrderType = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE];
		} else {
			$sOrderType = "";
		}
	}
	return @$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY];
}

function datediff($tgl1, $tgl2){
	$tgl1 = strtotime($tgl1);
	$tgl2 = strtotime($tgl2);
	$diff_secs = abs($tgl1 - $tgl2);
	$base_year = min(date("Y", $tgl1), date("Y", $tgl2));
	$diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);
	
	$jam = date("G", $diff);
	$menit = (int) date("i", $diff);
	
	$datediff = $jam.":".$menit;
	
	return $datediff;
}

function selisihjambreak2($jamawal,$jamahir){
	$variance = strtotime($jamawal) - strtotime($jamahir);
	$jamvariance = floor(($variance % 86400) /3600);
	$menitvariance= floor(($variance %3600) /60);
	$variance = strtotime($jamvariance.":".$menitvariance);
	$variance = date("H:i",$variance);
	
	$selisihjam=$variance;
	return $selisihjam;
	
}

function selisihjambreak3($jam_keluar,$jam_masuk,$datein,$dateout) { 
	
	list($h,$m,$s) = explode(":",$jam_masuk);
	list($yIn,$moIn,$dIn)=explode("-",$datein);
	$dtAwal = mktime($h,$m,$s,$moIn,$dIn,$yIn); 
	list($h,$m,$s) = explode(":",$jam_keluar); 
	list($yOut,$moOut,$dOut)=explode("-",$dateout);
	$dtAkhir = mktime($h,$m,$s,$moOut,$dOut,$yOut); 
	$dtSelisih = $dtAkhir-$dtAwal; $totalmenit=$dtSelisih/60; 
	$jam =explode(".",$totalmenit/60); 
	$sisamenit=($totalmenit/60)-$jam[0]; 
	$sisamenit2=$sisamenit*60; 
	$jml_jam=$jam[0]; 
	return sprintf("%02d",$jml_jam).":".sprintf("%02d",$sisamenit2); 
}

function selisihjambreak($jamawal,$jamahir){
	$variance = strtotime($jamawal) - strtotime($jamahir);
	if(substr($variance,0,1)=="-"){
		$min="-";
		$variance =  strtotime($jamahir) - strtotime($jamawal);
	}else{
		$min="";
	}
	$jamvariance = floor(($variance % 86400) /3600);
	$menitvariance= floor(($variance %3600) /60);
	$variance = strtotime($jamvariance.":".$menitvariance);
	$variance = date("H:i",$variance);
	
	$selisihjam=$min.$variance;
	return $selisihjam;
}


function read_ramadhan($tglskr,$shfid){
	global $datenow; global $bolramadhan;global $cutin_rmd; global $cutout_rmd; 
	global $cutbreak_rmd; global $shift_rmd; global $fromdate_rmd;global $enddate_rmd;	
	global $hasil_akhir;
	
	$bolramadhan='0';
	$cutin_rmd='0';
	$str="SELECT * FROM `tbtramadhana` where fromdate<='$tglskr' and enddate>='$tglskr'";	
	$mys=sql_query($str);
	$rd=sql_fetch_array($mys);
	$hasil_akhir="09:00";
	if ($rd){
		$bolramadhan='1';
		$fromdate_rmd=$rd['fromdate'];
		$enddate_rmd=$rd['enddate'];
		$cutin_rmd="00:".$rd['cutin'];
		$cutout_rmd="00:".$rd['cutout'];
		$cutbreak_rmd="00:".$rd['cutbreak'];
		$shift_rmd=$rd['shift'];
		
		$shift_rmd_ex=explode(",",$shift_rmd);
		for($i=0;$i<count($shift_rmd_ex);$i++){
			if($shfid==$shift_rmd_ex[$i]){
				$S="SELECT * FROM `tbtshifta` WHERE `shiftworkname`='$shift_rmd_ex[$i]' AND `shiftworktype`='work'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q);
				$tmin=$D['shiftin'];
				$tmout=$D['shiftout'];
				// echo "timein =>".$tmin."<br/>";
				// echo "cutin_rmd =>".$cutin_rmd."<br/>";
				$hasil_in=selisihjambreak2($tmin,$cutin_rmd);
				$hasil_out=selisihjambreak2($tmout,$cutout_rmd);
				$hasil_out=selisihjambreak2($hasil_out,$cutbreak_rmd);
				$hasil_akhir=selisihjambreak2($hasil_out,$hasil_in);
				// echo "awal puasa ".$rd['fromdate']." ahir ".$rd['enddate']."====> ".$tglskr."=====>".$shift_rmd."--".$hasil_akhir."--hasil in =".$hasil_in."---".$hasil_out."<br>";
				break;
			}
		}
		
		
	}
	
} 
?>
