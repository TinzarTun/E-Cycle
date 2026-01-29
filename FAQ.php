<?php 
	include('connect.php');
	include('z.php');
	include('BrowsingFunction.php');
	recordbrowse("http://localhost:70/E-Cycle/FAQ.php");

	if (isset($_REQUEST['txtname'])) 
	{
		echo "<script>alert('Please check FAQ before we submit your questions!')</script>";
		$name=$_REQUEST['txtname'];
		$email=$_REQUEST['txtemail'];
		$ask=$_REQUEST['txtask'];
	}

	if (isset($_POST['btncask'])) 
	{
		$cname=$_POST['txtcname'];
		$cemail=$_POST['txtcemail'];
		$cask=$_POST['txtcask'];

		$insert=mysqli_query($connect,"INSERT INTO faq(Question) VALUES('$cask')");

		if ($insert) 
		{
			echo "<script>alert('Question Submitted! Thanks for Asking, We will Answer to your Email as soon as possible.')</script>";
			echo "<script>location='ContactUs.php'</script>";
		}
	}

	$select=mysqli_query($connect,"SELECT * FROM faq");
	$count=mysqli_num_rows($select);
	
 ?>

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

	<input type="hidden" name="txtcname" value="<?php echo $name ?>">
	<input type="hidden" name="txtcemail" value="<?php echo $email ?>">
	<input type="hidden" name="txtcask" value="<?php echo $ask ?>">

	<div class="order_details_table">
		<h2>Frequently Ask Question</h2>
	<div class="table-responsive">
	

<?php 
	for ($i=1; $i <= $count; $i++) 
	{ 
		$row=mysqli_fetch_array($select);
		?>
			<div>
				<b>Question <?php echo $i ?> : </b>
				<?php echo $row['Question'] ?>
			</div>

			<div>
				<b>Answer <?php echo $i ?> : </b>
				<?php echo $row['Answer'] ?>
			</div>
		<?php 
	}
 ?>

 <button class="main_btn" type="submit" name="btncask" value="Ask Anyway">Ask Anyway</button>

 </form>

 <?php 
 	include('footer.php');
  ?>