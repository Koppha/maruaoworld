<?php
	include("includes/user.php");
	
	//sql status alers variables
	$adding_item_status = "none";
	$delete_item_status = "none";
	$recover_item_status = "none";
	$edit_item_status = "none";
	
	//display nothing if no date selected
	//$sales_transaction_date = date('Y-m-d',strtotime('+0 days'));
	
	//setting value if barcode session is not available
	if(!isset($_SESSION['read_barcode_session'])){
		$_SESSION['read_barcode_session'] = "none";
	}					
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
			
			//setting search product buttun active after every modal
			function setSearchfieldActive(e){
				
				if($('#myModalChange').is(':visible')){
					//alert('Modal not visible');
					
					//getting pressed key
						var pressedKeyCode = e.keyCode;
	    				window.alert("The key code is: " + e.keyCode);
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

</head>

<body>

<div id="app" class="app app-sidebar-collapsed">
	
	<?php 
		include("system_menu.php");
	?>	
	
	<!-- modals-->
		<!-- clear shopping basket modal-->
        	<div class="modal fade" id="pick_date" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        		<br>
        		<br>
                <div class="modal-dialog" id="slipe">
                    <div class="modal-content">
                    	<form method="post">
                    		<div class="modal-header text-center">
                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-calendar"></i> Pick Date</h4>
                            </div>
                            <div class="modal-body">
                            	<label>Enter Date</label>
                            	<input type="text"  name="pick_date" class="form-control" placeholder="YYYY-MM-YY" required="required" onkeyup="format_date(this)">
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                <button class="btn btn-sm btn-outline-primary" type="submit" name="selecte_date"><i class=" glyphicon glyphicon-ok"></i> Proceed</button>
                            </div>		
                            <?php 
                            	if(isset($_POST['selecte_date'])){
                            		//go to selected date sales per day details
									$_SESSION['selected_date'] = $_POST['pick_date'];
                            	}
                            ?>                            
                    	</form>
                    </div>
                </div>
            </div>
            <!-- end of modal-->

	
	<div id="content" class="app-content">
		<h1 class="page-header text-center">SALES TALLY</h1>
		<hr class="mb-4" />
		<div class="" style="padding-bottom:10px">
			<table style="width:100%;">
				<tbody>
					<tr>
						<th>
							<div class="btn-group-sm text-lg-start col-6">
								<input type="text" placeholder="Filter By Date" id="filterTableInput" onclick="format_date(this);" class="form-control" style="height:30px; width:60%">
							</div>
						</th>
						<th>
							<div class="btn-group-sm text-lg-end col-6" style="float:right;">
								<a href="" data-bs-toggle="modal" data-bs-target="#pick_date" type="button" class="btn btn-sm btn-info">
                                    Pick Date <i class="fa fa-calendar"></i>
                                </a>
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
	
			<table class="table table-hover" id="dataTables-example">
	        	<thead class="bg-primary active">
	        		<tr>
	        			<th>No</th>
	        			<th>Clerk</th>
	        			<th>Date</th>
	        			<th>Sales</th>
	        			<th>Profit</th>
	        		</tr>
	        	</thead>
	        	<tbody>
	        		<?php
	        			$count = 0;
	        			$total_item_selling_prise = 0;
	        			$total_item_selling_profit = 0;
	        			//selecting sales per day
	        			
						
						if(!isset($_SESSION['selected_date'])){
							$selected_date = date("Y-m-d");
						}else{
							$selected_date = $_SESSION['selected_date'];
						}
						//connecting to database
							$connecting_object = new MysqlConnect();
							$db = $connecting_object->connect();
							if($db === false){
						
								die("ERROR: Could not connect. " . mysqli_connect_error());
						
							}
	
						$sql_clerks = "select * from users ";
						if($result_clerks = mysqli_query($db, $sql_clerks)){
					
							if(mysqli_num_rows($result_clerks) > 0){
							
								while($row_clerks = mysqli_fetch_array($result_clerks)){
												
									$selected_user_name = $row_clerks['name'];
									$selected_user_surname = $row_clerks['surname'];
									$selected_user_email_address = $row_clerks['email'];
									$selected_user_role = $row_clerks['role'];
									$selected_user_password = $row_clerks['password'];
									$selected_user_reg_date = $row_clerks['reg_date'];
									$selected_user_last_login = $row_clerks['last_log_in'];
									$selected_user_status = $row_clerks['status'];
									$selected_user_count = $row_clerks['user_count'];
									
									//selecting from sales
									$sql = "SELECT * FROM sales WHERE sales_transaction_date = '$selected_date' AND sales_trasaction_clerck = '$selected_user_count' ORDER BY sales_count ASC";
									
									$daily_total_amount = 0;
									$daily_total_profit = 0;
									$daily_sale_count = 0;
									$sales_transaction_date = $selected_date;
									
									if($result = mysqli_query($db, $sql)){
								
										if(mysqli_num_rows($result) > 0){
										
											while($row = mysqli_fetch_array($result)){
												 		
												$sales_item_name = $row['sales_item'];
												$sales_item_barcode = $row['sales_item_barcode'];
												$sales_item_package_quantity = $row['sales_item_quantity'];
												$sales_transaction_date = $row['sales_transaction_date'];
												$sales_item_price = $row['sales_item_price'];
												$sales_item_profit = $row['sales_item_profit'];
												$sales_item_recorder = $row['sales_trasaction_clerck'];
												$sales_slip_number = $row['sales_slip_number'];
												$sales_payment_method = $row['sales_payment_method']; 
												$sales_item_count = $row['sales_count'];
												
												$daily_total_amount = $daily_total_amount + ($sales_item_price * $sales_item_package_quantity);
												
												//calculating daily profit
													$daily_total_profit = $daily_total_profit + $sales_item_profit;
												
												
												
												
											}
										}
									}
									
									$total_item_selling_prise = $total_item_selling_prise + $daily_total_amount;
									$total_item_selling_profit = $total_item_selling_profit + $daily_total_profit;
							
							
							
							
							
							
							
						$count = $count + 1;
	        		?>	                            	
	        		<tr class="">
	        			<td><?php echo $count;?></td>
	        			<td><?php echo $selected_user_name." ".$selected_user_surname;?></td>
	        			<td><?php echo $sales_transaction_date;?></td>
	        			<td>M <span class="pull-right"><?php echo number_format($daily_total_amount,2);?></span></td>
	        			<td>M <span class="pull-right"><?php echo number_format($daily_total_profit,2);?></span></td>				                            			
	        		</tr>
	        		<!-- modals-->
	            		<!-- clear shopping basket modal-->
			            	<div class="modal fade" id="myModalCashSales<?php echo $date_array[$i];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			                    <div class="modal-dialog" id="slipe">
			                        <div class="modal-content">
			                        	<form method="post">
			                        		<div class="modal-header text-center">
				                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-bars"></i> Cash Sales</h4>
				                            </div>
				                            <div class="modal-body">
				                            	<label>Go to sales details for this date <?php echo $date_array[$i];?>?</label>
				                            </div>
				                            <div class="modal-footer">
				                                <button class="btn-sm btn-danger active" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
				                                <button class="btn-sm btn-primary active" type="submit" name="cash_sales_button<?php echo $date_array[$i];?>"><i class=" glyphicon glyphicon-ok"></i> Proceed</button>
				                            </div>		
				                            <?php 
				                            	if(isset($_POST['cash_sales_button'.$date_array[$i]])){
				                            		//go to selected date sales per day details
													$_SESSION['selected_date'] = $date_array[$i];
													?>
														<meta http-equiv="refresh" content="0; url='cash_sales_summary_per_day_detailed.php'">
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
	        			mysqli_close($db);
	        		?>
	        		
	        	</tbody>
	        	<tfoot>
	        		<tr class="bg-primary">
	        			<td><b>Total</b></td>
	        			<td></td>
	        			<td></td>
	        			<td><b>M <span class="pull-right"><?php echo number_format($total_item_selling_prise,2);?></span></b></td>
	        			<td><b>M <span class="pull-right"><?php echo number_format($total_item_selling_profit,2);?></span></b></td>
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
