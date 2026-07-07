<?php
	//making sales
	if(isset($_POST['submit_transaction'])){
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}
												
		$received_cash_amount = $_POST['enter_cash'];
			//formating money input for calculations
			$received_cash_amount = str_ireplace(",", "", $received_cash_amount);
			$_SESSION['reprint_cash'] = $received_cash_amount;
			$_SESSION['cash_tendered'] = $received_cash_amount;
			$_SESSION['total_cost'] = $total_items_price_1;
			$_SESSION['total_discount'] = $total_discount;
			$_SESSION['custmer_name_sales'] = mysqli_real_escape_string($db, $_POST['customer_name']);

			
		
		$payment_method = mysqli_real_escape_string($db,$_POST['payment_method']);

		if(is_numeric($received_cash_amount) == true && ($total_items_price_1 > 0)){
			$_SESSION['change'] = $received_cash_amount - $total_items_price_1 + $total_discount ;
			//$checking_received_and_discount = $received_cash_amount + $total_discount;
			if($received_cash_amount >= ($total_items_price_1 - $total_discount)){
			
				$submit_trasaction_status = "true";
				
				//generating slip code
				$item_sales_date = date('Y-m-d',strtotime('+0 days'));
				$item_sales_time = date('Y-m-d H:i:s',strtotime('- 0 hours'));
				$item_slip_number = date('mdiyhs',strtotime('+0 days')) + rand(1,10);
				$_SESSION['reprint'] = $item_slip_number;
				//$item_sales_time = 0;
				
				//selecting all from selected items
				if($db === false){
			
					die("ERROR: Could not connect. " . mysqli_connect_error());
			
				}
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
					                            		
	                		$sql="INSERT INTO sales 
							(sales_item, sales_item_barcode, sales_item_quantity, original_price, sales_item_price, sales_discount, sales_item_profit,sales_transaction_date, sales_date_time, sales_year, sales_month, sales_trasaction_clerck, sales_slip_number, sales_payment_method, sales_tax) VALUES
							('$shopping_card_item_name', '$shopping_card_item_barcode', '$shopping_card_item_qty', '$original_price', '$shopping_card_item_price', '$shopping_card_sales_discount', '$shopping_card_item_profit','$item_sales_date', '$item_sales_time', '$sales_separated_year', '$sales_separated_month', '$user_user_count', '$item_slip_number', '$payment_method', '$shopping_card_sales_tax')";
									
							if (mysqli_query($db, $sql)) {
								// Attempt update query execution
								
								//updating sales sammary quantity
									//$summary_daily = 
									$dayitem_primary_key = $shopping_card_item_barcode."-".date("Y-m-d");
									$monthitem_primary_key = $shopping_card_item_barcode."-".date("Y-m");
									
									$calculated_tprice = $shopping_card_item_qty * $shopping_card_item_price;
									
									$item_sales_date = date("Y-m-d");
									
									//insert into daily sales
										$sql_sales_summary_daily ="INSERT INTO sales_summary_daily 
										(sales_date, sales_month, sales_year, sales_item_name, sales_item_barcode, sales_qty, sales_price, sales_discount, sales_item_primary_key) VALUES
										('$item_sales_date', '$sales_separated_month', '$sales_separated_year', '$shopping_card_item_name', '$shopping_card_item_barcode', '$shopping_card_item_qty', '$calculated_tprice', '$shopping_card_sales_discount', '$dayitem_primary_key')";
										if(mysqli_query($db, $sql_sales_summary_daily)){
											
											//inserting into daily sales summary report table
												
										}else{
											//echo "Error: " . $sql_sales_summary_daily . "<br>" . mysqli_error($db);

											$sql_sales_summary_daily_update ="UPDATE sales_summary_daily SET sales_qty = sales_qty + '$shopping_card_item_qty', sales_price = sales_price + '$calculated_tprice', sales_discount = sales_discount + '$shopping_card_sales_discount' where sales_item_primary_key = '$dayitem_primary_key'";
										
											if(mysqli_query($db, $sql_sales_summary_daily_update)){
												//$submit_trasaction_status = "true";
											}else{
												echo "Error: " . $sql_sales_summary_daily_update . "<br>" . mysqli_error($db);
												//$submit_trasaction_status = "false";													
											}
										}
									
									//insert into monthly sales
										
										$sql_sales_summary_monthly ="INSERT INTO sales_summary_monthly 
										(sales_date, sales_month, sales_year, sales_item_name, sales_item_barcode, sales_qty, sales_price, sales_discount, sales_item_primary_key) VALUES
										('$item_sales_date', '$sales_separated_month', '$sales_separated_year', '$shopping_card_item_name', '$shopping_card_item_barcode', '$shopping_card_item_qty', '$calculated_tprice', '$shopping_card_sales_discount', '$monthitem_primary_key')";
										if(mysqli_query($db, $sql_sales_summary_monthly)){
										
											//inserting into monthly sales summary report table
											
										}else{
											//echo "Error: " . $sql_sales_summary_monthly . "<br>" . mysqli_error($db);

											$sql_sales_summary_monthly_update ="UPDATE sales_summary_monthly SET sales_qty = sales_qty + '$shopping_card_item_qty', sales_price = sales_price + '$calculated_tprice', sales_discount = sales_discount + '$shopping_card_sales_discount' where sales_item_primary_key = '$monthitem_primary_key'";
										
											if(mysqli_query($db, $sql_sales_summary_monthly_update)){
												//$submit_trasaction_status = "true";
											}else{
												echo "Error: " . $sql_sales_summary_monthly_update . "<br>" . mysqli_error($db);
												//$submit_trasaction_status = "false";													
											}
										}
													
								
								//making options for select statement
									if($shopping_card_sales_status == "yes"){
										$sql_item_available ="UPDATE stock SET item_available = item_available -'$shopping_card_item_qty', item_available_sales = item_available_sales -'$shopping_card_item_qty' where item_barcode = '$shopping_card_item_barcode'";
									
									}else{
										$sql_item_available ="UPDATE stock SET item_available = item_available -'$shopping_card_item_qty', item_sales_cout = item_sales_cout + '$shopping_card_item_qty' where item_barcode = '$shopping_card_item_barcode'";
									
									}
								if(mysqli_query($db, $sql_item_available)){
									$submit_trasaction_status = "true";
								}else{
									//echo "Error: " . $sql_item_available . "<br>" . mysqli_error($db);
									$submit_trasaction_status = "false";
								}
											
							}else{
								echo "Error: " . $sql . "<br>" . mysqli_error($db);
								$submit_trasaction_status = "false";														
							}
				
						}
					}
				}
				
				//checking if its combo
				if($shopping_card_sales_status == "Combo"){
					
					//selecting all from selected items
						$sql_co = "select * from  make_combo_sales where combo_barcode = '$shopping_card_item_barcode'";
						
						//echo "<script>alert('its combo');</script>";
						if($result_co = mysqli_query($db, $sql_co)){
					
							if(mysqli_num_rows($result_co) > 0){
							
								while($row_co = mysqli_fetch_array($result_co)){
									 $combo_item_barcode = $row_co['combo_item_barcode'];
									 $combo_item_qty = $row_co['combo_item_qty'];
									 
									 //updateing stock by items of combo
										$sql_item_available_com ="UPDATE stock SET item_available = item_available -'$combo_item_qty', item_sales_cout = item_sales_cout + '$combo_item_qty' where item_barcode = '$combo_item_barcode'";
											
										if(mysqli_query($db, $sql_item_available_com)){
											//$submit_trasaction_status = "true";
										}else{
											echo "Error: " . $sql_item_available_com . "<br>" . mysqli_error($db);
											//$submit_trasaction_status = "false";
										}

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
							
			}else{
				$submit_trasaction_status = "little_cash";
				echo "<script>load_modal_alert('#myModalLessCash')</script>";
			}
			
		}else{
			$submit_trasaction_status = "invalid";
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
	                        	<li class="list-group-item">
	                        		Sub Total M <span class="pull-right"><b><?php echo number_format($_SESSION['total_cost'],2);?></b></span>
	                        	</li>
	                        	<li class="list-group-item">
	                        		Discount M <span class="pull-right"><b>- <?php echo number_format($_SESSION['total_discount'],2);?></b></span>
	                        	</li>
	                        	<li class="list-group-item">
	                        		Total M <span class="pull-right"><b><?php echo number_format($_SESSION['total_cost'] - $_SESSION['total_discount'],2);?></b></span>
	                        	</li>
	                        	<li class="list-group-item">
	                        		Cash Tendered M <span class="pull-right"><b><?php echo number_format($_SESSION['cash_tendered'],2);?></b></span>
	                        	</li>
	                        	<li class="list-group-item">
	                        		Change M <span class="pull-right"><b><?php echo number_format($_SESSION['change'],2);?></b></span>
	                        	</li>
	                        </ul>	
	                    </div>		                            
                        <div class="modal-footer">
                            <a class="btn-sm btn-success pull-right" href="pos_sales_panel.php" onclick="printDiv('re_print_slip');"><i class="glyphicon glyphicon-ok"></i> Done</a>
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
                            <a class="btn-sm btn-success pull-right" href="cash_sales_panel.php"><i class="glyphicon glyphicon-ok"></i> Done</a>
                        </div>	                   
                	</form>
                </div>
            </div>
        </div>
        <!-- end of modal-->

