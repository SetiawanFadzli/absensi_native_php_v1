<?php
//sqlsrv_open
//$serverName = "(local)"; //sesuaikan dengan spesifikasi yang digunakan
$serverName = "192.168.1.5\SQLEXPRESS";
		$connectionInfo = array("Database"=>"hr_hrms", "UID"=>"sa", "PWD"=>"123");
			
		$conn = sqlsrv_connect( $serverName, $connectionInfo);
/*
if( $conn === false )
{
     echo "Could not connect.\n";
     die( print_r( sqlsrv_errors(), true));
}*/
if( $client_info = sqlsrv_client_info( $conn))
{
       foreach( $client_info as $key => $value)
      {
              echo $key.": ".$value."\n";
      }
}
else
{
       echo "Client info error.\n";
}//
 
/*sqlsrv_close( $conn);*/
?>