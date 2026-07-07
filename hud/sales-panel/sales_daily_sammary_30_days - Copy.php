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
	
	$today_date = date('Y-m-d',strtotime('+0 days'));
	$date_array[] = $today_date;
	
	//connecting to database
		$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){
	
			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
	
	$from_sales_date_is = date('Y-m-d',strtotime('-31 days'));

	$sql = "SELECT DISTINCT sales_transaction_date FROM sales WHERE sales_transaction_date > '$from_sales_date_is' ORDER BY sales_count DESC";
	
	$count = 0;

	if($result = mysqli_query($db, $sql)){

		if(mysqli_num_rows($result) > 0){
		
			while($row = mysqli_fetch_array($result)){
			
				//echo $row['sales_transaction_date']."<br>"; 
				$date_array[] = $row['sales_transaction_date'];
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
	<div id="header" class="app-header">
		<div class="desktop-toggler">
			<button class="menu-toggler" data-dismiss-class="app-sidebar-toggled" data-toggle-class="app-sidebar-collapsed" data-toggle-target=".app" type="button">
				<span class="bar"></span><span class="bar"></span><span class="bar">
				</span>
			</button>
		</div>
		<div class="mobile-toggler">
			<button class="menu-toggler" data-toggle-class="app-sidebar-mobile-toggled" data-toggle-target=".app" type="button">
				<span class="bar"></span><span class="bar"></span><span class="bar">
				</span>
			</button>
		</div>
		<div class="brand">
			<a class="brand-logo" href="index-2.html"><span class="brand-img">
				<span class="brand-img-text text-theme">TZ</span> </span>
				<span class="brand-text">PRIME-TECH</span> 
			</a>
		</div>
		
		
		<div class="menu">
			<div class="menu-item dropdown">
				<a class="menu-link" data-toggle-class="app-header-menu-search-toggled" data-toggle-target=".app" href="#">
					<div class="menu-icon">
						<i class="bi bi-search nav-icon"></i>
					</div>
				</a>
			</div>
			<div class="menu-item dropdown dropdown-mobile-full">
				<a class="menu-link" data-bs-display="static" data-bs-toggle="dropdown" href="#">
					<div class="menu-icon">
						<i class="bi bi-grid-3x3-gap nav-icon"></i>
					</div>
				</a>
				<div class="dropdown-menu fade dropdown-menu-end w-300px text-center p-0 mt-1">
					<div class="row row-grid gx-0">
						<div class="col-4">
							<a class="dropdown-item text-decoration-none p-3 bg-none" href="email_inbox.html">
								<div class="position-relative">
									<i class="bi bi-circle-fill position-absolute text-theme top-0 mt-n2 me-n2 fs-6px d-block text-center w-100"></i>
									<i class="bi bi-envelope h2 opacity-5 d-block my-1"></i>
								</div>
								<div class="fw-500 fs-10px text-white">
									INBOX
								</div>
							</a>
						</div>
						<div class="col-4">
							<a class="dropdown-item text-decoration-none p-3 bg-none" href="pos_customer_order.html" target="_blank">
								<div>
									<i class="bi bi-hdd-network h2 opacity-5 d-block my-1"></i>
								</div>
								<div class="fw-500 fs-10px text-white">
									POS SYSTEM
								</div>
							</a>
						</div>
						<div class="col-4">
							<a class="dropdown-item text-decoration-none p-3 bg-none" href="calendar.html">
								<div>
									<i class="bi bi-calendar4 h2 opacity-5 d-block my-1"></i>
								</div>
								<div class="fw-500 fs-10px text-white">
									CALENDAR
								</div>
							</a>
						</div>
					</div>
					
					<div class="row row-grid gx-0">
						<div class="col-4">
							<a class="dropdown-item text-decoration-none p-3 bg-none" href="helper.html">
								<div>
									<i class="bi bi-terminal h2 opacity-5 d-block my-1"></i>
								</div>
								<div class="fw-500 fs-10px text-white">
									HELPER
								</div>
							</a>
						</div>
						<div class="col-4">
							<a class="dropdown-item text-decoration-none p-3 bg-none" href="settings.html">
								<div class="position-relative">
									<i class="bi bi-circle-fill position-absolute text-theme top-0 mt-n2 me-n2 fs-6px d-block text-center w-100"></i>
									<i class="bi bi-sliders h2 opacity-5 d-block my-1"></i>
								</div>
								<div class="fw-500 fs-10px text-white">
									SETTINGS
								</div>
							</a>
						</div>
						<div class="col-4">
							<a class="dropdown-item text-decoration-none p-3 bg-none" href="widgets.html">
								<div>
									<i class="bi bi-collection-play h2 opacity-5 d-block my-1"></i>
								</div>
								<div class="fw-500 fs-10px text-white">
									WIDGETS
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
			
			<div class="menu-item dropdown dropdown-mobile-full">
				<a class="menu-link" data-bs-display="static" data-bs-toggle="dropdown" href="#">
					<div class="menu-icon">
						<i class="bi bi-bell nav-icon"></i>
					</div>
					<div class="menu-badge bg-theme">
					</div>
				</a>
				<div class="dropdown-menu dropdown-menu-end mt-1 w-300px fs-11px pt-1">
					<h6 class="dropdown-header fs-10px mb-1">NOTIFICATIONS</h6>
					<div class="dropdown-divider mt-1"></div>
					<a class="d-flex align-items-center py-10px dropdown-item text-wrap" href="#">
						<div class="fs-20px">
							<i class="bi bi-bag text-theme"></i>
						</div>
						<div class="flex-1 flex-wrap ps-3">
							<div class="mb-1 text-white">
								NEW ORDER RECEIVED ($1,299)
							</div>
							<div class="small">
								JUST NOW
							</div>
						</div>
						<div class="ps-2 fs-16px">
							<i class="bi bi-chevron-right"></i>
						</div>
					</a>
					<a class="d-flex align-items-center py-10px dropdown-item text-wrap" href="#">
						<div class="fs-20px w-20px">
							<i class="bi bi-person-circle text-theme"></i>
						</div>
						<div class="flex-1 flex-wrap ps-3">
							<div class="mb-1 text-white">
								3 NEW ACCOUNT CREATED
							</div>
							<div class="small">
								2 MINUTES AGO
							</div>
						</div>
						<div class="ps-2 fs-16px">
							<i class="bi bi-chevron-right"></i>
						</div>
					</a>
					<a class="d-flex align-items-center py-10px dropdown-item text-wrap" href="#">
						<div class="fs-20px w-20px">
							<i class="bi bi-gear text-theme"></i>
						</div>
						<div class="flex-1 flex-wrap ps-3">
							<div class="mb-1 text-white">
								SETUP COMPLETED
							</div>
							<div class="small">
								3 MINUTES AGO
							</div>
						</div>
						<div class="ps-2 fs-16px">
							<i class="bi bi-chevron-right"></i>
						</div>
					</a>
					<a class="d-flex align-items-center py-10px dropdown-item text-wrap" href="#">
						<div class="fs-20px w-20px">
							<i class="bi bi-grid text-theme"></i>
						</div>
						<div class="flex-1 flex-wrap ps-3">
							<div class="mb-1 text-white">
								WIDGET INSTALLATION DONE
							</div>
							<div class="small">
								5 MINUTES AGO
							</div>
						</div>
						<div class="ps-2 fs-16px">
							<i class="bi bi-chevron-right"></i>
						</div>
					</a>
					<a class="d-flex align-items-center py-10px dropdown-item text-wrap" href="#">
						<div class="fs-20px w-20px">
							<i class="bi bi-credit-card text-theme"></i>
						</div>
						<div class="flex-1 flex-wrap ps-3">
							<div class="mb-1 text-white">
								PAYMENT METHOD ENABLED
							</div>
							<div class="small">
								10 MINUTES AGO
							</div>
						</div>
						<div class="ps-2 fs-16px">
							<i class="bi bi-chevron-right"></i>
						</div>
					</a>
					
					<hr class="bg-white-transparent-5 mb-0 mt-2" />
					<div class="py-10px mb-n2 text-center">
						<a class="text-decoration-none fw-bold" href="#">SEE ALL</a>
					</div>
				</div>
			</div>
			
			<div class="menu-item dropdown dropdown-mobile-full">
				<a class="menu-link" data-bs-display="static" data-bs-toggle="dropdown" href="#">
					<div class="menu-img online">
						<img alt="Profile" height="60" src="assets/img/user/profile.jpg" />
					</div>
					<div class="menu-text d-sm-block d-none">
						<span class="__cf_email__">
							<?php echo $user_name." ".$user_surname;?>
						</span>
					</div>
				</a>
				<div class="dropdown-menu dropdown-menu-end me-lg-3 fs-11px mt-1">
					<a class="dropdown-item d-flex align-items-center" href="profile.html">
						PROFILE
						<i class="bi bi-person-circle ms-auto text-theme fs-16px my-n1"></i>
					</a>
					<a class="dropdown-item d-flex align-items-center" href="email_inbox.html">
						INBOX
						<i class="bi bi-envelope ms-auto text-theme fs-16px my-n1"></i>
					</a>
					<a class="dropdown-item d-flex align-items-center" href="calendar.html">
						CALENDAR
						<i class="bi bi-calendar ms-auto text-theme fs-16px my-n1"></i>
					</a>
					<a class="dropdown-item d-flex align-items-center" href="settings.html">
						SETTINGS
						<i class="bi bi-gear ms-auto text-theme fs-16px my-n1"></i>
					</a>
					<div class="dropdown-divider"></div>
					<a class="dropdown-item d-flex align-items-center" href="includes/logout.php">
						LOGOUT
						<i class="bi bi-toggle-off ms-auto text-theme fs-16px my-n1"></i>
					</a>
				</div>
			</div>
		</div>
	</div>
	
	<!-- mai menu-->
	<div id="sidebar" class="app-sidebar">
		<div class="app-sidebar-content" data-height="100%" data-scrollbar="true">
			<div class="menu">
				<div class="menu-header">
					OPERATIONAL MENU
				</div>
				<div class="menu-item has-sub">
					<a class="menu-link" href="#">
						<span class="menu-icon"><i class="fa fa-computer"></i></span>
						<span class="menu-text">POS SYSTEM</span>
						<span class="menu-caret"><b class="caret"></b></span>
					</a>
					<div class="menu-submenu">
						<div class="menu-item">
							<a class="menu-link" href="pos_sales_panel.php">
								<span class="menu-text">CASH SALES</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="pos_refund_panel.php">
								<span class="menu-text">SALES RETURNS</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="pos_qoutation_panel.php">
								<span class="menu-text">QOUTATION</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_compose.html">
								<span class="menu-text">CREDIT SALES</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_detail.html">
								<span class="menu-text">LAY-BUY</span> 
							</a>
						</div>
					</div>
				</div>

				<div class="menu-item has-sub">
					<a class="menu-link" href="#">
						<span class="menu-icon"><i class="bi bi-bank2"></i></span>
						<span class="menu-text">SALES SUMMARY</span>
						<span class="menu-caret"><b class="caret"></b></span>
					</a>
					<div class="menu-submenu">
						<div class="menu-item">
							<a class="menu-link" href="sales_daily_sammary_30_days.php">
								<span class="menu-text">DAILY</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="sales_monthly_sammary.php">
								<span class="menu-text">MONTHLY</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="sales_daily_sammary_range.php">
								<span class="menu-text">CUSTORM RANGE</span> 
							</a>
						</div>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="stock_level.php">
						<span class="menu-icon"><i class="bi bi-bar-chart"></i></span>
						<span class="menu-text">STOCK LEVEL</span> 
					</a>
				</div>
				
				<div class="menu-header">
					ADMIN MENU
				</div>
				<div class="menu-item has-sub">
					<a class="menu-link" href="#">
						<span class="menu-icon"><i class="fa fa-barcode"></i></span>
						<span class="menu-text">MANAGE STOCK</span>
						<span class="menu-caret"><b class="caret"></b></span>
					</a>
					<div class="menu-submenu">
						<div class="menu-item">
							<a class="menu-link" href="stock_managemet.php">
								<span class="menu-text">STOCK IN SHOP</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_compose.html">
								<span class="menu-text">STOCK CETEGORY</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_detail.html">
								<span class="menu-text">STOCK ON SALE</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_detail.html">
								<span class="menu-text">CREATE COMBO</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_detail.html">
								<span class="menu-text">STOCK COMBO</span> 
							</a>
						</div>
					</div>
				</div>
				<div class="menu-item has-sub">
					<a class="menu-link" href="#">
						<span class="menu-icon"><i class="fa fa-truck"></i></span>
						<span class="menu-text">PURCHASES</span>
						<span class="menu-caret"><b class="caret"></b></span>
					</a>
					<div class="menu-submenu">
						<div class="menu-item">
							<a class="menu-link" href="email_inbox.html">
								<span class="menu-text">ADD PURCHASES</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_compose.html">
								<span class="menu-text">MONTHLY</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_detail.html">
								<span class="menu-text">RANGE</span> 
							</a>
						</div>
					</div>
				</div>
				<div class="menu-item has-sub">
					<a class="menu-link" href="#">
						<span class="menu-icon"><i class="fa fa-file-clipboard"></i></span>
						<span class="menu-text">EXPENSES</span>
						<span class="menu-caret"><b class="caret"></b></span>
					</a>
					<div class="menu-submenu">
						<div class="menu-item">
							<a class="menu-link" href="email_inbox.html">
								<span class="menu-text">ADD EXPENSES</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_compose.html">
								<span class="menu-text">MONTHLY</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_detail.html">
								<span class="menu-text">RANGE</span> 
							</a>
						</div>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="widgets.html">
						<span class="menu-icon"><i class="fa fa-scale-unbalanced"></i></span>
						<span class="menu-text">PROFIT AND LOSS</span> 
					</a>
				</div>
				<div class="menu-item has-sub">
					<a class="menu-link" href="#">
						<span class="menu-icon"><i class="fa fa-briefcase"></i></span>
						<span class="menu-text">BALANCE SHEET</span>
						<span class="menu-caret"><b class="caret"></b></span>
					</a>
					<div class="menu-submenu">
						<div class="menu-item">
							<a class="menu-link" href="email_inbox.html">
								<span class="menu-text">ADD ASSETS</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_compose.html">
								<span class="menu-text">ADD LIABILITIES</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_detail.html">
								<span class="menu-text">BALANCE SHEET</span> 
							</a>
						</div>
					</div>
				</div>



				
				
				
				<div class="menu-divider"></div>
				<div class="menu-header">
					SYSTEM SETTINGS
				</div>
				
				<div class="menu-item">
					<a class="menu-link" href="profile.html">
						<span class="menu-icon"><i class="bi bi-people"></i></span>
						<span class="menu-text">USERS</span> 
					</a>
				</div>
				<div class="menu-item has-sub">
					<a class="menu-link" href="#">
						<span class="menu-icon"><i class="bi bi-gear"></i></span>
						<span class="menu-text">SYSTEM SETUP</span>
						<span class="menu-caret"><b class="caret"></b></span>
					</a>
					<div class="menu-submenu">
						<div class="menu-item">
							<a class="menu-link" href="email_inbox.html">
								<span class="menu-text">BUSINESS INFO</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="email_compose.html">
								<span class="menu-text">PAYEMENT METHOD</span> 
							</a>
						</div>
					</div>
				</div>
			</div>
			<div class="p-3 px-4 mt-auto">
				<a class="btn d-block btn-outline-theme" href="documentation/index.html" target="_blank">
					<i class="fa fa-question-circle me-2 ms-n2 opacity-5"></i> HELP
				</a>
			</div>
		</div>
	</div>
	<button class="app-sidebar-mobile-backdrop" data-toggle-class="app-sidebar-mobile-toggled" data-toggle-target=".app">
	</button>
	<div id="content" class="app-content">
		<h1 class="page-header text-center">SALES SUMMARY PANEL FOR 30 DAYS</h1>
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
	
			<table class="table table-card table-hover" id="dataTables-example" style="100%">
            	<thead class="bg-primary">
            		<tr>
            			<th>NO</th>
            			<th>DATE</th>
            			<th>SALES</th>
            			<th>PROFIT</th>
            		</tr>
            	</thead>
            	<tbody>
            		<?php
            			$count = 0;
            			//selecting sales per day
						for($i=1; $i < sizeof($date_array); $i++){
						
                    		//connecting to database
								$connecting_object = new MysqlConnect();
								$db = $connecting_object->connect();
								if($db === false){
							
									die("ERROR: Could not connect. " . mysqli_connect_error());
							
								}
							$sql = "select * from sales where sales_transaction_date = '$date_array[$i]' ORDER BY sales_count ASC";
							
							$daily_total_amount = 0;
							$daily_total_profit = 0;
							$daily_sale_count = 0;
						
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
							mysqli_close($db);
							
							
							
							
							
							
							
						$count = $count + 1;
            		?>	                            	
            		<tr data-bs-toggle="modal" data-bs-target = "#myModalCashSales<?php echo $date_array[$i];?>">
            			<td><?php echo $count;?></td>
            			<td><?php echo $sales_transaction_date;?></td>
            			<td>M<span class="pull-right"><?php echo number_format($daily_total_amount,2);?></span></td>
            			<td>M<span class="pull-right"><?php echo number_format($daily_total_profit,2);?></span></td>
            		</tr>
            		<!-- modals-->
			            	<div class="modal fade" id="myModalCashSales<?php echo $date_array[$i];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			                    <br>
			                    <br>
			                    <div class="modal-dialog" id="slipe">
			                        <div class="modal-content">
			                        	<form method="post">
			                        		<div class="modal-header text-center">
				                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-bars"></i> Cash Sales</h4>
				                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				                            </div>
				                            <div class="modal-body">
				                            	<label>Go to sales details for this date <?php echo $date_array[$i];?>?</label>
				                            </div>
				                            <div class="modal-footer">
				                                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-dismiss="modal"><i class="fa fa-times"></i> NO</button>
				                                <button class="btn btn-outline-primary btn-sm " type="submit" name="cash_sales_button<?php echo $date_array[$i];?>"><i class=" glyphicon glyphicon-ok"></i> YES</button>
				                            </div>		
				                            <?php 
				                            	if(isset($_POST['cash_sales_button'.$date_array[$i]])){
				                            		//go to selected date sales per day details
													$_SESSION['selected_date'] = $date_array[$i];
													?>
														<meta http-equiv="refresh" content="0; url='sales_daily_sammary_detailed.php'">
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
