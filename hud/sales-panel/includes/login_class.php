<?php
   
	class LoginClass{
   
   		
   		//selectstatemet;
   		function login($db, $sql, $myusername, $mypassword){
   			
   			$sql = "SELECT * FROM users WHERE email = '$myusername' and password = '$mypassword'";
	      	$result = mysqli_query($db,$sql);
	      	$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
	      	//$active = $row['active'];
	      
	      	$count = mysqli_num_rows($result);
	      	mysqli_close($db);
	      	// If result matched $myusername and $mypassword, table row must be 1 row
			
	      	if($count == 1) {
	      		//session_start();
	         	$_SESSION['login_user'] = $myusername;
	         	$status = $row['status'];
	         	$login_status = "true";
	         	$name = $row['name'];
	         	$surname = $row['surname'];
	         
	        	if($status == "Active"){
		    	     ?>
            	  	    <meta http-equiv="refresh" content="0; url='pos_sales_panel.php'">
		    	  	<?php
			      	
				}else if($status == "Blocked"){
					?>
		    	  		<div class="alert alert-warning alert-dismissible fade in" role="alert">
            	  		    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span> </button>
            	  			<strong>Warning!</strong> <i class="fa fa-warning"></i> Sorry "<?php echo $name." ".$surname?>", Your Account is Blocked
            	  	    </div>
		    	  	<?php

				}

	      	}else {
	      		// echo "Invalid username and passwords";
	        	//echo "<script> alert(' Invalid username and passwords')</script>";
	        	$login_status = "false";
	        
				?>
	      			<div class="alert alert-danger alert-dismissible fade in" role="alert">
          			    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">x</span> </button>
          				<strong>Warning!</strong> <i class="fa fa-warning"></i> Invalid Username and Password.
          		    </div>
	      		<?php

	         
	      	}
	      
   		}
   		
	}//end of class	
	
	
	if(isset($_POST['login_button'])){
			
	      // username and password sent from form 
	      $myusername = mysqli_real_escape_string($db,$_POST['username']);
	      $mypassword = mysqli_real_escape_string($db,$_POST['password']); 
	      
	      $sql = "SELECT * FROM users WHERE email = '$myusername' and password = '$mypassword'";
	      
	      $login_object = new LoginClass();
	      $login_object->login($db, $sql, $myusername, $mypassword);
   	}

?>