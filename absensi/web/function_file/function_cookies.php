<?php
	/*
	=================================================================================================================================
	Created By Secret107; GwPunya Corporation; Author By Rahim Pulungan, Arfiansyah Pulungan
	Copyright � GwPunya, 2011 All Right Reserved
	About Author : The Real Green Hacker
	Description  : Creating Cookies with method Encrypt
	License      : Free
	Type         : PHP 4 Source Code
	=================================================================================================================================
	*/
	
	// Cookies function	
	//if(!function_exists("setMyCookies")){
		function setMyCookies($name="", $value=""){
			if (isset($name)){
				if (isset($value)){
					$name=mychangeChar1($name);
					$value=myEncrypt($value);
				}
				
				setcookie($name, $value, time() + 5400, "/"); // Cookie aktif dalam kurun waktu 1 jam
			}
		}
	//};
	
	/*function setCookies($name="", $value=""){
		if (isset($name)){
			if (isset($value)){
				$name=mychangeChar1(myEncrypt($name));
				$value=myEncrypt($value);
			}
		
			setcookie($name, $value, time() + 10800, "/"); // Cookie aktif dalam kurun waktu 1 jam
		}
	}*/
	
	//if(!function_exists("getMyCookies")){
		function getMyCookies($name=""){
			$value="";
			if (isset($_COOKIE[$name])){
				$name=mychangeChar1($name);
				$value=myDecrypt($_COOKIE[$name]);
			}
			
			
			return $value;
		}
	//};
	
	if(!function_exists("clearMyCookies")){
		function clearMyCookies($name=""){
			if (isset($name)){
				$name=mychangeChar1($name);
				
				setcookie($name, "", time() + 5400, "/");
			}
		}
	};
	// Akhir Cookies function
	
	// Membuat fungsi untuk mengacak nilai
	if(!function_exists("myEncrypt")){
		function myEncrypt($sData, $sKey='hastings'){
			$sResult = '';
			for($i=0;$i<strlen($sData);$i++){
				$sChar    = substr($sData, $i, 1);
				$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
				$sChar    = chr(ord($sChar) + ord($sKeyChar));
				$sResult .= $sChar;
			}
			return my_encode_base64($sResult);
		}
	};
	
	if(!function_exists("myDecrypt")){
		function myDecrypt($sData, $sKey='hastings'){
			$sResult = '';
			$sData   = my_decode_base64($sData);
			for($i=0;$i<strlen($sData);$i++){
				$sChar    = substr($sData, $i, 1);
				$sKeyChar = substr($sKey, ($i % strlen($sKey)) - 1, 1);
				$sChar    = chr(ord($sChar) - ord($sKeyChar));
				$sResult .= $sChar;
			}
			return $sResult;
		}
	};
	
	if(!function_exists("my_encode_base64")){
		function my_encode_base64($sData){
			$sBase64 = base64_encode($sData);
			return strtr($sBase64, '+/', '-_');
		}
	};
	
	if(!function_exists("my_decode_base64")){
		function my_decode_base64($sData){
			$sBase64 = strtr($sData, '-_', '+/');
			return base64_decode($sBase64);
		}
	};
	// Akhir fungsi
	
	// Mengganti karakter huruf yang merusak perintah pemrograman
	if(!function_exists("mychangeChar1")){
		function mychangeChar1($value){
			if(!empty($value)){
				$value=str_replace("=", "__equ", $value);
				$value=str_replace(",", "__com", $value);
				$value=str_replace(";", "__ttkk", $value);
				$value=str_replace("\n", "__brk", $value);
				$value=str_replace("\r", "__nln", $value);
				$value=str_replace("\t", "__tab", $value);
				$value=str_replace("\013", "__13", $value);
				$value=str_replace("\014", "__14", $value);
			}
			
			return $value;
		}
	};
		
	if(!function_exists("mychangeChar2")){
		function mychangeChar2($value){
			if(!empty($value)){
				$value=str_replace("__equ", "=", $value);
				$value=str_replace("__com", ",", $value);
				$value=str_replace("__ttkk", ";", $value);
				$value=str_replace("__brk", "\n", $value);
				$value=str_replace("__nln", "\r", $value);
				$value=str_replace("__tab", "\t", $value);
				$value=str_replace("__13", "\013", $value);
				$value=str_replace("__14", "\014", $value);
			}
			
			return $value;
		}
	};