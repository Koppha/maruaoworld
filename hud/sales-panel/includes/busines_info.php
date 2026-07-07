<?php
	
	$today = date("m/d/y");

	//connecting to database
    	$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
		
	$sql = "select * from system_settings";
	
	$count =0;

	if($result = mysqli_query($db, $sql)){

		if(mysqli_num_rows($result) > 0){
		
			if($row = mysqli_fetch_array($result)){
							
				$busines_name  = $row['busines_name'];
				$business_name_shortcut = $row['business_name_short_cut'];
				$business_address = $row['business_address'];
				$business_phone_1 = $row['business_phone_1'];
				$business_phone_2 = $row['business_phone_2'];
				$business_motto = $row['business_motto'];
				$business_sales_markup = $row['business_sales_markup'];
					$business_sales_markup_1 = $business_sales_markup / 100;			
				$bussiness_stock_price = $row['bussiness_stock_price'];
				$business_lay_buy = $row['business_lay_buy'];
				$business_credit = $row['business_credit'];
				$business_count = $row['business_count'];
			}
		}
	}
    
	mysqli_close($db);   
?> 