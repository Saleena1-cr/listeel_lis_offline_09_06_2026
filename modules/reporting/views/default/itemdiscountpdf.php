
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>LI STEEL - ITEM DISCOUNT REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="25%" height="25">Item Desc</th>
 <th width="25%">Total Item</th>
 <th width="25%">Total Discount</th>
 <th width="25%">Till Date</th>
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['total_item'];?></td>
	 <td><?php echo $data['total_discount'];?></td>
	 <td><?php echo date('dS M, Y h:i:s a',strtotime($data['till_date']));?></td>
     </tr>	 
  <?php } ?>
 
 </table>