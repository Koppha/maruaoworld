<?php
   // Check connection
	//connecting to database
    	$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}

	// Attempt delete query execution

	$sql = "DELETE FROM shopping_cart WHERE sales_date != '$today_date_is'";

	if(mysqli_query($db, $sql)){

		//echo "<script type='text/javascript'>alert( 'You Deleted Item' );</script>";
		//$delete_card_item_status = "true";
	} else{		

		//echo "ERROR: Could not able to execute $sql. " . mysqli_error($db);
		//echo "<script type='text/javascript'>alert( 'ERROR: Could not able to execute " . mysqli_error($db)."' );</script>";
		//$delete_card_item_status = "false";
	}
	mysqli_close($db);
?>