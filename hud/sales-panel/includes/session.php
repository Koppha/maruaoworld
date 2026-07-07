<?php
   include('config.php');
   
   //connecting to database
    	$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}

   session_start();
   
   date_default_timezone_set('Africa/Maseru');
   
   $user_check = $_SESSION['login_user'];
   
   $ses_sql = mysqli_query($db,"select email from users where email = '$user_check' ");
   
   $row = mysqli_fetch_array($ses_sql,MYSQLI_ASSOC);
   
   $login_session = $row['email'];
   
   if(!isset($_SESSION['login_user'])){
      header("location:index.php");
   }
?>