<?php
	include "function_file/function_cookies.php";
	include "function_file/function_setsearch.php";
	include "function_file/function_CekAccess.php";
	$start=getMyCookies("time_start");
	
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
    $DB=$data[4];
	// echo "masuk2"."<br/>";
    // sql_connect($nama_server, $nama_user, $passmy, $DB);
	// echo "masuk3"."<br/>";
	$username=getMyCookies("keico_username");
	$company=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	// echo $company."<br/>";
	
	$empid=$_GET['empid'];
	
	
	$deptid=str_replace("*","",$_GET['deptid']);
	$titleid=str_replace("*","",$_GET['titleid']);
	$shifts=str_replace("*","",$_GET['shifts']);
	$companyids=$_GET["companyid"];
	// $company=explode(',',$companyids);
	$divisionid=str_replace("*","",$_GET['divisionid']);
	
	

	$tgl=getMyCookies("year_graphics");
	$month=getMyCookies("month_graphics")+0;
	$month++;
	$n=0;
	
	// echo " daily: ".$empid." ".$companyids." ".$divisionid." ".$deptid." ".$titleid."<br/>";
	if ($deptid==""){
		
		if(strtolower($username) !='everyone'){
			// $company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$username);
			// $divisionid=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$username);
			// $deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$username);	
		}
		
		$search=searchData2($empid, $companyids, $divisionid, $deptid, $titleid);
		
	}else{
		$search=searchData($empid, $companyids, $divisionid, $deptid, $titleid);
	}
	

	// echo "asd ".$search;
	// exit;
	
	$query = "SELECT count(`empid`) as `ttlemp` FROM `tbempinfa`";				
	$execute=sql_query($query);
	$row=sql_fetch_array($execute);
	$ttlemp_=$row['ttlemp'];//jumlah employee	
	
	$where="";
	
	
	if($divisionid!=""){
		$where.=" AND `branchfrid`='$divisionid'";
	}
	
	if($deptid!=""){
		LIST($deptid,$deptname)=explode(",",$deptid);
		$where.=" AND `deptid`='$deptid'";
	}
	
	$query="select `deptid`, `deptname` from `tbtdepta` where `companyid`='$company' ".$where;
	
	// echo $query;
	
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$n++;
		$dept[$n]=$r['deptid'];
		$deptname[$n]=$r['deptid'] . " (" . $r['deptname'] . ")";

		// $query = "SELECT sum(`masuk`) as `total` FROM `rep_sum_daily` where `username`='$username' and `deptid`='".$r['deptname']."'";
		// $query2 = "SELECT sum(CONVERT(INT, [masuk])) as [total] FROM [rep_sum_daily] where [username]='$username' and [deptid]='".$r['deptname']."'";
		$query = "SELECT sum(`masuk`) as `total` FROM `rep_sum_daily` where  `deptid`='".$r['deptname']."'";
		$query2 = "SELECT sum(CONVERT(INT, [masuk])) as [total] FROM [rep_sum_daily] where  [deptid]='".$r['deptname']."'";
		
		// echo $query."<br/>";
		
		
		$execute=sql_query($query, $query2);
		$row=sql_fetch_array($execute);
		$ttl[$n]=floatval($row['total']);//jumlah masuk perdepartment	
		
		$query = "SELECT count(`empid`) as `ttlemp` FROM `rep_sum_daily` where `username`='$username' and `deptid`='".$r['deptname']."'";
		$execute=sql_query($query);
		$row=sql_fetch_array($execute);
		$ttlemp[$n]=$row['ttlemp'];//jumlah employee	
		
		$query = "SELECT * from `tbtstandardworka` where `companyid` = ";
		$query .= "'$company' and `yearfr`='$tgl'";		
		
		$execute=sql_query($query);
		$row=sql_fetch_array($execute);
		$ttlstdwork=intval($row[$month]);
		$ttlwork=intval($row[$month]) * $ttlemp[$n];
		
		if ($ttlwork==0 || intval($ttl)==0){
			$value[$n]=0;
		}else{
			$value[$n]=(intval($ttl[$n]) * 100) / $ttlwork;
		}			
	}
	
	$cek=0;
	for ($i=1;$i<=$n;$i++){			
		if ($value[$i]>0 || $value2[$i]>0 || $value3[$i]>0)$cek=1;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Present</title>
<?php echo $grabber; ?>
</head>

<body>
<p class='title_top_content'>Present (Graphic)</p>
<?php
if ($cek==0){
    echo "<p style='padding-left:15px'><b>Data Record's Null for all department.</b></p>";
}else{
    ?>
    <center>
    <?php
    $month=substr($_GET["startdate"],5,2)+0;
    echo "<span style='font-size:14px;font-weight:bold;'>".date("d M Y", strtotime($_GET["startdate"]))." &nbsp;&nbsp;&nbsp;&nbsp; To &nbsp;&nbsp;&nbsp;&nbsp; ".date("d M Y", strtotime($_GET["enddate"]))."</span><br />";
    ?>
    <span id="myChart1Container">Loading FusionCharts!</span>

    <script type="text/javascript">
        $('#myChart1Container').insertFusionCharts({
            swfPath: "Charts/",
            id: "chart1",
            width: "900",
            height: "400",
            type: "Column3D",
            data: "graphic/attendance/viewgraphpresenta.php?valmonth=<?php echo $month;?>&companyid=<?php echo $company;?>",
            dataFormat: "URIData"
        });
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
    </script>

    <?php
    if(empty($empid)){
        ?>
        <table width="500" height="100" border="1" style="border-collapse:collapse; border-color: #ccc;">
            <tr>
                <td class="fieldname" width="10">No</td>
                <td class="fieldname">Department</td>
                <td class="fieldname">Emp. Of Dept</td>
                <td class="fieldname">Present</td>
            </tr>
            <?php
            for ($i=1;$i<=$n;$i++){
                if ($dept[$i]<>"NULL"){	$total+=intval($ttl[$i]);}
                echo "<tr>";
                if (($i==$n) && ($dept[$i]=="NULL")){
                    echo "<td class=\"fieldvalue\">$i</td>
						<td class=\"fieldvalue\">$deptname[$i]</td>
						<td class=\"fieldvalue\">$ttlemp[$i]</td>
						<td class=\"fieldvalue\"><a href=\"javascript:Popup('attendance_graphic.php?menu=viewgraphlistmanpower.php&data=$dept[$i]')\">$ttl[$i]</a></td>";
                }else{
                    echo "<td class=\"fieldvalue\">$i</td>
					<td class=\"fieldvalue\">$deptname[$i]</td>
					<td class=\"fieldvalue\">$ttlemp[$i]</td>
					<td class=\"fieldvalue\"><a class=\"iframe\" href=\"attendance_graphic.php?menu=viewgraphlistmanpower.php&data=$dept[$i]\">$ttl[$i]</a></td>";
                }

                echo"</tr>";
                if ($i==$n){
                    echo "<tr>
					<td colspan=\"3\" class=\"fieldvalue\">Total Department</td>
					<td class=\"fieldvalue\">$n</td>
				</tr>";
                    echo "<tr>
					<td colspan=\"3\" class=\"fieldvalue\">Standard Working</td>
					<td class=\"fieldvalue\">$ttlstdwork</td>
				</tr>";
                    echo "<tr>
					<td colspan=\"3\" class=\"fieldvalue\">Total Employee</td>
					<td class=\"fieldvalue\">$ttlemp_</td>
				</tr>";
                }
            }
            ?>
        </table>
        </center>
    <?php
    }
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