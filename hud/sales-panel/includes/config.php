<?php
   
	class MysqlConnect{
   
   		private $db_server_name;
   		private $db_username;
   		private $db_password;
   		private $db_name;
   		
   		public function __construct()
	    {
	        $this->db_server_name = "localhost";
	   		$this->db_username = "root";
	   		$this->db_password = "";
	   		$this->db_name = "advanced_pos";
	    }
   		
   		//const $db2 = mysqli_connect(db_server_name,db_username,db_password,db_name);
   		function connect(){
   			$db = mysqli_connect($this->db_server_name,$this->db_username,$this->db_password,$this->db_name);
   			return $db;
   		}
   		
	}
	//echo $db;
?>