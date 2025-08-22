<?php
	/* ======================================================================================================
	---------------------------------------------------------------------------------------------------------
	Author 	: Rahim Pulungan
	Code	: PHP 5
	Title	: Alter Table
	---------------------------------------------------------------------------------------------------------
	
	Formula Alter Table:
	1. Menambahkan kolom (field) baru kedalam table
		alter_table_add_column($tableName, $columnName, $dataType, $dbName);
		CONTOH:
			alter_table_add_column('tbempinfa', 'infoLeave', 'CHAR(20)', 'hr_emp');
			
	2. Merubah kolom (field) yang sudah terdaftar dalam table
		alter_table_change_column($tableName, $oldColumnName, $newColumnName, $dataType, $dbName);
		CONTOH:
			alter_table_change_column('tbempinfa', 'infoLeave', 'countLeave', 'CHAR(20)', 'hr_emp');
			
	3. Merubah Data Type kolom (field) yang sudah terdaftar dalam table
		alter_table_change_type($tableName, $columnName, $dataType, $dbName);
		CONTOH:
			alter_table_change_type('tbempinfa', 'infoLeave', 'VARCHAR(20)', 'hr_emp');
			
	4. Menghapus kolom (field) yang sudah terdaftar dalam table
		alter_table_drop_column($tableName, $columnName, $dbName);
		CONTOH:
			alter_table_drop_column('tbempinfa', 'infoLeave', 'hr_emp');
	====================================================================================================== */
	
	$SCRIPTSQL=""; // Harus ada dan ditaruh paling atas diantara script script lainnya
	
	/* MASUKAN SCRIPT DISINI */			
	// alter_table_add_column('tbempinfa', 'paycoopid', 'VARCHAR(35)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-02 14:32:07
	//  alter_table_add_column('tbempinfa', 'annualleave2', 'VARCHAR(4)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-11 08:18:54
	//  alter_table_add_column('tbempinfa', 'leavecredits2', 'VARCHAR(4)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-11 08:18:54
	//  alter_table_add_column('tbaleavea', 'flagleave', 'VARCHAR(4)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-11 08:18:54
	//  alter_table_change_type('tbempinfa', 'lastname', 'VARCHAR(100)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-24 09:06:13
	//   alter_table_add_column('tbempappointltra', 'flags', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-17 08:05:05
	//    alter_table_add_column('tbtholidaya', 'reliday', 'VARCHAR(5)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 09:48:51
	// alter_table_add_column('tbpayprocessa', 'shift1count', 'VARCHAR(50)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-19 10:56:20
	// alter_table_add_column('tbpayprocessa', 'shift2count', 'VARCHAR(50)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-19 10:56:20
	// alter_table_add_column('tbpayprocessa', 'shift3count', 'VARCHAR(50)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-19 10:56:20
	// $tableName="tbpayportalwa"; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// $dbName="hr_hrms_sgl"; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// $scriptField=array(array("NAME" => "portgrp", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// array("NAME" => "datefr", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// array("NAME" => "datetl", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// array("NAME" => "companyid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// array("NAME" => "strdesc", "TYPE" => "VARCHAR(255)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// array("NAME" => "fixamount", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// array("NAME" => "username", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2016-02-18 14:24:21
	// alter_table_add_column('tbpayshiftalwa', 'datefr', 'DATE', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 13:05:43
	// alter_table_add_column('tbpayshiftalwa', 'datetl', 'DATE', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 13:05:43
	// alter_table_add_column('tbpayshiftalwa', 'strdesc', 'TEXT', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 13:09:26
	// 
	// alter_table_add_column('tbaleavea', 'flagmeal', 'VARCHAR(4)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 14:37:43
	// $tableName="tbpayfunctionalwa"; // Sudah diproses pada tanggal 2016-02-18 15:17:59//
	// $dbName="hr_hrms_sgl"; // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// $scriptField=array(array("NAME" => "functiongrp", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// array("NAME" => "datefr", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// array("NAME" => "datetl", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// array("NAME" => "companyid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// array("NAME" => "strdesc", "TYPE" => "VARCHAR(255)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// array("NAME" => "fixamount", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// array("NAME" => "username", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2016-02-18 15:17:59
	// alter_table_add_column('tbaovertimea', 'flagmeal', 'VARCHAR(4)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 15:46:02
	// $tableName="tbpayvehiclealwa"; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// $dbName="hr_hrms_sgl"; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// $scriptField=array(array("NAME" => "vehiclegrp", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// array("NAME" => "datefr", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// array("NAME" => "datetl", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// array("NAME" => "companyid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// array("NAME" => "strdesc", "TYPE" => "VARCHAR(255)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// array("NAME" => "fixamount", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// array("NAME" => "username", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2016-02-19 08:44:13
	// alter_table_add_column('tbempinfa', 'portoffgrp_allw', 'VARCHAR(50)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 10:59:51
	// alter_table_add_column('tbempinfa', 'fanctgrp_allw', 'VARCHAR(50)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 10:59:51
	// alter_table_add_column('tbempinfa', 'Vehiclegrp_allw', 'VARCHAR(50)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-19 16:13:42
	//  $tableName="tbtseca"; // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  $dbName="hr_hrms_sgl"; // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  $scriptField=array(array("NAME" => "secid", "TYPE" => "VARCHAR(10)", "NULL" => false, "AUTO" => false), ; // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  array("NAME" => "secname", "TYPE" => "VARCHAR(50)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  array("NAME" => "branchfrid", "TYPE" => "VARCHAR(75)", "NULL" => false, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  array("NAME" => "companyid", "TYPE" => "VARCHAR(50)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  array("NAME" => "updated", "TYPE" => "date", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  array("NAME" => "username", "TYPE" => "VARCHAR(10)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  $primaryField="secid,companyid"; // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  alter_table_add_column('tbaovertimea', 'early_in', 'VARCHAR(5)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-29 14:35:38
	//  alter_table_add_column('tbaovertimea', 'early_out', 'VARCHAR(5)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-29 14:35:38
	// alter_table_add_column('tbemptransfera', 'datet_active', 'DATE', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-01 11:03:03
	// alter_table_add_column('tbaovertimea', 'otbreak', 'VARCHAR(5)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-01 11:08:47
	// alter_table_add_column('tbempinfa', 'mkYear', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-01 13:15:48
	// alter_table_add_column('tbempinfa', 'mkMonth', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-01 13:15:48
	// alter_table_add_column('tbempinfa', 'mkDay', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-01 13:15:48
	// alter_table_add_column('tbempinfa', 'mkUpdate', 'DATE', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-01 15:32:01
	// alter_table_add_column('tbempinfa', 'adLeave', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-02 09:47:10
	// alter_table_add_column('tbempinfa', 'adLeaveUpdate', 'DATE', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-02 09:47:10
	// alter_table_add_column('tbtleavea', 'late', 'VARCHAR(5)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-08 13:28:55
	// alter_table_add_column('tbpayloanorda', 'payinstallment', 'VARCHAR(15)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-03-10 15:09:17
	//   $tableName="tbpaycoop"; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   $dbName="hr_hrms_sgl"; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => false, "AUTO" => false), ; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   array("NAME" => "month", "TYPE" => "VARCHAR(2)", "NULL" => false, "AUTO" => false),; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   array("NAME" => "year", "TYPE" => "VARCHAR(5)", "NULL" => false, "AUTO" => false),; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   array("NAME" => "amount", "TYPE" => "VARCHAR(50)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   array("NAME" => "descr", "TYPE" => "text", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   array("NAME" => "update", "TYPE" => "date", "NULL" => true, "AUTO" => false), ; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   array("NAME" => "username", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   $primaryField="empid,month,year"; // Sudah diproses pada tanggal 2016-03-14 09:04:24
	//   create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2016-03-14 09:04:24
	// alter_table_add_column('rptaovertimea', 'divisionid', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 09:33:19
	//  alter_table_add_column('rptaovertimea', 'shiftin', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 16:00:43
	//  alter_table_add_column('rptaovertimea', 'shiftout', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 16:00:43
	//  alter_table_add_column('rptaovertimea', 'splin', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 16:00:43
	//  alter_table_add_column('rptaovertimea', 'splout', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 16:00:43
	//  alter_table_add_column('rptaovertimea', 'actin', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 16:00:43
	//  alter_table_add_column('rptaovertimea', 'actout', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 16:00:43
	//  alter_table_add_column('rptaovertimea', 'shifttype', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 16:00:43
	// alter_table_add_column('rptaovertimea', 'descr', 'VARCHAR(100)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-06 17:42:43
	// alter_table_add_column('tbamonthlytsa', 'otearlys', 'VARCHAR(8)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-12 10:48:56
	// alter_table_add_column('tbamonthlytsa', 'otearlye', 'VARCHAR(8)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-12 10:48:56
	// alter_table_add_column('tbamonthlytsa', 'otafters', 'VARCHAR(8)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-12 10:48:56
	// alter_table_add_column('tbamonthlytsa', 'otaftere', 'VARCHAR(8)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-12 10:48:56
	// alter_table_add_column('rptaovertimea', 'actine', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-12 11:54:43
	// alter_table_add_column('rptaovertimea', 'actoute', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-12 11:54:43
	// alter_table_add_column('tbtramadhana', 'getmeal', 'VARCHAR(20)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-18 10:47:37
	// alter_table_add_column('tbtramadhana', 'cutin', 'VARCHAR(5)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-18 10:47:37
	// alter_table_add_column('tbtramadhana', 'cutout', 'VARCHAR(5)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-18 10:47:37
	// alter_table_add_column('tbtramadhana', 'cutbreak', 'VARCHAR(5)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-18 10:47:37
	// alter_table_add_column('tbtramadhana', 'shift', 'VARCHAR(500)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-18 10:47:37
	// alter_table_add_column('rpt_dailytsa', 'earlyout', 'VARCHAR(10)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-04-22 10:10:46
	// $tableName="tbamealramadhana"; // Sudah diproses pada tanggal 2016-04-18 13:08:32
	// $dbName="hr_hrms_sgl"; // Sudah diproses pada tanggal 2016-04-18 13:08:32
	// $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(50)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-04-18 13:08:32
	// array("NAME" => "startdate", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-04-18 13:08:32
	// array("NAME" => "enddate", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-04-18 13:08:32
	// array("NAME" => "username", "TYPE" => "VARCHAR(50)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-04-18 13:08:32
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-04-18 13:08:32
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2016-04-18 13:08:32
	// alter_table_add_column('rpt_dailytsa', 'break', 'VARCHAR(10)', ' db_hast_dv'); // Sudah diproses pada tanggal 2016-04-26 11:03:25
	// $tableName2="tbsyskl_leave"; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// $dbName2="db_hast_dv"; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// $scriptField2=array(array("NAME" => "empid", "TYPE" => "VARCHAR(24)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "startdate", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "enddate", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "qty", "TYPE" => "numeric(5,2)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "remarks", "TYPE" => "VARCHAR(16)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// create_table($tableName2, $dbName2, $scriptField2, $primaryField); // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// $tableName="tbsyskl_emp"; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// $dbName="db_hast_dv"; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(24)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "userid", "TYPE" => "VARCHAR(15)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "fullname", "TYPE" => "VARCHAR(64)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "spvlevel", "TYPE" => "VARCHAR(128)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "division", "TYPE" => "VARCHAR(128)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// array("NAME" => "title", "TYPE" => "VARCHAR(128)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-05-17 15:46:36
	//echo $tableName.", ".$dbName.", ".$scriptField.", ".$primaryField;exit;
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2016-05-17 15:46:36
	// alter_table_add_column('tbtshifta', 'normal', 'VARCHAR(10)', 'db_hast_dv'); // Sudah diproses pada tanggal 2016-05-17 15:10:53
	// $tableName3="tbatempklola"; // Sudah diproses pada tanggal 2016-05-20 14:52:03
	// $dbName3="db_hast_dv"; // Sudah diproses pada tanggal 2016-05-20 14:52:03
	// $scriptField3=array(array("NAME" => "empid", "TYPE" => "VARCHAR(24)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-05-20 14:52:03
	// array("NAME" => "date", "TYPE" => "VARCHAR(15)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-05-20 14:52:03
	// create_table($tableName3, $dbName3, $scriptField3, $primaryField); // Sudah diproses pada tanggal 2016-05-20 14:52:03
	// alter_table_add_column('tbsyskl_emp', 'shift', 'VARCHAR(10)', ' db_hast_dv'); // Sudah diproses pada tanggal 2016-05-27 14:26:30
	// alter_table_add_column('tbsyskl_emp', 'workarea', 'VARCHAR(128)', ' db_hast_dv'); // Sudah diproses pada tanggal 2016-05-31 16:19:22
	// alter_table_add_column($tableName, $columnName, $dataType, $dbName);
	/* AKHIR SCRIPT */

	alter_table_execute(); // Harus ada dan ditaruh paling bawah diantara script script lainnya



	/* ======================================================================================================
	ANOTHER LIBRABRY
	========================================================================================================
	1. Untuk Menambahkan Table
		create_table($tableName, $dbName, $scriptField, $primaryField)
	
	KETERANGAN:
		-$tableName diisikan nama table yang ingin ditambahkan kedalam database
		-$dbName diisikan nama table yang ingin ditambahkan kedalam database
		-$scriptField berupa array field yang ingin dimasukan pada table
			CONTOH:
				$field1=array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false);
				$field2=array("NAME" => "firstname", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false);
				$scriptField=array($field1, $field2);
		-$primaryField (OPTIONAL) diisikan nama field yang ingin dijadikan PRIMARY KEY
			Apabila lebih dari satu yang akan dijadikan PRIMARY KEY maka diseparate dengan `,`
			CONTOH:
				"field1, field2"

	CONTOH:
		$tableName="tbempinfa";
		$dbName="hr_emp";
		$scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false), 
				   array("NAME" => "firstname", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false);
		$primaryField="empid";
		create_table($tableName, $dbName, $scriptField, $primaryField);

	2. Untuk Menghapus Table
		drop_table($tableName, $dbName)

	KETERANGAN:
		-$tableName diisikan nama table yang ingin ditambahkan kedalam database
		-$dbName diisikan nama table yang ingin ditambahkan kedalam database

	CONTOH:
		$tableName="tbempinfa";
		$dbName="hr_emp";
		drop_table($tableName, $dbName);
	====================================================================================================== */