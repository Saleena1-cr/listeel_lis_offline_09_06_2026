CREATE TABLE recovery (
    id int PRIMARY KEY AUTO_INCREMENT,
    receipt_no varchar(15),
    cr_id int,
    dr_id int,
    amount decimal(10,2),
    remark text(30)
   )


//------------------------------------------------------------------------------------------
SELECT s.id AS sales_id, i.id AS invoice_id, SUM(p.sales_payment_amt) AS Total_payment 
FROM `sales_order` AS `s`, `sales_order_invoice` AS `i`, `sales_payment` AS `p` 
WHERE s.id = i.sales_order_id AND i.id = p.sales_order_invoice_id 

or

SELECT s.id AS sales_id, i.id AS invoice_id, SUM(p.sales_payment_amt) AS Total_payment 
FROM `sales_order` AS `s`, `sales_order_invoice` AS `i`, `sales_payment` AS `p` 
WHERE s.id = i.sales_order_id AND i.id = p.sales_order_invoice_id 
GROUP BY i.id

//this look working
 SELECT s.id AS sales_id, i.id AS invoice_id, p.sales_payment_amt AS Total_payment , s.sales_order_net_total, SUM(s.sales_order_net_total - p.sales_payment_amt)
FROM `sales_order` AS `s`, `sales_order_invoice` AS `i`, `sales_payment` AS `p` 
WHERE s.id = i.sales_order_id AND i.id = p.sales_order_invoice_id 
GROUP BY i.id


//it will sum up all the payment of a item
SELECT s.id AS sales_id, i.id AS invoice_id, SUM(p.sales_payment_amt) AS Total_payment , s.sales_order_net_total, (s.sales_order_net_total - SUM(p.sales_payment_amt)) FROM `sales_order` AS `s`, `sales_order_invoice` AS `i`, `sales_payment` AS `p` WHERE s.id = i.sales_order_id AND i.id = p.sales_order_invoice_id GROUP BY i.id

//--------------------------------------------------------------------------------------------

//---------------------------------------------------------------------------------------------------------------
$query = (new \Yii\db\Query())
                    ->select('s.id, s.sales_order_no, i.id AS invoice_id, p.sales_payment_amt AS Total_payment, s.sales_order_net_total AS Total_amount, SUM(s.sales_order_net_total - p.sales_payment_amt) AS Total_due')
                    ->from(['s' => 'sales_order'])
                    ->join('join','sales_order_invoice i','s.id = i.sales_order_id')
                    ->join('join','sales_payment p','i.id = p.sales_order_invoice_id')
                    ->filterWhere(['customer_id' => 2])
                    ->groupBy(['i.id'])
                    ->all();
//----------------------------------------------------------------------------------------------------------------

 $modelSales = (new \Yii\db\Query())
                    ->select('s.id,s.sales_order_no,s.customer_id as customer,s.sales_order_status, i.id AS invoice_id, SUM(p.sales_payment_amt) AS Total_payment, s.sales_order_net_total AS Total_amount, (s.sales_order_net_total - SUM(p.sales_payment_amt)) AS Total_due')
                    ->from(['s' => 'sales_order'])
                    ->join('join','sales_order_invoice i','s.id = i.sales_order_id')
                    ->join('join','sales_payment p','i.id = p.sales_order_invoice_id')
                    ->filterWhere(['customer_id' => 1])
                    ->andFilterWhere(['not like','sales_order_status',['or',"CAN","NEW"]])
                    ->groupBy(['i.id']);

        $query = (new \Yii\db\Query())
                    ->select('u.*')
                    ->from(['u' => $modelSales])
                    ->filterWhere(['>','Total_due',0])
                    ->orderBy('u.id')
                    ->all();
//-----------------------------------------------------------------------------------------------------------------

var bingo = $('<tr id = id"+salesOrderNo+"><td>"+salesOrderNo+"</td><td><input name = "selected_list[]" value = 9>"+salesDue+"</td></tr>');
                    $("#targetDIV").after(bingo);

                    <tr id = id1><td></td><td><input name = "selected_list[]" value = 7>"+salesDue+"</td></tr>

//---------------------------------------------------------------------------------------------------------------     

