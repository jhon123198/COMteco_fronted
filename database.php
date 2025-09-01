<?php
	class Database
	{
		private static $dbName = 'nodemcu_rfid_iot_projects' ;
		private static $dbHost = 'localhost' ;
		//private static $dbUsername = 'theiotprojects';
		//private static $dbUserPassword = 'theiotprojects.com';
		 
	    private static $dbUsername = 'root';
		private static $dbUserPassword = '';
		private static $cont  = null;
		 
		public function __construct() {
			die('Init function is not allowed');
		}
		 
		public static function connect()
		{
		   if (null == self::$cont) {
			   try {
				   self::$cont = new PDO(
					   "mysql:host=".self::$dbHost.";"."dbname=".self::$dbName, 
					   self::$dbUsername, 
					   self::$dbUserPassword
				   );
				   self::$cont->exec("SET NAMES 'utf8mb4'");
				   self::$cont->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
			   } catch(PDOException $e) {
				   die($e->getMessage()); 
			   }
		   }
		   return self::$cont;
		}
		 
		public static function disconnect()
		{
			self::$cont = null;
		}
	}
?>
