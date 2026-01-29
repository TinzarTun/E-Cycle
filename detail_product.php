<?php 
	include('connect.php');
	include('z.php');

	if (isset($_REQUEST['productID'])) 
	{
		$productID=$_REQUEST['productID'];
		$select=mysqli_query($connect,"SELECT * FROM product WHERE productID='$productID'");
		$data=mysqli_fetch_array($select);
	}
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title></title>
 </head>
 <body>

 	<!--================Home Banner Area =================-->
	<section class="banner_area">
		<div class="banner_inner d-flex align-items-center">
			<div class="container">
				<div class="banner_content text-center">
					<h2>Detail of Product</h2>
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
						<input class="form-control" id="name" type="hidden" name="txtID" value="<?php echo $_REQUEST['productID'] ?>"/>
					</td>
				</tr>

				<tr>
					<td>
						<?php 
		 					$image=$data['image'];
		 				
	 						echo "<tr>";
								echo "<td>
	 									<img src='$image' width='400px' height='250px'/>
	 	 							  </td>";
							echo "</tr>"; 
						?>
					</td>
				</tr>

	 			<tr>
	 				<td>
	 					Model Number : <?php echo $data['model'] ?>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>
	 					Brand : <?php echo $data['brand'] ?>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>
	 					Battery Type :<?php echo $data['battery'] ?>
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>
	 					Colour : <?php echo $data['colour'] ?> 
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>
	 					Price : <?php echo $data['price'] ?> $
	 				</td>
	 			</tr>

	 			<tr>
	 				<td>
	 					Quantity : <?php echo $data['quantity'] ?> Pcs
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