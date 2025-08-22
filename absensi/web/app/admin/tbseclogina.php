<?php
    $mysql=sql_query("SELECT `type` FROM `tbsecusernamea` WHERE `username`='" . $_SESSION["myusername"] . "'");
    $r=sql_fetch_array($mysql);
    if($r["type"] != 1){
        echo "<script>alert('You don\'t have access to this page!!')</script>";
        exit;
    }

    if(@$_POST["ajax"] == 1){
        $mysql=sql_query("DELETE FROM `tbseclogusera` WHERE `username`='" . $_POST["id"] . "'");
        $mysql->execute();

        $mysql=sql_query("DELETE FROM `tbseclogin` WHERE `username`='" . $_POST["id"] . "'");
        $mysql->execute();

        exit;
    }

    $myurls=explode("/", $_SERVER["PHP_SELF"]);
    $uris=explode("?", $myurls[count($myurls) - 1]);
    $uri=$uris[0];
?>
<html>
<head>
    <title>Admin -> User Login</title>
    <?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">User Login</p>
<table cellpadding="0" cellspacing="0" border="1" style="border-collapse: collapse">
    <tr bgcolor="#116B8D" style="color: white;">
        <th height="25" width="175">Username</th>
        <th width="200">Host Name</th>
        <th width="135">IP Address</th>
        <th width="145">Login</th>
        <th width="125">Action</th>
    </tr>

    <?php
        $query="SELECT * FROM `tbsecusernamea` WHERE `username`<>'" . $_SESSION["myusername"] . "' AND `username`<>'everyone'";
        $mysql=sql_query($query);
        while($r=sql_fetch_array($mysql)){
            $query="SELECT * FROM `tbseclogusera` WHERE `username`='" . $r["username"] . "'";
            $exec=sql_query($query);
            $row=sql_fetch_array($exec);

            if($row) {
                $style = " style='color: #193300; font-weight: bold;'";
                $button = "<button type=\"button\" name=\"logout\" id=\"" . $r["username"] . "\" style=\"background: red; color: white; width: 100px; height: 20px; cursor: pointer;\">Log Out</button>";
            } else {
                $query="SELECT * FROM `tbseclogin` WHERE `username`='" . $r["username"] . "'";
                $exec=sql_query($query);
                $row=sql_fetch_array($exec);
                if($row) {
                    $style = " style='color: #193300; font-weight: bold;'";
                    $button = "<button type=\"button\" name=\"logout\" id=\"" . $r["username"] . "\" style=\"background: red; color: white; width: 100px; height: 20px; cursor: pointer;\">Log Out</button>";
                } else {
                    $style = " style='color: red; font-weight: bold;'";
                    $button = "";
                }
            }
    ?>

    <tr<?php echo $style; ?>>
        <td height='25' style="padding: 0 10px 0 5px;"><?php echo $r["username"]; ?></td>
        <td height='25' style="padding: 0 10px 0 5px;"><?php echo $row["pc_name"]; ?></td>
        <td height='25' style="padding: 0 10px 0 5px;"><?php echo $row["ipaddr"]; ?></td>
        <td height='25' style="padding: 0 10px 0 5px;"><?php echo $row["dt_login"] . " " . $row["tm_login"]; ?></td>
        <td height='25' align="center"><?php echo $button; ?></td>
    </tr>

    <?php
        }
    ?>

    <?php
    $query="SELECT * FROM `tbempinfa` a INNER JOIN `tbseclogusera` b ON a.`empid`=b.`username`";
    $mysql=sql_query($query);
    while($r=sql_fetch_array($mysql)){
        $style = " style='color: #193300; font-weight: bold;'";
        $button = "<button type=\"button\" name=\"logout\" id=\"" . $r["username"] . "\" style=\"background: red; color: white; width: 100px; height: 20px; cursor: pointer;\">Log Out</button>"
    ?>

        <tr<?php echo $style; ?>>
            <td height='25' style="padding: 0 10px 0 5px;"><?php echo $r["username"]; ?></td>
            <td height='25' style="padding: 0 10px 0 5px;"><?php echo $row["pc_name"]; ?></td>
            <td height='25' style="padding: 0 10px 0 5px;"><?php echo $row["ipaddr"]; ?></td>
            <td height='25' style="padding: 0 10px 0 5px;"><?php echo $row["dt_login"] . " " . $row["tm_login"]; ?></td>
            <td height='25' align="center"><?php echo $button; ?></td>
        </tr>

    <?php
    }
    ?>
</table>
<script>
    $(document).ready(function(){
       $("button").click(function(){
           var id=$(this).attr("id");
           var data={id: id, ajax: 1};

           $(document).css("cursor", "wait");

           $.ajax({
               url: '<?php echo $uri; ?>?menu=tbseclogina.php',
               type: 'POST',
               data: data,
               success: function(data){
                   $(document).css("cursor", "default");

                   window.location='<?php echo $uri; ?>?menu=tbseclogina.php';
               }
           })
       });
    });
</script>
</body>
</html>