<?php
	//making sales
	if(isset($_POST['submit_transaction'])){
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}
												
			//formating money input for calculations
			$received_cash_amount = 0;//str_ireplace(",", "", $received_cash_amount);
			$_SESSION['reprint_cash'] = $received_cash_amount;
			$_SESSION['total_cost'] = $total_items_price_1;
			$_SESSION['total_discount'] = $total_discount;
			
			$_SESSION['customer_name'] = mysqli_real_escape_string($db, $_POST['customer_name']);
			
		
		$payment_method = "CASH";

		//$checking_received_and_discount = $received_cash_amount + $total_discount;

		
		$submit_trasaction_status = "true";
		
		//generating slip code
		$item_sales_date = date('Y-m-d',strtotime('+0 days'));
		$item_sales_time = date('Y-m-d H:i:s',strtotime('- 0 hours'));
		$item_slip_number = date('mdiyhs',strtotime('+0 days')) + rand(1,10);
		$_SESSION['reprint_quote'] = $item_slip_number;
		//$item_sales_time = 0;

		$sql = "select * from shopping_cart where sales_date = '$today_date_is' and ckerck_reference = '$user_user_count'";
		
		$i = 0;
	
		if($result = mysqli_query($db, $sql)){
	
			if(mysqli_num_rows($result) > 0){
			
				while($row = mysqli_fetch_array($result)){
					 
					$shopping_card_item_name = mysqli_real_escape_string($db,$row['item_name']);
					$shopping_card_item_qty = $row['item_qty'];
					$shopping_card_item_barcode = $row['item_barcode'];
					$shopping_card_sales_discount = $row['sales_discount'];
					$original_price = $row['item_price'];
					$shopping_card_item_price = $row['item_price'] - $shopping_card_sales_discount;
					
					$shopping_card_item_profit = $row['item_profit'];
					$shopping_card_shopping_count = $row['shopping_count'];
					$shopping_card_sales_status = $row['sales_status'];
					$shopping_card_sales_tax = $row['sales_tax'];
					
					//calculating discount
											
					//inserting into the sales table
			                            		
            		$sql="INSERT INTO quotatons 
					(sales_item, sales_item_barcode, sales_item_quantity, original_price, sales_item_price, sales_discount, sales_item_profit,sales_transaction_date, sales_date_time, sales_year, sales_month, sales_trasaction_clerck, sales_slip_number, sales_payment_method, sales_tax) VALUES
					('$shopping_card_item_name', '$shopping_card_item_barcode', '$shopping_card_item_qty', '$original_price', '$shopping_card_item_price', '$shopping_card_sales_discount', '$shopping_card_item_profit','$item_sales_date', '$item_sales_time', '$sales_separated_year', '$sales_separated_month', '$user_user_count', '$item_slip_number', '$payment_method', '$shopping_card_sales_tax')";
							
					if (mysqli_query($db, $sql)) {
					
						$submit_trasaction_status = "true";
									
					}else{
						echo "Error: " . $sql . "<br>" . mysqli_error($db);
						$submit_trasaction_status = "false";														
					}
		
				}
			}
		}										
		
		//clearing the shopping card after submiting into the sale table
			$sql_cleare_cart = "DELETE FROM shopping_cart where sales_date = '$today_date_is' and ckerck_reference = '$user_user_count'";
	
			if(mysqli_query($db, $sql_cleare_cart)){
				$submit_trasaction_status = "true";
				echo "<script>load_modal_alert('#myModalChange')</script>";
			}else{
				//echo "Error: " . $sql . "<br>" . mysqli_error($db);
				$submit_trasaction_status = "false";
			}
	}
?>

<!-- sale notification modal>
	<!-- show change modal-->
    	<div class="modal fade" id="myModalChange" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" id="slipe">
                <div class="modal-content">
                	<form method="post" enctype="multipart/form-data">
                		<div class="modal-header text-center">
                            <h4 class="modal-title" id="myModalLabel"><i class="glyphicon glyphicon-ok"></i> Transaction Done</h4>
                        </div>
                        <div class="modal-body">
	                        <ul class="list-group">
	                        	<h4>Quotation Created Successfully</h4>
	                        </ul>	
	                    </div>		                            
                        <div class="modal-footer">
                            <a class="btn-sm btn-success pull-right" href="pos_qoutation_panel.php" onclick="printDiv('re_print_slip');"><i class="glyphicon glyphicon-ok"></i> Done</a>
                        </div>	                   
                	</form>
                </div>
            </div>
        </div>
        <!-- end of modal-->
        
	<!-- clear slip refund modal-->
    	<div class="modal fade" id="myModalLessCash" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" id="slipe">
                <div class="modal-content">
                	<form method="post" enctype="multipart/form-data">
                		<div class="modal-header text-center">
                            <h4 class="modal-title" id="myModalLabel"><i class="glyphicon glyphicon-ok"></i> Transaction Error</h4>
                        </div>
                        <div class="modal-body">
	                        <h4><i class="fa fa-warning"></i> YOU HAVE ENTERED LESS CASH</h4>	
	                    </div>		                            
                        <div class="modal-footer">
                            <a class="btn-sm btn-success pull-right" href="pos_qoutation_panel.php"><i class="glyphicon glyphicon-ok"></i> Done</a>
                        </div>	                   
                	</form>
                </div>
            </div>
        </div>
        <!-- end of modal-->

