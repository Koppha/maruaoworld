<?php
	include("includes/user.php");
	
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
	
	if(!isset($_SESSION['msqli_query'])){
		$_SESSION['msqli_query'] = "select * from stock ORDER BY item_count DESC LIMIT 100";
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
			
			function make_selling_price(){
				
				var item_cost_price = document.getElementById('item_cost_price').value;
					var cost_price = item_cost_price.replace(",", "");
					
				var item_quantity_reminder = document.getElementById('item_quantity_reminder').value;
					var qty = item_quantity_reminder.replace(",", "");
					
				var item_tax = document.getElementById('item_tax').value;
					var tax = item_tax.replace(",", "");
						tax = tax / 100;
				
				var vat_prepare = 1 + tax;
						
				var pricing_1 = (cost_price / qty);
					pricing_1 = pricing_1 + (pricing_1 * <?php echo 0.10;?>);
					
					var vat = (pricing_1 - (pricing_1 / vat_prepare));
						//vat = vat.toFixed(2);
					var pricing = pricing_1 + vat;
						pricing = pricing.toFixed(2);
						
				//var selling_price = "";
				document.getElementById('item_price').value = pricing;
				//alert('cost price is ');
			}
			
			function make_selling_price_on_looped_edit(){
				
				var active_element = document.activeElement.id;//.getElementById('item_cost_price').value;
					var looped_num = active_element.replace("update_item_cost_price", "");
				//alert('cost price is '+ looped_num);
				
				var item_cost_price = document.getElementById('update_item_cost_price'+looped_num).value;
					var cost_price = item_cost_price.replace(",", "");
					
				var item_quantity_reminder = document.getElementById('update_item_quantity_reminder'+looped_num).value;
					var qty = item_quantity_reminder.replace(",", "");
					
				var item_tax = document.getElementById('update_item_tax'+looped_num).value;
					var tax = item_tax.replace(",", "");
						tax = tax / 100;
				
				var vat_prepare = 1 + tax;
						
				var pricing_1 = (cost_price / qty);
					pricing_1 = pricing_1 + (pricing_1 * <?php echo 0.10;?>);
					
					var vat = (pricing_1 - (pricing_1 / vat_prepare));
						//vat = vat.toFixed(2);
					var pricing = pricing_1 + vat;
						pricing = pricing.toFixed(2);
						
				//var selling_price = "";
				
				document.getElementById('update_item_price'+looped_num).value = pricing;
				
				
				//alert('cost price is ');


			}
			
			function make_selling_price_on_looped_add(old_tax){
				
				var active_element = document.activeElement.id;//.getElementById('item_cost_price').value;
					var looped_num = active_element.replace("item_cost_price_1", "");
				//alert('cost price is '+ looped_num);
				
				var item_cost_price = document.getElementById('item_cost_price_1'+looped_num).value;
					var cost_price = item_cost_price.replace(",", "");
					
				var item_quantity_reminder = document.getElementById('item_quantity_reminder_loose_1'+looped_num).value;
					var qty = item_quantity_reminder.replace(",", "");
					
				var item_tax = old_tax;
					var tax = item_tax.replace(",", "");
						tax = tax / 100;
				
				var vat_prepare = 1 + tax;
						
				var pricing_1 = (cost_price / qty);
					pricing_1 = pricing_1 + (pricing_1 * <?php echo 0.10;?>);
					
					var vat = (pricing_1 - (pricing_1 / vat_prepare));
						//vat = vat.toFixed(2);
					var pricing = pricing_1 + vat;
						pricing = pricing.toFixed(2);
						
				//var selling_price = "";
				
				document.getElementById('update_item_price'+looped_num).value = pricing;
				
				
				alert('cost price is ');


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
					<a class="menu-link" href="analytics.html">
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
							<a class="menu-link" href="email_inbox.html">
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
	
	
	
	
	
	
	
	
	
	
	
	
	
	<!-- add product modal-->
    	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <br>
            <br>
            <div class="modal-dialog">
                <div class="modal-content">
                	<form method="post" name="item_details">
                		<div class="modal-header">
                            <h4 class="modal-title text-center" id="myModalLabel">Register New Product</h4>
                        </div>
                        <div class="modal-body">
                        	<div class="col-md-6 pull-left">
                        		<label>Invoice Number</label>
                        		<input type="text" class="form-control" name="invoice" value="<?php echo  $_SESSION['item_invoice'];?>" placeholder="Enter Invoice No" style="width:95%">
                        	</div>
                        	<div class="col-md-6 pull-right">
                        		<label>Date</label>
                        		<input type="text" class="form-control" name="invoice_cost" value="<?php echo date("Y-m-d");?>" placeholder="Enter Invoice No">
                        	</div>
                        	<div class="clearfix"></div>
                        	
                        	<div class="col-md-12">
                        		<label>Category</label>
                        		<select class="form-select" name="item_category">
                        			<?php
                        				
                        				//if item category have been searched
                        				if(isset($_SESSION['item_category'])){
                					?>
                						<option><?php echo $_SESSION['item_category'];?></option>
                					<?php
                        				}
                        			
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
                        	<div class="clearfix"></div>

							<div class="col-md-12">
								<label>Item Name</label>
								<input type="text" class="form-control" name="item_name" placeholder="Enter Name" required="required">
							</div>
							<div class="clearfix"></div>
							
							<div class="col-md-6 pull-left">
								<label>Tax</label>
								<input type="text" class="form-control" id="item_tax" name="item_tax" placeholder=" Enter Tax" required="required" onkeyup="format_money_input(this);" style="width:95%">
							</div>
							<div class="col-md-6 pull-right">
								<label>Items Quantity </label>
								<input type="text" class="form-control" id="item_quantity_reminder" name="item_quantity_reminder" placeholder=" Enter Qty" required="required" onkeyup="format_money_input(this);">
							</div>
							<div class="clearfix"></div>
							
							<div class="col-md-6 pull-left">
								<label>Cost Price/ purchase Price</label>
								<input type="text" class="form-control" id="item_cost_price" name="item_cost_price" placeholder=" Cost price" required="required" onkeyup="format_money_input(this); make_selling_price()" onkeypress="" style="width:95%">
							</div>	
							<div class="col-md-6 pull-right">
								<label>Selling Price</label>
								<input type="text" class="form-control" id="item_price" name="item_price" placeholder=" Enter Price" required="required" onkeyup="format_money_input(this)">
							</div>	
							<div class="clearfix"></div>
															
							<div class="col-md-6 pull-left">
								<label>Expiry Date</label>
								<input type="text" class="form-control" name="expiry_date" placeholder="YYYY-MM-DD" onkeyup="format_date(this);" required="required" style="width:95%">
							</div>
							<div class="col-md-6 pull-right">
								<label>Product Barcode</label>
								<input type="text" class="form-control" name="item_barcode" placeholder="Scan/Type Product Barcode" required="required">
							</div>
							<div class="clearfix"></div>								
                                
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" name="save_item">Save Item</button>
                        </div>
                        <?php
                        	
                        	if(isset($_POST['save_item'])){
                        	
                        		include("includes/add-new-stock.php");
                        		
                        	}
                        ?>
                	</form>
                </div>
            </div>
        </div>
		<!-- end of modal-->
			
		
		<div class="card mb-3">
			<div class="card-body">
				<h1 class="page-header text-center">MANAGE STOCK</h1>
				<hr class="mb-4" />
				<table style="width:100%;">
					<tbody>
						<tr>
							<th style="width:35%">
								<div class="form-group input-group col-md-5 form-inline btn-group-sm text-lg-start col-12">
									<input type="text" placeholder="Filter Item" id="filterTableInput" class="form-control" >
									<span class="input-group-btn form-inline">
		                                <button class="btn btn-success" type="submit" name="search_item"><i class="fa fa-search"></i></button>
		                            </span>
								</div>
							</th>
							<th style="width:35%">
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
			                        		
			                        		$_SESSION['msqli_query'] = "SELECT * FROM stock WHERE item_category = '$searching_for' ORDER BY item_count DESC LIMIT 200";
			                        								                        		
			                        		mysqli_close($db);
			                        	}
			                        ?>
	                			</form>
	
							</th>
							<th style="width:10%">
								<div class="btn-group-sm text-lg-end col-12" style="float:right;">	
									<button type="button" class="btn btn-sm btn-info" onclick="load_modal_alert('#myModal');">
										<i class="fa fa-pen-fancy"></i> New Item
									</button>		                                        
					            </div>
							</th>
						</tr>
					</tbody>
				</table>

				<!-- modals and notification-->
					
					<!-- displaying the message if item is registered-->
            		<?php
            			if($adding_item_status == "true"){
                			?>
                				<div class="alert alert-success alert-dismissible fade in" role="alert">
			              		    <button type="button" class="close" data-dismiss="alert">&times;</button><span></span>			              		    
			              			<strong><i class="glyphicon glyphicon-ok"></i> Item is added successefully</strong>.
			              	    </div>
                			<?php
                			
            			}else if($adding_item_status == "false"){
                			?>
                				<div class="alert alert-danger alert-dismissible fade in" role="alert">
			              		    <button type="button" class="close" data-dismiss="alert">&times;</button>
			              			<strong><i class="fa fa-warning"></i> Error!! Item cannot be added</strong>.
			              	    </div>
                			<?php
                			
            			}else if($adding_item_status == "false_num"){
                			?>
                				<div class="alert alert-danger alert-dismissible fade in" role="alert">
			              		    <button type="button" class="close" data-dismiss="alert">&times;</button>
			              			<strong><i class="fa fa-warning"></i> Error!! you have invalid value to one of the fields</strong>.
			              	    </div>
                			<?php
                			
            			}else if($adding_item_status == "barcode_none"){
                			?>
                				<div class="alert alert-warning alert-dismissible fade in" role="alert">
			              		    <button type="button" class="close" data-dismiss="alert">&times;</button>
			              			<strong><i class="fa fa-warning"></i> Please scan barcode first</strong>.
			              	    </div>
                			<?php
            			}


            		?>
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
            			<th class="text-center">Total</th>
            			<th class="text-center">Cost Price</th>
            			<th class="text-center">Selling Price</th>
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
						$sql = $_SESSION['msqli_query'];
						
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
            			<td><span class="pull-right"><?php echo number_format($selected_item_available,1);?></span></td>
            			<td>M<span class="pull-right"><?php echo number_format($selected_item_cost_price,2);?></span></td>
            			<td>M<span class="pull-right"><?php echo number_format($selected_item_price,2);?></span></td>
		            	<td><span class="pull-right"><?php echo $selected_item_barcode;?></span></td>
		            	<td>    
		            		<div class="form-inline pull-right">
            					<button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#myModalDelete<?php echo $selected_item_count;?>"><i class="fa fa-trash-o"></i> </button> 
            					<button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#myModalEdit<?php echo $selected_item_count;?>"><i class="fa fa-edit"></i> </button>
            					<button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#myModal_add_prodyct<?php echo $selected_item_count;?>"><i class="fa fa-plus"></i> </button>
            					<!--button class="btn btn-sm btn-default" data-toggle="modal" data-target="#myModal_view_prodyct<?php echo $selected_item_count;?>"><i class="fa fa-bars"></i> </button-->
            					<button class="btn btn-sm btn-default active" data-bs-toggle="modal" data-bs-target="#myModal_sales<?php echo $selected_item_count;?>"><i class="fa fa-tags"></i> </button>
            				</div>
        				
            				<!--div style="margin:5px;" class="btn-group">
							  <button data-toggle="dropdown" class="btn btn-xs btn-default dropdown-toggle">Choose Action <span class="caret"></span></button>
							  <ul class="dropdown-menu">
								<li><a href="#" data-toggle="modal" data-target="#myModalDelete<?php echo $selected_item_count;?>"><i class="fa fa-trash-o text-danger"></i> Delete</a></li>
								<li><a href="#" data-toggle="modal" data-target="#myModalEdit<?php echo $selected_item_count;?>"><i class="fa fa-edit text-primary"></i> Edit</a></li>
								<li><a href="#" data-toggle="modal" data-target="#myModal_add_prodyct<?php echo $selected_item_count;?>"><i class="fa fa-plus text-success"></i> Add</a></li>
								<li><a href="#" data-toggle="modal" data-target="#myModal_sales<?php echo $selected_item_count;?>"><i class="fa fa-tag text-warning"></i> Sale</a></li>
								<li><a href="#" data-toggle="modal" data-target="#myModal_view_prodyct<?php echo $selected_item_count;?>"><i class="fa fa-eye"></i> View</a></li>
								<li class="divider"></li>
								<li><a href="#">Back</a></li>
							  </ul>
							</div-->
            			</td>
            		</tr>
            		
            		<!-- add product modal-->
		            	<div class="modal fade" id="myModal_add_prodyct<?php echo $selected_item_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		                    <br>
		                    <br>
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post" name="item_details_1">
		                        		<div class="modal-header">
			                                <h4 class="modal-title" id="myModalLabel">Add <?php echo $selected_item_name;?></h4>
			                            </div>
			                            <div class="modal-body">
			                            	<div class="col-md-12">
			                            		<label>Invoice Number</label>
	        									<input type="text" class="form-control" name="invoice1" value="<?php echo $_SESSION['item_invoice'];?>" placeholder="Enter Invoice No">
			                            	</div>
					                        <div class="clearfix"></div>
					                        
					                        <div class="col-md-6 pull-left">
					                        	<label>Item Availble In Shop</label>
												<input type="text" value="<?php echo $selected_item_available;?>" class="form-control" name="item_quantity_reminder_1" placeholder="Total Items In Shop" required="required" onkeyup="format_money_input(this);" style="width:95%">
					                        </div>
					                        <div class="col-md-6 pull-right">
					                        	<label>Item New Qty</label>
												<input type="text" class="form-control" id="item_quantity_reminder_loose_1<?php echo $selected_item_count;?>" name="item_quantity_reminder_loose_1" placeholder=" Enter Reminder" required="required" onkeyup="format_money_input(this);">
					                        </div>
					                        <div class="clearfix"></div>
					                        
					                        <div class="col-md-6 pull-left">
					                        	<label>Cost price / Puchase Price</label>
												<input type="text" class="form-control" id="item_cost_price_1<?php echo $selected_item_count;?>" name="item_cost_price_1" placeholder=" Enter Reminder" required="required" onkeyup="format_money_input(this); make_selling_price_on_looped_add(<?php echo $selected_item_tax;?>);" style="width:95%">
					                        </div>
					                        <div class="col-md-6 pull-right">
												<label>Selling Price</label>
												<input type="Enter Qty Reminder" id="item_price_1<?php echo $selected_item_count;?>" value="<?php echo $selected_item_price;?>" class="form-control" name="item_price_1" placeholder=" Enter Selling Price" required="required" onkeyup="format_money_input(this);">
											</div>
					                        <div class="clearfix"></div>
												
											<div class="col-md-12">
												<label>Expiry Date</label>
												<input type="text" value="<?php echo $selected_item_expiry_date;?>" class="form-control" name="update_expiry_date_1" placeholder="YYYY-MM-DD" onkeyup="format_date(this);" required="required">
											</div>
											<div class="clearfix"></div>
	
											<input type="hidden" value="<?php echo $_SESSION['read_barcode_session'];?>" class="form-control" name="item_barcode_1" placeholder="Scanned Barcode" required="required">	   
											<div class="clearfix"></div>
											<br>
											<div class="col-md-12">
												<div class="list-group">
													<span class=" list-group-item list-group-item-heading list-group-item-success active">DESCRIPTION <span class="pull-right">VALUE [MALOTI]</span></span>
													<span class=" list-group-item">Product Total Cost     <span class="pull-right"><?php echo number_format($selected_item_cost_price,2);?></span></span>
													<span class=" list-group-item">Product Unit  Cost     <span class="pull-right"><?php echo number_format($selected_item_unit_cost_price,2);?></span></span>
													<span class=" list-group-item">Product Selling Price  <span class="pull-right"><?php echo number_format($selected_item_price,2);?></span></span>
													<span class=" list-group-item">Product Profit         <span class="pull-right"><?php echo number_format($selected_item_price - $selected_item_unit_cost_price,2);?></span></span>
													<span class=" list-group-item">Product Total Profit   <span class="pull-right"><?php echo number_format(($selected_item_price - $selected_item_unit_cost_price)  * ($selected_item_quantity_reminder),2);?></span></span>
												</div>
											</div>
											<div class="clearfix"></div>                             
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
			                                <button type="submit" class="btn btn-sm btn-outline-primary" name="save_item_1<?php echo $selected_item_count;?>">Save Item</button>
			                            </div>
			                            <?php
			                            	
			                            	if(isset($_POST['save_item_1'.$selected_item_count])){
			                            	
		                            			//assigning variables from input
	
			                            		$item_quantity_reminder_1 = mysqli_real_escape_string($db,$_POST['item_quantity_reminder_1']);
			                            		//formating number by removing commas
			                            			$item_quantity_reminder_1 = str_ireplace(",", "", $item_quantity_reminder_1);
	
			                            		//new loose
			                            		$item_quantity_reminder_loose_1 = mysqli_real_escape_string($db,$_POST['item_quantity_reminder_loose_1']);
			                            		//formating number by removing commas
			                            			$item_quantity_reminder_loose_1 = str_ireplace(",", "", $item_quantity_reminder_loose_1);
			                            			
			                            		$item_price_1 = mysqli_real_escape_string($db,$_POST['item_price_1']);
			                            		//formating number by removing commas
			                            			$item_price_1 = str_ireplace(",", "", $item_price_1);
	
			                            		$item_cost_price_1 = mysqli_real_escape_string($db,$_POST['item_cost_price_1']);
			                            		//formating number by removing commas
			                            			$item_cost_price_1 = str_ireplace(",", "", $item_cost_price_1);
	
			                            		$item_update_expiry_date_1 = mysqli_real_escape_string($db,$_POST['update_expiry_date_1']);
			                            		
			                            		//$item_cost_price_1 = $item_cost_price_1 + ($item_cost_price_per_single * $item_quantity_reminder_1);
			                            		
			                            		//echo "Old price plus new price M".$item_cost_price_1;
			                            		$item_quantity_reminder_1 = $item_quantity_reminder_loose_1;
			                            		
			                            		$selected_item_unit_cost_price_1 = $item_cost_price_1 / (($selected_item_quantity_per_package * $item_package_quantity_1) +$item_quantity_reminder_loose_1);
	
			                            		$item_reg_date_1 = date('Y-m-d',strtotime('+0 days'));
			                            		$_SESSION['item_invoice'] = mysqli_real_escape_string($db,$_POST['invoice1']);
			                            		
			                            		$add_item_available = ($item_package_quantity_1 * $selected_item_quantity_per_package) + $item_quantity_reminder_1;
			                            		
			                            		$invoice_item_available = ($item_package_quantity_1 * $selected_item_quantity_per_package) + $item_quantity_reminder_loose_1;
			                            		
			                            		//checking number validation
			                            		if(is_numeric($item_package_quantity_1) == true && is_numeric($item_quantity_reminder_1) == true && is_numeric($item_quantity_reminder_loose_1) == true){
			                            			
			                            			// Attempt update query execution
													$sql="UPDATE stock SET item_package_quantity = '$item_package_quantity_1', item_quantity_reminder = '$item_quantity_reminder_1', item_available = '$add_item_available', item_available_previous = '$selected_item_available', item_sales_cout = '0', item_price = '$item_price_1', item_previous_selling_price = '$selected_item_price', item_stock_price = '$item_stock_price_1', item_cost_price = '$item_cost_price_1', item_unit_cost_price = '$selected_item_unit_cost_price_1', item_previous_cost_price = '$selected_item_cost_price', item_previous_unit_cost_price = '$selected_item_unit_cost_price', item_recorder = '$user_user_count', item_expiry_date = '$item_update_expiry_date_1' where item_count = '$selected_item_count'";
													
													if(mysqli_query($db, $sql)){
														
														// successefull message alert
														$adding_item_status_1 = "true";
														
														//insert into stock invoice
														$sql_invoice = "INSERT INTO stock_invoice 
														(item_name, item_available, item_barcode, item_recorder, item_reg_date, item_month, item_year, item_invoice, item_cost_price) VALUES
														('$selected_item_name', '$invoice_item_available','$selected_item_barcode', '$user_user_count', '$item_reg_date_1', '$sales_separated_month', '$sales_separated_year', '$_SESSION[item_invoice]', '$item_cost_price_1')";
																
														if (mysqli_query($db, $sql_invoice)) {
															$adding_item_status = "true";
															$_SESSION['read_barcode_session'] = "none";
														}else{
															//echo "Error: " . $sql . "<br>" . mysqli_error($sql_invoice);
															//$adding_item_status = "false";
															//$_SESSION['read_barcode_session'] = "none";
														}	
														
														//echo $selected_sub_barcode;
														//if merged status is true
														if($merging_tatus_availble == "yes"){
															//updating merged item
															$sql_update_merged = "UPDATE stock SET item_package_quantity = '0', item_quantity_reminder = '0', item_available = '0', item_sales_cout = '0', item_recorder = '$user_user_count' where item_barcode = '$selected_sub_barcode'";
															if(mysqli_query($db, $sql_update_merged)){
																//
															}else{
																//echo "Error: " . $sql . "<br>" . mysqli_error($sql_invoice);
																echo "Error: " . $sql_update_merged . "<br>" . mysqli_error($sql_update_merged);
															}
														}	
																																																																			
													}else{
														//error message
														//echo "Error: " . $sql . "<br>" . mysqli_error($db);
														$adding_item_status_1 = "false";
													}
			                            		}else{
			                            			$adding_item_status_1 = "false_num";
			                            		}
												
			                            	}
			                            ?>
		                        	</form>
		                        </div>
		                    </div>
		                </div>
		                <!-- end of modal-->
		                
            		<!-- edit modal-->
	            	<div class="modal fade" id="myModalEdit<?php echo $selected_item_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	                    <br>
	                    <br>
	                    <div class="modal-dialog">
	                        <div class="modal-content">
	                        	<form method="post">
	                        		<div class="modal-header text-center">
		                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-edit"></i> Edit Item</h4>
		                            </div>
		                            <div class="modal-body">
		                            	<div class="col-md-12">
		                            		<label>Category</label>
		                            		<select class=" form-select" name="update_item_category">
		                            			<option><?php echo $selected_item_category;?></option>
		                            			<?php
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
		                            			?>
		                            		</select>
		                            	</div>
		                            	<div class="clearfix"></div>

										<div class="col-md-12">
											<label>Item Name</label>
											<input type="text" value="<?php echo $selected_item_name;?>" class="form-control" name="update_item_name" placeholder="update_Enter Name" required="required">
										</div>
										<div class="clearfix"></div>
										
										<div class="col-md-6 pull-left">
											<label>Item Tax</label>
											<input type="text" value="<?php echo $selected_item_tax;?>" class="form-control" id="update_item_tax<?php echo $selected_item_count;?>" name="update_item_tax" placeholder="15" required="required" onkeyup="format_money_input(this);" style="width:95%">
										</div>
										<div class="col-md-6 pull-right">
											<label>Item Quantity</label>
											<input type="text" value="<?php echo $selected_item_quantity_reminder;?>" class="form-control" id="update_item_quantity_reminder<?php echo $selected_item_count;?>" name="update_item_quantity_reminder" placeholder=" Enter Stock Price" required="required" onkeyup="format_money_input(this);">
										</div>
										<div class="clearfix"></div>
										
										<div class="col-md-6 pull-left">
											<label>Cost Price/Purchase Price</label>
											<input type="text" value="<?php echo $selected_item_cost_price;?>" class="form-control" id="update_item_cost_price<?php echo $selected_item_count;?>" name="update_item_cost_price" placeholder=" Enter Stock Price" required="required" onkeyup="format_money_input(this); make_selling_price_on_looped_edit();" style="width:95%">
										</div>
										<div class="col-md-6 pull-right">
											<label>Selling Price</label>
											<input type="text" value="<?php echo $selected_item_price;?>" class="form-control" id="update_item_price<?php echo $selected_item_count;?>" name="update_item_price" placeholder=" Enter Price" required="required" onkeyup="format_money_input(this);">
										</div>
										<div class="clearfix"></div>

										
										<div class="col-md-12 pull-right">
											<label>Expiry Date</label>
											<input type="text" value="<?php echo $selected_item_expiry_date;?>" class="form-control" name="update_expiry_date" placeholder="YYYY-MM-DD" onkeyup="format_date(this);" required="required">
										</div>
										<div class="clearfix"></div>
										<br>
										<div class="col-md-12">
											<div class="list-group">
												<span class=" list-group-item list-group-item-heading list-group-item-success active">DESCRIPTION <span class="pull-right">VALUE [MALOTI]</span></span>
												<span class=" list-group-item">Product Total Cost     <span class="pull-right"><?php echo number_format($selected_item_cost_price,2);?></span></span>
												<span class=" list-group-item">Product Unit  Cost     <span class="pull-right"><?php echo number_format($selected_item_unit_cost_price,2);?></span></span>
												<span class=" list-group-item">Product Selling Price  <span class="pull-right"><?php echo number_format($selected_item_price,2);?></span></span>
												<span class=" list-group-item">Product Profit         <span class="pull-right"><?php echo number_format($selected_item_price - $selected_item_unit_cost_price,2);?></span></span>
												<span class=" list-group-item">Product Total Profit   <span class="pull-right"><?php echo number_format(($selected_item_price - $selected_item_unit_cost_price)  * $selected_item_quantity_reminder,2);?></span></span>
											</div>
										</div>
										<div class="clearfix"></div>
		                            </div>
		                            <div class="modal-footer">
		                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
		                                <button type="submit" class="btn btn-sm btn-outline-primary" name="Edit_button<?php echo $selected_item_count;?>">Proceed</button>
		                            </div>
		                            <?php
		                            //$item_available_sales = str_ireplace(",", "", $item_available_sales);

		                            	
		                            	if(isset($_POST['Edit_button'.$selected_item_count])){
		                            		$update_item_category = mysqli_real_escape_string($db,$_POST['update_item_category']);
		                            		$update_item_name  = mysqli_real_escape_string($db,$_POST['update_item_name']); 

		                            		$update_item_quantity_reminder = mysqli_real_escape_string($db,$_POST['update_item_quantity_reminder']);
		                            		//formating number for calculations by removing comma
		                            			$update_item_quantity_reminder = str_ireplace(",", "", $update_item_quantity_reminder);

		                            		$update_item_price = mysqli_real_escape_string($db,$_POST['update_item_price']);
		                            		//formating number for calculations by removing comma
		                            			$update_item_price = str_ireplace(",", "", $update_item_price);

		                            		$update_item_cost_price = mysqli_real_escape_string($db,$_POST['update_item_cost_price']);
		                            		//formating number for calculations by removing comma
		                            			$update_item_cost_price = str_ireplace(",", "", $update_item_cost_price);

		                            		$update_item_reg_date = date('Y-m-d',strtotime('+0 days'));
		                            		$update_expiry_date = mysqli_real_escape_string($db,$_POST['update_expiry_date']);
		                            		$update_item_tax = mysqli_real_escape_string($db,$_POST['update_item_tax']);
		                            		//formating number for calculations by removing comma
		                            			$update_item_tax = str_ireplace(",", "", $update_item_tax);

		                            		
		                            		$update_item_available_1 = $update_item_quantity_reminder;																	
                        					
                            					//calculating unit price
												$update_item_unit_cost_price = $update_item_cost_price / $update_item_available_1;
												
												//calculating predicted price
												$update_item_price_predicted = ($update_item_cost_price / $update_item_available_1);
												$update_item_price_predicted = $update_item_price_predicted + ($update_item_price_predicted * 0.25);

                        					
                        					//managing update available when editing item
                        					
                        					$update_item_available = $update_item_available_1 - $selected_item_item_sales_cout;
                        					
                        					// checking inputs validations
                        					if(is_numeric($update_item_quantity_reminder) == true && is_numeric($update_item_price) == true){
                        						
                        						// Check connection
												if($db == false){
												
													die("ERROR: Could not connect. " . mysqli_connect_error());
												}
			                            																		
												// Attempt update query execution
												$sql="UPDATE stock SET  item_category = '$update_item_category', item_name = '$update_item_name', item_quantity_reminder = '$update_item_quantity_reminder', item_available = '$update_item_available',item_price = '$update_item_price', item_price_predicted = '$update_item_price_predicted', item_cost_price = '$update_item_cost_price', item_unit_cost_price = '$update_item_unit_cost_price', item_recorder = '$user_user_count', item_tax = '$update_item_tax', item_expiry_date = '$update_expiry_date' where item_count = '$selected_item_count'";
												
												if(mysqli_query($db, $sql)){
													
													// successefull message alert
													$edit_item_status = "true";																
																														
												}else{
													//error message
													echo "Error: " . $sql . "<br>" . mysqli_error($db);
													$edit_item_status = "false";
												}
                        					}else{
                        						$edit_item_status = "false_num";
                        					}
            					
		                            		

		                            	}
		                            ?>
	                        	</form>
	                        </div>
	                    </div>
	                </div>
	                <!-- end of modal-->

            		<!-- delete modal-->
		            	<div class="modal fade" id="myModalDelete<?php echo $selected_item_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		                    <br>
		                    <br>
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post">
		                        		<div class="modal-header text-center">
			                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Deleting Item "<?php echo $selected_item_name;?>"</h4>
			                            </div>
			                            <div class="modal-body">
											<label>Do you want to delete this item?</label>
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
			                                <button type="submit" class="btn btn-sm btn-outline-primary" name="delete_stock<?php echo $selected_item_count;?>">Proceed</button>
			                            </div>
			                            <?php
			                            	
			                            	if(isset($_POST['delete_stock'.$selected_item_count])){
			                            	
			                            		// Check connection
												if($db == false){
												
													die("ERROR: Could not connect. " . mysqli_connect_error());
												}
			                            																		
												// Attempt update query execution
												$sql="DELETE FROM stock WHERE item_count = '$selected_item_count'";
												
												if(mysqli_query($db, $sql)){
													
													// successefull message alert
													$delete_item_status = "true";
																																														
												}else{
													//error message
													echo "Error: " . $sql . "<br>" . mysqli_error($db);
													$delete_item_status = "false";
												}
		
			                            	}
			                            ?>
		                        	</form>
		                        </div>
		                    </div>
		                </div>
		                <!-- end of modal-->

            		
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
											<label>Sale Price</label>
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
				              	    <meta http-equiv="refresh" content="2; url='stock_managemet.php'">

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
							    						
    						
                			//showing item delete statuses
                			if($delete_item_status == "true"){
        						?>
        							<div class="alert alert-success alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="glyphicon glyphicon-ok"></i> Item Deleted successefully</strong>.
				              	    </div>
				              	    <meta http-equiv="refresh" content="2; url='stock_managemet.php'">

        						<?php
    						}else if($delete_item_status == "false"){
        						?>
        							<div class="alert alert-danger alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="fa fa-warning"></i> Item cannot be deleted</strong>.
				              	    </div>
				              	    <meta http-equiv="refresh" content="2; url='stock_managemet.php'">

        						<?php
    						}
    						    						
    						//showing item edited statuses
                			if($edit_item_status == "true"){
        						?>
        							<div class="alert alert-success alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="glyphicon glyphicon-ok"></i> Item edited successefully</strong>.
				              	    </div>
				              	    <meta http-equiv="refresh" content="2; url='stock_managemet.php'">

        						<?php
    						}else if($edit_item_status == "false"){
        						?>
        							<div class="alert alert-danger alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="fa fa-warning"></i> Item cannot be edited</strong>.
				              	    </div>
				              	    <!--meta http-equiv="refresh" content="2; url='manage_stock.php'"-->

        						<?php
    						}else if($edit_item_status == "false_num"){
        						?>
        							<div class="alert alert-danger alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="fa fa-warning"></i> You have entered invalid price, stock price, remender or quantity values</strong>.
				              	    </div>
				              	    <!--meta http-equiv="refresh" content="2; url='manage_stock.php'"-->

        						<?php
    						}
    						
    						if($adding_item_status_1 == "true"){ 
        						?>
        							<div class="alert alert-success alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="glyphicon glyphicon-ok"></i> Item added successefully</strong>.
				              	    </div>
				              	    <meta http-equiv="refresh" content="2; url='stock_managemet.php'">

        						<?php
    						}else if($adding_item_status_1 == "false"){ 
        						?>
        							<div class="alert alert-danger alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="fa fa-warning"></i> Error, Item not added</strong>.
				              	    </div>
				              	    <!--meta http-equiv="refresh" content="2; url='manage_stock.php'"-->

        						<?php
    						}else if($adding_item_status_1 == "false_num"){ 
        						?>
        							<div class="alert alert-danger alert-dismissible fade in" role="alert">
				              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
				              			<strong><i class="fa fa-warning"></i> You have entered invalid remender or quantity values</strong>.
				              	    </div>
				              	    <!--meta http-equiv="refresh" content="2; url='manage_stock.php'"-->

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
					$item_array[] = $selected_item_category;
					$item_array[] = $selected_item_barcode;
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
