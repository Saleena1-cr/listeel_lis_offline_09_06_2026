-- MySQL dump 10.16  Distrib 10.1.8-MariaDB, for Win32 (AMD64)
--
-- Host: localhost    Database: lis2016
-- ------------------------------------------------------
-- Server version	10.1.8-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `purchase_order_item`
--

DROP TABLE IF EXISTS `purchase_order_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchase_order_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_order_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `purchase_order_item_uom` int(11) DEFAULT NULL,
  `purchase_order_item_qty` decimal(15,4) DEFAULT NULL,
  `purchase_order_item_factory_rate` decimal(10,2) NOT NULL,
  `purchase_order_item_rate` decimal(15,4) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_item_r_item_idx` (`item_id`),
  KEY `purchase_order_item_purchase_order_idx` (`purchase_order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=285 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `purchase_payment`
--

DROP TABLE IF EXISTS `purchase_payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchase_payment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_invoice_id` int(11) DEFAULT NULL,
  `financial_year_id` int(11) DEFAULT NULL,
  `purchase_payment_mode` varchar(5) DEFAULT NULL,
  `purchase_payment_date` date DEFAULT NULL,
  `purchase_payment_amt` decimal(20,4) DEFAULT NULL,
  `purchase_payment_balance` decimal(20,4) DEFAULT NULL,
  `purchase_payment_updated_by` varchar(10) DEFAULT NULL,
  `purchase_payment_updated_on` datetime DEFAULT NULL,
  `purchase_payment_update_ops` varchar(3) DEFAULT NULL,
  `purchase_payment_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_payment_r_invoice_idx` (`purchase_invoice_id`),
  KEY `purchase_payment_r_fin_year_idx` (`financial_year_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `account`
--

DROP TABLE IF EXISTS `account`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `account` (
  `id` int(11) NOT NULL,
  `account_no` int(11) NOT NULL,
  `account_desc` varchar(45) DEFAULT NULL,
  `account_type_id` int(11) DEFAULT NULL,
  `account_head_id` int(11) DEFAULT NULL,
  `account_sub_head_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `purchase_order_invoice`
--

DROP TABLE IF EXISTS `purchase_order_invoice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchase_order_invoice` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_order_id` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `purchase_order_invoice_amount` decimal(20,4) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_order_id` (`purchase_order_id`),
  KEY `purchase_order_tax_r_purchase_order_idx` (`purchase_order_id`),
  KEY `account_id` (`account_id`)
) ENGINE=InnoDB AUTO_INCREMENT=219 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `received_item`
--

DROP TABLE IF EXISTS `received_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `received_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stock_receipt_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `warehouse_id` int(11) DEFAULT NULL,
  `def_item_uom` int(11) DEFAULT NULL,
  `def_item_qty` decimal(10,2) DEFAULT NULL,
  `def_item_price` decimal(10,2) NOT NULL,
  `received_item_updated_by` varchar(10) DEFAULT NULL,
  `received_item_updated_on` datetime DEFAULT NULL,
  `received_item_update_ops` varchar(3) DEFAULT NULL,
  `alt_item_uom` int(11) DEFAULT NULL,
  `alt_item_qty` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `received_item_r_stock_receipt_idx` (`stock_receipt_id`),
  KEY `received_item_r_item_idx` (`item_id`),
  KEY `received_item_r_warehouse_idx` (`warehouse_id`)
) ENGINE=InnoDB AUTO_INCREMENT=423 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `stock_receipt`
--

DROP TABLE IF EXISTS `stock_receipt`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_receipt` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `financial_year` int(11) DEFAULT NULL,
  `stock_receipt_status` varchar(3) DEFAULT NULL,
  `stock_receipt_no` varchar(20) DEFAULT NULL,
  `purchase_order_id` int(11) DEFAULT NULL,
  `stock_receipt_truck_no` varchar(45) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `stock_receipt_updated_by` varchar(10) DEFAULT NULL,
  `stock_receipt_updated_on` datetime DEFAULT NULL,
  `stock_receipt_update_ops` varchar(3) DEFAULT NULL,
  `stock_receipt_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_receipt_by_financial_year` (`financial_year`,`id`,`purchase_order_id`,`stock_receipt_status`,`stock_receipt_no`),
  KEY `stock_receipt_r_purchase_order_idx` (`purchase_order_id`),
  KEY `stock_receipt_r_fin_year_idx` (`financial_year`)
) ENGINE=InnoDB AUTO_INCREMENT=242 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `purchase_order`
--

DROP TABLE IF EXISTS `purchase_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchase_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `financial_year_id` int(11) DEFAULT NULL,
  `purchase_order_no` varchar(20) DEFAULT NULL,
  `purchase_order_date` date DEFAULT NULL,
  `purchase_order_status` varchar(3) DEFAULT NULL,
  `purchase_order_expected_date` date DEFAULT NULL,
  `purchase_order_amount` decimal(20,4) DEFAULT NULL COMMENT 'includes cost of items, tax, other expenditures as found in the accounting systems',
  `purchase_order_balance_amt` decimal(20,4) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `purchase_order_updated_by` varchar(10) DEFAULT NULL,
  `purchase_order_updated_on` datetime DEFAULT NULL,
  `purchase_order_update_ops` varchar(3) DEFAULT NULL,
  `purchase_order_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_order_no` (`purchase_order_no`),
  KEY `purchase_order_by_supplier` (`supplier_id`),
  KEY `purchase_order_by_financial year` (`financial_year_id`,`id`),
  KEY `purchase_order_r_fin_year_idx` (`financial_year_id`)
) ENGINE=InnoDB AUTO_INCREMENT=216 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_item`
--

DROP TABLE IF EXISTS `sales_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_item` (
  `id` int(11) NOT NULL,
  `sales_order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `sales_item_uom` int(11) NOT NULL,
  `sales_item_qty` decimal(10,4) NOT NULL,
  `sales_item_cost_price` decimal(10,4) NOT NULL,
  `sales_item_price_with_tax` decimal(10,4) NOT NULL,
  `sales_item_discount_price` decimal(10,2) NOT NULL,
  `sales_item_discount_price_with_tax` decimal(10,2) NOT NULL,
  `sales_item_updated_by` varchar(10) DEFAULT NULL,
  `sales_item_updated_on` datetime DEFAULT NULL,
  `sales_item_update_ops` varchar(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_item_r_sales_order_idx` (`sales_order_id`),
  KEY `sales_item_r_item_idx` (`item_id`),
  KEY `sales_item_r_uom_idx` (`sales_item_uom`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_payment`
--

DROP TABLE IF EXISTS `sales_payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_payment` (
  `id` int(11) NOT NULL,
  `sales_order_invoice_id` int(11) DEFAULT NULL,
  `sales_payment_mode` varchar(5) DEFAULT NULL,
  `sales_payment_date` date DEFAULT NULL,
  `sales_payment_amt` decimal(10,2) DEFAULT NULL,
  `sales_payment_balance` decimal(10,2) DEFAULT NULL,
  `sales_payment_updated_by` varchar(10) DEFAULT NULL,
  `sales_payment_updated_on` datetime DEFAULT NULL,
  `sales_payment_update_ops` varchar(3) DEFAULT NULL,
  `sales_payment_remarks` varchar(100) DEFAULT NULL,
  `recovery_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_payment_r_sales_order_idx` (`sales_order_invoice_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_order_invoice`
--

DROP TABLE IF EXISTS `sales_order_invoice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_order_invoice` (
  `id` int(11) NOT NULL,
  `sales_order_id` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `sales_order_invoice_amount` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_order_inv_by_sales_order` (`sales_order_id`),
  KEY `sales_order_inv_r_account` (`account_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_item_tax`
--

DROP TABLE IF EXISTS `sales_item_tax`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_item_tax` (
  `id` int(11) NOT NULL,
  `sales_order_id` int(11) NOT NULL,
  `sales_item_id` int(11) NOT NULL,
  `tax_id` int(11) NOT NULL,
  `tax_amount` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `tax_id_fk1_idx` (`tax_id`),
  KEY `sales_order_id_fk1_idx` (`sales_order_id`),
  KEY `sales_item_id` (`sales_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_return_item`
--

DROP TABLE IF EXISTS `sales_return_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_return_item` (
  `id` int(11) NOT NULL,
  `sales_return_id` int(11) NOT NULL,
  `uom_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `sales_return_qty` decimal(10,0) NOT NULL,
  `sales_return_price` decimal(10,0) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_return_id_fk_idx` (`sales_return_id`),
  KEY `item_id_fk_idx` (`item_id`),
  KEY `uom_id_fk_idx` (`uom_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_return`
--

DROP TABLE IF EXISTS `sales_return`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_return` (
  `id` int(11) NOT NULL,
  `sales_order_id` int(11) DEFAULT NULL,
  `sales_return_amount` decimal(10,0) DEFAULT NULL,
  `sales_return_updated_on` datetime DEFAULT NULL,
  `sales_return_updated_by` varchar(10) DEFAULT NULL,
  `sales_return_update_ops` varchar(3) DEFAULT NULL,
  `sales_return_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_order_id_fk_idx` (`sales_order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `reserved_item`
--

DROP TABLE IF EXISTS `reserved_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reserved_item` (
  `id` int(11) NOT NULL,
  `reserved_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `uom_id` int(11) DEFAULT NULL,
  `quantity` decimal(10,0) DEFAULT NULL,
  `reserved_item_updated_by` varchar(10) DEFAULT NULL,
  `reserved_item_updated_on` datetime DEFAULT NULL,
  `reserved_item_update_ops` varchar(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reserve_item_r_reserve_idx` (`reserved_id`),
  KEY `reserved_item_r_item_idx` (`item_id`),
  KEY `reserved_item_r_uom_idx` (`uom_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `reserve`
--

DROP TABLE IF EXISTS `reserve`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reserve` (
  `id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `reserve_status` varchar(3) DEFAULT NULL,
  `reserve_date` date DEFAULT NULL,
  `reserve_till_date` date DEFAULT NULL,
  `reserve_by` varchar(10) DEFAULT NULL,
  `reserve_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reserve_r_warehouse_idx` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `delivered_item`
--

DROP TABLE IF EXISTS `delivered_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `delivered_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stock_delivery_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `warehouse_id` int(11) DEFAULT NULL,
  `item_uom` int(11) DEFAULT NULL,
  `item_qty` decimal(10,2) DEFAULT NULL,
  `delivered_item_updated_by` varchar(10) DEFAULT NULL,
  `delivered_item_updated_on` datetime DEFAULT NULL,
  `delivered_item_update_ops` varchar(3) DEFAULT NULL,
  `alt_item_uom` int(11) DEFAULT NULL,
  `alt_item_qty` decimal(10,2) DEFAULT NULL,
  `item_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `delivered_item_r_stock_delivery_idx` (`stock_delivery_id`),
  KEY `delivered_item_r_item_idx` (`item_id`),
  KEY `delivered_item_r_warehouse_idx` (`warehouse_id`),
  KEY `delivered_item_r_uom_idx` (`item_uom`)
) ENGINE=InnoDB AUTO_INCREMENT=5669 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `stock_delivery`
--

DROP TABLE IF EXISTS `stock_delivery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_delivery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `financial_year_id` int(11) DEFAULT NULL,
  `stock_delivery_status` varchar(3) NOT NULL,
  `sales_order_id` int(11) DEFAULT NULL,
  `delivery_truck_no` varchar(45) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `stock_delivery_updated_by` varchar(10) DEFAULT NULL,
  `stock_delivery_updated_on` datetime DEFAULT NULL,
  `stock_delivery_update_ops` varchar(3) DEFAULT NULL,
  `stock_delivery_remarks` varchar(100) DEFAULT NULL,
  `adjust_no` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_delivery_r_fin_year_idx` (`financial_year_id`),
  KEY `stock_delivery_r_sales_order_idx` (`sales_order_id`),
  KEY `stock_delivery_r_branch_idx` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3796 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_order`
--

DROP TABLE IF EXISTS `sales_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_order` (
  `id` int(11) NOT NULL,
  `financial_year_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `sales_order_no` varchar(20) DEFAULT NULL,
  `sales_order_status` varchar(3) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `sales_order_show_tax` char(1) DEFAULT 'n',
  `sales_order_transport_charge` decimal(10,0) DEFAULT NULL,
  `sales_order_discount_amt` varchar(45) DEFAULT NULL,
  `sales_order_net_total` decimal(10,0) DEFAULT NULL,
  `sales_order_net_balance` decimal(10,0) DEFAULT NULL,
  `sales_order_advance` decimal(10,2) DEFAULT NULL,
  `sales_order_due` decimal(10,2) DEFAULT NULL,
  `sales_order_updated_by` varchar(10) DEFAULT NULL,
  `sales_order_updated_on` datetime DEFAULT NULL,
  `sales_order_update_ops` varchar(3) DEFAULT NULL,
  `sales_order_remarks` varchar(100) DEFAULT NULL,
  `created_date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_order_r_fin_year_idx` (`financial_year_id`),
  KEY `sales_order_r_branch_idx` (`branch_id`),
  KEY `sales_order_r_customer_idx` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `recovery`
--

DROP TABLE IF EXISTS `recovery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recovery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `receipt_no` varchar(15) DEFAULT NULL,
  `status` varchar(3) NOT NULL,
  `payment_mode` varchar(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `selected_sales_order` text NOT NULL,
  `cr_id` int(11) DEFAULT NULL,
  `dr_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `advance_at_this_point` decimal(10,2) DEFAULT NULL,
  `remark` tinytext,
  `updated_on` datetime NOT NULL,
  `updated_by` varchar(13) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=598 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `distributed_item`
--

DROP TABLE IF EXISTS `distributed_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `distributed_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stock_distribution_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `def_uom` int(11) DEFAULT NULL,
  `def_qty` decimal(10,0) DEFAULT NULL,
  `alt_uom` int(11) DEFAULT NULL,
  `alt_qty` varchar(45) DEFAULT NULL,
  `distributed_item_updated_by` varchar(10) DEFAULT NULL,
  `distributed_item_updated_on` datetime DEFAULT NULL,
  `distributed_item_update_ops` varchar(3) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `distributed_item_r_item_idx` (`item_id`),
  KEY `distributed_item_r_uom_idx` (`def_uom`),
  KEY `stock_distribution_id` (`stock_distribution_id`),
  KEY `alt_uom` (`alt_uom`)
) ENGINE=InnoDB AUTO_INCREMENT=672 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `stock_distribution`
--

DROP TABLE IF EXISTS `stock_distribution`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_distribution` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `financial_year_id` int(11) DEFAULT NULL,
  `distribution_no` varchar(20) NOT NULL,
  `source_branch` int(11) DEFAULT NULL,
  `source_warehouse_id` int(11) DEFAULT NULL,
  `target_branch` int(11) DEFAULT NULL,
  `target_warehouse_id` int(11) DEFAULT NULL,
  `status` varchar(3) NOT NULL,
  `stock_distribution_updated_by` varchar(10) DEFAULT NULL,
  `stock_distribution_updated_on` datetime DEFAULT NULL,
  `stock_distribution_update_ops` varchar(3) DEFAULT NULL,
  `stock_distribution_reason` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_distribution_r_fin_year_idx` (`financial_year_id`),
  KEY `stock_distribution_r_warehouse_s_idx` (`source_warehouse_id`),
  KEY `stock_distribution_r_warehouse_t_idx` (`target_warehouse_id`),
  KEY `stock_distribution_r_branch_s_idx` (`source_branch`),
  KEY `stock_distribution_r_branch_t_idx` (`target_branch`)
) ENGINE=InnoDB AUTO_INCREMENT=529 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `expenditure`
--

DROP TABLE IF EXISTS `expenditure`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expenditure` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(3) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `expenditure_no` varchar(11) NOT NULL,
  `c_ledger_id` int(11) NOT NULL,
  `d_ledger_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `remark` text NOT NULL,
  `updated_by` varchar(10) NOT NULL,
  `updated_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_id` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2542 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2017-04-01 11:17:51
-- MySQL dump 10.16  Distrib 10.1.8-MariaDB, for Win32 (AMD64)
--
-- Host: localhost    Database: lis2016
-- ------------------------------------------------------
-- Server version	10.1.8-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `auth_assignment`
--

DROP TABLE IF EXISTS `auth_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auth_assignment` (
  `item_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `user_id` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`item_name`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_assignment`
--

LOCK TABLES `auth_assignment` WRITE;
/*!40000 ALTER TABLE `auth_assignment` DISABLE KEYS */;
INSERT INTO `auth_assignment` VALUES ('admin','1',1442035528),('admin','10',1453289184),('admin','12',1468316880),('admin','19',1452496595),('Distribution','11',1467806028),('Distribution','12',1467898982),('Distribution','13',1453386660),('Distribution','15',1461479645),('Distribution','16',1475640703),('Distribution','17',1490593383),('Distribution','18',1490593776),('Distribution','9',1453288907),('purchase','1',1452152388),('purchase','10',1467898940),('purchase','12',1467898972),('purchase','18',1490593779),('purchase/purchase-order/create','1',1452152385),('purchase/purchase-order/itemlist','1',1452152376),('Report','11',1470814233),('Report','17',1490593376),('Report','18',1490595622),('Report','9',1470814332),('Sales','10',1467898961),('Sales','11',1467806014),('Sales','12',1467898987),('Sales','13',1453386641),('Sales','14',1459238070),('Sales','15',1461479631),('Sales','16',1475640715),('Sales','17',1490593373),('Sales','18',1490593783),('Sales','9',1453288915),('sales/salesorder/create','1',1451976051),('setup','11',1470814239),('setup','12',1467899001),('setup','13',1453386654),('setup','14',1459238076),('setup','15',1461479634),('setup','16',1475640713),('setup','9',1458452980),('setup/branch/create','1',1451976051),('setup/branch/create','2',1444737737),('setup/branch/delete','1',1451976051),('setup/branch/index','1',1451976051),('setup/branch/update','1',1451976051),('setup/branch/update','2',1450852337),('setup/branch/view','1',1451976051),('setup/customer/create','1',1451976051),('setup/customer/delete','1',1451976051),('setup/customer/index','1',1451976051),('setup/customer/update','1',1451976051),('setup/customer/view','1',1451976051),('setup/customertype/create','1',1451976051),('setup/customertype/delete','1',1451976051),('setup/customertype/index','1',1451976051),('setup/customertype/update','1',1451976051),('setup/customertype/update','2',1450852345),('setup/customertype/view','1',1451976051),('setup/financialyear/create','1',1451976051),('setup/financialyear/delete','1',1451976051),('setup/financialyear/index','1',1451976051),('setup/financialyear/update','1',1451976051),('setup/financialyear/view','1',1451976051),('setup/item/create','1',1451976051),('setup/item/delete','1',1451976051),('setup/item/index','1',1451976051),('setup/item/update','1',1451976051),('setup/item/view','1',1451976051),('setup/itemtax/create','1',1451976051),('setup/itemtax/delete','1',1451976051),('setup/itemtax/index','1',1451976051),('setup/itemtax/update','1',1451976051),('setup/itemtax/view','1',1451976051),('setup/itemtype/create','1',1451976051),('setup/itemtype/delete','1',1451976051),('setup/itemtype/index','1',1451976052),('setup/itemtype/update','1',1451976052),('setup/itemtype/view','1',1451976052),('setup/itemuom/create','1',1451976052),('setup/itemuom/delete','1',1451976052),('setup/itemuom/index','1',1451976052),('setup/itemuom/update','1',1451976052),('setup/itemuom/view','1',1451976052),('setup/status/create','1',1451976052),('setup/status/delete','1',1451976052),('setup/status/index','1',1451976052),('setup/status/update','1',1451976052),('setup/status/view','1',1451976052),('setup/supplier/create','1',1451976052),('setup/supplier/delete','1',1451976052),('setup/supplier/index','1',1451976052),('setup/supplier/update','1',1451976052),('setup/supplier/view','1',1451976052),('setup/supplieritem/create','1',1451976052),('setup/supplieritem/delete','1',1451976052),('setup/supplieritem/index','1',1451976052),('setup/supplieritem/update','1',1451976052),('setup/supplieritem/view','1',1451976052),('setup/suppliertype/create','1',1451976052),('setup/suppliertype/delete','1',1451976052),('setup/suppliertype/index','1',1451976052),('setup/suppliertype/update','1',1451976052),('setup/suppliertype/view','1',1451976052),('setup/tax/create','1',1451976052),('setup/tax/delete','1',1451976052),('setup/tax/index','1',1451976052),('setup/tax/update','1',1451976052),('setup/tax/view','1',1451976052),('setup/uom/create','1',1451976052),('setup/uom/delete','1',1451976052),('setup/uom/index','1',1451976052),('setup/uom/update','1',1451976052),('setup/uom/view','1',1451976052),('setup/warehouse/create','1',1451976052),('setup/warehouse/delete','1',1451976052),('setup/warehouse/index','1',1451976052),('setup/warehouse/update','1',1451976052),('setup/warehouse/view','1',1451976052),('site/signup','1',1451976052),('stock Delivery','10',1467898954),('stock Delivery','11',1467806006),('stock Delivery','12',1467898979),('stock Delivery','13',1453386645),('stock Delivery','14',1459238082),('stock Delivery','15',1461479641),('stock Delivery','16',1490424066),('stock Delivery','17',1490593387),('stock Delivery','18',1490593788),('stock Delivery','19',1452496133),('stock Delivery','9',1453289009),('stock receipt','10',1467898954),('stock receipt','11',1467806009),('stock receipt','12',1467898979),('stock receipt','13',1453386649),('stock receipt','14',1459238080),('stock receipt','15',1461479643),('stock receipt','16',1475640882),('stock receipt','17',1490593389),('stock receipt','18',1490593790),('stock receipt','19',1452496136),('stock receipt','9',1458452983),('view for end','10',1467898954),('view for end','12',1467898979),('view for end','16',1475640722);
/*!40000 ALTER TABLE `auth_assignment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_item`
--

DROP TABLE IF EXISTS `auth_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auth_item` (
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `type` int(11) NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `rule_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL,
  `data` text COLLATE utf8_unicode_ci,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`name`),
  KEY `rule_name` (`rule_name`),
  KEY `idx-auth_item-type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_item`
--

LOCK TABLES `auth_item` WRITE;
/*!40000 ALTER TABLE `auth_item` DISABLE KEYS */;
INSERT INTO `auth_item` VALUES ('/*',2,NULL,NULL,NULL,1442575731,1442575731),('/reporting/default',2,NULL,NULL,NULL,1470813914,1470813914),('/reporting/default/*',2,NULL,NULL,NULL,1470813951,1470813951),('/tesRoute',2,NULL,NULL,NULL,1442564754,1442564754),('admin',1,NULL,NULL,NULL,1441882471,1450940770),('Distribution',1,'user will be able to manipulate the Distribution table',NULL,NULL,1452230451,1452230498),('distribution/stock-distribution/back',2,NULL,NULL,NULL,1452230952,1452230952),('distribution/stock-distribution/cancel',2,NULL,NULL,NULL,1452230974,1452230974),('distribution/stock-distribution/create',2,NULL,NULL,NULL,1452230990,1452230990),('distribution/stock-distribution/delete',2,NULL,NULL,NULL,1452231013,1452231013),('distribution/stock-distribution/index',2,'distribution',NULL,NULL,1452230906,1452230906),('distribution/stock-distribution/itemselect',2,NULL,NULL,NULL,1452231125,1452231125),('distribution/stock-distribution/uomalt',2,NULL,NULL,NULL,1452231164,1452231164),('distribution/stock-distribution/uomdef',2,NULL,NULL,NULL,1452231098,1452231098),('distribution/stock-distribution/view',2,NULL,NULL,NULL,1452230929,1452230929),('distribution/stock-distribution/warehouses',2,NULL,NULL,NULL,1452231078,1452231078),('distribution/stock-distribution/warehousesfind',2,NULL,NULL,NULL,1452231151,1452231151),('purchase',1,'this role allow to create and used purchase',NULL,NULL,1452151879,1452151879),('purchase/purchase-order/back',2,NULL,NULL,NULL,1452161472,1452161472),('purchase/purchase-order/backup',2,NULL,NULL,NULL,1453355367,1453355367),('purchase/purchase-order/cancel',2,NULL,NULL,NULL,1452161454,1452161454),('purchase/purchase-order/changeuom',2,NULL,NULL,NULL,1452161678,1452161678),('purchase/purchase-order/create',2,'create purchase order',NULL,NULL,1452151594,1452151594),('purchase/purchase-order/delete',2,NULL,NULL,NULL,1452161596,1452161596),('purchase/purchase-order/getitemdetail',2,NULL,NULL,NULL,1452152786,1452152786),('purchase/purchase-order/index',2,'purchase order index',NULL,NULL,1452151741,1452151741),('purchase/purchase-order/itemlist',2,'purchase',NULL,NULL,1452152288,1452152288),('purchase/purchase-order/payment',2,NULL,NULL,NULL,1452161390,1452161390),('purchase/purchase-order/submit',2,NULL,NULL,NULL,1452160996,1452160996),('purchase/purchase-order/uomlist',2,NULL,NULL,NULL,1452152931,1452152931),('purchase/purchase-order/update',2,NULL,NULL,NULL,1452161578,1452161578),('purchase/purchase-order/view',2,NULL,NULL,NULL,1452161650,1452161650),('purchase/purchase-order/view1',2,NULL,NULL,NULL,1452153784,1452153784),('purchase/purchase-order/view2',2,NULL,NULL,NULL,1452161771,1452161771),('purchase/purchase-order/viewNoInvoice',2,NULL,NULL,NULL,1452161825,1452161825),('purchase/purchase-order/viewpayment',2,NULL,NULL,NULL,1452161755,1452161755),('Report',1,'Access report',NULL,NULL,1470814047,1470814047),('reporting',2,'allow to access report',NULL,NULL,1470813863,1470813863),('reporting/default/*',2,NULL,NULL,NULL,1470813997,1470813997),('Sales',1,'Sales',NULL,NULL,1452498678,1459233161),('sales/salesorder/cancel',2,NULL,NULL,NULL,1453356897,1453356897),('sales/salesorder/Changeuom',2,NULL,NULL,NULL,1453357235,1453357235),('sales/salesorder/create',2,NULL,NULL,NULL,1450854699,1450854699),('sales/salesorder/customer',2,NULL,NULL,NULL,1453356656,1453356656),('sales/salesorder/delete',2,NULL,NULL,NULL,1453356938,1453356938),('sales/salesorder/get_salesprice_by_totalprice_itemtype',2,NULL,NULL,NULL,1453357198,1453357198),('sales/salesorder/get_salesprice_tax',2,NULL,NULL,NULL,1453357168,1453357168),('sales/salesorder/getitemdetail',2,NULL,NULL,NULL,1453357107,1453357107),('sales/salesorder/index',2,NULL,NULL,NULL,1452498776,1452498776),('sales/salesorder/print',2,NULL,NULL,NULL,1453356694,1453356694),('sales/salesorder/process',2,NULL,NULL,NULL,1453356731,1453356731),('sales/salesorder/reserve',2,NULL,NULL,NULL,1453357002,1453357002),('sales/salesorder/reservesales',2,NULL,NULL,NULL,1453356856,1453356856),('sales/salesorder/stock',2,NULL,NULL,NULL,1453356966,1453356966),('sales/salesorder/tax',2,NULL,NULL,NULL,1453357029,1453357029),('sales/salesorder/Uomlist',2,NULL,NULL,NULL,1453357271,1453357271),('sales/salesorder/update',2,NULL,NULL,NULL,1452498800,1452498800),('sales/salesorder/view',2,NULL,NULL,NULL,1453356096,1453356096),('setup',1,'user able to manipulate the setup',NULL,NULL,1452230630,1452230630),('setup/branch/create',2,'create branch',NULL,NULL,1441867005,1441867005),('setup/branch/delete',2,'delete branch',NULL,NULL,1441867005,1441867005),('setup/branch/index',2,'create a branch index',NULL,NULL,1441867005,1441867005),('setup/branch/update',2,'update branch',NULL,NULL,1441867005,1441867005),('setup/branch/view',2,'view branch',NULL,NULL,1441867005,1441867005),('setup/customer/create',2,'create customer',NULL,NULL,1441882101,1441882101),('setup/customer/delete',2,'delete customer',NULL,NULL,1441882101,1441882101),('setup/customer/index',2,'create a customer index',NULL,NULL,1441882101,1441882101),('setup/customer/update',2,'update customer',NULL,NULL,1441882101,1441882101),('setup/customer/view',2,'view customer',NULL,NULL,1441882101,1441882101),('setup/customertype/create',2,'create customertype',NULL,NULL,1442047260,1442047260),('setup/customertype/delete',2,'delete customertype',NULL,NULL,1442047260,1442047260),('setup/customertype/index',2,'create a customertype index',NULL,NULL,1442047260,1442047260),('setup/customertype/update',2,'update customertype',NULL,NULL,1442047260,1442047260),('setup/customertype/view',2,'view customertype',NULL,NULL,1442047260,1442047260),('setup/financialyear/create',2,'financial-year create',NULL,NULL,1443602440,1443602440),('setup/financialyear/delete',2,'financial-year delete',NULL,NULL,1443602476,1443602476),('setup/financialyear/index',2,'financial-year index',NULL,NULL,1443602368,1443602368),('setup/financialyear/update',2,'financial-year update',NULL,NULL,1443602579,1443602579),('setup/financialyear/view',2,'financial-year view',NULL,NULL,1443602629,1443602629),('setup/item/create',2,'create item',NULL,NULL,1442053644,1442053644),('setup/item/delete',2,'delete item',NULL,NULL,1442053644,1442053644),('setup/item/index',2,'create a item index',NULL,NULL,1442053644,1442053644),('setup/item/update',2,'update item',NULL,NULL,1442053644,1442053644),('setup/item/view',2,'view item',NULL,NULL,1442053644,1442053644),('setup/itemtax/create',2,'create itemtax',NULL,NULL,1443599679,1443599679),('setup/itemtax/delete',2,'delete itemtax',NULL,NULL,1443599837,1443599837),('setup/itemtax/index',2,NULL,NULL,NULL,1443599574,1443599574),('setup/itemtax/update',2,'update itemtax',NULL,NULL,1443599720,1443599720),('setup/itemtax/view',2,'view itemtax',NULL,NULL,1443599754,1443599754),('setup/itemtype/create',2,'create itemtype',NULL,NULL,1442054260,1442054260),('setup/itemtype/delete',2,'delete itemtype',NULL,NULL,1442054260,1442054260),('setup/itemtype/index',2,'create a itemtype index',NULL,NULL,1442054260,1442054260),('setup/itemtype/update',2,'update itemtype',NULL,NULL,1442054260,1442054260),('setup/itemtype/view',2,'view itemtype',NULL,NULL,1442054260,1442054260),('setup/itemuom/create',2,'Create Item Uom',NULL,NULL,1443691834,1443691834),('setup/itemuom/delete',2,'Delete Item Uom',NULL,NULL,1443691928,1443691928),('setup/itemuom/index',2,'Index Item Uom',NULL,NULL,1443691894,1443691894),('setup/itemuom/update',2,'Update Item Uom',NULL,NULL,1443692028,1443692028),('setup/itemuom/view',2,'View Item Uom',NULL,NULL,1443691991,1443691991),('setup/status/create',2,'create status',NULL,NULL,1442054410,1442054410),('setup/status/delete',2,'delete status',NULL,NULL,1442054410,1442054410),('setup/status/index',2,'create a status index',NULL,NULL,1442054410,1442054410),('setup/status/update',2,'update status',NULL,NULL,1442054410,1442054410),('setup/status/view',2,'view status',NULL,NULL,1442054410,1442054410),('setup/supplier/create',2,'create supplier',NULL,NULL,1442054679,1442054679),('setup/supplier/delete',2,'delete supplier',NULL,NULL,1442054679,1442054679),('setup/supplier/index',2,'create a supplier index',NULL,NULL,1442054679,1442054679),('setup/supplier/update',2,'update supplier',NULL,NULL,1442054679,1442054679),('setup/supplier/view',2,'view supplier',NULL,NULL,1442054679,1442054679),('setup/supplieritem/create',2,'Supplier Item Create',NULL,NULL,1443696348,1443696348),('setup/supplieritem/delete',2,'Supplier Item Delete',NULL,NULL,1443696381,1443696381),('setup/supplieritem/index',2,'Supplier Item Index',NULL,NULL,1443696417,1443696417),('setup/supplieritem/update',2,'Supplier Item Update',NULL,NULL,1443696517,1443696517),('setup/supplieritem/view',2,'Supplier Item View',NULL,NULL,1443696470,1443696470),('setup/suppliertype/create',2,'create suppliertype',NULL,NULL,1442054823,1442054823),('setup/suppliertype/delete',2,'delete suppliertype',NULL,NULL,1442054823,1442054823),('setup/suppliertype/index',2,'create a suppliertype index',NULL,NULL,1442054823,1442054823),('setup/suppliertype/update',2,'update suppliertype',NULL,NULL,1442054823,1442054823),('setup/suppliertype/view',2,'view suppliertype',NULL,NULL,1442054823,1442054823),('setup/tax/create',2,'create tax',NULL,NULL,1442054923,1442054923),('setup/tax/delete',2,'delete tax',NULL,NULL,1442054923,1442054923),('setup/tax/index',2,'create a tax index',NULL,NULL,1442054923,1442054923),('setup/tax/update',2,'update tax',NULL,NULL,1442054923,1442054923),('setup/tax/view',2,'view tax',NULL,NULL,1442054923,1442054923),('setup/uom/create',2,'create uom',NULL,NULL,1442055063,1442055063),('setup/uom/delete',2,'delete uom',NULL,NULL,1442055063,1442055063),('setup/uom/index',2,'create a uom index',NULL,NULL,1442055063,1442055063),('setup/uom/update',2,'update uom',NULL,NULL,1442055063,1442055063),('setup/uom/view',2,'view uom',NULL,NULL,1442055063,1442055063),('setup/warehouse/create',2,'create warehouse',NULL,NULL,1442055230,1442055230),('setup/warehouse/delete',2,'delete warehouse',NULL,NULL,1442055230,1442055230),('setup/warehouse/index',2,'create a warehouse index',NULL,NULL,1442055230,1442055230),('setup/warehouse/update',2,'update warehouse',NULL,NULL,1442055230,1442055230),('setup/warehouse/view',2,'view warehouse',NULL,NULL,1442055230,1442055230),('site/signup',2,'Sign Up ',NULL,NULL,1444129147,1444129147),('stock Delivery',1,'user will able to manipulate the Stock Delivery',NULL,NULL,1452232430,1452232430),('stock receipt',1,'user are allow to manipulate stock receipt',NULL,NULL,1452155359,1452155359),('stock/stock-receipt/*',2,'stock receipt',NULL,NULL,1452161160,1452161160),('stock/stock-receipt/back',2,NULL,NULL,NULL,1452162742,1452162742),('stock/stock-receipt/cancelation',2,NULL,NULL,NULL,1452162762,1452162762),('stock/stock-receipt/cancelationmanual',2,NULL,NULL,NULL,1452162780,1452162780),('stock/stock-receipt/create',2,NULL,NULL,NULL,1452162607,1452162607),('stock/stock-receipt/delete',2,NULL,NULL,NULL,1452162626,1452162626),('stock/stock-receipt/index',2,'stock receipt',NULL,NULL,1452162443,1452162443),('stock/stock-receipt/index_orderd',2,NULL,NULL,NULL,1452162548,1452162548),('stock/stock-receipt/itemlist',2,NULL,NULL,NULL,1452162638,1452162638),('stock/stock-receipt/manual',2,NULL,NULL,NULL,1452162749,1452162749),('stock/stock-receipt/selectbranch',2,NULL,NULL,NULL,1452163422,1452163422),('stock/stock-receipt/view',2,NULL,NULL,NULL,1452162552,1452162552),('stock/stock-receipt/viewmanual',2,NULL,NULL,NULL,1452162568,1452162568),('stock/stock-receipt/viewpurchaseorder',2,NULL,NULL,NULL,1452162589,1452162589),('stockDelivery/stock-delivery/back',2,NULL,NULL,NULL,1452232265,1452232265),('stockDelivery/stock-delivery/cancel',2,NULL,NULL,NULL,1452232279,1452232279),('stockDelivery/stock-delivery/create',2,NULL,NULL,NULL,1452232166,1452232166),('stockDelivery/stock-delivery/delete',2,NULL,NULL,NULL,1452232190,1452232190),('stockDelivery/stock-delivery/index',2,'Stock Delivery',NULL,NULL,1452232070,1452232070),('stockDelivery/stock-delivery/index_deliver',2,NULL,NULL,NULL,1452232107,1452232107),('stockDelivery/stock-delivery/itemlist',2,NULL,NULL,NULL,1452232251,1452232251),('stockDelivery/stock-delivery/storeqty',2,NULL,NULL,NULL,1467796782,1467796782),('stockDelivery/stock-delivery/view',2,NULL,NULL,NULL,1452232121,1452232121),('stockDelivery/stock-delivery/viewsalesorder',2,NULL,NULL,NULL,1452232144,1452232144),('stockManual/stock-receipt/back',2,NULL,NULL,NULL,1452230277,1452230277),('stockManual/stock-receipt/create',2,NULL,NULL,NULL,1452163297,1452163297),('stockManual/stock-receipt/itemlist',2,NULL,NULL,NULL,1452163756,1452163756),('stockManual/stock-receipt/itemselect',2,NULL,NULL,NULL,1452164215,1452164215),('stockManual/stock-receipt/selectbranch',2,NULL,NULL,NULL,1452163621,1452163621),('stockManual/stock-receipt/uom',2,NULL,NULL,NULL,1452229976,1452229976),('stockManual/stock-receipt/uomalt',2,NULL,NULL,NULL,1452230015,1452230015),('stockManual/stock-receipt/uomdef',2,NULL,NULL,NULL,1452164371,1452164371),('stockManual/stock-receipt/view',2,NULL,NULL,NULL,1452230163,1452230163),('view for end',1,'should be assign to every user except admin as it will provide view only.... it should be used when the fiscal year is end or user which need only view',NULL,NULL,1467728846,1467728971);
/*!40000 ALTER TABLE `auth_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_item_child`
--

DROP TABLE IF EXISTS `auth_item_child`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auth_item_child` (
  `parent` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `child` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`parent`,`child`),
  KEY `child` (`child`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_item_child`
--

LOCK TABLES `auth_item_child` WRITE;
/*!40000 ALTER TABLE `auth_item_child` DISABLE KEYS */;
INSERT INTO `auth_item_child` VALUES ('admin','Distribution'),('admin','purchase'),('admin','purchase/purchase-order/backup'),('admin','Sales'),('admin','sales/salesorder/create'),('admin','setup'),('admin','setup/branch/create'),('admin','setup/branch/delete'),('admin','setup/branch/index'),('admin','setup/branch/update'),('admin','setup/branch/view'),('admin','setup/customer/create'),('admin','setup/customer/delete'),('admin','setup/customer/index'),('admin','setup/customer/update'),('admin','setup/customer/view'),('admin','setup/customertype/create'),('admin','setup/customertype/delete'),('admin','setup/customertype/index'),('admin','setup/customertype/update'),('admin','setup/customertype/view'),('admin','setup/financialyear/create'),('admin','setup/financialyear/delete'),('admin','setup/financialyear/index'),('admin','setup/financialyear/update'),('admin','setup/financialyear/view'),('admin','setup/item/create'),('admin','setup/item/delete'),('admin','setup/item/index'),('admin','setup/item/update'),('admin','setup/item/view'),('admin','setup/itemtax/create'),('admin','setup/itemtax/delete'),('admin','setup/itemtax/index'),('admin','setup/itemtax/update'),('admin','setup/itemtax/view'),('admin','setup/itemtype/create'),('admin','setup/itemtype/delete'),('admin','setup/itemtype/index'),('admin','setup/itemtype/update'),('admin','setup/itemtype/view'),('admin','setup/itemuom/create'),('admin','setup/itemuom/delete'),('admin','setup/itemuom/index'),('admin','setup/itemuom/update'),('admin','setup/itemuom/view'),('admin','setup/status/create'),('admin','setup/status/delete'),('admin','setup/status/index'),('admin','setup/status/update'),('admin','setup/status/view'),('admin','setup/supplier/create'),('admin','setup/supplier/delete'),('admin','setup/supplier/index'),('admin','setup/supplier/update'),('admin','setup/supplier/view'),('admin','setup/supplieritem/create'),('admin','setup/supplieritem/delete'),('admin','setup/supplieritem/index'),('admin','setup/supplieritem/update'),('admin','setup/supplieritem/view'),('admin','setup/suppliertype/create'),('admin','setup/suppliertype/delete'),('admin','setup/suppliertype/index'),('admin','setup/suppliertype/update'),('admin','setup/suppliertype/view'),('admin','setup/tax/create'),('admin','setup/tax/delete'),('admin','setup/tax/index'),('admin','setup/tax/update'),('admin','setup/tax/view'),('admin','setup/uom/create'),('admin','setup/uom/delete'),('admin','setup/uom/index'),('admin','setup/uom/update'),('admin','setup/uom/view'),('admin','setup/warehouse/create'),('admin','setup/warehouse/delete'),('admin','setup/warehouse/index'),('admin','setup/warehouse/update'),('admin','setup/warehouse/view'),('admin','site/signup'),('admin','stock Delivery'),('admin','stock receipt'),('Distribution','distribution/stock-distribution/back'),('Distribution','distribution/stock-distribution/cancel'),('Distribution','distribution/stock-distribution/create'),('Distribution','distribution/stock-distribution/delete'),('Distribution','distribution/stock-distribution/index'),('Distribution','distribution/stock-distribution/itemselect'),('Distribution','distribution/stock-distribution/uomalt'),('Distribution','distribution/stock-distribution/uomdef'),('Distribution','distribution/stock-distribution/view'),('Distribution','distribution/stock-distribution/warehouses'),('Distribution','distribution/stock-distribution/warehousesfind'),('purchase','purchase/purchase-order/back'),('purchase','purchase/purchase-order/cancel'),('purchase','purchase/purchase-order/changeuom'),('purchase','purchase/purchase-order/create'),('purchase','purchase/purchase-order/delete'),('purchase','purchase/purchase-order/getitemdetail'),('purchase','purchase/purchase-order/index'),('purchase','purchase/purchase-order/itemlist'),('purchase','purchase/purchase-order/payment'),('purchase','purchase/purchase-order/submit'),('purchase','purchase/purchase-order/uomlist'),('purchase','purchase/purchase-order/update'),('purchase','purchase/purchase-order/view'),('purchase','purchase/purchase-order/view1'),('purchase','purchase/purchase-order/view2'),('Report','reporting/default/*'),('reporting/default/*','/reporting/default/*'),('setup','setup/branch/create'),('setup','setup/branch/delete'),('setup','setup/branch/index'),('setup','setup/branch/update'),('setup','setup/branch/view'),('setup','setup/customer/create'),('setup','setup/customer/delete'),('setup','setup/customer/index'),('setup','setup/customer/update'),('setup','setup/customer/view'),('setup','setup/customertype/create'),('setup','setup/customertype/delete'),('setup','setup/customertype/index'),('setup','setup/customertype/update'),('setup','setup/customertype/view'),('setup','setup/financialyear/create'),('setup','setup/financialyear/delete'),('setup','setup/financialyear/index'),('setup','setup/financialyear/update'),('setup','setup/financialyear/view'),('setup','setup/item/create'),('setup','setup/item/delete'),('setup','setup/item/index'),('setup','setup/item/update'),('setup','setup/item/view'),('setup','setup/itemtax/create'),('setup','setup/itemtax/delete'),('setup','setup/itemtax/index'),('setup','setup/itemtax/update'),('setup','setup/itemtax/view'),('setup','setup/itemtype/create'),('setup','setup/itemtype/delete'),('setup','setup/itemtype/index'),('setup','setup/itemtype/update'),('setup','setup/itemtype/view'),('setup','setup/itemuom/create'),('setup','setup/itemuom/delete'),('setup','setup/itemuom/index'),('setup','setup/itemuom/update'),('setup','setup/itemuom/view'),('setup','setup/status/create'),('setup','setup/status/delete'),('setup','setup/status/index'),('setup','setup/status/update'),('setup','setup/status/view'),('setup','setup/supplier/create'),('setup','setup/supplier/delete'),('setup','setup/supplier/index'),('setup','setup/supplier/update'),('setup','setup/supplier/view'),('setup','setup/supplieritem/create'),('setup','setup/supplieritem/delete'),('setup','setup/supplieritem/index'),('setup','setup/supplieritem/update'),('setup','setup/supplieritem/view'),('setup','setup/suppliertype/create'),('setup','setup/suppliertype/delete'),('setup','setup/suppliertype/index'),('setup','setup/suppliertype/update'),('setup','setup/suppliertype/view'),('setup','setup/tax/create'),('setup','setup/tax/delete'),('setup','setup/tax/index'),('setup','setup/tax/update'),('setup','setup/tax/view'),('setup','setup/uom/create'),('setup','setup/uom/delete'),('setup','setup/uom/index'),('setup','setup/uom/update'),('setup','setup/uom/view'),('setup','setup/warehouse/create'),('setup','setup/warehouse/delete'),('setup','setup/warehouse/index'),('setup','setup/warehouse/update'),('setup','setup/warehouse/view'),('setup','site/signup'),('stock Delivery','stockDelivery/stock-delivery/back'),('stock Delivery','stockDelivery/stock-delivery/cancel'),('stock Delivery','stockDelivery/stock-delivery/create'),('stock Delivery','stockDelivery/stock-delivery/delete'),('stock Delivery','stockDelivery/stock-delivery/index'),('stock Delivery','stockDelivery/stock-delivery/index_deliver'),('stock Delivery','stockDelivery/stock-delivery/itemlist'),('stock Delivery','stockDelivery/stock-delivery/storeqty'),('stock Delivery','stockDelivery/stock-delivery/view'),('stock Delivery','stockDelivery/stock-delivery/viewsalesorder'),('stock receipt','stock/stock-receipt/*'),('stock receipt','stock/stock-receipt/back'),('stock receipt','stock/stock-receipt/cancelation'),('stock receipt','stock/stock-receipt/cancelationmanual'),('stock receipt','stock/stock-receipt/create'),('stock receipt','stock/stock-receipt/delete'),('stock receipt','stock/stock-receipt/index'),('stock receipt','stock/stock-receipt/index_orderd'),('stock receipt','stock/stock-receipt/itemlist'),('stock receipt','stock/stock-receipt/manual'),('stock receipt','stock/stock-receipt/selectbranch'),('stock receipt','stock/stock-receipt/view'),('stock receipt','stock/stock-receipt/viewmanual'),('stock receipt','stock/stock-receipt/viewpurchaseorder'),('stock receipt','stockManual/stock-receipt/back'),('stock receipt','stockManual/stock-receipt/create'),('stock receipt','stockManual/stock-receipt/itemlist'),('stock receipt','stockManual/stock-receipt/itemselect'),('stock receipt','stockManual/stock-receipt/selectbranch'),('stock receipt','stockManual/stock-receipt/uomalt'),('stock receipt','stockManual/stock-receipt/uomdef'),('stock receipt','stockManual/stock-receipt/view'),('view for end','distribution/stock-distribution/index'),('view for end','distribution/stock-distribution/view'),('view for end','purchase/purchase-order/index'),('view for end','purchase/purchase-order/view'),('view for end','purchase/purchase-order/view1'),('view for end','purchase/purchase-order/view2'),('view for end','purchase/purchase-order/viewNoInvoice'),('view for end','purchase/purchase-order/viewpayment'),('view for end','sales/salesorder/index'),('view for end','sales/salesorder/view'),('view for end','setup/branch/index'),('view for end','setup/branch/view'),('view for end','setup/customer/index'),('view for end','setup/customer/view'),('view for end','setup/customertype/index'),('view for end','setup/customertype/view'),('view for end','setup/financialyear/index'),('view for end','setup/financialyear/view'),('view for end','setup/item/index'),('view for end','setup/item/view'),('view for end','setup/itemtax/index'),('view for end','setup/itemtax/view'),('view for end','setup/itemtype/index'),('view for end','setup/itemtype/view'),('view for end','setup/itemuom/index'),('view for end','setup/itemuom/view'),('view for end','setup/status/index'),('view for end','setup/status/view'),('view for end','setup/supplier/index'),('view for end','setup/supplier/view'),('view for end','setup/supplieritem/index'),('view for end','setup/supplieritem/view'),('view for end','setup/suppliertype/index'),('view for end','setup/suppliertype/view'),('view for end','setup/tax/index'),('view for end','setup/tax/view'),('view for end','setup/uom/index'),('view for end','setup/uom/view'),('view for end','setup/warehouse/index'),('view for end','setup/warehouse/view'),('view for end','stock/stock-receipt/index'),('view for end','stock/stock-receipt/index_orderd'),('view for end','stock/stock-receipt/view'),('view for end','stock/stock-receipt/viewmanual'),('view for end','stock/stock-receipt/viewpurchaseorder'),('view for end','stockDelivery/stock-delivery/index'),('view for end','stockDelivery/stock-delivery/index_deliver'),('view for end','stockDelivery/stock-delivery/view'),('view for end','stockDelivery/stock-delivery/viewsalesorder'),('view for end','stockManual/stock-receipt/view');
/*!40000 ALTER TABLE `auth_item_child` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_rule`
--

DROP TABLE IF EXISTS `auth_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auth_rule` (
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `data` text COLLATE utf8_unicode_ci,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_rule`
--

LOCK TABLES `auth_rule` WRITE;
/*!40000 ALTER TABLE `auth_rule` DISABLE KEYS */;
INSERT INTO `auth_rule` VALUES ('isUser','O:30:\"app\\modules\\auth\\rbac\\UserRule\":3:{s:4:\"name\";s:6:\"isUser\";s:9:\"createdAt\";i:1442563150;s:9:\"updatedAt\";i:1442563150;}',1442563150,1442563150);
/*!40000 ALTER TABLE `auth_rule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch`
--

DROP TABLE IF EXISTS `branch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_code` varchar(10) DEFAULT NULL,
  `branch_active_status` char(1) DEFAULT NULL,
  `branch_name` varchar(20) DEFAULT NULL,
  `branch_address` varchar(45) DEFAULT NULL,
  `branch_contact` varchar(45) DEFAULT NULL,
  `branch_updated_by` varchar(10) DEFAULT NULL,
  `branch_updated_on` datetime DEFAULT NULL,
  `branch_update_ops` varchar(3) DEFAULT NULL,
  `branch_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch`
--

LOCK TABLES `branch` WRITE;
/*!40000 ALTER TABLE `branch` DISABLE KEYS */;
INSERT INTO `branch` VALUES (1,'KHU','y','Khurai','Khurai','9876543210','1','2015-12-24 09:12:33','CRT','Khurai'),(2,'SAN','y','Sangakpham','Chingmeirong, Sangakpham Branch NH39.','','admin','2016-01-21 12:01:34','UPD',''),(3,'CH01','y','Chingmeirong','','','1','2016-01-19 09:01:33','CRT','');
/*!40000 ALTER TABLE `branch` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `counter`
--

DROP TABLE IF EXISTS `counter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `counter` (
  `table_name` varchar(20) NOT NULL,
  `value` varchar(15) NOT NULL,
  PRIMARY KEY (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `counter`
--

LOCK TABLES `counter` WRITE;
/*!40000 ALTER TABLE `counter` DISABLE KEYS */;
INSERT INTO `counter` VALUES ('reserve','2'),('reserved_item','2'),('sales_invoice','3821'),('sales_item','9739'),('sales_item_tax','0'),('sales_order','3821'),('sales_payment','5215'),('sales_return','1'),('sales_return_item','1');
/*!40000 ALTER TABLE `counter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `counter_dailly`
--

DROP TABLE IF EXISTS `counter_dailly`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `counter_dailly` (
  `field_name` varchar(50) NOT NULL,
  `day` date NOT NULL,
  `value` int(15) NOT NULL,
  PRIMARY KEY (`field_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `counter_dailly`
--

LOCK TABLES `counter_dailly` WRITE;
/*!40000 ALTER TABLE `counter_dailly` DISABLE KEYS */;
INSERT INTO `counter_dailly` VALUES ('Adjust_no','0000-00-00',0),('distribution_no','2017-03-31',3),('expenditure_no','2017-03-31',1),('purchase_order_no','2017-03-31',1),('recovery_no','2017-03-31',3),('sales_order_no','2016-01-21',0),('sales_order_no_KHU','2017-03-31',5),('sales_order_no_SAN','2017-03-31',6),('stock_receipt_no','2017-03-31',1),('Stock_receipt_no_adj','2017-03-31',1);
/*!40000 ALTER TABLE `counter_dailly` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `counter_update`
--

DROP TABLE IF EXISTS `counter_update`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `counter_update` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `field_name` varchar(40) NOT NULL,
  `id_name` varchar(40) NOT NULL,
  `value` int(2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `counter_update`
--

LOCK TABLES `counter_update` WRITE;
/*!40000 ALTER TABLE `counter_update` DISABLE KEYS */;
INSERT INTO `counter_update` VALUES (1,'sales_order_no','SOR2201162',0);
/*!40000 ALTER TABLE `counter_update` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_no` varchar(10) DEFAULT NULL,
  `customer_active_status` char(1) DEFAULT NULL,
  `customer_type_id` int(11) DEFAULT NULL,
  `customer_name` varchar(45) DEFAULT NULL,
  `customer_address` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(45) DEFAULT NULL,
  `customer_updated_by` varchar(10) DEFAULT NULL,
  `customer_updated_on` datetime DEFAULT NULL,
  `customer_update_ops` varchar(3) DEFAULT NULL,
  `customer_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_r_customer_type_idx` (`customer_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=995 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer`
--

LOCK TABLES `customer` WRITE;
/*!40000 ALTER TABLE `customer` DISABLE KEYS */;
INSERT INTO `customer` VALUES (1,'1234','y',1,'Walk In','KHURAI & Sangakpham Bazar','','Rajeev','2016-08-03 12:08:41','UPD',''),(2,'Nandini123','y',1,'Eteima Nandini','imphal','','1','2016-01-22 08:01:09','CRT',''),(3,'Khu12','y',1,'Ka.Manoranjan','khurai','','10','2016-01-21 11:01:53','CRT',''),(4,'KHU1','y',3,'DR.GOLMEI','KAKHULONG BAZAR','+91','ranjit','2016-04-14 07:04:46','UPD',''),(5,'KHU2','y',1,'Horizon Hospital & Research Institute','Khurai Soibam Leikai, Ayang Pali Road, Porompat','91','Rajeev','2016-03-30 15:03:07','UPD',''),(6,'KHU3','y',2,'KA.BASANTA','POROMPAT','','10','2016-01-21 14:01:45','CRT',''),(7,'KHU4','y',3,'KA.INAO','KHURAI','','10','2016-01-21 14:01:25','CRT',''),(8,'KHU5','n',3,'KA RAMKUMAR(WORKSHOP)','KHURAI','','1','2016-01-21 14:01:43','CRT',''),(9,'9612364922','y',3,'Dr Khashim','Nagaram Imphal','9612364922','1','2016-01-21 08:01:50','CRT',''),(10,'Sang 1','y',3,'SI RAJIV','MANTRIPUKHRI','9856024545','Daboi','2016-04-24 12:04:42','UPD',''),(11,'Sang 2','y',3,'Th.Thanin','Sang','','10','2016-01-21 04:01:49','CRT',''),(12,'Sang 3','y',1,'KA DIJU','LAIPHAM KHUNOU','8731871971','Daboi','2016-06-05 10:06:05','UPD',''),(13,'KHU 6','y',3,'KAMANG PRIMARY SCHOOL','S','','10','2016-01-21 04:01:23','CRT',''),(14,'KHU 7','y',3,'NE.MUKTA','KHURAI','','Daboi','2016-08-24 13:08:20','UPD',''),(15,'KHU 8','y',3,'R.K.ACHAUSANA','KHURAI CHAITHABI LEIRAK','+91 8118936566','ranjit','2016-11-18 18:11:57','UPD','C/O ADMIN'),(16,'kHU 9','y',3,'R.K SANAYAIMA','LANGIL','','10','2016-01-21 05:01:38','CRT',''),(17,'KHU 10','y',3,'SIR LIEN GANGTE','NEW CHECKON','','10','2016-01-21 05:01:02','CRT',''),(18,'KHU 11','y',3,'SIR RAICHANDRA','KHURAI','+91 9862838286','ranjit','2016-04-14 09:04:37','UPD',''),(19,'KHU 12','y',1,'TAMO OKENJIT','THANGMEIBAND','','admin','2016-01-22 14:01:46','UPD',''),(20,'KHU 13','y',1,'TAMO OKENJIT(LAMLAI)','IRABOT PARK,LAMLAI','','10','2016-01-21 05:01:11','CRT',''),(21,'KHU 14','y',1,'TAMO NIRMAL','PISHUM THONG','','10','2016-01-21 05:01:24','CRT',''),(22,'KHU 15','y',1,'GURU C/O MAMMA SHUBASH','KHURAI','','10','2016-01-21 05:01:21','CRT',''),(23,'KHU 16','y',3,'TAMO NIRANJAN','KHUMAN LAMPAK','','10','2016-01-21 05:01:57','CRT',''),(24,'KHU 17','y',3,'KA LOKEN','KHURAI','','10','2016-01-21 05:01:00','CRT',''),(26,'KHU 18','y',3,'TAMO ALLAHUDDIN','HAPTTA','','10','2016-01-21 05:01:57','CRT',''),(27,'KHU 19','y',3,'VICTOR C/O RATAN LAMLONG','LAMLONG','','10','2016-01-21 05:01:28','CRT',''),(28,'KHU 20','y',3,'TAMO BIRJIT','KAKWA ','','suraj','2016-06-04 11:06:46','UPD',''),(29,'KHU 21','y',3,'DA LALBOI HAOKIP','MANTRIPUKHRI','+91 9402980083','suraj','2016-09-20 14:09:16','UPD',''),(30,'KHU 22','y',3,'EBAI BINOD','KHURAI','','10','2016-01-21 10:01:13','CRT',''),(31,'KHU 23','y',3,'DIAMOND','SANGAIPROU','','10','2016-01-21 11:01:48','CRT',''),(32,'KHU 24','y',3,'TWINKLE STAR ACADEMY','KHONGBA HUIREM LEIKAI','','10','2016-01-21 11:01:04','CRT',''),(33,'KHU 25','y',3,'RUPACHAN','PISHUM THONG','','admin','2016-08-08 18:08:15','UPD',''),(34,'KHU 26','y',3,'OJA UMAKANTA','SINGJAMEI','','Rajeev','2016-07-13 10:07:35','UPD',''),(35,'KHU 27','y',3,'AUNTY CHONGBOI','LANGOL SPORTS VILLAGE','','10','2016-01-21 11:01:09','CRT',''),(36,'KHU 28','y',3,'P.CHONGLOI','NEAR KBC CHURCH,LANGOL SPORTS VILLAGE','8413874386','Rajeev','2016-06-22 15:06:31','UPD',''),(37,'KHU 29','y',4,'ANAND','RIMS ROAD','+91 8575854941','suraj','2016-10-06 13:10:08','UPD','C/O DINA'),(38,'KHU 30','y',3,'IBOHANBI C/O OJA UMAKANTA','SINGJAMEI','','10','2016-01-21 11:01:11','CRT',''),(39,'KHU 31','y',3,'NEERAJ SHARMA','THANGMEIBAND','9862189428','ronal','2016-08-26 11:08:43','UPD',''),(40,'KHU 32','y',3,'TAMO BENERJI','KHURAI','','10','2016-01-21 12:01:55','CRT',''),(41,'SANG 4','y',3,'ANAND LABOUR','Sang','','10','2016-01-21 12:01:51','CRT',''),(42,'SANG 5','y',3,'ANGAM','Sang','','10','2016-01-21 12:01:49','CRT',''),(43,'SANG 6','y',3,'BOCHA C/O NINGTHI FAST FOOD','SANGAKPHAM','','10','2016-01-21 12:01:38','CRT',''),(44,'SANG 7','y',3,'BOI SAWOMBUNG C/O VIKRAM STAFF','SAWOMBUNG','','10','2016-01-21 12:01:56','CRT',''),(45,'SANG 8','y',3,'DA NILKANTA','SANGAKPHAM','','10','2016-01-21 12:01:43','CRT',''),(46,'SANG 9','y',3,'DA SANJIT','SANGAKPHAM','','10','2016-01-21 12:01:38','CRT',''),(47,'SANG 10','y',3,'DA SUR','SANGAKPHAM','','10','2016-01-21 12:01:32','CRT',''),(48,'SANG 11','y',3,'DEVJIT C/O BOI','KHURAI','','10','2016-01-21 06:01:46','CRT',''),(49,'KHU 33','y',3,'BACHAU','KHURAI','','10','2016-01-21 09:01:48','CRT',''),(50,'KHU 34','y',3,'SARAR','KHURAI','','10','2016-01-21 09:01:26','CRT',''),(51,'KHU 35','y',3,'KA SINGAJIT','THANGMEIBAND','','admin','2016-06-06 20:06:23','UPD',''),(52,'KHU 36','y',3,'DAVID C/O BIKRAM STAFF','KONGPAL','','10','2016-01-21 09:01:37','CRT',''),(53,'KHU 37','y',3,'UMABATI','KHURAI','','10','2016-01-21 09:01:56','CRT',''),(54,'SANG 12','y',3,'DIJEN','HEINGANG','','10','2016-01-22 06:01:00','CRT',''),(55,'SANG 13','y',3,'H.GOJEN','SANGAKPHAM','','10','2016-01-22 06:01:55','CRT',''),(56,'SANG 14','y',3,'INAOBA ','HEINGANG','','10','2016-01-22 06:01:49','CRT',''),(57,'SANG 15','y',3,'INGOCHOUBA SISTER','SANGAKPHAM','','10','2016-01-22 06:01:22','CRT',''),(58,'SANG 16','y',3,'MAMMA RUPA C/O BOI','SANGAKPHAM','','10','2016-01-22 06:01:29','CRT',''),(59,'SANG 17','y',3,'JACKYKANTA','LUWANGSABAM','','Daboi','2016-04-24 12:04:02','UPD',''),(60,'SANG 18','y',3,'HEMBA EK SCHOOL','HEINGANG','9856605042','Daboi','2016-04-24 12:04:29','UPD',''),(61,'SANG 19','y',3,'OJA OJIT DRIVER','ACHANBIGEI','8414921372','Daboi','2016-04-24 12:04:58','UPD',''),(62,'SANG 20','y',3,'RANJIT','HEINGANG','9615378113','Daboi','2016-04-24 12:04:10','UPD',''),(64,'SANG 22','y',3,'SIR MANGBOI','DEWLALAND','9856176703','Daboi','2016-04-24 12:04:47','UPD',''),(65,'SANG 23','y',NULL,'TH THANEN','SAGOLBAND','8415921164','9','2016-01-21 13:01:44','CRT',''),(66,'SANG 24','y',3,'UNCLE ASHOK','PAOMEI COLONY','9612465468','Daboi','2016-04-24 12:04:41','UPD',''),(67,'SANG 25','y',1,'MARIA  MONTESSORI','KOIRENGEI','8974860532','Daboi','2016-04-24 12:04:56','UPD',''),(68,'SANG 26','y',1,'N. JOYKUMAR','SINGJAMEI','8974150418','Daboi','2016-04-24 12:04:52','UPD',''),(69,'SANG 27','y',3,'S.I SAVIR','HAPTA','8414835562','Daboi','2016-04-24 12:04:08','UPD',''),(70,'SANG 28','y',3,'W. SURAJ','LAIPHAM KHUNOU','8974026535','Daboi','2016-04-24 12:04:23','UPD',''),(71,'SANG 29','y',3,'Y. JOHNSON','ACHANBIGEI','7085140022','Daboi','2016-04-24 12:04:39','UPD',''),(72,'SANG 30','y',3,'SANASAM IBOMCHA','MATAI LUWANGSABAM','','Daboi','2016-04-24 12:04:52','UPD',''),(73,'SANG 31','y',3,'SANDY','KHONGMAN','','Daboi','2016-04-24 12:04:44','UPD',''),(74,'SANG 32','y',3,'SHAMU KAKA','NAGAMAPAL','','Daboi','2016-04-24 12:04:13','UPD',''),(75,'SANG 33','y',3,'SHAMU STAFF','NAGAMAPAL','','Daboi','2016-04-24 12:04:40','UPD',''),(76,'SANG 34','y',3,'TH MANIHAR','KHAGEMPALI','','Daboi','2016-04-24 12:04:19','UPD',''),(77,'SANG 35','y',3,'THANGPA','NAGARAM','','Daboi','2016-04-24 12:04:58','UPD',''),(79,'SANG 37','y',NULL,'UKABI','KHURAI','UNKNOWN','9','2016-01-21 19:01:59','CRT',''),(80,'SANG 38','y',3,'UNCLE CHAOTHOI','PAMEI COLONY','UNKNOWN','Daboi','2016-04-24 12:04:50','UPD',''),(82,'KHU 38','y',NULL,'MAMMA SHUBASH   NIT','PISHUM','8794908657','1','2016-01-21 12:01:21','CRT',''),(83,'SANG T1','y',3,'Tower','SANGAKPHAM','','Daboi','2016-01-21 20:01:36','CRT',''),(85,'SANG 40','y',3,'DA DILLIP','NAGARAM','','Daboi','2016-04-24 12:04:24','UPD',''),(86,'SANG 41','y',3,'KHAN','Kairang','','digen','2016-01-22 13:01:10','CRT',''),(88,'SANG 43','y',1,'Wholesale','Chingmeirong','','digen','2016-01-22 14:01:55','CRT',''),(89,'KHU 40','y',3,'KESHOR','KHURAI','','ranjit','2016-01-23 15:01:09','CRT',''),(91,'SANG 44','y',3,'UNITED ENTERPRISE','Chingmeirong','','digen','2016-01-25 13:01:40','UPD',''),(92,'KHU 41','y',3,'NENE RANJANA','LAMLONG','','ranjit','2016-01-25 13:01:27','CRT',''),(93,'KHU42','y',3,'SHIDARTH','CHINGMEIRONG','8974779977','suraj','2016-10-29 10:10:53','UPD','C/O DINA'),(94,'KHU 43','y',3,'BOITON','SINGJAMEI','','ranjit','2016-01-25 14:01:26','CRT',''),(95,'KHU44','y',3,'A ROMA DEVI','CHINGMEIRONG NEAR ISBT','9615706735','ranjit','2016-01-27 14:01:59','CRT',''),(96,'KHU45','y',1,'MAMMA KOKIL','KHURAI NINGTHOUBUNG','9436203764','admin','2016-04-09 14:04:45','UPD',''),(97,'KHU46','y',3,'DA WASHINGTON','CHINGAREL TEZPUR','9862046784','ranjit','2016-01-27 15:01:57','CRT',''),(98,'SANG 45','y',2,'SAROJINI','SANGAKPHAM','','digen','2016-01-27 16:01:38','CRT',''),(99,'KHU47','y',3,'DR. AMAR',' RIMS ROAD','9612632819','ranjit','2016-01-28 17:01:56','CRT',''),(100,'KHU48','y',3,'MAHAVIR','KHURAI','8414070755','ranjit','2016-01-28 17:01:48','CRT',''),(101,'KHU49','y',3,'WAIKHOM JOHN','SINGJAMEI KHSETRI LEIKAI','9856128500','ranjit','2016-01-28 17:01:44','UPD',''),(102,'KHU50','y',3,'JAMINIKANTA','PANGEI','+91','ranjit','2016-01-29 10:01:47','CRT',''),(107,'KHU51','y',3,'AMIT','KHURAI','9774103762','ranjit','2016-01-30 12:01:52','CRT',''),(109,'SANG 49','y',3,'TIKEN MISTRY','LAIPHAM KHUNAU','9856111111','Daboi','2016-04-24 12:04:28','UPD',''),(110,'SANG 50','y',3,'RAM KUMAR','KAIRANG','9856011111','Daboi','2016-04-24 12:04:42','UPD',''),(111,'KHU52','y',3,'KONSAM NENE','KHURAI KONSAM LEIKAI','+91','ranjit','2016-01-31 14:01:22','CRT',''),(112,'KHU53','y',3,'DR. AD SHARMA ','LAMPHEL SANAKEITHEL ','+91','ranjit','2016-03-18 16:03:34','UPD',''),(113,'SANG 51','y',3,'CHANDRA KUMAR','AHALLUP','','Daboi','2016-04-24 12:04:15','UPD',''),(114,'SANG 52','y',3,'BIMOLATA','LAIPHAM KHUNOU','','Daboi','2016-04-24 12:04:50','UPD',''),(115,'KHU54','y',3,'APAO','THANGMEIBAND MUJI KHUN','+91 9862082874','ranjit','2016-04-15 13:04:08','UPD',''),(116,'SANG51','y',3,'UNCLE ANGAM','POUMEI COLONY','9612002205','digen','2016-02-01 16:02:26','CRT',''),(117,'KHU55','y',3,'KAKA KURKESHORE','WANGKHEI NEAR CLUB','+91','ranjit','2016-02-02 17:02:05','CRT',''),(119,'KHU56','y',3,'MINA','KEIKHU','+91','ranjit','2016-02-03 18:02:20','CRT',''),(120,'KHU57','y',3,'AKOIJAM LOKENDRO','THOUBAL','+91 8014443321','ronal','2016-06-30 12:06:46','UPD',''),(121,'KHU58','y',3,'DA THOMBA','KHANGEMPALLI','8415927784','ranjit','2016-02-04 09:02:52','CRT',''),(122,'KHU59','y',3,'BINA','UYUMPOK','+91','ranjit','2016-02-08 12:02:41','CRT',''),(123,'KHU60','y',3,'DA NEPOLEAN','LAMPHEL NEAR LANGOL VIEW','8732897631','ranjit','2016-02-08 12:02:33','CRT',''),(124,'KHU61','y',3,'OK STAR','THOUBAL BAZAR','8119043040','ranjit','2016-02-16 19:02:49','UPD',''),(125,'KHU62','y',3,'DR. SURJIT','KONSAM LEIKAI NEAR REGIONAL SCHOOL','+91 8257021671','ranjit','2016-04-03 11:04:25','UPD',''),(126,'SANG 53','y',3,'DA RINGO','HEINGANG','','Daboi','2016-08-24 14:08:28','UPD',''),(127,'KHU63','y',3,'KT SINGH','KHURAI','8014070250','ranjit','2016-02-18 14:02:11','CRT',''),(128,'KHU64','y',3,'SHYAMSUNDER ','PUNGDONGBAM','8974426756','suraj','2016-04-04 16:04:25','UPD',''),(129,'KHU65     ','y',3,'SIR PETER','MANTRIPURKHI','+91','ranjit','2016-02-19 15:02:14','CRT',''),(130,'KHU66','y',3,'SIR OC ACHOUBA','WANGKHEI','+91','ronal','2016-05-24 09:05:54','UPD',''),(131,'SANG 54','y',3,'HENERY','HEINGANG','9612827040','Daboi','2016-04-24 12:04:57','UPD',''),(132,'KHU67','y',3,'KT.STEEL','SAGOLBAND','+91','ranjit','2016-02-22 17:02:18','CRT',''),(133,'SANG 55','y',3,'BIRENDRA','SANGAKPHAM','','Daboi','2016-04-24 12:04:14','UPD',''),(134,'KHU68','n',3,'SIR UMAKANTA BROTHER','SINGJAMEI CHINGA MAKHA','+91','admin','2016-06-27 11:06:32','UPD',''),(135,'SANG 56','y',3,'MANGIJAO','PHEIDINGA','','Daboi','2016-04-24 12:04:45','UPD',''),(136,'SANG 57','y',3,'MANIMOHAN','LAIPHAM KHUNOU','','Daboi','2016-04-24 12:04:00','UPD',''),(138,'SANG 58','y',3,'MADLER','THANGMEIBAND','','Daboi','2016-04-24 12:04:17','UPD',''),(139,'KHU69','y',3,'NENE PRATIMA','CHINGMEIRONG NEAR LI STEEL OFFICE','+91','ranjit','2016-02-26 19:02:04','CRT',''),(141,'SANG 59','y',3,'KA RAJEN','AHALLUP','','Daboi','2016-04-24 12:04:31','UPD',''),(142,'SANG 60','y',3,'GULAMCHAT','HEINGANG','9615477548','Daboi','2016-04-24 12:04:45','UPD',''),(144,'SANG 61','y',3,'DA THOIBA','LAIPHAM KHUNOU','','Daboi','2016-04-24 12:04:59','UPD',''),(145,'SANG 62','y',3,'Mocha','CHINGMEIRONG','12','Daboi','2016-04-24 12:04:14','UPD',''),(146,'KHU70','y',3,'BIJEN@ SOMOKANTA','LAMLAI','+91','ranjit','2016-03-04 16:03:53','CRT',''),(147,'SANG 63','y',3,'Y.SHYAMKESHORE','SINGJAMEI','','Daboi','2016-04-24 12:04:42','UPD',''),(148,'SANG 64','y',3,'HOME SOLUTION','POUMEI COLONY','','Daboi','2016-04-24 12:04:06','UPD',''),(149,'SANG 65','y',3,'SANA','POTSANGBAM','9612780713','digen','2016-03-04 16:03:31','CRT',''),(150,'KHU71','y',3,'GYAN SINGH@ AU BROTHERS','KEIKHU','+91','ranjit','2016-03-07 17:03:54','CRT',''),(151,'KHU72','y',3,'MINEKATAN','CHINGMEIRONG NEAR ISBT','+91','ranjit','2016-03-07 17:03:51','CRT',''),(152,'KHU 73','y',3,'DR AMAR C/O DINA','RIMS ROAD','+91','ranjit','2016-03-07 18:03:22','CRT',''),(153,'SANG 66','y',3,'SIR JOY D/C.IMPHAL EAST','URIPOK','','Daboi','2016-04-24 12:04:35','UPD',''),(156,'SANG 67','y',3,'JOGESH','THANGAL BAZAR','','Daboi','2016-04-24 12:04:50','UPD',''),(157,'SANG 68','y',3,'DA SANA','SANG','','Daboi','2016-04-24 12:04:12','UPD',''),(158,'KHU74','y',3,'DEV C/O DINAMANI','THANGMEIBAND','+91','ranjit','2016-03-15 14:03:20','CRT',''),(159,'SANG 69','y',NULL,'DA IBOMCHA','CHINGMEIRONG','','Daboi','2016-03-18 16:03:31','CRT',''),(160,'KHU 1','y',NULL,'NILAMANI KONGBRAILATPAM','KEISAMPAT KANGABAM LEIKAI','','suraj','2016-03-20 11:03:02','CRT',''),(161,'KHU 2','y',NULL,'RK SANAYAIMA','GHARI','','suraj','2016-03-20 17:03:40','CRT',''),(162,'KHU 3','y',NULL,'MAMMA MANGI','PURUM ','+91 9612273552','ranjit','2016-04-15 11:04:15','UPD',''),(164,'KHU75','y',3,'KAKA TOMBA','KONGPAL LAISHRAM LEIKAI, NEAR TINSID ROAD','9615503229','ranjit','2016-03-22 10:03:48','CRT',''),(165,'KHU76','y',3,'NINGTHEMTON','KANGLA','+91','ranjit','2016-03-28 10:03:37','CRT',''),(166,'SANG 70','y',3,'Rupachandra','KAIRANG MAYAI LEIKAI','9856105387','Daboi','2016-04-24 12:04:45','UPD',''),(167,'SANG 71','y',3,'Lem Thangal','2nd battalion Manipur Rifle','9862601888','admin','2016-03-28 14:03:24','UPD','Near Arica School'),(168,'SANG 73','y',3,'KA NINGTHEMJAO','ACHANBIGEI AWANG LEIKAI','9862268324','Daboi','2016-04-24 12:04:44','UPD',''),(169,'KHU77','y',3,'RISHIKANTA PUKHRAMBAM','TOP AWANG LEIKAI','+919811545362','suraj','2016-03-29 15:03:21','CRT',''),(170,'KHU78','y',3,'PIGS','KOIRENGEI','+918131983038','ranjit','2016-03-30 14:03:10','CRT',''),(172,'KHU 79','y',NULL,'NILAKANTA','SAGOLBAND','+91','suraj','2016-03-31 10:03:31','CRT',''),(173,'KHU 80','y',NULL,'HOMEN LAIRIKYENGBAM','SALANTHONG','+91 8794116367','suraj','2016-03-31 11:03:55','CRT',''),(174,'KHU79','y',3,'SAPAM NIMAICHAND','KHURAI CHINGANGBAM LEIKAI','+918729913516/9612978296','ranjit','2016-03-31 12:03:59','UPD',' SORRI SENJAM NEIGHBOUR'),(175,'KHU80','y',3,'ISLAND','WANGKHEI','+919436425580','ranjit','2016-04-01 13:04:34','CRT','NEAR MM SCHOOL'),(177,'KHU81','y',3,'MAKU BAPTIST CHURCH','KAMJONG SUB DIV- UKHRUL DISTRICT','+919436666439','ranjit','2016-04-02 16:04:51','CRT',''),(178,'KHU 81','y',3,'BORJAN CHURCH','YAINGANG POKPI','+91 8413942069','suraj','2016-04-04 12:04:47','CRT',''),(179,'KHU82','y',3,'AKOIJAM AJOY ','CANCHIPUR','+91 9856904181','ranjit','2016-04-05 15:04:50','CRT',''),(180,'KHU 82','y',NULL,'KR PAMEI','KEIKHU','+919089646871','suraj','2016-04-06 11:04:18','CRT',''),(181,'KHU 83','y',3,'INAOBI MARUP','KHURAI LAISHRAM LEIKAI','+91 9615676132','suraj','2016-04-06 16:04:13','CRT',''),(182,'KHU83','y',3,'ADHIKARI MAYUM DHANAJIT SHARMA','BRAHMAPUR IMPHAL EAST','+91','ranjit','2016-04-07 12:04:42','CRT','C/O DINA'),(183,'KHU84','y',3,'ECHE SANAMACHA','KHURAI ','8414870411','ranjit','2016-04-09 08:04:24','CRT',''),(184,'KHU 84','y',3,'THANGJAM SOMORJIT','KHURAI KONSAM LEIKAI','+91','ranjit','2016-04-09 10:04:28','CRT',''),(185,'74','y',3,'RICKY','PISHUM THONG OINAM LEIKAI','8014349899','Daboi','2016-04-12 14:04:35','UPD',''),(186,'KHU85','y',3,'MEGHA','LAMLONG NEAR PETROL PUMP','+91','ranjit','2016-04-11 08:04:53','CRT',''),(187,'KHU 85','y',3,'THOMSON','MONGSHANGEI','+91','ranjit','2016-04-11 12:04:43','CRT',''),(188,'KHU 86','y',3,'LOUBUKTONGBAM BIREN','1 MR, KALIMAI MANDIR','','Rajeev','2016-04-11 14:04:55','CRT',''),(189,'KHU 87','y',3,'TH RAGHUMANI','KHUNDRAKPAM','+91 7085689447','ranjit','2016-04-12 12:04:23','UPD','N.B COLLEGE OPPOSITE'),(190,'KHU89','y',3,'MANIROTON','LAMLONG','+91','ranjit','2016-04-12 14:04:15','CRT',''),(195,'SANG 75','y',3,'DA INAO (DEVJIT BROTHER)','KHURAI LAMLONG','8132878996','admin','2016-06-07 15:06:08','UPD',''),(196,'KHU 88','y',3,'H. JITEN','KHURAI KONSAM LEIKAI','+91 9717259474','ranjit','2016-04-14 09:04:45','CRT',''),(197,'KHU90','y',3,'LENIN','THANGMEIBAND','+91 9856138168','ranjit','2016-04-14 10:04:40','CRT',''),(198,'KHU91','y',3,'NONGMAITHEM ALEX','KHURAI THAROIJAM LEIRAK','+91 8729812823','ranjit','2016-04-19 11:04:32','CRT',''),(199,'KHU92','y',3,'R.K MAIPAKPI','WAITON MAYAI LEIKAI','8575381389','ranjit','2016-04-20 10:04:01','CRT','NEAR BAZAR BOARD'),(200,'KHU93','y',3,'DENNIS','NUNGOI WATER SUPPLY','+91 8575509120','ranjit','2016-04-20 10:04:27','CRT',''),(201,'KHU94','y',3,'MAMMA HEROJIT','TERA','+91','ranjit','2016-04-22 13:04:33','CRT',''),(207,'SANG 77','y',3,'SH. PRAKASH ','LAIPHAM KHUNOU','9089913165','Daboi','2016-04-24 12:04:26','UPD',''),(212,'KHU 96','y',3,'TARUN ENTERPRISE','KONGBA','0385-2445712','ronal','2016-04-24 12:04:53','CRT',''),(214,'KHU 97','y',3,'LONDON','KHURAI KONSAM LEIKAI','8974145872','ronal','2016-04-27 08:04:32','CRT',''),(216,'KHU 98','y',3,'SOHADEV','YOURBUNG','','ronal','2016-04-27 14:04:13','CRT',''),(218,'KHU 99','y',3,'ARUN','LAMLONG','9862898964','Rajeev','2016-04-29 15:04:56','CRT',''),(219,'KHU97','y',3,'NINGTHOUJAM SARATKUMAR','KONGPAL LAISHRAM LEIKAI','+91 9612435846','ronal','2016-04-30 08:04:32','CRT',''),(220,'SANG76','y',3,'WAKABAM RANJIT','LAIPHAM KHUNOU','9402189318','Daboi','2016-04-30 10:04:43','CRT',''),(221,'KHU 100','y',3,'AKENG  C/O MAMMA MANGI','DOLAITHABI','7308751612','Rajeev','2016-05-04 19:05:44','CRT',''),(222,'SANG78','y',1,'KA JAYANTA','KONGBA BAZAR','9862284742','Daboi','2016-05-04 19:05:22','CRT',''),(223,'KHU101','y',3,'NG BIJOY','KHURAI LAMLONG ','','Rajeev','2016-05-04 19:05:47','UPD',''),(224,'SANG79','y',3,'KAMAL PHARMACY','SANGAKPHAM','','Daboi','2016-05-05 09:05:18','CRT',''),(225,'SANG80','y',3,'DA CHITTRASEN','LAIRIK YENGBAM LEIKAI','9862100919','Daboi','2016-05-05 09:05:34','CRT',''),(226,'SANG81','y',3,'DA SADANANDA','LAIPHAM KHUNOU','8414870408','Daboi','2016-05-05 09:05:22','CRT',''),(227,'SANG82','y',3,'KA SHARAT','HEINGANG','9856089653','Daboi','2016-05-05 12:05:50','CRT',''),(228,'KHU98','y',3,'L. PRIYOKUMAR','KHUNDRAKPHAM MAYAI LEIKAI','+91 9856485267','ronal','2016-05-05 13:05:06','CRT',''),(229,'KHU 101','y',3,'ATHOKPAM OPANDRO','KHUNDRAKPAM MAKHA LEIKAI','+91 9612686516','suraj','2016-05-09 09:05:59','CRT',''),(230,'KHU102','y',NULL,'L CHAJANG VACIC','L CHAJANG SAIKUL SUB DIVISION','+91 8974098396','suraj','2016-05-09 15:05:17','CRT',''),(231,'SANG83','y',3,'RAMANANDA ','YUMNAM LEIKAI','9862009063','Daboi','2016-05-10 13:05:14','CRT',''),(232,'KHU 102','y',NULL,'P LUKHOI','KHURAI CHAIREN THONG','+91','suraj','2016-05-11 08:05:03','CRT',''),(233,'KHU 103','y',3,'AUTHER','MANTRIPUKHRI','+91','suraj','2016-05-13 08:05:10','CRT',''),(234,'KHU 104','y',3,'TH IBOTON','KANGLA NEAR LITAN MAKHONG','+91 9862952404','ronal','2016-07-29 07:07:41','UPD',''),(235,'SANG 84','y',3,'IBOBI','KEIRANG MANING LEIKAI','','Daboi','2016-05-16 14:05:13','CRT',''),(236,'KHU105','y',3,'MANGLEM','SAJIWA','+91 7085056658','suraj','2016-05-18 15:05:58','CRT',''),(237,'KHU106','y',3,'UNCLE RANG PAUSIBA','LUWANGSANGBAM NEAR BSF CAMP','+91','suraj','2016-05-19 14:05:12','CRT',''),(238,'SANG85','y',3,'SUNNY RAJ BHATIA','BABUPARA','8258019618','Abochouba','2016-05-22 14:05:33','CRT',''),(239,'SANG86','y',3,'MOSIL','LAIPHAM KHUNOU','8974198283','Abochouba','2016-05-25 20:05:47','CRT',''),(240,'KHU107','y',3,'M. MANI','LUWANGSANGBAM ','+91','ranjit','2016-05-25 20:05:56','CRT',''),(242,'KHU108','y',3,'Y INAKHUNBI','THANGMEIBAND HIJAM LEIKAI','+91 9856138380','ranjit','2016-08-27 10:08:49','UPD','NEAR DR. BILASINI C/O SANJIT'),(243,'SANG87','y',3,'N.D KUMAR SINGH','LOKLAOBUNG','9856888260','Daboi','2016-05-26 09:05:45','CRT',''),(244,'SANG88','y',3,'POUNINGLUNG','LAIPHAM KHUNOU','9774263843','Daboi','2016-05-26 14:05:08','CRT',''),(245,'SANG89','y',3,'DON BOSCO SCHOOL','SANGAKPHAM','','Daboi','2016-05-26 15:05:24','CRT',''),(246,'KHU109','y',3,'KH BOBBY','THANGMEIBAND POLEM LEIKAI','+91 7085520877','suraj','2016-05-27 07:05:18','CRT','NEAR ANIMAL GYM'),(249,'kHU110','y',3,'N. DEVEN','LAMLAI NAPETPALI','+91 9862021179','ronal','2016-05-27 11:05:27','CRT',''),(252,'SANG90','y',3,'NANDABABU','HEINGANG MAKHA LEIKAI','9436026240','Daboi','2016-05-28 14:05:54','CRT',''),(253,'KHU 105','y',3,'M.KANHAI','KHABAM CHUMBREITHONG','9856174578','Rajeev','2016-05-29 09:05:36','CRT',''),(259,'KHU 106','y',3,'MAIBAM IBOMCHA SINGH','THANGMEIBAND OPPOSITE VESPA SHOWROOM','7085791028','ronal','2016-05-29 16:05:15','CRT',''),(260,'SANG91','y',3,'KA MAHANANDA (CUSTOM OFFICER)','MONGSANGEI NEAR CRPF CAMP','7085351732','Daboi','2016-05-30 09:05:22','CRT',''),(261,'SANG92','y',3,'DA SHIYAM ','KAIRANG','9862753904','Daboi','2016-05-30 10:05:33','CRT',''),(262,'KHU111','y',3,'ABOM','MANTRIPURKHI','+91 9862022492','ranjit','2016-07-14 10:07:31','UPD','NEAR CRP CAMP, C/O DINA'),(272,'KHU112','y',3,'SORAISAM RANJIT','KHURAI CHAIHABI LEIRAK','+91 9862020292','ranjit','2016-05-30 14:05:42','UPD',''),(273,'KHU113','y',3,'SIR RANJIT C/O KA BASANTA','POROMPAT','+91','ranjit','2016-05-30 14:05:14','CRT','EX WORK MINISTER'),(279,'KHU114','y',3,'AR PIPE FACTORY','LAMSANG NEAR HINDUSTAN TIME','9865776852','ronal','2016-05-31 12:05:37','CRT',''),(280,'KH110','y',3,'HAOBAM BOBO','KAKWA SOROKHAIBAM LEIKAI NEAR KAWA PUKHRI','9856188995','suraj','2016-09-29 09:09:11','UPD','C/O PRADIP'),(283,'KHU115','y',3,'MANOJ SHARMA','KHURAI CHANDAM LEIRAK','+91 8415942631','suraj','2016-09-24 09:09:50','UPD','C/O DINA'),(284,'KHU116','y',3,'DR. L IRABOT ','MOIRANGKAMPU SAJEB','+91 9862129996 ','ronal','2016-06-30 13:06:12','UPD','C/O DINA'),(285,'SANG93','y',3,'CH IBEMCHA','URIPOK LAIKHULEMBI','9612128319','suraj','2016-11-08 14:11:45','UPD','C/O SANJIT '),(286,'SANG94','y',3,'G. KRISHNA KANTA SHARMA','NAGAMAPAL SINGJUBUNG LEIRAK','9615665997','Abochouba','2016-06-03 08:06:44','CRT',''),(288,'SANG96','y',3,'CHAN CHAN','LAIPHAM KHUNOU','','Abochouba','2016-06-03 09:06:13','CRT',''),(290,'SANG97','y',3,'OJA MOMBA C/O MAMMA','THANGMEIBAND NEAR ABC GODOWN','9774221563','Daboi','2016-06-03 10:06:37','CRT',''),(291,'SANG98','y',NULL,'MARIA','POUMEI COLONY','9089873955','Daboi','2016-06-04 10:06:53','UPD',''),(292,'SANG99','y',3,'P. YAMBA','HEINGANG MAKHA LEIKAI','8014171756','Daboi','2016-06-04 09:06:21','CRT',''),(293,'KHU117','y',3,'M.RAVI','KHURAI SAJOR LEIKAI','+91 9774868814','admin','2016-06-04 11:06:26','UPD',''),(294,'KHU118','y',3,'TAMO LALBOI','THANGMEIBAND, TARUNG VILLAGE','+91 8974148251','suraj','2016-06-04 11:06:03','CRT','C/O DINA'),(295,'SANG100','y',3,'SANACHA','KEIRANG AWANG LEIKAI','8974832992','Daboi','2016-06-05 10:06:50','CRT',''),(296,'KHU119','y',3,'AHMED','HAPTA KOUNAHTABI','+91 8118936566','ranjit','2016-06-06 12:06:34','CRT','C/O SUNIL'),(297,'SANG101','y',3,'ASHWANI','CHINGMEIRONG NEAR LI STEEL OFFICE','8974220015','Daboi','2016-06-06 12:06:36','CRT',''),(298,'SANG102','y',3,'KONJENGBAM DILIP','HEINGANG MAYAI LEIKAI','9612768813','Daboi','2016-06-07 11:06:05','CRT',''),(299,'SANG103','y',3,'A. SUNIL','KEIRANG MANING LEIKAI','9863172494','Daboi','2016-06-07 11:06:10','CRT',''),(300,'KHU 116','y',3,'GURUMAYUM NIMAICHAND','NAGAMAPAL SINGJUBUNG LEIRAK','8794281629','ronal','2016-06-07 15:06:44','CRT','C/O SANJIT '),(302,'KHU120','y',3,'POTSANGBAM SHARAT','URIPOK TOURANGBAM LEIKAI','9856147635','ronal','2016-06-07 15:06:16','CRT','C/O SANJIT '),(305,'khu121','y',3,'Dr.THANGPA','KHUMAN LAMPAK NEAR ISBT ','','ronal','2016-06-07 19:06:47','CRT',''),(306,'KHU 119','y',3,'DR.DILIP','LAKLAOBUNG NEAR THONGKHONG','+91 9436026188','ranjit','2016-07-06 13:07:57','UPD','C/O DINA'),(308,'SANG104','y',3,'DA KISHAN','KHURAI LAMLONG','7085791091','Daboi','2016-06-09 08:06:59','CRT',''),(310,'KHU 120','y',3,'MOIRANGTHEM RAJKUMAR','URIPOK TOURANGBAM LEIKAI','8974161053','ronal','2016-06-09 10:06:28','CRT','C/O SANJIT'),(312,'KHU 121','y',3,'YUMNAM IBUNGO SINGH','YOURBUNG','84143985718','ronal','2016-06-09 14:06:46','CRT','C/O PRADIP & DINA'),(313,'SANG105','y',3,'YAIMA','PAOMEI COLONY NEAR SP MEME','','Daboi','2016-06-09 15:06:27','CRT',''),(315,'KHU122','y',3,'Y. NILBIR','CANCHIPUR, LEIRAK MACHA SEVA CLUB','+91 9856363221','suraj','2016-06-09 16:06:21','CRT',''),(316,'KHU123','y',3,'SIR SAMARJIT','KEISAMPAT COMET','+91','ranjit','2016-06-10 10:06:41','CRT','C/O SIR UMAKANTA'),(317,'KHU124','y',3,'DA KENNEDY SHARMA','KHONGMAN','','ronal','2016-06-10 13:06:32','CRT',''),(318,'SANG106','y',3,' WAIKHOM DEBEN','HEINGANG MAYAI LEIKAI','8974138016','Daboi','2016-06-10 16:06:37','CRT',''),(319,'KHU125','y',3,'RK KHOMDONSANA','KAKWA SOROKHAIBAM LEIKAI ','+91','ronal','2016-06-11 07:06:19','CRT','C/O PRADIP'),(320,'KHU 122','y',3,'NINGTHOUJAM MANTOSH.','THARODEVI LAMPAK SALANTHONG','9612628993','suraj','2016-06-11 15:06:51','UPD',''),(322,'KHU 123','y',3,'HENBA','YORBUNG, SCHOOL LEIRAK','+91 8729962813','suraj','2016-06-11 12:06:56','CRT',''),(323,'KHU126','y',3,'LODE STAR PUBLIC SCHOOL','LAIPHAM KHUNOU','','ronal','2016-06-13 17:06:11','UPD',''),(324,'SANG107','y',3,'NIRANJAN C/O SI RAJIV','RIMS','8732835866','Daboi','2016-06-13 17:06:35','CRT','CONTRACTOR RIMS'),(325,'SANG108','y',3,'DA SWAMI','PAOMEI COLONY','9402740524','Daboi','2016-06-14 11:06:10','CRT',''),(326,'SANG109','y',3,'DA KUMARJIT','BASHIKHONG MAIMOM LEIKAI','8575244750','Daboi','2016-06-14 13:06:17','CRT',''),(331,'KHU127','y',3,'DHANACHANDRA','KWAKEITHEL','+91 8257895160','ranjit','2016-06-14 14:06:35','CRT',''),(332,'SANG110','y',3,'S.K PAO','PAOMEI COLONY','','Daboi','2016-06-15 17:06:59','CRT',''),(333,'KHU 124','n',3,'RAHUL','THANGAL BAZAR NEAR MM TAILOR / KHADIM','9862788422','admin','2016-10-26 14:10:44','UPD','C/O SANJIT '),(334,'KHU 128','y',NULL,'KHUMUKCHAM PREMANANDA','YAISKHUL BOC','','admin','2016-06-19 09:06:32','CRT',''),(335,'KHU 127','y',NULL,'Dr PRADIP','SINGJAMEI','9436026188','admin','2016-06-19 13:06:49','CRT',''),(336,'SANG111','y',3,'SIR BIKRAM','WANGKHEI AYANGPALI','9089352569','Daboi','2016-06-20 10:06:51','CRT',''),(337,'KHU 125','y',3,'ROHIT','LAMLAI BAZAAR','+91 8413806733','suraj','2016-06-20 15:06:45','CRT',''),(339,'KHU128','y',3,'PAIKHOMBA','LAMLAI BAZAR','+91 8794579540','suraj','2016-06-21 08:06:10','CRT',''),(340,'SANG112','y',3,'MEGHA C/O GURU','KEIRANG','','Daboi','2016-06-21 18:06:46','CRT',''),(341,'SANG113','y',3,'JACKYCHAND FOOTBALLER','POSANGBAM','','Daboi','2016-06-21 18:06:21','CRT',''),(342,'SANG114','y',3,'KENEDY (THE GYM)','SAGOLBAND TERA','9774962740','Daboi','2016-06-21 18:06:53','CRT',''),(343,'KHU129','y',3,'KHUMANTHEM DOLEN @ KALA','IMA KEITHEL ','9436278663','ranjit','2016-06-22 07:06:39','CRT','C/O SUNIL'),(347,'KHU 129','y',3,'SHAHIDUR','ZOMI VILLA','7085464529','ronal','2016-06-22 10:06:21','CRT','C/O SANJIT'),(348,'KHU130','y',3,'S JOYPRAKASH','MALOM','+91 9774713691','ranjit','2016-06-22 13:06:28','CRT',''),(349,'KHU 126','y',3,'TH ROSHAN SINGH','THONJU PART 2','+91 9862412482','suraj','2016-06-22 18:06:30','CRT',''),(350,'SANG115','y',3,'UPENDRA','AHALLUP','9856022401','Daboi','2016-06-25 10:06:40','CRT',''),(352,'KHU 130','y',3,'YUREMBAM BIJOY','URIPOK ACHOM LEIKAI','8131836079','ronal','2016-06-25 16:06:16','CRT','C/O SANJIT '),(353,'KHU 131','y',3,'YANGLEM SYAMSUNDER','TOP MAKHA LEIKAI , TINSID ROAD','9612017145','ronal','2016-06-27 06:06:15','UPD',''),(354,'KHU 132','y',3,'H THLUNGLIAN','GUIGAIRONG TARUNG VILLAGE','+91 8974148251','ranjit','2016-06-26 07:06:47','CRT','C/O SUNIL'),(358,'KHU 133','y',3,'OKEN','MERI LEIRAK NEAR UBI BANK / J.N. HOSPITAL','9402006883','ronal','2016-06-26 11:06:01','UPD','C/O SANJIT'),(359,'KHU131','y',3,'IRENGBAM ROMESH','MONGSHANGEI BOROI MAKHONG','9774428481','ronal','2016-06-26 16:06:02','UPD','C/O PRADIP'),(361,'KHU 134','y',3,'BENERJIT LAI','MAYANG IMPHAL THANA AWANG LEIKAI','9089289255','ronal','2016-06-26 17:06:48','UPD','C/O PRADIP'),(362,'khu132','y',3,' OJA UMAKANTA PANGEI RESIDENCE','PANGEI NEPALI BASTI','8575549468','Rajeev','2016-06-27 17:06:24','UPD','C/O OJA UMAKANTA'),(363,'khu133','y',3,'DR.ARYA SORAM','NAGAMAPAL RIMS ROAD  NEAR SINGH ART','9774789166','ronal','2016-06-27 07:06:26','CRT','C/O SANJIT'),(364,'khu134','y',3,'BUBU','WANGKHEI THANGAPAT MAPAL','+91 9774180301','ronal','2016-07-14 17:07:34','UPD','C/O SUNIL'),(365,'khu 135','y',3,'THANGRENGNU','THANGRENG HOTEL, NEAR SAIKUL POLICE STATION','+91 8974772272','suraj','2016-06-28 07:06:20','CRT',''),(366,'THOIBA','y',3,'THOIBA','THONGJU PART 2 NEAR TOL','+91 9862412482','ranjit','2016-06-28 09:06:28','CRT','C/O PRADIP'),(367,'khu135','y',3,'NENE RUPOBALA','KHURAI KONGPAL CHINGAM LEIKAI NEAR LAIHEDEN','9402461679/ 9774698702','ronal','2016-07-22 08:07:53','UPD','C/O L.RANJIT'),(368,'KHU136','y',3,'RAJEN','LALAMBUNG PUKHRI','9856146062','ronal','2016-06-29 07:06:23','CRT','C/O L.RANJIT'),(369,'KHU 136','y',3,'SAPANA','MANTRIPUKHRI NEAR CRPF CAMP','+91 9862840903','ranjit','2016-07-26 09:07:50','UPD','C/O  DINA'),(370,'SANG116','y',3,'SOIBAM BIGYANANDA','HEINGANG MAKHA LEIKAI SOIBAM MANDAP','8731017618','Abochouba','2016-06-29 16:06:36','CRT',''),(371,'SANG117','y',3,'DIPU (SDO COUNCILOR)','TARUNG VILLAGE NEAR COMMUNITY HALL','9612894886','Daboi','2016-06-30 12:06:23','CRT',''),(372,'SANG118','y',3,'CHARIMENG','CHINGMEIRONG OPPOSITE POLICE STATION','9612987837','Daboi','2016-06-30 13:06:37','CRT',''),(373,'SANG119','y',3,'SANAJAOBA','HEINGANG LAI HARAOFAM','8731803598','Daboi','2016-06-30 13:06:56','CRT',''),(374,'KHU 137','y',3,'NETAJI MEMORIAL CLUB (NMC)','KONGPAL THONG NMC CLUB','+91 9856116483/ 8014857198','ranjit','2016-07-14 16:07:06','UPD','C/O L. RANJIT'),(375,'KHU 138','y',3,'YAMBEM DEBEN','PUREILOMBA LEIKAI NEAR BRIGHTER ACADEMY','+91 9774106586','ranjit','2016-07-01 11:07:02','CRT','C/O ADMIN'),(376,'KHU 139','y',NULL,'CHANAMBAM LUKHOI SINGH','KWAKEITHEL Mayai KOIBI','+91 7308162058/ +91 9862347647','suraj','2016-07-02 09:07:46','UPD','C/O SUNIL'),(377,'khu 140','y',NULL,'THOIBA (JITEN) GANGMEI','KEIKHU','8974893373','suraj','2016-07-02 17:07:11','CRT',''),(378,'KHU 141','y',NULL,'ROHEN','PALACE COMPOUND','8974500577','ranjit','2016-08-27 13:08:00','UPD','C/O SUNIL'),(379,'khu142','y',NULL,'Shanta kumar (sanajaoba)','Tiddim road','9856176405','suraj','2016-07-03 09:07:25','CRT',''),(380,'khu143','y',NULL,'wahengbam seityajit c/o oja kuber','kwakeithel  moirangpurel','9862486750','Dijen','2016-07-03 11:07:51','CRT',''),(381,'khu144','y',3,'MOMO','BAMON LEIKAI NEAR THUMBA THONG','9436021205','ranjit','2016-07-29 14:07:00','UPD','C/O SUNIL'),(382,'KHU 142','y',3,'KH IBOMCHA ','SAGOLBAND LUKRAM LEIRAK','+91 8415923439','ranjit','2016-09-26 11:09:36','UPD','C/O L. RANJIT'),(383,'KHU 143','y',3,'GOBIN','KHUYATHONG','+91','ranjit','2016-07-04 08:07:02','CRT','C/O MAMMA HEROJIT'),(389,'KHU137','y',3,'N.GOMBI DEVI','KONGBA NONGTHONGBAM LEIKAI','9774179514','ranjit','2016-07-04 09:07:45','CRT','C/O PRADIP'),(392,'KHU138','y',3,'DR. KHS ROSHAN','LAMPHEL SUPER MARKET NEAR RICE HOTEL LANE','+91 9436027779','suraj','2016-10-19 10:10:49','UPD','C/O L.RANJIT'),(393,'KHU139','y',3,'KHWAIRAKPAM BUNGO','SEKMAI BAZAR NEAR MUNA BHAI HOTEL OPPOSITE','8132883234','ronal','2016-07-04 10:07:29','CRT','C/O DINA'),(394,'SANG120','y',3,'JAMES','KHONGAPAT','8415922872','Daboi','2016-07-04 15:07:30','CRT',''),(395,'KHU 144','y',3,'DR. NONGTHOMBAM ROSHAN','KEISAMPAT THIYAM LEIKAI','+91 9856863953','suraj','2016-07-05 08:07:30','CRT',''),(396,'KHU140','y',3,'NAOREM KHURA','THANGMEIBAND D.M COLLEGE GATE OPP. THAU GROUND  NEAR ROMI BAG','9612742583','ronal','2016-07-05 11:07:55','CRT','C/O SANJIT'),(398,'KHU145','y',3,'Stock Adjustment','KHURAI','','Rajeev','2016-07-05 15:07:21','UPD',''),(403,'KHU 145','y',3,'THOKCHOM BROJEN','LALAMBUNG MAKHONG NEAR BASKET BALL','+91 9774179150','ranjit','2016-07-06 17:07:10','CRT','C/O SANJIT'),(404,'KHU 146','y',3,'ASHEM SANTA','KEIRAO LANGDUM MAKHA LEIKAI','+91 8974292749','ranjit','2016-07-07 18:07:25','CRT','C/O SUNIL'),(405,'SANG121','y',3,'CHANAKYA','YELANG LEIKAI LEIRAK ACHOUBA','9856317993','Daboi','2016-07-07 18:07:27','CRT',''),(406,'KHU 147','y',3,'BIKEN NONGMAITHEM','KHURAI KONGPAL','+91 7308351712','Rajeev','2016-07-09 16:07:29','UPD',''),(407,'KHU 148','y',4,'KULABIDHU','KYAMGEI MAYAI LEIKAI, NEAR PHC','+91 9436047368','suraj','2016-08-12 13:08:47','UPD','C/O RANJIT'),(408,'SANG122','y',3,'MADAM STELLA','PAMEI COLONY','9402081029','Abochouba','2016-07-09 09:07:02','CRT',''),(409,'KHU 321','y',3,'JOSHIN','SINGJAMEI THOKCHOM LEIKAI, NEAR IMO FILLING','+91 9862623154','ranjit','2016-12-06 17:12:14','UPD','C/O RANJIT'),(410,'KHU141','y',3,'MANAOTON','CHEIRAOCHING , THANGMEIBAND','9862307232','ronal','2016-07-09 14:07:42','CRT','C/O DINA'),(415,'KHU 149','y',4,'NABACHANDRA','SANGAIPOIRU FCI GODOWN','9612880282','suraj','2016-12-06 16:12:49','UPD','C/O SUNIL'),(417,'KHU 151','y',3,'BIJOY','KHURAI THOIDINGJAM ,NEAR OIL PUMP','+91 9863625446','ranjit','2016-07-11 10:07:18','CRT','C/O SANJIT'),(418,'KHU 152','y',3,'DANTA','WANGKHEI POOJA LAMPAK','+91 8118924829','ranjit','2016-07-11 14:07:49','CRT','C/O SUNIL'),(419,'KHU 153','y',NULL,'KA MILAN','LAIRIKYENGBAM MAKHA LEIKAI','+91 8730088911','ranjit','2016-07-11 15:07:57','CRT',''),(420,'KHU 154','y',3,'TOMBA','NAOREMTHONG KHULEM LEIRAK','+91 9862808243','ranjit','2016-07-12 09:07:34','CRT','C/O SUNIL'),(423,'khu154','y',3,'KA BIPIN','KHURAI','9774103762','ronal','2016-07-12 11:07:39','CRT',''),(424,'KHU153','y',3,'ABU','NAGAMAPAL KANGJABI LEIRAK, BAMON MANDOP NEAR MEINAM BHOROT','8794290038','ronal','2016-07-12 13:07:37','CRT','C/O SANJIT'),(435,'KHU 155','y',3,'KANTA @ UTAM','SINGJAMEI, KONGBA ROAD KHONGMAN MANGJIN','+91 7085796299','ranjit','2016-07-13 11:07:03','CRT','C/O SUNIL'),(437,'KHU 156','y',3,'KALAM','MANTRIPUKHRI','+91 9774786867','ranjit','2016-07-13 14:07:09','CRT','C/O SUNIL'),(438,'KHU 157','y',3,'LOUREMBAM SUBADANI DEVI','KHEWA BAZAR  NEAR IBETON DUKAN ','+91 9856153862 / 9774818212','ranjit','2016-07-15 09:07:03','UPD','C/O SANJIT'),(439,'KHU155','y',3,'L.NONGLENKHOMBA','THANGMEIBAND CHINGAKHAM LAMPAK','8014094169','ranjit','2016-07-14 10:07:28','UPD','C/O SANJIT'),(442,'KHU 158','y',3,'MOIRANGTHEM SIVAJI','KHONGMAN ZONE III EAST','+91 8974607669','ranjit','2016-07-14 13:07:24','CRT','C/O SUNIL'),(443,'KHU156','y',3,'BICKY','LILONG NUNGEI','8415990320','ronal','2016-07-14 13:07:11','CRT','C/O SUNIL'),(446,'khu157','y',3,'TH.BIMOLCHAND / MANGLEM','KWAKEITHEL MAYAIKOIBI MAMANG LEIKAI NEAR MILLENIUM SCHOOL','8974435767','ronal','2016-07-15 08:07:48','CRT','C/O RANJIT'),(447,'KHU 159','y',3,'THOUDAM JITEN','LAMLONG NEAR STATIONERY','+91 9436892566','ranjit','2016-07-15 09:07:00','CRT','C/O SUNIL'),(450,'KHU 160','y',3,'THOKCHOM TAMU','LAIRIKYENGBAM MAKHA LEIKAI / IRB GATE OPPOSITE','9774321802','ronal','2016-07-15 14:07:28','UPD','C/O KHONI'),(452,'KHU 161','y',3,'RAJIV','PALACE COMPOUND, ADVANCE HOSPITAL NEAR MACHA LEIMA','+91 9856135503','ranjit','2016-07-15 15:07:22','CRT','C/O SUNIL'),(454,'khu 162','y',3,'ARAMBAM THOITHOI','KHURAI NANDEIAM LEIKAI','+91 9615269953','ranjit','2016-07-15 18:07:07','CRT',''),(456,'KHU 163','y',3,'KSH ACHOU','SAGOLBAND MOIRANG LEIRAK, NEAR MANTRI LAMPAK ,MANAK COMUNITY HALL','+91 9774403923','Dijen','2016-07-16 09:07:00','UPD','C/O SANJIT'),(457,'KHU 164','y',3,'RK RUTAN SINGH','KAKWA ASHEM LEIKAI','+91 5257912789','Dijen','2016-07-16 08:07:03','CRT','C/O PRADIP'),(458,'KHU 165','y',3,'LAISHRAM PRADIP','KAKWA','+91 8794174727','ranjit','2016-08-23 17:08:45','UPD','STAFF'),(459,'SANG123','y',3,'BON MISTRY','CHINGMEIRONG KABUI KHUL','','Daboi','2016-07-17 11:07:19','CRT',''),(460,'SANG 124','y',3,'AKBAR ','NAGARAM','','Daboi','2016-07-17 11:07:06','CRT',''),(462,'khu158','y',3,'CHONGTHAM NORENDRO ','KEISHAMPAT AHEIBAM LEIRAK','9436899157 / 9436039665','ronal','2016-07-17 15:07:12','UPD','C/O OJA UMAKANTA'),(464,'khu159','y',3,'TONY (LAMPHEL ECHE)','SANAKEITHEL','9862715338','ronal','2016-07-18 07:07:29','CRT','C/O DINA'),(465,'KHU160','y',3,'JOHNSON TOURANGBAM','URIPOK TOURANGBAM LEIKAI','','ronal','2016-07-18 07:07:49','CRT','C/O SANJIT '),(469,'KHU 166','y',3,'M SUKUMAR','LAMPHEL SUPER MARKET','+91 9402882301','ranjit','2016-07-18 10:07:54','CRT','C/O DINA'),(470,'khu161','y',3,'NINGTHOUJAM SANATOMBA','YOURBUNG MANING LEIKAI','8974103213 ','ronal','2016-07-18 12:07:06','CRT',''),(473,'khu165','y',3,'SHANTI','KHUNDRAKPAM MAKHA LEIKAI','8414881362','ranjit','2016-07-19 10:07:54','UPD','C/O PRADIP'),(475,'KHU 167','y',3,'NAOROIBAM DEWAN','HEINGANG MAYAI LEIKAI','+91 9856488433','ranjit','2016-07-19 19:07:14','CRT','C/O SUNIL'),(477,'KHU 168','y',3,'WARISH','KHETRIGAO','+91 9856792272','ranjit','2016-07-21 09:07:17','CRT',''),(478,'khu164','y',3,'CH.KULASING','LANGDUM MANING LEIKAI','8729847686','ronal','2016-07-21 16:07:57','CRT','C/O SUNIL'),(485,'KHU 170','y',4,'POLEM DURGAMOHAN','SAGOLBAND THANGJAM LEIRAK','+91 9436022434','suraj','2016-08-25 09:08:44','UPD','C/O PRADIP'),(486,'khu162','y',3,'PAKPI','KONGBA NONGTHONGBAM LEIKAI','9774179514','ronal','2016-07-22 07:07:03','CRT','C/O PRADIP'),(487,'KHU163','y',3,'GAICHAM','RAGAILONG MAYAI LEIRAK','9436890127','ronal','2016-07-22 10:07:22','CRT','C/O SANJIT '),(488,'SANG124','y',3,'DARSIN','PAMEI COLONY','7085798133','Daboi','2016-07-22 14:07:44','CRT',''),(490,'KHU 169','y',3,'SURJIT KHAIDEM','THANGMEIBAND ','+91 8974717752','ranjit','2016-07-22 18:07:23','CRT','C/O SUNIL'),(494,'KHU166','y',3,'NG.RAGINI','URIPOK ACHOM LEIKAI','8131836079','ronal','2016-07-23 10:07:16','CRT','C/O SANJIT'),(495,'KHU168','y',3,'NAOREM IBOCHA','KAKWA NAOREM LEIKAI ','9856906817','ronal','2016-07-23 14:07:11','CRT','C/O SANJIT'),(496,'SANG125','y',3,'UNCLE ADAI','TARUNG VILLAGE','8730906499','Daboi','2016-07-23 18:07:04','UPD',''),(497,'SANG126','y',3,'SHARAT','ACHANBIGEI','','Daboi','2016-07-23 18:07:12','CRT',''),(498,'khu167','y',3,'SINGH','MANTRIPUKHRI NEAR AU BROTHER OPP','8974780507','ronal','2016-07-26 11:07:34','UPD','C/O SANJIT'),(500,'KHU 171','y',3,'CHABUNGBAM BIMOL','SOIBAM LEIKAI MERI LEIRAK','+91 9863275129','ranjit','2016-07-26 12:07:39','CRT','C/O SUNIL'),(503,'khu169','y',3,'HIMAT','BAMON LEIKAI / BEIGHABATI LEIKAI NEAR KASHIK CLUB','9436881332','ranjit','2016-07-28 09:07:12','UPD','C/O SUNIL'),(505,'KHU170','y',3,'JOY / BORO MISTRY','KEIRAO LANGDUM MANING LEIKAI','9612879368','ronal','2016-07-27 13:07:18','UPD','C/O SUNIL'),(506,'KHU171','y',3,'NGANGBAM IBOYAIMA','THANGMEIBAND MEISNAM LEIKAI NEAR THANGMEIBAND THAU GROUND OPP ','9615238433','ronal','2016-07-27 11:07:17','CRT','C/O SANJIT'),(507,'SANG127','y',3,'LILY','PAMEI COLONY','9089483606','Abochouba','2016-07-27 13:07:49','CRT',''),(508,'KHU 172','y',3,'RATAN ','BAMON LEIKAI / BEIGHABATI LEIKAI NEAR KASHIK CLUB','+91 8131923891','ranjit','2016-07-28 09:07:32','UPD','C\\O SUNIL NEIGHBOUR OF HIMAT'),(510,'KHU172','y',3,'GAUTAM A/E','EROISEMBA / CENTRAL AGRICULTURAL UNIVERSITY (CAU)','8974010491','ronal','2016-07-28 13:07:30','CRT','C/O PRADIP'),(512,'KHU173','y',3,'MANGI','WANGKHGEI NINGHTEM PUKHRI MAPAN','','ronal','2016-07-29 08:07:45','CRT','C/O SUNIL'),(513,'KHU174','y',3,'ABOTHE','THANGMEIBAND HIJAM DEWAN LEIKAI NEAR GURUKUL LAMPAK','7085669394','ronal','2016-07-29 12:07:31','CRT','C/O SANJIT'),(514,'KHU175','y',3,'SURESH','MONGSANGEI BOROI MAKHONG','8794447459','ronal','2016-07-29 13:07:02','CRT','C/O PRADIP'),(515,'KHU176','y',3,'CHINGABAM MEMA','SAMUSANG LAMBUIKHONGNAKHONG','8014023244','ronal','2016-07-29 14:07:43','UPD','C/O SANJIT'),(516,'KHU 173','y',3,'N SENAPATI','KONGBA KHETRI LEIKAI NEAR NAHAROL MEIRA LAMJING CLUB','+91 9856971637','suraj','2016-11-21 10:11:05','UPD','C/O RANJIT'),(517,'KHU 174','y',4,'SONUDA','KHONGMAN MANGJING ,NEAR BRIDGE','9436898800','ronal','2016-09-03 10:09:34','UPD','C/O SUNIL'),(520,'SANG130','y',3,'NENE PAKPI','PAMEI COLONY','8732892676','Daboi','2016-07-31 10:07:46','CRT',''),(521,'KHU 175','y',4,'KHOGEN','NEAR ABC GODOWN','','ranjit','2016-08-27 11:08:04','UPD','SANJIT'),(523,'KHU 176','y',4,'SANATOMBA','KESHAMPAT ','9856128335','Rajeev','2016-07-31 12:07:59','UPD',''),(524,'SANG131','y',3,'RAJU MISTRY','LAGAIRONG','9612894886','Daboi','2016-07-31 13:07:33','CRT',''),(525,'KHU 177','y',4,'ABUNGO','TERA LAKAM LEIRAK','7308162058','Rajeev','2016-07-31 14:07:08','CRT',''),(527,'KHU 178','y',3,'KH SUSHILA DEVI','KHURAI KONSAM LEIKAI, NEXT TO DUKAN.','+91 ','ranjit','2016-08-01 17:08:20','UPD',''),(529,'KHU 179','y',NULL,'L MONOJ KUMAR','KONGBA KHETRI LEIKAI NEAR NAHAROL MEIRA LAMJING CLUB','+91 9615887424','ranjit','2016-08-01 10:08:00','CRT','C/O L. RANJIT'),(530,'KHU180','y',NULL,'THOKCHOM INAOTON','KONGBA NINGTHOUJAM LEIKAI','9615622005/7085512198','Rajeev','2016-08-01 13:08:40','CRT','C/O SUNIL'),(531,'KHU181','y',NULL,'THOUNAOJAM ROMI','SOIBAM LEIKAI (M.L.A. IRABOT KI LEIRAK TA)','','Rajeev','2016-08-01 15:08:20','CRT','C/O SANJIT '),(532,'KHU 180','y',NULL,'ROBINDRO','TAOTHONG GROUND MANING','+91 8588805087','ranjit','2016-08-01 16:08:52','CRT','C/O RANJIT'),(533,'KHU 181','y',NULL,'THOUDAM GAUTAM','NAGAMAPAL SINGJUBUNG LEIRAK','+91 8259811355','Dijen','2016-08-02 10:08:43','CRT','C/O SANJIT '),(534,'KHU182','y',NULL,'LOKENDRO','IROISEMBA MOIRANGTHONG','8414929631','Dijen','2016-08-02 11:08:44','CRT','C/O PRADIP'),(535,'KHU 182','y',NULL,'KEISAM INDRAJIT','WANGKHEI, NEAR MM HR SEC SCHOOL','+91 9089396794','ranjit','2016-08-03 13:08:40','CRT','C/O RANJIT'),(536,'KHU 183','y',NULL,'ABUJAM BIKRAM','KEIBI MAKHA LEIKAI','+91 8132064624','ranjit','2016-08-03 15:08:46','CRT','STAFF'),(537,'SANG132','y',3,'DA SANATHOI','LEIPHAM KHUNOU','9077283702','Daboi','2016-08-03 16:08:42','CRT',''),(540,'KHU 184','y',NULL,'LEVI DANGMEI','NAMDULONG KHUMAN LAMPAK','+91 9612971689','ranjit','2016-08-03 18:08:24','CRT','C/O SANJIT'),(541,'KHU 186','y',NULL,'R.K ISACC','UKHRUL','+91 9402620108','ranjit','2016-08-03 19:08:50','CRT',''),(544,'KHU 185','y',NULL,'S IBEMHAL','DAIMOND TAILOR','+91 9862238750','ranjit','2016-08-04 19:08:08','CRT','C/O SANJIT'),(545,'KHU 187','y',4,'S IBEMHAL DEVI','POLO GROUND MANING, DIAMOND TAILOR','+91 9862238750','ranjit','2016-08-05 09:08:32','CRT','C/O SANJIT '),(546,'KHU 188','y',4,'PRAMO DEVI','LAMPHEL SUPER MARKET, TOWER BUILDING','+91 8794572808','ranjit','2016-08-05 09:08:36','CRT','C/O SANJIT '),(547,'KHU 189','y',4,'KHOMBI','MOIRANG KAMPU TINSID ROAD','+91 9856151786','ranjit','2016-08-05 09:08:44','CRT','C/O SANJIT '),(548,'KHU 190','y',4,'HUIREM MANGLEM','THANGMEIBAND HIJAM LEIKAI','+91 8259015216','ranjit','2016-08-05 09:08:29','CRT','C/O SUNIL'),(549,'KHU 191','y',4,'SURJIT','CHINGAMATHAK NEAR ROHINI SCHOOL, LANDMARK MONA BEAUTY PARLOUR','+91 8014856884','ranjit','2016-08-05 09:08:18','CRT','C/O PRADIP'),(550,'khu177','y',3,'GURUMAYUM KRISHNAKANTA / BUNG','NAGAMAPAL SINGJUBUNG LEIRAK','','ronal','2016-08-05 18:08:27','UPD','C/O SANJIT'),(551,'KHU 192','y',4,'TH SHYAMSUNDER','THANGMEIBAND YUMNAM LEIKAI, NEAR COMUNITY HALL','+91 9862903178','ranjit','2016-08-06 10:08:33','CRT','C/O SANJIT '),(566,'KHU 193','y',3,'BOBBY','BHEIGO HOTEL, WAHENG LEIKAI','+91 8732840301','ranjit','2016-08-06 10:08:15','CRT','C/O SANJIT'),(568,'KHU 194','y',3,'TH. ASHISH','TOP AWANG LEIKAI, THONGKHONG','+91 9089741757','ranjit','2016-08-07 11:08:20','CRT','C/O PRADIP'),(569,'KHU 195','y',4,'AJIT KHUYATHONG','KHUYATHONG TURNING POINT','+91 9863665544','suraj','2016-10-04 10:10:17','UPD','C/O SANJIT '),(570,'KHU 196','y',3,'TELEM IBUNGOCHOUBA','LAI WANGMA MAMANG LEIKAI','+91 9862199257','ronal','2016-08-08 12:08:56','UPD',''),(571,'KHU 197','y',NULL,'ASHANG','LAMPHEL SANA KEITHEL','+91 9862868448','ranjit','2016-08-08 17:08:20','CRT','C/O DINA'),(572,'SANG133','y',3,'KA RUPA MISTRY','HEINGANG','8732093999','Daboi','2016-08-08 17:08:43','CRT',''),(573,'SANG134','y',3,'SANGKAR','LAIRIK YENGBAM LEIKAI','9774475767','Daboi','2016-08-08 17:08:55','UPD',''),(574,'KHU 198','y',NULL,'TAMO RAMESH C/O JAYANANDA','POROMPAT','+91 9612353028','ranjit','2016-08-09 07:08:50','CRT',''),(575,'KHU 199','y',4,'KH LALIT','BAMON LEIKAI NAHABAM','+91 8729946726','ranjit','2016-08-09 13:08:53','CRT','C/O SANJIT'),(576,'khu 200','y',3,'SANATOMBA C/O MANAOTON','THANGMEIBAND SINAM LEIKAI NEAR POLICE OUTPOST','+91 8415919002','ronal','2016-08-09 14:08:18','CRT',''),(577,'KHU 201','y',4,'THONGBAM KULDEV','THONGJU FEIJA LEITONG','+91 9612508837','suraj','2016-08-10 13:08:45','CRT','C/O SUNIL'),(580,'KHU 202','y',3,'R.K BICKY','YAISKUL JANMASTHAN RADHAMANDOP SAWMILL','+91 9089441418','ranjit','2016-08-10 18:08:15','CRT','C/O SANJIT'),(583,'KHU183','y',3,'NONGTHOMBAM BIJEN','HEINGANG ','8014164336','ranjit','2016-08-11 13:08:56','UPD','C/O SUNIL'),(584,'KHU184','y',3,'CHONGTHAM IBOMCHA','KHURAI ANGOM LEIKAI','8415919658','ronal','2016-08-12 11:08:44','CRT',''),(585,'khu185','y',3,'PEBAM RANJIT','SAMUSANG LAMBUIKHONGNAKHONG NEAR CITY MONTESSORI SCHOOL','9774917514','ronal','2016-08-13 12:08:00','CRT','C/O SANJIT'),(587,'KHU 203','y',3,'SIMP INSTITUTE','PANGEI BAZAR','+91 9856575163','ranjit','2016-08-14 08:08:16','CRT','C/O PRADIP'),(588,'KHU 204','y',3,'OINAM MANI','KHURAI CHINGANGBAM LEIJAI','+91 9862296906','ranjit','2016-08-14 08:08:41','CRT','NEAR DR. BIJOY'),(589,'KHU 205','y',3,'IBO','SANGAKPHAM BAZAR','+91 87299549026','ranjit','2016-08-14 09:08:33','CRT','C/O SUNIL'),(590,'SANG135','y',3,'WANGKHEM IRABANTA','CHINGMEIRONG NEAR CLASSIC GRAND','9862103076','Daboi','2016-08-14 11:08:05','CRT',''),(592,'KHU 206','y',3,'NABACHANDRA IROISEMBA','IROISEMBA MAYAI LEIKAI','+91 9436026544 / 8014469008','ranjit','2016-08-14 13:08:28','CRT','C/O SUNIL'),(593,'KHU 207','y',3,'UMARJIT','KHONGMAN ZONE III EAST','+91 ','ranjit','2016-08-14 17:08:59','CRT','C/O SUNIL'),(598,'KHU186','y',3,'ROJEN ','SINGJAMEI CHINGAMAKHA OPP OJA UMAKANTA','','ronal','2016-08-17 18:08:03','CRT','C/O OJA UMAKANTA'),(600,'KHU187','y',3,'RK OJIT','SAGOLAND BIJOYGOVINDA NEAR NRL','9476513909','ronal','2016-08-18 11:08:01','CRT','C/O SUNIL'),(601,'SANG136','y',3,'EDAH KASAR C/O SUNNY SIR','NAGARAM','9862221189','Abochouba','2016-08-18 12:08:51','CRT',''),(607,'KHU 208','y',3,'ROSHNIKANT','KHURAI THINGOM LEIRAK','+91 7005606856','ranjit','2016-08-20 09:08:19','CRT','C/O SANJIT'),(608,'KHU190','y',3,'GURUMAYUM SHARATKUMAR','KHONGMAN MANGJIN OPP EIGYA CHAKSANG','9862022144','ronal','2016-08-20 13:08:39','CRT','C/O SAJIT'),(609,'SANG137','y',3,'MAMMA IBOPISAK','TERA TONGBAM LEIKAI','','Daboi','2016-08-22 10:08:43','CRT',''),(610,'khu191','y',3,'SOYAM SURJABORO','KONSA LEIKAI / CHINGJOIBI LEIRAK','9774106586','ronal','2016-08-22 12:08:18','CRT',''),(611,'KHU192','y',3,'DR.BIJOY','KHURAI LAISHRAM LEIKAI','8974883434','ronal','2016-08-23 09:08:10','CRT',''),(612,'KHU193','y',3,'N.TOLEN / MEMCHA','LUWANGSANBAM','9612905200','ronal','2016-08-23 15:08:35','UPD','C/O RANJIT'),(613,'khu194','y',3,'R.K. ANGOUSANA','KEISAMTHONG HODAM LEIRAK','9863153969','ronal','2016-08-25 17:08:12','UPD','C/O SANJIT'),(614,'KHU195','y',3,'P.CHANDRAKUMAR','HEINGANG, ACHANBIGEI MAYAI LEIKAI','','ronal','2016-08-26 11:08:23','CRT','C/O SUNIL'),(615,'SANG138','y',3,'E. KELEN C/O  ROMEO LABOUR','WABAGAI TERA PISAK','','Abochouba','2016-08-26 14:08:44','CRT',''),(616,'SANG139','y',3,'CHAOBA ','SANGAKPHAM BAZAR','','Daboi','2016-08-26 16:08:24','CRT',''),(617,'SANG 138','y',3,'L. ATHOUBA','LAIPHAM KHUNOU','','Daboi','2016-08-27 18:08:07','CRT',''),(618,'KHU 208','y',3,'TH HOMESHWOR','LAIRIKYENGBAM MAKHA LEIKAI','+91 9612144166','ranjit','2016-08-28 10:08:21','UPD','C/O L. RANJIT'),(619,'KHU209','y',3,'SURCHANDRA','URIPOK KHOISNAM LEIKAI','9436027959','Dijen','2016-08-30 07:08:38','CRT','C/O SANJIT '),(620,'KHU210','y',3,'DA INGOCHA','RIMS GYANE','+91 7085790347','Dijen','2016-08-30 08:08:17','CRT','C/O SANJIT'),(621,'khu196','y',3,'THOUDAM JUGINDRO','MALOM MAYAI LEIKAI NEAR LAIHARAOPHAM LAMPAK','9774270740','ronal','2016-08-30 10:08:06','CRT','C/O SANJIT'),(623,'khu197','y',3,'L.PREMCHAND','KWAKEITHEL LAISHRAM LEIKAI NEAR DRIVER SURANJOY','7085807834','ronal','2016-08-30 16:08:07','CRT','C/O SUNIL'),(632,'KHU 210','y',3,'MANORANJAN','URIPOK SINAM LEIKAI','+91 9774069317','ranjit','2016-09-01 09:09:54','UPD','C/O SANJIT'),(633,'KHU 219','y',4,'BUNGCHA','IROISHEMBA AWANG LEIKAI','+91 9612459905','suraj','2016-09-01 08:09:39','CRT','C/O SUNIL'),(634,'SANG 137','y',3,'DAMCHA','SAWONGBUNG','9856290283','Daboi','2016-09-01 10:09:27','CRT',''),(635,'SANG 139','y',3,'H. TIKENDRAJIT','ISHOK AWANG LEIKAI','8974612243','Daboi','2016-09-29 09:09:30','UPD','GARI AWANG LEIKAI NEAR H.RD SCHOOL'),(637,'KHU207','y',3,'DA EBUNGO','KAKWA SOROKHAIBAM LEIKAI NEAR LAI PHAOIBI LAMPAK near EMABOK KEINAHAL DUKAN','9862881399','ronal','2016-09-03 09:09:21','CRT','C/O PRADIP'),(639,'KHU206','y',3,'DR.BIMOL','KHURAI LAIKHULEMBI','8257976191','ronal','2016-09-03 10:09:34','CRT','C/O SUNIL'),(641,'KHU 211','y',3,'NANAO TONGBRAM','MANTRIPUKHRI NEAR UCO BANK','+91 9856116337','ranjit','2016-09-04 09:09:40','CRT','C/O SUNIL'),(642,'KHU 113','y',3,'NONGTHOMBAM KEM','KHURAI THINGOM LEIRAK, NEAR YSCCIC CLUB','+91 9862375562','ranjit','2016-09-04 10:09:26','CRT','C/O SUNIL'),(643,'kHU 214','y',3,'TAMPAKLEIMA','KAKWA BOROI MAKHONG','+91 8794379787','ranjit','2016-09-04 12:09:56','CRT','C/O SUNIL'),(644,'KHU 220','y',4,'INAO','ST JOSHEP SANGAIPOROU','+91 8974040622','suraj','2016-09-05 09:09:32','CRT','C/O SANJIT'),(645,'KHU 221','y',4,'IROM RAHUL SINGH','KYAMGEI MANING LEIKAI','+91 9615152513','suraj','2016-09-07 07:09:52','CRT','C/O RANJIT'),(646,'KHU 224','y',4,'AHEIBAM LOKEN SINGH','SINGJAMEI CHINGAMAKHA, NEAR SUMO HOTEL','+91 9856167500','suraj','2016-09-07 08:09:02','CRT','C/O SANJIT'),(647,'SANG 140','y',3,'A. SUNITIKUMAR','LALAMBUNG MAKHONG','','Daboi','2016-09-07 09:09:11','CRT',''),(648,'KHU198','y',3,'SORAISAM RATAN','KHURAI SAJOR LEIKAI','9612901249','ronal','2016-09-07 15:09:01','CRT','C/O RANJIT'),(649,'SANG 141','y',3,'ASHOK','NAGARAM B BLOCK','9862695574','Daboi','2016-09-07 17:09:17','CRT',''),(650,'SANG 142','y',3,'SUNNY SIR','MANTRIPUKHRI','','Daboi','2016-09-07 17:09:54','CRT',''),(651,'KHU199','y',3,'L.DOREN ( Asst. Register NIT)','NAGAMAPAL KANGJABI LEIRAK','9856084026','ronal','2016-09-08 09:09:27','CRT','C/O SUNIL'),(653,'khu211','y',4,'L.MANISANA','URIPOK SORBON THINGEL','+91 9612346331','ronal','2016-09-09 10:09:46','CRT','C/O SANJIT'),(654,'KHU218','y',4,'LOYASANA','LAMSHANG BAZAR, NEAR PRAJA HIGH SCHOOL','+91 8974669043','suraj','2016-09-12 09:09:51','UPD','C/O PRADIP'),(656,'KHU 216','y',3,'DALMIA','COMPANY','+91','ranjit','2016-09-09 13:09:12','CRT','C/O ADMIN'),(657,'KHU200','y',3,'LAITONJAM HEMAN','KHURAI KAONSAM LEIKAI','+91 8974498527','ranjit','2016-09-09 16:09:43','CRT',''),(658,'KHU 225','y',4,'TOLEM KIRANKUMAR','KHURAI CHAITHABI LEIRAK','+91 7085944100','suraj','2016-09-10 15:09:41','CRT','C/O SUNIL'),(659,'SANG 143','y',3,'ELANGBAM IMOCHA','ELANGBAM LEIRAK ACHOUBA','','Daboi','2016-09-12 14:09:08','CRT',''),(660,'KHU219','y',3,'RAJESHROY','LAIRIKYENGBAM MAKHALEIKAI','9862551587','ronal','2016-09-12 14:09:52','CRT','C/O SUNIL'),(661,'KHU220','y',3,'H.SANATOMBA','KEIBI','8414912025','ronal','2016-09-13 10:09:55','CRT','C/O PRADIP'),(662,'KHU 222','y',4,'THOUDAM GOPAL','KHABAM LAMKHAI, NEAR LAI HARAOBAM AWANG LEIKAI','+91 8014746035','suraj','2016-09-14 09:09:32','CRT','C/O SANJIT '),(663,'KHU 223','y',4,'ANOUBAM RANI','URIPOK BACHASPATI LEIKAI','+91 8794469583','suraj','2016-09-14 13:09:37','CRT','C/O RANJIT'),(664,'KHU226','y',NULL,'SUNDER','TERA OPP MODEL SCHOOL','8575545585','ranjit','2016-09-15 12:09:44','UPD','C/O SANJIT '),(665,'KHU 218','y',3,'BIMOL MISTRY','LAMSANG POLICE STATION','+91 9856979572','ranjit','2016-09-15 12:09:33','CRT','C/O PRADIP'),(666,'SANG 144','y',3,'KIRAN MISTRY','KEIRANG','','Daboi','2016-09-15 14:09:14','CRT',''),(667,'SANG 145','y',3,'PILOT','HEINGANG MAKHA LEIKAI','8730029028','Daboi','2016-09-15 16:09:07','CRT',''),(668,'KHU 226','y',4,'MAJOR RAMOS','NAGARAM NEAR EAGLE SCHOOL LEIRAK','+91 9436011842','suraj','2016-09-16 12:09:56','CRT','C/O SANJIT'),(669,'KHU 227','y',4,'INAOCHA','SANGAIPOIRU, MUSHROOM FIRM','+91 9856213731','ranjit','2016-09-19 10:09:15','CRT','C/O SANJIT '),(670,'KHU 228','y',3,'DA ARUN','CHINGAMAKHA NINGTHOUJAM LEIKAI','+91 8974054487','ranjit','2016-09-21 15:09:19','CRT','C/O ADMIN'),(671,'SANG 146','y',3,'BILASH','KAGEMPALI NIGOM LEIRAK','8974006499','Daboi','2016-09-22 16:09:32','CRT',''),(672,'KHU229','y',NULL,'P. KHABA','KEISAMTHONG ELANGBAM LEIKAI ','7005608622 / 9089646295 ','Dijen','2016-09-22 16:09:55','CRT','C/O L.RANJIT'),(674,'KHU 230','y',3,'MUTUM MANI','THOUBAL BABU BAZAR ','+91 8131892909','Dijen','2016-09-23 08:09:17','UPD','C/O SANJIT '),(675,'KHU231','y',3,'LAIRANLAKPAM BASANTI DEVI','KAKWA PUKHRI ACHOUBA OPPOSITE SHOPPING MALL','8794003021','Dijen','2016-09-23 08:09:13','CRT','C/O PRADIP'),(677,'KHU 231','y',4,'OKRAM MANIRAM','OKRAM CHUTHEK, OKRAM PHARMACY','+91 9856252164','suraj','2016-09-23 12:09:19','CRT','C/O PRADIP'),(678,'SANG 147','y',3,'WAKABAM RUPACHANDRA','LAIRIK YENGBAM LEIKAI','','Daboi','2016-09-23 13:09:03','CRT',''),(679,'SANG 148','y',3,'HIDAM IBOCHA','SAMUROU MAKHA LEIKAI NEAR NONGTHANG LEIMA LAI','8974377459','Daboi','2016-09-24 09:09:52','CRT',''),(680,'KHU 232','y',4,'OKRAM INAO SINGH','OKRAM CHUTHEK','+91 8258926565','suraj','2016-09-24 10:09:18','CRT','C/O PRADIP'),(681,'KHU 233','y',4,'MOIRANGTHEM HOMEN ','SINGJAMEI MAKHA SOROKHAIBAM LEIKAI, LP SCHOOL DAOJI','+91 9856083445','suraj','2016-09-24 12:09:04','CRT','C/O SANJIT'),(682,'SANG 149','y',3,'A. SURJIT','LAIRIK YENGBAM LEIKAI','','Daboi','2016-09-26 09:09:51','CRT',''),(683,'KHU 234','y',4,'OINAM HEMANTA','SINGJAMEI MAKHA OINAM THINGEL LEIKAI, LAIREMBI LAMPAK','+91 9436283947','suraj','2016-09-27 09:09:55','CRT','C/O PRADIP'),(684,'KHU 235','y',3,'NINGTHOUJAM CHOUDARY','PHAYENG MAKHA LEIKAI','8014560693','Dijen','2016-09-27 14:09:21','CRT','C/O SANJIT'),(685,'KHU 236','y',3,'RAJEN SINGH','KHURAI SAJOR LEIKAI NEAR K.S.W. CLUB','9774774237','Dijen','2016-09-30 08:09:00','CRT','C/O SANJIT'),(686,'SANG 150','y',3,'T.K LAL','CHINGMEIRONG NEPALI BUSTI','9612779304','Daboi','2016-09-30 10:09:39','CRT',''),(690,'SANG 153','y',3,'THANGJAM NAOBA','CHINGMEIRONG MAMANG LEIKAI','','Abochouba','2016-10-03 11:10:22','CRT',''),(691,'KHU 237','y',4,'RK PRADIP','THANGMEIBAND HIJAM DEWAN LEIKAI','+91 9856325520','suraj','2016-10-04 14:10:23','CRT','C/O SANJIT '),(692,'KHU 238','y',3,'DA SUBASH','KHABEISHOI 7TH M.R.','9612154649','Dijen','2016-10-04 14:10:57','CRT','C/O SANJIT'),(695,'KHU240','y',3,'AMIT C/O SANJIT','KHURAI THOUDAM LEIKAI','7005404677','Dijen','2016-10-05 09:10:04','UPD','C/O SANJIT'),(696,'KHU241','y',3,'RADHESHYAM','KEISAMTHONG AHANTHEM LEIKAI NEAR SBI ATM','8014275829','Dijen','2016-10-05 11:10:30','CRT','C/O SANJIT'),(697,'KHU242','y',3,'K.PUTHANG ','MAKOKCHING BAPTISH CHURCH BUILDING','+91','Dijen','2016-10-05 12:10:06','CRT','C/O MAMMA MANGI'),(698,'KHU 330','y',4,'SHYAMO ','KYAMGEI MANING LEIKAI NEAR IROM RAHUL SINGH','+91 7308911265','Dijen','2016-10-05 14:10:53','UPD','C/O RANJIT'),(703,'KHU 239','y',4,'WASHIDUR, ADVOCATE','MANTRIPUKHRI','+91 9862022492','suraj','2016-10-06 09:10:13','CRT','C/O DINA'),(704,'KHU 242','y',3,'APOLLO TYRE (JOHN)','SANGAIPOROU MAMANG LEIKAI','8731998112','Dijen','2016-10-07 06:10:43','UPD','C/O SUNIL'),(705,'KHU 244','y',3,'SEITYABATI','NAHARUP AWANG LEIKAI','9856152536','Dijen','2016-10-07 06:10:47','CRT','C/O RANJIT'),(706,'KHU245','y',3,'ABDUL HELIM','KEIKHU MANING LEIKAI NEAR KIDS GARDEN KONGBA ROAD','9856897386','Dijen','2016-10-07 09:10:38','CRT','C/O SUNIL'),(707,'KHU246','y',3,'L.LEMBA SINGH','LILONG SHANTIPUR','9856246344','Dijen','2016-10-07 16:10:27','CRT','C/O PRADIP'),(708,'KHU 247','y',3,'AYEKPAM RUPO SINGH','KONGBA LEISHARM LEIKAI','8974496470','Dijen','2016-10-08 08:10:06','UPD','C/O RANJIT'),(710,'KHU 248','y',3,'TOMBA C/O SANJIT','LAMLAI BAZAR','+91','Dijen','2016-10-09 13:10:32','CRT','C/O SANJIT '),(711,'KHU 240','y',NULL,'DONGSUM','DONGSUM','','suraj','2016-10-11 09:10:17','CRT','C/O P CHONLOI'),(712,'SANG 154','y',3,'M. TOMBI','LUWANG SABAM','7085307437','Daboi','2016-10-11 10:10:46','CRT',''),(713,'SANG 155','y',3,'GUINAI','NAGARAM','8732880940','Daboi','2016-10-11 11:10:07','CRT',''),(714,'SANG 156','y',3,'SUNIL WORKSHOP SANGAKPHAM','KONGAMPAT','','Daboi','2016-10-11 11:10:24','CRT',''),(715,'KHU 245','y',4,'HEMANTA','RAIGAIRONG','+91 9856142200','suraj','2016-10-11 13:10:02','CRT','C/O SUNIL'),(716,'SANG 157','y',3,'WAIKHOM AGU','NONGMEIBUNG OPP ANAND ACADAMY','8732054783','Daboi','2016-10-11 14:10:27','CRT',''),(717,'KHU 249','y',3,'INGOCHA','SINGJAMEI KHSETRI LEIKAI','8415922037 / 9089362609','ranjit','2016-10-12 09:10:09','CRT','C/O DINAMANI'),(718,'KHU 246','y',4,'LAISHRAM CHANDRAJIT','KHURAI KONGPAL LAISHRAM LEIKAI','+91 7005682091','suraj','2016-10-13 08:10:25','CRT','C/O SANJIT '),(719,'KHU 250','y',4,'KHOGEN UCHIWA','UCHIWA HANGUN MANAK','+91 8413962233','suraj','2016-10-13 13:10:44','CRT','C/O SANJIT'),(720,'KHU 251','y',3,'L.PREMKUMAR','KONGBA LAIKHURAM LEIRAK','9615321598','Dijen','2016-10-13 14:10:23','CRT','C/O SUNIL'),(721,'KHU 252','y',4,'NONGTHONGBAM INAOBI','ISKON MANING','+91 9612463153','suraj','2016-10-17 12:10:14','CRT','C/O SUNIL'),(722,'KHU 253','y',4,'ROMESH','CHANGANGEI','+91 9402049843','suraj','2016-10-17 15:10:43','CRT','C/O SANJIT'),(723,'KHU 254','y',4,'DHANABIR','PALACE COMPOUND NEAR PRABHABATI GYM','+91 9856024055','suraj','2016-10-18 09:10:13','CRT','C/O SUNIL'),(724,'KHU 255','y',4,'PREMI','LAIRIKYENGBAM LEIKAI','+91 9612144166','suraj','2016-10-18 11:10:34','CRT','C/O SANJIT '),(725,'KHU 256','y',4,'KH ANUTAM','SEKMAI BAZAAR','+91 9862125631','Dijen','2016-10-22 13:10:12','CRT','C/O DINA'),(726,'KHU 257','y',4,'PUYAM BIREN','SINGJAMEI OINAM THINGEL','+9109862722469','Dijen','2016-10-22 15:10:47','CRT','C/O PRADIP'),(727,'KHU 258','y',4,'RK BROJEN','NAMBOL ISHOK CONSTRUCTION PLACE GHARI AWANG LEIKAI','+91 8974612243','Dijen','2016-10-22 16:10:09','UPD','C/O SUNIL'),(728,'KHU 259','y',NULL,'LAISHRAM JITEN SINGH','LAIPHAM KHUNOU MAKHA LEIKAI','8974523481','Dijen','2016-10-23 07:10:27','CRT',''),(732,'KHU 263','y',4,'RAJEN EX MLA','PATSOI','+91 8131866952','suraj','2016-10-23 12:10:03','CRT','C/O PRADIP'),(733,'KHU 356','y',4,'DR RAJEN SINGH','POROMPAT. DELIVERY LANDMARK, IMPHAL COLLEGE OPPOSITE.','+91 9863137100','suraj','2016-10-24 09:10:56','UPD','C/O SUNIL'),(734,'KHU 360','y',3,'LAITAM ROMA','KONGPAL NINGTHOUBUNG','9862924601','Dijen','2016-10-24 15:10:28','CRT',''),(741,'KHU 243','y',3,'KHANGEMBAM TOMCHOU','KONGPAL KHAIDEM LEIKAI','+91 9856978844','ranjit','2016-10-26 10:10:37','CRT','C/O SUNIL'),(742,'KHU 357','y',3,'KHANGJAKPHAM TOMBA ','SINGJAMEI CHINGAMATHAK NEAR ZEMON GAS','+91 9862945839','suraj','2016-10-27 16:10:52','CRT','C/O SUNIL'),(754,'KHU 260','y',3,'PRADIP KEISAMTHONG','KEISAMTHONG ELANGBAM LEIKAI, NEAR GIRL HIGH SCHOOL','+91 9862834518','suraj','2016-10-28 09:10:53','UPD','C/O SANJIT'),(755,'KHU 261','y',4,'INTRINS','LILONG HAOREIBI AWANG LEIKAI','8575164637','Dijen','2016-10-29 09:10:24','UPD','C/O DINA'),(756,'KHU 262','y',3,'USHAM ROBINCHANDRA','KHURAI THINGOM LEIRAK, LAI HARAOPHAM','+91 8014024246','ranjit','2016-10-29 14:10:22','CRT',''),(757,'KHU 264','y',4,'PIYO MISTRY','BAMON LEIKAI NEAR ASHU CLUB','8014051934','Dijen','2016-11-04 10:11:53','CRT','C/O SUNIL'),(758,'SANG 158','y',3,'KA SUNDER','KAIRANG THONGMAKHONG','9856562681','Daboi','2016-11-05 12:11:38','CRT',''),(759,'KHU 358','y',NULL,'NINGTHOUJAM MANIMOHON SINGH','MOIRANG KAMPU KHEWA BAZAR','+91 9856563347','suraj','2016-11-09 13:11:16','CRT',''),(760,'KHU 359','y',3,'JOHN ','SANGAKPHAM, POUMAI COLONY CHURCH','+91  8731097886','suraj','2016-11-09 15:11:22','CRT','C/O RABINDRAJIT'),(761,'KHU 265','y',3,'MOIRANGTHEM IBOMCHA ','SEKTA AWANG LEIKAI','8131829645','Dijen','2016-11-10 09:11:10','CRT',''),(762,'KHU 266','y',4,'SANTA','KHUMAN LAMPAK NEAR RAGAIRONG','8794964588','Dijen','2016-11-10 11:11:03','CRT','C/O SANJIT'),(763,'KHU 267','y',3,'PH SURJIT','LAMLAI NONGADA','','Dijen','2016-11-10 15:11:17','CRT',''),(764,'SANG 159','y',3,'WAKABAM RAMANANDA','LAIPHAM KHUNOU','9856138295','Daboi','2016-11-11 09:11:54','CRT',''),(766,'KHU 361','y',3,'KONSAM TOMBA ','KHURAI KONSAM LEIKAI','+91 9612597915','Dijen','2016-11-12 08:11:23','CRT','WALKIN'),(767,'KHU 268','y',4,'HEROJIT','LAMBOI KHONGNANGKHONG MAYAI LEIKAI','9774917514','ranjit','2016-11-12 13:11:25','CRT','C/O SUNIL'),(768,'SANG 151','y',3,'RK RAJENDRA C/O NAOCHA','SALANTHONG NANDREIBAM LEIKAI','9435381969','Daboi','2016-11-12 13:11:06','CRT',''),(769,'KHU 269','y',3,'A. SOCHEN','SAINIK SCHOOL','9612628638','ranjit','2016-11-12 13:11:19','CRT',''),(770,'KHU 270','y',4,'BULU','SERICULTURE DEPT WANGKHEI','8794420038','Dijen','2016-11-14 14:11:10','CRT','C/O SANJIT'),(771,'KHU 271','y',3,'L.GAMESHWAR SINGH','KONGPAL NINGTHOUBUNG LEIKAI','9862758593','suraj','2016-11-15 09:11:18','CRT',''),(772,'KHU 272','y',3,'GOBIN C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:47','CRT','C/O ADMIN'),(773,'KHU 273','y',3,'ANITA C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:48','CRT','C/O ADMIN'),(774,'KHU 274','y',3,'KHADRAKPA C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:26','CRT','C/O ADMIN'),(775,'KHU 275','y',3,'CHANDRAMANI C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:10','CRT','C/O ADMIN'),(776,'KHU 276','y',3,'ANJU C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:04','CRT','C/O ADMIN'),(777,'KHU 277','y',3,'BOBY C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:43','CRT','C/O ADMIN'),(778,'KHU 278','y',3,'NANAO C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:34','CRT','C/O ADMIN'),(779,'KHU 279','y',3,'APPU C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:20','CRT','C/O ADMIN'),(780,'KHU 280','y',3,'SACHINASE C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:07','CRT','C/O ADMIN'),(781,'KHU 281','y',3,'RAHUL C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:00','CRT','C/O ADMIN'),(782,'KHU 282','y',3,'BIJOY C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:39','CRT','C/O ADMIN'),(783,'KHU 283','y',3,'HARIDAS C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:39','CRT','C/O ADMIN'),(784,'KHU 284','y',3,'UMESH C/O TAMO NEERAJ','THANGMEIBAND','+91','ranjit','2016-11-15 11:11:18','CRT','C/O ADMIN'),(785,'KHU 285','y',4,'KH SASHIKUMAR','7th MR KHABEISHOI','','suraj','2016-11-15 12:11:58','CRT','C/O SANJIT'),(786,'1125','y',3,'INGOCHOUBI GURU','KAIRANG','7005295835','Abochouba','2016-11-15 13:11:06','UPD',''),(787,'KHU 286','y',3,'HEMJIT','KWAKEITHEL','+91 7005634116','ranjit','2016-11-16 14:11:34','CRT','C/O SANJIT'),(795,'KHU 287','y',4,'MOIRANGTHEM BROJEN','KWAKEITHEL THOUNAOJAM LEIKAI','+91 9856733053','suraj','2016-11-16 16:11:19','CRT','C/O SANJIT'),(796,'KHU 288','y',3,'KH BASANTA','KHUYATHONG PUKHRI ACHOUBA MAPAL','+91 8974839690','suraj','2016-11-17 15:11:55','CRT','C/O ADMIN'),(797,'KHU 289','y',3,'WAHENGBAM ANESH','SAYANG','+91','suraj','2016-11-17 18:11:43','CRT','C/O ARUN A'),(798,'KHU 290','y',3,'WAHENGBAM NIRANJAN','SAYANG','+91','suraj','2016-11-17 18:11:45','CRT','C/O ARUN A'),(799,'KHU 291','y',3,'S NIRMALA','SAYANG','+91','suraj','2016-11-17 18:11:19','CRT','C/O ARUN A'),(803,'KHU 301','y',3,'TARUNA ASHEM','SAYANG','+91','suraj','2016-11-17 19:11:05','CRT','C/O ARUN A'),(804,'KHU 302','y',3,'WAHENGBAM TOMBI','SAYANG','+91','suraj','2016-11-17 19:11:20','CRT','C/O ARUN A'),(805,'KHU 303','y',3,'ARUN ASHEM','SAYANG','+91','suraj','2016-11-17 19:11:03','CRT','C/O ARUN A'),(806,'KHU 304','y',3,'TAKHELLAMBAM NABACHANDRA','SANGAIPOROU MAMANG LEIKAI','+91 9863789544','ranjit','2016-11-18 11:11:21','CRT','C/O SUNIL'),(810,'SANG 161','y',3,'JOHN PAMEI','PAMEI COLONY','8731097886','Daboi','2016-11-18 12:11:06','CRT',''),(811,'kHU 305','y',3,'NAHAKPAM RATAM','ACHANBIGEI AKHAM LEIRAK','+91 8974884194','ranjit','2016-11-18 13:11:58','CRT','C/O SUNIL'),(812,'KHU 306','y',3,'R.K (O) SURJAMANI','KHURAI CHAITHABI LEIRAK','+91','ranjit','2016-11-18 18:11:33','CRT','C/O ADMIN'),(813,'KHU 307','y',3,'MR. DOLEN','KHURAI CHAITHABI LEIRAK','+91','ranjit','2016-11-18 18:11:28','CRT','C/O ADMIN'),(814,'KHU 308','y',3,'R.K BHOGENSANA','KHURAI CHAITHABI LEIRAK','+91','ranjit','2016-11-18 18:11:07','CRT','C/O ADMIN'),(815,'KHU 309','y',3,'MAYENGBAM BIRAMANGOL','KEISAMTHONG ELANGBAM LEIKAI, NEAR COMMUNITY HALL','+91 7005672164','suraj','2016-11-19 15:11:07','CRT','C/O SUNIL'),(816,'1126','y',3,'BEN ','mantripukhri','7045882436','Abochouba','2016-11-21 10:11:36','CRT',''),(827,'KHU 292','y',4,'OINAM CHANDRA SINGH','ISHOK MAKHA LEIKAI, MANINIG ROAD','+91 9615834040','suraj','2016-11-21 12:11:00','CRT','C/O SUNIL'),(828,'1127','y',3,'Aunty Abhi','PAMEI COLONY','8974421795','Daboi','2016-11-22 09:11:06','UPD',''),(834,'KHU 310','y',3,'BN & SONS ','SAYANG','+91','ranjit','2016-11-21 16:11:38','CRT','C/O ADMIN'),(835,'KHU 389','y',NULL,'M RANJU','MOIRANGKAMPU NEAR KOMBIREI GARDEN','+91 8014922909','suraj','2016-11-22 08:11:03','CRT','C/O GOURO'),(836,'KHU 293','y',NULL,'RAMLAL','SINGJAMEI CHINGAMAKHA ','+91 9089310532','suraj','2016-11-23 10:11:40','CRT','C/O ADMIN'),(837,'KHU 311','y',3,'MAXSON C/O BASANTA','KHUYATHONG PUKHRI ACHOUBA MAPAL','+91','ranjit','2016-11-23 11:11:27','CRT','C/O ADMIN'),(838,'KHU 312','y',3,'SOVAPATI C/O BASANTA','KHUYATHONG PUKHRI ACHOUBA MAPAL','+91','ranjit','2016-11-23 12:11:01','CRT','C/O ADMIN'),(839,'KHU 294','y',NULL,'KENEDY C/O UNCLE RANG MISTRY','KHABAM LAMKHAI','+91 8974917116','Dijen','2016-11-24 08:11:56','CRT','C/O UNCLE RANG PAUSIBA MISTRY'),(840,'KHU 295','y',4,'NINGOMBAM KIRANJIT SINGH','KHONGMAN ZONE III','+91 8974219667','suraj','2016-11-25 12:11:12','CRT','C/O SUNIL'),(841,'KHU 296','y',NULL,'LOUREMBAM RAJANIBALA DEVI','HAOBAM MARAK LOUREMBAM LEIKAI, NEAR LAIREMBI SICO GROUND','+91 9856850169','suraj','2016-11-26 12:11:25','UPD','C/O ADMIN'),(843,'KHU 313','y',3,'HOME DECORA','CHECKON','+91 ','Dijen','2016-11-26 17:11:25','CRT','C/O ADMIN'),(844,'KHU 314','y',3,'TOIJAM RADHA (KHASI)','KONGBA KHUNOU NEAR STANDARTH COLLEGE','9436812510','Dijen','2016-11-28 15:11:43','CRT',''),(845,'KHU 315','y',3,'MADAM GANGTE','WANGKHEI THANGALPAT','+91 9612904955','suraj','2016-11-29 15:11:27','CRT','C/O SANJIT '),(846,'SANG 162','y',3,'MAIBAM SHAKHENBI','LAIPHAM KHUNOU MAIBAM LEIRAK','','Daboi','2016-11-30 12:11:46','CRT',''),(847,'SANG 163','y',3,'MARRY KOM','LANGOL GAME VILLAGE','9862839960','Daboi','2016-12-02 16:12:24','UPD',''),(848,'SANG 164','y',3,'MAIBAM RAMANANDA','LAIPHAM KHUNOU','','Daboi','2016-12-03 11:12:17','CRT',''),(849,'SANG 165','y',3,'ARIBAM SANDEEP','LAIRIK YENGBAM LEIKAI','8014827951','Daboi','2016-12-03 11:12:06','CRT',''),(850,'KHU 316','y',4,'JIMMY TOKPAM','NONGMEIBUNG','7508955749','Dijen','2016-12-03 11:12:18','CRT','C/O SANJIT'),(851,'SANG 166','y',NULL,'TAMO ARUN',' THAMEIBAND','9436021925','Daboi','2016-12-03 12:12:05','CRT',''),(852,'KHU 317','y',3,'MAMMA GOURO MISTRY','KHURAI KONSAM LEIKAI','8014506289','suraj','2016-12-03 17:12:22','CRT',''),(853,'KHU 318','y',4,'BIKRAMJIT','KONGPAL CHANABAM LEIRAK NEAR DR BIREN','9863987228','suraj','2016-12-05 10:12:53','CRT','C/O SUNIL'),(854,'KHU 297','y',4,'SWEETY','NAGARAM','+91 8974910291','suraj','2016-12-05 10:12:09','CRT','C/O SUNIL'),(855,'KHU 298','y',4,'SAPAM GOPEN','BAMOL LEILAI NAHABAM LAIRAK','+91 9774677641','suraj','2016-12-05 10:12:44','CRT','C/O SUNIL'),(863,'KHU 319','y',4,'NABAKESHOR','BAMON LEIKAI','9436837500','suraj','2016-12-05 13:12:53','CRT','C/O SUNIL'),(864,'SANG 167','y',3,'NG AMRITA GOPAL','THAMEIBAND LILASING KHONGNANGKHONG','9863195350','Daboi','2016-12-07 13:12:27','CRT',''),(867,'KHU 323','y',3,'DR. AKOIJAM DIJENDRA','CHINGAMAKHA MAISNAM LEIKAI, MAIBAM LEIRAK','+91 7005345768','Dijen','2016-12-08 11:12:05','CRT','C/O ADMIN'),(868,'KHU 324','y',4,'BROJEN','CHAITHABI LEIRAK','','Dijen','2016-12-11 10:12:45','CRT','C/O SANJIT '),(869,'KHU 325','y',3,'TH LOKESHORE (SPEAKER)','SAGOLMANG COMMUNITY HALL','+91 8575549468','Dijen','2016-12-11 12:12:04','CRT',''),(871,'KHU 326','y',3,'MEDAM NAOTENESHORI (MEGISTRATE)','SOGOLBAND MEINO LEIRAK','+91 7005563543','suraj','2016-12-13 16:12:08','CRT','C/O ADMIN'),(872,'KHU 322','y',3,'KANGABAM JOHN','KEISAMPAT KANGABAM LEIKAI','+91 ','ranjit','2016-12-13 17:12:33','CRT','C/O SANJIT'),(873,'SANG 168','y',3,'POREI THOUNAOJAM','SAGOLBAND INGUDUM LEIRAK','9774266299','Daboi','2016-12-14 12:12:00','CRT',''),(874,'KHU 327','y',4,'G.A. KHELA SHARMA','BRAMHAPUR GURU ARIBAM LEIKAI BAMON LEIKAI THUMBA THONG','9612123884','suraj','2016-12-15 09:12:39','UPD','C/O SUNIL'),(875,'KHU 328','y',3,'DA TARAKESHWOR','PISHUM OINAM LEIKAI','+91 ','Dijen','2016-12-15 10:12:01','CRT','C/O ADMIN'),(876,'KHU 329','y',4,'THOUDAM JOHNY','PISHUM OINAM LEIKAI','+91 9436404282','Dijen','2016-12-15 10:12:15','CRT','C/O SANJIT '),(877,'SANG 170','y',3,'NGASEPAM IBOHAL','LAIPHAM KHUNOU MAYAI LEIKAI','8974143805','Daboi','2016-12-21 13:12:19','CRT',''),(878,'SANG 171','y',3,'NONI MOTUM','LALAMBUNG MAKHONG NEAR BASKETBALL COURT','08801117662','Daboi','2016-12-26 11:12:42','CRT',''),(879,'KHU 362','y',4,'AKHOLU','RAIGARONG','+91 9436891439','Dijen','2016-12-30 16:12:46','CRT','C/O SANJIT'),(880,'KHU 331','y',3,'KUNJO','KYOYATHONG NEAR ANIMAL GYM','+91 9436036736','Dijen','2017-01-02 13:01:56','CRT','C/O SUNIL'),(881,'KHU 332','y',3,'DEVEV','KHONGMAN MONGJING','+91 9862814019','Dijen','2017-01-02 13:01:46','CRT','C/O SUNIL'),(882,'KHU 333','y',3,'KONSAM DINAMANI','JN HOSPITALOPP: SHARMILA SHANG','+91 ','Dijen','2017-01-02 13:01:23','CRT','C/O SANJIT'),(883,'KHU 335','y',3,'OINAM TOMBI','SINGJAMEI OINAM THINGEL','+91 9862613706','Dijen','2017-01-02 13:01:02','CRT','C/O SANJIT '),(884,'KHU 336','y',4,'DILIP','SAGOLBAND MOIRANG LEIRAK MACHIN OPP RANJANA EMBOIDARY','8794631203','suraj','2017-01-05 10:01:40','CRT','C/O SANJIT '),(885,'255','y',3,'KAKA JUGESHWOR','D.M COLLEGE GATE','','Abochouba','2017-01-07 08:01:01','UPD',''),(886,'KHU 337','y',4,'CHIROM KONIKA','CHANGANGEI UCHEKON','9863309373','suraj','2017-01-07 11:01:21','UPD','C/O SANJIT'),(887,'KHU 338','y',NULL,'GET WELL SCHOOL','HAOTAL ','+91 8132856942','suraj','2017-01-10 14:01:56','CRT',''),(888,'KHU 339','y',3,'RISIKESH SHARMA','KEISHAMPAT LEIMAJAM LEIKAI NEAR DIRECTOR BIRA','9862005710','Dijen','2017-01-11 15:01:10','CRT',''),(889,'KHU 340','y',3,'IRABANTA','GHARI NEAR AJAD SCHOOL','+919774158775','Dijen','2017-01-12 12:01:39','CRT','C/O ADMIN'),(890,'KHU 341','y',3,'KEISAM SANATOMBA','THAMEIBAND WAITHAM LEIRAK','8415919002','Dijen','2017-01-13 12:01:33','CRT',''),(891,'KHU 342','y',3,'RK LAKSANA','DEWALAND','9856087169','Dijen','2017-01-17 12:01:16','CRT',''),(892,'KHU 343','y',3,'N.G. AMUBA C/O RAJINIBALA','SAGOLBAND ORIENTAL COLLEGE','7423842537','Dijen','2017-01-21 12:01:50','UPD','C/O KA IBOTOMBI'),(893,'KHU 344','y',4,'HIDANGMAYUM SANAMACHA SHARMA','NAOREMTHONG ','9089194643','Dijen','2017-01-18 14:01:48','CRT','C/O SUNIL'),(894,'KHU 345','y',3,'MADAM SHARDA','KWAKEITHEL  AKHAM LEIKAI','9612902083','Dijen','2017-01-18 14:01:59','CRT','C/O ADMIN'),(895,'KHU 346','y',4,'SINAM ROSITA','KHURAI THINGOM LEIRAK','7005606856','Dijen','2017-01-19 09:01:46','CRT','C/O SUNIL'),(896,'KHU 347','y',4,'YUMKHAM INAOCHA','LAIRIK YENGBAM MAYAI LEIRAK','7005242697','Dijen','2017-01-19 09:01:26','CRT','C/O SUNIL'),(897,'KHU 348','y',3,'S GEETCHANDRA','CHINGAREL TEJPUR','9856529455','ranjit','2017-01-27 15:01:45','UPD','WALK IN'),(898,'KHU 349','y',3,'N SHYAM','NUNGOI','+91 9856944315','ranjit','2017-01-20 18:01:47','CRT','NSKDES BOARDING SCHOOL, NUNGOI, WALK IN'),(899,'KHU 350','y',3,'SALAM YAIMA','THANGMEIBAND HIJAM LEIKAI','+91 98625002143','ranjit','2017-01-23 10:01:49','CRT','C/O SUNIL'),(901,'SANG 172','y',3,'SHINING JAJO','PAMEI COLONY ','8119931688','Abochouba','2017-01-23 11:01:46','CRT',''),(902,'SANG 173','y',3,'RK VENAM','SINGJAMEI SAPAM LEIKAI','8118903895','Abochouba','2017-01-23 12:01:00','CRT',''),(903,'KHU 351','y',4,'KANTA','KHONGMAN MANGJIN','7085796299','Dijen','2017-01-25 14:01:37','CRT','C/O SANJIT'),(904,'KHU 352','y',3,'JINESH ','HAOTAL S.V GETWELL','+91 9862925948','Dijen','2017-01-25 16:01:47','CRT','WALK IN'),(905,'KHU 353','y',3,'REYAS','KEIRANG','9615927386','Dijen','2017-01-27 10:01:37','CRT',''),(906,'KHU 354','y',3,'NONGTHONGBAM JITEN','KHURAI CHINGANGBAM LEIKAI','8414070653','Dijen','2017-01-27 11:01:29','CRT',''),(910,'KHU 365','y',4,'TARAOBUNG IBUNGO','URIPOK','','Dijen','2017-01-28 08:01:09','CRT','C/O SANJIT'),(911,'KHU 355','y',3,'KA PHULINDRO','NEW CHECKON','+91 9862282202','ranjit','2017-02-01 10:02:35','CRT','C/O ADMIN'),(915,'KHU 367','y',3,'T NEPOLEAN','KHURAI KONGPAL CHINANGBAM LEIKAI','+91 9862298379','ranjit','2017-02-01 17:02:52','CRT','C/O DR. BIJOY'),(916,'SANG172','y',3,'KHOIBAM JOHN','LAIPHAM KHUNOU MANING LEIKAI','9863210826','Daboi','2017-02-03 09:02:34','CRT',''),(917,'KHU 368','y',3,'N.RAMANANDA SINGH','CHINGMEIRONG MANING LEIKAI ( NEAR PUKHRI ACHOUBA)','9436892052','Dijen','2017-02-06 09:02:42','CRT',''),(918,'SANG 174','y',3,'RABINDRAJIT STAFF','LAIRIK YENGBAM LEIKAI','','Daboi','2017-02-06 12:02:41','CRT',''),(919,'KHU 369','y',3,'WAHENGBAM ROMA','PHUKHAO','8132048228','Dijen','2017-02-06 13:02:56','CRT','WALKIN'),(920,'SANG 175','y',3,'NGANGBAM ADITIYA','WAHENGBAM LEIKAI NEAR LPG GAS STATION','8108529048','Daboi','2017-02-07 16:02:13','CRT',''),(922,'KHU 370','y',4,'TOM','THANGMEIBAND MUJI MANING','8794892282','Dijen','2017-02-08 11:02:23','CRT','C/O SANJIT'),(923,'176','y',3,'KAKA TEJKUMAR ISTV','KHURAI CHAITHABI LEIRAK','9089567167','Abochouba','2017-02-09 09:02:19','CRT',''),(924,'KHU 371','y',4,'ABO','KAKHULONG','9856199895','Dijen','2017-02-09 09:02:46','CRT','C/O SANJIT'),(925,'SANG 176','y',3,'Md TARIQ','HAFIZ HATTA','9774216629','Daboi','2017-02-09 10:02:53','CRT',''),(926,'SOKHU345','y',4,'R.K SANAJAOBI','KHOYATHONG PUKHRI ACHAOBA MANING','8974043840','Dijen','2017-02-09 16:02:31','CRT','SANJIT'),(928,'KHU 372','y',4,'IBOMCHA','NAMBOL SK WOMEN COLLEGE','9862868660','Dijen','2017-02-10 11:02:38','CRT','C/O SUNIL'),(931,'KHU 373','y',4,'M.SANJOY','KONGPAL SAJOR LEIKAI','9615006317','Dijen','2017-02-11 08:02:49','CRT','C/O SANJIT'),(933,'187','y',3,'Mandengbam surjit singh','khurai ningthaubung','9856142745','Abochouba','2017-02-11 13:02:42','CRT',''),(934,'KHU 375','y',3,'NENE KANAN','CHEIRENTHONG','9612475904','Dijen','2017-02-13 09:02:27','CRT','C/O ADMIN'),(936,'189','y',3,'SIR PREM','LAIPHAM KHUNOU','9612017923','Daboi','2017-02-13 10:02:48','CRT',''),(937,'KHU 376','y',4,'PREMJIT','URIPOK ACHOM LEIKAI','9862344740','Dijen','2017-02-13 11:02:17','CRT','C/O SANJIT'),(938,'KHU 377','y',4,'MOIRANGTHEM PREMAVATI','LAI KHUREMBI','9862104717','Dijen','2017-02-13 12:02:12','CRT','C/O SANJIT'),(940,'KHU 378','y',4,'DANASHYAM','CHEITHABI PHARMACY','7005716892','Dijen','2017-02-13 15:02:51','CRT','C/O SANJIT'),(941,'KHU 379','y',4,'IBOCHA','BAMON LEIKAI','','Dijen','2017-02-13 15:02:59','CRT','C/O SUNIL'),(943,'KHU 380','y',4,'AMUI','LAMPHEL SANAKEITHEL','7005335600','Dijen','2017-02-14 10:02:38','CRT','C/O SANJIT'),(946,'KHU 381','y',4,'MUTUM SHANTI','LALAMBUNG BASKETBALL GROUND','+91','Dijen','2017-02-15 09:02:10','CRT','C/O SANJIT'),(948,'KHU 382','y',4,'NINGTHOUJAM BOI','ANGOM LEIKAI','9730973079','Dijen','2017-02-15 12:02:17','CRT','C/O SANJIT'),(949,'SANG 177','y',3,'NIRUPAMA','SAWONGBUNG NEAR KABUI KHUL','','Daboi','2017-02-15 12:02:00','CRT',''),(950,'KHU 383','y',3,'HEMAJIT','KONGBA MAKHA BAMON KAMPU','+917308987874','Dijen','2017-02-16 11:02:35','CRT','C/O OJA UMAKANTA'),(951,'KHU 384','y',3,'KA TIkEN ( IUCB BANK MANGER )','LAMLONG PUNSHI PHARMACY ','+91','ranjit','2017-03-28 12:03:10','UPD','C/O ADMIN'),(952,'KHU 385','y',4,'PREMCHAND','BAMON LEIKAI','97748182812','Dijen','2017-02-16 13:02:41','CRT','C/O SANJIT'),(953,'199','y',3,'R.K YAMBUNG C\\O DA BOI','SINGJAMEI SAPAM LEIKAI','8118903895','Abochouba','2017-02-18 09:02:01','CRT',''),(954,'KHU383','y',3,'NGOUNGOU (MISTRY)','KEISHAMTHONG TOP LEIRAK','7627980939','Dijen','2017-02-18 15:02:37','CRT','C/O ABUJAM BIKRAM'),(956,'KHU 386','y',3,'MACHAL ','LAMPHEL','8974347631','Dijen','2017-02-20 10:02:28','CRT','C/O A BIKRAM'),(960,'KHU 387','y',3,'CHOIJOI NIT','LAMPHEL NIT','+91 9774356516','Dijen','2017-02-28 10:02:12','UPD','C/O MAMMA SHUBASH NIT'),(962,'KHU 388','y',3,'RK BINOY','KONGBA LAISHRAM LEIKAI','+91 9615428728','ranjit','2017-02-21 11:02:09','UPD','C/O OJA UMAKANTA'),(964,'KHU 390','y',3,'HAOBAM KHAMBA SINGH','MU GATE OPPOSITE WAY','+91 8974258118','ranjit','2017-02-20 11:02:56','CRT','C/O SUNIL'),(965,'KHU 391','y',3,'SIR MANJIT ADD S.P','KHURAI CHINGANGBAM LEIKAI','+91','ranjit','2017-02-20 11:02:10','CRT','C/O ADMIN'),(966,'KHU 392','y',4,'JOY MUTUM','SAGOLBAND MEINO LEIRAK','+91 7005187114','ranjit','2017-02-20 12:02:10','CRT','C/O SUNIL'),(967,'KHU 393','y',4,'ROMEN','KHONGJOM','+91 7005235352','ranjit','2017-02-20 12:02:36','CRT','C/O SUNIL'),(968,'KHU 394','y',3,'M.ISHAKANTA','KONGPAL SAJOR LEIKAI','9612038173','ranjit','2017-02-20 14:02:33','CRT',''),(969,'KHU 395','y',3,'KA BOY','CANCHIPUR','+91 9402295076','ranjit','2017-02-20 15:02:28','CRT','C/O ADMIN'),(971,'KHU 396','y',3,'AHANSANA','KEIBI HEIKRAK MAPAL','+91','ranjit','2017-02-21 11:02:33','CRT','C/O SUNIL'),(972,'SANG 178','y',3,'SP THAISII','PAMEI COLONY','9811694915','Daboi','2017-02-22 13:02:38','CRT',''),(976,'KHU 397','y',3,'SARUNGBAM ROSHAN','KWAKEITHEL TRAFFIC POINT','+91 8575706406','ranjit','2017-02-23 11:02:07','CRT','C/O MISTRY IRENJIT'),(978,'KHU 398','y',3,'DR. RAJENDRA','KHURAI SAJOR PANGI ROAD','+91 8638280729','ranjit','2017-03-02 12:03:17','CRT','WALK IN'),(979,'KHU 399','y',3,'NAOBI OINAM','NAMBOL OINAM (TANGEI GAS)','+91 7005547183','ranjit','2017-03-07 17:03:33','CRT','C/O SUNIL'),(985,'KHU 400','y',NULL,'RAHUL TAKHELAMBAM','NONGMEIBUNG NEAR KUSUM OIL PUMP','7005517125','Dijen','2017-03-20 10:03:18','CRT',''),(986,'SANG173','y',3,'KEYSTONE INFRA PVT.LTD','BABUPARA','7085057537','Daboi','2017-03-20 15:03:52','CRT',''),(989,'KHU 401','y',3,'M.BEIGHA SINGH','KHURAI SOIBAM LEIKAI MERI LEIRAK','9436811805','Dijen','2017-03-24 13:03:11','CRT','C/O BIKRAM ABUJAM'),(990,'KHU402','y',3,'ASHOKUMAR','BAMON LEIKAI','+919612908451','Dijen','2017-03-27 18:03:24','UPD','C/O ADMIN'),(991,'SANG180','y',3,'DOMINICK','LEIPHAM KHUNOU','9862281394','Daboi','2017-03-28 10:03:33','CRT',''),(992,'KHU 405','y',3,'BASAN','MALOM OPP  TO NEW OIL DEPO','8415038535','Dijen','2017-03-28 12:03:38','CRT','C/O ADMIN'),(993,'SANG181','y',3,'PH BIJEN SHARMA (BODE)','URIPOK YAMBRAM LEIKAI','7005621109','Daboi','2017-03-28 18:03:18','UPD',''),(994,'KHU 406','y',3,'IBOYAIMA HOSPITAL','SINGJAMEI','8014463904','Dijen','2017-03-31 11:03:33','CRT','C/O DA JAYANANDA');
/*!40000 ALTER TABLE `customer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_type`
--

DROP TABLE IF EXISTS `customer_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_type_active_status` char(1) DEFAULT NULL,
  `customer_type_code` varchar(10) DEFAULT NULL,
  `customer_type_desc` varchar(45) DEFAULT NULL,
  `customer_type_updated_by` varchar(10) DEFAULT NULL,
  `customer_type_updated_on` datetime DEFAULT NULL,
  `customer_type_update_ops` varchar(3) DEFAULT NULL,
  `customer_type_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_type`
--

LOCK TABLES `customer_type` WRITE;
/*!40000 ALTER TABLE `customer_type` DISABLE KEYS */;
INSERT INTO `customer_type` VALUES (1,'y','Gold','Gold','1','2015-12-24 09:12:30','CRT','Gold'),(2,'y','PLA','Platinium','1','2016-01-19 09:01:45','CRT',''),(3,'y','NORMAL','NORMAL','10','2016-01-21 14:01:51','UPD',''),(4,'y','MARKETING','MOBILE SALES','10','2016-01-21 14:01:58','CRT','');
/*!40000 ALTER TABLE `customer_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `financial_year`
--

DROP TABLE IF EXISTS `financial_year`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `financial_year` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `financial_year_name` varchar(9) DEFAULT NULL,
  `financial_year_start_date` date DEFAULT NULL,
  `financial_year_end_date` date DEFAULT NULL,
  `financial_year_updated_by` varchar(10) DEFAULT NULL,
  `financial_year_updated_on` datetime DEFAULT NULL,
  `financial_year_update_ops` varchar(3) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `financial_year`
--

LOCK TABLES `financial_year` WRITE;
/*!40000 ALTER TABLE `financial_year` DISABLE KEYS */;
INSERT INTO `financial_year` VALUES (1,'2014-2015','2014-04-01','2015-03-31','1','2015-10-01 10:10:53','CRT'),(3,'2015-2016','2015-04-01','2016-04-19','admin','2016-04-19 21:04:53','UPD'),(4,'LIS201620','2016-07-06','2017-03-31','admin','2016-07-05 13:07:07','CRE');
/*!40000 ALTER TABLE `financial_year` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `item`
--

DROP TABLE IF EXISTS `item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_code` varchar(15) DEFAULT NULL,
  `item_active_status` char(1) DEFAULT NULL,
  `item_desc` varchar(45) DEFAULT NULL,
  `item_manufacturer` varchar(20) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `item_brand` varchar(20) DEFAULT NULL,
  `item_type_id` int(11) DEFAULT NULL,
  `item_def_uom` int(11) DEFAULT NULL,
  `item_is_packed` varchar(1) DEFAULT NULL,
  `item_pcs_per_pack` int(11) DEFAULT NULL,
  `item_taxable_ind` varchar(1) DEFAULT NULL,
  `item_updated_by` varchar(10) DEFAULT NULL,
  `item_updated_on` datetime DEFAULT NULL,
  `item_update_ops` varchar(3) DEFAULT NULL,
  `item_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `item_type_id_idx` (`item_type_id`),
  KEY `item_def_uom_idx` (`item_def_uom`),
  KEY `item_r_supplier_idx` (`supplier_id`)
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item`
--

LOCK TABLES `item` WRITE;
/*!40000 ALTER TABLE `item` DISABLE KEYS */;
INSERT INTO `item` VALUES (1,'RASHMI 8 MM ','y','RASHMI FE 550 8 MM ','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','1','2016-01-20 07:01:04','CRT',''),(2,'RASHMI 10 MM ','y','RASHMI FE 550 10 MM ','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','1','2016-01-20 07:01:28','CRT',''),(3,'RASHMI 12 MM ','y','RASHMI FE 550 12 MM ','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','1','2016-01-20 07:01:24','CRT',''),(4,'RASHMI 16 MM ','y','RASHMI FE 550 16 MM','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','1','2016-01-20 08:01:33','CRT',''),(5,'RASHMI 20 MM ','y','RASHMI FE 550 20 MM ','RASHMI METALIKS',10,'RASHMI',2,1,'y',NULL,'','1','2016-01-20 08:01:02','CRT',''),(6,'RASHMI 25 MM ','y','RASHMI FE 550 25 MM','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','1','2016-01-20 08:01:49','CRT',''),(7,'TISCON 6 MM ','y','TATA TISCON SD 6 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','1','2016-01-21 17:01:17','UPD',''),(8,'TISCON 8 MM ','y','TATA TISCON SD 8 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:34','UPD',''),(9,'TISCON 10 MM ','y','TATA TISCON SD 10 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:48','UPD',''),(10,'TISCON 12 MM ','y','TATA TISCON SD 12 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:02','UPD',''),(11,'TISCON 16 MM','y','TATA TISCON SD 16 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:37','UPD',''),(12,'TISCON 20 MM','y','TATA TISCON SD 20 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:53','UPD',''),(13,'TISCON 25 MM ','y','TATA TISCON SD 25 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:08','UPD',''),(14,'6 MM COIL','y','WIRE COIL','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','1','2016-01-20 08:01:31','CRT',''),(15,'MG 8 MM','y','MEGHASHAKTI 8 MM TMT','MEGHA SHAKTI',13,'MEGHA  SHAKTI',2,1,'n',NULL,'','1','2016-01-20 08:01:32','CRT',''),(16,'MG 10 MM','y','MEGHASHAKTI 10 MM TMT','MEGHA SHAKTI',13,'MEGHA  SHAKTI',2,1,'n',NULL,'','1','2016-01-20 08:01:38','CRT',''),(17,'MG 12 MM','y','MEGHASHAKTI 12 MM TMT','MEGHA SHAKTI',13,'MEGHA  SHAKTI',2,1,'n',NULL,'','1','2016-01-20 08:01:32','CRT',''),(18,'MG 16 MM','y','MEGHASHAKTI 16 MM TMT','MEGHA SHAKTI',13,'MEGHA  SHAKTI',2,1,'n',NULL,'','1','2016-01-20 08:01:19','CRT',''),(19,'SAIJI 8 MM','y','SAIJI 8 MM TMT','SAIJI TMT',15,'SAIJI',2,1,'n',NULL,'','1','2016-01-20 08:01:24','CRT',''),(20,'SAIJI 10 MM','y','SAIJI 10 MM TMT','SAIJI TMT',15,'SAIJI',2,1,'n',NULL,'','1','2016-01-20 08:01:25','CRT',''),(21,'SAIJI 12 MM','y','SAIJI 12 MM TMT','SAIJI TMT',15,'SAIJI',2,1,'n',NULL,'','1','2016-01-20 08:01:10','CRT',''),(22,'SAIJI 16 MM','y','SAIJI 106MM TMT','SAIJI TMT',15,'SAIJI',2,1,'n',NULL,'','1','2016-01-20 08:01:08','CRT',''),(23,'TATA WIRON','y','BINDING WIRE','TATA STEEL',18,'TATA',5,5,'n',NULL,'','1','2016-01-20 08:01:16','UPD',''),(24,'BINDING WIRE','y','BINDING WIRE','',20,'',5,1,'y',NULL,'','1','2016-01-20 08:01:12','CRT',''),(25,'FOOTING 4x4','y','FOOTING','TATA STEEL',11,'TATA',2,4,'n',NULL,'','1','2016-01-20 08:01:16','CRT',''),(26,'FOOTING 5x5','y','FOOTING','TATA STEEL',11,'TATA',2,4,'n',NULL,'','1','2016-01-20 08:01:33','CRT',''),(27,'DALMIA','y','DALMIA CEMENT','CCIL/ACL',7,'DALMIA',1,2,'y',NULL,'','1','2016-01-20 08:01:25','CRT',''),(29,'POLY 100 ML','y','POLYCON 100 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:14','CRT',''),(30,'POLY 200 ML','y','POLYCON 200 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:56','CRT',''),(31,'POLY 300 ML','y','POLYCON 300 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','10','2016-01-21 13:01:07','UPD',''),(32,'POLY 300 EXP','y','POLYCON 300 LTR (EXP)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:18','UPD',''),(33,'POLY 500 ML','y','POLYCON 00 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:29','UPD',''),(34,'POLY 500 EXP','y','POLYCON 500 LTR (EXP)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'y',NULL,'','1','2016-01-20 08:01:07','CRT',''),(35,'POLY 1000 ML','y','POLYCON 1000 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:18','CRT',''),(36,'POLY 2000 ML','y','POLYCON 2000 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:02','CRT',''),(37,'POLY 2000 EXP','y','POLYCON 2000 LTR (EXP)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:13','CRT',''),(38,'POLY 150 LOFT','y','POLYCON 150 LTR LOFT','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 09:01:33','CRT',''),(39,'POLY 500 ISI','y','POLYCON 500 LTR (ISI)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'y',NULL,'','1','2016-01-20 09:01:35','CRT',''),(40,'POLY500 FOAM 3L','y','POLYCON 500 LTR (FOAM) 3 L','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 09:01:51','CRT',''),(41,'POLY500 FOAM 4L','y','POLYCON 500 LTR (FOAM) 4L','POLYMAT INDUTRIES',16,'POLYCON',3,4,'y',NULL,'','1','2016-01-20 09:01:37','CRT',''),(42,'QUINN 300 LTR','y','QUINN/HUNNARGOLD 300 LTR','QUINN/HUNNAR GOLD',17,'QUINN',3,4,'n',NULL,'','1','2016-01-20 09:01:15','CRT',''),(43,'QUINN 500 LTR','y','QUINN/HUNNARGOLD 500 LTR','QUINN/HUNNAR GOLD',17,'QUINN',3,4,'n',NULL,'','1','2016-01-22 06:01:51','UPD',''),(44,'QUINN 1000 LTR','y','QUINN/HUNNARGOLD 1000 LTR','QUINN/HUNNAR GOLD',17,'QUINN',3,4,'n',NULL,'','1','2016-01-20 09:01:52','CRT',''),(45,'QUINN 2000 LTR','y','QUINN/HUNNARGOLD 2000 LTR','QUINN/HUNNAR GOLD',17,'QUINN',3,4,'n',NULL,'','1','2016-01-20 09:01:56','CRT',''),(46,'SM 8MM TMT','y','SM TMT 8 MM','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:38','CRT',''),(47,'SM 10 MM TMT','y','SM TMT 10 MM','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:40','CRT',''),(48,'SM 12 MM TMT','y','SM TMT 12 MM','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:35','CRT',''),(49,'SM 16 MM TMT','y','SM TMT 16 MM','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:22','CRT',''),(50,'SM 20 MM TMT','y','SAIJI 20 MM TMT','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:16','CRT',''),(51,'12/10 mm Qst','y','Biscon tmt','Biscon',NULL,'Biscon',2,1,'n',NULL,'','10','2016-01-21 06:01:32','UPD',''),(52,'SUPLNKS 7 X 14','y','SUPERLINKS','TATA STEEL',NULL,'TATA',2,4,'y',25,'','ranjit','2016-01-23 15:01:29','CRT',''),(53,'JUP 12 MM TMT ','y','JUPITER 12 MM TMT','UNITED ENTERPRISES',NULL,'JUPITER',2,1,'n',NULL,'','Rajeev','2016-01-25 17:01:04','UPD',''),(54,'JUP 10 MM TMT','y','JUPITER 10 MM TMT','UNITED ENTERPRISES',NULL,'JUPITER',2,1,'n',NULL,'','Rajeev','2016-01-25 17:01:27','UPD',''),(55,'JUP 16 MM TMT','y','JUPITER 16 MM TMT','UNITED ENTERPRISES',NULL,'JUPITER',2,1,'n',NULL,'','Rajeev','2016-01-25 17:01:47','UPD',''),(56,'JUP 8 MM TMT','y','JUPITER 8 MM TMT','JUPITER',NULL,'JUPITER',2,1,'n',NULL,'','admin','2016-01-25 17:01:44','UPD',''),(57,'20 MM JUPITER','y','20 MM JUPITER TMT','JUPITER',NULL,'JUPITER',2,1,'n',NULL,'','admin','2016-01-25 17:01:50','CRT',''),(58,'XTECH 12MM TMT','y','XTECH 12MM TMT','KD IRON & STEEL CO.',NULL,'XTECH',2,1,'n',NULL,'','Rajeev','2016-04-25 15:04:48','UPD',''),(59,'XTECH 16MM TMT','y','XTECH 16MM TMT','KD IRON & STEEL CO.',NULL,'XTECH',2,1,'n',NULL,'','Rajeev','2016-04-25 15:04:06','UPD',''),(60,'XTECH 10MM TMT','y','XTECH 10MM TMT','KD IRON & STEEL CO.',NULL,'XTECH',2,1,'n',NULL,'','Rajeev','2016-04-25 15:04:44','UPD',''),(61,'XTECH 8 MM TMT','y','XTECH 8 MM TMT','KD IRON & STEEL CO.',NULL,'XTECH',2,1,'n',NULL,'','Rajeev','2016-04-25 15:04:29','CRT',''),(62,'RSP CEMENT','y','RSP CEMENT','RAVI STEEL',NULL,'RSP',1,2,'y',1,'','Rajeev','2016-06-21 19:06:44','UPD',''),(63,'BRIKOLITE 125 ','y','BRIKOLITE 600x200x125','K.D INFRA',NULL,'BRIK O LITE',8,4,'n',NULL,'','Rajeev','2016-07-11 11:07:43','UPD',''),(64,'BRIKOLITE 100','y','BRIKOLITE 600x200x100','K.D INFRA',NULL,'BRIK O LITE',8,4,'n',NULL,'','Rajeev','2016-07-11 11:07:49','UPD',''),(65,'BISCON 25 MM','y','BISCON FE 500 8MM','BISCON',NULL,'BISCON',2,1,'n',NULL,'','ranjit','2016-12-24 10:12:38','UPD',''),(66,'X TECH 25MM TMT','y','X TECH FE 550 25MM','KD IRON & STEEL CO.',NULL,'X TECH',2,1,'n',NULL,'','ranjit','2017-02-08 15:02:28','UPD',''),(67,'KAMDHENU 16MM','y','KAMDHENU 16MM','KAMDHENU TMT',NULL,'KAMDHENU',2,1,'y',NULL,'','ranjit','2017-02-15 10:02:07','UPD',''),(68,'ELECTRO 16MM TM','y','ELECTRO 16MM TMT','ELECTRO TMT',NULL,'ELECTRO STEEL',2,4,'y',NULL,'','ranjit','2017-02-23 11:02:14','CRT','');
/*!40000 ALTER TABLE `item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `item_tax`
--

DROP TABLE IF EXISTS `item_tax`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_tax` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_tax_active_status` char(1) DEFAULT NULL,
  `item_type_id` int(11) DEFAULT NULL,
  `item_tax_id` int(11) DEFAULT NULL,
  `item_tax_value` decimal(10,0) DEFAULT NULL,
  `item_tax_updated_by` varchar(10) DEFAULT NULL,
  `item_tax_updated_on` datetime DEFAULT NULL,
  `item_tax_update_ops` varchar(3) DEFAULT NULL,
  `item_tax_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `item_type_item_tax_idx` (`item_type_id`),
  KEY `item_tax_r_tax_idx` (`item_tax_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_tax`
--

LOCK TABLES `item_tax` WRITE;
/*!40000 ALTER TABLE `item_tax` DISABLE KEYS */;
/*!40000 ALTER TABLE `item_tax` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `item_type`
--

DROP TABLE IF EXISTS `item_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_type` varchar(15) DEFAULT NULL,
  `item_type_active_status` char(1) DEFAULT 'y',
  `item_type_desc` varchar(45) DEFAULT NULL,
  `item_type_updated_by` varchar(10) DEFAULT NULL,
  `item_type_updated_on` datetime DEFAULT NULL,
  `item_type_update_ops` varchar(3) DEFAULT NULL,
  `item_type_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_type`
--

LOCK TABLES `item_type` WRITE;
/*!40000 ALTER TABLE `item_type` DISABLE KEYS */;
INSERT INTO `item_type` VALUES (1,'Cement','y','Cement','1','2015-12-24 09:12:20','CRT',''),(2,'STEEL','y','TMT BAR','1','2015-12-29 09:12:31','CRT',''),(3,'TANKY','y','POLYCON ','1','2015-12-29 09:12:27','CRT',''),(5,'BINDING WIRE','y','WIRON','1','2016-01-20 07:01:35','UPD','TATA'),(6,'DIGITAL ','y','CAMERA & COMPUTERS','10','2016-01-21 08:01:57','CRT',''),(7,'XTECH 12MM TMT','y','XTECH 12MM TMT','admin','2016-02-23 18:02:06','CRT',''),(8,'AAC BLOCK','y','AAC BLOCK','Rajeev','2016-07-01 15:07:21','UPD','');
/*!40000 ALTER TABLE `item_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `item_uom`
--

DROP TABLE IF EXISTS `item_uom`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_uom` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) DEFAULT NULL,
  `uom_id` int(11) DEFAULT NULL,
  `item_reorder_qty` decimal(10,2) DEFAULT NULL,
  `item_sales_price` decimal(10,2) DEFAULT NULL,
  `item_show_price` decimal(10,2) DEFAULT NULL,
  `item_cost_price` decimal(10,2) DEFAULT NULL,
  `item_factory_price` decimal(10,2) NOT NULL,
  `item_updated_by` varchar(10) DEFAULT NULL,
  `item_updated_on` datetime DEFAULT NULL,
  `item_update_ops` varchar(3) DEFAULT NULL,
  `item_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_uom_r_item_idx` (`item_id`,`uom_id`),
  KEY `item_def_uom_idx` (`uom_id`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_uom`
--

LOCK TABLES `item_uom` WRITE;
/*!40000 ALTER TABLE `item_uom` DISABLE KEYS */;
INSERT INTO `item_uom` VALUES (1,1,1,2000.00,48.00,47.50,40.95,29.00,'Rajeev','2016-01-21 14:01:42','UPD',''),(2,1,5,12.00,100.00,120.00,50.00,0.00,'1','2016-01-20 11:01:46','CRT',''),(3,2,1,2000.00,48.00,47.50,40.00,29.00,'ranjit','2016-02-25 19:02:59','UPD',''),(4,3,1,2000.00,48.00,47.50,40.40,29.00,'admin','2016-03-07 18:03:36','UPD',''),(5,4,1,2000.00,48.00,47.00,40.65,29.00,'Rajeev','2016-01-21 14:01:18','UPD',''),(6,5,1,2000.00,49.00,48.00,41.28,41.00,'Rajeev','2016-01-21 14:01:32','UPD',''),(7,6,1,1000.00,50.00,48.00,40.78,29.00,'Rajeev','2016-01-21 14:01:30','UPD',''),(8,11,4,105.00,1098.00,975.00,1044.43,1024.94,'ranjit','2017-03-27 12:03:03','UPD',''),(9,9,4,280.00,431.00,374.00,434.81,402.79,'ranjit','2017-03-27 12:03:57','UPD',''),(10,8,4,432.00,256.00,284.00,266.39,266.38,'ranjit','2017-03-27 12:03:23','UPD',''),(11,10,4,226.00,617.00,551.00,573.30,573.76,'ranjit','2017-03-27 12:03:04','UPD',''),(12,12,4,35.00,1716.00,1525.00,1481.77,1392.64,'ranjit','2017-03-27 12:03:24','UPD',''),(13,13,4,20.00,2423.00,2675.00,2379.58,2375.29,'ranjit','2017-03-27 12:03:41','UPD',''),(14,7,4,400.00,168.00,155.50,146.63,149.53,'ranjit','2017-03-27 12:03:56','UPD',''),(15,38,4,10.00,1620.00,NULL,1605.00,0.00,'1','2016-01-21 08:01:41','CRT',''),(16,27,2,200.00,440.00,420.00,480.67,479.00,'Rajeev','2016-03-20 08:03:51','UPD',''),(17,14,1,2000.00,45.00,NULL,49.04,50.00,'admin','2016-05-27 10:05:16','UPD',''),(18,17,1,2000.00,47.00,NULL,45.50,0.00,'ranjit','2016-03-12 12:03:08','UPD',''),(19,16,1,500.00,47.30,NULL,46.30,0.00,'10','2016-01-21 12:01:18','CRT',''),(20,19,1,1500.00,43.00,NULL,38.00,38.00,'Rajeev','2016-06-25 12:06:01','UPD',''),(21,20,1,1500.00,43.00,NULL,39.00,39.00,'Rajeev','2016-06-25 12:06:21','UPD',''),(22,21,1,1500.00,43.00,NULL,36.00,0.00,'Rajeev','2016-06-25 12:06:50','UPD',''),(23,22,1,1500.00,43.00,NULL,37.00,37.00,'Rajeev','2016-06-25 12:06:08','UPD',''),(24,29,4,10.00,900.00,NULL,700.00,0.00,'10','2016-01-21 12:01:30','CRT',''),(25,30,4,20.00,1200.00,NULL,934.66,820.00,'ranjit','2016-10-20 12:10:49','UPD',''),(26,31,4,20.00,1800.00,NULL,1341.00,1163.00,'ranjit','2016-10-20 12:10:23','UPD',''),(27,32,4,15.00,2040.00,NULL,1350.00,0.00,'10','2016-01-21 12:01:56','CRT',''),(28,33,4,20.00,2700.00,NULL,2214.35,1950.00,'ranjit','2016-10-20 12:10:37','UPD',''),(29,34,4,15.00,3400.00,NULL,2250.00,0.00,'10','2016-01-21 12:01:18','CRT',''),(30,35,4,5.00,5900.00,NULL,4613.13,4100.00,'ranjit','2016-10-20 12:10:49','UPD',''),(31,36,4,2.00,12000.00,NULL,8050.00,7800.00,'10','2016-01-21 12:01:33','CRT',''),(32,37,4,2.00,14000.00,NULL,9200.00,9200.00,'10','2016-01-21 12:01:33','CRT',''),(33,39,4,3.00,5000.00,NULL,3750.00,0.00,'10','2016-01-21 12:01:26','CRT',''),(34,40,4,2.00,5700.00,NULL,4000.00,0.00,'10','2016-01-21 12:01:11','CRT',''),(35,41,4,2.00,6000.00,NULL,4500.00,0.00,'10','2016-01-21 12:01:41','CRT',''),(36,24,1,1000.00,75.00,NULL,47.04,43.00,'ranjit','2016-03-12 12:03:47','UPD',''),(37,23,5,20.00,2200.00,NULL,1695.00,1560.00,'ranjit','2016-01-28 17:01:52','UPD',''),(38,26,4,48.00,86.00,NULL,85.00,0.00,'10','2016-01-21 12:01:34','UPD',''),(42,25,4,48.00,70.00,NULL,69.00,0.00,'10','2016-01-21 12:01:01','CRT',''),(43,42,4,10.00,1400.00,NULL,1140.00,0.00,'1','2016-01-22 06:01:27','CRT',''),(44,43,4,10.00,2300.00,NULL,1900.00,0.00,'1','2016-01-22 06:01:09','CRT',''),(45,44,4,5.00,4700.00,NULL,3800.00,0.00,'1','2016-01-22 06:01:56','CRT',''),(46,45,4,2.00,9400.00,NULL,7600.00,0.00,'1','2016-01-22 06:01:27','CRT',''),(54,51,1,200.00,51.50,NULL,50.00,0.00,'ranjit','2016-03-12 12:03:15','UPD',''),(55,49,1,200.00,42.00,NULL,47.03,0.00,'ranjit','2016-01-25 14:01:57','UPD',''),(56,15,1,200.00,51.00,NULL,50.00,0.00,'10','2016-01-21 11:01:08','CRT',''),(57,18,1,200.00,46.50,NULL,41.26,40.50,'10','2016-01-21 11:01:09','CRT',''),(58,46,1,200.00,47.48,NULL,46.98,0.00,'10','2016-01-21 12:01:14','CRT',''),(59,47,1,200.00,47.09,NULL,46.59,0.00,'10','2016-01-21 12:01:33','CRT',''),(60,48,1,200.00,48.79,NULL,48.29,0.00,'10','2016-01-21 12:01:35','CRT',''),(61,52,4,0.00,0.00,0.00,0.00,0.00,'ranjit','2016-01-23 16:01:00','CRT','FREE ITEM'),(62,53,1,100.00,43.00,37.00,37.00,37.00,'Rajeev','2016-06-25 12:06:36','UPD',''),(63,54,1,100.00,43.00,37.00,37.00,37.00,'Rajeev','2016-06-25 12:06:51','UPD',''),(64,55,1,100.00,43.00,37.00,37.00,37.00,'Rajeev','2016-06-25 12:06:19','UPD',''),(66,57,1,100.00,43.00,37.00,37.00,0.00,'Rajeev','2016-06-25 12:06:37','UPD',''),(67,56,1,100.00,43.00,38.00,37.00,37.00,'Rajeev','2016-06-25 12:06:52','UPD',''),(68,58,1,100.00,44.00,44.00,42.42,35.73,'ranjit','2016-10-03 21:10:29','UPD',''),(69,59,1,100.00,44.00,44.00,40.94,35.13,'admin','2016-10-04 11:10:27','UPD',''),(70,50,1,200.00,44.00,42.00,41.00,0.00,'admin','2016-02-26 12:02:59','UPD',''),(71,60,1,100.00,44.00,44.00,42.58,36.53,'admin','2016-10-03 20:10:09','UPD',''),(72,61,1,500.00,44.00,44.00,43.80,38.73,'ranjit','2016-10-20 12:10:38','UPD',''),(73,62,2,100.00,410.00,410.00,0.00,0.00,'Rajeev','2016-06-21 19:06:58','UPD',''),(74,63,4,100.00,100.00,100.00,96.75,52.50,'Rajeev','2016-07-11 11:07:41','UPD',''),(75,64,4,100.00,90.00,90.00,95.99,96.00,'Rajeev','2016-07-11 11:07:11','UPD',''),(76,65,1,2000.00,46.00,46.00,39.00,39.00,'ranjit','2016-12-24 10:12:49','CRT','UNDER GODOWN'),(77,66,1,100.00,47.00,46.00,43.78,37.83,'ranjit','2017-02-08 15:02:05','CRT',''),(78,67,1,100.00,43.00,45.00,43.00,43.00,'ranjit','2017-02-15 10:02:04','CRT',''),(79,68,4,100.00,1000.00,1000.00,980.00,980.00,'ranjit','2017-02-23 11:02:39','CRT','');
/*!40000 ALTER TABLE `item_uom` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_option`
--

DROP TABLE IF EXISTS `payment_option`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_option` (
  `id` char(5) NOT NULL,
  `payment_option` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_option`
--

LOCK TABLES `payment_option` WRITE;
/*!40000 ALTER TABLE `payment_option` DISABLE KEYS */;
INSERT INTO `payment_option` VALUES ('CARD','Card'),('CASH','Cash'),('CHEQE','Cheque'),('NETBN','Netbanking');
/*!40000 ALTER TABLE `payment_option` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `status`
--

DROP TABLE IF EXISTS `status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `status` (
  `id` char(3) NOT NULL,
  `status_desc` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `status`
--

LOCK TABLES `status` WRITE;
/*!40000 ALTER TABLE `status` DISABLE KEYS */;
INSERT INTO `status` VALUES ('CAN','Cancelled'),('DEL','Deleted'),('FDL','Fully Delivered'),('FOP','First opening'),('FPD','Fully Paid'),('FRC','Fully Received'),('MAN','Manual'),('NEW','New Record'),('OPN','opening'),('PDL','Partially Delivered'),('PPD','Partialy Paid'),('PRC','Partially Received'),('PRO','Currently Under Process'),('RCV','received'),('RSV','Reserved Item'),('SUB','Submitted');
/*!40000 ALTER TABLE `status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock`
--

DROP TABLE IF EXISTS `stock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) DEFAULT NULL,
  `uom_id` int(11) DEFAULT NULL,
  `warehouse_id` int(11) DEFAULT NULL,
  `quantity` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_r_warehouse_idx` (`warehouse_id`),
  KEY `stock_r_item_idx` (`item_id`),
  KEY `stock_r_uom_idx` (`uom_id`)
) ENGINE=InnoDB AUTO_INCREMENT=258 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock`
--

LOCK TABLES `stock` WRITE;
/*!40000 ALTER TABLE `stock` DISABLE KEYS */;
INSERT INTO `stock` VALUES (128,24,1,1,154.85),(129,27,2,1,646.00),(130,27,2,5,3.00),(131,29,4,1,39.00),(132,38,4,1,2.00),(133,30,4,1,3.00),(134,31,4,1,32.00),(135,32,4,1,21.00),(136,33,4,1,0.00),(137,34,4,1,0.00),(138,39,4,1,1.00),(139,40,4,1,0.00),(140,41,4,1,2.00),(141,35,4,1,1.00),(142,37,4,1,0.00),(143,43,4,1,0.00),(144,44,4,1,3.00),(145,45,4,1,0.00),(146,14,1,1,0.00),(147,1,1,1,439.90),(148,2,1,1,35.30),(149,3,1,1,0.00),(150,4,1,1,18.80),(151,5,1,1,0.00),(152,48,1,1,0.00),(153,21,1,1,8.30),(154,22,1,1,0.00),(155,49,1,1,0.60),(156,7,4,1,0.00),(157,8,4,1,0.00),(158,9,4,1,0.00),(159,10,4,1,0.00),(160,11,4,1,2.00),(161,12,4,1,0.00),(162,13,4,1,0.00),(163,9,4,5,2092.00),(164,23,5,1,99.00),(166,51,1,2,0.00),(167,27,2,2,142.00),(168,14,1,2,33.30),(169,18,1,2,30.70),(170,15,1,2,9.80),(171,33,4,2,0.00),(172,31,4,2,0.00),(173,30,4,2,1.00),(174,1,1,2,387.40),(175,2,1,2,42.60),(176,3,1,2,5.40),(177,4,1,2,599.20),(178,5,1,2,219.90),(179,22,1,2,0.40),(180,19,1,2,68.80),(181,20,1,2,-58.30),(182,21,1,2,14.60),(183,9,4,2,0.00),(184,10,4,2,0.00),(185,23,5,2,24.00),(186,47,1,2,0.00),(187,49,1,2,0.00),(188,24,1,2,28.50),(189,17,1,1,0.00),(190,47,1,1,0.00),(191,11,4,2,0.00),(192,7,4,2,0.00),(193,55,1,2,0.00),(194,53,1,2,152.80),(195,54,1,2,0.00),(200,19,1,1,5.21),(201,8,4,2,0.00),(202,54,1,1,0.00),(203,56,1,2,0.00),(204,53,1,1,0.00),(205,56,1,1,29.30),(206,58,1,1,8919.50),(207,59,1,1,4812.20),(208,50,1,2,0.00),(209,51,1,5,818.80),(210,11,4,5,380.00),(211,10,4,5,24.00),(212,8,4,5,0.00),(213,27,2,6,0.00),(218,6,1,5,0.05),(219,6,1,2,0.00),(220,60,1,1,18870.40),(221,11,4,6,0.00),(222,10,4,6,0.00),(223,13,4,2,0.00),(224,7,4,5,1.00),(225,12,4,5,85.00),(226,13,4,5,0.00),(227,61,1,1,632.26),(228,61,1,2,240.20),(229,60,1,2,9697.10),(230,58,1,2,4623.20),(231,59,1,2,8815.80),(232,4,1,5,-0.30),(233,6,1,1,0.00),(234,12,4,2,0.00),(235,52,4,1,0.00),(236,62,2,2,0.00),(237,62,2,1,1.00),(238,24,1,6,0.00),(239,35,4,2,0.00),(240,36,4,1,2.00),(241,59,1,5,38.00),(242,60,1,5,227.89),(243,58,1,5,0.00),(244,61,1,5,0.00),(245,44,4,2,0.00),(246,64,4,1,1.00),(247,63,4,1,72.00),(248,64,4,6,0.00),(249,63,4,6,73.00),(250,3,1,5,0.00),(251,2,1,5,0.00),(252,65,1,1,0.00),(253,18,1,1,0.00),(254,34,4,2,0.00),(255,66,1,5,8070.00),(256,67,1,1,0.00),(257,68,4,1,0.00);
/*!40000 ALTER TABLE `stock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier`
--

DROP TABLE IF EXISTS `supplier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `supplier` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_active_status` char(1) DEFAULT 'y',
  `supplier_code` varchar(20) DEFAULT NULL,
  `supplier_name` varchar(45) DEFAULT NULL,
  `supplier_type_id` int(11) DEFAULT NULL,
  `supplier_address` varchar(100) DEFAULT NULL,
  `supplier_contact` varchar(45) DEFAULT NULL,
  `supplier_updated_by` varchar(10) DEFAULT NULL,
  `supplier_updated_on` datetime DEFAULT NULL,
  `supplier_update_ops` varchar(3) DEFAULT NULL,
  `supplier_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `supplier_code_unique` (`supplier_code`),
  KEY `supplier_code_active_index` (`supplier_active_status`,`supplier_code`,`supplier_name`) USING BTREE,
  KEY `supplier_r_supplier_type_idx` (`supplier_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier`
--

LOCK TABLES `supplier` WRITE;
/*!40000 ALTER TABLE `supplier` DISABLE KEYS */;
INSERT INTO `supplier` VALUES (7,'y','CCIL ','CALCOM CEMENT INDIA LTD',1,'LANKA ASSAM','','1','2016-01-21 06:01:03','UPD',''),(9,'y','ACL','ADHUNIK CEMENT LTD',1,'MEGHALAYA','','admin','2016-01-25 12:01:52','UPD',''),(10,'y','RASHMI','RASHMI METALIKS LIMITED',2,'KOLKATTA','','admin','2016-01-25 11:01:55','UPD',''),(11,'y','TATA TISCON','SM CORPORATION LTD',2,'GUWAHATI','','admin','2016-01-25 11:01:27','UPD',''),(13,'y','Ravi','RAVI STEEL',2,'GUWAHATI','','1','2016-01-21 07:01:41','UPD',''),(15,'n','not','not',2,'not','','1','2016-01-21 07:01:28','UPD',''),(16,'y','POLYCON','POLYMAT INDUSTRIES',3,'GUWAHATI','','1','2016-01-20 07:01:41','CRT',''),(17,'y','QUINN/HUNNAR GOLD','A K STEEL',3,'IMPHAL','','1','2016-01-20 07:01:22','CRT',''),(18,'y','TATA WIRON','BAJARANG STEEL CORPORATION',4,'GUWAHATI','','admin','2016-01-25 11:01:30','UPD',''),(20,'n','not3','not3',4,'not','','1','2016-01-21 07:01:06','UPD',''),(24,'y','UNI_E','UNITED ENTERPRISES',1,'CHINGMEIRONG,IMPHAL','','1','2016-01-21 06:01:17','UPD',''),(25,'y','DEC1','DIGITAL EQIUPMENT CENTRE',5,'PAONA BAZAR,IMPHAL','','10','2016-01-21 08:01:39','CRT',''),(26,'y','MCPL','MARJING COMMERCE PVT LTD',2,'CHINGMEIRONG','','Rajeev','2016-02-19 15:02:21','CRT',''),(27,'y','TARUN ENT','TARUN ENTERPRISES',2,'KHONGMAN','8974026191','Rajeev','2016-02-19 16:02:33','CRT',''),(28,'y','KTS','K T STEEL',2,'SAGOLBAND','','Rajeev','2016-02-23 18:02:55','CRT',''),(29,'y','SELF','SELF',2,'KHURAI','','ranjit','2016-04-21 11:04:45','CRT',''),(30,'y','XTECH','K.D.IRON & STEEL CO.',2,'GUWAHATI','9854084583','Rajeev','2016-04-25 15:04:18','CRT',''),(31,'y','RSPL','RAVI STEEL PVT.LIMITED',2,'GUWAHATI','','Rajeev','2016-07-11 11:07:45','UPD',''),(32,'y','K. D INFRA','K. D INFRA',6,'GUWAHATI','','Rajeev','2016-07-11 11:07:24','UPD','');
/*!40000 ALTER TABLE `supplier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier_item`
--

DROP TABLE IF EXISTS `supplier_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `supplier_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `supplier_item_r_supplier` (`supplier_id`),
  KEY `supplier_item_r_item_idx` (`item_id`)
) ENGINE=InnoDB AUTO_INCREMENT=114 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier_item`
--

LOCK TABLES `supplier_item` WRITE;
/*!40000 ALTER TABLE `supplier_item` DISABLE KEYS */;
INSERT INTO `supplier_item` VALUES (7,7,27,425.00),(8,9,27,425.00),(9,10,1,30.90),(10,10,2,30.90),(11,10,3,30.90),(12,10,4,30.90),(13,10,5,30.90),(14,10,6,30.90),(15,10,14,35.00),(16,11,7,154.00),(17,11,8,253.00),(18,11,9,370.00),(19,11,10,545.00),(20,11,11,960.00),(21,11,12,1510.00),(22,11,13,2441.00),(23,11,25,NULL),(24,11,26,NULL),(25,13,19,36.00),(26,13,20,36.00),(27,13,21,36.00),(28,13,22,36.00),(29,18,23,1700.00),(30,16,29,NULL),(31,16,30,NULL),(32,16,31,NULL),(33,16,32,NULL),(34,16,33,NULL),(35,16,34,NULL),(36,16,35,NULL),(37,16,36,NULL),(38,16,37,NULL),(39,16,38,NULL),(40,16,39,NULL),(41,16,40,NULL),(42,16,41,NULL),(43,17,42,NULL),(44,17,43,NULL),(45,17,44,NULL),(46,17,45,NULL),(47,24,24,NULL),(48,24,27,NULL),(49,24,1,NULL),(50,24,2,NULL),(51,24,3,NULL),(52,24,4,NULL),(54,24,5,NULL),(55,24,6,NULL),(56,24,15,NULL),(57,24,16,NULL),(58,24,17,NULL),(59,24,18,NULL),(60,24,55,37.00),(61,24,53,37.00),(62,24,54,37.00),(63,24,56,37.00),(64,24,57,37.00),(65,13,53,37.00),(66,24,20,39.00),(67,24,19,40.00),(68,24,22,39.00),(69,26,7,NULL),(70,26,8,228.02),(71,26,10,513.11),(72,27,8,250.57),(73,28,58,41.40),(74,28,59,41.10),(75,27,7,NULL),(76,27,9,NULL),(77,27,10,NULL),(78,27,11,NULL),(79,27,12,NULL),(80,26,10,NULL),(81,26,11,NULL),(82,26,9,NULL),(83,26,11,NULL),(84,26,12,NULL),(85,26,13,NULL),(86,29,60,41.00),(87,30,61,NULL),(88,30,60,NULL),(89,30,58,NULL),(90,30,59,NULL),(91,29,14,42.00),(92,29,14,42.50),(93,11,52,0.00),(94,29,52,0.00),(95,24,62,390.00),(96,29,27,425.00),(97,13,14,32.03),(98,31,14,32.03),(99,29,9,0.00),(100,29,10,0.00),(101,32,63,96.75),(102,32,64,86.25),(103,29,24,59.50),(104,29,23,2150.00),(105,29,62,0.00),(106,31,24,47.00),(107,27,64,93.00),(108,29,64,96.00),(109,29,65,39.00),(110,29,18,40.50),(111,30,66,NULL),(112,29,67,43.00),(113,29,68,1000.00);
/*!40000 ALTER TABLE `supplier_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier_type`
--

DROP TABLE IF EXISTS `supplier_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `supplier_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_type_active_status` char(1) DEFAULT NULL,
  `supplier_type` varchar(20) NOT NULL,
  `supplier_type_desc` varchar(45) NOT NULL,
  `supplier_type_updated_by` varchar(10) NOT NULL,
  `supplier_type_updated_on` datetime NOT NULL,
  `supplier_type_update_ops` varchar(3) NOT NULL,
  `supplier_type_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier_type`
--

LOCK TABLES `supplier_type` WRITE;
/*!40000 ALTER TABLE `supplier_type` DISABLE KEYS */;
INSERT INTO `supplier_type` VALUES (1,'y','Cement','Cement','1','2015-12-24 09:12:49','CRT','Cement'),(2,'y','Steel','Steel','1','2015-12-29 09:12:28','CRT',''),(3,'y','tanky','POLYCON','1','2015-12-29 09:12:21','CRT',''),(4,'y','B/W','BINDING WIRE','1','2016-01-20 07:01:35','CRT',''),(5,'y','DIGITAL','CAMERAS','10','2016-01-21 08:01:13','CRT',''),(6,'y','AAC Blocks','AAC Blocks','Rajeev','2016-07-11 11:07:24','CRT','');
/*!40000 ALTER TABLE `supplier_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tax`
--

DROP TABLE IF EXISTS `tax`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tax` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tax_code` varchar(7) DEFAULT NULL,
  `tax_active_status` varchar(1) DEFAULT NULL,
  `tax_desc` varchar(45) DEFAULT NULL,
  `tax_updated_by` varchar(10) DEFAULT NULL,
  `tax_updated_on` datetime DEFAULT NULL,
  `tax_update_ops` varchar(3) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tax`
--

LOCK TABLES `tax` WRITE;
/*!40000 ALTER TABLE `tax` DISABLE KEYS */;
INSERT INTO `tax` VALUES (1,'Sales','y','Sales Tax','1','2015-10-01 13:10:53','UPD'),(2,'Service','y','Service Tax','1','2015-10-01 13:10:19','UPD'),(3,'Enterta','y','Entertainment','1','2015-10-01 13:10:20','UPD');
/*!40000 ALTER TABLE `tax` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `uom`
--

DROP TABLE IF EXISTS `uom`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `uom` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uom_active_status` varchar(1) NOT NULL DEFAULT 'y',
  `uom_code` varchar(3) DEFAULT NULL,
  `uom_desc` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `uom`
--

LOCK TABLES `uom` WRITE;
/*!40000 ALTER TABLE `uom` DISABLE KEYS */;
INSERT INTO `uom` VALUES (1,'y','Kg','Kilogram'),(2,'y','Bag','1 cement bag = 50kg'),(3,'y','Trk','truck load'),(4,'y','Pcs','Pieces'),(5,'y','BDL','1 BUNDLE = 26 KG'),(6,'y','mt','metric tonne =1000 kg');
/*!40000 ALTER TABLE `uom` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `auth_key` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password_reset_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT '10',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `first_name` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `last_name` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `address` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `finger` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','l9hYhCehsk4xlJ2Ofi7L9k_k86RQJapH','$2y$13$kevTC9iLD3Vsa8TRoUZzqOKfPYj069fyR8copKxp8dbbWj4EYpGbG',NULL,'admin@yahoo.com',10,1440842279,1490347068,'ADMIN','','','Rk1SACAyMAAAAAEOAAABPAFiAMUAxQEAAAAoKECCANjBZICcANfKV0BTAQ+YZECVASTAZEC9AMTZZECbATW4V4AwALmHUIAhAMmMDUDGAUJdV4BTAVwTL4AvAUwTQ4AZAUQFNYDfAEDfNUDAABzbKIBxAQW0ZECYAM1VV4CoAL9bXUA5APxAV4BTASiWZEAtAMvjQ0CDAUqbL4CLAU4cSUA7AU0QUIBJAVgGSUDJAVNwQ4C8AFJfZIDYADdUNYCMAQe/ZECtAPXOZECMALDVZEA2APFLQ0BDALniXUB2AJDjZEAtASF5UICSAVkDL4AnAUKFV0DMAIfcZIDBAVryV4DJADlaUIC9ACrZSQAA'),(2,'user','bVnEUfaY_pogg34G_JXzaDFnAWLrwNYI','$2y$13$BdkHwo2BjAjZ2beJmSTbwuchyyj6814o/AhmXAxyoa.OAbS.ryQ36',NULL,'user@yahoo.com',10,1441867833,1453288112,'','','',''),(3,'user1','nHTOKzIgbsN9u0u0vLSzrrbFKlhvaTRH','$2y$13$ZlNkAxTdSkRxG/LUj86Mj.AG0YcFzJjKHH7kjc85xJoIFVw5rZmpW',NULL,'user1@test.com',10,1442646445,1453104456,'','','',''),(4,'user2','fpcOoXqeqoqdMDFwCOWngpIGIwRVkVqg','$2y$13$zl0Ul6c70fEYpDugrw3oHO.9gnSM3g2mIUtSV20JpHUhUvz1/kgl2',NULL,'user2@yahoo.com',10,1442646564,1453104468,'','','',''),(5,'user3','2OEvH-yt_xmUbhFQTy0cYcGS_cJ9xhHB','$2y$13$M.vw3H2PRwjd4HWNfrgZi.mM29zOtfcrqAR5PdlCxJpF3Z5kYvco6',NULL,'user3@gmail.com',10,1442646635,1453107791,'','','',''),(6,'jugesh','bPHH1Aj3p9oi525hhpAFmgY5QddQT5nM','$2y$13$ka6HUnUcN9H7GaAEO1Be/.1zAS5YLr9qUi2rod.kUWT9.JZPsKOVy',NULL,'jugesh@globizs.com',10,1442647757,1490346811,'','','','Rk1SACAyMAAAAAEsAAABPAFiAMUAxQEAAAAoLUCHALp0ZICrAN5bZIB6APiRUIDIAN9UZEDFAJVgZIDYANJTZIBxAHf3ZICaASNXXYDeAH9eZEBUAFmQZEBBATIRXUDkAFNeZICuAVVgSUBNADcGZEB+ABj1ZICIANVxZIBmALv4ZIDDAKvWZECMAIjsZEBCANOaZECpARBbZECWAG/pZIAyAJegV4D2AKDYZECFAUNmZEC1AU/eSUAlASgZKEClAVnhNYDjAVFZKIDhACloSUCFAOF5ZIC5AN1WZEChAI1vZECUARHWXUBdAQKeV4BqARXdSYA1AM4VZIApAKgfV4BWAGIEZICTAD/xZEDnATRTZEBiAVR8SYCTACh4ZIA8AVX+UEDUACPpUAAA'),(7,'king','PIr-SO7PIeBVjglt1FZWBWOJOjQUuam-','$2y$13$Fyq/4nZw8njsLCTiGzFKROMYlPuOpvIWJeVB/f58Qj1HyggnAU7yS',NULL,'king@gmail.com',10,1453107059,1453107059,'king','kong','khurai',''),(8,'kk','WViaJmsdqqbWPjnjM7zXRUxcX5XSH9yI','$2y$13$vYPwl.rk56q5jY9yv7PpeeZs/1FWZGj02DnJgtg3dUq9IQWQkUlda',NULL,'kk@gmail.com',10,1453287839,1453287839,'kk','kk','kk',''),(9,'Daboi','Rl9BBMRJSqzoQQeKRE2MC8J3YP2yajLz','$2y$13$sVRn2ItwDPXZRVM65dLewed4XIjbdZDFvbfo8L66bB/G6syO3Lawi',NULL,'joybinameirakpam@gmail.com',10,1453288816,1490423580,'Namairakpam','Joybi','Singjamei','Rk1SACAyMAAAAACcAAABPAFiAMUAxQEAAAAoFYB4AOaIZEBVAMuJZEBNALeGXYCGASPkXUCtAPHxV0A8AVBKG0BeAG/7XUBEAOOWXUB8ARb0XUBFAR20XYCZAMP2ZEB+AJD2ZECsAUReDUBfAGV8XUBmAQ2nZEBuASLKXUCVAMl9ZEAxAROkKEBFAVBhKIAoAVBrG0BnAGD/VwAA'),(10,'Rajeev','-IUEP_pc0JKmkuPs_mX2rXZO4FgRNcem','$2y$13$U/ZhIS2mZ6RcyHa49KZdLOXvbCpiRDHQbdEvmXwYDctbgLaoYG4Yy',NULL,'grajmba2014@gmail.com',10,1453289140,1468335462,'Ganeswaram','Rajeev','Hyderabad',''),(11,'suraj','MXXEv1irPNCgq5F7X_G2HXGMDtbqiy_T','$2y$13$wvHrWEg94qok2FDNoZUJnuME37ipz/aPYNjeNe2YE.ddhc/YEYnLK',NULL,'surazsamom@gmail.com',10,1453371250,1453371250,'Samom','Suraj','Yaiskul',''),(12,'ranjit','l02lWaJikQusHOpdd5iQRTCQbn8rxYoa','$2y$13$c62pvMsG6/BplQQ2BXPIX.ajISGXseTUesLXXtpdm15G1TsomnIPG',NULL,'Waikhomranjit99@gmail.com',10,1453362051,1490347509,'Ranjit','Waikhom','Kontha Ahallup ','Rk1SACAyMAAAAAHIAAABPAFiAMUAxQEAAAAoR0CIAMd6XYCfAN94ZEB+APyoV0CeAPx+V4CwAK3wIUBwAJiCL0BdAKOGL4DHAM/pV0ChAQ/QUIC/APzWZEBpAR7IXUCHAH31V4DdAP7cZEDoAM/nZEA2ARcoPEAVANWXFIC0ATmVIYAgARApQ4D0AKfqXUB5AFJ4ZEBeAVTTL0DZAGNyZICiAD50ZEBRADeEV0ByAOOSZEBkAMyRZICKAKZ0Q4CKAQfdV0B/AQvFV4DAAOnhZECQARLXUIDEALVsQ4CKAI3yUEBGAKqNUEDDAJ/uSYCpASVVPEDoANFsZEDpANzjZEBbATbGV4DQASnAV0CuAGdyXUAYAQKtZEDhASLNV0AfASacIUBFAF4EQ4BMAVmwB0DqAUm8L0BdACn1XUCCALh8ZICjALv0PEBkAPOiZICeAKLxPICTAJnyQ0BRALEEUIBGALmQZEBcAJoAL4DFALPtPEA9AO2kZEC5AJJ0XUBUASalUEB3AHF/ZECvAStNIYAoAJ4MUECVAUIJV0CYAGDyXUAyASQkPIBbAFuEZEAeASYXIUBVAFP8Q0DZAVG6NYAkAU9eDQAA'),(13,'Dijen','EO4LA5u4sg29MZRVLEct-1687KUCrSTL','$2y$13$H44LgEj920Y2zPoNuZbrO.VGpqyycXr.V7xukLcRxmNX3Hxst78oS',NULL,'digen@gmail.com',10,1453386619,1490349833,'Mr','K.Dijen Singh','HEINGANG','Rk1SACAyMAAAAADSAAABPAFiAMUAxQEAAAAoHkB8ANLqZIB5AMCBZEBKAOqgZIBXARiyXYDOAO5gZECWAINxZEC8AHdmZED1AMFgUEDvAJZfUEAeAUJAV0CKAOxqZEBxAP+eUECfAK1uZIBkAR/EXUCnAI7rZEC+AJVrZEA1AIOUQ4AZASGwSUAYATU3SUDjAUfQNUBuAOuTV4BgAMb/ZIBGAMgIZEB8AJPvZIArAMSeZEBSAIEDPIBvAVHVNUChAF1tV0DEAVXPL0DSAVXJNQAA'),(14,'Abochouba','BxHfegYld26BQNAZx9SN-v3seRfMnbBv','$2y$13$9xjfV6OJmLFIsOu5Bo/zNeQf1LeWzzcDybLvbrdXUKeUzc4oeXW2e',NULL,'shivacompany1@gmail.com',10,1459233029,1490428075,'ABOCHOUBA','PRAMOD','SAGOLBAND','Rk1SACAyMAAAAAD8AAABPAFiAMUAxQEAAAAoJUB9AQSbZIC6AP5rZEB6AL+NV0BtALQDV0ChAVbRNUBSAT6jV0D6AQ3XZEDtALfkZEBMAUomSUDqAUliSUEBATpcG0D+AUdwB0BrAFeAL4CBAROlZEC3ANXmZIBbAR+oZIBIANaYV0CLAVfBL4BxAKGDV4BVAKqTSYCYAIx7XUB3AI4BV4A+AUYwQ0BuAISHV4ELAMNlXUCwAQ54XUDSAPViZICUAUTHUEB4AUyxKEDiAMZnZEBOATopV0DYAU1nSUBcAVmSKIBcAJwAV0EGAShWNYArATkoNUDhAIdrZAAA'),(15,'ronal','7rpcEdjCCWaTwlT83c7Hds17uqlEGpFi','$2y$13$PKrLR3HbNXrJh6lulc0lZOzpL1P5Rf32YckOfRr223Euj4vD5pfiy',NULL,'nanao.yam@gmail.com',10,1461479619,1461479619,'Ronald','Yambem','Uripok',''),(16,'Rabindrajit','INMin3Mv02Zx3LdN3czhG6l9U9qGnD2b','$2y$13$B8r5X1MbocfzLgYktD63pe767/WXdmLoz0WVRgmu3/Hu20qTvyHjm',NULL,'Rabindrajit@gmail.com',10,1475640631,1490423732,'Rabindrajit','Chanamthabam','Lairikyengbam Leikai','Rk1SACAyMAAAAAEyAAABPAFiAMUAxQEAAAAoLkB7ANZ9V0BhANT9UECTAKD7ZEDDAMVrZECUAQ1+ZEBjAIx5ZEBRAQieZECTAGtwZICDAS+KUEDWAIVsZEAvARMcZIA2AGiEZEBzAEBxZEDMAEYIDUEMATNOQ4BxACByZEBwAMiAUEB0APOJXYCeAJt9XUBsAQQCZIBPAPeZV0DCAKBqXYB1ASOgV0DTAJHsZEAjALuVUEBhATIgUEBvAUAUPEAXAIGRKEDTAFNfDUECASLNV4EBAUBYG0BoALR9V0CLAPh9ZEB7AQeJZEBLALH9XUCvAJTqXUA7ALJ/XYB7ASoAUEBVAHr1ZIApAPWhZECEAT3rQ4DrAQxhUEB4AVTiG0BGAEp8ZID5ATRZUECiACNrQwAA'),(17,'melody','N0WjjiTyB-Ssgw35_A_bQ4caJPwik7vM','$2y$13$CE.MpVpEZn/M2vsG8duDo.w16PH28HOq9xM16fUJJG9j8/Fqy3Ywi',NULL,'heigrujammelody2014@gmail.com',10,1490593361,1490594070,'HEIGRUJAM','MELODY','Khumbong','Rk1SACAyMAAAAADwAAABPAFiAMUAxQEAAAAoI0CKAQGuZECxAQitNYDPAQTUV0C8AS1VQ0BiASS/ZICbALb3ZIB0AUXPXUC2AUxjIUBAATC6ZEDCAJZ1ZEEAATS7V0CDAFV5ZECnAPGYZICZAN6OZECAAMmQZEDFASZUQ0BaAOKgZEDCATkvUICEAUzSSYDxASHBZEEBAQPVV0BIAVO9NUAjAT03PECSACNuUECeARjQUICxARLTNYCVATrdV0C7AMh3ZECtAT/sSUDeAR+5ZEBDAQCtZEDgAMBvZEBAALOWL0BzAIuFZIAQATjWLwAA'),(18,'omega','5hWmReYAazVHj0sg7s9vY412sxV-08aI','$2y$13$Y6kl6wRy3ltyFdm9ZQEiPuc7.Mn4a7Z6NEaa3JtymSMkPBffqK66u',NULL,'omekh2016@gmail.com',10,1490593767,1490594132,'KHAIDEM','OMEGA','KHURAI KONSAM LEIKI','Rk1SACAyMAAAAAEyAAABPAFiAMUAxQEAAAAoLkCMAK+LZEBxALOXZECsAOn/XUCVAPGrUEDCAOmEXUBvAOwiZEDTAOlyZEBnAQq7ZIA/AJKUSUBnAGB/ZEDzAHFqZIBFAGCDPEECAQtaZEBKAEBzQ0DkADP0XUBkAB/0V0CpAM2NZEB5AKQEXUCJAIqFZEDEAJRyZIByAIoDZECQAHiAZEBNAJ2XV0BBAKQXSUC/ARvWXYC5ASXUXUBXAR64ZECNAD9xZED/AGhlV0C/AClqZIDgAUhdG0B7ANKkZIC6AN2KXUDLALx0ZEDQANF0ZICrAPuuXYBXAKGaXUC7AGhxZIBIAPCvZECAAFl2ZEDeARhjZIDFASnbXUEMAH/rPECCAT/UZEC9AU1WQ0BoAVJKIQAA');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `token`
--

DROP TABLE IF EXISTS `token`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `token` (
  `user_id` int(11) NOT NULL,
  `code` varchar(32) NOT NULL,
  `created_at` int(11) NOT NULL,
  `type` smallint(6) NOT NULL,
  UNIQUE KEY `token_unique` (`user_id`,`code`,`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `token`
--

LOCK TABLES `token` WRITE;
/*!40000 ALTER TABLE `token` DISABLE KEYS */;
/*!40000 ALTER TABLE `token` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_branch`
--

DROP TABLE IF EXISTS `user_branch`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_branch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `branch_id` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_branch`
--

LOCK TABLES `user_branch` WRITE;
/*!40000 ALTER TABLE `user_branch` DISABLE KEYS */;
INSERT INTO `user_branch` VALUES (1,1,1),(2,2,2),(3,3,2),(4,4,1),(5,7,1),(6,7,1),(7,5,1),(8,8,1),(9,9,2),(10,10,1),(11,11,1),(12,12,1),(13,13,1),(14,14,2),(15,15,1),(16,16,2),(17,6,1),(18,17,1),(19,18,1);
/*!40000 ALTER TABLE `user_branch` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warehouse`
--

DROP TABLE IF EXISTS `warehouse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `warehouse` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `warehouse_code` varchar(10) DEFAULT NULL,
  `warehouse_name` varchar(20) DEFAULT NULL,
  `warehouse_location` varchar(45) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `warehouse_active_status` varchar(1) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `warehouse_r_branch_idx` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouse`
--

LOCK TABLES `warehouse` WRITE;
/*!40000 ALTER TABLE `warehouse` DISABLE KEYS */;
INSERT INTO `warehouse` VALUES (1,'KHU-1','Khurai 1','Khurai',1,'y'),(2,'SANGW1','SANG WAREHOUSE 1','SANGAKPHAM',2,'y'),(5,'KHU-2','UNDER GODOWN','NEAR CHINGJOIBI',1,'y'),(6,'LUWANSAM','Luwangbungsam','Luwangbungsam',3,'y');
/*!40000 ALTER TABLE `warehouse` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2017-04-01 11:17:52
