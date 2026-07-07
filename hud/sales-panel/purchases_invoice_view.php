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
	$adding_item_status_1 = "none";
	$merge_item_status = "none";
	$merge_insert_status = "none";
	$sale_item_status = "none";
	
	$generated_barcode = date("imshyd");
	
	if(!isset($_SESSION['view_invoice_amount']) || !isset($_SESSION['view_invoice']) || !isset($_SESSION['view_invoice_supplier'])){
		?>
			<meta http-equiv="refresh" content="0; url='purchases_registration.php'">
		<?php

	}
	//setting value if barcode session is not available
	if(!isset($_SESSION['read_barcode_session'])){
		$_SESSION['read_barcode_session'] = "none";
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
			
			///hide edit and del column
		        function hideElementByClassName() {
					const nodes = document.getElementsByClassName("hidde-me");
					//nodes.style.visibility = 'hidden';
					for(var i = 0; i < nodes.length; i++){
						//alert('me');
						document.getElementsByClassName('hidde-me')[i].style.display = "none";
					}
		        }
		        
			//print function
				function printDiv(divName){
					//hide html element first
					hideElementByClassName();
					
					//now you can print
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
	
    	<!-- modals-->

	
	<div id="content" class="app-content">
		<h1 class="page-header">INVOICE No: <?php echo $_SESSION['view_invoice'];?> <span class="pull-right">SUPPLIER: <?php echo $_SESSION['view_invoice_supplier'];?></span></h1>
		<hr class="mb-4" />
		<div class="clearfix"></div>
		<div class=" " id="print-me">
	
			<table class="table table-hover table-condensed" id="mytable">
            	<thead>
            		<tr class="bg-primary">
            			<th>ITEM</th>
            			<th>Barcode</th>
            			<th>QTY</th>
            			<th>Unit Price</th>
            			<th class="text-center">Total Price</th>
            			<th class="text-center">Cost Price</th>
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
						$sql = "SELECT * FROM stock_invoice WHERE item_invoice = '$_SESSION[view_invoice]' ORDER BY item_count DESC";
						
						$count = 0;
					
						if($result = mysqli_query($db, $sql)){
					
							if(mysqli_num_rows($result)){
							
								while($row = mysqli_fetch_array($result)){

									$selected_item_name = $row['item_name'];
									$selected_item_package_quantity = $row['item_package_quantity'];
									$selected_item_quantity_per_package = $row['item_quantity_per_package'];
									$selected_item_available = $row['item_available'];
									$selected_item_cost_price = $row['item_cost_price'];
									$selected_item_barcode = $row['item_barcode'];
									$selected_item_recorder = $row['item_recorder'];
									$selected_item_reg_date = $row['item_reg_date'];
									$selected_item_count = $row['item_count'];
            		?>	                            	
            		<tr>
            			<td><?php echo $selected_item_name;?></td>
            			<td><?php echo $selected_item_barcode;?></td>		                        			
            			<td class="text-right"><?php echo number_format($selected_item_available);?></td>
            			<td><span class="pull-right"><?php echo number_format($selected_item_available,1);?></span></td>
            			<td>M<span class="pull-right"><?php echo number_format($selected_item_cost_price,2);?></span></td>
            			<td>M<span class="pull-right"><?php echo number_format($selected_item_cost_price,2);?></span></td>
		            	
            		</tr>
            		<?php	
            		    		
								}
            				}
            			}
            			mysqli_close($db);
            			
            		?>
            	</tbody>
            	<tbody>
            		<tr class="bg-primary">
            			<td colspan="5" class="text-right">Total Invoice Amount</td>
            			<td class="text-right">M<span class="pull-right"><?php echo number_format($_SESSION['view_invoice_amount'],2);?></span></td>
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
