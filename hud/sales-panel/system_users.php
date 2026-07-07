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
	
	
	if(isset($_POST['register_clerck'])){
		//connecting to database
	    	$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}

		$reg_clerck_name = mysqli_real_escape_string($db,$_POST['clerck_name']);
		$reg_clerck_surname = mysqli_real_escape_string($db,$_POST['clerck_surname']);
		$reg_clerck_email = mysqli_real_escape_string($db,$_POST['clerck_email']);
		$reg_clerck_password = password_hash("1111", PASSWORD_DEFAULT);
		$reg_clerck_role = mysqli_real_escape_string($db,$_POST['clerck_role']);
		$reg_clerck_reg_date = date('Y-m-d',strtotime('+0 days'));
		$reg_clerck_status = "Active";
		
		$sql="INSERT INTO users 
		(name, surname, email, password, role, reg_date, recorded_by, status) VALUES
		('$reg_clerck_name', '$reg_clerck_surname', '$reg_clerck_email', '$reg_clerck_password', '$reg_clerck_role', '$reg_clerck_reg_date', '$user_user_count', '$reg_clerck_status')";
				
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
	<!-- add product modal-->
    	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    		<br>
    		<br>
            <div class="modal-dialog">
                <div class="modal-content">
                	<form method="post">
                		<div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">Registering User</h4>
                        </div>
                        <div class="modal-body">
							<label>Clerck Name</label>
							<input type="text" class="form-control" name="clerck_name" placeholder="Enter Name" required="required">
							<label>Clerck Surname</label>
							<input type="text" class="form-control" name="clerck_surname" placeholder="Enter Surname" required="required">
							<label>Clerck Username</label>
							<input type="text" class="form-control" name="clerck_email" placeholder=" Enter Email" required="required">
							<label>Clerck Role</label>
							<select class=" form-select" name="clerck_role">
								<option value="Clerck">Clerck</option>
								<option value="Admin">Admin</option>
							</select>	                                
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-sm btn-outline-primary" name="register_clerck">Proceed</button>
                        </div>
                	</form>
                </div>
            </div>
        </div>
        <!-- end of modal-->

	
	<div id="content" class="app-content">
		<h1 class="page-header text-center">SYSTEM USERS</h1>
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
								<a href="#" data-bs-toggle="modal" data-bs-target="#myModal" type="button" class="btn btn-sm btn-primary">
                                    Add User <i class="fa fa-plus"></i>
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
	
			<table class="table" id="dataTables-example">
	        	<thead>
	        		<tr class="bg-primary">
	        			<th>No</th>
	        			<th>Clerck Name</th>
	        			<th>Email</th>
	        			<th>Role</th>
	        			<th>Registration Date</th>
	        			<th>Last Login</th>
	        			<th>Status</th>
	        			<th>Action</th>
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
							
						$sql = "select * from users ";
						
						$count = 0;
					
						if($result = mysqli_query($db, $sql)){
					
							if(mysqli_num_rows($result) > 0){
							
								while($row = mysqli_fetch_array($result)){
												
									$selected_user_name = $row['name'];
									$selected_user_surname = $row['surname'];
									$selected_user_email_address = $row['email'];
									$selected_user_role = $row['role'];
									$selected_user_password = $row['password'];
									$selected_user_reg_date = $row['reg_date'];
									$selected_user_last_login = $row['last_log_in'];
									$selected_user_status = $row['status'];
									$selected_user_count = $row['user_count'];
									
									$count = $count + 1;
	        	?>
	        		<tr>
	        			<td><?php echo $count;?></td>
	        			<td><?php echo htmlspecialchars($selected_user_name." ".$selected_user_surname);?></td>
	        			<td><?php echo htmlspecialchars($selected_user_email_address);?></td>
	        			<td><?php echo htmlspecialchars($selected_user_role);?></td>
	        			<td><?php echo $selected_user_reg_date;?></td>
		            	<td><?php echo $selected_user_last_login?></td>
	        			<td><?php echo $selected_user_status;?></td>
	        			<td>
	        				<div class="pull-right">
	        					<button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#myModalDelete<?php echo $selected_user_count;?>"><i class="fa fa-times"></i> </button> 
	        					<button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#myModalActivate<?php echo $selected_user_count;?>"><i class="fa fa-recycle"></i> </button>
	        					<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#myModalEdit<?php echo $selected_user_count;?>"><i class="fa fa-edit"></i> </button>
	        				</div>
	        			</td>
	        			
	        			<!-- delete modal-->
		            	<div class="modal fade" id="myModalDelete<?php echo $selected_user_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		            		<br>
		            		<br>
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post">
		                        		<div class="modal-header">
			                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Deleting Clerck</h4>
			                            </div>
			                            <div class="modal-body">
											<label>Do you want to delete this Clerck?</label>
											<br>
											<span class="btn btn-default btn-sm"><?php echo htmlspecialchars($selected_user_name." ".$selected_user_surname);?></span>
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
			                                <button type="submit" class="btn btn-sm btn-outline-primary" name="delete_clerck<?php echo $selected_user_count;?>">Proceed</button>
			                            </div>
			                            <?php
			                            	if(isset($_POST['delete_clerck'.$selected_user_count])){
			                            		
			                            		// Check connection
												if($db == false){
												
													die("ERROR: Could not connect. " . mysqli_connect_error());
												}
												
																													
												// Attempt update query execution
												$sql="UPDATE users SET  status  ='Blocked' where user_count ='$selected_user_count'";
												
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
		                
		                <!-- re-activating modal-->
		            	<div class="modal fade" id="myModalActivate<?php echo $selected_user_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post">
		                        		<div class="modal-header">
			                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-recycle"></i> Re-activating Clerck</h4>
			                            </div>
			                            <div class="modal-body">
											<label>Do you want to re-activate this Clerck?</label>
											<br>
											<span class="btn btn-default btn-sm"><?php echo htmlspecialchars($selected_user_name." ".$selected_user_surname);?></span>
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
			                                <button type="submit" class="btn btn-sm btn-outline-primary" name="activate_clerck<?php echo $selected_user_count;?>">Proceed</button>
			                            </div>
			                            <?php
			                            	if(isset($_POST['activate_clerck'.$selected_user_count])){
			                            		
			                            		// Check connection
												if($db == false){
												
													die("ERROR: Could not connect. " . mysqli_connect_error());
												}
												
																													
												// Attempt update query execution
												$sql="UPDATE users SET  status  ='Active' where user_count ='$selected_user_count'";
												
												if(mysqli_query($db, $sql)){
													
													// successefull message alert
													$activating_status = "true";
												}else{
													//error message
													$activating_status = "false";
	
												}
	
			                            	}
			                            ?>
		                        	</form>
		                        </div>
		                    </div>
		                </div>
		                <!-- end of modal-->
		                
		                <!-- edit modal-->
		            	<div class="modal fade" id="myModalEdit<?php echo $selected_user_count;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		            		<br>
		            		<br>
		                    <div class="modal-dialog">
		                        <div class="modal-content">
		                        	<form method="post">
		                        		<div class="modal-header">
			                                <h4 class="modal-title" id="myModalLabel"><i class="fa fa-edit"></i> Editing Clerck</h4>
			                            </div>
			                            <div class="modal-body">
											<label>Do you want to edit this clerck? </label>
											<br>
											<span class="btn btn-default btn-sm pull-right"><?php echo htmlspecialchars($selected_user_name." ".$selected_user_surname);?></span>
											<br>
											<label>Clerck Name</label>
											<input type="text" class="form-control" value="<?php echo htmlspecialchars($selected_user_name);?>" name="update_clerck_name" placeholder="Enter Name" required="required">
											<label>Clerck Surname</label>
											<input type="text" class="form-control" value="<?php echo htmlspecialchars($selected_user_surname);?>" name="update_clerck_surname" placeholder="Enter Surname" required="required">
											<label>Clerck Role</label>
											<select class=" form-select" name="update_clerck_role">
												<option value="<?php echo htmlspecialchars($selected_user_role);?>"><?php echo htmlspecialchars($selected_user_role);?> ['Current Role']</option>
												<option value="Clerck">Clerck</option>
												<option value="Admin">Admin</option>
											</select>
			                            </div>
			                            <div class="modal-footer">
			                                <button type="button" class="btn btn-sm btn-outline-default" data-bs-dismiss="modal">Close</button>
			                                <button type="submit" class="btn btn-sm btn-outline-primary" name="update_clerck_details<?php echo $selected_user_count;?>">Proceed</button>
			                            </div>
			                            <?php
			                            
			                            	if(isset($_POST['update_clerck_details'.$selected_user_count])){
			                            		// Check connection
												if($db == false){
												
													die("ERROR: Could not connect. " . mysqli_connect_error());
												}
												
												$update_clerck_name = mysqli_real_escape_string($db,$_POST['update_clerck_name']);
				                        		$update_clerck_surname = mysqli_real_escape_string($db,$_POST['update_clerck_surname']);
				                        		$update_clerck_role = mysqli_real_escape_string($db,$_POST['update_clerck_role']);
				                        		
												// Attempt update query execution
												$sql="UPDATE users SET  name = '$update_clerck_name', surname = '$update_clerck_surname', role = '$update_clerck_role' where user_count ='$selected_user_count'";
												
												if(mysqli_query($db, $sql)){
													
													// successefull message alert
													$editing_status = "true";
												}else{
													$editing_status = "false";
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
	        			
	        			//showing statuses
	        			if($activating_status == "true"){
							?>
								<div class="alert alert-success alert-dismissible fade show p-3" role="alert">
			              			<strong><i class="glyphicon glyphicon-ok"></i> User Re-activated successefully</strong>.
			              	    </div>
			              	    <meta http-equiv="refresh" content="2; url='system_users.php'">
	
							<?php
						}else if($activating_status == "false"){
							?>
								<div class="alert alert-danger alert-dismissible fade show p-3" role="alert">
			              			<strong><i class="fa fa-warning"></i> User Re-activation Failed</strong>.
			              	    </div>
			              	    <meta http-equiv="refresh" content="2; url='system_users.php'">
	
							<?php
						}
						
						//showing blocking statuses
	        			if($blocking_status == "true"){
							?>
								<div class="alert alert-success alert-dismissible fade show p-3" role="alert">
			              			<strong><i class="glyphicon glyphicon-ok"></i> User Blocked successefully</strong>.
			              	    </div>
			              	    <meta http-equiv="refresh" content="2; url='system_users.php'">
	
							<?php
						}else if($blocking_status == "false"){
							?>
								<div class="alert alert-danger alert-dismissible fade show p-3" role="alert">
			              			<strong><i class="fa fa warning"></i> User Not Blocked successefully</strong>.
			              	    </div>
	
							<?php
						}
						
						//editing blocking statuses
	        			if($editing_status == "true"){
							?>
								<div class="alert alert-success alert-dismissible fade show p-3" role="alert">
			              			<strong><i class="glyphicon glyphicon-ok"></i> User Edited successefully</strong>.
			              	    </div>
			              	    <meta http-equiv="refresh" content="2; url='system_users.php'">
	
							<?php
						}else if($editing_status == "false"){
							?>
								<div class="alert alert-danger alert-dismissible fade show p-3" role="alert">
			              			<strong><i class="fa fa warning"></i> User Not Edited successefully</strong>.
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
