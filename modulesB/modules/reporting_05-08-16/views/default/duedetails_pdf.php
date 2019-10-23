
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>DUE DETAILS REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th>SALES ORDER NO.</th>
 <th>TOTAL PAYABLE AMOUNT</th>
 <th>TOTAL PAID AMOUNT</th>
 <th>DUE AMOUNT</th>
 <th>DISCOUNT AMOUNT</th>
 <th>CUSTOMER NAME</th>
 <th>BRANCH NAME</th>
 <th>SALES UPDATED ON</th>
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  {
		  // if($data['total_amount']>$data['total_payment']){ 
		  $due_amount=$data['total_amount']-$data['total_payment'];
		  ?>
	 
	  <tr data-key="1">
	  <td height="25" ><?php echo $data['sales_order_no'];?></td>
	  <td><?php echo $data['total_amount'];?></td>
	  <td><?php echo $data['total_payment'];?></td>
	  <td><?php echo $due_amount;?></td>
	  <td><?php echo $data['sales_order_discount_amt'];?></td>
      <td><?php echo $data['customer_name'];?></td>	 
      <td><?php echo $data['branch_name'];?></td>
	  <td align="left"><?php echo $data['sales_item_updated_on'];?></td>		 
	 </tr>
	 
	  <?php } //} ?>
 
 
 </table>