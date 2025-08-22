<?php
	//announcement  
	
	$announcement=0;   
	$Companyc= getMyCookies("companyselect_".getMyCookies('keico_username'));
	$usernamePublish=$keico_username;										
	if($usernamePublish=="everyone"):										
		$usernamePublish="all_employee";
	elseif($usernamePublish != "guest" || $usernamePublish != "everyone"):
		$usernamePublish="admin";
	endif;

	$query="select `divisionid`,`publish_to`, `announcement`, `subject`, 
			`username` from `tbtannouncementa` where `datefr` 
			<= '$now' and `datetl` >= '$now' and `company`='$Companyc' 
			order by `announcementno` desc";
			
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		if((trim($r['divisionid']) == "")||($r['divisionid'] == $divisionid2)){
		
			$publishTo="^_^" . $r['publish_to'];										
			$ex_publishTo=array();
			$ex_publishTo=explode("^_^", $publishTo);		
			$publish=array_search($usernamePublish, $ex_publishTo);
				
			if($publish>0){
				if(strtolower($announcement)!=strtolower($r['announcement'])){
				
					$messageann.="&nbsp;<input type='image' name='imageField' ";
					$messageann.="id='imageField' src='images/warning.gif' />";
					$messageann.="&nbsp;&nbsp;".$r['announcement']." : <br />";
					$count_message++;
					
					$announcement=$r['announcement'];
				}											
				
				$messageann.="<div style=\"text-align:left; padding-left:20px;\">";
				$messageann.="<div style=\"float:left; width:20px;\">&loz;</div>";
				$messageann.="<div style=\"float:left; width:270px; \">".$r["subject"];
				$messageann.=" (<span style=\"color:#00F;\">Posted By <u>";
				$messageann.=$r["username"]."</u></span>)</div></div><div ";
				$messageann.="style=\"clear:both; height:10px;\"></div>";
				
				$announcement=1;
				$class_column="column";
			}
		}
	}
	
	//Award
	$tid=getMyCookies("keico_empid");
	$now=date("Y-m-d");
	$s="SELECT * FROM `tbempaward` WHERE (`empid`='$tid') AND (`tgl`='$now') AND (`approved`='c')";
	$q=sql_query($s);
	$link="notification.php?menu=ntfawarda.php&notife=notife";
	while($d=sql_fetch_array($q)){
		$link="notification.php?menu=ntfawarda.php&notife=notife&id=".$d['empid'];
		$messageann.="<div style=\"text-align:left; padding-left:20px;\">";
		$messageann.="<div style=\"float:left; width:20px;\">&loz;</div>";
		$messageann.="<div style=\"float:left; width:270px; \"> You Get Award from : ".$d['namapemberi'];
		$messageann.="<a class='iframe' href='".$link."'><span style=\"color:#00F;\"> View";
		$messageann.="</span></a></div></div><div ";
		$messageann.="style=\"clear:both; height:10px;\"></div>";
		
		$announcement=1;
	}
	
	
	$cekttlTHR=0;	
	$query="select DISTINCT(`thrgrp`), `datepay` from `tbpaythra`";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$date_periode=$r['datepay'];
		$date_now=date("Y-m-d");
		$dtl=substr($date_periode,8,2);
		$mtl=substr($date_periode,5,2);
		$ytl=substr($date_periode,0,4);
		$dfr=substr($date_now,8,2);
		$mfr=substr($date_now,5,2);
		$yfr=substr($date_now,0,4);
		$datefr=mktime(0,0,0, $mfr, $dfr, $yfr);
		$datetl=mktime(0,0,0, $mtl, $dtl, $ytl);
		$range_date=floor(($datetl - $datefr) / 86400);
	
		if($range_date == 0){
			$announcement=1;
			
			if ($cekttlTHR==0){
				$messageann.="&nbsp;-&nbsp;&nbsp; THR Payment : <br />";
				$cekttlTHR=1;
			}
			
			$messageann.="&nbsp;<input type='image' name='imageField' ";
			$messageann.="id='imageField' src='images/warning.gif' />";
			$messageann.="&nbsp;&nbsp; Now for group ";
			$messageann.=$r['thrgrp']."<div style=\"clear:both; height:10px;\">";
			$messageann.="</div>";
			//$count_message++;
			$class_column="column";
		}
	}//Pemfilteran tanggal THR untuk Notifikasi
	
	if ($cekttlTHR==1){
		$messageann.="<br />";
	}
	
	$cekttlBNS=0;
	$query="select DISTINCT(`bonusgrp`), `datepay` from `tbpaybonusa`";
	$mysql=sql_query($query);									
	while($r=sql_fetch_array($mysql)){
		$date_periode=$r['datepay'];
		$date_now=date("Y-m-d");
		$dtl=substr($date_periode,8,2);
		$mtl=substr($date_periode,5,2);
		$ytl=substr($date_periode,0,4);
		$dfr=substr($date_now,8,2);
		$mfr=substr($date_now,5,2);
		$yfr=substr($date_now,0,4);
		$datefr=mktime(0,0,0, $mfr, $dfr, $yfr);
		$datetl=mktime(0,0,0, $mtl, $dtl, $ytl);
		$range_date=floor(($datetl - $datefr) / 86400);
	
		if ($range_date > 0 && $range_date <= 14){
			$announcement=1;
			
			if ($cekttlBNS==0){
				$messageann.="&nbsp;<input type='image' name='imageField' ";
				$messageann.="id='imageField' src='images/warning.gif' />";
				$messageann.="&nbsp;&nbsp; Bonus Payment : <br />";
				$cekttlBNS=1;
			
			}
			
			$messageann.="&nbsp;<input type='image' name='imageField' ";
			$messageann.="id='imageField' src='images/warning.gif' />";
			$messageann.="&nbsp;&nbsp; ".$range_date." more days for group ";
			$messageann.=$r['bonusgrp']."<div style=\"clear:both; height:10px;\">";
			$messageann.="</div>";
			$count_message++;
			$class_column="column";
		}else if($range_date==0){
			$announcement=1;
			
			if ($cekttlBNS==0){
				$messageann.="&nbsp;-&nbsp;&nbsp; Bonus Payment : <br />";
				$cekttlBNS=1;
			}
			
			$messageann.="&nbsp;<input type='image' name='imageField' ";
			$messageann.="id='imageField' src='images/warning.gif' />";
			$messageann.="&nbsp;&nbsp; Now for group ";
			$messageann.=$r['bonusgrp']."<div style=\"clear:both; height:10px;\">";
			$messageann.="</div>";
			$count_message++;
			$class_column="column";
		}
	}//Pemfilteran tanggal Bonus untuk Notifikasi
	
	if ($cekttlBNS == 1){
		$messageann.="<br />";
	}//Contract
	
	if($messageann != ""){
?>
                    
<div class='dragbox' id='item5' style="width:350px">
    <h2 style='color:#FFF; text-align:center'><?php echo $count_message?>&nbsp;Announcements</h2>
    <div class='dragbox-content'>
        <div style="min-height:100px; height:100px; overflow:auto">
            <?php echo $messageann;?>
        </div>
        <div style="clear:both;"></div>
    </div>
</div>
					
<?php
	}