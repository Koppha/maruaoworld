<?php
	if(isset($_POST['increase_qty'.$shopping_card_shopping_count]) || isset($_POST['qty'.$shopping_card_shopping_count])){
	
		$quantity_update = $_POST['qty'.$shopping_card_shopping_count];
		
		//echo "<script> alert('hello kkkk $quantity_update');</script>";
		
		//selecting from stock
			if($db === false){
				die("ERROR: Could not connect. " . mysqli_connect_error());
			}
			$sql = "select * from stock where item_barcode = '$shopping_item_barcode'";
			
			$count = 0;
			
			if(is_numeric($quantity_update) == true){
		
				if($result = mysqli_query($db, $sql)){
			
					if(mysqli_num_rows($result) > 0){
					
						if($row = mysqli_fetch_array($result)){
									
							$selected_item_name = $row['item_name'];
							$selected_item_package_quantity = $row['item_package_quantity'];
							$selected_item_quantity_per_package = $row['item_quantity_per_package'];
							$selected_item_quantity_reminder = $row['item_quantity_reminder'];
							$selected_item_available = $row["item_available"];
							$selected_item_price = $row['item_price'];
							$selected_item_barcode = $row['item_barcode'];
							$selected_item_recorder = $row['item_recorder'];
							$selected_item_reg_date = $row['item_reg_date'];
							$selected_item_status = $row['item_status']; 
							$selected_item_count = $row['item_count'];
							
							$selected_item_overoll_total = $selected_item_quantity_reminder;
							//selecting all selected items from the card for validation of left stock
								$shopping_item_quantity = 0;

								if($db === false){

									die("ERROR: Could not connect. " . mysqli_connect_error());
							
								}
								$sql_recorder = "select sum(item_qty) from shopping_cart where item_barcode = '$selected_item_barcode'";
								
								if($result_recorder = mysqli_query($db, $sql_recorder)){
							
									if(mysqli_num_rows($result_recorder) > 0){
									
										if($row_recorder = mysqli_fetch_array($result_recorder)){
											 		
											$shopping_item_quantity = $row_recorder['sum(item_qty)'] * 1;
										}
									}
								}
								

							//$maximum_qty_available_for_this_item_1 = ($selected_item_overoll_total - ($sales_item_quantity + $lay_buy_item_quantity + $quantity_update));
							$total_sales_quantity_all =	$quantity_update;
							//echo $total_sales_quantity_all;
							//validating availbale stock for sales	
							if($selected_item_available < $quantity_update){
								//$left_items_status_1 = "e felile";
								//echo "e felile";	
								echo "<script type='text/javascript'>load_modal_alert('#myModalFinishItems');</script>";
								echo ("<meta http-equiv='refresh' content='2'>");					
							}
							if($selected_item_available >= $quantity_update){
								$left_items_status_1 = "e teng";
								//echo "e teng";
							}	
							
						}
					}
				}
				//
				if($selected_item_available < $quantity_update){
					//items are finished
				}else if($selected_item_available >= $quantity_update){
				///if(1==1){
					
					if(is_numeric($quantity_update) == true){
						
						if($quantity_update > 0){																				
							// Attempt update query execution
							$sql="UPDATE shopping_cart SET item_qty ='$quantity_update' where shopping_count ='$shopping_card_shopping_count'";
							
							if(mysqli_query($db, $sql)){
								echo ("<meta http-equiv='refresh' content='0'>");
								// successefull message alert
								$update_card_qty_status ="true";

							} else {

								//echo "Error: " . $sql . "<br>" . mysqli_error($MySQLiconn);
								// unsuccessefull message alert
								$update_card_qty_status ="false";
							}
						}else{
							echo ("<meta http-equiv='refresh' content='0'>");
						}
						
					}else{
						$update_card_qty_status ="less_number";
					}
				}
			}else{
				//echo "not a number";
				$invalid_number = "true";
			}
	}
?>
