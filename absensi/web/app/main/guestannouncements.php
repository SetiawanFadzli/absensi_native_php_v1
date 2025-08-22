<div class="column" id="column1" style="margin-left:0px">
									
<?php
	$query="select `publish_to`, `announcement`, `subject`, `username` from `tbtannouncementa` 
			where `datefr` <= '$now' and `datetl` >= '$now'  and `publish_to` like '%guest%' 
			order by `announcementno` desc";
	
	$q=sql_query($query);
	while($data=sql_fetch_array($q)){
		$message_guest.= "&nbsp;<input type='image' name='imageField' id='imageField' src='images/warning.gif'></div>";
		$message_guest.="&nbsp;&nbsp".$data['announcement']."<br/>";
		$message_guest.="<div style='text-align:left; padding-left:20px'><div style='float:left; width:20px'>*</div>";
		$message_guest.="<div style='float:left; width:270px'>".$data['subject']."</div>";
		$message_guest.="<span style='color:#00F'>(Posted By <u>".$data['username'].")</u></span>";
	}
	
	if($message_guest <>""){
?>
	<div class='dragbox' id='item5' style="width:350px">
		<h2 style='color:#FFF'>Announcement</h2>
		<div class='dragbox-content'>
			<div>
				<?php echo $message_guest;?>
			</div>
			<div style="clear:both;"></div>
		</div>
	</div>
    
<?php
	}
?>

</div>