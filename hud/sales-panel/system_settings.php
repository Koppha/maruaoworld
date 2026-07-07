<?php
	include("includes/user.php");

	if($user_role != "Admin"){
		header("location:pos_sales_panel.php");
		exit();
	}
			
	if(isset($_POST['bussiness_change'])){
		//connecting to database
			$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
		
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}

		$business_name = mysqli_real_escape_string($db,$_POST['business_name']);
		$business_name_shortcut = mysqli_real_escape_string($db,$_POST['business_name_shortcut']);
		$business_address = mysqli_real_escape_string($db,$_POST['business_address']);
		$business_motto = mysqli_real_escape_string($db,$_POST['business_motto']);
		$business_sales_markup = mysqli_real_escape_string($db,$_POST['business_sales_markup']);
			//formating sales markup
				$business_sales_markup = str_ireplace(",", "", $business_sales_markup);
		$business_phone1 = mysqli_real_escape_string($db,$_POST['business_phone1']);
		$business_phone2 = mysqli_real_escape_string($db,$_POST['business_phone2']);
		$stock_price = mysqli_real_escape_string($db,$_POST['stock_price']);
		$lay_buy = mysqli_real_escape_string($db,$_POST['lay_buy']);
		$credit_sale = mysqli_real_escape_string($db,$_POST['credit_sale']);
		
		if($db == false){
													
			die("ERROR: Could not connect. " . mysqli_connect_error());
		}
		
		// Attempt update query execution
		$sql="UPDATE system_settings SET busines_name = '$business_name', business_name_short_cut = '$business_name_shortcut', business_address = '$business_address', business_motto = '$business_motto', business_sales_markup = '$business_sales_markup', business_phone_1 = '$business_phone1', business_phone_2 = '$business_phone2', bussiness_stock_price = '$stock_price', business_lay_buy = '$lay_buy', business_credit = '$credit_sale' where business_count ='$business_count'";
		
		if(mysqli_query($db, $sql)){
			// successefull message alert
			$password_status = "success";
		}else{
			$password_status = "not-success";
			echo mysqli_error($db);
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

	<div id="content" class="app-content">
		<div class="card mb-3">
			<div class="card-body">
				<h3 class="panel-title text-center text-uppercase">Edit Business Details</h3>				
				<hr class="mb-4" />
				
				<div class="col-md-12 pull-right">
            		<!-- displaying the message if clerck is registered-->
            		<div class="panel panel-primary">
                        <div class="panel-heading">
                            General Settings
                        </div>
                        <div class="panel-body">
                         	<form method="post">
	                       		<div class="panel panel-primary">
			                        <div class="panel-body">
		                       			<label>Business Name:</label>
		                       			<input type="text" value="<?php echo $busines_name;?>" name="business_name" class="form-control input-sm">
		                       			
		                       			<label>Business Name In Short Form:</label>
		                       			<input type="text" value="<?php echo $business_name_shortcut;?>" name="business_name_shortcut" class="form-control input-sm">
		                       			
		                       			<label>Business Motto</label>
		                       			<input type="text" value="<?php echo $business_motto;?>" name="business_motto" class="form-control input-sm">
		                       			
		                       			<label>Business Address</label>
		                       			<textarea class="form-control text-left" name="business_address" rows="4"><?php echo $business_address;?></textarea>
		                       			
		                       			<label>Business Phone 1:</label>
		                       			<input type="text" value="<?php echo $business_phone_1;?>" name="business_phone1" class="form-control input-sm">
		                       			
		                       			<label>Business Phone 2:</label>
		                       			<input type="text" value="<?php echo $business_phone_2;?>" name="business_phone2" class="form-control input-sm">
		                       		    
		                       		    <label>Sales Mark-up </label>
		                       			      
			                        	
			                        	<div class="form-group input-group btn-group-sm text-lg-start col-12">
											<input type="text" placeholder="20 not 20%" value="<?php echo $business_sales_markup;?>" name="business_sales_markup" class="form-control input-sm" onkeyup="format_money_input(this);">
											<span class="input-group-btn form-inline">
				                                <span class="btn btn-outline-default"><i class="fa fa-percentage"></i></span>
				                            </span>
										</div>

			                        </div>
			                    </div>
		                    
           						<div class="panel panel-primary">           						
			                        <div class="panel-body">
		                       			<label>Does Business Have Stock Price Sale?</label>
		                       			<select name="stock_price" class="form-control input-sm">
		                       				<option value="<?php echo $bussiness_stock_price;?>"><?php echo $bussiness_stock_price;?></option>
		                       				<option value="yes">YES</option>
		                       				<option value="no">NO</option>
		                       			</select>
		                       			<label>Does Business Have Lay-buy Sale?:</label>
		                       			<select name="lay_buy" class="form-control input-sm">
		                       				<option value="<?php echo $business_lay_buy;?>"><?php echo $business_lay_buy;?></option>
		                       				<option value="yes">YES</option>
		                       				<option value="no">NO</option>
		                       			</select>
		                       			<label>Does Business Have Credit Sale?</label>
		                       			<select name="credit_sale" class="form-control input-sm">
		                       				<option value="<?php echo $business_credit;?>"><?php echo $business_credit;?></option>
		                       				<option value="yes">YES</option>
		                       				<option value="no">NO</option>
		                       			</select>			                       			
		                       			<br>
		                       			<button type="submit" name="bussiness_change" class="btn btn-sm btn-primary active">SAVE</button>
		                       		           
			                        </div>
			                    </div>
							</form>
                        </div>
                    </div>
                </div>
				
				
							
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
