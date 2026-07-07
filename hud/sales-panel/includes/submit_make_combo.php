<?php
	//making sales
	if(isset($_POST['submit_transaction'])){
		//connecting to database
			$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
		
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}

		$enter_combo_barcode = mysqli_real_escape_string($db,$_POST['enter_combo_barcode']);
		$received_cash_amount = mysqli_real_escape_string($db,$_POST['enter_cash']);
			//formating money input for calculations
			$received_cash_amount = str_ireplace(",", "", $received_cash_amount);
			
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
					$shopping_card_item_price = $row['item_price'];
					$shopping_card_item_profit = $row['item_profit'];
					$shopping_card_shopping_count = $row['shopping_count'];
					$shopping_card_sales_status = $row['sales_status'];
					$shopping_card_sales_tax = $row['sales_tax'];
											
					//inserting into the sales table
			                            		
            		$sql_combo = "INSERT INTO make_combo_sales 
					(combo_barcode, combo_item_barcode, combo_item_qty, combo_price) VALUES
					('$enter_combo_barcode', '$shopping_card_item_barcode', '$shopping_card_item_qty', '$received_cash_amount')";
							
					if(mysqli_query($db, $sql_combo)){
						$submit_trasaction_status = "true";
						//echo "<script>load_modal_alert('#myModalChange')</script>";
					}else{
						//echo "Error: " . $sql . "<br>" . mysqli_error($db);
						$submit_trasaction_status = "false";
					}
		
				}
			}
		}
								
		//insert on to the stock
			include("add-new-combo.php");
		
		mysqli_close($db);				
	}
?>

<!-- sale notification modal>
	<!-- show change modal-->
    	<div class="modal fade" id="myModalChange" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" id="slipe">
                <div class="modal-content">
                	<form method="post" enctype="multipart/form-data">
                		<div class="modal-header text-center">
                            <h4 class="modal-title" id="myModalLabel"><i class="glyphicon glyphicon-ok"></i> Combo Box Creation Alert</h4>
                        </div>
                        <div class="modal-body">
	                        <h4>Combo Created Successfully</h4>	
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
                            <h4 class="modal-title" id="myModalLabel"><i class="fa fa-warning"></i> Transaction Error</h4>
                        </div>
                        <div class="modal-body">
	                        <h4><i class="fa fa-warning"></i> Combo Cannot Be Created, Please Contact System Support</h4>	
	                    </div>		                            	                   
                	</form>
                </div>
            </div>
        </div>
        <!-- end of modal-->

