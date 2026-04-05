-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2026 at 05:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `icecreamshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `cusID` varchar(10) NOT NULL,
  `cusName` varchar(250) NOT NULL,
  `cusTel` varchar(10) NOT NULL,
  `cardID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cusID`, `cusName`, `cusTel`, `cardID`) VALUES
('c001', 'มานะ', '0856635544', '111'),
('c002', 'มานี', '0978836421', '222'),
('c003', 'ปิติ', '0887745120', '333'),
('c004', 'ชูใจ', '0659911144', '444');

-- --------------------------------------------------------

--
-- Table structure for table `icecream`
--

CREATE TABLE `icecream` (
  `flavorID` varchar(10) NOT NULL,
  `flavorName` varchar(50) NOT NULL,
  `flavorDes` varchar(255) DEFAULT NULL,
  `flavorPrice` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `icecream`
--

INSERT INTO `icecream` (`flavorID`, `flavorName`, `flavorDes`, `flavorPrice`) VALUES
('f01', 'ดาร์กช็อคโกแลต', 'เข้มข้น หวานขมละมุน', 49),
('f02', 'วานิลลา', 'หอมหวาน นุ่มละไม', 49),
('f03', 'สตรอว์เบอร์รี่', 'สดชื่น เปรี้ยวหวานกลมกล่อม\r\n', 49),
('f04', 'ชาไทย', 'หอมชาไทย เข้มข้นหวานมัน', 49),
('f08', 'มะนาว', 'เปรี้ยวสดชื่น กระตุ้นความสดใส', 45),
('f09', 'ลิ้นจี่โยเกิร์ต', 'เปรี้ยวอมหวาน หอมโยเกิร์ต', 49);

-- --------------------------------------------------------

--
-- Table structure for table `order_c`
--

CREATE TABLE `order_c` (
  `orderID` int(11) NOT NULL,
  `orderDate` date NOT NULL,
  `cusID` varchar(10) NOT NULL,
  `flavorID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `order_c`
--

INSERT INTO `order_c` (`orderID`, `orderDate`, `cusID`, `flavorID`) VALUES
(1, '2026-03-17', 'c001', 'f01'),
(2, '2026-03-19', 'c002', 'f03'),
(3, '2026-03-19', 'c004', 'f04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`cusID`);

--
-- Indexes for table `icecream`
--
ALTER TABLE `icecream`
  ADD PRIMARY KEY (`flavorID`);

--
-- Indexes for table `order_c`
--
ALTER TABLE `order_c`
  ADD PRIMARY KEY (`orderID`,`cusID`,`flavorID`),
  ADD KEY `cusID` (`cusID`),
  ADD KEY `flavorID` (`flavorID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `order_c`
--
ALTER TABLE `order_c`
  MODIFY `orderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_c`
--
ALTER TABLE `order_c`
  ADD CONSTRAINT `order_c_ibfk_1` FOREIGN KEY (`cusID`) REFERENCES `customer` (`cusID`),
  ADD CONSTRAINT `order_c_ibfk_2` FOREIGN KEY (`flavorID`) REFERENCES `icecream` (`flavorID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
