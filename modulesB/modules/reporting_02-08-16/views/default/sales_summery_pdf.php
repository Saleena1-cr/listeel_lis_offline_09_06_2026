
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>SALES SUMMERY REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th>SALES ORDER NO.</th>
 <th>DATE</th>
 <th>DEBIT</th>
 <th>CREDIT</th>
 <th>BRANCH NAME</th>
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  {?>
	 
	  <tr data-key="1">
	  <td height="25" ><?php echo $data['sales_order_no'];?></td>
	  <td><?php echo $data['sales_item_updated_on'];?></td>
	  <td><?php //echo $data['total_payment'];?></td>
	  <td><?php echo number_format($data['total_amount'],2);?></td>     
      <td><?php echo $data['branch_name'];?></td>	 	 
	 </tr>
	 
	  <?php  } ?>
    <tr><td colspan="5" height="25"></td></tr>
    <tr><td><b>TOTAL SALES AMOUNT</b></td>
	<td><b><?php 
	 $total_sales=0;
	 
	  foreach($report as $data)
	  { $total_sales=$total_sales+$data['total_amount']; }	
	  echo number_format($total_sales,2);
	?></b></td>
	
	</tr>
 
 </table>