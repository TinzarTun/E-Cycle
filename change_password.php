<?php 
	include('connect.php');
	include('y.php');
	include('BrowsingFunction.php');
	recordbrowse("http://localhost:70/E-Cycle/change_password.php");
	$oldpassword="";//global variable
	$confirm=false;

	if (isset($_SESSION['customerID'])) 
	{
		$customerID=$_SESSION['customerID'];
		$select=mysqli_query($connect,"SELECT * FROM customer WHERE customerID='$customerID'");
		$row=mysqli_fetch_array($select);

		$oldpassword=$row['password'];
	}

	if (isset($_POST['btnconfirm'])) 
	{
		$cfmpassword=$_POST['txtoldpassword'];

		if ($oldpassword==$cfmpassword) 
		{
			$confirm=true;
		}
		else
		{
			$confirm=false;
			echo "<script>alert('Password does not match! Please try again!')</script>";
			echo "<script>location='change_password.php'</script>";
		}
	}

	if (isset($_POST['btnchange'])) 
	{
		$id=$_POST['txtID'];
		$newpassword=$_POST['txtnewpassword'];
		$confirmpassword=$_POST['txtconfirmpassword'];

		if ($newpassword!==$confirmpassword) 
		{
			echo "<script>alert('Password does not match! Please try again!')</script>";
			echo "<script>location='change_password.php'</script>";
		}
		else
		{
			$update="UPDATE customer 
					 SET password='$newpassword'
					 WHERE customerID='$id'";
			$run=mysqli_query($connect,$update);
			if ($run) 
			{
				echo "<script>alert('Change Password Successful! Please Login Again!')</script>";
				echo "<script>location='customer_login.php'</script>";
			}
			else
			{
				echo mysqli_error($connect);
			}
		}
	}
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title>Change Password</title>
 </head>
 <body>

 	<?php 
 		if ($confirm==false) 
 		{
 			echo '<form action="change_password.php" method="post">
			 		<table align="center" cellpadding="5px" cellspacing="5px">
			 			<tr>
			 				<td>Enter Old Password</td>
			 				<td>
			 					<input class="form-control" type="password" name="txtoldpassword">
			 				</td>
			 			</tr>

			 			<tr>
			 				<td>
			 					<button class="main_btn" type="submit" name="btnconfirm" value="Confirm">Update</button>
			 				</td>

							<td>
								<a class="main_btn" href="customer_profile.php">Go Back</a>
							</td>
			 			</tr>
			 		</table>
			 	  </form>';
 		}
 		else if ($confirm==true) 
 		{
 			?>
 				<form action="change_password.php" method="post">
			 		<table align="center" cellpadding="5px" cellspacing="5px">
			 			<tr>
							<td>
								<input class="form-control" type="hidden" name="txtID" value="<?php echo $_SESSION['customerID'] ?>"/>
							</td>
						</tr>

			 			<tr>
			 				<td>New Password</td>
			 				<td>
			 					<input class="form-control" type="password" name="txtnewpassword">
			 				</td>
			 			</tr>

			 			<tr>
			 				<td>Confirm Password</td>
			 				<td>
			 					<input class="form-control" type="password" name="txtconfirmpassword">
			 				</td>
			 			</tr>

			 			<tr>
			 				<td>
			 					<button class="main_btn" type="submit" name="btnchange" value="Change">Change</button>
			 				</td>

							<td>
								<a class="main_btn" href="customer_profile.php">Go Back</a>
							</td>
			 			</tr>
			 		</table>
			 	</form>
 			<?php
 		}
 	 ?>

 </body>
 </html>

 <?php 
	include('footer.php');
  ?>