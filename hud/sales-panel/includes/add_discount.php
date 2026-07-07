<?php
													            
	if(isset($_POST['increase_disc'.$shopping_card_shopping_count])){
		
		//echo "<script>alert('increasing desicount');</script>";
		
		$discount_update = mysqli_real_escape_string($db, $_POST['disc'.$shopping_card_shopping_count]);
		$sales_discount_update = $shopping_card_item_price * ($discount_update/100);
		
		if(is_numeric($discount_update) == true){
			
			if($discount_update <= 100){
				
				$sql="UPDATE shopping_cart SET sales_discount_percent = '$discount_update', sales_discount ='$sales_discount_update' where shopping_count ='$shopping_card_shopping_count'";
							
				if(mysqli_query($db, $sql)){
					
					// successefull message alert
					$update_card_qty_status ="true";
					echo ("<meta http-equiv='refresh' content='0'>");

				} else {

					echo "Error: " . $sql . "<br>" . mysqli_error($MySQLiconn);
					// unsuccessefull message alert
					$update_card_qty_status ="false";
				}
			}
		}
		

	}
?>
