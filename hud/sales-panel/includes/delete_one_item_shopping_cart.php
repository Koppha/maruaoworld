<?php
	if(isset($_POST['delete_item'.$shopping_card_shopping_count])){
		$update_card_qty_status ="none";
		// Check connection
		if($db === false){
			die("ERROR: Could not connect. " . mysqli_connect_error());

		}

		// Attempt delete query execution

		$sql = "DELETE FROM shopping_cart WHERE shopping_count = '$shopping_card_shopping_count'";

		if(mysqli_query($db, $sql)){

			//echo "<script type='text/javascript'>alert( 'You Deleted Item' );</script>";
			$delete_card_item_status = "true";
		} else{		

			//echo "ERROR: Could not able to execute $sql. " . mysqli_error($db);
			//echo "<script type='text/javascript'>alert( 'ERROR: Could not able to execute " . mysqli_error($db)."' );</script>";
			$delete_card_item_status = "false";
		}								
		echo ("<meta http-equiv='refresh' content='0'>");
	}
?>
