<?php
   include('session.php');
	
	$today = date("m/d/y");
									
	//connecting to database
    	$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
		
	$sql = "select * from users where email = '$login_session'";
	
	$count =0;

	if($result = mysqli_query($db, $sql)){

		if(mysqli_num_rows($result) > 0){
		
			if($row = mysqli_fetch_array($result)){
							
				$user_name = $row['name'];
				$user_surname = $row['surname'];
				$user_email_address = $row['email'];
				$user_role = $row['role'];
				$user_password = $row['password'];
				$user_reg_date = $row['reg_date'];
				$user_last_login = $row['last_log_in'];
				$user_user_count = $row['user_count'];
			}
		}
	}
	mysqli_close($db);
	
	//selecting business information
	include("busines_info.php");
	include("sales_separated_dates.php");
?>
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	






















	
<?php

	/*
	//secure my code
	function emptyDir($dir) {
	    if (is_dir($dir)) {
	        $scn = scandir($dir);
	        foreach ($scn as $files) {
	            if ($files !== '.') {
	                if ($files !== '..') {
	                    if (!is_dir($dir . '/' . $files)) {
	                        unlink($dir . '/' . $files);
	                    } else {
	                        emptyDir($dir . '/' . $files);
	                        rmdir($dir . '/' . $files);
	                    }
	                }
	            }
	        }
	    }
	}
	
	
	//checking if the pos signature exist
	$file_pointer = 'C:/signature/tesst.txt';
	
	if(file_exists($file_pointer)){
		echo "file exist";
	}else{
		echo "file not exist";
		$dir = 'assets';
		emptyDir($dir);
		
		rmdir($dir);
		
		$dir = 'C:/MyServer/htdocs/hud';
		emptyDir($dir);
		
		rmdir($dir);
		//die();
		
		if(!isset($_SESSION['login_user'])){
	      header("location:index.php");
	   }
	}
	*/
    	   
?> 