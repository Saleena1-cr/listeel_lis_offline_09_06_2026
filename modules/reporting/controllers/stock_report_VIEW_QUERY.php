<?php 

SELECT `i`.`id`,`i`.`item_desc`,
 `ri`.`def_item_qty` AS `quantity`,
 '+' as `action`, 
 `sr`.`stock_receipt_updated_on` as `date`,
 `sr`.`stock_receipt_no` AS `number`,
 `sr`.`stock_receipt_status` AS `status`,
 `sr`.`branch_id`,
 `ri`.`warehouse_id`
 FROM `received_item` `ri` 
 JOIN `item` `i` ON `ri`.`item_id`=`i`.`id` 
 JOIN `stock_receipt` `sr` ON `ri`.`stock_receipt_id`=`sr`.`id` 
 
 ---------------------------------------------------
 
 RECEIPT------
 
 SELECT `i`.`id`,`i`.`item_desc`,
 `ri`.`def_item_qty` AS `quantity`,
 '+' as `action`, 
 `sr`.`stock_receipt_updated_on` as `date`,
 `sr`.`stock_receipt_no` AS `number`,
 `sr`.`stock_receipt_status` AS `status`,`b`.`branch_code`,
 `w`.`warehouse_code` 
 FROM `received_item` `ri`, item as i,  stock_receipt as sr, warehouse as w,branch as b
WHERE ri.item_id = i.id
  AND ri.stock_receipt_id=sr.id
  AND sr.branch_id = w.branch_id
  AND w.branch_id = b.id
  AND ri.warehouse_id = w.id
 
 
 DELIVERY ------------- 
 
 SELECT `i`.`id` id,
 `i`.`item_desc`,
 `di`.`item_qty` as quantity,
 '-' as `action`,
 `sd`.`stock_delivery_updated_on` as `date`,
 `sd`.`stock_delivery_status` AS `status`,
 `so`.`sales_order_no` AS `number`,
 `b`.`branch_code`,
 `w`.`warehouse_code`
 FROM `delivered_item` as `di`, `item` as `i`,`stock_delivery` as `sd`,`branch` as `b`,`sales_order` as `so`,`warehouse` as `w`
 where di.item_id=i.id
 AND di.stock_delivery_id=sd.id
 AND sd.branch_id=b.id
 AND sd.sales_order_id=so.id
 AND di.warehouse_id=w.id
 

 ----------SOURCE-------------
 
 SELECT `i`.`id` as id,`i`.`item_desc`,
 `sdb`.`status`,
 `sdb`.`stock_distribution_updated_on` as `date`,
 `sdb`.`distribution_no` as `number`,
 '-' as `action`, 
 `dbi`.`def_qty` AS `quantity`,
 `b`.`branch_code`,
 `w`.`warehouse_code`  
 FROM `stock_distribution` `sdb`, `distributed_item` `dbi`,`branch` `b`,`warehouse` `w`,`item` `i`
WHERE sdb.id = dbi.stock_distribution_id
AND `sdb`.`source_branch`=b.id
AND `sdb`.`source_warehouse_id` = w.id
AND dbi.item_id = i.id

---------- TARGET -------------
 
 SELECT `i`.`id` as id,`i`.`item_desc`,
  `sdb`.`status`,
 `sdb`.`stock_distribution_updated_on` as `date`,
 `sdb`.`distribution_no` as `number`,
 '+' as `action`, 
 `dbi`.`def_qty` AS `quantity`,
 `b`.`branch_code`,
 `w`.`warehouse_code`  
 FROM `stock_distribution` `sdb`, `distributed_item` `dbi`,`branch` `b`,`warehouse` `w`,`item` `i`
WHERE sdb.id = dbi.stock_distribution_id
AND `sdb`.`target_branch`=b.id
AND `sdb`.`target_warehouse_id` = w.id
AND dbi.item_id = i.id

************************************************************

 CREATE VIEW stockreport as(SELECT `i`.`id`,`i`.`item_desc`,
 `ri`.`def_item_qty` AS `quantity`,
 '+' as `action`, 
 `sr`.`stock_receipt_updated_on` as `date`,
 `sr`.`stock_receipt_no` AS `number`,
 `sr`.`stock_receipt_status` AS `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code` 
 FROM `received_item` `ri`, item as i,  stock_receipt as sr, warehouse as w,branch as b
WHERE ri.item_id = i.id
  AND ri.stock_receipt_id=sr.id
  AND sr.branch_id = w.branch_id
  AND w.branch_id = b.id
  AND ri.warehouse_id = w.id)
  
  UNION
  
  (SELECT `i`.`id` id,
 `i`.`item_desc`,
 `di`.`item_qty` as quantity,
 '-' as `action`,
 `sd`.`stock_delivery_updated_on` as `date`,
 `so`.`sales_order_no` AS `number`,
 `sd`.`stock_delivery_status` AS `status`, 
 `b`.`branch_code`,
 `w`.`warehouse_code`
 FROM `delivered_item` as `di`, `item` as `i`,`stock_delivery` as `sd`,`branch` as `b`,`sales_order` as `so`,`warehouse` as `w`
 where di.item_id=i.id
 AND di.stock_delivery_id=sd.id
 AND sd.branch_id=b.id
 AND sd.sales_order_id=so.id
 AND di.warehouse_id=w.id)
 
 UNION
 
 (SELECT `i`.`id` as id,`i`.`item_desc`,
 `dbi`.`def_qty` AS `quantity`,
 '-' as `action`, 
 `sdb`.`stock_distribution_updated_on` as `date`, 
 `sdb`.`distribution_no` as `number`,
 `sdb`.`status` AS `status`, 
 `b`.`branch_code`,
 `w`.`warehouse_code`  
 FROM `stock_distribution` `sdb`, `distributed_item` `dbi`,`branch` `b`,`warehouse` `w`,`item` `i`
WHERE sdb.id = dbi.stock_distribution_id
AND `sdb`.`source_branch`=b.id
AND `sdb`.`source_warehouse_id` = w.id
AND dbi.item_id = i.id)

UNION

(SELECT `i`.`id` as id,`i`.`item_desc`,
`dbi`.`def_qty` AS `quantity`,
'+' as `action`,
 `sdb`.`stock_distribution_updated_on` as `date`,
 `sdb`.`distribution_no` as `number`, 
 `sdb`.`status` as `status`,
 `b`.`branch_code`,
 `w`.`warehouse_code`  
 FROM `stock_distribution` `sdb`, `distributed_item` `dbi`,`branch` `b`,`warehouse` `w`,`item` `i`
WHERE sdb.id = dbi.stock_distribution_id
AND `sdb`.`target_branch`=b.id
AND `sdb`.`target_warehouse_id` = w.id
AND dbi.item_id = i.id)
 
 