<?php			
	if(isset($_POST['read_barcode']) || isset($_POST['search_item_button'])){
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}
												
		$get_barcode = mysqli_real_escape_string($db,$_POST['read_barcode']);
		
		//selecting from stock
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
		$sql = "select * from stock where item_barcode = '$get_barcode' or item_name = '$get_barcode'";
		
		$count = 0;
	
		if($result = mysqli_query($db, $sql)){
	
			if(mysqli_num_rows($result) > 0){
			
				if($row = mysqli_fetch_array($result)){
					 		
					$selected_item_name = mysqli_real_escape_string($db,$row['item_name']);
					$selected_item_package_quantity = $row['item_package_quantity'];
					$selected_item_quantity_per_package = $row['item_quantity_per_package'];
					$selected_item_quantity_reminder = $row['item_quantity_reminder'];
					$selected_item_available = $row["item_available"];
					$selected_item_price = $row['item_price'];
					$selected_item_unit_cost_price = $row['item_unit_cost_price'];
					$selected_item_barcode = $row['item_barcode'];
					$selected_item_recorder = $row['item_recorder'];
					$selected_item_reg_date = $row['item_reg_date'];
					$selected_item_status = $row['item_status']; 
					$selected_item_tax = $row['item_tax'];
					$selected_item_count = $row['item_count'];
					
					$item_calculated_tax = $selected_item_tax / 100 * $selected_item_price;
					
					$sales_status = $selected_item_status;
						
					//checking for sale items
						$selected_item_available_sales = $row['item_available_sales'];
						$selected_item_sales_price = $row['item_sales_price'];
						$selected_item_sales_end_date = $row['item_sales_end_date'];
						
						//validating for saling items
							if(($today_date_is <= $selected_item_sales_end_date) && ($selected_item_available_sales > 0)){
								
								$selected_item_price = $selected_item_sales_price;
								$sales_status = "yes";
							}
					
					//calculating profit per item
					$selected_item_profit = $selected_item_price - $selected_item_unit_cost_price;

					//selecting all from sales in order to check if item is finished or not
						$sales_item_quantity = 0;
						
						if($db === false){

							die("ERROR: Could not connect. " . mysqli_connect_error());
					
						}
						$sql_recorder = "select sum(sales_item_quantity) from sales where sales_item_barcode = '$selected_item_barcode'";
						
						if($result_recorder = mysqli_query($db, $sql_recorder)){
					
							if(mysqli_num_rows($result_recorder) > 0){
							
								if($row_recorder = mysqli_fetch_array($result_recorder)){
									 		
										$sales_item_quantity = $row_recorder['sum(sales_item_quantity)'] * 1;
									
								}
							}
						}
					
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
																			
					$total_sales_quantity_all =	$shopping_item_quantity + 1;
					//$maximum_qty_available_for_this_item = $selected_item_overoll_total + $shopping_item_quantity + 1;
					
					//validating availbale stock for sales	
					if($selected_item_available <= 0 || $selected_item_available < $total_sales_quantity_all){
						$left_items_status = "e felile";
						echo "<script type='text/javascript'>load_modal_alert('#myModalFinishItems');</script>";
						//$left_items_status = "e teng";
						
						//echo "e felile";						
					}
					if($selected_item_available > 0 && $selected_item_available >= $total_sales_quantity_all){
						$left_items_status = "e teng";
						//echo "e teng";
					}
					//checking whether item is active or not
					if($left_items_status == "e teng"){
					
						//if item is not deleted
						$add_to_card_status = "active";
						
						//checking is scanned item is already added to the shopping card
                		if($db === false){

							die("ERROR: Could not connect. " . mysqli_connect_error());
					
						}
						$sql_already_added = "select * from shopping_cart where item_barcode = '$selected_item_barcode' and sales_date = '$today_date_is' and ckerck_reference = '$user_user_count'";
																			
						if($result_already_added = mysqli_query($db, $sql_already_added)){
					
							if(mysqli_num_rows($result_already_added) > 0){
							
								if($row_already_added = mysqli_fetch_array($result_already_added)){
									
									$already_added_item_status = "eteng";
									$already_added_shopping_card_shopping_count = $row_already_added['shopping_count'];
								}
							}														
						}//end of searching already added items to shopping card
						
						//thi commented echo is helipng me to see if item already added or not
						//echo $already_added_item_status; 
						
						if( $already_added_item_status == "none"){
						
							$item_sales_date = date('Y-m-d',strtotime('+0 days'));
                    		$item_slip_number = date('mdiYhs',strtotime('+0 days')) + rand(1,10);
                    		
                    		$sql="INSERT INTO shopping_cart 
							(item_name, item_price, item_price_taxable,item_profit , item_qty, item_barcode, item_reference, ckerck_reference, slip_number, sales_date, sales_status, sales_tax, sales_discount_percent, sales_discount) VALUES
							('$selected_item_name', '$selected_item_price', '$item_calculated_tax', '$selected_item_profit', '1', '$selected_item_barcode', '$selected_item_count', '$user_user_count', '$item_slip_number', '$item_sales_date', '$sales_status', '$selected_item_tax', '0', '0')";
									
							if (mysqli_query($db, $sql)) {
								$add_to_card_status = "true";														
							}else{
								echo "Error: " . $sql . "<br>" . mysqli_error($db);
								$add_to_card_status = "false";														
							}
						}else{
							
							//updating item qty if item is alreaded addet to the card
								// Check connection
								if($db == false){

									die("ERROR: Could not connect. " . mysqli_connect_error());

								}
								
								// Attempt update query execution
								$sql="UPDATE shopping_cart SET item_qty = item_qty + 1 where shopping_count ='$already_added_shopping_card_shopping_count'";
								
								if(mysqli_query($db, $sql)){
									
									// successefull message alert
									$add_to_card_status = "true";

								} else {

									echo "Error: " . $sql . "<br>" . mysqli_error($MySQLiconn);
									// unsuccessefull message alert
									$add_to_card_status = "false";
								}
							
						}//end of already added items or not operations insert or update
						

					}else if($selected_item_status == "Deleted"){
						$add_to_card_status = "deleted";
					}//end of checking whether item is active or not
																
				}else{
					echo "Error: " . $sql . "<br>" . mysqli_error($MySQLiconn);													
					$add_to_card_status = "error!";
				}
			}else{
				$add_to_card_status = "no_availabe";
			}//end of searching items to add them to shoping cart

		}//end of select statement
	}
?>
<!-- menu modal-->
	<div class="modal fade" id="myModalFinishItems" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" id="slipe">
            <div class="modal-content">
            	<form method="post">
            		<div class="modal-header text-center">
                        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-warning"></i> Items Finished</h4>
                    </div>
                    <div class="modal-body">
                    	<h4>item is depleted</h4>
                    </div>
                    <div class="modal-footer">
                        <button class="btn-sm btn-default btn-outline" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                    </div>		                  
            	</form>
            </div>
        </div>
    </div>
    <!-- end of modal-->

