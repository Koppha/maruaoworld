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
	
	if(isset($_POST['register_payment'])){
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}
	
		$reg_payment_method = mysqli_real_escape_string($db,$_POST['payment_method']);				                        		
		$reg_payment_date = date('Y-m-d');
		
		$sql="INSERT INTO payment_method 
		(payment_name, payment_recorder, payment_date) VALUES
		('$reg_payment_method', '$user_user_count', '$reg_payment_date')";
				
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
	
	<?php 
		include("system_menu.php");
	?>	
	
	<!-- add payment method modal-->
    	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <br>
            <br>
            <div class="modal-dialog">
                <div class="modal-content">
                	<form method="post">
                		<div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">Adding Payment Method</h4>
                        </div>
                        <div class="modal-body">
							<label>Payment Method</label>
							<input type="text" class="form-control" name="payment_method" placeholder="Payment Method" required="required">												                                
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-sm btn-outline-primary" name="register_payment">Add</button>
                        </div>
                	</form>
                </div>
            </div>
        </div>
        <!-- end of modal-->

	<div id="content" class="app-content">
		<h1 class="page-header text-center">PAYMENT METHOD</h1>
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
								<a href="#" data-bs-toggle="modal" data-bs-target="#myModal" type="button" class="btn btn-sm btn-info">
                                    Add Method <i class="fa fa-plus"></i>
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
			
			<?php
    			if($clerck_reg_status == "true"){
        			?>
        				<br>
        				<div class="alert alert-success alert-dismissible fade show p-3" role="alert">          		    
	              			<strong><i class="glyphicon glyphicon-ok"></i> Payment method is registered successefully</strong>.
	              	    </div>
        			<?php
        			
    			}else if($clerck_reg_status == "false"){
        			?>
        				<br>
        				<div class="alert alert-danger alert-dismissible fade show p-3" role="alert">
	              			<strong><i class="fa fa-warning"></i> Error!! Payment method cannot be registered</strong>.
	              	    </div>
        			<?php
    			}

    		?>

			
		</div>
		<div class="clearfix"></div>
		<div class=" " id="print-me">
	
			<table class="table" id="dataTables-example">
	        	<thead class="bg-primary">
	        		<tr>
	        			<th>No</th>
	        			<th>Name</th>
	        			<th>Registered By</th>
	        			<th>Date</th>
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
						$sql = "select * from payment_method ORDER BY payment_count DESC";
						
						$count = 0;
					
						if($result = mysqli_query($db, $sql)){
					
							if(mysqli_num_rows($result) > 0){
							
								while($row = mysqli_fetch_array($result)){
	
									$payment_name = $row['payment_name'];
									$payment_recorder = $row['payment_recorder'];
									$payment_date = $row['payment_date'];
									$payment_count = $row['payment_count'];
	
									//selecting user insert
									$sql_user = "SELECT * FROM users WHERE user_count = '$payment_recorder'";
									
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
	        			<td><?php echo $count;?></td>
	        			<td><?php echo $payment_name;?></td>
	        			<td><?php echo $selected_user_name." ".$selected_user_surname;?></td>
	        			<td><?php echo $payment_date;?></td>
	        			<td class="text-right">
	        				<div class="pull-right">
	        					<button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#myModalDelete<?php echo $payment_count;?>"><i class="fa fa-times"></i> </button> 
	        				</div>
	        			</td>
	        			
	        			<!-- delete modal-->
		            	<div class="modal fade" id="myModalDelete<?php echo $payment_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post">
		                        		<div class="modal-header">
			                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Deleting Payment Method "<?php echo  $payment_name;?>"</h4>
			                            </div>
			                            <div class="modal-body">
											<label>Do you want to delete this payment method?</label>
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
			                                <button type="submit" class="btn btn-sm btn-outline-primary" name="delete_pmethod<?php echo $payment_count;?>">Proceed</button>
			                            </div>
			                            <?php
			                            	if(isset($_POST['delete_pmethod'.$payment_count])){
			                            		
			                            		// Check connection
												if($db == false){
												
													die("ERROR: Could not connect. " . mysqli_connect_error());
												}
												
																													
												// Attempt update query execution
												$sql="DELETE FROM payment_method WHERE payment_count = '$payment_count'";
												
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
								<div class="alert alert-success alert-dismissible fade in" role="alert">
			              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
			              			<strong><i class="glyphicon glyphicon-ok"></i> Deleted successefully</strong>.
			              	    </div>
			              	    <meta http-equiv="refresh" content="2; url=''">
	
							<?php
						}else if($blocking_status == "false"){
							?>
								<div class="alert alert-danger alert-dismissible fade in" role="alert">
			              		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span></button>
			              			<strong><i class="fa fa warning"></i> Cannot Deleted</strong>.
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
