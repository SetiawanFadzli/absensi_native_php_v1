<?php 
	ob_start();
		
	session_start(); 
	
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<link rel="stylesheet" type="text/css" href="common/style/jquery.ad-gallery.css">
		<link rel="stylesheet" type="text/css" href="common/style/styles.css" />
		<link rel="stylesheet" href="common/style/colorbox.css" />
		<link rel="stylesheet" type="text/css" href="common/style/demo.css" />
		<link rel="stylesheet" type="text/css" href="common/style/quake.slider.css" />
		<script type="text/javascript" src="common/script/jquery-1.3.2.js"></script>
		<script type="text/javascript" src="common/script/jquery-ui-1.7.2.custom.min.js"></script>
		<script type="text/javascript" src="common/script/jquery.min.js"></script>
		<script type="text/javascript" src="common/script/jquery.js"></script>
		<script type="text/javascript" src="common/script/jquery.fusioncharts.js"></script>
		<script type="text/javascript" src="common/script/FusionCharts.js"></script>
		<script type="text/javascript" src="common/script/quake.slider-min.js"></script>
		<script type="text/javascript" src="common/script/jquery.colorbox-min.js"></script>
		<script type="text/javascript">
			$(document).ready(function () {            
				$('.quake-slider').quake({ effects: ['swirlFadeIn', 'swirlFadeOut'],
					thumbnails: true,
					captionOpacity: '0.7'
				});				
				
				$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
			});
			
			function showcolorbox(){
				$("a#clrbox").trigger("click");
			}
			
		</script>
		<style type="text/css">
			* {
				margin: 0;
				padding: 0;
				font-family: "Lucida Grande", "Lucida Sans Unicode", "Lucida Sans", Verdana, Arial, sans-serif;
				line-height: 140%;
			}
			
			html{
				max-width: 1366px;	
			}
	
			select, input, textarea {
				font-size: 1em;
			}
	
			body {	  
				font-size: 15px;
				width: 100%;
				height: 100%;
				margin: auto auto;
				background: url('images/BckMain.jpg') no-repeat;
				background-size: 100%;
				background-position: center;
			}
	
			h2 {
				margin-top: 1.2em;
				margin-bottom: 0;
				padding: 0;
				border-bottom: 1px dotted #dedede;
			}
	
			h3 {
				margin-top: 1.2em;
				margin-bottom: 0;
				padding: 0;
			}
	
			.example {
				border: 1px solid #CCC;
				background: #f2f2f2;
				padding: 10px;
			}
	
			ul {
				list-style-image:url('images/list-style.gif');
			}
	
			pre {
				font-family: "Lucida Console", "Courier New", Verdana;
				border: 1px solid #CCC;
				background: #f2f2f2;
				padding: 10px;
			}
			
			code {
				font-family: "Lucida Console", "Courier New", Verdana;
				margin: 0;
				padding: 0;
			}

			#gallery {
				padding: 30px;
				background: #333;
			}
		  
			#descriptions {
				position: relative;
				height: 500px;
				background: #EEE;
				margin-top: 10px;
				width: 640px;
				padding: 10px;
				overflow: hidden;
			}
	
			#descriptions .ad-image-description {
				position: absolute;
			}
			
			#descriptions .ad-image-description .ad-description-title {
				display: block;
			}
			  
			#ukuran{
				height:70px; 
				width:100px;
				-moz-transition:1s;
			}

			.informasi{
				font-size:24px;
			}
			.quake-nav-container{
				margin-left:180px;
				clear:both;
				display:none;
			}
		</style>
	</head>
	<body>
		
		<a class="iframe" id="clrbox" href="notification.php?menu=ntfmain.php&data=request"></a>
        <div style="position:fixed; background:#116B8D; height:10px; width:100%; box-shadow:2px 1px 1px 2px #116B8D; z-index: 999;"></div>
        <div style="margin-bottom: 20px; height: 10px;"></div>
    	<table width="1236" border="0" cellpadding="0" cellspacing="0" style="position: absolute; left: 50%; transform: translate(-50%, 0);">
          <tr>
            <td valign="top">
				<?php //include "app/main/organization.php"; ?>
            </td>
            
            <td valign="top">
            	<div style="float:left; margin-left:5px;">
                
					<?php
						$user="admin";
						$keico_username="admin";
						if($user != "Applicant"){
							if($keico_username != "guest"){
								$user="guest";
								$datenow=date("Y-m-d");
								
								//if((($c_early == 1) || ($c_late == 1) || ($c_leave == 1) || ($c_reEntry == 1)) || ($keico_username != "everyone")){
					?>	
                    
                    <div class="column" id="column2" style="height:300px;">
                        <?php include "app/main/graphics.php"; ?>
                        <?php //include "app/main/companypolicy.php"; ?>
                    </div>
                    
					<?php
                               // }
                            }
                        }
                    ?>
							
				</div>
            </td>
            
            <td valign="top">
            	<div style="width:350px; height: 100px; margin-left:5px;">
                
					<?php
                        if($keico_username != "guest"){
                    ?>
                    
                    <div class="column" id="column1" style="margin-left:0px; position:relative;">                
                        
                        <?php                    
                            include "app/main/calendartask.php";
                            //include "app/main/alert.php";
                           // include "app/main/announcements.php";
                        ?>
                        
                    </div>	
                                    
                    <?php
                        }
                                    
                        if($keico_username=="guest"){
                            include "app/main/guestannouncements.php";
                        }
                    ?>
                
				</div>
            </td>
          </tr>
        </table>		
	</body>
</html>
<?php 
	ob_end_flush();
?>