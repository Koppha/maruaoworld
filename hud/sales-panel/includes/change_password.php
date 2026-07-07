<?php
	if(isset($_POST['password_change'])){
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}

		$old_password = mysqli_real_escape_string($db,$_POST['old_password']);
		$new_password_1 = mysqli_real_escape_string($db,$_POST['new_password_1']);
		$new_password_2 = mysqli_real_escape_string($db,$_POST['new_password_2']);
		
		if($old_password == $user_password){
			
			if($new_password_1 == $new_password_2){
				$password_status = "success";
				
				if($db == false){
													
					die("ERROR: Could not connect. " . mysqli_connect_error());
				}
				
				// Attempt update query execution
				$sql="UPDATE users SET  password = '$new_password_1' where user_count ='$user_user_count'";
				
				if(mysqli_query($db, $sql)){
					// successefull message alert
					$password_status = "success";
				}else{
					$password_status = "not-success";;
				}
				
			}else{
				$password_status = "new-not-match";
			}
		}else{
			$password_status = "old-not-match";
		}
		mysqli_close($db);
	}
?>
