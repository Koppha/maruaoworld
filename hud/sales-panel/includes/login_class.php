<?php

	class LoginClass{

   		//attempts a login; verifies against a hashed password, and transparently
   		//upgrades any legacy plaintext password to a hash on successful login
   		function login($db, $myusername, $mypassword){

   			$sql = "SELECT * FROM users WHERE email = '$myusername'";
	      	$result = mysqli_query($db,$sql);
	      	$row = mysqli_fetch_array($result,MYSQLI_ASSOC);

	      	$count = mysqli_num_rows($result);

	      	$password_ok = false;
	      	if($count == 1){
	      		$stored_password = $row['password'];

	      		if(password_verify($mypassword, $stored_password)){
	      			$password_ok = true;
	      		}else if(hash_equals($stored_password, $mypassword)){
	      			//legacy plaintext password - upgrade to a hash now that we've verified it
	      			$password_ok = true;
	      			$new_hash = password_hash($mypassword, PASSWORD_DEFAULT);
	      			mysqli_query($db, "UPDATE users SET password = '".mysqli_real_escape_string($db, $new_hash)."' WHERE user_count = '".$row['user_count']."'");
	      		}
	      	}

	      	// If credentials matched, table row must be 1 row and password must verify

	      	if($count == 1 && $password_ok) {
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
            	  			<strong>Warning!</strong> <i class="fa fa-warning"></i> Sorry "<?php echo htmlspecialchars($name." ".$surname)?>", Your Account is Blocked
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

	      	mysqli_close($db);

   		}

	}//end of class


	if(isset($_POST['login_button'])){

	      // username and password sent from form
	      $myusername = mysqli_real_escape_string($db,$_POST['username']);
	      $mypassword = $_POST['password'];

	      $login_object = new LoginClass();
	      $login_object->login($db, $myusername, $mypassword);
   	}

?>
