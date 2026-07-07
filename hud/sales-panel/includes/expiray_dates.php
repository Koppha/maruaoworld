<?php
	
	$my_expiry_dates = date('Y-m-d',strtotime('+10 days'));
									
	//connecting to database
		$connecting_object = new MysqlConnect();
		$db = $connecting_object->connect();
		if($db === false){
	
			die("ERROR: Could not connect. " . mysqli_connect_error());
	
		}
	$sql_expiry = "select * from stock where item_expiry_date < '$my_expiry_dates'";
	
	$count_expiry =0;

	if($result_expiry = mysqli_query($db, $sql_expiry)){

		if(mysqli_num_rows($result_expiry) > 0){
		
			while($row_expiry = mysqli_fetch_array($result_expiry)){
							
				//$busines_name  = $row_expiry['busines_name'];
				$count_expiry = $count_expiry + 1;
				//$selected_expiry = $row_expiry['item_expiry_date'];
				//echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>eteng<br><br>".$selected_expiry;
			}
		}
	}
    mysqli_close($db);
	//echo "<br>".$count_expiry." notification date ".$my_expiry_dates;   
?> 