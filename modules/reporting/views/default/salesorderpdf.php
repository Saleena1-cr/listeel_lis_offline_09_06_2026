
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
	
	 //echo "<pre>";
	 //print_r($total_cash); //exit();
	 
	 $total_cashpayment=0;
	
	foreach($total_sale as $sale){ $total_sale=$sale['total_sale']; }
	foreach($total_cash_sale as $cash_data){ $total_cashpayment=$cash_data['total_cash_sale'];} 
	foreach($total_bank_sale as $bank_data){ $total_bankpayment=$bank_data['total_bank_sale']; }
	foreach($total_discounts as $disc_data){ $total_discount=$disc_data['total_discount'];}
	foreach($total_expenditure as $exp_data){ $total_expenditure=$exp_data['total_expenditure'];}
	foreach($total_recovery as $rec_data){ $total_recovery=$rec_data['total_recovery'];}

	foreach($total_cash_recovery as $rec_data){ $total_cash_recovery=$rec_data['total_cash_recovery'];}

	foreach($total_bank_recovery as $rec_data){ $total_bank_recovery=$rec_data['total_bank_recovery'];}

	foreach($total_depo as $deposite_data){ $total_deposite=$deposite_data['total_deposite'];}

	foreach($total_transport as $transport){ $total_transport=$transport['total_transport'];}

	foreach($cash_depo as $deposite_data){ $total_cash_deposite=$deposite_data['cash_deposite'];}
	foreach($bank_depo as $deposite_data){ $total_bank_deposite=$deposite_data['bank_deposite'];}

	foreach($branch_cash_transfer as $transfer_data){ $total_transfer=$transfer_data['branch_cash_transfer'];}
	foreach($branch_cash_receive as $receive_data){ $total_receive=$receive_data['branch_cash_receive'];}
	
	/*$due=$total_sale-($total_cashpayment+$total_bankpayment);
	
	
	if($due>$total_discount){
		$total_dues=$due-$total_discount;		
	}else{ $total_dues=$due+$total_discount; }
	if($total_dues<=0)
	{
		$total_dues=0;
		
	}	*/
	//$total_cash_sales=($total_recovery+$total_cashpayment)-$total_expenditure;

	$total_cash_sales=($total_bankpayment+$total_cashpayment);
	/*echo "<pre>";
	print_r($total_cash_recovery);
	echo "<br>";
	print_r($total_bank_recovery);
	die();*/

	?>	
  
 <tr><td colspan="8" height="20"></td></tr>
 <tr>
  <td colspan="8">
   <table width="100%" border="0" style="text-align:left;">
   




    <tr>
  		<td rowspan="2" width="25%"><b>TOTAL SALES AMOUNT</b></td><td rowspan="2"><?php echo number_format($total_sale+$total_transport,2); ?></td>
  		<td><b>CASH SALES</b></td><td><?php echo number_format($total_cashpayment,2); ?>	 	
		</td>
	</tr>
	<tr>
  		
  		<td width="25%"><b>BANK SALES</b></td><td><?php echo number_format($total_bankpayment,2); ?></td>
	</tr>
	<tr>
		<td width="25%"><b>DISCOUNT AMOUNT</b></td><td><?php echo number_format($total_discount,2); ?>  	 	
  		</td>
  		<td width="25%"><b>DUE AMOUNT</b></td><td><?php echo number_format($due,2); //=$total_sale-$total_payment; ?></td>
  	</tr>
  	<tr>
  		
  		<td width="25%"><b>TOTAL ADVANCE AMOUNT</b></td><td><?php echo number_format(($advance),2); ?></td>
  		<!--td><b>CASH ADVANCE AMOUNT</b></td><td><?php echo number_format(($advance),2); ?></td-->
 	</tr>
 	<!--tr>
 		<td><b>BANK ADVANCE AMOUNT</b></td><td><?php echo number_format(($advance),2); ?></td>
 	</tr-->
    <tr> 
   		<td rowspan="2" width="25%"><b>TOTAL RECOVERY AMOUNT</b></td><td rowspan="2"><?php echo number_format($total_recovery,2); ?></td>
   		<td width="25%"><b>CASH RECOVERY AMOUNT</b></td><td><?php echo number_format($total_cash_recovery,2); ?></td>
    </tr>

	<tr> 
		
		<td width="25%"><b>BANK RECOVERY AMOUNT</b></td><td><?php echo number_format($total_bank_recovery,2); ?></td>
	   
	</tr>

    <tr>
   		<td width="25%"><b>EXPENDITURE AMOUNT</b></td><td><?php echo number_format($total_expenditure,2); ?></td>
         
    </tr>
    <tr>
   		<td rowspan="2" width="25%"><b>TOTAL DEPOSITE AMOUNT</b></td><td rowspan="2"><?php  echo number_format($total_cash_deposite+$total_bank_deposite,2); ?></td>
     	<td width="25%"><b>CASH DEPOSITE AMOUNT</b></td><td><?php  echo number_format($total_cash_deposite,2); ?></td>
     	
    </tr>
    <tr>
    	<td width="25%"><b>BANK DEPOSITE AMOUNT</b></td><td><?php  echo number_format($total_bank_deposite,2); ?></td>
   		
    </tr>

    <tr>
   		<td width="25%"><b>BRANCH CASH TRANSFER</b></td><td><?php  echo number_format($total_transfer,2); ?></td>
     	<td width="25%"><b>BRANCH CASH RECEIVED</b></td><td><?php  echo number_format($total_receive,2); ?></td>
     	
    </tr>
    <tr>

   		<td width="25%"><b>TOTAL BANK BALANCE</b></td><td><?php echo number_format(($total_b=($total_bank_recovery+$total_bankpayment-$total_bank_deposite)),2); ?></td>
     	<td width="25%"><b>TOTAL CASH BALANCE</b></td><td><?php echo number_format(($total_c=($total_cash_recovery+$total_cashpayment-$total_cash_deposite-$total_expenditure-$total_transfer+$total_receive)),2); ?></td>
     	
    </tr>

   </table>
  </td>
 
 </tr>
 
 
 
 </table>

 <?php if ($cash_closing && $cash_closing_denominations) { ?>
	<br><br>
	<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
	border-right:0px solid #000;"><h3>CASH CLOSING DENOMINATIONS FOR <?= $cash_closing['branch_name'] ?> - <?= date('d/m/Y', strtotime($stdate)) ?></h3></td></tr></table>

	<table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">
		<tr>
			<th style="padding: 4px;" width="10%">Sl.</th>
			<th style="padding: 4px;" width="50%">Denomination</th>
			<th style="padding: 4px;" width="20%">Qty</th>
			<th style="padding: 4px;" width="20%">Total</th>
		</tr>
		<?php foreach($cash_closing_denominations as $sl => $denomination) { ?>
			<tr>
				<td style="padding: 4px;"><?= $sl+1 ?></td>
				<td style="padding: 4px;"><?= $denomination['denomination'] ?></td>
				<td style="padding: 4px;"><?= $denomination['qty'] ?></td>
				<?php $denomination_number = (int) filter_var($denomination['denomination'], FILTER_SANITIZE_NUMBER_INT);	// extract number from alphanumeric ?>
				<td style="text-align: right; padding: 4px;"><?= $denomination_number * $denomination['qty'] ?></td>
			</tr>
		<?php } ?>
		<tr>
			<td colspan="3" style="text-align: right; padding: 4px;">Grand total</td>
			<td style="text-align: right; padding: 4px;"><?= (int)$cash_closing['amount'] ?></td>
		</tr>
	</table>
	<br>
	<table style="width: 100%;">
		<tr>
			<td style="border: none; padding: 4px;">Cash closed by: <?= $cash_closing['closed_by'] ?></td>
			<td style="border: none; padding: 4px;">Accepted by: <?= $cash_closing['accepted_by'] ?></td>
		</tr>
		<?php if ($cash_closing['remark']) { ?>
			<tr>
				<td style="border: none; padding: 4px;" colspan="2">Remark: <?= $cash_closing['remark'] ?></td>
			</tr>
		<?php } ?>
	</table>
<?php } ?>
