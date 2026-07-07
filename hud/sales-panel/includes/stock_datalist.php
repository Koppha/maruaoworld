<datalist id="stock">
	<?php
		//database connection
			$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
				die("ERROR: Could not connect. " . mysqli_connect_error());
			}
			
		$mysql_stock = "SELECT * FROM stock";
		if($result = mysqli_query($db,$mysql_stock)){
			
			if(mysqli_num_rows($result) > 0){
				
				while($row = mysqli_fetch_array($result)){
				
					$selected_item_name = $row['item_name'];
	
	?>
		<option><?php echo $selected_item_name;?></option>
		
  	<?php
  				}
			}
		}
  		mysqli_close($db);
  	?>
</datalist>
