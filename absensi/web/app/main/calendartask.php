<div class="dragbox" id="item1" style="width:350px">
    <h2 style="color:#FFF; text-align:center;">
        Today Task
        
        <div style="float:right; text-align:right; background:#0D5169; width:30px; height:25px; margin-top:-5px; margin-right:-5px;">
            <a class="iframe" href="wdCalendar/wdCalendar/index.php" style="text-align:left; float:left;">
                <span style="color:#FFF; font-size:20px; text-align:center; padding:7px;">+</span>
            </a>
        </div>
    </h2>
    
    <div class="dragbox-content">
    
        <?php     
            $username="admin";                           
           /* $s="select * from `tbsecusernamea` where `username`='$username'";
            $q=sql_query($s);
            $d=sql_fetch_array($q);
            $y=$d['empid'];
            
            $x="X";
            $now1=date("m/d/Y H:i");
            $phpTime = js2PhpTime($now1);
            $st = mktime(0, 0, 0, date("m", $phpTime), 1, date("Y", $phpTime));
            $et = mktime(0, 0, -1, date("m", $phpTime)+1, 1, date("Y", $phpTime));
            $sql = "select `StartTime`, `Subject`, `empid` from `jqcalendar` where 
                   `starttime` between '". php2MySqlTime($st) ."' and '". php2MySqlTime($et)."' 
                   and ((`username`='".(strtolower($username)=="everyone"? $keico_empid: $username).
                   "') ) order by `StartTime` DESC";
			
			$mys=sql_query($sql);
            $r=sql_fetch_array($mys);//
            
            if ($r){*/
        ?>
        
        <div style="text-align:left">
            <img src='images/iconTask.png' width="16px" height="18px"  align="absmiddle"/> &nbsp; Task Today..<br />
        </div>
        
        <?php
              /*  $mys=sql_query($sql);					
                while($r=sql_fetch_array($mys)){
                    $ex_starttime=explode(" ", $r['StartTime']);
                    if($ex_starttime[0] >= $now){
                        $tgl=date("l, j-F-Y",strtotime($r['StartTime']));
                        
                        echo " &nbsp; &bull; &nbsp; " . $tgl." --> " . $r["Subject"] . "<br />";
                    }															
                }
                
                echo "<br />";
            } else {*/
        ?>
       
        <div style="text-align:left">
            <img src='images/iconTask.png' width="16px" height="18px" align="absmiddle" />
            &nbsp; No Task Today..<br />
        </div>
                    
        <?php
         //   }
        ?>   
                    
    </div>
</div>