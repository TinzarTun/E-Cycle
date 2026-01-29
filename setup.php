<?php 
	$connect=mysqli_connect("localhost","root","","ecycle");

	$dropcustomer="DROP TABLE customer";
	$querydrop=mysqli_query($connect,$dropcustomer);

	$dropstaff="DROP TABLE staff";
	$querydrop=mysqli_query($connect,$dropstaff);

	$dropproduct="DROP TABLE product";
	$querydrop=mysqli_query($connect,$dropproduct);

	$dropfaq="DROP TABLE faq";
	$querydrop=mysqli_query($connect,$dropfaq);

	$droporder="DROP TABLE orders";
	$querydrop=mysqli_query($connect,$droporder);

	$droppurchase="DROP TABLE purchase";
	$querydrop=mysqli_query($connect,$droppurchase);

	$dropcustomerfaq="DROP TABLE customerfaq";
	$querydrop=mysqli_query($connect,$dropcustomerfaq);

	$createcustomer="CREATE TABLE customer
	(
		customerID int Primary Key AUTO_INCREMENT,
		customername VARCHAR(50),
		email VARCHAR(30),
		password VARCHAR(30),
		dateofbirth VARCHAR(20),
		postaladdress VARCHAR(50),
		postcode int,
		phoneno VARCHAR(30),
		status VARCHAR(20)
	)";
	$query=mysqli_query($connect,$createcustomer);
	if ($query) 
	{
		echo "Customer Table Created.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$createstaff="CREATE TABLE staff
	(
		staffID int Primary Key AUTO_INCREMENT,
		staffname VARCHAR(50),
		email VARCHAR(30),
		password VARCHAR(30),
		address VARCHAR(50),
		phoneno VARCHAR(30)
	)";
	$query=mysqli_query($connect,$createstaff);
	if ($query) 
	{
		echo "Staff Table Created.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$createproduct="CREATE TABLE product
	(
		productID int Primary Key AUTO_INCREMENT,
		model VARCHAR(30),
		brand VARCHAR(30),
		battery VARCHAR(30),
		colour VARCHAR(30),
		price int,
		quantity int,
		image VARCHAR(255)
	)";
	$query=mysqli_query($connect,$createproduct);
	if ($query) 
	{
		echo "Product Table Created.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$createfaq="CREATE TABLE faq
	(
		ID int Primary Key AUTO_INCREMENT,
		Question VARCHAR(255),
		Answer VARCHAR(255)
	)";
	$query=mysqli_query($connect,$createfaq);
	if ($query) 
	{
		echo "FAQ Table Created.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$createorders="CREATE TABLE orders
	(
		ordersID int Primary Key AUTO_INCREMENT,
		productID int(50),
		orderdate VARCHAR(20),
		amount int,
		customerID int
	)";
	$query=mysqli_query($connect,$createorders);
	if ($query) 
	{
		echo "Orders Table Created.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$createcustomerfaq="CREATE TABLE customerfaq
	(
		customerID int,
		ID int

	)";
	$query=mysqli_query($connect,$createcustomerfaq);
	if ($query) 
	{
		echo "customerfaq Table Created.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$createpurchase="CREATE TABLE purchase
	(
		staffID int,
		productID int

	)";
	$query=mysqli_query($connect,$createpurchase);
	if ($query) 
	{
		echo "purchase Table Created.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$insertcustomer=mysqli_query($connect,"INSERT INTO customer VALUES('1', 'Tracy', 'tracy@gmail.com', 'tracy123', '12-Feb-2001', 'Yangon', '4371', '09957361938', 'new'), ('2', 'John', 'john@gmail.com', 'john456', '22-Apr-2004', 'Mandalay', '2785', '09791985816', 'new'), ('3', 'Amy', 'amy@gmail.com', 'amy789', '05-Oct-1999', 'Nay Pyi Taw', '3321', '09441395742', 'new')");
	if ($insertcustomer) 
	{
		echo "Customer Data Inserted.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$insertstaff=mysqli_query($connect,"INSERT INTO staff VALUES('1', 'Peter', 'peter@gmail.com', 'peter321', 'Nay Pyi Taw', '09491542681'), ('2', 'Hanna', 'hanna@gmail.com', 'hanna654', 'Yangon', '09972741627'), ('3', 'Helen', 'helen@gmail.com', 'helen987', 'Mandalay', '09441395742')");
	if ($insertstaff) 
	{
		echo "Staff Data Inserted.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$insertproduct=mysqli_query($connect,"INSERT INTO product VALUES('1', 'moutain E Cycle 2019', 'MOTAN', '	lithium ion', 'Black & Orange', '2000', '20', 'Images/chinese e bike.jpg'), ('2', '2019 new e bike', 'MICHAEL BLAST', 'Lithium Ion 36volt 13ah', 'Black & Blue', '2500', '12', 'Images/E cycle electric bike 2019 new e bike.jpg'), ('3', 'AVIOR AMX E- Cycle', 'Chennai Eco Motors', 'Tail Lamp Integrated Battery', 'Black & Brown', '4000', '10', 'Images/Hero Electric.jpg'), ('4', 'EM-C', 'Freego', 'Lithium Battery', 'Red & Black', '3500', '11', 'Images/kk.jpg'),('5', 'eRideLite - NU26', 'REDLITE', '36V Lithium-ion battery', 'Red & Yellow', '2200', '8', 'Images/aa.jpg')");
	if ($insertproduct) 
	{
		echo "Product Data Inserted.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$insertfaq=mysqli_query($connect,"INSERT INTO faq VALUES('1', 'How to buy?', 'You need to have a valid account to buy. If you have, login first and buy what you want.'), ('2', 'How can i see my profile?', 'You need to login your account and clik the button at View My Profile.'), ('3', 'How do i change my account password?', 'First, login your account and click at View My Profile. Then, click Change Password to changer your account password. But you should know your current password to change new password.')");
	if ($insertfaq) 
	{
		echo "FAQ Data Inserted.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$insertpurchase=mysqli_query($connect,"INSERT INTO purchase VALUES('1', '1'), ('1', '2'), ('1', '3'), ('2', '4'), ('3', '5')");
	if ($insertpurchase) 
	{
		echo "purchase Data Inserted.";
	}
	else
	{
		echo mysqli_error($connect);
	}

	$insertcustomerfaq=mysqli_query($connect,"INSERT INTO customerfaq VALUES('1', '1'), ('2', '2'), ('3', '3')");
	if ($insertcustomerfaq) 
	{
		echo "customerfaq Data Inserted.";
	}
	else
	{
		echo mysqli_error($connect);
	}
 ?>