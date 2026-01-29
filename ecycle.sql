-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2020 at 02:10 PM
-- Server version: 10.3.16-MariaDB
-- PHP Version: 7.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecycle`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customerID` int(11) NOT NULL,
  `customername` varchar(50) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `password` varchar(30) DEFAULT NULL,
  `dateofbirth` varchar(20) DEFAULT NULL,
  `postaladdress` varchar(50) DEFAULT NULL,
  `postcode` int(11) DEFAULT NULL,
  `phoneno` varchar(30) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customerID`, `customername`, `email`, `password`, `dateofbirth`, `postaladdress`, `postcode`, `phoneno`, `status`) VALUES
(1, 'Tracy', 'tracy@gmail.com', 'tracy123', '12-Feb-2001', 'Yangon', 4371, '09957361938', 'new'),
(2, 'John', 'john@gmail.com', 'john456', '22-Apr-2004', 'Mandalay', 2785, '09791985816', 'new'),
(3, 'Amy', 'amy@gmail.com', 'amy789', '05-Oct-1999', 'Nay Pyi Taw', 3321, '09441395742', 'old');

-- --------------------------------------------------------

--
-- Table structure for table `customerfaq`
--

CREATE TABLE `customerfaq` (
  `customerID` int(11) DEFAULT NULL,
  `ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customerfaq`
--

INSERT INTO `customerfaq` (`customerID`, `ID`) VALUES
(1, 1),
(2, 2),
(3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `ID` int(11) NOT NULL,
  `Question` varchar(255) DEFAULT NULL,
  `Answer` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`ID`, `Question`, `Answer`) VALUES
(1, 'How to buy?', 'You need to have a valid account to buy. If you have, login first and buy what you want.'),
(2, 'How can i see my profile?', 'You need to login your account and clik the button at View My Profile.'),
(3, 'How do i change my account password?', 'First, login your account and click at View My Profile. Then, click Change Password to changer your account password. But you should know your current password to change new password.'),
(4, 'How to delete my profile?', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `ordersID` int(11) NOT NULL,
  `productID` int(50) DEFAULT NULL,
  `orderdate` varchar(20) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `customerID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`ordersID`, `productID`, `orderdate`, `amount`, `customerID`) VALUES
(1, 1, '2019-11-03', 2000, 3);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `productID` int(11) NOT NULL,
  `model` varchar(30) DEFAULT NULL,
  `brand` varchar(30) DEFAULT NULL,
  `battery` varchar(30) DEFAULT NULL,
  `colour` varchar(30) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`productID`, `model`, `brand`, `battery`, `colour`, `price`, `quantity`, `image`) VALUES
(1, 'moutain E Cycle 2019', 'MOTAN', '	lithium ion', 'Black & Orange', 2000, 20, 'Images/chinese e bike.jpg'),
(2, '2019 new e bike', 'MICHAEL BLAST', 'Lithium Ion 36volt 13ah', 'Black & Blue', 2500, 12, 'Images/E cycle electric bike 2019 new e bike.jpg'),
(3, 'AVIOR AMX E- Cycle', 'Chennai Eco Motors', 'Tail Lamp Integrated Battery', 'Black & Brown', 4000, 10, 'Images/Hero Electric.jpg'),
(4, 'EM-C', 'Freego', 'Lithium Battery', 'Red & Black', 3500, 11, 'Images/kk.jpg'),
(5, 'eRideLite - NU26', 'REDLITE', '36V Lithium-ion battery', 'Red & Yellow', 2200, 8, 'Images/aa.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `staffID` int(11) DEFAULT NULL,
  `productID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `purchase`
--

INSERT INTO `purchase` (`staffID`, `productID`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 4),
(3, 5);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staffID` int(11) NOT NULL,
  `staffname` varchar(50) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `password` varchar(30) DEFAULT NULL,
  `address` varchar(50) DEFAULT NULL,
  `phoneno` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staffID`, `staffname`, `email`, `password`, `address`, `phoneno`) VALUES
(1, 'Peter', 'peter@gmail.com', 'peter321', 'Nay Pyi Taw', '09491542681'),
(2, 'Hanna', 'hanna@gmail.com', 'hanna654', 'Yangon', '09972741627'),
(3, 'Helen', 'helen@gmail.com', 'helen987', 'Mandalay', '09441395742');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customerID`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ordersID`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staffID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `ordersID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staffID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
