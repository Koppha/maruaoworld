	<div id="re_print_slip" class="col-md-12" style="display:none">
		<div class="receipt">
		  <img alt="" src="logos/logo2.png" class="img-responsive">
		 
		 <div style="font-family:Arial, Helvetica, sans-serif; font-size: 11px; font-weight: lighter;">
			<address>
				<?php echo $business_address;?><br>
				<?php //echo $busines_name;?> Phone <i class="fa fa-phone"></i> +266 <?php echo $business_phone_1." / ".$business_phone_2;?>
			</address>
		 	<span class="h4 text-center">TAX INVOICE</span><br>
		 	<h5>Customer: <span class="pull-right"><?php echo $_SESSION['custmer_name_sales'];?></span></h5>
		 	<h5 class="h5">Receipt No: <span class="pull-right"><?php echo $_SESSION['reprint'];?></span></h5><br>
		 	In Time: <?php echo date("Y-m-d / H:i:s");?>
		 </div>
		 <table width="100%" style="font-family:Arial, Helvetica, sans-serif; font-size: 11px; font-weight: lighter;">
		 	<thead>
		 		<tr>
		 			<th width="60%">Description <br>Qty</th>
		 			<th width="10%"></th>
		 			<th width="15%"><br>Price</th>
		 			<th width="15" class="text-right"><br>Total</th>
		 		</tr>
		 		<tr>
		 			<td colspan="4">
		 				-----------------------------------------------------------------------------------
		 			</td>
		 		</tr>
		 	</thead>
		 	<tbody>
				<?php
					$reprint_slip_number = $_SESSION['reprint'];
					//selecting things to be printed
						//connecting to database
					    	$connecting_object = new MysqlConnect();
							$db = $connecting_object->connect();
							if($db === false){
					
								die("ERROR: Could not connect. " . mysqli_connect_error());
						
							}
									
						$today_date_is = date('Y-m-d',strtotime('+0 days'));
					
						$sql = "select * from sales where sales_slip_number = '$reprint_slip_number'";
						
						$i = 0;
						$total_items_price_1 = 0;
						$total_items_tax_1 = 0;
						$total_items_q_1 = 0;
						$total_items_tax_un_1 = 0;
						$total_items_tax_able_1 = 0;
						$total_taxable_1 = 0;
						$total_items_original_price = 0;
						if($result = mysqli_query($db, $sql)){
					
							if(mysqli_num_rows($result) > 0){
							
								while($row = mysqli_fetch_array($result)){
									 /*
									$shopping_card_item_name = $row['item_name'];
									$shopping_card_item_qty = $row['item_qty'];
									$shopping_card_item_price = $row['item_price'];
									$shopping_card_item_price_taxable = $row['item_price_taxable'];
									$shopping_card_shopping_count = $row['shopping_count'];
									$shopping_item_barcode = $row['item_barcode'];
									$shopping_card_sales_tax = $row['sales_tax'];*/
									
									$shopping_card_item_name = $row['sales_item'];
									$shopping_card_item_qty = $row['sales_item_quantity'];
									$shopping_card_original_price = $row['original_price'];
									$shopping_card_item_price = $row['sales_item_price'];
									$shopping_card_shopping_count = $row['sales_count'];
									$shopping_item_barcode = $row['sales_item_barcode'];
									$shopping_card_sales_tax = $row['sales_tax'];
									$shopping_card_sales_slip_number = $row['sales_slip_number'];
									
									//making totals for original price totals
										$total_items_original_price = $total_items_original_price + $shopping_card_item_qty * $shopping_card_original_price;
										$total_items_tax_1 = $total_items_price * ($shopping_card_sales_tax/100);
									
									//making totals for discount sales totals
										$total_items_price_1 = $total_items_price_1 + $shopping_card_item_qty * $shopping_card_item_price;
										$total_taxable_1 = $total_taxable_1 + ($shopping_card_sales_tax * $shopping_card_item_qty);
										$total_items_tax_1 = $total_items_price * ($shopping_card_sales_tax/100);
									
									$total_items_q_1 = $total_items_q_1 + $shopping_card_item_qty;
					
									$tax_mark = "&nbsp;&nbsp;";
									if($shopping_card_sales_tax == 0){
										$tax_mark = "#";
										$total_items_tax_un_1 = $total_items_tax_un_1 + $shopping_card_item_qty * $shopping_card_item_price;
									}else if($shopping_card_sales_tax != 0){
										$total_items_tax_able_1 = $total_items_tax_able_1 + $shopping_card_item_qty * $shopping_card_item_price;
									}
									
									$i = 1 + $i;
				?>
				<tr>
		 			<td colspan="4"><?php echo $shopping_card_item_name;?></td>
		 		</tr>
		 		<tr>
		 			<td class="text-left"><?php echo $shopping_card_item_qty;?></td>
		 			<td></td>
		 			<td class="text-right"><?php echo number_format($shopping_card_original_price,2);?>&nbsp;&nbsp; </td>
		 			<td class="text-right"><?php echo number_format($shopping_card_original_price * $shopping_card_item_qty,2);?><?php //echo $tax_mark;?></td>
		 		</tr>
		 		<?php
		 		
		 					}
		 				}
		 			}
		 			mysqli_close($db);
		 		?>
		 				
				<tr>
		 			<td colspan="4">
		 				-----------------------------------------------------------------------------------
		 			</td>
		 		</tr>
		 		<!-- subtotal-->
		 		<tr>
		 			<td class="text-left">Sub Total:</td>
		 			<td></td>
		 			<td class="text-right"></td>
		 			<td class="text-right"><?php echo number_format(($total_items_original_price),2);?></td>
		 		</tr>
		 		<!-- discount value-->
		 		<tr>
		 			<td class="text-left">Discount:</td>
		 			<td></td>
		 			<td class="text-right"></td>
		 			<td class="text-right"><?php echo number_format(($total_items_original_price - $total_items_price_1),2);?></td>
		 		</tr>
		 		<!-- total-->
		 		<tr>
		 			<td class="text-left">Total:</td>
		 			<td></td>
		 			<td class="text-right"></td>
		 			<td class="text-right"><?php echo number_format(($total_items_price_1),2);?></td>
		 		</tr>

		 		<!--- round off-->
		 		<tr>
		 			<td class="text-left">Round Off:</td>
		 			<td></td>
		 			<td class="text-right"></td>
		 			<td class="text-right">0.00</td>
		 		</tr>
		 		<!--- taxable-->
		 		<tr>
		 			<td colspan="4">
		 				TAX_CODE: TAXABLE-VAL &nbsp;&nbsp;TAX-VALUE
		 			</td>
		 		</tr>
				<!-- standard vat-->
		 		<tr>
		 			<td class="text-left" colspan="2">Standard VAT</td>
		 			<td class="text-right"><?php echo number_format($total_items_tax_able_1,2);?></td>
		 			<td class="text-right"><?php echo number_format($total_items_tax_able_1 * 0.15,2);?></td>
		 		</tr>
		 		<!-- zero vat-->
		 		<tr>
		 			<td class="text-left">ZERO VAT</td>
		 			<td></td>
		 			<td class="text-right"><?php echo number_format($total_items_tax_un_1,2);?></td>
		 			<td class="text-right">0.00</td>
		 		</tr>
		 		<tr>
		 			<td colspan="4" class="text-right">-------------------------------</td>
		 		</tr>
		 		<!--Total Tax-->
				<tr>
		 			<td class="text-left">TOTAL TAX</td>
		 			<td></td>
		 			<td class="text-right"></td>
		 			<td class="text-right"><?php echo number_format($total_taxable_1,2);?></td>
		 		</tr>
		 		<tr>
		 			<td colspan="3" class="text-left">Total Including VAT:</td>
		 			<td class="text-right"><?php echo number_format(($total_items_price_1),2);?></td>
		 		</tr>
		 		<tr>
		 			<td colspan="4" class="text-right">==================</td>
		 		</tr>
				<!--Total qty-->
				<tr>
		 			<td colspan="2" class="text-left">Total Item Quantity</td>
		 			<td class="text-right"><?php echo number_format($total_items_q_1,0);?></td>
		 			<td class="text-right"></td>
		 		</tr>
		 		<!--Tendered-->
				<tr>
		 			<td colspan="2" class="text-left">Tendered</td>
		 			<td class="text-left"></td>
		 			<td class="text-right"><?php echo number_format($_SESSION['cash_tendered'],2);?></td>
		 		</tr>
		 		<!-- change-->
		 		<tr>
		 			<td colspan="2" class="text-left">Change</td>
		 			<td class="text-left"></td>
		 			<td class="text-right"><?php echo number_format($_SESSION['change'],2);?></td>
		 		</tr>
		 		<tr>
		 			<td colspan="4" class="text-left">Sales Rep - 01 : <?php echo $user_name;?></td>
		 		</tr>
		 	</tbody>
		 </table>
		 <font size="0.3" style="font-family:Arial, Helvetica, sans-serif">
		 	<!--QOUTATION IS VALID FOR SEVEN (7) DAYS-->
		 </font>
		</div>
	</div>
