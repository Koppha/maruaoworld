<?php									
	//connecting to database
		$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){
	
			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
	$sql_margin = "select * from stock";
	
	$count_margin =0;

	if($result_margin = mysqli_query($db, $sql_margin)){

		if(mysqli_num_rows($result_margin) > 0){
		
			while($row_margin = mysqli_fetch_array($result_margin)){
							
				//$busines_name  = $row_expiry['busines_name'];
				
				
				$selected_margin = $row_margin['item_margin'];
				$selected_item_available = $row_margin['item_available'];
				
				if($selected_item_available <= $selected_margin){
					$count_margin = $count_margin + 1;
				}
				//echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>eteng<br><br>".$selected_expiry;
			}
		}
	}
    mysqli_close($db);
	//echo "<br>".$count_expiry." notification date ".$my_expiry_dates;   
?> 