-- MySQL dump 10.16  Distrib 10.1.25-MariaDB, for Win32 (AMD64)
--
-- Host: localhost    Database: lis2017
-- ------------------------------------------------------
-- Server version	10.1.25-MariaDB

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
  `tax_rate` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_item_r_item_idx` (`item_id`),
  KEY `purchase_order_item_purchase_order_idx` (`purchase_order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=429 DEFAULT CHARSET=latin1;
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
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=latin1;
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
) ENGINE=InnoDB AUTO_INCREMENT=313 DEFAULT CHARSET=latin1;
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
) ENGINE=InnoDB AUTO_INCREMENT=599 DEFAULT CHARSET=latin1;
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
  `stock_receipt_updated_by` varchar(30) DEFAULT NULL,
  `stock_receipt_updated_on` datetime DEFAULT NULL,
  `stock_receipt_update_ops` varchar(3) DEFAULT NULL,
  `stock_receipt_remarks` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_receipt_by_financial_year` (`financial_year`,`id`,`purchase_order_id`,`stock_receipt_status`,`stock_receipt_no`),
  KEY `stock_receipt_r_purchase_order_idx` (`purchase_order_id`),
  KEY `stock_receipt_r_fin_year_idx` (`financial_year`)
) ENGINE=InnoDB AUTO_INCREMENT=355 DEFAULT CHARSET=latin1;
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
  `tax_type` int(11) DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=310 DEFAULT CHARSET=latin1;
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
  `sales_payment_updated_by` varchar(30) DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=9295 DEFAULT CHARSET=latin1;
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
  `driver_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `stock_delivery_updated_by` varchar(30) DEFAULT NULL,
  `stock_delivery_updated_on` datetime DEFAULT NULL,
  `stock_delivery_update_ops` varchar(3) DEFAULT NULL,
  `stock_delivery_remarks` varchar(100) DEFAULT NULL,
  `adjust_no` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_delivery_r_fin_year_idx` (`financial_year_id`),
  KEY `stock_delivery_r_sales_order_idx` (`sales_order_id`),
  KEY `stock_delivery_r_branch_idx` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6372 DEFAULT CHARSET=latin1;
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
  `invoice` varchar(50) DEFAULT NULL,
  `sales_order_status` varchar(3) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `online_client_id` int(11) DEFAULT NULL,
  `online` varchar(3) NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=711 DEFAULT CHARSET=latin1;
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
) ENGINE=InnoDB AUTO_INCREMENT=879 DEFAULT CHARSET=latin1;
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
  `stock_distribution_updated_by` varchar(30) DEFAULT NULL,
  `stock_distribution_updated_on` datetime DEFAULT NULL,
  `stock_distribution_update_ops` varchar(3) DEFAULT NULL,
  `stock_distribution_reason` varchar(100) DEFAULT NULL,
  `create_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_distribution_r_fin_year_idx` (`financial_year_id`),
  KEY `stock_distribution_r_warehouse_s_idx` (`source_warehouse_id`),
  KEY `stock_distribution_r_warehouse_t_idx` (`target_warehouse_id`),
  KEY `stock_distribution_r_branch_s_idx` (`source_branch`),
  KEY `stock_distribution_r_branch_t_idx` (`target_branch`)
) ENGINE=InnoDB AUTO_INCREMENT=695 DEFAULT CHARSET=latin1;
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
  `expenditure_no` varchar(11) DEFAULT NULL,
  `c_ledger_id` int(11) NOT NULL,
  `d_ledger_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `remark` text NOT NULL,
  `updated_by` varchar(30) NOT NULL,
  `updated_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_id` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3395 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `online_sales_complete`
--

DROP TABLE IF EXISTS `online_sales_complete`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `online_sales_complete` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_order_id` int(11) NOT NULL,
  `truck_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `status` varchar(3) DEFAULT NULL,
  `remark` int(11) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_on` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_order_id` (`sales_order_id`),
  KEY `truck_id` (`truck_id`),
  KEY `driver_id` (`driver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_item_online`
--

DROP TABLE IF EXISTS `sales_item_online`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_item_online` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_order_id` int(11) DEFAULT NULL,
  `product_id` varchar(45) DEFAULT NULL,
  `price` varchar(45) DEFAULT NULL,
  `amount` varchar(45) DEFAULT NULL,
  `quantity` varchar(45) DEFAULT NULL,
  `remark` varchar(200) DEFAULT NULL,
  `status` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2331 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sales_order_online`
--

DROP TABLE IF EXISTS `sales_order_online`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales_order_online` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) DEFAULT NULL,
  `sales_order_no` varchar(20) DEFAULT NULL,
  `date` datetime NOT NULL,
  `description` varchar(200) DEFAULT NULL,
  `remark` varchar(200) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `status` varchar(45) NOT NULL DEFAULT '',
  `new_order` varchar(1) NOT NULL,
  `s_date` datetime NOT NULL,
  `e_date` datetime NOT NULL,
  `payment_mode` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1650 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `stock_audit`
--

DROP TABLE IF EXISTS `stock_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_audit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) NOT NULL,
  `warehouse_id` int(11) NOT NULL,
  `quantity_before_update` decimal(11,2) NOT NULL,
  `quantity_added` decimal(11,2) NOT NULL DEFAULT '0.00',
  `updated_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8884 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2018-03-31 20:34:59
-- MySQL dump 10.16  Distrib 10.1.25-MariaDB, for Win32 (AMD64)
--
-- Host: localhost    Database: lis2017
-- ------------------------------------------------------
-- Server version	10.1.25-MariaDB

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
INSERT INTO `auth_assignment` VALUES ('admin','1',1442035528),('admin','10',1453289184),('admin','17',1510905980),('admin','18',1510828654),('admin-bill','1',1500364980),('Distribution','11',1467806028),('Distribution','12',1467898982),('Distribution','13',1453386660),('Distribution','15',1461479645),('Distribution','17',1490593383),('Distribution','18',1490593776),('Distribution','20',1503637914),('Distribution','21',1504941717),('Distribution','22',1518863284),('Distribution','9',1453288907),('distribution/stock-distribution/approve','1',1519381885),('distribution/stock-distribution/pdf','1',1519381882),('Expenditure','12',1512627145),('Expenditure','22',1518863258),('purchase','1',1452152388),('purchase','10',1467898940),('purchase','12',1467898972),('purchase','17',1501741461),('purchase','18',1510035155),('purchase/purchase-order/create','1',1452152385),('purchase/purchase-order/itemlist','1',1452152376),('purchase/purchase-order/tax-rate','1',1513854704),('Report','11',1470814233),('Report','12',1512627133),('Report','16',1504772247),('Report','17',1490593376),('Report','18',1490595622),('Report','20',1503637905),('Report','21',1504941712),('Report','22',1518863263),('Report','9',1470814332),('Sales','10',1467898961),('Sales','11',1467806014),('Sales','12',1467898987),('Sales','13',1453386641),('Sales','14',1459238070),('Sales','15',1461479631),('Sales','17',1490593373),('Sales','18',1490593783),('Sales','19',1501674950),('Sales','20',1503637902),('Sales','21',1504941709),('Sales','22',1518863252),('Sales','9',1453288915),('sales/salesorder/create','1',1451976051),('sales/salesorder/print_tax_free','1',1519110540),('setup','11',1470814239),('setup','12',1467899001),('setup','13',1453386654),('setup','14',1459238076),('setup','15',1461479634),('setup','17',1510905976),('setup','18',1492671202),('setup','9',1458452980),('setup/branch/create','1',1451976051),('setup/branch/create','2',1444737737),('setup/branch/delete','1',1451976051),('setup/branch/index','1',1451976051),('setup/branch/update','1',1451976051),('setup/branch/update','2',1450852337),('setup/branch/view','1',1451976051),('setup/customer/create','1',1451976051),('setup/customer/delete','1',1451976051),('setup/customer/index','1',1451976051),('setup/customer/update','1',1451976051),('setup/customer/view','1',1451976051),('setup/customertype/create','1',1451976051),('setup/customertype/delete','1',1451976051),('setup/customertype/index','1',1451976051),('setup/customertype/update','1',1451976051),('setup/customertype/update','2',1450852345),('setup/customertype/view','1',1451976051),('setup/financialyear/create','1',1451976051),('setup/financialyear/delete','1',1451976051),('setup/financialyear/index','1',1451976051),('setup/financialyear/update','1',1451976051),('setup/financialyear/view','1',1451976051),('setup/item/create','1',1451976051),('setup/item/delete','1',1451976051),('setup/item/index','1',1451976051),('setup/item/update','1',1451976051),('setup/item/view','1',1451976051),('setup/itemtax/create','1',1451976051),('setup/itemtax/delete','1',1451976051),('setup/itemtax/index','1',1451976051),('setup/itemtax/update','1',1451976051),('setup/itemtax/view','1',1451976051),('setup/itemtype/create','1',1451976051),('setup/itemtype/delete','1',1451976051),('setup/itemtype/index','1',1451976052),('setup/itemtype/update','1',1451976052),('setup/itemtype/view','1',1451976052),('setup/itemuom/create','1',1451976052),('setup/itemuom/delete','1',1451976052),('setup/itemuom/index','1',1451976052),('setup/itemuom/update','1',1451976052),('setup/itemuom/view','1',1451976052),('setup/status/create','1',1451976052),('setup/status/delete','1',1451976052),('setup/status/index','1',1451976052),('setup/status/update','1',1451976052),('setup/status/view','1',1451976052),('setup/supplier/create','1',1451976052),('setup/supplier/delete','1',1451976052),('setup/supplier/index','1',1451976052),('setup/supplier/update','1',1451976052),('setup/supplier/view','1',1451976052),('setup/supplieritem/create','1',1451976052),('setup/supplieritem/delete','1',1451976052),('setup/supplieritem/index','1',1451976052),('setup/supplieritem/update','1',1451976052),('setup/supplieritem/view','1',1451976052),('setup/suppliertype/create','1',1451976052),('setup/suppliertype/delete','1',1451976052),('setup/suppliertype/index','1',1451976052),('setup/suppliertype/update','1',1451976052),('setup/suppliertype/view','1',1451976052),('setup/tax/create','1',1451976052),('setup/tax/delete','1',1451976052),('setup/tax/index','1',1451976052),('setup/tax/update','1',1451976052),('setup/tax/view','1',1451976052),('setup/uom/create','1',1451976052),('setup/uom/delete','1',1451976052),('setup/uom/index','1',1451976052),('setup/uom/update','1',1451976052),('setup/uom/view','1',1451976052),('setup/warehouse/create','1',1451976052),('setup/warehouse/delete','1',1451976052),('setup/warehouse/index','1',1451976052),('setup/warehouse/update','1',1451976052),('setup/warehouse/view','1',1451976052),('site/signup','1',1451976052),('stock Delivery','10',1467898954),('stock Delivery','11',1467806006),('stock Delivery','12',1467898979),('stock Delivery','13',1453386645),('stock Delivery','14',1459238082),('stock Delivery','15',1461479641),('stock Delivery','17',1490593387),('stock Delivery','18',1490593788),('stock Delivery','20',1503637909),('stock Delivery','21',1504941720),('stock Delivery','22',1518863278),('stock Delivery','9',1453289009),('stock receipt','10',1467898954),('stock receipt','11',1467806009),('stock receipt','12',1467898979),('stock receipt','13',1453386649),('stock receipt','14',1459238080),('stock receipt','15',1461479643),('stock receipt','16',1506951957),('stock receipt','17',1490593389),('stock receipt','18',1490593790),('stock receipt','19',1452496136),('stock receipt','20',1503637922),('stock receipt','21',1504941724),('stock receipt','22',1518863280),('stock receipt','9',1458452983),('view for end','10',1467898954),('view for end','12',1467898979);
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
INSERT INTO `auth_item` VALUES ('/*',2,NULL,NULL,NULL,1442575731,1442575731),('/purchase/purchase-order/tax-rates',2,NULL,NULL,NULL,1513855233,1513855233),('/purchase/purchaseorder/tax-rates',2,NULL,NULL,NULL,1513855145,1513855145),('/reporting/default',2,NULL,NULL,NULL,1470813914,1470813914),('/reporting/default/*',2,NULL,NULL,NULL,1470813951,1470813951),('/tesRoute',2,NULL,NULL,NULL,1442564754,1442564754),('admin',1,NULL,NULL,NULL,1441882471,1450940770),('admin-bill',1,'allow to update bill before submit',NULL,NULL,1500363064,1500363064),('Distribution',1,'user will be able to manipulate the Distribution table',NULL,NULL,1452230451,1452230498),('distribution/stock-distribution/back',2,NULL,NULL,NULL,1452230952,1452230952),('distribution/stock-distribution/cancel',2,NULL,NULL,NULL,1452230974,1452230974),('distribution/stock-distribution/create',2,NULL,NULL,NULL,1452230990,1452230990),('distribution/stock-distribution/delete',2,NULL,NULL,NULL,1452231013,1452231013),('distribution/stock-distribution/index',2,'distribution',NULL,NULL,1452230906,1452230906),('distribution/stock-distribution/itemselect',2,NULL,NULL,NULL,1452231125,1452231125),('distribution/stock-distribution/pdf',2,NULL,NULL,NULL,1519381812,1519381812),('distribution/stock-distribution/process',2,NULL,NULL,NULL,1519815231,1519815231),('distribution/stock-distribution/receive',2,NULL,NULL,NULL,1519381869,1519818568),('distribution/stock-distribution/rejected',2,NULL,NULL,NULL,1522500112,1522500112),('distribution/stock-distribution/submit',2,NULL,NULL,NULL,1519815241,1519815241),('distribution/stock-distribution/uomalt',2,NULL,NULL,NULL,1452231164,1452231164),('distribution/stock-distribution/uomdef',2,NULL,NULL,NULL,1452231098,1452231098),('distribution/stock-distribution/update',2,NULL,NULL,NULL,1519815212,1519815212),('distribution/stock-distribution/view',2,NULL,NULL,NULL,1452230929,1452230929),('distribution/stock-distribution/warehouses',2,NULL,NULL,NULL,1452231078,1452231078),('distribution/stock-distribution/warehousesfind',2,NULL,NULL,NULL,1452231151,1452231151),('Expenditure',1,NULL,NULL,NULL,1508310035,1508310035),('expenditure/expenditure/create',2,NULL,NULL,NULL,1508310130,1508310130),('expenditure/expenditure/index',2,NULL,NULL,NULL,1508310154,1508310154),('expenditure/expenditure/view',2,NULL,NULL,NULL,1508310169,1508310169),('purchase',1,'this role allow to create and used purchase',NULL,NULL,1452151879,1452151879),('purchase/purchase-order/back',2,NULL,NULL,NULL,1452161472,1452161472),('purchase/purchase-order/backup',2,NULL,NULL,NULL,1453355367,1453355367),('purchase/purchase-order/cancel',2,NULL,NULL,NULL,1452161454,1452161454),('purchase/purchase-order/changeuom',2,NULL,NULL,NULL,1452161678,1452161678),('purchase/purchase-order/create',2,'create purchase order',NULL,NULL,1452151594,1452151594),('purchase/purchase-order/delete',2,NULL,NULL,NULL,1452161596,1452161596),('purchase/purchase-order/getitemdetail',2,NULL,NULL,NULL,1452152786,1452152786),('purchase/purchase-order/index',2,'purchase order index',NULL,NULL,1452151741,1452151741),('purchase/purchase-order/itemlist',2,'purchase',NULL,NULL,1452152288,1452152288),('purchase/purchase-order/payment',2,NULL,NULL,NULL,1452161390,1452161390),('purchase/purchase-order/pdf',2,NULL,NULL,NULL,1518770095,1518770095),('purchase/purchase-order/submit',2,NULL,NULL,NULL,1452160996,1452160996),('purchase/purchase-order/tax-rates',2,NULL,NULL,NULL,1513854611,1513855042),('purchase/purchase-order/uomlist',2,NULL,NULL,NULL,1452152931,1452152931),('purchase/purchase-order/update',2,NULL,NULL,NULL,1452161578,1452161578),('purchase/purchase-order/view',2,NULL,NULL,NULL,1452161650,1452161650),('purchase/purchase-order/view1',2,NULL,NULL,NULL,1452153784,1452153784),('purchase/purchase-order/view2',2,NULL,NULL,NULL,1452161771,1452161771),('purchase/purchase-order/viewNoInvoice',2,NULL,NULL,NULL,1452161825,1452161825),('purchase/purchase-order/viewpayment',2,NULL,NULL,NULL,1452161755,1452161755),('Report',1,'Access report',NULL,NULL,1470814047,1470814047),('reporting',2,'allow to access report',NULL,NULL,1470813863,1470813863),('reporting/default/*',2,NULL,NULL,NULL,1470813997,1470813997),('Sales',1,'Sales',NULL,NULL,1452498678,1459233161),('sales/salesorder/cancel',2,NULL,NULL,NULL,1453356897,1453356897),('sales/salesorder/Changeuom',2,NULL,NULL,NULL,1453357235,1453357235),('sales/salesorder/create',2,NULL,NULL,NULL,1450854699,1450854699),('sales/salesorder/customer',2,NULL,NULL,NULL,1453356656,1453356656),('sales/salesorder/delete',2,NULL,NULL,NULL,1453356938,1453356938),('sales/salesorder/get_salesprice_by_totalprice_itemtype',2,NULL,NULL,NULL,1453357198,1453357198),('sales/salesorder/get_salesprice_tax',2,NULL,NULL,NULL,1453357168,1453357168),('sales/salesorder/getitemdetail',2,NULL,NULL,NULL,1453357107,1453357107),('sales/salesorder/index',2,NULL,NULL,NULL,1452498776,1452498776),('sales/salesorder/print',2,NULL,NULL,NULL,1453356694,1453356694),('sales/salesorder/print_tax_free',2,NULL,NULL,NULL,1519110132,1519110132),('sales/salesorder/process',2,NULL,NULL,NULL,1453356731,1453356731),('sales/salesorder/reserve',2,NULL,NULL,NULL,1453357002,1453357002),('sales/salesorder/reservesales',2,NULL,NULL,NULL,1453356856,1453356856),('sales/salesorder/stock',2,NULL,NULL,NULL,1453356966,1453356966),('sales/salesorder/tax',2,NULL,NULL,NULL,1453357029,1453357029),('sales/salesorder/Uomlist',2,NULL,NULL,NULL,1453357271,1453357271),('sales/salesorder/update',2,NULL,NULL,NULL,1452498800,1452498800),('sales/salesorder/view',2,NULL,NULL,NULL,1453356096,1453356096),('setup',1,'user able to manipulate the setup',NULL,NULL,1452230630,1452230630),('setup/branch/create',2,'create branch',NULL,NULL,1441867005,1441867005),('setup/branch/delete',2,'delete branch',NULL,NULL,1441867005,1441867005),('setup/branch/index',2,'create a branch index',NULL,NULL,1441867005,1441867005),('setup/branch/update',2,'update branch',NULL,NULL,1441867005,1441867005),('setup/branch/view',2,'view branch',NULL,NULL,1441867005,1441867005),('setup/customer/create',2,'create customer',NULL,NULL,1441882101,1441882101),('setup/customer/delete',2,'delete customer',NULL,NULL,1441882101,1441882101),('setup/customer/index',2,'create a customer index',NULL,NULL,1441882101,1441882101),('setup/customer/update',2,'update customer',NULL,NULL,1441882101,1441882101),('setup/customer/view',2,'view customer',NULL,NULL,1441882101,1441882101),('setup/customertype/create',2,'create customertype',NULL,NULL,1442047260,1442047260),('setup/customertype/delete',2,'delete customertype',NULL,NULL,1442047260,1442047260),('setup/customertype/index',2,'create a customertype index',NULL,NULL,1442047260,1442047260),('setup/customertype/update',2,'update customertype',NULL,NULL,1442047260,1442047260),('setup/customertype/view',2,'view customertype',NULL,NULL,1442047260,1442047260),('setup/financialyear/create',2,'financial-year create',NULL,NULL,1443602440,1443602440),('setup/financialyear/delete',2,'financial-year delete',NULL,NULL,1443602476,1443602476),('setup/financialyear/index',2,'financial-year index',NULL,NULL,1443602368,1443602368),('setup/financialyear/update',2,'financial-year update',NULL,NULL,1443602579,1443602579),('setup/financialyear/view',2,'financial-year view',NULL,NULL,1443602629,1443602629),('setup/item/create',2,'create item',NULL,NULL,1442053644,1442053644),('setup/item/delete',2,'delete item',NULL,NULL,1442053644,1442053644),('setup/item/index',2,'create a item index',NULL,NULL,1442053644,1442053644),('setup/item/update',2,'update item',NULL,NULL,1442053644,1442053644),('setup/item/view',2,'view item',NULL,NULL,1442053644,1442053644),('setup/itemtax/create',2,'create itemtax',NULL,NULL,1443599679,1443599679),('setup/itemtax/delete',2,'delete itemtax',NULL,NULL,1443599837,1443599837),('setup/itemtax/index',2,NULL,NULL,NULL,1443599574,1443599574),('setup/itemtax/update',2,'update itemtax',NULL,NULL,1443599720,1443599720),('setup/itemtax/view',2,'view itemtax',NULL,NULL,1443599754,1443599754),('setup/itemtype/create',2,'create itemtype',NULL,NULL,1442054260,1442054260),('setup/itemtype/delete',2,'delete itemtype',NULL,NULL,1442054260,1442054260),('setup/itemtype/index',2,'create a itemtype index',NULL,NULL,1442054260,1442054260),('setup/itemtype/update',2,'update itemtype',NULL,NULL,1442054260,1442054260),('setup/itemtype/view',2,'view itemtype',NULL,NULL,1442054260,1442054260),('setup/itemuom/create',2,'Create Item Uom',NULL,NULL,1443691834,1443691834),('setup/itemuom/delete',2,'Delete Item Uom',NULL,NULL,1443691928,1443691928),('setup/itemuom/index',2,'Index Item Uom',NULL,NULL,1443691894,1443691894),('setup/itemuom/update',2,'Update Item Uom',NULL,NULL,1443692028,1443692028),('setup/itemuom/view',2,'View Item Uom',NULL,NULL,1443691991,1443691991),('setup/status/create',2,'create status',NULL,NULL,1442054410,1442054410),('setup/status/delete',2,'delete status',NULL,NULL,1442054410,1442054410),('setup/status/index',2,'create a status index',NULL,NULL,1442054410,1442054410),('setup/status/update',2,'update status',NULL,NULL,1442054410,1442054410),('setup/status/view',2,'view status',NULL,NULL,1442054410,1442054410),('setup/supplier/create',2,'create supplier',NULL,NULL,1442054679,1442054679),('setup/supplier/delete',2,'delete supplier',NULL,NULL,1442054679,1442054679),('setup/supplier/index',2,'create a supplier index',NULL,NULL,1442054679,1442054679),('setup/supplier/update',2,'update supplier',NULL,NULL,1442054679,1442054679),('setup/supplier/view',2,'view supplier',NULL,NULL,1442054679,1442054679),('setup/supplieritem/create',2,'Supplier Item Create',NULL,NULL,1443696348,1443696348),('setup/supplieritem/delete',2,'Supplier Item Delete',NULL,NULL,1443696381,1443696381),('setup/supplieritem/index',2,'Supplier Item Index',NULL,NULL,1443696417,1443696417),('setup/supplieritem/update',2,'Supplier Item Update',NULL,NULL,1443696517,1443696517),('setup/supplieritem/view',2,'Supplier Item View',NULL,NULL,1443696470,1443696470),('setup/suppliertype/create',2,'create suppliertype',NULL,NULL,1442054823,1442054823),('setup/suppliertype/delete',2,'delete suppliertype',NULL,NULL,1442054823,1442054823),('setup/suppliertype/index',2,'create a suppliertype index',NULL,NULL,1442054823,1442054823),('setup/suppliertype/update',2,'update suppliertype',NULL,NULL,1442054823,1442054823),('setup/suppliertype/view',2,'view suppliertype',NULL,NULL,1442054823,1442054823),('setup/tax/create',2,'create tax',NULL,NULL,1442054923,1442054923),('setup/tax/delete',2,'delete tax',NULL,NULL,1442054923,1442054923),('setup/tax/index',2,'create a tax index',NULL,NULL,1442054923,1442054923),('setup/tax/update',2,'update tax',NULL,NULL,1442054923,1442054923),('setup/tax/view',2,'view tax',NULL,NULL,1442054923,1442054923),('setup/uom/create',2,'create uom',NULL,NULL,1442055063,1442055063),('setup/uom/delete',2,'delete uom',NULL,NULL,1442055063,1442055063),('setup/uom/index',2,'create a uom index',NULL,NULL,1442055063,1442055063),('setup/uom/update',2,'update uom',NULL,NULL,1442055063,1442055063),('setup/uom/view',2,'view uom',NULL,NULL,1442055063,1442055063),('setup/warehouse/create',2,'create warehouse',NULL,NULL,1442055230,1442055230),('setup/warehouse/delete',2,'delete warehouse',NULL,NULL,1442055230,1442055230),('setup/warehouse/index',2,'create a warehouse index',NULL,NULL,1442055230,1442055230),('setup/warehouse/update',2,'update warehouse',NULL,NULL,1442055230,1442055230),('setup/warehouse/view',2,'view warehouse',NULL,NULL,1442055230,1442055230),('site/signup',2,'Sign Up ',NULL,NULL,1444129147,1444129147),('stock Delivery',1,'user will able to manipulate the Stock Delivery',NULL,NULL,1452232430,1452232430),('stock receipt',1,'user are allow to manipulate stock receipt',NULL,NULL,1452155359,1452155359),('stock/stock-receipt/*',2,'stock receipt',NULL,NULL,1452161160,1452161160),('stock/stock-receipt/back',2,NULL,NULL,NULL,1452162742,1452162742),('stock/stock-receipt/cancelation',2,NULL,NULL,NULL,1452162762,1452162762),('stock/stock-receipt/cancelationmanual',2,NULL,NULL,NULL,1452162780,1452162780),('stock/stock-receipt/create',2,NULL,NULL,NULL,1452162607,1452162607),('stock/stock-receipt/delete',2,NULL,NULL,NULL,1452162626,1452162626),('stock/stock-receipt/index',2,'stock receipt',NULL,NULL,1452162443,1452162443),('stock/stock-receipt/index_orderd',2,NULL,NULL,NULL,1452162548,1452162548),('stock/stock-receipt/itemlist',2,NULL,NULL,NULL,1452162638,1452162638),('stock/stock-receipt/manual',2,NULL,NULL,NULL,1452162749,1452162749),('stock/stock-receipt/selectbranch',2,NULL,NULL,NULL,1452163422,1452163422),('stock/stock-receipt/view',2,NULL,NULL,NULL,1452162552,1452162552),('stock/stock-receipt/viewmanual',2,NULL,NULL,NULL,1452162568,1452162568),('stock/stock-receipt/viewpurchaseorder',2,NULL,NULL,NULL,1452162589,1452162589),('stockDelivery/stock-delivery/back',2,NULL,NULL,NULL,1452232265,1452232265),('stockDelivery/stock-delivery/cancel',2,NULL,NULL,NULL,1452232279,1452232279),('stockDelivery/stock-delivery/create',2,NULL,NULL,NULL,1452232166,1452232166),('stockDelivery/stock-delivery/delete',2,NULL,NULL,NULL,1452232190,1452232190),('stockDelivery/stock-delivery/index',2,'Stock Delivery',NULL,NULL,1452232070,1452232070),('stockDelivery/stock-delivery/index_deliver',2,NULL,NULL,NULL,1452232107,1452232107),('stockDelivery/stock-delivery/itemlist',2,NULL,NULL,NULL,1452232251,1452232251),('stockDelivery/stock-delivery/storeqty',2,NULL,NULL,NULL,1467796782,1467796782),('stockDelivery/stock-delivery/view',2,NULL,NULL,NULL,1452232121,1452232121),('stockDelivery/stock-delivery/viewsalesorder',2,NULL,NULL,NULL,1452232144,1452232144),('stockManual/stock-receipt/back',2,NULL,NULL,NULL,1452230277,1452230277),('stockManual/stock-receipt/create',2,NULL,NULL,NULL,1452163297,1452163297),('stockManual/stock-receipt/itemlist',2,NULL,NULL,NULL,1452163756,1452163756),('stockManual/stock-receipt/itemselect',2,NULL,NULL,NULL,1452164215,1452164215),('stockManual/stock-receipt/selectbranch',2,NULL,NULL,NULL,1452163621,1452163621),('stockManual/stock-receipt/uom',2,NULL,NULL,NULL,1452229976,1452229976),('stockManual/stock-receipt/uomalt',2,NULL,NULL,NULL,1452230015,1452230015),('stockManual/stock-receipt/uomdef',2,NULL,NULL,NULL,1452164371,1452164371),('stockManual/stock-receipt/view',2,NULL,NULL,NULL,1452230163,1452230163),('view for end',1,'should be assign to every user except admin as it will provide view only.... it should be used when the fiscal year is end or user which need only view',NULL,NULL,1467728846,1467728971);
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
INSERT INTO `auth_item_child` VALUES ('admin','/purchase/purchase-order/tax-rate'),('admin','Distribution'),('admin','purchase'),('admin','purchase/purchase-order/backup'),('admin','purchase/purchase-order/pdf'),('admin','purchase/purchase-order/tax-rate'),('admin','purchase/purchase-order/tax-rates'),('admin','Sales'),('admin','sales/salesorder/create'),('admin','setup'),('admin','setup/branch/create'),('admin','setup/branch/delete'),('admin','setup/branch/index'),('admin','setup/branch/update'),('admin','setup/branch/view'),('admin','setup/customer/create'),('admin','setup/customer/delete'),('admin','setup/customer/index'),('admin','setup/customer/update'),('admin','setup/customer/view'),('admin','setup/customertype/create'),('admin','setup/customertype/delete'),('admin','setup/customertype/index'),('admin','setup/customertype/update'),('admin','setup/customertype/view'),('admin','setup/financialyear/create'),('admin','setup/financialyear/delete'),('admin','setup/financialyear/index'),('admin','setup/financialyear/update'),('admin','setup/financialyear/view'),('admin','setup/item/create'),('admin','setup/item/delete'),('admin','setup/item/index'),('admin','setup/item/update'),('admin','setup/item/view'),('admin','setup/itemtax/create'),('admin','setup/itemtax/delete'),('admin','setup/itemtax/index'),('admin','setup/itemtax/update'),('admin','setup/itemtax/view'),('admin','setup/itemtype/create'),('admin','setup/itemtype/delete'),('admin','setup/itemtype/index'),('admin','setup/itemtype/update'),('admin','setup/itemtype/view'),('admin','setup/itemuom/create'),('admin','setup/itemuom/delete'),('admin','setup/itemuom/index'),('admin','setup/itemuom/update'),('admin','setup/itemuom/view'),('admin','setup/status/create'),('admin','setup/status/delete'),('admin','setup/status/index'),('admin','setup/status/update'),('admin','setup/status/view'),('admin','setup/supplier/create'),('admin','setup/supplier/delete'),('admin','setup/supplier/index'),('admin','setup/supplier/update'),('admin','setup/supplier/view'),('admin','setup/supplieritem/create'),('admin','setup/supplieritem/delete'),('admin','setup/supplieritem/index'),('admin','setup/supplieritem/update'),('admin','setup/supplieritem/view'),('admin','setup/suppliertype/create'),('admin','setup/suppliertype/delete'),('admin','setup/suppliertype/index'),('admin','setup/suppliertype/update'),('admin','setup/suppliertype/view'),('admin','setup/tax/create'),('admin','setup/tax/delete'),('admin','setup/tax/index'),('admin','setup/tax/update'),('admin','setup/tax/view'),('admin','setup/uom/create'),('admin','setup/uom/delete'),('admin','setup/uom/index'),('admin','setup/uom/update'),('admin','setup/uom/view'),('admin','setup/warehouse/create'),('admin','setup/warehouse/delete'),('admin','setup/warehouse/index'),('admin','setup/warehouse/update'),('admin','setup/warehouse/view'),('admin','site/signup'),('admin','stock Delivery'),('admin','stock receipt'),('Distribution','distribution/stock-distribution/approve'),('Distribution','distribution/stock-distribution/back'),('Distribution','distribution/stock-distribution/cancel'),('Distribution','distribution/stock-distribution/create'),('Distribution','distribution/stock-distribution/delete'),('Distribution','distribution/stock-distribution/index'),('Distribution','distribution/stock-distribution/itemselect'),('Distribution','distribution/stock-distribution/pdf'),('Distribution','distribution/stock-distribution/process'),('Distribution','distribution/stock-distribution/receive'),('Distribution','distribution/stock-distribution/rejected'),('Distribution','distribution/stock-distribution/submit'),('Distribution','distribution/stock-distribution/uomalt'),('Distribution','distribution/stock-distribution/uomdef'),('Distribution','distribution/stock-distribution/update'),('Distribution','distribution/stock-distribution/view'),('Distribution','distribution/stock-distribution/warehouses'),('Distribution','distribution/stock-distribution/warehousesfind'),('Expenditure','expenditure/expenditure/create'),('Expenditure','expenditure/expenditure/index'),('Expenditure','expenditure/expenditure/view'),('purchase','purchase/purchase-order/back'),('purchase','purchase/purchase-order/cancel'),('purchase','purchase/purchase-order/changeuom'),('purchase','purchase/purchase-order/create'),('purchase','purchase/purchase-order/delete'),('purchase','purchase/purchase-order/getitemdetail'),('purchase','purchase/purchase-order/index'),('purchase','purchase/purchase-order/itemlist'),('purchase','purchase/purchase-order/payment'),('purchase','purchase/purchase-order/submit'),('purchase','purchase/purchase-order/uomlist'),('purchase','purchase/purchase-order/update'),('purchase','purchase/purchase-order/view'),('purchase','purchase/purchase-order/view1'),('purchase','purchase/purchase-order/view2'),('purchase/purchase-order/tax-rate','/purchase/purchase-order/tax-rate'),('purchase/purchase-order/tax-rates','/purchase/purchase-order/tax-rates'),('purchase/purchase-order/tax-rates','/purchase/purchaseorder/tax-rates'),('Report','reporting/default/*'),('reporting/default/*','/reporting/default/*'),('setup','setup/branch/create'),('setup','setup/branch/delete'),('setup','setup/branch/index'),('setup','setup/branch/update'),('setup','setup/branch/view'),('setup','setup/customer/create'),('setup','setup/customer/delete'),('setup','setup/customer/index'),('setup','setup/customer/update'),('setup','setup/customer/view'),('setup','setup/customertype/create'),('setup','setup/customertype/delete'),('setup','setup/customertype/index'),('setup','setup/customertype/update'),('setup','setup/customertype/view'),('setup','setup/financialyear/create'),('setup','setup/financialyear/delete'),('setup','setup/financialyear/index'),('setup','setup/financialyear/update'),('setup','setup/financialyear/view'),('setup','setup/item/create'),('setup','setup/item/delete'),('setup','setup/item/index'),('setup','setup/item/update'),('setup','setup/item/view'),('setup','setup/itemtax/create'),('setup','setup/itemtax/delete'),('setup','setup/itemtax/index'),('setup','setup/itemtax/update'),('setup','setup/itemtax/view'),('setup','setup/itemtype/create'),('setup','setup/itemtype/delete'),('setup','setup/itemtype/index'),('setup','setup/itemtype/update'),('setup','setup/itemtype/view'),('setup','setup/itemuom/create'),('setup','setup/itemuom/delete'),('setup','setup/itemuom/index'),('setup','setup/itemuom/update'),('setup','setup/itemuom/view'),('setup','setup/status/create'),('setup','setup/status/delete'),('setup','setup/status/index'),('setup','setup/status/update'),('setup','setup/status/view'),('setup','setup/supplier/create'),('setup','setup/supplier/delete'),('setup','setup/supplier/index'),('setup','setup/supplier/update'),('setup','setup/supplier/view'),('setup','setup/supplieritem/create'),('setup','setup/supplieritem/delete'),('setup','setup/supplieritem/index'),('setup','setup/supplieritem/update'),('setup','setup/supplieritem/view'),('setup','setup/suppliertype/create'),('setup','setup/suppliertype/delete'),('setup','setup/suppliertype/index'),('setup','setup/suppliertype/update'),('setup','setup/suppliertype/view'),('setup','setup/tax/create'),('setup','setup/tax/delete'),('setup','setup/tax/index'),('setup','setup/tax/update'),('setup','setup/tax/view'),('setup','setup/uom/create'),('setup','setup/uom/delete'),('setup','setup/uom/index'),('setup','setup/uom/update'),('setup','setup/uom/view'),('setup','setup/warehouse/create'),('setup','setup/warehouse/delete'),('setup','setup/warehouse/index'),('setup','setup/warehouse/update'),('setup','setup/warehouse/view'),('setup','site/signup'),('stock Delivery','stockDelivery/stock-delivery/back'),('stock Delivery','stockDelivery/stock-delivery/cancel'),('stock Delivery','stockDelivery/stock-delivery/create'),('stock Delivery','stockDelivery/stock-delivery/delete'),('stock Delivery','stockDelivery/stock-delivery/index'),('stock Delivery','stockDelivery/stock-delivery/index_deliver'),('stock Delivery','stockDelivery/stock-delivery/itemlist'),('stock Delivery','stockDelivery/stock-delivery/storeqty'),('stock Delivery','stockDelivery/stock-delivery/view'),('stock Delivery','stockDelivery/stock-delivery/viewsalesorder'),('stock receipt','stock/stock-receipt/*'),('stock receipt','stock/stock-receipt/back'),('stock receipt','stock/stock-receipt/cancelation'),('stock receipt','stock/stock-receipt/cancelationmanual'),('stock receipt','stock/stock-receipt/create'),('stock receipt','stock/stock-receipt/delete'),('stock receipt','stock/stock-receipt/index'),('stock receipt','stock/stock-receipt/index_orderd'),('stock receipt','stock/stock-receipt/itemlist'),('stock receipt','stock/stock-receipt/manual'),('stock receipt','stock/stock-receipt/selectbranch'),('stock receipt','stock/stock-receipt/view'),('stock receipt','stock/stock-receipt/viewmanual'),('stock receipt','stock/stock-receipt/viewpurchaseorder'),('stock receipt','stockManual/stock-receipt/back'),('stock receipt','stockManual/stock-receipt/create'),('stock receipt','stockManual/stock-receipt/itemlist'),('stock receipt','stockManual/stock-receipt/itemselect'),('stock receipt','stockManual/stock-receipt/selectbranch'),('stock receipt','stockManual/stock-receipt/uomalt'),('stock receipt','stockManual/stock-receipt/uomdef'),('stock receipt','stockManual/stock-receipt/view'),('view for end','distribution/stock-distribution/index'),('view for end','distribution/stock-distribution/view'),('view for end','purchase/purchase-order/index'),('view for end','purchase/purchase-order/view'),('view for end','purchase/purchase-order/view1'),('view for end','purchase/purchase-order/view2'),('view for end','purchase/purchase-order/viewNoInvoice'),('view for end','purchase/purchase-order/viewpayment'),('view for end','sales/salesorder/index'),('view for end','sales/salesorder/view'),('view for end','setup/branch/index'),('view for end','setup/branch/view'),('view for end','setup/customer/index'),('view for end','setup/customer/view'),('view for end','setup/customertype/index'),('view for end','setup/customertype/view'),('view for end','setup/financialyear/index'),('view for end','setup/financialyear/view'),('view for end','setup/item/index'),('view for end','setup/item/view'),('view for end','setup/itemtax/index'),('view for end','setup/itemtax/view'),('view for end','setup/itemtype/index'),('view for end','setup/itemtype/view'),('view for end','setup/itemuom/index'),('view for end','setup/itemuom/view'),('view for end','setup/status/index'),('view for end','setup/status/view'),('view for end','setup/supplier/index'),('view for end','setup/supplier/view'),('view for end','setup/supplieritem/index'),('view for end','setup/supplieritem/view'),('view for end','setup/suppliertype/index'),('view for end','setup/suppliertype/view'),('view for end','setup/tax/index'),('view for end','setup/tax/view'),('view for end','setup/uom/index'),('view for end','setup/uom/view'),('view for end','setup/warehouse/index'),('view for end','setup/warehouse/view'),('view for end','stock/stock-receipt/index'),('view for end','stock/stock-receipt/index_orderd'),('view for end','stock/stock-receipt/view'),('view for end','stock/stock-receipt/viewmanual'),('view for end','stock/stock-receipt/viewpurchaseorder'),('view for end','stockDelivery/stock-delivery/index'),('view for end','stockDelivery/stock-delivery/index_deliver'),('view for end','stockDelivery/stock-delivery/view'),('view for end','stockDelivery/stock-delivery/viewsalesorder'),('view for end','stockManual/stock-receipt/view');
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
INSERT INTO `counter` VALUES ('customer_counter','38'),('invoice_counter','2535'),('online_customer','1'),('reserve','3'),('reserved_item','3'),('sales_invoice','10025'),('sales_item','23357'),('sales_item_online','0'),('sales_item_tax','17556'),('sales_order','10025'),('sales_order_online','1514'),('sales_payment','13996'),('sales_return','4'),('sales_return_item','4'),('truck_counter','10');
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
INSERT INTO `counter_dailly` VALUES ('Adjust_no','0000-00-00',0),('distribution_no','2018-03-31',2),('expenditure_no','2018-03-31',11),('purchase_order_no','2018-03-31',1),('recovery_no','2018-03-31',2),('sales_online','2018-03-19',1),('sales_order_no','2016-01-21',0),('sales_order_no_KHU','2018-04-02',1),('sales_order_no_SAN','2018-03-31',1),('stock_receipt_no','2018-03-31',1),('Stock_receipt_no_adj','2018-03-31',35);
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
  `online_id` int(11) DEFAULT NULL,
  `customer_name` varchar(45) DEFAULT NULL,
  `customer_address` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(45) DEFAULT NULL,
  `customer_email` varchar(60) DEFAULT NULL,
  `geo_location` varchar(60) DEFAULT NULL,
  `customer_updated_by` varchar(50) DEFAULT NULL,
  `customer_updated_on` datetime DEFAULT NULL,
  `customer_update_ops` varchar(3) DEFAULT NULL,
  `customer_remarks` varchar(100) DEFAULT NULL,
  `gstin` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_r_customer_type_idx` (`customer_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1848 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer`
--

LOCK TABLES `customer` WRITE;
/*!40000 ALTER TABLE `customer` DISABLE KEYS */;
INSERT INTO `customer` VALUES (1,'1234','y',1,272,'Walk In','KHURAI & Sangakpham Bazar','',NULL,NULL,'admin','2017-12-21 17:12:58','UPD','','12345'),(2,'Nandini123','y',1,NULL,'Eteima Nandini','imphal','',NULL,NULL,'1','2016-01-22 08:01:09','CRT','',NULL),(3,'Khu12','y',1,578,'Ka.Manoranjan','khurai','',NULL,NULL,'10','2016-01-21 11:01:53','CRT','',NULL),(4,'KHU1','y',3,NULL,'DR.GOLMEI','KAKHULONG BAZAR','+91',NULL,NULL,'ranjit','2016-04-14 07:04:46','UPD','',NULL),(5,'KHU2','y',1,NULL,'Horizon Hospital & Research Institute','Khurai Soibam Leikai, Ayang Pali Road, Porompat','91',NULL,NULL,'Rajeev','2016-03-30 15:03:07','UPD','',NULL),(6,'KHU3','y',2,NULL,'KA.BASANTA','POROMPAT','',NULL,NULL,'10','2016-01-21 14:01:45','CRT','',NULL),(7,'KHU4','y',3,NULL,'KA.INAO','KHURAI','',NULL,NULL,'10','2016-01-21 14:01:25','CRT','',NULL),(8,'KHU5','n',3,NULL,'KA RAMKUMAR(WORKSHOP)','KHURAI','',NULL,NULL,'1','2016-01-21 14:01:43','CRT','',NULL),(9,'9612364922','y',3,NULL,'Dr Khashim','Nagaram Imphal','9612364922',NULL,NULL,'1','2016-01-21 08:01:50','CRT','',NULL),(10,'Sang 1','y',3,388,'SI RAJIV','MANTRIPUKHRI','9856024545',NULL,NULL,'Daboi','2016-04-24 12:04:42','UPD','',NULL),(11,'Sang 2','y',3,NULL,'Th.Thanin','Sang','',NULL,NULL,'10','2016-01-21 04:01:49','CRT','',NULL),(12,'Sang 3','y',1,443,'KA DIJU','LAIPHAM KHUNOU','8731871971',NULL,NULL,'Daboi','2016-06-05 10:06:05','UPD','',NULL),(13,'KHU 6','y',3,NULL,'KAMANG PRIMARY SCHOOL','S','',NULL,NULL,'10','2016-01-21 04:01:23','CRT','',NULL),(14,'KHU 7','y',3,NULL,'NE.MUKTA','KHURAI','',NULL,NULL,'Daboi','2016-08-24 13:08:20','UPD','',NULL),(15,'KHU 8','y',3,NULL,'R.K.ACHAUSANA','KHURAI CHAITHABI LEIRAK','+91 8118936566',NULL,NULL,'ranjit','2016-11-18 18:11:57','UPD','C/O ADMIN',NULL),(16,'kHU 9','y',3,NULL,'R.K SANAYAIMA','LANGIL','',NULL,NULL,'10','2016-01-21 05:01:38','CRT','',NULL),(17,'KHU 10','y',3,NULL,'SIR LIEN GANGTE','NEW CHECKON','',NULL,NULL,'10','2016-01-21 05:01:02','CRT','',NULL),(18,'KHU 11','y',3,NULL,'SIR RAICHANDRA','KHURAI','+91 9862838286',NULL,NULL,'ranjit','2016-04-14 09:04:37','UPD','',NULL),(19,'KHU 12','y',1,340,'TAMO OKENJIT','THANGMEIBAND','',NULL,NULL,'admin','2016-01-22 14:01:46','UPD','',NULL),(20,'KHU 13','y',1,NULL,'TAMO OKENJIT(LAMLAI)','IRABOT PARK,LAMLAI','',NULL,NULL,'10','2016-01-21 05:01:11','CRT','',NULL),(21,'KHU 14','y',1,NULL,'TAMO NIRMAL','PISHUM THONG','',NULL,NULL,'10','2016-01-21 05:01:24','CRT','',NULL),(22,'KHU 15','y',1,NULL,'GURU C/O MAMMA SHUBASH','KHURAI','',NULL,NULL,'10','2016-01-21 05:01:21','CRT','',NULL),(23,'KHU 16','y',3,NULL,'TAMO NIRANJAN','KHUMAN LAMPAK','',NULL,NULL,'10','2016-01-21 05:01:57','CRT','',NULL),(24,'KHU 17','y',3,NULL,'KA LOKEN','KHURAI','',NULL,NULL,'10','2016-01-21 05:01:00','CRT','',NULL),(26,'KHU 18','y',3,NULL,'TAMO ALLAHUDDIN','HAPTTA','',NULL,NULL,'10','2016-01-21 05:01:57','CRT','',NULL),(27,'KHU 19','y',3,NULL,'VICTOR C/O RATAN LAMLONG','LAMLONG','',NULL,NULL,'10','2016-01-21 05:01:28','CRT','',NULL),(28,'KHU 20','y',3,556,'TAMO BIRJIT','KAKWA ','',NULL,NULL,'suraj','2016-06-04 11:06:46','UPD','',NULL),(29,'KHU 21','y',3,NULL,'DA LALBOI HAOKIP','MANTRIPUKHRI','+91 9402980083',NULL,NULL,'suraj','2016-09-20 14:09:16','UPD','',NULL),(30,'KHU 22','y',3,NULL,'EBAI BINOD','KHURAI','',NULL,NULL,'10','2016-01-21 10:01:13','CRT','',NULL),(31,'KHU 23','y',3,NULL,'DIAMOND','SANGAIPROU','',NULL,NULL,'10','2016-01-21 11:01:48','CRT','',NULL),(32,'KHU 24','y',3,NULL,'TWINKLE STAR ACADEMY','KHONGBA HUIREM LEIKAI','',NULL,NULL,'10','2016-01-21 11:01:04','CRT','',NULL),(33,'KHU 25','y',3,NULL,'RUPACHAN','PISHUM THONG','',NULL,NULL,'admin','2016-08-08 18:08:15','UPD','',NULL),(34,'KHU 26','y',3,445,'OJA UMAKANTA','SINGJAMEI','9612637445',NULL,NULL,'admin','2018-03-14 16:03:35','UPD','',''),(35,'KHU 27','y',3,NULL,'AUNTY CHONGBOI','LANGOL SPORTS VILLAGE','',NULL,NULL,'10','2016-01-21 11:01:09','CRT','',NULL),(36,'KHU 28','y',3,NULL,'P.CHONGLOI','NEAR KBC CHURCH,LANGOL SPORTS VILLAGE','8413874386',NULL,NULL,'Rajeev','2016-06-22 15:06:31','UPD','',NULL),(37,'KHU 29','y',4,NULL,'ANAND','RIMS ROAD','+91 8575854941',NULL,NULL,'suraj','2016-10-06 13:10:08','UPD','C/O DINA',NULL),(38,'KHU 30','y',3,NULL,'IBOHANBI C/O OJA UMAKANTA','SINGJAMEI','',NULL,NULL,'10','2016-01-21 11:01:11','CRT','',NULL),(39,'KHU 31','y',3,NULL,'NEERAJ SHARMA','THANGMEIBAND','9862189428',NULL,NULL,'ronal','2016-08-26 11:08:43','UPD','',NULL),(40,'KHU 32','y',3,NULL,'TAMO BENERJI','KHURAI','',NULL,NULL,'10','2016-01-21 12:01:55','CRT','',NULL),(41,'SANG 4','y',3,NULL,'ANAND LABOUR','Sang','',NULL,NULL,'10','2016-01-21 12:01:51','CRT','',NULL),(42,'SANG 5','y',3,NULL,'ANGAM','Sang','',NULL,NULL,'10','2016-01-21 12:01:49','CRT','',NULL),(43,'SANG 6','y',3,NULL,'BOCHA C/O NINGTHI FAST FOOD','SANGAKPHAM','',NULL,NULL,'10','2016-01-21 12:01:38','CRT','',NULL),(44,'SANG 7','y',3,NULL,'BOI SAWOMBUNG C/O VIKRAM STAFF','SAWOMBUNG','',NULL,NULL,'10','2016-01-21 12:01:56','CRT','',NULL),(45,'SANG 8','y',3,NULL,'DA NILKANTA','SANGAKPHAM','',NULL,NULL,'10','2016-01-21 12:01:43','CRT','',NULL),(46,'SANG 9','y',3,NULL,'DA SANJIT','SANGAKPHAM','',NULL,NULL,'10','2016-01-21 12:01:38','CRT','',NULL),(47,'SANG 10','y',3,NULL,'DA SUR','SANGAKPHAM','',NULL,NULL,'10','2016-01-21 12:01:32','CRT','',NULL),(48,'SANG 11','y',3,NULL,'DEVJIT C/O BOI','KHURAI','',NULL,NULL,'10','2016-01-21 06:01:46','CRT','',NULL),(49,'KHU 33','y',3,385,'BACHAU','KHURAI','',NULL,NULL,'10','2016-01-21 09:01:48','CRT','',NULL),(50,'KHU 34','y',3,NULL,'SARAR','KHURAI','',NULL,NULL,'10','2016-01-21 09:01:26','CRT','',NULL),(51,'KHU 35','y',3,354,'KA SINGAJIT','THANGMEIBAND','',NULL,NULL,'admin','2016-06-06 20:06:23','UPD','',NULL),(52,'KHU 36','y',3,NULL,'DAVID C/O BIKRAM STAFF','KONGPAL','',NULL,NULL,'10','2016-01-21 09:01:37','CRT','',NULL),(53,'KHU 37','y',3,NULL,'UMABATI','KHURAI','',NULL,NULL,'10','2016-01-21 09:01:56','CRT','',NULL),(54,'SANG 12','y',3,852,'DIJEN','HEINGANG','',NULL,NULL,'10','2016-01-22 06:01:00','CRT','',NULL),(55,'SANG 13','y',3,NULL,'H.GOJEN','SANGAKPHAM','',NULL,NULL,'10','2016-01-22 06:01:55','CRT','',NULL),(56,'SANG 14','y',3,NULL,'INAOBA ','HEINGANG','',NULL,NULL,'10','2016-01-22 06:01:49','CRT','',NULL),(57,'SANG 15','y',3,NULL,'INGOCHOUBA SISTER','SANGAKPHAM','',NULL,NULL,'10','2016-01-22 06:01:22','CRT','',NULL),(58,'SANG 16','y',3,403,'MAMMA RUPA C/O BOI','SANGAKPHAM','',NULL,NULL,'10','2016-01-22 06:01:29','CRT','',NULL),(59,'SANG 17','y',3,767,'JACKYKANTA','LUWANGSABAM','',NULL,NULL,'Daboi','2016-04-24 12:04:02','UPD','',NULL),(60,'SANG 18','y',3,470,'HEMBA EK SCHOOL','HEINGANG','9856605042',NULL,NULL,'Dijen','2018-02-19 11:02:14','UPD','',''),(61,'SANG 19','y',3,518,'OJA OJIT DRIVER','ACHANBIGEI','8414921372',NULL,NULL,'Daboi','2016-04-24 12:04:58','UPD','',NULL),(62,'SANG 20','y',3,NULL,'RANJIT','HEINGANG','9615378113',NULL,NULL,'Daboi','2016-04-24 12:04:10','UPD','',NULL),(64,'SANG 22','y',3,372,'SIR MANGBOI','DEWLALAND','9856176703',NULL,NULL,'Daboi','2016-04-24 12:04:47','UPD','',NULL),(65,'SANG 23','y',NULL,NULL,'TH THANEN','SAGOLBAND','8415921164',NULL,NULL,'9','2016-01-21 13:01:44','CRT','',NULL),(66,'SANG 24','y',3,NULL,'UNCLE ASHOK','PAOMEI COLONY','9612465468',NULL,NULL,'Daboi','2016-04-24 12:04:41','UPD','',NULL),(67,'SANG 25','y',1,357,'MARIA  MONTESSORI','KOIRENGEI','8974860532',NULL,NULL,'Daboi','2016-04-24 12:04:56','UPD','',NULL),(68,'SANG 26','y',1,NULL,'N. JOYKUMAR','SINGJAMEI','8974150418',NULL,NULL,'Daboi','2016-04-24 12:04:52','UPD','',NULL),(69,'SANG 27','y',3,NULL,'S.I SAVIR','HAPTA','8414835562',NULL,NULL,'Daboi','2016-04-24 12:04:08','UPD','',NULL),(70,'SANG 28','y',3,NULL,'W. SURAJ','LAIPHAM KHUNOU','8974026535',NULL,NULL,'Daboi','2016-04-24 12:04:23','UPD','',NULL),(71,'SANG 29','y',3,NULL,'Y. JOHNSON','ACHANBIGEI','7085140022',NULL,NULL,'Daboi','2016-04-24 12:04:39','UPD','',NULL),(72,'SANG 30','y',3,NULL,'SANASAM IBOMCHA','MATAI LUWANGSABAM','',NULL,NULL,'Daboi','2016-04-24 12:04:52','UPD','',NULL),(73,'SANG 31','y',3,NULL,'SANDY','KHONGMAN','',NULL,NULL,'Daboi','2016-04-24 12:04:44','UPD','',NULL),(74,'SANG 32','y',3,NULL,'SHAMU KAKA','NAGAMAPAL','',NULL,NULL,'Daboi','2016-04-24 12:04:13','UPD','',NULL),(75,'SANG 33','y',3,NULL,'SHAMU STAFF','NAGAMAPAL','',NULL,NULL,'Daboi','2016-04-24 12:04:40','UPD','',NULL),(76,'SANG 34','y',3,NULL,'TH MANIHAR','KHAGEMPALI','',NULL,NULL,'Daboi','2016-04-24 12:04:19','UPD','',NULL),(77,'SANG 35','y',3,NULL,'THANGPA','NAGARAM','',NULL,NULL,'Daboi','2016-04-24 12:04:58','UPD','',NULL),(79,'SANG 37','y',NULL,NULL,'UKABI','KHURAI','UNKNOWN',NULL,NULL,'9','2016-01-21 19:01:59','CRT','',NULL),(80,'SANG 38','y',3,NULL,'UNCLE CHAOTHOI','PAMEI COLONY','UNKNOWN',NULL,NULL,'Daboi','2016-04-24 12:04:50','UPD','',NULL),(82,'KHU 38','y',NULL,NULL,'MAMMA SHUBASH   NIT','PISHUM','8794908657',NULL,NULL,'1','2016-01-21 12:01:21','CRT','',NULL),(83,'SANG T1','y',3,NULL,'Tower','SANGAKPHAM','',NULL,NULL,'Daboi','2016-01-21 20:01:36','CRT','',NULL),(85,'SANG 40','y',3,560,'DA DILLIP','NAGARAM','',NULL,NULL,'Daboi','2016-04-24 12:04:24','UPD','',NULL),(86,'SANG 41','y',3,NULL,'KHAN','Kairang','',NULL,NULL,'digen','2016-01-22 13:01:10','CRT','',NULL),(88,'SANG 43','y',1,NULL,'Wholesale','Chingmeirong','',NULL,NULL,'digen','2016-01-22 14:01:55','CRT','',NULL),(89,'KHU 40','y',3,NULL,'KESHOR','KHURAI','',NULL,NULL,'ranjit','2016-01-23 15:01:09','CRT','',NULL),(91,'SANG 44','y',3,811,'UNITED ENTERPRISE','Chingmeirong','',NULL,NULL,'omega','2018-02-19 09:02:36','UPD','','14CFTPS9589A1ZP'),(92,'KHU 41','y',3,NULL,'NENE RANJANA','LAMLONG','',NULL,NULL,'ranjit','2016-01-25 13:01:27','CRT','',NULL),(93,'KHU42','y',3,NULL,'SHIDARTH','CHINGMEIRONG','8974779977',NULL,NULL,'suraj','2016-10-29 10:10:53','UPD','C/O DINA',NULL),(94,'KHU 43','y',3,393,'BOITON','SINGJAMEI','+91 9862171126',NULL,NULL,'ranjit','2017-07-25 11:07:15','UPD','',NULL),(95,'KHU44','y',3,NULL,'A ROMA DEVI','CHINGMEIRONG NEAR ISBT','9615706735',NULL,NULL,'ranjit','2016-01-27 14:01:59','CRT','',NULL),(96,'KHU45','y',1,548,'MAMMA KOKIL','KHURAI NINGTHOUBUNG LEIKAI','+91 8974890800',NULL,NULL,'ranjit','2017-04-15 13:04:25','UPD','C/O ADMIN',NULL),(97,'KHU46','y',3,NULL,'DA WASHINGTON','CHINGAREL TEZPUR','9862046784',NULL,NULL,'ranjit','2016-01-27 15:01:57','CRT','',NULL),(98,'SANG 45','y',2,NULL,'SAROJINI','SANGAKPHAM','',NULL,NULL,'digen','2016-01-27 16:01:38','CRT','',NULL),(99,'KHU47','y',3,NULL,'DR. AMAR',' RIMS ROAD','9612632819',NULL,NULL,'ranjit','2016-01-28 17:01:56','CRT','',NULL),(100,'KHU48','y',3,NULL,'MAHAVIR','KHURAI','8414070755',NULL,NULL,'ranjit','2016-01-28 17:01:48','CRT','',NULL),(101,'KHU49','y',3,NULL,'WAIKHOM JOHN','SINGJAMEI KHSETRI LEIKAI','9856128500',NULL,NULL,'ranjit','2016-01-28 17:01:44','UPD','',NULL),(102,'KHU50','y',3,NULL,'JAMINIKANTA','PANGEI','+91',NULL,NULL,'ranjit','2016-01-29 10:01:47','CRT','',NULL),(107,'KHU51','y',3,255,'AMIT','KHURAI','9774103762',NULL,NULL,'ranjit','2016-01-30 12:01:52','CRT','',NULL),(109,'SANG 49','y',3,NULL,'TIKEN MISTRY','LAIPHAM KHUNAU','9856111111',NULL,NULL,'Daboi','2016-04-24 12:04:28','UPD','',NULL),(110,'SANG 50','y',3,NULL,'RAM KUMAR','KAIRANG','9856011111',NULL,NULL,'Daboi','2016-04-24 12:04:42','UPD','',NULL),(111,'KHU52','y',3,NULL,'KONSAM NENE','KHURAI KONSAM LEIKAI','+91',NULL,NULL,'ranjit','2016-01-31 14:01:22','CRT','',NULL),(112,'KHU53','y',3,418,'DR. AD SHARMA ','LAMPHEL SANAKEITHEL ','+91',NULL,NULL,'ranjit','2016-03-18 16:03:34','UPD','',NULL),(113,'SANG 51','y',3,NULL,'CHANDRA KUMAR','AHALLUP','',NULL,NULL,'Daboi','2016-04-24 12:04:15','UPD','',NULL),(114,'SANG 52','y',3,NULL,'BIMOLATA','LAIPHAM KHUNOU','',NULL,NULL,'Daboi','2016-04-24 12:04:50','UPD','',NULL),(115,'KHU54','y',3,NULL,'APAO','THANGMEIBAND MUJI KHUN','+91 9862082874',NULL,NULL,'ranjit','2016-04-15 13:04:08','UPD','',NULL),(116,'SANG51','y',3,NULL,'UNCLE ANGAM','POUMEI COLONY','9612002205',NULL,NULL,'digen','2016-02-01 16:02:26','CRT','',NULL),(117,'KHU55','y',3,NULL,'KAKA KURKESHORE','WANGKHEI NEAR CLUB','+91',NULL,NULL,'ranjit','2016-02-02 17:02:05','CRT','',NULL),(119,'KHU56','y',3,NULL,'MINA','KEIKHU','+91',NULL,NULL,'ranjit','2016-02-03 18:02:20','CRT','',NULL),(120,'KHU57','y',3,NULL,'AKOIJAM LOKENDRO','THOUBAL','+91 8014443321',NULL,NULL,'ronal','2016-06-30 12:06:46','UPD','',NULL),(121,'KHU58','y',3,NULL,'DA THOMBA','KHANGEMPALLI','8415927787',NULL,NULL,'ranjit','2017-08-21 16:08:06','UPD','',NULL),(122,'KHU59','y',3,NULL,'BINA','UYUMPOK','+91',NULL,NULL,'ranjit','2016-02-08 12:02:41','CRT','',NULL),(123,'KHU60','y',3,NULL,'DA NEPOLEAN','LAMPHEL NEAR LANGOL VIEW','8732897631',NULL,NULL,'ranjit','2016-02-08 12:02:33','CRT','',NULL),(124,'KHU61','y',3,NULL,'OK STAR','THOUBAL BAZAR','8119043040',NULL,NULL,'ranjit','2016-02-16 19:02:49','UPD','',NULL),(125,'KHU62','y',3,NULL,'DR. SURJIT','KONSAM LEIKAI NEAR REGIONAL SCHOOL','+91 8257021671',NULL,NULL,'ranjit','2016-04-03 11:04:25','UPD','',NULL),(126,'SANG 53','y',3,NULL,'DA RINGO','HEINGANG','',NULL,NULL,'Daboi','2016-08-24 14:08:28','UPD','',NULL),(127,'KHU63','y',3,NULL,'KT SINGH','KHURAI','8014070250',NULL,NULL,'ranjit','2016-02-18 14:02:11','CRT','',NULL),(128,'KHU64','y',3,NULL,'SHYAMSUNDER ','PUNGDONGBAM','8974426756',NULL,NULL,'suraj','2016-04-04 16:04:25','UPD','',NULL),(129,'KHU65     ','y',3,NULL,'SIR PETER','MANTRIPURKHI','+91',NULL,NULL,'ranjit','2016-02-19 15:02:14','CRT','',NULL),(130,'KHU66','y',3,363,'SIR OC ACHOUBA','WANGKHEI','+91',NULL,NULL,'ronal','2016-05-24 09:05:54','UPD','',NULL),(131,'SANG 54','y',3,809,'HENERY','HEINGANG','9612827040',NULL,NULL,'Daboi','2016-04-24 12:04:57','UPD','',NULL),(132,'KHU67','y',3,NULL,'KT.STEEL','SAGOLBAND','+91',NULL,NULL,'ranjit','2016-02-22 17:02:18','CRT','',NULL),(133,'SANG 55','y',3,NULL,'BIRENDRA','SANGAKPHAM','',NULL,NULL,'Daboi','2016-04-24 12:04:14','UPD','',NULL),(134,'KHU68','n',3,NULL,'SIR UMAKANTA BROTHER','SINGJAMEI CHINGA MAKHA','+91',NULL,NULL,'admin','2016-06-27 11:06:32','UPD','',NULL),(135,'SANG 56','y',3,NULL,'MANGIJAO','PHEIDINGA','',NULL,NULL,'Daboi','2016-04-24 12:04:45','UPD','',NULL),(136,'SANG 57','y',3,NULL,'MANIMOHAN','LAIPHAM KHUNOU','',NULL,NULL,'Daboi','2016-04-24 12:04:00','UPD','',NULL),(138,'SANG 58','y',3,NULL,'MADLER','THANGMEIBAND','',NULL,NULL,'Daboi','2016-04-24 12:04:17','UPD','',NULL),(139,'KHU69','y',3,NULL,'NENE PRATIMA','CHINGMEIRONG NEAR LI STEEL OFFICE','+91',NULL,NULL,'ranjit','2016-02-26 19:02:04','CRT','',NULL),(141,'SANG 59','y',3,NULL,'KA RAJEN','AHALLUP','',NULL,NULL,'Daboi','2016-04-24 12:04:31','UPD','',NULL),(142,'SANG 60','y',3,508,'GULAMCHAT','HEINGANG','9615477548',NULL,NULL,'Daboi','2016-04-24 12:04:45','UPD','',NULL),(144,'SANG 61','y',3,398,'DA THOIBA','LAIPHAM KHUNOU','',NULL,NULL,'Daboi','2016-04-24 12:04:59','UPD','',NULL),(145,'SANG 62','y',3,NULL,'Mocha','CHINGMEIRONG','12',NULL,NULL,'Daboi','2016-04-24 12:04:14','UPD','',NULL),(146,'KHU70','y',3,NULL,'BIJEN@ SOMOKANTA','LAMLAI','+91',NULL,NULL,'ranjit','2016-03-04 16:03:53','CRT','',NULL),(147,'SANG 63','y',3,NULL,'Y.SHYAMKESHORE','SINGJAMEI','',NULL,NULL,'Daboi','2016-04-24 12:04:42','UPD','',NULL),(148,'SANG 64','y',3,364,'HOME SOLUTION','POUMEI COLONY','',NULL,NULL,'Daboi','2016-04-24 12:04:06','UPD','',NULL),(149,'SANG 65','y',3,799,'SANA','POTSANGBAM','9612780713',NULL,NULL,'digen','2016-03-04 16:03:31','CRT','',NULL),(150,'KHU71','y',3,NULL,'GYAN SINGH@ AU BROTHERS','KEIKHU','+91',NULL,NULL,'ranjit','2016-03-07 17:03:54','CRT','',NULL),(151,'KHU72','y',3,NULL,'MINEKATAN','CHINGMEIRONG NEAR ISBT','+91',NULL,NULL,'ranjit','2016-03-07 17:03:51','CRT','',NULL),(152,'KHU 73','y',3,NULL,'DR AMAR C/O DINA','RIMS ROAD','+91',NULL,NULL,'ranjit','2016-03-07 18:03:22','CRT','',NULL),(153,'SANG 66','y',3,NULL,'SIR JOY D/C.IMPHAL EAST','URIPOK','',NULL,NULL,'Daboi','2016-04-24 12:04:35','UPD','',NULL),(156,'SANG 67','y',3,NULL,'JOGESH','THANGAL BAZAR','',NULL,NULL,'Daboi','2016-04-24 12:04:50','UPD','',NULL),(157,'SANG 68','y',3,432,'DA SANA','SANG','',NULL,NULL,'Daboi','2016-04-24 12:04:12','UPD','',NULL),(158,'KHU74','y',3,NULL,'DEV C/O DINAMANI','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-03-15 14:03:20','CRT','',NULL),(159,'SANG 69','y',NULL,NULL,'DA IBOMCHA','CHINGMEIRONG','',NULL,NULL,'Daboi','2016-03-18 16:03:31','CRT','',NULL),(160,'KHU 1','y',NULL,NULL,'NILAMANI KONGBRAILATPAM','KEISAMPAT KANGABAM LEIKAI','',NULL,NULL,'suraj','2016-03-20 11:03:02','CRT','',NULL),(161,'KHU 2','y',NULL,NULL,'RK SANAYAIMA','GHARI','',NULL,NULL,'suraj','2016-03-20 17:03:40','CRT','',NULL),(162,'KHU 3','y',NULL,NULL,'MAMMA MANGI','PURUM ','+91 9612273552',NULL,NULL,'ranjit','2016-04-15 11:04:15','UPD','',NULL),(164,'KHU75','y',3,489,'KAKA TOMBA','KONGPAL LAISHRAM LEIKAI, NEAR TINSID ROAD','9615503229',NULL,NULL,'ranjit','2016-03-22 10:03:48','CRT','',NULL),(165,'KHU76','y',3,606,'NINGTHEMTON','KANGLA','+91 8730918808',NULL,NULL,'omega','2017-04-25 16:04:59','UPD','WALK IN',NULL),(166,'SANG 70','y',3,NULL,'Rupachandra','KAIRANG MAYAI LEIKAI','9856105387',NULL,NULL,'Daboi','2016-04-24 12:04:45','UPD','',NULL),(167,'SANG 71','y',3,NULL,'Lem Thangal','2nd battalion Manipur Rifle','9862601888',NULL,NULL,'admin','2016-03-28 14:03:24','UPD','Near Arica School',NULL),(168,'SANG 73','y',3,376,'KA NINGTHEMJAO','ACHANBIGEI AWANG LEIKAI','9862268324',NULL,NULL,'Daboi','2016-04-24 12:04:44','UPD','',NULL),(169,'KHU77','y',3,NULL,'RISHIKANTA PUKHRAMBAM','TOP AWANG LEIKAI','+919811545362',NULL,NULL,'suraj','2016-03-29 15:03:21','CRT','',NULL),(170,'KHU78','y',3,NULL,'PIGS','KOIRENGEI','+918131983038',NULL,NULL,'ranjit','2016-03-30 14:03:10','CRT','',NULL),(172,'KHU 79','y',NULL,NULL,'NILAKANTA','SAGOLBAND','+91',NULL,NULL,'suraj','2016-03-31 10:03:31','CRT','',NULL),(173,'KHU 80','y',NULL,NULL,'HOMEN LAIRIKYENGBAM','SALANTHONG','+91 8794116367',NULL,NULL,'suraj','2016-03-31 11:03:55','CRT','',NULL),(174,'KHU79','y',3,NULL,'SAPAM NIMAICHAND','KHURAI CHINGANGBAM LEIKAI','+918729913516/9612978296',NULL,NULL,'ranjit','2016-03-31 12:03:59','UPD',' SORRI SENJAM NEIGHBOUR',NULL),(175,'KHU80','y',3,NULL,'ISLAND','WANGKHEI','+919436425580',NULL,NULL,'ranjit','2016-04-01 13:04:34','CRT','NEAR MM SCHOOL',NULL),(177,'KHU81','y',3,NULL,'MAKU BAPTIST CHURCH','KAMJONG SUB DIV- UKHRUL DISTRICT','+919436666439',NULL,NULL,'ranjit','2016-04-02 16:04:51','CRT','',NULL),(178,'KHU 81','y',3,NULL,'BORJAN CHURCH','YAINGANG POKPI','+91 8413942069',NULL,NULL,'suraj','2016-04-04 12:04:47','CRT','',NULL),(179,'KHU82','y',3,NULL,'AKOIJAM AJOY ','CANCHIPUR','+91 9856904181',NULL,NULL,'ranjit','2016-04-05 15:04:50','CRT','',NULL),(180,'KHU 82','y',NULL,NULL,'KR PAMEI','KEIKHU','+919089646871',NULL,NULL,'suraj','2016-04-06 11:04:18','CRT','',NULL),(181,'KHU 83','y',3,NULL,'INAOBI MARUP','KHURAI LAISHRAM LEIKAI','+91 9615676132',NULL,NULL,'suraj','2016-04-06 16:04:13','CRT','',NULL),(182,'KHU83','y',3,NULL,'ADHIKARI MAYUM DHANAJIT SHARMA','BRAHMAPUR IMPHAL EAST','+91',NULL,NULL,'ranjit','2016-04-07 12:04:42','CRT','C/O DINA',NULL),(183,'KHU84','y',3,NULL,'ECHE SANAMACHA','KHURAI ','8414870411',NULL,NULL,'ranjit','2016-04-09 08:04:24','CRT','',NULL),(184,'KHU 84','y',3,NULL,'THANGJAM SOMORJIT','KHURAI KONSAM LEIKAI','+91',NULL,NULL,'ranjit','2016-04-09 10:04:28','CRT','',NULL),(185,'74','y',3,NULL,'RICKY','PISHUM THONG OINAM LEIKAI','8014349899',NULL,NULL,'Daboi','2016-04-12 14:04:35','UPD','',NULL),(186,'KHU85','y',3,NULL,'MEGHA','LAMLONG NEAR PETROL PUMP','+91',NULL,NULL,'ranjit','2016-04-11 08:04:53','CRT','',NULL),(187,'KHU 85','y',3,NULL,'THOMSON','MONGSHANGEI','+91',NULL,NULL,'ranjit','2016-04-11 12:04:43','CRT','',NULL),(188,'KHU 86','y',3,NULL,'LOUBUKTONGBAM BIREN','1 MR, KALIMAI MANDIR','',NULL,NULL,'Rajeev','2016-04-11 14:04:55','CRT','',NULL),(189,'KHU 87','y',3,NULL,'TH RAGHUMANI','KHUNDRAKPAM','+91 7085689447',NULL,NULL,'ranjit','2016-04-12 12:04:23','UPD','N.B COLLEGE OPPOSITE',NULL),(190,'KHU89','y',3,NULL,'MANIROTON','LAMLONG','+91',NULL,NULL,'ranjit','2016-04-12 14:04:15','CRT','',NULL),(195,'SANG 75','y',3,NULL,'DA INAO (DEVJIT BROTHER)','KHURAI LAMLONG','8132878996',NULL,NULL,'admin','2016-06-07 15:06:08','UPD','',NULL),(196,'KHU 88','y',3,897,'H. JITEN','KHURAI KONSAM LEIKAI','+91 9717259474',NULL,NULL,'ranjit','2016-04-14 09:04:45','CRT','',NULL),(197,'KHU90','y',3,260,'LENIN','THANGMEIBAND','+91 9856138168',NULL,NULL,'ranjit','2016-04-14 10:04:40','CRT','',NULL),(198,'KHU91','y',3,NULL,'NONGMAITHEM ALEX','KHURAI THAROIJAM LEIRAK','+91 8729812823',NULL,NULL,'ranjit','2016-04-19 11:04:32','CRT','',NULL),(199,'KHU92','y',3,NULL,'R.K MAIPAKPI','WAITON MAYAI LEIKAI','8575381389',NULL,NULL,'ranjit','2016-04-20 10:04:01','CRT','NEAR BAZAR BOARD',NULL),(200,'KHU93','y',3,NULL,'DENNIS','NUNGOI WATER SUPPLY','+91 8575509120',NULL,NULL,'ranjit','2016-04-20 10:04:27','CRT','',NULL),(201,'KHU94','y',3,NULL,'MAMMA HEROJIT','TERA','+91',NULL,NULL,'ranjit','2016-04-22 13:04:33','CRT','',NULL),(207,'SANG 77','y',3,NULL,'SH. PRAKASH ','LAIPHAM KHUNOU','9089913165',NULL,NULL,'Daboi','2016-04-24 12:04:26','UPD','',NULL),(212,'KHU 96','y',3,NULL,'TARUN ENTERPRISE','KONGBA','0385-2445712',NULL,NULL,'ronal','2016-04-24 12:04:53','CRT','',NULL),(214,'KHU 97','y',3,NULL,'LONDON','KHURAI KONSAM LEIKAI','8974145872',NULL,NULL,'ronal','2016-04-27 08:04:32','CRT','',NULL),(216,'KHU 98','y',3,NULL,'SOHADEV','YOURBUNG','8794477806',NULL,NULL,'Dijen','2017-07-04 08:07:48','UPD','',NULL),(218,'KHU 99','y',3,NULL,'ARUN','LAMLONG','9862898964',NULL,NULL,'Rajeev','2016-04-29 15:04:56','CRT','',NULL),(219,'KHU97','y',3,487,'NINGTHOUJAM SARATKUMAR','KONGPAL LAISHRAM LEIKAI','+91 9612435846',NULL,NULL,'Dijen','2017-07-04 08:07:01','UPD','',NULL),(220,'SANG76','y',3,NULL,'WAKABAM RANJIT','LAIPHAM KHUNOU','9402189318',NULL,NULL,'Daboi','2016-04-30 10:04:43','CRT','',NULL),(221,'KHU 100','y',3,NULL,'AKENG  C/O MAMMA MANGI','DOLAITHABI','7308751612',NULL,NULL,'Rajeev','2016-05-04 19:05:44','CRT','',NULL),(222,'SANG78','y',1,NULL,'KA JAYANTA','KONGBA BAZAR','9862284742',NULL,NULL,'Daboi','2016-05-04 19:05:22','CRT','',NULL),(223,'KHU101','y',3,NULL,'NG BIJOY','KHURAI LAMLONG ','',NULL,NULL,'Rajeev','2016-05-04 19:05:47','UPD','',NULL),(224,'SANG79','y',3,495,'KAMAL PHARMACY','SANGAKPHAM','',NULL,NULL,'Daboi','2016-05-05 09:05:18','CRT','',NULL),(225,'SANG80','y',3,621,'DA CHITTRASEN','LAIRIK YENGBAM LEIKAI','9862100919',NULL,NULL,'Daboi','2016-05-05 09:05:34','CRT','',NULL),(226,'SANG81','y',3,NULL,'DA SADANANDA','LAIPHAM KHUNOU','8414870408',NULL,NULL,'Daboi','2016-05-05 09:05:22','CRT','',NULL),(227,'SANG82','y',3,NULL,'KA SHARAT','HEINGANG','9856089653',NULL,NULL,'Daboi','2016-05-05 12:05:50','CRT','',NULL),(228,'KHU98','y',3,NULL,'L. PRIYOKUMAR','KHUNDRAKPHAM MAYAI LEIKAI','+91 9856485267',NULL,NULL,'ronal','2016-05-05 13:05:06','CRT','',NULL),(229,'KHU 101','y',3,NULL,'ATHOKPAM OPANDRO','KHUNDRAKPAM MAKHA LEIKAI','+91 9612686516',NULL,NULL,'suraj','2016-05-09 09:05:59','CRT','',NULL),(230,'KHU102','y',NULL,NULL,'L CHAJANG VACIC','L CHAJANG SAIKUL SUB DIVISION','+91 8974098396',NULL,NULL,'suraj','2016-05-09 15:05:17','CRT','',NULL),(231,'SANG83','y',3,NULL,'RAMANANDA ','YUMNAM LEIKAI','9862009063',NULL,NULL,'Dijen','2017-05-16 09:05:33','UPD','',NULL),(232,'KHU 102','y',NULL,NULL,'P LUKHOI','KHURAI CHAIREN THONG','+91',NULL,NULL,'suraj','2016-05-11 08:05:03','CRT','',NULL),(233,'KHU 103','y',3,NULL,'AUTHER','MANTRIPUKHRI','+91',NULL,NULL,'suraj','2016-05-13 08:05:10','CRT','',NULL),(234,'KHU 104','y',3,500,'TH IBOTON','KANGLA NEAR LITAN MAKHONG','+91 9862952404',NULL,NULL,'ronal','2016-07-29 07:07:41','UPD','',NULL),(235,'SANG 84','y',3,598,'IBOBI','KEIRANG MANING LEIKAI','',NULL,NULL,'Daboi','2016-05-16 14:05:13','CRT','',NULL),(236,'KHU105','y',3,NULL,'MANGLEM','SAJIWA','+91 7085056658',NULL,NULL,'suraj','2016-05-18 15:05:58','CRT','',NULL),(237,'KHU106','y',3,826,'UNCLE RANG PAUSIBA','LUWANGSANGBAM NEAR BSF CAMP','+91',NULL,NULL,'suraj','2016-05-19 14:05:12','CRT','',NULL),(238,'SANG85','y',3,NULL,'SUNNY RAJ BHATIA','BABUPARA','8258019618',NULL,NULL,'Abochouba','2016-05-22 14:05:33','CRT','',NULL),(239,'SANG86','y',3,NULL,'MOSIL','LAIPHAM KHUNOU','8974198283',NULL,NULL,'Abochouba','2016-05-25 20:05:47','CRT','',NULL),(240,'KHU107','y',3,NULL,'M. MANI','LUWANGSANGBAM ','+91',NULL,NULL,'ranjit','2016-05-25 20:05:56','CRT','',NULL),(242,'KHU108','y',3,NULL,'Y INAKHUNBI','THANGMEIBAND HIJAM LEIKAI','+91 9856138380',NULL,NULL,'ranjit','2016-08-27 10:08:49','UPD','NEAR DR. BILASINI C/O SANJIT',NULL),(243,'SANG87','y',3,448,'N.D KUMAR SINGH','LOKLAOBUNG','9856888260',NULL,NULL,'Daboi','2016-05-26 09:05:45','CRT','',NULL),(244,'SANG88','y',3,NULL,'POUNINGLUNG','LAIPHAM KHUNOU','9774263843',NULL,NULL,'Daboi','2016-05-26 14:05:08','CRT','',NULL),(245,'SANG89','y',3,NULL,'DON BOSCO SCHOOL','SANGAKPHAM','',NULL,NULL,'Daboi','2016-05-26 15:05:24','CRT','',NULL),(246,'KHU109','y',3,NULL,'KH BOBBY','THANGMEIBAND POLEM LEIKAI','+91 7085520877',NULL,NULL,'suraj','2016-05-27 07:05:18','CRT','NEAR ANIMAL GYM',NULL),(249,'kHU110','y',3,539,'N. DEVEN','LAMLAI NAPETPALI','+91 9862021179',NULL,NULL,'ronal','2016-05-27 11:05:27','CRT','',NULL),(252,'SANG90','y',3,NULL,'NANDABABU','HEINGANG MAKHA LEIKAI','9436026240',NULL,NULL,'Daboi','2016-05-28 14:05:54','CRT','',NULL),(253,'KHU 105','y',3,NULL,'M.KANHAI','KHABAM CHUMBREITHONG','9856174578',NULL,NULL,'Rajeev','2016-05-29 09:05:36','CRT','',NULL),(259,'KHU 106','y',3,NULL,'MAIBAM IBOMCHA SINGH','THANGMEIBAND OPPOSITE VESPA SHOWROOM','7085791028',NULL,NULL,'ronal','2016-05-29 16:05:15','CRT','',NULL),(260,'SANG91','y',3,837,'KA MAHANANDA (CUSTOM OFFICER)','MONGSANGEI NEAR CRPF CAMP','7085351732',NULL,NULL,'Daboi','2016-05-30 09:05:22','CRT','',NULL),(261,'SANG92','y',3,NULL,'DA SHIYAM ','KAIRANG','9862753904',NULL,NULL,'Daboi','2016-05-30 10:05:33','CRT','',NULL),(262,'KHU111','y',3,NULL,'ABOM','MANTRIPURKHI','+91 9862022492',NULL,NULL,'ranjit','2016-07-14 10:07:31','UPD','NEAR CRP CAMP, C/O DINA',NULL),(272,'KHU112','y',3,NULL,'SORAISAM RANJIT','KHURAI CHAIHABI LEIRAK','+91 9862020292',NULL,NULL,'ranjit','2016-05-30 14:05:42','UPD','',NULL),(273,'KHU113','y',3,NULL,'SIR RANJIT C/O KA BASANTA','POROMPAT','+91',NULL,NULL,'ranjit','2016-05-30 14:05:14','CRT','EX WORK MINISTER',NULL),(279,'KHU114','y',3,NULL,'AR PIPE FACTORY','LAMSANG NEAR HINDUSTAN TIME','9865776852',NULL,NULL,'ronal','2016-05-31 12:05:37','CRT','',NULL),(280,'KH110','y',3,NULL,'HAOBAM BOBO','KAKWA SOROKHAIBAM LEIKAI NEAR KAWA PUKHRI','9856188995',NULL,NULL,'suraj','2016-09-29 09:09:11','UPD','C/O PRADIP',NULL),(283,'KHU115','y',3,NULL,'MANOJ SHARMA','KHURAI CHANDAM LEIRAK','+91 8415942631',NULL,NULL,'suraj','2016-09-24 09:09:50','UPD','C/O DINA',NULL),(284,'KHU116','y',3,NULL,'DR. L IRABOT ','MOIRANGKAMPU SAJEB','+91 9862129996 ',NULL,NULL,'ronal','2016-06-30 13:06:12','UPD','C/O DINA',NULL),(285,'SANG93','y',3,NULL,'CH IBEMCHA','URIPOK LAIKHULEMBI','9612128319',NULL,NULL,'suraj','2016-11-08 14:11:45','UPD','C/O SANJIT ',NULL),(286,'SANG94','y',3,NULL,'G. KRISHNA KANTA SHARMA','NAGAMAPAL SINGJUBUNG LEIRAK','9615665997',NULL,NULL,'Abochouba','2016-06-03 08:06:44','CRT','',NULL),(288,'SANG96','y',3,NULL,'CHAN CHAN','LAIPHAM KHUNOU','',NULL,NULL,'Abochouba','2016-06-03 09:06:13','CRT','',NULL),(290,'SANG97','y',3,NULL,'OJA MOMBA C/O MAMMA','THANGMEIBAND NEAR ABC GODOWN','9774221563',NULL,NULL,'Daboi','2016-06-03 10:06:37','CRT','',NULL),(291,'SANG98','y',NULL,NULL,'MARIA','POUMEI COLONY','9089873955',NULL,NULL,'Daboi','2016-06-04 10:06:53','UPD','',NULL),(292,'SANG99','y',3,NULL,'P. YAMBA','HEINGANG MAKHA LEIKAI','8014171756',NULL,NULL,'Daboi','2016-06-04 09:06:21','CRT','',NULL),(293,'KHU117','y',3,NULL,'M.RAVI','KHURAI SAJOR LEIKAI','+91 9774868814',NULL,NULL,'admin','2016-06-04 11:06:26','UPD','',NULL),(294,'KHU118','y',3,NULL,'TAMO LALBOI','THANGMEIBAND, TARUNG VILLAGE','+91 8974148251',NULL,NULL,'suraj','2016-06-04 11:06:03','CRT','C/O DINA',NULL),(295,'SANG100','y',3,NULL,'SANACHA','KEIRANG AWANG LEIKAI','8974832992',NULL,NULL,'Daboi','2016-06-05 10:06:50','CRT','',NULL),(296,'KHU119','y',3,NULL,'AHMED','HAPTA KOUNAHTABI','+91 8118936566',NULL,NULL,'ranjit','2016-06-06 12:06:34','CRT','C/O SUNIL',NULL),(297,'SANG101','y',3,NULL,'ASHWANI','CHINGMEIRONG NEAR LI STEEL OFFICE','8974220015',NULL,NULL,'Daboi','2016-06-06 12:06:36','CRT','',NULL),(298,'SANG102','y',3,NULL,'KONJENGBAM DILIP','HEINGANG MAYAI LEIKAI','9612768813',NULL,NULL,'Daboi','2016-06-07 11:06:05','CRT','',NULL),(299,'SANG103','y',3,454,'A. SUNIL','KEIRANG MANING LEIKAI','9863172494',NULL,NULL,'Daboi','2016-06-07 11:06:10','CRT','',NULL),(300,'KHU 116','y',3,NULL,'GURUMAYUM NIMAICHAND','NAGAMAPAL SINGJUBUNG LEIRAK','8794281629',NULL,NULL,'ronal','2016-06-07 15:06:44','CRT','C/O SANJIT ',NULL),(302,'KHU120','y',3,NULL,'POTSANGBAM SHARAT','URIPOK TOURANGBAM LEIKAI','9856147635',NULL,NULL,'ronal','2016-06-07 15:06:16','CRT','C/O SANJIT ',NULL),(305,'khu121','y',3,NULL,'Dr.THANGPA','KHUMAN LAMPAK NEAR ISBT ','',NULL,NULL,'ronal','2016-06-07 19:06:47','CRT','',NULL),(306,'KHU 119','y',3,NULL,'DR.DILIP','LAKLAOBUNG NEAR THONGKHONG','+91 9436026188',NULL,NULL,'ranjit','2016-07-06 13:07:57','UPD','C/O DINA',NULL),(308,'SANG104','y',3,NULL,'DA KISHAN','KHURAI LAMLONG','7085791091',NULL,NULL,'Daboi','2016-06-09 08:06:59','CRT','',NULL),(310,'KHU 120','y',3,NULL,'MOIRANGTHEM RAJKUMAR','URIPOK TOURANGBAM LEIKAI','8974161053',NULL,NULL,'ronal','2016-06-09 10:06:28','CRT','C/O SANJIT',NULL),(312,'KHU 121','y',3,NULL,'YUMNAM IBUNGO SINGH','YOURBUNG','84143985718',NULL,NULL,'ronal','2016-06-09 14:06:46','CRT','C/O PRADIP & DINA',NULL),(313,'SANG105','y',3,NULL,'YAIMA','PAOMEI COLONY NEAR SP MEME','',NULL,NULL,'Daboi','2016-06-09 15:06:27','CRT','',NULL),(315,'KHU122','y',3,NULL,'Y. NILBIR','CANCHIPUR, LEIRAK MACHA SEVA CLUB','+91 9856363221',NULL,NULL,'suraj','2016-06-09 16:06:21','CRT','',NULL),(316,'KHU123','y',3,NULL,'SIR SAMARJIT','KEISAMPAT COMET','+91',NULL,NULL,'ranjit','2016-06-10 10:06:41','CRT','C/O SIR UMAKANTA',NULL),(317,'KHU124','y',3,NULL,'DA KENNEDY SHARMA','KHONGMAN','',NULL,NULL,'ronal','2016-06-10 13:06:32','CRT','',NULL),(318,'SANG106','y',3,NULL,' WAIKHOM DEBEN','HEINGANG MAYAI LEIKAI','8974138016',NULL,NULL,'Daboi','2016-06-10 16:06:37','CRT','',NULL),(319,'KHU125','y',3,NULL,'RK KHOMDONSANA','KAKWA SOROKHAIBAM LEIKAI ','+91',NULL,NULL,'ronal','2016-06-11 07:06:19','CRT','C/O PRADIP',NULL),(320,'KHU 122','y',3,NULL,'NINGTHOUJAM MANTOSH.','THARODEVI LAMPAK SALANTHONG','9612628993',NULL,NULL,'suraj','2016-06-11 15:06:51','UPD','',NULL),(322,'KHU 123','y',3,NULL,'HENBA','YORBUNG, SCHOOL LEIRAK','+91 8729962813',NULL,NULL,'suraj','2016-06-11 12:06:56','CRT','',NULL),(323,'KHU126','y',3,870,'LODE STAR PUBLIC SCHOOL','LAIPHAM KHUNOU','',NULL,NULL,'ronal','2016-06-13 17:06:11','UPD','',NULL),(324,'SANG107','y',3,NULL,'NIRANJAN C/O SI RAJIV','RIMS','8732835866',NULL,NULL,'Daboi','2016-06-13 17:06:35','CRT','CONTRACTOR RIMS',NULL),(325,'SANG108','y',3,NULL,'DA SWAMI','PAOMEI COLONY','9402740524',NULL,NULL,'Daboi','2016-06-14 11:06:10','CRT','',NULL),(326,'SANG109','y',3,NULL,'DA KUMARJIT','BASHIKHONG MAIMOM LEIKAI','8575244750',NULL,NULL,'Daboi','2016-06-14 13:06:17','CRT','',NULL),(331,'KHU127','y',3,NULL,'DHANACHANDRA','KWAKEITHEL','+91 8257895160',NULL,NULL,'ranjit','2016-06-14 14:06:35','CRT','',NULL),(332,'SANG110','y',3,639,'S.K PAO','PAOMEI COLONY','',NULL,NULL,'Daboi','2016-06-15 17:06:59','CRT','',NULL),(333,'KHU 124','n',3,NULL,'RAHUL','THANGAL BAZAR NEAR MM TAILOR / KHADIM','9862788422',NULL,NULL,'admin','2016-10-26 14:10:44','UPD','C/O SANJIT ',NULL),(334,'KHU 128','y',NULL,NULL,'KHUMUKCHAM PREMANANDA','YAISKHUL BOC','',NULL,NULL,'admin','2016-06-19 09:06:32','CRT','',NULL),(335,'KHU 127','y',NULL,NULL,'Dr PRADIP','SINGJAMEI','9436026188',NULL,NULL,'admin','2016-06-19 13:06:49','CRT','',NULL),(336,'SANG111','y',3,NULL,'SIR BIKRAM','WANGKHEI AYANGPALI','9089352569',NULL,NULL,'Daboi','2016-06-20 10:06:51','CRT','',NULL),(337,'KHU 125','y',3,NULL,'ROHIT','LAMLAI BAZAAR','+91 8413806733',NULL,NULL,'suraj','2016-06-20 15:06:45','CRT','',NULL),(339,'KHU128','y',3,NULL,'PAIKHOMBA','LAMLAI BAZAR','+91 8794579540',NULL,NULL,'suraj','2016-06-21 08:06:10','CRT','',NULL),(340,'SANG112','y',3,NULL,'MEGHA C/O GURU','KEIRANG','',NULL,NULL,'Daboi','2016-06-21 18:06:46','CRT','',NULL),(341,'SANG113','y',3,NULL,'JACKYCHAND FOOTBALLER','POSANGBAM','',NULL,NULL,'Daboi','2016-06-21 18:06:21','CRT','',NULL),(342,'SANG114','y',3,NULL,'KENEDY (THE GYM)','SAGOLBAND TERA','9774962740',NULL,NULL,'Daboi','2016-06-21 18:06:53','CRT','',NULL),(343,'KHU129','y',3,NULL,'KHUMANTHEM DOLEN @ KALA','IMA KEITHEL ','9436278663',NULL,NULL,'ranjit','2016-06-22 07:06:39','CRT','C/O SUNIL',NULL),(347,'KHU 129','y',3,NULL,'SHAHIDUR','ZOMI VILLA','7085464529',NULL,NULL,'ronal','2016-06-22 10:06:21','CRT','C/O SANJIT',NULL),(348,'KHU130','y',3,NULL,'S JOYPRAKASH','MALOM','+91 9774713691',NULL,NULL,'ranjit','2016-06-22 13:06:28','CRT','',NULL),(349,'KHU 126','y',3,NULL,'TH ROSHAN SINGH','THONJU PART 2','+91 9862412482',NULL,NULL,'suraj','2016-06-22 18:06:30','CRT','',NULL),(350,'SANG115','y',3,NULL,'UPENDRA','AHALLUP','9856022401',NULL,NULL,'Daboi','2016-06-25 10:06:40','CRT','',NULL),(352,'KHU 130','y',3,NULL,'YUREMBAM BIJOY','URIPOK ACHOM LEIKAI','8131836079',NULL,NULL,'ronal','2016-06-25 16:06:16','CRT','C/O SANJIT ',NULL),(353,'KHU 131','y',3,NULL,'YANGLEM SYAMSUNDER','TOP MAKHA LEIKAI , TINSID ROAD','9612017145',NULL,NULL,'ronal','2016-06-27 06:06:15','UPD','',NULL),(354,'KHU 132','y',3,NULL,'H THLUNGLIAN','GUIGAIRONG TARUNG VILLAGE','+91 8974148251',NULL,NULL,'ranjit','2016-06-26 07:06:47','CRT','C/O SUNIL',NULL),(358,'KHU 133','y',3,NULL,'OKEN','MERI LEIRAK NEAR UBI BANK / J.N. HOSPITAL','9402006883',NULL,NULL,'ronal','2016-06-26 11:06:01','UPD','C/O SANJIT',NULL),(359,'KHU131','y',3,NULL,'IRENGBAM ROMESH','MONGSHANGEI BOROI MAKHONG','9774428481',NULL,NULL,'ronal','2016-06-26 16:06:02','UPD','C/O PRADIP',NULL),(361,'KHU 134','y',3,NULL,'BENERJIT LAI','MAYANG IMPHAL THANA AWANG LEIKAI','9089289255',NULL,NULL,'ronal','2016-06-26 17:06:48','UPD','C/O PRADIP',NULL),(362,'khu132','y',3,576,' OJA UMAKANTA PANGEI RESIDENCE','PANGEI NEPALI BASTI','9612637445',NULL,NULL,'ranjit','2018-01-09 14:01:28','UPD','C/O OJA UMAKANTA',''),(363,'khu133','y',3,NULL,'DR.ARYA SORAM','NAGAMAPAL RIMS ROAD  NEAR SINGH ART','9774789166',NULL,NULL,'ronal','2016-06-27 07:06:26','CRT','C/O SANJIT',NULL),(364,'khu134','y',3,NULL,'BUBU','WANGKHEI THANGAPAT MAPAL','+91 9774180301',NULL,NULL,'ronal','2016-07-14 17:07:34','UPD','C/O SUNIL',NULL),(365,'khu 135','y',3,NULL,'THANGRENGNU','THANGRENG HOTEL, NEAR SAIKUL POLICE STATION','+91 8974772272',NULL,NULL,'suraj','2016-06-28 07:06:20','CRT','',NULL),(366,'THOIBA','y',3,NULL,'THOIBA','THONGJU PART 2 NEAR TOL','+91 9862412482',NULL,NULL,'ranjit','2016-06-28 09:06:28','CRT','C/O PRADIP',NULL),(367,'khu135','y',3,NULL,'NENE RUPOBALA','KHURAI KONGPAL CHINGAM LEIKAI NEAR LAIHEDEN','9402461679/ 9774698702',NULL,NULL,'ronal','2016-07-22 08:07:53','UPD','C/O L.RANJIT',NULL),(368,'KHU136','y',3,NULL,'RAJEN','LALAMBUNG PUKHRI','9856146062',NULL,NULL,'ronal','2016-06-29 07:06:23','CRT','C/O L.RANJIT',NULL),(369,'KHU 136','y',3,580,'SAPANA','MANTRIPUKHRI NEAR CRPF CAMP','7642005938',NULL,NULL,'ranjit','2018-01-15 12:01:28','UPD','C/O  DINA',''),(370,'SANG116','y',3,NULL,'SOIBAM BIGYANANDA','HEINGANG MAKHA LEIKAI SOIBAM MANDAP','8731017618',NULL,NULL,'Abochouba','2016-06-29 16:06:36','CRT','',NULL),(371,'SANG117','y',3,329,'DIPU (SDO COUNCILOR)','TARUNG VILLAGE NEAR COMMUNITY HALL','9612894886',NULL,NULL,'Daboi','2016-06-30 12:06:23','CRT','',NULL),(372,'SANG118','y',3,NULL,'CHARIMENG','CHINGMEIRONG OPPOSITE POLICE STATION','9612987837',NULL,NULL,'Daboi','2016-06-30 13:06:37','CRT','',NULL),(373,'SANG119','y',3,NULL,'SANAJAOBA','HEINGANG LAI HARAOFAM','8731803598',NULL,NULL,'Daboi','2016-06-30 13:06:56','CRT','',NULL),(374,'KHU 137','y',3,NULL,'NETAJI MEMORIAL CLUB (NMC)','KONGPAL THONG NMC CLUB','+91 9856116483/ 8014857198',NULL,NULL,'ranjit','2016-07-14 16:07:06','UPD','C/O L. RANJIT',NULL),(375,'KHU 138','y',3,436,'YAMBEM DEBEN','PUREILOMBA LEIKAI NEAR BRIGHTER ACADEMY','+91 9774106586',NULL,NULL,'ranjit','2016-07-01 11:07:02','CRT','C/O ADMIN',NULL),(376,'KHU 139','y',NULL,NULL,'CHANAMBAM LUKHOI SINGH','KWAKEITHEL Mayai KOIBI','+91 7308162058/ +91 9862347647',NULL,NULL,'suraj','2016-07-02 09:07:46','UPD','C/O SUNIL',NULL),(377,'khu 140','y',NULL,NULL,'THOIBA (JITEN) GANGMEI','KEIKHU','8974893373',NULL,NULL,'suraj','2016-07-02 17:07:11','CRT','',NULL),(378,'KHU 141','y',NULL,NULL,'ROHEN','PALACE COMPOUND','8974500577',NULL,NULL,'ranjit','2016-08-27 13:08:00','UPD','C/O SUNIL',NULL),(379,'khu142','y',NULL,NULL,'Shanta kumar (sanajaoba)','Tiddim road','9856176405',NULL,NULL,'suraj','2016-07-03 09:07:25','CRT','',NULL),(380,'khu143','y',NULL,NULL,'wahengbam seityajit c/o oja kuber','kwakeithel  moirangpurel','9862486750',NULL,NULL,'Dijen','2016-07-03 11:07:51','CRT','',NULL),(381,'khu144','y',3,NULL,'MOMO','BAMON LEIKAI NEAR THUMBA THONG','9436021205',NULL,NULL,'ranjit','2016-07-29 14:07:00','UPD','C/O SUNIL',NULL),(382,'KHU 142','y',3,NULL,'KH IBOMCHA ','SAGOLBAND LUKRAM LEIRAK','+91 8415923439',NULL,NULL,'ranjit','2016-09-26 11:09:36','UPD','C/O L. RANJIT',NULL),(383,'KHU 143','y',3,NULL,'GOBIN','KHUYATHONG','+91',NULL,NULL,'ranjit','2016-07-04 08:07:02','CRT','C/O MAMMA HEROJIT',NULL),(389,'KHU137','y',3,NULL,'N.GOMBI DEVI','KONGBA NONGTHONGBAM LEIKAI','9774179514',NULL,NULL,'ranjit','2016-07-04 09:07:45','CRT','C/O PRADIP',NULL),(392,'KHU138','y',3,NULL,'DR. KHS ROSHAN','LAMPHEL SUPER MARKET NEAR RICE HOTEL LANE','+91 9436027779',NULL,NULL,'suraj','2016-10-19 10:10:49','UPD','C/O L.RANJIT',NULL),(393,'KHU139','y',3,NULL,'KHWAIRAKPAM BUNGO','SEKMAI BAZAR NEAR MUNA BHAI HOTEL OPPOSITE','8132883234',NULL,NULL,'ronal','2016-07-04 10:07:29','CRT','C/O DINA',NULL),(394,'SANG120','y',3,NULL,'JAMES','KHONGAPAT','8415922872',NULL,NULL,'Daboi','2016-07-04 15:07:30','CRT','',NULL),(395,'KHU 144','y',3,NULL,'DR. NONGTHOMBAM ROSHAN','KEISAMPAT THIYAM LEIKAI','+91 9856863953',NULL,NULL,'suraj','2016-07-05 08:07:30','CRT','',NULL),(396,'KHU140','y',3,540,'NAOREM KHURA','THANGMEIBAND D.M COLLEGE GATE OPP. THAU GROUND  NEAR ROMI BAG','9612742583',NULL,NULL,'ronal','2016-07-05 11:07:55','CRT','C/O SANJIT',NULL),(398,'KHU145','y',3,NULL,'Stock Adjustment','KHURAI','',NULL,NULL,'Rajeev','2016-07-05 15:07:21','UPD','',NULL),(403,'KHU 145','y',3,NULL,'THOKCHOM BROJEN','LALAMBUNG MAKHONG NEAR BASKET BALL','+91 9774179150',NULL,NULL,'ranjit','2016-07-06 17:07:10','CRT','C/O SANJIT',NULL),(404,'KHU 146','y',3,NULL,'ASHEM SANTA','KEIRAO LANGDUM MAKHA LEIKAI','+91 8974292749',NULL,NULL,'ranjit','2016-07-07 18:07:25','CRT','C/O SUNIL',NULL),(405,'SANG121','y',3,447,'CHANAKYA','YELANG LEIKAI LEIRAK ACHOUBA','9856317993',NULL,NULL,'Daboi','2016-07-07 18:07:27','CRT','',NULL),(406,'KHU 147','y',3,NULL,'BIKEN NONGMAITHEM','KHURAI KONGPAL','+91 7308351712',NULL,NULL,'Rajeev','2016-07-09 16:07:29','UPD','',NULL),(407,'KHU 148','y',4,NULL,'KULABIDHU','KYAMGEI MAYAI LEIKAI, NEAR PHC','+91 9436047368',NULL,NULL,'suraj','2016-08-12 13:08:47','UPD','C/O RANJIT',NULL),(408,'SANG122','y',3,467,'MADAM STELLA','PAMEI COLONY','9402081029',NULL,NULL,'Abochouba','2016-07-09 09:07:02','CRT','',NULL),(409,'KHU 321','y',3,NULL,'JOSHIN','SINGJAMEI THOKCHOM LEIKAI, NEAR IMO FILLING','+91 9862623154',NULL,NULL,'ranjit','2016-12-06 17:12:14','UPD','C/O RANJIT',NULL),(410,'KHU141','y',3,NULL,'MANAOTON','CHEIRAOCHING , THANGMEIBAND','9862307232',NULL,NULL,'ronal','2016-07-09 14:07:42','CRT','C/O DINA',NULL),(415,'KHU 149','y',4,NULL,'NABACHANDRA','SANGAIPOIRU FCI GODOWN','9612880282',NULL,NULL,'suraj','2016-12-06 16:12:49','UPD','C/O SUNIL',NULL),(417,'KHU 151','y',3,NULL,'BIJOY','KHURAI THOIDINGJAM ,NEAR OIL PUMP','+91 9863625446',NULL,NULL,'ranjit','2016-07-11 10:07:18','CRT','C/O SANJIT',NULL),(418,'KHU 152','y',3,NULL,'DANTA','WANGKHEI POOJA LAMPAK','+91 8118924829',NULL,NULL,'ranjit','2016-07-11 14:07:49','CRT','C/O SUNIL',NULL),(419,'KHU 153','y',NULL,NULL,'KA MILAN','LAIRIKYENGBAM MAKHA LEIKAI','+91 8730088911',NULL,NULL,'ranjit','2016-07-11 15:07:57','CRT','',NULL),(420,'KHU 154','y',3,NULL,'TOMBA','NAOREMTHONG KHULEM LEIRAK','+91 9862808243',NULL,NULL,'ranjit','2016-07-12 09:07:34','CRT','C/O SUNIL',NULL),(423,'khu154','y',3,NULL,'KA BIPIN','KHURAI','9774103762',NULL,NULL,'ronal','2016-07-12 11:07:39','CRT','',NULL),(424,'KHU153','y',3,NULL,'ABU','NAGAMAPAL KANGJABI LEIRAK, BAMON MANDOP NEAR MEINAM BHOROT','8794290038',NULL,NULL,'ronal','2016-07-12 13:07:37','CRT','C/O SANJIT',NULL),(435,'KHU 155','y',3,NULL,'KANTA @ UTAM','SINGJAMEI, KONGBA ROAD KHONGMAN MANGJIN','+91 7085796299',NULL,NULL,'ranjit','2016-07-13 11:07:03','CRT','C/O SUNIL',NULL),(437,'KHU 156','y',3,516,'KALAM','MANTRIPUKHRI','+91 9774786867',NULL,NULL,'ranjit','2016-07-13 14:07:09','CRT','C/O SUNIL',NULL),(438,'KHU 157','y',3,NULL,'LOUREMBAM SUBADANI DEVI','KHEWA BAZAR  NEAR IBETON DUKAN ','+91 9856153862 / 9774818212',NULL,NULL,'ranjit','2016-07-15 09:07:03','UPD','C/O SANJIT',NULL),(439,'KHU155','y',3,NULL,'L.NONGLENKHOMBA','THANGMEIBAND CHINGAKHAM LAMPAK','8014094169',NULL,NULL,'ranjit','2016-07-14 10:07:28','UPD','C/O SANJIT',NULL),(442,'KHU 158','y',3,NULL,'MOIRANGTHEM SIVAJI','KHONGMAN ZONE III EAST','+91 8974607669',NULL,NULL,'ranjit','2016-07-14 13:07:24','CRT','C/O SUNIL',NULL),(443,'KHU156','y',3,NULL,'BICKY','LILONG NUNGEI','8415990320',NULL,NULL,'ronal','2016-07-14 13:07:11','CRT','C/O SUNIL',NULL),(446,'khu157','y',3,NULL,'TH.BIMOLCHAND / MANGLEM','KWAKEITHEL MAYAIKOIBI MAMANG LEIKAI NEAR MILLENIUM SCHOOL','8974435767',NULL,NULL,'ronal','2016-07-15 08:07:48','CRT','C/O RANJIT',NULL),(447,'KHU 159','y',3,NULL,'THOUDAM JITEN','LAMLONG NEAR STATIONERY','+91 9436892566',NULL,NULL,'ranjit','2016-07-15 09:07:00','CRT','C/O SUNIL',NULL),(450,'KHU 160','y',3,NULL,'THOKCHOM TAMU','LAIRIKYENGBAM MAKHA LEIKAI / IRB GATE OPPOSITE','9774321802',NULL,NULL,'ronal','2016-07-15 14:07:28','UPD','C/O KHONI',NULL),(452,'KHU 161','y',3,NULL,'RAJIV','PALACE COMPOUND, ADVANCE HOSPITAL NEAR MACHA LEIMA','+91 9856135503',NULL,NULL,'ranjit','2016-07-15 15:07:22','CRT','C/O SUNIL',NULL),(454,'khu 162','y',3,NULL,'ARAMBAM THOITHOI','KHURAI NANDEIAM LEIKAI','+91 9615269953',NULL,NULL,'ranjit','2016-07-15 18:07:07','CRT','',NULL),(456,'KHU 163','y',3,NULL,'KSH ACHOU','SAGOLBAND MOIRANG LEIRAK, NEAR MANTRI LAMPAK ,MANAK COMUNITY HALL','+91 9774403923',NULL,NULL,'Dijen','2016-07-16 09:07:00','UPD','C/O SANJIT',NULL),(457,'KHU 164','y',3,NULL,'RK RUTAN SINGH','KAKWA ASHEM LEIKAI','+91 5257912789',NULL,NULL,'Dijen','2016-07-16 08:07:03','CRT','C/O PRADIP',NULL),(458,'KHU 165','y',3,NULL,'LAISHRAM PRADIP','KAKWA','+91 8794174727',NULL,NULL,'ranjit','2016-08-23 17:08:45','UPD','STAFF',NULL),(459,'SANG123','y',3,NULL,'BON MISTRY','CHINGMEIRONG KABUI KHUL','',NULL,NULL,'Daboi','2016-07-17 11:07:19','CRT','',NULL),(460,'SANG 124','y',3,NULL,'AKBAR ','NAGARAM','',NULL,NULL,'Daboi','2016-07-17 11:07:06','CRT','',NULL),(462,'khu158','y',3,521,'CHONGTHAM NORENDRO ','KEISHAMPAT AHEIBAM LEIRAK 9436039665','9436899157',NULL,NULL,'ranjit','2017-12-23 13:12:47','UPD','C/O OJA UMAKANTA',''),(464,'khu159','y',3,NULL,'TONY (LAMPHEL ECHE)','SANAKEITHEL','9862715338',NULL,NULL,'ronal','2016-07-18 07:07:29','CRT','C/O DINA',NULL),(465,'KHU160','y',3,NULL,'JOHNSON TOURANGBAM','URIPOK TOURANGBAM LEIKAI','',NULL,NULL,'ronal','2016-07-18 07:07:49','CRT','C/O SANJIT ',NULL),(469,'KHU 166','y',3,NULL,'M SUKUMAR','LAMPHEL SUPER MARKET','+91 9402882301',NULL,NULL,'ranjit','2016-07-18 10:07:54','CRT','C/O DINA',NULL),(470,'khu161','y',3,612,'NINGTHOUJAM SANATOMBA','YOURBUNG MANING LEIKAI','8974103213 ',NULL,NULL,'ronal','2016-07-18 12:07:06','CRT','',NULL),(473,'khu165','y',3,NULL,'SHANTI','KHUNDRAKPAM MAKHA LEIKAI','8414881362',NULL,NULL,'ranjit','2016-07-19 10:07:54','UPD','C/O PRADIP',NULL),(475,'KHU 167','y',3,NULL,'NAOROIBAM DEWAN','HEINGANG MAYAI LEIKAI','+91 9856488433',NULL,NULL,'ranjit','2016-07-19 19:07:14','CRT','C/O SUNIL',NULL),(477,'KHU 168','y',3,NULL,'WARISH','KHETRIGAO','+919856792272',NULL,NULL,'admin','2017-11-14 14:11:44','UPD','',NULL),(478,'khu164','y',3,NULL,'CH.KULASING','LANGDUM MANING LEIKAI','8729847686',NULL,NULL,'ronal','2016-07-21 16:07:57','CRT','C/O SUNIL',NULL),(485,'KHU 170','y',4,NULL,'POLEM DURGAMOHAN','SAGOLBAND THANGJAM LEIRAK','+91 9436022434',NULL,NULL,'suraj','2016-08-25 09:08:44','UPD','C/O PRADIP',NULL),(486,'khu162','y',3,NULL,'PAKPI','KONGBA NONGTHONGBAM LEIKAI','9774179514',NULL,NULL,'ronal','2016-07-22 07:07:03','CRT','C/O PRADIP',NULL),(487,'KHU163','y',3,NULL,'GAICHAM','RAGAILONG MAYAI LEIRAK','9436890127',NULL,NULL,'ronal','2016-07-22 10:07:22','CRT','C/O SANJIT ',NULL),(488,'SANG124','y',3,NULL,'DARSIN','PAMEI COLONY','7085798133',NULL,NULL,'Daboi','2016-07-22 14:07:44','CRT','',NULL),(490,'KHU 169','y',3,NULL,'SURJIT KHAIDEM','THANGMEIBAND ','+91 8974717752',NULL,NULL,'ranjit','2016-07-22 18:07:23','CRT','C/O SUNIL',NULL),(494,'KHU166','y',3,NULL,'NG.RAGINI','URIPOK ACHOM LEIKAI','8131836079',NULL,NULL,'ronal','2016-07-23 10:07:16','CRT','C/O SANJIT',NULL),(495,'KHU168','y',3,NULL,'NAOREM IBOCHA','KAKWA NAOREM LEIKAI ','9856906817',NULL,NULL,'ronal','2016-07-23 14:07:11','CRT','C/O SANJIT',NULL),(496,'SANG125','y',3,NULL,'UNCLE ADAI','TARUNG VILLAGE','8730906499',NULL,NULL,'Daboi','2016-07-23 18:07:04','UPD','',NULL),(497,'SANG126','y',3,NULL,'SHARAT','ACHANBIGEI','',NULL,NULL,'Daboi','2016-07-23 18:07:12','CRT','',NULL),(498,'khu167','y',3,NULL,'SINGH','MANTRIPUKHRI NEAR AU BROTHER OPP','8974780507',NULL,NULL,'ronal','2016-07-26 11:07:34','UPD','C/O SANJIT',NULL),(500,'KHU 171','y',3,NULL,'CHABUNGBAM BIMOL','SOIBAM LEIKAI MERI LEIRAK','+91 9863275129',NULL,NULL,'ranjit','2016-07-26 12:07:39','CRT','C/O SUNIL',NULL),(503,'khu169','y',3,NULL,'HIMAT','BAMON LEIKAI / BEIGHABATI LEIKAI NEAR KASHIK CLUB','9436881332',NULL,NULL,'ranjit','2016-07-28 09:07:12','UPD','C/O SUNIL',NULL),(505,'KHU170','y',3,NULL,'JOY / BORO MISTRY','KEIRAO LANGDUM MANING LEIKAI','9612879368',NULL,NULL,'ronal','2016-07-27 13:07:18','UPD','C/O SUNIL',NULL),(506,'KHU171','y',3,NULL,'NGANGBAM IBOYAIMA','THANGMEIBAND MEISNAM LEIKAI NEAR THANGMEIBAND THAU GROUND OPP ','9615238433',NULL,NULL,'ronal','2016-07-27 11:07:17','CRT','C/O SANJIT',NULL),(507,'SANG127','y',3,NULL,'LILY','PAMEI COLONY','9089483606',NULL,NULL,'Abochouba','2016-07-27 13:07:49','CRT','',NULL),(508,'KHU 172','y',3,NULL,'RATAN ','BAMON LEIKAI / BEIGHABATI LEIKAI NEAR KASHIK CLUB','+91 8131923891',NULL,NULL,'ranjit','2016-07-28 09:07:32','UPD','C\\O SUNIL NEIGHBOUR OF HIMAT',NULL),(510,'KHU172','y',3,NULL,'GAUTAM A/E','EROISEMBA / CENTRAL AGRICULTURAL UNIVERSITY (CAU)','8974010491',NULL,NULL,'ronal','2016-07-28 13:07:30','CRT','C/O PRADIP',NULL),(512,'KHU173','y',3,NULL,'MANGI','WANGKHGEI NINGHTEM PUKHRI MAPAN','',NULL,NULL,'ronal','2016-07-29 08:07:45','CRT','C/O SUNIL',NULL),(513,'KHU174','y',3,NULL,'ABOTHE','THANGMEIBAND HIJAM DEWAN LEIKAI NEAR GURUKUL LAMPAK','7085669394',NULL,NULL,'ronal','2016-07-29 12:07:31','CRT','C/O SANJIT',NULL),(514,'KHU175','y',3,NULL,'SURESH','MONGSANGEI BOROI MAKHONG','8794447459',NULL,NULL,'ronal','2016-07-29 13:07:02','CRT','C/O PRADIP',NULL),(515,'KHU176','y',3,NULL,'CHINGABAM MEMA','SAMUSANG LAMBUIKHONGNAKHONG','8014023244',NULL,NULL,'ronal','2016-07-29 14:07:43','UPD','C/O SANJIT',NULL),(516,'KHU 173','y',3,561,'N SENAPATI','KONGBA KHETRI LEIKAI NEAR NAHAROL MEIRA LAMJING CLUB','+91 9856971637',NULL,NULL,'suraj','2016-11-21 10:11:05','UPD','C/O RANJIT',NULL),(517,'KHU 174','y',4,NULL,'SONUDA','KHONGMAN MANGJING ,NEAR BRIDGE','9436898800',NULL,NULL,'ronal','2016-09-03 10:09:34','UPD','C/O SUNIL',NULL),(520,'SANG130','y',3,NULL,'NENE PAKPI','PAMEI COLONY','8732892676',NULL,NULL,'Daboi','2016-07-31 10:07:46','CRT','',NULL),(521,'KHU 175','y',4,NULL,'KHOGEN','NEAR ABC GODOWN','',NULL,NULL,'ranjit','2016-08-27 11:08:04','UPD','SANJIT',NULL),(523,'KHU 176','y',4,NULL,'SANATOMBA','KESHAMPAT ','9856128335',NULL,NULL,'Rajeev','2016-07-31 12:07:59','UPD','',NULL),(524,'SANG131','y',3,NULL,'RAJU MISTRY','LAGAIRONG','9612894886',NULL,NULL,'Daboi','2016-07-31 13:07:33','CRT','',NULL),(525,'KHU 177','y',4,NULL,'ABUNGO','TERA LAKAM LEIRAK','7308162058',NULL,NULL,'Rajeev','2016-07-31 14:07:08','CRT','',NULL),(527,'KHU 178','y',3,NULL,'KH SUSHILA DEVI','KHURAI KONSAM LEIKAI, NEXT TO DUKAN.','+91 ',NULL,NULL,'ranjit','2016-08-01 17:08:20','UPD','',NULL),(529,'KHU 179','y',NULL,NULL,'L MONOJ KUMAR','KONGBA KHETRI LEIKAI NEAR NAHAROL MEIRA LAMJING CLUB','+91 9615887424',NULL,NULL,'ranjit','2016-08-01 10:08:00','CRT','C/O L. RANJIT',NULL),(530,'KHU180','y',NULL,NULL,'THOKCHOM INAOTON','KONGBA NINGTHOUJAM LEIKAI','9615622005/7085512198',NULL,NULL,'Rajeev','2016-08-01 13:08:40','CRT','C/O SUNIL',NULL),(531,'KHU181','y',NULL,NULL,'THOUNAOJAM ROMI','SOIBAM LEIKAI (M.L.A. IRABOT KI LEIRAK TA)','',NULL,NULL,'Rajeev','2016-08-01 15:08:20','CRT','C/O SANJIT ',NULL),(532,'KHU 180','y',NULL,NULL,'ROBINDRO','TAOTHONG GROUND MANING','+91 8588805087',NULL,NULL,'ranjit','2016-08-01 16:08:52','CRT','C/O RANJIT',NULL),(533,'KHU 181','y',NULL,NULL,'THOUDAM GAUTAM','NAGAMAPAL SINGJUBUNG LEIRAK','+91 8259811355',NULL,NULL,'Dijen','2016-08-02 10:08:43','CRT','C/O SANJIT ',NULL),(534,'KHU182','y',NULL,NULL,'LOKENDRO','IROISEMBA MOIRANGTHONG','8414929631',NULL,NULL,'Dijen','2016-08-02 11:08:44','CRT','C/O PRADIP',NULL),(535,'KHU 182','y',NULL,NULL,'KEISAM INDRAJIT','WANGKHEI, NEAR MM HR SEC SCHOOL','+91 9089396794',NULL,NULL,'ranjit','2016-08-03 13:08:40','CRT','C/O RANJIT',NULL),(536,'KHU 183','y',NULL,NULL,'ABUJAM BIKRAM','KEIBI MAKHA LEIKAI','+91 8132064624',NULL,NULL,'ranjit','2016-08-03 15:08:46','CRT','STAFF',NULL),(537,'SANG132','y',3,NULL,'DA SANATHOI','LEIPHAM KHUNOU','9077283702',NULL,NULL,'Daboi','2016-08-03 16:08:42','CRT','',NULL),(540,'KHU 184','y',NULL,NULL,'LEVI DANGMEI','NAMDULONG KHUMAN LAMPAK','+91 9612971689',NULL,NULL,'ranjit','2016-08-03 18:08:24','CRT','C/O SANJIT',NULL),(541,'KHU 186','y',NULL,NULL,'R.K ISACC','UKHRUL','+91 9402620108',NULL,NULL,'ranjit','2016-08-03 19:08:50','CRT','',NULL),(544,'KHU 185','y',NULL,NULL,'S IBEMHAL','DAIMOND TAILOR','+91 9862238750',NULL,NULL,'ranjit','2016-08-04 19:08:08','CRT','C/O SANJIT',NULL),(545,'KHU 187','y',4,NULL,'S IBEMHAL DEVI','POLO GROUND MANING, DIAMOND TAILOR','+91 9862238750',NULL,NULL,'ranjit','2016-08-05 09:08:32','CRT','C/O SANJIT ',NULL),(546,'KHU 188','y',4,NULL,'PRAMO DEVI','LAMPHEL SUPER MARKET, TOWER BUILDING','+91 8794572808',NULL,NULL,'ranjit','2016-08-05 09:08:36','CRT','C/O SANJIT ',NULL),(547,'KHU 189','y',4,NULL,'KHOMBI','MOIRANG KAMPU TINSID ROAD','+91 9856151786',NULL,NULL,'ranjit','2016-08-05 09:08:44','CRT','C/O SANJIT ',NULL),(548,'KHU 190','y',4,NULL,'HUIREM MANGLEM','THANGMEIBAND HIJAM LEIKAI','+91 8259015216',NULL,NULL,'ranjit','2016-08-05 09:08:29','CRT','C/O SUNIL',NULL),(549,'KHU 191','y',4,NULL,'SURJIT','CHINGAMATHAK NEAR ROHINI SCHOOL, LANDMARK MONA BEAUTY PARLOUR','+91 8014856884',NULL,NULL,'ranjit','2016-08-05 09:08:18','CRT','C/O PRADIP',NULL),(550,'khu177','y',3,NULL,'GURUMAYUM KRISHNAKANTA / BUNG','NAGAMAPAL SINGJUBUNG LEIRAK','',NULL,NULL,'ronal','2016-08-05 18:08:27','UPD','C/O SANJIT',NULL),(551,'KHU 192','y',4,NULL,'TH SHYAMSUNDER','THANGMEIBAND YUMNAM LEIKAI, NEAR COMUNITY HALL','+91 9862903178',NULL,NULL,'ranjit','2016-08-06 10:08:33','CRT','C/O SANJIT ',NULL),(566,'KHU 193','y',3,NULL,'BOBBY','BHEIGO HOTEL, WAHENG LEIKAI','+91 8732840301',NULL,NULL,'ranjit','2016-08-06 10:08:15','CRT','C/O SANJIT',NULL),(568,'KHU 194','y',3,NULL,'TH. ASHISH','TOP AWANG LEIKAI, THONGKHONG','+91 9089741757',NULL,NULL,'ranjit','2016-08-07 11:08:20','CRT','C/O PRADIP',NULL),(569,'KHU 195','y',4,NULL,'AJIT KHUYATHONG','KHUYATHONG TURNING POINT','+91 9863665544',NULL,NULL,'suraj','2016-10-04 10:10:17','UPD','C/O SANJIT ',NULL),(570,'KHU 196','y',3,NULL,'TELEM IBUNGOCHOUBA','LAI WANGMA MAMANG LEIKAI','+91 9862199257',NULL,NULL,'ronal','2016-08-08 12:08:56','UPD','',NULL),(571,'KHU 197','y',NULL,NULL,'ASHANG','LAMPHEL SANA KEITHEL','+91 9862868448',NULL,NULL,'ranjit','2016-08-08 17:08:20','CRT','C/O DINA',NULL),(572,'SANG133','y',3,NULL,'KA RUPA MISTRY','HEINGANG','8732093999',NULL,NULL,'Daboi','2016-08-08 17:08:43','CRT','',NULL),(573,'SANG134','y',3,NULL,'SANGKAR','LAIRIK YENGBAM LEIKAI','9774475767',NULL,NULL,'Daboi','2016-08-08 17:08:55','UPD','',NULL),(574,'KHU 198','y',NULL,382,'TAMO RAMESH C/O JAYANANDA','POROMPAT','+91 9612353028',NULL,NULL,'ranjit','2016-08-09 07:08:50','CRT','',NULL),(575,'KHU 199','y',4,NULL,'KH LALIT','BAMON LEIKAI NAHABAM','+91 8729946726',NULL,NULL,'ranjit','2016-08-09 13:08:53','CRT','C/O SANJIT',NULL),(576,'khu 200','y',3,NULL,'SANATOMBA C/O MANAOTON','THANGMEIBAND SINAM LEIKAI NEAR POLICE OUTPOST','+91 8415919002',NULL,NULL,'ronal','2016-08-09 14:08:18','CRT','',NULL),(577,'KHU 201','y',4,NULL,'THONGBAM KULDEV','THONGJU FEIJA LEITONG','+91 9612508837',NULL,NULL,'suraj','2016-08-10 13:08:45','CRT','C/O SUNIL',NULL),(580,'KHU 202','y',3,NULL,'R.K BICKY','YAISKUL JANMASTHAN RADHAMANDOP SAWMILL','+91 9089441418',NULL,NULL,'ranjit','2016-08-10 18:08:15','CRT','C/O SANJIT',NULL),(583,'KHU183','y',3,NULL,'NONGTHOMBAM BIJEN','HEINGANG ','8014164336',NULL,NULL,'ranjit','2016-08-11 13:08:56','UPD','C/O SUNIL',NULL),(584,'KHU184','y',3,NULL,'CHONGTHAM IBOMCHA','KHURAI ANGOM LEIKAI','8415919658',NULL,NULL,'ronal','2016-08-12 11:08:44','CRT','',NULL),(585,'khu185','y',3,482,'PEBAM RANJIT','SAMUSANG LAMBUIKHONGNAKHONG NEAR CITY MONTESSORI SCHOOL','9774917514',NULL,NULL,'ronal','2016-08-13 12:08:00','CRT','C/O SANJIT',NULL),(587,'KHU 203','y',3,NULL,'SIMP INSTITUTE','PANGEI BAZAR','+91 9856575163',NULL,NULL,'ranjit','2016-08-14 08:08:16','CRT','C/O PRADIP',NULL),(588,'KHU 204','y',3,NULL,'OINAM MANI','KHURAI CHINGANGBAM LEIJAI','+91 9862296906',NULL,NULL,'ranjit','2016-08-14 08:08:41','CRT','NEAR DR. BIJOY',NULL),(589,'KHU 205','y',3,NULL,'IBO','SANGAKPHAM BAZAR','+91 87299549026',NULL,NULL,'ranjit','2016-08-14 09:08:33','CRT','C/O SUNIL',NULL),(590,'SANG135','y',3,NULL,'WANGKHEM IRABANTA','CHINGMEIRONG NEAR CLASSIC GRAND','9862103076',NULL,NULL,'Daboi','2016-08-14 11:08:05','CRT','',NULL),(592,'KHU 206','y',3,NULL,'NABACHANDRA IROISEMBA','IROISEMBA MAYAI LEIKAI','+91 9436026544 / 8014469008',NULL,NULL,'ranjit','2016-08-14 13:08:28','CRT','C/O SUNIL',NULL),(593,'KHU 207','y',3,NULL,'UMARJIT','KHONGMAN ZONE III EAST','+91 ',NULL,NULL,'ranjit','2016-08-14 17:08:59','CRT','C/O SUNIL',NULL),(598,'KHU186','y',3,NULL,'ROJEN ','SINGJAMEI CHINGAMAKHA IROM LEIRAK  OPP OJA UMAKANTA','9856134772',NULL,NULL,'Dijen','2017-04-19 08:04:32','UPD','C/O OJA UMAKANTA',NULL),(600,'KHU187','y',3,NULL,'RK OJIT','SAGOLAND BIJOYGOVINDA NEAR NRL','9476513909',NULL,NULL,'ronal','2016-08-18 11:08:01','CRT','C/O SUNIL',NULL),(601,'SANG136','y',3,NULL,'EDAH KASAR C/O SUNNY SIR','NAGARAM','9862221189',NULL,NULL,'Abochouba','2016-08-18 12:08:51','CRT','',NULL),(607,'KHU 208','y',3,NULL,'ROSHNIKANT','KHURAI THINGOM LEIRAK','+91 7005606856',NULL,NULL,'ranjit','2016-08-20 09:08:19','CRT','C/O SANJIT',NULL),(608,'KHU190','y',3,NULL,'GURUMAYUM SHARATKUMAR','KHONGMAN MANGJIN OPP EIGYA CHAKSANG','9862022144',NULL,NULL,'ronal','2016-08-20 13:08:39','CRT','C/O SAJIT',NULL),(609,'SANG137','y',3,NULL,'MAMMA IBOPISAK','TERA TONGBAM LEIKAI','',NULL,NULL,'Daboi','2016-08-22 10:08:43','CRT','',NULL),(610,'khu191','y',3,585,'SOYAM SURJABORO','KONSA LEIKAI / CHINGJOIBI LEIRAK','9774106586',NULL,NULL,'ronal','2016-08-22 12:08:18','CRT','',NULL),(611,'KHU192','y',3,NULL,'DR.BIJOY','KHURAI LAISHRAM LEIKAI','8974883434',NULL,NULL,'ronal','2016-08-23 09:08:10','CRT','',NULL),(612,'KHU193','y',3,NULL,'N.TOLEN / MEMCHA','LUWANGSANBAM','9612905200',NULL,NULL,'ronal','2016-08-23 15:08:35','UPD','C/O RANJIT',NULL),(613,'khu194','y',3,NULL,'R.K. ANGOUSANA','KEISAMTHONG HODAM LEIRAK','9863153969',NULL,NULL,'ronal','2016-08-25 17:08:12','UPD','C/O SANJIT',NULL),(614,'KHU195','y',3,NULL,'P.CHANDRAKUMAR','HEINGANG, ACHANBIGEI MAYAI LEIKAI','',NULL,NULL,'ronal','2016-08-26 11:08:23','CRT','C/O SUNIL',NULL),(615,'SANG138','y',3,NULL,'E. KELEN C/O  ROMEO LABOUR','WABAGAI TERA PISAK','',NULL,NULL,'Abochouba','2016-08-26 14:08:44','CRT','',NULL),(616,'SANG139','y',3,391,'CHAOBA ','SANGAKPHAM BAZAR','',NULL,NULL,'Daboi','2016-08-26 16:08:24','CRT','',NULL),(617,'SANG 138','y',3,NULL,'L. ATHOUBA','LAIPHAM KHUNOU','',NULL,NULL,'Daboi','2016-08-27 18:08:07','CRT','',NULL),(618,'KHU 208','y',3,NULL,'TH HOMESHWOR','LAIRIKYENGBAM MAKHA LEIKAI','+91 9612144166',NULL,NULL,'ranjit','2016-08-28 10:08:21','UPD','C/O L. RANJIT',NULL),(619,'KHU209','y',3,NULL,'SURCHANDRA','URIPOK KHOISNAM LEIKAI','9436027959',NULL,NULL,'Dijen','2016-08-30 07:08:38','CRT','C/O SANJIT ',NULL),(620,'KHU210','y',3,NULL,'DA INGOCHA','RIMS GYANE','+91 7085790347',NULL,NULL,'Dijen','2016-08-30 08:08:17','CRT','C/O SANJIT',NULL),(621,'khu196','y',3,NULL,'THOUDAM JUGINDRO','MALOM MAYAI LEIKAI NEAR LAIHARAOPHAM LAMPAK','9774270740',NULL,NULL,'ronal','2016-08-30 10:08:06','CRT','C/O SANJIT',NULL),(623,'khu197','y',3,NULL,'L.PREMCHAND','KWAKEITHEL LAISHRAM LEIKAI NEAR DRIVER SURANJOY','7085807834',NULL,NULL,'ronal','2016-08-30 16:08:07','CRT','C/O SUNIL',NULL),(632,'KHU 210','y',3,NULL,'MANORANJAN','URIPOK SINAM LEIKAI','+91 9774069317',NULL,NULL,'ranjit','2016-09-01 09:09:54','UPD','C/O SANJIT',NULL),(633,'KHU 219','y',4,NULL,'BUNGCHA','IROISHEMBA AWANG LEIKAI','+91 9612459905',NULL,NULL,'suraj','2016-09-01 08:09:39','CRT','C/O SUNIL',NULL),(634,'SANG 137','y',3,NULL,'DAMCHA','SAWONGBUNG','9856290283',NULL,NULL,'Daboi','2016-09-01 10:09:27','CRT','',NULL),(635,'SANG 139','y',3,NULL,'H. TIKENDRAJIT','ISHOK AWANG LEIKAI','8974612243',NULL,NULL,'Daboi','2016-09-29 09:09:30','UPD','GARI AWANG LEIKAI NEAR H.RD SCHOOL',NULL),(637,'KHU207','y',3,NULL,'DA EBUNGO','KAKWA SOROKHAIBAM LEIKAI NEAR LAI PHAOIBI LAMPAK near EMABOK KEINAHAL DUKAN','9862881399',NULL,NULL,'ronal','2016-09-03 09:09:21','CRT','C/O PRADIP',NULL),(639,'KHU206','y',3,NULL,'DR.BIMOL','KHURAI LAIKHULEMBI','8257976191',NULL,NULL,'ronal','2016-09-03 10:09:34','CRT','C/O SUNIL',NULL),(641,'KHU 211','y',3,NULL,'NANAO TONGBRAM','MANTRIPUKHRI NEAR UCO BANK','+91 9856116337',NULL,NULL,'ranjit','2016-09-04 09:09:40','CRT','C/O SUNIL',NULL),(642,'KHU 113','y',3,890,'NONGTHOMBAM KEM','KHURAI THINGOM LEIRAK, NEAR YSCCIC CLUB','+91 9862375562',NULL,NULL,'ranjit','2016-09-04 10:09:26','CRT','C/O SUNIL',NULL),(643,'kHU 214','y',3,NULL,'TAMPAKLEIMA','KAKWA BOROI MAKHONG','+91 8794379787',NULL,NULL,'ranjit','2016-09-04 12:09:56','CRT','C/O SUNIL',NULL),(644,'KHU 220','y',4,NULL,'INAO','ST JOSHEP SANGAIPOROU','+91 8974040622',NULL,NULL,'suraj','2016-09-05 09:09:32','CRT','C/O SANJIT',NULL),(645,'KHU 221','y',4,NULL,'IROM RAHUL SINGH','KYAMGEI MANING LEIKAI','+91 9615152513',NULL,NULL,'suraj','2016-09-07 07:09:52','CRT','C/O RANJIT',NULL),(646,'KHU 224','y',4,NULL,'AHEIBAM LOKEN SINGH','SINGJAMEI CHINGAMAKHA, NEAR SUMO HOTEL','+91 9856167500',NULL,NULL,'suraj','2016-09-07 08:09:02','CRT','C/O SANJIT',NULL),(647,'SANG 140','y',3,NULL,'A. SUNITIKUMAR','LALAMBUNG MAKHONG','',NULL,NULL,'Daboi','2016-09-07 09:09:11','CRT','',NULL),(648,'KHU198','y',3,NULL,'SORAISAM RATAN','KHURAI SAJOR LEIKAI','9612901249',NULL,NULL,'ronal','2016-09-07 15:09:01','CRT','C/O RANJIT',NULL),(649,'SANG 141','y',3,NULL,'ASHOK','NAGARAM B BLOCK','9862695574',NULL,NULL,'Daboi','2016-09-07 17:09:17','CRT','',NULL),(650,'SANG 142','y',3,346,'SUNNY SIR','MANTRIPUKHRI','',NULL,NULL,'Daboi','2016-09-07 17:09:54','CRT','',NULL),(651,'KHU199','y',3,NULL,'L.DOREN ( Asst. Register NIT)','NAGAMAPAL KANGJABI LEIRAK','9856084026',NULL,NULL,'ronal','2016-09-08 09:09:27','CRT','C/O SUNIL',NULL),(653,'khu211','y',4,NULL,'L.MANISANA','URIPOK SORBON THINGEL','+91 9612346331',NULL,NULL,'ronal','2016-09-09 10:09:46','CRT','C/O SANJIT',NULL),(654,'KHU218','y',4,NULL,'LOYASANA','LAMSHANG BAZAR, NEAR PRAJA HIGH SCHOOL','+91 8974669043',NULL,NULL,'suraj','2016-09-12 09:09:51','UPD','C/O PRADIP',NULL),(656,'KHU 216','y',3,NULL,'DALMIA','COMPANY','+91',NULL,NULL,'ranjit','2016-09-09 13:09:12','CRT','C/O ADMIN',NULL),(657,'KHU200','y',3,NULL,'LAITONJAM HEMAN','KHURAI KAONSAM LEIKAI','+91 8974498527',NULL,NULL,'ranjit','2016-09-09 16:09:43','CRT','',NULL),(658,'KHU 225','y',4,NULL,'TOLEM KIRANKUMAR','KHURAI CHAITHABI LEIRAK','+91 7085944100',NULL,NULL,'suraj','2016-09-10 15:09:41','CRT','C/O SUNIL',NULL),(659,'SANG 143','y',3,NULL,'ELANGBAM IMOCHA','ELANGBAM LEIRAK ACHOUBA','',NULL,NULL,'Daboi','2016-09-12 14:09:08','CRT','',NULL),(660,'KHU219','y',3,504,'RAJESHROY','LAIRIKYENGBAM MAKHALEIKAI','9862551587',NULL,NULL,'ronal','2016-09-12 14:09:52','CRT','C/O SUNIL',NULL),(661,'KHU220','y',3,NULL,'H.SANATOMBA','KEIBI','8414912025',NULL,NULL,'Dijen','2017-05-16 09:05:32','UPD','C/O PRADIP',NULL),(662,'KHU 222','y',4,NULL,'THOUDAM GOPAL','KHABAM LAMKHAI, NEAR LAI HARAOBAM AWANG LEIKAI','+91 8014746035',NULL,NULL,'suraj','2016-09-14 09:09:32','CRT','C/O SANJIT ',NULL),(663,'KHU 223','y',4,NULL,'ANOUBAM RANI','URIPOK BACHASPATI LEIKAI','+91 8794469583',NULL,NULL,'suraj','2016-09-14 13:09:37','CRT','C/O RANJIT',NULL),(664,'KHU226','y',NULL,NULL,'SUNDER','TERA OPP MODEL SCHOOL','8575545585',NULL,NULL,'ranjit','2016-09-15 12:09:44','UPD','C/O SANJIT ',NULL),(665,'KHU 218','y',3,NULL,'BIMOL MISTRY','LAMSANG POLICE STATION','+91 9856979572',NULL,NULL,'ranjit','2016-09-15 12:09:33','CRT','C/O PRADIP',NULL),(666,'SANG 144','y',3,NULL,'KIRAN MISTRY','KEIRANG','',NULL,NULL,'Daboi','2016-09-15 14:09:14','CRT','',NULL),(667,'SANG 145','y',3,NULL,'PILOT','HEINGANG MAKHA LEIKAI','8730029028',NULL,NULL,'Daboi','2016-09-15 16:09:07','CRT','',NULL),(668,'KHU 226','y',4,NULL,'MAJOR RAMOS','NAGARAM NEAR EAGLE SCHOOL LEIRAK','+91 9436011842',NULL,NULL,'suraj','2016-09-16 12:09:56','CRT','C/O SANJIT',NULL),(669,'KHU 227','y',4,NULL,'INAOCHA','SANGAIPOIRU, MUSHROOM FIRM','+91 9856213731',NULL,NULL,'ranjit','2016-09-19 10:09:15','CRT','C/O SANJIT ',NULL),(670,'KHU 228','y',3,NULL,'DA ARUN','CHINGAMAKHA NINGTHOUJAM LEIKAI','+91 8974054487',NULL,NULL,'ranjit','2016-09-21 15:09:19','CRT','C/O ADMIN',NULL),(671,'SANG 146','y',3,NULL,'BILASH','KAGEMPALI NIGOM LEIRAK','8974006499',NULL,NULL,'Daboi','2017-12-29 15:12:24','UPD','',''),(672,'KHU229','y',NULL,NULL,'P. KHABA','KEISAMTHONG ELANGBAM LEIKAI ','7005608622 / 9089646295 ',NULL,NULL,'Dijen','2016-09-22 16:09:55','CRT','C/O L.RANJIT',NULL),(674,'KHU 230','y',3,NULL,'MUTUM MANI','THOUBAL BABU BAZAR ','+91 8131892909',NULL,NULL,'Dijen','2016-09-23 08:09:17','UPD','C/O SANJIT ',NULL),(675,'KHU231','y',3,NULL,'LAIRANLAKPAM BASANTI DEVI','KAKWA PUKHRI ACHOUBA OPPOSITE SHOPPING MALL','8794003021',NULL,NULL,'Dijen','2016-09-23 08:09:13','CRT','C/O PRADIP',NULL),(677,'KHU 231','y',4,NULL,'OKRAM MANIRAM','OKRAM CHUTHEK, OKRAM PHARMACY','+91 9856252164',NULL,NULL,'suraj','2016-09-23 12:09:19','CRT','C/O PRADIP',NULL),(678,'SANG 147','y',3,NULL,'WAKABAM RUPACHANDRA','LAIRIK YENGBAM LEIKAI','',NULL,NULL,'Daboi','2016-09-23 13:09:03','CRT','',NULL),(679,'SANG 148','y',3,NULL,'HIDAM IBOCHA','SAMUROU MAKHA LEIKAI NEAR NONGTHANG LEIMA LAI','8974377459',NULL,NULL,'Daboi','2016-09-24 09:09:52','CRT','',NULL),(680,'KHU 232','y',4,NULL,'OKRAM INAO SINGH','OKRAM CHUTHEK','+91 8258926565',NULL,NULL,'suraj','2016-09-24 10:09:18','CRT','C/O PRADIP',NULL),(681,'KHU 233','y',4,520,'MOIRANGTHEM HOMEN ','SINGJAMEI MAKHA SOROKHAIBAM LEIKAI, LP SCHOOL DAOJI','+91 9856083445',NULL,NULL,'suraj','2016-09-24 12:09:04','CRT','C/O SANJIT',NULL),(682,'SANG 149','y',3,NULL,'A. SURJIT','LAIRIK YENGBAM LEIKAI','',NULL,NULL,'Daboi','2016-09-26 09:09:51','CRT','',NULL),(683,'KHU 234','y',4,NULL,'OINAM HEMANTA','SINGJAMEI MAKHA OINAM THINGEL LEIKAI, LAIREMBI LAMPAK','+91 9436283947',NULL,NULL,'suraj','2016-09-27 09:09:55','CRT','C/O PRADIP',NULL),(684,'KHU 235','y',3,NULL,'NINGTHOUJAM CHOUDARY','PHAYENG MAKHA LEIKAI','8014560693',NULL,NULL,'Dijen','2016-09-27 14:09:21','CRT','C/O SANJIT',NULL),(685,'KHU 236','y',3,NULL,'RAJEN SINGH','KHURAI SAJOR LEIKAI NEAR K.S.W. CLUB','9774774237',NULL,NULL,'Dijen','2016-09-30 08:09:00','CRT','C/O SANJIT',NULL),(686,'SANG 150','y',3,611,'T.K LAL','CHINGMEIRONG NEPALI BUSTI','9612779304',NULL,NULL,'Daboi','2016-09-30 10:09:39','CRT','',NULL),(690,'SANG 153','y',3,NULL,'THANGJAM NAOBA','CHINGMEIRONG MAMANG LEIKAI','',NULL,NULL,'Abochouba','2016-10-03 11:10:22','CRT','',NULL),(691,'KHU 237','y',4,NULL,'RK PRADIP','THANGMEIBAND HIJAM DEWAN LEIKAI','+91 9856325520',NULL,NULL,'suraj','2016-10-04 14:10:23','CRT','C/O SANJIT ',NULL),(692,'KHU 238','y',3,NULL,'DA SUBASH','KHABEISHOI 7TH M.R.','9612154649',NULL,NULL,'Dijen','2016-10-04 14:10:57','CRT','C/O SANJIT',NULL),(695,'KHU240','y',3,NULL,'AMIT C/O SANJIT','KHURAI THOUDAM LEIKAI','7005404677',NULL,NULL,'Dijen','2016-10-05 09:10:04','UPD','C/O SANJIT',NULL),(696,'KHU241','y',3,NULL,'RADHESHYAM','KEISAMTHONG AHANTHEM LEIKAI NEAR SBI ATM','8014275829',NULL,NULL,'Dijen','2016-10-05 11:10:30','CRT','C/O SANJIT',NULL),(697,'KHU242','y',3,NULL,'K.PUTHANG ','MAKOKCHING BAPTISH CHURCH BUILDING','+91',NULL,NULL,'Dijen','2016-10-05 12:10:06','CRT','C/O MAMMA MANGI',NULL),(698,'KHU 330','y',4,NULL,'SHYAMO ','KYAMGEI MANING LEIKAI NEAR IROM RAHUL SINGH','+91 7308911265',NULL,NULL,'Dijen','2016-10-05 14:10:53','UPD','C/O RANJIT',NULL),(703,'KHU 239','y',4,NULL,'WASHIDUR, ADVOCATE','MANTRIPUKHRI','+91 9862022492',NULL,NULL,'suraj','2016-10-06 09:10:13','CRT','C/O DINA',NULL),(704,'KHU 242','y',3,NULL,'APOLLO TYRE (JOHN)','SANGAIPOROU MAMANG LEIKAI','8731998112',NULL,NULL,'Dijen','2016-10-07 06:10:43','UPD','C/O SUNIL',NULL),(705,'KHU 244','y',3,431,'SEITYABATI','NAHARUP AWANG LEIKAI','9856152536',NULL,NULL,'Dijen','2016-10-07 06:10:47','CRT','C/O RANJIT',NULL),(706,'KHU245','y',3,NULL,'ABDUL HELIM','KEIKHU MANING LEIKAI NEAR KIDS GARDEN KONGBA ROAD','9856897386',NULL,NULL,'Dijen','2016-10-07 09:10:38','CRT','C/O SUNIL',NULL),(707,'KHU246','y',3,NULL,'L.LEMBA SINGH','LILONG SHANTIPUR','9856246344',NULL,NULL,'Dijen','2016-10-07 16:10:27','CRT','C/O PRADIP',NULL),(708,'KHU 247','y',3,NULL,'AYEKPAM RUPO SINGH','KONGBA LEISHARM LEIKAI','8974496470',NULL,NULL,'Dijen','2016-10-08 08:10:06','UPD','C/O RANJIT',NULL),(710,'KHU 248','y',3,NULL,'TOMBA C/O SANJIT','LAMLAI BAZAR','+91',NULL,NULL,'Dijen','2016-10-09 13:10:32','CRT','C/O SANJIT ',NULL),(711,'KHU 240','y',NULL,NULL,'DONGSUM','DONGSUM','',NULL,NULL,'suraj','2016-10-11 09:10:17','CRT','C/O P CHONLOI',NULL),(712,'SANG 154','y',3,NULL,'M. TOMBI','LUWANG SABAM','7085307437',NULL,NULL,'Daboi','2016-10-11 10:10:46','CRT','',NULL),(713,'SANG 155','y',3,NULL,'GUINAI','NAGARAM','8732880940',NULL,NULL,'Daboi','2016-10-11 11:10:07','CRT','',NULL),(714,'SANG 156','y',3,NULL,'SUNIL WORKSHOP SANGAKPHAM','KONGAMPAT','',NULL,NULL,'Daboi','2016-10-11 11:10:24','CRT','',NULL),(715,'KHU 245','y',4,NULL,'HEMANTA','RAIGAIRONG','+91 9856142200',NULL,NULL,'suraj','2016-10-11 13:10:02','CRT','C/O SUNIL',NULL),(716,'SANG 157','y',3,NULL,'WAIKHOM AGU','NONGMEIBUNG OPP ANAND ACADAMY','8732054783',NULL,NULL,'Daboi','2016-10-11 14:10:27','CRT','',NULL),(717,'KHU 249','y',3,NULL,'INGOCHA','SINGJAMEI KHSETRI LEIKAI','8415922037 / 9089362609',NULL,NULL,'ranjit','2016-10-12 09:10:09','CRT','C/O DINAMANI',NULL),(718,'KHU 246','y',4,NULL,'LAISHRAM CHANDRAJIT','KHURAI KONGPAL LAISHRAM LEIKAI','+91 7005682091',NULL,NULL,'suraj','2016-10-13 08:10:25','CRT','C/O SANJIT ',NULL),(719,'KHU 250','y',4,NULL,'KHOGEN UCHIWA','UCHIWA HANGUN MANAK','+91 8413962233',NULL,NULL,'suraj','2016-10-13 13:10:44','CRT','C/O SANJIT',NULL),(720,'KHU 251','y',3,NULL,'L.PREMKUMAR','KONGBA LAIKHURAM LEIRAK','9615321598',NULL,NULL,'Dijen','2016-10-13 14:10:23','CRT','C/O SUNIL',NULL),(721,'KHU 252','y',4,NULL,'NONGTHONGBAM INAOBI','ISKON MANING','+91 9612463153',NULL,NULL,'suraj','2016-10-17 12:10:14','CRT','C/O SUNIL',NULL),(722,'KHU 253','y',4,NULL,'ROMESH','CHANGANGEI','+91 9402049843',NULL,NULL,'suraj','2016-10-17 15:10:43','CRT','C/O SANJIT',NULL),(723,'KHU 254','y',4,NULL,'DHANABIR','PALACE COMPOUND NEAR PRABHABATI GYM','+91 9856024055',NULL,NULL,'suraj','2016-10-18 09:10:13','CRT','C/O SUNIL',NULL),(724,'KHU 255','y',4,NULL,'PREMI','LAIRIKYENGBAM LEIKAI','+91 9612144166',NULL,NULL,'suraj','2016-10-18 11:10:34','CRT','C/O SANJIT ',NULL),(725,'KHU 256','y',4,NULL,'KH ANUTAM','SEKMAI BAZAAR','+91 9862125631',NULL,NULL,'Dijen','2016-10-22 13:10:12','CRT','C/O DINA',NULL),(726,'KHU 257','y',4,NULL,'PUYAM BIREN','SINGJAMEI OINAM THINGEL','+9109862722469',NULL,NULL,'Dijen','2016-10-22 15:10:47','CRT','C/O PRADIP',NULL),(727,'KHU 258','y',4,NULL,'RK BROJEN','NAMBOL ISHOK CONSTRUCTION PLACE GHARI AWANG LEIKAI','+91 8974612243',NULL,NULL,'Dijen','2016-10-22 16:10:09','UPD','C/O SUNIL',NULL),(728,'KHU 259','y',NULL,NULL,'LAISHRAM JITEN SINGH','LAIPHAM KHUNOU MAKHA LEIKAI','8974523481',NULL,NULL,'Dijen','2016-10-23 07:10:27','CRT','',NULL),(732,'KHU 263','y',4,NULL,'RAJEN EX MLA','PATSOI','+91 8131866952',NULL,NULL,'suraj','2016-10-23 12:10:03','CRT','C/O PRADIP',NULL),(733,'KHU 356','y',4,NULL,'DR RAJEN SINGH','POROMPAT. DELIVERY LANDMARK, IMPHAL COLLEGE OPPOSITE.','+91 9863137100',NULL,NULL,'suraj','2016-10-24 09:10:56','UPD','C/O SUNIL',NULL),(734,'KHU 360','y',3,NULL,'LAITAM ROMA','KONGPAL NINGTHOUBUNG','9862924601',NULL,NULL,'Dijen','2016-10-24 15:10:28','CRT','',NULL),(741,'KHU 243','y',3,NULL,'KHANGEMBAM TOMCHOU','KONGPAL KHAIDEM LEIKAI','+91 9856978844',NULL,NULL,'ranjit','2016-10-26 10:10:37','CRT','C/O SUNIL',NULL),(742,'KHU 357','y',3,NULL,'KHANGJAKPHAM TOMBA ','SINGJAMEI CHINGAMATHAK NEAR ZEMON GAS','+91 9862945839',NULL,NULL,'suraj','2016-10-27 16:10:52','CRT','C/O SUNIL',NULL),(754,'KHU 260','y',3,NULL,'PRADIP KEISAMTHONG','KEISAMTHONG ELANGBAM LEIKAI, NEAR GIRL HIGH SCHOOL','+91 9862834518',NULL,NULL,'suraj','2016-10-28 09:10:53','UPD','C/O SANJIT',NULL),(755,'KHU 261','y',4,NULL,'INTRINS','LILONG HAOREIBI AWANG LEIKAI','8575164637',NULL,NULL,'Dijen','2016-10-29 09:10:24','UPD','C/O DINA',NULL),(756,'KHU 262','y',3,NULL,'USHAM ROBINCHANDRA','KHURAI THINGOM LEIRAK, LAI HARAOPHAM','+91 8014024246',NULL,NULL,'ranjit','2016-10-29 14:10:22','CRT','',NULL),(757,'KHU 264','y',4,NULL,'PIYO MISTRY','BAMON LEIKAI NEAR ASHU CLUB','8014051934',NULL,NULL,'Dijen','2016-11-04 10:11:53','CRT','C/O SUNIL',NULL),(758,'SANG 158','y',3,NULL,'KA SUNDER','KAIRANG THONGMAKHONG','9856562681',NULL,NULL,'Daboi','2016-11-05 12:11:38','CRT','',NULL),(759,'KHU 358','y',NULL,NULL,'NINGTHOUJAM MANIMOHON SINGH','MOIRANG KAMPU KHEWA BAZAR','+91 9856563347',NULL,NULL,'suraj','2016-11-09 13:11:16','CRT','',NULL),(760,'KHU 359','y',3,NULL,'JOHN ','SANGAKPHAM, POUMAI COLONY CHURCH','+91  8731097886',NULL,NULL,'suraj','2016-11-09 15:11:22','CRT','C/O RABINDRAJIT',NULL),(761,'KHU 265','y',3,NULL,'MOIRANGTHEM IBOMCHA ','SEKTA AWANG LEIKAI','8131829645',NULL,NULL,'Dijen','2016-11-10 09:11:10','CRT','',NULL),(762,'KHU 266','y',4,NULL,'SANTA','KHUMAN LAMPAK NEAR RAGAIRONG','8794964588',NULL,NULL,'Dijen','2016-11-10 11:11:03','CRT','C/O SANJIT',NULL),(763,'KHU 267','y',3,NULL,'PH SURJIT','LAMLAI NONGADA','',NULL,NULL,'Dijen','2016-11-10 15:11:17','CRT','',NULL),(764,'SANG 159','y',3,NULL,'WAKABAM RAMANANDA','LAIPHAM KHUNOU','9856138295',NULL,NULL,'Daboi','2016-11-11 09:11:54','CRT','',NULL),(766,'KHU 361','y',3,NULL,'KONSAM TOMBA ','KHURAI KONSAM LEIKAI','+91 9612597915',NULL,NULL,'Dijen','2016-11-12 08:11:23','CRT','WALKIN',NULL),(767,'KHU 268','y',4,NULL,'HEROJIT','LAMBOI KHONGNANGKHONG MAYAI LEIKAI','9774917514',NULL,NULL,'ranjit','2016-11-12 13:11:25','CRT','C/O SUNIL',NULL),(768,'SANG 151','y',3,NULL,'RK RAJENDRA C/O NAOCHA','SALANTHONG NANDREIBAM LEIKAI','9435381969',NULL,NULL,'Daboi','2016-11-12 13:11:06','CRT','',NULL),(769,'KHU 269','y',3,NULL,'A. SOCHEN','SAINIK SCHOOL','9612628638',NULL,NULL,'ranjit','2016-11-12 13:11:19','CRT','',NULL),(770,'KHU 270','y',4,NULL,'BULU','SERICULTURE DEPT WANGKHEI','8794420038',NULL,NULL,'Dijen','2016-11-14 14:11:10','CRT','C/O SANJIT',NULL),(771,'KHU 271','y',3,NULL,'L.GAMESHWAR SINGH','KONGPAL NINGTHOUBUNG LEIKAI','9862758593',NULL,NULL,'suraj','2016-11-15 09:11:18','CRT','',NULL),(772,'KHU 272','y',3,NULL,'GOBIN C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:47','CRT','C/O ADMIN',NULL),(773,'KHU 273','y',3,NULL,'ANITA C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:48','CRT','C/O ADMIN',NULL),(774,'KHU 274','y',3,NULL,'KHADRAKPA C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:26','CRT','C/O ADMIN',NULL),(775,'KHU 275','y',3,NULL,'CHANDRAMANI C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:10','CRT','C/O ADMIN',NULL),(776,'KHU 276','y',3,NULL,'ANJU C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:04','CRT','C/O ADMIN',NULL),(777,'KHU 277','y',3,NULL,'BOBY C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:43','CRT','C/O ADMIN',NULL),(778,'KHU 278','y',3,NULL,'NANAO C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:34','CRT','C/O ADMIN',NULL),(779,'KHU 279','y',3,NULL,'APPU C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:20','CRT','C/O ADMIN',NULL),(780,'KHU 280','y',3,NULL,'SACHINASE C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:07','CRT','C/O ADMIN',NULL),(781,'KHU 281','y',3,NULL,'RAHUL C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:00','CRT','C/O ADMIN',NULL),(782,'KHU 282','y',3,NULL,'BIJOY C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:39','CRT','C/O ADMIN',NULL),(783,'KHU 283','y',3,NULL,'HARIDAS C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:39','CRT','C/O ADMIN',NULL),(784,'KHU 284','y',3,527,'UMESH C/O TAMO NEERAJ','THANGMEIBAND','+91',NULL,NULL,'ranjit','2016-11-15 11:11:18','CRT','C/O ADMIN',NULL),(785,'KHU 285','y',4,NULL,'KH SASHIKUMAR','7th MR KHABEISHOI','',NULL,NULL,'suraj','2016-11-15 12:11:58','CRT','C/O SANJIT',NULL),(786,'1125','y',3,NULL,'INGOCHOUBI GURU','KAIRANG','7005295835',NULL,NULL,'Abochouba','2016-11-15 13:11:06','UPD','',NULL),(787,'KHU 286','y',3,NULL,'HEMJIT','KWAKEITHEL','+91 7005634116',NULL,NULL,'ranjit','2016-11-16 14:11:34','CRT','C/O SANJIT',NULL),(795,'KHU 287','y',4,NULL,'MOIRANGTHEM BROJEN','KWAKEITHEL THOUNAOJAM LEIKAI','+91 9856733053',NULL,NULL,'suraj','2016-11-16 16:11:19','CRT','C/O SANJIT',NULL),(796,'KHU 288','y',3,NULL,'KH BASANTA','KHUYATHONG PUKHRI ACHOUBA MAPAL','+91 8974839690',NULL,NULL,'suraj','2016-11-17 15:11:55','CRT','C/O ADMIN',NULL),(797,'KHU 289','y',3,665,'WAHENGBAM ANESH','SAYANG','+91',NULL,NULL,'suraj','2016-11-17 18:11:43','CRT','C/O ARUN A',NULL),(798,'KHU 290','y',3,NULL,'WAHENGBAM NIRANJAN','SAYANG','+91',NULL,NULL,'suraj','2016-11-17 18:11:45','CRT','C/O ARUN A',NULL),(799,'KHU 291','y',3,NULL,'S NIRMALA','SAYANG','+91',NULL,NULL,'suraj','2016-11-17 18:11:19','CRT','C/O ARUN A',NULL),(803,'KHU 301','y',3,NULL,'TARUNA ASHEM','SAYANG','+91',NULL,NULL,'suraj','2016-11-17 19:11:05','CRT','C/O ARUN A',NULL),(804,'KHU 302','y',3,NULL,'WAHENGBAM TOMBI','SAYANG','+91',NULL,NULL,'suraj','2016-11-17 19:11:20','CRT','C/O ARUN A',NULL),(805,'KHU 303','y',3,NULL,'ARUN ASHEM','SAYANG','+91',NULL,NULL,'suraj','2016-11-17 19:11:03','CRT','C/O ARUN A',NULL),(806,'KHU 304','y',3,NULL,'TAKHELLAMBAM NABACHANDRA','SANGAIPOROU MAMANG LEIKAI','+91 9863789544',NULL,NULL,'ranjit','2016-11-18 11:11:21','CRT','C/O SUNIL',NULL),(810,'SANG 161','y',3,NULL,'JOHN PAMEI','PAMEI COLONY','8731097886',NULL,NULL,'Daboi','2016-11-18 12:11:06','CRT','',NULL),(811,'kHU 305','y',3,NULL,'NAHAKPAM RATAM','ACHANBIGEI AKHAM LEIRAK','+91 8974884194',NULL,NULL,'ranjit','2016-11-18 13:11:58','CRT','C/O SUNIL',NULL),(812,'KHU 306','y',3,NULL,'R.K (O) SURJAMANI','KHURAI CHAITHABI LEIRAK','+91',NULL,NULL,'ranjit','2016-11-18 18:11:33','CRT','C/O ADMIN',NULL),(813,'KHU 307','y',3,NULL,'MR. DOLEN','KHURAI CHAITHABI LEIRAK','+91',NULL,NULL,'ranjit','2016-11-18 18:11:28','CRT','C/O ADMIN',NULL),(814,'KHU 308','y',3,NULL,'R.K BHOGENSANA','KHURAI CHAITHABI LEIRAK','+91',NULL,NULL,'ranjit','2016-11-18 18:11:07','CRT','C/O ADMIN',NULL),(815,'KHU 309','y',3,NULL,'MAYENGBAM BIRAMANGOL','KEISAMTHONG ELANGBAM LEIKAI, NEAR COMMUNITY HALL','+91 7005672164',NULL,NULL,'suraj','2016-11-19 15:11:07','CRT','C/O SUNIL',NULL),(816,'1126','y',3,NULL,'BEN ','mantripukhri','7045882436',NULL,NULL,'Abochouba','2016-11-21 10:11:36','CRT','',NULL),(827,'KHU 292','y',4,NULL,'OINAM CHANDRA SINGH','ISHOK MAKHA LEIKAI, MANINIG ROAD','+91 9615834040',NULL,NULL,'suraj','2016-11-21 12:11:00','CRT','C/O SUNIL',NULL),(828,'1127','y',3,NULL,'Aunty Abhi','PAMEI COLONY','8974421795',NULL,NULL,'Daboi','2016-11-22 09:11:06','UPD','',NULL),(834,'KHU 310','y',3,428,'BN & SONS ','SAYANG','+91',NULL,NULL,'ranjit','2016-11-21 16:11:38','CRT','C/O ADMIN',NULL),(835,'KHU 389','y',NULL,NULL,'M RANJU','MOIRANGKAMPU NEAR KOMBIREI GARDEN','+91 8014922909',NULL,NULL,'suraj','2016-11-22 08:11:03','CRT','C/O GOURO',NULL),(836,'KHU 293','y',NULL,NULL,'RAMLAL','SINGJAMEI CHINGAMAKHA ','+91 9089310532',NULL,NULL,'suraj','2016-11-23 10:11:40','CRT','C/O ADMIN',NULL),(837,'KHU 311','y',3,290,'MAXSON C/O BASANTA','KHUYATHONG PUKHRI ACHOUBA MAPAL','+91',NULL,NULL,'ranjit','2016-11-23 11:11:27','CRT','C/O ADMIN',NULL),(838,'KHU 312','y',3,NULL,'SOVAPATI C/O BASANTA','KHUYATHONG PUKHRI ACHOUBA MAPAL','+91',NULL,NULL,'ranjit','2016-11-23 12:11:01','CRT','C/O ADMIN',NULL),(839,'KHU 294','y',NULL,NULL,'KENEDY C/O UNCLE RANG MISTRY','KHABAM LAMKHAI','+91 8974917116',NULL,NULL,'Dijen','2016-11-24 08:11:56','CRT','C/O UNCLE RANG PAUSIBA MISTRY',NULL),(840,'KHU 295','y',4,NULL,'NINGOMBAM KIRANJIT SINGH','KHONGMAN ZONE III','+91 8974219667',NULL,NULL,'suraj','2016-11-25 12:11:12','CRT','C/O SUNIL',NULL),(841,'KHU 296','y',NULL,NULL,'LOUREMBAM RAJANIBALA DEVI','HAOBAM MARAK LOUREMBAM LEIKAI, NEAR LAIREMBI SICO GROUND','+91 9856850169',NULL,NULL,'suraj','2016-11-26 12:11:25','UPD','C/O ADMIN',NULL),(843,'KHU 313','y',3,NULL,'HOME DECORA','CHECKON','+91 ',NULL,NULL,'Dijen','2016-11-26 17:11:25','CRT','C/O ADMIN',NULL),(844,'KHU 314','y',3,NULL,'TOIJAM RADHA (KHASI)','KONGBA KHUNOU NEAR STANDARTH COLLEGE','9436812510',NULL,NULL,'Dijen','2016-11-28 15:11:43','CRT','',NULL),(845,'KHU 315','y',3,NULL,'MADAM GANGTE','WANGKHEI THANGALPAT','+91 9612904955',NULL,NULL,'suraj','2016-11-29 15:11:27','CRT','C/O SANJIT ',NULL),(846,'SANG 162','y',3,NULL,'MAIBAM SHAKHENBI','LAIPHAM KHUNOU MAIBAM LEIRAK','',NULL,NULL,'Daboi','2016-11-30 12:11:46','CRT','',NULL),(847,'SANG 163','y',3,824,'MARY KOM REGIONAL BOXING FOUNDATION','LANGOL GAME VILLAGE','9862839960',NULL,NULL,'ranjit','2018-02-26 16:02:03','UPD','',''),(848,'SANG 164','y',3,NULL,'MAIBAM RAMANANDA','LAIPHAM KHUNOU','',NULL,NULL,'Daboi','2016-12-03 11:12:17','CRT','',NULL),(849,'SANG 165','y',3,574,'ARIBAM SANDEEP','LAIRIK YENGBAM LEIKAI','8014827951',NULL,NULL,'Daboi','2016-12-03 11:12:06','CRT','',NULL),(850,'KHU 316','y',4,NULL,'JIMMY TOKPAM','NONGMEIBUNG','7508955749',NULL,NULL,'Dijen','2016-12-03 11:12:18','CRT','C/O SANJIT',NULL),(851,'SANG 166','y',NULL,NULL,'TAMO ARUN',' THAMEIBAND','9436021925',NULL,NULL,'Daboi','2016-12-03 12:12:05','CRT','',NULL),(852,'KHU 317','y',3,NULL,'MAMMA GOURO MISTRY','KHURAI KONSAM LEIKAI','8014506289',NULL,NULL,'suraj','2016-12-03 17:12:22','CRT','',NULL),(853,'KHU 318','y',4,NULL,'BIKRAMJIT','KONGPAL CHANABAM LEIRAK NEAR DR BIREN','9863987228',NULL,NULL,'suraj','2016-12-05 10:12:53','CRT','C/O SUNIL',NULL),(854,'KHU 297','y',4,NULL,'SWEETY','NAGARAM','+91 8974910291',NULL,NULL,'suraj','2016-12-05 10:12:09','CRT','C/O SUNIL',NULL),(855,'KHU 298','y',4,NULL,'SAPAM GOPEN','BAMOL LEILAI NAHABAM LAIRAK','+91 9774677641',NULL,NULL,'suraj','2016-12-05 10:12:44','CRT','C/O SUNIL',NULL),(863,'KHU 319','y',4,NULL,'NABAKESHOR','BAMON LEIKAI','9436837500',NULL,NULL,'suraj','2016-12-05 13:12:53','CRT','C/O SUNIL',NULL),(864,'SANG 167','y',3,NULL,'NG AMRITA GOPAL','THAMEIBAND LILASING KHONGNANGKHONG','9863195350',NULL,NULL,'Daboi','2016-12-07 13:12:27','CRT','',NULL),(867,'KHU 323','y',3,NULL,'DR. AKOIJAM DIJENDRA','CHINGAMAKHA MAISNAM LEIKAI, MAIBAM LEIRAK','+91 7005345768',NULL,NULL,'Dijen','2016-12-08 11:12:05','CRT','C/O ADMIN',NULL),(868,'KHU 324','y',4,NULL,'BROJEN','CHAITHABI LEIRAK','',NULL,NULL,'Dijen','2016-12-11 10:12:45','CRT','C/O SANJIT ',NULL),(869,'KHU 325','y',3,NULL,'TH LOKESHORE (SPEAKER)','SAGOLMANG COMMUNITY HALL','+91 8575549468',NULL,NULL,'Dijen','2016-12-11 12:12:04','CRT','',NULL),(871,'KHU 326','y',3,NULL,'MEDAM NAOTENESHORI (MEGISTRATE)','SOGOLBAND MEINO LEIRAK','+91 7005563543',NULL,NULL,'suraj','2016-12-13 16:12:08','CRT','C/O ADMIN',NULL),(872,'KHU 322','y',3,NULL,'KANGABAM JOHN','KEISAMPAT KANGABAM LEIKAI','+91 ',NULL,NULL,'ranjit','2016-12-13 17:12:33','CRT','C/O SANJIT',NULL),(873,'SANG 168','y',3,NULL,'POREI THOUNAOJAM','SAGOLBAND INGUDUM LEIRAK','9774266299',NULL,NULL,'Daboi','2016-12-14 12:12:00','CRT','',NULL),(874,'KHU 327','y',4,NULL,'G.A. KHELA SHARMA','BRAMHAPUR GURU ARIBAM LEIKAI BAMON LEIKAI THUMBA THONG','9612123884',NULL,NULL,'suraj','2016-12-15 09:12:39','UPD','C/O SUNIL',NULL),(875,'KHU 328','y',3,NULL,'DA TARAKESHWOR','PISHUM OINAM LEIKAI','+91 ',NULL,NULL,'Dijen','2016-12-15 10:12:01','CRT','C/O ADMIN',NULL),(876,'KHU 329','y',4,NULL,'THOUDAM JOHNY','PISHUM OINAM LEIKAI','+91 9436404282',NULL,NULL,'Dijen','2016-12-15 10:12:15','CRT','C/O SANJIT ',NULL),(877,'SANG 170','y',3,706,'NGASEPAM IBOHAL','LAIPHAM KHUNOU MAYAI LEIKAI','8974143805',NULL,NULL,'Daboi','2016-12-21 13:12:19','CRT','',NULL),(878,'SANG 171','y',3,NULL,'NONI MOTUM','LALAMBUNG MAKHONG NEAR BASKETBALL COURT','08801117662',NULL,NULL,'Daboi','2016-12-26 11:12:42','CRT','',NULL),(879,'KHU 362','y',4,NULL,'AKHOLU','RAIGARONG','+91 9436891439',NULL,NULL,'Dijen','2016-12-30 16:12:46','CRT','C/O SANJIT',NULL),(880,'KHU 331','y',3,NULL,'KUNJO','KYOYATHONG NEAR ANIMAL GYM','+91 9436036736',NULL,NULL,'Dijen','2017-01-02 13:01:56','CRT','C/O SUNIL',NULL),(881,'KHU 332','y',3,NULL,'DEVEV','KHONGMAN MONGJING','+91 9862814019',NULL,NULL,'Dijen','2017-01-02 13:01:46','CRT','C/O SUNIL',NULL),(882,'KHU 333','y',3,NULL,'KONSAM DINAMANI','JN HOSPITALOPP: SHARMILA SHANG','+91 ',NULL,NULL,'Dijen','2017-01-02 13:01:23','CRT','C/O SANJIT',NULL),(883,'KHU 335','y',3,NULL,'OINAM TOMBI','SINGJAMEI OINAM THINGEL','+91 9862613706',NULL,NULL,'Dijen','2017-01-02 13:01:02','CRT','C/O SANJIT ',NULL),(884,'KHU 336','y',4,NULL,'DILIP','SAGOLBAND MOIRANG LEIRAK MACHIN OPP RANJANA EMBOIDARY','8794631203',NULL,NULL,'suraj','2017-01-05 10:01:40','CRT','C/O SANJIT ',NULL),(885,'255','y',3,NULL,'KAKA JUGESHWOR','D.M COLLEGE GATE','',NULL,NULL,'Abochouba','2017-01-07 08:01:01','UPD','',NULL),(886,'KHU 337','y',4,NULL,'CHIROM KONIKA','CHANGANGEI UCHEKON','9863309373',NULL,NULL,'suraj','2017-01-07 11:01:21','UPD','C/O SANJIT',NULL),(887,'KHU 338','y',NULL,NULL,'GET WELL SCHOOL','HAOTAL ','+91 8132856942',NULL,NULL,'suraj','2017-01-10 14:01:56','CRT','',NULL),(888,'KHU 339','y',3,NULL,'RISIKESH SHARMA','KEISHAMPAT LEIMAJAM LEIKAI NEAR DIRECTOR BIRA','9862005710',NULL,NULL,'Dijen','2017-01-11 15:01:10','CRT','',NULL),(889,'KHU 340','y',3,NULL,'IRABANTA','GHARI NEAR AJAD SCHOOL','+919774158775',NULL,NULL,'Dijen','2017-01-12 12:01:39','CRT','C/O ADMIN',NULL),(890,'KHU 341','y',3,NULL,'KEISAM SANATOMBA','THAMEIBAND WAITHAM LEIRAK','8415919002',NULL,NULL,'Dijen','2017-01-13 12:01:33','CRT','',NULL),(891,'KHU 342','y',3,NULL,'RK LAKSANA','DEWALAND','9856087169',NULL,NULL,'Dijen','2017-01-17 12:01:16','CRT','',NULL),(892,'KHU 343','y',3,NULL,'N.G. AMUBA C/O RAJINIBALA','SAGOLBAND ORIENTAL COLLEGE','7423842537',NULL,NULL,'Dijen','2017-01-21 12:01:50','UPD','C/O KA IBOTOMBI',NULL),(893,'KHU 344','y',4,NULL,'HIDANGMAYUM SANAMACHA SHARMA','NAOREMTHONG ','9089194643',NULL,NULL,'Dijen','2017-01-18 14:01:48','CRT','C/O SUNIL',NULL),(894,'KHU 345','y',3,NULL,'MADAM SHARDA','KWAKEITHEL  AKHAM LEIKAI','9612902083',NULL,NULL,'Dijen','2017-01-18 14:01:59','CRT','C/O ADMIN',NULL),(895,'KHU 346','y',4,NULL,'SINAM ROSITA','KHURAI THINGOM LEIRAK','7005606856',NULL,NULL,'Dijen','2017-01-19 09:01:46','CRT','C/O SUNIL',NULL),(896,'KHU 347','y',4,NULL,'YUMKHAM INAOCHA','LAIRIK YENGBAM MAYAI LEIRAK','7005242697',NULL,NULL,'Dijen','2017-01-19 09:01:26','CRT','C/O SUNIL',NULL),(897,'KHU 348','y',3,426,'S GEETCHANDRA','CHINGAREL TEJPUR','9856529455',NULL,NULL,'ranjit','2017-01-27 15:01:45','UPD','WALK IN',NULL),(898,'KHU 349','y',3,427,'N SHYAM','NUNGOI','+91 9856944315',NULL,NULL,'ranjit','2017-01-20 18:01:47','CRT','NSKDES BOARDING SCHOOL, NUNGOI, WALK IN',NULL),(899,'KHU 350','y',3,455,'SALAM YAIMA','THANGMEIBAND HIJAM LEIKAI','+91 98625002143',NULL,NULL,'ranjit','2017-01-23 10:01:49','CRT','C/O SUNIL',NULL),(901,'SANG 172','y',3,NULL,'SHINING JAJO','PAMEI COLONY ','8119931688',NULL,NULL,'Abochouba','2017-01-23 11:01:46','CRT','',NULL),(902,'SANG 173','y',3,NULL,'RK VENAM','SINGJAMEI SAPAM LEIKAI','8118903895',NULL,NULL,'Abochouba','2017-01-23 12:01:00','CRT','',NULL),(903,'KHU 351','y',4,NULL,'KANTA','KHONGMAN MANGJIN','7085796299',NULL,NULL,'Dijen','2017-01-25 14:01:37','CRT','C/O SANJIT',NULL),(904,'KHU 352','y',3,NULL,'JINESH ','HAOTAL S.V GETWELL','+91 9862925948',NULL,NULL,'Dijen','2017-01-25 16:01:47','CRT','WALK IN',NULL),(905,'KHU 353','y',3,NULL,'REYAS','KEIRANG','9615927386',NULL,NULL,'Dijen','2017-01-27 10:01:37','CRT','',NULL),(906,'KHU 354','y',3,NULL,'NONGTHONGBAM JITEN','KHURAI CHINGANGBAM LEIKAI','8414070653',NULL,NULL,'Dijen','2017-01-27 11:01:29','CRT','',NULL),(910,'KHU 365','y',4,NULL,'TARAOBUNG IBUNGO','URIPOK','',NULL,NULL,'Dijen','2017-01-28 08:01:09','CRT','C/O SANJIT',NULL),(911,'KHU 355','y',3,303,'KA PHULINDRO','NEW CHECKON','+91 9862282202',NULL,NULL,'ranjit','2017-02-01 10:02:35','CRT','C/O ADMIN',NULL),(915,'KHU 367','y',3,273,'T NEPOLEAN','KHURAI KONGPAL CHINANGBAM LEIKAI','+91 9862298379',NULL,NULL,'ranjit','2017-02-01 17:02:52','CRT','C/O DR. BIJOY',NULL),(916,'SANG172','y',3,NULL,'KHOIBAM JOHN','LAIPHAM KHUNOU MANING LEIKAI','9863210826',NULL,NULL,'Daboi','2017-02-03 09:02:34','CRT','',NULL),(917,'KHU 368','y',3,NULL,'N.RAMANANDA SINGH','CHINGMEIRONG MANING LEIKAI ( NEAR PUKHRI ACHOUBA)','9436892052',NULL,NULL,'Dijen','2017-02-06 09:02:42','CRT','',NULL),(918,'SANG 174','y',3,NULL,'RABINDRAJIT STAFF','LAIRIK YENGBAM LEIKAI','',NULL,NULL,'Daboi','2017-02-06 12:02:41','CRT','',NULL),(919,'KHU 369','y',3,NULL,'WAHENGBAM ROMA','PHUKHAO','8132048228',NULL,NULL,'Dijen','2017-02-06 13:02:56','CRT','WALKIN',NULL),(920,'SANG 175','y',3,361,'NGANGBAM ADITIYA','WAHENGBAM LEIKAI NEAR LPG GAS STATION','8108529048',NULL,NULL,'Daboi','2017-02-07 16:02:13','CRT','',NULL),(922,'KHU 370','y',4,NULL,'TOM','THANGMEIBAND MUJI MANING','8794892282',NULL,NULL,'Dijen','2017-02-08 11:02:23','CRT','C/O SANJIT',NULL),(923,'176','y',3,NULL,'KAKA TEJKUMAR ISTV','KHURAI CHAITHABI LEIRAK','9089567167',NULL,NULL,'Abochouba','2017-02-09 09:02:19','CRT','',NULL),(924,'KHU 371','y',4,NULL,'ABO','KAKHULONG','9856199895',NULL,NULL,'Dijen','2017-02-09 09:02:46','CRT','C/O SANJIT',NULL),(925,'SANG 176','y',3,NULL,'Md TARIQ','HAFIZ HATTA','9774216629',NULL,NULL,'Daboi','2017-02-09 10:02:53','CRT','',NULL),(926,'SOKHU345','y',4,NULL,'R.K SANAJAOBI','KHOYATHONG PUKHRI ACHAOBA MANING','8974043840',NULL,NULL,'Dijen','2017-02-09 16:02:31','CRT','SANJIT',NULL),(928,'KHU 372','y',4,NULL,'IBOMCHA','NAMBOL SK WOMEN COLLEGE','9862868660',NULL,NULL,'Dijen','2017-02-10 11:02:38','CRT','C/O SUNIL',NULL),(931,'KHU 373','y',4,NULL,'M.SANJOY','KONGPAL SAJOR LEIKAI','9615006317',NULL,NULL,'Dijen','2017-02-11 08:02:49','CRT','C/O SANJIT',NULL),(933,'187','y',3,NULL,'Mandengbam surjit singh','khurai ningthaubung','9856142745',NULL,NULL,'Abochouba','2017-02-11 13:02:42','CRT','',NULL),(934,'KHU 375','y',3,NULL,'NENE KANAN','CHEIRENTHONG','9612475904',NULL,NULL,'Dijen','2017-02-13 09:02:27','CRT','C/O ADMIN',NULL),(936,'189','y',3,NULL,'SIR PREM','LAIPHAM KHUNOU','9612017923',NULL,NULL,'Daboi','2017-02-13 10:02:48','CRT','',NULL),(937,'KHU 376','y',4,NULL,'PREMJIT','URIPOK ACHOM LEIKAI','9862344740',NULL,NULL,'Dijen','2017-02-13 11:02:17','CRT','C/O SANJIT',NULL),(938,'KHU 377','y',4,NULL,'MOIRANGTHEM PREMAVATI','LAI KHUREMBI','9862104717',NULL,NULL,'Dijen','2017-02-13 12:02:12','CRT','C/O SANJIT',NULL),(940,'KHU 378','y',4,NULL,'DANASHYAM','CHEITHABI PHARMACY','7005716892',NULL,NULL,'Dijen','2017-02-13 15:02:51','CRT','C/O SANJIT',NULL),(941,'KHU 379','y',4,NULL,'IBOCHA','BAMON LEIKAI','',NULL,NULL,'Dijen','2017-02-13 15:02:59','CRT','C/O SUNIL',NULL),(943,'KHU 380','y',4,NULL,'AMUI','LAMPHEL SANAKEITHEL','7005335600',NULL,NULL,'Dijen','2017-02-14 10:02:38','CRT','C/O SANJIT',NULL),(946,'KHU 381','y',4,NULL,'MUTUM SHANTI','LALAMBUNG BASKETBALL GROUND','+91',NULL,NULL,'Dijen','2017-02-15 09:02:10','CRT','C/O SANJIT',NULL),(948,'KHU 382','y',4,NULL,'KUBER INGUDAM','PUNGDOMBAM AWANG LEIKAI','+91 9612679119',NULL,NULL,'omega','2017-04-29 11:04:48','UPD','WALKIN',NULL),(949,'SANG 177','y',3,404,'NIRUPAMA','SAWONGBUNG NEAR KABUI KHUL','',NULL,NULL,'Daboi','2017-02-15 12:02:00','CRT','',NULL),(950,'KHU 383','y',3,NULL,'HEMAJIT','KONGBA MAKHA BAMON KAMPU','+917308987874',NULL,NULL,'Dijen','2017-02-16 11:02:35','CRT','C/O OJA UMAKANTA',NULL),(951,'KHU 384','y',3,NULL,'KA TIkEN ( IUCB BANK MANGER )','LAMLONG PUNSHI PHARMACY ','+91',NULL,NULL,'ranjit','2017-03-28 12:03:10','UPD','C/O ADMIN',NULL),(952,'KHU 385','y',4,NULL,'PREMCHAND','BAMON LEIKAI','97748182812',NULL,NULL,'Dijen','2017-02-16 13:02:41','CRT','C/O SANJIT',NULL),(953,'199','y',3,NULL,'R.K YAMBUNG C\\O DA BOI','SINGJAMEI SAPAM LEIKAI','8118903895',NULL,NULL,'Abochouba','2017-02-18 09:02:01','CRT','',NULL),(954,'KHU383','y',3,NULL,'NGOUNGOU (MISTRY)','KEISHAMTHONG TOP LEIRAK','7627980939',NULL,NULL,'Dijen','2017-02-18 15:02:37','CRT','C/O ABUJAM BIKRAM',NULL),(956,'KHU 386','y',3,NULL,'MACHAL ','LAMPHEL','8974347631',NULL,NULL,'Dijen','2017-02-20 10:02:28','CRT','C/O A BIKRAM',NULL),(960,'KHU 387','y',3,NULL,'CHOIJOI NIT','LAMPHEL NIT','+91 9774356516',NULL,NULL,'Dijen','2017-02-28 10:02:12','UPD','C/O MAMMA SHUBASH NIT',NULL),(962,'KHU 388','y',3,NULL,'RK BINOY','KONGBA LAISHRAM LEIKAI','+91 9615428728',NULL,NULL,'ranjit','2017-02-21 11:02:09','UPD','C/O OJA UMAKANTA',NULL),(964,'KHU 390','y',3,NULL,'HAOBAM KHAMBA SINGH','MU GATE OPPOSITE WAY','+91 8974258118',NULL,NULL,'ranjit','2017-02-20 11:02:56','CRT','C/O SUNIL',NULL),(965,'KHU 391','y',3,NULL,'SIR MANJIT ADD S.P','KHURAI CHINGANGBAM LEIKAI','+91',NULL,NULL,'ranjit','2017-02-20 11:02:10','CRT','C/O ADMIN',NULL),(966,'KHU 392','y',4,NULL,'JOY MUTUM','SAGOLBAND MEINO LEIRAK','+91 7005187114',NULL,NULL,'ranjit','2017-02-20 12:02:10','CRT','C/O SUNIL',NULL),(967,'KHU 393','y',4,NULL,'ROMEN','KHONGJOM','+91 7005235352',NULL,NULL,'ranjit','2017-02-20 12:02:36','CRT','C/O SUNIL',NULL),(968,'KHU 394','y',3,480,'M.ISHAKANTA','KONGPAL SAJOR LEIKAI','9612038173',NULL,NULL,'ranjit','2017-02-20 14:02:33','CRT','',NULL),(969,'KHU 395','y',3,457,'KA BOY','CANCHIPUR','+91 9402295076',NULL,NULL,'ranjit','2017-02-20 15:02:28','CRT','C/O ADMIN',NULL),(971,'KHU 396','y',3,NULL,'AHANSANA','KEIBI HEIKRAK MAPAL','+91',NULL,NULL,'ranjit','2017-02-21 11:02:33','CRT','C/O SUNIL',NULL),(972,'SANG 178','y',3,313,'S.P. THAISII','POUMAI COLONY','9811694915',NULL,NULL,'Dijen','2018-01-16 10:01:24','UPD','',''),(976,'KHU 397','y',3,NULL,'SARUNGBAM ROSHAN','KWAKEITHEL TRAFFIC POINT','+91 8575706406',NULL,NULL,'ranjit','2017-02-23 11:02:07','CRT','C/O MISTRY IRENJIT',NULL),(978,'KHU 398','y',3,725,'DR. RAJENDRA','KHURAI SAJOR PANGI ROAD','+91 8638280729',NULL,NULL,'ranjit','2017-03-02 12:03:17','CRT','WALK IN',NULL),(979,'KHU 399','y',3,NULL,'NAOBI OINAM','NAMBOL OINAM (TANGEI GAS)','+91 7005547183',NULL,NULL,'ranjit','2017-03-07 17:03:33','CRT','C/O SUNIL',NULL),(985,'KHU 400','y',NULL,NULL,'RAHUL TAKHELAMBAM','NONGMEIBUNG NEAR KUSUM OIL PUMP','7005517125',NULL,NULL,'Dijen','2017-03-20 10:03:18','CRT','',NULL),(986,'SANG173','y',3,NULL,'KEYSTONE INFRA PVT.LTD','BABUPARA','7085057537',NULL,NULL,'Daboi','2017-03-20 15:03:52','CRT','',NULL),(989,'KHU 401','y',3,NULL,'M.BEIGHA SINGH','KHURAI SOIBAM LEIKAI MERI LEIRAK','9436811805',NULL,NULL,'Dijen','2017-03-24 13:03:11','CRT','C/O BIKRAM ABUJAM',NULL),(990,'KHU402','y',3,NULL,'ASHOKUMAR','BAMON LEIKAI','+919612908451',NULL,NULL,'Dijen','2017-03-27 18:03:24','UPD','C/O ADMIN',NULL),(991,'SANG180','y',3,808,'DOMINICK','LEIPHAM KHUNOU','9862281394',NULL,NULL,'Daboi','2017-03-28 10:03:33','CRT','',NULL),(992,'KHU 405','y',3,NULL,'BASAN','MALOM OPP  TO NEW OIL DEPO','8415038535',NULL,NULL,'Dijen','2017-03-28 12:03:38','CRT','C/O ADMIN',NULL),(993,'SANG181','y',3,NULL,'PH BIJEN SHARMA (BODE)','URIPOK YAMBRAM LEIKAI','7005621109',NULL,NULL,'Daboi','2017-03-28 18:03:18','UPD','',NULL),(994,'KHU 406','y',3,NULL,'IBOYAIMA HOSPITAL','SINGJAMEI','8014463904',NULL,NULL,'Dijen','2017-03-31 11:03:33','CRT','C/O DA JAYANANDA',NULL),(995,'SANG 183','y',3,882,'REGULAR ENGLISH HIGH SCHOOL C/O IBOYAIMA','KWAKEITHEL HEINOU KHONGNAMBI NEAR TITIM GROUND','9774082339',NULL,NULL,'Daboi','2017-04-07 21:04:13','CRT','',NULL),(997,'KHU 404','y',3,NULL,'LOITONGBAM JOHNTOSH','YAISKUL MOIRANGKHOM, CHINGAKHAM LEIRAK NEAR OIL PUMP','+91',NULL,NULL,'ranjit','2017-04-07 21:04:27','CRT','C/O ADMIN',NULL),(1019,'KHU 502','y',3,NULL,'RADHESHYAM C/O JAYANANDA','UNITED CUSTOMER','+91',NULL,NULL,'ranjit','2017-04-07 21:04:34','CRT','C/O ADMIN',NULL),(1020,'KHU 407','y',3,NULL,'EPA IBUNGO','KONGPAL LAI','+91 9077171042 / 7005261209',NULL,NULL,'Dijen','2017-04-08 14:04:07','UPD','C/O ADMIN',NULL),(1021,'KHU 409','y',3,NULL,'ALI','HAFTA ','+917005303159',NULL,NULL,'Dijen','2017-04-08 12:04:48','CRT','',NULL),(1024,'SANG 188','y',3,NULL,'BIKRAM','PAMEI COLONY','9077451292 / 8575857380',NULL,NULL,'Daboi','2017-04-11 12:04:33','CRT','',NULL),(1025,'KHU 408','y',3,NULL,'SANJOY','KONGPAL LAISHRAM LEIKAI','+91 9862740383',NULL,NULL,'Dijen','2017-04-11 16:04:38','CRT','WALK IN',NULL),(1027,'KHU 410','y',3,NULL,'BIGA SHARMA','LAIPHAM KHUNOU MAKHA LEIKAI','+91 9402666082',NULL,NULL,'Dijen','2017-04-11 16:04:34','CRT','WALK IN',NULL),(1029,'KHU 411','y',NULL,NULL,'JOYCHANDRA','THOUBAL','+91',NULL,NULL,'Dijen','2017-04-12 09:04:25','CRT','C/O ADMIN',NULL),(1030,'KHU 412','y',3,NULL,'Y ROMENDRO','KHURAI THOIDINGJAM LEIKAI','8575037254',NULL,NULL,'Dijen','2017-04-12 12:04:07','CRT','',NULL),(1033,'KHU 413','y',3,NULL,'HEIGRUJAM BISHORJIT','SAGOLBAND NEPRA MENJOR, WATER RESERVER TANK','+91 9774328209/ 7005195934',NULL,NULL,'omega','2017-04-12 15:04:36','CRT','C/O JAYANANDA',NULL),(1039,'KHU 418','y',3,NULL,'BIMOL KEISAMTHONG','KEISHAMTHONG ELANGBAM LEIKAI','+91 7005415481',NULL,NULL,'ranjit','2017-04-15 10:04:42','CRT','C/O S. BIKRAM',NULL),(1040,'KHU 417','y',3,NULL,'SOUBAM MEMCHA DEVI','KEISAMPAT','+91 ',NULL,NULL,'ranjit','2017-04-15 11:04:53','UPD','C/O CHONGTHAM NORENDRO (OJA UMAKANTA)',NULL),(1042,'KHU 357','y',NULL,NULL,'MEDAM PARTIVA','LAMPHAL ','91',NULL,NULL,'omega','2017-04-15 17:04:19','UPD','',NULL),(1043,'KHU 414','y',NULL,NULL,'SH.BINODKUMAR SHARMA','KANGLA SIPHAI','9612850471',NULL,NULL,'Dijen','2017-04-17 10:04:22','CRT','',NULL),(1045,'KHU 419','y',3,NULL,'KHAGOKPAM AMAR SINGH','KHURAI AWANG KONGPAL LAISHRAM LEIKAI','+91 8575446859',NULL,NULL,'omega','2017-11-11 11:11:22','UPD','WALK IN',NULL),(1046,'SANG 180','y',3,NULL,'PADMINI C/O ECHE SANAMACHA','CHINGMEIRONG NEAR ZOYA','9612114278',NULL,NULL,'Daboi','2017-04-17 16:04:17','CRT','',NULL),(1047,'KHU 415','y',NULL,NULL,'LAISHRAM JAYANTAKUMAR','THAMEIBAND OPPOSITE NCC','9862824214 ',NULL,NULL,'Dijen','2017-04-18 09:04:39','UPD','C/O ECHE  SANAMACHA',NULL),(1048,'KHU 420','y',3,NULL,'CH BIREN SINGH','KHURAI THONGAM LEIKAI','+91 8014131447',NULL,NULL,'Dijen','2017-04-18 10:04:05','CRT','WALK IN',NULL),(1049,'KHU 421','y',3,NULL,'AZAD','HUNDRED FLOWER SCHOOL','+91 8787353189',NULL,NULL,'Dijen','2017-04-18 10:04:50','CRT','WALK IN',NULL),(1050,'SANG 181','y',3,NULL,'AYO','PAMEI COLONY','8974555587',NULL,NULL,'Daboi','2017-04-18 14:04:27','CRT','',NULL),(1052,'KHU 422','y',NULL,NULL,'A.JAGATCHANDRA','THANGMEIBAND YUMNAM LEIKAI ( POLITOS OWNER )','+918131915445',NULL,NULL,'Dijen','2017-04-20 14:04:30','CRT','C/O ADMIN',NULL),(1053,'KHU 423','y',3,NULL,'KA ISHORCHANDRA','HEINGANG PANTHOIBI','8974928646',NULL,NULL,'Dijen','2017-04-22 11:04:36','CRT','',NULL),(1054,'KHU 498','y',3,NULL,'SIR GOULEIN','KHABEISOI 7TH MR','+91 7085878700',NULL,NULL,'omega','2017-04-24 10:04:19','CRT','WALKIN',NULL),(1055,'KHU 500','y',3,NULL,'LAISHRAM BIKRAMJIT','PANGEI BAZAR NEAR MANIPUR POLICE TRANING SCHOOL','+91 985620038 / 7085248581',NULL,NULL,'omega','2017-04-24 12:04:53','CRT','WALK IN',NULL),(1056,'KHU 501','y',3,NULL,'DR TAOREM YAIKHOMBA','KHUMBONG BAZAR DIVINE LIGHT SCHOOL','+91',NULL,NULL,'omega','2017-04-24 14:04:54','UPD','C/O ADMIN',NULL),(1057,'KHU 424','y',NULL,499,'M SUNIL','KONTHA AHALLUP OPPOSITE ST,THOMAS SCHOOL','+91 ',NULL,NULL,'Dijen','2017-04-26 07:04:49','CRT','',NULL),(1058,'KHU 503','y',3,NULL,'THANGJAM MOCHA','KHURAI THANGJAM LEIKAI','+91 8794112669',NULL,NULL,'Dijen','2017-04-28 15:04:34','UPD','C/O S BIKRAM',NULL),(1059,'SANG 182','y',3,441,'INAKHUNBA','LAIPHAM KHUNOU','',NULL,NULL,'Abochouba','2017-04-29 08:04:48','CRT','',NULL),(1060,'KHU 505','y',3,NULL,'NINGTHOUJAM BOY','KHURAI ANGOM LEIKAI','+91 8730973079',NULL,NULL,'omega','2017-04-29 11:04:24','CRT','WALK IN',NULL),(1061,'KHU 506','y',3,NULL,'RANBIR MAYANGLAMBAM','SAGOLBAND TERA LUKRAM LEIRAK FCI ROAD, LLYC CLUB','+91 8730066366',NULL,NULL,'omega','2017-04-29 12:04:12','CRT','WALK IN',NULL),(1062,'SANG 189','y',3,NULL,'KENEDY SOUGAIJAM','MOIRANGKHOM SOUGAIJAM LEIRAK','8794820574',NULL,NULL,'Daboi','2017-05-01 11:05:24','CRT','',NULL),(1063,'SANG 184','y',3,NULL,'YUNGKHAM SURNAMEI ROY','KAIRANG MANING LEIKAI','9862271517',NULL,NULL,'Daboi','2017-05-03 11:05:47','UPD','',NULL),(1069,'KHU 430','y',3,NULL,'DA  ARUN KONSAM','KHURAI','7005608348',NULL,NULL,'Dijen','2017-05-13 07:05:25','UPD','C/O ADMIN',NULL),(1070,'KHU 446','y',3,NULL,'JITEN THOUBAL','THOUBAL','8131920320',NULL,NULL,'Dijen','2017-05-05 12:05:56','CRT','',NULL),(1071,'KHU 428','y',3,NULL,'S.BALA','URIPOK HUIDROM LEIKAI OPPOSITE OIL PUMP','9612281994',NULL,NULL,'Dijen','2017-07-27 07:07:25','UPD','C/O ADMIN',NULL),(1072,'SANG 185','y',3,NULL,'MOHINDRO ANDRO','MANTRIPUKHRI NEAR CRPF CAMP','8731988390',NULL,NULL,'Daboi','2017-05-05 16:05:26','CRT','',NULL),(1073,'KHU 512','y',3,NULL,'NG KULAJIT MEITEI','CHINGOI THOUGAL LUP, SANJENBAM','+91 9615082543',NULL,NULL,'omega','2017-05-05 17:05:02','CRT','C/O ADMIN',NULL),(1074,'KHU 431','y',3,NULL,'KHAIDEM ROBINDRO','AHALLUP BAZAR BOARD','8131947930',NULL,NULL,'Dijen','2017-05-06 09:05:33','CRT','',NULL),(1075,'KHU 432','y',3,NULL,'PH SANJIT SHARMA','WANGKHEI NINGTHEM PUKHRI MAPAL MAKHA LEIRAK NEAR COMMUNITY HALL','+917308122337',NULL,NULL,'Dijen','2017-05-08 09:05:49','CRT','',NULL),(1076,'SANG 186','y',3,NULL,'ENAKHUNBA','LAIPHAM KHUNOU','',NULL,NULL,'Daboi','2017-05-08 13:05:46','UPD','',NULL),(1078,'KHU 416','y',3,417,'WAIKHOM TAMBA','SEKTA MAYAI LEIKAI NEAR SSC GROUND','+91 9862497957',NULL,NULL,'ranjit','2017-05-08 14:05:19','CRT','WALK IN',NULL),(1079,'SANG 187','y',3,NULL,'WANGKHEM IBOMCHA','KAIRANG MANING LEIKAI','9862285737',NULL,NULL,'Daboi','2017-05-10 10:05:51','CRT','',NULL),(1080,'SANG 190','y',3,NULL,'KEISHAM KOKILANANDA','SANGAKPHAM','8974575445',NULL,NULL,'Daboi','2017-05-10 15:05:02','CRT','',NULL),(1081,'KHU 496','y',3,NULL,'PREMANANDA','KAIRANG AWANG LEIKAI NEAR AHALLUP LAI HARAOPHAM','+91 8413953868',NULL,NULL,'ranjit','2017-05-11 09:05:52','CRT','C/O RANJIT',NULL),(1082,'SANG 191','y',3,NULL,'DSP NASHIR','KONGBA PANGGOM','8415808032',NULL,NULL,'Daboi','2017-05-11 13:05:21','CRT','',NULL),(1083,'SANG 192','y',3,NULL,'BABY CAFE C/O JAYANANDA','TENGNOUPAL','8575680695',NULL,NULL,'Daboi','2017-05-12 16:05:46','UPD','',NULL),(1084,'SANG 193','y',3,421,'NAMEIRAKPAM BOBBY','CHINGAMATHAK NAMEIRAKPAM LEIKAI','8974157587',NULL,NULL,'Abochouba','2017-05-13 12:05:59','CRT','',NULL),(1085,'SANG 194','y',3,394,'SANKAR','LAIYANGBAM LEIKAI','9774475767',NULL,NULL,'Daboi','2017-05-13 16:05:58','CRT','',NULL),(1086,'SANG 196','y',3,NULL,'NGASEPAM DIJEN','LAIPHAM KHUNOU','9206143999',NULL,NULL,'Daboi','2017-05-15 09:05:56','CRT','',NULL),(1092,'KHU 429','y',3,NULL,'ATHOKAM MAHENDRA','KHURAI SAJOR LEIKAI, TINSID ROAD','+91 9612159665',NULL,NULL,'ranjit','2017-05-15 12:05:24','CRT','WALK IN',NULL),(1093,'KHU 492','y',3,NULL,'LUCKY ','TOP MAYAI LEIKAI','+91 8794358652',NULL,NULL,'omega','2017-05-15 17:05:51','CRT','WALK IN',NULL),(1094,'KHU 493','y',3,880,'JIRASH','KUMBI','+91 7005415481',NULL,NULL,'omega','2017-05-17 11:05:21','CRT','C/O S BIKRAM',NULL),(1095,'SANG 197','y',3,NULL,'KRBCA COMPLEX','TARUNG VILLAGE, OPPOSITE GRACE ACADEMY','9821636299',NULL,NULL,'Daboi','2017-05-17 12:05:50','CRT','',NULL),(1096,'KHU 497','y',3,NULL,'CH DEVEN','TOP AWANG LEIKAI','+91 9856577839',NULL,NULL,'omega','2017-05-17 14:05:20','CRT','WALK IN',NULL),(1099,'KHU 516','y',3,NULL,'CTS SCHOOL','LANGOL','+91 7005584772',NULL,NULL,'omega','2017-05-22 17:05:08','CRT','WALK IN',NULL),(1100,'KHU 517','y',3,475,'GODOWN CONSTRUCTIONS','KHURAI, PANGEI ROAD','+91 ',NULL,NULL,'omega','2017-05-22 18:05:53','UPD','C/O ADMIN',NULL),(1101,'KHU 518','y',3,NULL,'RAJESH BHAIYA','THANGAL BAZAR','+91 ',NULL,NULL,'omega','2017-05-22 20:05:58','CRT','C/O ADMIN',NULL),(1105,'KHU 520','y',3,NULL,'DA LAXMAN','LAMSANG','+91 7005195145',NULL,NULL,'omega','2017-05-24 10:05:29','CRT','C/O MAMMA SHUBASH',NULL),(1106,'SANG 198','y',3,NULL,'SOROKHAIBAM SHATRAJIT','NAGAMAPAL PHOUGEISANGBAM LEIKAI','',NULL,NULL,'Abochouba','2017-05-24 18:05:48','CRT','',NULL),(1107,'SANG 199','y',3,NULL,'THONGAM TAMO','NONGADA','',NULL,NULL,'Abochouba','2017-05-24 18:05:17','CRT','',NULL),(1112,'KHU 425','y',3,NULL,'LAISHRAM NAOBI C/O NANAO','CHINGMEIRONG MAMANG LEIKAI','+91 7005628693',NULL,NULL,'omega','2017-05-25 12:05:30','CRT','C/O NANAO',NULL),(1113,'KHU 426','y',3,NULL,'BINOY NONGTHOMBAM','KHURAI KONGPAL NINGTHOUJAM LEIKAI','+91 9856864460',NULL,NULL,'ranjit','2017-05-27 11:05:25','CRT','C/O MARJING',NULL),(1114,'SANG 200','y',3,NULL,'ANGAM KAMEI','RAGAILONG NEAR COMANDO CAMPLEX','9774975695 (BK MISTRY)',NULL,NULL,'Daboi','2017-05-27 13:05:51','UPD','',NULL),(1115,'KHU 427','y',3,NULL,'DA BICKY C/O SOMENDRO','THAMBALKHONG SARANGTHEM LEIRAK','+91 8259859003',NULL,NULL,'ranjit','2017-05-29 17:05:04','CRT','C/O ADMIN',NULL),(1122,'KHU 433','y',3,NULL,'KH TOMBA','POROMPAT PONG LAMBAI NEAR JN HOSPITAL','+91 9856332984/9862863439',NULL,NULL,'ranjit','2017-05-31 15:05:08','CRT','C/O MARJING CUSTOMER',NULL),(1123,'KHU 434','y',3,492,'ROCKY','POROMPAT JNIMS','9077288771',NULL,NULL,'admin','2018-02-25 11:02:42','UPD','C/O ADMIN',''),(1124,'KHU 437','y',3,NULL,'KA INAOCHA','LAIRIK YENGBAM MAKHA LEIKAI','+91 8974574986',NULL,NULL,'omega','2017-06-05 16:06:10','CRT','WALK IN',NULL),(1125,'KHU 439','y',3,NULL,'S WAIFEI','LANGOL','+91 ',NULL,NULL,'omega','2017-06-06 19:06:04','CRT','C/O MAMMMA SHUBASH',NULL),(1126,'KHU 442','y',3,345,'THOUDAM VIVEK','KHURAI LAMLONG BAZAR','+91 7005033068',NULL,NULL,'omega','2017-06-09 11:06:56','CRT','C/O DA KHONI',NULL),(1129,'SANG 209','y',3,NULL,'DSP NAZIR','KEIKHU PANGONG','+91 8415808032',NULL,NULL,'ranjit','2017-06-09 16:06:19','CRT','WALK IN',NULL),(1130,'KHU 443','y',3,NULL,'LALAM MANCHONG','KHONGSAI VENG','+91 9862623801',NULL,NULL,'ranjit','2017-06-10 12:06:21','CRT','C/O LODE STAR',NULL),(1134,'SANG 203','y',3,NULL,'THANGSING MARY KOM SATFF','LANGOL GAME VILLAGE','+91 9077796585/ 9821636299',NULL,NULL,'ranjit','2017-06-10 12:06:11','CRT','C/O MARY KOM',NULL),(1135,'KHU 445','y',3,NULL,'VANDANA ARAMBAM','SAGOLBAND AKHAM LEIRAK TERA AMUDON','+91 9862677772',NULL,NULL,'ranjit','2017-06-10 13:06:57','CRT','C/O ADMIN',NULL),(1136,'KHU 449','y',3,NULL,'HAOBAM AMAR','KONGPAL LAISHRAM LEIKAI NEAR GRAM PANCHAYAT','+91 8731081662',NULL,NULL,'ranjit','2017-06-10 16:06:48','CRT','WALK IN',NULL),(1137,'KHU 450','y',NULL,NULL,'NANDEIBAM PRATAB C/O DA ARUN','THAMEIBAND YUMNAM LEIKAI','9856615299',NULL,NULL,'Dijen','2017-06-13 09:06:51','CRT','',NULL),(1138,'KHU 451','y',NULL,NULL,'ANURADHA','IROISEMBA BAZAR NEAR COMMUNITY HALL','8794491321',NULL,NULL,'Dijen','2017-06-13 09:06:35','CRT','',NULL),(1142,'KHU 513','y',3,NULL,'BOY','KHURAI SAJOR LEIKAI','+91',NULL,NULL,'ranjit','2017-06-16 18:06:34','CRT','WALK IN',NULL),(1143,'KHU 453','y',3,337,'SIR SHEITABATA','BAMON LEIKAI','',NULL,NULL,'omega','2017-06-17 13:06:20','CRT','',NULL),(1149,'SANG 201','y',3,355,'SURCHAND','WAHENGBAM LEIKAI','9402108151',NULL,NULL,'Daboi','2017-06-22 13:06:49','CRT','',NULL),(1150,'KHU 469','y',3,NULL,'ALEKIN VAIPHEI','LITAN UKHRUL','+91 7627981258',NULL,NULL,'omega','2017-06-24 11:06:17','CRT','WALK IN',NULL),(1151,'KHU 470','y',3,NULL,'MAISHNAM RAJEN','KHURAI KONSAM LEIKAI','+919856245080',NULL,NULL,'omega','2017-06-24 13:06:36','CRT','',NULL),(1152,'SANG 208','y',3,356,'CHINGTHANGKHOMBI','CHINGMEIRONG','+91',NULL,NULL,'ranjit','2017-06-26 18:06:41','CRT','',NULL),(1156,'SANG 202','y',3,NULL,'RK JOYKUMAR','LAIRIK YENGBAM LEIKAI','9402882872 / 7005110624',NULL,NULL,'Daboi','2017-06-27 16:06:51','CRT','',NULL),(1157,'KHU 471','y',3,472,'MUTUM SANTA','HEINGANG THONGKHONG','+919615018960',NULL,NULL,'omega','2017-06-28 13:06:47','CRT','TYRE WORKSHOP',NULL),(1172,'KHU 473','y',3,477,'RAJEN SALANTHONG','SALANTHONG','+919402963110',NULL,NULL,'omega','2017-06-29 11:06:26','CRT','',NULL),(1173,'KHU 495','y',3,NULL,'BIMOL SAMUROU','SAMUROU MACHU HALL','+91 7005437138',NULL,NULL,'ranjit','2017-07-01 11:07:10','CRT','C/O SUNIL',NULL),(1174,'KHU 486','y',3,NULL,'WAGI WA','MATAI GARDEN','+91 7005574380',NULL,NULL,'ranjit','2017-07-04 11:07:11','CRT','C/O ADMIN',NULL),(1175,'SANG 204','y',3,NULL,'K. BHUSHAN','THAMEIBAND MEISANAM LEIKAI','9612950567',NULL,NULL,'Daboi','2017-07-05 10:07:20','CRT','',NULL),(1179,'KHU 499','y',3,NULL,'KA JOHN','KONGPAL   ','+91 7085129081',NULL,NULL,'ranjit','2017-07-10 13:07:09','CRT','',NULL),(1184,'KHU 590','y',3,NULL,'UNACO GOPEN','VAMDYAR','7005192538',NULL,NULL,'omega','2017-07-12 10:07:57','CRT','',NULL),(1185,'SANG 205','y',3,NULL,'NODIYA BATTERY','NEW CHECKON TRAFFIC POINT','9436205238',NULL,NULL,'Daboi','2017-07-12 15:07:53','CRT','',NULL),(1186,'SANG 206','y',3,NULL,'OINAM MAIMU','HEINGANG MAYAI LEIKAI','',NULL,NULL,'Daboi','2017-07-12 17:07:13','CRT','',NULL),(1187,'SANG 207','y',3,NULL,'SALOUNI','NEPALI BHASTI','',NULL,NULL,'Daboi','2017-07-14 14:07:55','CRT','',NULL),(1191,'KHU 510','y',3,NULL,'SANATOMBI ORIENTAL ENGLISH SCHOOL','KUMBI','+91 ',NULL,NULL,'ranjit','2017-07-15 12:07:57','CRT','C/O JIRASH',NULL),(1192,'KHU 507','y',3,NULL,'MANAOTON PANGEI','PANGEI','+91 9862947687',NULL,NULL,'ranjit','2017-07-18 10:07:57','CRT','',NULL),(1194,'KHU 508','y',3,NULL,'DHANABIR WANGKHEI','WANGKHEI THANGAPAT','+91 7005002696',NULL,NULL,'ranjit','2017-07-18 10:07:45','CRT','',NULL),(1195,'KHU 509','y',3,NULL,'IBOTOMBI NONGMEIBUNG','NONGMEIBUNG FIREBOWL FASTFOOD OPPOSITE','+91',NULL,NULL,'omega','2017-07-18 11:07:56','CRT','C/O DA KHONI',NULL),(1199,'SANG 210','y',3,NULL,'DA SANTA','CHINGMEIRONG','',NULL,NULL,'Daboi','2017-07-18 11:07:42','CRT','',NULL),(1201,'KHU 521','y',3,NULL,'JITEN SANGAKPHAM','SANGAKPHAM NEAR EK SCHOOL','+91 70858703117',NULL,NULL,'omega','2017-07-18 12:07:21','CRT','',NULL),(1203,'KHU 522','y',3,NULL,'SANAHAL PONGSUNGBAM','ACHANBINGEI MAYAI LEIKAI, LAISHRAM LEIKAI','+91 7085739376',NULL,NULL,'ranjit','2017-07-18 16:07:31','CRT','',NULL),(1205,'SANG 211','y',3,NULL,'N. SHYAM SINGH','MANTRIPUKHRI LAMLONGEI','9862095740',NULL,NULL,'Daboi','2017-07-21 13:07:16','CRT','',NULL),(1207,'SANG 212','y',3,314,'FEROZ ELANGBAM','YELANG LEIKAI LEIRAK ACHOUBA','',NULL,NULL,'Daboi','2017-07-22 09:07:01','CRT','',NULL),(1208,'KHU 701','y',3,NULL,'S. NOREN SINGH','KWAKEITHEL','9612294485',NULL,NULL,'omega','2017-07-25 15:07:06','CRT','',NULL),(1210,'SANG 220','y',3,NULL,'ECHE JOYMATI','NONGADA','',NULL,NULL,'Daboi','2017-09-04 17:09:57','UPD','',NULL),(1212,'KHU 511','y',NULL,NULL,'SIR JOY','KWAKEITHEL','8787767985',NULL,NULL,'Dijen','2017-07-27 08:07:52','CRT','C/O ADMIN',NULL),(1213,'KHU 529','y',3,NULL,'THOUNAOJAM BINODINI','KONGBA UCHEKON LAI MORIBA MANAK','+91',NULL,NULL,'ranjit','2017-07-27 17:07:37','CRT','',NULL),(1215,'KHU 523','y',3,NULL,'AYEKPAM NINGTHOUREN','MOIRANGKAMPU','+91',NULL,NULL,'ranjit','2017-07-29 11:07:08','CRT','',NULL),(1216,'SANG 262','y',3,NULL,'NOREN','WANGKHEI LAISHRAM LEIKAI NEAR LAI HARAOPHAM LEIKAI','+91 9862035951',NULL,NULL,'ranjit','2017-07-29 12:07:29','CRT','',NULL),(1218,'KHU 524','y',3,406,'KHANGEMBAM BIRAMANGOL C/O BOICHA','MONGSHANGEI ARUBAM NEAR CRPF CAMP','+91',NULL,NULL,'ranjit','2017-08-30 09:08:28','UPD','C/O ADMIN',NULL),(1219,'KHU 525','y',3,NULL,'MSS BRICK FIELD','PATSOI PART 1, NC ROAD IMPHAL WEST','+91 8131921566, 8413945469, 8974869590',NULL,NULL,'Dijen','2017-08-01 11:08:35','CRT','C/O ADMIN',NULL),(1221,'KHU 702','y',3,NULL,'ETEIMA ANANDI','URIPOK near Sakhi School','+919774233711',NULL,NULL,'ranjit','2017-08-02 10:08:52','CRT','',NULL),(1222,'KHU 526','y',3,NULL,'W JUGESH','PATSOI PART 4, SALAM VILLAGE','+91 8014484784',NULL,NULL,'ranjit','2017-08-03 11:08:03','CRT','GLOBIZ STAFF',NULL),(1223,'KHU 527','y',3,NULL,'KONSAM PUPU IBOCHA','KHURAI KONSAM LEIKAI','+91 ',NULL,NULL,'ranjit','2017-08-03 11:08:56','CRT','',NULL),(1236,'SANG 213','y',3,NULL,'WAIKHOM MANGLEM','WANGKHEI','9863446660',NULL,NULL,'Daboi','2017-08-03 16:08:58','CRT','',NULL),(1237,'KHU 528','y',3,NULL,'KAPIL','YAISKUL MD HALL','+91 9436288270',NULL,NULL,'ranjit','2017-08-04 09:08:57','CRT','',NULL),(1239,'KHU 530','y',3,NULL,'NINGTHOUJAM BISHORJIT','KEISAMTHONG IROM PUKHRI MAPAL','+91 9508989437',NULL,NULL,'ranjit','2017-08-04 12:08:58','UPD','',NULL),(1240,'SAN 212','y',NULL,NULL,'LOKEN SHARMA','HEINGANG MAKHAI LEIKAI','9436204120',NULL,NULL,'Daboi','2017-08-05 12:08:41','CRT','',NULL),(1249,'SANG 223','y',3,NULL,'NABAKUMAR NEAR CLASSIC GRAND','CHINGMEIRONG','',NULL,NULL,'Daboi','2017-08-07 12:08:10','CRT','',NULL),(1250,'KHU 532','y',3,615,'OPENDRO','WANGKEI YONGA LEIRAK','+91',NULL,NULL,'ranjit','2017-08-07 16:08:44','CRT','C/O ADMIN',NULL),(1252,'SANG 224','y',3,NULL,'SHONGRAKPAM SUBHAS SINGH','NEIPAO MANING LEIKAI','7085741477',NULL,NULL,'Daboi','2017-08-08 09:08:13','CRT','',NULL),(1253,'SANG 225','y',3,NULL,'IMOCHA','MANTRIPUKHRI ','7005149881',NULL,NULL,'Daboi','2017-08-08 15:08:59','CRT','',NULL),(1254,'SAN 214','y',NULL,NULL,'R.K. ','MANTRIPUKHRI ROUTE 39','9401077293',NULL,NULL,'Dijen','2017-08-09 07:08:35','CRT','',NULL),(1255,'SANG 226','y',3,NULL,'DR. ROBINDRO','THOUBAL NEAR DC OFFICE','9856952868',NULL,NULL,'Daboi','2017-08-09 09:08:07','CRT','',NULL),(1256,'SANG 215','y',3,558,'T. KAMEI','PAUMEI COLONY','9968291575',NULL,NULL,'Daboi','2017-08-09 11:08:57','CRT','',NULL),(1257,'SAN 216','y',NULL,NULL,'N.SOLOMON','PAUMEI COLONY KAIRANG ROAD','8119080723',NULL,NULL,'Dijen','2017-08-10 08:08:50','CRT','',NULL),(1258,'SANG 216','y',3,NULL,'DR. MAO','CHINGMEIRONG MAMANG LEIKAI','9862107798',NULL,NULL,'Daboi','2017-08-10 10:08:05','CRT','',NULL),(1259,'KHU 533','y',NULL,NULL,'Bung Ngangbam','Thangmeiband Meisnam Leikai near Shiksha Academy','+919612170144,+918119924427',NULL,NULL,'omega','2017-08-10 10:08:50','CRT','',NULL),(1260,'SANG 217','y',3,345,'NONGRANG','LAIPHAM KHUNOU MAIBAM LEIRAK','8794933236',NULL,NULL,'Daboi','2017-08-10 14:08:14','CRT','',NULL),(1262,'SAN 217','y',NULL,817,'MD IBOMCHA','MANTRIPUKHRI NEAR MOTHER TERESA HOME','8416003067',NULL,NULL,'Dijen','2017-08-11 08:08:55','CRT','',NULL),(1264,'SANG 218','y',3,NULL,'UNCLE DAHRII','DEWLALAND NEAR MAO CHRUCH','8119095849',NULL,NULL,'Daboi','2017-08-11 10:08:29','CRT','',NULL),(1265,'SANG 219','y',3,NULL,'WAIKHOM DAMUDOR','NINGTHOUBUNG LAI LEIRAK, KHURAI KHONGPAL','8974209318',NULL,NULL,'Daboi','2017-08-11 11:08:26','CRT','',NULL),(1267,'KHU 536','y',3,NULL,'DR JAMES','MANTRIPUKHRI','07980506093',NULL,NULL,'ranjit','2017-08-12 11:08:53','CRT','WALK IN',NULL),(1268,'KHU 534','y',3,638,'WAHENGBAM PAKPA','KONTHA AHALLUP MAYAI LEIKAI','+91 9862049620',NULL,NULL,'ranjit','2017-08-12 12:08:32','CRT','',NULL),(1273,'SANG 221','y',NULL,NULL,'BASANTA ','LAIPHAM KHUNOU NEAR DON BOSCO SCHOOL','9856163941',NULL,NULL,'Dijen','2017-08-14 08:08:02','CRT','',NULL),(1274,'KHU 535','y',3,NULL,'SOIBAM BISHE','SAWOMBUNG THONGKHONG','+918575287497',NULL,NULL,'omega','2017-08-14 15:08:02','CRT','',NULL),(1276,'KHU 539','y',3,NULL,'L BROJEN','LAIRIKYENGBAM LEIKAI','+91 9612519072',NULL,NULL,'ranjit','2017-08-16 15:08:45','CRT','WALK IN',NULL),(1277,'SANG 222','y',NULL,373,'NAMEIRAKPAM TOMBA','SINGJAMEI','',NULL,NULL,'Daboi','2017-08-17 11:08:15','CRT','C/O DA BOI',NULL),(1282,'SANG 227','y',NULL,NULL,'DA NILA ( MILKY WAY )','MANTRIPUKHRI','9862798409',NULL,NULL,'Daboi','2017-08-17 14:08:46','UPD','',NULL),(1286,'KHU 538','y',3,NULL,'KA SAMUNGOU','ANDRO PARKING','+91 9862822905',NULL,NULL,'ranjit','2017-08-18 10:08:41','CRT','',NULL),(1287,'KHU 537','y',3,NULL,'M INAO','SEKTA MAKHA LEIKAI NEAR LAININGTHOU LAI HARAOPHAM','+91 8413051800',NULL,NULL,'ranjit','2017-08-19 09:08:22','CRT','',NULL),(1291,'KHU 540','y',3,NULL,'PRIYO C/O DA LAXMAN','THONGJU WAIKHOM KHONGNANG','7005669314',NULL,NULL,'ranjit','2017-08-21 11:08:23','CRT','C/O DA LAXMAN',NULL),(1293,'SANG 228','y',3,NULL,'RAJU','MORBUNG','7005800068',NULL,NULL,'Daboi','2017-08-22 08:08:26','CRT','',NULL),(1294,'KHU 541','y',3,348,'KA SIRAZ','MANTRIPUKHRI','+918837349092',NULL,NULL,'omega','2017-08-22 11:08:29','CRT','',NULL),(1295,'KHU 542','y',3,NULL,'NL KHONGSAI','KHONGSAI VENG KCC CHURCH','+918731003154',NULL,NULL,'omega','2017-08-22 15:08:18','CRT','',NULL),(1297,'SANG 229','y',3,NULL,'WAKABAM JOHN','LAIPHAM KHUNOU','9612996523',NULL,NULL,'Daboi','2017-08-25 11:08:33','CRT','',NULL),(1299,'SANG 230','y',3,NULL,'L. BASANTA','ANDRO KHUNYAI LEIKAI','8415910265',NULL,NULL,'Daboi','2017-08-25 16:08:34','CRT','',NULL),(1300,'KHU 544','y',3,NULL,'PANGAMBAM MONICA','HEINGANG KANGJEIBUNG LAMPAK','+91 9089634624',NULL,NULL,'ranjit','2017-08-28 10:08:54','CRT','',NULL),(1302,'SANG 231','y',3,NULL,'G. THARAKSANA GM IUCB C/O JAYANANDA','BRAHMAPUR BHEIGYBATI LEIKAI','9856564202',NULL,NULL,'Daboi','2017-08-28 16:08:16','UPD','',NULL),(1303,'SANG231','y',NULL,NULL,'KHELENDRO','AIRPORT ROAD','9856082594',NULL,NULL,'Dijen','2017-08-31 09:08:40','CRT','',NULL),(1304,'KHU 545','y',NULL,NULL,'WAIKHOM IBOMCHA','KONGPAL KHSETRI LEIKAI, POROMPAT','+91 9612985729',NULL,NULL,'ranjit','2017-08-31 11:08:50','UPD','',NULL),(1307,'SANG 232','y',3,NULL,'PH. MAHESH SHARMA','THANGMEIBAND SINAM LEIKAI NEAR NAHALOL LEISHEMBA CLUB','9089734578',NULL,NULL,'Daboi','2017-08-31 11:08:46','CRT','',NULL),(1309,'SANG 233','y',3,NULL,'TINY TOTS UNIQUE SCHOOL','DEWLALAND','8014618112',NULL,NULL,'Daboi','2017-09-04 10:09:40','CRT','',NULL),(1311,'SANG 234','y',3,NULL,'SOMORJIT MISTRY','PANGEI NEPALI BASTI','8732054987',NULL,NULL,'Daboi','2017-10-16 13:10:32','UPD','',NULL),(1312,'KHU 546','y',3,NULL,'IRENGBAM SASHI KUMAR','KWAKWA NAOREM LEIKAI','8794028753',NULL,NULL,'omega','2017-09-04 15:09:56','CRT','',NULL),(1314,'KHU 556','y',3,352,'BHUDHAJIT','MG AVENUE, THANGAL BAZAR','9612519223',NULL,NULL,'omega','2018-03-09 11:03:27','UPD','','14AFIPM9841A1ZL'),(1316,'SANG 235','y',3,NULL,'M. BOUDHAJIT C/O JAYANANDA','CHINGAMAKHA','9862502543',NULL,NULL,'Daboi','2017-09-05 19:09:34','CRT','',NULL),(1318,'KHU 567','y',3,458,'ORIENTAL VISION ENTERPRISES PVT LTD.','SANGAI HONDA AIRPORT ROAD','7085053742',NULL,NULL,'admin','2018-02-28 10:02:18','UPD','',''),(1319,'KHU 555','y',3,NULL,'ROBERTSON','AWANG POTSANGBAM NEAR IRB BATALION','+91 8415912625',NULL,NULL,'ranjit','2017-09-09 15:09:47','CRT','',NULL),(1322,'SANG 236','y',3,459,'L. CHABI','KEIKOL','9862625392',NULL,NULL,'Daboi','2017-09-11 13:09:01','CRT','',NULL),(1328,'SANG 240','y',3,NULL,'CHANDRAKUMAR','ACHANBIGEI','',NULL,NULL,'Daboi','2017-09-11 13:09:41','CRT','',NULL),(1329,'SANG 238','y',3,NULL,'DINESH','HEINGANG','8974781648',NULL,NULL,'Daboi','2017-09-11 13:09:44','CRT','',NULL),(1330,'SANG 237','y',3,256,'NEWTON','HEINGANG','9615502676',NULL,NULL,'Daboi','2017-09-11 13:09:49','CRT','',NULL),(1332,'SANG 239','y',3,NULL,'SALAM JOHN','KHURAI','8787317611',NULL,NULL,'Daboi','2017-09-13 09:09:21','CRT','',NULL),(1337,'SANG 241','y',3,274,'DA SURJIT','THANGMEIBAND NEAR CHEIROU CHING','7005828664',NULL,NULL,'Daboi','2017-09-13 11:09:39','CRT','',NULL),(1339,'KHU 557','y',3,NULL,'AKOIJAM KAKA','LUWANGSANGBAM','+91 ',NULL,NULL,'ranjit','2017-09-13 14:09:49','CRT','',NULL),(1341,'SANG 242','y',3,NULL,'DA BASANTA','PAUMEI COLONY KAIRANG ROAD','8974987978',NULL,NULL,'Daboi','2017-09-14 15:09:39','CRT','',NULL),(1344,'KHU 558','y',3,NULL,'BROJEN CANCHIPUR','CANCHIPUR M.U OPPOSITE','+91 9089695080',NULL,NULL,'ranjit','2017-09-15 16:09:46','CRT','',NULL),(1345,'SANG 244','y',3,NULL,'UNCLE MANG','MANTRIPUKHRI NEAR SOUTH IGAR','9862051379',NULL,NULL,'Daboi','2017-09-20 09:09:23','CRT','',NULL),(1346,'KHU 577','y',4,494,'KIRAN SINAM ','THANGMEIBAND SINAM LEIKAI','8837330306',NULL,NULL,'ranjit','2017-09-21 09:09:52','CRT','',NULL),(1350,'SANG 243','y',NULL,NULL,'SHYATAJIT','NAGAMAPAL','8794992404',NULL,NULL,'Daboi','2017-09-21 13:09:31','CRT','',NULL),(1351,'SANG 245','y',NULL,NULL,'KA THOIBA','DONBOSCO MANING LEIRAK','',NULL,NULL,'Dijen','2017-09-22 16:09:44','CRT','',NULL),(1354,'SANG 248','y',NULL,NULL,'ORIENTAL VISION ENTERPRISES PRIVATE LIMITED','MALOM BAZAR, SANGAI HONDA','9856114035',NULL,NULL,'admin','2017-10-04 16:10:44','UPD','C/O DA JAYANANDA',NULL),(1355,'SANG 249','y',NULL,264,'ANAND 1','NILAKUTHI','7085375774',NULL,NULL,'Dijen','2017-09-25 09:09:28','CRT','',NULL),(1357,'KHU 559','y',3,550,'DINESH SINGJAMEI','SINGJAMEI CHINGA MAKHA','+91 70058161639',NULL,NULL,'ranjit','2017-09-25 10:09:25','CRT','C/O ADMIN',NULL),(1358,'SANG 246','y',3,NULL,'H. HELINA C/O UNCLE JOHN','PAUMEI COLONY','7005272553',NULL,NULL,'Dijen','2017-09-25 14:09:45','CRT','',NULL),(1360,'SANG 247','y',3,347,'JUSTICE SIR T. NANDAKUMAR SINGH','KEISHAMTHONG TOP LEIRAK','9089457035',NULL,NULL,'Daboi','2017-09-30 16:09:45','CRT','',NULL),(1361,'KHU 564','y',3,NULL,'Bharat Yumkhaibam','Tulihal, Landmark: Tulihal, Area Malom','+91 9856290907',NULL,NULL,'admin','2017-11-01 13:11:56','UPD','C/O KUMAR MARKETING',NULL),(1363,'KHU 568','y',3,NULL,'RAJESH NGANGOM','KHURAI AHONGEI LEIRAK NEAR AXIS','+91 8119088639',NULL,NULL,'ranjit','2017-10-02 10:10:17','CRT','',NULL),(1365,'KHU 569','y',3,NULL,'VISHAL SINGH','MANTRIPUKHRI','+91 9774796442',NULL,NULL,'ranjit','2017-10-02 18:10:08','UPD','',NULL),(1366,'SANG 250','y',NULL,NULL,'Y.TOMBA','KOIRENGEI','9089920770',NULL,NULL,'Dijen','2017-10-03 09:10:32','CRT','',NULL),(1369,'KHU 570','y',3,NULL,'AKOIJAM MARCONI','GHARI,AWANG LEIKAI','7005623318/9612400518',NULL,NULL,'omega','2017-10-03 10:10:30','CRT','',NULL),(1370,'KHU 571','y',3,NULL,'KHANGEMBAM SUBADANI','WANGKHEI NINGTHEM PUKHRI,SABI LEIRAK','9856636413',NULL,NULL,'omega','2017-10-03 10:10:17','CRT','',NULL),(1374,'SANG 251','y',3,420,'WAKABAM MANIHAR','HEINGANG MAKHA LEIKAI','8014924790',NULL,NULL,'Daboi','2017-10-03 13:10:54','CRT','',NULL),(1375,'SANG 252','y',3,257,'BIRA SOUND','HEINGANG ','',NULL,NULL,'Daboi','2017-10-03 15:10:47','CRT','',NULL),(1376,'KHU 572','y',3,NULL,'OJA INAOCHA','KWAKEITHEL','+919612081109',NULL,NULL,'omega','2017-10-04 09:10:32','CRT','',NULL),(1377,'KHU 573','y',3,NULL,'L JUGOL','KONGPAL SARJOR LEIKAI','+919774881047',NULL,NULL,'omega','2017-10-04 12:10:38','CRT','',NULL),(1378,'KHU 574','y',3,NULL,'LANGPOKLAKPAM SUNIL','NILAKHUTHI MAKHA LEIKAI,BACKSIDE OF FOOD PARK','+919862501154',NULL,NULL,'omega','2017-10-05 14:10:07','CRT','',NULL),(1380,'KHU 575','y',3,549,'KHAIDEM GEETCHANDRA','THAMEIBAND HIJAM LEIKAI','+919774253160',NULL,NULL,'omega','2017-10-06 13:10:56','CRT','',NULL),(1382,'KHU 576','y',3,NULL,'AHANTHEM NGAMBA','SAWOMBUNG','+919862600131',NULL,NULL,'omega','2017-10-09 09:10:41','CRT','',NULL),(1384,'KHU 578','y',3,341,'SINAM BIHARI','THANGMEIBAND SINAM LEIKAI','9615349123',NULL,NULL,'omega','2017-11-20 12:11:08','UPD','',NULL),(1389,'SANG 257','y',NULL,NULL,'AJAY MISTRY','MANTRIPUKHRI','9862887299',NULL,NULL,'Daboi','2017-10-09 11:10:21','CRT','',NULL),(1398,'KHU 579','y',3,NULL,'THOIBAZZ','KEIBI','',NULL,NULL,'omega','2017-10-09 16:10:57','CRT','',NULL),(1403,'SANG 254','y',3,NULL,'DEEPAK','THAMEIBAND','8794129022',NULL,NULL,'Daboi','2017-10-11 10:10:45','CRT','',NULL),(1404,'SANG 255','y',3,269,'YUMNAM RAJESHOR','CHINGMEIRONG NEAR CLASSIC  GRAND ','9856199319',NULL,NULL,'Daboi','2017-10-11 11:10:19','CRT','',NULL),(1405,'KHU 581','y',3,416,'SOYAM ROMON','KHURAI KONSAM LEIKAI','+918731008203',NULL,NULL,'omega','2017-10-12 15:10:01','UPD','C/O KHONI',NULL),(1406,'KHU 582','y',3,339,'KA MANGLEM','KHURAI LAMLONG','',NULL,NULL,'omega','2017-10-12 14:10:18','CRT','C/O ROMEO',NULL),(1407,'KHU 583','y',3,NULL,'SH KRISHNACHANDRA SHARMA','SOIBAM LEIKAI','+919862339959',NULL,NULL,'omega','2017-10-13 11:10:56','CRT','',NULL),(1408,'KHU 584','y',3,NULL,'KA LOKESHOR','URIPOK','+919862423173',NULL,NULL,'omega','2017-10-13 13:10:32','UPD','',NULL),(1409,'SANG 256','y',3,NULL,'IBOHAL','KEIKHUL','9856105422',NULL,NULL,'Daboi','2017-10-14 15:10:40','CRT','',NULL),(1410,'KHU 586','y',3,NULL,'TELEM BIJEN','WANGKHEI NINGTHEM PUKHRI SABI LEIRAK','+919856430215',NULL,NULL,'omega','2017-10-16 10:10:38','CRT','',NULL),(1411,'KHU 587','y',3,522,'HIROM ROBI','HEINGANG PANTHOIBI LAMPAK','+918794049891',NULL,NULL,'omega','2017-10-16 14:10:04','CRT','',NULL),(1412,'KHU 588','y',3,423,'M DIJEN','KHURAI NANDEIBAM LEIKAI','+919402791697',NULL,NULL,'omega','2017-10-17 11:10:35','CRT','',NULL),(1413,'KHU 589','y',3,NULL,'MUTUM DILIP','KANGHU CHINGJING','+919612456219',NULL,NULL,'omega','2017-10-18 15:10:54','CRT','',NULL),(1415,'KHU 591','y',3,367,'IROM MUHINDRO','AYANGPALI,KHURAI THANGJAM LEIKAI ','',NULL,NULL,'omega','2017-10-19 09:10:45','CRT','',NULL),(1418,'SANG 258','y',3,NULL,'RAM PRABESH','MANTRIPUKHRI','',NULL,NULL,'Dijen','2017-10-20 11:10:03','CRT','',NULL),(1421,'SANG 260','y',NULL,702,'NANAO','AHALLUP LAI HAROUPHAM','+91',NULL,NULL,'Dijen','2017-10-31 09:10:22','UPD','C/O DIJEN',NULL),(1423,'SANG 261','y',NULL,370,'SORJIT','SEKMAIJING','7587889406',NULL,NULL,'Daboi','2017-10-24 12:10:14','CRT','',NULL),(1426,'KHU 592','y',3,NULL,'BRAMHACHARIMAYUM PRETEM KUMAR','KONGMAN MANGJING UNACCO SCHOOL','',NULL,NULL,'omega','2017-10-24 12:10:32','CRT','',NULL),(1431,'KHU 593','y',3,NULL,'IBOYAIMAZ','KWAKEITHEL HEINOU KHONGNEMBI','+919774082339',NULL,NULL,'omega','2017-10-24 16:10:53','CRT','',NULL),(1433,'KHU 594','y',3,519,'BINOD','KEIBI','9612785261',NULL,NULL,'ranjit','2017-12-22 15:12:29','UPD','C/O BIKRAM KEIBI',''),(1436,'SANG 264','y',NULL,NULL,'H.TAGORE SINGH','MAYANG IMPHAL I.B.ROAD','7318691114',NULL,NULL,'Daboi','2017-10-26 12:10:07','CRT','C/O DA ARUN',NULL),(1438,'KHU 595','y',3,466,'TH SARATCHANDRA','KHURAI KONSAM LEIKAI','+917399555839',NULL,NULL,'omega','2017-10-27 13:10:32','CRT','',NULL),(1439,'Online','y',NULL,NULL,'Online','Online','',NULL,NULL,'admin','2017-10-27 17:10:12','CRT','Online Walk In',NULL),(1443,'KHU 597','y',3,679,'MUTUM SANTA(TYRE WORKSHOP)','HEINGANG MAKHA LEIKAI NEAR THONGKHONG','+918014484702',NULL,NULL,'omega','2017-10-28 10:10:42','CRT','',NULL),(1446,'SANG 263','y',NULL,NULL,'W.SANJOY','CHINGMEIRONG MANING LEIKAI','9089437408',NULL,NULL,'Dijen','2017-10-28 11:10:48','CRT','',NULL),(1451,'SANG 265','y',3,NULL,'L.D RAINI','POUMAI COLONY NEAR POUMAI CHURCH','8732085233 / 9436237240',NULL,NULL,'Dijen','2017-10-28 13:10:42','CRT','',NULL),(1455,'SANG 266','y',3,NULL,'N. LAIKUMAR','LAIPHAM KHUNOU','',NULL,NULL,'Daboi','2017-10-30 17:10:15','CRT','',NULL),(1457,'KHU 596','y',3,261,'K CHITARANJAN','KONSAM LEIKAI','+919612382483',NULL,NULL,'omega','2017-10-31 09:10:49','UPD','',NULL),(1458,'LIS-C10001','y',3,149,'Bharat Yumkhaibam ON149','Tulihal, Landmark: Tulihal, Area Malom','9856290907','','24.7568008,93.8860693','admin','2017-11-01 13:11:49','CRT','',NULL),(1461,'KHU 598','y',3,NULL,'T SOMOKANTA','KHURAI KONGPAL CHINANGBAM LEIKAI','',NULL,NULL,'omega','2017-11-02 15:11:50','CRT','C/O T NEPOLEAN',NULL),(1462,'KHU 599','y',3,NULL,'T BIJESHORI','KHURAI KONGPAL CHINANGBAM LEIKAI','',NULL,NULL,'omega','2017-11-02 15:11:22','CRT','C/O T NEPOLEAN',NULL),(1463,'KHU 600','y',3,NULL,'T MEMCHA ','KHURAI KONGPAL CHINANGBAM LEIKAI','',NULL,NULL,'omega','2017-11-02 15:11:55','CRT','C/O T NEPOLEAN',NULL),(1464,'LIS-C10002','y',3,267,'Guni Ahallup ON267','Heingang Road, Landmark: Heingang Road, Area Sangakpham','8974591888','','24.8394179,93.9423249','admin','2017-11-02 15:11:57','CRT','',NULL),(1465,'KHU 601','y',3,NULL,'NGANGOM GHANASHYAM','CHAITHABI LEIRAK MACHIN','7005716892',NULL,NULL,'Rabindrajit','2017-11-03 11:11:55','CRT','',NULL),(1466,'KHU 602','y',3,NULL,'JOSEPH KEISING','TANGKHUL AVENUE , CHINGMEIRONG','9612654324',NULL,NULL,'Rabindrajit','2017-11-03 14:11:40','CRT','',NULL),(1467,'KHU 603','y',3,NULL,'L RAMANANDA','MATAI LAI HARAOPHAM MANAK','9856113325',NULL,NULL,'Rabindrajit','2017-11-03 14:11:13','CRT','',NULL),(1469,'SANG 267','y',3,613,'LOYUMBA','NGARI GALLI THANGAL BAZAR','8787587916',NULL,NULL,'Daboi','2017-11-03 16:11:38','CRT','',NULL),(1470,'KHU605','y',3,NULL,'KH ROMI','HEINGANG PANTHOIBI LAMPAK','+918729813069',NULL,NULL,'Rabindrajit','2017-11-04 09:11:47','CRT','',NULL),(1471,'KHU 606','y',3,NULL,'N TARUBI','KHURAI THAROIJAM LEIRAK','',NULL,NULL,'Rabindrajit','2017-11-04 11:11:25','CRT','',NULL),(1472,'SANG 268','y',3,NULL,'YUMNAM ACHOUBA','HEINGANG PANTHOIBI LEIKAI','8014462095',NULL,NULL,'Daboi','2017-11-04 13:11:59','CRT','',NULL),(1474,'KHU 604','y',3,NULL,'SALAM KITABALA','SALAN THONG KHURAI','+918974941299',NULL,NULL,'omega','2017-11-04 17:11:13','CRT','',NULL),(1476,'KHU 607','y',3,NULL,'BIJEN ','KEIBI HEIKAK MAPAL','9862898610',NULL,NULL,'Rabindrajit','2017-11-06 11:11:40','UPD','',NULL),(1477,'KHU 608','y',3,291,'THINGUJAM TARUN KUMAR','SINGJAMEI MAKHA LEIKAI','+918794028753',NULL,NULL,'omega','2017-11-07 10:11:29','CRT','',NULL),(1478,'KHU 609','y',3,292,'TAOREM KAMDEBO','CHANGANGEI UCHEKON','+918118932746',NULL,NULL,'omega','2017-11-07 10:11:24','CRT','',NULL),(1479,'KHU 610','y',3,293,'T KUNJABIHARI','CHANGANGEI UCHEKON','9856356025',NULL,NULL,'omega','2017-11-07 15:11:03','CRT','',NULL),(1480,'SANG 269','y',3,299,'K. MEGACHANRA','AHALLUP','7005922923',NULL,NULL,'Daboi','2017-11-09 09:11:30','CRT','',NULL),(1481,'LIS-C10003','y',3,301,'sagolshem yaima  ON301','lilasing khongnang makhong , Landmark: lilasing khongnang makhong , Area thangmeibam ','8787899956','sagolshem@gmail.com','0,0','admin','2017-11-09 14:11:53','CRT','',NULL),(1483,'SANG 270','y',3,529,'KUMORJIT SBI C/O JOY L.I STREEL ','SINGJAMEI THOKCHOM LEIKAI','9862422346',NULL,NULL,'Daboi','2017-11-11 16:11:33','CRT','',NULL),(1488,'KHU 611','y',3,409,'DR SATENDRA','THOIDINGJAM LEIRAK','+919436022403',NULL,NULL,'omega','2017-11-13 09:11:00','CRT','',NULL),(1489,'SANG 272','y',NULL,451,'LIKMABAM MANIHAR C/O KA HEMBA','HEINGANG MAYAI LEIKAI','',NULL,NULL,'Dijen','2017-11-13 11:11:01','CRT','',NULL),(1490,'KHU 612','y',3,336,'OKRAM MANAO','CHINGAKHAM LAMPOK THANGMEIBAM NEAR COMMUNITY HALL','+917005298784',NULL,NULL,'omega','2017-11-14 11:11:22','CRT','',NULL),(1491,'LIS-C10004','y',3,286,'Shantirani ON286','pukhri achouba, Landmark: pukhri achouba, Area sana keithel','8119824331','','24.8206142,93.9336975','admin','2017-11-14 11:11:50','CRT','',NULL),(1492,'LIS-C10005','y',3,32,'Khaidem Kunjo ON32','Hijam Leikai, Landmark: Hijam Leikai, Area ','8794213281','','0,0','omega','2017-11-14 16:11:05','CRT','',NULL),(1493,'SANG 273','y',NULL,387,'KA KRISHNA','SEKMAI','9856944743',NULL,NULL,'Dijen','2017-11-15 11:11:11','CRT','',NULL),(1494,'LIS-C10006','y',NULL,232,'Naorem Ibomcha ON232','Awang leikai, Landmark: Awang leikai, Area Heingang','8014023792','','24.8579526,93.9373645','admin','2017-11-15 14:11:30','CRT','',NULL),(1495,'LIS-C10007','y',3,330,'Koijam Manibushan ON330','Meisnam Leikai, Landmark: Meisnam Leikai, Area Thangmeiband','7005615250','','0,0','omega','2017-11-15 14:11:03','CRT','',NULL),(1496,'LIS-C10008','y',NULL,101,'Akoijam Marconi ON101','Ghari awang leikai, Landmark: Ghari awang leikai, Area ','9612400518','','24.775372,93.9217133','admin','2017-11-15 14:11:51','CRT','',NULL),(1497,'LIS-C10009','y',NULL,173,'Irom Mohendro ON173','Thangjam leikai, Landmark: Thangjam leikai, Area ','8414814847','','24.8196338,93.9617836','admin','2017-11-16 11:11:04','CRT','',NULL),(1498,'SANG 274','y',3,338,'KANGJAM KIMSON SINGH','HEINGANG THONGKHONG','9089919526',NULL,NULL,'admin','2017-11-16 16:11:21','CRT','',NULL),(1499,'KHU 613','y',3,384,'DR M AKEN SINGH','KHUNDTAKPAM AWANG LEIKAI NEAR YOGA & NATURE CARE','9862125442',NULL,NULL,'omega','2017-11-20 13:11:29','CRT','',NULL),(1504,'SANG 277','y',3,351,'AYEKPAM HEROJIT','HEINGANG','',NULL,NULL,'Daboi','2017-11-20 14:11:24','CRT','',NULL),(1505,'SANG 271','y',3,350,'LIKMABAM DINIT C/O HEMBA EK','HEINGANG MAYAI LEIKAI','9615029325',NULL,NULL,'Daboi','2017-11-20 16:11:47','UPD','',NULL),(1509,'SANG 275','y',3,353,'ROCKO','POUMEI COLONY','8413052286',NULL,NULL,'Daboi','2017-11-20 18:11:13','CRT','',NULL),(1510,'KHU 614','y',3,368,'MAIBAM SOMORJIT SINGH','HEIRANGOITHONG MAIBAM LEIKAI','7423848619',NULL,NULL,'ranjit','2017-12-14 12:12:55','UPD','',NULL),(1511,'KHU 615','y',3,369,'MAYANGLAMBAM VICTORIA DEVI','KHUNDRAKPAM AWANG LEIKAI','9862125442',NULL,NULL,'admin','2018-02-23 17:02:26','UPD','',''),(1512,'SANG 280','y',3,371,'K. DEVCHANDRA','LAIPHAM KHUNOU MANING LEIKAI','9089267452',NULL,NULL,'Daboi','2017-11-25 11:11:52','CRT','',NULL),(1513,'SANG 281','y',3,378,'KHUNAIJAM BANGKA','HEINGANG','7005836991',NULL,NULL,'Daboi','2017-11-25 13:11:16','CRT','',NULL),(1514,'LIS-C10010','y',3,76,'Sinam Kiran ON76','Sinam Leikai, Landmark: Sinam Leikai, Area Thangmeiband','8837330306','','24.8260749,93.9321934','omega','2017-11-25 15:11:57','CRT','',NULL),(1515,'SANG 276','y',NULL,390,'DA DINESH','SINGJAMEI CHINGAMATHAK NAMEIRAKPAM LEIKAI','9089463621',NULL,NULL,'Dijen','2017-11-26 09:11:11','CRT','',NULL),(1519,'KHU 616','y',3,389,'Mr SANA','KYAMGEI MANING LEIKAI','',NULL,NULL,'omega','2017-11-26 11:11:30','CRT','',NULL),(1522,'KHU 617','y',3,392,'KA YAIMA','KOIRENGEI CMC HOSPITAL','8787899956',NULL,NULL,'omega','2017-11-27 10:11:39','CRT','',NULL),(1524,'KHU 618','y',3,395,'KA SINGAJIT BISHENPUR','BISHENPUR','',NULL,NULL,'omega','2017-12-29 11:12:39','UPD','',''),(1525,'KHU 619','y',3,397,'OINAM NINGTHEM ','PANTHOI LAMPAK HEINGANG','7058788455',NULL,NULL,'omega','2017-11-27 14:11:48','CRT','',NULL),(1526,'SANG 278','y',NULL,405,'ADIM KAMEI','PANTILONG','9856161594',NULL,NULL,'Daboi','2017-11-27 15:11:03','CRT','',NULL),(1527,'KHU 620','y',3,408,'PRIYO','LAMLAI','9615360046',NULL,NULL,'omega','2017-11-28 10:11:10','CRT','',NULL),(1529,'KHU 621','y',3,410,'MOHON','FISHERY GATE','8794795902',NULL,NULL,'omega','2017-11-28 11:11:55','UPD','',NULL),(1530,'KHU 622','y',3,407,'M/S ROAN AUTOMOBILES & POWER SOLUTIONS','SINGJAMEI MAIN ROAD, THOKCHOM LEIKAI.','',NULL,NULL,'ranjit','2017-11-28 13:11:00','CRT','',NULL),(1531,'khu 623','y',3,411,'DR BHUGESH','NONGMADA','',NULL,NULL,'ranjit','2017-11-30 09:11:56','CRT','C/O TAMO OKENJIT',NULL),(1532,'khu 624','y',3,412,'A SUNIL','KAIRANG MANING LEIKAI, POPULAR UNION CLUB.','8787895492',NULL,NULL,'ranjit','2017-11-30 09:11:17','CRT','C/O MARKETING KUMAR',NULL),(1534,'KHU 625','y',3,413,'PUKHRAMBAM TOMBA ','SANGAIPROU MAMANG LEIKAI,ST MARK SCHOOL','9089964117',NULL,NULL,'omega','2017-11-30 15:11:26','UPD','C/O MARKETING KUMAR',NULL),(1535,'KHU 626','y',3,590,'MEISNAM KHAMBA','KHURAI KONSAM LEIKAI, NEAR POPULAR SCHOOL','8974706205',NULL,NULL,'omega','2017-11-30 14:11:02','CRT','',NULL),(1536,'SANG 282','y',3,415,'LAIPHARAKPAM SHYAM SIINGH','AHALLUP AWANG LEIKAI','9856235154',NULL,NULL,'Dijen','2017-12-01 11:12:30','CRT','',NULL),(1538,'KHU 627','y',3,414,'LAITONJAM SHANTIKUMAR','HAOTON','7085170013',NULL,NULL,'omega','2017-12-01 11:12:58','CRT','',NULL),(1539,'khu 628','y',3,NULL,'Rejina','Kheiyong','7085054101',NULL,NULL,'ranjit','2017-12-01 13:12:59','CRT','',NULL),(1540,'KHU 629','y',3,419,'KAKA DAMU','LAMLONG','9856673084',NULL,NULL,'ranjit','2017-12-02 12:12:10','CRT','',NULL),(1542,'KHU 630','y',3,422,'KONSAM RAJESH','KHURAI KONSAM LEIKAI,NEAR COMMUNITY HALL.','8415829310',NULL,NULL,'omega','2017-12-04 10:12:02','CRT','',NULL),(1543,'SANG 283','y',3,424,'MOIRANGTHEM MANIHAR C/O HEMBA EK','LUWANGSANGBAM','',NULL,NULL,'Daboi','2017-12-04 12:12:23','CRT','',NULL),(1550,'KHU 631','y',3,435,'KONJENGBAM JITEN','KANGJABI LEIRAK MEINAM LEIKAI','8415826457',NULL,NULL,'ranjit','2017-12-06 14:12:26','UPD','',NULL),(1551,'KHU 632','y',3,429,'ADVOCATE KHANGEMBAM BRAJIT','WANGKHEI NINGTHEM PUKHRI MAPAL ','8259008543',NULL,NULL,'ranjit','2017-12-06 11:12:23','CRT','C/O MARKETING KUMAR',NULL),(1554,'KHU 633','y',3,461,'K HOMEN SINGH','KHURAI KONGPAL SAJOR LEIKAI.','9856834312',NULL,NULL,'omega','2017-12-06 11:12:38','CRT','',NULL),(1555,'KHU 634','y',3,434,'K AJOY SINGH C/O K HOMEN SINGH','KHURAI KONGPAL SAJOR KEIKAI','9612351751',NULL,NULL,'omega','2017-12-06 11:12:51','CRT','',NULL),(1556,'SANG 279','y',NULL,438,'AUNTY PALMEI','KOIRENGEI  KING SCHOOL OPP MANIPUR PUBLIC SCHOOL ','8132819587',NULL,NULL,'Dijen','2017-12-07 10:12:54','CRT','C/O DIJEN',NULL),(1557,'SANG 284','y',3,NULL,'MAJOR M. ROMESH','KAKWA PHEIJALEITONG, BOROIMAKHONG LEIRAK','8258945653 / 9718087103',NULL,NULL,'Daboi','2017-12-07 13:12:13','CRT','',NULL),(1558,'KHU 635','y',3,722,'SIR HEROJIT','NINGTHOUBUNG LEIKAI','9436038404',NULL,NULL,'omega','2017-12-07 14:12:02','CRT','',NULL),(1559,'SANG 285','y',NULL,442,'RAJ KHAN','KAIRANG MAYAI LEIKAI','8575480772',NULL,NULL,'Daboi','2017-12-07 15:12:02','CRT','',NULL),(1560,'LIS-C10011','y',3,439,'Jina ON439','Colony, Landmark: Colony, Area Kairang road','9089500897','','40.7324319,-73.82480777777776','admin','2017-12-07 16:12:00','CRT','',NULL),(1561,'LIS-C10012','y',3,331,'Koijam Manibushan ON331','Meisnam Leikai, Landmark: Meisnam Leikai, Area Thangmeiband','7005615250','','24.823288,93.9392376','admin','2017-12-07 16:12:32','CRT','',NULL),(1562,'KHU 636','y',3,452,'ANGOMJAMBAM GOROBA','SAGOLBAND MOIRANG LEIRAK.','',NULL,NULL,'ranjit','2017-12-08 11:12:03','CRT','',NULL),(1563,'KHU 637','y',3,453,'ARUBAM ICHAO','NAOREMTHONG KHULEM LEIKAI.','7085520781',NULL,NULL,'ranjit','2017-12-08 12:12:53','CRT','',NULL),(1564,'SANG 286','y',3,NULL,'K. JOY','KAIRANG','9862562635 / 8837095852',NULL,NULL,'Daboi','2017-12-08 13:12:17','CRT','',NULL),(1565,'SANG 287','y',NULL,462,'YAIKHOM SOMORJIT','NILAKUTHI','7055469146',NULL,NULL,'Dijen','2018-01-03 11:01:48','UPD','C/O DA BOI',''),(1566,'KHU 639','y',3,784,'YAMBEM TOMCHA SINGH','WAIRI MAYAI LEIKAI, NEAR COMMUNITY HALL ','9612930715',NULL,NULL,'ranjit','2017-12-13 09:12:43','CRT','',NULL),(1567,'KHU 640','y',3,473,'WAHENGBAM CHANDABABU','CANCHIPUR THINGJU PART 2, OPP S.I.BOARDING','9612102462',NULL,NULL,'ranjit','2017-12-14 09:12:55','CRT','',NULL),(1568,'SANG 288','y',NULL,469,'THINGOM ROMONI SINGH','LAIPHAM KHUNOU MAIBAM LEIRAK','9856149578',NULL,NULL,'Dijen','2017-12-14 10:12:29','CRT','',NULL),(1569,'KHU 641','y',3,474,'THOUDAM JITEN SINGH','CHINGAREL TEJPUR','9089253039',NULL,NULL,'ranjit','2017-12-14 10:12:33','CRT','C/O BIKRAM',NULL),(1570,'KHU 642','y',3,471,'CHINGAKHAM KENDRA SINGH','WANGKHEI ANGOM LEIKAI, NEAR ANDRO PARKING','7085562542',NULL,NULL,'ranjit','2017-12-14 17:12:14','UPD','C/O KUMAR',NULL),(1571,'LIS-C10013','y',3,15,'Nongmaithem Ibohanbi ON15','Hijam Dewan, Landmark: Hijam Dewan, Area ','9615158342','','0,0','admin','2017-12-15 08:12:00','CRT','',NULL),(1572,'KHU 643','y',3,478,'SOUGAIJAM ALEX','YAISKUL MOIRANGKHOM SOUGAIJAM LEIKAI, NEAR SOUGAIJAM LAMPAK','7005423588',NULL,NULL,'ranjit','2017-12-15 09:12:56','CRT','',NULL),(1573,'SANG 289','y',NULL,535,'THANGJAM NORENDRO','KOIRENGEI MAYAI LEIKAI','7005065901',NULL,NULL,'Daboi','2017-12-28 14:12:00','UPD','',''),(1574,'KHU 644','y',3,483,'NG RAMHARI','KANGLA SANGOMSANG','8974401836',NULL,NULL,'ranjit','2017-12-15 14:12:44','CRT','',NULL),(1575,'KHU 645','y',3,484,'HEMATA(LECTURER)','EMOINU LEIRAK, SANGAKPHAM EASTERN MOTOR.','8575345995',NULL,NULL,'ranjit','2017-12-16 09:12:46','CRT','C/O KUMAR MARKETING',NULL),(1576,'KHU 646','y',3,485,'WARIBAM LALMANI','SALANTHONG','9402882713',NULL,NULL,'ranjit','2017-12-16 11:12:00','CRT','',NULL),(1577,'SANG 290','y',NULL,488,'HIJAM SOMORJIT','YAISKUL POLICE LANE','+91',NULL,NULL,'Daboi','2017-12-16 16:12:49','CRT','',NULL),(1582,'KHU 651','y',3,493,'LOKENDRO SINGH','KHURAI SAJOR LEIKAI','',NULL,NULL,'ranjit','2017-12-18 11:12:07','CRT','',NULL),(1583,'LIS-C10014','y',3,229,'Thoi Meisnam ON229','Lamkhai, Landmark: Lamkhai, Area Khabam','8837255291','','24.8772093,93.9222899','admin','2018-02-24 09:02:37','UPD','',''),(1584,'KHU 652','y',3,498,'BABU CHINGAKHAM','KHABAM CHUMBREITHONG MANTRIPUKHRI.','9856615281',NULL,NULL,'ranjit','2017-12-19 09:12:48','CRT','',NULL),(1585,'KHU 653','y',3,501,'NINGOMBAM SUNIL','CHANGAMBAM LEIKAI AYANGPALI OPP DOCTOR RATAN','7005770315',NULL,NULL,'ranjit','2017-12-19 13:12:00','CRT','',NULL),(1586,'KHU 654','y',3,506,'TAKHELLAMBAM TOMBISANA DEVI','SAWOMBUNG, NEAR BIRAMANGOL COLLEGE','9856203398',NULL,NULL,'ranjit','2017-12-19 16:12:12','CRT','',NULL),(1587,'KHU 655','y',3,511,'JIBAN','KAIRANG ROAD PAOMEI COLONY','7085275396',NULL,NULL,'ranjit','2017-12-20 12:12:44','CRT','',NULL),(1588,'SANG 291','y',3,517,'Dr. SOMENDRO','MAHABALI','',NULL,NULL,'Daboi','2017-12-20 16:12:14','CRT','',NULL),(1589,'KHU 656','y',3,512,'N SUMATI','KHURAI KONSAM LEIKAI','',NULL,NULL,'ranjit','2017-12-21 10:12:50','CRT','C/O KHONI',NULL),(1590,'KHU 657','y',3,513,'WAHENGBAM KIRAN ','KONTHA AHALLUP MAKHA LEIKAI NEAR ST. THOMAS SCHOOL','',NULL,NULL,'ranjit','2017-12-21 10:12:35','CRT','',NULL),(1593,'KHU 658','y',3,514,'DEERAJ SANGLAKPAM','LAIRENHANJABA LEIKAI NAOTHIKHONG THANGMEIBAND','9436039692',NULL,NULL,'omega','2017-12-21 12:12:53','CRT','',NULL),(1596,'KHU 659','y',3,523,'CH PREMJIT','KAIRANG, POPULAR CLUB MANING LEIRAK','7005091601',NULL,NULL,'admin','2017-12-24 12:12:19','UPD','C/O KUMAR MARKETING',''),(1597,'LIS-C10015','y',3,450,'Ch Premjit ON450','Making leikai, Landmark: Making leikai, Area Kairang','8794212330','','24.8445247,93.9526125','admin','2017-12-24 12:12:09','CRT','',NULL),(1598,'SANG 292','y',NULL,524,'DOLEN','LUWANGSANGBAM HOUTABI ','8730881685',NULL,NULL,'Dijen','2017-12-25 08:12:46','CRT','',''),(1599,'KHU 660','y',3,546,'K KIMSON','HEINGANG MAKHA LEIKAI','8575764382',NULL,NULL,'ranjit','2017-12-25 10:12:02','CRT','C/O DA ARUN',''),(1600,'LIS-C10016','y',3,287,'Deeraj Sanglakpam ON287','Naothikhong Lairenhanjaba, Landmark: Naothikhong Lairenhanjaba, Area thangmeiband','9436039692','','24.8269059,93.933956','omega','2017-12-25 12:12:06','CRT','',NULL),(1601,'SANG 293','y',3,525,'KHAIDEM PATE','KEIRANG MANING LEIKAI','7085937545',NULL,NULL,'Dijen','2017-12-25 13:12:15','CRT','',''),(1602,'LIS-C10017','y',3,526,'Khangembam Brajit ON526','Sabi leirak , Landmark: Sabi leirak , Area Wangkhei Ningthem pukhri','9612351693','','0,0','omega','2017-12-26 12:12:05','CRT','',NULL),(1603,'LIS-C10018','y',3,507,'Pebam Manigun  ON507','Lamdong leikai, Landmark: Lamdong leikai, Area Kwakeithel','8131948267','','24.7811321,93.918488','admin','2017-12-26 12:12:20','CRT','',NULL),(1604,'KHU 661','y',3,NULL,'N KUMAR','CHANA LAMLAI','8974544495',NULL,NULL,'ranjit','2017-12-26 14:12:06','CRT','',''),(1605,'LIS-C10019','y',3,510,'RM School ON510','Heinou khongnembi, Landmark: Heinou khongnembi, Area Kwakeithel','9077806752','','24.7865162,93.9204393','omega','2017-12-27 11:12:41','CRT','',NULL),(1606,'LIS-C10020','y',3,129,'Nongmaithem Ibohanbi ON129','Hijam Dewan Leikai, Landmark: Hijam Dewan Leikai, Area Thangmeiband','9615158342','','24.8167727,93.9321105','omega','2017-12-27 11:12:38','CRT','',NULL),(1607,'KHU 662','y',3,531,'MR PREMI','WANGKHEI NEAR NINGTEM PUKHRI MAPAL','8132846824',NULL,NULL,'ranjit','2017-12-27 13:12:35','CRT','C/O DA NEPOLEAN',''),(1608,'SANG 294','y',NULL,532,'LAIPHRAKPAM POLAY','HEINGANG BOYCHIMI SCHOOL','9089920770',NULL,NULL,'Daboi','2017-12-27 14:12:28','CRT','',''),(1609,'LIS-C10021','y',3,533,'Manglen Ningombam ON533','Poumai Colony, Landmark: Poumai Colony, Area Heingang Road','9856862667','','0,0','omega','2017-12-28 09:12:58','CRT','',NULL),(1612,'SANG 295','y',3,536,'SANAJAOBA (KAIRANG)','KAIRANG MANING LEIKAI','9856146911',NULL,NULL,'Daboi','2017-12-28 11:12:11','CRT','',''),(1613,'KHU 663','y',3,537,'LOURIYAM BISUMBAR','NONGMADA LAMLAI','8787396147',NULL,NULL,'ranjit','2017-12-28 15:12:52','CRT','',''),(1614,'KHU 664','y',3,538,'NAOREM AKANTO','KEISHAMPAT LEIMAJAM LEIKAI','9862577043',NULL,NULL,'ranjit','2017-12-28 17:12:46','CRT','C/O KUMAR MARKETING',''),(1615,'LIS-C10022','y',NULL,380,'Khuraijam Ramu ON380','Thokchom Leirak, Landmark: Thokchom Leirak, Area Heingang','8014326302','','24.8603887,93.9409332','admin','2017-12-29 20:12:25','CRT','',NULL),(1616,'SANG 297','y',3,544,'THOKCHOM LUKIN','HEINGANG MAYAI LEIKAI','',NULL,NULL,'Daboi','2017-12-30 12:12:26','CRT','',''),(1617,'LIS-C10023','y',3,543,'Sasibala Longjam  ON543','Mamang leikai, Landmark: Mamang leikai, Area Sangaiprou','8787566042','','0,0','omega','2017-12-30 13:12:35','CRT','',NULL),(1618,'KHU 665','y',3,547,'NONGTHOMBAM PESHENDRO','THOUDA BHABOK SEGA ROAD, NEAR HUEYEN LANPAO.','9436891796',NULL,NULL,'ranjit','2018-01-02 15:01:20','CRT','',''),(1619,'KHU 666','y',3,552,'MAYANGBAM TOMBA','YOURBUNG NEAR LP SCHOOL ','9612810979',NULL,NULL,'ranjit','2018-01-04 09:01:34','CRT','',''),(1620,'KHU 667','y',3,557,'YUMNAM IBOTOMBI','SAGOLBAND NEPRA MENJOR, MAMANG LEIKAI','9862271795',NULL,NULL,'ranjit','2018-01-04 15:01:40','CRT','C/O KUMAR MARKETING',''),(1621,'KHU 668','y',3,559,'ASHANGBAM SHYAMCHAND','AHALLUP MAYAI LEIKAI','8974221433',NULL,NULL,'ranjit','2018-01-05 10:01:19','CRT','C/O KUMAR MARKETING',''),(1623,'KHU 669','y',3,NULL,'HIJAM RAIKUMAR','KONSAM LEIKAI','',NULL,NULL,'ranjit','2018-01-05 11:01:53','CRT','C/O KHONI',''),(1624,'SANG 298','y',3,562,'KH. TOMANJAO','KURKUL MAKHA LEIKAI','9612423903',NULL,NULL,'Daboi','2018-01-05 14:01:56','CRT','',''),(1626,'KHU 670','y',3,565,'NGANGOM DHANESHWOR','CHAITHABI LEIRAK MACHIN','',NULL,NULL,'ranjit','2018-01-05 18:01:53','UPD','',''),(1627,'KHU 671','y',3,NULL,'H CHITRANJAN SHARMA','KHURAI AHONGEI LEIKAI','8259063212',NULL,NULL,'ranjit','2018-01-05 16:01:15','CRT','',''),(1628,'SANG 299','y',3,564,'O. KHERAJIT SINGH C/O KA DIJU','SOIBAM LEIKAI NEAR CITIZEN CLUB','8974725445',NULL,NULL,'Daboi','2018-01-05 16:01:16','CRT','',''),(1629,'KHU 672','y',3,566,'KSH CHANDRA','CHANA PUKHRI CHOUBA MAPAL','8731867568',NULL,NULL,'ranjit','2018-01-05 17:01:07','CRT','',''),(1630,'KHU 673','y',3,584,'LAIMAYUM BAKIM ','KHURAI KONSAM LEIKAI','',NULL,NULL,'ranjit','2018-01-05 17:01:48','CRT','C/O ADMIN',''),(1631,'LIS-C10024','y',3,563,'L Nilakumar ON563','Kangabam leikai, Landmark: Kangabam leikai, Area Keisampat','8732009721','','0,0','ranjit','2018-01-06 09:01:48','CRT','',NULL),(1632,'KHU 674','y',3,568,'THIYAM MADHUMANGOL','TOP KHEWA KHURAI','',NULL,NULL,'ranjit','2018-01-06 09:01:34','CRT','',''),(1633,'KHU 675','y',3,567,'ALEX MOIRANGTHEM','SAGOLBAND SALAM LEIKAI, NEAR MILLENIUM SCHOOL','9774788936',NULL,NULL,'ranjit','2018-01-06 10:01:15','CRT','C/O KUMAR MARKETING',''),(1634,'KHU 676','y',3,569,'SOYAM SANAHANBA','KHURAI','7005317004',NULL,NULL,'melody','2018-01-06 12:01:50','CRT','C/O DA KHONI',''),(1635,'SANG 300','y',3,570,'DR. N INAOBA SINGH','LAIRIKYENGBAM LEIKAI, SALAN LEIRAK','9436035169',NULL,NULL,'Daboi','2018-01-06 15:01:30','CRT','',''),(1637,'KHU 677','y',3,572,'DANA','FCI LEIRAK MACHIN, SANGAIPROU','',NULL,NULL,'ranjit','2018-01-06 17:01:55','CRT','C/O KUMAR MARKETING',''),(1640,'KHU 678','y',3,573,'NAOREM KUMARJIT','THAWAN THABA LEIKAI','9856163273',NULL,NULL,'ranjit','2018-01-08 13:01:53','CRT','',''),(1641,'SANG 301','y',3,575,'SURENDRO ','KAIRANG MANING LEIKAI','8118992197',NULL,NULL,'Daboi','2018-01-08 14:01:17','CRT','',''),(1642,'KHU 679','y',3,577,'WAREPPAM SHANTIKUMAR','KHURAI KONSAM LEIKAI','9774696334',NULL,NULL,'ranjit','2018-01-09 09:01:39','CRT','',''),(1643,'SANG 302','y',3,595,'TOTO ','CHINGMEIRONG MANING LEIKAI','7085654994',NULL,NULL,'Dijen','2018-01-09 10:01:18','CRT','',''),(1644,'KHU 680','y',3,579,'MADHUMANGOL','NINGTHOUBUNG KHURAI','9862285421',NULL,NULL,'ranjit','2018-01-09 13:01:46','CRT','',''),(1645,'LIS-C10025','y',3,581,'Sunil ON581','Near ST Thomas school, Landmark: Near ST Thomas school, Area Heingang road','8414070881','','0,0','ranjit','2018-01-09 17:01:22','CRT','',NULL),(1646,'LIS-C10026','y',3,582,'Ningthem oinam  ON582','Panthoibi lampak, Landmark: Panthoibi lampak, Area Heingang','8575274198','','0,0','ranjit','2018-01-09 17:01:13','CRT','',NULL),(1648,'KHU 681','y',3,605,'PAONAM DHRUBA','SAJOR LEIKAI PAONAM LEIRAK','7085989500',NULL,NULL,'ranjit','2018-01-10 10:01:27','CRT','C/O AMAR',''),(1649,'KHU 682','y',3,583,'THANGKAM LUPHENG','SAIKUL NUNGKA GAS GODOWN','9402877103',NULL,NULL,'ranjit','2018-01-10 11:01:58','CRT','C/O ADMIN',''),(1650,'KHU 683','y',3,589,'DR K NILACHANDRA SINGH','KEISHAMPAT SEGA, KHWAIRAKPAM LEIKAI NEAR PYDC','9436025217',NULL,NULL,'ranjit','2018-01-12 13:01:30','UPD','C/O ADMIN',''),(1651,'SANG 303','y',3,586,'NILE','POUMEI COLONY','8413891682',NULL,NULL,'Daboi','2018-01-10 17:01:30','CRT','',''),(1652,'SANG 304','y',3,803,'MUTUM DINESH','HEINGANG MAKHA LEIKAI','9856432201',NULL,NULL,'Daboi','2018-01-10 17:01:45','CRT','',''),(1653,'SANG 305','y',3,592,'OPEN TAKELMAYUM','KEIRANG MANING LEIKAI','9856143346',NULL,NULL,'Dijen','2018-01-11 10:01:49','UPD','',''),(1657,'KHU 684','y',3,593,'RK POLINDRO','CANCHIPUR MU GATE OPPOSITE','9436987761',NULL,NULL,'ranjit','2018-01-11 12:01:02','CRT','C/O AMAR',''),(1658,'KHU 685','y',3,591,'WAIKHOM RAJESH','KHABAM LAMKHAI, BAZAR BOARD','',NULL,NULL,'ranjit','2018-01-11 12:01:57','CRT','',''),(1659,'SANG 306','y',3,599,'KONSAM KRISHNA','AHALLUP MAKHA LEIKAI','9862296797',NULL,NULL,'Daboi','2018-01-12 09:01:24','CRT','',''),(1664,'KHU 686','y',3,594,'DR RAJEN','POUMAI COLONY KAIRANG ROAD','9436035169',NULL,NULL,'ranjit','2018-01-12 10:01:39','CRT','',''),(1665,'SANG 307','y',3,596,'L. CHITRASEN','LAIPHAM KHUNOU','7085181586',NULL,NULL,'Daboi','2018-01-12 13:01:50','CRT','',''),(1666,'KHU 689','y',3,600,'N MANGCHA','KHONGSAI VENG LAIPHAM KHUNOU 2ND IRB GATE','9436838088',NULL,NULL,'ranjit','2018-01-12 15:01:42','CRT','',''),(1669,'KHU 690','y',3,602,'INAOCHA SANGAKPHAM','SANGAKPHAM, EMOINU LEIRAK NEAR MARUTI GARAGE','9612394885',NULL,NULL,'ranjit','2018-01-13 10:01:02','UPD','',''),(1670,'KHU 691','y',3,604,'KHAIDEM GUNSANA SINGH',' KHURAI CHINGANGBAM LEIKAI NEAR YANGOININGTHOU','9485215401',NULL,NULL,'ranjit','2018-01-13 12:01:28','CRT','',''),(1671,'KHU 692','y',3,737,'SANA MD','KHABISOI NEAR OIL PUMP','9856935668',NULL,NULL,'ranjit','2018-01-15 09:01:48','CRT','',''),(1672,'SANG 309','y',3,NULL,'DA BASANTA (SBI)','LUWANGSANGBAM','7005868386',NULL,NULL,'Daboi','2018-01-15 10:01:02','CRT','',''),(1673,'SANG 310','y',3,NULL,'JOJIT','AHALLUP','',NULL,NULL,'Daboi','2018-01-15 12:01:33','CRT','',''),(1674,'KHU 693','y',3,607,'UTTAM (KONGBA)','SEKMAI BAZAR','7085260745',NULL,NULL,'ranjit','2018-01-15 18:01:43','CRT','C/O KUMAR MARKETING',''),(1675,'SANG 311','y',NULL,608,'ADIM','NEW CHECKON NAMTHANGPUNG','9999596372',NULL,NULL,'Dijen','2018-01-16 12:01:15','CRT','',''),(1676,'KHU 694','y',3,609,'LOITONGJAM  SHITALJIT','DIVINE BOARDING, LUWANGSANGBAM BSF GATE','8974329022',NULL,NULL,'ranjit','2018-01-16 14:01:53','CRT','C/O KUMAR MARKETING',''),(1677,'KHU 695','y',3,610,'ASHNI NEPRAM','SAGOLBAND MOIRANG LEIRAK, KILLING FIELD','8837001627',NULL,NULL,'ranjit','2018-01-17 12:01:49','CRT','C/O KUMAR MARKETING',''),(1678,'KHU 696','y',3,614,'CHONGTHAM RAJEN','KHURAI ANGOM LEIKAI','9612731176',NULL,NULL,'ranjit','2018-01-20 09:01:14','CRT','',''),(1680,'KHU 697','y',3,618,'ASHEM JAYENTA','KHURAI SAJOR CHAITHABI LEIRAK','8014506289',NULL,NULL,'ranjit','2018-01-20 11:01:02','CRT','C/O MAMMA GOURO',''),(1681,'KHU 698','y',3,620,'SAROJKUMAR','LAIPUBA LEIKAI LOKLAOBUNG','9862765430',NULL,NULL,'ranjit','2018-01-20 16:01:44','CRT','',''),(1682,'SANG 313','y',3,NULL,'EBUNGO MISTRY','PAUMEI COLONY','7005140868',NULL,NULL,'Dijen','2018-01-20 17:01:20','CRT','',''),(1683,'SANG 314','y',3,622,'N. JATI','SALAN THONG','',NULL,NULL,'Daboi','2018-01-23 12:01:45','CRT','',''),(1684,'KHU 699','y',3,623,'CHINGTHAM IBOTON','KHOYATHONG MOIRANGPOKPA NEAR COMMUNITY HALL','9402739390',NULL,NULL,'ranjit','2018-01-27 10:01:09','CRT','C/O ANIL MARKETING',''),(1685,'SANG 315','y',3,630,'NAOBI C/O HEMBA','TERA FCI GODOWN ROAD','7005672228',NULL,NULL,'Daboi','2018-01-27 16:01:19','UPD','',''),(1686,'SANG 316','y',3,628,'BIKRAM C/O ECHE SANAMACHA','SAMUROU BAZAR','8638269437',NULL,NULL,'Daboi','2018-01-27 16:01:35','CRT','',''),(1687,'KHU 700','y',3,629,'SAGOLSHEM BAMKIMCHANDRA','URIPOK','7085164045',NULL,NULL,'ranjit','2018-01-27 17:01:50','CRT','C/O ADMIN',''),(1691,'KHU 704','y',3,631,'SORAM SANAHAL','ACHANBINGEI AKHAM LEIRAK','8794910651',NULL,NULL,'ranjit','2018-01-29 10:01:13','UPD','',''),(1692,'LIS-C10027','y',3,632,'Okram Manao  ON632','Hijam Leikai , Landmark: Hijam Leikai , Area Thangmeiband ','7005298784','','0,0','ranjit','2018-01-29 11:01:55','CRT','',NULL),(1693,'KHU 706','y',3,635,'DIVINE SCHOOL','KOIRENGEI LUWANGSANGBAM','8974329022',NULL,NULL,'ranjit','2018-01-29 12:01:00','CRT','C/O KUMAR MARKETING',''),(1694,'KHU 707','y',3,636,'GYANENDRA','ZONE 2 KHONGMAN','7641032468',NULL,NULL,'ranjit','2018-01-29 14:01:58','UPD','C/O KUMAR MARKETING',''),(1695,'KHU 708','y',3,637,'CHAMP YUMNAM','SANGAIPROU NEAR FCI POWER STATION','9856216085',NULL,NULL,'ranjit','2018-01-30 09:01:09','CRT','C/O ANIL MARKETING',''),(1696,'SANG 317','y',3,640,'K. SHYAMBA','CHINGMEIRONG MANING LEIKAI','9774838824',NULL,NULL,'Dijen','2018-02-19 11:02:02','UPD','',''),(1697,'KHU 709','y',3,641,'IROM MAHENDRA','KHURAI AYANGPALI OPP ALLAHABAD BANK','8414814847',NULL,NULL,'ranjit','2018-01-30 15:01:38','CRT','C/O KUMAR MARKETING',''),(1698,'LIS-C10028','y',3,642,'Usham Samananda ON642','Yumnam leikai, Landmark: Yumnam leikai, Area Thangmeiband ','8974035616','','0,0','ranjit','2018-01-31 10:01:14','CRT','',NULL),(1699,'SANG 318','y',3,645,'MANIGOPAL','HEINGANG AWANG LEIKAI','9862740310',NULL,NULL,'Daboi','2018-01-31 12:01:42','CRT','',''),(1700,'KHU 710','y',3,648,'LAISHRAM TARPON','KHURAI NINGTHOUBUNG LEIKAI','9856268698',NULL,NULL,'ranjit','2018-01-31 12:01:28','CRT','',''),(1701,'LIS-C10029','y',3,643,'Chingtham Iboton ON643','Khoyathong, Landmark: Khoyathong, Area ','9402739390','','0,0','omega','2018-02-01 09:02:50','CRT','',NULL),(1702,'LIS-C10030','y',3,653,'Hemam Noren ON653','Hijam Dewan Leikai, Landmark: Hijam Dewan Leikai, Area Thangmeiband','9856151060','','0,0','ranjit','2018-02-01 10:02:10','CRT','',NULL),(1703,'KHU 711','y',3,663,'OINAM SANAMACHA SINGH','THOUBAL ATHOKPAM KHUNOU, OPP DISTRICT HOSPITAL','8730906443',NULL,NULL,'ranjit','2018-02-01 16:02:11','CRT','C/O ADMIN',''),(1704,'KHU 712','y',3,NULL,'YUMLEMBAM YAIPHABA','TELOU CHANA, LAMLAI','8014746316',NULL,NULL,'ranjit','2018-02-03 13:02:10','CRT','',''),(1705,'SANG 319','y',NULL,685,'LONGJAM IBOMCHA','KHABAM MAMANG LEIKAI NEAR LAI HAROUPHAM','9862488996',NULL,NULL,'Dijen','2018-02-05 09:02:50','CRT','',''),(1706,'KHU 713','y',3,686,'WAHENGBAM ENGLAND','KHURAI KONSAM LEIKAI','7005023405',NULL,NULL,'omega','2018-02-05 11:02:33','CRT','',''),(1707,'KHU 714','y',3,NULL,'LAMNGAN (OPC) PVT.LID','KEISHAMTHONG TOP LEIRAK','9856061154',NULL,NULL,'omega','2018-02-05 12:02:19','CRT','',''),(1708,'SANG 320','y',NULL,700,'JENPOU','TARUNG','9862405608',NULL,NULL,'Daboi','2018-02-06 16:02:54','CRT','',''),(1709,'SANG 321','y',NULL,832,'NGOUBI','SINGJAMEI CHINGAMAKHONG NEAR ASSAM RIFLE','',NULL,NULL,'Daboi','2018-02-06 17:02:41','CRT','',''),(1710,'KHU 705','y',3,703,'SAPAM SHYAMSUNDER','NONGMADA THONGKHONG','8131895877',NULL,NULL,'ranjit','2018-02-07 11:02:25','CRT','',''),(1714,'SANG 323','y',3,743,'MINA POUMEI ','POUMEI COLONY','9436222719',NULL,NULL,'Dijen','2018-02-07 11:02:25','CRT','',''),(1715,'SANG 324','y',NULL,744,'MINSUNG','POUMEI COLONY','9862387387',NULL,NULL,'Dijen','2018-02-07 11:02:05','CRT','',''),(1716,'SANG 325','y',NULL,NULL,'YAMBRAM SHYAM','CHINGMEIRONG NEPALI BASTI','7630900316',NULL,NULL,'Daboi','2018-02-07 12:02:48','CRT','',''),(1723,'KHU 716','y',3,NULL,'THIYAM NANAO DEVI','KEIBI AWANG LEIKAI','8414968982',NULL,NULL,'ranjit','2018-02-07 15:02:22','CRT','',''),(1724,'SAN 324','y',3,727,'CHARLES','CHINGMEIRONG','+91',NULL,NULL,'ranjit','2018-02-07 16:02:09','CRT','',''),(1725,'SANG 326','y',NULL,755,'NENGPI','POUMEI COLONY','9862860679',NULL,NULL,'Dijen','2018-02-08 08:02:38','CRT','',''),(1726,'KHU 715','y',3,723,'COMMISSIONER OF TAXES.','DEPARTMENT OF TAXES, GOVT. OF MANIPUR.','+91',NULL,NULL,'admin','2018-02-09 11:02:25','CRT','',''),(1727,'LIS-C10031','y',NULL,724,'Kanghujam Romeo Meitei ON724','Sawombung Thongkhong, Landmark: Sawombung Thongkhong, Area ','9862710217',NULL,'0,0','admin','2018-02-09 15:02:03','CRT','',NULL),(1728,'SANG 330','y',3,726,'MIHIR','HOIDAM LEIRAK, KEISHAMTHONG','8974445128',NULL,NULL,'admin','2018-02-09 18:02:33','CRT','',''),(1730,'KHU 717','y',3,735,'KA DOJIT','AHALLUP','9089314733',NULL,NULL,'ranjit','2018-02-10 11:02:44','CRT','',''),(1739,'KHU 718','y',3,NULL,'DHANESHWARI STEEL SALE','IMPHAL','',NULL,NULL,'ranjit','2018-02-10 18:02:17','CRT','',''),(1740,'KHU 719','y',3,NULL,'KOMPAK','TINSID ROAD NEAR MLA YAIMA','7005028374',NULL,NULL,'ranjit','2018-02-11 15:02:06','CRT','',''),(1741,'LIS-C10032','y',NULL,597,'Irom Umakanta Singh ON597','Singjamei Chingamakha phura makhong, Landmark: Singjamei Chingamakha phura makhong, Area ','9612637445',NULL,'24.7823463,93.9382775','admin','2018-02-13 10:02:13','CRT','',NULL),(1743,'KHU 720','y',3,750,'LEISHIJAO KAMEI','SAWOMBUNG KHUNJAO','9774136309',NULL,NULL,'melody','2018-02-13 11:02:47','CRT','',''),(1744,'KHU 721','y',3,752,'TH TOMCHA (FOREST RANGER)','TERA ','8256901455',NULL,NULL,'ranjit','2018-02-14 09:02:23','CRT','',''),(1745,'SANG 329','y',3,754,'RINGO C/O KA DIJU','LAIRIK YEMBAM LEIKAI','9856252927',NULL,NULL,'Daboi','2018-02-14 12:02:08','CRT','',''),(1747,'SANG 331','y',3,753,'DR. JAWAN','POUMEI','',NULL,NULL,'Daboi','2018-02-14 14:02:18','CRT','',''),(1748,'KHU 722','y',3,NULL,'AKHUI','URKHUL','9862458437',NULL,NULL,'omega','2018-02-14 15:02:39','CRT','',''),(1749,'SANG 332','y',3,788,'RK AKENDRA','CHINGMEIRONG MAMANG LEIKAI','7035132077',NULL,NULL,'Daboi','2018-02-14 16:02:50','CRT','',''),(1750,'SANG 333','y',NULL,779,'KONJENGBAM INAOBI','AHALLUP LAIHAROUPHAM','8732868450',NULL,NULL,'Dijen','2018-02-16 08:02:18','CRT','',''),(1751,'KHU 723','y',3,NULL,'NINGOMBAM DHANAJIT','TEJPUR','7005119238',NULL,NULL,'ranjit','2018-02-16 09:02:03','CRT','',''),(1752,'KHU 724','y',3,783,'MUTUM MAHENDRA MEITEI','HEINGANG','9856332426',NULL,NULL,'ranjit','2018-02-16 10:02:01','CRT','',''),(1754,'KHU 725','y',3,NULL,'AYUF KHAN','KHABEISOI NEAR 7MR','8415807283',NULL,NULL,'ranjit','2018-02-16 11:02:51','CRT','',''),(1755,'LIS-C10033','y',3,786,'Chingangbam Premjit ON786','Maning leikai, Landmark: Maning leikai, Area Kairang','8794212330','','0,0','ranjit','2018-02-17 10:02:44','CRT','',NULL),(1756,'SANG 334','y',NULL,797,'ROSHAN','MONGJAM','9865133501',NULL,NULL,'Dijen','2018-03-23 08:03:33','UPD','',''),(1757,'SANG 335','y',NULL,812,'SIDARTH','NEPALI  BASTI','7005705465',NULL,NULL,'Dijen','2018-02-19 09:02:37','CRT','',''),(1758,'khu 726','y',3,798,'MR ROHEN','LAMLONG BAZAR NEAR RURAL BANK','9862089449',NULL,NULL,'melody','2018-02-19 09:02:50','CRT','',''),(1760,'KHU 727','y',3,804,'MOIRANGTHEM BIJEN','POURABI AWANG LEIKAI','8731066352',NULL,NULL,'ranjit','2018-02-20 12:02:03','CRT','',''),(1761,'KHU 728','y',3,805,'K NINGTHEM','KAIRANG MAMANG LEIKAI','7005299207',NULL,NULL,'ranjit','2018-02-20 13:02:09','CRT','',''),(1762,'KHU 729','y',3,810,'SAMUNGOU','MOIRANGKAMPU SAJEB MANING LEIKAI','9862195831',NULL,NULL,'ranjit','2018-02-21 15:02:29','CRT','',''),(1763,'KHU 730','y',3,807,'MR SHIBANANDA','SANGAKPHAM','9774524627',NULL,NULL,'ranjit','2018-02-21 18:02:32','CRT','C/O ADMIN',''),(1766,'KHU 731','y',3,NULL,'KA SINGAJIT UKHRUL','THANGMEIBAND','',NULL,NULL,'ranjit','2018-02-22 16:02:07','CRT','',''),(1767,'LIS-C10034','y',3,813,'Th. Arunjit ON813','Moirangkampu mayai leikai, Landmark: Moirangkampu mayai leikai, Area ','8787642681',NULL,'0,0','ranjit','2018-02-23 11:02:51','CRT','',NULL),(1768,'SANG 336','y',3,814,'ANGLUM','POUMEI COLONY KAIRANG ROAD NEAR SP MIMI','8974293226',NULL,NULL,'Daboi','2018-02-23 16:02:10','CRT','',''),(1769,'KHU 732','y',3,815,'SAGOLSHEM YAIMA','KOIRANGEI MANTRIPUKHRI','8787899956',NULL,NULL,'admin','2018-02-24 09:02:21','UPD','',''),(1774,'KHU 733','y',3,819,'MANDINGBAM IBOMCHA','NINGTHOUBUNG NEAR OIL PUMP ','9856776037',NULL,NULL,'ranjit','2018-02-24 09:02:02','CRT','',''),(1777,'KHU 734','y',3,818,'SALAM ARUN','WANGKHEI KHUNOU','9612986541',NULL,NULL,'ranjit','2018-02-24 09:02:46','CRT','',''),(1778,'KHU 735','y',3,821,'G INDRAMOHON SHARMA','LAIRIKYENGBAM LEIKAI, LAMLONG THONGKHONG','8974498499',NULL,NULL,'ranjit','2018-02-25 12:02:31','CRT','',''),(1779,'LIS-C10035','y',3,820,'Mayanglambam Rocky singh ON820','Kongpal kongkham leikai, Landmark: Kongpal kongkham leikai, Area ','9077288771',NULL,'0,0','omega','2018-02-25 12:02:59','CRT','',NULL),(1780,'KHU 736','y',3,823,'SOIBAM NIMAI','ACHANBINGEI, AKHAM LEIRAK','8974401898',NULL,NULL,'ranjit','2018-02-26 13:02:19','CRT','',''),(1781,'LIS-C10036','y',3,829,'Vishal oinam ON829','Ghari, Airport Road, Imphal, Landmark: Ghari, Airport Road, Imphal, Area ','7085053742',NULL,'0,0','melody','2018-02-28 10:02:12','CRT','',NULL),(1782,'SANG 339','y',NULL,830,'IBOTOMBI','CHINGMEIRONG MAMANG LEIKAI','9678000491',NULL,NULL,'Dijen','2018-02-28 09:02:58','CRT','',''),(1783,'KHU 737','y',3,831,'ABUNG KAMEI','THANGMEIBAND TARUNG NEAR HOLY KINGDOM SCHOOL','8974909202',NULL,NULL,'ranjit','2018-03-01 10:03:42','UPD','',''),(1784,'KHU 738','y',3,833,'THOUDAM SANA','PAONAM LEIRAK','7085990362',NULL,NULL,'ranjit','2018-03-01 15:03:08','CRT','',''),(1788,'KHU 740','y',3,836,'SAPAM SUNIL','UCHEKON TAKHOK MAPAL','9862135197',NULL,NULL,'admin','2018-03-07 09:03:47','CRT','',''),(1789,'LIS-C10037','y',NULL,835,'Jenin ON835','Khurai Chingangbam Leikai , Landmark: Khurai Chingangbam Leikai , Area ','7630966398',NULL,'0,0','ranjit','2018-03-07 11:03:44','UPD','',''),(1798,'KHU 739','y',3,839,'PH SANAJAOBA','KEIBI MAKHA LEIKAI','8974616362',NULL,NULL,'ranjit','2018-03-08 12:03:06','CRT','',''),(1799,'SANG 342','y',3,841,'ATHUI','RAGAI LONG NEAR KB DRESSES','7005425119',NULL,NULL,'Daboi','2018-03-09 10:03:58','CRT','',''),(1800,'SANG 343','y',3,842,'DA INAOTON','HEINGANG NEAR DA POLAY','7629049584',NULL,NULL,'Daboi','2018-03-09 10:03:52','CRT','',''),(1801,'SANG 344','y',3,840,'DA BUDHA','CHINGMEIRONG KABUI KHUL','8131917918',NULL,NULL,'Daboi','2018-03-09 11:03:39','CRT','',''),(1803,'KHU 741','y',3,843,'M SHASHIKUMAR','LAIRIKYENGBAM LEIKAI, SALANTHONG','8756525408',NULL,NULL,'ranjit','2018-03-09 18:03:01','UPD','',''),(1806,'KHU 743','y',3,845,'DHANACHANDRA TEJPUR','TEJPUR','8414803703',NULL,NULL,'omega','2018-03-10 09:03:07','CRT','',''),(1807,'KHU 742','y',3,846,'WAHENGBAM BIJOY SINGH','POURABI MAMANG LEIKAI NEAR PUKHRI ACHOUBA','8974148427',NULL,NULL,'melody','2018-03-10 11:03:46','CRT','',''),(1808,'SANG 345','y',3,848,'LIKLA JJ SCHOOL','GARI MAYAI LEIKAI ','8794155388',NULL,NULL,'Daboi','2018-03-10 12:03:09','CRT','',''),(1809,'SANG 346','y',3,851,'LIKLA FACTORY','NILAKUTHI','7005067746',NULL,NULL,'Daboi','2018-03-10 12:03:37','CRT','',''),(1810,'SANG 347','y',NULL,847,'BABINA HOSPITALITIES PVT.LTD','CHINGMEIRONG CLASSIC GRANDE','8415921164',NULL,NULL,'Daboi','2018-03-10 14:03:36','CRT','',''),(1812,'KHU 744','y',3,849,'T AKANG','DOLAITHABI, UTONGLOG KOIRENG','9612629161',NULL,NULL,'melody','2018-03-10 17:03:40','CRT','C/O MAMMA MANGI YOUNGER BROTHER',''),(1814,'KHU 745','y',3,850,'NGANGOM REX','THANGMEIBAND YUMNAM LEIKAI','8259075852',NULL,NULL,'omega','2018-03-11 09:03:48','CRT','',''),(1815,'KHU 746','y',3,878,'W YAISKUL SINGH','KANGLA SANGOMSANG','9436625576',NULL,NULL,'ranjit','2018-03-11 09:03:34','CRT','',''),(1816,'KHU 747','y',3,857,'TH JAYANTAKUMAR','CHAITHABI LEIRAK','9612950468',NULL,NULL,'ranjit','2018-03-11 15:03:21','CRT','',''),(1817,'kKHU 747','y',3,NULL,'SAGOLSEM MOCHA','KHOYATHONG PUKHRI ACHOUBA NEAR(sagolsem mandap)','8414809205',NULL,NULL,'omega','2018-03-12 09:03:27','CRT','',''),(1819,'KHU 748','y',3,858,'KHAMBA TELEM','KUMAR JEWELLERY KHOYATHONG PUKHRI PANTHOIBI MOIRANGPOKAPA','7005280769',NULL,NULL,'ranjit','2018-03-12 11:03:49','CRT','C/O ANIL MARKETING',''),(1820,'KHU 749','y',3,862,'K BIDYACHANDRA MEITEI','LAMDUM AWANG LEIKAI, KEIRAO','7889386712',NULL,NULL,'ranjit','2018-03-14 11:03:41','UPD','',''),(1821,'SANG 349','y',3,863,'LAISHRAM PARI','KHABAM MAKHA LEIKAI','7005444847',NULL,NULL,'Daboi','2018-03-14 16:03:01','CRT','',''),(1822,'SANG 350','y',NULL,864,'M.DAS','LAIRIK YENGBAM MAYAI LEIRAK','9862957065',NULL,NULL,'Dijen','2018-03-15 07:03:20','CRT','',''),(1823,'KHU 750','y',3,875,'MEISNAM THOITHOI','KHABAM LAMKHAI','8837255291',NULL,NULL,'ranjit','2018-03-19 14:03:10','CRT','',''),(1824,'LIS-C10038','y',3,873,'Gijen Takhellambam ON873','Sega Road Takhellambam Leikai, Landmark: Sega Road Takhellambam Leikai, Area ','9436085104',NULL,'24.795327,93.931787','admin','2018-03-19 15:03:42','CRT','',NULL),(1825,'SANG 348','y',NULL,NULL,'LEISANG','UKHRUL','8731874139',NULL,NULL,'Dijen','2018-03-20 09:03:32','CRT','',''),(1826,'KHU 751','y',3,NULL,'NONGTHOMBAM KEN','KHURAI CHINGANGBAM, AP ROAD YSCCIC CLUB, THINGOM LEIRAK MACHIN','9862375562',NULL,NULL,'ranjit','2018-03-20 09:03:41','CRT','',''),(1827,'SANG 351','y',3,886,'L BISHWARJIT','THOUBAL ATHOKPAM MAKHA LAI LEIKAI','7005321662',NULL,NULL,'omega','2018-03-21 16:03:57','UPD','',''),(1828,'751','y',3,884,'W CHITARANI','KHURAI KONSAM LEIKAI','7005830213',NULL,NULL,'melody','2018-03-22 09:03:50','CRT','',''),(1829,'SOKHU 750','y',3,NULL,'MAIBAM ROMESH','YAISKUL MOIRANGKHOM SOUGAIJAM LEIKAI','8415926885',NULL,NULL,'omega','2018-03-22 11:03:48','CRT','',''),(1830,'SANG 352','y',3,NULL,'WAHENGBAM SANATOMBA','AHALLUP LAIHAROUPHAM','7642003494',NULL,NULL,'Daboi','2018-03-22 11:03:25','CRT','',''),(1831,'SANG 353','y',3,NULL,'KA SHAMU','HEINGANG PANTHOIBI LAMPAK','',NULL,NULL,'Daboi','2018-03-22 11:03:43','CRT','',''),(1832,'SOKHU 751','y',3,NULL,'ST FRANCIS OF ASSISI MISSION CENTER ','NONGDAM,TANGKHUL MANIPUR','8794852708',NULL,NULL,'melody','2018-03-23 16:03:14','UPD','',''),(1833,'sokhu 752','y',3,887,'SOIBAM RICKY','KANGLA','8729956261',NULL,NULL,'omega','2018-03-23 09:03:55','CRT','',''),(1834,'KHU 752','y',3,891,'SANATOMBI','SANGAIPROU NEAR POWER HOUSE','7085826225',NULL,NULL,'melody','2018-03-24 12:03:49','CRT','C/O AMAR',''),(1835,'12345','y',NULL,896,'PRABHA ','KWAKEITHEL','9862577043',NULL,NULL,'melody','2018-03-24 12:03:34','CRT','',''),(1836,'SANG 355','y',NULL,892,'BIRCHANDRA','HEINGANG MAKHA LEIKAI','8837227255',NULL,NULL,'Dijen','2018-03-24 15:03:48','CRT','',''),(1837,'SANG 357','y',NULL,893,'RANJAN','KAIRANG MANINGLEIKAI','8787335462',NULL,NULL,'Dijen','2018-03-24 18:03:33','CRT','',''),(1838,'KHU 753','y',3,895,'MR IBUNGO','LILONG MAYAI LEIKAI','9402718673',NULL,NULL,'melody','2018-03-25 10:03:22','CRT','',''),(1841,'SANG 356','y',3,898,'RK BRAJANANDA','LUWANGSANGBAM MAYAI LEIKAI, FCI GODOWN ROAD','7005478153',NULL,NULL,'Daboi','2018-03-27 14:03:59','UPD','LECTURE AT LIBERAL COLLEGE',''),(1843,'SANG 358','y',3,899,'L.K KUKI','SOUTH IGAR NEAR DIRECTOR HOUSE','7005391415',NULL,NULL,'Daboi','2018-03-27 15:03:17','CRT','',''),(1844,'KHU 755','y',3,903,'KA TOMBI','KHURAI KONSAM LEIKAI','7005598915',NULL,NULL,'melody','2018-03-27 16:03:31','CRT','C/O ADMIN',''),(1845,'KHU 756','y',3,902,'KHUNDRAKPAM SAMO','ARAPTI THONGKHONG LILONG','8257907667',NULL,NULL,'ranjit','2018-03-29 11:03:51','CRT','',''),(1846,'KHU 757','y',3,901,'LAL KANHAI','POROMPAT WATER SUPPLY','7005532500',NULL,NULL,'ranjit','2018-03-29 11:03:39','CRT','',''),(1847,'SANG 359','y',NULL,NULL,'S.JITEN','KHABAM LAMKHAI MATAI GARDEN ROAD','8730844157',NULL,NULL,'Dijen','2018-04-02 09:04:18','CRT','','');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `financial_year`
--

LOCK TABLES `financial_year` WRITE;
/*!40000 ALTER TABLE `financial_year` DISABLE KEYS */;
INSERT INTO `financial_year` VALUES (1,'2014-2015','2014-04-01','2015-03-31','1','2015-10-01 10:10:53','CRT'),(3,'2015-2016','2015-04-01','2016-04-19','admin','2016-04-19 21:04:53','UPD'),(4,'LIS201620','2016-07-06','2017-03-31','admin','2016-07-05 13:07:07','CRE'),(5,'2017-2018','2017-04-01','2018-03-31','admin','2017-04-01 12:04:38','CRT');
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
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item`
--

LOCK TABLES `item` WRITE;
/*!40000 ALTER TABLE `item` DISABLE KEYS */;
INSERT INTO `item` VALUES (1,'RASHMI 8 MM ','n','RASHMI FE 550 8 MM ','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','admin','2018-01-08 16:01:40','UPD',''),(2,'RASHMI 10 MM ','n','RASHMI FE 550 10 MM ','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','admin','2017-11-20 10:11:43','UPD',''),(3,'RASHMI 12 MM ','n','RASHMI FE 550 12 MM ','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','admin','2018-04-02 13:04:27','UPD',''),(4,'RASHMI 16 MM ','y','RASHMI FE 550 16 MM','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','1','2016-01-20 08:01:33','CRT',''),(5,'RASHMI 20 MM ','y','RASHMI FE 550 20 MM ','RASHMI METALIKS',10,'RASHMI',2,1,'y',NULL,'','1','2016-01-20 08:01:02','CRT',''),(6,'RASHMI 25 MM ','y','RASHMI FE 550 25 MM','RASHMI METALIKS',10,'RASHMI',2,1,'n',NULL,'','1','2016-01-20 08:01:49','CRT',''),(7,'TISCON 6 MM ','y','TATA TISCON SD 6 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','1','2016-01-21 17:01:17','UPD',''),(8,'TISCON 8 MM ','y','TATA TISCON SD 8 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:34','UPD',''),(9,'TISCON 10 MM ','y','TATA TISCON SD 10 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:48','UPD',''),(10,'TISCON 12 MM ','y','TATA TISCON SD 12 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:02','UPD',''),(11,'TISCON 16 MM','y','TATA TISCON SD 16 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:37','UPD',''),(12,'TISCON 20 MM','y','TATA TISCON SD 20 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:53','UPD',''),(13,'TISCON 25 MM ','y','TATA TISCON SD 25 MM ','TATA STEEL',11,'TATA',2,4,'n',NULL,'','10','2016-01-21 14:01:08','UPD',''),(14,'6 MM COIL','y','6 MM COIL','KD IRON & STEEL CO.',10,'X TECH',2,1,'n',NULL,'','admin','2018-03-14 11:03:55','UPD',''),(15,'MG 8 MM','n','MEGHASHAKTI 8 MM TMT','MEGHA SHAKTI',13,'MEGHA  SHAKTI',2,1,'n',NULL,'','admin','2017-11-25 13:11:31','UPD',''),(16,'MG 10 MM','y','MEGHASHAKTI 10 MM TMT','MEGHA SHAKTI',13,'MEGHA  SHAKTI',2,1,'n',NULL,'','1','2016-01-20 08:01:38','CRT',''),(17,'MG 12 MM','y','MEGHASHAKTI 12 MM TMT','MEGHA SHAKTI',13,'MEGHA  SHAKTI',2,1,'n',NULL,'','1','2016-01-20 08:01:32','CRT',''),(18,'MG 16 MM','y','MEGHASHAKTI 16 MM TMT','MEGHA SHAKTI',13,'MEGHA  SHAKTI',2,1,'n',NULL,'','1','2016-01-20 08:01:19','CRT',''),(19,'SAIJI 8 MM','y','SAIJI 8 MM TMT','SAIJI TMT',15,'SAIJI',2,1,'n',NULL,'','1','2016-01-20 08:01:24','CRT',''),(20,'SAIJI 10 MM','y','SAIJI 10 MM TMT','SAIJI TMT',15,'SAIJI',2,1,'n',NULL,'','1','2016-01-20 08:01:25','CRT',''),(21,'SAIJI 12 MM','y','SAIJI 12 MM TMT','SAIJI TMT',15,'SAIJI',2,1,'n',NULL,'','1','2016-01-20 08:01:10','CRT',''),(22,'SAIJI 16 MM','y','SAIJI 106MM TMT','SAIJI TMT',15,'SAIJI',2,1,'n',NULL,'','1','2016-01-20 08:01:08','CRT',''),(23,'TATA WIRON','y','BINDING WIRE','TATA STEEL',18,'TATA',5,5,'n',NULL,'','1','2016-01-20 08:01:16','UPD',''),(24,'BINDING WIRE','y','XTECH BINDING WIRE','K.D.IRON & STEEL CO.',20,'',5,1,'y',NULL,'','admin','2017-04-20 12:04:31','UPD',''),(25,'FOOTING 4x4','y','FOOTING','TATA STEEL',11,'TATA',2,4,'n',NULL,'','1','2016-01-20 08:01:16','CRT',''),(26,'FOOTING 5x5','y','FOOTING','TATA STEEL',11,'TATA',2,4,'n',NULL,'','1','2016-01-20 08:01:33','CRT',''),(27,'DALMIA','y','DALMIA CEMENT','CCIL/ACL',7,'DALMIA',1,2,'y',NULL,'','1','2016-01-20 08:01:25','CRT',''),(29,'POLY 100 ML','y','POLYCON 100 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:14','CRT',''),(30,'POLY 200 ML','y','POLYCON 200 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:56','CRT',''),(31,'POLY 300 ML','y','POLYCON 300 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','10','2016-01-21 13:01:07','UPD',''),(32,'POLY 300 EXP','y','POLYCON 300 LTR (EXP)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:18','UPD',''),(33,'POLY 500 ML','y','POLYCON 00 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:29','UPD',''),(34,'POLY 500 EXP','y','POLYCON 500 LTR (EXP)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'y',NULL,'','1','2016-01-20 08:01:07','CRT',''),(35,'POLY 1000 ML','y','POLYCON 1000 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:18','CRT',''),(36,'POLY 2000 ML','y','POLYCON 2000 LTR (ML)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:02','CRT',''),(37,'POLY 2000 EXP','y','POLYCON 2000 LTR (EXP)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 08:01:13','CRT',''),(38,'POLY 150 LOFT','y','POLYCON 150 LTR LOFT','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 09:01:33','CRT',''),(39,'POLY 500 ISI','y','POLYCON 500 LTR (ISI)','POLYMAT INDUTRIES',16,'POLYCON',3,4,'y',NULL,'','1','2016-01-20 09:01:35','CRT',''),(40,'POLY500 FOAM 3L','y','POLYCON 500 LTR (FOAM) 3 L','POLYMAT INDUTRIES',16,'POLYCON',3,4,'n',NULL,'','1','2016-01-20 09:01:51','CRT',''),(41,'POLY500 FOAM 4L','y','POLYCON 500 LTR (FOAM) 4L','POLYMAT INDUTRIES',16,'POLYCON',3,4,'y',NULL,'','1','2016-01-20 09:01:37','CRT',''),(42,'QUINN 300 LTR','y','QUINN/HUNNARGOLD 300 LTR','QUINN/HUNNAR GOLD',17,'QUINN',3,4,'n',NULL,'','1','2016-01-20 09:01:15','CRT',''),(43,'QUINN 500 LTR','y','QUINN/HUNNARGOLD 500 LTR','QUINN/HUNNAR GOLD',17,'QUINN',3,4,'n',NULL,'','1','2016-01-22 06:01:51','UPD',''),(44,'QUINN 1000 LTR','y','QUINN/HUNNARGOLD 1000 LTR','QUINN/HUNNAR GOLD',17,'QUINN',3,4,'n',NULL,'','1','2016-01-20 09:01:52','CRT',''),(45,'QUINN 2000 LTR','y','QUINN/HUNNARGOLD 2000 LTR','QUINN/HUNNAR GOLD',17,'QUINN',3,4,'n',NULL,'','1','2016-01-20 09:01:56','CRT',''),(46,'SM 8MM TMT','y','SM TMT 8 MM','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:38','CRT',''),(47,'SM 10 MM TMT','y','SM TMT 10 MM','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:40','CRT',''),(48,'SM 12 MM TMT','y','SM TMT 12 MM','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:35','CRT',''),(49,'SM 16 MM TMT','y','SM TMT 16 MM','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:22','CRT',''),(50,'SM 20 MM TMT','y','SAIJI 20 MM TMT','SM',NULL,'SM',2,1,'n',NULL,'','10','2016-01-21 12:01:16','CRT',''),(51,'12/10 mm Qst','y','Biscon tmt','Biscon',NULL,'Biscon',2,1,'n',NULL,'','10','2016-01-21 06:01:32','UPD',''),(52,'SUPLNKS 7 X 14','y','SUPERLINKS','TATA STEEL',NULL,'TATA',2,4,'y',25,'','ranjit','2016-01-23 15:01:29','CRT',''),(53,'JUP 12 MM TMT ','y','JUPITER 12 MM TMT','UNITED ENTERPRISES',NULL,'JUPITER',2,1,'n',NULL,'','Rajeev','2016-01-25 17:01:04','UPD',''),(54,'JUP 10 MM TMT','y','JUPITER 10 MM TMT','UNITED ENTERPRISES',NULL,'JUPITER',2,1,'n',NULL,'','Rajeev','2016-01-25 17:01:27','UPD',''),(55,'JUP 16 MM TMT','y','JUPITER 16 MM TMT','UNITED ENTERPRISES',NULL,'JUPITER',2,1,'n',NULL,'','Rajeev','2016-01-25 17:01:47','UPD',''),(56,'JUP 8 MM TMT','y','JUPITER 8 MM TMT','JUPITER',NULL,'JUPITER',2,1,'n',NULL,'','admin','2016-01-25 17:01:44','UPD',''),(57,'20 MM JUPITER','y','20 MM JUPITER TMT','JUPITER',NULL,'JUPITER',2,1,'n',NULL,'','admin','2016-01-25 17:01:50','CRT',''),(58,'XTECH 12MM TMT','y','XTECH 12MM TMT','KD IRON & STEEL CO.',NULL,'XTECH',2,1,'n',NULL,'','Rajeev','2016-04-25 15:04:48','UPD',''),(59,'XTECH 16MM TMT','y','XTECH 16MM TMT','KD IRON & STEEL CO.',NULL,'XTECH',2,1,'n',NULL,'','Rajeev','2016-04-25 15:04:06','UPD',''),(60,'XTECH 10MM TMT','y','XTECH 10MM TMT','KD IRON & STEEL CO.',NULL,'XTECH',2,1,'n',NULL,'','Rajeev','2016-04-25 15:04:44','UPD',''),(61,'XTECH 8 MM TMT','y','XTECH 8 MM TMT','KD IRON & STEEL CO.',NULL,'XTECH',2,1,'n',NULL,'','Rajeev','2016-04-25 15:04:29','CRT',''),(62,'RSP CEMENT','y','RSP CEMENT','RAVI STEEL',NULL,'RSP',1,2,'y',1,'','Rajeev','2016-06-21 19:06:44','UPD',''),(63,'BRIKOLITE 125 ','y','BRIKOLITE 600x200x125','K.D INFRA',NULL,'BRIK O LITE',8,4,'n',NULL,'','Rajeev','2016-07-11 11:07:43','UPD',''),(64,'BRIKOLITE 100','y','BRIKOLITE 600x200x100','K.D INFRA',NULL,'BRIK O LITE',8,4,'n',NULL,'','Rajeev','2016-07-11 11:07:49','UPD',''),(65,'BISCON 25 MM','y','BISCON FE 500 8MM','BISCON',NULL,'BISCON',2,1,'n',NULL,'','ranjit','2016-12-24 10:12:38','UPD',''),(66,'X TECH 25MM TMT','y','X TECH FE 550 25MM','KD IRON & STEEL CO.',NULL,'X TECH',2,1,'n',NULL,'','ranjit','2017-02-08 15:02:28','UPD',''),(67,'KAMDHENU 16MM','y','KAMDHENU 16MM','KAMDHENU TMT',NULL,'KAMDHENU',2,1,'y',NULL,'','ranjit','2017-02-15 10:02:07','UPD',''),(68,'ELECTRO 16MM TM','y','ELECTRO 16MM TMT','ELECTRO TMT',NULL,'ELECTRO STEEL',2,4,'y',NULL,'','ranjit','2017-02-23 11:02:14','CRT',''),(69,'XTECH 20MM TMT','y','X TECH 20MM FE 500','K.D IRON & STEEL CO.',NULL,'X TECH',2,1,'y',NULL,'','omega','2017-04-13 13:04:38','CRT',''),(70,'5.5mm ','y','5.5mm','AAYAN MACHINERIES',NULL,'',2,1,'n',NULL,'','admin','2017-04-20 12:04:04','UPD',''),(71,'BEST CEMENT','y','BEST CEMENT','BEST',NULL,'BEST CEMENT',1,2,'y',1,'','omega','2017-05-23 11:05:20','CRT',''),(72,'CONCRETE MACHIN','y','CONCRETE MACHINE','ABBAS MACHINARY ',NULL,'CONCRETE MACHINE',10,4,'y',NULL,'','ranjit','2017-06-19 14:06:10','UPD',''),(73,'BOKAJAN CEMENT','y','BOKAJAN CEMENT','BOKAJAN',NULL,'BOKAJAN',1,2,'y',NULL,'','omega','2018-01-06 16:01:44','CRT',''),(74,'DALMIA DSP','y','DSP CEMENT','CCIL/ACL',NULL,'DALMIA',1,2,'y',NULL,'','omega','2018-02-27 16:02:39','CRT','');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_tax`
--

LOCK TABLES `item_tax` WRITE;
/*!40000 ALTER TABLE `item_tax` DISABLE KEYS */;
INSERT INTO `item_tax` VALUES (1,'y',2,1,9,'admin','2017-07-17 12:07:44','CRT','CGST 9%'),(2,'y',2,2,9,'admin','2017-07-17 12:07:32','CRT','SGST 9%'),(3,'y',1,1,14,'admin','2017-07-17 12:07:17','CRT','CGST14%'),(4,'y',1,2,14,'admin','2017-07-17 12:07:17','CRT','SGST 14%'),(5,'y',5,1,9,'admin','2017-08-03 14:08:12','CRT',''),(6,'y',5,2,9,'admin','2017-08-03 14:08:42','CRT',''),(7,'y',3,1,9,'admin','2017-08-28 14:08:41','CRT',''),(8,'y',3,2,9,'admin','2017-08-28 14:08:07','CRT','');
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
  `hsn` varchar(20) NOT NULL,
  `item_type_active_status` char(1) DEFAULT 'y',
  `item_type_desc` varchar(45) DEFAULT NULL,
  `item_type_updated_by` varchar(10) DEFAULT NULL,
  `item_type_updated_on` datetime DEFAULT NULL,
  `item_type_update_ops` varchar(3) DEFAULT NULL,
  `item_type_remarks` varchar(100) DEFAULT NULL,
  `item_igst_value` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_type`
--

LOCK TABLES `item_type` WRITE;
/*!40000 ALTER TABLE `item_type` DISABLE KEYS */;
INSERT INTO `item_type` VALUES (1,'Cement','25232930','y','Cement','admin','2017-12-21 16:12:51','UPD','',28),(2,'STEEL','72142090','y','TMT BAR','admin','2018-03-07 10:03:46','UPD','',18),(3,'TANKY','','y','POLYCON ','1','2015-12-29 09:12:27','CRT','',NULL),(5,'BINDING WIRE','','y','WIRON','1','2016-01-20 07:01:35','UPD','TATA',NULL),(6,'DIGITAL ','','y','CAMERA & COMPUTERS','10','2016-01-21 08:01:57','CRT','',NULL),(7,'XTECH 12MM TMT','','y','XTECH 12MM TMT','admin','2016-02-23 18:02:06','CRT','',NULL),(8,'AAC BLOCK','','y','AAC BLOCK','Rajeev','2016-07-01 15:07:21','UPD','',NULL),(9,'5.5mm','','y','5.5mm','admin','2017-04-20 11:04:33','CRT','',NULL),(10,'OTHERS','','y','CONCRETE MACHINE','ranjit','2017-06-19 13:06:19','CRT','LOCAL SUPPLY',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_uom`
--

LOCK TABLES `item_uom` WRITE;
/*!40000 ALTER TABLE `item_uom` DISABLE KEYS */;
INSERT INTO `item_uom` VALUES (1,1,1,2000.00,48.00,47.50,40.95,29.00,'admin','2018-02-22 14:02:21','UPD',''),(2,1,5,12.00,100.00,120.00,50.00,0.00,'1','2016-01-20 11:01:46','CRT',''),(3,2,1,2000.00,48.00,47.50,40.00,29.00,'ranjit','2016-02-25 19:02:59','UPD',''),(4,3,1,2000.00,48.00,47.50,40.40,29.00,'admin','2016-03-07 18:03:36','UPD',''),(5,4,1,2000.00,48.00,47.00,40.65,29.00,'Rajeev','2016-01-21 14:01:18','UPD',''),(6,5,1,2000.00,49.00,48.00,47.96,48.30,'Rajeev','2016-01-21 14:01:32','UPD',''),(7,6,1,1000.00,50.00,48.00,40.78,29.00,'Rajeev','2016-01-21 14:01:30','UPD',''),(8,11,4,105.00,1321.00,1321.00,1287.98,1287.98,'omega','2018-02-22 15:02:37','UPD',''),(9,9,4,280.00,518.00,518.00,473.11,479.37,'omega','2018-02-22 15:02:18','UPD',''),(10,8,4,432.00,340.00,340.00,268.87,272.84,'omega','2018-02-22 15:02:59','UPD',''),(11,10,4,226.00,742.00,742.00,653.86,726.41,'omega','2018-02-22 15:02:28','UPD',''),(12,12,4,35.00,2065.00,2065.00,1972.18,1975.21,'omega','2018-02-22 15:02:59','UPD',''),(13,13,4,20.00,3218.00,3218.00,2574.13,2574.13,'omega','2018-02-22 15:02:23','UPD',''),(14,7,4,400.00,199.00,199.00,163.86,163.90,'omega','2018-02-22 15:02:47','UPD',''),(15,38,4,10.00,1620.00,NULL,1605.00,0.00,'1','2016-01-21 08:01:41','CRT',''),(16,27,2,200.00,570.00,570.00,535.00,535.00,'omega','2018-03-22 11:03:34','UPD',''),(17,14,1,2000.00,58.00,58.00,54.58,55.00,'omega','2018-02-22 15:02:23','UPD',''),(18,17,1,2000.00,47.00,NULL,45.50,0.00,'ranjit','2016-03-12 12:03:08','UPD',''),(19,16,1,500.00,47.30,NULL,46.30,0.00,'10','2016-01-21 12:01:18','CRT',''),(20,19,1,1500.00,43.00,NULL,38.00,38.00,'Rajeev','2016-06-25 12:06:01','UPD',''),(21,20,1,1500.00,43.00,NULL,39.00,39.00,'Rajeev','2016-06-25 12:06:21','UPD',''),(22,21,1,1500.00,43.00,NULL,36.00,0.00,'Rajeev','2016-06-25 12:06:50','UPD',''),(23,22,1,1500.00,43.00,NULL,37.00,37.00,'Rajeev','2016-06-25 12:06:08','UPD',''),(24,29,4,10.00,900.00,NULL,700.00,0.00,'10','2016-01-21 12:01:30','CRT',''),(25,30,4,20.00,1200.00,NULL,934.66,820.00,'ranjit','2016-10-20 12:10:49','UPD',''),(26,31,4,20.00,1800.00,NULL,1372.46,1230.00,'ranjit','2016-10-20 12:10:23','UPD',''),(27,32,4,15.00,2040.00,NULL,1350.00,0.00,'10','2016-01-21 12:01:56','CRT',''),(28,33,4,20.00,2700.00,NULL,2350.00,1950.00,'ranjit','2016-10-20 12:10:37','UPD',''),(29,34,4,15.00,3400.00,NULL,2250.00,0.00,'10','2016-01-21 12:01:18','CRT',''),(30,35,4,5.00,5900.00,NULL,4690.35,3900.00,'ranjit','2016-10-20 12:10:49','UPD',''),(31,36,4,2.00,12000.00,NULL,8050.00,7800.00,'10','2016-01-21 12:01:33','CRT',''),(32,37,4,2.00,14000.00,NULL,9200.00,9200.00,'10','2016-01-21 12:01:33','CRT',''),(33,39,4,3.00,5000.00,NULL,3750.00,0.00,'10','2016-01-21 12:01:26','CRT',''),(34,40,4,2.00,5700.00,NULL,4000.00,0.00,'10','2016-01-21 12:01:11','CRT',''),(35,41,4,2.00,6000.00,NULL,4500.00,0.00,'10','2016-01-21 12:01:41','CRT',''),(36,24,1,1000.00,87.00,87.00,66.99,63.13,'omega','2018-02-22 15:02:47','UPD',''),(37,23,5,20.00,2500.00,NULL,1800.00,1850.00,'Dijen','2017-05-08 11:05:21','UPD',''),(38,26,4,48.00,86.00,NULL,85.00,0.00,'10','2016-01-21 12:01:34','UPD',''),(42,25,4,48.00,70.00,NULL,69.00,0.00,'10','2016-01-21 12:01:01','CRT',''),(43,42,4,10.00,1400.00,NULL,1140.00,0.00,'1','2016-01-22 06:01:27','CRT',''),(44,43,4,10.00,2300.00,NULL,1900.00,0.00,'1','2016-01-22 06:01:09','CRT',''),(45,44,4,5.00,4700.00,NULL,3800.00,0.00,'1','2016-01-22 06:01:56','CRT',''),(46,45,4,2.00,9400.00,NULL,7600.00,0.00,'1','2016-01-22 06:01:27','CRT',''),(54,51,1,200.00,51.50,NULL,50.00,0.00,'ranjit','2016-03-12 12:03:15','UPD',''),(55,49,1,200.00,42.00,NULL,47.03,0.00,'ranjit','2016-01-25 14:01:57','UPD',''),(56,15,1,200.00,51.00,NULL,50.00,0.00,'10','2016-01-21 11:01:08','CRT',''),(57,18,1,200.00,46.50,NULL,41.26,40.50,'10','2016-01-21 11:01:09','CRT',''),(58,46,1,200.00,47.48,NULL,46.98,0.00,'10','2016-01-21 12:01:14','CRT',''),(59,47,1,200.00,47.09,NULL,46.59,0.00,'10','2016-01-21 12:01:33','CRT',''),(60,48,1,200.00,48.79,NULL,48.29,0.00,'10','2016-01-21 12:01:35','CRT',''),(61,52,4,0.00,0.00,0.00,0.00,0.00,'ranjit','2016-01-23 16:01:00','CRT','FREE ITEM'),(62,53,1,100.00,43.00,37.00,37.00,37.00,'Rajeev','2016-06-25 12:06:36','UPD',''),(63,54,1,100.00,43.00,37.00,37.00,37.00,'Rajeev','2016-06-25 12:06:51','UPD',''),(64,55,1,100.00,43.00,37.00,37.00,37.00,'Rajeev','2016-06-25 12:06:19','UPD',''),(66,57,1,100.00,43.00,37.00,37.00,0.00,'Rajeev','2016-06-25 12:06:37','UPD',''),(67,56,1,100.00,43.00,38.00,37.00,37.00,'Rajeev','2016-06-25 12:06:52','UPD',''),(68,58,1,100.00,55.90,55.90,53.53,49.53,'omega','2018-02-22 15:02:18','UPD',''),(69,59,1,100.00,55.00,55.00,52.61,51.50,'omega','2018-02-22 15:02:46','UPD',''),(70,50,1,200.00,44.00,42.00,41.00,0.00,'admin','2016-02-26 12:02:59','UPD',''),(71,60,1,100.00,56.40,56.40,54.01,50.03,'omega','2018-02-22 15:02:31','UPD',''),(72,61,1,500.00,57.80,57.80,55.43,52.90,'omega','2018-02-22 15:02:01','UPD',''),(73,62,2,100.00,410.00,410.00,0.00,475.00,'Rajeev','2016-06-21 19:06:58','UPD',''),(74,63,4,100.00,100.00,100.00,96.75,52.50,'Rajeev','2016-07-11 11:07:41','UPD',''),(75,64,4,100.00,90.00,90.00,95.99,96.00,'Rajeev','2016-07-11 11:07:11','UPD',''),(76,65,1,2000.00,46.00,46.00,39.00,39.00,'ranjit','2016-12-24 10:12:49','CRT','UNDER GODOWN'),(77,66,1,100.00,57.80,57.80,48.03,40.33,'omega','2018-02-22 15:02:35','UPD',''),(78,67,1,100.00,43.00,45.00,43.00,43.00,'ranjit','2017-02-15 10:02:04','CRT',''),(79,68,4,100.00,1000.00,1000.00,980.00,980.00,'ranjit','2017-02-23 11:02:39','CRT',''),(80,69,1,100.00,57.80,57.80,48.03,52.60,'omega','2018-02-22 15:02:56','UPD',''),(81,70,1,100.00,52.00,52.00,47.63,43.63,'admin','2017-04-20 12:04:29','CRT',''),(82,71,2,100.00,490.00,490.00,440.00,440.00,'omega','2017-05-23 11:05:10','CRT',''),(83,72,4,1.00,139000.00,139000.00,139000.00,139000.00,'ranjit','2017-06-19 14:06:38','CRT','LOCAL PURCHASE'),(84,73,2,50.00,490.00,490.00,455.00,455.00,'admin','2018-01-06 16:01:17','UPD',''),(85,74,2,5.00,580.00,570.00,540.00,540.00,'admin','2018-02-27 16:02:30','UPD','');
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
) ENGINE=InnoDB AUTO_INCREMENT=274 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock`
--

LOCK TABLES `stock` WRITE;
/*!40000 ALTER TABLE `stock` DISABLE KEYS */;
INSERT INTO `stock` VALUES (128,24,1,1,376.13),(129,27,2,1,172.00),(130,27,2,5,0.00),(131,29,4,1,38.00),(132,38,4,1,2.00),(133,30,4,1,3.00),(134,31,4,1,30.00),(135,32,4,1,21.00),(136,33,4,1,2.00),(137,34,4,1,0.00),(138,39,4,1,1.00),(139,40,4,1,0.00),(140,41,4,1,2.00),(141,35,4,1,3.00),(142,37,4,1,0.00),(143,43,4,1,0.00),(144,44,4,1,3.00),(145,45,4,1,0.00),(146,14,1,1,0.00),(147,1,1,1,0.00),(148,2,1,1,0.00),(149,3,1,1,0.00),(150,4,1,1,0.00),(151,5,1,1,0.00),(152,48,1,1,0.00),(153,21,1,1,0.00),(154,22,1,1,0.00),(155,49,1,1,0.60),(156,7,4,1,0.00),(157,8,4,1,0.00),(158,9,4,1,0.00),(159,10,4,1,0.00),(160,11,4,1,0.00),(161,12,4,1,0.00),(162,13,4,1,0.00),(163,9,4,5,0.00),(164,23,5,1,0.00),(166,51,1,2,0.00),(167,27,2,2,553.00),(168,14,1,2,0.00),(169,18,1,2,0.00),(170,15,1,2,0.00),(171,33,4,2,0.00),(172,31,4,2,0.00),(173,30,4,2,1.00),(174,1,1,2,0.00),(175,2,1,2,0.00),(176,3,1,2,0.00),(177,4,1,2,0.00),(178,5,1,2,0.00),(179,22,1,2,0.00),(180,19,1,2,0.00),(181,20,1,2,0.00),(182,21,1,2,0.00),(183,9,4,2,0.00),(184,10,4,2,0.00),(185,23,5,2,0.00),(186,47,1,2,0.00),(187,49,1,2,0.00),(188,24,1,2,40.00),(189,17,1,1,0.00),(190,47,1,1,0.00),(191,11,4,2,0.00),(192,7,4,2,0.00),(193,55,1,2,0.00),(194,53,1,2,0.00),(195,54,1,2,0.00),(200,19,1,1,0.00),(201,8,4,2,0.00),(202,54,1,1,0.00),(203,56,1,2,0.00),(204,53,1,1,0.00),(205,56,1,1,0.00),(206,58,1,1,41.00),(207,59,1,1,0.00),(208,50,1,2,0.00),(209,51,1,5,343.30),(210,11,4,5,0.00),(211,10,4,5,0.00),(212,8,4,5,1203.00),(213,27,2,6,0.00),(218,6,1,5,0.00),(219,6,1,2,0.00),(220,60,1,1,1408.30),(221,11,4,6,0.00),(222,10,4,6,0.00),(223,13,4,2,0.00),(224,7,4,5,0.00),(225,12,4,5,0.00),(226,13,4,5,0.00),(227,61,1,1,759.58),(228,61,1,2,6554.00),(229,60,1,2,8773.70),(230,58,1,2,3419.20),(231,59,1,2,7799.20),(232,4,1,5,0.00),(233,6,1,1,0.00),(234,12,4,2,0.00),(235,52,4,1,0.00),(236,62,2,2,0.00),(237,62,2,1,6.00),(238,24,1,6,0.00),(239,35,4,2,0.00),(240,36,4,1,0.00),(241,59,1,5,0.00),(242,60,1,5,0.00),(243,58,1,5,0.00),(244,61,1,5,0.00),(245,44,4,2,0.00),(246,64,4,1,1.00),(247,63,4,1,72.00),(248,64,4,6,0.00),(249,63,4,6,73.00),(250,3,1,5,0.00),(251,2,1,5,0.00),(252,65,1,1,0.00),(253,18,1,1,0.00),(254,34,4,2,0.00),(255,66,1,5,11802.30),(256,67,1,1,0.00),(257,68,4,1,0.00),(258,69,1,1,31.60),(259,69,1,2,0.00),(260,70,1,1,0.00),(261,70,1,2,0.00),(262,66,1,1,25.00),(263,71,2,1,0.00),(264,71,2,2,0.00),(265,72,4,1,0.00),(266,36,4,2,0.00),(267,66,1,2,0.00),(268,69,1,5,0.00),(269,27,2,7,0.00),(270,73,2,1,5.00),(271,73,2,2,0.00),(272,74,2,1,0.00),(273,74,2,2,0.00);
/*!40000 ALTER TABLE `stock` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `stock_update_audit` BEFORE UPDATE ON `stock` FOR EACH ROW INSERT INTO stock_audit (item_id, warehouse_id, quantity_before_update, quantity_added) VALUES (OLD.item_id, OLD.warehouse_id, OLD.quantity, (NEW.quantity - OLD.quantity)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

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
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier`
--

LOCK TABLES `supplier` WRITE;
/*!40000 ALTER TABLE `supplier` DISABLE KEYS */;
INSERT INTO `supplier` VALUES (7,'y','CCIL ','CALCOM CEMENT INDIA LTD',1,'LANKA ASSAM','','1','2016-01-21 06:01:03','UPD',''),(9,'y','ACL','ADHUNIK CEMENT LTD',1,'MEGHALAYA','','admin','2016-01-25 12:01:52','UPD',''),(10,'y','RASHMI','RASHMI METALIKS LIMITED',2,'KOLKATTA','','admin','2016-01-25 11:01:55','UPD',''),(11,'y','TATA TISCON','SM CORPORATION LTD',2,'GUWAHATI','','admin','2016-01-25 11:01:27','UPD',''),(13,'y','Ravi','RAVI STEEL',2,'GUWAHATI','','1','2016-01-21 07:01:41','UPD',''),(15,'n','not','not',2,'not','','1','2016-01-21 07:01:28','UPD',''),(16,'y','POLYCON','POLYMAT INDUSTRIES',3,'GUWAHATI','','1','2016-01-20 07:01:41','CRT',''),(17,'y','QUINN/HUNNAR GOLD','A K STEEL',3,'IMPHAL','','1','2016-01-20 07:01:22','CRT',''),(18,'y','TATA WIRON','BAJARANG STEEL CORPORATION',4,'GUWAHATI','','admin','2016-01-25 11:01:30','UPD',''),(20,'n','not3','not3',4,'not','','1','2016-01-21 07:01:06','UPD',''),(24,'y','UNI_E','UNITED ENTERPRISES',1,'CHINGMEIRONG,IMPHAL','','1','2016-01-21 06:01:17','UPD',''),(25,'y','DEC1','DIGITAL EQIUPMENT CENTRE',5,'PAONA BAZAR,IMPHAL','','10','2016-01-21 08:01:39','CRT',''),(26,'y','MCPL','MARJING COMMERCE PVT LTD',2,'CHINGMEIRONG','','Rajeev','2016-02-19 15:02:21','CRT',''),(27,'y','TARUN ENT','TARUN ENTERPRISES',2,'KHONGMAN','8974026191','Rajeev','2016-02-19 16:02:33','CRT',''),(28,'y','KTS','K T STEEL',2,'SAGOLBAND','','Rajeev','2016-02-23 18:02:55','CRT',''),(29,'y','SELF','SELF',2,'KHURAI','','ranjit','2016-04-21 11:04:45','CRT',''),(30,'y','XTECH','K.D.IRON & STEEL CO.',2,'GUWAHATI','9854084583','Rajeev','2016-04-25 15:04:18','CRT',''),(31,'y','RSPL','RAVI STEEL PVT.LIMITED',2,'GUWAHATI','','Rajeev','2016-07-11 11:07:45','UPD',''),(32,'y','K. D INFRA','K. D INFRA',6,'GUWAHATI','','Rajeev','2016-07-11 11:07:24','UPD',''),(33,'y','AAYAN MACHINERIES','AAYAN MACHINERIES',4,'GUWAHATI','','admin','2017-04-20 12:04:44','CRT',''),(34,'y','DHANESHWARI','DHANESHWARI STEEL',2,'LAIWANGMA','','omega','2017-12-16 10:12:17','UPD',''),(35,'y','SENGVAI','SENGVAI AGENCY',1,'DEWLALAND','','omega','2018-01-06 15:01:54','CRT','');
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
) ENGINE=InnoDB AUTO_INCREMENT=137 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier_item`
--

LOCK TABLES `supplier_item` WRITE;
/*!40000 ALTER TABLE `supplier_item` DISABLE KEYS */;
INSERT INTO `supplier_item` VALUES (7,7,27,425.00),(8,9,27,425.00),(9,10,1,30.90),(10,10,2,30.90),(11,10,3,30.90),(12,10,4,30.90),(13,10,5,30.90),(14,10,6,30.90),(15,10,14,35.00),(16,11,7,154.00),(17,11,8,253.00),(18,11,9,370.00),(19,11,10,545.00),(20,11,11,960.00),(21,11,12,1510.00),(22,11,13,2441.00),(23,11,25,NULL),(24,11,26,NULL),(25,13,19,36.00),(26,13,20,36.00),(27,13,21,36.00),(28,13,22,36.00),(29,18,23,1700.00),(30,16,29,NULL),(31,16,30,NULL),(32,16,31,NULL),(33,16,32,NULL),(34,16,33,NULL),(35,16,34,NULL),(36,16,35,NULL),(37,16,36,NULL),(38,16,37,NULL),(39,16,38,NULL),(40,16,39,NULL),(41,16,40,NULL),(42,16,41,NULL),(43,17,42,NULL),(44,17,43,NULL),(45,17,44,NULL),(46,17,45,NULL),(47,24,24,NULL),(48,24,27,NULL),(49,24,1,NULL),(50,24,2,NULL),(51,24,3,NULL),(52,24,4,NULL),(54,24,5,NULL),(55,24,6,NULL),(56,24,15,NULL),(57,24,16,NULL),(58,24,17,NULL),(59,24,18,NULL),(60,24,55,37.00),(61,24,53,37.00),(62,24,54,37.00),(63,24,56,37.00),(64,24,57,37.00),(65,13,53,37.00),(66,24,20,39.00),(67,24,19,40.00),(68,24,22,39.00),(69,26,7,NULL),(70,26,8,228.02),(71,26,10,513.11),(72,27,8,250.57),(73,28,58,41.40),(74,28,59,41.10),(75,27,7,NULL),(76,27,9,NULL),(77,27,10,NULL),(78,27,11,NULL),(79,27,12,NULL),(80,26,10,NULL),(81,26,11,NULL),(82,26,9,NULL),(83,26,11,NULL),(84,26,12,NULL),(85,26,13,NULL),(86,29,60,41.00),(87,30,61,NULL),(88,30,60,NULL),(89,30,58,NULL),(90,30,59,NULL),(91,29,14,42.00),(92,29,14,42.50),(93,11,52,0.00),(94,29,52,0.00),(95,24,62,390.00),(96,29,27,425.00),(97,13,14,32.03),(98,31,14,32.03),(99,29,9,0.00),(100,29,10,0.00),(101,32,63,96.75),(102,32,64,86.25),(103,29,24,59.50),(104,29,23,2150.00),(105,29,62,0.00),(106,31,24,47.00),(107,27,64,93.00),(108,29,64,96.00),(109,29,65,39.00),(110,29,18,40.50),(111,30,66,NULL),(112,29,67,43.00),(113,29,68,1000.00),(114,30,69,45.83),(115,33,70,NULL),(116,30,24,NULL),(117,24,71,440.00),(118,29,72,139000.00),(119,29,8,284.00),(120,30,14,41.62),(121,34,12,NULL),(122,34,9,NULL),(123,34,60,NULL),(124,34,23,NULL),(125,34,24,NULL),(126,34,58,NULL),(127,34,69,NULL),(128,35,73,NULL),(129,34,10,NULL),(130,29,59,NULL),(131,34,11,NULL),(132,29,12,NULL),(133,34,59,NULL),(134,9,74,NULL),(135,34,61,54.30),(136,34,14,NULL);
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
INSERT INTO `tax` VALUES (1,'CGST','y','CGST','admin','2017-07-17 12:07:41','UPD'),(2,'SGST','y','SGST','admin','2017-07-17 12:07:26','UPD'),(3,'IGST','y','IGST','admin','2017-07-17 12:07:14','UPD');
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
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','l9hYhCehsk4xlJ2Ofi7L9k_k86RQJapH','$2y$13$pc4.FY2Vy/nKgw4QHtc9beMyLx2qDZsTDyiYm/Za2IihyUUgOGo/q',NULL,'admin@yahoo.com',10,1440842279,1504351903,'ADMIN','','','Rk1SACAyMAAAAADwAAABPAFiAMUAxQEAAAAoI0CyARGgZIC6ASmgZICGANTxXYCYALrnZEBwAS9hZEBbARjeZEDoAMDOZEBEAQHHXUDcAKHbXYAzASFFB0EfAShPG0ArATt9L4CLAQRVUECJANXVXUB3ANKxXYCIAL+RZECSAUYZZICOAUt8SUDtALpbV4EEAShLQ4A+AP03XYEPAUg3PEA9AUXtB4EmAU/AQ4DPAP+8ZECYASuIZEDsAPnHZEDaAM/HZEDeAMNgZED5ARjGSUBUAM2tZEEGASNMFIERASvAKEDAAIPqZIBXAIqVZAAA'),(2,'user','bVnEUfaY_pogg34G_JXzaDFnAWLrwNYI','$2y$13$BdkHwo2BjAjZ2beJmSTbwuchyyj6814o/AhmXAxyoa.OAbS.ryQ36',NULL,'user@yahoo.com',10,1441867833,1453288112,'','','',''),(3,'user1','nHTOKzIgbsN9u0u0vLSzrrbFKlhvaTRH','$2y$13$ZlNkAxTdSkRxG/LUj86Mj.AG0YcFzJjKHH7kjc85xJoIFVw5rZmpW',NULL,'user1@test.com',10,1442646445,1453104456,'','','',''),(4,'user2','fpcOoXqeqoqdMDFwCOWngpIGIwRVkVqg','$2y$13$zl0Ul6c70fEYpDugrw3oHO.9gnSM3g2mIUtSV20JpHUhUvz1/kgl2',NULL,'user2@yahoo.com',10,1442646564,1453104468,'','','',''),(5,'user3','2OEvH-yt_xmUbhFQTy0cYcGS_cJ9xhHB','$2y$13$M.vw3H2PRwjd4HWNfrgZi.mM29zOtfcrqAR5PdlCxJpF3Z5kYvco6',NULL,'user3@gmail.com',10,1442646635,1453107791,'','','',''),(6,'jugesh','bPHH1Aj3p9oi525hhpAFmgY5QddQT5nM','$2y$13$ka6HUnUcN9H7GaAEO1Be/.1zAS5YLr9qUi2rod.kUWT9.JZPsKOVy',NULL,'jugesh@globizs.com',10,1442647757,1490346811,'','','','Rk1SACAyMAAAAAEsAAABPAFiAMUAxQEAAAAoLUCHALp0ZICrAN5bZIB6APiRUIDIAN9UZEDFAJVgZIDYANJTZIBxAHf3ZICaASNXXYDeAH9eZEBUAFmQZEBBATIRXUDkAFNeZICuAVVgSUBNADcGZEB+ABj1ZICIANVxZIBmALv4ZIDDAKvWZECMAIjsZEBCANOaZECpARBbZECWAG/pZIAyAJegV4D2AKDYZECFAUNmZEC1AU/eSUAlASgZKEClAVnhNYDjAVFZKIDhACloSUCFAOF5ZIC5AN1WZEChAI1vZECUARHWXUBdAQKeV4BqARXdSYA1AM4VZIApAKgfV4BWAGIEZICTAD/xZEDnATRTZEBiAVR8SYCTACh4ZIA8AVX+UEDUACPpUAAA'),(7,'king','PIr-SO7PIeBVjglt1FZWBWOJOjQUuam-','$2y$13$Fyq/4nZw8njsLCTiGzFKROMYlPuOpvIWJeVB/f58Qj1HyggnAU7yS',NULL,'king@gmail.com',10,1453107059,1453107059,'king','kong','khurai',''),(8,'kk','WViaJmsdqqbWPjnjM7zXRUxcX5XSH9yI','$2y$13$vYPwl.rk56q5jY9yv7PpeeZs/1FWZGj02DnJgtg3dUq9IQWQkUlda',NULL,'kk@gmail.com',10,1453287839,1453287839,'kk','kk','kk',''),(9,'Daboi','Rl9BBMRJSqzoQQeKRE2MC8J3YP2yajLz','$2y$13$sVRn2ItwDPXZRVM65dLewed4XIjbdZDFvbfo8L66bB/G6syO3Lawi',NULL,'joybinameirakpam@gmail.com',10,1453288816,1490423580,'Namairakpam','Joybi','Singjamei','Rk1SACAyMAAAAACcAAABPAFiAMUAxQEAAAAoFYB4AOaIZEBVAMuJZEBNALeGXYCGASPkXUCtAPHxV0A8AVBKG0BeAG/7XUBEAOOWXUB8ARb0XUBFAR20XYCZAMP2ZEB+AJD2ZECsAUReDUBfAGV8XUBmAQ2nZEBuASLKXUCVAMl9ZEAxAROkKEBFAVBhKIAoAVBrG0BnAGD/VwAA'),(10,'Rajeev','-IUEP_pc0JKmkuPs_mX2rXZO4FgRNcem','$2y$13$U/ZhIS2mZ6RcyHa49KZdLOXvbCpiRDHQbdEvmXwYDctbgLaoYG4Yy',NULL,'grajmba2014@gmail.com',10,1453289140,1468335462,'Ganeswaram','Rajeev','Hyderabad',''),(11,'suraj','MXXEv1irPNCgq5F7X_G2HXGMDtbqiy_T','$2y$13$wvHrWEg94qok2FDNoZUJnuME37ipz/aPYNjeNe2YE.ddhc/YEYnLK',NULL,'surazsamom@gmail.com',10,1453371250,1453371250,'Samom','Suraj','Yaiskul',''),(12,'ranjit','l02lWaJikQusHOpdd5iQRTCQbn8rxYoa','$2y$13$M4fZJB2003U0BdpHypsGneHlvYHTiIU9vKstkK3vsTKEMBuW0O11G',NULL,'Waikhomranjit99@gmail.com',10,1453362051,1511854498,'Ranjit','Waikhom','Kontha Ahallup ','Rk1SACAyMAAAAAFcAAABPAFiAMUAxQEAAAAoNYCwAJ8UXUCvAHtrUICHAGbZKEBnAJrkZIDAAFtMUEBeAK3iZIDmAKQnXYC6AEzNV4B1AEQJKECZAPFqV4DoAN4OZIBKANhkZIDvAEimG0C6ABtvSUBcACYdZIDRARoDV0DaAS/+ZED/AUMHZICUAKbzZICyAHBgUICRAGPdQ0DXAJMdUIBkAHhKZEDjAJehUEDLAFVSL0DpAIyfXUDsAG2oSUDZAEU9L0A8AGdOZICUAQDuUIArAKtdZEDvADVQIUAvAFVRXUBkAStqZECjAT7yZED6AU13SYCfAHhdV4CiAMP2ZIDQALEbZEDLAGhFQ4BaAINUZIBvAFkpL0CwAEZiXUCIAEKIV0BjAEcqSYCFADb5UEDfAD5LIYCRACb0SYBFAEREXYBIADk9ZIA+AOroZEEMARAEL0A5AT3pZAAA'),(13,'Dijen','EO4LA5u4sg29MZRVLEct-1687KUCrSTL','$2y$13$s5cBjcEtfgV2Bsc/R/xHTOBkn1tedZT2bhfUd3Ti5Iayd2hvBShRi',NULL,'digen@gmail.com',10,1453386619,1505993060,'Mr','K.Dijen Singh','HEINGANG','Rk1SACAyMAAAAAEIAAABPAFiAMUAxQEAAAAoJ4CkANNeZECzATDPXUCUAUVXZEDnAPlcPEBFATLOXUDRAK1eZEB2AVVqPEBVAJ59ZIAlAL6fQ4AWAQovUEAdATR4G0BYAHLqXYEOAU0/L0BfAMtoZEDZAQbcUEA8APjGZEBVALTpZEDKAT+/V4ArAPSzZEDYAT3OUEBeAVrnQ0CcAH1lZEDNAIJcV0CEAHHlZECcAF1eZEEhAVcuDYCXATjUZIBIANqZZEBFAMqLZEDYAMPcV0C7AUNPXYCYAVZkFIB1AJFqZEDgAURUUIA5AJ/8XYA2AVNnG0B4AGdrZEEGAVCwL0ErAVwqIQAA'),(14,'Abochouba','BxHfegYld26BQNAZx9SN-v3seRfMnbBv','$2y$13$9xjfV6OJmLFIsOu5Bo/zNeQf1LeWzzcDybLvbrdXUKeUzc4oeXW2e',NULL,'shivacompany1@gmail.com',10,1459233029,1490428075,'ABOCHOUBA','PRAMOD','SAGOLBAND','Rk1SACAyMAAAAAD8AAABPAFiAMUAxQEAAAAoJUB9AQSbZIC6AP5rZEB6AL+NV0BtALQDV0ChAVbRNUBSAT6jV0D6AQ3XZEDtALfkZEBMAUomSUDqAUliSUEBATpcG0D+AUdwB0BrAFeAL4CBAROlZEC3ANXmZIBbAR+oZIBIANaYV0CLAVfBL4BxAKGDV4BVAKqTSYCYAIx7XUB3AI4BV4A+AUYwQ0BuAISHV4ELAMNlXUCwAQ54XUDSAPViZICUAUTHUEB4AUyxKEDiAMZnZEBOATopV0DYAU1nSUBcAVmSKIBcAJwAV0EGAShWNYArATkoNUDhAIdrZAAA'),(15,'ronal','7rpcEdjCCWaTwlT83c7Hds17uqlEGpFi','$2y$13$PKrLR3HbNXrJh6lulc0lZOzpL1P5Rf32YckOfRr223Euj4vD5pfiy',NULL,'nanao.yam@gmail.com',10,1461479619,1461479619,'Ronald','Yambem','Uripok',''),(16,'Rabindrajit','INMin3Mv02Zx3LdN3czhG6l9U9qGnD2b','$2y$13$P837uTOuVbovTAvKZQ8y9e.KtkGXQsN/mnCIiSXjuHa75mXFjEaIO',NULL,'Rabindrajit@gmail.com',10,1475640631,1507122707,'Rabindrajit','Chanamthabam','Lairikyengbam Leikai','Rk1SACAyMAAAAADYAAABPAFiAMUAxQEAAAAoH0B6AMKNZECtALR2ZIBzAQ29ZIDFALHkZIBOAQ60ZEDaAP7ZZEAbAM2hZEBzAFz6ZEAgASW2UEARAUVCFIEVAVSqB0B+APKkZECPAQncXUCUARTUXUCLARvKXYBNAKEKZEBvASzCZICEAGl8ZECcAFx5ZICMAEZ4ZEBCAD2APEBiANmgZIDCAObUZECUAJh8ZIDHAPtVZIDgAMtfZIDDASxXZIBHAG+SXUBFAT+2XYDKAEJ1V0ELAU8qBwAA'),(17,'melody','N0WjjiTyB-Ssgw35_A_bQ4caJPwik7vM','$2y$13$CE.MpVpEZn/M2vsG8duDo.w16PH28HOq9xM16fUJJG9j8/Fqy3Ywi',NULL,'heigrujammelody2014@gmail.com',10,1490593361,1490594070,'HEIGRUJAM','MELODY','Khumbong','Rk1SACAyMAAAAADwAAABPAFiAMUAxQEAAAAoI0CKAQGuZECxAQitNYDPAQTUV0C8AS1VQ0BiASS/ZICbALb3ZIB0AUXPXUC2AUxjIUBAATC6ZEDCAJZ1ZEEAATS7V0CDAFV5ZECnAPGYZICZAN6OZECAAMmQZEDFASZUQ0BaAOKgZEDCATkvUICEAUzSSYDxASHBZEEBAQPVV0BIAVO9NUAjAT03PECSACNuUECeARjQUICxARLTNYCVATrdV0C7AMh3ZECtAT/sSUDeAR+5ZEBDAQCtZEDgAMBvZEBAALOWL0BzAIuFZIAQATjWLwAA'),(18,'omega','5hWmReYAazVHj0sg7s9vY412sxV-08aI','$2y$13$Y6kl6wRy3ltyFdm9ZQEiPuc7.Mn4a7Z6NEaa3JtymSMkPBffqK66u',NULL,'omekh2016@gmail.com',10,1490593767,1490594132,'KHAIDEM','OMEGA','KHURAI KONSAM LEIKI','Rk1SACAyMAAAAAEyAAABPAFiAMUAxQEAAAAoLkCMAK+LZEBxALOXZECsAOn/XUCVAPGrUEDCAOmEXUBvAOwiZEDTAOlyZEBnAQq7ZIA/AJKUSUBnAGB/ZEDzAHFqZIBFAGCDPEECAQtaZEBKAEBzQ0DkADP0XUBkAB/0V0CpAM2NZEB5AKQEXUCJAIqFZEDEAJRyZIByAIoDZECQAHiAZEBNAJ2XV0BBAKQXSUC/ARvWXYC5ASXUXUBXAR64ZECNAD9xZED/AGhlV0C/AClqZIDgAUhdG0B7ANKkZIC6AN2KXUDLALx0ZEDQANF0ZICrAPuuXYBXAKGaXUC7AGhxZIBIAPCvZECAAFl2ZEDeARhjZIDFASnbXUEMAH/rPECCAT/UZEC9AU1WQ0BoAVJKIQAA'),(19,'bikram','tLQMW6AhqxVgqruLc2SUPca3o27HqUOp','$2y$13$2AFMW4bG4GMR4thhggzh6OGKW0diS0XrDuvzyV9Ps/DzXit2JQ06m',NULL,'bikram@gmail.com',10,1501674904,1504357920,'SOIBAM','BIKRAM','Khurai Thangjam Leikai','Rk1SACAyMAAAAAFKAAABPAFiAMUAxQEAAAAoMoCBAPCSUEBeAPiwZICsASS4ZICnAJ7rZEBAAQu6ZECOATs3UEAvAOQcZECWAUkyKIB+AU5SG0CQAVUxKEAZAQe4UEDIAVnFG0AYAS88ZEA3AHcBXUAbAUpKQ4ESAU4vL0C4AC7xXUCVANN1ZEC7AQXJZIB/AStHXYCcATKzXUA/AMadZEDiAN/ZZEDjALndZEBdAUHUSUB1AVLJFIBlAVDYIUBXAVjNL0C9AG/tZEB9AFl5ZEDvAVE+V4ASAU3RKEA2AE+BUECjACBsXUBeAOabZEDDANJmZIDSAPvRZEC1AS+7ZIDSALlnZIB/ATxHQ0DcASDHZEB+AIB7ZED0ANRdQ0A/AJGLZEBVAHaBZEDaAH5tZIDZAV09SUC0AFdyZECAAD/2ZEB/ACp0ZAAA'),(20,'ratan','62lGZpUYgCrXiSSuTshop-Ux5ahoizik','$2y$13$I30nCg5N5jHbZlGSit8Vu.ctsyzbQUwm63WwGvQO7As0T9sVOJBuu',NULL,'ratan.s.sanasam@gmail.com',10,1503637894,1504532321,'SANASAM','RATAN','SAGOLBAND  TERA','Rk1SACAyMAAAAAGkAAABPAFiAMUAxQEAAAAoQUCPAPDmXUCpAPQFV4CsAQ/5UEC6AQkIUEDFAQeJUECCASTkV0BwASHbV0BsALerZEBkARxIXUDcARCcXUBFAPnDZIDGAT+DXYB5AU1bSUCYAISIZEEMAObJXYAlAQVAXYD1AUinXUAnAKohZIELAUMqUEAbAUpSPIEWAVYgB0A+AFwNZECOAObWXUCFAPXbZEB0AO3MZEClAMPmZEBnAOrGZEBcAOvEZEDVAM2zV0DPARsgUEDoAO+pZEBoASvaXUDzAPSzZEA6APzBZEC1AU5xIYDAAVYFIUArAMi0ZED+AKfcSYBYAHyXZEEDAUOxV4DbAGTrUEDGAFV3XYASAU3SIUAqAGidZIClAPdiXYCaAM/fXYC6AQJ1UECMAL62ZEC8ARB5UECKAK2iZICpAS/9ZEB6AS5cV0BRAPTEZIDmAMzFZIDgASKTXUDwALvRZEBfAJaeZEC4AH7yZEDpAJVsV4AhAPDBZIDkAH9uZEEZATCpV0EVAUasUEASAT9KSUBqAEuLVwAA'),(21,'tamphasana','xqub8upMGhbQohithkFH_v9znTj445Pp','$2y$13$xD5Lq0LePUzRryJ5fu7EsOjRwW8d6bX6vvJeZ/ze660yLz9kn.s.u',NULL,'tamphasana@gmail.com',10,1504941698,1504941821,'TAOREM TAMPHASANA','CHANU','Nagamapal','Rk1SACAyMAAAAADkAAABPAFiAMUAxQEAAAAoIUB8APi7ZECbANfRZIBsAMbnZIBKANAFXUDKANfUSUCQATQ5ZEDUAO1UV0A2AS2NXYBeAIMGZEBlAGMIZEDHAETnZEBvANrPXUCJAQi6ZECVAQ28ZIDAAOrPXYCzASC/XUCJAJXuZIAxAQggPEC+AJbdZECxAUnCG0AWAUyGSUCyADyCZIBnAPuyZIBfAOG5V0B3ALXqZECfASK6ZEBMAK0NZEC+ARzFUIBEAJyZZIBPAUOQXUBFAVSWKEAkAVYHSYElAVHMFAAA'),(22,'kanghujam','Rn6RwmQn45bQAjAtY8e1X2VvpXOUZsvk','$2y$13$AdG9ioEHgjAsCFgHStDP6Ouz4VLnhpZnA7OWKCQcaPsUUnsoQxx3m',NULL,'romeokanghujam@gmail.com',10,1518863242,1519024095,'Romeo','Kanghujam','sawombung','Rk1SACAyMAAAAAD8AAABPAFiAMUAxQEAAAAoJUCQAOB1ZECtAK/wZIDXALRvZEBrARfzXUCXAUFxZEEMAOLtXUEWARDkXUDXAGdmXYEcATfPQ0BtAFtxZEAoAT0fQ0AkAIEDV4AnAV0xG0C7ANBwZIBlAOCAZEB6ASB2XUCyATvnXUD0ALlpZEDGAUlnUECwAGtoZIEhAR9gQ4EhATBUQ0BYAGR6ZEEdAUVNUEAOAS4hPECDAQZ6ZEB0ALf3ZEB7AKl5ZECaAI1yZIBEAPMEZEBDAQ0GZEEkAMXsIUEhASfHQ0DKAFvlXUCPAE9pZEEpAT5SUIANATi0QwAA');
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
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_branch`
--

LOCK TABLES `user_branch` WRITE;
/*!40000 ALTER TABLE `user_branch` DISABLE KEYS */;
INSERT INTO `user_branch` VALUES (1,1,1),(2,2,2),(3,3,2),(4,4,1),(5,7,1),(6,7,1),(7,5,1),(8,8,1),(9,9,2),(10,10,1),(11,11,1),(12,12,1),(13,13,2),(14,14,2),(15,15,1),(16,16,1),(17,6,1),(18,17,1),(19,18,1),(20,19,1),(21,20,1),(22,19,1),(23,21,1),(24,22,1);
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouse`
--

LOCK TABLES `warehouse` WRITE;
/*!40000 ALTER TABLE `warehouse` DISABLE KEYS */;
INSERT INTO `warehouse` VALUES (1,'KHU-1','Khurai 1','Khurai',1,'y'),(2,'SANGW1','SANG WAREHOUSE 1','SANGAKPHAM',2,'y'),(5,'KHU-2','UNDER GODOWN','NEAR CHINGJOIBI',1,'y'),(6,'LUWANSAM','Luwangbungsam','Luwangbungsam',3,'y'),(7,'MOBILE','Mobile warehouse ','khurai ',1,'y');
/*!40000 ALTER TABLE `warehouse` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `driver`
--

DROP TABLE IF EXISTS `driver`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `driver` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `driver_id` varchar(20) NOT NULL,
  `driver_name` varchar(50) NOT NULL,
  `driver_address` varchar(100) NOT NULL,
  `mobile_no` varchar(10) DEFAULT NULL,
  `auth_key` varchar(32) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(3) NOT NULL,
  `assign_status` varchar(3) DEFAULT NULL,
  `assign_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `driver_id` (`driver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `driver`
--

LOCK TABLES `driver` WRITE;
/*!40000 ALTER TABLE `driver` DISABLE KEYS */;
INSERT INTO `driver` VALUES (1,'DR4087','bungcha','POROMPAT','91','1aiMjEhjDd6maVyaxK5B3iEcPIrk0j38','827ccb0eea8a706c4c34a16891f84e7b','1','yes',1),(9,'DR0517','Globizs','Globizs','1234567890','us_E9OsS4KhK9AgrqVuNfzVBidhLUbJi','e10adc3949ba59abbe56e057f20f883e','1','yes',2),(10,'DR9403','UKABI','KHURAI','91','NcDDeobOTyADiupbcs-KR1VsKzt8LLF-','e10adc3949ba59abbe56e057f20f883e','1','yes',5),(12,'DR7308','BUMESHOR','KHANGABOK','91','hAzkHSNs4NYmUfzl4Aq7opUcKHDT-TZ9','e10adc3949ba59abbe56e057f20f883e','1','yes',4),(13,'DR5216','ASHAJIT','UMATHEL MAKHA LEIKAI','91','1kSxBKAPpbWXVwrbA4ktPBgSFjuyxoH-','e10adc3949ba59abbe56e057f20f883e','1','yes',3),(14,'DR2540','SOMORJIT','TAKYEL KHONGBAL','91','H6CdemNVEVuTRrcA46CrsMWbkaTvfBoU','e10adc3949ba59abbe56e057f20f883e','1','yes',6),(15,'DR8541','SELF','OWN','91','RKRK0wJd3ucJ3Svq6Ab-_d0mAer3g0cg','e10adc3949ba59abbe56e057f20f883e','1','yes',7);
/*!40000 ALTER TABLE `driver` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `online_status`
--

DROP TABLE IF EXISTS `online_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `online_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status_name` varchar(30) NOT NULL,
  `status` varchar(3) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `online_status`
--

LOCK TABLES `online_status` WRITE;
/*!40000 ALTER TABLE `online_status` DISABLE KEYS */;
INSERT INTO `online_status` VALUES (1,'Price Confirmed','Y'),(2,'Order Placed','Y'),(3,'Rejected','Y'),(4,'Order Completed','');
/*!40000 ALTER TABLE `online_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `truck`
--

DROP TABLE IF EXISTS `truck`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `truck` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `truck_id` varchar(30) NOT NULL,
  `owner` varchar(50) DEFAULT NULL,
  `registration_no` varchar(30) NOT NULL,
  `body_type` int(11) NOT NULL,
  `engine_no` varchar(30) DEFAULT NULL,
  `chassis_no` varchar(30) DEFAULT NULL,
  `status` varchar(3) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `truck_no` (`registration_no`),
  UNIQUE KEY `truck_no_2` (`registration_no`),
  UNIQUE KEY `truck_id` (`truck_id`),
  KEY `body_type` (`body_type`),
  CONSTRAINT `truck_r_truck_type` FOREIGN KEY (`body_type`) REFERENCES `truck_type` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `truck`
--

LOCK TABLES `truck` WRITE;
/*!40000 ALTER TABLE `truck` DISABLE KEYS */;
INSERT INTO `truck` VALUES (1,'TRK0001','Self','MN01 0041',1,'123','123','1',1,'2017-10-25 15:11:12'),(5,'TRK0006','SELF','MN03T 0763',1,'123','123','1',1,'2017-11-01 14:32:59'),(6,'TRK0007','SELF','MN01 0058',1,'12','11','1',1,'2017-11-01 14:35:50'),(7,'TRK0008','SELF','MN01 6993',1,'13','13','1',1,'2017-11-01 14:37:12'),(8,'TRK0009','SELF','MN06L 6052',2,'12','15','1',1,'2017-11-01 14:44:23'),(9,'TRK0010','SELF','Self',1,'12','11','1',1,'2017-11-01 15:04:03');
/*!40000 ALTER TABLE `truck` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `truck_assign`
--

DROP TABLE IF EXISTS `truck_assign`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `truck_assign` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `truck_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `status` varchar(3) NOT NULL,
  `created_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `truck_id` (`truck_id`),
  KEY `driver_id` (`driver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `truck_assign`
--

LOCK TABLES `truck_assign` WRITE;
/*!40000 ALTER TABLE `truck_assign` DISABLE KEYS */;
INSERT INTO `truck_assign` VALUES (1,1,1,'1','2017-10-25 15:12:31',1),(2,1,9,'1','2017-11-01 13:24:08',1),(3,5,13,'1','2017-11-01 14:42:14',1),(4,6,12,'1','2017-11-01 14:42:38',1),(5,7,10,'1','2017-11-01 14:42:58',1),(6,8,14,'1','2017-11-01 14:45:47',1),(7,9,15,'1','2017-11-01 15:05:06',1);
/*!40000 ALTER TABLE `truck_assign` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `truck_type`
--

DROP TABLE IF EXISTS `truck_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `truck_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL,
  `status` varchar(3) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `truck_type`
--

LOCK TABLES `truck_type` WRITE;
/*!40000 ALTER TABLE `truck_type` DISABLE KEYS */;
INSERT INTO `truck_type` VALUES (1,'DI Truck','1'),(2,'ARIS Jeep','1');
/*!40000 ALTER TABLE `truck_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user2`
--

DROP TABLE IF EXISTS `user2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user2` (
  `id` int(11) NOT NULL DEFAULT '0',
  `username` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `auth_key` varchar(32) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `password_reset_token` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT '10',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `first_name` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `last_name` varchar(30) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `address` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user2`
--

LOCK TABLES `user2` WRITE;
/*!40000 ALTER TABLE `user2` DISABLE KEYS */;
INSERT INTO `user2` VALUES (1,'admin','l9hYhCehsk4xlJ2Ofi7L9k_k86RQJapH','$2y$13$1Ti.ZsA.7Aa.wvBItDvnBeN/wzYOvA4GPPlvLt7iKgc0KnmhDJ1R2',NULL,'admin@yahoo.com',10,1440842279,1453104405,'ADMIN','','');
/*!40000 ALTER TABLE `user2` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2018-03-31 20:34:59
