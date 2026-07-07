<?php
   include("user.php");
   
    //connecting to database
		$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){
	
			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
		
	//today_date
	$today_last_log_date = date('Y-M-d h:i:s',strtotime('+0 days'));
	
	// Attempt update query execution
	$sql="UPDATE users SET  last_log_in  ='$today_last_log_date' where email ='$login_session'";
	
	if(mysqli_query($db, $sql)){
		
		// successefull message alert
	}else{
		//error message
	}
	
	//include("includes/database-backup.php");

   
   if(session_destroy()) {
      header("Location: ../index.php");
   }
?>