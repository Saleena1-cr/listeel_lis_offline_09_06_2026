
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>PURCHASE ITEM REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="10%" height="25">Order No</th>
 <th width="10%">Quantity</th>
 <th width="10%">Amount</th>
 <th width="10%">Item Desc</th>
 <th width="10%">Item Code</th>
 <th width="10%">Supplier</th>
 <th width="10%">Purchase Date</th>
 <th width="10%">Order updated on</th>
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['purchase_order_no'];?></td>
	 <td><?php echo $data['purchase_order_item_qty'];?></td>
	 <td><?php echo $data['purchase_order_amount'];?></td>
	 <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['item_code'];?></td>
	 <td><?php echo $data['supplier_name'];?></td>
	 <td><?php echo $data['purchase_order_date'];?></td>
	  <td><?php echo $data['purchase_order_updated_on'];?></td>
	 </tr>
	 
  <?php } ?>
 
 
 </table>