<?php
	//include("includes/session.php");
	include("includes/user.php");

	if($user_role != "Admin"){
		header("location:pos_sales_panel.php");
		exit();
	}
	
	$_SESSION['focus_on_scan_item'] = "autofocus='autofocus'";
	$_SESSION['focus_on_item_qty'] = "";
	
	$reprint_modal = "myModalReprintSlip";
	$change_modal = "myModalChange";
	if(!isset($_SESSION['reprint'])){
		$_SESSION['reprint'] = "none";
	}
	if(!isset($_SESSION['reprint_cash'])){
		$_SESSION['reprint_cash'] = "none";
	}
	
	if($_SESSION['reprint'] == "none"){
		$reprint_modal = "";
		$change_modal = "";
	}

	
	//sql status alerts
	$add_to_card_status = "none";
	$delete_card_item_status = "none";
	$update_card_qty_status = "none";
	$left_items_status_1 = "none";
	$submit_trasaction_status = "none";
	$already_added_item_status = "none";
	$left_items_status = "none";
	$invalid_number = "none";

	$today_date_is = date('Y-m-d',strtotime('+0 days'));
	
	include("includes/delete_items_shopping_cart.php");
	
	$total_items_price = 0;
	$total_items_price_1 = 0;
	$total_discount = 0;
	
	//calculating total price for making calculations
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}
			
		$sql = "select * from shopping_cart where sales_date = '$today_date_is' and ckerck_reference = '$user_user_count'";
		
		$i = 0;
	
		if($result = mysqli_query($db, $sql)){
	
			if(mysqli_num_rows($result) > 0){
			
				while($row = mysqli_fetch_array($result)){
					 
					$shopping_card_item_name = $row['item_name'];
					$shopping_card_item_qty = $row['item_qty'];
					$shopping_card_item_price = $row['item_price'];
					$shopping_card_shopping_count = $row['shopping_count'];
					$shopping_sales_discount_percent = $row['sales_discount_percent'];
					$shopping_sales_discount = $row['sales_discount'];
					
					$total_items_price_1 = $total_items_price_1 + $shopping_card_item_qty * $shopping_card_item_price;
					$total_discount = $total_discount + $shopping_sales_discount * $shopping_card_item_qty;
				}
			}
		}
		mysqli_close($db);

	
	//clear shopping cart items
		if(isset($_POST['clear_shopping_cart'])){
			//connecting to database
		    	$connecting_object = new MysqlConnect();
				$db = $connecting_object->connect();
				if($db === false){
		
					die("ERROR: Could not connect. " . mysqli_connect_error());
			
				}
				
			//clearing the shopping card after submiting into the sale table
			$sql_cleare_cart = "DELETE FROM shopping_cart where sales_date = '$today_date_is' and ckerck_reference = '$user_user_count'";
	
			if(mysqli_query($db, $sql_cleare_cart)){
				
			}else{
				echo "Error: " . $sql . "<br>" . mysqli_error($db);
			}
			mysqli_close($db);
			//echo ("<meta http-equiv='refresh' content='0'>");
	
		} 

?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from seantheme.com/hud/pos_counter_checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 02 Dec 2022 11:16:37 GMT -->

<head>
	<meta charset="utf-8">
	<title><?php echo $busines_name;?></title>
	<meta content="width=device-width, initial-scale=1" name="viewport">
	<meta content="" name="description">
	<meta content="" name="author">
	
	
    <script src="assets/js/bootstrap.min.js"></script>
	
	
	<link href="assets/css/vendor.min.css" rel="stylesheet">
	<link href="assets/css/app.min.css" rel="stylesheet">
	
	<!-- Custom Fonts -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	
	<link rel="stylesheet"  href="assets/css/jquery-ui.css">
	
	<script src="assets/js/jquery-2.1.4.min.js"></script>
    <script src="assets/js/jquery-1.10.2.min.js"></script>

	
	<script type="text/javascript" src="assets/js/keyboard_tab.js"></script>
	<!-- input field text format-->
    <script src="./cleave.js-master/dist/cleave.min.js"></script>
	<script src="./cleave.js-master/dist/addons/cleave-phone.i18n.js"></script>
	
	<!-- input field format-->
		<script type="text/javascript">
		
			//modal loading function
        	function load_modal_alert(selectedModalAlert){
			    $(document).ready(function(){
			    
			        $(selectedModalAlert).modal('show');
			    });
			}
			//load_modal_alert('#myModalClearShoppingBasket');
		
			
			
			//number thousand format
			function format_money_input(x){
				//alert("noooo");
				var cleave = new Cleave(x, {
				    numeral: true,
				    numeralThousandsGroupStyle: 'thousand'
				});
			}
			//date format
			function format_date(x){
				//alert("noooo");
				var cleave = new Cleave(x, {
				    date: true,
				    delimiter: '-',
				    datePattern: ['Y', 'm', 'd']
				});
			}
			
			//number thousand format
			function format_money_input_2(x){
				//alert("noooo");
				var cleave = new Cleave(x, {
				    numeral: true,
				    numeralThousandsGroupStyle: 'thousand'
				});
			}
			
			//setting search product buttun active after every modal
			function setSearchfieldActive(e){
				
				if($('#myModalChange').is(':visible')){
					//alert('Modal not visible');
					
					//getting pressed key
						var pressedKeyCode = e.keyCode;
	    				//window.alert("The key code is: " + e.keyCode);
	    				if(pressedKeyCode == 13){
	    					//var location = "cash_sales_panel.php";
	    					printDiv('re_print_slip');
	    					location.reload();
	    				}else if(pressedKeyCode == 110){
	    					location.reload();
	    				}
				}

			}
			//calling the function setSearchfieldActive
			document.onkeypress = setSearchfieldActive;

			
		</script>
		<script type="text/javascript">
			function printDiv(divName){
								
			     var printContents = document.getElementById(divName).innerHTML;
			     var originalContents = document.body.innerHTML;
			     document.body.innerHTML = printContents;
			     window.print();
			     document.body.innerHTML = originalContents;
			     
			     location.reload();
			}
		</script>
		
		
	<!--//time display-->
		<script type="text/javascript">
			function startTime() {
			  const today = new Date();
			  let h = today.getHours();
			  let m = today.getMinutes();
			  let s = today.getSeconds();
			  m = checkTime(m);
			  s = checkTime(s);
			  document.getElementById('timeshow').innerHTML =  h + ":" + m + ":" + s;
			  setTimeout(startTime, 1000);
			}
			
			function checkTime(i) {
			  if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
			  return i;
			}
		</script>
</head>

<body class="pace-top" onload="startTime()">
	<!-- submit sales Transaction-->
    	<?php
    		
    		include("includes/submit_make_combo.php");
    		
    		include("includes/submit_items_into_shopping_card.php");
    	?>
    
    <!-- modals-->
   		<!-- shoppig basket modal-->
   			<div class="modal" id="myModalClearShoppingBasket">
				<div class="modal-dialog">
			    	<div class="modal-content">
			    		<form method="post">
				      		<div class="modal-header">
				        		<h5 class="modal-title">CLEAR SHOOPIG BASKET</h5>
				        		<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				      		</div>
				      		<div class="modal-body">
				        		<h5>Are you sure to clear items from shopping card?</h5>
				      		</div>
				      		<div class="modal-footer">
				        		<button type="button" class="btn btn-default" data-bs-dismiss="modal">NO</button>
				        		<button type="submit" name="clear_shopping_cart" class="btn btn-outline-theme">YES</button>
				      		</div>
                    	</form>
			    	</div>
				</div>
			</div><!-- end of modal-->
		
		<!-- shoppig basket modal-->
   			<div class="modal" id="myModaAccount">
				<div class="modal-dialog">
			    	<div class="modal-content">
			    		<form method="post">
				      		<div class="modal-header">
				        		<h5 class="modal-title">EDIT PROFILE</h5>
				        		<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				      		</div>
				      		<div class="modal-body">
				        		<label>Current Password</label>
                       			<input type="password" name="old_password" value="" class="form-control input-sm" required="required">
                       			<label>Password:</label>
                       			<input type="password" name="new_password_1" class="form-control input-sm" required="required">
                       			<label>Re-password:</label>
                       			<input type="password" name="new_password_2" class="form-control input-sm" required="required">
				      		</div>
				      		<div class="modal-footer">
				        		<button type="button" class="btn btn-default" data-bs-dismiss="modal">NO</button>
				        		<button type="submit" name="password_change" class="btn btn-outline-theme">SAVE CHANGES</button>
				      		</div>
				      		<?php include("includes/change_password.php");?>
                    	</form>
			    	</div>
				</div>
			</div><!-- end of modal-->
			

	<div id="app" class="app app-content-full-height app-without-sidebar app-without-header">
		<div id="content" class="app-content p-1 ps-xl-4 pe-xl-4 pt-xl-3 pb-xl-3">
			<div id="pos" class="pos pos-vertical card">
				<div class="pos-container card-body">
					<div class="pos-header">
						<div class="logo">
							<a href="sales_daily_sammary_30_days.php">
								<div class="logo-img">
									<i class="fa fa-bars" style="font-size: 1.5rem;"></i>
								</div>
								&nbsp;&nbsp;
							</a> 
							<a href="includes/logout.php">
								<div class="logo-img">
									<i class="fa fa-power-off" style="font-size: 1.5rem;"></i>
								</div>
								
							</a>
							<a href="#">
								<div class="logo-text" style="width:380px">
									<form method="post" name="search_items">
	                    				<div class="input-group input-group-sm flex-nowrap">
											
											<input type="text" class="form-control" id="read_barcode" name="read_barcode" placeholder="Scan barcode or Search name..." onblur="setID(this.id);" autofocus="autofocus" autocomplete="on">
											<button type="submit" name="search_item_button" class="input-group-text btn btn-primary"><i class="bi bi-search"></i></button>
										</div>
							    	</form>
								</div>
							</a>
						</div>
						<div id="timeshow" class="time">00:00</div>
						<div class="nav">
							<div class="nav-item">
								<?php include("includes/sales_daily_total.php");?>
								<a class="nav-link" href="#"><i class="bi bi-cash-coin nav-icon"></i> M <?php echo number_format($my_daily_sales,2);?></a>
							</div>
							<!--div class="nav-item">
								<a class="nav-link" href="pos_table_booking.html">
								<i class="bi bi-calendar-date nav-icon"></i></a>
							</div-->
							<div class="nav-item">
								<a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#myModaAccount">
									<i class="fa fa-user nav-icon"></i> <?php echo $user_name;//." ".$user_surname;?>
								</a>
							</div>
						</div>
					</div>
					<div class="pos-content">
						<div class="pos">
							<div class="pos-container">
								<div class="pos-content h-100">
									<div class="pos-content-container p-3" data-height="100%" data-scrollbar="true">
										<div class="row gx-3">
											<div class="btn-group-sm text-lg-start col-6">
												<input type="text" id="myInput" class="form-control" style="height:30px; width:60%" placeholder="Filter Shopping Basket Products">
											</div>
											<div class="btn-group-sm text-lg-end col-6">
												<h4> <span class="pull-left">CREATE COMBO</span>
													<button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#myModalClearShoppingBasket"><i class="fa fa-times"></i> CANCEL</button>
												</h4>
											</div>
											<br>									
											&nbsp;											
											<table class="table table-condensed table-hover">
												<thead>
		                                			<tr class="bg-primary">
		                                				<th>DESCRIPTION</th>
		                                				<th>Discount</th>
		                                				<th>QTY</th>
		                                				<th>PRICE</th>
		                                				<th>TOTAL</th>
		                                				<th>DEL</th>
		                                			</tr>
		                                		</thead>
		                                		<tbody>
		                                			<?php
				                            			//connecting to database
													    	$connecting_object = new MysqlConnect();
															$db = $connecting_object->connect();
															if($db === false){
													
																die("ERROR: Could not connect. " . mysqli_connect_error());
														
															}
															
														$sql = "select * from shopping_cart where sales_date = '$today_date_is' and ckerck_reference = '$user_user_count' ORDER BY shopping_count DESC";
														
														$i = 0;
														$total_item_price_discount = 0;
														$item_discount = 0;
														$total_item_discount = 0;
														$overall_discount = 0;
														
														if($result = mysqli_query($db, $sql)){
													
															if(mysqli_num_rows($result) > 0){
															
																while($row = mysqli_fetch_array($result)){
																	 
																	$shopping_card_item_name = $row['item_name'];
																	$shopping_card_item_qty = $row['item_qty'];
																	$shopping_card_item_price = $row['item_price'];
																	$shopping_card_shopping_count = $row['shopping_count'];
																	$shopping_item_barcode = $row['item_barcode'];
																	$shopping_sales_discount_percent = $row['sales_discount_percent'];
																	$shopping_sales_discount = $row['sales_discount'];
																	
																	$total_items_price = $total_items_price + $shopping_card_item_qty * $shopping_card_item_price;
																	$total_item_discount = $total_item_discount + $shopping_sales_discount * $shopping_card_item_qty;
																	
																	$i = 1 + $i;
																	
																	//selecting available QTY from stock
																		$sql_avai = "select * from stock where item_barcode = '$shopping_item_barcode'";
														
														
																		if($result_avai = mysqli_query($db, $sql_avai)){
																	
																			if(mysqli_num_rows($result_avai) > 0){
																			
																				if($row_avai = mysqli_fetch_array($result_avai)){
																					 
																					$selected_item_available = $row_avai['item_available'];
																				}
																			}
																		}

					                            	?>
		                                			<tr>
		                                				<td>
		                                					<?php echo $shopping_card_item_name;?><br><?php echo $shopping_item_barcode;?> <b class='text-danger'>(X<?php echo $selected_item_available;?>)</b>
		                                				</td>
		                                				<td style="width:120px">
		                                					<form method="post">
					                            				<div class="input-group input-group-sm flex-nowrap">
																	<input type="text" id="disc_id<?php echo "$i";?>" name="disc<?php echo $shopping_card_shopping_count;?>" type="text" value="<?php echo $shopping_sales_discount_percent;?>" class="form-control" placeholder="DSC" onblur="setID(this.id);" onkeyup="getKey();" required="required" disabled="disabled">
																	<button type="submit" name="increase_disc<?php echo $shopping_card_shopping_count;?>" class="input-group-text btn btn-warning">%</button>
																</div>
																<?php include("includes/add_discount.php");?>
													    	</form>
		                                				</td>
		                                				<td style="width:120px">
		                                					<form method="post">
					                            				<div class="input-group input-group-sm flex-nowrap">
																	<input type="text" id="qty_id<?php echo "$i";?>" name="qty<?php echo $shopping_card_shopping_count;?>" value="<?php echo $shopping_card_item_qty;?>" class="form-control" placeholder="QTY" onblur="setID(this.id);" onkeyup="getKey();" required="required">
																	<button type="submit" name="increase_qty<?php echo $shopping_card_shopping_count;?>" class="input-group-text btn btn-warning ">+</button>
																</div>
																<?php include("includes/add_items_qty_in_shoppig_cart.php");?>
													    	</form>
		                                				</td>
		                                				<td>M <span class="pull-right"><?php echo number_format($shopping_card_item_price,2);?></span></td>
		                                				<td>M <span class="pull-right"><?php echo number_format(($shopping_card_item_qty * $shopping_card_item_price),2);?></span></td>
		                                				<td style="width:50px">
		                                					<form method="post">
		                                						<button class="btn btn-danger btn-sm" name="delete_item<?php echo $shopping_card_shopping_count;?>"> <i class="bi bi-trash-fill"></i> </button>
		                                						<?php include("includes/delete_one_item_shopping_cart.php")?>
		                                					</form>
		                                				</td>
		                                			</tr>	
		                                			<?php
		                                						}
		                                					}
		                                				}
		                                				mysqli_close($db);
		                                			?>	                                			
		                                		</tbody>
											</table>
										</div>
									</div>
								</div>
								
								
								<!-- side bar-->
								<form method="post">
								<div id="pos-sidebar" class="pos-sidebar">
									
									<div class="pos-sidebar-header">
										<div class="title">
											RECEIPT ITEMS:</div>
										<div class="order">
											<b class="text-theme"># <?php echo number_format($i);?></b>
										</div>
									</div>
									<hr class="m-0 opacity-3 text-white" />
									<div class="pos-sidebar-body" data-height="100%" data-scrollbar="true">
										<div class="pos-order py-3">
											<div class="pos-order-product">
												<div class="img w-40px h-40px" style="background-image: url(../assets/img/pos/product-2.html)">
												</div>
												<div class="flex-1uuu">
													<div class="row">
														<div class="col-12">
															<div class="h6 mb-1">Combo Name</div>
														</div>
														<div class="col-12">
															<input type="text" class="form-control input-numeral" placeholder="Enter Combo Name" name="item_name" id="item_name" onblur="setID(this.id);" required="required">
														</div>
													</div>
												</div>
											</div>
										</div>
										
										<div class="pos-order py-3">
											<div class="pos-order-product">
												<div class="img w-40px h-40px" style="background-image: url(../assets/img/pos/product-2.html)">
												</div>
												<div class="flex-1uuu">
													<div class="row">
														<div class="col-12">
															<div class="h6 mb-1">Combo Category</div>
														</div>
														<div class="col-12">
															<select class=" form-select" name="item_category">
						                            			<?php
						                            				//connecting to database
																    	$connecting_object = new MysqlConnect();
																		$db = $connecting_object->connect();
																		if($db === false){
																
																			die("ERROR: Could not connect. " . mysqli_connect_error());
																	
																		}

																	$sql_category = "select * from stock_category ORDER BY category_name ASC";
																
																	if($result_category = mysqli_query($db, $sql_category)){
																
																		if(mysqli_num_rows($result_category)){
																		
																			while($row_category = mysqli_fetch_array($result_category)){
																			
																				$selected_category = $row_category['category_name'];
						                            			?>
						                            				<option><?php echo $selected_category;?></option>
						                            			<?php
						                            			
						                            						}
						                            					}
						                            				}
						                            				mysqli_close($db);
						                            			?>
						                            		</select>
														</div>
													</div>
												</div>
											</div>
										</div>

										
										<div class="pos-order py-3">
											<div class="pos-order-product">
												<div class="img w-40px h-40px" style="background-image: url(../assets/img/pos/product-2.html)">
												</div>
												<div class="flex-1uuu">
													<div class="row">
														<div class="col-12">
															<div class="h6 mb-1">Combo Quantity</div>
														</div>
														<div class="col-12">
															<input type="text" class="form-control input-numeral" placeholder="Enter Combo Qty" name="item_quantity_reminder" id="item_quantity_reminder" onblur="setID(this.id);" onkeyup="format_money_input(this)" required="required">
														</div>
													</div>
												</div>
											</div>
										</div>
										
										<div class="pos-order py-3">
											<div class="pos-order-product">
												<div class="img w-40px h-40px" style="background-image: url(../assets/img/pos/product-2.html)">
												</div>
												<div class="flex-1uuu">
													<div class="row">
														<div class="col-12">
															<div class="h6 mb-1">Combo Price</div>
														</div>
														<div class="col-12">
															<input type="text" class="form-control input-numeral" placeholder="Enter Price" name="enter_cash" id="enter_cash" onblur="setID(this.id);" onkeyup="format_money_input_2(this)" required="required">															
														</div>
													</div>
												</div>
											</div>
										</div>
										
										<div class="pos-order py-3">
											<div class="pos-order-product">
												<div class="img w-40px h-40px" style="background-image: url(../assets/img/pos/product-2.html)">
												</div>
												<div class="flex-1uuu">
													<div class="row">
														<div class="col-12">
															<div class="h6 mb-1">Combo Barcode</div>
														</div>
														<div class="col-12">
															<input type="text" class="form-control input-numeral" placeholder="Enter Barcode" name="enter_combo_barcode" id="enter_combo_barcode" onblur="setID(this.id);" required="required">
														</div>
													</div>
												</div>
											</div>
										</div>
									
									
									</div>
									<div class="pos-sidebar-footer">
										<div class="d-flex align-items-center mb-2">
											<div>
												Subtotal</div>
											<div class="flex-1 text-end h6 mb-0">
												<?php echo number_format($total_items_price,2);?></div>
										</div>
										<div class="d-flex align-items-center">
											<div>
												Discount (%)</div>
											<div class="flex-1 text-end h6 mb-0">
												<?php echo number_format($total_item_discount,2)?></div>
										</div>
										<hr />
										<div class="d-flex align-items-center mb-2">
											<div>
												Total</div>
											<div class="flex-1 text-end h4 mb-0">
												<?php echo number_format(($total_items_price - $total_item_discount),2);?></div>
										</div>
										<div class="mt-3">
											<div class="btn-group d-flex">
												<button type="submit" name="submit_transaction" class="btn btn-outline-dark active rounded-0 w-150px">
													<i class="bi bi-basket2-fill fa-lg"></i>
													<br />
													CREATE COMBO
												</button>
											</div>
										</div>
									</div>
									
								</div>
								</form>
								
							</div>
						</div>
					</div>
				</div>
				<div class="card-arrow">
					<div class="card-arrow-top-left">
					</div>
					<div class="card-arrow-top-right">
					</div>
					<div class="card-arrow-bottom-left">
					</div>
					<div class="card-arrow-bottom-right">
					</div>
				</div>
			</div>
		</div>
		<a class="btn-scroll-top fade" data-toggle="scroll-to-top" href="#">
		<i class="fa fa-arrow-up"></i></a>
	</div>
	
	
	
	 <!--jquery js for outo-complete search-->
    		<?php
			   //include('session.php');
				
				//connecting to database
			    	$connecting_object = new MysqlConnect();
					$db = $connecting_object->connect();
					if($db === false){
			
						die("ERROR: Could not connect. " . mysqli_connect_error());
				
					}
					
				$sql = "select * from stock";
				
				$count =0;
			
				if($result = mysqli_query($db, $sql)){
			
					if(mysqli_num_rows($result) > 0){
					
						while($row = mysqli_fetch_array($result)){
										
							$selected_item_name = $row['item_name'];
							$selected_item_package_quantity = $row['item_package_quantity'];
							$selected_item_quantity_per_package = $row['item_quantity_per_package'];
							$selected_item_price = $row['item_price'];
							$selected_item_barcode = $row['item_barcode'];
							$selected_item_recorder = $row['item_recorder'];
							$selected_item_reg_date = $row['item_reg_date'];
							$selected_item_status = $row['item_status']; 
							$selected_item_count = $row['item_count'];
							
							$item_array[] = $selected_item_name;
							//$item_array[] = $selected_item_barcode;

							//echo json_encode($item_array)."<br>";
						}
					}
				}
				mysqli_close($db);
			        	   
			?> 
			
        <!-- item search outo complete search-->
        <script src="assets/js/jquery-ui.js"></script>
        <script type="text/javascript">
			/*var availableTags = <?php echo json_encode($item_array);?>;
			$( "#read_barcode" ).autocomplete({
				source: availableTags
			});*/
			
			
			$("#read_barcode").autocomplete({ 
			    source: function(request, response) {
			        var results = $.ui.autocomplete.filter(<?php echo json_encode($item_array);?>, request.term);        
			        response(results.slice(0, 10));
			    }
			});
		</script>

	
	<!-- jQuery -->
        <script src="assets/js/jquery.min.js"></script>

	<script type="text/javascript">
		if(window.history.replaceState){
    		window.history.replaceState(null, null, window.location.href);
    	}
	</script>
	
	<script type="text/javascript" src="./cleave.js-master/test/browser/credit-card.js"></script>
	<script type="text/javascript" src="./cleave.js-master/test/browser/phone.js"></script>
	<script type="text/javascript" src="./cleave.js-master/test/browser/date.js"></script>
	<script type="text/javascript" src="./cleave.js-master/test/browser/time.js"></script>
	<script type="text/javascript" src="./cleave.js-master/test/browser/numeral.js"></script>
	<script type="text/javascript" src="./cleave.js-master/test/browser/numeral_2.js"></script>
	<script type="text/javascript" src="./cleave.js-master/test/browser/custom.js"></script>
	
	<script>
	    mocha.run();
	</script>

	
	
	
	<script src="assets/js/vendor.min.js" type="5df239ccf1dccbb63e03904e-text/javascript"></script>
	<script src="assets/js/app.min.js" type="5df239ccf1dccbb63e03904e-text/javascript"></script>
	<!--script src="../assets/js/demo/pos-counter-checkout.demo.html" type="5df239ccf1dccbb63e03904e-text/javascript"></script-->
	<script type="5df239ccf1dccbb63e03904e-text/javascript">
		  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
		  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
		  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
		  })(window,document,'script','../../www.google-analytics.com/analytics.js','ga');
	
		  ga('create', 'UA-53034621-1', 'auto');
		  ga('send', 'pageview');
	
		</script>
	<script data-cf-settings="5df239ccf1dccbb63e03904e-|49" defer src="../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"></script>
	<script crossorigin="anonymous" data-cf-beacon="{&quot;rayId&quot;:&quot;7733a2eabc289cb2&quot;,&quot;version&quot;:&quot;2022.11.3&quot;,&quot;r&quot;:1,&quot;token&quot;:&quot;4db8c6ef997743fda032d4f73cfeff63&quot;,&quot;si&quot;:100}" defer integrity="sha512-0ahDYl866UMhKuYcW078ScMalXqtFJggm7TmlUtp0UlD4eQk0Ixfnm5ykXKvGJNFjLMoortdseTfsRT8oCfgGA==" src="https://static.cloudflareinsights.com/beacon.min.js/vaafb692b2aea4879b33c060e79fe94621666317369993"></script>

</body>
<!-- Mirrored from seantheme.com/hud/pos_counter_checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 02 Dec 2022 11:16:38 GMT -->

</html>
