
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>SALES ORDER REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="10%" height="25">CHALLAN</th>
 <th width="10%">DATE</th>
 <th width="10%">TO</th>
 <th width="10%">PARTICULARS</th>
 <th width="10%">QUANTITY</th>
 <th width="10%">RATE</th>
 <th width="10%">AMOUNT</th>
 <th width="10%">DISCOUNT</th>
 <th width="10%">PAYMENT MODE</th>
 <th width="10%">ADVANCE</th>
 <th width="10%">DUE</th>
 <th width="10%">BRANCH</th>
 </tr>
 
 <?php      
  function getdue($soin) // Get sales payment amount and mode
	{ 
	    $query = new \yii\db\Query();
		$spayment=$query->select('`sales_payment_amt`,`sales_payment_mode`')
		->FROM('`sales_payment`')
		->where('`sales_order_invoice_id`='.$soin)
		->orderby('`id` desc')
		->limit(1)
		->all(); 		
      return $spayment;		
	 } 
 
     $total_due=0;
	 $total_cash_sale=0;
	 $total_sale=0;
	 $total_discount=0;
	 $total_advance=0;
	 $btotal_sale=0;
	 $total_payment=0;
	 $total_bank_sale=0;
	 
	 foreach($report as $data)
	  {  
	     $spayment=getdue($data['sales_inid']);
		 foreach($spayment as $duedata)
		 { 
			$payment=$duedata['sales_payment_amt'];
			$paymentmode=$duedata['sales_payment_mode'];
			if($paymentmode=="CASH")
			 { $total_cash_sale=$total_cash_sale+$payment;} // Total Cash sales
			 if($paymentmode=="BANK")
			 { $total_bank_sale=$total_bank_sale+$payment;} // Total Bank sales
	     }
	     $net_total=$data['sales_item_qty']*$data['sales_item_price_with_tax'];
		 
		 $total_sale=$total_sale+$net_total;		 
		 //$total_sale=$total_sale+$data['sales_order_net_total']; //Total Sales
		 $due=$data['sales_order_net_total']-$payment; // Sales Due		 
		 $total_due=$total_due+$due; // Total Sales Due
		 $total_discount=$total_discount+$data['sales_order_discount_amt']; // Total Discount
         $total_advance = $total_advance+$data['sales_order_advance'];// Total Advance	

		 $total_payment=$total_payment+$payment;	  
	  ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['sales_order_no'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['sales_order_updated_on']));?></td>
	  <td><?php echo $data['customer_name'];?></td>
	 <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['sales_item_qty'];?></td>
	 <td><?php echo $data['sales_item_price_with_tax'];?></td>
	 <td><?php echo $net_total;?></td>
	 <td><?php echo $data['sales_order_discount_amt'];?></td>
	 <td><?php echo $paymentmode;?></td>
	 <td><?php echo $data['sales_order_advance'];?></td>
	 <td><?php echo $due;?></td>
     <td><?php echo $data['branch_name'];?></td>	 
	 </tr>	 
  <?php } ?>  
 <tr><td colspan="12" height="20"></td></tr>
 <tr>
 <td width="10%"><b>DUE</b></td><td width="15%"><?php echo $total_due=$total_sale-$total_payment; ?></td>
 <td width="20%"><b>TOTAL SALES</b></td><td><?php echo $total_sale;?></td>
 </tr>
 <tr>
 <td width="10%"><b>CASH SALES</b></td><td><?php echo $total_cash_sale; ?></td>
 <td width="10%"><b>BANK</b></td><td><?php echo $total_bank_sale;?></td> 
 </tr>
 <tr>
 <td width="10%"><b>ADVANCE</b></td><td><?php echo $total_advance; ?></td>
 <td width="10%"><b>DISCOUNT</b></td><td><?php echo $total_discount;?></td> 
 </tr>
 
 </table>