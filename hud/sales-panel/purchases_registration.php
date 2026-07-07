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

	
	if(!isset($_SESSION['selected_date'])){
		$_SESSION['selected_date'] = date("Y-m-d");
	}
	
	$today_date = date('Y-m-d',strtotime('+0 days'));
	$date_array[] = $today_date;
	
	$invoice_month = date("m");
	$invoice_year = date("Y");
	
	//connecting to database
    	$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
		
	//inserting expenses
		if(isset($_POST['save_invoice'])){

			//assigning variables from form input 
			$invoice_no  = mysqli_real_escape_string($db,$_POST['invoice_no']);
			$invoice_amount = mysqli_real_escape_string($db,$_POST['invoice_amount']);
			//formating price
	    		$invoice_amount = str_ireplace(",", "", $invoice_amount);
			$supplier = mysqli_real_escape_string($db,$_POST['supplier']);
			$_SESSION['item_invoice'] = $invoice_no;
			
	
			// checking the numeric values validation
			if(is_numeric($invoice_amount) == true){
				
				$sql="INSERT INTO purchases 
				(supplier, invoice_no, invoice_amount, invoice_date, invoice_month, invoice_year, invoice_recorder) VALUES
				('$supplier', '$invoice_no', '$invoice_amount', '$today_date', '$invoice_month', '$invoice_year', '$user_user_count')";
						
				if (mysqli_query($db, $sql)) {
					$adding_item_status = "true";
					
				}else{
					//echo "Error: " . $sql . "<br>" . mysqli_error($db);
					$adding_item_status = "false";
					//$_SESSION['read_barcode_session'] = "none";
				}
			}else{
				$adding_item_status = "false_num";
			}
		}
	
	//initialising date session
		if(isset($_POST['pick_date'])){
			$_SESSION['selected_date'] = $_POST['expense_picked_date'];
		}
		$picked_date = $_SESSION['selected_date'];	
	
	mysqli_close($db);
	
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
	
	<!-- Custom Fonts -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	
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
			
			///hide edit and del column
		        function hideElementByClassName() {
					const nodes = document.getElementsByClassName("hidde-me");
					//nodes.style.visibility = 'hidden';
					for(var i = 0; i < nodes.length; i++){
						//alert('me');
						document.getElementsByClassName('hidde-me')[i].style.display = "none";
					}
		        }
		        
			//print function
				function printDiv(divName){
					//hide html element first
					hideElementByClassName();
					
					//now you can print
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
	
    	<!-- modals-->
	   		<!-- add expenset modal-->
	        	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	        		<br>
	        		<br>
	                <div class="modal-dialog">
	                    <div class="modal-content">
	                    	<form method="post" name="item_details">
	                    		<div class="modal-header">
	                                <h4 class="modal-title" id="myModalLabel">Add Invoice</h4>
	                            </div>
	                            <div class="modal-body">
	                            	<div class="col-md-12">
	                            		<label>Invoice No</label>
	                            		<input type="text" class="form-control" name="invoice_no" placeholder="Enter Invoice No" required="required">
	                            	</div>
	                            	<div class="clearfix"></div>
	                            	<div class="col-md-12">
	                            		<label>Supplier Name</label>
	                            		<input type="text" class="form-control" name="supplier" placeholder="Supplier Name" required="required">
	                            	</div>
	                            	<div class="clearfix"></div>
	                            	<div class="col-md-12">
	                            		<label>Invoice Amount</label>
	                            		<input type="text" class="form-control" name="invoice_amount" placeholder="Enter Amount" onkeyup="format_money_input(this)" required="required">
	                            	</div>
	                            	<div class="clearfix"></div>
	                            	                                
	                            </div>
	                            <div class="modal-footer">
	                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
	                                <button type="submit" class="btn btn-sm btn-outline-primary" name="save_invoice">Save</button>
	                            </div>
	                    	</form>
	                    </div>
	                </div>
	            </div>
	            <!-- end of modal-->   
	            
	    	<!-- pick date modal-->
	        	<div class="modal fade" id="myModalPickDate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	        		<br>
	        		<br>
	                <div class="modal-dialog">
	                    <div class="modal-content">
	                    	<form method="post" name="pick_date">
	                    		<div class="modal-header">
	                                <h4 class="modal-title" id="myModalLabel">Pick Date</h4>
	                            </div>
	                            <div class="modal-body">
	                            	<div class="col-md-12">
	                            		<label>Date</label>
	                            		<input type="text" class="form-control" name="expense_picked_date" placeholder="YYYY-MM-DD" onkeyup="format_date(this);">
	                            	</div>
	                            	<div class="clearfix"></div>    
	                            </div>
	                            <div class="modal-footer">
	                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
	                                <button type="submit" class="btn btn-sm btn-outline-primary" name="pick_date">Go</button>
	                            </div>
	                    	</form>
	                    </div>
	                </div>
	            </div>
	            <!-- end of modal--> 

	
	<div id="content" class="app-content">
		<h1 class="page-header text-center">PURCHASES REGISTRATION</h1>
		<hr class="mb-4" />
		<div class="" style="padding-bottom:10px">
			<table style="width:100%;">
				<tbody>
					<tr>
						<th>
							<div class="btn-group-sm text-lg-start col-6">
								<input type="text" placeholder="Filter" id="filterTableInput" class="form-control" style="height:30px; width:70%">
							</div>
						</th>
						<th>
							<div class="btn-group-sm text-lg-end col-6" style="float:right;">		
								<button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#myModal"> <i class="fa fa-plus"></i> Add Invoice</button>	 
								<button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#myModalPickDate"><i class="fa fa-calendar"></i> Pick Date</button>                                       
				                <button type="button" name="print_button" class="btn btn-sm btn-info" onclick="printDiv('print-me');">
				                    Print <i class="fa fa-print"></i>
				                </button>
				                
				                <button type="button" class="btn btn-success btn-sm dropdown-toggle" onclick="tableToExcel('dataTables-example', 'Sales Report');">
				                    <i class="fa fa-file-excel"></i> EXCEL
				                </button>
				            </div>
						</th>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="clearfix"></div>
		<div class=" " id="print-me">
	
			<table class="table table-condensed table-hover" id="dataTables-example">
            	<thead>
            		<tr class="bg-primary text-center">
            			<th colspan="7">
            				Business Puchases For Date <b><?php echo $picked_date;?></b>
            			</th>
            		</tr>
            		<tr class="bg-primary">
            			<th>No</th>
            			<th class="text-left">Invoice</th>
            			<th>Supplier</th>
            			<td>Date</td>
            			<td class="text-center">Amount</td>
            			<th class="text-center hidde-me">Action</th>
            		</tr>
            	</thead>
            	<tbody>
            		<?php

            			$count = 0;
            			//selecting sales per day
            			
                		//connecting to database
					    	$connecting_object = new MysqlConnect();
							$db = $connecting_object->connect();
							if($db === false){
					
								die("ERROR: Could not connect. " . mysqli_connect_error());
						
							}
						
						$sql = "select * from purchases where invoice_date = '$picked_date' ORDER BY invoice_count ASC";
						
						$daily_total_amount = 0;
						
					
						if($result = mysqli_query($db, $sql)){
					
							if(mysqli_num_rows($result) > 0){
							
								while($row = mysqli_fetch_array($result)){
									 		
									$supplier = $row['supplier'];
									$invoice_no = $row['invoice_no'];
									$invoice_amount = $row['invoice_amount'];
									$invoice_date = $row['invoice_date'];
									$invoice_month = $row['invoice_month']; 
									$invoice_year = $row['invoice_year']; 
									$invoice_count = $row['invoice_count'];
									
									$daily_total_amount = $daily_total_amount + $invoice_amount;
										
																																
									$count = $count + 1;
            		?>	                            	
            		<tr>
            			<td style="width: 56px"><?php echo $count;?></td>
            			<td class="text-left"><?php echo htmlspecialchars($invoice_no);?></td>
            			<td class="text-left"><?php echo htmlspecialchars($supplier);?></td>
            			<td class="text-left"><?php echo $invoice_date;?></td>
            			<td>M<span class="pull-right"><?php echo number_format($invoice_amount,2);?></span></td>
            			<td class="text-center hidde-me">
            				<div class="btn-group-sm text-lg-end col-6" style="float:right;">
            					<button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target = "#myModalDelete<?php echo $invoice_count;?>"><i class="fa fa-trash-o"></i> DEl</button>
            					<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target = "#myModal<?php echo $invoice_count;?>"><i class="fa fa-edit"></i> Edit</button>
            					<button type="button" class="btn btn-sm btn-default" data-bs-toggle="modal" data-bs-target = "#myModalView<?php echo $invoice_count;?>"><i class="fa fa-list"></i> View</button>
            				</div>
            			</td>
            		</tr>
            		
            		<!-- modals-->
                		<!-- clear shopping basket modal-->
			            	<div class="modal fade" id="myModalDelete<?php echo $invoice_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			                    <br>
			                    <br>
			                    <div class="modal-dialog" id="slipe">
			                        <div class="modal-content">
			                        	<form method="post">
			                        		<div class="modal-header text-center">
				                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Deleting Invoice</h4>
				                            </div>
				                            <div class="modal-body">
				                            	<label>Need to delete <?php echo htmlspecialchars($invoice_no);?>?</label>
				                            </div>
				                            <div class="modal-footer">
				                                <button class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
				                                <button class="btn btn-sm btn-outline-primary" type="submit" name="delete<?php echo $invoice_count;?>"><i class=" glyphicon glyphicon-ok"></i> Proceed</button>
				                            </div>		
				                            <?php 
				                            	if(isset($_POST['delete'.$invoice_count])){
				                            		
				                            		//updating merged item
														$sql_delete = "DELETE FROM purchases where invoice_count = '$invoice_count'";
														if(mysqli_query($db, $sql_delete)){
															//
															?>
																<meta http-equiv="refresh" content="0; url='purchases_registration.php'">
															<?php
														}else{
															//echo "Error: " . $sql . "<br>" . mysqli_error($sql_invoice);
															echo "Error: " . $sql_delete . "<br>" . mysqli_error($sql_delete);
															
														}
														$_SESSION['view_invoice'] = "";
					                            		$_SESSION['view_invoice_supplier'] = "";
					                            		$_SESSION['view_invoice_amount'] = 0;

				                            	}
				                            ?>                            
			                        	</form>
			                        </div>
			                    </div>
			                </div>
			                <!-- end of modal-->
			                
			        	<!-- edit expenset modal-->
			            	<div class="modal fade" id="myModal<?php echo $invoice_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			            		<br>
			                    <br>
			                    <div class="modal-dialog">
			                        <div class="modal-content">
			                        	<form method="post" name="expense_edit">
			                        		<div class="modal-header">
				                                <h4 class="modal-title" id="myModalLabel">Edit Invoice</h4>
				                            </div>
				                            <div class="modal-body">
				                            	<div class="col-md-12">
				                            		<label>Invoice No</label>
				                            		<input type="text" class="form-control" value="<?php echo htmlspecialchars($invoice_no);?>" name="invoice_no_edit" placeholder="Enter Invoice No" required="required">
				                            	</div>
				                            	<div class="clearfix"></div>
				                            	<div class="col-md-12">
				                            		<label>Supplier Name</label>
				                            		<input type="text" class="form-control" value="<?php echo htmlspecialchars($supplier);?>" name="supplier_edit" placeholder="Supplier Name" required="required">
				                            	</div>
				                            	<div class="clearfix"></div>
				                            	<div class="col-md-12">
				                            		<label>Invoice Amount</label>
				                            		<input type="text" class="form-control" value="<?php echo number_format($invoice_amount,2);;?>" name="invoice_amount_edit" placeholder="Enter Amount" onkeyup="format_money_input(this)" required="required">
				                            	</div>
				                            	<div class="clearfix"></div>
				                            	                                
				                            </div>
				                            <div class="modal-footer">
				                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
				                                <button type="submit" class="btn btn-sm btn-outline-primary" name="save_invoice_edit<?php echo $invoice_count;?>">Save Changes</button>
				                            </div>
				                            <?php
				                            
				                            	if(isset($_POST['save_invoice_edit'.$invoice_count])){
				                            		
				                            		//assigning variables from form input 
													$invoice_no_edit  = mysqli_real_escape_string($db,$_POST['invoice_no_edit']);
													$invoice_amount_edit = mysqli_real_escape_string($db,$_POST['invoice_amount_edit']);
													//formating price
											    		$invoice_amount_edit = str_ireplace(",", "", $invoice_amount_edit);
													$supplier_edit = mysqli_real_escape_string($db,$_POST['supplier_edit']);
				                            		
				                            		$sql_edit = "UPDATE purchases SET supplier = '$supplier_edit', invoice_no = '$invoice_no_edit', invoice_amount = '$invoice_amount_edit', invoice_recorder = '$user_user_count' where invoice_count = '$invoice_count'";
													if(mysqli_query($db, $sql_edit)){
														//
														?>
															<meta http-equiv="refresh" content="0; url='purchases_registration.php'">
														<?php
													}else{
														//echo "Error: " . $sql . "<br>" . mysqli_error($sql_invoice);
														echo "Error: " . $sql_edit . "<br>" . mysqli_error($sql_edit);
														
													}

				                            	}
				                            ?>
			                        	</form>
			                        </div>
			                    </div>
			                </div>
			                <!-- end of modal-->
			                
			                <!-- view modal expenset modal-->
			            	<div class="modal fade" id="myModalView<?php echo $invoice_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			            		<br>
			                    <br>
			                    <div class="modal-dialog">
			                        <div class="modal-content">
			                        	<form method="post" name="expense_view">
			                        		<div class="modal-header">
				                                <h4 class="modal-title" id="myModalLabel">Edit Invoice</h4>
				                            </div>
				                            <div class="modal-body">
				                            	<h4>Need View This Invoice?</h4>										                            	                                
				                            </div>
				                            <div class="modal-footer">
				                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
				                                <button type="submit" class="btn btn-sm btn-outline-primary" name="save_invoice_view<?php echo $invoice_count;?>">Go</button>
				                            </div>
				                            <?php
				                            
				                            	if(isset($_POST['save_invoice_view'.$invoice_count])){
				                            		
				                            		//assigning variables from form input 
				                            		$_SESSION['view_invoice'] = $invoice_no;
				                            		$_SESSION['view_invoice_supplier'] = $supplier;
				                            		$_SESSION['view_invoice_amount'] = $invoice_amount;
													?>
														<meta http-equiv="refresh" content="0; url='purchases_invoice_view.php'">
													<?php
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
            		?>
            	</tbody>
            	<tfoot>
            		<tr class="bg-primary">
            			<td></td>
            			<td></td>
            			<td></td>
            			<td></td>
            			<td class="h5"><div style = "border-width:4px; border-top-style: none; border-bottom-style:double; border-left-style:none; border-right-style:none;">M <span class="pull-right"><?php echo number_format($daily_total_amount, 2);?></span></div></td>
            			<td class="hidde-me"></td>
            		</tr>
            	</tfoot>
            </table>
		                            
			
		</div>
	</div>
	<a class="btn-scroll-top fade" data-toggle="scroll-to-top" href="#">
	<i class="fa fa-arrow-up"></i></a>
	</div>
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
