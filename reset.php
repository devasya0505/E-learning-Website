<?php
	$con=mysqli_connect('localhost','root');
	if (!$con) 
	  {
			die('could not connected');
	  }
	 mysqli_select_db($con,'e-learning website');
	if(isset($_POST['submit'])){
		$name = $_POST['name'];
		$email = $_POST['email'];
		$password = $_POST['password'];

		$q = "UPDATE `login` SET `password`='$password' WHERE `username`='$name' AND `email`='$email'";
		mysqli_query($con, $q);
	}
	else{
		echo "error";
	}
?>

<html>
<head>
	<title>Reset Password</title>
	<link rel="stylesheet" type="text/css" href="css/background.css">
	<script src="https://kit.fontawesome.com/67c66657c7.js"></script>
</head>
<body>
	<div class="container">
		<form method="post">
			<h2 style="color:black;">Reset Your Password</h2>
			<div class="id">
				<input class="i1" type="text" name="name" placeholder="First Name">
			</div>
			<div class="id">
				<input class="i1" type="email" name="email" placeholder="Email Address">
			</div>
			<div class="id">
				<input class="i1" type="password" name="password" placeholder="Password">
			</div>
			<div class="id">
				<input class="i1" type="submit" name="submit" placeholder="Submit">
			</div>
			<div>
			<button><a href="login.php">login page</a></button>
</div>
		</form>
	</div>
</body>
</html>