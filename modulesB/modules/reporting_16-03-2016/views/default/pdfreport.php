
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>STOCK RECEIPT REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="10%" height="25">Receipt No</th>
 <th width="10%">Branch Code</th>
 <th width="10%">Branch Name</th>
 <th width="10%">Warehouse Name</th>
 <th width="10%">Item Quantity</th>
 <th width="10%">Item Desc</th>
 <th width="10%">Receipt updated no</th>
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['stock_receipt_no'];?></td>
	 <td><?php echo $data['branch_code'];?></td>
	 <td><?php echo $data['branch_name'];?></td>
	 <td><?php echo $data['warehouse_name'];?></td>
	 <td><?php echo $data['def_item_qty'];?></td>
	 <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['received_item_updated_on'];?></td>
	 </tr>
	 
  <?php } ?>
 
 
 </table>