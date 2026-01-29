<?php 
	include('connect.php');
	include('y.php');
	include('BrowsingFunction.php');
	recordbrowse("http://localhost:70/E-Cycle/update_profile.php");

	if (isset($_SESSION['customerID'])) 
	{
		$customerID=$_SESSION['customerID'];
		$select=mysqli_query($connect,"SELECT * FROM customer WHERE customerID='$customerID'");
		$row=mysqli_fetch_array($select);
	}

	if (isset($_POST['btnupdate'])) 
	{
		$id=$_POST['txtID'];
		$name=$_POST['txtname'];
		$email=$_POST['txtemail'];
		$dob=$_POST['txtdob'];
		$address=$_POST['txtaddress'];
		$postcode=$_POST['numpostcode'];
		$phone=$_POST['txtphone'];

		$update="UPDATE customer 
				 SET customername='$name', email='$email', dateofbirth='$dob', postaladdress='$address', postcode='$postcode', phoneno='$phone'
				 WHERE customerID='$id'";
		$run=mysqli_query($connect,$update);
		if ($run) 
		{
			echo "<script>alert('Update Successful!')</script>";
			echo "<script>location='customer_profile.php'</script>";
		}
		else
		{
			echo mysqli_error($connect);
		}
	}
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title>Update Profile</title>

 	<script type="text/javascript" src="DatePicker/datepicker.js"></script>
 	<link rel="stylesheet" type="text/css" href="DatePicker/datepicker.css"/>
 </head>
 <body>
 	<form action="update_profile.php" method="post">
		
		<table align="center" cellpadding="5px" cellspacing="5px">

			<tr>
				<td>
					<input class="form-control" type="hidden" name="txtID" value="<?php echo $_SESSION['customerID'] ?>"/>
				</td>
			</tr>

			<tr>
				<td>User Name :</td>
				<td>
					<input class="form-control" type="text" name="txtname" value="<?php echo $row['customername'] ?>"/>
				</td>
			</tr>

			<tr>
				<td>Email :</td>
				<td>
					<input class="form-control" type="email" name="txtemail" placeholder="Enter Email" value="<?php echo $row['email'] ?>"/>
				</td>
			</tr>

			<tr>
				<td>
					<input class="form-control" type="hidden" name="txtpassword" placeholder="Enter Password" required/>
				</td>
			</tr>

			<tr>
				<td>Date of Birth :</td>
				<td>
					<input class="form-control" type="text" name="txtdob" value="<?php echo $row['dateofbirth'] ?>" OnClick="showCalender(calender,this)" />
				</td>
			</tr>

			<tr>
				<td>Postal Address :</td>
				<td>
					<input class="form-control" type="text" name="txtaddress" value="<?php echo $row['postaladdress'] ?>" required/>
				</td>
			</tr>

			<tr>
				<td>Postcode :</td>
				<td>
					<input class="form-control" type="number" name="numpostcode" value="<?php echo $row['postcode'] ?>"/>
				</td>
			</tr>

			<tr>
				<td>Phone Number :</td>
				<td>
					<input class="form-control" type="text" name="txtphone" value="<?php echo $row['phoneno'] ?>"/>
				</td>
			</tr>

			<tr>
				<td>
					<button class="main_btn" type="submit" name="btnupdate" value="Update">Update</button>
				</td>

				<td>
					<a class="main_btn" href="customer_profile.php">Go Back</a>
				</td>
			</tr>

		</table>

	</form>
 </body>
 </html>

 <?php 
	include('footer.php');
  ?>