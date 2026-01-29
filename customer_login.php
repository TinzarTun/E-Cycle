<?php 
	include('connect.php');
	include('z.php');

	if (isset($_SESSION['logincount'])) 
	{
		if ($_SESSION['logincount'] >= 3) 
		{
			echo "<script>alert('Please Try Again In 10 Minutes!')</script>";
			echo "<script>location='LoginTimer.php'</script>";
		}
	}
	elseif (!isset($_SESSION['logincount'])) 
	{
		$_SESSION['logincount']=0;
	}

	if (isset($_POST['btnlogin'])) 
	{
		$name=$_POST['txtname'];
		$password=$_POST['txtpassword'];

		$password=mysqli_real_escape_string($connect,$password);

		$select=mysqli_query($connect,"SELECT * FROM customer 
									   WHERE customername='$name'
									   AND password='$password'");
		$count=mysqli_num_rows($select);
		$data=mysqli_fetch_array($select);
		if ($count==0) 
		{
			$_SESSION['logincount']++;
			echo "<script>alert('Customer Name and Password does not match! Count ".$_SESSION['logincount']."')</script>";
			echo "<script>location='customer_login.php'</script>";
		}
		else
		{
			$_SESSION['customerID']=$data['customerID'];   
			$_SESSION['customername']=$data['customername'];
			$_SESSION['status']=$data['status'];

			$_SESSION['Browsing']=array();
			
			echo "<script>alert('Login Successful!')</script>";
			unset($_SESSION['logincount']);
			echo "<script>location='landing_page_for_customer.php'</script>";
		}
	}
 ?>

<!DOCTYPE html>
<html>
<head>
	<title>Customer Login</title>
<body>

</head>

<!--================Home Banner Area =================-->
	<section class="banner_area">
		<div class="banner_inner d-flex align-items-center">
			<div class="container">
				<div class="banner_content text-center">
					<h2>Login/Register</h2>
					<div class="page_link">
						<a href="index.html">Home</a>
						<a href="login.html">Login</a>
					</div>
				</div>
			</div>
		</div>
	</section>
<!--================End Home Banner Area =================-->

	<form action="customer_login.php" method="post">
		
		<table align="center" cellpadding="5px" cellspacing="5px">

			<tr>
				<td>User Name :</td>
				<td>
					<input type="text" name="txtname" placeholder="Enter User Name" class="form-control" id="name" required/>
				</td>
			</tr>

			<tr>
				<td>Password :</td>
				<td>
					<input type="password" name="txtpassword" placeholder="Enter Password" class="form-control" id="name" required/>
				</td>
			</tr>
			
			<tr>
				<td>
					<button class="main_btn" type="submit" name="btnlogin" value="Login">Login</button>
				</td>

				<td>
					<button class="main_btn" type="reset" name="btncancel" value="Cancel">Cancel</button>
				</td>
			</tr>

			<tr class="hover">
				<td>
					Don't have an account ?
				</td>

				<td>
					<a class="main_btn" href="customer_registration.php">Create Account</a>
				</td>
			</tr>
			
		</table>

	</form>

</body>
</html>

<?php 
	include('footer.php');
 ?>