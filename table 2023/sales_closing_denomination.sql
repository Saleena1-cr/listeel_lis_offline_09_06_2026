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
-- Table structure for table `sales_closing_denomination`
--

CREATE TABLE `sales_closing_denomination` (
  `id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `closed_by` varchar(255) NOT NULL,
  `closing_date` date NOT NULL,
  `handover_to` varchar(255) DEFAULT NULL,
  `remark` varchar(255) DEFAULT NULL,
  `status` char(1) NOT NULL DEFAULT '0' COMMENT '0-pending; 1-closed; 2-escalated to accounts;',
  `accepted_by` varchar(255) DEFAULT NULL,
  `accepted_time` datetime DEFAULT NULL,
  `escalated_to_accounts_time` datetime DEFAULT NULL,
  `accounts_approved_by` varchar(255) DEFAULT NULL,
  `accounts_approved_time` datetime DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `record_status` char(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sales_closing_denomination`
--
ALTER TABLE `sales_closing_denomination`
  ADD PRIMARY KEY (`id`),
  ADD KEY `handover_to` (`handover_to`),
  ADD KEY `closing_date` (`closing_date`),
  ADD KEY `closed_by` (`closed_by`),
  ADD KEY `status` (`status`),
  ADD KEY `record_status` (`record_status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sales_closing_denomination`
--
ALTER TABLE `sales_closing_denomination`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
