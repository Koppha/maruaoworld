<?php
	include("includes/user.php");

	if($user_role != "Admin"){
		header("location:pos_sales_panel.php");
		exit();
	}
	
	//clerck register status
	$clerck_reg_status = "none";
	$activating_status = "none";
	$blocking_status = "none";
	$editing_status = "none";
	
	function dateDiffIndays($date1,$date2){
		
		$diff = strtotime($date2) - strtotime($date1);
		
		return abs(round($diff / 86400));
	}

	//adding asset
	if(isset($_POST['add_asset'])){
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}

		$asset_name = mysqli_real_escape_string($db,$_POST['asset_name']);
		$asset_cost = mysqli_real_escape_string($db,$_POST['asset_cost']);
			//formating money input for calculations
				$asset_cost = str_ireplace(",", "", $asset_cost);

		$asset_cost_available = mysqli_real_escape_string($db,$_POST['asset_cost']);
		$asset_category = mysqli_real_escape_string($db,$_POST['asset_category']);
		$asset_description = mysqli_real_escape_string($db,$_POST['asset_description']);
		$asset_date = mysqli_real_escape_string($db,$_POST['asset_date']);
		$asset_month = date("m");
		$asset_year = date("Y");
		$asset_depr_or_Apr = mysqli_real_escape_string($db,$_POST['asset_depr_or_Apr']);
		$asset_dif_cost_percent = mysqli_real_escape_string($db,$_POST['asset_dif_cost_percent']);
			//formating money input for calculations
				$asset_dif_cost_percent = str_ireplace(",", "", $asset_dif_cost_percent);
		
		$sql="INSERT INTO business_assets 
		(asset_name, asset_cost, asset_cost_available, asset_category, asset_description, asset_date, asset_month, asset_year, asset_depr_or_Apr, asset_dif_cost_percent, asset_recorder) VALUES
		('$asset_name', '$asset_cost', '$asset_cost_available', '$asset_category', '$asset_description', '$asset_date', '$asset_month', '$asset_year', '$asset_depr_or_Apr', '$asset_dif_cost_percent', '$user_user_count')";
				
		if (mysqli_query($db, $sql)) {
			$clerck_reg_status = "true";
		}else{
			echo "Error: " . $sql . "<br>" . mysqli_error($db);
			$clerck_reg_status = "false";
		}
		mysqli_close($db);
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
		
	<!-- mai menu-->
	<?php 
		include("system_menu.php");
	?>	
	
	<!-- add payment method modal-->
    	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                	<form method="post">
                		<div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">Adding Asset</h4>
                        </div>
                        <div class="modal-body">
                        	<div class="col-md-6 pull-left">
                        		<label>Asset Name</label>
								<input type="text" class="form-control" name="asset_name" placeholder="Asset Name" required="required" style="width:95%">
                        	</div>
                        	<div class="col-md-6 pull-right">
                        		<label>Received Date</label>
								<input type="text" class="form-control" name="asset_date" placeholder="YYYY-MM-DD" required="required" onkeyup="format_date(this);">
                        	</div>
							<div class="clearfix"></div>	
							
							<div class="col-md-6 pull-left">
                        		<label>Asset Cost</label>
								<input type="text" class="form-control" name="asset_cost" placeholder="Asset Cost" required="required" onkeyup="format_money_input(this);" style="width:95%">
                        	</div>
							<div class="col-md-6 pull-right">
                        		<label>Asset Category</label>
								<select class="form-select" name="asset_category">
									<option>Fixed Asset</option>
									<option>Current Asset</option>
								</select>
                        	</div>
							<div class="clearfix"></div>	
							
							<div class="col-md-12">
                        		<label>Asset Description</label>
								<textarea class="form-control" name="asset_description"></textarea>
                        	</div>
							<div class="clearfix"></div>
							
							
							<div class="col-md-6 pull-left">
                        		<label>Value Otpion</label>
								<select class="form-select" name="asset_depr_or_Apr" style="width:95%">
									<option value="loose">Loose Value (Depreciation)</option>
									<option value="add">Add Value</option>
									<option value="none">N/P</option>
								</select>
                        	</div>
							<div class="col-md-6 pull-right">
                        		<label>Percentage</label>
								<input type="text" class="form-control" name="asset_dif_cost_percent" placeholder="10 not 10%" required="required" onkeyup="format_money_input(this);">
                        	</div>
							<div class="clearfix"></div>										                                
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-sm btn-outline-primary" name="add_asset">Add</button>
                        </div>
                        
                	</form>
                </div>
            </div>
        </div>
        <!-- end of modal-->

	
	
	<div id="content" class="app-content">
		<h1 class="page-header text-center">ASSET REGISTRATION</h1>
		<hr class="mb-4" />
		<div class="" style="padding-bottom:10px">
			<table style="width:100%;">
				<tbody>
					<tr>
						<th>
							<div class="btn-group-sm text-lg-start col-6">
								<input type="text" placeholder="Filter" id="filterTableInput" class="form-control" style="height:30px; width:60%">
							</div>
						</th>
						<th>
							<div class="btn-group-sm text-lg-end col-6" style="float:right;">	
								<a href="#" data-bs-toggle="modal" data-bs-target="#myModal" type="button" class="btn btn-sm btn-info">
                                    Add Asset <i class="fa fa-plus"></i>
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
			<!-- displaying the message if clerck is registered-->
	    		<?php
	    			if($clerck_reg_status == "true"){
	        			?>
	        				<br>
	        				<div class="alert alert-success alert-dismissible  fade show p-3" role="alert">	              		    
		              			<strong><i class="glyphicon glyphicon-ok"></i> Asset is registered successefully</strong>.
		              	    </div>
	        			<?php
	        			
	    			}else if($clerck_reg_status == "false"){
	        			?>
	        				<br>
	        				<div class="alert alert-danger alert-dismissible  fade show p-3" role="alert">
		              			<strong><i class="fa fa-warning"></i> Error!! Asset cannot be registered</strong>.
		              	    </div>
	        			<?php
	    			}
	
	    		?>
		</div>
		<div class="clearfix"></div>
		<div class=" " id="print-me">
	
			<table class="table table-hover" id="dataTables-example">
	        	<thead class="bg-primary">
	        		<tr>
	        			<th>No</th>
	        			<th>Name</th>
	        			<th>Category</th>
	        			<th>Brand New Cost</th>
	        			<th>Dep / App</th>
	        			<th>Actual Cost</th>
	        			<th>Registered By</th>
	        			<th>Received Date</th>
	        			<th class="text-right">Action</th>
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
							
						$total_asstes_cost = 0;	
						$sql = "SELECT * FROM business_assets ORDER BY asset_count DESC";
						
						$count = 0;
					
						if($result = mysqli_query($db, $sql)){
					
							if(mysqli_num_rows($result) > 0){
							
								while($row = mysqli_fetch_array($result)){
	
									$asset_name = $row['asset_name'];
									$asset_cost = $row['asset_cost'];
									$asset_cost_available = $row['asset_cost'];
									$asset_category = $row['asset_category'];
									$asset_description = $row['asset_description'];
									$asset_date = $row['asset_date'];
									$asset_month = $row['asset_month'];
									$asset_year = $row['asset_year'];
									$asset_depr_or_Apr = $row['asset_depr_or_Apr'];
									$asset_dif_cost_percent = $row['asset_dif_cost_percent'];
									$asset_recorder = $row['asset_recorder'];
									$asset_count =$row['asset_count'];
									
									$current_date_now = date("Y-m-d");
									//date difference
										$days_in_diff = dateDiffInDays($asset_date, $current_date_now);
									
									$add_loose_value = 0;
									
									if($days_in_diff < 1){
										$total_years = 0;
										$add_loose_value = $asset_cost;
										//echo $asset_name." ,";
									}else{
										$total_years = $days_in_diff / 360;
										
										//convert number to integer
										$total_years = (int)$total_years;
										
										$duction_value_per = ($asset_cost * $asset_dif_cost_percent/100);
										//calculating depreciation
											if($asset_depr_or_Apr == "loose"){
												$add_loose_value = $asset_cost - ($duction_value_per * $total_years);
												
											}else if($asset_depr_or_Apr == "add"){
												$add_loose_value = $asset_cost + ($duction_value_per * $total_years);
												
											}else if($asset_depr_or_Apr == "none" || $total_years < 1){
												$add_loose_value = $asset_cost;
												
											}
									}
									
									$total_asstes_cost = $total_asstes_cost + $add_loose_value;
									
	
									//selecting user insert
									$sql_user = "SELECT * FROM users WHERE user_count = '$asset_recorder'";
									
									if($result_user = mysqli_query($db, $sql_user)){
								
										if(mysqli_num_rows($result_user) > 0){
										
											while($row_user = mysqli_fetch_array($result_user)){
															
												$selected_user_name = $row_user['name'];
												$selected_user_surname = $row_user['surname'];
												
												
											}
										}
									}
									
									$count = $count + 1;
									
									
	        	?>
	        		<tr>
	        			<td><?php echo $count;//." ".$total_years;t;?></td>
	        			<td><?php echo htmlspecialchars($asset_name);?></td>
	        			<td><?php echo $asset_category;?></td>
	        			<td class="text-right"><span class="pull-right"><?php echo number_format($asset_cost,2);?></span></td>
	        			<td><b><?php echo $asset_depr_or_Apr;?></b> value</td>
	        			<td class="text-right"><span class="pull-right"><?php echo number_format($add_loose_value,2);?></span></td>
	        			<td><?php echo $selected_user_name." ".$selected_user_surname;?></td>
	        			<td><?php echo $asset_date;?></td>
	        			<td class="text-right">
	        				<div class="pull-right">
	        					<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#myModalview<?php echo $asset_count;?>"><i class="fa fa-eye"></i> </button>
	        					<button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#myModalDelete<?php echo $asset_count;?>"><i class="fa fa-times"></i> </button>
	        				</div> 
	        			</td>
	        			
	        			<!-- delete modal-->
		            	<div class="modal fade" id="myModalview<?php echo $asset_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		            		<br>
		            		<br>
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post">
		                        		<div class="modal-header">
			                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-eye"></i> View Asset Desc "<?php echo  htmlspecialchars($asset_name);?>"</h4>
			                            </div>
			                            <div class="modal-body">
											<label><?php echo htmlspecialchars($asset_description)?></label>
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-outline-default" data-bs-dismiss="modal">Close</button>
			                            </div>
		                        	</form>
		                        </div>
		                    </div>
		                </div>
		                <!-- end of modal-->
	
	        			<!-- delete modal-->
		            	<div class="modal fade" id="myModalDelete<?php echo $asset_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		            		<br>
		            		<br>
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post">
		                        		<div class="modal-header">
			                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Deleting Asset "<?php echo  htmlspecialchars($asset_name);?>"</h4>
			                            </div>
			                            <div class="modal-body">
											<label>Do you want to delete this asset?</label>
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
			                                <button type="submit" class="btn btn-sm btn-outline-primary" name="delete_pmethod<?php echo $asset_count;?>">Proceed</button>
			                            </div>
			                            <?php
			                            	if(isset($_POST['delete_pmethod'.$asset_count])){
			                            		
			                            		// Check connection
												if($db == false){
												
													die("ERROR: Could not connect. " . mysqli_connect_error());
												}
												
																													
												// Attempt update query execution
												$sql="DELETE FROM business_assets WHERE asset_count = '$asset_count'";
												
												if(mysqli_query($db, $sql)){
													
													// successefull message alert
													$blocking_status = "true";
												}else{
													//error message
													$blocking_status = "false";
												}
	
			                            	}
			                            ?>
		                        	</form>
		                        </div>
		                    </div>
		                </div>
		                <!-- end of modal-->
		                
		                
	
	        		</tr>
	        		
	        		<?php	
	        						
	        					}
	        				}
	        			}
	        			mysqli_close($db);
	        			
	        			
						//showing blocking statuses
	        			if($blocking_status == "true"){
							?>
								<div class="alert alert-success alert-dismissible fade show p-3" role="alert">
			              			<strong><i class="glyphicon glyphicon-ok"></i> Deleted successefully</strong>.
			              	    </div>
			              	    <meta http-equiv="refresh" content="2; url=''">
	
							<?php
						}else if($blocking_status == "false"){
							?>
								<div class="alert alert-danger alert-dismissible fade show p-3" role="alert">
			              			<strong><i class="fa fa warning"></i> Cannot Deleted</strong>.
			              	    </div>
	
							<?php
						}			                    						
	        		?>
	        		<tr>
	        			<td colspan="5">Total Assets Costs</td>
	        			<td class="text-right"><span class="pull-right"><?php echo number_format($total_asstes_cost,2);?></sapn></td>
	        			<td colspan="3"></td>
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
