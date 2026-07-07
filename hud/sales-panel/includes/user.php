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
