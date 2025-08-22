<?php
	include ("../common/function/function.php");
	
	$action=strtolower($_GET["action"]);
	$id=$_GET["id"];
	
	if($action == "employee"){
		$parameter="`empid`";
		$enddatetable="`tbempinfa`";
		$fileblob="imagedir";
	}else if($action == "company"){
		$parameter="`companyid`";
		$enddatetable="`tbtcompanya`";
		$fileblob="imagedir";
	}else if($action == "recruitment"){
		$parameter="`empid`";
		$enddatetable="`tbrctpersinfa`";
		$fileblob="imagedir";
	}else if($action == "equipment"){
		$parameter="`toolid`";
		$enddatetable="`tbequipment`";
		$fileblob="imagedir";
	}else if($action == "sign"){
		$parameter="`empid`";
		$enddatetable="`tbempinfa`";
		$fileblob="imagesignature";	
	}else if($action == "user"){
		$parameter="`username`";
		$enddatetable="`tbsecusernamea`";
		$fileblob="imgdir";	
	}
	
	$parameter="$parameter = '$id'";
		
	BlobImage($enddatetable, $parameter, $fileblob, $action);

	function BlobImage($enddatetable, $parameter, $fileblob, $action=""){
		if(!empty($parameter)) $parameter =" WHERE ".$parameter;
		
		$query = "SELECT * FROM ".$enddatetable.$parameter;
		$result = sql_query($query);  
		$r = sql_fetch_array($result);
		if(sql_error($result)) echo sql_error($result)."<br />";
		
		if (!empty($r[$fileblob])){  
			$filename="../" . $r[$fileblob];
			if(!file_exists($filename)){
				if($action == "company"){
					$filename="../images/blank_company.jpg";
				} else if($action == "sign"){
					$filename="../images/blank_sign.jpg";
				} else {
					$filename="../images/blank.jpg";
				}
			}
		}else{	
			if($action == "company"){
				$filename="../images/blank_company.jpg";
			} else if($action == "sign"){
				$filename="../images/blank_sign.jpg";
			} else {
				$filename="../images/blank.jpg";
			}
		}
		
		$split=explode(".", $filename);
		$type=strtolower($split[count($split) - 1]); 
		if ($type == 'jpg' || $type == 'jpeg') 
			header("Content-type: image/jpeg");
		elseif ($type == 'gif') 
			header("Content-type: image/gif");
		elseif ($type == 'png') 
			header("Content-type: image/png");
		
		$image_data=@file_get_contents($filename);
		$im = @imagecreatefromstring($image_data);
		@imagejpeg($im);
	}
?>