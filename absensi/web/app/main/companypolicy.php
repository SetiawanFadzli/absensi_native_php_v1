<?php
	$policy=0;    
	$output="";
	
	$cekttlTHR=0;	
	$query="select DISTINCT(`thrgrp`), `datepay` from `tbpaythra`";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$date_periode=$r['datepay'];
		$date_now=date("Y-m-d");
		
		$dtl=substr($date_periode, 8, 2);
		$mtl=substr($date_periode, 5, 2);
		$ytl=substr($date_periode, 0, 4);
		
		$dfr=substr($date_now, 8, 2);
		$mfr=substr($date_now, 5, 2);
		$yfr=substr($date_now, 0, 4);
		
		$datefr=mktime(0 ,0, 0, $mfr, $dfr, $yfr);
		$datetl=mktime(0, 0, 0, $mtl, $dtl, $ytl);
		
		$range_date=floor(($datetl - $datefr) / 86400);
	
		if ($range_date > 0 && $range_date <= 14){
			$announcement=1;
			
			if ($cekttlTHR == 0){
				$output.=" <input type='image' name='imageField' id='imageField' src='{$BACKDIR}images/warning.gif' width='13' /> &nbsp;
						  THR Payment : <br />";
				
				$cekttlTHR=1;
			}
			
			$output.="<div style=\"text-align:left; padding-left:22px;\">
						<div style=\"float:left;\">" .
							$range_date . " more days for group " . $r['thrgrp'] . "<br />
							(<span style=\"color:#00F;\">Posted By <u>System</u></span>)
						</div>
					  </div>
					  
					  <div style=\"clear:both; height:10px;\"></div>";
		}
	}
								
	$query="select `policyno`, `policyname`, `content`, `about`, `username` from `tbtcomppolicya` where 
			`datefr` <= '$now' and `datetl` >= '$now' and `company` like '%$companyids%' order by `policyno`";
	$mysql=sql_query($query);								
	while($r=sql_fetch_array($mysql)){		
		if(strtolower($policy)!=strtolower($r['policyname'])){
			$output.=" <input type='image' name='imageField' id='imageField' src='{$BACKDIR}images/warning.gif' width='13' /> &nbsp;" . 
					  $r['content'] . " : <br />";
			
			$announcement=1;
		}
				
		$output.="<div style=\"text-align:left; padding-left:22px;\">
					<div style=\"float:left;\"> " . 
						$r["about"] . "<br /> 
						(<span style=\"color:#00F;\">Posted By <u>" . $r["username"] . "</u></span>)
					</div>
				  </div>
				  
				  <div style=\"clear:both; height:10px;\"></div>";		
			
		$policy=1;
	}
	
	if ($policy == 1){
		$output.="<br />";
	}
                                
	if($output != ""){
		if(getMyCookies("via") == "mobile")
			$wd="";
		else
			$wd=" style=\"width:470px; margin-top:-7px;\"";
?>

<div class="dragbox" id="item6"<?php echo $wd; ?>>
    <?php 
    	if(getMyCookies("via") == "mobile"){
    ?> 
    <div class="policy-ico h2">Company Policy</div>
    <div style="max-height: 100px; padding-right: 10px; width: 100%; overflow-x: hidden; overflow-y: auto;">
    <?php
		echo $output;
	?>
	</div>
    <?php
    	} else {
    ?>
    <h2 style='color:#fff; text-align:center'>Company Policy</h2>	
	<div class='dragbox-content'>
		<div style="min-height:100px; height:100px; width: 100%; overflow:auto">
        
			<?php
				echo $output;
			?>
		</div>
	</div>
    <?php 
    	}
    ?>
</div>

<?php
	}
?>