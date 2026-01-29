<?php 
	include('z.php');
 ?>

 <!--================Home Banner Area =================-->
	<section class="banner_area">
		<div class="banner_inner d-flex align-items-center">
			<div class="container">
				<div class="banner_content text-center">
					<h2>View History</h2>
				</div>
			</div>
		</div>
	</section>
	<br>
<!--================End Home Banner Area =================-->

<?php 

	if (isset($_REQUEST['action'])) 
	{
		unset($_SESSION['Browsing']);
	}

	if (isset($_SESSION['Browsing'])) 
	{
		$count=count($_SESSION['Browsing']);

		if ($count==0) 
		{
			echo "<h2>No History!</h2>";
		}
		else
		{
			echo "<table border='1'>";
			echo "<tr>
					<th>URL</th>
					<th>Date & Time</th>
				  </tr>";
			for ($i=0; $i < $count; $i++) 
			{ 
				echo "<tr>";
					echo "<td>".$_SESSION['Browsing'][$i]['PageName']."</td>";
					echo "<td>".$_SESSION['Browsing'][$i]['DateTime']."</td>";
				echo "</tr>";
			}
			echo "</table>";
		}
	}

	else
	{
		echo "<h2>No History!</h2>";
	}
 ?>

 <a href="History.php?action=clear">Clear All History</a>

 <?php 
 	include('footer.php');
  ?>