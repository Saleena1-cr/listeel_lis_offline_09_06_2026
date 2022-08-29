
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>STOCK DELIVERY REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 
 <th width="10%" height="25">Order No.</th>  
 <th width="10%" height="25">Delivery Date</th>  
 <th width="10%">Item Name</th>
 <th width="10%">Item Quantity</th> 
 <th width="10%">Item Cost</th>
 <th width="10%" >Customer</th>
 <th width="10%">Truck No.</th>
 <th width="10%">Branch</th>
 <th width="10%">Warehouse</th> 
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 
	 <td height="25" ><?php echo $data['sales_order_no'];?></td>
	 <td><?php echo $data['stock_delivery_updated_on'];?></td>
     <td><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['sales_item_qty'];?></td>	
      <td><?php echo $data['sales_item_price_with_tax'];?></td>	 
	 <td><?php echo $data['customer_name'];?></td>
	 <td><?php echo $data['delivery_truck_no'];?></td>	
	 <td><?php echo $data['branch_name'];?></td>
	 <td><?php echo $data['warehouse_name'];?></td>
	 
	 </tr>
	 
  <?php } ?>
 
 
 </table>