<?php 
	include('connect.php');
	include('x.php');

	if (isset($_POST['btnregister'])) 
	{
		$model=$_POST['txtmno'];
		$brand=$_POST['txtbrand'];
		$bt=$_POST['txtbt'];
		$colour=$_POST['txtcolour'];
		$price=$_POST['numprice'];
		$quantity=$_POST['numquantity'];
		
		$image=$_FILES['fileimage']['name'];
		if ($image) 
		{
			$folder="Images/";
			$path=$folder.$image;
			$copied=copy($_FILES['fileimage']['tmp_name'], $path);

			if (!$copied) 
			{
				echo "Error";
			}
			else
			{
				$insert=mysqli_query($connect,"INSERT INTO product
											   (model, brand, battery, colour, price, quantity, image)
											   VALUES('$model', '$brand', '$bt', '$colour', '$price', '$quantity', '$path')");
				if ($insert) 
				{
					echo "<script>alert('Successfully Save Product!')</script>";
					echo "<script>location='product.php'</script>";
				}
			}
		}
	}
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title>Product Registration</title>
 </head>
 <body>
 	<form action="product.php" method="post" enctype="multipart/form-data">
 		<fieldset>
	 		<table align="center" cellpadding="5px" cellspacing="5px">
	 			
	 			<tr>
	 				<td>Model Number :</td>
	 				<td>
	 					<input type="text" name="txtmno" placeholder="Enter Model Number" class="form-control" id="name" required/>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>Brand :</td>
	 				<td>
	 					<input type="text" name="txtbrand" placeholder="Enter Brand Name" class="form-control" id="name" required/>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>Battery Type :</td>
	 				<td>
	 					<input type="text" name="txtbt" placeholder="Enter Battery Type" class="form-control" id="name" required/>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>Colour :</td>
	 				<td>
	 					<input type="text" name="txtcolour" placeholder="Enter Colour Name" class="form-control" id="name" required/>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>Price($) :</td>
	 				<td>
	 					<input type="number" name="numprice" placeholder="0" class="form-control" id="name" required/>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>Quantity(Pcs) :</td>
	 				<td>
	 					<input type="number" name="numquantity" placeholder="0" class="form-control" id="name" required/>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>Image :</td>
	 				<td>
	 					<input type="file" name="fileimage" required/>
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

	 		</table>
 		</fieldset>
 	</form>

 		<fieldset>

 			<div class="order_details_table">
			<h2>Product List</h2>
			<div class="table-responsive">

 			<table class="table">
		 		<thead>
			 		<tr>
				 		<th scope="col"><i>Product ID</i></th>
				 		<th scope="col"><i>Image</i></th>
				 		<th scope="col"><i>Model</i></th>
				 		<th scope="col"><i>Brand</i></th>
				 		<th scope="col"><i>Battery</i></th>
				 		<th scope="col"><i>Colour</i></th>
				 		<th scope="col"><i>Price($)</i></th>
				 		<th scope="col"><i>Quantity(Pcs)</i></th>
			 		</tr>
		 		</thead>
		 		
		 		<tbody>

			 		<?php 
			 			$select=mysqli_query($connect,"SELECT * FROM product");
			 			$count=mysqli_num_rows($select);
			 			for ($i=0; $i < $count; $i++) 
			 			{ 
			 				$data=mysqli_fetch_array($select);
			 				$productID=$data['productID'];
			 				$image=$data['image'];
			 				$model=$data['model'];
			 				$brand=$data['brand'];
			 				$battery=$data['battery'];
			 				$colour=$data['colour'];
			 				$price=$data['price'];
			 				$quantity=$data['quantity'];
			 				echo "<tr>";
			 					echo "<td>$productID</td>";
			 					echo "<td>
			 							<img src='$image' width='400px' height='250px'/>
			 						  </td>";
			 					echo "<td>$model</td>";
			 					echo "<td>$brand</td>";
			 					echo "<td>$battery</td>";
			 					echo "<td>$colour</td>";
			 					echo "<td>$price</td>";
			 					echo "<td>$quantity</td>";
			 				echo "</tr>";
			 			}
			 		 ?>
			 	</tbody>

		 	</table>

		</div>
		</div>

	 	</fieldset>
 </body>
 </html>

 <?php 
	include('footer.php');
  ?>