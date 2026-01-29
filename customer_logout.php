<?php  
session_start();
//session_destroy();
unset($_SESSION['customerID']);
unset($_SESSION['customername']);
echo "<script>window.alert('Customer Logout Success!')</script>";
echo "<script>window.location='index.html'</script>";
?>
 ?> 