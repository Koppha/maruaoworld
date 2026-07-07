<?php
	if(isset($_POST['password_change'])){
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){

				die("ERROR: Could not connect. " . mysqli_connect_error());

			}

		$old_password = $_POST['old_password'];
		$new_password_1 = $_POST['new_password_1'];
		$new_password_2 = $_POST['new_password_2'];

		//accept either an already-hashed password or a legacy plaintext one
		$old_password_ok = password_verify($old_password, $user_password) || hash_equals($user_password, $old_password);

		if($old_password_ok){

			if($new_password_1 == $new_password_2){
				$password_status = "success";

				if($db == false){

					die("ERROR: Could not connect. " . mysqli_connect_error());
				}

				$new_password_hash = password_hash($new_password_1, PASSWORD_DEFAULT);

				// Attempt update query execution
				$sql="UPDATE users SET  password = '".mysqli_real_escape_string($db, $new_password_hash)."' where user_count ='$user_user_count'";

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
