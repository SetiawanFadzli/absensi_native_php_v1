<?php
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
	
	//getSystem();

	$valuemenu="tbtleaveset.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$module="Settings";
	$Menu="Birth of annual leave";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	$datepicker=$_POST["datepicker"];
	
	if ($_POST["get"]){
		$dt=$_POST["datepicker"];
		
		$dt= substr($dt,0,2)."-".substr($dt,3,2);
		//echo $dt;exit;
	
		leaveprocess($dt);
		
		echo "<script language='javascript'>alert('Process Finished..');window.location='".$uri."?menu=tbtleaveset.php';</script>";
	}
	
		
	if(empty($datepicker)) $datepicker="01-01-".date("Y");

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Table -> Access Log</title>
<?php echo $grabber; ?>
<style type="text/css">
	img{border:0;}
	.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
	.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
	
	.title{
		font-family:Georgia, "Times New Roman", Times, serif;
		font-size:11px;
		font-weight:bold;
		color:#930;
		text-decoration:underline;
		line-height:25px;
	}
</style>
<script language="javascript">
	$(function() {
		$("#datepicker").datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			changeDay:true,
			dateFormat: 'dd-mm-yy'
		});
		
		$("#datepicker").datepicker( "option", "showAnim", "slideDown" );
		
});
	
	function cekDate(varID){
		//var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var re= /^(0[1-9]|[12][0-9]|3[01])\-(0[1-9]|1[012])\-[0-9]{4}/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		return showWait();
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
	}
	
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
	
	function cekSelected(){
		h=0;
		i=0;
		j=parseInt(document.getElementById("num").value);
		
		for (i=1;i<=j;i++){
			if(document.getElementById("chk"+i).checked == true){
				h=1;
				if(confirm("Are your sure for delete selected records..?!")){
					document.forms["frmAccLog"].action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtleaveset.php&action=delete'; document.forms["frmAccLog"].submit();
				}else{
					break;
				}
			}
		}
		
		if(h==0){alert ("No Records selected for delete..");}
	}
</script>
</head>

<body id="content">
	<p class="title_top_content">The birth of annual leave</p>
	<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
	<form name="frmAccLog" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtleaveset.php&page=1">
		<br />
			<table style="margin:auto;" width="500" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td height="30" colspan="5" class="title_in_box2" style="padding:0 5px;">Set Date the brith of annual leave</td>
				</tr>
				<tr>
					<td height="10" colspan="5" style="border-left:1px solid #CCC; border-right:1px solid #CCC;">&nbsp;</td>
				</tr>
				<tr>
					<td width="104" height="30" style="line-height:25px; border-left:1px solid #CCC; padding-left: 15px;"><strong>Date</strong></td>
					<td width="796" style="line-height:25px; border-right:1px solid #CCC;">
						<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
					</td>
					<td width="796" style="line-height:25px; border-right:1px solid #CCC;">
						<input  name="get" type="submit" class="button_other" value="  Proccess Leave  " onClick="return cekDate('datepicker');">
					</td>
				</tr>
				<tr>
					<td height="15" colspan="5" style="border:1px solid #CCC; border-top:0;"></td>
				</tr>
			</table>
		<br />


</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>