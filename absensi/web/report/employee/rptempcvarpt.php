<?php
	require_once ("function_file/function_pass.php");
	require_once "function_file/function_cookies.php";
	require_once ("report/fpdf16/fpdf.php");	
	
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	$query="SELECT * from `tbtcompanya` where `branchfr`='1,top level'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	
	if(!$row){
		$query="SELECT * from `tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$query_sql="SELECT * from [dbo].[tbtcompanya] ORDER BY [branchfr] ASC";
		$exe=sql_query($query, $query_sql);
		$row=sql_fetch_array($exe);
	}//
	
	$keico_username = getMyCookies("keico_username");
	$FROM=" FROM `tbempinfa` INNER JOIN `tbtpositiona` ON `tbempinfa`.`positionid`= CONCAT(`tbtpositiona`.`positionid`,',',`tbtpositiona`.`descr`)";
	$WHERE=getMyCookies("queryemp");
	
	$ORDER=" `tbtpositiona`.`grade` asc";
	$n=0;
	$pdf = new FPDF('P','mm', 'A4');
	$pdf->SetFont('Arial', '', 12);
	
	if (empty($WHERE)){
		$query="SELECT * ".$FROM." WHERE (`tbempinfa`.empstsid<>'3,Not Active') ".$ORDER;
	}else{
		$query="SELECT * ".$FROM." WHERE ".$WHERE." AND (`tbempinfa`.empstsid<>'3,Not Active') ORDER BY ".$ORDER;
	}
	//echo "q: ".$query;exit;
	
	$gambar = "images/blank.jpg";
	$mysql=sql_query($query);
	$num=sql_num_rows($mysql);
	$pdf->AddPage();
	$line = 1;
	$top=22;//Top Posisi Image (Photo)
	
	while($r=sql_fetch_array($mysql)){
		$n++;		
		$imagedir=(empty($r['imagedir'])? $gambar: $r['imagedir']);// Set Data Employee
		if(!file_exists($imagedir)) $imagedir=$gambar;
		$name=$r['firstname'];
		$name.=(empty($r['midname']))?"":" ".$r['midname'];
		$name.=(empty($r['lastname']))?"":" ".$r['lastname'];
		$empid=$r['empid'];
		$no_telp=$r['intphone'];
		$email=$r['email'];
		$positions=$r['positionid'];
		$position=$r['descr'];
		$depts=explode(",",$r['deptid']);
		$dept=$depts[1];
		$hiredate=$r['hiredate'];
		$resigndate=$r['resigndate'];//
		$union=$r['payspsiid'];
		$union=($union=="")?"Non Member":$union;
		
		list($statusEmpId,$statusEmp)=explode(",",$r["empstsid"]);
		
		if(strtolower($statusEmp)<>"not active"){
			$activeEmp="Active";
		}
		
		$query="select * from `tbemppersinfa` where `empid`='".$r['empid']."'";
		$exe=sql_query($query);
		$row=sql_fetch_array($exe);
		
		if ($row){
			$ybirth=substr($row['birthday'],0,4);
			$mbirth=substr($row['birthday'],5,2);
			$dbirth=substr($row['birthday'],8,2);
			$calbirth=mktime(0,0,0,$mbirth,$dbirth,$ybirth);
			$birthday=date("d",$calbirth)." ".date("F",$calbirth)." ".date("Y",$calbirth);
			$ynow=date("Y");
			$yearsold=floor((strtotime(date("Y-m-d")) - strtotime($row['birthday'])) / (86400 * 365));
			$city=$row['city1'];
			$national=$row['nationality'];
			$genders=explode(",",$row['genderid']);
			$gender=$genders[1];
			$maritals=explode(",",$row['maritalid']);
			$marital=$maritals[1];
			$numofchild=$row['numofchild'];
			$address1=$row['address1'];
			$address2=$row['address2'];
			$hometown=$row['hometown'];
			$hometelp=$row['hometelp'];
			$homehp=$row['homehp'];
			$relid=$row['relid'];	
		}
		$query="select * from `tbempfamilya` where `empid`='".$r['empid']."' AND `status_family`='Children'";
		$exe=sql_query($query);
		//$row=sql_fetch_array($exe);
		
		while ($row=sql_fetch_array($exe)){
			$numofchild++;
		}
		if ($numofchild>0) {$marital='Married';}
		
		$query="select * from `tbempeducationa` where `empid`='".$r['empid']."' ORDER BY `datetl` DESC";
		$exe=sql_query($query);
		$d=sql_fetch_array($exe);
		LIST($eduid,$education)=explode(",",$d['eduid']);
		$schoolName = $d['schooln'];
		$education = $d['eduid'];
				
		$w=182;
		$pdf->SetLineWidth(0.25);
		
		if($line==0){
			$pdf->setFillColor(0,0,0);
			$pdf->SetFont('arial','',6);
			$pdf->Cell(190,1,"",0,0,'C',1);
			$pdf->Ln();
		}else{
			$pdf->setFillColor(230,230,230);
			$pdf->setTextColor(255,255,255);
			$pdf->SetFont('arial','b',8);
			$pdf->Cell(190,10,"EMPLOYEE DATA",0,0,'C',1);//HEADER
			$pdf->setTextColor(0,0,0);
			$pdf->Ln();
		}//
		
		if(!empty($imagedir)){$pdf->Image($imagedir, 10, $top, 30, 40);}// Create Temporary Image'
		
		$top+=62;
		$pdf->Cell(1, 1, "", 0, 0, "L");
		$pdf->Ln();
		
		//Start Row 1 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "NIK", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $empid, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "SSN ADDRESS", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			
			if($address2==""){
				$address2="-";
			}
			//$pdf->Cell(1, 5,$address2, 0, 0, "L");
			$pdf->MultiCell(75, 2,$address2, 0,1);
			$pdf->Ln();
		//End Row 1 }
		
		//Start Row 2 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "NAME", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $name, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "HOME ADDRESS", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			
			if($address1==""){
				$address1="-";
			}
			//$pdf->Cell(1, 5,substr($address1,0,60), 0, 0, "L");
			//($w,5,$data[$i],0,$a);
			$pdf->MultiCell(75, 2,$address1, 0,1);
			$pdf->Ln();//
		//End Row 2 }
		
		//Start Row 3 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "NICKNAME", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $name, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "POSITION", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			
			if($position==""){
				$position="-";
			}
			$pdf->Cell(1, 5,$position, 0, 0, "L");
			$pdf->Ln();
		//End Row 3 }
		
		//Start Row 4 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "PLACE BIRTH", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $hometown, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "HOME PHONE", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			
			if($hometelp==""){
				$hometelp="-";
			}
			$pdf->Cell(1, 5,$hometelp, 0, 0, "L");
			$pdf->Ln();
		//End Row 4 }
		
		//Start Row 5 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "DATE BIRTH", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $birthday, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "MOBILE PHONE", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			
			if($homehp==""){
				$homehp="-";
			}
			$pdf->Cell(1, 5,$homehp, 0, 0, "L");
			$pdf->Ln();
		//End Row 5 }
		
		//Start Row 6 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "JOIN DATE", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $hiredate, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "FAMILY STATUS", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5,$marital." with ".$numofchild." child", 0, 0, "L");
			$pdf->Ln();
		//End Row 6 }
		
		//Start Row 7 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "DEPARTEMENT", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $dept, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "RELIGION", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			
			if($relid==""){
				$relid="-";
				$pdf->Cell(1, 5,$relid, 0, 0, "L");
			}else{
				list($id,$nama)=explode(",",$relid);
				$pdf->Cell(1, 5,$nama, 0, 0, "L");
			}
			
			$pdf->Ln();
		//End Row 7 }
		
		//Start Row 8 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "EMPLOYEE STATUS", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $statusEmp, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "UNION", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			
			$pdf->Cell(1, 5,$union, 0, 0, "L");
			$pdf->Ln();
		//End Row 8 }
		
		//Start Row 9 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "EDUCATION", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5, $education, 0, 0, "L");
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "ACTIVE", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5,$activeEmp, 0, 0, "L");
			$pdf->Ln();
		//End Row 9 }
		
		//Start Row 10 {
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			$pdf->Cell(1, 5, "SCHOOL NAME", 0, 0, "L");
			$pdf->Cell(22); 
			$pdf->SetFont('arial','',6);
			//$pdf->Cell(1, 5, $schoolName, 0, 0, "L");
			$pdf->MultiCell(35, 2,$schoolName, 0,1);
			$pdf->Cell(35); 
			$pdf->SetFont('arial','B',6);
			/*$pdf->Cell(1, 5, "RESIGN DATE", 0, 0, "L");
			$pdf->Cell(21); 
			$pdf->SetFont('arial','',6);
			$pdf->Cell(1, 5,$resigndate, 0, 0, "L");*/
			$pdf->Ln();
		//End Row 10 }

		$pdf->Cell(10,10);
		$pdf->Ln();
		
		if($n % 4 == 0){
			$pdf->addPage();
			$line = 1;
			$top=22;
		}else{
			$line = 0;
		}
	}
	if ($n>0){$pdf->Output();}//$pdf2->Output();}
	
	$pdf->Close();
	if ($num==0){ echo "<b>Record's Not Found !!</b>";}
?>