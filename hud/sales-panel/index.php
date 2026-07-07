<?php
	session_start();
	
	//database connection
		include("includes/config.php");
			$connecting_object = new MysqlConnect();
			$db = $connecting_object->connect();
			if($db === false){
	
				die("ERROR: Could not connect. " . mysqli_connect_error());
		
			}
			//mysqli_close($db);
		include("includes/login_class.php");
		
		

?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from seantheme.com/hud/page_login.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 02 Dec 2022 11:16:22 GMT -->

<head>
<meta charset="utf-8" />
<title>HUD | Login</title>
<meta content="width=device-width, initial-scale=1" name="viewport" />
<meta content="" name="description" />
<meta content="" name="author" />
<link href="assets/css/vendor.min.css" rel="stylesheet" />
<link href="assets/css/app.min.css" rel="stylesheet" />
</head>

<body class="pace-top">

<div id="app" class="app app-full-height app-without-header">
	<div class="login">
		<div class="login-content">
			<div class="card mb-3">
				<div class="card-body">
					<img src="POS_LOGO/POS_LOGO.png" alt="" class="img img-fluid">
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

			<form method="POST" name="login_form">
				<div class="mb-3">
					<label class="form-label">Email Address
					<span class="text-danger">*</span></label>
					<input class="form-control form-control-lg bg-white bg-opacity-5" name="username" placeholder="Userame" type="text" required="required">
				</div>
				<div class="mb-3">
					<div class="d-flex">
						<label class="form-label">Password
						<span class="text-danger">*</span></label>
						<a class="ms-auto text-white text-decoration-none text-opacity-50" href="#">
						Forgot password?</a> </div>
					<input class="form-control form-control-lg bg-white bg-opacity-5" name="password" placeholder="Password" type="password" required="required">
				</div>

				<button class="btn btn-outline-theme btn-lg d-block w-100 fw-500 mb-3" type="submit" name="login_button">
				Sign In</button>
				<div class="text-center text-white text-opacity-50">
					Forgot password? <a href="page_register.html">recover account</a>. 
				</div>
			</form>
		</div>
	</div>
	<a class="btn-scroll-top fade" data-toggle="scroll-to-top" href="#">
	<i class="fa fa-arrow-up"></i></a></div>
<script src="assets/js/vendor.min.js" type="a4f331590b7fcb95aabb85c9-text/javascript"></script>
<script src="assets/js/app.min.js" type="a4f331590b7fcb95aabb85c9-text/javascript"></script>
<script type="a4f331590b7fcb95aabb85c9-text/javascript">
	  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
	  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
	  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
	  })(window,document,'script','../../www.google-analytics.com/analytics.js','ga');

	  ga('create', 'UA-53034621-1', 'auto');
	  ga('send', 'pageview');

	</script>
<script data-cf-settings="a4f331590b7fcb95aabb85c9-|49" defer src="../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"></script>
<script crossorigin="anonymous" data-cf-beacon="{&quot;rayId&quot;:&quot;7733a2dfb9fe055e&quot;,&quot;version&quot;:&quot;2022.11.3&quot;,&quot;r&quot;:1,&quot;token&quot;:&quot;4db8c6ef997743fda032d4f73cfeff63&quot;,&quot;si&quot;:100}" defer integrity="sha512-0ahDYl866UMhKuYcW078ScMalXqtFJggm7TmlUtp0UlD4eQk0Ixfnm5ykXKvGJNFjLMoortdseTfsRT8oCfgGA==" src="https://static.cloudflareinsights.com/beacon.min.js/vaafb692b2aea4879b33c060e79fe94621666317369993"></script>

</body>
<!-- Mirrored from seantheme.com/hud/page_login.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 02 Dec 2022 11:16:22 GMT -->

</html>
