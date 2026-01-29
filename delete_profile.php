<?php 
	session_start();
	include('connect.php');

	if (isset($_SESSION['customerID'])) 
	{
		$customerID=$_SESSION['customerID'];
		$delete="DELETE FROM customer WHERE customerID='$customerID'";
		$runquery=mysqli_query($connect,$delete);
		if ($runquery) 
		{
			unset($_SESSION['customerID']);
			unset($_SESSION['customername']);
			echo "<script>alert('Delete Successful!')</script>";
			echo "<script>location='index.html'</script>";
		}
	}
 ?>