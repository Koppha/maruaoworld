<?php
	include("includes/user.php");
	
	//clerck register status
	$password_status = "none";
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
		<h1 class="page-header text-center">Edit Profile Details</h1>
		<hr class="mb-4" />
		<div class="clearfix"></div>
		<div class=" " id="print-me">
	
			<!-- displaying the message if clerck is registered-->
        		<div class="panel panel-primary">
                    <div class="panel-body">
                     
                   		<div class="panel panel-primary">
	                        <div class="panel-body">
	                       		<form method="post">
	                       			<label>Name:</label>
	                       			<input type="text" value="<?php echo $user_name;?>" name="clerck_name" class="form-control input-sm">
	                       			<label>Surname:</label>
	                       			<input type="text" value="<?php echo $user_surname;?>" name="clerck_name" class="form-control input-sm">
	                       			<br>
	                       			<button class="btn btn-sm btn-primary active" disabled="disabled">SAVE</button>
	                       		</form>            
	                        </div>
	                    </div>
	                    
   						<div class="panel panel-primary">           						
	                        <div class="panel-body">
	                       		<form method="post">
	                       			<label>Current Password</label>
	                       			<input type="password" name="old_password" class="form-control input-sm" required="required">
	                       			<label>Password:</label>
	                       			<input type="password" name="new_password_1" class="form-control input-sm" required="required">
	                       			<label>Re-password:</label>
	                       			<input type="password" name="new_password_2" class="form-control input-sm" required="required">
	                       			<br>
	                       			<button type="submit" name="password_change" class="btn btn-sm btn-primary active">SAVE</button>
	                       			<?php include("includes/change_password.php");?>
	                       		</form>
	                       		<?php if($password_status == "success"){ ?>
	                       			<div class="alert alert-success alert-dismissible fade show p-3 mt-2" role="alert">
	                       				<strong>Password changed successfully.</strong>
	                       			</div>
	                       		<?php }else if($password_status == "old-not-match"){ ?>
	                       			<div class="alert alert-danger alert-dismissible fade show p-3 mt-2" role="alert">
	                       				<strong>Current password is incorrect.</strong>
	                       			</div>
	                       		<?php }else if($password_status == "new-not-match"){ ?>
	                       			<div class="alert alert-danger alert-dismissible fade show p-3 mt-2" role="alert">
	                       				<strong>New passwords do not match.</strong>
	                       			</div>
	                       		<?php }else if($password_status == "not-success"){ ?>
	                       			<div class="alert alert-danger alert-dismissible fade show p-3 mt-2" role="alert">
	                       				<strong>Could not update password. Please try again.</strong>
	                       			</div>
	                       		<?php } ?>
	                        </div>
	                    </div>

                    </div>
                </div>
	        
			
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
