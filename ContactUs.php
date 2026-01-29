<?php 
	include('connect.php');
	include('z.php');
	include('BrowsingFunction.php');
	recordbrowse("http://localhost:70/E-Cycle/ContactUs.php");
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

 	<form action="FAQ.php" method="post">

 		<div class="order_details_table">
			<h2>Feel Free to Ask!</h2>
		<div class="table-responsive">

 		<table align="center" cellpadding="5px" cellspacing="5px">
 			<tr>
 				<td>Customer Name: </td>
 				<td>
 					<input class="form-control" id="name"  type="text" name="txtname" placeholder="Enter User Name" required/>
 				</td>
 			</tr>

 			<tr>
 				<td>Customer Email: </td>
 				<td>
 					<input class="form-control" id="name" type="email" name="txtemail" placeholder="Enter Email" required/>
 				</td>
 			</tr>

 			<tr>
 				<td>Ask: </td>
 				<td>
 					<textarea class="form-control" name="txtask" id="message" placeholder="Enter Question That You Want To Ask" required/></textarea>
 				</td>
 			</tr>

 			<tr>
 				<td>
 					<button class="main_btn" type="submit" name="btnask" value="Submit Question">Submit Question</button>
 				</td>
 			</tr>
 		</table>

		<table align="center" cellpadding="5px" cellspacing="5px">
	 		<div class="order_details_table">
				<h2>Our Location</h2>
			<div class="table-responsive">

	 		<div style="width: 100%"><iframe width="100%" height="600" src="https://maps.google.com/maps?width=100%&amp;height=600&amp;hl=en&amp;q=E%20cycle%20uk+(E%20Cycle)&amp;ie=UTF8&amp;t=&amp;z=20&amp;iwloc=B&amp;output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"><a href="https://www.maps.ie/coordinates.html">find my location</a></iframe></div><br />
		</table>
 	</form>
 </body>
 </html>

 <?php 
 	include('footer.php');
  ?>