<?php 
	include('connect.php');
	include('z.php');
	include('BrowsingFunction.php');
	recordbrowse("http://localhost:70/E-Cycle/customer_registration.php");

	if (isset($_POST['btnregister'])) 
	{
		$name=$_POST['txtname'];
		$email=$_POST['txtemail'];
		$password=$_POST['txtpassword'];
		$dob=$_POST['txtdob'];
		$address=$_POST['txtaddress'];
		$postcode=$_POST['numpostcode'];
		$phone=$_POST['txtphone'];

		$select=mysqli_query($connect,"SELECT * FROM customer 
									   WHERE customername='$name'
									   AND password='$password'");
		$count=mysqli_num_rows($select);
		if ($count==0) 
		{
			$insert=mysqli_query($connect,"INSERT INTO customer(customername, email, password, dateofbirth, postaladdress, postcode, phoneno, status) 
										   values('$name', '$email', '$password', '$dob', '$address', '$postcode', '$phone', 'new')");
			if ($insert) 
			{
				echo "<script>alert('Customer Register Success!')</script>";
				echo "<script>location='customer_login.php'</script>";
			}
			else
			{
				echo mysqli_error($connect);
			}	
		}
		else
		{
			echo "<script>alert('Customer Name and Password are Already Exist!')</script>";
			echo "<script>location='customer_registration.php'</script>";
		}
	}
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title>Customer Registration</title>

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

 	<form action="customer_registration.php" method="post">

		<table align="center" cellpadding="5px" cellspacing="5px">

			<tr>
				<td>User Name :</td>
				<td>
					<input class="form-control" id="name" type="text" name="txtname" placeholder="Enter User Name" required/>
				</td>
			</tr>

			<tr>
				<td>Email :</td>
				<td>
					<input class="form-control" id="name" type="email" name="txtemail" placeholder="Enter Email" required/>
				</td>
			</tr>

			<tr>
				<td>Password :</td>
				<td>
					<input class="form-control" id="name" type="password" name="txtpassword" placeholder="Enter Password" required/>
				</td>
			</tr>

			<tr>
				<td>Date of Birth :</td>
				<td>
					<input class="form-control" id="name" type="text" name="txtdob" value="<?php echo date('Y-m-d') ?>" OnClick="showCalender(calender,this)" />
				</td>
			</tr>

			<tr>
				<td>Postal Address :</td>
				<td>
					<input class="form-control" id="name" type="text" name="txtaddress" placeholder="Enter Postal Address" required/>
				</td>
			</tr>

			<tr>
				<td>Postcode :</td>
				<td>
					<input class="form-control" id="name" type="number" name="numpostcode" value="0" required/>
				</td>
			</tr>

			<tr>
				<td>Phone Number :</td>
				<td>
					<input class="form-control" id="name" type="text" name="txtphone" placeholder="Enter Phone Number" required/>
				</td>
			</tr>

			<tr>
				<td>
					<button class="main_btn" type="submit" name="btnregister" value="Register">Register</button>
				</td>

				<td>
					<button class="main_btn" type="reset" name="btncancel" value="Cancel">Cancel</button>
				</td>
			</tr>

			<tr class="hover">
				<td>
					Already Registered ?
				</td>
				<td>
					<a class="main_btn" href="customer_login.php">Login</a>
				</td>
			</tr>

		</table>
		
	</form>
 </body>
 </html>

 <?php 
	 include('footer.php');
  ?>