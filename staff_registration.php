<?php 
	include('connect.php');
	include('z.php');

	if (isset($_POST['btnregister'])) 
	{
		$name=$_POST['txtname'];
		$email=$_POST['txtemail'];
		$password=$_POST['txtpassword'];
		$address=$_POST['txtaddress'];
		$phone=$_POST['txtphone'];

		$select=mysqli_query($connect,"SELECT * FROM staff 
									   WHERE staffname='$name'
									   AND password='$password'");
		$count=mysqli_num_rows($select);
		if ($count==0) 
		{
			$insert=mysqli_query($connect,"INSERT INTO staff(staffname, email, password, address, phoneno) 
										   values('$name', '$email', '$password', '$address', '$phone')");
			if ($insert) 
			{
				echo "<script>alert('Staff Register Success!')</script>";
				echo "<script>location='staff_login.php'</script>";
			}
			else
			{
				echo mysqli_error($connect);
			}	
		}
		else
		{
			echo "<script>alert('Staff Name and Password are Already Exist!')</script>";
			echo "<script>location='staff_registration.php'</script>";
		}
	}
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title>Staff Registration</title>

 	<script type="text/javascript" src="DatePicker/datepicker.js"></script>
 	<link rel="stylesheet" type="text/css" href="DatePicker/datepicker.css"/>
 </head>
 <body>

 <!--================Home Banner Area =================-->
	<section class="banner_area">
		<div class="banner_inner d-flex align-items-center">
			<div class="container">
				<div class="banner_content text-center">
					<h2>Login/Register</h2>
					<div class="page_link">
						<a href="index.html">Home</a>
						<a href="registration.html">Register</a>
					</div>
				</div>
			</div>
		</div>
	</section>
<!--================End Home Banner Area =================-->

 	<form action="staff_registration.php" method="post">
		<fieldset >

			<table align="center" cellpadding="5px" cellspacing="5px">

				<tr>
					<td>User Name :</td>
					<td>
						<input type="text" name="txtname" placeholder="Enter User Name" class="form-control" id="name" required/>
					</td>
				</tr>

				<tr>
					<td>Email :</td>
					<td>
						<input type="email" name="txtemail" placeholder="Enter Email" class="form-control" id="name" required/>
					</td>
				</tr>

				<tr>
					<td>Password :</td>
					<td>
						<input type="password" name="txtpassword" placeholder="Enter Password" class="form-control" id="name" required/>
					</td>
				</tr>

				<tr>
					<td>Address :</td>
					<td>
						<input type="text" name="txtaddress" placeholder="Enter Address" class="form-control" id="name" required/>
					</td>
				</tr>

				<tr>
					<td>Phone Number :</td>
					<td>
						<input type="text" name="txtphone" placeholder="Enter Phone Number" class="form-control" id="name" required/>
					</td>
				</tr>

				<tr>
					<td>
						<button class="btn submit_btn" type="submit" name="btnregister" value="Register">Register</button>
					</td>

					<td>
						<button class="btn submit_btn" type="reset" name="btncancel" value="Cancel">Cancel</button>
					</td>
				</tr>

				<tr class="hover">
					<td>
						Already Registered ?
					</td>
					<td>
						<a class="main_btn" href="staff_login.php">Login</a>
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