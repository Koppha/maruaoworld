<?php
									
	//connecting to database
    	$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
	$today_sles_date = date("Y-m-d");
	$my_daily_sales = 0;
	$sql_my = "SELECT * FROM sales WHERE sales_trasaction_clerck = '$user_user_count' AND sales_transaction_date = '$today_sles_date'";
	
	if($result = mysqli_query($db, $sql_my)){

		if(mysqli_num_rows($result) > 0){
		
			while($row = mysqli_fetch_array($result)){
							
				$today_sales_item_price =  $row['sales_item_price'];
				$today_sales_item_quantity = $row['sales_item_quantity'];
				
				$my_daily_sales = $my_daily_sales + ($today_sales_item_price * $today_sales_item_quantity);
			}
		}
	}
	mysqli_close($db);
    	   
?> 