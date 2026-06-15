-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2025 at 06:48 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mobile_magnet`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_table`
--

CREATE TABLE `admin_table` (
  `emailid` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
);

--
-- Dumping data for table `admin_table`
--

INSERT INTO `admin_table` (`emailid`, `password`) VALUES
('admin', '123');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `uid` int(11) NOT NULL,
  `p_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `price` float(8,2) NOT NULL,
  `subtot` float(8,2) NOT NULL,
  `qty` int(11) NOT NULL
);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_table`
--

CREATE TABLE `invoice_table` (
  `uid` int(10) NOT NULL,
  `address` varchar(50) NOT NULL,
  `mobileno` varchar(50) NOT NULL,
  `emailid` varchar(50) NOT NULL,
  `productname` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `paymentmode` varchar(50) NOT NULL,
  `netamount` float(8,2) NOT NULL,
  `odate` date NOT NULL,
  `deliverydate` date NOT NULL,
  `orderstatus` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `onumber` varchar(20) NOT NULL
);

--
-- Dumping data for table `invoice_table`
--

INSERT INTO `invoice_table` (`uid`, `address`, `mobileno`, `emailid`, `productname`, `price`, `quantity`, `paymentmode`, `netamount`, `odate`, `deliverydate`, `orderstatus`, `photo`, `onumber`) VALUES
(33, 'hgfuysdufjgnsgfdbbsd', '9081656527', 'meetkachot@gmail.com', 'hp 840', 50000, 1, 'BY-card', 50000.00, '2025-03-10', '2025-03-15', 'pending', 'upload/laptop2.jpg', '842969'),
(34, 'hgfuysdufjgnsgfdbbsd', '9081656527', 'meetkachot@gmail.com', 'iphone', 5655, 1, 'cash', 5655.00, '2025-03-10', '2025-03-15', 'pending', 'upload/phone2.jpg', '271953'),
(36, 'hgfuysdufjgnsgfdbbsd', '9081656527', 'meetkachot@gmail.com', 'iphone', 5655, 1, 'cash', 5655.00, '2025-03-10', '2025-03-15', 'pending', 'upload/phone2.jpg', '541302'),
(37, 'hgfuysdufjgnsgfdbbsd', '9081656527', 'meetkachot@gmail.com', 'realme', 15000, 1, 'cash', 15000.00, '2025-03-10', '2025-03-15', 'pending', 'upload/phone1.jpg', '149695');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` int(11) NOT NULL,
  `orderid` int(11) NOT NULL,
  `emailid` varchar(20) NOT NULL,
  `ostatus` varchar(20) NOT NULL,
  `dateo` date NOT NULL,
  `pmode` varchar(20) NOT NULL
);

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`id`, `orderid`, `emailid`, `ostatus`, `dateo`, `pmode`) VALUES
(25, 842969, 'meetkachot@gmail.com', 'Delivered', '2025-03-10', 'BY-card'),
(26, 271953, 'meetkachot@gmail.com', 'Accept', '2025-03-10', 'cash'),
(28, 541302, 'meetkachot@gmail.com', 'Accept', '2025-03-10', 'cash'),
(29, 149695, 'meetkachot@gmail.com', 'pending', '2025-03-10', 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `product_master`
--

CREATE TABLE `product_master` (
  `pid` int(10) NOT NULL,
  `p_name` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL,
  `spc` varchar(300) NOT NULL,
  `price` int(11) NOT NULL,
  `ctgr` varchar(50) NOT NULL
);

--
-- Dumping data for table `product_master`
--

INSERT INTO `product_master` (`pid`, `p_name`, `type`, `photo`, `spc`, `price`, `ctgr`) VALUES
(16, 'asus', 'laptop', 'upload/laptop1.jpg', 'Windows 11 Home - ASUS recommends Windows 11 Pro for business Intel® Core™ Ultra 5 processor (Series 2) Up to Intel® ARC™ Graphics Up to 32 GB DDR5 memory Up to 1 TB PCIe® 4.0 x4 SSD 16” 16:10 FHD IPS 60 Hz NanoEdge display', 70000, 'Regular'),
(17, 'hp 840', 'laptop', 'upload/laptop2.jpg', 'Windows 11 Home - ASUS recommends Windows 11 Pro for business Intel® Core™ Ultra 5 processor (Series 2) Up to Intel® ARC™ Graphics Up to 32 GB DDR5 memory Up to 1 TB PCIe® 4.0 x4 SSD 16” 16:10 FHD IPS 60 Hz NanoEdge display', 50000, 'Regular'),
(19, 'dell', 'laptop', 'upload/laptop4.jpg', 'Windows 11 Home - ASUS recommends Windows 11 Pro for business Intel® Core™ Ultra 5 processor (Series 2) Up to Intel® ARC™ Graphics Up to 32 GB DDR5 memory Up to 1 TB PCIe® 4.0 x4 SSD 16” 16:10 FHD IPS 60 Hz NanoEdge display', 80000, 'Regular'),
(20, 'realme', 'mobile', 'upload/phone1.jpg', '16.51cm (6.5”) FHD+ Super AMOLED Display', 15000, 'comingsoon'),
(21, 'iphone', 'mobile', 'upload/phone2.jpg', 'Screen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED Display', 5655, 'Regular'),
(22, 'oppo', 'mobile', 'upload/phone3.jpg', 'Screen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED Display', 14000, 'Regular'),
(23, 'iphone', 'mobile', 'upload/phone2.jpg', 'Screen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED Display', 45000, 'comingsoon'),
(24, 'iphone', 'mobile', 'upload/phone3.jpg', 'Screen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED Display', 30000, 'latest'),
(25, 'redmi7', 'mobile', 'upload/phone4.jpg', 'Screen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED Display', 4500, 'offer'),
(26, 'lenovo', 'laptop', 'upload/laptop3.jpg', 'Screen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED DisplayScreen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED DisplayScreen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED DisplayScreen refresh rate: 90Hz 16.51cm (6.5”) FHD+ Super AMOLED Display Screen refresh rate: 90Hz 16.51cm (', 80000, 'Regular');

-- --------------------------------------------------------

--
-- Table structure for table `user_table`
--

CREATE TABLE `user_table` (
  `uid` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `mobileno` varchar(50) NOT NULL,
  `emailid` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `address` varchar(20) NOT NULL
);

--
-- Dumping data for table `user_table`
--

INSERT INTO `user_table` (`uid`, `username`, `mobileno`, `emailid`, `password`, `address`) VALUES
(4, 'meetkumar', '9081656527', 'meetkachot@gmail.com', '123', 'hgfuysdufjgnsgfdbbsd');
--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`uid`);

--
-- Indexes for table `invoice_table`
--
ALTER TABLE `invoice_table`
  ADD PRIMARY KEY (`uid`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_master`
--
ALTER TABLE `product_master`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `user_table`
--
ALTER TABLE `user_table`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `invoice_table`
--
ALTER TABLE `invoice_table`
  MODIFY `uid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `product_master`
--
ALTER TABLE `product_master`
  MODIFY `pid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `user_table`
--
ALTER TABLE `user_table`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
