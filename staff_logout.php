<?php  
session_start();
//session_destroy();
unset($_SESSION['staffID']);
unset($_SESSION['staffname']);
echo "<script>window.alert('Staff Logout Success!')</script>";
echo "<script>window.location='index.html'</script>";
?>
 ?> 