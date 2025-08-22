<?php
	// Set information user
	if(strtolower($keico_username) != "admin"){
		$query="select `empid`, `fullname`, `grpcompaccessa` from `tbsecusernamea` where 
				`username`='$keico_username'";
		$mys=sql_query($query);
		$r=sql_fetch_array($mys);
		$empid=($r['empid']==""?trim(getMyCookies("keico_empid")):trim($r['empid']));
		$accessgroup=strtolower($r["grpcompaccessa"]);						
			
		if($empid == "" && $accessgroup == "admin"):
			$name=$r["fullname"];
			$companyname="-- All Branch Of Company --";
			$divisionname="-- All Branch Of Division --";
			$deptname="-- All Branch Of Department --";
			$titlename="-- All Branch Of Title --";
		else:
			$query="select `firstname`, `midname`, `lastname`, `companyid`, `divisionid`, `deptid`, `titleid`, 
					`positionid`, `hiredate`, `email` from `tbempinfa` where `empid`='$empid'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$name=$r['firstname']." ".$r['midname']." ".$r['lastname'];
			list($companyid, $companyname)=explode(",",$r['companyid']);
			list($divisionid, $divisionname)=explode(",",$r['divisionid']);
			list($deptid, $deptname)=explode(",",$r['deptid']);
			list($titleid, $titlename)=explode(",",$r['titleid']);
			list($positionid, $positionname)=explode(",",$r['positionid']);
			$hiredate = $r['hiredate'];
			$email=$r['email'];
		endif;
	} else {
		$empid="";
		$accessgroup="admin";
		$name="System Administrator";
		$companyname="-- All Branch Of Company --";
		$divisionname="-- All Branch Of Division --";
		$deptname="-- All Branch Of Department --";
		$titlename="-- All Branch Of Title --";
	}		
	
	$applicant_id=explode("guest", getMyCookies('keico_name'));
	$applicant=trim($applicant_id[1]);
	$s="SELECT `empid`, `company_dest`, `firstname`, `midname`, `lastname` from `tbrctpersinfa` WHERE 
		`empid`='$applicant'";
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	if($d){
		$firstname=$d['firstname'];
		$midname=$d['midname'];
		$lastname=$d['lastname'];
		$applicant_name=$firstname ." ".$midname ." ".$lastname;
		$user="Applicant";
		$name=$applicant_name;
		$companyname=$d['company_dest'];
	}else{
		$user=getMyCookies('keico_username');
	}
	
	$link="function_file/function_setimage.php?action=employee&id={$empid}";
	
	$style="border:1px solid #000; padding:2px;";
	
	$information="
				<br>
				<div style='width: 50px; height: 125px; position: absolute; top: 30px; left: 475px; '>
					<img src='" . $link . "' width='140' style='" . $style . "' height='130' longdesc='image/default.jpg' />
				</div>
				<div style='font-size:12px;'> 
					<div style='width: 135px; float: left; '>Username</div>
					<div style='width: 10px; float: left;'>:</div>
					<div style='float: left;'>".$user."</div>
					<div style='clear:both'></div>
				</div>
				<div style='font-size:12px; margin-top: 5px;'> 
					<div style='width: 135px; float: left;'>Name</div>
					<div style='width: 10px; float: left;'>:</div>
					<div style='float: left;'>".$name."</div>
					<div style='clear:both'></div>
				</div>
				<div style='font-size:12px; margin-top: 5px;'> 
					<div style='width: 135px; float: left;'>Company Name</div>
					<div style='width: 10px; float: left;'>:</div>
					<div style='float: left;'>".$companyname."</div>
					<div style='clear:both'></div>
				</div>";
	
	if($user != "Applicant"){
		$information.="
				<div style='font-size:12px; margin-top: 5px;'> 
					<div style='width: 135px; float: left;'>Division</div>
					<div style='width: 10px; float: left;'>:</div>
					<div style='float: left;'>".$divisionname."</div>
					<div style='clear:both'></div>
				</div>
				<div style='font-size:12px; margin-top: 5px;'> 
					<div style='width: 135px; float: left;'>Department</div>
					<div style='width: 10px; float: left;'>:</div>
					<div style='float: left;'>".$deptname."</div>
					<div style='clear:both'></div>
				</div>
				<div style='font-size:12px; margin-top: 5px;'> 
					<div style='width: 135px; float: left;'>Title</div>
					<div style='width: 10px; float: left;'>:</div>
					<div style='float: left;'>".$titlename."</div>
					<div style='clear:both'></div>
				</div>
				<div style='font-size:12px; margin-top: 5px;'> 
					<div style='width: 135px; float: left;'>Last Login</div>
					<div style='width: 10px; float: left;'>:</div>
					<div style='float: left;'>".getMyCookies("lastlogin")."</div>
					<div style='clear:both'></div>
				</div>";
	}
	
	// Set visi & misi	
	$query="SELECT `visi`, `misi` FROM `tbtvisimisia` where `companyid`='{$comp_select}'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$need=array("<ul>", "</ul>", "<ol>");
	$replace=array("<ol style=\"margin-left: 35px; width: 86%;\">", "</ol>", 
				   "<ol style=\"margin-left: 35px; width: 86%;\">");
	$visi=str_replace($need, $replace, $r["visi"]);
	$misi=str_replace($need, $replace, $r["misi"]);
		
	if($keico_username != "guest"){
		$style="max-width:400px; height:500px; float:left; margin-top:5px; margin-left:20px; overflow:hidden;";
	}else{
		$style="max-width:400px; height:500px; float:left; margin-top:5px; margin-left:10px; overflow:hidden;";
	}
?>

<div style="<?php echo $style; ?>">
	<div style="background-color:#116B8D; font-size:12px; color:#fff; padding:5px;">
		<?php
			$label_company=explode(",", $companyids);
		?>
		<strong>Vision and Mission <?php echo $label_company[1];?></strong>
	</div>
	
	<div class="quake-slider" style="width:390px;">
		<div class="quake-slider-images">
			<a target="_blank" href="">
				<img src="images/info.jpg"  width="1px"/>
			</a>
			<a target="_blank" href="">
				<img src="images/Info2.jpg"  width="1px"/>
			</a>
			<a target="_blank" href="">
				<img src="images/Info3.jpg"  width="1px"/>
			</a>
		</div>
		
		<div class="quake-slider-captions">	
			<div class="quake-slider-caption" style="font-size:12px; color:#666; text-align:justify; ">
				<?php echo $information;?>						
			</div>
			
			<?php 
			if(!empty($visi)):
			?>
				<div class="quake-slider-caption" style="font-size:20px; color:#666; text-align:justify; ">Vision :<br />
					<?php echo $visi;?>						
				</div>
			<?php
			endif;
			?>
			
			<div class="quake-slider-caption" style="font-size:20px; color:#666; text-align:justify;">Mission :<br />
				<?php echo $misi;?>						
			</div>
		</div>
	</div>
	
	<?php
		$s="SELECT * FROM `tbempwarningletter` a INNER JOIN `tbtwarningletter` b ON 
			a.`warningletterid`=b.`warningletterid` WHERE 
			a.`empid`='$keico_empid'";
		$q=sql_query($s);
		
		while($d=sql_fetch_array($q)){
			$warning_letter.="<li style='margin-bottom:10px'><span class='aview'>";
			$warning_letter.="<a class='iframe' href='employee.php?menu=tbemplistloga.php'>You get warning letter : ";
			$warning_letter.=$d['name']."</a></span></li>";
		}
		
		if($warning_letter<>""){
	?>
			<div class="column" id="column1" style="margin-left:0px; position:relative; margin-top:10px;">
				<div class="dragbox" id="item2" style="width:395px">
					<h2 style="color:#FFF; text-align:center;">Warning Letters</h2>
					<div class="dragbox-content"  style="text-align:left;">
						<div style=" min-height:100px; ">
							<ol style="margin-left: 20px; width: 100%; list-style-image:url('<?php echo 'images/warning.gif'; ?>');">
									<?php
										echo $warning_letter;
									?>
							</ol>
						</div>
						<div style="clear:both;"></div>
					</div>
				</div>
			</div>
	<?php
		}
	?>
</div>		