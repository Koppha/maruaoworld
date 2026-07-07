<?php

	include("includes/expiray_dates.php");
	include("includes/stock_ordering_margin.php");
	//include("database-backup.php");
?>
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
						<a class="dropdown-item text-decoration-none p-3 bg-none" href="#">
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
						<a class="dropdown-item text-decoration-none p-3 bg-none" href="#" target="_blank">
							<div>
								<i class="bi bi-hdd-network h2 opacity-5 d-block my-1"></i>
							</div>
							<div class="fw-500 fs-10px text-white">
								POS SYSTEM
							</div>
						</a>
					</div>
					<div class="col-4">
						<a class="dropdown-item text-decoration-none p-3 bg-none" href="#">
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
						<a class="dropdown-item text-decoration-none p-3 bg-none" href="#">
							<div>
								<i class="bi bi-terminal h2 opacity-5 d-block my-1"></i>
							</div>
							<div class="fw-500 fs-10px text-white">
								HELPER
							</div>
						</a>
					</div>
					<div class="col-4">
						<a class="dropdown-item text-decoration-none p-3 bg-none" href="#">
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
						<a class="dropdown-item text-decoration-none p-3 bg-none" href="#">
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
				<?php
            		if($count_expiry != 0 || $count_margin != 0){
            	?>
				<div class="menu-badge bg-theme">
				</div>
				<?php
				
					}
				?>
			</a>
			<div class="dropdown-menu dropdown-menu-end mt-1 w-300px fs-11px pt-1">
				<h6 class="dropdown-header fs-10px mb-1">NOTIFICATIONS</h6>
				<div class="dropdown-divider mt-1"></div>
				<?php
            		if($count_expiry != 0){
            	?>
				<a class="d-flex align-items-center py-10px dropdown-item text-wrap" href="#">
					<div class="fs-20px">
						<i class="bi bi-calendar-x text-theme"></i>
					</div>
					<div class="flex-1 flex-wrap ps-3">
						<div class="mb-1 text-white">
							ITEMS TO EXPIRE SOON
						</div>
						<div class="small">
							<?php echo number_format($count_expiry);?>
						</div>
					</div>
					<div class="ps-2 fs-16px">
						<i class="bi bi-chevron-right"></i>
					</div>
				</a>
				<?php
					}
					
					if($count_margin != 0){
				?>
				<a class="d-flex align-items-center py-10px dropdown-item text-wrap" href="stock_level.php">
					<div class="fs-20px w-20px">
						<i class="fas fa-chart-line text-theme"></i>
					</div>
					<div class="flex-1 flex-wrap ps-3">
						<div class="mb-1 text-white">
							ITEMS ABOUT TO FINISH							
						</div>
						<div class="small">
							<?php echo number_format($count_margin);?>
						</div>
					</div>
					<div class="ps-2 fs-16px">
						<i class="bi bi-chevron-right"></i>
					</div>
				</a>
				<?php
					}
				?>	
				<hr class="bg-white-transparent-5 mb-0 mt-2" />
				<div class="py-10px mb-n2 text-center">
					<a class="text-decoration-none fw-bold" href="#">CLOSE</a>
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
				<a class="dropdown-item d-flex align-items-center" href="profile.php">
					PROFILE
					<i class="bi bi-person-circle ms-auto text-theme fs-16px my-n1"></i>
				</a>
				<!--a class="dropdown-item d-flex align-items-center" href="#">
					INBOX
					<i class="bi bi-envelope ms-auto text-theme fs-16px my-n1"></i>
				</a>
				<a class="dropdown-item d-flex align-items-center" href="#">
					CALENDAR
					<i class="bi bi-calendar ms-auto text-theme fs-16px my-n1"></i>
				</a-->
				<a class="dropdown-item d-flex align-items-center" href="settings.php">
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
					<!--div class="menu-item">
						<a class="menu-link" href="email_compose.html">
							<span class="menu-text">CREDIT SALES</span> 
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link" href="email_detail.html">
							<span class="menu-text">LAY-BUY</span> 
						</a>
					</div-->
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
						<a class="menu-link" href="cash_sales_tally.php">
							<span class="menu-text">SALES TALLY</span> 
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

			<!--admin menu -->
				<?php
					if($user_role == "Admin"){
					
					
				?>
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
							<a class="menu-link" href="stock_categories.php">
								<span class="menu-text">STOCK CETEGORY</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="stock_onsale.php">
								<span class="menu-text">STOCK ON SALE</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="combo_creation.php">
								<span class="menu-text">CREATE COMBO</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="combo_stock.php">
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
							<a class="menu-link" href="purchases_registration.php">
								<span class="menu-text">ADD PURCHASES</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="purchases_monthly.php">
								<span class="menu-text">MONTHLY</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="purchases_summary_day_range.php">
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
							<a class="menu-link" href="expenses_registration.php">
								<span class="menu-text">ADD EXPENSES</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="expense_monthly.php">
								<span class="menu-text">MONTHLY</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="expenses_summary_day_range.php">
								<span class="menu-text">RANGE</span> 
							</a>
						</div>
					</div>
				</div>
				<div class="menu-item">
					<a class="menu-link" href="profit_and_loss.php">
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
							<a class="menu-link" href="assets_registration.php">
								<span class="menu-text">ADD ASSETS</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="liabilities_registration.php">
								<span class="menu-text">ADD LIABILITIES</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="balance_sheet.php">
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
					<a class="menu-link" href="system_users.php">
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
							<a class="menu-link" href="system_settings.php">
								<span class="menu-text">BUSINESS INFO</span> 
							</a>
						</div>
						<div class="menu-item">
							<a class="menu-link" href="payment_methods.php">
								<span class="menu-text">PAYEMENT METHOD</span> 
							</a>
						</div>
					</div>
				</div>
				
				<?php
			
				}
			?>
			<!-- end of admin menu-->
		</div>
			
		<div class="p-3 px-4 mt-auto">
			<a class="btn d-block btn-outline-theme" href="#" target="_blank">
				<i class="fa fa-question-circle me-2 ms-n2 opacity-5"></i> HELP
			</a>
		</div>
	</div>
</div>
<button class="app-sidebar-mobile-backdrop" data-toggle-class="app-sidebar-mobile-toggled" data-toggle-target=".app">
</button>
	
	