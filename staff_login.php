<?php 
	include('connect.php');
	include('z.php');

	if (isset($_POST['btnlogin'])) 
	{
		$name=$_POST['txtname'];
		$password=$_POST['txtpassword'];

		$password=mysqli_real_escape_string($connect,$password);

		$select=mysqli_query($connect,"SELECT * FROM staff 
									   WHERE staffname='$name'
									   AND password='$password'");
		$count=mysqli_num_rows($select);
		$data=mysqli_fetch_array($select);
		if ($count==0) 
		{
			echo "<script>alert('Staff Name and Password does not match! Please Try Again!')</script>";
			echo "<script>location='staff_login.php'</script>";
		}
		else
		{
			$_SESSION['staffID']=$data['staffID'];   
			$_SESSION['staffname']=$data['staffname'];
			echo "<script>alert('Login Successful!')</script>";
			echo "<script>location='landing_page_for_staff.php'</script>";
		}
	}
 ?>

<!DOCTYPE html>
<html>
<head>
	<title>Staff Login</title>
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

	<form action="staff_login.php" method="post">
		<fieldset>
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
						<button class="btn submit_btn" type="submit" name="btnlogin" value="Login">Login</button>
					</td>

					<td>
						<button class="btn submit_btn" type="reset" name="btncancel" value="Cancel">Cancel</button>
					</td>
				</tr>

				<tr class="hover">
					<td>
						Don't have an account ?
					</td>

					<td>
						<a class="main_btn" href="staff_registration.php">Create Account</a>
					</td>
				</tr>
				
			</table>
		</fieldset>
	</form>

</body>
</html>

<?php 
	include('footer.php');
 ?>