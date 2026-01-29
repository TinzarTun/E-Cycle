<?php 
	include('connect.php');
	include('z.php');
	include('BrowsingFunction.php');
	recordbrowse("http://localhost:70/E-Cycle/shop.php");

	if (!isset($_SESSION['customerID'])) 
	{
		echo "<script>alert('Please Login First!')</script>";
		echo "<script>location='customer_login.php'</script>";
	}

	if (isset($_REQUEST['action'])) 
	{
		$cid=$_SESSION['customerID'];
		if ($_REQUEST['action']=="buy") 
		{
			$productID=$_REQUEST['productID'];
			$price=$_REQUEST['price'];
			$orderdate=date('Y-m-d');

			$insert=mysqli_query($connect,"INSERT INTO orders(productID, orderdate, amount, customerID) VALUES('$productID', '$orderdate', '$price', '$cid')");

			echo "<script>alert('Thanks! Order Successful!')</script>";

			$update=mysqli_query($connect,"UPDATE customer SET status='old' WHERE customerID='$cid'");
			$_SESSION['status']="old";

			echo "<script>location='shop.php'</script>";
		}
	}

	if (isset($_POST['btnsearch'])) 
	{
		$input=$_POST['txtsearchvalue'];
		$query="SELECT * FROM product WHERE model LIKE ('%$input%') OR brand LIKE ('%$input%') OR price='$input'";
		$select=mysqli_query($connect,$query);
		$count=mysqli_num_rows($select);
	}
	else
	{
		$select=mysqli_query($connect,"SELECT * FROM product");
		$count=mysqli_num_rows($select);
	}

 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title></title>
 </head>
 <body>

 	<!--================Home Banner Area =================-->
	<section class="home_banner_area">
		<div class="overlay"></div>
		<div class="banner_inner d-flex align-items-center">
			<div class="container">
				<div class="banner_content row">
					<div class="offset-lg-2 col-lg-8">
						<h3>E-Cycle for
							<br />Upcoming Winter</h3>
						<p>No Gas. No Traffic. Free Parking. Free Workout. So, Ride Your Bike To Save The World.</p>
						<a class="white_bg_btn" href="shop.php">View Collection</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--================End Home Banner Area =================-->

 	<form action="shop.php" method="post">
 		<fieldset>
 			<table align="center" cellpadding="5px" cellspacing="5px">
 				<tr>
 					<td>
 						<input type="text" name="txtsearchvalue" placeholder="Search" class="form-control" id="name" required/>
 					</td>

 					<td>
						<button class="main_btn" type="submit" name="btnsearch" value="Search">Search</button>
					</td>
 				</tr>
 			</table>

 			<table align="center" cellpadding="5px" cellspacing="5px">
 				<tr>
 					<td>
 						<?php 
				 			for ($i=0; $i < $count; $i++) 
				 			{ 
				 				$row=mysqli_fetch_array($select);
				 				$image=$row['image'];
				 				$model=$row['model'];
				 				$brand=$row['brand'];
				 				$price=$row['price'];
				 				$productID=$row['productID'];
				 				echo "<div>"; 
				 					echo "<img src='$image' width='400px' height='400px'><br>";
				 					echo "<b>$model</b><br>";
				 					echo "<b>$brand</b><br>";
				 					if ($_SESSION['status']=="new")
				 					{
				 						echo "<b><del>$price $</del></b><br>";
				 						$promo=$price-((15/100)*$price);
				 						echo "<b>$promo $ 15% off for New Customer</b><br>";
				 					}
				 					else
				 					{
				 						echo "<b>$price $</b><br>";
				 					}
				 					echo "<a href='detail_product.php?productID=$productID'>View Detail...</a>";
				 					echo "   |   ";
				 					echo "<a href='shop.php?action=buy&productID=$productID&price=$price'>Buy...</a>";
				 				echo "</div>";
				 			}
		 				 ?>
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