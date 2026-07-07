<?php
	//assigning variables from form input 
   	$item_name  = mysqli_real_escape_string($db,$_POST['item_name']);
   	$item_category = mysqli_real_escape_string($db, $_POST['item_category']);
	$item_package_quantity = 0;
	$item_quantity_per_package = 0;
	$item_quantity_reminder = mysqli_real_escape_string($db,$_POST['item_quantity_reminder']);
	$item_expiry_date = date('Y-m-d',strtotime('+2 years'));
	$item_price = mysqli_real_escape_string($db,$_POST['enter_cash']);
	$item_tax = 0;
	
	//formating price
		$item_price = str_ireplace(",", "", $item_price);
		
	$item_stock_price = 0;
	//formating stock price
		$item_stock_price = str_ireplace(",", "", $item_stock_price);
	
	$item_cost_price = 0;
	//formating price
		$item_cost_price = str_ireplace(",", "", $item_cost_price);
	
	$item_barcode = mysqli_real_escape_string($db,$_POST['enter_combo_barcode']);
	$item_recorder = $user_user_count;
	$item_reg_date = date('Y-m-d',strtotime('+0 days'));
	
	$item_stock_available = ($item_package_quantity * $item_quantity_per_package) + $item_quantity_reminder;
	//inserting zero available balance in shop but add actual balance in store room
	$item_stock_available_in_shop = 0;
	
	//calculating unit price
	$item_unit_cost_price = 0;
	$item_final_name = $item_name;
	
	//calculating predicted price
	$item_price_predicted = 0;

	$sql_stock = "INSERT INTO stock
	(item_category, item_name, item_package_quantity, item_quantity_per_package, item_quantity_reminder, item_available, item_available_previous, item_price, item_previous_selling_price, item_price_predicted, item_stock_price, item_cost_price, item_unit_cost_price,item_previous_cost_price, item_previous_unit_cost_price, item_barcode, item_recorder, item_reg_date, item_expiry_date, item_status, item_tax) VALUES
	('$item_category', '$item_final_name', '$item_package_quantity', '$item_quantity_per_package', '$item_quantity_reminder', '$item_stock_available', '$item_stock_available','$item_price', '$item_price', '$item_price_predicted','$item_stock_price', '$item_cost_price', '$item_unit_cost_price', '$item_cost_price', '$item_unit_cost_price', '$enter_combo_barcode', '$item_recorder', '$item_reg_date', '$item_expiry_date', 'Combo', '$item_tax')";
			
	if (mysqli_query($db, $sql_stock)) {
		$submit_trasaction_status = "true";
		
		//clearing the shopping card after submiting into the sale table
			$sql_cleare_cart = "DELETE FROM shopping_cart where sales_date = '$today_date_is' and ckerck_reference = '$user_user_count'";
	
			if(mysqli_query($db, $sql_cleare_cart)){
				$submit_trasaction_status = "true";
				echo "<script>load_modal_alert('#myModalChange')</script>";
			}else{
				//echo "Error: " . $sql . "<br>" . mysqli_error($db);
				$submit_trasaction_status = "false";
			}

	}else{
		//echo "Error: " . $sql_stock . "<br>" . mysqli_error($db);
		$submit_trasaction_status = "false";
		echo "<script>load_modal_alert('#myModalLessCash')</script>";
	}	
?> 

