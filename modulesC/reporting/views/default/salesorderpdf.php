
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
 <th width="10%">BRANCH</th>
 </tr>
 
 <?php      
	 
	 foreach($report as $data)
	  {  	     
	    ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['sales_order_no'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['sales_item_updated_on']));?></td>
	  <td><?php echo $data['customer_name'];?></td>
	 <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['sales_item_qty'];?></td>
	 <td><?php echo $data['sales_item_discount_price_with_tax'];?></td>
	 <td><?php echo $total_payment=$data['sales_item_qty']*$data['sales_item_discount_price_with_tax'];?></td>	
     <td><?php echo $data['branch_name'];?></td>	 
	 </tr>	 
  <?php } ?>  
  
  
  <?php
	foreach($total_sale as $sale){ $total_sale=$sale['total_sale']; }
	foreach($total_cash as $cash_data){ $total_cashpayment=$cash_data['total_cashpayment']; } 
	foreach($total_bank as $bank_data){ $total_bankpayment=$bank_data['total_bankpayment']; }
	foreach($total_discounts as $disc_data){ $total_discount=$disc_data['total_discount'];}
	foreach($total_expenditure as $exp_data){ $total_expenditure=$exp_data['total_expenditure'];}
	foreach($total_recovery as $rec_data){ $total_recovery=$rec_data['total_recovery'];}
	
	$due=$total_sale-($total_cashpayment+$total_bankpayment);
	if($due>$total_discount){
		$total_dues=$due-$total_discount;		
	}else{  $total_dues=$due+$total_discount; }
	
	$total_cash_sales=($total_recovery+$total_cashpayment)-$total_expenditure;
	?>
  
 <tr><td colspan="8" height="20"></td></tr>
 <tr>
  <td colspan="8">
   <table width="100%" border="0" style="text-align:left;">
   <tr>
 <td width="25%"><b>DUE AMOUNT</b></td><td width="15%"><?php echo $total_dues; ?></td>
 <td width="25%"><b>SALES AMOUNT</b></td><td><?php echo $total_sale;?></td>
 </tr>
 <tr>
 <td width="25%"><b>BANK SALES</b></td><td><?php echo $total_bankpayment;?></td> 
 <td width="25%"><b>CASH SALES</b></td><td><?php echo $total_cashpayment; ?></td> 
 </tr>
 <tr>
 <td width="25%"><b>RECOVERY AMOUNT</b></td><td><?php echo $total_recovery; ?></td>
 <td width="25%"><b>DISCOUNT AMOUNT</b></td><td><?php echo $total_discount;?></td> 
 </tr>
  <tr>
 <td width="25%"><b>EXPENDITURE AMOUNT</b></td><td><?php echo $total_expenditure; ?></td>
 <td width="25%"><b>TOTAL CASH AMOUNT</b></td><td><?php echo $total_cash_sales;?></td> 
 </tr>
   </table>
  </td>
 
 </tr>
 
 
 
 </table>