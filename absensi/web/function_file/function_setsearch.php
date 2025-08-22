<?php
function searchData($emp, $company, $div, $dept, $title, $mode=0){
	$search="";
	$search2="";
	
	if ($emp=='*') { $emp="";}
	if ($company=='*') { $company="";}
	if ($div=='*') { $div="";}
	if ($dept=='*') { $dept="";}
	if ($title=='*') { $title="";}
	
	if (!empty($emp)){
		$search="`empid`='$emp'";
		$search2="[empid]='$emp'";
	}
	
	if (!empty($search)){
		if (!empty($company)){$search.=" and `companyid`='$company'"; $search2.=" and [companyid]='$company'";}
		
	}else{
		if (!empty($company)){
			$search.="`companyid`='$company'";
			$search2.="[companyid]='$company'";
		}
	}
	
	if (!empty($search)){
		if (!empty($div)){$search.=" and `divisionid` like '%$div%'"; $search2.=" and [divisionid]='$div'";}
	}else{
		if (!empty($div)){
			$search.="`divisionid` LIKE '%$div%'";
			$search2.="[divisionid]='$div'";
		}
	}
	
	if (!empty($search)){
		if (!empty($dept)){$search.=" and `deptid`='$dept'"; $search2.=" and [deptid]='$dept'";}
	}else{
		if (!empty($dept)){
			$search.="`deptid`='$dept'";
			$search2.="[deptid]='$dept'";
		}
	}
	
	if (!empty($search)){
		if (!empty($title)){$search.=" and `positionid`='$title'"; $search2.=" and [positionid]='$title'";}
	}else{
		if (!empty($title)){
			$search.="`positionid`='$title'";
			$search2.="[positionid]='$title'";
		}
	}
	
	if($mode == 1):
		if(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return $search;
		elseif(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return $search2;
		endif;
	else:
		return $search;
	endif;
}
function searchData2($emp, $company, $div, $dept, $title, $mode=0){
	$search="";
	$search2="";
	
	if ($emp=='*') { $emp="";}
	if ($company=='*') { $company="";}
	if ($div=='*') { $div="";}
	if ($dept=='*') { $dept="";}
	if ($title=='*') { $title="";}
	
	if (!empty($emp)){
		$search="`empid`='$emp'";
		$search2="[empid]='$emp'";
	}
	
	if (!empty($search)){
		if (!empty($company)){$search.=" and `companyid`='$company'"; $search2.=" and [companyid]='$company'";}
		
	}else{
		if (!empty($company)){
			$search.="`companyid`='$company'";
			$search2.="[companyid]='$company'";
		}
	}
	
	if (!empty($search)){
		if (!empty($div)){$search.=" and $div "; $search2.=" and $div ";}
	}else{
		if (!empty($div)){
			$search.="`divisionid`='$div'";
			$search2.="[divisionid]='$div'";
		}
	}
	
	if (!empty($search)){
		if (!empty($dept)){$search.=" and $dept "; $search2.=" and $dept ";}
	}else{
		if (!empty($dept)){
			$search.="`deptid`='$dept'";
			$search2.="[deptid]='$dept'";
		}
	}
	
	if (!empty($search)){
		if (!empty($title)){$search.=" and `positionid`='$title'"; $search2.=" and `positionid`='$title'";}
	}else{
		if (!empty($title)){
			$search.="`positionid`='$title'";
			$search2.="[positionid]='$title'";
		}
	}
	
	if($mode == 1):
		if(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return $search;
		elseif(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return $search2;
		endif;
	else:
		return $search;
	endif;
}
function searchData3($emp, $company, $div, $dept, $title, $mode=0){
	$search="";
	$search2="";
	
	if ($emp=='*') { $emp="";}
	if ($company=='*') { $company="";}
	if ($div=='*') { $div="";}
	if ($dept=='*') { $dept="";}
	if ($title=='*') { $title="";}
	
	if (!empty($emp)){
		$search="`empid`='$emp'";
		$search2="[empid]='$emp'";
	}
	
	if (!empty($search)){
		if (!empty($company)){$search.=" and `companyid`='$company'"; $search2.=" and [companyid]='$company'";}
		
	}else{
		if (!empty($company)){
			$search.="`companyid`='$company'";
			$search2.="[companyid]='$company'";
		}
	}
	
	if (!empty($search)){
		if (!empty($div)){$search.=" and `divisionid`='$div'"; $search2.=" and [divisionid]='$div'";}
	}else{
		if (!empty($div)){
			$search.="`divisionid`='$div'";
			$search2.="[divisionid]='$div'";
		}
	}
	
	if (!empty($search)){
		if (!empty($dept)){$search.=" and $dept "; $search2.=" and $dept ";}
	}else{
		if (!empty($dept)){
			$search.="`deptid`='$dept'";
			$search2.="[deptid]='$dept'";
		}
	}
	
	if (!empty($search)){
		if (!empty($title)){$search.=" and `positionid`='$title'"; $search2.=" and `positionid`='$title'";}
	}else{
		if (!empty($title)){
			$search.="`positionid`='$title'";
			$search2.="[positionid]='$title'";
		}
	}
	
	if($mode == 1):
		if(strtolower($GLOBALS["DBTYPE"]) == "mysql"):
			return $search;
		elseif(strtolower($GLOBALS["DBTYPE"]) == "sql server"):
			return $search2;
		endif;
	else:
		return $search;
	endif;
}
?>