<?php 
	include('connect.php');
	include('y.php');
	include('BrowsingFunction.php');
	recordbrowse("http://localhost:70/E-Cycle/customer_profile.php");

	if (isset($_SESSION['customerID'])) 
	{
		$customerID=$_SESSION['customerID'];
		$select=mysqli_query($connect,"SELECT * FROM customer WHERE customerID='$customerID'");
		$row=mysqli_fetch_array($select);
	}
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title>Customer Profile</title>
 </head>
 <body>

 	<div class="order_details_table">
		<h2>Information of <?php echo $_SESSION['customername'] ?>'s Profile</h2>
	<div class="table-responsive">

 	<table class="table">
 		<tbody>
	 		<tr>
	 			<td><i>User Name :</i></td>
	 			<td>
	 				<?php  
	 					echo $row['customername']
	 				?>
	 			</td>
	 		</tr>

	 		<tr>
	 			<td><i>Email :</i></td>
	 			<td>
	 				<?php  
	 					echo $row['email']
	 				?>
	 			</td>
	 		</tr>

	 		<tr>
	 			<td><i>Date of Birth :</i></td>
	 			<td>
	 				<?php  
	 					echo $row['dateofbirth']
	 				?>
	 			</td>
	 		</tr>

	 		<tr>
	 			<td><i>Postal Address :</i></td>
	 			<td>
	 				<?php  
	 					echo $row['postaladdress']
	 				?>
	 			</td>
	 		</tr>

	 		<tr>
	 			<td><i>Postcode :</i></td>
	 			<td>
	 				<?php  
	 					echo $row['postcode']
	 				?>
	 			</td>
	 		</tr>

	 		<tr>
	 			<td><i>Phone Number :</i></td>
	 			<td>
	 				<?php  
	 					echo $row['phoneno']
	 				?>
	 			</td>
	 		</tr>

	 		<tr>
				<td>
					<a class="main_btn" href="update_profile.php">Update Profile</a>
				</td>

				<td>
					<a class="main_btn" href="change_password.php">Change Password</a>
				</td>

				<td>
					<a class="main_btn" href="delete_profile.php">Delete Profile</a>
				</td>
			</tr>
		</tbody>
 	</table>

	</div>
	</div>

 </body>
 </html>

 <?php 
	include('footer.php');
  ?>