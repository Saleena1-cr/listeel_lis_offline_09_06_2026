-- phpMyAdmin SQL Dump
-- version 4.7.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 03, 2023 at 06:13 AM
-- Server version: 10.4.20-MariaDB-1:10.4.20+maria~buster-log
-- PHP Version: 5.6.40-60+0~20220627.67+debian10~1.gbp1f7ffd

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fubjahykrd`
--

-- --------------------------------------------------------

--
-- Table structure for table `sales_closing_type_denomination`
--

CREATE TABLE `sales_closing_type_denomination` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `record_status` char(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sales_closing_type_denomination`
--

INSERT INTO `sales_closing_type_denomination` (`id`, `name`, `created_by`, `created_date`, `record_status`) VALUES
(1, 'Rs 2000', 1, '2023-04-03 04:54:16', '1'),
(2, 'Rs 500', 1, '2023-04-03 04:54:16', '1'),
(5, 'Rs 200', 1, '2023-04-03 04:54:41', '1'),
(6, 'Rs 100', 1, '2023-04-03 04:54:41', '1'),
(9, 'Rs 50', 1, '2023-04-03 04:55:04', '1'),
(10, 'Rs 20', 1, '2023-04-03 04:55:04', '1'),
(11, 'Rs 10', 1, '2023-04-03 04:55:34', '1'),
(12, 'Rs 5', 1, '2023-04-03 04:55:34', '1'),
(13, 'Rs 2', 1, '2023-04-03 04:55:48', '1'),
(14, 'Rs 1', 1, '2023-04-03 04:55:48', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sales_closing_type_denomination`
--
ALTER TABLE `sales_closing_type_denomination`
  ADD PRIMARY KEY (`id`),
  ADD KEY `record_status` (`record_status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sales_closing_type_denomination`
--
ALTER TABLE `sales_closing_type_denomination`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
