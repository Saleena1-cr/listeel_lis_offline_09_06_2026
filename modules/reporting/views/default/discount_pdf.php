
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>DISCOUNT DETAIL REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th>SALES ORDER NO.</th>
 <th>DISCOUNT AMOUNT</th>
 <th>SALES ORDER UPDATED ON</th>
 <th>SALES ORDER UPDATED BY</th>
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['sales_order_no'];?></td>
	 <td><?php echo $data['sales_order_discount_amt'];?></td>	 
	 <td align="left"><?php echo $data['sales_order_updated_on'];?></td>
	 <td><?php echo $data['sales_order_updated_by'];?></td>	 	 
	 </tr>
	 
  <?php } ?>
 
 
 </table>