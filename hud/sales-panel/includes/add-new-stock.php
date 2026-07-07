<?php
	//connecting to database
    	$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}

	//assigning variables from form input 
   	$item_category  = mysqli_real_escape_string($db,$_POST['item_category']);
   	$item_name  = mysqli_real_escape_string($db,$_POST['item_name']);

   	$item_quantity_reminder = mysqli_real_escape_string($db,$_POST['item_quantity_reminder']);
   	//formating qty
   		$item_quantity_reminder = str_ireplace(",", "", $item_quantity_reminder);
	$item_expiry_date = mysqli_real_escape_string($db,$_POST['expiry_date']);
	$item_price = mysqli_real_escape_string($db,$_POST['item_price']);
	//formating price
		$item_price = str_ireplace(",", "", $item_price);
	$item_tax = mysqli_real_escape_string($db,$_POST['item_tax']);
		$item_tax = str_ireplace(",", "", $item_tax);
	
	
	$item_cost_price = mysqli_real_escape_string($db,$_POST['item_cost_price']);
	//formating cost price
		$item_cost_price = str_ireplace(",", "", $item_cost_price);
	
	$item_margin = mysqli_real_escape_string($db, $_POST['item_margin']);
	
	$item_barcode = mysqli_real_escape_string($db,$_POST['item_barcode']);
	$item_recorder = $user_user_count;
	$item_reg_date = date('Y-m-d',strtotime('+0 days'));
	$_SESSION['item_invoice'] = mysqli_real_escape_string($db,$_POST['invoice']);
	
	$item_stock_available = $item_quantity_reminder;
	//inserting zero available balance in shop but add actual balance in store room
	$item_stock_available_in_shop = 0;
	
	//calculating unit price
	$item_unit_cost_price = $item_cost_price / $item_stock_available;
	$item_final_name = $item_name;
	
	//calculating predicted price
	$item_price_predicted = ($item_cost_price / $item_stock_available);
	$item_price_predicted = $item_price_predicted + ($item_price_predicted * 0.25);

	// checking the numeric values validation
	if(is_numeric($item_quantity_reminder) == true && is_numeric($item_price) == true && is_numeric($item_tax) == true && is_numeric($item_cost_price) == true){
		
		$sql="INSERT INTO stock
		(item_category, item_name, item_quantity_reminder, item_available, item_available_previous, item_price, item_previous_selling_price, item_price_predicted, item_stock_price, item_cost_price, item_unit_cost_price,item_previous_cost_price, item_previous_unit_cost_price, item_barcode, item_recorder, item_reg_date, item_expiry_date, item_status, item_tax, item_margin) VALUES
		('$item_category', '$item_final_name', '$item_quantity_reminder', '$item_stock_available', '$item_stock_available','$item_price', '$item_price', '$item_price_predicted','', '$item_cost_price', '$item_unit_cost_price', '$item_cost_price', '$item_unit_cost_price', '$item_barcode', '$item_recorder', '$item_reg_date', '$item_expiry_date', 'Active', '$item_tax', '$item_margin')";
				
		if (mysqli_query($db, $sql)) {
			$adding_item_status = "true";
	
			//insert into stock invoice
				$sql_invoice = "INSERT INTO stock_invoice 
				(item_name, item_available, item_barcode, item_recorder, item_reg_date, item_invoice, item_cost_price) VALUES
				('$item_final_name', '$item_stock_available','$item_barcode', '$item_recorder', '$item_reg_date', '$_SESSION[item_invoice]', '$item_cost_price')";
						
				if (mysqli_query($db, $sql_invoice)) {
					$adding_item_status = "true";
				}else{
					echo "Error: " . $sql . "<br>" . mysqli_error($sql_invoice);
					//$adding_item_status = "false";
					//$_SESSION['read_barcode_session'] = "none";
				}
	
		}else{
			echo "Error: " . $sql . "<br>" . mysqli_error($db);
			$adding_item_status = "false";
		}
	}else{
		$adding_item_status = "false_num";
	}	
	mysqli_close($db);
?> 


<?php
	/*
   	//assigning variables from form input 
	$item_name  = mysqli_real_escape_string($db,$_POST['item_name']);
	$item_package_quantity = mysqli_real_escape_string($db,$_POST['item_package_quantity']);
	$item_quantity_per_package = mysqli_real_escape_string($db,$_POST['item_quantity_per_package']);
	$item_quantity_reminder = mysqli_real_escape_string($db,$_POST['item_quantity_reminder']);
	$item_expiry_date = mysqli_real_escape_string($db,$_POST['expiry_date']);
	$item_price = mysqli_real_escape_string($db,$_POST['item_price']);
	
	//formating price
		$item_price = str_ireplace(",", "", $item_price);
		
	$item_stock_price = mysqli_real_escape_string($db,$_POST['item_stock_price']);
	//formating stock price
		$item_stock_price = str_ireplace(",", "", $item_stock_price);
	
	$item_cost_price = mysqli_real_escape_string($db,$_POST['item_cost_price']);
	//formating price
		$item_cost_price = str_ireplace(",", "", $item_cost_price);
	
	$item_barcode = mysqli_real_escape_string($db,$_POST['item_barcode']);
	$item_recorder = $user_user_count;
	$item_reg_date = date('Y-m-d',strtotime('+0 days'));
	$_SESSION['item_invoice'] = mysqli_real_escape_string($db,$_POST['invoice']);
	
	$item_stock_available = ($item_package_quantity * $item_quantity_per_package) + $item_quantity_reminder;
	//inserting zero available balance in shop but add actual balance in store room
	$item_stock_available_in_shop = 0;
	
	//calculating unit price
	$item_unit_cost_price = $item_cost_price / $item_stock_available;
	$item_final_name = $item_name;
	
	//calculating predicted price
	$item_price_predicted = ($item_cost_price / $item_stock_available);
	$item_price_predicted = $item_price_predicted + ($item_price_predicted * 0.25);
	
	// checking the numeric values validation
	if(is_numeric($item_package_quantity) == true && is_numeric($item_quantity_per_package) == true && is_numeric($item_quantity_reminder) == true && is_numeric($item_price) == true && is_numeric($item_stock_price) == true){
		
		$sql="INSERT INTO stock 
		(item_name, item_package_quantity, item_quantity_per_package, item_quantity_reminder, item_available, item_available_previous, item_price, item_previous_selling_price, item_price_predicted, item_stock_price, item_cost_price, item_unit_cost_price,item_previous_cost_price, item_previous_unit_cost_price, item_barcode, item_recorder, item_reg_date, item_expiry_date, item_status) VALUES
		('$item_final_name', '$item_package_quantity', '$item_quantity_per_package', '$item_quantity_reminder', '$item_stock_available_in_shop', '$item_stock_available_in_shop','$item_price', '$item_price', '$item_price_predicted','$item_stock_price', '$item_cost_price', '$item_unit_cost_price', '$item_cost_price', '$item_unit_cost_price', '$item_barcode', '$item_recorder', '$item_reg_date', '$item_expiry_date', 'Active')";
				
		if (mysqli_query($db, $sql)) {
			$adding_item_status = "true";
			
			/* high lighted because the shop has store room
			
			//insert into stock invoice
				$sql_invoice = "INSERT INTO stock_invoice 
				(item_name, item_package_quantity, item_quantity_per_package, item_available, item_barcode, item_recorder, item_reg_date, item_invoice, item_cost_price) VALUES
				('$item_final_name', '$item_package_quantity', '$item_quantity_per_package', '$item_stock_available','$item_barcode', '$item_recorder', '$item_reg_date', '$_SESSION[item_invoice]', '$item_cost_price')";
						
				if (mysqli_query($db, $sql_invoice)) {
					$adding_item_status = "true";
					$_SESSION['read_barcode_session'] = "none";
				}else{
					echo "Error: " . $sql . "<br>" . mysqli_error($sql_invoice);
					//$adding_item_status = "false";
					//$_SESSION['read_barcode_session'] = "none";
				}
			$_SESSION['read_barcode_session'] = "none";
			* //
	
		}else{
			//echo "Error: " . $sql . "<br>" . mysqli_error($db);
			$adding_item_status = "false";
			$_SESSION['read_barcode_session'] = "none";
		}
	}else{
		$adding_item_status = "false_num";
	}	*/
?> 