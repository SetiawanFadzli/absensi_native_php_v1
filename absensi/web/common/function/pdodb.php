<?php
	function connect_db($host, $user, $password, $database, $server){
		if(strtolower($server) == "mysql")
			$dsn = "mysql:host={$host}; dbname={$database}";
		else 
			$dsn = "mssql:host={$host}; dbname={$database}";
		
		$options=array(
						PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
					  );
					
		try {	  
			$GLOBALS["dbh"]=new PDO($dsn, $user, $password);
		} catch (PDOException $e) {
			$GLOBALS["DBERROR"] = "Connection failed: " . $e->getMessage();
		}
	}
	
	function query($query){
		return $GLOBALS["dbh"]->prepare($query);
	}
	
	function sql_query($query){
		$SQL=query($query);
		
		if($SQL->errorCode() > 0){		
			
			return $SQL->execute();
		} else {
			$err = $SQL->errorInfo();
			
			if($GLOBALS["DBERROR"] != "") $GLOBALS["DBERROR"] .= "<br />";
			$GLOBALS["DBERROR"] .= $err[2];
			
			return false;
		}
	}
	
	function fetch_array($link){
		if($link->errorCode() > 0){
			$link->execute();
			
			return $link->fetch();
		} else {
			$err = $link->errorInfo();
			
			if($GLOBALS["DBERROR"] != "") $GLOBALS["DBERROR"] .= "<br />";
			$GLOBALS["DBERROR"] .= $err[2];
			
			return false;
		}
	}
	
	function num_fields($link){
		if($link->errorCode() > 0){
			return $link->fetchColumn();
		} else {
			$err = $link->errorInfo();
			
			if($GLOBALS["DBERROR"] != "") $GLOBALS["DBERROR"] .= "<br />";
			$GLOBALS["DBERROR"] .= $err[2];
			
			return false;
		}
	}
	
	function num_rows($link){
		if($link->errorCode() > 0){
			return $link->rowCount();
		} else {
			$err = $link->errorInfo();
			
			if($GLOBALS["DBERROR"] != "") $GLOBALS["DBERROR"] .= "<br />";
			$GLOBALS["DBERROR"] .= $err[2];
			
			return false;
		}
	}
	
	function field_name($link, $index){
		if($link->errorCode() > 0){
			$col = $link->getColumnMeta($index);
    		$columns[] = $col['name'];
		} else {
			$err = $link->errorInfo();
			
			if($GLOBALS["DBERROR"] != "") $GLOBALS["DBERROR"] .= "<br />";
			$GLOBALS["DBERROR"] .= $err[2];
			
			return false;
		}
	}
	
	function select_query($TABLE, $FIELDS = "*", $WHERE = "", $OTHER = "", $FETCHALL = 0){	
		if(strtolower($GLOBALS["DBTYPE"]) != "sql server"){
			$FIELDS = convert_sql($FIELDS);
			
			$WHERE = convert_sql($WHERE);
		}
	
		$QUERY = "SELECT {$FIELDS} FROM {$TABLE}";
		
		if($WHERE != "") $QUERY .= " WHERE " . $WHERE;
		
		if($OTHER != "") $QUERY .= " " . $OTHER;
		
		$SQL=query($QUERY);
		$SQL->execute();
		
		if($FETCHALL == 1){
			while($r=fetch_array($SQL)){
				$DATA[]=$r;	
			}
			
			if(num_rows($SQL) > 0){
				return $DATA;	
			}
		} else {
			return fetch_array($SQL);
		}
	}
	
	function insert_query($TABLE, $FIELDS, $VALUES){
		if(strtolower($GLOBALS["DBTYPE"]) != "sql server"){
			$FIELDS = convert_sql($FIELDS);
		}
		
		$QUERY = "INSERT INTO {$TABLE} ({$FIELDS}) VALUES ({$VALUES})";
		
		$SQL=query($QUERY);
		$SQL->execute();
		
		if($SQL->errorCode() > 0){
			return true;
		} else {
			$err = $SQL->errorInfo();
			
			if($GLOBALS["DBERROR"] != "") $GLOBALS["DBERROR"] .= "<br />";
			$GLOBALS["DBERROR"] .= $err[2];
			
			return false;
		}
	}	
	
	function update_query($TABLE, $SET, $WHERE){
		if(strtolower($GLOBALS["DBTYPE"]) != "sql server"){
			$SET = convert_sql($SET);
			$WHERE = convert_sql($WHERE);
		}
		
		$QUERY = "UPDATE {$TABLE} SET {$SET}";
		
		if($WHERE != "") $QUERY .= " WHERE " . $WHERE;
		
		$SQL=query($QUERY);
		$SQL->execute();
		
		if($SQL->errorCode() > 0){
			return true;
		} else {
			$err = $SQL->errorInfo();
			
			if($GLOBALS["DBERROR"] != "") $GLOBALS["DBERROR"] .= "<br />";
			$GLOBALS["DBERROR"] .= $err[2];
			
			return false;
		}
	}	