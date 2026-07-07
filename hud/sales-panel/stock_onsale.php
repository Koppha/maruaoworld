<?php
	include("includes/user.php");

	if($user_role != "Admin"){
		header("location:pos_sales_panel.php");
		exit();
	}
	
	//sql status alers variables
	$adding_item_status = "none";
	$delete_item_status = "none";
	$recover_item_status = "none";
	$edit_item_status = "none";
	$adding_item_status_1 = "none";
	$merge_item_status = "none";
	$merge_insert_status = "none";
	$sale_item_status = "none";
	
	$generated_barcode = date("imshyd");
	
	if(!isset($_SESSION['item_invoice'])){
		$_SESSION['item_invoice'] = date("idyhms");
	}
	//setting value if barcode session is not available
	if(!isset($_SESSION['read_barcode_session'])){
		$_SESSION['read_barcode_session'] = "none";
	}
	$todaySdate = date("Y-m-d");
	if(!isset($_SESSION['salesqli_query'])){
		$_SESSION['salesqli_query'] = "select * from stock where item_sales_end_date > '$todaySdate' ORDER BY item_count DESC LIMIT 100";
	}
	
	//echo "<script type='text/javascript'>load_modal_stock();</script>";
?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from seantheme.com/hud/layout_collapsed_sidebar.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 02 Dec 2022 11:17:36 GMT -->

<head>
	<meta charset="utf-8" />
	<title>HUD | Modal & Notifications</title>
	<meta content="width=device-width, initial-scale=1" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
	<link href="assets/css/vendor.min.css" rel="stylesheet" />
	<link href="assets/css/app.min.css" rel="stylesheet" />
	
	<script src="assets/js/bootstrap.min.modal.js"></script>
	
	<!-- Custom Fonts -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    
    <link rel="stylesheet" href="assets/css/jquery-ui.css">
    
    
	
	<script src="assets/js/jquery-2.1.4.min.js"></script>
    <script src="assets/js/jquery-1.10.2.min.js"></script>
    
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
			
			//load_modal_alert('#myModal');

					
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
			
			function load_modal_stock(){
			    $(document).ready(function(){
	
			        $("#myModal").modal('show');
			
			    });
			}

			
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

</head>

<body>

<div id="app" class="app app-sidebar-collapsed">
		
	<!-- mai menu-->
	<?php 
		include("system_menu.php");
	?>

	<div id="content" class="app-content">
				
		
		<div class="card mb-3">
			<div class="card-body">
				<h1 class="page-header text-center">MANAGE STOCK ON SALE (CHEAP)</h1>
				<hr class="mb-4" />
				<table style="width:100%;">
					<tbody>
						<tr>
							<th style="width:50%">
								<form method="post">
									<div class="form-group input-group col-md-5 form-inline btn-group-sm text-lg-start col-12">
										<input type="text" placeholder="Filter Item / Search Item" name="searching" id="filterTableInput" class="form-control" >
										<span class="input-group-btn form-inline">
			                                <button class="btn btn-success" type="submit" name="search_item"><i class="fa fa-search"></i></button>
			                            </span>
									</div>
									<?php
									
										if(isset($_POST['search_item'])){
											
											//connecting to database
												$connecting_object = new MysqlConnect();
												$db = $connecting_object->connect();
												if($db === false){
											
													die("ERROR: Could not connect. " . mysqli_connect_error());
											
												}

											$searching_fied = mysqli_real_escape_string($db, $_POST['searching']);
											$_SESSION['salesqli_query'] = "SELECT * FROM stock WHERE item_sales_end_date > '$todaySdate' AND item_name = '$searching_fied' or item_barcode = '$searching_fied'";
											
											mysqli_close($db);
										}
									?>
								</form>
							</th>
							<th style="width:50%">
								<form method="post">
								
	                				<div class="form-group input-group col-md-5 form-inline pull-right">
			                            &nbsp;&nbsp;&nbsp;&nbsp;
			                            <input type="text" id="read_category" name="search_category" class="form-control" placeholder="Search product by category">
			                            <span class="input-group-btn form-inline">
			                                <button class="btn btn-success" type="submit" name="search_item_category"><i class="fa fa-search"></i></button>
			                            </span>
			                        </div>
			                        <?php
			                        	
			                        	if(isset($_POST['search_item_category'])){
			                        		//connecting to database
												$connecting_object = new MysqlConnect();
												$db = $connecting_object->connect();
												if($db === false){
											
													die("ERROR: Could not connect. " . mysqli_connect_error());
											
												}
	
			                        		$searching_for = mysqli_real_escape_string($db,$_POST['search_category']);
			                        		
			                        		$_SESSION['item_category'] = $searching_for;
			                        		
			                        		$_SESSION['salesqli_query'] = "SELECT * FROM stock WHERE item_category = '$searching_for'and item_sales_end_date > '$todaySdate' ORDER BY item_count DESC LIMIT 200";
			                        								                        		
			                        		mysqli_close($db);
			                        	}
			                        ?>
	                			</form>
	
							</th>
						</tr>
					</tbody>
				</table>

				<!-- modals and notification-->
					<!--stock panel-->
								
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
		<div class="clearfix"></div>
		<div class=" " id="print-me">
	
			<table class="table table-hover table-condensed" id="dataTables-example">
            	<thead>
            		<tr class="bg-primary" data-bs-toggle="modal" data-bs-target="#myModal">
            			<th>Item Name</th>
            			<th>Category</th>
            			<th class="text-center">Total On Sale</th>
            			<th class="text-center">Last Date</th>
            			<th class="text-center">On Sale Price</th>
            			<th class="text-center">Barcode</th>
            			<th class="text-center">Action</th>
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
						$sql = $_SESSION['salesqli_query'];
						
						$count = 0;
					
						if($result = mysqli_query($db, $sql)){
					
							if(mysqli_num_rows($result)){
							
								while($row = mysqli_fetch_array($result)){
									$selected_item_category = $row['item_category'];		
									$selected_item_name = $row['item_name'];
									$selected_item_package_quantity = $row['item_package_quantity'];
									$selected_item_quantity_per_package = $row['item_quantity_per_package'];
									$selected_item_quantity_reminder = $row['item_quantity_reminder'];
									$selected_item_available = $row['item_available'];
									$selected_item_available_sales = $row['item_available_sales'];
									$selected_item_available_previous = $row['item_available_previous'];
									$selected_item_item_sales_cout = $row['item_sales_cout'];
									$selected_item_price = $row['item_price'];
									$selected_item_sales_price = $row['item_sales_price'];
									$selected_item_previous_selling_price = $row['item_previous_selling_price'];
									$selected_item_price_predicted = $row['item_price_predicted'];
									$selected_item_stock_price = $row['item_stock_price'];
									$selected_item_cost_price = $row['item_cost_price'];
									$selected_item_unit_cost_price = $row['item_unit_cost_price'];
									$selected_item_previous_cost_price = $row['item_previous_cost_price'];
									$selected_item_previous_unit_cost_price = $row['item_previous_unit_cost_price'];
									$selected_item_barcode = $row['item_barcode'];
									$selected_item_recorder = $row['item_recorder'];
									$selected_item_reg_date = $row['item_reg_date'];
									$selected_item_expiry_date = $row['item_expiry_date'];
									$selected_item_sales_end_date = $row['item_sales_end_date'];
									$selected_item_status = $row['item_status']; 
									$selected_item_tax = $row['item_tax'];
									$selected_item_count = $row['item_count'];
									
									//initialising merged item value
									$selected_bonded_item = 0;
									$selected_sub_barcode = "none";
									$selected_sub_count = 0;
									
									$btn_color = "btn btn-success";
									$btn_icon = "glyphicon glyphicon-ok";
									
									if($selected_item_status == "Deleted"){
										$btn_color = "btn btn-danger";
										$btn_icon = "glyphicon glyphicon-remove";	
									}
									
									//selecting recording user
									if($db === false){

										die("ERROR: Could not connect. " . mysqli_connect_error());
								
									}
									$sql_recorder = "select * from users where user_count = '$selected_item_recorder'";
									
									if($result_recorder = mysqli_query($db, $sql_recorder)){
								
										if(mysqli_num_rows($result_recorder) > 0){
										
											if($row_recorder = mysqli_fetch_array($result_recorder)){
												 		
												$recorder_user_name = $row_recorder['name'];
												$recorder_user_surname = $row_recorder['surname'];
											}
										}
									}
									
									
									
									//calculating prifit $selected_item_cost_price, $selected_item_price
									$entered_total_item_was = $selected_item_quantity_reminder;
									
									if($entered_total_item_was == 0){
										$item_profit_single = 0;
										$item_cost_price_per_single = 0;
									}else if($entered_total_item_was != 0){
										$item_profit_single = $selected_item_price - ($selected_item_cost_price / $entered_total_item_was);
										$item_cost_price_per_single = $selected_item_cost_price / $entered_total_item_was;
									}
									
									$item_profit_total = ($selected_item_price * $entered_total_item_was) - $selected_item_cost_price;
									
									$count = $count + 1;
            		?>	                            	
            		<tr>
            			<td><?php echo $selected_item_name;?></td>
            			<td class="bg-info"> <?php echo $selected_item_category;?></td>            			
            			<td><span class="pull-right"><?php echo number_format($selected_item_available_sales);?></span></td>
            			<td><i class="fa fa-calendar"></i><span class="pull-right"><?php echo $selected_item_sales_end_date;?></span></td>
            			<td>M<span class="pull-right"><?php echo number_format($selected_item_sales_price,2);?></span></td>
		            	<td><span class="pull-right"><?php echo $selected_item_barcode;?></span></td>
		            	<td>    
		            		<div class="form-inline pull-right">
            					<button class="btn btn-sm btn-default active" data-bs-toggle="modal" data-bs-target="#myModal_sales<?php echo $selected_item_count;?>">SALE <i class="fa fa-tags"></i> </button>
            				</div>
            			</td>
            		</tr>            		
            		<!-- sale modal-->
		            	<div class="modal fade" id="myModal_sales<?php echo $selected_item_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		                    <br>
		                    <br>
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post">
		                        		<div class="modal-header">
			                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-tags"></i> Sale For Item "<?php echo $selected_item_name;?>"</h4>
			                            </div>
			                            <div class="modal-body">
											<label>Number Of Items</label>
											<input type="text" class="form-control" name="item_available_sales" required="required" placeholder="1" onkeyup="format_money_input(this);">
											<label>Sale Price (Current Price: <strong class="text-primary">M<?php echo number_format($selected_item_price,2);?></strong>)</label>
											<input type="text" class="form-control" name="sale_item_price" required="required" placeholder="2,000 not M2,000" onkeyup="format_money_input(this);">
			                            	<label>Sales Closing Date</label>
			                            	<input type="text" class="form-control" name="item_sales_end_date" required="required" placeholder="YYYY-MM-DD" onkeyup="format_date(this);">
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
			                                <button type="submit" class="btn btn-sm btn-outline-primary" name="sale_stock<?php echo $selected_item_count;?>">Proceed</button>
			                            </div>
			                            <?php
			                            	
			                            	if(isset($_POST['sale_stock'.$selected_item_count])){
			                            	
			                            		//taking values from form
			                            		$item_available_sales = $_POST['item_available_sales'];
			                            			$item_available_sales = str_ireplace(",", "", $item_available_sales);
			                            		$sale_item_price = $_POST['sale_item_price'];
			                            			$sale_item_price = str_ireplace(",", "", $sale_item_price);
			                            		$item_sales_end_date = $_POST['item_sales_end_date'];
			                            		
												if($selected_item_available < $item_available_sales){
													$sale_item_status = "max";
												}else{									
													// Attempt update query execution
													//$sql="UPDATE stock SET item_available = item_available - '$item_available_sales', item_available_sales = '$item_available_sales', item_sales_price = '$sale_item_price', item_sales_end_date = '$item_sales_end_date' WHERE item_count = '$selected_item_count'";
													$sql="UPDATE stock SET item_available_sales = '$item_available_sales', item_sales_price = '$sale_item_price', item_sales_end_date = '$item_sales_end_date' WHERE item_count = '$selected_item_count'";
													
													if(mysqli_query($db, $sql)){
														
														// successefull message alert
														$sale_item_status = "true";
																																															
													}else{
														//error message
														echo "Error: " . $sql . "<br>" . mysqli_error($db);
														$sale_item_status = "false";
													}
												}

			                            	}
			                            ?>
		                        	</form>
		                        </div>
		                    </div>
		                </div>
		                <!-- end of modal-->
		
            		<?php	
            		    		
								}
            				}
            			}
            			mysqli_close($db);
            			
            			//showing sales status  
                			if($sale_item_status == "true"){
        						?>
        							<div class="alert alert-success alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="glyphicon glyphicon-ok"></i> Item Is Successefully Added On Saled</strong>.
				              	    </div>
				              	    <meta http-equiv="refresh" content="2; url='stock_onsale.php'">

        						<?php
    						}else if($sale_item_status == "false"){
        						?>
        							<div class="alert alert-danger alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="fa fa-warning"></i> Item cannot be on sale</strong>.
				              	    </div>

        						<?php
    						}
    						
    						if($sale_item_status == "max"){
        						?>
        							<div class="alert alert-danger alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="fa fa-danger"></i> You have enter large number than stock you have</strong>.
				              	    </div>

        						<?php
    						}                		
            		?>
            	</tbody>
            </table>
			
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
	
		if($result = mysqli_query($db, $sql)){
	
			if(mysqli_num_rows($result) > 0){
			
				while($row = mysqli_fetch_array($result)){
					
					$selected_item_category = $row['item_category'];
					$selected_item_name = $row['item_name'];
					$selected_item_barcode = $row['item_barcode'];
					
					$item_array[] = $selected_item_name;
					//echo json_encode($item_array);
				}
			}
		}
		
		$sql = "SELECT * FROM stock_category ";
		
		$count =0;
	
		if($result = mysqli_query($db, $sql)){
	
			if(mysqli_num_rows($result) > 0){
			
				while($row = mysqli_fetch_array($result)){
					
					$selected_item_category = $row['category_name'];
					
					$item_category_array[] = $selected_item_category;
					//echo json_encode($item_array);
				}
			}
		}

		mysqli_close($db);
	        	   
	?>
	<!-- item search outo complete search-->
        <script src="assets/js/jquery-ui.js"></script>
        <script type="text/javascript">
			/*var availableTags = <?php echo json_encode($item_array);?>;
			$( "#read_category" ).autocomplete({
				source: availableTags
			});*/
			
			
		$("#read_category").autocomplete({ 
		    source: function(request, response) {
		        var results = $.ui.autocomplete.filter(<?php echo json_encode($item_category_array);?>, request.term);        
		        response(results.slice(0, 10));
		    }
		});
		
		$("#filterTableInput").autocomplete({ 
		    source: function(request, response) {
		        var results = $.ui.autocomplete.filter(<?php echo json_encode($item_array);?>, request.term);        
		        response(results.slice(0, 10));
		    }
		});

		</script>


	<script type="text/javascript">

			$(document).ready(function(){
			  $("#filterTableInput").on("keyup", function() {
			    var value = $(this).val().toLowerCase();
			    $("#dataTables-example tbody tr").filter(function() {
			      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
			    });
			  });
			});

			if(window.history.replaceState){
        		window.history.replaceState(null, null, window.location.href);
        	}
        	
        	 //new export to excel
		        var tableToExcel = (function () {
	            var uri = 'data:application/vnd.ms-excel;base64,'
	                , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
	                , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
	                , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
	            return function (table, name) {
	                if (!table.nodeType) table = document.getElementById(table)
	                var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }
	                window.location.href = uri + base64(format(template, ctx))
	            }
	        })()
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


	<script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
	<script src="assets/js/vendor.min.js" type="0abe6bce9ce781ebaf92e0cd-text/javascript"></script>
	<script src="assets/js/app.min.js" type="0abe6bce9ce781ebaf92e0cd-text/javascript"></script>
	<script src="assets/plugins/@highlightjs/cdn-assets/highlight.min.js" type="0abe6bce9ce781ebaf92e0cd-text/javascript"></script>
	<script src="assets/js/demo/highlightjs.demo.js" type="0abe6bce9ce781ebaf92e0cd-text/javascript"></script>
	<script type="0abe6bce9ce781ebaf92e0cd-text/javascript">
		  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
		  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
		  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
		  })(window,document,'script','../../www.google-analytics.com/analytics.js','ga');
	
		  ga('create', 'UA-53034621-1', 'auto');
		  ga('send', 'pageview');
	
		</script>
	<script data-cf-settings="0abe6bce9ce781ebaf92e0cd-|49" defer src="../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"></script>

</body>
<!-- Mirrored from seantheme.com/hud/layout_collapsed_sidebar.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 02 Dec 2022 11:17:36 GMT -->

</html>
