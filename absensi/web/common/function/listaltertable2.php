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
	// alter_table_add_column('tbempinfa', 'portoffgrp_allw', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2016-02-18 10:59:51
	// alter_table_add_column('tbempinfa', 'fanctgrp_allw', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2016-02-18 10:59:51
	// alter_table_add_column('tbempinfa', 'masakerja_allw', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-16 10:57:22
	// alter_table_add_column('tbempinfa', 'additional_allw', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-16 10:59:39
	// alter_table_add_column('tbrctjobsvacancya', 'request_name', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-25 10:20:47
	// alter_table_add_column('tbrctjobsvacancya', 'title_rq', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-25 10:21:58
	// alter_table_add_column('tbrctinterviewa', 'interview_step', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-25 10:41:18
	// alter_table_add_column('tbrctinterviewa', 'status', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-25 10:43:50
	//  alter_table_add_column('tbrctinterviewa', 'description', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-27 10:22:59
	// alter_table_add_column('tbrctassfacanswa', 'resultvalue', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-27 11:02:37
	// alter_table_add_column('tbrctassfacanswa', 'resultconclu', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-27 11:02:37
	// alter_table_add_column('tbrctassfacanswa', 'resultstatus', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-02-27 11:04:37
	// alter_table_change_column('tbrctrequesta', 'requestid', 'requestid', 'VARCHAR(50)', 'hr_emp'); // Sudah diproses pada tanggal 2015-02-27 14:33:46
	// $tableName="tbrctmanpowerplanninga"; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// $scriptField=array(array("NAME" => "mpp_id", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false), ; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_name", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_month_fr", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_month_tl", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_year_fr", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_companyid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_divisionid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_deptid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "mpp_titleid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "username", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// array("NAME" => "status", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// $primaryField=""; // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-03-05 10:07:30
	// alter_table_add_column('tbrctmanpowerplanninga', 'mpp_year_tl', 'CHAR(20)', 'hr_emp'); // Sudah diproses pada tanggal 2015-03-05 10:16:44
	// alter_table_change_column('tbempcertificatea', 'certificate', 'certificate', 'VARCHAR(100)', 'hr_emp'); // Sudah diproses pada tanggal 2015-03-12 16:14:31
	// alter_table_add_column('tbtsys_accessa', 'user_type', 'CHAR(20)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-03-13 14:47:07
	//  $tableName="tbtraconna"; // Sudah diproses pada tanggal 2015-06-04 09:24:22
	//  $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-06-04 09:24:22
	//  $scriptField=array(array("NAME" => "noletter", "TYPE" => "INT", "NULL" => true, "AUTO" => true), ; // Sudah diproses pada tanggal 2015-06-04 09:24:22
	// array("NAME" => "attendee", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-04 09:24:22
	// array("NAME" => "trainingid", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-04 09:24:22
	// array("NAME" => "conclusion", "TYPE" => "TEXT", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-04 09:24:22
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-04 09:24:22
	// array("NAME" => "username", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-06-04 09:24:22
	// $primaryField="noletter"; // Sudah diproses pada tanggal 2015-06-04 09:24:22
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-06-04 09:24:22
	// $tableName="tbtraupload"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// $scriptField=array(array("NAME" => "ID", "TYPE" => "INT", "NULL" => true, "AUTO" => true),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "USER_CODE", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "FILE_NAME", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "FILE_SIZE", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// array("NAME" => "FILE_TYPE", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// $primaryField="ID"; // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-08 14:33:24
	// alter_table_add_column('tbtraupload', 'TRAINING_CODE', 'VARCHAR(100)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbtrarequesta', 'approved2', 'VARCHAR(100)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbtrarequesta', 'acc2', 'VARCHAR(100)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbtrarequesta', 'date_acc2', 'VARCHAR(100)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	//  alter_table_add_column('tbrctrequesta', 'approved2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-09 12:40:21
	//  alter_table_add_column('tbrctrequesta', 'acc2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-09 12:40:21
	//  alter_table_add_column('tbrctrequesta', 'date_acc2', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-09 12:40:21
	//  $tableName="tbapptype"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	//  $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	//  $scriptField=array(array("NAME" => "type_id", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "type_name", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "username", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $primaryField="type_id"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	//  alter_table_execute(); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// /* ======================================================================================================; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// ANOTHER LIBRABRY; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// ========================================================================================================; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// 1. Untuk Menambahkan Table; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// KETERANGAN:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$tableName diisikan nama table yang ingin ditambahkan kedalam database; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$dbName diisikan nama table yang ingin ditambahkan kedalam database; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$scriptField berupa array field yang ingin dimasukan pada table; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// CONTOH:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $field1=array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $field2=array("NAME" => "firstname", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $scriptField=array($field1, $field2); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$primaryField (OPTIONAL) diisikan nama field yang ingin dijadikan PRIMARY KEY; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// Apabila lebih dari satu yang akan dijadikan PRIMARY KEY maka diseparate dengan `,`; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// CONTOH:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// "field1, field2"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// CONTOH:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $tableName="tbempinfa"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $dbName="hr_emp"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false), ; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	//    array("NAME" => "firstname", "TYPE" => "VARCHAR(35)", "NULL" => true, "AUTO" => false); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $primaryField="empid"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// 2. Untuk Menghapus Table; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// drop_table($tableName, $dbName); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// KETERANGAN:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$tableName diisikan nama table yang ingin ditambahkan kedalam database; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// -$dbName diisikan nama table yang ingin ditambahkan kedalam database; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// CONTOH:; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $tableName="tbempinfa"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $dbName="hr_emp"; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// drop_table($tableName, $dbName); // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// alter_table_add_column('tbaprquisa', 'choicef', 'VARCHAR(120)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbaprquisa', 'choiceg', 'VARCHAR(120)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbaprquisa', 'weightf', 'VARCHAR(120)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbaprquisa', 'weightg', 'VARCHAR(120)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbaprquisa', 'quest_type', 'VARCHAR(120)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbaprquisa', 'quest_name', 'VARCHAR(120)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// ====================================================================================================== */; // Sudah diproses pada tanggal 2015-04-10 12:07:27
	// $tableName="tbapptype"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// drop_table($tableName, $dbName); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $tableName="tbaprtypea"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $scriptField=array(array("NAME" => "type_id", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "type_name", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "username", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $primaryField="type_id"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_change_type('tbapredita_quis', 'numberapr', 'VARCHAR(20)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbaprtypea', 'aveValue', 'CHAR(20)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbemptraininga', 'idtraining', 'VARCHAR(20)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbaprempstata', 'idtraining', 'VARCHAR(20)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $tableName="tbaprempstata"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	//  $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "dateapr", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "username", "TYPE" => "VARCHAR(200)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $primaryField=""; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	//  create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbaprempstata', 'aprid', 'VARCHAR(50)', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbempinfa', 'statapr', 'DATE', 'hr_hrms'); // Sudah diproses pada tanggal 2015-06-03 12:06:21
	// alter_table_add_column('tbempinfa', 'aprName', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-24 14:40:25
	// alter_table_add_column('tbrctrequesta', 'education', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-27 10:30:43
	// alter_table_add_column('tbrctrequesta', 'education', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-27 10:30:43
	// alter_table_add_column('tbrctrequesta', 'jobPlace', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-27 10:30:43
	// alter_table_add_column('tbrctrequesta', 'gender', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-27 10:30:43
	// alter_table_add_column('tbrctrequesta', 'gender_YearsMin', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-27 10:30:43
	// alter_table_add_column('tbrctrequesta', 'sectorExp', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-27 10:30:43
	// alter_table_add_column('tbrctrequesta', 'sectorExp_YearsMin', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-27 10:30:43
	// alter_table_add_column('tbrctpersinfa', 'firstTitle', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 09:20:50
	// alter_table_add_column('tbrctpersinfa', 'lastTitle', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 09:20:50
	// alter_table_add_column('tbrctpersinfa', 'homeHp2', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 09:31:28
	//  alter_table_add_column('tbrctpersinfa', 'education_Q1', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 09:52:33
	//  alter_table_add_column('tbrctpersinfa', 'education_Q2', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 09:52:33
	// alter_table_add_column('tbrctpersinfa', 'add_Q1', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:10:43
	// alter_table_add_column('tbrctpersinfa', 'add_Q2', 'VARCHAR(50)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:10:43
	// alter_table_add_column('tbrctpersinfa', 'add_Q3', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:32:06
	// alter_table_add_column('tbrctpersinfa', 'add_Q4', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:32:06
	// alter_table_add_column('tbrctpersinfa', 'add_Q5', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:32:06
	// alter_table_add_column('tbrctpersinfa', 'add_Q6', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:32:06
	// alter_table_add_column('tbrctpersinfa', 'add_Q7', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:32:06
	// alter_table_add_column('tbrctpersinfa', 'add_Q8', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:32:06
	// alter_table_add_column('tbrctpersinfa', 'add_Q9', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:32:06
	// alter_table_add_column('tbrctpersinfa', 'add_Q10', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 10:32:06
	// alter_table_add_column('tbrctpersinfa', 'add_Q11', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-29 12:02:03
	// alter_table_add_column('tbrctpersinfa', 'citizenAddress', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 10:12:04
	// alter_table_add_column('tbrctpersinfa', 'citizenHomeHp', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 10:12:04
	// alter_table_add_column('tbrctpersinfa', 'citizenFax', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 10:36:18
	// alter_table_add_column('tbrcttraininga', 'certificate', 'VARCHAR(10)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 12:08:05
	// $tableName="tbrctorganizna"; // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// $dbName="hr_hrms_emi"; // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// array("NAME" => "organizationName", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// array("NAME" => "year", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// array("NAME" => "position", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// array("NAME" => "organizationType", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// $primaryField=""; // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-04-30 12:23:15
	// alter_table_add_column('tbrctlanguagea', 'speaking', 'VARCHAR(10)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 14:12:01
	// alter_table_add_column('tbrctlanguagea', 'writing', 'VARCHAR(10)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 14:12:01
	// alter_table_add_column('tbrctlanguagea', 'reading', 'VARCHAR(10)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 14:12:01
	// alter_table_add_column('tbrctskillsa', 'level', 'VARCHAR(30)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 14:55:01
	// alter_table_add_column('tbrctfamilya', 'position', 'VARCHAR(30)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 15:18:20
	// alter_table_add_column('tbrctfamilya', 'statusInfo', 'VARCHAR(30)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 15:18:20
	// alter_table_add_column('tbrctexprhista', 'firstposition', 'VARCHAR(30)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-04-30 17:45:39
	// alter_table_add_column('tbrctpersinfa', 'allowance', 'VARCHAR(30)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-04 09:49:44
	// alter_table_add_column('tbrctpersinfa', 'maritalDate', 'Date', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-04 10:15:05
	// alter_table_add_column('tbrctassfacanswa', 'reason1', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-04 11:01:23
	// alter_table_add_column('tbrctassfacanswa', 'reason2', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-04 11:01:23
	// alter_table_add_column('tbrctassfacanswa', 'reason3', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-04 11:01:23
	// alter_table_add_column('tbrctassfacanswa', 'reason4', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-04 11:01:23
	// alter_table_add_column('tbrctassfacanswa', 'otherPosition', 'VARCHAR(30)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-04 11:32:18
	//   $tableName="tbrctdocaa"; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  $dbName="hr_hrms_emi"; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//   $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  array("NAME" => "appraiserid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  array("NAME" => "titleid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  array("NAME" => "positionid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  array("NAME" => "username", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  array("NAME" => "answer1_level", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  array("NAME" => "answer2_level", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  array("NAME" => "answer3_level", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  $primaryField=""; // Sudah diproses pada tanggal 2015-05-05 09:45:49
	//  create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-05-05 09:45:49
	// alter_table_change_type('tbrctinterviewa', 'company_dest', 'VARCHAR(100)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-07 12:11:07
	//  $tableName="tbrctphychaa"; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	//  $dbName="hr_hrms_emi"; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	//  $scriptField=array(array("NAME" => "idCode", "TYPE" => "VARCHAR(30)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	// array("NAME" => "nameCode", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	// array("NAME" => "descr", "TYPE" => "TEXT", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	// array("NAME" => "saranPengembangan", "TYPE" => "TEXT", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	// array("NAME" => "saranProfesi", "TYPE" => "TEXT", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	// array("NAME" => "pasanganPartner", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	// array("NAME" => "username", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-05-09 11:51:54
	//  $primaryField=""; // Sudah diproses pada tanggal 2015-05-09 11:51:54
	//  create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-05-09 11:51:54
	// alter_table_add_column('tbempmemorandum', 'flag', 'VARCHAR(30)', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-18 10:34:57
	// alter_table_add_column('tbempmemorandum', 'date', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-20 09:01:03
	// alter_table_add_column('tbempmemorandum', 'flag2', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-20 10:20:09
	// alter_table_add_column('tbempmistakea', 'flag2', 'TEXT', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-05-20 14:33:08
	// $tableName="tbapr_quisacomp"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "aprid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "numberapr", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "subweightapr", "TYPE" => "SMALLINT(6)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "indicatorapr", "TYPE" => "VARCHAR(150)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "score", "TYPE" => "VARCHAR(150)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "evaluator", "TYPE" => "VARCHAR(25)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "assessmentdate", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "username", "TYPE" => "VARCHAR(16)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $primaryField=""; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $tableName="tbapr_compinda"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $dbName="hr_hrms"; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// $scriptField=array(array("NAME" => "empid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "aprid", "TYPE" => "VARCHAR(20)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "evaluator", "TYPE" => "VARCHAR(25)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// array("NAME" => "username", "TYPE" => "VARCHAR(16)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbempinfa', 'statcompa', 'DATE', 'hr_hrms_emi'); // Sudah diproses pada tanggal 2015-06-03 11:19:28
	// alter_table_add_column('tbempinfa', 'paycoopid', 'VARCHAR(35)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-02 14:32:07
	//  alter_table_add_column('tbempinfa', 'annualleave2', 'VARCHAR(4)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-11 08:18:54
	//  alter_table_add_column('tbempinfa', 'leavecredits2', 'VARCHAR(4)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-11 08:18:54
	//  alter_table_add_column('tbaleavea', 'flagleave', 'VARCHAR(4)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-11 08:18:54
	// alter_table_change_type('tbempinfa', 'lastname', 'VARCHAR(100)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-11 10:25:58
	//   alter_table_add_column('tbempappointltra', 'flags', 'VARCHAR(10)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-17 08:05:05
	//    alter_table_add_column('tbtholidaya', 'reliday', 'VARCHAR(5)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 09:48:51
	// alter_table_add_column('tbpayprocessa', 'shift1count', 'VARCHAR(50)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-19 10:56:20
	// alter_table_add_column('tbpayprocessa', 'shift2count', 'VARCHAR(50)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-19 10:56:20
	// alter_table_add_column('tbpayprocessa', 'shift3count', 'VARCHAR(50)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-19 10:56:20
	// $tableName="tbpayshiftalwa"; // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// $dbName="hr_hrms_sgl"; // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// $scriptField=array(array("NAME" => "shftgrp", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// array("NAME" => "datefr", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// array("NAME" => "datetl", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// array("NAME" => "companyid", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// array("NAME" => "amount", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// array("NAME" => "updated", "TYPE" => "DATE", "NULL" => true, "AUTO" => false),; // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// array("NAME" => "username", "TYPE" => "VARCHAR(100)", "NULL" => true, "AUTO" => false)); // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// create_table($tableName, $dbName, $scriptField, $primaryField); // Sudah diproses pada tanggal 2016-02-18 10:23:41
	// alter_table_drop_column("tbpayshiftalwa", "datefr", "hr_hrms_sgl"); // Sudah diproses pada tanggal 2016-02-18 10:46:46
	// alter_table_drop_column("tbpayshiftalwa", "datetl", "hr_hrms_sgl"); // Sudah diproses pada tanggal 2016-02-18 10:46:46
	// alter_table_add_column('tbpayshiftalwa', 'shftname', 'VARCHAR(100)', 'hr_hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 10:59:51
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
	// alter_table_add_column('tbaleavea', 'flagmeal', 'VARCHAR(4)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 14:37:43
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
	// alter_table_add_column('tbaovertimea', 'flagmeal', 'VARCHAR(4)', 'hrms_sgl'); // Sudah diproses pada tanggal 2016-02-18 15:46:02
	//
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