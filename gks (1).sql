-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 09:08 PM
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
-- Database: `gks`
--

-- --------------------------------------------------------

--
-- Table structure for table `dinner_order`
--

CREATE TABLE `dinner_order` (
  `ID` int(10) NOT NULL,
  `order_type` varchar(20) NOT NULL,
  `date` varchar(15) NOT NULL,
  `time` varchar(15) NOT NULL,
  `username` varchar(20) NOT NULL,
  `mobile` bigint(10) NOT NULL,
  `location` varchar(50) NOT NULL,
  `payment` varchar(15) NOT NULL,
  `price` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dinner_order`
--

INSERT INTO `dinner_order` (`ID`, `order_type`, `date`, `time`, `username`, `mobile`, `location`, `payment`, `price`) VALUES
(1, '', '', '', 'kushi', 9879288650, '21,sunset', 'UPI', 180),
(3, 'Lunch', '2025-09-15', '', 'kushi', 9797079709, '65fghjkl', 'Paytm', 180),
(5, 'Dinner', '2025-09-15', '', 'kavya', 8080808008, '67fbnm,', 'Paytm', 180);

-- --------------------------------------------------------

--
-- Table structure for table `freedinner_order`
--

CREATE TABLE `freedinner_order` (
  `ID` int(10) NOT NULL,
  `date` varchar(15) NOT NULL,
  `time` varchar(15) NOT NULL,
  `order_type` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `mobile` bigint(10) NOT NULL,
  `location` varchar(50) NOT NULL,
  `payment` varchar(15) NOT NULL,
  `price` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `freelunch_order`
--

CREATE TABLE `freelunch_order` (
  `ID` int(10) NOT NULL,
  `date` varchar(15) NOT NULL,
  `time` varchar(15) NOT NULL,
  `order_type` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `mobile` bigint(10) NOT NULL,
  `location` varchar(50) NOT NULL,
  `payment` varchar(20) NOT NULL,
  `price` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_page`
--

CREATE TABLE `order_page` (
  `ID` int(10) NOT NULL,
  `date` varchar(15) NOT NULL,
  `time` varchar(15) NOT NULL,
  `order_type` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `mobile` bigint(10) NOT NULL,
  `location` varchar(50) NOT NULL,
  `payment` varchar(20) NOT NULL,
  `price` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_page`
--

INSERT INTO `order_page` (`ID`, `date`, `time`, `order_type`, `username`, `mobile`, `location`, `payment`, `price`) VALUES
(1, '', '', '', 'kavya', 2147483647, '21,sunrise', '', 0),
(2, '', '', '', 'kavya', 2147483647, '21,sunrise', '', 0),
(3, '', '', '', 'kushi', 2147483647, '20,sunrest soc', '', 0),
(4, '', '', '', 'kushi', 9879288650, '20,sunrest soc', '', 0),
(5, '', '', '', 'dhimant', 9879288650, '23,dfghjkvbnm', '', 0),
(6, '', '', '', 'kavya', 9879288650, '21,sunset housing', 'GPay', 180),
(7, '', '', '', 'kushi', 9879288650, '21,sunset', 'UPI', 180),
(8, '', '', '', 'kavya', 9879288650, '21,sunset housing', 'GPay', 180),
(9, '', '', '', 'user', 8488103215, '45,sun housing', 'Cash', 150),
(10, '', '', '', 'kushi', 9879288650, '23,qwert', 'Cash', 150),
(11, '', '', '', 'ishi', 8488103215, '34,sdfghjkl', 'Paytm', 150),
(12, '2025-09-15', '', '', 'ayush', 9989898989, '45,sdfghjkl', 'Paytm', 150),
(13, '2025-09-15', '', '', 'ayush', 9989898989, '45,sdfghjkl', 'Paytm', 150),
(14, '2025-09-15', '', 'Lunch', 'kavya', 8488103215, '21qwertyui', 'Paytm', 150),
(15, '2025-09-15', '', 'Lunch', 'kavya', 8488103215, '2345678', 'Cash', 150),
(16, '2025-09-15', '', 'Dinner', 'user', 9879288655, '45,sdfghjkl', 'GPay', 180),
(17, '2025-09-15', '23:07', 'Lunch', 'kavya', 9879288656, '56,dfghjk', 'Paytm', 150),
(18, '2025-09-15', '23:13', 'Lunch', 'kavya', 9879288657, 'asdfghjkl', 'GPay', 150),
(19, '2025-09-15', '23:15', 'Dinner', 'qwerty', 9089089080, 'asdftgyhuij', 'Cash', 180),
(20, '2025-09-15', '23:17', 'Dinner', 'kavya', 9898989898, 'hjkl;', 'Paytm', 180),
(21, '2025-09-15', '23:19', 'Lunch', 'kushi', 9999999990, 'dfghjklcvbnm,', 'UPI', 150),
(22, '2025-09-15', '23:47', 'Lunch', 'user', 8989898900, 'xdcfvghjkl;', 'Paytm', 150);

-- --------------------------------------------------------

--
-- Table structure for table `sign_in`
--

CREATE TABLE `sign_in` (
  `ID` int(10) NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(20) NOT NULL,
  `phoneno` bigint(10) NOT NULL,
  `password` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sign_in`
--

INSERT INTO `sign_in` (`ID`, `username`, `email`, `phoneno`, `password`) VALUES
(1, 'Kaavya patel', 'ka@gmail.com', 2147483647, '1234567'),
(4, 'kushi', 'k@123gmail.com', 2147483647, '234567'),
(5, 'dhimant', 'drpatel@21', 2147483647, '223344'),
(6, 'nilu', 'n1234@gmail', 9080970088, '0909'),
(7, 'het', 'h@gmail.com', 9090909090, '890890'),
(8, 'ayush', 'mohitraval2905@gmail', 1234567890, '123456'),
(9, 'ayush', 'ayush1234@gmail.com', 9979878004, '878787'),
(10, 'khushi', 'kh123@gmail.com', 0, 'r1r2r3'),
(15, 'rohit', 'rohit@gmail.com', 9000000001, 'R123$4');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dinner_order`
--
ALTER TABLE `dinner_order`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- Indexes for table `freedinner_order`
--
ALTER TABLE `freedinner_order`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- Indexes for table `freelunch_order`
--
ALTER TABLE `freelunch_order`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- Indexes for table `order_page`
--
ALTER TABLE `order_page`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `ID` (`ID`,`mobile`);

--
-- Indexes for table `sign_in`
--
ALTER TABLE `sign_in`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dinner_order`
--
ALTER TABLE `dinner_order`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `freedinner_order`
--
ALTER TABLE `freedinner_order`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `freelunch_order`
--
ALTER TABLE `freelunch_order`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_page`
--
ALTER TABLE `order_page`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `sign_in`
--
ALTER TABLE `sign_in`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
