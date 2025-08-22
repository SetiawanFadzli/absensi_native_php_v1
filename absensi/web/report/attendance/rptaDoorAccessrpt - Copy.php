	<?php 
session_start();
ob_start();

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

set_time_limit(7200);

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0

include "report/phprptinc/ewrcfg3.php"; 
include "report/phprptinc/ewmysql.php";
include "report/phprptinc/ewrfn3.php";
include "function_file/function_cookies.php"; 
require "function_file/function_connect_db_klola.php";

$myFile3 = "setting/linkLogo.dat";

if (file_exists($myFile3)){		
	
	$fh3 = @fopen($myFile3, 'r');
	$thefile3 = @fread($fh3, @filesize($myFile3));
	@fclose($fh3);
		
	if(!empty($thefile3)){
		$urlLogo = $thefile3;
	}		
}

$empid = getMyCookies("empid");

$companyid = getMyCookies("comp");
$divisionid = getMyCookies("divisionid");
$deptid = getMyCookies("deptid");
$datepicker = getMyCookies("datepicker");
$datepicker2 = getMyCookies("datepicker2");

/*if(strtolower(connectklola(1)) != "connected"){
	echo "<script>;alert('Please Check Connection to Database Klola');</script>";
	echo "Please Check Connection to Database Klola";exit;
	
}
*/

if(!empty($empid)){
   if(!empty($where))$where.=" and ";
   $where.="`tbarawdata`.`empid` ='".$empid."'";	
   // $whereKL.=" `tbsyskl_emp`.`empid` ='".$empid."'";	
   $whereKL.=" `tbempinfa`.`empid` ='".$empid."'";	
}		

if(!empty($divisionid)){
   if(!empty($whereKL))$whereKL.=" and ";
   // $whereKL.=" `tbsyskl_emp`.`division` ='".$divisionid."'";	
   $whereKL.=" `tbsyskl_emp`.`divisionid` ='".$divisionid."'";	
}
if($whereKL!=""){
	$whereKL = " where ".$whereKL;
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
// $EW_REPORT_TABLE_SQL_SELECT = "Select * from `tbsyskl_emp` ".$whereKL."";
$EW_REPORT_TABLE_SQL_SELECT = "Select * from `tbempinfa` ".$whereKL."";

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

if ($sExport == "excel"){	
	header('Content-Type: application/vnd.ms-excel');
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


$companyids=explode(",",getMyCookies("companyselect_".getMyCookies('keico_username')));
$idcomp = $companyids[0];

$query="SELECT `imagedir`, `imgWidth`, `imgHeight`, `imgBorder`, `imgTop2`, `imgLeft2` FROM 
		`tbtcompanya` WHERE `companyid` = '$idcomp'"; 
//echo $query;exit;
$result=sql_query($query);
$r=sql_fetch_array($result);

$compimg=$r["imagedir"];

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

$nTotalGrps = GetCnt($sSql);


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
	<a href="<?php echo $uri;?>?menu=rptadooraccessrpt.php&export=excel&getreport=<?php echo $_GET['getreport']?>&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">Export to Excel</a>&nbsp;&nbsp;
	<?php
		if($_GET['rollback']==1){
	?>
			&nbsp;&nbsp;&nbsp;&nbsp;<button><a href="<?php echo $uri;?>?menu=rptadooraccessrpt.php&fix=fix_report&datepicker=<?php echo $_GET['datepicker']?>&datepicker2=<?php echo $_GET['datepicker2']?>&empid=<?php echo $_GET['empid']?>&chkpresent=<?php echo $_GET['chkpresent']?>&chknotworking=<?php echo $_GET['chknotworking']?>&chkabsent=<?php echo $_GET['chkabsent']?>&chkleave=<?php echo $_GET['chkleave']?>">Save To Fix Report</a></button>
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
			<td width="902" valign="top" class="ewPadding">
				<div id="ewCenter" class="phpreportmaker"><!-- Left Container (End) --><!-- Center Container - Report (Begin) -->
				<!-- center slot -->
<?php 
}
?>
					<div id="report_summary"><!-- summary report starts -->
												<?php
												$selDaily = sql_query($sSql);
												while($dataEmp = sql_fetch_array($selDaily)){
												

													$empid = $dataEmp['empid'];
													$sql3 = sql_query("Select * from `tbarawdata` where `empid` = '".$empid."' and `tbarawdata`.`datet` BETWEEN '".$datepicker."' and '".$datepicker2."' order by `datet`, `time`");
													$num = sql_num_rows($sql3);

													$name=$dataEmp['fullname'];
													if($num > 0){
												
												?>
												<table border = "0">
													<tr>
														<td>E. ID</td>

														<td>&nbsp;<?php echo $empid;?></td>
														<td rowspan = "5" width = "250">
														</td>
														<td rowspan = "5">
														</td>

														<td rowspan = "5">
														<?php
															if (@$sExport == ""){
														?>
														<img src="<?php echo $compimg; ?>" alt="Company Logo" style="width:150px; float:right;" />
														<?php
														}
														?>
														<table>
															<tr>
																<td>
														<?php
															if (@$sExport <> ""){
															?>
															<img src="<?php echo $urlLogo;?>" alt="Company Logo" style="" />
															<?php } ?>														
																</td>
															</tr>
														</table>														
														</td>
														
													</tr>
													<tr>
														<td>Name</td>
														
														<td>&nbsp;<?php echo $name;?></td>
													</tr>
													<tr>
														<td>Position Title</td>
														
														<td>&nbsp;<?php echo $dataEmp['title'];?></td>
													</tr>
													<tr>
														<td>Level</td>
														
														<td>&nbsp;<?php echo $dataEmp['spvlevel'];?></td>
													</tr>
													<tr>
														<td>Division</td>

														<td>&nbsp;<?php echo $dataEmp['division'];?></td>
													</tr>
												</table>

<br>												
						<table width="600" cellspacing="0" class="ewGrid">
							<tr>
								<td width="1401" class="ewGridContent">
									<div class="ewGridMiddlePanel"><!-- Report Grid (Begin) -->

										<table class="ewTable ewTableSeparate" cellspacing="0">
															<?php 
															if (@$sExport <> ""){
															?>
																<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
																	Date
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Date</td>
																		</tr>
																	</table>
																</td>
															<?php
															} //
															 
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
																	In / Out
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>In / Out</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															
															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
																	Time
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Time</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 															
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
																	Variance IN
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Variance IN</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 
															if (@$sExport <> "") {
															?>
																<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
																	Variance OUT
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Variance OUT</td>
																		</tr>
																	</table>
																</td>
															<?php 
															} 															
															if (@$sExport <> "") { 
															?>
																<td valign="bottom" class="ewTableHeader" style = "background-color:#ACB5FD; border:1px solid #000;">
																	Mode
																</td>
															<?php 
															} else {
															?>
																<td class="ewTableHeader">
																	<table cellspacing="0" class="ewTableHeaderBtn">
																		<tr>
																			<td>Mode</td>
																		</tr>
																	</table>
																</td>
															<?php
															}
															?>
														</tr>
													</thead>
													<tbody>

													
													<?php
													
														$sql = sql_query("Select * from `tbarawdata` where `empid` = '".$empid."' and `tbarawdata`.`datet` BETWEEN '".$datepicker."' and '".$datepicker2."' order by `datet`, `time`");
														//echo $sql."<br>";exit;
														
														if($empid2 <> $empid){
															$jamvarian="";
															$tglvarian="";
															$varian = "";
															$no = 0;								
															$tglvarian1 = "";
															$ARRDATE[] = "";
															$ARRTIME[] = "";
															$ARRFK[] = "";
															$ARRMODE[] = "";
															
														}	

														$tglvarian='';
														$indexstatus=0;
														while($record = sql_fetch_array($sql)){
															$no++;
															$ARRDATE[$no] = $record['datet'];
															
															$ARRTIME[$no] = $record['time'];
															$ARRFK[$no] = $record['fk'];
															$ARRMODE[$no] = $record['mode'];
														}
														
														for($inARR=1;$inARR<=$no;$inARR++){
														
															//echo $ARRDATE[$inARR]." TIME = ".$ARRTIME[$inARR]." FK = ".$ARRFK[$inARR]." MODE = ".$ARRMODE[$inARR]."<br>";
															

															
															//while($record = sql_fetch_array($sql)){		
																//$no++;
																
																if($ARRFK[$inARR]==0){
																	$fk = "IN";
																}elseif($ARRFK[$inARR]==30){
																	$fk = "OUT";
																}		
																
																if($tglvarian <> $ARRDATE[$inARR]){															
																	$jamvarian="";
																	$tglvarian="";
																	$varian = "";
																	//$no = 0;								
																	$tglvarian1 = "";
																}																
															
																if($ARRMODE[$inARR]==0){
																	$mode = "by CD 2";
																}elseif($ARRMODE[$inARR]==1){
																	$mode = "by ID";
																}elseif($ARRMODE[$inARR]==2){
																	$mode = "by CD";
																}elseif($ARRMODE[$inARR]==3){
																	$mode = "by ID&CD";
																}elseif($ARRMODE[$inARR]==4){
																	$mode = "by FP";
																}elseif($ARRMODE[$inARR]==5){
																	$mode = "by ID&FP";
																}elseif($ARRMODE[$inARR]==6){
																	$mode = "by CD&FP";
																}elseif($ARRMODE[$inARR]==7){
																	$mode = "by ID&CD&FP";
																}elseif($ARRMODE[$inARR]==9){
																	$mode = "AP/By CD 2";
																}
																
																$recordtime = date("H:i",mktime(substr($ARRTIME[$inARR],0,2), substr($ARRTIME[$inARR],3,2),substr($ARRTIME[$inARR],6,2)));
																
																//echo "data ".$ARRDATE[$inARR]." jam ".$ARRTIME[$inARR]." fk ".$ARRFK[$inARR]."<br>";
																$varian="";		
																if(($tglvarian == $ARRDATE[$inARR])){
									
																//echo $tglvarian." <> ".$ARRDATE[$inARR]."<Br>";
																
																	if($jamvarian <> "" && $tglvarian <> ""){// && $recordtime == "13:16"){
																	
																		//echo $ARRFK[$inARR]." <> ".$ARRFK[$inARR + 1]."<Br>";
																		//if ($fkvarian<>$ARRFK[$inARR]){
																		if ($ARRFK[$inARR] <> $ARRFK[$inARR + 1] or $ARRDATE[$inARR] <> $ARRDATE[$inARR + 1] ){
																		
																			if ($indexstatus>=1){
																				//echo "index ".$indexstatus."<br>";
																				if ($tglvarian1<>''){							
																					list($tglv,$jamv)=explode("==>",$tglvarian1);							
																					$varian =  datediff($ARRDATE[$inARR]." ".$recordtime,$tglv." ".$jamv);							
																					//echo "236 tglvarian1 ".$tglvarian1." hasil ".$varian."<br><br>";
																				}else{
																					$varian =  datediff($ARRDATE[$inARR]." ".$recordtime,$tglvarian." ".$jamvarian);
																					//echo "239 varian hasil ".$varian."<br><br>";
																				}
																				
																			}else{
																				
																				if ($tglvarian1<>''){							
																					list($tglv,$jamv)=explode("==>",$tglvarian1);							
																					$varian =  datediff($ARRDATE[$inARR]." ".$recordtime,$tglv." ".$jamv);
																					
																					//echo "246 tglvarian1 ".$tglvarian1." hasil ".$varian."<br><br>";
																				}else{
																					$varian =  datediff($ARRDATE[$inARR]." ".$recordtime,$tglvarian." ".$jamvarian);
																					
																					//echo $ARRDATE[$inARR]." ".$ARRTIME[$inARR]." - ".$tglvarian." ".$jamvarian;
																					//echo "249 varian hasil ".$varian."<br><br>";
																				}																			
																			}
																			$tglvarian1=$ARRDATE[$inARR]."==>".$recordtime;//simpan sebagai data terakhir
																			$indexstatus=0;
																		}else{
																			$indexstatus++;//jika kondisi terusan in atau out
																			//echo "index ".$indexstatus." KONDISI SAMA ".$r['datet']." jam ".$r['time']." fk ".$r['fk']."<br>";
																		}
																		
																		if($varian=="0:0"){
																			$varian=="";
																		}
																		
																	}else{
																		$varian = "";
																	}
																}else{
																	$varian = "";
																}

																list($jam,$menit,$detik)=explode(":",$recordtime);
																if (@$sExport <> "") { 
																	$border2 = "border:1px solid #000;";
																}
													?>

														<tr>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $ARRDATE[$inARR]; ?>
															</td>															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $fk; ?>
															</td>
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>">
																<?php echo $jam.":".$menit; ?>
															</td>
															
															
															<?php
															if(strtolower($fk)=="out"){
															?>
																<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																	<?php echo $varian; ?>
																</td>
																<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">																
																</td>
															<?php
															}else{
															?>
																<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																	
																</td>
																<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																	<?php echo $varian; ?>
																</td>
															
															<?php
															}
															?>
															
															
															<td<?php echo $sItemRowClass; ?> style="<?php echo $color2 . $border2.' '.$color;?>" align="center">
																<?php echo $mode; ?>
															</td>
														</tr>
														<?php
														
														AccumulateSummary();// Accumulate page summary

														GetRow(2);// Get next record
														
														$nGrpCount++;
														
														$jamvarian = $recordtime;
														$tglvarian = $ARRDATE[$inARR];
														$fkvarian=$ARRFK[$inARR];
													}//end while
													
													?>	
													</tbody>
												<tfoot>
											</tfoot>
										</table>
										</div>
								</td>
							</tr>
						</table>
						<br>
						<?php
						}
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
?>
