<div class="dragbox" id="item1" style=" height:310px; width:470px;  ">
<h2 style="color:#FFF; text-align:center">Statistic</h2>
<div class="dragbox-content" style="height:265px;">
    <?php
        if($keico_username<>"everyone"){
    ?>
    
    <span id="myChart1Container">Loading FusionCharts!</span>	
    
    <script type="text/javascript">
    $('#myChart1Container').insertFusionCharts({
        swfPath: "Charts/",
        id: "chart1",
        width: "390",
        height: "265",		
        type: "Pie3D",	
        data: "graphic/statisticdash.php",
        dataFormat: "URIData"
    });
    </script>
    
    <?php	
    	}else{
	?>
    
    <div style=" width:460px; height:100px;">
    
        <?php
            if($c_early==1){
        ?>
        
        <span id="myChart1Container" style="float:left;">Loading FusionCharts!</span>
        
        <?php
            }
            
            if($c_late==1){
        ?>
        
        <span id="myChart2Container" style="float:left;">Loading FusionCharts!</span>	
        
        <?php
            }
        ?>
        
    </div>
            
    <div style="clear:both"></div>
    
    <div style=" width:460px; height:100px;">
    
        <?php
            if($c_leave == 1){
        ?>
        
        <span id="myChart3Container" style="float:left;">Loading FusionCharts!</span>
        
        <?php
            }
            
            if($c_reEntry==1){
        ?>
        
        <span id="myChart4Container" style="float:left;">Loading FusionCharts!</span>	
        
        <?php
            }
        ?>
        
    </div>
            
	<script type="text/javascript">
        $('#myChart1Container').insertFusionCharts({
            swfPath: "Charts/",
            id: "chart1",
            width: "230",
            height: "130",		
            type: "Pie3D",	
            data: "graphic/statisticdashearlyout.php",
            dataFormat: "URIData"
        });
    </script>
    
    <script type="text/javascript">
        $('#myChart2Container').insertFusionCharts({
            swfPath: "Charts/",
            id: "chart1",
            width: "230",
            height: "130",		
            type: "Pie3D",	
            data: "graphic/statisticdashlate.php",
            dataFormat: "URIData"
        });
    </script>
    
    <script type="text/javascript">
        $('#myChart3Container').insertFusionCharts({
            swfPath: "Charts/",
            id: "chart1",
            width: "230",
            height: "130",		
            type: "Pie3D",	
            data: "graphic/statisticdashleave.php",
            dataFormat: "URIData"
        });
    </script>
    
    <script type="text/javascript">
        $('#myChart4Container').insertFusionCharts({
            swfPath: "Charts/",
            id: "chart1",
            width: "230",
            height: "130",		
            type: "Pie3D",	
            data: "graphic/statisticdashreentry.php",
            dataFormat: "URIData"
        });
    </script>
            
	<?php
    	}
	?>
</div>		
</div>