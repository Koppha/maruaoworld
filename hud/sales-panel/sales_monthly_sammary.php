<?php
	include("includes/user.php");
	
	//sql status alers variables
	$adding_item_status = "none";
	$delete_item_status = "none";
	$recover_item_status = "none";
	$edit_item_status = "none";
	
	//display nothing if no date selected
	//$sales_transaction_date = date('Y-m-d',strtotime('+0 days'));
	
	
	//working with selected year
		//changing year
			if(isset($_POST['select_year'])){
	    		
	    		//form variable year
	    		$_SESSION['current_year'] = $_POST['selected_year'];		                            		
	    	}
	
		//if page is oppenned for the first time session
			if(!isset($_SESSION['current_year'])){
				$_SESSION['current_year'] = date("Y");;
			}
		
		$current_year = $_SESSION['current_year'];
	
	$today_date = date('Y-m-d',strtotime('+0 days'));
	$date_array[] = $today_date;
	
	//$from_sales_date_is = date('Y-m-d',strtotime('-60 days'));

	//connecting to database
		$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){
	
			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
	
	$from_sales_date_is = date('Y-m-d',strtotime('-360 days'));

	//$sql = "SELECT DISTINCT sales_month FROM sales WHERE sales_transaction_date > '$from_sales_date_is' ORDER BY sales_count DESC";
	$sql = "SELECT DISTINCT sales_month FROM sales WHERE sales_year = '$current_year' ORDER BY sales_count DESC";

	$count = 0;

	if($result = mysqli_query($db, $sql)){

		if(mysqli_num_rows($result) > 0){
		
			while($row = mysqli_fetch_array($result)){
			
				//echo $row['sales_transaction_date']."<br>"; 
				$date_array[] = $row['sales_month'];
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
	
	<?php 
		include("system_menu.php");
	?>

	<div id="content" class="app-content">
		<!--modals-->
			<!-- select year Modal -->
            <div class="modal fade" id="selectYearModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <br>
                <br>
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form method="post" enctype="multipart/form-data">
                            <div class="modal-header">
                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-bars"></i> Select Year To Review</h4>
                            </div>
                            <div class="modal-body">
                            	<div class="col-md-12 pull-left">
                            		<label>Select Year</label>
                            		<select class="form-select" name="selected_year">
                            			<option value="<?php echo $_SESSION['current_year'];?>"> <?php echo $_SESSION['current_year'];?> (Selected Year)</option>
                            			<option value="<?php echo date("Y");?>"> <?php echo date("Y");?> (Current Year)</option>
                            			<?php
                            				//$current_year = $_SESSION['current_year'];
                            				for($j = 1; $j <= 10; $j++){
                            				
                            				$generated_year = $_SESSION['current_year'] - $j;
                            			?>
                            			<option value="<?php echo $generated_year;?>"><?php echo $generated_year;?> Year</option>
                            			<?php
                            				}
                            			?>
                            		</select>
                            	</div>
                            	<div class="clearfix"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">No</button>
                            	<button type="submit" class="btn btn-outline-primary" name="select_year">Yes</button>
                            </div>
                        </form>
                        <!-- /. form-->
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
            <!-- /.modal -->

		<h1 class="page-header text-center">MONTHLY SALES SUMMARY PANEL</h1>
		<hr class="mb-4" />
		<div class="" style="padding-bottom:10px">
			<table style="width:100%;">
				<tbody>
					<tr>
						<th>
							<div class="btn-group-sm text-lg-start col-6">
								<input type="text" placeholder="Filter By Date" id="filterTableInput" class="form-control" style="height:30px; width:60%">
							</div>
						</th>
						<th>
							<div class="btn-group-sm text-lg-end col-6" style="float:right;">			                                        
				                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#selectYearModal"> <i class="fa fa-calendar"></i> Pick Year </button>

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
            	<thead class="bg-primary">
            		<tr>
            			<th width="20px">NO</th>
            			<th>DATE</th>
            			<th class="text-center">AMOUNT</th>
            		</tr>
            	</thead>
            	<tbody>
            		<?php

            			$count = 0;
            			$daily_total_amount_sum = 0;
            			//selecting sales per day
						for($i=1; $i < sizeof($date_array); $i++){
						
                    		//connecting to database
								$connecting_object = new MysqlConnect();
								$db = $connecting_object->connect();
								if($db === false){
							
									die("ERROR: Could not connect. " . mysqli_connect_error());
							
								}
							
							$sql = "select * from sales where sales_month = '$date_array[$i]' AND sales_year = '$current_year' ORDER BY sales_count ASC";
							
							$daily_total_amount = 0;
							
							if($result = mysqli_query($db, $sql)){
						
								if(mysqli_num_rows($result) > 0){
								
									while($row = mysqli_fetch_array($result)){
										 		
										$sales_item_name = $row['sales_item'];
										$sales_item_barcode = $row['sales_item_barcode'];
										$sales_item_package_quantity = $row['sales_item_quantity'];
										//$sales_transaction_date = $row['sales_transaction_date'];
										$sales_month_date = $row['sales_month'];
										$sales_year_date = $row['sales_year'];
										$sales_item_price = $row['sales_item_price'];
										$sales_item_recorder = $row['sales_trasaction_clerck'];
										$sales_slip_number = $row['sales_slip_number'];
										$sales_payment_method = $row['sales_payment_method']; 
										$sales_item_count = $row['sales_count'];
										
										$daily_total_amount = $daily_total_amount + ($sales_item_price * $sales_item_package_quantity);
										
									}
								}
							}
							mysqli_close($db);
							//connecting to database
								$connecting_object = new MysqlConnect();
								$db = $connecting_object->connect();
								if($db === false){
							
									die("ERROR: Could not connect. " . mysqli_connect_error());
							
								}
							
							$sql = "select * from lay_by where sales_update_date = '$date_array[$i]' ORDER BY sales_update_date DESC";
							
							if($result = mysqli_query($db, $sql)){
						
								if(mysqli_num_rows($result) > 0){
								
									while($row = mysqli_fetch_array($result)){
										 		
										$sales_item_name = $row['sales_item'];
										$sales_item_barcode = $row['sales_item_barcode'];
										$sales_item_package_quantity = $row['sales_item_quantity'];
										//$sales_month_date = $row['sales_month'];
										//$sales_year_date = $row['sales_year'];
										$sales_item_price = $row['sales_item_price'];
										$sales_paid_amount = $row['sales_paid_amount'];
										$sales_amount_update = $row['sales_amount_update'];
										$sales_item_recorder = $row['sales_trasaction_clerck'];
										$sales_slip_number = $row['sales_slip_number'];
										$sales_payment_method = $row['sales_payment_method']; 
										$sales_transaction_expiry_date = $row['sales_transaction_expiry_date'];
										$sales_client_name = $row['client_name'];
										$sales_client_phone = $row['client_phone'];
										$sales_lay_buy_status  = $row['sales_lay_buy_status'];
										$sales_item_count = $row['sales_count'];
										
										$daily_total_amount = $daily_total_amount + $sales_amount_update;
									}
								}
							}
							mysqli_close($db);
						$daily_total_amount_sum = $daily_total_amount_sum + $daily_total_amount;
						
						$count = $count + 1;
            		?>	                            	
            		<tr data-bs-toggle="modal" data-bs-target = "#myModalCashSales<?php echo $date_array[$i];?>">
            			<td><?php echo $count;?></td>
            			<td>Sales for <?php echo $sales_year_date." ".date("F", mktime(0,0,0,$sales_month_date,10))."(".$sales_month_date.")";?></td>
            			<td>M <span class="pull-right"><?php echo number_format($daily_total_amount,2);?></span></td>
            		</tr>
            		<!-- modals-->
                		<!-- clear shopping basket modal-->
			            	<div class="modal fade" id="myModalCashSales<?php echo $date_array[$i];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			                    <br>
			                    <br>
			                    <div class="modal-dialog" id="slipe">
			                        <div class="modal-content">
			                        	<form method="post">
			                        		<div class="modal-header text-center">
				                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-bars"></i> Cash Sales</h4>
				                            </div>
				                            <div class="modal-body">
				                            	<label>Go to sales details for this month <?php echo $selected_month_name = date("F", mktime(0,0,0,$date_array[$i],10))." (".$date_array[$i].")";?>?</label>
				                            </div>
				                            <div class="modal-footer">
				                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal"><i class="fa fa-times"></i> NO</button>
				                                <button class="btn btn-sm btn-outline-primary" type="submit" name="cash_sales_button<?php echo $date_array[$i];?>"><i class=" glyphicon glyphicon-ok"></i> YES</button>
				                            </div>		
				                            <?php 
				                            	if(isset($_POST['cash_sales_button'.$date_array[$i]])){
				                            		//go to selected date sales per day details
													$_SESSION['selected_month'] = $date_array[$i];
													?>
														<meta http-equiv="refresh" content="0; url='sales_monthly_sammary_detailed.php'">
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
            		<tr class="h5">
            			<td> TOTAL</td>
            			<td></td>
            			<td><span class="pull-right"><?php echo number_format($daily_total_amount_sum,2);?></span></td>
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
