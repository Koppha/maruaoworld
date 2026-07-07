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
	
	//display nothing if no date selected
	//$sales_transaction_date = date('Y-m-d',strtotime('+0 days'));
	
	//closing stock insert status
		$insert_closing_stock_status = "none";
	//setting date intervals
	if(isset($_POST['month_range'])){
			                    		
		$_SESSION['chose_sales_year'] = $_POST['year_sales'];
		$_SESSION['chose_sales_month'] = $_POST['monthly_sales'];
			                    		
		//echo ("<meta http-equiv='refresh' content='0'>");
		
		//set value for inserting closing stock
			$insert_closing_stock_status = "yes";
	}
	
	//setting value if barcode session is not available
	if(!isset($_SESSION['read_barcode_session'])){
		$_SESSION['read_barcode_session'] = "none";
	}
	
	$today_date = date('Y-m-d',strtotime('+0 days'));
	$sales_item_barcode_array[] = $today_date;
	
	$sales_transaction_date = date('Y-m-d',strtotime('+0 days'));;
	//$_SESSION['selected_month'] = "09";
	
	if(!isset($_SESSION['chose_sales_year']) || !isset($_SESSION['chose_sales_month'])){
		$_SESSION['chose_sales_year'] = date("Y");;
		$_SESSION['chose_sales_month'] = "01";
	}
	//secting sected day date
	$selected_month = $_SESSION['chose_sales_month'];
	$selected_year = $_SESSION['chose_sales_year'];
	
	$selected_month_name = date("F", mktime(0,0,0,$selected_month,10));
		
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
	
    <!-- menu modal-->
	<div class="modal fade" id="selectMonth" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<br>
		<br>
        <div class="modal-dialog" id="slipe">
            <div class="modal-content">
            	<form method="post">
            		<div class="modal-header text-center">
                        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-calendar"></i> Select Month And Year</h4>
                    </div>
                    <div class="modal-body">
                    	<div class="col-md-6 pull-left">
                    		<h4>Select Month</h4>
	                    	<select class="form-select" name="monthly_sales" style="width:95%">
	                    		<option value="01">01</option>
	                    		<option value="02">02</option>
	                    		<option value="03">03</option>
	                    		<option value="04">04</option>
	                    		<option value="05">05</option>
	                    		<option value="06">06</option>
	                    		<option value="07">07</option>
	                    		<option value="08">08</option>
	                    		<option value="09">09</option>
	                    		<option value="10">10</option>
	                    		<option value="11">11</option>
	                    		<option value="12">12</option>
                    		</select>
	                    </div>
	                    
	                    <div class="col-md-6 pull-right">
                    		<h4>Select Year</h4>
	                    	<select class="form-select" name="year_sales">
                    			<option value="<?php echo $_SESSION['chose_sales_year'];?>"> <?php echo $_SESSION['chose_sales_year'];?> (Selected Year)</option>
                        			<option value="<?php echo date("Y");?>"> <?php echo date("Y");?> (Current Year)</option>
                        			<?php
                        				//$current_year = $_SESSION['current_year'];
                        				for($j = 1; $j <= 10; $j++){
                        				
                        				$generated_year = $_SESSION['chose_sales_year'] - $j;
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
                        <button class="btn btn-sm btn-outline-default" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                        <button class="btn btn-sm btn-outline-info" name="month_range">Proceed</button>
                    </div>		
                    <?php
                    /*
                    	if(isset($_POST['month_range'])){
                    		
                    		$_SESSION['chose_sales_year'] = $_POST['year_sales'];
                    		$_SESSION['chose_sales_month'] = $_POST['monthly_sales'];
                    			                    		
                    		echo ("<meta http-equiv='refresh' content='0'>");
                    	}*/
                    ?>                  
            	</form>
            </div>
        </div>
    </div>
    <!-- end of modal-->
	    

	
	
	<div id="content" class="app-content">
		<h1 class="page-header text-center">PROFIT AND LOSS ACCOUNT</h1>
		<hr class="mb-4" />
		<div class="" style="padding-bottom:10px">
			<table style="width:100%;">
				<tbody>
					<tr>
						<th>
							<!--div class="btn-group-sm text-lg-start col-6">
								<input type="text" placeholder="Filter By Date" id="filterTableInput" onclick="format_date(this);" class="form-control" style="height:30px; width:60%">
							</div-->
						</th>
						<th>
							<div class="btn-group-sm text-lg-end col-6" style="float:right;">	
								<a href="#" data-bs-toggle="modal" data-bs-target="#selectMonth" type="button" class="btn btn-sm btn-primary">
                                	Pick Month <i class="fa fa-calendar"></i>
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
	
			<table class="table table-hover table-bordered" id="dataTables-example" style="width:100%">
	    		<thead class="bg-primary active">
	        		<tr style="color: #fff; background-color: #337ab7;">
	        			<th class="text-center" colspan="3"> Profit and Loss Acounts of <?php echo $selected_month_name;?> (<?php echo $selected_month;?>) / <?php echo $selected_year;?></th>
	        		</tr>
	        	</thead>
	        	<thead class="bg-primary active">
	        		<tr style="color: #fff; background-color: #337ab7;">
	        			<th style="width:70%">Particulas</th>
	        			<th class="text-right">Amount (M)</th>
	        			<th class="text-right">Amount (M)</th>
	        			<!--th>Sales</th-->
	        		</tr>
	        	</thead>
	        	<tbody>             	
	        		<tr>
	        			<?php
	        				//connecting to database
								$connecting_object = new MysqlConnect();
								$db = $connecting_object->connect();
								if($db === false){
							
									die("ERROR: Could not connect. " . mysqli_connect_error());
							
								}
	
	        				//selecting sales from selected month
								$sql_sales = "SELECT * FROM sales_summary_monthly WHERE sales_month = '$selected_month' AND sales_year = '$selected_year'";
				
								$monthly_sales = 0;
							
								if($result_sales = mysqli_query($db, $sql_sales)){
							
									if(mysqli_num_rows($result_sales)){
									
										while($row_sales = mysqli_fetch_array($result_sales)){
											 		
											$selected_sales_qty = $row_sales['sales_qty'];
											$selected_sales_price = $row_sales['sales_price'];
											
											$monthly_sales = $monthly_sales + $selected_sales_price;
										}
									}
								}
								mysqli_close($db);
	        			?>
	        			<td>Total Sales</td>
	        			<td class="text-right"></td>
	        			<td class="text-right"><?php echo number_format($monthly_sales,2);?></td>
	        		</tr>
	        		
	        		<tr>
	        			<?php
	        				//connecting to database
								$connecting_object = new MysqlConnect();
								$db = $connecting_object->connect();
								if($db === false){
							
									die("ERROR: Could not connect. " . mysqli_connect_error());
							
								}
	        				//selecting from purchases from invoice table
								$sql_invoice = "SELECT * FROM purchases WHERE invoice_month = '$selected_month' AND invoice_year = '$selected_year'";
				
								$monthly_purchases = 0;
							
								if($result_invoice = mysqli_query($db, $sql_invoice)){
							
									if(mysqli_num_rows($result_invoice)){
									
										while($row_invoice = mysqli_fetch_array($result_invoice)){
											 		
											$selected_invoice_amount = $row_invoice['invoice_amount'];
											
											$monthly_purchases = $monthly_purchases + $selected_invoice_amount;
										}
									}
								}
								mysqli_close($db);
	        			?>
	        			<td>Total Purchases</td>
	        			<td class="text-right"><?php echo number_format($monthly_purchases,2);?></td>
	        			<td class="text-right"><?php echo number_format($monthly_purchases,2);?></td>
	        		</tr>				                            		
	        		<tr>
	        			<?php
	        			
	        				$gross_profit = $monthly_sales - $monthly_purchases;
	        			?>
	        			<td>Gross Profit</td>
	        			<td class="text-right"></td>
	        			<td class="text-right bg-info"><?php echo number_format($gross_profit,2);?></td>
	        		</tr>
	        		<tr>
	        			<td class="bg-danger">Less: Expenses</td>
	        			<td class="text-right"></td>
	        			<td class="text-right"></td>
	        		</tr>
	        		<!-- loop expenses--->
	        		<?php
	        		
	        			//connecting to database
					    	$connecting_object = new MysqlConnect();
							$db = $connecting_object->connect();
							if($db === false){
					
								die("ERROR: Could not connect. " . mysqli_connect_error());
						
							}
						
						$sql = "select * from expenditure where expense_month = '$selected_month' AND expense_year = '$selected_year' ORDER BY expense_count ASC";
						
						$daily_total_expenses = 0;
						$loopcount = 0;
					
						if($result = mysqli_query($db, $sql)){
					
							if(mysqli_num_rows($result) > 0){
							
								while($row = mysqli_fetch_array($result)){
									 		
									$expense_reason = $row['expense_reason'];
									$expense_date = $row['expense_date'];
									$expense_amount = $row['expense_amount'];
									$expense_month = $row['expense_month'];
									$expense_year = $row['expense_year']; 
									$expense_count = $row['expense_count'];
									
									$daily_total_expenses = $daily_total_expenses + $expense_amount;
									
									$loopcount = $loopcount + 1;
	
	        		?>
	        		<tr>
	        			<td><?php echo $expense_reason;?></td>
	        			<td class="text-right"><?php echo number_format($expense_amount,2);?></td>
	        			<td class="text-right">
	        				<?php
	        				
	        					if(mysqli_num_rows($result) == $loopcount){
	        						echo number_format($daily_total_expenses,2);
	        					}
	        				?>
	        			</td>
	        		</tr>
	        		<?php
	        		
	        					}
	        				}
	        			}
	        			mysqli_close($db);
	        		?>
	        		<tr class="bg-info h4">
	        			<td>Net Profit</td>
	        			<td class="text-right"></td>
	        			<td class="text-right"><?php echo number_format($gross_profit - $daily_total_expenses,2)?></td>
	        		</tr>
	
	
	        	</tbody>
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
