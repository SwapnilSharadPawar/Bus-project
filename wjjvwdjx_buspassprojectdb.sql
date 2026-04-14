-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 06, 2024 at 09:25 AM
-- Server version: 10.3.39-MariaDB-cll-lve
-- PHP Version: 8.1.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wjjvwdjx_buspassprojectdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblaboutus`
--

CREATE TABLE `tblaboutus` (
  `idaboutus` int(11) NOT NULL,
  `datatype` varchar(150) NOT NULL,
  `datainfo` varchar(1000) NOT NULL,
  `featureimg` varchar(255) NOT NULL,
  `hideshow` varchar(50) NOT NULL,
  `insertdatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblaboutus`
--

INSERT INTO `tblaboutus` (`idaboutus`, `datatype`, `datainfo`, `featureimg`, `hideshow`, `insertdatetime`) VALUES
(1, 'aboutus', 'Online bus pass generation system is a web application for public to get bus passes through online. Before this application implementation is manual process is used to do the process of issuing the bus pass to the students.\n<br><br>\nThis manual process requires man power and more time consuming. To get such difficulties we implemented this system.\n<br><br>\nOur System overcomes the drawbacks in the existing system. In the system user register their details through online and get their unique username and password for further processing.\n<br><br>\nThe renewal process can be done monthly as per user wish.', 'assets/aboutus/a2023-10-10-17-42-54.jpg', 'Y', '2023-10-10 05:51:34'),
(2, 'ourmission', 'To make accuracy and efficient calculations. To provide proper information briefly.\r\n<br>\r\nTo provide huge maintenance of records.\r\n<br>\r\nFlexibility of transactions can be completed in time.\r\n<br>\r\nYou can find all the bus pass related information online without going to the bus station.', '', 'Y', '2023-10-10 05:52:49'),
(3, 'ourvission', 'Bus pass system projects that manages and provides various bus pass functionality.\r\n<br>\r\nThe project allows users to register on the bus pass website and interact online to manage their account and bus pass related transactions.\r\n<br>\r\nTo overcome difficulties in manual process such as man power, more time consuming, lacks of data security and retrieval of data takes lot of time.', '', 'Y', '2023-10-10 05:53:11');

-- --------------------------------------------------------

--
-- Table structure for table `tblattendance`
--

CREATE TABLE `tblattendance` (
  `idattendance` int(11) NOT NULL,
  `idbuspass` int(11) NOT NULL,
  `in_time` datetime NOT NULL,
  `out_time` datetime NOT NULL,
  `in_location` varchar(255) NOT NULL,
  `out_location` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblattendance`
--

INSERT INTO `tblattendance` (`idattendance`, `idbuspass`, `in_time`, `out_time`, `in_location`, `out_location`) VALUES
(3, 3, '2024-02-27 17:26:18', '2024-02-27 17:26:34', '19.002306, 73.9436961', '19.002306, 73.9436961'),
(4, 3, '2024-02-28 17:26:18', '2024-02-28 17:26:34', '19.002306, 73.9436961', '19.002306, 73.9436961'),
(5, 4, '2024-03-05 19:57:33', '2024-03-05 19:58:30', '19.0023125, 73.9436903', '19.0023062, 73.9436741');

-- --------------------------------------------------------

--
-- Table structure for table `tblbusmanager`
--

CREATE TABLE `tblbusmanager` (
  `idbusmanager` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `mobileno` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `busnumber` varchar(150) NOT NULL,
  `profilephoto` varchar(255) NOT NULL,
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbusmanager`
--

INSERT INTO `tblbusmanager` (`idbusmanager`, `full_name`, `mobileno`, `email`, `busnumber`, `profilephoto`, `insertdatetime`, `updatedatetime`) VALUES
(1, 'Swa', '7769091798', 'bhekeswap@gmail.com', '1291', '', '2024-02-27 16:40:53', '2024-02-27 16:40:53'),
(2, 'Smart Tech', '7769091798', 'smarttechmanchar@gmail.com', '9818', 'assets/busmanagerprofile/6399992024-03-05-19-54-33.png', '2024-03-05 19:54:33', '2024-03-05 19:54:33');

-- --------------------------------------------------------

--
-- Table structure for table `tblbuspass`
--

CREATE TABLE `tblbuspass` (
  `idbuspass` int(11) NOT NULL,
  `studentid` int(11) NOT NULL,
  `routeid` int(11) NOT NULL,
  `passfromdate` date NOT NULL,
  `passtodate` date NOT NULL,
  `passtype` varchar(100) NOT NULL,
  `passfare` decimal(12,2) NOT NULL,
  `paymenttype` varchar(100) NOT NULL,
  `upino` varchar(100) NOT NULL,
  `passverify` varchar(100) NOT NULL,
  `paymentverify` varchar(100) NOT NULL,
  `approvedat` datetime NOT NULL,
  `printcount` int(11) NOT NULL,
  `passfile` varchar(255) NOT NULL,
  `insertdatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblbuspass`
--

INSERT INTO `tblbuspass` (`idbuspass`, `studentid`, `routeid`, `passfromdate`, `passtodate`, `passtype`, `passfare`, `paymenttype`, `upino`, `passverify`, `paymentverify`, `approvedat`, `printcount`, `passfile`, `insertdatetime`) VALUES
(1, 1, 3, '2024-02-26', '2024-03-27', 'monthly', 600.00, 'cash', 'b', 'verified', 'verified', '2024-02-26 14:01:23', 1, 'StudentPass-126022024.pdf', '2024-02-26 14:00:55'),
(2, 2, 3, '2024-02-26', '2025-02-25', 'anually', 6000.00, 'online', 'kkgurr76768', 'verified', 'verified', '2024-02-26 21:53:26', 0, '', '2024-02-26 21:52:53'),
(3, 1, 2, '2024-02-27', '2024-08-25', 'halfyearly', 2500.00, 'cash', 'Bhekeswa', 'verified', 'verified', '2024-02-29 16:23:27', 0, '', '2024-02-27 11:56:46'),
(4, 3, 2, '2024-03-05', '2025-03-05', 'anually', 5000.00, 'online', 'abc@ybl', 'verified', 'verified', '2024-03-05 19:49:26', 1, 'StudentPass-405032024.pdf', '2024-03-05 19:47:53');

-- --------------------------------------------------------

--
-- Table structure for table `tblclass`
--

CREATE TABLE `tblclass` (
  `idclass` int(11) NOT NULL,
  `classname` varchar(200) NOT NULL,
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblclass`
--

INSERT INTO `tblclass` (`idclass`, `classname`, `insertdatetime`, `updatedatetime`) VALUES
(1, 'First Year', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(2, 'Second Year', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(3, 'Third Year', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(4, 'Fourth Year', '2023-12-13 11:16:55', '2023-12-13 11:16:55');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactus`
--

CREATE TABLE `tblcontactus` (
  `idcontact` int(10) NOT NULL,
  `fname` varchar(32) NOT NULL,
  `emailid` varchar(64) NOT NULL,
  `mobile` varchar(13) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `insertdatetime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblcontactus`
--

INSERT INTO `tblcontactus` (`idcontact`, `fname`, `emailid`, `mobile`, `subject`, `message`, `insertdatetime`) VALUES
(1, 'sas', 'as@asd.fgh', '', 'fgh', 'fh', '2024-01-16 01:28:36');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartment`
--

CREATE TABLE `tbldepartment` (
  `iddepartment` int(11) NOT NULL,
  `deptname` varchar(200) NOT NULL,
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbldepartment`
--

INSERT INTO `tbldepartment` (`iddepartment`, `deptname`, `insertdatetime`, `updatedatetime`) VALUES
(1, 'Computer Degree', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(2, 'Civil Degree', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(3, 'Mechanical Degree', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(4, 'E & TC Degree', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(5, 'Computer Diploma', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(6, 'Civil Diploma', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(7, 'Mechanical Diploma', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(8, 'E & TC Diploma', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(9, 'Pharmacy', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(10, 'MBA', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(11, 'BCS', '2023-12-13 11:16:55', '2023-12-13 11:16:55'),
(12, 'ITI', '2023-12-13 11:16:55', '2023-12-13 11:16:55');

-- --------------------------------------------------------

--
-- Table structure for table `tblgallery`
--

CREATE TABLE `tblgallery` (
  `idgallery` int(10) NOT NULL,
  `gallerytype` varchar(250) NOT NULL,
  `galleryfile` varchar(250) NOT NULL,
  `insertdatetime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblrole`
--

CREATE TABLE `tblrole` (
  `idrole` int(11) NOT NULL,
  `role` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblrole`
--

INSERT INTO `tblrole` (`idrole`, `role`) VALUES
(1, 'College'),
(2, 'Busmanager'),
(3, 'Student');

-- --------------------------------------------------------

--
-- Table structure for table `tblroute`
--

CREATE TABLE `tblroute` (
  `idroute` int(11) NOT NULL,
  `routefrom` varchar(200) NOT NULL,
  `routeto` varchar(200) NOT NULL,
  `routefare` decimal(15,2) NOT NULL,
  `routefarehalfyearly` decimal(15,2) NOT NULL,
  `routefareanually` decimal(15,2) NOT NULL,
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblroute`
--

INSERT INTO `tblroute` (`idroute`, `routefrom`, `routeto`, `routefare`, `routefarehalfyearly`, `routefareanually`, `insertdatetime`, `updatedatetime`) VALUES
(2, 'manchar', 'narayangaon', 500.00, 2500.00, 5000.00, '2023-12-15 12:43:30', '2023-12-15 12:43:30'),
(3, 'Pargaon', 'Belhe', 600.00, 3000.00, 6000.00, '2023-12-27 01:31:41', '2023-12-27 01:31:41');

-- --------------------------------------------------------

--
-- Table structure for table `tblslider`
--

CREATE TABLE `tblslider` (
  `idslider` int(10) NOT NULL,
  `sliderdata` varchar(255) NOT NULL,
  `sliderimg` varchar(256) NOT NULL,
  `insertdatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblslider`
--

INSERT INTO `tblslider` (`idslider`, `sliderdata`, `sliderimg`, `insertdatetime`) VALUES
(1, 'Bus Pass', 'assets/slider/slider12023-10-10-14-12-11.jpg', '2023-10-10 02:12:21');

-- --------------------------------------------------------

--
-- Table structure for table `tblstudent`
--

CREATE TABLE `tblstudent` (
  `idstudent` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `mobileno` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `parentsemail` varchar(255) NOT NULL,
  `deptname` varchar(100) NOT NULL,
  `classname` varchar(100) NOT NULL,
  `rollno` varchar(255) NOT NULL,
  `profilephoto` varchar(255) NOT NULL,
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblstudent`
--

INSERT INTO `tblstudent` (`idstudent`, `full_name`, `mobileno`, `email`, `parentsemail`, `deptname`, `classname`, `rollno`, `profilephoto`, `insertdatetime`, `updatedatetime`) VALUES
(1, 'Swapnil ', '7769091798', 'bhekeswa@gmail.com', 'smarttechmanchar@gmail.com', '6', '4', '1234', 'assets/studprofile/2833582024-02-27-12-14-04.jpg', '2024-02-26 11:56:20', '2024-02-27 12:14:07'),
(2, 'swapnil ', '8767885310', 'sp7269500@gmail.com', '', '1', '4', '16', 'assets/studprofile/2736732024-02-26-21-48-56.jpeg', '2024-02-26 21:48:56', '2024-02-26 21:48:56'),
(3, 'Swapnil A Bheke', '8668783761', 'bhekeswapn@gmail.com', 'bhekeswap@gmail.com', '1', '1', '1291', 'assets/studprofile/1494662024-03-05-19-33-12.png', '2024-03-05 19:33:12', '2024-03-05 19:33:12');

-- --------------------------------------------------------

--
-- Table structure for table `tblteacher`
--

CREATE TABLE `tblteacher` (
  `idteacher` int(11) NOT NULL,
  `iddepartment` int(11) NOT NULL,
  `idclass` int(11) NOT NULL,
  `teachername` varchar(255) NOT NULL,
  `mobileno` varchar(100) NOT NULL,
  `emailid` varchar(150) NOT NULL,
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tblteacher`
--

INSERT INTO `tblteacher` (`idteacher`, `iddepartment`, `idclass`, `teachername`, `mobileno`, `emailid`, `insertdatetime`, `updatedatetime`) VALUES
(1, 1, 1, 'AAA', '9696969999', 'bhekeswa@gmail.com', '2024-03-05 01:30:12', '2024-03-05 01:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `iduser` int(11) NOT NULL,
  `roleid` int(11) NOT NULL,
  `idaccount` int(11) NOT NULL,
  `username` longtext NOT NULL,
  `password` longtext NOT NULL,
  `OTP` varchar(150) NOT NULL,
  `facedata` longtext NOT NULL,
  `email` varchar(150) NOT NULL,
  `verified` varchar(100) NOT NULL,
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`iduser`, `roleid`, `idaccount`, `username`, `password`, `OTP`, `facedata`, `email`, `verified`, `insertdatetime`, `updatedatetime`) VALUES
(1, 1, 0, '48323656652f5a653948574d38443839366b324a76673d3d', '48323656652f5a653948574d38443839366b324a76673d3d', '989898', '', 'buspassadmin@gmail.com', 'verified', '2024-01-29 13:08:01', '2024-01-29 13:08:01'),
(2, 3, 1, '6c6c754258504d4d71503553796563667338413575773d3d', '6c6c754258504d4d71503553796563667338413575773d3d', '681326', 'efb03b416f5640e4bead6720d986868cfioab282', 'bhekeswa@gmail.com', 'verified', '2024-02-26 11:56:20', '2024-02-27 12:14:07'),
(3, 3, 2, '6e6d62713750457566534f61397a796d6845694150513d3d', '412f656a47595578682b7678575a4c685267665a36413d3d', '945384', 'e7b3d0c18e8a4f949a8c2610b4f0ca60fioab282', 'sp7269500@gmail.com', 'verified', '2024-02-26 21:48:56', '2024-02-26 21:48:56'),
(4, 2, 1, '4552444f474a2f5a424236662b76647671304b6532673d3d', '4552444f474a2f5a424236662b76647671304b6532673d3d', '562987', '292f1f66cb5849d4b30b6e613190f0a6fioab282', 'bhekeswap@gmail.com', 'verified', '2024-02-27 16:40:53', '2024-02-27 16:40:53'),
(5, 3, 3, '33657a4c344e67696465492b417344753354713455673d3d', '33657a4c344e67696465492b417344753354713455673d3d', '199505', '8af2afeeaf0e4c91bcf3d28696146efdfioab282', 'bhekeswapn@gmail.com', 'verified', '2024-03-05 19:33:12', '2024-03-05 19:33:12'),
(6, 2, 2, '2f31554571306d516a6866666c79695153396a5235513d3d', '2f31554571306d516a6866666c79695153396a5235513d3d', '993971', '45cc230ebd0647e997d408a900c5dc2dfioab282', 'smarttechmanchar@gmail.com', 'verified', '2024-03-05 19:54:33', '2024-03-05 19:54:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblaboutus`
--
ALTER TABLE `tblaboutus`
  ADD PRIMARY KEY (`idaboutus`);

--
-- Indexes for table `tblattendance`
--
ALTER TABLE `tblattendance`
  ADD PRIMARY KEY (`idattendance`);

--
-- Indexes for table `tblbusmanager`
--
ALTER TABLE `tblbusmanager`
  ADD PRIMARY KEY (`idbusmanager`);

--
-- Indexes for table `tblbuspass`
--
ALTER TABLE `tblbuspass`
  ADD PRIMARY KEY (`idbuspass`);

--
-- Indexes for table `tblclass`
--
ALTER TABLE `tblclass`
  ADD PRIMARY KEY (`idclass`);

--
-- Indexes for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  ADD PRIMARY KEY (`idcontact`);

--
-- Indexes for table `tbldepartment`
--
ALTER TABLE `tbldepartment`
  ADD PRIMARY KEY (`iddepartment`);

--
-- Indexes for table `tblgallery`
--
ALTER TABLE `tblgallery`
  ADD PRIMARY KEY (`idgallery`);

--
-- Indexes for table `tblrole`
--
ALTER TABLE `tblrole`
  ADD PRIMARY KEY (`idrole`);

--
-- Indexes for table `tblroute`
--
ALTER TABLE `tblroute`
  ADD PRIMARY KEY (`idroute`);

--
-- Indexes for table `tblslider`
--
ALTER TABLE `tblslider`
  ADD PRIMARY KEY (`idslider`);

--
-- Indexes for table `tblstudent`
--
ALTER TABLE `tblstudent`
  ADD PRIMARY KEY (`idstudent`);

--
-- Indexes for table `tblteacher`
--
ALTER TABLE `tblteacher`
  ADD PRIMARY KEY (`idteacher`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`iduser`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblaboutus`
--
ALTER TABLE `tblaboutus`
  MODIFY `idaboutus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblattendance`
--
ALTER TABLE `tblattendance`
  MODIFY `idattendance` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblbusmanager`
--
ALTER TABLE `tblbusmanager`
  MODIFY `idbusmanager` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblbuspass`
--
ALTER TABLE `tblbuspass`
  MODIFY `idbuspass` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblclass`
--
ALTER TABLE `tblclass`
  MODIFY `idclass` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  MODIFY `idcontact` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbldepartment`
--
ALTER TABLE `tbldepartment`
  MODIFY `iddepartment` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblgallery`
--
ALTER TABLE `tblgallery`
  MODIFY `idgallery` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblrole`
--
ALTER TABLE `tblrole`
  MODIFY `idrole` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblroute`
--
ALTER TABLE `tblroute`
  MODIFY `idroute` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblslider`
--
ALTER TABLE `tblslider`
  MODIFY `idslider` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblstudent`
--
ALTER TABLE `tblstudent`
  MODIFY `idstudent` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblteacher`
--
ALTER TABLE `tblteacher`
  MODIFY `idteacher` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `iduser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
