<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=card.xls");

$koneksi = mysql_connect("localhost", "root","");
mysql_select_db("db_hast_dv");



?>

<table border="1">
	<tr>
		<td>USER_ID</td>
		<td>EMP. ID</td>
		<td>NAME</td>
		<td>CARD ID</td>
	</tr>
	<?php
	$select = mysql_query("select userid,empid,firstname,midname,lastname,cardid from tbempinfa order by cardid desc");
	while($data= mysql_fetch_array($select)){
	
		$name=$data['firstname'];
		$name.=(!empty($data['midname']))?" ".$data['midname']:"";
		$name.=(!empty($data['lastname']))?" ".$data['lastname']:"";				
	
	?>
	<tr>
		<td><?php echo $data['userid'];?></td>
		<td><?php echo $data['empid'];?></td>
		<td><?php echo $name;?></td>
		<td><?php echo $data['cardid'];?></td>
	</tr>
	
	<?php
	}
	?>
</table>