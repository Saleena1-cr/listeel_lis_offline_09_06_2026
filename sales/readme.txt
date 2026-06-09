*customer should have cr (price_after_discount + transport_price) adn dr (discount_amount);


//----------------------------------daily sales report-----------------------------
	////--------------sales
	SELECT s.id AS sales_id, s.sales_order_net_total as today_sales, s.sales_order_discount_amt as today_discount, s.branch_id
	FROM `sales_order` AS `s`
	WHERE  DATE(s.sales_order_updated_on) = CURDATE()


	SELECT  SUM(s.sales_order_net_total) as today_sales, SUM(s.sales_order_discount_amt) as today_discount, s.branch_id,  DATE(s.sales_order_updated_on) AS date_sales
	FROM `sales_order` AS `s`
	WHERE  DATE(s.sales_order_updated_on) = DATE('2016-03-10')
	GROUP BY s.branch_id

	SELECT  SUM(s.sales_order_net_total) as today_sales, SUM(s.sales_order_discount_amt) as today_discount, s.branch_id,  DATE(s.sales_order_updated_on) AS date_sales
	FROM `sales_order` AS `s`
	WHERE  DATE(s.sales_order_updated_on) = CURDATE() AND sales_order_status <> "NEW"
	GROUP BY s.branch_id

	//--------------sales Payment
	SELECT sales_payment_mode, SUM(sales_payment_amt) as amount
	FROM sales_payment
	WHERE sales_payment_date = CURDATE()
	GROUP BY sales_payment_mode

	SELECT s.id AS sales_id, i.id AS invoice_id, SUM(p.sales_payment_amt) AS Total_payment, p.sales_payment_mode
	FROM `sales_order` AS `s`, `sales_order_invoice` AS `i`, `sales_payment` AS `p` 
	WHERE s.id = i.sales_order_id AND i.id = p.sales_order_invoice_id AND p.sales_payment_date = CURDATE()
	GROUP BY p.sales_payment_mode

	//--------------expenditure
	SELECT branch_id,SUM(amount) 
	FROM `expenditure` 
	WHERE DATE(updated_on) = CURDATE()
	GROUP BY branch_id
	//--------------------recovery
	SELECT branch_id,SUM(amount) 
	FROM `recovery` 
	WHERE DATE(updated_on) = CURDATE()
	GROUP BY branch_id