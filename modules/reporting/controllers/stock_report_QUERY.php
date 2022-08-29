<?PHP 
SELECT `i`.`item_code`,
 `ri`.`def_item_qty` AS `quantity`,
 '+' as `action`,
 `sr`.`stock_receipt_updated_on` as `date`, 
 `sr`.`stock_receipt_no` AS `number`
 FROM `received_item` `ri`
 JOIN `item` `i` ON `ri`.`item_id`=`i`.`id`
 JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` 
 WHERE (`sr`.`stock_receipt_updated_on` > NOW() - INTERVAL 365 DAY)  
 AND (i.`id` =27) AND `sr`.`stock_receipt_status` <> "CAN"
 
 UNION 
 
 SELECT `i`.`item_desc`,
 `si`.`sales_item_qty` AS `quantity`, 
 '-' as `action`,
 `sd`.`stock_delivery_updated_on` as `date`,
 `so`.`sales_order_no` AS `number`
 FROM `stock_delivery` `sd` 
 JOIN `sales_item` `si` ON `sd`.`sales_order_id`=`si`.`sales_order_id`
 JOIN `sales_order` `so` ON `si`.`sales_order_id`=`so`.`id` 
 JOIN `item` `i` ON `si`.`item_id`=`i`.`id`
 WHERE (`sd`.`stock_delivery_updated_on` > NOW() - INTERVAL 365 DAY)
 AND (i.`id` =27) AND sd.stock_delivery_status <> "CAN"
 
 -------------------------------------------------------------------------
 
 
 SELECT `i`.`item_desc`, `ri`.`def_item_qty` AS `quantity`, '+' as `action`, `sr`.`stock_receipt_updated_on` as `date`, `sr`.`stock_receipt_no` AS `number`, `sr`.`stock_receipt_status` AS `status` FROM `received_item` `ri` JOIN `item` `i` ON `ri`.`item_id`=`i`.`id` JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` WHERE ((`sr`.`stock_receipt_updated_on` > NOW() - INTERVAL 7 DAY) AND (i.`id` =27)) AND (`sr`.`stock_receipt_status` <> "CAN") ORDER BY `date` LIMIT 50) UNION ( SELECT `i`.`item_desc`, `si`.`sales_item_qty` AS `quantity`, '-' as `action`, `sd`.`stock_delivery_updated_on` as `date`, `so`.`sales_order_no` AS `number`, `sd`.`stock_delivery_status` AS `status` FROM `stock_delivery` `sd` JOIN `sales_item` `si` ON `sd`.`sales_order_id`=`si`.`sales_order_id` JOIN `sales_order` `so` ON `si`.`sales_order_id`=`so`.`id` JOIN `item` `i` ON `si`.`item_id`=`i`.`id` WHERE (`sd`.`stock_delivery_updated_on` > NOW() - INTERVAL 7 DAY) AND (i.`id` =27) ORDER BY `date` asc
 
 -------------------------------------
 FIX
 
 (SELECT `i`.`id`,`i`.`item_desc`,
 `ri`.`def_item_qty` AS `quantity`,
 '+' as `action`, 
 `sr`.`stock_receipt_updated_on` as `date`,
 `sr`.`stock_receipt_no` AS `number`,
 `sr`.`stock_receipt_status` AS `status`,`b`.`branch_code`,
 `w`.`warehouse_code` 
 FROM `received_item` `ri`,  
 JOIN `item` `i` ON `ri`.`item_id`=`i`.`id` 
 JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` 
 JOIN `warehouse` as `w` ON `sr`.`branch_id`=`w`.`branch_id`
 JOIN `branch` as b ON `sr`.`branch_id`=`b`.`id`
 ) 
 UNION 
 (SELECT `i`.`id`,`i`.`item_desc`,
 `si`.`sales_item_qty` AS `quantity`, 
 '-' as `action`,
 `sd`.`stock_delivery_updated_on` as `date`,
 `so`.`sales_order_no` AS `number`,
 `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code` 
 FROM `stock_delivery` `sd` 
 JOIN `sales_item` `si` ON `sd`.`sales_order_id`=`si`.`sales_order_id` 
 JOIN `sales_order` `so` ON `si`.`sales_order_id`=`so`.`id` 
 JOIN `item` `i` ON `si`.`item_id`=`i`.`id`  
 JOIN `branch` as b ON `sd`.`branch_id`=`b`.`id`
 JOIN `warehouse` as `w` ON `b`.`id`=`w`.`branch_id`)  
 
 --------------------------------------------
 CUSTOM
 
 SELECT `i`.`id`,`i`.`item_desc`, `ri`.`def_item_qty` AS `quantity`, '+' as `action`, `sr`.`stock_receipt_updated_on` as `date`, `sr`.`stock_receipt_no` AS `number`, `b`.`branch_code`, `w`.`warehouse_code` FROM `received_item` `ri` JOIN `item` `i` ON `ri`.`item_id`=`i`.`id` JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` JOIN `branch` `b` ON `sr`.`branch_id`=`b`.`id` JOIN `warehouse` `w` ON `b`.`id`=`w`.`id`,``,`` WHERE (((`sr`.`stock_receipt_updated_on` BETWEEN '2016-03-1' AND '2016-03-28') AND (i.`id` =27)) AND (`branch_code` ="KHU")) AND (`warehouse_code` ="KHU-1")) UNION ( SELECT `i`.`id`,`i`.`item_desc`, `si`.`sales_item_qty` AS `quantity`, '-' as `action`, `sd`.`stock_delivery_updated_on` as `date`, `so`.`sales_order_no` AS `number`, `b`.`branch_code`, `w`.`warehouse_code`,`sd`,`stock_delivery_status` as status FROM `stock_delivery` `sd` JOIN `sales_item` `si` ON `sd`.`sales_order_id`=`si`.`sales_order_id` JOIN `sales_order` `so` ON `si`.`sales_order_id`=`so`.`id` JOIN `item` `i` ON `si`.`item_id`=`i`.`id` JOIN `branch` `b` ON `sd`.`branch_id`=`b`.`id` JOIN `warehouse` `w` ON `b`.`id`=`w`.`id` WHERE (((`sd`.`stock_delivery_updated_on` BETWEEN '2016-03-1' AND '2016-03-28') AND (i.`id` =27)) AND (`branch_code` ="KHU")) AND (`warehouse_code` ="KHU-1")
 
 
 ------------------------------------------------
 
 
 
(SELECT `i`.`id`,`i`.`item_desc`,
 `ri`.`def_item_qty` AS `quantity`,
 '+' as `action`, 
 `sr`.`stock_receipt_updated_on` as `date`,
 `sr`.`stock_receipt_no` AS `number`,
 `sr`.`stock_receipt_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code` 
 FROM `received_item` `ri`  
 JOIN `item` `i` ON `ri`.`item_id`=`i`.`id` 
 JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` 
 JOIN `warehouse` as `w` ON `sr`.`branch_id`=`w`.`branch_id`
 JOIN `branch` as b ON `sr`.`branch_id`=`b`.`id`
 ) 
 UNION 
 
 (SELECT `i`.`id`,`i`.`item_desc`,
 `si`.`sales_item_qty` AS `quantity`, 
 '-' as `action`,
 `sd`.`stock_delivery_updated_on` as `date`,
 `so`.`sales_order_no` AS `number`,
 `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code` 
 FROM `stock_delivery` `sd` 
 JOIN `sales_item` `si` ON `sd`.`sales_order_id`=`si`.`sales_order_id` 
 JOIN `sales_order` `so` ON `si`.`sales_order_id`=`so`.`id` 
 JOIN `item` `i` ON `si`.`item_id`=`i`.`id`  
 JOIN `branch` as b ON `sd`.`branch_id`=`b`.`id`
 JOIN `delivered_item` as di ON `sd`.`id`=`di`.`stock_delivery_id`
 JOIN `warehouse` as `w` ON `di`.`warehouse_id`=`w`.`id`) 
 
 UNION
 
 (SELECT `i`.`id`,`i`.`item_desc`,
 `di`.`item_qty` AS `quantity`, 
 '-' as `action`,
 `sd`.`stock_delivery_updated_on` as `date`,
 `sd`.`adjust_no` AS `number`,
  `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code`
  FROM `stock_delivery` `sd` 
  JOIN `delivered_item` `di` ON `sd`.`id`=`di`.`stock_delivery_id`
  JOIN `item` `i` ON `di`.`item_id`=`i`.`id` 
  JOIN `branch` as b ON `sd`.`branch_id`=`b`.`id`
  JOIN `warehouse` as `w` ON `di`.`warehouse_id`=`w`.`id`  
  WHERE `sd`.`adjust_no`<>"")
 
 
 -----------------------------------------
 
 
 SELECT `i`.`id`,`i`.`item_desc`,
 `si`.`sales_item_qty` AS `quantity`, 
 '-' as `action`,
  `sd`.`stock_delivery_updated_on` as `date`,
 `so`.`sales_order_no` AS `number`,
 `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code`,
 `di`.`warehouse_id` 
 FROM `stock_delivery` `sd` 
 JOIN `sales_item` `si` ON `sd`.`sales_order_id`=`si`.`sales_order_id` 
 JOIN `sales_order` `so` ON `si`.`sales_order_id`=`so`.`id` 
 JOIN `item` `i` ON `si`.`item_id`=`i`.`id`  
 JOIN `branch` as b ON `sd`.`branch_id`=`b`.`id`
 JOIN `delivered_item` as di ON `sd`.`id`=`di`.`stock_delivery_id`
 JOIN `warehouse` as `w` ON `di`.`warehouse_id`=`w`.`id`) 
 
 UNION
 
 (SELECT `i`.`id`,`i`.`item_desc`,
 `di`.`item_qty` AS `quantity`, 
 '-' as `action`,
 `sd`.`stock_delivery_updated_on` as `date`,
 `sd`.`adjust_no` AS `number`,
  `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code`,
 `di`.`warehouse_id`
  FROM `stock_delivery` `sd` 
  JOIN `delivered_item` `di` ON `sd`.`id`=`di`.`stock_delivery_id`
  JOIN `item` `i` ON `di`.`item_id`=`i`.`id` 
  JOIN `branch` as b ON `sd`.`branch_id`=`b`.`id`
  JOIN `warehouse` as `w` ON `di`.`warehouse_id`=`w`.`id`  
  WHERE `sd`.`adjust_no`<>"")
 
 ---------------------------------------------
 
 SELECT `i`.`id`,`i`.`item_desc`, `ri`.`def_item_qty` AS `quantity`, '+' as `action`, `sr`.`stock_receipt_updated_on` as `date`, `sr`.`stock_receipt_no` AS `number`, `sr`.`stock_receipt_status` AS `status`, `b`.`branch_code`, `w`.`warehouse_code`, `ri`.`warehouse_id` FROM `received_item` `ri`  JOIN `item` `i` ON `ri`.`item_id`=`i`.`id` JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` JOIN `warehouse` as `w` ON `sr`.`branch_id`=`w`.`branch_id` JOIN `branch` as b ON `sr`.`branch_id`=`b`.`id` where b.branch_code="KHU" and  `w`.`id`= ri.warehouse_id and ri.warehouse_id =5 ORDER BY `i`.`item_desc` ASC 
 
 ------------------------------------------
 
 SELECT `i`.`id`,`i`.`item_desc`, `ri`.`def_item_qty` AS `quantity`, '+' as `action`, `sr`.`stock_receipt_updated_on` as `date`, `sr`.`stock_receipt_no` AS `number`, `sr`.`stock_receipt_status` AS `status`, `b`.`branch_code`, `w`.`warehouse_code`, `ri`.`warehouse_id` FROM `received_item` `ri`  JOIN `item` `i` ON `ri`.`item_id`=`i`.`id` JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` JOIN `warehouse` as `w` ON `ri`.`warehouse_id`=`w`.`id` JOIN `branch` as b ON `sr`.`branch_id`=`b`.`id` where b.branch_code="KHU" and  ri.warehouse_id =5 ORDER BY `i`.`item_desc` ASC 

 ================================================= FINAL STOCK REPORT =================================
 
 CREATE VIEW stock_report_n as SELECT `i`.`id`,`i`.`item_desc`, `ri`.`def_item_qty` AS `quantity`, '+' as `action`, `sr`.`stock_receipt_updated_on` as `date`, `sr`.`stock_receipt_no` AS `number`, `sr`.`stock_receipt_status` AS `status`, `b`.`branch_code`, `w`.`warehouse_code`, `ri`.`warehouse_id` FROM `received_item` `ri`  JOIN `item` `i` ON `ri`.`item_id`=`i`.`id` JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` JOIN `warehouse` as `w` ON `ri`.`warehouse_id`=`w`.`id` JOIN `branch` as b ON `sr`.`branch_id`=`b`.`id`

UNION

SELECT `i`.`id`,`i`.`item_desc`,
 `si`.`sales_item_qty` AS `quantity`, 
 '-' as `action`,
  `sd`.`stock_delivery_updated_on` as `date`,
 `so`.`sales_order_no` AS `number`,
 `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code`,
 `di`.`warehouse_id` 
 FROM `stock_delivery` `sd` 
 JOIN `sales_item` `si` ON `sd`.`sales_order_id`=`si`.`sales_order_id` 
 JOIN `sales_order` `so` ON `si`.`sales_order_id`=`so`.`id` 
 JOIN `item` `i` ON `si`.`item_id`=`i`.`id`  
 JOIN `branch` as b ON `sd`.`branch_id`=`b`.`id`
 JOIN `delivered_item` as di ON `sd`.`id`=`di`.`stock_delivery_id`
 JOIN `warehouse` as `w` ON `di`.`warehouse_id`=`w`.`id` 
 
 UNION
 
 SELECT `i`.`id`,`i`.`item_desc`,
 `di`.`item_qty` AS `quantity`, 
 '-' as `action`,
 `sd`.`stock_delivery_updated_on` as `date`,
 `sd`.`adjust_no` AS `number`,
  `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code`,
 `di`.`warehouse_id`
  FROM `stock_delivery` `sd` 
  JOIN `delivered_item` `di` ON `sd`.`id`=`di`.`stock_delivery_id`
  JOIN `item` `i` ON `di`.`item_id`=`i`.`id` 
  JOIN `branch` as b ON `sd`.`branch_id`=`b`.`id`
  JOIN `warehouse` as `w` ON `di`.`warehouse_id`=`w`.`id`  
  WHERE `sd`.`adjust_no`<>""
  
  UNION
  
  select `i`.`id` AS `id`,
  `i`.`item_desc` AS `item_desc`,
 `dbi`.`def_qty` AS `quantity`,
 '-' AS `action`,
 `sdb`.`stock_distribution_updated_on` AS `date`,
 `sdb`.`distribution_no` AS `number`,
 `sdb`.`status` AS `status`,
 `b`.`branch_code` AS `branch_code`,
 `w`.`warehouse_code` AS `warehouse_code`,
 `sdb`.`source_warehouse_id`
 from `stock_distribution` `sdb` join `distributed_item` `dbi` join `branch` `b` join `warehouse` `w` join `item` `i` where `sdb`.`id` = `dbi`.`stock_distribution_id` and `sdb`.`source_branch` = `b`.`id` and `sdb`.`source_warehouse_id` = `w`.`id` and `dbi`.`item_id` = `i`.`id`
 
 ============================================ ******** =========================================
 
 ============================================ BRANCH SUMMARY SALES =====================================
 
 select si.sales_item_updated_on,b.branch_name,b.id,so.sales_order_status, (select sum(si1.sales_item_qty*si1.sales_item_discount_price_with_tax) AS total_sales FROM daily_sales_report_detail as si1 WHERE si1.sales_item_updated_on BETWEEN concat(DATE(si.`sales_item_updated_on`),'.',' 00:00:00') and concat(DATE(si.`sales_item_updated_on`),'.',' 23:59:59') and si1.sales_order_status<>"CAN" and b.id=si1.branch_id ) AS total_sales from branch as b join sales_order as so ON b.id=so.branch_id JOIN sales_item as si ON so.id=si.sales_order_id where si.sales_item_updated_on BETWEEN '2016-03-05 00:00:00' and '2016-03-10 23:59:59' and so.sales_order_status<>"CAN" and b.id=1 group by total_sales order by si.sales_item_updated_on
 
 ============================================ ******** =========================================
                  ============ BRANCH SALES FINAL =========
 
 select DATE (si.sales_item_updated_on) AS sales_date,b.branch_name as branch,b.id,so.sales_order_status as status, sum(si.sales_item_qty*si.sales_item_discount_price_with_tax) 
 AS total_sales
 from sales_order as so join  branch as b ON so.branch_id=b.id JOIN sales_item as si ON so.id=si.sales_order_id where si.sales_item_updated_on BETWEEN '2016-01-01 00:00:00' and '2016-03-30 23:59:59' and so.sales_order_status<>"CAN"  group by sales_date, branch order by si.sales_item_updated_on
 
 
 ====================================== FINAL STOCK REPORT =============================================
 
 
 create VIEW `stock_report` AS 
 select 
 `i`.`id` AS `id`,
 `i`.`item_desc` AS `item_desc`,
 `ri`.`def_item_qty` AS `quantity`,
 '+' AS `action`,
 `sr`.`stock_receipt_updated_on` AS `date`,
 `sr`.`stock_receipt_no` AS `number`,
 `sr`.`stock_receipt_status` AS `status`,
 `b`.`branch_code` AS `branch_code`,
 `w`.`warehouse_code` AS `warehouse_code`,
 `ri`.`warehouse_id` AS `warehouse_id` 
 
 from (((
 (`received_item` `ri` join `item` `i` on((`ri`.`item_id` = `i`.`id`)))
 join `stock_receipt` `sr` on((`ri`.`stock_receipt_id` = `sr`.`id`))) 
 join `warehouse` `w` on((`ri`.`warehouse_id` = `w`.`id`))) 
 join `branch` `b` on((`sr`.`branch_id` = `b`.`id`))) 
 
 
 union 
 select `i`.`id` AS `id`,
 `i`.`item_desc` AS `item_desc`,
 `di`.`item_qty` AS `quantity`,
 '-' AS `action`,
 `sd`.`stock_delivery_updated_on` AS `date`,
 `so`.`sales_order_no` AS `number`,
 `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code` AS `branch_code`,
 `w`.`warehouse_code` AS `warehouse_code`,
 `di`.`warehouse_id` AS `warehouse_id` 
 from (((((
 `stock_delivery` `sd`
 join `delivered_item` `di` on((`sd`.`id` = `di`.`stock_delivery_id`))) 
 join `sales_order` `so` on((`sd`.`sales_order_id` = `so`.`id`))) 
 join `item` `i` on((`di`.`item_id` = `i`.`id`))) 
 join `branch` `b` on((`sd`.`branch_id` = `b`.`id`))) 
 join `warehouse` `w` on((`di`.`warehouse_id` = `w`.`id`))) 
  
 union select 
 `i`.`id` AS `id`,
 `i`.`item_desc` AS `item_desc`,
 `di`.`item_qty` AS `quantity`,
 '-' AS `action`,
 `sd`.`stock_delivery_updated_on` AS `date`,
 `sd`.`adjust_no` AS `number`,
 `sd`.`stock_delivery_status` AS `status`,
 `b`.`branch_code` AS `branch_code`,
 `w`.`warehouse_code` AS `warehouse_code`,
 `di`.`warehouse_id` AS `warehouse_id` 
 from (((
 (`stock_delivery` `sd` join `delivered_item` `di` on((`sd`.`id` = `di`.`stock_delivery_id`))) 
 join `item` `i` on((`di`.`item_id` = `i`.`id`))) 
 join `branch` `b` on((`sd`.`branch_id` = `b`.`id`))) 
 join `warehouse` `w` on((`di`.`warehouse_id` = `w`.`id`))) 
 where (`sd`.`adjust_no` <> '')
 
 union 
 select `i`.`id` AS `id`,
 `i`.`item_desc` AS `item_desc`,
 `dbi`.`def_qty` AS `quantity`,
 '-' AS `action`,
 `sdb`.`stock_distribution_updated_on` AS `date`,
 `sdb`.`distribution_no` AS `number`,
 `sdb`.`status` AS `status`,
 `b`.`branch_code` AS `branch_code`,
 `w`.`warehouse_code` AS `warehouse_code`,
 `sdb`.`source_warehouse_id` AS `warehouse_id` 
 from ((((`stock_distribution` `sdb` 
 join `distributed_item` `dbi`) 
 join `branch` `b`) join `warehouse` `w`) 
 join `item` `i`) 
 where ((`sdb`.`id` = `dbi`.`stock_distribution_id`) and (`sdb`.`source_branch` = `b`.`id`) and (`sdb`.`source_warehouse_id` = `w`.`id`) and (`dbi`.`item_id` = `i`.`id`))
 
union 

 select `i`.`id` AS `id`,
 `i`.`item_desc` AS `item_desc`,
 `dbi`.`def_qty` AS `quantity`,
 '+' AS `action`,
 `sdb`.`stock_distribution_updated_on` AS `date`,
 `sdb`.`distribution_no` AS `number`,
 `sdb`.`status` AS `status`,
 `b`.`branch_code` AS `branch_code`,
 `w`.`warehouse_code` AS `warehouse_code`,
 `sdb`.`target_warehouse_id` AS `warehouse_id` 
 from ((((`stock_distribution` `sdb` 
 join `distributed_item` `dbi`) 
 join `branch` `b`) join `warehouse` `w`) 
 join `item` `i`) 
 where ((`sdb`.`id` = `dbi`.`stock_distribution_id`) and (`sdb`.`target_branch` = `b`.`id`) and (`sdb`.`target_warehouse_id` = `w`.`id`) and (`dbi`.`item_id` = `i`.`id`))
 

 
 
 
 