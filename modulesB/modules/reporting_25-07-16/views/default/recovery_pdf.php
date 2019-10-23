
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>RECOVERY DETAIL REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="10%" height="25">RECEIPT NO.</th>
 <th width="10%">AMOUNT</th> 
 <th width="10%">PAYMENT MODE</th>
 <th width="10%">SELECTED SALES ORDER</th>
 <th width="10%">UPDATED ON</th>
 <th width="10%">UPDATED BY</th> 
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['receipt_no'];?></td>
	 <td><?php echo $data['amount'];?></td>	 
	 <td><?php echo $data['payment_mode'];?></td>
	 <td><?php echo $data['selected_sales_order'];?></td>
	 <td><?php echo $data['updated_on'];?></td>
	 <td><?php echo $data['updated_by'];?></td>		 
	 </tr>
	 
  <?php } ?>
 
 
 </table>