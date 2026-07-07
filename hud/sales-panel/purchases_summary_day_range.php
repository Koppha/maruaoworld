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
	
	$expenses_month = date("m");
	$expenses_year = date("Y");
	
	//connecting to database
    	$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){

			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
		
	if(!isset($_SESSION['sales_date_to']) || !isset($_SESSION['sales_date_from'])){
		$_SESSION['sales_date_to'] = date("Y-m-d");
		$_SESSION['sales_date_from'] = date("Y-m-d");

	}
	
	if(isset($_POST['date_range'])){
			                    		
		$_SESSION['sales_date_to'] = $_POST['sales_date_to'];//$chose_sales_year;
		$_SESSION['sales_date_from'] = $_POST['sales_date_from'];//$chose_sales_month;
	}

	
	//secting sected day date
		$selected_sales_date_to = date('Y-m-d',strtotime($_SESSION['sales_date_to']));
		$selected_sales_date_from = date('Y-m-d',strtotime($_SESSION['sales_date_from']));
		
	$selected_month_name = $selected_sales_date_from." - ".$selected_sales_date_to;
			                								
	//connecting to database
		$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){
	
			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
		
	//$sql = "SELECT DISTINCT sales_item_barcode from sales where sales_transaction_date = '$selected_date' AND business_reference = '$user_business_reference' ORDER BY sales_transaction_date ASC";
	
	//$sql = "SELECT DISTINCT sales_item_barcode FROM sales WHERE sales_transaction_date BETWEEN '$selected_sales_date_from' AND '$selected_sales_date_to' AND business_reference = '$user_business_reference' ORDER BY sales_transaction_date ASC";
	//$sql = "select * from sales where sales_transaction_date(dt) between '$selected_sales_date_from' and '$selected_sales_date_to'";
	//$sql = "SELECT DISTINCT expense_date FROM expenditure WHERE expense_date BETWEEN '$selected_sales_date_from' AND '$selected_sales_date_to'";
	$sql = "SELECT DISTINCT invoice_date FROM purchases WHERE invoice_date BETWEEN '$selected_sales_date_from' AND '$selected_sales_date_to'";

	$count = 0;
	$invoice_date_array[] = date("Y-m-d");
	if($result = mysqli_query($db, $sql)){

		if(mysqli_num_rows($result) > 0){
		
			while($row = mysqli_fetch_array($result)){
			
				//echo $row['sales_transaction_date']."<br>"; 
				$invoice_date_array[] = $row['invoice_date'];
				//echo "<br><br><br><br><br><br><br><br><br><br><br><br><br>".$row['expense_date'];
			}
		
		}
	}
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
		
	<!-- mai menu-->
	<?php 
		include("system_menu.php");
	?>
	
	<!-- modals-->
   		<div class="modal fade" id="selectMonth" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   			<br>
   			<br>
	        <div class="modal-dialog" id="slipe">
	            <div class="modal-content">
	            	<form method="post">
	            		<div class="modal-header text-center">
	                        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-calendar"></i> Select Dates</h4>
	                    </div>
	                    <div class="modal-body">
	                    	<div class="col-md-6 pull-left">
	                    		<h4>Puchases From</h4>
		                    	<input type="text" name="sales_date_from" class="form-control" placeholder="YYYY-MM-DD" required="required" onkeyup="format_date(this);" style="width:95%">
		                    </div>
		                    
		                    <div class="col-md-6 pull-right">
	                    		<h4>Purchases To</h4>
		                    	<input type="text" name="sales_date_to" class="form-control" placeholder="YYYY-MM-DD" required="required"  onkeyup="format_date(this);">
		                    </div>
		                    <div class="clearfix"></div>
	                    </div>
	                    <div class="modal-footer">
	                        <button class="btn btn-sm btn-outline-default" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
	                        <button class="btn btn-sm btn-outline-info" name="date_range">Proceed</button>
	                    </div>		                 
	            	</form>
	            </div>
	        </div>
	    </div>
	    <!-- end of modal-->

	<div id="content" class="app-content">
		<h1 class="page-header text-center">PURCHASES RANGE SUMMARY</h1>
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
								<button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#selectMonth"><i class="fa fa-calendar"></i> Pick Date</button>	                                        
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
	        		<tr class="bg-primary">
	        			<th class="text-center" colspan="3">
	        				Business Purchases Between<b> (<?php echo $selected_month_name;?>)</b>
	        			</th>
	        		</tr>
	        		<tr class="bg-primary">
	        			<th style="width: 56px">No</th>
	        			<th class="text-left" style="width: 762px">Date</th>
	        			<th class="text-center hidde-me" style="width: 386px">Amount</th>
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
							
						
						$all_days_expenses = 0;
						
						for($i=1; $i < sizeof($invoice_date_array); $i++){
							$sql = "select * from purchases where invoice_date = '$invoice_date_array[$i]' ORDER BY invoice_count ASC";
							
							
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
										$all_days_expenses = $all_days_expenses + $invoice_amount;
									}
								}
							}
																																
							$count = $count + 1;
	        		?>	                            	
	        		<tr data-bs-toggle="modal" data-bs-target="#myModalExpenses<?php echo $invoice_date_array[$i];?>">
	        			<td style="width: 56px"><?php echo $count;?></td>
	        			<td class="text-left" style="width: 762px"><?php echo $invoice_date;?></td>
	        			<td style="width: 386px">M<span class="pull-right"><?php echo number_format($daily_total_amount,2);?></span></td>
	        		</tr>
	
	        		<!-- modals-->
	            		<!-- clear shopping basket modal-->
			            	<div class="modal fade" id="myModalExpenses<?php echo $invoice_date_array[$i];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			            		<br>
			            		<br>
			                    <div class="modal-dialog" id="slipe">
			                        <div class="modal-content">
			                        	<form method="post">
			                        		<div class="modal-header text-center">
				                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-bars"></i> Purchases</h4>
				                            </div>
				                            <div class="modal-body">
				                            	<label>Go to Purchases details for this date <?php echo $invoice_date;?>?</label>
				                            </div>
				                            <div class="modal-footer">
				                                <button class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
				                                <button class="btn btn-sm btn-outline-primary" type="submit" name="cash_sales_button<?php echo $invoice_date_array[$i];?>"><i class=" glyphicon glyphicon-ok"></i> Proceed</button>
				                            </div>		
				                            <?php 
				                            	if(isset($_POST['cash_sales_button'.$invoice_date_array[$i]])){
				                            		//go to selected date sales per day details
													$_SESSION['selected_date'] = $invoice_date_array[$i];
													?>
														<meta http-equiv="refresh" content="0; url='purchases_registration.php'">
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
	        		?>
	        	</tbody>
	        	<tfoot>
	        		<tr class="bg-primary">
	        			<td></td>
	        			<td></td>
	        			<td class="h5"><div style = "border-width:4px; border-top-style: none; border-bottom-style:double; border-left-style:none; border-right-style:none;">M <span class="pull-right"><?php echo number_format($all_days_expenses, 2);?></span></div></td>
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
